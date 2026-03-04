<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Retur extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_retur');
        $this->load->model('model_pembelian');
        $this->load->helper('url');
        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data['title'] = 'SmartCell - Retur Pembelian';
        $data['pembelian'] = $this->model_pembelian->getAll();
        $data['record'] = $this->model_retur->get_all();
        
        $this->template->load('template','retur/lihat_data', $data);
    }

    public function loadData()
    {
        $search = $this->input->post('search');
        $limit  = (int) $this->input->post('paginate');
        $page   = (int) $this->input->post('page');

        if ($limit <= 0) $limit = 10;
        if ($page <= 0) $page = 1;

        $offset = ($page - 1) * $limit;

        $data['record'] = $this->model_retur
            ->getData($search, $limit, $offset); 

        $this->load->view('retur/table', $data);
    }

    public function get_detail()
    {
        $id = $this->input->post('id_pembelian');
        $data = $this->model_retur->get_detail_pembelian($id);
        echo json_encode($data);
    }


    public function add()
    {
        $data['title'] = 'SmartCell - Retur Pembelian';
        $data['pembelian'] = $this->model_pembelian->getAll();
        $data['record'] = $this->model_retur->get_all();
        $this->template->load('template','retur/form_retur', $data);
    }

    public function save()
    {
        // ===== UPLOAD BUKTI KERUSAKAN =====
        $file_name = null;

        if (!empty($_FILES['bukti_kerusakan']['name'])) {
            $config['upload_path']   = './assets/images/retur/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('bukti_kerusakan')) {
                $upload_data = $this->upload->data();   // array
                $file_name   = $upload_data['file_name']; // ✅ STRING
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('retur');
            }
        }

        // ===== DATA RETUR (HEADER) =====
        $retur = [
            'id_pembelian'    => $this->input->post('id_pembelian'),
            'tanggal_retur'   => $this->input->post('tanggal'),
            'keterangan'      => $this->input->post('keterangan'),
            'bukti_kerusakan' => $file_name // ✅ BUKAN ARRAY
        ];

        // DEBUG (hapus setelah berhasil)
        // var_dump($retur); die;

        $id_retur = $this->model_retur->insert_retur($retur);

        // ===== DETAIL RETUR =====
        $id_detail = $this->input->post('id_detail_pembelian');
        $qty_retur = $this->input->post('qty_retur');
        $alasan    = $this->input->post('alasan');

        foreach ($id_detail as $i => $id_detail_pembelian) {

            // Ambil data dari detail_pembelian
            $dp = $this->db->get_where(
                'pembelian_detail',
                ['id_detail' => $id_detail_pembelian]
            )->row();

            if (!$dp) continue;

            $detail = [
                'id_retur'    => $id_retur,              // FK header
                'id_detail'   => $id_detail_pembelian,   // FK detail pembelian
                'id_produk'   => $dp->id_produk,
                'nama_produk' => $dp->nama_produk,       // opsional tapi ada di DB
                'qty_retur'   => $qty_retur[$i],
                'harga_beli'  => $dp->harga_beli,
                'alasan'      => $alasan[$i]
            ];

            $this->db->insert('detail_retur_pembelian', $detail);
        }


        $this->session->set_flashdata('success', 'Retur berhasil disimpan');
        redirect('retur');
    }

    public function detail($id)
    {
        $data['title'] = 'SmartCell - Detail Retur Pembelian';

        $this->load->model('model_retur');

        $query = $this->model_retur->getDetail($id);

        if ($query->num_rows() == 0) {
            show_404();
        }

        $data['retur']  = $query->row();  
        $data['detail'] = $query->result(); 

        $this->template->load('template', 'retur/detail', $data);
    }

    public function pdf($id_retur)
    {
        $this->load->library('pdf');

        $query = $this->model_retur->getDetail($id_retur);

        if ($query->num_rows() == 0) {
            show_404();
        }

        $data['header'] = $query->row();      // info retur
        $data['detail'] = $query->result();   // list produk

        $html = $this->load->view('retur/pdf', $data, true);

        $this->pdf->generate(
            $html,
            'Retur Pembelian-'.$data['header']->no_faktur
        );
    }

    public function pdf_report()
    {
        $this->load->model('model_retur');
        $this->load->library('pdf');

        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $data['retur'] = $this->model_retur->get_all($start_date, $end_date);

        if (empty($data['retur'])) {
            show_404();
        }

        $data['periode'] = ($start_date && $end_date)
            ? date('d-m-Y', strtotime($start_date)) . ' s/d ' . date('d-m-Y', strtotime($end_date))
            : 'Semua Data';

        $html = $this->load->view('laporan/laporan_retur', $data, true);

        $this->pdf->generate(
            $html,
            'Laporan_Data_Retur_Pembelian_' . date('Ymd'),
            'A4',
            'landscape'
        );
    }


    public function export_excel()
    {
        $this->load->model('model_retur');

        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $data = $this->model_retur->get_all($start_date, $end_date);

        $filename = 'laporan_data_retur_pembelian_' . date('YmdHis') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        $output = fopen('php://output', 'w');

        // 🔥 BOM UTF-8 untuk Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        /* =======================
        * JUDUL LAPORAN
        * ======================= */
        fputcsv($output, ['LAPORAN DATA RETUR PEMBELIAN']);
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
            'Tanggal Retur',
            'Nomor Pembelian',
            'Nama Produk',
            'Quantity Retur',
            'Keterangan',
            'Alasan'
        ]);

        /* =======================
        * ISI DATA
        * ======================= */
        $no = 1;
        foreach ($data as $d) {
            fputcsv($output, [
                $no++,
                date('d-m-Y', strtotime($d['tanggal_retur'])),
                $d['no_faktur'],
                $d['nama_produk'],
                $d['qty_retur'],
                $d['keterangan'],
                $d['alasan']
            ]);
        }

        fclose($output);
        exit;
    }


}
