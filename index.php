<?php
    session_start();
    $username = $_SESSION['username'] ?? null;

    require_once './config/connection.php';

    $query = "SELECT * FROM foods";
    $stmt = $connection->query($query);
    $result = $stmt->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RateBite - Home</title>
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


    <div class="container mt-4 mb-5">
        <h2 class="text-center fw-bold mb-4">Menu Makanan Kantin</h2>
        <div class="row justify-content-center g-4">
            <?php foreach ($result as $r) : ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card h-100 text-center">
                        <img src="<?= $r['image'] ?>" class="card-img-top" style="height: 200px;" alt="gambar makanan">
                        <div class="card-body">
                            <p class="card-text"><a href="review.php?id=<?= $r['id']?>" class="text-decoration-none text-dark"><?= $r['name'] ?></a></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>