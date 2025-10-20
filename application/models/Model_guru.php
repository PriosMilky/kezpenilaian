<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_guru extends CI_Model {

    public function get_all() {
        return $this->db->get('guru')->result();
    }

    public function add() {
        $data = [
            'nama_guru' => $this->input->post('nama_guru'),
            'nip'       => $this->input->post('nip'),
            'jabatan'   => $this->input->post('jabatan'),
            'username'  => $this->input->post('nip'),
            'password'  => $this->input->post('nip'),
            'level'     => 2
        ];
        $this->db->insert('guru', $data);
    }

    public function edit() {
        $id = $this->input->post('id_guru');
        $data = [
            'nama_guru' => $this->input->post('nama_guru'),
            'nip'       => $this->input->post('nip'),
            'jabatan'   => $this->input->post('jabatan')
        ];
        $this->db->where('id_guru', $id);
        $this->db->update('guru', $data);
    }

    public function hapus($id) {
        $this->db->where('id_guru', $id);
        $this->db->delete('guru');
    }
}
?>
