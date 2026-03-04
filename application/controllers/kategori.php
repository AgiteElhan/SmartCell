<?php
class kategori extends ci_controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('model_kategori');
        $this->load->helper('url');
        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }
    }

    function index()
    {
        $data['title'] = 'SmartCell - Kategori';
        $data['header'] = 'Data Kategori';
        $data['record'] = $this->model_kategori->tampildata();
        //$this->load->view('kategori/lihat_data',$data);
        $this->template->load('template', 'kategori/lihat_data', $data);
    }

    public function loadData()
    {
        $keyword = $this->input->post('search');
        $limit   = (int) $this->input->post('paginate');
        $page    = (int) $this->input->post('page');

        if ($limit <= 0) $limit = 10;
        if ($page <= 0) $page = 1;

        $offset = ($page - 1) * $limit;

        $data['record'] = $this->model_kategori
            ->getData($keyword, $limit, $offset)
            ->result();

        $this->load->view('kategori/table', $data);
    }

    public function add()
    {
        $data['title'] = "SmartCell - Tambah Data Kategori";

        $this->template->load('template', 'kategori/form_input', $data);
    }

    public function post()
    {

        if (isset($_POST['submit'])) {

            $data_insert = array(
                'nama_kategori'    => $this->input->post('nama_kategori', TRUE),
            );

            $this->model_kategori->insert($data_insert);

            $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Kategori berhasil ditambahkan'
            ]);
            redirect('kategori');
        }
    }

    public function edit()
    {
        $data['title'] = "SmartCell - Edit Kategori";
        $id = $this->uri->segment(3);

        if (isset($_POST['submit'])) {
            $data_update = array(
                'nama_kategori'   => $this->input->post('nama_kategori', TRUE),
            );

            $this->model_kategori->update($id, $data_update);
            $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Data kategori berhasil diperbarui'
            ]);
            redirect('kategori');


        } else {
            $data['record'] = $this->model_kategori->get_one($id)->row_array();
            $this->template->load('template', 'kategori/form_edit', $data);
        }
    }

    public function delete()
    {
        $id = $this->uri->segment(3);
        if ($id) {
            $this->model_kategori->delete($id);
            $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Kategori berhasil dihapus'
            ]);
        }
        redirect('kategori');
    }

    public function pdf()
    {
        $this->load->model('model_kategori');
        $this->load->library('pdf');

        $data['kategori'] = $this->model_kategori->get_all();

        if (empty($data['kategori'])) {
            show_404();
        }

        $html = $this->load->view('laporan/laporan_kategori', $data, true);

        $this->pdf->generate(
            $html,
            'Laporan_Data_Kategori_' . date('Ymd'),
            'A4',
            'landscape'
        );
    }

    public function export_excel()
    {
        $this->load->model('model_kategori');
        $data = $this->model_kategori->get_all();

        $filename = 'laporan_kategori_' . date('YmdHis') . '.csv';

        // UTF-8 BOM supaya Excel tidak rusak karakter
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        // Output stream
        $output = fopen('php://output', 'w');

        // 🔥 BOM UTF-8 (PENTING UNTUK EXCEL)
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        /* =======================
        * JUDUL LAPORAN
        * ======================= */
        fputcsv($output, ['LAPORAN DATA KATEGORI']);
        fputcsv($output, ['SmartCell']);
        fputcsv($output, ['Tanggal Export : ' . date('d-m-Y H:i:s')]);

        // Baris kosong
        fputcsv($output, []);
        fputcsv($output, []);

        /* =======================
        * HEADER TABEL
        * ======================= */
        fputcsv($output, [
            'No',
            'Nama Kategori'
        ]);

        /* =======================
        * ISI DATA
        * ======================= */
        $no = 1;
        foreach ($data as $d) {
            fputcsv($output, [
                $no++,
                $d->nama_kategori,
            ]);
        }

        fclose($output);
        exit;
    }
}
