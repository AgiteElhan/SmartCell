<?php
class model_supplier extends CI_Model{
      
    private $table = 'supplier';

    function tampildata()
    {
        return $this->db->get('supplier');
    }
    
    function get_one($id)
    {
        $param  =   array('id_supplier'=>$id);
        return $this->db->get_where('supplier',$param);
    }

     public function get_all()
    {
        return $this->db
            ->select('
                id_supplier,
                nama_supplier,
                no_hp,
                alamat,
                email,
                keterangan
            ')
            ->from('supplier')
            ->order_by('id_supplier', 'ASC')
            ->get()
            ->result();
    }

    public function getData($search = null, $limit = 10, $offset = 0)
    {
        if (!empty($search)) {
            $where = "
               nama_supplier LIKE '%{$search}%'
               OR no_hp LIKE '%{$search}%'
               OR email LIKE '%{$search}%'
               OR alamat LIKE '%{$search}%'
            ";
            $this->db->where("($where)", null, false);
        }

        return $this->db
            ->order_by('id_supplier', 'DESC')
            ->limit($limit, $offset) // 🔥 KUNCI PAGINATE
            ->get('supplier');
    }

     public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }
    public function update($id, $data)
    {
        $this->db->where('id_supplier', $id);   // BENAR: id_member
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->where('id_supplier', $id);
        return $this->db->delete($this->table);
    }
}