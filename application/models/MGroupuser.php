<?php
class MGroupuser extends CI_Model
{
    public function __construct()
    {
    parent::__construct();
    }

    public function get_all_groups()
    {
        return $this->db->get('groups')->result_array();
    }

    public function get_menu_by_group($group_id)
    {
        $this->db->select('
            menu.id as menu_id, 
            menu.title as menu_title, 
            sub_menu.id as submenu_id, 
            sub_menu.title as submenu_title
        ');
        $this->db->from('menu');
        $this->db->join('modules', 'modules.menu_id = menu.id AND modules.group_id = ' . (int)$group_id, 'inner');
        $this->db->join('sub_menu', 'sub_menu.id = menu.submenu_id', 'left');
        return $this->db->get()->result_array();
    } 
    


    public function get_group($id)
    {
        return $this->db->get_where('groups', ['id' => $id])->row_array();
    }


    public function update_group_menu($group_id, $menu_ids)
    {
        $this->db->where('group_id', $group_id);
        $this->db->delete('modules');

        if (empty($menu_ids)) {
            return;
        }

        $data = [];
        foreach ($menu_ids as $menu_id) {
            $data[] = [
                'menu_id' => $menu_id,
                'group_id' => $group_id,
                'view' => '1',   
                'save' => '1',
                'edit' => '1',
                'delete' => '1',
                'print' => '1',
                'flag' => '1'
            ];
        }

        $this->db->insert_batch('modules', $data);
    }

    public function get_checked_menu($group_id)
    {   
    $this->db->select('menu_id');
    $this->db->from('modules');
    $this->db->where('group_id', $group_id);
    $query = $this->db->get();
    return array_column($query->result_array(), 'menu_id');
    }

    public function insert_group($data)
    {
        $this->db->insert('groups', $data);
        return $this->db->insert_id();
    }

    public function delete_group($id)
    {
        return $this->db->delete('groups', ['id' => $id]);
    }

    public function towerExists($towername)
    {
        $this->db->where('name', $towername);
        $query = $this->db->get('tower');
        return $query->num_rows() > 0;
    }

}
