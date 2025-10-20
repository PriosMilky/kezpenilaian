<div class="panel panel-default">
    <div class="panel-heading">
        <strong>DATA PENILAIAN GURU</strong>
        <a href="<?php echo site_url('admin/penilaian/tambah'); ?>" class="btn btn-primary btn-sm pull-right">TAMBAH NILAI</a>
    </div>
    <div class="panel-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>C1</th>
                    <th>C2</th>
                    <th>C3</th>
                    <th>C4</th>
                    <th>C5</th>
                    <th>C6</th>
                    <th>C7</th>
                    <th>Aksi Edit</th>
                    <th>Aksi Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($penilaian as $p): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $p->nama_guru ?></td>
                    <td><?= $p->nip ?></td>
                    <td><?= $p->c1 ?></td>
                    <td><?= $p->c2 ?></td>
                    <td><?= $p->c3 ?></td>
                    <td><?= $p->c4 ?></td>
                    <td><?= $p->c5 ?></td>
                    <td><?= $p->c6 ?></td>
                    <td><?= $p->c7 ?></td>
                    <td>
                        <a href="<?= site_url('admin/penilaian/edit/'.$p->id) ?>" class="btn btn-info btn-sm">Edit</a>
                    </td>
                    <td>
                        <a href="<?= site_url('admin/penilaian/delete/'.$p->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
