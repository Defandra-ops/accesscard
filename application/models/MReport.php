<?php
class MReport extends CI_Model
{
    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
    public function getReport()
    {
        $data = array();

        $q = $this->db->query("SELECT t.nama, c.unit, a.datetime, a.card, t.tower, b.device,a.jenis, a.status, a.img
                                FROM report a 
                                LEFT JOIN device b ON a.id_device = b.id 
                                LEFT JOIN tenant t ON a.id_tenant = t.id_tenant 
                                LEFT JOIN card c ON a.card = c.number and a.id_tenant = c.id_tenant                           
                                WHERE a.status = '1' 
                                order by a.datetime DESC limit 200");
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
    public function getReportfailed()
    {
        $data = array();

        $q = $this->db->query("SELECT '' as nama, '' as unit, a.datetime, a.card, '' as tower, b.device,a.jenis, a.status, a.img 
                                from report a 
                                LEFT JOIN device b on a.id_device = b.id 
                                LEFT JOIN card c on a.card = c.number 
                                LEFT JOIN tenant t on a.id_tenant = t.id_tenant and a.id_tenant = c.id_tenant
                                where a.status = '0'
                                order by a.datetime DESC limit 200");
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

    public function getData($status = NULL)
    {
        $this->db->select('t.nama, t.unit, a.datetime, a.card, t.tower, b.device, a.jenis, a.status');
        $this->db->from('report a');
        $this->db->join('device b', 'a.id_device = b.id', 'left');
        $this->db->join('tenant t', 'a.id_tenant = t.id_tenant', 'left');
        $this->db->join('card c', 'a.card = c.number AND a.id_tenant = c.id_tenant', 'left');
        

        if ($status === '0' || $status === '1') {
            $this->db->where('a.status', $status);
        }

        $this->db->order_by('a.datetime', 'DESC');

        return $this->db->get()->result_array();

    }

    public function getFilteredReport($start, $end, $status)
    {
    $this->db->select('t.nama, t.unit, a.datetime, a.card, t.tower, b.device, a.jenis, a.status');
    $this->db->from('report a');
    $this->db->join('device b', 'a.id_device = b.id', 'left');
    $this->db->join('tenant t', 'a.id_tenant = t.id_tenant', 'left');
    $this->db->join('card c', 'a.card = c.number AND a.id_tenant = c.id_tenant', 'left');

    if (!empty($start) && !empty($end)) {
        $this->db->where('a.datetime >=', $start . ' 00:00:00');
        $this->db->where('a.datetime <=', $end . ' 23:59:59');
    }
    if ($status === '0' || $status === '1') {
        $this->db->where('a.status', $status);
    }

    $this->db->order_by('a.datetime', 'DESC');
    
    return $this->db->get()->result_array();
    }
}
