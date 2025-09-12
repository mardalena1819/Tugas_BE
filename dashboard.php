<?php
session_start();

// cek apakah sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// simpan konten jika form disumbit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $konten = $_POST['konten'] ?? '';
    file_put_contents("content.txt", $konten); // simpan ke file
    $messege = "konten berhasil disimpan !";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>