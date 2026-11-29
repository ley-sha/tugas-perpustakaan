<?php 
require_once 'koneksi.php';

if($_SERVER['REQUEST_METHOD'] != "POST" ) {
    header("Location: data.php");
    exit;
}
    $id_no = $_POST['id'];

    if (!isset($id_no) || !ctype_digit((string) $id_no)) {
        die("ID anggota tidak valid");
    }
    $query = "DELETE FROM anggota WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_no); //var statementss, tipe data, var. i(tipe data integer)
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: data.php");
        exit;
    }else{
        die("Gagal menghapus: " . mysqli_stmt_error($stmt));
    }
?>