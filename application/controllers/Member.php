<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_member');
        $this->load->helper('url');
        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }
    }

    // ====================== INDEX - DAFTAR MEMBER ======================
    public function index()
    {
        $data['title']  = 'SmartCell - Data Member';
        $data['header'] = 'Data Member';
        $keyword = $this->input->get('keyword');
        $limit   = 10;
        $offset  = $this->uri->segment(3);

        $data['record'] = $this->model_member->getData($keyword, $limit, $offset);
        $this->template->load('template', 'member/lihat_data', $data);
    }

    public function loadData()
    {
        $keyword = $this->input->post('search');
        $limit   = (int) $this->input->post('paginate');
        $page    = (int) $this->input->post('page');

        if ($limit <= 0) $limit = 10;
        if ($page <= 0) $page = 1;

        $offset = ($page - 1) * $limit;

        $data['record'] = $this->model_member
            ->getData($keyword, $limit, $offset)
            ->result();

        $this->load->view('member/table', $data);
    }

    public function add()
    {
        $data['title'] = "SmartCell - Tambah Data Member";
        $this->template->load('template', 'member/form_input', $data);
    }

    // ====================== TAMBAH MEMBER (FORM + PROSES) ======================
    public function post()
    {
        $data['title'] = "SmartCell - Tambah Member Baru";

        if (isset($_POST['submit'])) {

            $kode_member = $this->model_member->generate_kode_member();

            $data_insert = array(
                'kode_member'    => $kode_member,
                'nama_member'    => $this->input->post('nama_member', TRUE),
                'jenis_kelamin'  => $this->input->post('jenis_kelamin', TRUE),
                'no_hp'          => $this->input->post('no_hp', TRUE),
                'alamat'         => $this->input->post('alamat', TRUE),
                'tanggal_daftar' => date('Y-m-d H:i:s'),
                'level_member'   => $this->input->post('level_member', TRUE) ?: 'Bronze',
                'total_poin'     => 0
            );

            $this->model_member->insert($data_insert);

           $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Member berhasil ditambahkan'
            ]);
            redirect('member');
        }
    }

    // ====================== EDIT MEMBER (FORM + PROSES) ======================
    public function edit()
    {
        $data['title'] = "SmartCell - Edit Member";
        $id = $this->uri->segment(3);

        if (isset($_POST['submit'])) {
            $data_update = array(
                'nama_member'   => $this->input->post('nama_member', TRUE),
                'jenis_kelamin' => $this->input->post('jenis_kelamin', TRUE),
                'no_hp'         => $this->input->post('no_hp', TRUE),
                'alamat'        => $this->input->post('alamat', TRUE),
                'level_member'  => $this->input->post('level_member', TRUE)
            );

            $this->model_member->update($id, $data_update);
            $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Data member berhasil diperbarui'
            ]);
            redirect('member');


        } else {
            $data['record'] = $this->model_member->get_one($id)->row_array();
            $this->template->load('template', 'member/form_edit', $data);
        }
    }

    // ====================== HAPUS MEMBER ======================
    public function delete()
    {
        $id = $this->uri->segment(3);
        if ($id) {
            $this->model_member->delete($id);
            $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Member berhasil dihapus'
            ]);
        }
        redirect('member');
    }

    public function pdf()
    {
        $this->load->model('model_member');
        $this->load->library('pdf');

        $data['member'] = $this->model_member->getAll();

        if (empty($data['member'])) {
            show_404();
        }

        $html = $this->load->view('laporan/laporan_member', $data, true);

        $this->pdf->generate(
            $html,
            'Laporan_Data_Member_' . date('Ymd'),
            'A4',
            'landscape'
        );
    }

    public function export_excel()
    {
        $this->load->model('model_member');
        $data = $this->model_member->getAll();

        $filename = 'laporan_member_' . date('YmdHis') . '.csv';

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
        fputcsv($output, ['LAPORAN DATA MEMBER']);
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
            'Kode Member',
            'Nama Member',
            'Jenis Kelamin',
            'Nomor HP',
            'Alamat',
            'Level Member',
            'Tanggal Daftar'
        ]);

        /* =======================
        * ISI DATA
        * ======================= */
        $no = 1;
        foreach ($data as $d) {
            fputcsv($output, [
                $no++,
                $d->kode_member,
                strtoupper($d->nama_member),
                $d->jenis_kelamin,
                $d->no_hp,
                $d->alamat,
                ucfirst($d->level_member),
                date('d-m-Y', strtotime($d->tanggal_daftar))
            ]);
        }

        fclose($output);
        exit;
    }
}