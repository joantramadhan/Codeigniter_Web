<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<div class="container mt-5">
    <h3>Tambah Artikel Baru</h3>
    <form action="/artikel/simpan" method="post">
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Isi Artikel</label>
            <textarea name="isi" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="dashboard" class="btn btn-secondary">Kembali</a>
    </form>
</div>