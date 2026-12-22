<html>
<?php
?>
<head>
    <title>Sign Up - Cinema Review</title>
    <style>
        
        body {
            margin: 0;
            height: 100vh; 
            display: flex; 
            justify-content: center; 
            align-items: center;     
            background-color: #121212; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .fo {
            width: 350px;
            padding: 40px;
            background-color: #1e1e1e;
            
            border: 2px solid #ff6666; 
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(255, 102, 102, 0.2);
            text-align: center;
            color: white;
        }

        
        .us, .ea, .pass {
            margin-bottom: 20px;
            text-align: left;
        }

        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border-radius: 8px;
            border: 1px solid #444;
            background-color: #2b2b2b;
            color: white;
            box-sizing: border-box;
        }

        
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #ff6666;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #ff4d4d;
        }

        .footer a {
            color: #ff6666;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="fo">
    <form name="f1" method="post" action="movie.php">
        <h1 style="color: #ff6666;">Cinema Review</h1>
        <p class="subtitle" style="color: #888;">Find your next favorite movie🍿</p>
        <div class="us">
            <label>Username</label>
            <input type="text" name="un" placeholder="Username">
        <div class="ea">
            <label>Email </label>
            <input type="email" name="ea" placeholder="Email">
        </div>
        <div class="pass">
            <label>Password</label>
            <input type="password" name="pass" placeholder="password">
        </div>
		 <input type="submit" value="Signup">
        <nav class="footer" style="margin-top: 20px; font-size: 13px;">
            Already have an account? <a href="login.php">Login here</a>
        </nav>
    </form>
</div>
</body>
</html>
