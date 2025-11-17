<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Groupcard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url('login'), 'refresh');
        }

        $this->load->model([
            'MGroup',
            'MMenu',
            'MDevice',
            'MCard'
        ]);
    }

    public function index()
    {
        $rData = $this->MGroup->getGroup();

        $data['result'] = $rData["data1"];    
        $data['item'] = $rData["data2"];      
        $data['devices'] = $this->MDevice->getAllDevices();

        $this->load->view('auth/group_index', $data);
    }

    public function add()
{
    $actionType = $this->input->post('action_type');
    //log_message('debug', 'Groupcard add action: ' . $actionType);

    if ($actionType === 'tower') {
       
        $towerName = $this->input->post('tower_name');
        if (!empty($towerName)) {
           if ($this->MGroup->insertTower($towerName)) {
           
               $this->session->set_flashdata('msg', "Tower berhasil ditambahkan");
                 redirect('auth/groupcard');
            } else {
                $this->session->set_flashdata('failed', 'Gagal Menambahkan Tower.');
            }

        } else {
            $this->session->set_flashdata('failed', 'Tower name is required.');
        }
    
    } elseif ($actionType === 'device') {
        $deviceId = $this->input->post('device_id');
        $towerId = $this->input->post('tower_id');
    
        if (!empty($deviceId) && !empty($towerId)) 
    
            $tower = $this->MGroup->getTower($towerId);
            $towerName = $tower ? $tower->name : 'Tidak diketahui';
    
            if ($this->MGroup->insertGroupDetail($deviceId, $towerId)) {
                $this->session->set_flashdata('msg', "Device berhasil ditambahkan ke {$towerName}");
            } else {
                $this->session->set_flashdata('failed', 'Gagal menambahkan device ke tower.');
            }
        } else {
            $this->session->set_flashdata('failed', 'Device dan Tower harus dipilih.');
        }
    

    redirect('auth/groupcard', 'refresh');
    }

    public function delete()
    {
        $id = $this->input->post('id');

        if ($id) {

            $groupDetail = $this->MGroup->getGroupDetail($id);
            if ($groupDetail) {
                $tower = $this->MGroup->getTower($groupDetail->id_group);
                $towerName = $tower ? $tower->name : 'Tidak diketahui';

                if ($this->MGroup->deleteGroupDetail($id)) {
                    $this->session->set_flashdata('msg', "Device berhasil dihapus dari tower {$towerName}");
                } else {
                    $this->session->set_flashdata('failed', 'Gagal menghapus device.');
                }
            } else {
                $this->session->set_flashdata('failed', 'Data tidak ditemukan.');
            }
        } else {
            $this->session->set_flashdata('failed', 'Permintaan tidak valid.');
        }

        redirect('auth/groupcard', 'refresh');
    }

    public function edit()
    {
        $tower_id = $this->input->post('tower_id');
        $new_name = $this->input->post('new_tower'); 

        if (empty($tower_id) || empty($new_name)) {
            $this->session->set_flashdata('error', 'Tower baru wajib diisi.');
            return redirect('auth/groupcard');
        }

        $this->load->model('MGroup');
        $updated = $this->MGroup->updateTower($tower_id, $new_name);

            if ($updated) {
                $this->session->set_flashdata('msg', 'Nama tower berhasil diubah.');
            } else {
                $this->session->set_flashdata('failed', 'Gagal mengubah nama tower.');
            }

        return redirect('auth/groupcard');
    }

     public function checkTowerName()
    {
        $towerName = $this->input->post('tower_name', true);
        $towerName = trim($towerName);

        $this->load->model('MGroup');
        $exists = $this->MGroup->towerNameExist($towerName); 

        echo json_encode(['exists' => $exists]); 
    }


}