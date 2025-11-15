<?php
require "../config/connection.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    session_start();

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $connection->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $row = $result->fetch_assoc();
    
        if(password_verify($password, $row['password'])){
            $_SESSION['id'] = $row['id'];
            $_SESSION["username"] = $row['username'];
            header("Location: ../index.php");
            exit;
        } else {
            echo "<script>alert('Username atau Password salah!');
                          window.location.href = '../login.php';
                  </script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!');
                          window.location.href = '../login.php';
                  </script>";
    }

    $stmt->close();
}