<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku - UTS Library</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 40px;
            color: #333;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
        }
        h2 {
            margin-top: 0;
            color: #2c3e50;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .btn-tambah {
            display: inline-block;
            background-color: #2ecc71;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin-bottom: 20px;
            transition: background 0.3s;
        }
        .btn-tambah:hover {
            background-color: #27ae60;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #34495e;
            color: white;
            text-align: left;
            padding: 15px;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .badge-year {
            background: #e1e8ed;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9em;
            font-weight: 600;
        }
        .btn-edit {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
            margin-right: 10px;
        }
        .btn-edit:hover { text-decoration: underline; }
        .btn-delete {
            color: #e74c3c;
            text-decoration: none;
            font-weight: 600;
        }
        .btn-delete:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <h2>UTS: Manajemen Perpustakaan</h2>
    
    <a href="/books/create" class="btn-tambah">+ Tambah Buku Baru</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($books)) : ?>
                <?php $no = 1; // Variabel pembantu untuk nomor urut ?>
                <?php foreach ($books as $b) : ?>
                <tr>
                    <td><strong><?= $no++; ?></strong></td> 
                    <td><?= $b['title']; ?></td>
                    <td><?= $b['author']; ?></td>
                    <td><?= $b['publisher']; ?></td>
                    <td><span class="badge-year"><?= $b['year']; ?></span></td>
                    <td style="text-align: center;">
                        <a href="/books/edit/<?= $b['id']; ?>" class="btn-edit">Edit</a>
                        <a href="/books/delete/<?= $b['id']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #999; padding: 30px;">Belum ada data buku.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>