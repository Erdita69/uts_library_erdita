<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - UTS Library</title>
    <style>
        /* Gaya CSS sama dengan create untuk konsistensi */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
        }
        .form-card {
            background: white;
            width: 100%;
            max-width: 500px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
        }
        h2 {
            margin-top: 0;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #34495e;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 16px;
        }
        input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.2);
        }
        .btn-group {
            margin-top: 25px;
            display: flex;
            gap: 10px;
        }
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            flex: 2;
            transition: background 0.3s;
        }
        button:hover { background-color: #2980b9; }
        .btn-back {
            background-color: #95a5a6;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 6px;
            text-align: center;
            flex: 1;
            font-weight: bold;
        }
        .btn-back:hover { background-color: #7f8c8d; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Edit Data Buku</h2>
    
    <form action="/books/update/<?= $book['id']; ?>" method="post">
        <?= csrf_field(); ?>
        
        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" name="title" value="<?= $book['title']; ?>" required>
        </div>

        <div class="form-group">
            <label>Penulis (Author)</label>
            <input type="text" name="author" value="<?= $book['author']; ?>">
        </div>

        <div class="form-group">
            <label>Penerbit (Publisher)</label>
            <input type="text" name="publisher" value="<?= $book['publisher']; ?>">
        </div>

        <div class="form-group">
            <label>Tahun Terbit</label>
            <input type="number" name="year" value="<?= $book['year']; ?>" min="1900" max="2099">
        </div>

        <div class="btn-group">
            <button type="submit">Update Data</button>
            <a href="/books" class="btn-back">Batal</a>
        </div>
    </form>
</div>

</body>
</html>