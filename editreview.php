<?php
    session_start();
    $username = $_SESSION['username'] ?? null;
    $user_id = $_SESSION['id'] ?? null;
    if(!isset($_SESSION['id']) && !isset($_SESSION['username'])){
        header("Location: login.php");
        exit;
    }
    require_once './config/connection.php';

    $review_id = $_GET['review_id'] ?? 0;
    $food_id = $_GET['food_id'] ?? 0;

    if ($food_id){
        $stmt = $connection->prepare("SELECT name FROM foods WHERE id = ?");
        $stmt->bind_param("i", $food_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($food = $result->fetch_assoc()) {
            $foodname = $food['name'];
        }
    }

    if($review_id){
        $stmtreview = $connection->prepare("SELECT rating, comment FROM reviews WHERE id = ? AND user_id = ?");
        $stmtreview->bind_param("ii", $review_id, $user_id);
        $stmtreview->execute();
        $resultreview = $stmtreview->get_result();

        if ($review = $resultreview->fetch_assoc()) {
            $rating_lama = $review['rating'];
            $comment_lama = $review['comment'];
        } else {
            header("Location: index.php");
            exit;
        }
    }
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

    <center>
    <div class="kotakform">
        <div class="card" style="width: 40rem;">
            <div class="card-body">
            <h5 class="card-title">Edit Your Review About <?= htmlspecialchars($foodname) ?></h5>
            <div class="form">
                <form action="./proses/edit_proses.php" method="post">
                    <input type="hidden" name="review_id" value="<?= htmlspecialchars($review_id) ?>">
                    <input type="hidden" name="food_id" value="<?= htmlspecialchars($food_id) ?>">

                    Rating <br>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="rating" value="1" 
                        <?= ($rating_lama == 1) ? 'checked' : '' ?> >
                        <label class="form-check-label">1 star</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="rating" value="2" <?= ($rating_lama == 2) ? 'checked' : '' ?> >
                        <label class="form-check-label">2 star</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="rating" value="3" <?= ($rating_lama == 3) ? 'checked' : '' ?> >
                        <label class="form-check-label">3 star</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="rating" value="4" <?= ($rating_lama == 4) ? 'checked' : '' ?> >
                        <label class="form-check-label">4 star</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="rating" value="5" <?= ($rating_lama == 5) ? 'checked' : '' ?> >
                        <label class="form-check-label">5 star</label>
                    </div>

                    <div class="mb-3 mt-3">
                        <label for="comment" class="form-label">Comment</label>
                        <textarea name="comment" class="form-control" rows="3" required><?= htmlspecialchars($comment_lama) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" name="update">Submit</button>
                </form>
            </div>
            </div>
        </div>
    </div>
    </center>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>