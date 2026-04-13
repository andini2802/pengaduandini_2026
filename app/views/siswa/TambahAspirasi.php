<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Aspirasi</title>
    <style>
        /* Reset dan gaya dasar */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-wrapper {
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }

        .card {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 10px;
            color: #333;
            text-align: center;
        }

        .subtitle {
            margin-bottom: 20px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }

        .input-group {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }

        .input-group label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        .input-group input,
        .input-group select,
        .input-group textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            width: 100%;
            transition: border-color 0.3s;
        }

        /* Fokus menjadi ungu */
        .input-group input:focus,
        .input-group select:focus,
        .input-group textarea:focus {
            border-color: #8a2be2; /* ungu */
            outline: none;
        }

        button.btn {
            width: 100%;
            padding: 12px;
            background-color: #8a2be2; /* ungu */
            color: #fff;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        /* Hover tombol */
        button.btn:hover {
            background-color: #5d1ea6; /* ungu lebih gelap */
        }
    </style>
</head>
<body>

<div class="form-wrapper">
    <div class="card form-card">

        <h2>Form Aspirasi Siswa</h2>
        <p class="subtitle">Sampaikan pendapatmu dengan sopan dan jelas</p>

        <form method="post" action="Index.php?controller=AspirasiController&action=simpan">

            <div class="input-group">
                <label for="kategori">Kategori</label>
                <select name="id_kategori" id="kategori" required>
                    <?php foreach ($kategori as $k): ?>
                        <option value="<?= htmlspecialchars($k['id_kategori']); ?>">
                            <?= htmlspecialchars($k['nama_kategori']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="input-group">
                <label for="judul">Judul Aspirasi</label>
                <input type="text" name="judul" id="judul" placeholder="Contoh: Fasilitas Sekolah" required>
            </div>

            <div class="input-group">
                <label for="isi">Isi Aspirasi</label>
                <textarea name="isi" id="isi" rows="5" placeholder="Tuliskan aspirasi kamu di sini..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Kirim Sekarang</button>

        </form>

    </div>
</div>

</body>
</html>