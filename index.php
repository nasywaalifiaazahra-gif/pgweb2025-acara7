<?php
// ===== Latihan 7A: Iterasi Array Kecamatan di Sleman =====

// Buat array berisi 17 nama kecamatan di Kabupaten Sleman
$kecamatan = [
    "Gamping",
    "Godean",
    "Moyudan",
    "Minggir",
    "Seyegan",
    "Tempel",
    "Turi",
    "Pakem",
    "Cangkringan",
    "Ngemplak",
    "Ngaglik",
    "Mlati",
    "Depok",
    "Berbah",
    "Prambanan",
    "Kalasan",
    "Sleman"
];

// Tampilkan data dalam bentuk tabel HTML
echo "<h2>Daftar Kecamatan di Kabupaten Sleman</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse:collapse;'>";
echo "<tr style='background:#dfe6e9; text-align:center;'>
        <th>No</th>
        <th>Nama Kecamatan</th>
      </tr>";

// Iterasi array (foreach)
$no = 1;
foreach ($kecamatan as $nama) {
    echo "<tr>
            <td align='center'>$no</td>
            <td>$nama</td>
          </tr>";
    $no++;
}

echo "</table>";
?>
