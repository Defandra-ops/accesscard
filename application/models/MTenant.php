<?php
class MTenant extends CI_Model
{
    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
    public function getTenant()
    {
        $data = array();

        $q = $this->db->get('tenant');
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

    public function countAllTenants()
    {
        return $this->db->count_all('tenant');  
    }
}