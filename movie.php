<?php

?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema Gems</title>
    <style>
        
        body { 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            background-color: #0f0f0f; 
            color: #eeeeee; 
            margin: 0; 
        }

        main { 
            max-width: 1100px; 
            margin: 0 auto; 
            padding: 40px 20px; 
        }

        
        h2 { 
            font-size: 28px; 
            border-bottom: 2px solid #e50914; 
            display: inline-block; 
            padding-bottom: 5px; 
            margin-bottom: 30px; 
        }

        
        .movie-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        
        .movie-card {
            background: #1a1a1a;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s ease;
            border: 1px solid #333;
        }

        .movie-card:hover { 
            transform: translateY(-8px); 
            border-color: #e50914; 
        }

        .movie-card img { 
            width: 100%; 
            height: 320px; 
            object-fit: cover; 
        }

       
        .card-content { 
            padding: 15px; 
            text-align: center; 
        }

        .card-content h3 { 
            margin: 0 0 10px 0; 
            font-size: 18px; 
            height: 45px; 
            overflow: hidden;
        }

        .rating-text { 
            color: #ffc107; 
            font-weight: bold; 
            margin-bottom: 15px; 
            display: block;
        }

        .btn-details {
            display: inline-block;
            background-color: #e50914;
            color: white;
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-details:hover { 
            background-color: white; 
            color: #e50914; 
        }
    </style>
</head>

<?php include "header.php"; ?>

<body>
    <main>
        <h2>Cinema Gems</h2>

        <div class="movie-grid">
            <?php
            
            include "db/dbconnect.php"; 

            
            $sql = "SELECT f.*, AVG(r.rating) as avg_rate 
                    FROM infmovie f 
                    LEFT JOIN reviews r ON f.movid = r.movid 
                    GROUP BY f.movid";
            
            $result = mysqli_query($con, $sql);

            if ($result && mysqli_num_rows($result) > 0) {
                while($r = mysqli_fetch_assoc($result)) {
                    $imagePath = "img/" . $r['movid'] . ".jpg";
                    $rating = $r['avg_rate'] ? number_format($r['avg_rate'], 1) : "0.0";
                    ?>
                    
                    <div class="movie-card">
                        <img src="<?php echo $imagePath; ?>" alt="Movie poster">
                        
                        <div class="card-content">
                            <h3><?php echo $r['movnam']; ?></h3>
                            <span class="rating-text">⭐ <?php echo $rating; ?> / 5</span>
                           <a href="movie_details.php?id=<?php echo $r['movid']; ?>" class="btn-details">Details</a>
                        </div>
                    </div>

                    <?php
                }
            } else {
                echo "<p>No movies available right now.</p>";
            }
            ?>
        </div>
    </main>
</body>

<?php include "footer.php"; ?>
</html>