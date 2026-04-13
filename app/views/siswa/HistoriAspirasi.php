<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Aspirasi</title>
    <style>
        /* Reset dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f6f3fa; /* ungu soft sangat ringan */
            color: #3c2f5f;
            line-height: 1.6;
        }

        .wrapper {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fffafa;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #6b46c1; /* ungu utama */
            font-size: 2em;
            margin-bottom: 10px;
        }

        .header p {
            color: #7b5fc0;
            font-size: 1em;
        }

        /* Table */
        .card-table table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
        }

        .card-table th, 
        .card-table td {
            padding: 12px 15px;
            text-align: left;
        }

        .card-table thead {
            background-color: #d8b4fe; /* ungu lembut */
        }

        .card-table th {
            color: #3c2f5f;
            font-weight: 600;
        }

        .card-table tbody tr {
            border-bottom: 1px solid #e0d7f6;
            transition: background 0.3s;
        }

        .card-table tbody tr:nth-child(even) {
            background-color: #f4efff;
        }

        .card-table tbody tr:hover {
            background-color: #eaddff;
        }

        .card-table .judul {
            font-weight: 500;
            color: #4a2fa6;
        }

        /* Status */
        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9em;
            color: #fff;
            display: inline-block;
            text-align: center;
        }

        .status.waiting {
            background-color: #a78bfa;
        }

        .status.process {
            background-color: #7c3aed;
        }

        .status.done {
            background-color: #6ee7b7;
            color: #1f2937;
        }

        .no-feedback {
            color: #9ca3af;
            font-style: italic;
        }

        /* No data */
        .no-data {
            text-align: center;
            padding: 20px;
            font-style: italic;
            color: #a78bfa;
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 30px;
        }

        .btn-back {
            background-color: #a78bfa;
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-back:hover {
            background-color: #7c3aed;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="wrapper">

    <header class="header">
        <h1>📊 Histori Aspirasi</h1>
        <p>Lihat semua aspirasi yang pernah kamu kirim</p>
    </header>

    <section class="card-table">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Feedback</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($histori)): ?>
                    <?php foreach ($histori as $h): ?>

                        <?php
                            $statusClass = strtolower($h['status']);
                            if ($h['status'] == 'Menunggu') $statusClass = 'waiting';
                            elseif ($h['status'] == 'Diproses') $statusClass = 'process';
                            elseif ($h['status'] == 'Selesai') $statusClass = 'done';
                        ?>

                        <tr>
                            <td><?= $h['tanggal']; ?></td>
                            <td><?= $h['nama_kategori']; ?></td>
                            <td class="judul"><?= htmlspecialchars($h['judul']); ?></td>
                            <td><span class="status <?= $statusClass; ?>"><?= $h['status']; ?></span></td>
                            <td>
                                <?php
                                    $fb = (new AspirasiModel())->getFeedback($h['id_aspirasi']);
                                    if ($fb && !empty($fb['pesan'])) {
                                        echo htmlspecialchars($fb['pesan']);
                                    } else {
                                        echo '<span class="no-feedback">Belum ada</span>';
                                    }
                                ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="no-data">Tidak ada data</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

    <footer class="footer">
        <a href="Index.php?controller=SiswaController&action=dashboard" class="btn-back">⬅ Kembali ke Dashboard</a>
    </footer>

</div>

</body>
</html>