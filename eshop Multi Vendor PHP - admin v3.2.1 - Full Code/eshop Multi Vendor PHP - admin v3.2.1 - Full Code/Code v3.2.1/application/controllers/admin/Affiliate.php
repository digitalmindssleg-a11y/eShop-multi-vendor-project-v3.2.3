<?php
defined('BASEPATH') or exit('No direct script access allowed');


class Affiliate extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'language', 'timezone_helper']);
        $this->load->model(['Setting_model', 'Home_model', 'affiliate_model']);

    }

    public function index()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            $this->data['main_page'] = AFFILIATE . 'dashboard';
            $settings = get_settings('system_settings', true);
            $this->data['title'] = 'Affiliate Dashboard | ' . $settings['app_name'];
            $this->data['meta_description'] = 'Affiliate Dashboard | ' . $settings['app_name'];
            $this->data['currency'] = get_settings('currency');

            // Get affiliate statistics
            $this->data['total_affiliates'] = $this->affiliate_model->count_affiliates();
            $this->data['active_affiliates'] = $this->affiliate_model->count_active_affiliates();
            $this->data['total_commission_earned'] = $this->affiliate_model->get_total_commission_earned();
            $this->data['pending_commission'] = $this->affiliate_model->get_pending_commission();
            $this->data['conversion_rate'] = $this->affiliate_model->get_conversion_rate();
            $this->data['total_sales'] = $this->affiliate_model->get_total_sales();
            $this->data['revenue'] = $this->affiliate_model->get_revenue();
            $this->data['new_clients'] = $this->affiliate_model->get_new_clients();
            $this->data['active_subscriptions'] = $this->affiliate_model->get_active_subscriptions();
            $this->data['total_orders'] = $this->affiliate_model->count_orders_by_affiliate();

            // Get chart data
            $this->data['sales_chart_data'] = $this->affiliate_model->get_sales_chart_data();
            $this->data['revenue_chart_data'] = $this->affiliate_model->get_revenue_chart_data();
            $this->data['clients_chart_data'] = $this->affiliate_model->get_clients_chart_data();
            $this->data['commissions_chart_data'] = $this->affiliate_model->get_commissions_chart_data();

            // Legacy data for backward compatibility
            $this->data['order_counter'] = $this->affiliate_model->count_orders_by_affiliate();
            $this->data['user_counter'] = $this->affiliate_model->count_affiliate_users();
            $this->data['admin_earnings_via_affiliate'] = $this->affiliate_model->total_admin_earnings_via_affiliate($type = 'admin');

            $this->load->view('admin/template', $this->data);
        } else {
            redirect('admin/login', 'refresh');
        }
    }

    public function fetch_sales()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            $sales = [];

            $current_year = date('Y');
            $current_month = date('m');

            // --- Month-wise sales for LAST 12 MONTHS (not just current year) ---
            $all_months = [
                'Jan' => 0,
                'Feb' => 0,
                'Mar' => 0,
                'Apr' => 0,
                'May' => 0,
                'Jun' => 0,
                'Jul' => 0,
                'Aug' => 0,
                'Sep' => 0,
                'Oct' => 0,
                'Nov' => 0,
                'Dec' => 0
            ];

            $month_res = $this->db->select('SUM(amount) AS total_sale, DATE_FORMAT(created_at,"%b") AS month_name')
                ->where('created_at >=', date('Y-m-01', strtotime('-11 months')))
                ->where('reference_type', 'order')
                ->where('type', 'credit')
                ->group_by('MONTH(created_at)')
                ->order_by('MONTH(created_at)')
                ->get('affiliate_wallet_transactions')->result_array();

            // Update the all_months array with sales data
            foreach ($month_res as $sale) {
                if (isset($all_months[$sale['month_name']])) {
                    $all_months[$sale['month_name']] = (float) $sale['total_sale'];
                }
            }

            // Format the data for the final response
            $month_wise_sales = [
                'total_sale' => array_values($all_months),
                'month_name' => array_keys($all_months)
            ];
            $sales[0] = $month_wise_sales;

            // --- Week-wise sales for current year (current week only) ---
            $all_days = [
                'Sunday' => 0,
                'Monday' => 0,
                'Tuesday' => 0,
                'Wednesday' => 0,
                'Thursday' => 0,
                'Friday' => 0,
                'Saturday' => 0
            ];

            $d = strtotime("today");
            $start_week = strtotime("last sunday midnight", $d);
            $end_week = strtotime("next saturday", $d);
            $start = date("Y-m-d", $start_week);
            $end = date("Y-m-d", $end_week);

            $week_res = $this->db->select("DATE_FORMAT(created_at, '%Y-%m-%d') as date, SUM(amount) as total_sale")
                ->where('reference_type', 'order')
                ->where('type', 'credit')
                ->where("date(created_at) >= '$start' and date(created_at) <= '$end'")
                ->group_by('DAY(created_at)')
                ->get('affiliate_wallet_transactions')->result_array();



            foreach ($week_res as $sale) {
                // Convert the 'date' field to a timestamp to get the day of the week
                $day_name = date('l', strtotime($sale['date'])); // 'l' gives the full day name (Monday, Tuesday, etc.)

                // Add the sales total to the correct day
                if (isset($all_days[$day_name])) {
                    $all_days[$day_name] = (float) $sale['total_sale'];
                }
            }

            // Format the data for the final response
            $week_wise_sales = [
                'total_sale' => array_values($all_days),  // Get just the sales figures
                'week' => array_keys($all_days)       // Get just the day names
            ];
            $sales[1] = $week_wise_sales;

            $day_res = $this->db->select("DAY(created_at) as date, SUM(amount) as total_sale")
                ->where('reference_type', 'order')
                ->where('type', 'credit')
                ->where('created_at >= DATE_SUB(CURDATE(), INTERVAL 29 DAY)')
                ->group_by('DAY(created_at)')
                ->get('affiliate_wallet_transactions')->result_array();

            $all_days = array_fill(0, 30, 0);

            foreach ($day_res as $sale) {
                $day_of_month = (int) $sale['date'];
                if ($day_of_month > 0 && $day_of_month <= 30) {
                    $all_days[$day_of_month - 1] = (float) $sale['total_sale'];
                }
            }

            $day_wise_sales = [
                'total_sale' => $all_days,
                'day' => range(1, 30)
            ];
            $sales[2] = $day_wise_sales;

            print_r(json_encode($sales));
        } else {
            redirect('admin/login', 'refresh');
        }
    }

    public function most_selling_affiliate_categories()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            $res = $this->db->select('c.name as category,count(at.category_id) as sales')
                ->where('usage_count !=', 0)
                ->join(' categories c ', ' at.category_id=c.id ')
                ->group_by('at.category_id')->get('affiliate_tracking at')->result_array();
            $response['category'] = array_column($res, 'category');
            $response['sales'] = array_column($res, 'sales');
            print_R(json_encode($response));
        } else {
            redirect('admin/login', 'refresh');
        }
    }
}
