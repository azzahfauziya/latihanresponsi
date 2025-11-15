<?php

require_once "../config/connection.php";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $check = $connection->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username); 
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        echo "<script>alert('Username sudah ada!');
                          window.location.href = '../register.php';
                  </script>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $connection->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hashed_password);

        if($stmt->execute()){
            header("Location: ../login.php");
            exit;
        } else {
            echo "Terjadi kesalahan saat registrasi.";
        }
        
        $stmt->close();
    }
    $check->close();
}
