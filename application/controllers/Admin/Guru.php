<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guru extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Model_guru');
        $this->load->library('session');
    }

    public function index() {
        $data['guru'] = $this->Model_guru->get_all();
        $this->template->load('template', 'guru/list', $data);
    }

    public function add() {
        $this->Model_guru->add();
        $this->session->set_flashdata('Berhasil', 'Data guru berhasil ditambahkan.');
        redirect('Admin/Guru');
    }

    public function edit() {
        $this->Model_guru->edit();
        $this->session->set_flashdata('edit', 'Data guru berhasil diperbarui.');
        redirect('Admin/Guru');
    }

    public function hapus($id) {
        $this->Model_guru->hapus($id);
        $this->session->set_flashdata('Hapus', 'Data guru berhasil dihapus.');
        redirect('Admin/Guru');
    }
}
?>
