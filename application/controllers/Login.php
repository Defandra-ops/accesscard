<?php
//defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    function __construct()
    {

        parent::__construct();
        if ($this->session->userdata('logged_in')) {
            redirect(base_url() . '', 'refresh');
        }
        $this->load->helper(array('form', 'url'));
        $this->load->model(array('MAuth'));
        $this->load->library('form_validation');
    }
    public function index()
    {
        // $this->form_validation->set_rules('confirmCaptcha','security code','callback_check_captcha');

        $this->form_validation->set_rules('username', 'Username', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|callback__check_verifyuser');
        $notif = false;

        //$x = substr(sha1(md5(sha1(('12345678')))),5,17);
        //echo $x; 

        if ($this->form_validation->run()) {
            echo "benar";
            redirect(base_url() . 'auth/dashboard', 'refresh');
    } else if ($_SERVER['REQUEST_METHOD']==='POST') {
           
            if (form_error('username') || form_error('password')) {
                $this->session->set_flashdata('failed', validation_errors());
                $this->session->set_flashdata('reset_username', true); 
            }
          redirect(base_url('login'));
        }
        $this->load->view('login');
    }

    public function _check_verifyuser()
    {
        // echo "cek";

        if (!$this->MAuth->verifyuser($this->input->post('username'), $this->input->post('password')) and !validation_errors()) {
            $this->form_validation->set_message('_check_verifyuser', 'Username or Password Salah.');
            return false;
        }
        return true;
    }
}
