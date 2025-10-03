<?php
session_start();

// Inisialisasi data jika belum ada di session
if (!isset($_SESSION['mahasiswa'])) {
    $_SESSION['mahasiswa'] = [
        [
            "nim" => "062430701391",
            "nama" => "ahmad",
            "email" => "ahmad@gmail.com",
            "jurusan" => "Informatika",
            "nilai" => ["tugas" => 50, "uts" => 60, "uas" => 65]
        ],
        [
            "nim" => "062430701392",
            "nama" => "Paisol",
            "email" => "Paisol@gmail.com",
            "jurusan" => "Teknik Komputer",
            "nilai" => ["tugas" => 75, "uts" => 80, "uas" => 88]
        ],
        [
            "nim" => "062430701492",
            "nama" => "Humam",
            "email" => "Humam@gmail.com",
            "jurusan" => "Teknik Komputer",
            "nilai" => ["tugas" => 90, "uts" => 92, "uas" => 95]
        ],
        [
            "nim" => "062430701394",
            "nama" => "Rendi",
            "email" => "Rendi@gmail.com",
            "jurusan" => "Informatika",
            "nilai" => ["tugas" => 85, "uts" => 89, "uas" => 93]
        ],
        [
            "nim" => "062430701495",
            "nama" => "Rafi",
            "email" => "Rafi@gmail.com",
            "jurusan" => "Sistem Informasi",
            "nilai" => ["tugas" => 70, "uts" => 78, "uas" => 82]
        ],
    ];
}

// Menangani form input
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
    $newData = [
        "nim" => $_POST["nim"],
        "nama" => $_POST["nama"],
        "email" => $_POST["email"],
        "jurusan" => $_POST["jurusan"],
        "nilai" => [
            "tugas" => (int)$_POST["tugas"],
            "uts" => (int)$_POST["uts"],
            "uas" => (int)$_POST["uas"]
        ]
    ];
    $_SESSION['mahasiswa'][] = $newData;
}

$mahasiswa = $_SESSION['mahasiswa'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f7f7f7;
        }

        h2, h3 {
            text-align: center;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
            background-color: white;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #484848;
            color: white;
        }

        /* FORM STYLE */
        form {
            width: 90%;
            margin: 30px auto;
            padding: 20px;
            background-color: white;
            border: 1px solid #ccc;
        }

        table.form-table {
            width: 100%;
            border: none;
        }

        table.form-table td {
            padding: 10px;
            border: none;
        }

        input[type="text"],
        input[type="number"] {
            width: 95%;
            padding: 8px;
            border: 1px solid #999;
            border-radius: 4px;
        }

        input[type="submit"] {
            padding: 10px 20px;
            background-color: #484848;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        input[type="submit"]:hover {
            background-color: #333;
        }
    </style>
</head>
<body>

<h2>Data Mahasiswa</h2>

<table>
    <tr>
        <th rowspan="2">NIM</th>
        <th rowspan="2">Nama</th>
        <th rowspan="2">Email</th>
        <th rowspan="2">Jurusan</th>
        <th colspan="3">Nilai</th>
        <th rowspan="2">Rata-rata</th>
        <th rowspan="2">Lulus</th>
    </tr>
    <tr>
        <th>Tugas</th>
        <th>UTS</th>
        <th>UAS</th>
    </tr>

    <?php foreach ($mahasiswa as $mhs): ?>
        <?php
            $nilai = $mhs["nilai"];
            $rata2 = round(($nilai["tugas"] + $nilai["uts"] + $nilai["uas"]) / 3, 2);
            $status = ($rata2 >= 70) ? "Lulus" : "Tidak Lulus";
        ?>
        <tr>
            <td><?= htmlspecialchars($mhs["nim"]); ?></td>
            <td><?= htmlspecialchars($mhs["nama"]); ?></td>
            <td><?= htmlspecialchars($mhs["email"]); ?></td>
            <td><?= htmlspecialchars($mhs["jurusan"]); ?></td>
            <td><?= $nilai["tugas"]; ?></td>
            <td><?= $nilai["uts"]; ?></td>
            <td><?= $nilai["uas"]; ?></td>
            <td><?= $rata2; ?></td>
            <td style="color: <?= $status === 'Lulus' ? 'green' : 'red'; ?>;"><?= $status; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Tambah Data Mahasiswa</h3>

<form method="post">
    <table class="form-table">
        <tr>
            <td><label for="nim">NIM</label></td>
            <td><input type="text" name="nim" id="nim" required></td>
            <td><label for="nama">Nama</label></td>
            <td><input type="text" name="nama" id="nama" required></td>
        </tr>
        <tr>
            <td><label for="email">Email</label></td>
            <td><input type="text" name="email" id="email" required></td>
            <td><label for="jurusan">Jurusan</label></td>
            <td><input type="text" name="jurusan" id="jurusan" required></td>
        </tr>
        <tr>
            <td><label for="tugas">Nilai Tugas</label></td>
            <td><input type="number" name="tugas" id="tugas" required></td>
            <td><label for="uts">Nilai UTS</label></td>
            <td><input type="number" name="uts" id="uts" required></td>
        </tr>
        <tr>
            <td><label for="uas">Nilai UAS</label></td>
            <td><input type="number" name="uas" id="uas" required></td>
            <td colspan="2">
                <input type="submit" name="submit" value="Tambah Mahasiswa">
            </td>
        </tr>
    </table>
</form>

</body>
</html>
