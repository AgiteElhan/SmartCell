<?php
class supplier extends ci_controller{

    function __construct() {
        parent::__construct();
        $this->load->model('model_supplier');
        $this->load->helper('url');
        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }
    }

    function index() {
        $data['title'] = 'SmartCell - Supplier';
        $data['header'] = 'Data Supplier';
        $data['record']= $this->model_supplier->tampildata();
        $this->template->load('template','supplier/lihat_data',$data);
    }

    public function loadData()
    {
        $keyword = $this->input->post('search');
        $limit   = (int) $this->input->post('paginate');
        $page    = (int) $this->input->post('page');

        if ($limit <= 0) $limit = 10;
        if ($page <= 0) $page = 1;

        $offset = ($page - 1) * $limit;

        $data['record'] = $this->model_supplier
            ->getData($keyword, $limit, $offset)
            ->result();

        $this->load->view('supplier/table', $data);
    }

    function post(){
        $data['title'] = "SmartCell - Tambah Data Supplier";

        if(isset($_POST['submit'])){
            $nama_supplier  = $this->input->post('nama_supplier',true);
            $no_hp          = $this->input->post('no_hp',true);
            $alamat         = $this->input->post('alamat',true);
            $email          = $this->input->post('email',true);
            $keterangan     = $this->input->post('keterangan',true);
            $data = array(  'nama_supplier' =>$nama_supplier,
                            'no_hp'         =>$no_hp,
                            'alamat'        =>$alamat,
                            'email'         =>$email,
                            'keterangan'    => $keterangan);
            $this->db->insert('supplier',$data);
            $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Supplier berhasil ditambahkan'
            ]);
            redirect('supplier');
        }
        else {
            $this->template->load('template','supplier/form_input',$data);
        }
    }
    function edit()
    {
        $data['title'] = "SmartCell - Edit Data Supplier";

        if (isset($_POST['submit'])) {
            $id                 = $this->input->post('id', true);
            $nama_supplier      = $this->input->post('nama_supplier',true);
            $no_hp              = $this->input->post('no_hp',true);
            $alamat             = $this->input->post('alamat',true);
            $email              = $this->input->post('email',true);
            $keterangan         = $this->input->post('keterangan',true);

            if (empty($nama_supplier)) {
                $data = array(
                    'nama_supplier' => $nama_supplier,
                    'no_hp'         => $no_hp,
                    'alamat'        => $alamat,
                    'email'         => $email,
                    'keterangan'    => $keterangan
                );
            } else {
                $data = array(
                    'no_hp'         => $no_hp,
                    'alamat'        => $alamat,
                    'email'         => $email,
                    'keterangan'    => $keterangan
                );
            }

            $this->db->where('id_supplier', $id);
            $this->db->update('supplier', $data);
            $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Data Supplier berhasil diperbarui'
            ]);
            redirect('supplier');
        } else {
            $id = $this->uri->segment(3);
            $data['record'] = $this->model_supplier->get_one($id)->row_array();
            $this->template->load('template', 'supplier/form_edit', $data);
        }
    }
    public function delete()
    {
        $id = $this->uri->segment(3);

        if (!$id) {
            redirect('supplier');
            return;
        }

        // CEK: apakah supplier dipakai di pembelian
        $dipakai = $this->db
            ->where('id_supplier', $id)
            ->count_all_results('pembelian');

        if ($dipakai > 0) {
            $this->session->set_flashdata('swal', [
                'icon'  => 'error',
                'title' => 'Gagal',
                'text'  => 'Supplier tidak bisa dihapus karena masih digunakan pada data pembelian'
            ]);
            redirect('supplier');
            return;
        }

        // HAPUS supplier
        $this->model_supplier->delete($id);

        $this->session->set_flashdata('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil',
            'text'  => 'Supplier berhasil dihapus'
        ]);

        redirect('supplier');
    }

    public function pdf()
    {
        $this->load->model('model_supplier');
        $this->load->library('pdf');

        $data['supplier'] = $this->model_supplier->get_all();

        if (empty($data['supplier'])) {
            show_404();
        }

        $html = $this->load->view('laporan/laporan_supplier', $data, true);

        $this->pdf->generate(
            $html,
            'Laporan_Data_Supplier_' . date('Ymd'),
            'A4',
            'landscape'
        );
    }

    public function export_excel()
    {
        $this->load->model('model_supplier');
        $data = $this->model_supplier->get_all();

        $filename = 'laporan_data_supplier_' . date('YmdHis') . '.csv';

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
        fputcsv($output, ['LAPORAN DATA SUPPLIER']);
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
            'Nama Supplier',
            'Nomor HP',
            'Email',
            'Alamat',
            'Keterangan',
        ]);

        /* =======================
        * ISI DATA
        * ======================= */
        $no = 1;
        foreach ($data as $d) {
            fputcsv($output, [
                $no++,
                strtoupper($d->nama_supplier),
                $d->no_hp,
                $d->email,
                $d->alamat,
                $d->keterangan
            ]);
        }

        fclose($output);
        exit;
    }

}