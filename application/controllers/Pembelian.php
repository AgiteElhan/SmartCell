<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembelian extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_pembelian');
        $this->load->helper('url');
        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data['title']  = 'SmartCell - Data Pembelian';
        $data['header']  = 'Data Pembelian';
        $data['supplier'] = $this->model_pembelian->get_supplier();
        $data['produk']   = $this->model_pembelian->get_produk();

        $data['record'] = $this->model_pembelian->getAll();
        $this->template->load('template','pembelian/lihat_data',$data);
    }

    public function loadData()
    {
        $keyword    = $this->input->post('search');
        $limit      = (int) $this->input->post('paginate');
        $page       = (int) $this->input->post('page');
        $start_date = $this->input->post('start_date');
        $end_date   = $this->input->post('end_date');

        if ($limit <= 0) $limit = 10;
        if ($page <= 0) $page = 1;
        $offset = ($page - 1) * $limit;

        $data['record'] = $this->model_pembelian
            ->getData($keyword, $limit, $offset, $start_date, $end_date)
            ->result();

        $this->load->view('pembelian/table', $data);
    }

    public function add()
    {
        $data['title']  = 'SmartCell - Form Pembelian';
        $data['supplier'] = $this->model_pembelian->get_supplier();
        $data['produk']   = $this->model_pembelian->get_produk();

        $data['record'] = $this->model_pembelian->getAll();

        $this->template->load('template','pembelian/form_pembelian' ,$data);
    }

    public function save()
    {
        $this->db->trans_start();

        $no_faktur = $this->model_pembelian->generate_no_faktur();

        // Simpan pembelian
        $pembelian = [
            'no_faktur'         => $no_faktur,
            'tanggal'           => $this->input->post('tanggal'),
            'id_supplier'       => $this->input->post('id_supplier'),
            'total_pembelian'   => $this->input->post('total_pembelian')
        ];

        $id_pembelian = $this->model_pembelian->insert_pembelian($pembelian);

        // Simpan detail pembelian
        $id_produk   = $this->input->post('id_produk');
        $qty         = $this->input->post('qty');
        $harga_beli  = $this->input->post('harga_beli');
        $subtotal    = $this->input->post('subtotal');

        for ($i = 0; $i < count($id_produk); $i++) {
            $detail = [
                'id_pembelian' => $id_pembelian,
                'id_produk'    => $id_produk[$i],
                'qty'          => $qty[$i],
                'harga_beli'   => $harga_beli[$i],
                'subtotal'     => $subtotal[$i]
            ];

            $this->model_pembelian->insert_detail_pembelian($detail);
            $this->model_pembelian->update_stok($id_produk[$i], $qty[$i]);
        }

        $this->db->trans_complete();
        redirect('pembelian');
    }

    public function getHargaProduk()
    {
        $id_produk = $this->input->post('id_produk');
        $produk = $this->db->get_where('produk', [
            'id_produk' => $id_produk
        ])->row();

        echo json_encode([
            'harga_beli' => $produk->harga_beli
        ]);
    }

    public function detail($id)
    {
        $data['title'] = 'SmartCell - Detail Pembelian';

        $this->load->model('model_pembelian');

        $header = $this->model_pembelian->getHeader($id);

        if (!$header) {
            show_404();
        }

        $data['header'] = $header;
        $data['detail'] = $this->model_pembelian->getDetail($id);

        $this->template->load('template', 'pembelian/detail', $data);
    }

    public function pdf($id_pembelian)
    {
        $this->load->library('pdf');
        $this->load->model('model_pembelian');

        $header = $this->model_pembelian->getHeader($id_pembelian);
        $detail = $this->model_pembelian->getDetail($id_pembelian);

        if (!$header || empty($detail)) {
            show_404();
        }

        $data['header'] = $header;
        $data['detail'] = $detail;

        $html = $this->load->view('pembelian/pdf', $data, true);

        $this->pdf->generate(
            $html,
            'Pembelian-' . $header->no_faktur
        );
    }

    public function pdf_report()
    {
        $this->load->model('model_pembelian');
        $this->load->library('pdf');

        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $data['pembelian'] = $this->model_pembelian->getAll($start_date, $end_date);

        if (!$data['pembelian']) {
            show_404();
        }

        $data['periode'] = ($start_date && $end_date)
            ? date('d-m-Y', strtotime($start_date)) . ' s/d ' . date('d-m-Y', strtotime($end_date))
            : 'Semua Data';

        $html = $this->load->view('laporan/laporan_pembelian', $data, true);

        $this->pdf->generate(
            $html,
            'Laporan_Data_Pembelian_' . date('Ymd'),
            'A4',
            'landscape'
        );
    }

    public function export_excel()
    {
        $this->load->model('model_pembelian');

        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $data = $this->model_pembelian->getAll($start_date, $end_date);

        $filename = 'laporan_data_pembelian_' . date('YmdHis') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($output, ['LAPORAN DATA PEMBELIAN']);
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
            'Nomor Faktur',
            'Tanggal',
            'Supplier',
            'Nama Produk',
            'Quantity',
            'Total Bayar'
        ]);

        $no = 1;
        foreach ($data as $d) {
            fputcsv($output, [
                $no++,
                $d->no_faktur,
                date('d-m-Y', strtotime($d->tanggal)),
                $d->nama_supplier,
                $d->nama_produk,
                $d->total_qty,
                $d->total_pembelian
            ]);
        }

        fclose($output);
        exit;
    }

}
