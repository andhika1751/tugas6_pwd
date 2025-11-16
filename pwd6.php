<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perkalian</title>
</head>
<body>
       <?php
echo "<h3>Soal 1: Tampilkan Angka Genap dari 1 sampai 10</h3>";

for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 == 0) {
        echo $i . " ";
    }
}
?>
<table border="1" width="700px">

<?php
echo "<h3>Soal 2: Tabel Perkalian 1–10</h3>";

echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; text-align: center;'>";

echo "<tr><th style='background-color:white;'>Bilangan</th>";
for ($i = 1; $i <= 10; $i++) {
    echo "<th style='background-color:lightgreen;'>$i</th>";
}
echo "</tr>";

for ($i = 1; $i <= 10; $i++) {
    echo "<tr>";
    echo "<th style='background-color:lightgreen;'>$i</th>"; 
    for ($j = 1; $j <= 10; $j++) {
        $hasil = $i * $j;

        if ($hasil % 2 == 1) {
            $warna = "yellow"; 
        } else {
            $warna = "cyan";   
        }

        echo "<td style='background-color:$warna;'>$hasil</td>";
    }
    echo "</tr>";
}

echo "</table>";
?>


</table>   
</body>
</html>