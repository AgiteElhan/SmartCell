<?php

class model_dashboard extends CI_Model {

    public function penjualan_bulanan()
    {
        return $this->db->select_sum('total_bayar')
            ->where('MONTH(tanggal)', date('m'))
            ->where('YEAR(tanggal)', date('Y'))
            ->get('penjualan')
            ->row()
            ->total_bayar;
    }

    public function penjualan_tahunan()
    {
        return $this->db->select_sum('total_bayar')
            ->where('YEAR(tanggal)', date('Y'))
            ->get('penjualan')
            ->row()
            ->total_bayar;
    }

    public function total_produk()
    {
        return $this->db->count_all('produk');
    }

    public function stok_menipis()
    {
        return $this->db->where('stok >', 0)
            ->where('stok <', 15)
            ->count_all_results('produk');
    }

    public function stok_aman()
    {
        return $this->db->where('stok >=', 15)
            ->count_all_results('produk');
    }

    public function transaksi_hari_ini()
    {
        return $this->db->where('tanggal', date('Y-m-d'))
            ->count_all_results('penjualan');
    }

    public function pelanggan_aktif()
    {
        return $this->db->where('status_member', 1)
            ->count_all_results('member');
    }
}
