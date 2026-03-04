<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_member extends CI_Model {

    private $table = 'member';

    public function __construct()
    {
        parent::__construct();
    }

    // ====================== TAMPILKAN SEMUA MEMBER ======================
    public function getAll()
    {
        return $this->db
            ->select('
                id_member,
                kode_member,
                nama_member,
                jenis_kelamin,
                no_hp,
                alamat,
                tanggal_daftar,
                level_member,
                total_poin,
                total_belanja,
                status_member
            ')
            ->from('member')
            ->order_by('id_member', 'ASC')
            ->get()
            ->result();
    }

    // ====================== TAMPILKAN SATU MEMBER ======================
    public function get_one($id)
    {
        $this->db->where('id_member', $id);   // SESUAI nama kolom di DB
        return $this->db->get($this->table);
    }

    // ====================== INSERT MEMBER ======================
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // ====================== UPDATE MEMBER ======================
    public function update($id, $data)
    {
        $this->db->where('id_member', $id);   // BENAR: id_member
        return $this->db->update($this->table, $data);
    }

    // ====================== DELETE MEMBER ======================
    public function delete($id)
    {
        $this->db->where('id_member', $id);
        return $this->db->delete($this->table);
    }

    // ====================== AUTO GENERATE KODE SMC-0001 ======================
    public function generate_kode_member()
    {
        $this->db->select('kode_member');
        $this->db->like('kode_member', 'SMC-', 'after');
        $this->db->order_by('id_member', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get($this->table);

        if ($query->num_rows() == 0) {
            return 'SMC-0001';
        }

        $last   = $query->row()->kode_member;      // misal: SMC-0023
        $number = (int) substr($last, 4);          // ambil 0023 → 23
        $number++;
        return 'SMC-' . str_pad($number, 4, '0', STR_PAD_LEFT); // SMC-0024
    }

    // ====================== TAMBAH POIN ======================
    public function tambah_poin($member_id, $jumlah)
    {
        $this->db->set('total_poin', 'total_poin + ' . (int)$jumlah, FALSE);
        $this->db->where('id_member', $member_id);
        return $this->db->update($this->table);
    }

    // ====================== UPDATE LEVEL ======================
    public function update_level($member_id, $level)
    {
        $this->db->set('level_member', $level);
        $this->db->where('id_member', $member_id);
        return $this->db->update($this->table);
    }

    // ====================== TOTAL MEMBER ======================
    public function total_member()
    {
        return $this->db->count_all($this->table);
    }

    // Untuk kompatibilitas controller lama kamu
    public function tampildata()
    {
        return $this->get_all();
    }

    public function getData($search = null, $limit = 10, $offset = 0)
    {
        if (!empty($search)) {
            $where = "
               kode_member LIKE '%{$search}%'
                OR nama_member LIKE '%{$search}%'
                OR no_hp LIKE '%{$search}%'
                OR level_member LIKE '%{$search}%'
            ";
            $this->db->where("($where)", null, false);
        }

        return $this->db
            ->order_by('id_member', 'DESC')
            ->limit($limit, $offset) // 🔥 KUNCI PAGINATE
            ->get('member');
    }


}