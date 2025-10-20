<?php
if ($this->session->flashdata('Berhasil')) {
    echo "<div class='alert alert-info'>" . $this->session->flashdata('Berhasil') . "</div>";
} elseif ($this->session->flashdata('Hapus')) {
    echo "<div class='alert alert-danger'>" . $this->session->flashdata('Hapus') . "</div>";
} elseif ($this->session->flashdata('edit')) {
    echo "<div class='alert alert-success'>" . $this->session->flashdata('edit') . "</div>";
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Data Guru</h4>
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahModal">Tambah Guru</button>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Guru</th>
            <th>NIP</th>
            <th>Jabatan</th>
            <th width="150px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach($guru as $g): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $g->nama_guru ?></td>
            <td><?= $g->nip ?></td>
            <td><?= $g->jabatan ?></td>
            <td>
                <button 
                    class="btn btn-warning btn-sm editBtn"
                    data-id="<?= $g->id_guru ?>"
                    data-nama="<?= $g->nama_guru ?>"
                    data-nip="<?= $g->nip ?>"
                    data-jabatan="<?= $g->jabatan ?>"
                    data-toggle="modal" data-target="#editModal">Edit</button>

                <a href="<?= site_url('Admin/Guru/hapus/'.$g->id_guru) ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="tambahModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="<?= site_url('Admin/Guru/add') ?>" method="post">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Tambah Guru</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
              <label>Nama Guru</label>
              <input type="text" name="nama_guru" class="form-control" required>
          </div>
          <div class="form-group">
              <label>NIP</label>
              <input type="text" name="nip" class="form-control" required>
          </div>
          <div class="form-group">
              <label>Jabatan</label>
              <input type="text" name="jabatan" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="<?= site_url('Admin/Guru/edit') ?>" method="post">
      <div class="modal-content">
        <div class="modal-header bg-warning text-dark">
          <h5 class="modal-title">Edit Guru</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_guru" id="edit_id">
          <div class="form-group">
              <label>Nama Guru</label>
              <input type="text" name="nama_guru" id="edit_nama" class="form-control" required>
          </div>
          <div class="form-group">
              <label>NIP</label>
              <input type="text" name="nip" id="edit_nip" class="form-control" required>
          </div>
          <div class="form-group">
              <label>Jabatan</label>
              <input type="text" name="jabatan" id="edit_jabatan" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-warning">Update</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
$(document).ready(function(){
  $('.editBtn').on('click', function(){
      var id = $(this).data('id');
      var nama = $(this).data('nama');
      var nip = $(this).data('nip');
      var jabatan = $(this).data('jabatan');

      $('#edit_id').val(id);
      $('#edit_nama').val(nama);
      $('#edit_nip').val(nip);
      $('#edit_jabatan').val(jabatan);
  });
});
</script>
