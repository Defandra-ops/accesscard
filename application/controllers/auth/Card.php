<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Card extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url() . 'login', 'refresh');
        }
        $this->load->model(array('MCard', 'MMenu', 'MReader', 'MDevice'));
    }

    public function index()
    {
        $data['result'] = $this->MCard->getCard();
        $this->load->view('auth/card_index', $data);
    }

    public function inputCard()
    {
        $notif = "";
        $card = $this->input->post('nCard');
        if ($card) {
            if ($this->MCard->cekCard(trim($card))) {
                $this->MCard->inputCard();
                redirect(base_url() . 'auth/card', 'refresh');
            } else {
                $notif = "No Kartu $card Sudah Terdaftar";
            }
        }
        $data['reader'] = $this->MReader->getReader();
        $data['notif'] = $notif;
        $data['unit'] = $this->MCard->getUnit();
        $data['group'] = $this->MCard->getGroup();
        $this->load->view('auth/input_card', $data);
    }

    public function getDeviceCard($card, $id)
    {
        $data['item'] = $this->MCard->getDevice($card, $id);
        $data['result'] = $this->MDevice->getDeviceCard($card, $id);
        $data['card'] = $card;
        $data['id'] = $id;
        $this->load->view('auth/card_view_index', $data);
    }

    public function editDevice()
    {
        $card = $this->input->post('card');
        $id = $this->input->post('id');

        if ($this->MCard->cekCardEdit(trim($card), $id)) {
            $this->MCard->updateGroup();
            $this->session->set_flashdata('msg', 'Data Berhasil Di Update');
            redirect(base_url() . "auth/card/getDeviceCard/$card/$id", 'refresh');
        } else {
            $this->session->set_flashdata('failed', 'Proses Gagal!');
            redirect(base_url() . "auth/card/getDeviceCard/$card/$id", 'refresh');
        }
    }
    public function updateCard()
    {
        $id = $this->input->post('id');
        $card = $this->input->post('card');
        $status = $this->input->post('status');

        $updateC = $this->MCard->updateCard($status, $id, $card);
        $this->session->set_flashdata($updateC ? 'msg' : 'failed', $updateC ? 'Data berhasil diupdate.' : 'Data Gagal diupdate.');
        redirect(base_url('auth/card'), 'refresh');
    }
    public function get_towers_by_group()
    {
        $group_id = $this->input->post('group_id');
        $result = $this->MCard->getTowerByGroup($group_id);
        echo json_encode($result);
    }
}
