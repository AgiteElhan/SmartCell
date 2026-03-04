<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class model_claim extends CI_Model {


    public function getDetailPenjualan($id_penjualan)
    {
        return $this->db
            ->select('pd.id_produk, p.nama_produk, pj.tanggal AS tanggal_beli, p.garansi_toko, p.garansi_resmi')
            ->from('penjualan_detail pd')
            ->join('produk p', 'p.id_produk = pd.id_produk')
            ->join('penjualan pj', 'pj.id_penjualan = pd.id_penjualan')
            ->where('pd.id_penjualan', $id_penjualan)
            ->get()
            ->result_array();
    }

    // Insert claim header
    public function insertClaim($data)
    {
        $this->db->insert('claim_garansi', $data);
        return $this->db->insert_id();
    }

    // Insert claim detail
    public function insertDetail($data)
    {
        $this->db->insert('claim_garansi_detail', $data);
    }

    // Ambil detail claim
    public function getDetailByClaim($id_claim)
    {
        return $this->db->get_where('claim_garansi_detail', ['id_claim' => $id_claim])->result();
    }

    // Update claim
    public function update($id_claim, $data)
    {
        $this->db->where('id_claim', $id_claim)->update('claim_garansi', $data);
    }

    public function countData($keyword = null)
    {
        $this->db->from('member');

        if (!empty($keyword)) {
            $this->db->where("
                kode_member LIKE '%{$keyword}%'
                OR nama_member LIKE '%{$keyword}%'
                OR no_hp LIKE '%{$keyword}%'
                OR level_member LIKE '%{$keyword}%'
            ", null, false);
        }

        return $this->db->count_all_results();
    }
    public function get_edit($id)
    {
        $this->db->select('
            cg.id_claim,
            cg.no_nota,
            cg.status,
            cg.keterangan,
            cd.id_detail,
            cd.ganti_unit
        ');
        $this->db->from('claim_garansi cg');
        $this->db->join('claim_garansi_detail cd', 'cd.id_claim = cg.id_claim');
        $this->db->where('cg.id_claim', $id);

        return $this->db->get();
    }

    public function update_claim($id, $data)
    {
        $this->db->where('id_claim', $id);
        return $this->db->update('claim_garansi', $data);
    }

    public function update_detail($id_detail, $data)
    {
        $this->db->where('id_detail', $id_detail);
        return $this->db->update('claim_garansi_detail', $data);
    }

    public function getAll($start_date = null, $end_date = null)
    {
        $this->db
            ->select("
                cg.id_claim,
                cg.no_nota,
                cg.tanggal_claim,
                cg.status,
                cg.keterangan,

                p.nama_produk,
                cd.keluhan,
                cd.ganti_unit,

                IF(cg.id_member IS NULL, pj.nama_customer, m.nama_member) AS nama_customer
            ", false)
            ->from('claim_garansi cg')
            ->join('claim_garansi_detail cd', 'cd.id_claim = cg.id_claim', 'left')
            ->join('produk p', 'p.id_produk = cd.id_produk', 'left')
            ->join('member m', 'm.id_member = cg.id_member', 'left')
            ->join('penjualan pj', 'pj.no_nota = cg.no_nota', 'left');

        // 🔥 FILTER TANGGAL
        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('cg.tanggal_claim >=', $start_date);
            $this->db->where('cg.tanggal_claim <=', $end_date);
        }

        $this->db->order_by('cg.id_claim', 'DESC');

        return $this->db->get()->result();
    }


    public function getData($search = null, $limit = 10, $offset = 0)
    {
        if ($search) {
            $search = $this->db->escape_like_str($search);

            $where = "
                cg.no_nota LIKE '%{$search}%'
                OR p.nama_produk LIKE '%{$search}%'
                OR pj.nama_customer LIKE '%{$search}%'
                OR m.nama_member LIKE '%{$search}%'
            ";
            $this->db->where("($where)", null, false);
        }

        return $this->db
            ->select("
                cg.id_claim,
                cg.no_nota,
                cg.tanggal_claim,
                cg.status,
                cg.keterangan,

                GROUP_CONCAT(p.nama_produk SEPARATOR ', ') AS nama_produk,
                GROUP_CONCAT(cd.keluhan SEPARATOR ' | ') AS keluhan,
                GROUP_CONCAT(cd.ganti_unit SEPARATOR ', ') AS ganti_unit,

                IF(cg.id_member IS NULL, pj.nama_customer, m.nama_member) AS nama_customer
            ", false)
            ->from('claim_garansi cg')
            ->join('claim_garansi_detail cd', 'cd.id_claim = cg.id_claim', 'left')
            ->join('produk p', 'p.id_produk = cd.id_produk', 'left')
            ->join('member m', 'm.id_member = cg.id_member', 'left')
            ->join('penjualan pj', 'pj.no_nota = cg.no_nota', 'left')
            ->group_by('cg.id_claim') // 🔥 WAJIB
            ->order_by('cg.id_claim', 'DESC')
            ->limit($limit, $offset)
            ->get();
    }



    public function get_detail($id_claim)
    {
        $this->db->select("
            cg.id_claim,
            cg.no_nota,
            cg.tanggal_claim,
            cg.status,
            cg.keterangan,
            cd.keluhan,
            cd.ganti_unit,
            p.nama_produk,
            IF(cg.id_member IS NULL, pj.nama_customer, m.nama_member) AS nama_customer
        ", false);

        $this->db->from('claim_garansi cg');
        $this->db->join('claim_garansi_detail cd', 'cd.id_claim = cg.id_claim', 'left');
        $this->db->join('produk p', 'p.id_produk = cd.id_produk', 'left');
        $this->db->join('member m', 'm.id_member = cg.id_member', 'left');
        $this->db->join('penjualan pj', 'pj.no_nota = cg.no_nota', 'left');

        $this->db->where('cg.id_claim', $id_claim);

        return $this->db->get();
    }



}
