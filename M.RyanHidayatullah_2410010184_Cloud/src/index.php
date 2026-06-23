<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>System Monitor</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #050505;
            font-family: 'Orbitron', sans-serif;
            color: #0ff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .neon-box {
            border: 2px solid #0ff;
            padding: 40px;
            box-shadow: 0 0 20px #0ff, inset 0 0 10px #0ff;
            border-radius: 0;
            background: rgba(0, 255, 255, 0.05);
            text-align: center;
        }
        .btn-neon {
            background: transparent;
            border: 2px solid #0ff;
            color: #0ff;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: 0.3s;
        }
        .btn-neon:hover {
            background: #0ff;
            color: #000;
            box-shadow: 0 0 20px #0ff;
        }
    </style>
</head>
<body>

<div class="neon-box">

<?php
$host = 'db';
$user = 'root';
$pass = 'root';
$db = 'my_first_db';

$conn = mysqli_connect($host, $user, $pass, $db);

if (mysqli_connect_errno()) {
    echo "<h1>❌ KONEKSI GAGAL!</h1>";
    echo "Error: " . mysqli_connect_error();
} else {
    echo "<h1>✅ Sukses Terhubung ke Database MySQL!</h1>";
    echo "<h2>Selamat Datang di Proyek PHP Docker.</h2>";
    mysqli_close($conn);
}
