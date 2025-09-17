<?php
$hasil = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $kelas = $_POST['pilihan'];
    $nilai = $_POST['nilai'];

    // Switch case untuk predikat nilai
    switch (true) {
        case ($nilai >= 90 && $nilai <= 100):
            $predikat = "A (Sangat Baik)";
            break;
        case ($nilai >= 80 && $nilai < 90):
            $predikat = "B (Baik)";
            break;
        case ($nilai >= 70 && $nilai < 80):
            $predikat = "C (Cukup)";
            break;
        case ($nilai >= 60 && $nilai < 70):
            $predikat = "D (Kurang)";
            break;
        case ($nilai < 60):
            $predikat = "E (Sangat Kurang)";
            break;
        default:
            $predikat = "Nilai tidak valid";
            break;
    }

    $hasil = "
    <div class='hasil'>
        <h2>Hasil Penilaian</h2>
        <table>
            <tr><th>Nama Lengkap</th><td>$nama</td></tr>
            <tr><th>Kelas</th><td>XI $kelas</td></tr>
            <tr><th>Nilai</th><td>$nilai</td></tr>
            <tr><th>Predikat</th><td>$predikat</td></tr>
        </table>
        <br>
        <a href='switch.html' class='btn'>Kembali</a>
    </div>
    ";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Hasil Penilaian Siswa SMKN 3 Palu</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: #0b0c10;
            color: #c5c6c7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            flex-direction: column;
        }
        .hasil {
            background: #1f2833;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px #45a29e;
            max-width: 400px;
            width: 100%;
            animation: fadeIn 1s ease-in-out;
        }
        h2 {
            font-size: 2rem;
            font-weight: bold;
            color: #66fcf1;
            text-shadow: 0 0 10px #45a29e;
            margin-bottom: 20px;
            animation: glowText 2s ease-in-out infinite alternate;
        }
        @keyframes glowText {
            from {
                text-shadow: 0 0 5px #45a29e, 0 0 10px #45a29e, 0 0 20px #45a29e;
            }
            to {
                text-shadow: 0 0 15px #66fcf1, 0 0 30px #66fcf1, 0 0 40px #66fcf1;
            }
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th, td {
            text-align: left;
            padding: 8px 12px;
            border-bottom: 1px solid #45a29e;
        }
        th {
            color: #66fcf1;
            width: 40%;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #45a29e 0%, #66fcf1 100%);
            color: #0b0c10;
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 0 10px #45a29e;
            transition: all 0.3s ease;
        }
        .btn:hover {
            background: linear-gradient(135deg, #66fcf1 0%, #45a29e 100%);
            box-shadow: 0 0 20px #66fcf1;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <?= $hasil ?>
</body>
</html>