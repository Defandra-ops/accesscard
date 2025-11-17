<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Report extends CI_Controller
{

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     * 		http://example.com/index.php/welcome
     *	- or -
     * 		http://example.com/index.php/welcome/index
     *	- or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see https://codeigniter.com/userguide3/general/urls.html
     */
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url() . 'login', 'refresh');
        }
        $this->load->model(array('MReport', 'MMenu'));
    }
    public function index()
    {

        $data['result'] = $this->MReport->getReport();
        $this->load->view('auth/report_index', $data);
    }

    public function export_pdf()
    {
    $start = $this->input->get('start');
    $end = $this->input->get('end');
    $status = $this->input->get('status');

    $this->load->model('MReport');

    if (!empty($start) && !empty($end)) {
        $data['result'] = $this->MReport->getFilteredReport($start, $end, $status);
    } else {
        $data['result'] = $this->MReport->getData($status); 
    }

    $data['start'] = $start;
    $data['end'] = $end;
    $data['status'] = $status;
    
    $this->load->view('auth/export_pdf', $data);
    }

    
    public function export_excell()
    {
    $start = $this->input->get('start');
    $end = $this->input->get('end');
    $status = $this->input->get('status');
    
    $this->load->model('MReport');

    if (!empty($start) && !empty($end)) {
        $data['result'] = $this->MReport->getFilteredReport($start, $end, $status);
    } else {
        $data['result'] = $this->MReport->getData($status);
    }

    $filename = ($status == '1') ? 'report_success.xls' : 'report_failed.xls';
    $data['start'] = $start;
    $data['end'] = $end;
    $data['status'] = $status;

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Pragma: no-cache");
    header("Expires: 0");

    $this->load->view('auth/export_excell', $data);
    }

    public function get_filtered_report()
    {
        $start = $this->input->get('start');
        $end = $this->input->get('end');
        $status = $this->input->get('status');
    
        if (!$start || !$end) {
            echo json_encode([]);
            return;
        }
        $data['status'] = $status;
        $this->load->model('MReport');
        $data = $this->MReport->getFilteredReport($start, $end, $status);
        echo json_encode($data);
    }


}