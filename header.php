<!doctype html>
<html>
<style>
body {
    background-color: white;
    margin: 0;
    padding: 0;
}
header {
    background-color: black;
    width: 100%; 
}

.c {
    width: 1200px;
    margin: 0 auto;
    padding: 10px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center; 
}

nav ul {
    margin: 0;
    padding: 0;
}

nav ul li {
    display: inline-block;
    margin-left: 20px;
    font-family: Arial, sans-serif;
}

nav ul li a {
    color: white;
    text-decoration: none; 
}
.si {
    background-color: red;
    padding: 8px 15px;
    border-radius: 5px;
    color: white;
}

</style>
<body>

    <header>
        <div class="c">
            <h1 style="color:red; text-transform:uppercase; font-family:Arial,sans-serif;">Cinema Review</h1>
            
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="movie.php">Movies</a></li>
					<li><a href="movies/search.php">Search</a><li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="SignUp.php" class="si">Sign Up</a></li>
                </ul>
            </nav>
        </div>
    </header>
