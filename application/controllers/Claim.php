<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Claim extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_claim');
        $this->load->model('model_penjualan');
        $this->load->model('model_produk');
        $this->load->helper('url');
        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data['title'] = 'SmartCell - Data Claim Garansi';
        $data['header'] = 'Data Transkai Klaim Garansi'; 
        $data['produk'] = $this->db->get('produk')->result();
        $data['member'] = $this->db->get('member')->result();
        $data['record'] = $this->model_claim->getAll(); 
        $this->template->load('template','claim/lihat_data', $data); 
    }
    
    public function loadData()
    {
        $search = $this->input->post('search');
        $limit  = (int) $this->input->post('paginate');
        $page   = (int) $this->input->post('page');

        if ($limit <= 0) $limit = 10;
        if ($page <= 0) $page = 1;

        $offset = ($page - 1) * $limit;

        $data['record'] = $this->model_claim
            ->getData($search, $limit, $offset)
            ->result();

        $this->load->view('claim/table', $data);
    }

    public function add()
    {
        $data['title'] = 'SmartCell - Form Claim Garansi';
        $data['penjualan'] = $this->model_penjualan->getAll();
        $this->template->load('template', 'claim/form_claim', $data);
    }

    // Ambil detail produk dari penjualan
    public function get_detail()
    {
        $id_penjualan = $this->input->post('id_penjualan');
        $data = $this->model_claim->getDetailPenjualan($id_penjualan);
        echo json_encode($data);
    }

    // Simpan claim header + detail
    public function save()
    {
        // Ambil input dari form
        $id_penjualan    = $this->input->post('id_penjualan');
        $tanggal         = $this->input->post('tanggal');
        $keterangan      = $this->input->post('keterangan');
        $id_produk       = $this->input->post('id_produk'); // array
        $keluhan         = $this->input->post('keluhan');   // array
        $jenis_garansi_input = $this->input->post('jenis_garansi'); // bisa array atau string

        // Jika input jenis_garansi berupa array, gabungkan menjadi string
        $jenis_garansi = is_array($jenis_garansi_input) ? implode(',', $jenis_garansi_input) : $jenis_garansi_input;

        // Ambil data penjualan untuk mendapatkan id_member & no_nota
        $penjualan = $this->model_penjualan->getById($id_penjualan);

        if (!$penjualan) {
            $this->session->set_flashdata('error', 'Data penjualan tidak ditemukan');
            redirect('claim/add');
            return;
        }

        // Mulai transaksi
        $this->db->trans_start();

        // Insert header claim
        $header = [
            'no_nota'       => $penjualan->no_nota,
            'id_member'     => $penjualan->id_member,
            'tanggal_claim' => $tanggal,
            'jenis_garansi' => $jenis_garansi,
            'status'        => 'Diterima',
            'keterangan'    => $keterangan
        ];

        $id_claim = $this->model_claim->insertClaim($header);

        foreach ($id_produk as $i => $idp) {
            $detail = [
                'id_claim'  => $id_claim,
                'id_produk' => $idp,
                'keluhan'   => isset($keluhan[$i]) ? $keluhan[$i] : '',
                'qty'       => 1
            ];
            $this->model_claim->insertDetail($detail);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Terjadi kesalahan saat menyimpan data claim');
            redirect('claim/add');
        } else {
            $this->session->set_flashdata('success', 'Claim garansi berhasil disimpan');
            redirect('claim');
        }
    }



    public function update()
    {
        $data['title'] = 'SmartCell - Update Status Claim Garansi';

        $id = $this->uri->segment(3);

        if (isset($_POST['submit'])) {

            $this->db->trans_start();

            // update claim
            $this->db->where('id_claim', $id);
            $this->db->update('claim_garansi', [
                'status'     => $this->input->post('status', TRUE),
                'keterangan' => $this->input->post('keterangan', TRUE)
            ]);

            // update semua detail claim
            $this->db->where('id_claim', $id);
            $this->db->update('claim_garansi_detail', [
                'ganti_unit' => $this->input->post('ganti_unit', TRUE)
            ]);

            $this->db->trans_complete();

            $this->session->set_flashdata('success', 'Claim berhasil diperbarui');
            redirect('claim');

        } else {

            $data['record'] = $this->model_claim->get_edit($id)->row();
            $this->template->load('template', 'claim/form_update', $data);
        }
    }

    public function update_status($id_claim)
    {
        $status = $this->input->post('status');
        $ganti  = $this->input->post('ganti_unit');

        if ($status == 'Selesai' && $ganti == 'Ya') {
            $details = $this->model_claim->getDetailByClaim($id_claim);
            foreach ($details as $d) {
                $this->model_produk->kurangiStok($d->id_produk, $d->qty);
            }
        }

        $this->model_claim->update($id_claim, [
            'status'     => $status,
            'ganti_unit' => $ganti
        ]);

        redirect('claim');
    }



    public function detail($id_claim)
    {
        $data['title'] = 'SmartCell - Detail Claim Garansi';
        $data['record'] = $this->model_claim->get_detail($id_claim)->row();

        if (!$data['record']) {
            show_404();
        }

        $this->template->load('template', 'claim/detail', $data);
    }

    public function pdf($id_claim)
    {
        $this->load->library('pdf');

        $data['record'] = $this->model_claim->get_detail($id_claim)->row();

        if (!$data['record']) {
            show_404();
        }

        $html = $this->load->view('claim/pdf', $data, true);

        $this->pdf->generate(
            $html,
            'Claim-Garansi-'.$data['record']->no_nota
        );
    }

    public function pdf_report()
    {
        $this->load->model('model_claim');
        $this->load->library('pdf');

        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $data['claim'] = $this->model_claim->getAll($start_date, $end_date);

        if (empty($data['claim'])) {
            show_404();
        }

        $data['periode'] = ($start_date && $end_date)
            ? date('d-m-Y', strtotime($start_date)) . ' s/d ' . date('d-m-Y', strtotime($end_date))
            : 'Semua Data';

        $html = $this->load->view('laporan/laporan_claim', $data, true);

        $this->pdf->generate(
            $html,
            'Laporan_Data_Claim_Garansi_' . date('Ymd'),
            'A4',
            'landscape'
        );
    }


    public function export_excel()
    {
        $this->load->model('model_claim');

        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $data = $this->model_claim->getAll($start_date, $end_date);

        $filename = 'laporan_data_claim_garansi_' . date('YmdHis') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        $output = fopen('php://output', 'w');

        // 🔥 BOM UTF-8 supaya Excel aman
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        /* =======================
        * JUDUL LAPORAN
        * ======================= */
        fputcsv($output, ['LAPORAN DATA CLAIM GARANSI']);
        fputcsv($output, ['SmartCell']);
        fputcsv($output, [
            'Periode : ' . (
                $start_date && $end_date
                    ? date('d-m-Y', strtotime($start_date)) . ' s/d ' . date('d-m-Y', strtotime($end_date))
                    : 'Semua Data'
            )
        ]);
        fputcsv($output, ['Tanggal Export : ' . date('d-m-Y H:i:s')]);

        fputcsv($output, []);
        fputcsv($output, []);

        /* =======================
        * HEADER TABEL
        * ======================= */
        fputcsv($output, [
            'No',
            'Tanggal Claim Garansi',
            'Nomor Nota',
            'Nama Produk',
            'Nama Customer',
            'Keluhan',
            'Keterangan',
            'Status',
            'Ganti Unit'
        ]);

        /* =======================
        * ISI DATA
        * ======================= */
        $no = 1;
        foreach ($data as $d) {
            fputcsv($output, [
                $no++,
                date('d-m-Y', strtotime($d->tanggal_claim)),
                $d->no_nota,
                $d->nama_produk,
                $d->nama_customer,
                $d->keluhan,
                $d->keterangan,
                $d->status,
                $d->ganti_unit
            ]);
        }

        fclose($output);
        exit;
    }
}
