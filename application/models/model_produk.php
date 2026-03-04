<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class model_produk extends CI_Model {

    private $table = 'produk';

    public function getData($keyword = null, $limit = null, $offset = 0, $start_date = null, $end_date = null)
    {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.kategori_id = produk.kategori_id', 'left');

        // filter keyword
        if (!empty($keyword)) {
            $keyword = $this->db->escape_like_str($keyword);

            $where = "
                produk.nama_produk LIKE '%{$keyword}%'
                OR produk.kode_produk LIKE '%{$keyword}%'
                OR kategori.nama_kategori LIKE '%{$keyword}%'
            ";
            $this->db->where("($where)", null, false);
        }

        // filter tanggal
        if (!empty($start_date)) {
            $this->db->where('produk.tanggal >=', $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where('produk.tanggal <=', $end_date);
        }

        // limit & offset
        if ($limit !== null) {
            $this->db->limit((int)$limit, (int)$offset);
        }

        return $this->db->get();
    }

    public function countData($keyword = null)
    {
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.kategori_id = produk.kategori_id', 'left');

        if (!empty($keyword)) {
            $this->db->where("
                produk.nama_produk LIKE '%$keyword%' 
                OR produk.kode_produk LIKE '%$keyword%' 
                OR kategori.nama_kategori LIKE '%$keyword%'
            ", null, false);
        }

        return $this->db->count_all_results();
    }

    public function get_one($id)
    {
        $this->db->where('id_produk', $id);
        return $this->db->get($this->table);
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id_produk', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->where('id_produk', $id);
        return $this->db->delete($this->table);
    }

   public function generate_kode()
    {
        $this->db->select(
            "MAX(CAST(SUBSTRING(kode_produk, 6) AS UNSIGNED)) AS max_kode",
            FALSE
        );
        $this->db->like('kode_produk', 'SCPR-', 'after');

        $row = $this->db->get($this->table)->row();

        $next = ($row && $row->max_kode) ? $row->max_kode + 1 : 1;

        return 'SCPR-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

   public function getAll($start_date = null, $end_date = null)
    {
        $this->db
            ->select('
                p.id_produk,
                p.kode_produk,
                p.nama_produk,
                p.merek,
                p.tipe,
                p.stok,
                p.harga_beli,
                p.harga_jual,
                p.garansi_toko,
                p.garansi_resmi,
                p.deskripsi,
                p.tanggal_input,
                k.nama_kategori
            ')
            ->from('produk p')
            ->join('kategori k', 'k.kategori_id = p.kategori_id', 'left');

        // FILTER TANGGAL
        if ($start_date && $end_date) {
            $this->db->where('p.tanggal_input >=', $start_date);
            $this->db->where('p.tanggal_input <=', $end_date);
        }

        $this->db->order_by('p.tanggal_input', 'DESC');

        return $this->db->get()->result();
    }

    
}