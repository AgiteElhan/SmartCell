<?php
class stok extends ci_controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('model_produk');
        $this->load->helper('url');
        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }
    }

    function index()
    {
        $data['title'] = 'SmartCell - Laporan Stok';
        $data['header'] = 'Laporan Stok Produk';
        $data['produk'] = $this->model_produk->getAll();
        $this->template->load('template', 'stok/laporan_stok', $data);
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

        $data['record'] = $this->model_produk
            ->getData($keyword, $limit, $offset, $start_date, $end_date)
            ->result();

        $this->load->view('stok/table', $data);
    }



    public function pdf()
    {
        $this->load->model('model_produk');
        $this->load->library('pdf');

        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $data['produk'] = $this->model_produk->getAll($start_date, $end_date);

        if (!$data['produk']) {
            show_404();
        }

        $data['periode'] = ($start_date && $end_date)
            ? date('d-m-Y', strtotime($start_date)) . ' s/d ' . date('d-m-Y', strtotime($end_date))
            : 'Semua Data';

        $html = $this->load->view('laporan/stok_pdf', $data, true);

        $this->pdf->generate(
            $html,
            'Laporan_Data_Stok_Produk_' . date('Ymd'),
            'A4',
            'landscape'
        );
    }


    public function export_excel()
    {
        $this->load->model('model_produk');

        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $data = $this->model_produk->getAll($start_date, $end_date);

        $filename = 'laporan_stok_produk_' . date('YmdHis') . '.csv';

        ini_set('display_errors', 0);
        error_reporting(0);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($output, ['LAPORAN DATA STOK PRODUK']);
        fputcsv($output, ['Periode : ' . ($start_date && $end_date
            ? date('d-m-Y', strtotime($start_date)).' s/d '.date('d-m-Y', strtotime($end_date))
            : 'Semua Data')]);
        fputcsv($output, []);

        fputcsv($output, [
            'No',
            'Kode Produk',
            'Nama Produk',
            'Merek',
            'Stok',
            'Status Stok',
            'Tanggal Input'
        ]);

        $no = 1;
        foreach ($data as $d) {

            if ($d->stok == 0) $status = 'Stok Habis';
            elseif ($d->stok < 15) $status = 'Stok Menipis';
            elseif ($d->stok > 50) $status = 'Stok Banyak';
            else $status = 'Stok Aman';

            fputcsv($output, [
                $no++,
                $d->kode_produk,
                $d->nama_produk,
                $d->merek,
                $d->stok,
                $status,
                date('d-m-Y', strtotime($d->tanggal_input))
            ]);
        }

        fclose($output);
        exit;
    }
}
