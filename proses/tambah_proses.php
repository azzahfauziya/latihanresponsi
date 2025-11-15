<?php
require_once '../config/connection.php';

session_start();

if (isset($_POST['add'])) {
    if (!isset($_SESSION['id'])) {
        header("Location: ../login.php");
        exit;
    }
    
    $user_id = (int)$_SESSION['id'];
    $rating = (int)$_POST['rating'];
    $comment = $_POST['comment'];
    $food_id = (int)$_POST['id'];

    try{
        $query = "INSERT INTO reviews (user_id, food_id, rating, comment) VALUES (?, ?, ?, ?)";
        $stmt = $connection->prepare($query);
        $stmt->bind_param("iiis", $user_id, $food_id, $rating, $comment);
        $stmt->execute();
        $stmt->close();
        
        header("Location: ../review.php?id=" . $food_id);
        exit;
    } catch (mysqli_sql_exception $e){
        error_log("Review insertion error: " . $e->getMessage());
        echo "Error: Terjadi kesalahan saat menambahkan ulasan.";
    }
} else {
    header("Location: ../index.php");
    exit;
}
