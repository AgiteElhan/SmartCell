<?php
class Penjualan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_penjualan');
        $this->load->helper('url');
        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }

    }

    public function index()
    {
        $data['title']  = 'SmartCell - Data Penjualan';
        $data['header']  = 'Data Penjualan';
        $data['nota'] = $this->model_penjualan->generateNota();
        $data['produk'] = $this->db->get('produk')->result();
        $data['member'] = $this->db->get('member')->result();
        $data['record'] = $this->model_penjualan->getAll();
        $data['pembayaran'] = $this->db->get('pembayaran')->result();

        $this->template->load('template','penjualan/lihat_data',$data);
    }

    public function loadData()
    {
        $search = $this->input->post('search');
        $limit  = (int) $this->input->post('paginate');
        $page   = (int) $this->input->post('page');

        if ($limit <= 0) $limit = 10;
        if ($page <= 0) $page = 1;

        $offset = ($page - 1) * $limit;

        $data['record'] = $this->model_penjualan
            ->getData($search, $limit, $offset)
            ->result();

        $this->load->view('penjualan/table', $data);
    }

    public function add()
    {
        $data['title']  = 'SmartCell - Kasir';
        $data['header']  = 'Data Kasir';
        $data['nota'] = $this->model_penjualan->generateNota();
        $data['produk'] = $this->db->get('produk')->result();
        $data['member'] = $this->db->get('member')->result();
        $data['operator'] = $this->db->get('operator')->result();
        $data['record'] = $this->model_penjualan->getAll();
        $data['pembayaran'] = $this->db->get('pembayaran')->result();

        $this->template->load('template', 'penjualan/form_penjualan', $data);
    }

    public function store()
    {
        $data = $this->input->post();

        // VALIDASI OPERATOR
        if (empty($data['operator_id'])) {
            $this->session->set_flashdata('error', 'Operator wajib dipilih');
            redirect('penjualan/add');
            return;
        }

        // SIMPAN KE SESSION
        $this->session->set_userdata('penjualan_temp', $data);

        // redirect metode pembayaran
        switch ($data['id_pembayaran']) {
            case 2:
                redirect('penjualan/qrcode');
                break;
            case 3:
                redirect('penjualan/bayar');
                break;
            case 5:
                redirect('penjualan/gopay');
                break;
            case 7:
                redirect('penjualan/shoppepay');
                break;
            default:
                redirect('penjualan/add');
        }
    }

    public function get_member($id)
    {
        $member = $this->db->get_where('member', ['id_member' => $id])->row();
        if($member){
            echo json_encode([
                'status' => true,
                'data' => [
                    'nama_member' => $member->nama_member,
                    'level_member' => $member->level_member,
                    'no_hp' => $member->no_hp,
                    'alamat' => $member->alamat
                ]
            ]);
        } else {
            echo json_encode(['status' => false]);
        }
    }

    public function getProduk()
    {
        $id = $this->input->post('id_produk');
        $produk = $this->db->get_where('produk', [
            'id_produk' => $id
        ])->row();

        echo json_encode($produk);
    }

   
   public function pdf($id_penjualan)
    {
        $this->load->library('pdf');
        $this->load->model('model_penjualan');

        $header = $this->model_penjualan->getHeader($id_penjualan);
        $detail = $this->model_penjualan->getDetail($id_penjualan);

        if (!$header) {
            show_404();
        }

        $data['penjualan'] = $header;
        $data['detail']    = $detail;

        $html = $this->load->view('PDF/struk_penjualan', $data, true);

        $paper = [0, 0, 226, 600];
        $this->pdf->generate($html, 'struk_'.$header->no_nota, $paper, 'portrait');
    }


    public function qrcode()
    {
        $penjualan = $this->session->userdata('penjualan_temp');
        if (!$penjualan) {
            redirect('penjualan/add');
        }

        $total_harga  = $penjualan['total_harga'] ?? 0;
        $level_member = $penjualan['level_member'] ?? 'bronze';
        $nota         = $penjualan['no_nota'] ?? '';

        // Hitung diskon sementara (hanya untuk tampilan)
        switch(strtolower($level_member)) {
            case 'silver': $persen = 2; break;
            case 'gold': $persen = 5; break;
            case 'platinum': $persen = 10; break;
            default: $persen = 0; // bronze atau umum
        }

        $diskon_member = $total_harga * $persen / 100;
        $total_bayar   = $total_harga - $diskon_member;

        // Generate QR code
        $this->load->library('qrservice');
        $path = FCPATH . 'assets/qrcode/';
        if (!is_dir($path)) mkdir($path, 0777, true);

        $filename = $path . preg_replace('/[^A-Za-z0-9_\-]/', '', $nota) . '.png';
        $this->qrservice->generate(
            'NOTA:' . $nota . '|TOTAL:' . $total_bayar,
            $filename,
            8
        );

        // Kirim data ke view
        $data = [
            'qr'             => base_url('assets/qrcode/' . $nota . '.png'),
            'total_harga'    => $total_harga,
            'diskon_member'  => $diskon_member,
            'total_bayar'    => $total_bayar,
            'persen_diskon'  => $persen,
            'nota'           => $nota
        ];

        $this->template->load('template','penjualan/qrcode', $data);
    }

    public function gopay()
    {
        $penjualan = $this->session->userdata('penjualan_temp');
        if (!$penjualan) {
            redirect('penjualan/add');
        }

        $total_harga  = $penjualan['total_harga'] ?? 0;
        $level_member = $penjualan['level_member'] ?? 'bronze';
        $nota         = $penjualan['no_nota'] ?? '';

        // Hitung diskon sementara (hanya untuk tampilan)
        switch(strtolower($level_member)) {
            case 'silver': $persen = 2; break;
            case 'gold': $persen = 5; break;
            case 'platinum': $persen = 10; break;
            default: $persen = 0; // bronze atau umum
        }

        $diskon_member = $total_harga * $persen / 100;
        $total_bayar   = $total_harga - $diskon_member;

        // Generate GoPay Virtual Account (contoh sederhana)
        // Biasanya nomor VA punya format: 900 + kode toko + nomor nota
        $kode_toko = '021106'; // sesuaikan dengan kode toko/middleware GoPay
        $nomor_va = '900' . $kode_toko . preg_replace('/[^0-9]/', '', $nota);

        // Kirim data ke view
        $data = [
            'virtual_account' => $nomor_va,
            'total_harga'     => $total_harga,
            'diskon_member'   => $diskon_member,
            'total_bayar'     => $total_bayar,
            'persen_diskon'   => $persen,
            'nota'            => $nota
        ];

        $this->template->load('template','penjualan/gopay', $data);
    }

    public function shoppepay()
    {
        $penjualan = $this->session->userdata('penjualan_temp');
        if (!$penjualan) {
            redirect('penjualan/add');
        }

        $total_harga  = $penjualan['total_harga'] ?? 0;
        $level_member = $penjualan['level_member'] ?? 'bronze';
        $nota         = $penjualan['no_nota'] ?? '';

        // Hitung diskon sementara (hanya untuk tampilan)
        switch(strtolower($level_member)) {
            case 'silver': $persen = 2; break;
            case 'gold': $persen = 5; break;
            case 'platinum': $persen = 10; break;
            default: $persen = 0; // bronze atau umum
        }

        $diskon_member = $total_harga * $persen / 100;
        $total_bayar   = $total_harga - $diskon_member;

        $kode_toko = '021106';
        $nomor_va = '271' . $kode_toko . preg_replace('/[^0-9]/', '', $nota);

        // Kirim data ke view
        $data = [
            'virtual_account' => $nomor_va,
            'total_harga'     => $total_harga,
            'diskon_member'   => $diskon_member,
            'total_bayar'     => $total_bayar,
            'persen_diskon'   => $persen,
            'nota'            => $nota
        ];

        $this->template->load('template','penjualan/shoppepay', $data);
    }


    public function bayar()
    {
        // Ambil data session
        $data = $this->session->userdata('penjualan_temp');
        if (!$data) redirect('penjualan/add');

        // Validasi operator
        $operator_id = $data['operator_id'] ?? $this->session->userdata('operator_id');
        if (empty($operator_id)) redirect('auth/login');

        // Pastikan id_member null jika kosong
        $id_member = !empty($data['id_member']) ? $data['id_member'] : null;
        $subtotal  = $data['total_harga'];

        // Hitung diskon member
        $diskon_persen = 0;
        if ($id_member) {
            $member = $this->db
                ->select('nama_member, level_member')
                ->where('id_member', $id_member)
                ->get('member')
                ->row();

            if ($member) {
                $data['nama_customer'] = $member->nama_member;

                switch (strtolower(trim($member->level_member))) {
                    case 'silver':   $diskon_persen = 2; break;
                    case 'gold':     $diskon_persen = 5; break;
                    case 'platinum': $diskon_persen = 10; break;
                }
            }
        }

        $diskon_nominal = $subtotal * $diskon_persen / 100;
        $total_bayar    = $subtotal - $diskon_nominal;

        // Data penjualan
        $penjualan = [
            'no_nota'       => $data['no_nota'],
            'tanggal'       => date('Y-m-d'),
            'id_member'     => $id_member,
            'nama_customer' => $data['nama_customer'],
            'total_harga'   => $subtotal,
            'diskon_member' => $diskon_nominal,
            'total_bayar'   => $total_bayar,
            'id_pembayaran' => $data['id_pembayaran'],
            'operator_id'   => $operator_id
        ];

        // Detail penjualan
        $detail = [];
        foreach ($data['id_produk'] as $i => $id_produk) {
            if ($data['qty'][$i] <= 0) continue;

            $detail[] = [
                'id_produk'  => $id_produk,
                'qty'        => $data['qty'][$i],
                'harga_jual' => $data['harga_jual'][$i],
                'imei'       => $data['imei'][$i],
                'subtotal'   => $data['subtotal'][$i]
            ];

            // Kurangi stok
            $this->db->set('stok', 'stok - '.$data['qty'][$i], false)
                    ->where('id_produk', $id_produk)
                    ->update('produk');
        }

        // Simpan penjualan
        $id_penjualan = $this->model_penjualan
            ->insertPenjualan($penjualan, $detail);

        // Update poin member
        if ($id_member) {
            $poin = floor($total_bayar / 10000);
            $this->db->set('total_poin', 'total_poin + '.$poin, false)
                    ->where('id_member', $id_member)
                    ->update('member');
        }

        // Hapus session
        $this->session->unset_userdata('penjualan_temp');

        // Redirect ke struk
        redirect('penjualan/pdf/' . $id_penjualan);
    }


    public function detail($id)
    {
        $data['title'] = 'SmartCell - Detail Penjualan';
        $this->load->model('model_penjualan');

        $header = $this->model_penjualan->getHeader($id);
        $detail = $this->model_penjualan->getDetail($id);

        if (!$header) {
            show_404();
        }

        $data['penjualan'] = $header; // info header penjualan
        $data['detail']    = $detail; // list produk

        $this->template->load('template', 'penjualan/detail', $data);
    }

    public function pdf_report()
    {
        $this->load->model('model_penjualan');
        $this->load->library('pdf');

        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $data['penjualan'] = $this->model_penjualan->getAll($start_date, $end_date);

        if (!$data['penjualan']) {
            show_404();
        }

        $data['periode'] = ($start_date && $end_date)
            ? date('d-m-Y', strtotime($start_date)) . ' s/d ' . date('d-m-Y', strtotime($end_date))
            : 'Semua Data';

        $html = $this->load->view('laporan/laporan_penjualan', $data, true);

        $this->pdf->generate(
            $html,
            'Laporan_Data_Penjualan_' . date('Ymd'),
            'A4',
            'landscape'
        );
    }


    public function export_excel()
    {
        $this->load->model('model_penjualan');

        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $data = $this->model_penjualan->getAll($start_date, $end_date);

        $filename = 'laporan_data_penjualan_' . date('YmdHis') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($output, ['LAPORAN DATA PENJUALAN']);
        fputcsv($output, ['Periode : ' . (
            $start_date && $end_date
                ? date('d-m-Y', strtotime($start_date)).' s/d '.date('d-m-Y', strtotime($end_date))
                : 'Semua Data'
        )]);
        fputcsv($output, ['Tanggal Export : ' . date('d-m-Y H:i:s')]);
        fputcsv($output, []);
        fputcsv($output, []);

        fputcsv($output, [
            'No',
            'Nomor Nota',
            'Tanggal',
            'Nama Customer',
            'Nama Produk',
            'Total Bayar',
            'Metode Pembayaran'
        ]);

        $no = 1;
        foreach ($data as $d) {
            fputcsv($output, [
                $no++,
                $d->no_nota,
                date('d-m-Y', strtotime($d->tanggal)),
                !empty($d->nama_member)
                    ? $d->nama_member
                    : (!empty($d->nama_customer) ? $d->nama_customer : 'Umum'),
                $d->nama_produk,
                $d->total_bayar,
                $d->metode_pembayaran
            ]);
        }

        fclose($output);
        exit;
    }

}
