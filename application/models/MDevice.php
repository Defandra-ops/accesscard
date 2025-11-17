<?php
class MDevice extends CI_Model
{
    public function __construct()
    {
    parent::__construct();

    if (!$this->session->userdata('logged_in')) {
        redirect(base_url() . 'login', 'refresh');
    }

    $this->load->model('MMenu');
    }

    Public function getAllDevices()
    {
    return $this->db->get('device')->result_array();
    }

    public function countAllDevices()
    {
        return $this->db->count_all('device');
    }

    public function getDeviceById($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('device');
        
        if ($query->num_rows() > 0) {
            return $query->row_array();
        } else {
            return null;
        }
    }

    public function insertDevice($data)
    {
    $this->db->insert('device', $data);
    return ($this->db->affected_rows() > 0); 
    }

    public function deleteDevice($id)
    {
        $this->db->delete('device', ['id' => $id]);
        return ($this->db->affected_rows() > 0);
    }

    public function updateDevice($id, $device_name, $device_ip, $device_location, $device_status, $device_detail)
    {
        $data = array(
            'id' => $id,
            'device' => $device_name,
            'ip' => $device_ip,
            'lokasi' => $device_location,
            'status' => $device_status,
            'detail' => $device_detail
        );
        //$this->db->where('id', $id);
        $this->db->update('device', $data,['id'=> $id]);
        //$status = ;
        return $this->db->affected_rows() > 0 ? true : false;
    }

    public function getDeviceCard($card, $id)
    {
        $data = array();

        $q = $this->db->query("SELECT * from modules_card, device where id_device = device.id and number_card = '$card' and modules_card.status = '1' and modules_card.id_tenant = '$id'");
        if ($q->num_rows() > 0) {
            foreach ($q->result_array() as $row) {
                $data[] = $row;
            }
        }
        $q->free_result();

        return $data;
    }

}
?>
