<?php
class MManagement extends CI_Model
{
    public function __construct()
    {
    parent::__construct();

    }

    public function getAllDevice()
    {
    return $this->db->get('device')->result_array();
    }

}