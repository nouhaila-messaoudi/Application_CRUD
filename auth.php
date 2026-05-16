<?php
session_start();
require "conn.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    if ($email && $password) {
        try {
         
            $stmt = $pdo->prepare("SELECT * FROM user WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

           
            if ($user && password_verify($password, $user['password'])) {
         
                $_SESSION['user'] = $user['email'];
                header("Location: accueil.php");
                exit();
            } else {

                echo "<script>alert('Invalid Email or Password'); window.location='login.php';</script>";
            }
        } catch (PDOException $e) {
            die("Database Error: " . $e->getMessage());
        }
    } else {
        header("Location: login.php");
    }
}
?>