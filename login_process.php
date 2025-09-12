<?php
session_start();

// dummyakun bisa diganti database nanti //
 $valid_username = "admin";
 $valid_password = "1234";

// ambil data from 
 $username = $_POST['username'] ?? '';
 $password = $_POST['password'] ?? '';

 //  cek login 
 if ($username === $valid_username && $password === $valid_password) {
    $_SESSION['usermae'] = $username; // simpan ke sesionn
    header("Location: dashboard.php");
    exit;
 } else {
    echo "<h2>Login Gagal!</h2>";
    echo "<p>Username atau password salah.</p>";
    echo '<a href="login.php">Coba lagi</a>';
 }