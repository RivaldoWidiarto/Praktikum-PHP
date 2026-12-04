<?php
include "koneksi.php";
$query = "SELECT * FROM matakuliah ORDER BY semester ASC,kode_mk ASC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Data Matakuliah</title>
        <style>
            table {border-collapse: collapse; width: 70%;}
            th, td {border:1px solid #333; padding: 8px; text-align: left;}
            th {background: #4CAF50; color: white;}
            td {padding: 12px 15px; color: #333;}
            tbody tr:nth-child(even) {background-color: #eafff2;}
        </style>
    </head>
    <body>
        <h2>Daftar Matakuliah</h2>
        <table>
            <tr><th>No</th><th>Kode Matakuliah</th><th>Nama MataKuliah</th>
            <th>SKS</th><th>Semester</th><th>Jenis</th><th>Dosen Pengampu</th></tr>
            <?php
            $no = 1;
            $total_sks = 0;
            while ($row = mysqli_fetch_assoc($result)){
                $total_sks += (int) $row["sks"];

                echo "<tr>";
                echo "<td>". $no++ . "</td>";
                echo "<td>". htmlspecialchars($row["kode_mk"]). "</td>";
                echo "<td>". htmlspecialchars($row["nama_mk"]). "</td>";
                echo "<td>". $row["sks"]. "</td>";
                echo "<td>". $row["semester"]. "</td>";
                echo "<td>". htmlspecialchars($row["jenis"]). "</td>";
                echo "<td>". htmlspecialchars($row["dosen_pengampu"]). "</td>";
                echo "</tr>";
            }
            ?>
        </table>
        <p>Total Matakuliah: <?php echo mysqli_num_rows($result);?> matakuliah</p>
        <p>Total SKS: <?php echo $total_sks;?> sks</p>
    </body>
</html>
