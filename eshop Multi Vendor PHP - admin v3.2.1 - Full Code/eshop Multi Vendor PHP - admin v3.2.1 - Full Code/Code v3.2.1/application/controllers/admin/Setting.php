<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Setting extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'language', 'timezone_helper']);
        $this->load->model('Setting_model');

        if (!has_permissions('read', 'settings')) {
            $this->session->set_flashdata('authorize_flag', PERMISSION_ERROR_MSG);
            redirect('admin/home', 'refresh');
        } else {
            $this->session->set_flashdata('authorize_flag', "");
        }
    }

    public function index()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            $this->data['main_page'] = FORMS . 'settings';
            $settings = get_settings('system_settings', true);
            $this->data['title'] = 'Settings | ' . $settings['app_name'];
            $this->data['meta_description'] = 'Settings  | ' . $settings['app_name'];
            $this->data['timezone'] = timezone_list();
            $this->data['logo'] = get_settings('logo');
            $this->data['favicon'] = get_settings('favicon');
            $this->data['settings'] = get_settings('system_settings', true);
            $this->data['shiprocket_settings'] = get_settings('shipping_method', true);

            if (isset($settings['single_seller_system_seller_id']) && !empty($settings['single_seller_system_seller_id'])) {
                $where = ['u.id' => $settings['single_seller_system_seller_id']];
            }
            $this->data['seller'] = $this->db->select(' u.username as seller_name,u.id as seller_id,sd.category_ids,sd.store_name,sd.id as seller_data_id  ')
                ->join('users_groups ug', ' ug.user_id = u.id ')
                ->join('seller_data sd', ' sd.user_id = u.id ')
                ->where(['ug.group_id' => '4'])
                ->where(['sd.status' => '1']);

            if (isset($where) && !empty($where)) {
                $this->data['seller'] = $this->data['seller']->where($where);
            }
            $this->data['seller'] = $this->data['seller']->get('users u')->result_array();

            $this->data['currency'] = get_settings('currency');
            $this->load->view('admin/template', $this->data);
        } else {
            redirect('admin/login', 'refresh');
        }
    }


    public function update_system_settings()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            if (print_msg(!has_permissions('update', 'settings'), PERMISSION_ERROR_MSG, 'settings')) {
                return false;
            }
            if (defined('SEMI_DEMO_MODE') && SEMI_DEMO_MODE == 0) {
                $this->response['error'] = true;
                $this->response['message'] = SEMI_DEMO_MODE_MSG;
                echo json_encode($this->response);
                return false;
                exit();
            }
            $this->form_validation->set_rules('app_name', 'App Name', 'trim|required|xss_clean');
            $this->form_validation->set_rules('support_number', 'Support number', 'trim|required|numeric|xss_clean');
            $this->form_validation->set_rules('support_email', 'Support Email', 'trim|required|xss_clean|valid_email');
            $this->form_validation->set_rules('current_version', 'Current Version Of Android APP', 'trim|required|xss_clean');
            $this->form_validation->set_rules('current_version_ios', 'Current Version Of IOS APP', 'trim|required|xss_clean');
            $this->form_validation->set_rules('delivery_charge', 'Delivery charge', 'trim|required|numeric|xss_clean');
            $this->form_validation->set_rules('min_amount', 'Minimum amount', 'trim|required|numeric|xss_clean');
            $this->form_validation->set_rules('system_timezone_gmt', 'System GMT timezone', 'trim|required|xss_clean');
            $this->form_validation->set_rules('system_timezone', 'System timezone', 'trim|required|xss_clean');
            $this->form_validation->set_rules('is_version_system_on', 'Version System', 'trim|xss_clean');
            $this->form_validation->set_rules('area_wise_delivery_charge', 'Area Wise Delivery Charges', 'trim|xss_clean');
            $this->form_validation->set_rules('currency', 'Currency', 'trim|required|xss_clean');
            $this->form_validation->set_rules('max_product_return_days', 'Maximum Product Return Day', 'trim|required|numeric|xss_clean');
            $this->form_validation->set_rules('delivery_boy_bonus_percentage', 'Delivery Boy Bonus', 'trim|required|numeric|xss_clean');
            $this->form_validation->set_rules('minimum_cart_amt', 'Minimum Cart Amount', 'trim|required|numeric|xss_clean');
            $this->form_validation->set_rules('low_stock_limit', 'Low stock limit', 'trim|numeric|xss_clean');
            $this->form_validation->set_rules('max_items_cart', 'Max items Allowed In Cart', 'trim|required|numeric|xss_clean');
            $this->form_validation->set_rules('cart_btn_on_list', 'Cart Button on Products List', 'trim|xss_clean');
            $this->form_validation->set_rules('expand_product_images', 'Expand Product Images', 'trim|xss_clean');
            $this->form_validation->set_rules('tax_name', 'Tax Name', 'trim|xss_clean');
            $this->form_validation->set_rules('tax_number', 'Tax Number', 'trim|xss_clean');
            $this->form_validation->set_rules('is_refer_earn_on', 'Refer and Earn system', 'trim|xss_clean');
            $this->form_validation->set_rules('welcome_wallet_balance_on', 'Welcome Wallet Balance', 'trim|xss_clean');
            $this->form_validation->set_rules('logo', 'Logo', 'trim|required|xss_clean', array('required' => 'Logo is required'));
            $this->form_validation->set_rules('favicon', 'Favicon', 'trim|required|xss_clean', array('required' => 'Favicon is required'));
            $this->form_validation->set_rules('supported_locals', 'Supported Locals', 'trim|xss_clean');
            $this->form_validation->set_rules('decimal_point', 'Decimal Point', 'trim|xss_clean');
            $this->form_validation->set_rules('android_app_store_link', 'Android APP store link', 'trim|xss_clean');
            $this->form_validation->set_rules('ios_app_store_link', 'ios APP store link', 'trim|xss_clean');
            $this->form_validation->set_rules('scheme', 'Scheme For APP', 'trim|xss_clean|regex_match[/^[a-zA-Z]+$/]');
            $this->form_validation->set_rules('host', 'Host For APP', 'trim|xss_clean');
            $this->form_validation->set_rules('app_store_id', 'App Store Id', 'trim|numeric|xss_clean');
            $this->form_validation->set_rules('default_country_code', 'Default Country Code', 'trim|xss_clean|regex_match[/^[A-Z]+$/]', array('regex_match' => 'The field may only contain uppercase letters.'));
            if (isset($_POST['single_seller_system']) && !empty($_POST['single_seller_system']) && $_POST['single_seller_system'] == 'on') {

                $this->form_validation->set_rules('single_seller_system_seller_id', 'Single Seller System Seller', 'trim|required|numeric|xss_clean');
            }

            if (isset($_POST['is_customer_app_under_maintenance']) && $_POST['is_customer_app_under_maintenance']) {
                $this->form_validation->set_rules('message_for_customer_app', 'Message for Customer App', 'trim|required|xss_clean');
            }
            if (isset($_POST['is_seller_app_under_maintenance']) && $_POST['is_seller_app_under_maintenance']) {
                $this->form_validation->set_rules('message_for_seller_app', 'Message for Seller App', 'trim|required|xss_clean');
            }
            if (isset($_POST['is_delivery_boy_app_under_maintenance']) && $_POST['is_delivery_boy_app_under_maintenance']) {
                $this->form_validation->set_rules('message_for_delivery_boy_app', 'Message for Delivery Boy App', 'trim|required|xss_clean');
            }
            if (isset($_POST['is_web_under_maintenance']) && $_POST['is_web_under_maintenance']) {
                $this->form_validation->set_rules('message_for_web', 'Message for Web', 'trim|required|xss_clean');
            }
            if (isset($_POST['is_refer_earn_on']) && $_POST['is_refer_earn_on']) {
                $this->form_validation->set_rules('min_refer_earn_order_amount', 'Minimum Refer & Earn Order Amount', 'trim|required|numeric|xss_clean');
                $this->form_validation->set_rules('refer_earn_bonus_for_referal', 'Refer & Earn Bonus For Referal', 'trim|required|numeric|xss_clean');
                $this->form_validation->set_rules('refer_earn_method_for_user', 'Refer Earn method For User', 'trim|required|xss_clean');
                $this->form_validation->set_rules('refer_earn_method_for_referal', 'Refer Earn method For Referal', 'trim|required|xss_clean');
                $this->form_validation->set_rules('max_refer_earn_amount_for_user', 'Maximum Refer & Earn Bonus For User', 'trim|required|xss_clean');
                $this->form_validation->set_rules('refer_earn_bonus_times', 'Refer & Earn Bonus times', 'trim|required|xss_clean');
            }
            if (isset($_POST['welcome_wallet_balance_on']) && $_POST['welcome_wallet_balance_on']) {
                $this->form_validation->set_rules('wallet_balance_amount', 'Welcome Wallet Balance Amount', 'trim|required|numeric|xss_clean');
            }
            if (isset($_POST['refer_earn_method_for_user']) && $_POST['refer_earn_method_for_user'] && $_POST['refer_earn_method_for_user'] == 'percentage') {
                $this->form_validation->set_rules('refer_earn_bonus_for_user', 'Refer & Earn Bonus For User', 'trim|required|numeric|xss_clean|less_than_equal_to[99]');
            }
            if (isset($_POST['refer_earn_method_for_user']) && $_POST['refer_earn_method_for_user'] && $_POST['refer_earn_method_for_user'] == 'amount') {
                $this->form_validation->set_rules('refer_earn_bonus_for_user', 'Refer & Earn Bonus For User', 'trim|required|numeric|xss_clean');
            }
            if (isset($_POST['ai_settings_status']) && $_POST['ai_settings_status']) {
                $this->form_validation->set_rules('ai_provider', 'AI Provider', 'trim|required|xss_clean');
                if ($_POST['ai_provider'] == 'gemini') {
                    $this->form_validation->set_rules('gemini_api_key', 'Gemini API Key', 'trim|required|xss_clean');
                } else if ($_POST['ai_provider'] == 'openrouter') {
                    $this->form_validation->set_rules('openrouter_api_key', 'OpenRouter API Key', 'trim|required|xss_clean');
                }
            }

            if (!$this->form_validation->run()) {
                sendWebJsonResponse(true, strip_tags(validation_errors()));
            } else {

                $fields = [
                    'system_configurations',
                    'system_timezone_gmt',
                    'system_configurations_id',
                    'app_name',
                    'support_number',
                    'support_email',
                    'copyright_details',
                    'logo',
                    'favicon',
                    'current_version',
                    'current_version_ios',
                    'is_version_system_on',
                    'area_wise_delivery_charge',
                    'delivery_charge',
                    'min_amount',
                    'system_timezone',
                    'minimum_cart_amt',
                    'max_items_cart',
                    'low_stock_limit',
                    'max_product_return_days',
                    'delivery_boy_bonus_percentage',
                    'is_delivery_boy_otp_setting_on',
                    'cart_btn_on_list',
                    'tax_name',
                    'tax_number',
                    'google_login',
                    'apple_login',
                    'whatsapp_number',
                    'android_app_store_link',
                    'ios_app_store_link',
                    'scheme',
                    'host',
                    'app_store_id',
                    'default_country_code',
                    'is_refer_earn_on',
                    'min_refer_earn_order_amount',
                    'refer_earn_bonus_times',
                    'refer_earn_method_for_user',
                    'refer_earn_bonus_for_user',
                    'max_refer_earn_amount_for_user',
                    'refer_earn_method_for_referal',
                    'refer_earn_bonus_for_referal',
                    'welcome_wallet_balance_on',
                    'wallet_balance_amount',
                    'pincode_wise_deliverability',
                    'supported_locals',
                    'currency',
                    'decimal_point',
                    'message_for_customer_app',
                    'message_for_seller_app',
                    'message_for_delivery_boy_app',
                    'message_for_web',
                    'city_wise_deliverability',
                    'update_seller_flow',
                    'is_delivery_boy_app_under_maintenance',
                    'is_seller_app_under_maintenance',
                    'is_customer_app_under_maintenance',
                    'is_web_under_maintenance',
                    'is_single_seller_order',
                    'whatsapp_status',
                    'expand_product_images',
                    'single_seller_system',
                    'single_seller_system_seller_id',
                    'ai_settings_status',
                    'ai_provider',
                    'gemini_api_key',
                    'openrouter_api_key'
                ];

                foreach ($fields as $field) {
                    $system_settings[$field] = $this->input->post($field, true) ?? "";
                }
                $system_settings['system_timezone_gmt'] = preg_replace('/\s+/', '', $_POST['system_timezone_gmt']);
                $system_settings['system_timezone_gmt'] = ($_POST['system_timezone_gmt'] == '00:00') ? "+" . $_POST['system_timezone_gmt'] : $_POST['system_timezone_gmt'];


                $this->Setting_model->update_system_setting($system_settings);
                sendWebJsonResponse(false, 'System Setting Updated Successfully');
            }
        } else {
            redirect('admin/login', 'refresh');
        }
    }

    public function web()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            $this->data['main_page'] = FORMS . 'web-settings';
            $settings = get_settings('system_settings', true);
            $this->data['title'] = 'Settings | ' . $settings['app_name'];
            $this->data['meta_description'] = 'Settings  | ' . $settings['app_name'];
            $this->data['web_settings'] = get_settings('web_settings', true);
            $this->data['logo'] = get_settings('web_logo');
            $this->data['favicon'] = get_settings('web_favicon');
            $this->load->view('admin/template', $this->data);
        } else {
            redirect('admin/login', 'refresh');
        }
    }

    public function update_web_settings()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            if (print_msg(!has_permissions('update', 'settings'), PERMISSION_ERROR_MSG, 'settings')) {
                return false;
            }
            if (defined('SEMI_DEMO_MODE') && SEMI_DEMO_MODE == 0) {
                $this->response['error'] = true;
                $this->response['message'] = SEMI_DEMO_MODE_MSG;
                echo json_encode($this->response);
                return false;
                exit();
            }
            $this->form_validation->set_rules('site_title', 'Site Title', 'trim|required|xss_clean');
            $this->form_validation->set_rules('support_number', 'Support number', 'trim|required|numeric|xss_clean');
            $this->form_validation->set_rules('support_email', 'Support Email', 'trim|required|xss_clean|valid_email');
            if (!$this->form_validation->run()) {
                sendWebJsonResponse(true, strip_tags(validation_errors()));
            } else {
                $this->Setting_model->update_web_setting($this->input->post(null, true));
                sendWebJsonResponse(false, 'Web Settings Updated Successfully!');
            }
        } else {
            redirect('admin/login', 'refresh');
        }
    }
    public function get_themes()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            $this->Setting_model->get_theme_list();
        } else {
            redirect('admin/login', 'refresh');
        }
    }

    public function set_default_theme()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            if (defined('ALLOW_MODIFICATION') && ALLOW_MODIFICATION == 0) {
                sendWebJsonResponse(true, DEMO_VERSION_MSG);
            }
            if (print_msg(!has_permissions('update', 'settings'), PERMISSION_ERROR_MSG, 'settings')) {
                return false;
            }
            $this->form_validation->set_rules('theme_id', 'Theme', 'trim|required|xss_clean|numeric');
            if (!$this->form_validation->run()) {
                sendWebJsonResponse(true, strip_tags(validation_errors()));
            }
            $theme_id = $this->input->post('theme_id', true);
            $theme = $this->db->where('id', $theme_id)->get('themes')->row_array();
            if (empty($theme)) {
                sendWebJsonResponse(true, 'No theme found.');
            }

            if ($theme['status'] == 0) {
                sendWebJsonResponse(true, 'You can not set Inactive theme as default.');
            }
            $this->db->trans_start();

            $this->db->set('is_default', 0);
            $this->db->update('themes');

            $this->db->set('is_default', 1);
            $this->db->where('id', $theme_id)->update('themes');

            $this->db->trans_complete();
            $error = true;
            if ($this->db->trans_status() === true) {
                $error = false;
            }

            sendWebJsonResponse($error, 'Default Theme Updated.');
        } else {
            redirect('admin/login', 'refresh');
        }
    }

    public function update_seller_flow()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {

            if (isset($_POST['update_seller_flow']) && !empty($_POST['update_seller_flow'])) {
                $shipping_data = get_settings('shipping_method', true);
                if ($shipping_data['pincode_wise_deliverability'] == '1') {
                    $sellers_data = fetch_details('seller_data', ['serviceable_zipcodes' => NULL], 'id,serviceable_zipcodes,serviceable_cities');
                    $has_error = false;

                    foreach ($sellers_data as $seller_data) {
                        if (empty($seller_data['serviceable_zipcodes'])) {
                            $has_error = true; // Set the flag to true if any seller has empty serviceable_zipcodes
                            break; // Exit the loop early as we only need one error response
                        }
                    }

                    // Check if any error was found
                    if ($has_error) {
                        sendWebJsonResponse(true, 'Please add serviceable zipcodes for all sellers.');
                    } else {
                        sendWebJsonResponse(false, 'serviceable zipcodes already added all sellers.');
                    }
                } elseif ($shipping_data['city_wise_deliverability'] == '1') {
                    $sellers_data = fetch_details('seller_data', ['serviceable_cities' => NULL], 'id,serviceable_zipcodes,serviceable_cities');
                    $has_error = false;

                    foreach ($sellers_data as $seller_data) {
                        if (empty($seller_data['serviceable_cities'])) {
                            $has_error = true; // Set the flag to true if any seller has empty serviceable_zipcodes
                            break; // Exit the loop early as we only need one error response
                        }
                    }
                    // Check if any error was found
                    if ($has_error) {
                        sendWebJsonResponse(true, 'Please add serviceable cities for all sellers.');
                    } else {
                        sendWebJsonResponse(false, 'Serviceable Cities already added for all sellers.');
                    }
                }
            }
            die;
        } else {
            redirect('admin/login', 'refresh');
        }
    }


    public function manage_csrf_excludes()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            $this->load->helper('file');

            if ($this->input->method() === 'post') {
                $new_uri = trim($this->input->post('uri', TRUE));

                if (empty($new_uri)) {
                    $this->session->set_flashdata('error', 'URI cannot be empty.');
                    redirect('admin/setting/manage_csrf_excludes');
                }

                // Allow only safe characters (including regex specials)
                if (!preg_match('#^[a-zA-Z0-9/_\-\[\]\+\*\?\.]+$#', $new_uri)) {
                    $this->session->set_flashdata('error', 'Invalid characters in URI.');
                    redirect('admin/setting/manage_csrf_excludes');
                }

                $config_file = APPPATH . 'config/config.php';

                if (!is_writable($config_file)) {
                    $this->session->set_flashdata('error', 'config.php is not writable. Check file permissions.');
                    redirect('admin/setting/manage_csrf_excludes');
                }

                $content = file_get_contents($config_file);

                $pattern = "/\\\$config\['csrf_exclude_uris'\]\s*=\s*array\(\s*(.*?)\s*\);/s";

                if (!preg_match($pattern, $content, $matches)) {
                    $this->session->set_flashdata('error', 'Could not find csrf_exclude_uris array in config file.');
                    redirect('admin/setting/manage_csrf_excludes');
                }

                $array_content = $matches[1];

                // Extract existing URIs
                preg_match_all("/'([^'\\\\]*(?:\\\\.[^'\\\\]*)*)'/", $array_content, $uri_matches);
                $existing_uris = $uri_matches[1];

                if (in_array($new_uri, $existing_uris)) {
                    $this->session->set_flashdata('error', 'This URI is already in the exclude list.');
                    redirect('admin/setting/manage_csrf_excludes');
                }

                // Add comma if needed before new entry
                $lines = array_filter(array_map('trim', explode("\n", $array_content)));
                $last_line = end($lines);
                $add_comma = !empty($last_line) && substr($last_line, -1) !== ',';

                $new_line = "    '" . $new_uri . "'" . ($add_comma ? ',' : '') . "\n";

                $new_array_content = $array_content . ",\n" . $new_line;

                $new_definition = "\$config['csrf_exclude_uris'] = array(\n" . $new_array_content . "    );";

                $new_content = preg_replace($pattern, $new_definition, $content);

                if (write_file($config_file, $new_content)) {
                    $this->session->set_flashdata('success', 'URI "' . htmlspecialchars($new_uri) . '" added successfully to CSRF exclude list.');
                } else {
                    $this->session->set_flashdata('error', 'Failed to write to config file.');
                }

                redirect('admin/setting/manage_csrf_excludes');
            }

            $this->data['title'] = 'Manage CSRF Excluded URIs';
            $this->data['main_page'] = 'forms/manage_csrf_excludes';
            $this->load->view('admin/template', $this->data);
        } else {
            redirect('admin/login', 'refresh');
        }
    }
}
