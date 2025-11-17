<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Reader extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url('login'), 'refresh');
        }

        $this->load->model(['MReader', 'MMenu']);
    }

    public function index()
    {
        $data = [
            'title'  => 'Daftar Reader',
            'result' => $this->MReader->getReader()
        ];

        $this->load->view('auth/reader_index', $data);
    }

    public function add()
    {
        $this->load->view('auth/reader_add');
    }
    
    public function edit($id)
    {
        $reader = $this->MReader->getReader($id);
        if (!$reader) {
            show_404();
        }

        $data = [
            'title'  => 'Edit Reader',
            'reader' => $reader
        ];

        $this->load->view('auth/reader_edit', $data);
    }

    public function save()
{
    $data = [
        'name'   => $this->input->post('name'),
        'ip'     => $this->input->post('ip'),
        'status' => $this->input->post('status')
    ];

    $this->MReader->addReader($data);

    $this->session->set_flashdata('msg', 'Reader berhasil ditambahkan.');
    redirect('auth/reader', 'refresh');
}


    public function update()
    {
        $id = $this->input->post('id');
        $data = [
            'name'   => $this->input->post('name', true),
            'ip'     => $this->input->post('ip', true),
            'status' => $this->input->post('status', true)
        ];
        if ($this->MReader->updateReader($id, $data)) {
            $this->session->set_flashdata('msg', 'Reader berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('failed', 'Reader gagal diperbarui.');
        }

        redirect('auth/reader', 'refresh');
    }

    public function delete($id = null)
    {
    if (!$id) {
        $id = $this->input->post('id');
    }

    if (!$id) {
        $this->session->set_flashdata('failed', 'Gagal menghapus reader: ID tidak valid.');
        redirect('auth/reader', 'refresh');
        return;
    }

    $status = $this->MReader->deleteReader($id);

    if ($status) {
        $this->session->set_flashdata('msg', 'Reader berhasil dihapus.');
    } else {
        $this->session->set_flashdata('failed', 'Reader gagal dihapus. Mungkin data tidak ditemukan atau terjadi kesalahan.');
    }

    redirect('auth/reader', 'refresh');
    }

    public function getNumber()
    {
        $ip = $this->MReader->getIp();
        if (!$ip) {
            echo 'IP tidak ditemukan';
            return;
        }

        $url = 'http://' . $ip;

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CUSTOMREQUEST  => 'GET'
        ]);

        $response = curl_exec($curl);
        curl_close($curl);
        echo $response;
    }

    public function status()
    {
        $ip = $this->MReader->getIp();
        if (!$ip) {
            echo "IP tidak ditemukan";
            return;
        }

        exec("ping -c 1 " . escapeshellarg($ip), $output, $result);
        echo ($result == 0) ? "Sukses" : "Gagal";
    }
}
