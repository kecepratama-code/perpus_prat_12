<table class="table">
    <thead>
        <tr>
            <th>Nama Peminjam</th>
            <th>Buku</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($peminjaman as $p) : ?>
        <tr>
            <td><?= $p->nama_anggota; ?></td>
            <td><?= $p->judul_buku; ?></td>
            <td><?= $p->penerbit; ?></td>
            <td><?= $p->tahun_terbit; ?></td>
            <td>
                <span class="badge <?= $p->status == 'dipinjam' ? 'bg-warning' : 'bg-success'; ?>">
                    <?= $p->status; ?>
                </span>
            </td>
            <td>
                <a href="<?= base_url('admin/kembalikan/'.$p->id_peminjaman); ?>" class="btn btn-sm btn-primary">Kembalikan</a>
                <a href="<?= base_url('admin/hapus_pinjam/'.$p->id_peminjaman); ?>" class="btn btn-sm btn-danger">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>