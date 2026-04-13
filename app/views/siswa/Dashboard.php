<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Siswa</title>

<style>
/* =========================
   RESET
========================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

/* =========================
   BODY
========================= */
body {
    background: #f3efff;
    color: #333;
}

/* =========================
   LAYOUT
========================= */
.layout {
    display: flex;
    min-height: 100vh;
}

/* =========================
   SIDEBAR
========================= */
.sidebar {
    width: 250px;
    background: linear-gradient(180deg, #9575cd, #7e57c2);
    color: #fff;
    padding: 20px;
}

.sidebar h2 {
    margin-bottom: 25px;
}

.sidebar ul {
    list-style: none;
}

.sidebar ul li {
    margin-bottom: 12px;
}

.sidebar ul li a {
    display: block;
    padding: 10px;
    border-radius: 8px;
    color: #fff;
    text-decoration: none;
    transition: 0.2s;
}

.sidebar ul li a:hover {
    background: rgba(255,255,255,0.2);
}

/* =========================
   MAIN
========================= */
.main {
    flex: 1;
    padding: 20px;
}

/* =========================
   TOPBAR
========================= */
.topbar {
    background: #ffffff;
    padding: 15px 20px;
    border-radius: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(126, 87, 194, 0.1);
}

.user {
    color: #7e57c2;
    font-weight: bold;
}

/* =========================
   CARD
========================= */
.card {
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.welcome h2 {
    color: #7e57c2;
}

/* =========================
   GRID
========================= */
.card-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

/* =========================
   ACTION CARD
========================= */
.card.action {
    text-align: center;
    transition: 0.3s;
}

.card.action:hover {
    transform: translateY(-5px);
}

.card.action h3 {
    color: #6a1b9a;
}

.card.action p {
    color: #666;
    margin-top: 5px;
}

.card.action a {
    display: inline-block;
    margin-top: 10px;
    color: #8e24aa;
    font-weight: bold;
    text-decoration: none;
}

.card.action a:hover {
    text-decoration: underline;
}

/* =========================
   RESPONSIVE
========================= */
@media (max-width: 768px) {
    .layout {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        text-align: center;
    }

    .card-container {
        grid-template-columns: 1fr;
    }
}
</style>

</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2>🎓 Siswa</h2>

        <ul>
            <li><a href="Index.php?controller=SiswaController&action=dashboard">🏠 Dashboard</a></li>
            <li><a href="Index.php?controller=AspirasiController&action=tambah">➕ Tambah Aspirasi</a></li>
            <li><a href="Index.php?controller=SiswaController&action=histori">📜 Histori</a></li>
            <li><a href="Index.php?controller=LoginController&action=logout">🚪 Logout</a></li>
        </ul>
    </aside>

    <!-- MAIN -->
    <main class="main">

        <!-- TOPBAR -->
        <div class="topbar">
            <h3>Dashboard</h3>

            <div class="user">
                👤 <?= $_SESSION['user']['nama'] ?? 'User'; ?>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="content">

            <div class="card welcome">
                <h2>Halo 👋</h2>
                <p>Selamat datang di dashboard aspirasi siswa</p>
            </div>

            <div class="card-container">

                <div class="card action">
                    <h3>➕ Tambah Aspirasi</h3>
                    <p>Kirim laporan atau saran baru</p>
                    <a href="Index.php?controller=AspirasiController&action=tambah">Masuk →</a>
                </div>

                <div class="card action">
                    <h3>📜 Histori</h3>
                    <p>Lihat semua laporan kamu</p>
                    <a href="Index.php?controller=SiswaController&action=histori">Lihat →</a>
                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>