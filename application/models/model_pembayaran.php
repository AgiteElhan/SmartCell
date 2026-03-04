<?php
class model_pembayaran extends CI_Model{
      
    private $table = 'pembayaran';
    function tampildata()
    {
        return $this->db->get('pembayaran');
    }
    
    function get_one($id)
    {
        $param  =   array('id_pembayaran'=>$id);
        return $this->db->get_where('pembayaran',$param);
    }

   public function get_all()
    {
        return $this->db
            ->select('
                id_pembayaran,
                metode_pembayaran
            ')
            ->from('pembayaran')
            ->order_by('id_pembayaran', 'ASC')
            ->get()
            ->result();
    }

    public function getData($search = null, $limit = 10, $offset = 0)
    {
        if (!empty($search)) {
            $where = "
               metode_pembayaran LIKE '%{$search}%'
            ";
            $this->db->where("($where)", null, false);
        }

        return $this->db
            ->order_by('id_pembayaran', 'DESC')
            ->limit($limit, $offset) // 🔥 KUNCI PAGINATE
            ->get('pembayaran');
    }

      public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }
    public function update($id, $data)
    {
        $this->db->where('id_pembayaran', $id);   // BENAR: id_member
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->where('id_pembayaran', $id);
        return $this->db->delete($this->table);
    }

    
}