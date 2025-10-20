<div class="panel panel-default">
    <div class="panel-heading">Edit Data Guru</div>
    <div class="panel-body">
        <form action="<?= site_url('Admin/Guru/update') ?>" method="post">
            <input type="hidden" name="id_guru" value="<?= $guru->id_guru ?>">

            <div class="form-group">
                <label>Nama Guru</label>
                <input type="text" name="nama_guru" class="form-control" value="<?= $guru->nama_guru ?>" required>
            </div>

            <div class="form-group">
                <label>NIP</label>
                <input type="text" name="nip" class="form-control" value="<?= $guru->nip ?>" required>
            </div>

            <div class="form-group">
                <label>Mata Pelajaran</label>
                <input type="text" name="mapel" class="form-control" value="<?= $guru->mapel ?>" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required><?= $guru->alamat ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="<?= site_url('Admin/Guru') ?>" class="btn btn-default">Kembali</a>
        </form>
    </div>
</div>
