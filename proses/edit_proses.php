<?php
require_once '../config/connection.php';

if(isset($_POST['review_id']) && isset($_POST['food_id']) && isset($_POST['rating']) && isset($_POST['comment']) && isset($_POST['update'])){
    
    $rating = (int)$_POST['rating'];
    $comment = $_POST['comment'];
    $review_id = (int)$_POST['review_id'];
    $food_id = (int)$_POST['food_id'];

    try {
        $stmt = $connection->prepare("UPDATE reviews SET rating = ?, comment = ? WHERE id = ?");
        $stmt->bind_param("isi", $rating, $comment, $review_id);
        $stmt->execute();

        header("Location: ../review.php?id=" . $food_id);
        exit;
    } catch (mysqli_sql_exception $e){
        echo "Error : " . $e->getMessage();
    }
} else {
    header("Location: ../index.php");
}

