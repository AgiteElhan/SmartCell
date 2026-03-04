<?php
class operator extends ci_controller{

    function __construct() {
        parent::__construct();
        $this->load->model('model_operator');
        $this->load->helper('url');
        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }
    }

    function index() {
        $data['title'] = 'SmartCell - Operator';
        $data['header'] = 'Data Operator';
        $data['record']= $this->model_operator->tampildata();
        //$this->load->view('operator/lihat_data',$data);
        $this->template->load('template','operator/lihat_data',$data);
    }
    
    public function loadData()
    {
        $keyword = $this->input->post('search');
        $limit   = (int) $this->input->post('paginate');
        $page    = (int) $this->input->post('page');

        if ($limit <= 0) $limit = 10;
        if ($page <= 0) $page = 1;

        $offset = ($page - 1) * $limit;

        $data['record'] = $this->model_operator
            ->getData($keyword, $limit, $offset)
            ->result();

        $this->load->view('operator/table', $data);
    }

    public function add()
    {
        $data['title'] = "SmartCell - Tambah Data Operator";
        $this->template->load('template', 'operator/form_input',$data);
    }

  public function post()
    {
        if ($this->input->post('nama_lengkap')) {

            $data_insert = array(
                'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
                'username'     => $this->input->post('username', TRUE),
                'password'     => md5($this->input->post('password', TRUE)),
                'last_login'   => date('Y-m-d H:i:s')
            );

            $this->model_operator->insert($data_insert);

            $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Operator berhasil ditambahkan'
            ]);

            redirect('operator');
        }

        show_error('Akses tidak valid');
    }

    function edit()
    {
        $data['title'] = "SmartCell - Edit Data Operrator";
        if (isset($_POST['submit'])) {
            // Proses update data operator
            $id        = $this->input->post('id', true);
            $nama      = $this->input->post('nama_lengkap', true);
            $username  = $this->input->post('username', true);
            $password  = $this->input->post('password', true);

            if (empty($password)) {
                $data = array(
                    'nama_lengkap' => $nama,
                    'username'     => $username
                );
            } else {
                $data = array(
                    'nama_lengkap' => $nama,
                    'username'     => $username,
                    'password'     => md5($password)
                );
            }

            $this->db->where('operator_id', $id);
            $this->db->update('operator', $data);

            $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Operator berhasil diperbarui'
            ]);

            redirect('operator');
        } else {
            $id = $this->uri->segment(3);
            $data['record'] = $this->model_operator->get_one($id)->row_array();
            $this->template->load('template', 'operator/form_edit', $data);
        }
    }

    function delete()
    {
        $id = $this->uri->segment(3);

        if (!$id) {
            redirect('operator');
            return;
        }

        // HAPUS supplier
        $this->model_operator->delete($id);

        $this->session->set_flashdata('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil',
            'text'  => 'Operator berhasil dihapus'
        ]);

        redirect('operator');
    }

    public function pdf()
    {
        $this->load->model('model_operator');
        $this->load->library('pdf');

        $data['operator'] = $this->model_operator->getAll();

        if (empty($data['operator'])) {
            show_404();
        }

        $html = $this->load->view('laporan/laporan_operator', $data, true);

        $this->pdf->generate(
            $html,
            'Laporan_Data_Operator_' . date('Ymd'),
            'A4',
            'landscape'
        );
    }

    public function export_excel()
    {
        $this->load->model('model_operator');
        $data = $this->model_operator->getAll();

        $filename = 'laporan_data_operator_' . date('YmdHis') . '.csv';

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
        fputcsv($output, ['LAPORAN DATA OPERATOR']);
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
            'Nama Operator',
            'Username',
            'Tanggal'
        ]);

        /* =======================
        * ISI DATA
        * ======================= */
        $no = 1;
        foreach ($data as $d) {
            fputcsv($output, [
                $no++,
                strtoupper($d->nama_lengkap),
                $d->username,
                $d->last_login,
            ]);
        }

        fclose($output);
        exit;
    }
}