<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url('login'), 'refresh');
        }

        date_default_timezone_set('Asia/Jakarta');

        $this->load->model(array('MUser', 'MMenu'));
    }

    public function index()
    {
        $data = [
            'title'  => 'Daftar User',
            'result' => $this->MUser->getAllUsers(),
            'groups' => $this->MUser->getGroups()
        ];
        $this->load->view('auth/user_index', $data);
    }

  
    public function add()
    {
    $data = [
        'groups' => $this->MUser->getGroups()  
    ];
    $this->load->view('auth/user_add', $data);
    }


    public function save()
    {
        if ($this->input->method() !== 'post') {
            redirect('auth/user/add', 'refresh');
        }

        $group_id = (int)$this->input->post('group_id', true);
        $group = $this->MUser->db->get_where('groups', ['id' => $group_id])->row_array();
        $title = $group ? $group['title'] : '';

        $pw = $this->input->post('password', true);
        $hashed_password = substr(sha1(md5(sha1($pw))), 5, 17);

        $data = [
            'username'     => $this->input->post('username', true),
            'name'         => $this->input->post('username', true),
            'title'        => $title,
            'titlea'       => $title,
            'email'        => $this->input->post('email', true),
            'password'     => $hashed_password,
            'group_id'     => $group_id,
            'warehouse_id' => 0,
            'last_login'   => '0000-00-00 00:00:00',
            'created'      => date('Y-m-d H:i:s'),
            'createdby'    => $this->session->userdata('username') ?? 'SYSTEM',
            'status'       => 'active',
            'active'       => 0,
            'approval'     => 0,
            'approval_dept'=> 0,
            'karyawan_id'  => 0,
            'dept_id'      => 0
        ];

       if ($this->MUser->addUser($data)) {
        $this->session->set_flashdata('msg', 'User berhasil ditambahkan.');
    
        } else {
            $this->session->set_flashdata('failed', 'Gagal menambahkan user.');
        
        }
            redirect('auth/user', 'refresh');
    }

    public function edit()
    {
        $user = $this->MUser->getUser($id);
        if (!$user) show_404();

        $data = [
            'title' => 'Edit User',
            'user'  => $user,
            'groups'=> $this->MUser->getGroups()
        ];

        $this->load->view('auth/user', $data);
    }

    public function update()
    {
    $id = $this->input->post('id');

    $group_id = (int)$this->input->post('group_id', true);
    $group = $this->MUser->db->get_where('groups', ['id' => $group_id])->row_array();
    $title = $group ? $group['title'] : '';

    $data = [
        'username' => $this->input->post('username', true),
        'title'    => $title,
        'titlea'   => $title,
        'email'    => $this->input->post('email', true),
        'group_id' => $group_id
        
        ];

        if ($this->input->post('password')) {
            $pw = $this->input->post('password', true);
            $data['password'] = substr(sha1(md5(sha1($pw))), 5, 17);
            //password_hash($this->input->post('password', true), PASSWORD_DEFAULT);
        }
        
        if ($this->MUser->updateUser($id, $data)) {
            $this->session->set_flashdata('msg', 'User berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('failed', 'User gagal diperbarui.');
        }
        
        redirect('auth/user', 'refresh');

    }

    public function delete($id = null)
    {
        if (!$id) $id = $this->input->post('id');
        if (!$id) show_404();

        $this->MUser->deleteUser($id);
        $this->session->set_flashdata('msg', 'User berhasil dihapus.');
        redirect('auth/user', 'refresh');
    }
}
