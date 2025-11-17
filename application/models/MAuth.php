 <?php
    class MAuth extends CI_Model
    {
        function __construct()
        {
            // Call the Model constructor
            parent::__construct();
        }

        public function verifyuser($u, $pw)
        {
            // echo "cek model";
            $this->db->select("a.id,upper(a.username)as username,a.name,a.group_id,a.warehouse_id,a.last_login,upper(g.title) as groupuser,g.title as dept", false)
                ->from('admins a')
                ->join('groups g', 'a.group_id=g.id', 'left')
                ->where('a.username', $u)
                //->where('a.password',substr(sha1(md5(sha1(($this->input->post('password'))))),5,17))
                ->where('a.password',substr(sha1(md5(sha1(($pw)))), 5, 17))
                ->where('a.status', 'active')
                ->limit(1);
            $q = $this->db->get();

            if ($q->num_rows() > 0) {
                $row = $q->row_array();
                $this->db->set('last_login', 'NOW()', false);
                $this->db->where('id', $row['id']);
                $this->db->update(
                    'admins',

                    $data = array()
                );

                $_SESSION['ses_admin'] = "admin";
                $_SESSION['ses_kcfinder'] = array();
                $_SESSION['ses_kcfinder']['disabled'] = false;
                $_SESSION['ses_kcfinder']['uploadURL'] = "../content_upload";

                $this->session->set_userdata(array(
                    'ses_kcfinder_disable' => false,
                    'ses_kcfinder_uploadURL' => '../content_upload',
                    'logged_in' => true,
                    'userid' => $row['id'],
                    'username' => $row['username'],
                    'name' => $row['name'],
                    'last_login' => $row['last_login'],
                    'group_id' => $row['group_id'],
                    'groupname' => $row['groupuser'],
                    'dept' => $row['dept'],
                    'whsid' => $row['warehouse_id']
                ));
                return true;
            }
            return false; //$this->session->set_flashdata('error','Sory, your login id or password is incorrect!'); 
        }
    }
    ?>