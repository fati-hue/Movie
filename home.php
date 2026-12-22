<?php
session_start();
if(!isset($_SESSION['UID']))
{
	header("location:error.php");
}
else
{

$title="Index Page";
include "header.php";
include "menu.php";
?>


<h1 align=center>
Welcome to the HRMS Website.
</h1>



<?php
include "footer.php";
}
?>

