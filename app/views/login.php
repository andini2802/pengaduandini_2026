<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Pengaduan Sekolah</title>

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
   BACKGROUND
========================= */
body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #ede7f6, #f3e5f5);
}

/* =========================
   LOGIN CARD
========================= */
.login-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-card {
    width: 350px;
    background: #ffffff;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(126, 87, 194, 0.2);
    animation: fadeIn 0.5s ease;
}

/* TEXT */
.login-card h2 {
    color: #7e57c2;
    margin-bottom: 5px;
    text-align: center;
}

.login-card p {
    color: #9575cd;
    margin-bottom: 20px;
    text-align: center;
    font-size: 14px;
}

/* LABEL */
.login-card label {
    display: block;
    margin-top: 12px;
    margin-bottom: 5px;
    font-size: 13px;
    color: #6a1b9a;
}

/* INPUT */
.login-card input {
    width: 100%;
    padding: 11px;
    border: 1px solid #d1c4e9;
    border-radius: 8px;
    background: #faf7ff;
    outline: none;
    transition: 0.2s;
}

.login-card input:focus {
    border-color: #7e57c2;
    box-shadow: 0 0 5px rgba(126, 87, 194, 0.3);
}

/* BUTTON */
.btn-primary {
    width: 100%;
    margin-top: 18px;
    padding: 11px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    color: #fff;
    background: linear-gradient(135deg, #9575cd, #7e57c2);
    transition: 0.3s;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #7e57c2, #5e35b1);
    transform: translateY(-2px);
}

/* ANIMATION */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

</head>
<body>

<div class="login-wrapper">
    <div class="login-card">

        <h2>Selamat Datang</h2>
        <p>Silahkan login untuk melanjutkan</p>

        <form method="post" action="Index.php?controller=LoginController&action=proses">

            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <button type="submit" class="btn-primary">Login</button>

        </form>

    </div>
</div>

</body>
</html>