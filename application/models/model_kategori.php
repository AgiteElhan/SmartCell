<?php
class model_kategori extends CI_Model{
      
    private $table = 'kategori';

    function tampildata()
    {
        return $this->db->get('kategori');
    }
    
    function get_one($id)
    {
        $param  =   array('kategori_id'=>$id);
        return $this->db->get_where('kategori',$param);
    }

   public function get_all()
    {
        return $this->db
            ->select('
                kategori_id,
                nama_kategori
            ')
            ->from('kategori')
            ->order_by('kategori_id', 'ASC')
            ->get()
            ->result();
    }
    
    public function getData($search = null, $limit = 10, $offset = 0)
    {
        if (!empty($search)) {
            $where = "
               nama_kategori LIKE '%{$search}%'
            ";
            $this->db->where("($where)", null, false);
        }

        return $this->db
            ->order_by('kategori_id', 'DESC')
            ->limit($limit, $offset) // 🔥 KUNCI PAGINATE
            ->get('kategori');
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }
    public function update($id, $data)
    {
        $this->db->where('kategori_id', $id);   // BENAR: id_member
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->delete($this->table);
    }
}