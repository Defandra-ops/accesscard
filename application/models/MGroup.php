<?php
class MGroup extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getGroup()
    {
    $dataTowers = [];
    $dataDetails = [];

    $queryTowers = $this->db->query("SELECT * FROM group_card");

    if ($queryTowers->num_rows() > 0) {
        foreach ($queryTowers->result_array() as $tower) {
            $dataTowers[] = $tower;

            $sql = "SELECT gd.id AS group_detail_id, d.device, d.lokasi, d.detail, d.ip, d.status
                    FROM group_detail gd
                    JOIN device d ON gd.id_device = d.id
                    WHERE gd.id_group = ?";
            $queryDevices = $this->db->query($sql, [$tower['id']]);

            $dataDetails[] = $queryDevices->num_rows() > 0 ? $queryDevices->result_array() : [];
        }
    }

    $queryTowers->free_result();

    return ['data1' => $dataTowers, 'data2' => $dataDetails];
    }


    public function insert_group($data)
    {
        return $this->db->insert('group_card', $data); 
    }

    public function getDeviceById($id)
    {
        return $this->db->get_where('device', ['id' => $id])->row_array();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('group_card', $data);
    }

    public function getTower($id)
    {

    return $this->db->get_where('group_card', ['id' => $id])->row();
    
    }

    public function insertTower($name)
    {
    return $this->db->insert('group_card', [
        'name' => $name,
        'status' => 1
    ]);

    }

    public function insertGroupDetail($deviceId, $groupId)
    {
        return $this->db->insert('group_detail', [
            'id_device' => $deviceId,
            'id_group' => $groupId
        ]);
    }

    public function getGroupDetail($id)
    {
        return $this->db->get_where('group_detail', ['id' => $id])->row();
    }

        public function deleteGroupDetail($id)
    {
        return $this->db->delete('group_detail', ['id' => $id]);
    }

    public function updateTower($id, $name)
    {
        if (empty($id) || empty($name)) {
            return false;
        }

        return $this->update($id, ['name' => $name]);
    }

    public function towerNameExist($towerName)
    {
        $this->db->where('name', $towerName);
        $query = $this->db->get('group_card');

        return $query->num_rows() > 0;
    }

}


