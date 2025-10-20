<?php
class Model_penilaian extends CI_Model {

    public function get_all() {
        return $this->db->get('penilaian')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('penilaian', ['id' => $id])->row();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('penilaian', $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        $this->db->delete('penilaian');
    }
}
