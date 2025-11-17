<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Groupuser extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url('login'), 'refresh');
        }

        $this->load->model(array('MGroupuser', 'MMenu'));
    }

    public function index()
    {
        $data['result'] = $this->MGroupuser->get_all_groups();
        $this->load->view('auth/groupuser_index', $data);
    }

    public function view($id)
    {
        $group = $this->MGroupuser->get_group($id);

    
        $data['group'] = $group;
        $data['group_name'] = isset($group['title']) ? $group['title'] : 'Unknown';
        $data['result'] = $this->MGroupuser->get_menu_by_group($id);
        $data['checked_menu_ids'] = $this->MGroupuser->get_checked_menu($id); 
    
        $this->load->view('auth/groupuser_view_index', $data);
    }
    

    public function saveMenu()
    {
        $group_id = $this->input->post('group_id');
        $menu_ids = $this->input->post('menu_ids'); 

        if (!$group_id) {
            $this->session->set_flashdata('error', 'Group ID tidak ditemukan.');
            redirect(base_url('auth/groupuser', 'refresh'));
            return;
        }
        $this->load->model('MGroupuser');
        $this->MGroupuser->update_group_menu($group_id, $menu_ids);

        $this->session->set_flashdata('msg', 'Akses menu berhasil diperbarui.');
        redirect(base_url('auth/groupuser/view/' . $group_id));
    }

    public function add()
    {
        if ($this->session->userdata('group_id') != 1) {
            show_error('Unauthorized access.', 403);
            return;
        }

        $title = $this->input->post('title');
        $description = $this->input->post('description');

        if (empty($title) || empty($description)) {
            $this->session->set_flashdata('failed', 'Title dan Description harus diisi.');
            redirect('auth/groupuser', 'refresh');
            return;
        }


        $data = [
            'title' => $title,
            'description' => $description
        ];

        $inserted = $this->MGroupuser->insert_group($data);

        if ($inserted) {
            $this->session->set_flashdata('msg', 'Group user berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('failed', 'Terjadi kesalahan saat menyimpan data.');
        }

        redirect('auth/groupuser', 'refresh');
    }

    public function delete()
    {
        if ($this->session->userdata('group_id') != 1) {
            show_error('Unauthorized access', 403);
            return;
        }
    
        $id = $this->input->post('id', true); 
    
        if (!$id) {
            $this->session->set_flashdata('error', 'ID group user tidak ditemukan.');
            redirect('auth/groupuser', 'refresh');
            return;
        }
    
        $deleted = $this->MGroupuser->delete_group($id);
    
        if ($deleted) {
            $this->session->set_flashdata('msg', 'Group user berhasil dihapus.');
        } else {
            $this->session->set_flashdata('failed', 'Gagal menghapus group user.');
        }
    
        redirect('auth/groupuser', 'refresh');
    }
    
}


    
    
    


