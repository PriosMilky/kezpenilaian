<?php

class Auth extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->Model('Model_pengguna');
        $this->load->Model('Model_guru');
        $this->load->Model('Model_siswa');
        $this->load->database(); // pastikan koneksi database aktif
        $this->load->library('session');
    }

    function index() {
        $this->load->view('auth/login');
    }

    function chek_login() {
        if (isset($_POST['submit'])) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $login_pengguna = $this->Model_pengguna->chek_login($username, $password);
            $login_guru = $this->Model_guru->chek_login($username, $password);
            $login_siswa = $this->Model_siswa->chek_login($username, $password);

            if (!empty($login_pengguna)) {
                $this->session->set_userdata($login_pengguna);
                redirect('Admin/Dashboard');
            } elseif (!empty($login_guru)) {
                $this->session->set_userdata($login_guru);
                redirect('Admin/Dashboard');
            } elseif (!empty($login_siswa)) {
                $this->session->set_userdata($login_siswa);
                redirect('Admin/Dashboard');
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah!');
                redirect('Auth');
            }
        }
    }

    function Logout() {
        $this->session->sess_destroy();
        redirect('Auth');
    }

    // ========================================================
    // 🔹 Fitur Registrasi Baru (tanpa ganggu fungsi login lama)
    // ========================================================
    public function register() {
        $this->load->view('auth/register');
    }

    public function proses_register() {
        if ($this->input->post('submit')) {
            $nama = $this->input->post('nama');
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            // Validasi sederhana
            if (empty($nama) || empty($username) || empty($password)) {
                $this->session->set_flashdata('error', 'Semua field wajib diisi!');
                redirect('auth/register');
            }

            // Cek apakah username sudah terdaftar
            $cek = $this->db->get_where('user', ['username' => $username])->row_array();
            if ($cek) {
                $this->session->set_flashdata('error', 'username sudah terdaftar, silakan login.');
                redirect('auth/register');
            }

            // Simpan data user baru
            $data = [
                'nama' => $nama,
                'username' => $username,
                'password' => md5($password)
            ];

            $this->db->insert('user', $data);    
            $this->session->set_flashdata('success', 'Pendaftaran berhasil! Silakan login.');
            redirect('auth');
        } else {
            redirect('auth/register');
        }
    }
}

?>
