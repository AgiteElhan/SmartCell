<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_user');
        $this->load->library(['form_validation', 'session']);
        $this->load->helper(['url', 'form']);
    }

    /* ================= REGISTER ================= */
    public function register()
    {
       $this->form_validation->set_rules(
            'username',
            'Username',
            'required|is_unique[operator.username]'
        );
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/form_regis');
        } else {

            $data = [
                'username'     => $this->input->post('username', TRUE),
                'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
                'password'     => md5($this->input->post('password')), // 🔐 MD5
                'last_login'   => date('Y-m-d H:i:s')
            ];

            $this->model_user->register($data);
            $this->session->set_flashdata('success', 'Registrasi berhasil, silakan login');
            redirect('auth/login');
        }
    }

    /* ================= LOGIN ================= */
    public function login()
    {
        // Jika sudah login, langsung ke dashboard
        if ($this->session->userdata('login') === TRUE) {
            redirect('dashboard');
        }

        // Validasi form
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Tampilkan halaman login
            $this->load->view('auth/form_login');
            return;
        }

        // Ambil input
        $username = $this->input->post('username', TRUE);
        $password = md5($this->input->post('password')); // MD5 sesuai permintaan

        // Ambil operator dari DB
        $operator = $this->model_user->getByUsername($username);

        // Cek login
        if ($operator && $operator->password === $password) {

            // Set session
            $sessionData = [
                'operator_id'   => $operator->id,
                'username'      => $operator->username,
                'nama_lengkap'  => $operator->nama_lengkap,
                'login'         => TRUE
            ];

            $this->session->set_userdata($sessionData);

            // ✅ Tambahkan flashdata notifikasi
            $this->session->set_flashdata('login_success', 'Selamat datang, ' . $operator->nama_lengkap . '!');

            // Redirect ke dashboard
            redirect('dashboard');

        } else {
            $this->session->set_flashdata('error', 'Username atau password salah');
            redirect('auth/login'); // redirect ke login lagi
        }
    }

    public function forgot_password()
    {
        $this->load->view('auth/form_reset'); 
    }

     public function reset_password()
    {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password Baru', 'required|min_length[6]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('forgot_password');
        } else {
            $username = $this->input->post('username');
            $password = md5($this->input->post('password'));

            if ($this->model_user->update_password($username, $password)) {
                $this->session->set_flashdata('success', 'Password berhasil direset. Silakan login.');
                redirect('auth/login');
            } else {
                $this->session->set_flashdata('error', 'Username tidak ditemukan.');
                redirect('auth/forgot_password');
            }
        }
    }


    /* ================= LOGOUT ================= */
    public function logout()
    {
        // Hapus semua session
        $this->session->sess_destroy();

        // Tambahan: mencegah browser cache
        $this->output->set_header('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');
        $this->output->set_header('Cache-Control: post-check=0, pre-check=0', false);
        $this->output->set_header('Pragma: no-cache');

        redirect('auth/login');
    }

}
