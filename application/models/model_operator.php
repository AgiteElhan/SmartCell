<?php
class model_operator extends CI_Model{
      
    private $table = 'operator';

    function login($username,$password)
    {
        $chek = $this->db->get_where('operator',array('username'=>$username,'password'=>  md5($password)));
        if($chek->num_rows()>0){
            return 1;
        }
        else{
            return 0;
        }
    }
       
    public function getAll()
    {
        return $this->db
            ->select('
                operator_id,
                nama_lengkap,
                username,
                last_login
            ')
            ->from('operator')
            ->order_by('operator_id', 'ASC')
            ->get()
            ->result();
    }

    public function delete($id)
    {
        $this->db->where('operator_id', $id);
        return $this->db->delete($this->table);
    }

    function tampildata()
    {
        return $this->db->get('operator');
    }
    
    function get_one($id)
    {
        $param  =   array('operator_id'=>$id);
        return $this->db->get_where('operator',$param);
    }

   public function getData($search = null, $limit = 10, $offset = 0)
    {
        if (!empty($search)) {
            $where = "
                nama_lengkap LIKE '%{$search}%'
                OR username LIKE '%{$search}%'
            ";
            $this->db->where("($where)", null, false);
        }

        return $this->db
            ->order_by('operator_id', 'DESC')
            ->limit($limit, $offset) // 🔥 KUNCI PAGINATE
            ->get('operator');
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    
    
}