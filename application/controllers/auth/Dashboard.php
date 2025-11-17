<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url() . 'login', 'refresh');
        }

        $this->load->model(array('MMenu', 'MDashboard'));
    }

    public function index()
{
    $data['tenant_count'] = $this->MDashboard->count_tenant();
    $data['card_count'] = $this->MDashboard->count_card();
    $data['device_count'] = $this->MDashboard->count_device();
    $data['today_success'] = $this->MDashboard->count_today_success();
    $data['today_failed'] = $this->MDashboard->count_today_failed();
    $data['frequent_device_report'] = $this->MDashboard->get_frequent_devices();
    $data['daily_device_activity'] = $this->MDashboard->get_daily_device();
    $data['result'] = $this->MDashboard->getReport();
    $data['result_failed'] = $this->MDashboard->getReportFailed();


    $data['totalBerhasil'] = 0;
    if (!empty($data['result'])) {
        foreach ($data['result'] as $row) {
            if ($row['status'] == 1) {
                $data['totalBerhasil']++;
            }
        }
        $data['lastDate'] = $data['result'][0]['datetime'];
    } else {
        $data['lastDate'] = date('Y-m-d');
    }

    $this->load->view('auth/dashboard_index', $data);
}


public function get_realtime_dashboard()
    {
        $start = $this->input->get('start') ?? date('Y-m-d', strtotime('-7 days'));
        $end = $this->input->get('end') ?? date('Y-m-d');

        $data = [
            'tenant_count' => $this->MDashboard->count_tenant(),
            'card_count' => $this->MDashboard->count_card(),
            'device_count' => $this->MDashboard->count_device(),
            'today_success' => $this->MDashboard->count_today_success(),
            'today_failed' => $this->MDashboard->count_today_failed(),
            'frequent_devices' => $this->MDashboard->get_frequent_devices(),
            'daily_device_activity' => $this->MDashboard->get_filtered_daily($start, $end),
            'result' => $this->MDashboard->getReport(),
            'result_failed' => $this->MDashboard->getReportFailed()
        ];
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

  
}
