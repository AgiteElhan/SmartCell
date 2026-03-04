<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class model_retur extends CI_Model {

    public function get_detail_pembelian($id)
    {
        return $this->db
            ->select('dp.id_produk as id_detail_pembelian, p.nama_produk, dp.qty, dp.harga_beli')
            ->from('pembelian_detail dp')
            ->join('produk p', 'p.id_produk = dp.id_produk')
            ->where('dp.id_pembelian', $id)
            ->get()
            ->result();
    }

    public function insert_retur($data)
    {
        $this->db->insert('retur_pembelian', $data);
        return $this->db->insert_id();
    }

    public function get_retur()
    {
        return $this->db
            ->select('rp.*, p.no_faktur')
            ->from('retur_pembelian rp')
            ->join('pembelian p', 'p.id_pembelian = rp.id_pembelian')
            ->order_by('rp.id_retur', 'DESC')
            ->get()
            ->result_array();
    }

    public function get_all($start_date = null, $end_date = null)
    {
        $this->db
            ->select('
                rp.id_retur,
                rp.tanggal_retur,
                rp.keterangan,
                rp.bukti_kerusakan,
                pbl.no_faktur,

                GROUP_CONCAT(pr.nama_produk SEPARATOR ", ") AS nama_produk,
                GROUP_CONCAT(drp.qty_retur SEPARATOR ", ") AS qty_retur,
                GROUP_CONCAT(drp.alasan SEPARATOR " | ") AS alasan
            ', false)
            ->from('retur_pembelian rp')
            ->join('pembelian pbl', 'pbl.id_pembelian = rp.id_pembelian', 'left')
            ->join('detail_retur_pembelian drp', 'drp.id_retur = rp.id_retur', 'left')
            ->join('produk pr', 'pr.id_produk = drp.id_produk', 'left');

        // ✅ FILTER TANGGAL (WAJIB DI SINI)
        if ($start_date && $end_date) {
            $this->db->where('rp.tanggal_retur >=', $start_date);
            $this->db->where('rp.tanggal_retur <=', $end_date);
        }

        $this->db
            ->group_by('rp.id_retur')
            ->order_by('rp.id_retur', 'DESC');

        return $this->db->get()->result_array();
    }



    public function getHeader($id_retur)
    {
        $this->db->select('
            rp.id_retur,
            rp.tanggal_retur,
            rp.keterangan,
            rp.bukti_kerusakan,
            p.no_faktur
        ');
        $this->db->from('retur_pembelian rp');
        $this->db->join('pembelian p', 'p.id_pembelian = rp.id_pembelian', 'left');
        $this->db->where('rp.id_retur', $id_retur);

        return $this->db->get();
    }

    public function getDetail($id_retur)
    {
        $this->db->select(
            'rp.id_retur,
            rp.tanggal_retur,
            rp.keterangan,
            rp.bukti_kerusakan,
            p.no_faktur,
            pr.nama_produk,
            dp.harga_beli,
            dp.qty AS qty_beli,
            drp.qty_retur,
            drp.alasan'
        );
        $this->db->from('retur_pembelian AS rp');
        $this->db->join('pembelian AS p', 'p.id_pembelian = rp.id_pembelian', 'left');
        $this->db->join('detail_retur_pembelian AS drp', 'drp.id_retur = rp.id_retur', 'left');
        $this->db->join('pembelian_detail AS dp', 'dp.id_detail = drp.id_detail', 'left');
        $this->db->join('produk AS pr', 'pr.id_produk = dp.id_produk', 'left');
        $this->db->where('rp.id_retur', $id_retur);

        return $this->db->get();
    }

    public function getData($search = null, $limit = 10, $offset = 0)
    {
       if ($search) {
            $search = $this->db->escape_like_str($search);

            $where = "
                pbl.no_faktur LIKE '%{$search}%'
                OR pr.nama_produk LIKE '%{$search}%'
            ";
            $this->db->where("($where)", null, false);
        }

       return $this->db
            ->select('
                rp.id_retur,
                rp.tanggal_retur,
                rp.keterangan,
                rp.bukti_kerusakan,
                pbl.no_faktur,

                GROUP_CONCAT(pr.nama_produk SEPARATOR ", ") AS nama_produk,
                GROUP_CONCAT(drp.qty_retur SEPARATOR ", ") AS qty_retur,
                GROUP_CONCAT(drp.alasan SEPARATOR " | ") AS alasan
            ', false)
            ->from('retur_pembelian rp')
            ->join('pembelian pbl', 'pbl.id_pembelian = rp.id_pembelian', 'left')
            ->join('detail_retur_pembelian drp', 'drp.id_retur = rp.id_retur', 'left')
            ->join('produk pr', 'pr.id_produk = drp.id_produk', 'left')
            ->group_by('rp.id_retur')
            ->order_by('rp.id_retur', 'DESC')
            ->limit($limit, $offset)   // 🔥 INI PENENTU PAGINATE
            ->get()
            ->result_array();
    }
}
