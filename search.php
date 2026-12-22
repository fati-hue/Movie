<?php
$title = "SEARCH FORM";
include "db/dbconnect.php";

echo "<form name=f1 method=post action={$_SERVER['PHP_SELF']}>";
echo "<h1 align=center>Movie Search Form</h1>";
echo "<table align=center border=2 width=80%>";

echo "<tr><td align=center bgcolor=lightpink colspan=2>Find Your Movie</td></tr>";


echo "<tr><td bgcolor=lightpink>Movie Name</td>";
echo "<td><input type=text name=mn></td></tr>";

echo "<tr><td bgcolor=lightpink>genre</td>";
echo "<td>";
$dq="SELECT DISTINCT genre FROM infmovie";
$dr=mysqli_query($con, $dq);
while($infmovie=mysqli_fetch_assoc($dr)){
    echo "<input type=radio name=genre value='{$infmovie['genre']}'> {$infmovie['genre']}<BR>"; 
}
echo "</td></tr>";
echo "<tr><td bgcolor=lightpink colspan=2 align=center>
      <input type=submit name=s value=SEARCH>
      </td></tr>";

echo "</table>";
echo "</form>";
$errors = [];


if (empty($_POST['mn']) && !isset($_POST['genre'])) {
    $errors[] = "Please enter a movie name or select a genre to search.";
}

if (count($errors) == 0) {
 
    $q = "SELECT infmovie.*, reviews.rating 
          FROM infmovie 
          LEFT JOIN reviews ON infmovie.movid = reviews.movid 
          WHERE 1=1";

    if (!empty($_POST['mn'])) {
        $q .= " AND infmovie.movnam LIKE '%{$_POST['mn']}%'";
    }

    if (isset($_POST['genre'])) {
        $q .= " AND infmovie.genre = '{$_POST['genre']}'";
    }

    $r = mysqli_query($con, $q);

    $num = mysqli_num_rows($r);

    echo "<h2 align='center'>Search Results</h2>";
    echo "<p align='center'>Found ( $num ) entries matching your search.</p>";

    echo "<table border='1' align='center' width='95%' style='border-collapse: collapse; text-align: center; font-family: Arial;'>";
    echo "<tr bgcolor='lightpink'>
            <th>Poster</th>
            <th>Movie Details</th>
            <th>Rating</th>
          </tr>";

    if ($num > 0) {
        while ($movie = mysqli_fetch_assoc($r)) {
            echo "<tr>";
            

            echo "<td width='150px' style='padding:10px;'>
                    <img src='img/{$movie['movid']}.jpg' alt='Poster' style='width:100px; height:auto; border-radius:5px;'>
                  </td>";

            echo "<td align='left' style='padding:10px;'>
                    <b>ID:</b> {$movie['movid']}<br>
                    <b>Name:</b> {$movie['movnam']}<br>
                    <b>Genre:</b> {$movie['genre']}<br>
                    <b>Date:</b> {$movie['movdate']}
                  </td>";

            $stars = "";
            if (!empty($movie['rating'])) {
                for($i=0; $i<$movie['rating']; $i++) { $stars .= "⭐"; }
                echo "<td style='font-size: 20px;'>$stars <br> ({$movie['rating']}/5)</td>";
            } else {
                echo "<td>No rating yet</td>";
            }
            
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='3' style='padding:20px;'>No movies found.</td></tr>";
    }

    echo "</table>";
    echo "<p align='center' style='margin-top:20px;'><a href='index.php'>Back to home</a></p>";

} else {
    foreach ($errors as $k) {
        echo "<h2 style='color:red; text-align:center;'>$k</h2>";
    }
	}

include "footer.php";
?>