<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Akademik Premium</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    background: linear-gradient(135deg, #e3f2fd, #ffffff);
    display: flex;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    height: 100vh;
    background: rgba(13, 71, 161, 0.95);
    backdrop-filter: blur(10px);
    color: white;
    padding: 25px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.logo {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 40px;
}

.menu a {
    display: block;
    padding: 12px 15px;
    margin-bottom: 12px;
    border-radius: 10px;
    text-decoration: none;
    color: white;
    transition: all 0.25s ease;
}

.menu a:hover {
    background: rgba(255,255,255,0.2);
    transform: translateX(5px);
}

.menu a.active {
    background: white;
    color: #0d47a1;
    font-weight: 600;
}

/* MAIN */
.main {
    flex: 1;
    padding: 40px;
}

.header h1 {
    color: #0d47a1;
    font-weight: 700;
}

.header p {
    color: #666;
    margin-top: 5px;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 25px;
    margin-top: 30px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(12px);
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-6px);
}

/* PROFILE */
.profile {
    display: flex;
    align-items: center;
    gap: 15px;
}

.avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #90caf9, #1976d2);
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

table th {
    background: #1976d2;
    color: white;
    padding: 12px;
    border-radius: 8px;
}

table td {
    padding: 10px;
    border-bottom: 1px solid #eee;
}

/* STAT */
.stat {
    text-align: center;
}

.stat h2 {
    color: #0d47a1;
    font-size: 32px;
}

.stat p {
    color: #777;
}

</style>
</head>
<body>

<div class="sidebar">
    <div>
        <div class="logo">SIAKAD</div>
        <div class="menu">
            <a href="#" class="active">Dashboard</a>
            <a href="#">Jadwal Mata Kuliah</a>
            <a href="#">Profile</a>
            <a href="#">Pengaturan</a>
        </div>
    </div>
    <div>© 2026</div>
</div>

<div class="main">

    <div class="header">
        <h1>Dashboard</h1>
        <p>Sistem Akademik Mahasiswa</p>
    </div>

    <div class="grid">

        <!-- LEFT -->
        <div>
            <div class="card profile">
                <div class="avatar"></div>
                <div>
                    <h3>Zakia Fadol Tamami Al Mabrur</h3>
                    <p style="color:#777">I43252609</p>
                </div>
            </div>

            <div class="card" style="margin-top:20px;">
                <h3>Kartu Hasil Studi</h3>
                <table>
                    <tr>
                        <th>Mata Kuliah</th>
                        <th>Nilai</th>
                    </tr>
                    <tr><td>Bahasa Indonesia</td><td>A</td></tr>
                    <tr><td>Bahasa Inggris</td><td>B</td></tr>
                    <tr><td>Pemrograman Basis Data</td><td>A</td></tr>
                    <tr><td>Manajemen Pemasaran Digital</td><td>B</td></tr>
                    <tr><td>Literasi Digital</td><td>A</td></tr>
                </table>
            </div>
        </div>

        <!-- RIGHT -->
        <div>
            <div class="card stat">
                <h2>3.60</h2>
                <p>IPK</p>
            </div>

            <div class="card stat" style="margin-top:20px;">
                <h2>20</h2>
                <p>Total SKS</p>
            </div>
        </div>

    </div>

</div>

</body>
</html>