<?php
$title = "Add New Movie";
include "db/dbconnect.php";
?>

<form name="f1" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    <table border="2" align="center" width="70%">
        <tr bgcolor="lightpink">
            <td colspan="2" align="center">
                <h2>Add Movie to Database</h2>
            </td>
        </tr>

        <tr>
            <td bgcolor="lightpink">Movie Name</td>
            <td><input type="text" name="movnam" required></td>
        </tr>     

        <tr>
            <td bgcolor="lightpink">Release Year</td>
            <td><input type="number" name="movdate" min="1900" max="2026"></td>
        </tr>     

        <tr>
            <td bgcolor="lightpink">Country</td>
            <td>
                <select name="country">
                    <option value="">Select Country</option>
                    <?php
                    
                    $cq = "SELECT DISTINCT country FROM infmovie WHERE country IS NOT NULL";
                    $cr = mysqli_query($con, $cq);
                    
                    while($row = mysqli_fetch_assoc($cr)) {
                        echo "<option value='{$row['country']}'>{$row['country']}</option>";
                    }
                    ?>
                </select>
            </td>
        </tr>    

<tr>
    <td bgcolor="lightpink">Genre</td>
    <td>
        <select name="genre">
            <option value="">Select Genre</option>
            <?php
            
            $gq = "SELECT DISTINCT genre FROM infmovie WHERE genre IS NOT NULL";
            $gr = mysqli_query($con, $gq);

            while($row = mysqli_fetch_assoc($gr)) {
                $genre_name = $row['genre'];
                echo "<option value='$genre_name'>$genre_name</option>";
            }
            ?>
        </select>
    </td>
</tr>  

        <tr>
            <td bgcolor="lightpink">Trailer YouTube URL</td>
            <td><input type="text" name="trailer_url" ></td>
        </tr>  

        <tr>
            <td bgcolor="lightpink" colspan="2" align="center">
                <input type="submit" name="s" value="SAVE MOVIE">
            </td>
        </tr>     
    </table>
</form>

<?php
if (isset($_POST['s'])) {
    $errors = [];

    if (empty($_POST['movnam']))
        $errors[] = "Enter Movie Name";

    if (empty($_POST['movdate']))
        $errors[] = "Enter Release Year";

    if (!isset($_POST['country']))
        $errors[] = "Select Country";

    if (!isset($_POST['genre']))
        $errors[] = "Select Genre";

    if (count($errors) == 0) {
        $q = "INSERT INTO infmovie(movnam, movdate, genre, country, trailer_url) VALUES (";
        $q .= "'{$_POST['movnam']}',";
        $q .= "'{$_POST['movdate']}',";
        $q .= "'{$_POST['genre']}',";
        $q .= "'{$_POST['country']}',";
        $q .= "'{$_POST['trailer_url']}'";
        $q .= ")";

        $r = mysqli_query($con, $q);

        if ($r) {
            echo "<h1 align='center' style='color:green;'>New Movie Added Successfully</h1>";
            
        } else {
            echo "Error: " . mysqli_error($con);
        }
        
        echo "<center><code>$q</code></center>"; 
    } else {
        echo "<div align='center' style='color:red;'>";
        echo "Please correct the following errors:<br>";
        $i = 1;
        foreach ($errors as $v) {
            echo $i . ". " . $v . "<br>";
            $i++;
        }
        echo "</div>";
    }
}
"<nav>";
echo "<p align='center' style='margin-top:20px;'><a href='index.php'>Back to home</a></p>";
"</nav>";
?>
<?php
include "footer.php"; 
?>