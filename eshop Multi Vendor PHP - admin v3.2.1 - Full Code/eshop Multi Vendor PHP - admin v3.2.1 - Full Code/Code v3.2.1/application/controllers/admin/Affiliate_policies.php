<?php
defined('BASEPATH') or exit('No direct script access allowed');


class Affiliate_policies extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'language', 'timezone_helper']);
        $this->load->model('Setting_model');
    }

    public function index()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            $this->data['main_page'] = AFFILIATE . 'privacy-policy';
            $settings = get_settings('system_settings', true);
            $this->data['title'] = 'Affiliate Privacy Policy | ' . $settings['app_name'];
            $this->data['meta_description'] = 'Affiliate Privacy Policy | ' . $settings['app_name'];
            $this->data['privacy_policy'] = get_settings('affiliate_privacy_policy');
            $this->data['terms_n_condition'] = get_settings('affiliate_terms_conditions');
            $this->load->view('admin/template', $this->data);
        } else {
            redirect('admin/login', 'refresh');
        }
    }


    public function update_privacy_policy_settings()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            if (print_msg(!has_permissions('update', 'privacy_policy'), PERMISSION_ERROR_MSG, 'privacy_policy')) {
                return false;
            }

            $this->form_validation->set_rules('terms_n_conditions_input_description', 'Terms and Condition Description', 'trim|required');
            $this->form_validation->set_rules('privacy_policy_input_description', 'Privacy Policy Description', 'trim|required');

            if (!$this->form_validation->run()) {
                sendWebJsonResponse(true, strip_tags(validation_errors()));

            } else {
                $privacy_policy_input_description['privacy_policy_input_description'] = $this->input->post('privacy_policy_input_description', false);
                $terms_n_conditions_input_description['terms_n_conditions_input_description'] = $this->input->post('terms_n_conditions_input_description', false);

                if (empty($privacy_policy_input_description['privacy_policy_input_description']) || empty($terms_n_conditions_input_description['terms_n_conditions_input_description'])) {
                    sendWebJsonResponse(true, 'Both Privacy Policy and Terms & Conditions are required');
                    return;
                }

                $this->Setting_model->update_affiliate_privacy_policy($privacy_policy_input_description);
                $this->Setting_model->update_affiliate_terms_n_condtions($terms_n_conditions_input_description);
                sendWebJsonResponse(false, 'Affiliate Privacy Policy & Terms and Conditions Updated Successfully');
            }
        } else {
            redirect('admin/login', 'refresh');
        }
    }

    public function privacy_policy_page()
    {
        $settings = get_settings('system_settings', true);
        $this->data['title'] = 'Privacy Policy | ' . $settings['app_name'];
        $this->data['meta_description'] = 'Privacy Policy | ' . $settings['app_name'];
        $this->data['privacy_policy'] = get_settings('affiliate_privacy_policy');
        $this->load->view('admin/pages/affiliate/view-privacy-policy', $this->data);
    }

    public function terms_and_conditions_page()
    {
        $settings = get_settings('system_settings', true);
        $this->data['title'] = 'Terms & Conditions | ' . $settings['app_name'];
        $this->data['meta_description'] = 'Terms & Conditions | ' . $settings['app_name'];
        $this->data['terms_and_conditions'] = get_settings('affiliate_terms_conditions');
        $this->load->view('admin/pages/affiliate/terms-and-conditions', $this->data);
    }
}
