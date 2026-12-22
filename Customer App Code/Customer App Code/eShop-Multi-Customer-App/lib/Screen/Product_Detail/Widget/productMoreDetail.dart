import 'package:eshop_multivendor/Helper/Color.dart';
import 'package:eshop_multivendor/widgets/desing.dart';
import 'package:flutter/material.dart';
import 'package:flutter_widget_from_html/flutter_widget_from_html.dart';
import 'package:provider/provider.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../Helper/Constant.dart';
import '../../../Helper/String.dart';
import '../../../Model/Section_Model.dart';
import '../../../Provider/productDetailProvider.dart';

// ignore: must_be_immutable
class ProductMoreDetail extends StatelessWidget {
  Product? model;
  Function update;
  ProductMoreDetail({super.key, this.model, required this.update});

  Widget _desc(Product? model, BuildContext context) {
    return model!.desc != '' && model.desc != null
        ? Padding(
            padding: const EdgeInsets.symmetric(horizontal: 10.0, vertical: 10),
            child: SingleChildScrollView(
              scrollDirection: Axis.vertical,
              child: HtmlWidget(
                model.desc!,
                onTapUrl: (String? url) async {
                  if (await canLaunchUrl(Uri.parse(url!))) {
                    await launchUrl(Uri.parse(url));
                    return true;
                  } else {
                    throw 'Could not launch $url';
                  }
                },
                onErrorBuilder: (context, element, error) =>
                    Text('$element error: $error'),
                onLoadingBuilder: (context, element, loadingProgress) =>
                    DesignConfiguration.showCircularProgress(
                      true,
                      Theme.of(context).primaryColor,
                    ),
                renderMode: RenderMode.column,
              ),
            ),
          )
        : const SizedBox();
  }

  Widget _attr(Product? model) {
    return model!.attributeList!.isNotEmpty
        ? ListView.builder(
            padding: EdgeInsets.zero,
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            itemCount: model.attributeList!.length,
            itemBuilder: (context, i) {
              return Padding(
                padding: EdgeInsetsDirectional.only(
                  start: 25.0,
                  top: 10.0,
                  bottom: model.madein != '' && model.madein!.isNotEmpty
                      ? 0.0
                      : 7.0,
                ),
                child: Row(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Expanded(
                      flex: 1,
                      child: Text(
                        model.attributeList![i].name!,
                        style: Theme.of(context).textTheme.titleSmall!.copyWith(
                          color: Theme.of(
                            context,
                          ).colorScheme.fontColor.withValues(alpha: 0.7),
                        ),
                      ),
                    ),
                    Expanded(
                      flex: 2,
                      child: Padding(
                        padding: const EdgeInsetsDirectional.only(start: 5.0),
                        child: Text(
                          model.attributeList![i].value!,
                          textAlign: TextAlign.start,
                          style: Theme.of(context).textTheme.titleSmall!
                              .copyWith(
                                color: Theme.of(context).colorScheme.lightBlack,
                              ),
                        ),
                      ),
                    ),
                  ],
                ),
              );
            },
          )
        : const SizedBox();
  }

  Widget _madeIn(Product? model, BuildContext context) {
    String? madeIn = model!.madein;

    return madeIn != '' && madeIn!.isNotEmpty
        ? Padding(
            padding: const EdgeInsets.symmetric(horizontal: 20),
            child: ListTile(
              trailing: Text(madeIn),
              dense: true,
              title: Text(
                'MADE_IN'.translate(context: context),
                style: Theme.of(context).textTheme.titleSmall,
              ),
            ),
          )
        : const SizedBox();
  }

  @override
  Widget build(BuildContext context) {
    // Estimate total visible lines: desc chars / ~40 chars per line + attribute count + 1 for madeIn
    int descLength = (model!.desc != null && model!.desc != '') ? model!.desc!.length : 0;
    int estimatedDescLines = (descLength / 40).ceil();
    int totalLines = estimatedDescLines +
        (model!.attributeList?.length ?? 0) +
        ((model!.madein != null && model!.madein!.isNotEmpty) ? 1 : 0);
    return model!.attributeList!.any((e) => e.id!.isNotEmpty) ||
            (model!.desc != '' && model!.desc != null) ||
            model!.madein != '' && model!.madein!.isNotEmpty
        ? Container(
            color: Theme.of(context).colorScheme.white,
            padding: const EdgeInsets.only(top: 10.0),
            child: InkWell(
              child: Column(
                children: [
                  Padding(
                    padding: const EdgeInsetsDirectional.only(
                      start: 15.0,
                      end: 15.0,
                      bottom: 15,
                    ),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(
                          'Product Details'.translate(context: context),
                          style: TextStyle(
                            fontWeight: FontWeight.bold,
                            fontFamily: 'Ubuntu',
                            fontStyle: FontStyle.normal,
                            fontSize: textFontSize16,
                            color: Theme.of(context).colorScheme.fontColor,
                          ),
                        ),
                        if (totalLines > 5)
                        Row(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Icon(
                                context.read<ProductDetailProvider>().seeView
                                    ? Icons.remove
                                    : Icons.add,
                                size: 18,
                                color: Theme.of(context).colorScheme.primary,
                              ),
                              InkWell(
                                child: Text(
                                  context.read<ProductDetailProvider>().seeView
                                      ? 'See Less'.translate(context: context)
                                      : 'See More'.translate(context: context),
                                  style: Theme.of(context).textTheme.bodySmall!
                                      .copyWith(
                                        color: colors.primary,
                                        fontWeight: FontWeight.w400,
                                        fontFamily: 'Ubuntu',
                                        fontStyle: FontStyle.normal,
                                        fontSize: textFontSize14,
                                      ),
                                ),
                                onTap: () {
                                  context
                                      .read<ProductDetailProvider>()
                                      .seeView = !context
                                      .read<ProductDetailProvider>()
                                      .seeView;

                                  update();
                                },
                              ),
                            ],
                          ),
                      ],
                    ),
                  ),
                  // When collapsed & content > 5 lines: clip to ~5 lines height
                  // When expanded or content <= 5 lines: show all
                  ConstrainedBox(
                    constraints: BoxConstraints(
                      maxHeight: (totalLines > 5 &&
                              !context.read<ProductDetailProvider>().seeView)
                          ? 5 * 22.0 // ~5 lines (22px per line approx)
                          : double.infinity,
                    ),
                    child: ClipRect(
                      child: Padding(
                        padding: const EdgeInsets.only(
                          left: 5.0,
                          right: 5.0,
                          bottom: 15,
                        ),
                        child: SingleChildScrollView(
                          physics: const NeverScrollableScrollPhysics(),
                          child: Column(
                            mainAxisSize: MainAxisSize.min,
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              _desc(model, context),
                              model!.desc != '' && model!.desc != null
                                  ? const Padding(
                                      padding: EdgeInsets.symmetric(
                                        horizontal: 10.0,
                                      ),
                                      child: Divider(height: 3.0),
                                    )
                                  : const SizedBox(),
                              _attr(model),
                              model!.madein != '' && model!.madein!.isNotEmpty
                                  ? const Divider()
                                  : const SizedBox(),
                              _madeIn(model, context),
                            ],
                          ),
                        ),
                      ),
                    ),
                  ),
                ],
              ),
            ),
          )
        : const SizedBox();
  }
}
