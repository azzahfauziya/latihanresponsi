<?php
    session_start();
    $username = $_SESSION['username'] ?? null;

    require_once './config/connection.php';
    
    $foodID = $_GET['id'];
    $result = $connection->query("SELECT name FROM foods WHERE id = $foodID");
    $food = $result->fetch_assoc();
    $foodname = $food['name'];

    $query = "SELECT r.id, u.username, r.rating, r.comment 
              FROM reviews r
              JOIN users u ON r.user_id = u.id
              WHERE r.food_id = $foodID";
    $stmt = $connection->query($query);
    $result = $stmt->fetch_all(MYSQLI_ASSOC);

    $queryrating = "SELECT SUM(rating) / COUNT(rating) AS ratingmakanan
                    FROM reviews;";
    $resultrating = $connection->query($queryrating)->fetch_assoc();
    $rating = $resultrating['ratingmakanan'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RateBite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="semua.css">
</head>
<body>
    <nav class="navbar bg-body-tertiary">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <span class="navbar-brand mb-0 h1">RateBite</span>

        <div class="d-flex align-items-center">
        <?php if ($username): ?>
            <p class="mb-0 me-2">Hi, <?= htmlspecialchars($username) ?></p>
            <a href="./proses/logout.php">
            <button type="button" class="btn btn-primary">Logout</button>
            </a>
        <?php else: ?>
            <a href="login.php">
            <button type="button" class="btn btn-primary">Login</button>
            </a>
        <?php endif; ?>
        </div>
    </div>
    </nav>

    <h5 class="judul">Review <?= $foodname ?> Rating (<?= number_format($rating,1); ?>/5) <a href="tambahreview.php?id=<?= $foodID ?>">
        <button type="button" class="btn btn-primary" style="margin-left: 280px;">add review</button></a>
    </h5>
    <div class="review container">
        <div class="review">
            <table>
                <?php foreach ($result as $r) : ?>
                    <tr>
                        <?= $r['username'] ?> <br>
                        rating : <?= $r['rating'] ?> <br>
                        <?= $r['comment'] ?>  
                        <?php if ($r['username'] == $username): ?>
                            <!-- tombol edit dan hapus -->
                             <div style="display: flex; justify-content: flex-end; gap: 10px; margin-right: 5px;">
                                <a href="editreview.php?review_id=<?= $r['id'] ?>&food_id=<?= $foodID ?>"> 
                                    <button name="edit" class="btn btn-warning btn-sm text-dark">Edit</button>
                                </a>
                                <form action="./proses/delete_proses.php" method="post" onsubmit="return confirm('Are you sure want to delete this data?')">
                                    <button type="submit" name="delete" class="btn btn-danger btn-sm text-white" >Delete</button>
                                    <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                    <input type="hidden" name="food_id" value="<?= $foodID; ?>">
                                </form>
                            </div>
                        <?php endif; ?>
                        <hr>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>