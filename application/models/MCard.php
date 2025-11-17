<?php
class MCard extends CI_Model
{
    function __construct()
    {

        parent::__construct();
    }

    public function getCard()
    {
        $data = array();

        $q = $this->db->query("SELECT card.*, tenant.nama, tenant.unit FROM card, tenant WHERE card.id_tenant = tenant.id_tenant");
        if ($q->num_rows() > 0) {
            foreach ($q->result_array() as $row) {
                $data[] = $row;
            }
        }
        $q->free_result();

        return $data;
    }

    public function getUnit()
    {
        $data = array();

        $q = $this->db->query("SELECT nama, unit FROM tenant WHERE xactive = '1'");
        if ($q->num_rows() > 0) {
            foreach ($q->result_array() as $row) {
                $data[] = $row;
            }
        }
        $q->free_result();

        return $data;
    }

    public function cekCard($card)
    {
        $q = $this->db->get_where('card', ['number' => $card, 'status' => 1]);

        return ($q->num_rows() > 0) ? false : true;
    }

    public function cekCardEdit($card, $id)
    {
        $q = $this->db->get_where('card', ['number' => $card, 'status' => 1, 'id_tenant' => $id]);

        return ($q->num_rows() > 0) ? true : false;
    }

    public function getGroup()
    {

        $data = array();

        $q = $this->db->query("SELECT a.name,a.id from group_card a RIGHT JOIN group_detail b on a.id = b.id_group where a.status = '1' GROUP By a.id");
        //echo $this->db->last_query();
        if ($q->num_rows() > 0) {
            foreach ($q->result_array() as $row) {
                $data[] = $row;
            }
            // echo var_dump($data);
        }
        $q->free_result();
        //echo var_dump($data);

        return $data;
    }

    public function inputCard()
    {
        $unit = $this->input->post('unit');
        $group = $this->input->post('group');
        $card = $this->input->post('nCard');

        $ambil_unit = $this->db->get_where("tenant", ['unit' => $unit, 'xactive' => '1'])->row_array();
        $ambil_groupD = $this->db->get_where("group_detail", ['id_group' => $group]);

        $dataCard = array(
            'number' => $card,
            'otp' => '1000',
            'unit' => $unit,
            'id_tenant' => $ambil_unit['id_tenant']
        );
        $this->db->insert('card', $dataCard);

        foreach ($ambil_groupD->result_array() as $row) {
            $dataModules = array(
                'number_card' => $card,
                'id_device' => $row['id_device'],
                'lantai' => $ambil_unit['lantai'],
                'id_tenant' => $ambil_unit['id_tenant']
            );
            $this->db->insert('modules_card', $dataModules);
        }

        return true;
    }
    public function updateCard($status, $id, $card)
    {
        if ($status == "1") {
            $this->db->update('card', ['status' => '0'], ['number' => $card]);
        }

        $this->db->update('card', ['status' => $status], ['id' => $id]);

        return $this->db->affected_rows() > 0 ? true : false;
    }

    public function getDevice($card, $id)
    {
        $data = array();

        $q = $this->db->query("SELECT b.*, a.number_card, a.status as xstatus FROM device b LEFT JOIN modules_card a ON b.id = a.id_device AND a.number_card = '$card' AND a.id_tenant = '$id'");
        if ($q->num_rows() > 0) {
            foreach ($q->result_array() as $row) {
                $data[] = $row;
            }
        }
        $q->free_result();

        return $data;
    }

    public function updateGroup()
    {
        $card = $this->input->post('card');
        $id = $this->input->post('id');
        $device = $this->input->post('device');
        $data_kartux = array();

        $sql = $this->db->query("SELECT id_device FROM modules_card, card LEFT JOIN tenant ON card.id_tenant = tenant.id_tenant WHERE number_card = number AND card.id_tenant = '$id' AND number_card = '$card' AND modules_card.id_tenant = '$id'");
        foreach ($sql->result_array() as $row) {
            $data_kartux[] = $row['id_device'];
        }
        $data_kartu = $sql->row_array();

        $this->db->update('modules_card', ['status' => 0], ['number_card' => $card, 'id_tenant' => $id]);

        for ($i = 0; $i < count($device); $i++) {
            if (in_array($device[$i], $data_kartux)) {
                $this->db->update('modules_card', ['status' => '1'], ['id_device' => $device[$i], 'number_card' => $card, 'id_tenant' => $id]);
            } else {
                $data_lantai = $this->db->get_where('tenant', ['id_tenant' => $id])->row_array();
                $lantai = $data_lantai['lantai'];

                $data_input = array(
                    'number_card' => $card,
                    'id_device' => $device[$i],
                    'lantai' => $lantai,
                    'id_tenant' => $id
                );
                $this->db->insert('modules_card', $data_input);
            }
        }
        return true;
    }

    public function countAllCards()
    {
        return $this->db->count_all('card');  // pastikan nama tabelnya 'card'
    }
}
