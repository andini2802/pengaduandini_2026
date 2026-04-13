<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aspirasi</title>
    <style>
        /* Reset dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f6f3fa; /* ungu soft */
            color: #3c2f5f;
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fffafa;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }

        h3 {
            color: #6b46c1;
            margin-bottom: 20px;
        }

        p {
            margin-bottom: 15px;
        }

        b {
            color: #4a2fa6;
        }

        hr {
            border: none;
            border-top: 2px solid #e0d7f6;
            margin: 25px 0;
        }

        /* Form */
        form label {
            display: block;
            font-weight: 500;
            margin-bottom: 5px;
            color: #4a2fa6;
        }

        form select,
        form textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #d8b4fe;
            background-color: #f9f5ff;
            color: #3c2f5f;
            margin-bottom: 20px;
            font-size: 1em;
        }

        form textarea {
            min-height: 100px;
            resize: vertical;
        }

        button {
            background-color: #a78bfa;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #7c3aed;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }

            h3 {
                font-size: 1.5em;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h3>Detail Aspirasi</h3>

    <p><b>Judul:</b> <?= htmlspecialchars($data['judul']); ?></p>
    <p><b>Isi:</b> <?= htmlspecialchars($data['isi']); ?></p>
    <p><b>Status:</b> <span style="color: <?= ($data['status'] == 'selesai') ? '#6ee7b7' : '#a78bfa'; ?>"><?= htmlspecialchars($data['status']); ?></span></p>

    <?php if ($feedback): ?>
        <p><b>Umpan Balik:</b> <?= htmlspecialchars($feedback['pesan']); ?></p>
    <?php else: ?>
        <p><b>Umpan Balik:</b> Belum ada</p>
    <?php endif; ?>

    <hr>

    <form method="post" action="Index.php?controller=AdminController&action=proses">
        <input type="hidden" name="id_aspirasi" value="<?= htmlspecialchars($data['id_aspirasi']); ?>">

        <label>Status</label>
        <select name="status" required>
            <option value="baru" <?= ($data['status']=='baru') ? 'selected' : ''; ?>>Baru</option>
            <option value="diproses" <?= ($data['status']=='diproses') ? 'selected' : ''; ?>>Diproses</option>
            <option value="selesai" <?= ($data['status']=='selesai') ? 'selected' : ''; ?>>Selesai</option>
        </select>

        <label>Umpan Balik</label>
        <textarea name="pesan" required><?= ($feedback) ? htmlspecialchars($feedback['pesan']) : ''; ?></textarea>

        <button type="submit">Simpan</button>
    </form>
</div>

</body>
</html>