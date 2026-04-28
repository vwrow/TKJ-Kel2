<?php
$nama_kelompok = "SnoopyFan";
$kelas = "XI RPL 7";

$anggota = [
    [
        "nama" => "Keyza Alvaro Faiq",
        "absen" => 14,
        "foto" => "varo.jpeg"
    ],
    [
        "nama" => "Keyza Nadine Kusuma Ramadani",
        "absen" => 15,
        "foto" => "keyza.jpeg"
    ],
    [
        "nama" => "Lanang Tegar Cahyo Islam",
        "absen" => 17,
        "foto" => "tegar.jpeg"
    ],
    [
        "nama" => "Shifa Zahra Novrisha",
        "absen" => 31,
        "foto" => "shifa.jpeg"
    ],
    [
        "nama" => "Talitha Alya Aurely",
        "absen" => 33,
        "foto" => "talitha.jpeg"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Kelompok <?= $nama_kelompok; ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e6f4ff;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 800px;
            margin: auto;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #1e88e5;
            margin-top: 30px;
        }
        .kelas {
            text-align: center;
            color: #555;
            margin-bottom: 30px;
            font-size: 1.2rem;
        }
        
        /* The Card Styling */
        .card {
            background-color: #ffffff;
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            
            /* Animation Setup */
            transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
            cursor: pointer;
        }

        /* The Movement Effect (Like in the video) */
        .card:hover {
            transform: translateY(-10px); /* Lifts the card up */
            box-shadow: 0 12px 25px rgba(0,0,0,0.15); /* Stronger shadow when lifted */
            background-color: #fcfdfe;
        }

        .card img {
            width: 110px;
            height: 140px;
            object-fit: cover;
            border-radius: 10px;
            margin-right: 25px;
            border: 3px solid #90caf9;
            transition: transform 0.3s ease;
        }

        /* Subtle zoom on the photo when hovering over the card */
        .card:hover img {
            transform: scale(1.05);
        }

        .biodata p {
            margin: 8px 0;
            color: #333;
            font-size: 1rem;
        }
        .biodata strong {
            color: #1e88e5;
        }

        .footer {
            text-align: center;
            margin-top: 50px;
            padding-bottom: 30px;
            color: #777;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Kelompok <?= $nama_kelompok; ?></h1>
    <div class="kelas">Kelas <?= $kelas; ?></div>

    <?php foreach ($anggota as $a): ?>
        <div class="card">
            <img src="images/<?= $a['foto']; ?>" alt="<?= $a['nama']; ?>">
            
            <div class="biodata">
                <p><strong>Nama:</strong> <?= $a['nama']; ?></p>
                <p><strong>No Absen:</strong> <?= $a['absen']; ?></p>
                <p><strong>Kelas:</strong> <?= $kelas; ?></p>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="footer">
        Praktikum Web Server Dinamis PHP • <?= date("Y"); ?>
    </div>
</div>

</body>
</html>