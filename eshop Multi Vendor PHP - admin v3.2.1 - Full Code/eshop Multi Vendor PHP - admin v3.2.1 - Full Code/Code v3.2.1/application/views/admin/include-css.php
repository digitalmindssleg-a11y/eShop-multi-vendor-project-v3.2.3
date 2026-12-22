<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= $title ?></title>
  <meta name="csrf-hash" content="<?= $this->security->get_csrf_hash(); ?>">
  <meta name="csrf-name" content="<?= $this->security->get_csrf_token_name(); ?>">


  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="<?= base_url() . get_settings('favicon') ?>" type="image/gif" sizes="16x16">

  <!-- Tom Select -->
  <link rel="stylesheet"
    href="<?= base_url('assets/common/dist/libs/tom-select/dist/css/tom-select.bootstrap5.css') ?>">

  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url('assets/common/dist/css/tabler.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/common/dist/css/tabler-vendors.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/common/dist/css/tabler-themes.css') ?>" />
  <!-- Dropzone CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/common/css/dropzone.css') ?>" />

  <link rel="stylesheet" href="<?= base_url('assets/common/css/intlTelInput.css') ?>" />
  <!-- Daterangepicker CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/common/css/daterangepicker.css') ?>" />
<!-- glightbox -->
 <link rel="stylesheet" href="<?= base_url('assets/common/css/lightbox-new.css') ?>" />
 
  <!-- datatable -->
  <!-- <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.dataTables.css"> -->
  <!-- <link rel="stylesheet" href="<? //= base_url('assets/admin/css/datatables.css') 
  ?>"> -->

  <!-- tagify -->
  <link rel="stylesheet" href="<?= base_url('assets/common/css/tagify.min.css') ?>">
  <!-- JS tree -->
  <link rel="stylesheet" href="<?= base_url('assets/common/css/style.min.css') ?>">

  <link rel="stylesheet" href="<?= base_url('assets/common/css/bootstrap-table.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/common/css/tabler-icons/tabler-icons.min.css') ?>">

  <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.35.0/tabler-icons.min.css" /> -->
  <!-- Firebase.js -->
  <script type="text/javascript" src="<?= base_url('assets/common/js/firebase-app.js') ?>"></script>
  <script type="text/javascript" src="<?= base_url('assets/common/js/firebase-auth.js') ?>"></script>
  <script type="module" src="<?= base_url('firebase-config.js') ?>"></script>

  <link rel="stylesheet" href="<?= base_url('assets/common/css/notiflix-3.2.8.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/custom.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/common/css/common.css') ?>">


  <script type="text/javascript">
    base_url = "<?= base_url() ?>";
    csrfName = "<?= $this->security->get_csrf_token_name() ?>";
    csrfHash = "<?= $this->security->get_csrf_hash() ?>";
    form_name = '<?= '#' . $main_page . '_form' ?>';
  </script>
</head>