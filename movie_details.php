<?php
include "db/dbconnect.php";
include "header.php";

$movie = null;
$embed_url = "";
$review_msg = "";

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    if (isset($_POST['s'])) {
        $rating = (int) $_POST['rating'];
        $comment = trim($_POST['comment'] ?? '');
        $user_id = 1; // استبدله بـ $_SESSION['user_id'] عند تفعيل تسجيل الدخول

        if ($rating >= 1 && $rating <= 5) {
            $insert = mysqli_prepare(
                $con,
                "INSERT INTO reviews (user_id, movid, rating, comment) VALUES (?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($insert, "iiis", $user_id, $id, $rating, $comment);
            if (mysqli_stmt_execute($insert)) {
                $review_msg = "Review submitted!";
            } else {
                $review_msg = "Could not save your review.";
            }
            mysqli_stmt_close($insert);
        }
    }

    $stmt = mysqli_prepare($con, "SELECT * FROM infmovie WHERE movid = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $movie = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($movie && !empty($movie['trailer_url'])) {
        $raw_url = trim($movie['trailer_url']);
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $raw_url, $m)) {
            $embed_url = 'https://' . implode('/', ['www.youtube.com', 'embed', $m[1]]);
        } else {
            $embed_url = $raw_url;
        }
    }
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $movie ? e($movie['movnam']) : 'Movie Not Found'; ?> Details</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #0a0a0a; color: white; margin: 0; }
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        .trailer-section { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 15px; background: #000; box-shadow: 0 10px 30px rgba(0,0,0,0.5); margin-bottom: 40px; }
        .trailer-section iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; }
        .movie-details { display: flex; gap: 40px; align-items: flex-start; flex-wrap: wrap; }
        .movie-poster { width: 280px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.5); flex-shrink: 0; }
        .movie-text { flex: 1; min-width: 300px; }
        .movie-text h1 { font-size: 3rem; margin: 0 0 10px 0; color: #e50914; }
        .movie-meta { font-size: 1.1rem; color: #aaa; margin-bottom: 25px; }
        .movie-meta span { margin-right: 15px; background: #222; padding: 4px 10px; border-radius: 5px; }
        .rating-box { margin-top: 50px; background: #1a1a1a; padding: 30px; border-radius: 15px; border: 1px solid #333; }
        .rating-box h2 { color: #e50914; margin-top: 0; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #ccc; }
        .form-group select, .form-group textarea { width: 100%; background: #333; color: white; border: 1px solid #444; border-radius: 8px; padding: 12px; box-sizing: border-box; }
        .btn-submit { background: #e50914; color: white; border: none; padding: 12px 35px; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 1rem; }
        .review-msg { margin-bottom: 15px; color: #46d369; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($movie): ?>
            <div class="trailer-section">
                <?php if (!empty($embed_url)): ?>
                    <iframe
                        src="<?php echo e($embed_url); ?>"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                <?php else: ?>
                    <h3>No trailer available for this movie.</h3>
                <?php endif; ?>
            </div>

            <div class="movie-details">
                <img src="img/<?php echo (int) $movie['movid']; ?>.jpg" alt="<?php echo e($movie['movnam']); ?> Poster" class="movie-poster">
                <div class="movie-text">
                    <h1><?php echo e($movie['movnam']); ?></h1>
                    <div class="movie-meta">
                        <span>📅 <?php echo e($movie['movdate']); ?></span>
                        <span>🎬 <?php echo e($movie['genre']); ?></span>
                        <span>🌍 <?php echo e($movie['country']); ?></span>
                    </div>
                </div>
            </div>

            <div class="rating-box">
                <h2>Leave a Review</h2>
                <?php if ($review_msg): ?>
                    <p class="review-msg"><?php echo e($review_msg); ?></p>
                <?php endif; ?>
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="rating">Your Rating</label>
                        <select id="rating" name="rating" style="max-width: 200px;">
                            <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
                            <option value="4">⭐⭐⭐⭐ (4/5)</option>
                            <option value="3">⭐⭐⭐ (3/5)</option>
                            <option value="2">⭐⭐ (2/5)</option>
                            <option value="1">⭐ (1/5)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="comment">Comment</label>
                        <textarea id="comment" name="comment" rows="5"></textarea>
                    </div>
                    <input type="submit" name="s" value="Submit Review" class="btn-submit">
                </form>
            </div>
        <?php else: ?>
            <h2>Movie not found.</h2>
        <?php endif; ?>
    </div>

    <nav style="text-align: center; margin: 20px 0;">
        <ul style="list-style: none; padding: 0;">
            <li style="display: inline-block;">
                <p style="color: #e5e5e5; margin-right: 10px;">Ready to add more?</p>
                <a href="Insert.php" style="color: #e50914; font-weight: bold; border: 1px solid #e50914; padding: 5px 15px; border-radius: 4px; transition: 0.3s;">Insert New Movie</a>
            </li>
        </ul>
    </nav>
<?php include "footer.php"; ?>
</body>
</html>
