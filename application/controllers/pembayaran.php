<?php
class pembayaran extends ci_controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('model_pembayaran');
        $this->load->helper('url');
        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }
    }

    function index()
    {
        $data['title'] = 'SmartCell - Metode Pembayaran';
        $data['header'] = 'Data pembayaran';
        $data['record'] = $this->model_pembayaran->tampildata();
        //$this->load->view('pembayaran/lihat_data',$data);
        $this->template->load('template', 'pembayaran/lihat_data', $data);
    }

    public function loadData()
    {
        $keyword = $this->input->post('search');
        $limit   = (int) $this->input->post('paginate');
        $page    = (int) $this->input->post('page');

        if ($limit <= 0) $limit = 10;
        if ($page <= 0) $page = 1;

        $offset = ($page - 1) * $limit;

        $data['record'] = $this->model_pembayaran
            ->getData($keyword, $limit, $offset)
            ->result();

        $this->load->view('pembayaran/table', $data);
    }

    function post()
    {
        $data['title'] = "SmartCell - Tambah Data pembayaran";
        if (isset($_POST['submit'])) {
            $metode_pembayaran = $this->input->post('metode_pembayaran', true);
            $data = array(
                'metode_pembayaran' => $metode_pembayaran
            );
            $this->db->insert('pembayaran', $data);
            $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Pembayaran berhasil ditambahkan'
            ]);
            redirect('pembayaran');
        } else {
            $this->template->load('template', 'pembayaran/form_input', $data);
        }
    }
    function edit()
    {
        $data['title'] = 'SmartCell - Edit Metode Pembayaran';

        if (isset($_POST['submit'])) {
            // Proses update data pembayaran
            $id        = $this->input->post('id', true);
            $metode_pembayaran      = $this->input->post('metode_pembayaran', true);
            if (empty($nama_pembayaran)) {
                $data = array(
                    'metode_pembayaran'       => $metode_pembayaran,

                    
                );
            } else {
                $data = array(
                    'metode_pembayaran'       => $metode_pembayaran,
                );
            }


            $this->db->where('id_pembayaran', $id);
            $this->db->update('pembayaran', $data);
            $this->session->set_flashdata('swal', [
                'icon'  => 'success',
                'title' => 'Berhasil',
                'text'  => 'Data Pembayaran berhasil diperbarui'
            ]);
            redirect('pembayaran');
        } else {
            $id = $this->uri->segment(3);
            $data['record'] = $this->model_pembayaran->get_one($id)->row_array();
            $this->template->load('template', 'pembayaran/form_edit', $data);
        }
    }

    public function delete()
    {
        $id = $this->uri->segment(3);

        if (!$id) {
            redirect('pembayaran');
            return;
        }

        // CEK: apakah supplier dipakai di pembelian
        $dipakai = $this->db
            ->where('id_pembayaran', $id)
            ->count_all_results('pembayaran');

        if ($dipakai > 0) {
            $this->session->set_flashdata('swal', [
                'icon'  => 'error',
                'title' => 'Gagal',
                'text'  => 'Pembayaran tidak bisa dihapus karena masih digunakan pada data penjualan'
            ]);
            redirect('pembayaran');
            return;
        }

        // HAPUS supplier
        $this->model_pembayaran->delete($id);

        $this->session->set_flashdata('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil',
            'text'  => 'Metode Pembayaran berhasil dihapus'
        ]);

        redirect('pembayaran');
    }

    public function pdf()
    {
        $this->load->model('model_pembayaran');
        $this->load->library('pdf');

        $data['pembayaran'] = $this->model_pembayaran->get_all();

        if (empty($data['pembayaran'])) {
            show_404();
        }

        $html = $this->load->view('laporan/laporan_pembayaran', $data, true);

        $this->pdf->generate(
            $html,
            'Laporan_Data_Metode_Pembayaran_' . date('Ymd'),
            'A4',
            'landscape'
        );
    }

    public function export_excel()
    {
        $this->load->model('model_pembayaran');
        $data = $this->model_pembayaran->get_all();

        $filename = 'laporan_metode_pembayaran_' . date('YmdHis') . '.csv';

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
        fputcsv($output, ['LAPORAN DATA METODE PEMBAYARAN']);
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
            'Metode Pembayaran'
        ]);

        /* =======================
        * ISI DATA
        * ======================= */
        $no = 1;
        foreach ($data as $d) {
            fputcsv($output, [
                $no++,
                $d->metode_pembayaran
            ]);
        }

        fclose($output);
        exit;
    }
}
