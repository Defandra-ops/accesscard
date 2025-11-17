<?php
class MMenu extends CI_Model
{
    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
    public function numformat($number)
    {
        return number_format($number, 0, '.', '.');
    }

    public function getMenuGroup($group, $jenis)
    {
        $data = array();
        $this->db->select("s.title,m.url,m.submenu_id,s.id,s.image,s.parentid,count(*)as jml,s.image", false);
        $this->db->from('modules a');
        $this->db->join('menu m', 'a.menu_id=m.id', 'left');
        $this->db->join('sub_menu s', 'm.submenu_id=s.id', 'left');
        $this->db->where('a.group_id', $group);
        $this->db->where('m.display', '0');
        $this->db->where('a.view', '1');
        $this->db->where('s.jenis', $jenis);
        $this->db->group_by('m.submenu_id', 'asc');
        $this->db->order_by('s.sort', 'asc');

        $q = $this->db->get();
        //echo $this->db->last_query();
        if ($q->num_rows() > 0) {
            foreach ($q->result_array() as $row) {
                $data[] = $row;
            }
            // echo var_dump($data);
        }
        $q->free_result();

        return $data;
    }
    public function getSubMenu($group, $submenu)
    {
        $data[] = array();
        $this->db->select("m.title,m.folder,m.url", false);
        $this->db->from('modules a');
        $this->db->join('menu m', 'a.menu_id=m.id', 'left');
        $this->db->where('a.group_id', $group);
        $this->db->where('m.display', '0');
        $this->db->where('a.view', '1');
        $this->db->where('m.submenu_id', $submenu);
        $this->db->order_by('m.sort', 'asc');
        $q = $this->db->get();
        //echo $this->db->last_query();
        if ($q->num_rows() > 0) {
            foreach ($q->result_array() as $row) {
                $data[] = $row;
            }
        }
        $q->free_result();
        return $data;
    }
    public function getSubMenu2($submenu)
    {
        $data[] = array();
        $this->db->select("s.title", false);
        $this->db->from('modules a');
        $this->db->join('menu m', 'a.menu_id=m.id', 'left');
        $this->db->join('sub_menu s', 'm.submenu_id=s.id', 'left');
        $this->db->where('m.url', $submenu);
        $this->db->where('m.display', '0');
        $this->db->where('a.view', '1');
        $this->db->limit(1);
        $q = $this->db->get();
        //echo $this->db->last_query();
        if ($q->num_rows() > 0) {
            $data = $q->row();
        }
        $q->free_result();
        return $data;
    }
}