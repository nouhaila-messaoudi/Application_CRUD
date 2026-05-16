<?php
require_once "conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    if ($email && $password) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO user (email, password) VALUES (?, ?)");
            $stmt->execute([$email, $hashed]);
            header("Location: login.php?registered=true");
        } catch (PDOException $e) {
            echo "<script>alert('Email already exists!'); window.location='register.php';</script>";
        }
    }
}
?>