<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Device extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url() . 'login', 'refresh');
        }
        $this->load->model(array('MDevice', 'MMenu'));
    }

    public function index()
    {
       // $this->session->set_flashdata('msg', 'berhasil');
        $data['result'] = $this->MDevice->getAllDevices();
        $this->load->view('auth/device_index', $data);
    }

    public function add()
    {
        $this->load->view('auth/device_add');
    }

    public function save()
    {
    $device_name = $this->input->post('device_name');
    $position = $this->input->post('position');
    $ip = $this->input->post('ip');
    $detail = $this->input->post('detail');
  

    $data = [
        'device' => $device_name,
        'ip' => $ip,
        'lokasi' => $position,
        'detail' => $detail,
        'status' => 1
    ];

    if ($this->MDevice->insertDevice($data)) {
        $this->session->set_flashdata('msg', 'Device berhasil ditambahkan.');
    } else {
        $this->session->set_flashdata('failed', 'Gagal Menambahkan device.');
    }

    redirect('auth/device', 'refresh');
    }
    

    public function update()
    {
        $id = $this->input->post('id');
        $device_name = $this->input->post('device_name');
        $device_ip = $this->input->post('device_ip');
        $device_location = $this->input->post('device_location');
        $device_status = $this->input->post('device_status');
        $device_detail = $this->input->post('device_detail');

        $status = $this->MDevice->updateDevice($id, $device_name, $device_ip, $device_location, $device_status, $device_detail);

        if($status){
            $this->session->set_flashdata('msg', 'Device berhasil diupdate.');
        }else{
            $this->session->set_flashdata('failed', 'Device gagal diperbarui.');
        }
    
        redirect('auth/device', 'refresh');
    }

    public function delete()
    {
    $id = $this->input->post('id'); 

    if ($id) {
        $result = $this->MDevice->deleteDevice($id);
        if ($result) {
            $this->session->set_flashdata('msg', 'Device berhasil dihapus.');
        } else {
            $this->session->set_flashdata('failed', 'Device gagal dihapus atau tidak ditemukan.');
        }
    } else {
        $this->session->set_flashdata('failed', 'device tidak ditemukan.');
    }

    redirect('auth/device', 'refresh');
    }

    // Mengecek status perangkat
    public function status()
    {
        $ip = $this->input->get('ip');

        if (!$ip) {
            echo "IP tidak ditemukan";
            return;
        }

        exec("ping -n 1" . $ip, $output, $result);

        echo ($result == 0) ? "Sukses" : "Gagal";
    }

}