<?php
class MUser extends CI_Model
{
    public function getAllUsers()
    {
        return $this->db->get('admins')->result_array();
    }

    public function getUser($id)
    {
        return $this->db->get_where('admins', ['id' => $id])->row_array();
    }

    public function addUser($data)
    {
        return $this->db->insert('admins', $data);
    }

    public function updateUser($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('admins', $data);
    }

    public function deleteUser($id)
    {
        return $this->db->delete('admins', ['id' => $id]);
    }

    public function getGroups()
    {
        return $this->db->select('id, description')->get('groups')->result_array();
    }

}
