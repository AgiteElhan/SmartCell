<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class model_pembelian extends CI_Model {

    public function get_supplier()
    {
        return $this->db->get('supplier')->result();
    }

    // =========================
    // GET ALL PEMBELIAN
    // =========================
    public function getAll($start_date = null, $end_date = null)
    {
        $this->db->select("
            p.id_pembelian,
            p.no_faktur,
            p.tanggal,
            s.nama_supplier,
            p.total_pembelian,
            SUM(d.qty) AS total_qty,
            COUNT(d.id_detail) AS total_item,
            GROUP_CONCAT(pr.nama_produk SEPARATOR ', ') AS nama_produk
        ", false);

        $this->db->from('pembelian p');
        $this->db->join('supplier s', 's.id_supplier = p.id_supplier');
        $this->db->join('pembelian_detail d', 'd.id_pembelian = p.id_pembelian');
        $this->db->join('produk pr', 'pr.id_produk = d.id_produk', 'left');
        $this->db->group_by('p.id_pembelian');
        $this->db->order_by('p.id_pembelian', 'DESC');

         if ($start_date && $end_date) {
            $this->db->where('p.tanggal >=', $start_date);
            $this->db->where('p.tanggal <=', $end_date);
        }

        $this->db->order_by('p.tanggal', 'DESC');

        return $this->db->get()->result();
    }


    public function generate_no_faktur()
    {
        $today = date('Ymd');

        $this->db->select('RIGHT(no_faktur,4) as nomor', false);
        $this->db->where('DATE(tanggal)', date('Y-m-d'));
        $this->db->order_by('no_faktur', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get('pembelian');

        if ($query->num_rows() > 0) {
            $data = $query->row();
            $urutan = (int)$data->nomor + 1;
        } else {
            $urutan = 1;
        }

        $no_faktur = 'SPL-' . $today . '-' . str_pad($urutan, 4, '0', STR_PAD_LEFT);
        return $no_faktur;
    }

    public function get_produk()
    {
        return $this->db->get('produk')->result();
    }

    public function insert_pembelian($data)
    {
        $this->db->insert('pembelian', $data);
        return $this->db->insert_id();
    }

    public function insert_detail_pembelian($data)
    {
        $this->db->insert('pembelian_detail', $data);
    }

    public function update_stok($id_produk, $qty)
    {
        $this->db->set('stok', 'stok + ' . (int)$qty, FALSE);
        $this->db->where('id_produk', $id_produk);
        $this->db->update('produk');
    }

    public function getHeader($id_pembelian)
    {
        return $this->db
            ->select("
                p.id_pembelian,
                p.no_faktur,
                p.tanggal,
                s.nama_supplier,
                GROUP_CONCAT(pr.nama_produk SEPARATOR ', ') AS nama_produk,
                SUM(dp.harga_beli * dp.qty) AS subtotal
            ", false)
            ->from('pembelian p')
            ->join('supplier s', 's.id_supplier = p.id_supplier', 'left')
            ->join('pembelian_detail dp', 'dp.id_pembelian = p.id_pembelian', 'left')
            ->join('produk pr', 'pr.id_produk = dp.id_produk', 'left')
            ->where('p.id_pembelian', $id_pembelian)
            ->group_by('p.id_pembelian')
            ->get()
            ->row();
    }


   public function getDetail($id_pembelian)
    {
        return $this->db
            ->select('
                pr.nama_produk,
                dp.harga_beli,
                dp.qty,
                (dp.harga_beli * dp.qty) AS subtotal
            ', false)
            ->from('pembelian_detail dp')
            ->join('produk pr', 'pr.id_produk = dp.id_produk', 'left')
            ->where('dp.id_pembelian', $id_pembelian)
            ->get()
            ->result();
    }

    public function getData($search = null, $limit = 10, $offset = 0)
    {
        if ($search) {
            $where = "
                p.no_faktur LIKE '%{$search}%'
                OR s.nama_supplier LIKE '%{$search}%'
                OR pr.nama_produk LIKE '%{$search}%'
            ";
            $this->db->where("($where)", null, false);
        }

         return $this->db
            ->select("
                p.id_pembelian,
                p.no_faktur,
                p.tanggal,
                s.nama_supplier,
                p.total_pembelian,
                SUM(d.qty) AS total_qty,
                GROUP_CONCAT(pr.nama_produk SEPARATOR ', ') AS nama_produk
            ", false)
            ->from('pembelian p')
            ->join('supplier s', 's.id_supplier = p.id_supplier')
            ->join('pembelian_detail d', 'd.id_pembelian = p.id_pembelian')
            ->join('produk pr', 'pr.id_produk = d.id_produk', 'left')
            ->group_by('p.id_pembelian')
            ->order_by('p.id_pembelian', 'DESC')
            ->limit($limit, $offset)
            ->get();
    }

}
