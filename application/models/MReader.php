<?php
class MReader extends CI_Model
{
    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }

    public function getReader()
    {
        $data = array();

        $q = $this->db->query("SELECT * from reader where status = '1'");
        //echo $this->db->last_query();
        if ($q->num_rows() > 0) {
            foreach ($q->result_array() as $row) {
                $data[] = $row;
            }
        }
        $q->free_result();

        return $data;
    }
    
    public function addReader($data)
    {

        return $this->db->insert('reader', $data);
    }
    

    public function getIp()
    {
        $data = array();

        $q = $this->db->query("SELECT * from reader where status = '1'")->row_array();
        return $q['ip'];
    }

    public function updateReader($id, $data)
    {
       $this->db->where('id', $id);
       $this->db->update('reader', $data);
       return $this->db->affected_rows() > 0;
    }

    public function deleteReader($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('reader');
    }

}
