<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">     </head> 
<div class="container mt-5">
    <h2>Dashboard Admin</h2>
    <a href="/admin/tambah" class="btn btn-success mb-3">Tambah Artikel Baru</a>
    <table class="table">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($artikel as $a) : ?>
            <tr>
                <td><?= $a['judul']; ?></td>
                <td>
                    <a href="/admin/edit/<?= $a['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="/admin/hapus/<?= $a['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="/auth/loginAdmin" class="btn btn-secondary">Logout</a>
</div>