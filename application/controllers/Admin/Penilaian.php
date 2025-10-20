<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penilaian extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Model_penilaian');
        $this->load->library('session');
    }

    public function index() {
        $data['penilaian'] = $this->Model_penilaian->get_all();
        $this->template->load('template', 'admin/penilaian/list', $data);
    }

    public function edit($id) {
        $data['penilaian'] = $this->Model_penilaian->get_by_id($id);
        $this->template->load('template', 'admin/penilaian/edit', $data);
    }

    public function update() {
        $id = $this->input->post('id');
        $data = [
            'nama_guru' => $this->input->post('nama_guru'),
            'nip'       => $this->input->post('nip'),
            'c1'        => $this->input->post('c1'),
            'c2'        => $this->input->post('c2'),
            'c3'        => $this->input->post('c3'),
            'c4'        => $this->input->post('c4'),
            'c5'        => $this->input->post('c5'),
            'c6'        => $this->input->post('c6'),
            'c7'        => $this->input->post('c7')
        ];
        $this->Model_penilaian->update($id, $data);
        redirect('admin/penilaian');
    }

    public function delete($id) {
        $this->Model_penilaian->delete($id);
        redirect('admin/penilaian');
    }
}
