<?php
require_once '../config/connection.php';

if (isset($_POST['delete']) && isset($_POST['id']) && isset($_POST['food_id'])){
    $id = $_POST['id'];
    $food_id = $_POST['food_id'];
    try {
        $query = "DELETE FROM reviews WHERE id = $id";
        $stmt = $connection->query($query);
        header("Location: ../review.php?id=" . $food_id);
    } catch (mysqli_sql_exception $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header("Location: ../index.php");
}