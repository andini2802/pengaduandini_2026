<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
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

        a {
            text-decoration: none;
        }

        .main {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }

        /* Topbar */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0d7f6;
        }

        .topbar h1 {
            font-size: 2em;
            color: #6b46c1;
        }

        .topbar .logout {
            background-color: #a78bfa;
            color: #fff;
            padding: 8px 16px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .topbar .logout:hover {
            background-color: #7c3aed;
        }

        /* Card */
        .card {
            background-color: #fffafa;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .card h3 {
            margin-bottom: 20px;
            color: #6b46c1;
        }

        /* Filter form */
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 8px 10px;
            border-radius: 6px;
            border: 1px solid #d8b4fe;
            background-color: #f9f5ff;
            color: #3c2f5f;
        }

        .btn {
            background-color: #a78bfa;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #7c3aed;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
        }

        thead {
            background-color: #d8b4fe;
        }

        th {
            font-weight: 600;
            color: #3c2f5f;
        }

        tbody tr {
            border-bottom: 1px solid #e0d7f6;
            transition: background 0.3s;
        }

        tbody tr:nth-child(even) {
            background-color: #f4efff;
        }

        tbody tr:hover {
            background-color: #eaddff;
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

        .status.menunggu { background-color: #a78bfa; }
        .status.diproses { background-color: #7c3aed; }
        .status.selesai { background-color: #6ee7b7; color: #1f2937; }

        /* Detail button */
        .btn-detail {
            background-color: #a78bfa;
            color: #fff;
            padding: 6px 12px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .btn-detail:hover {
            background-color: #7c3aed;
        }

        /* Empty data */
        .empty {
            text-align: center;
            font-style: italic;
            color: #a78bfa;
            padding: 15px 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .filter-grid {
                grid-template-columns: 1fr;
            }

            th, td {
                font-size: 0.9em;
            }

            .topbar h1 {
                font-size: 1.5em;
            }
        }
    </style>
</head>
<body>

<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <h1>Dashboard</h1>
        <a href="Index.php?controller=LoginController&action=logout" class="logout">Logout</a>
    </div>

    <!-- FILTER -->
    <div class="card">
        <h3>Filter Data</h3>
        <form method="get" action="Index.php">
            <input type="hidden" name="controller" value="AdminController">
            <input type="hidden" name="action" value="dashboard">

            <div class="filter-grid">
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal">
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option value="">Semua</option>
                        <?php foreach ($kategoriList as $k): ?>
                            <option value="<?= $k['id_kategori']; ?>">
                                <?= $k['nama_kategori']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Siswa</label>
                    <select name="siswa">
                        <option value="">Semua</option>
                        <?php foreach ($siswaList as $s): ?>
                            <option value="<?= $s['id_user']; ?>">
                                <?= $s['nama']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <button class="btn">Terapkan</button>
        </form>
    </div>

    <!-- TABLE -->
    <div class="card">
        <h3>Data Aspirasi</h3>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Siswa</th>
                    <th>Kategori</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($aspirasi)): ?>
                    <?php foreach ($aspirasi as $a): ?>
                        <tr>
                            <td><?= $a['tanggal']; ?></td>
                            <td><?= $a['nama']; ?></td>
                            <td><?= $a['nama_kategori']; ?></td>
                            <td><?= htmlspecialchars($a['judul']); ?></td>
                            <td>
                                <span class="status <?= strtolower(str_replace(' ', '', $a['status'])); ?>">
                                    <?= $a['status']; ?>
                                </span>
                            </td>
                            <td>
                                <a class="btn-detail"
                                   href="Index.php?controller=AdminController&action=detail&id=<?= $a['id_aspirasi']; ?>">
                                   Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="empty">Tidak ada data</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>