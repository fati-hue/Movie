<?php
$u=$_POST['un'];
$p=$_POST['psd'];

include "db/dbconnect.php";
$q="select * from users where user_id='$u' and password=password('$p')";
$r=mysqli_query($con,$q);
//echo $q;
if(mysqli_num_rows($r)==1)
{
	$usr=mysqli_fetch_assoc($r);
	session_start();
	
	$_SESSION['UID']=$usr['user_idrid'];
	$_SESSION['UNAME']=$usr['username'];
	$_SESSION['code']="ABCD";
	

	//print_r($_SESSION);
	header("location:home.php");
}
else
{
	header("location:error.php");
}

?>