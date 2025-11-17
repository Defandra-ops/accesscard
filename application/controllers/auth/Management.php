<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Management extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model(array('MManagement'));
    }


public function index()
{
    $data['result'] = $this->MManagement->getAllDevice();
    $this->load->view('auth/management_index', $data);
}
public function getDevice()
    {
        $devices = $this->MManagement->getAllDevice();
        echo json_encode($devices);
    }

}