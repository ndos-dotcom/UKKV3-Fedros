<?php
include 'koneksi.php';


if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    
    mysqli_query($conn, "DELETE FROM alumni WHERE id_Alumni = $id");

   
    mysqli_query($conn, "SET @num := 0");
    mysqli_query($conn, "UPDATE alumni SET id_Alumni = @num := @num + 1 ORDER BY id_Alumni");
    
    
    mysqli_query($conn, "ALTER TABLE alumni AUTO_INCREMENT = 1");
}


header("Location: index.php");
exit;