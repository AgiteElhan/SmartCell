<?php
class dashboard extends CI_Controller {

    
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }

        $this->load->model('model_dashboard');
    }

    public function index()
    {
        $this->load->model('model_dashboard');

        $total_produk = $this->db->count_all('produk');

        $stok_aman = $this->db
            ->where('stok >=', 15)
            ->count_all_results('produk');

        $persen_stok = $total_produk > 0
            ? round(($stok_aman / $total_produk) * 100)
            : 0;

        // ===== PENJUALAN HARI INI =====
        $penjualan_hari_ini = $this->db
            ->where('DATE(tanggal)', date('Y-m-d'))
            ->count_all_results('penjualan');

        $target_harian = 20; // target bebas
        $persen_harian = min(100, round(($penjualan_hari_ini / $target_harian) * 100));

        // ===== PRODUK TERJUAL BULAN INI =====
        $produk_terjual = $this->db
            ->select_sum('qty')
            ->where('MONTH(p.tanggal)', date('m'))
            ->where('YEAR(p.tanggal)', date('Y'))
            ->join('penjualan p', 'p.id_penjualan = d.id_penjualan')
            ->get('penjualan_detail d')
            ->row()->qty ?? 0;

        $target_produk = 300;
        $persen_produk = min(100, round(($produk_terjual / $target_produk) * 100));

        // ===== TRANSAKSI BERHASIL =====
        $total_transaksi = $this->db->count_all('penjualan');
        $target_transaksi = 500;
        $persen_transaksi = min(100, round(($total_transaksi / $target_transaksi) * 100));

        $data = [
            'persen_stok'        => $persen_stok,
            'persen_harian'     => $persen_harian,
            'persen_produk'     => $persen_produk,
            'persen_transaksi'  => $persen_transaksi
        ];

        $data['penjualan_bulanan']  = $this->model_dashboard->penjualan_bulanan();
        $data['penjualan_tahunan']  = $this->model_dashboard->penjualan_tahunan();
        $data['total_produk']       = $this->model_dashboard->total_produk();
        $data['stok_menipis']       = $this->model_dashboard->stok_menipis();
        $data['stok_aman']          = $this->model_dashboard->stok_aman();
        $data['transaksi_hari_ini'] = $this->model_dashboard->transaksi_hari_ini();
        $data['pelanggan_aktif']    = $this->model_dashboard->pelanggan_aktif();
        $data['title'] = 'SmartCell - Dashboard';
        $data['load_chart'] = true; 
        $this->template->load('template', 'v_dashboard', $data);
    }


}

