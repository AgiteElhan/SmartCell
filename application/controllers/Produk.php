<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_produk');
        $this->load->model('model_kategori'); 
        $this->load->helper('url');
        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data['title']  = 'SmartCell - Data Produk';
        $data['header'] = 'Daftar Produk';
        $keyword = $this->input->get('keyword');
        $limit   = 10;
        $offset  = $this->uri->segment(3);

        $data['record'] = $this->model_produk->getData($keyword, $limit, $offset);
        $this->template->load('template', 'produk/lihat_data', $data);
    }

    public function loadData()
    {
        $keyword = $this->input->post('search');
        $limit   = (int) $this->input->post('paginate');
        $page    = (int) $this->input->post('page');

        if ($limit <= 0) $limit = 10;
        if ($page <= 0) $page = 1;

        $offset = ($page - 1) * $limit;

        $data['record'] = $this->model_produk
            ->getData($keyword, $limit, $offset)
            ->result();

        $this->load->view('produk/table', $data);
    }

    public function post()
    {
        $data['title'] = "SmartCell - Tambah Produk Baru";

        if (isset($_POST['submit'])) {
            $kode = $this->model_produk->generate_kode();

            $gambar = NULL;

            if (!empty($_FILES['gambar_produk']['name'])) {
                $config['upload_path']   = './assets/images/produk/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size']      = 2048;
                $config['file_name']     = 'produk_' . time() . '_' . rand(100,999);

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0755, true);
                }

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('gambar_produk')) {
                    $upload_data = $this->upload->data();
                    $gambar = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('error', 'Gagal upload: ' . strip_tags($this->upload->display_errors()));
                }
            }

            $data_insert = [
                'kode_produk'     => $kode,
                'nama_produk'     => $this->input->post('nama_produk', TRUE),
                'kategori_id'     => $this->input->post('kategori_id', TRUE),
                'merek'           => $this->input->post('merek', TRUE),
                'tipe'            => $this->input->post('tipe', TRUE),
                'stok'            => $this->input->post('stok', TRUE) ?: 0,
                'harga_beli'      => $this->input->post('harga_beli', TRUE) ?: 0,
                'harga_jual'      => $this->input->post('harga_jual', TRUE),
                'garansi_toko'    => $this->input->post('garansi_toko', TRUE) ?: '30 hari',
                'garansi_resmi'   => $this->input->post('garansi_resmi', TRUE) ?: '1 tahun',
                'deskripsi'       => $this->input->post('deskripsi', TRUE),
                'gambar_produk'   => $gambar,                 
                'tanggal_input'   => date('Y-m-d')
            ];

            $this->model_produk->insert($data_insert);
            $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Data produk berhasil ditambahkan'
            ]);            
            redirect('produk');

        } else {
            $data['kategori'] = $this->model_kategori->get_all();
            $this->template->load('template', 'produk/form_input', $data);
        }
    }
    public function edit()
    {
        $data['title'] = "SmartCell - Edit Produk";
        $id = $this->uri->segment(3);

        if (isset($_POST['submit'])) {
            $gambar = NULL;
            if (!empty($_FILES['gambar_produk']['name'])) {
                $config['upload_path']   = './assets/images/produk/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size']      = 2048;
                $config['file_name']     = 'produk_' . time();

                if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0755, true);

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('gambar_produk')) {
                    $upload_data = $this->upload->data();
                    $gambar = $upload_data['file_name'];

                    $old = $this->model_produk->get_one($id)->row();
                    if ($old->gambar_produk && file_exists('./assets/images/produk/'.$old->gambar_produk)) {
                        unlink('./assets/images/produk/'.$old->gambar_produk);
                    }
                }
            }

            $data_update = [
                'nama_produk'   => $this->input->post('nama_produk', TRUE),
                'kategori_id'   => $this->input->post('kategori_id', TRUE),
                'merek'         => $this->input->post('merek', TRUE),
                'tipe'          => $this->input->post('tipe', TRUE),
                'stok'          => $this->input->post('stok', TRUE),
                'harga_beli'    => $this->input->post('harga_beli', TRUE),
                'harga_jual'    => $this->input->post('harga_jual', TRUE),
                'garansi_toko'  => $this->input->post('garansi_toko', TRUE),
                'garansi_resmi' => $this->input->post('garansi_resmi', TRUE),
                'deskripsi'     => $this->input->post('deskripsi', TRUE)
            ];

            if ($gambar !== NULL) {
                $data_update['gambar_produk'] = $gambar;
            }

            $this->model_produk->update($id, $data_update);
            $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Data produk berhasil diperbarui'
            ]);            
            redirect('produk');
        } else {
            $data['record']   = $this->model_produk->get_one($id)->row_array();
            $data['kategori'] = $this->model_kategori->get_all();
            $this->template->load('template', 'produk/form_edit', $data);
        }
    }

    public function delete()
    {
        $id = $this->uri->segment(3);

        if (!$id) {
            redirect('produk');
            return;
        }

        $dipakai = $this->db
            ->where('id_produk', $id)
            ->count_all_results('penjualan_detail');

        if ($dipakai > 0) {
            $this->session->set_flashdata('swal', [
                'icon'  => 'error',
                'title' => 'Gagal',
                'text'  => 'Produk tidak bisa dihapus karena masih digunakan pada data pembelian'
            ]);
            redirect('produk');
            return;
        }

        $this->model_produk->delete($id);

        $this->session->set_flashdata('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil',
            'text'  => 'Produk berhasil dihapus'
        ]);

        redirect('produk');
    }

    public function pdf()
    {
        $this->load->model('model_produk');
        $this->load->library('pdf');

        $data['produk'] = $this->model_produk->getAll();

        if (empty($data['produk'])) {
            show_404();
        }

        $html = $this->load->view('laporan/laporan_produk', $data, true);

        $this->pdf->generate(
            $html,
            'Laporan_Data_Produk_' . date('Ymd'),
            'A4',
            'landscape'
        );
    }

    public function export_excel()
    {
        $this->load->model('model_produk');
        $data = $this->model_produk->getAll();

        $filename = 'laporan_data_produk_' . date('YmdHis') . '.csv';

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
        fputcsv($output, ['LAPORAN DATA PRODUK']);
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
            'Kode Produk',
            'Nama Produk',
            'Kategori Produk',
            'Merek',
            'Tipe',
            'Stok',
            'Harga ',
            'Garansi Toko',
            'Garansi Resmi'
        ]);

        /* =======================
        * ISI DATA
        * ======================= */
        $no = 1;
        foreach ($data as $d) {
            fputcsv($output, [
                $no++,
                $d->kode_produk,
                $d->nama_produk,
                $d->nama_kategori,
                $d->merek,
                $d->tipe,
                $d->stok,
                $d->harga_jual,
                $d->garansi_toko,
                $d->garansi_resmi,
            ]);
        }

        fclose($output);
        exit;
    }
}