<?php 
$anun = $_POST["Firstname"];
$azganun = $_POST["Lastname"];
$gaxtnabar = $_POST["password"];
$error= "";

if (strlen($anun)< 2) {
	$error = "The firstname was entered incorrectly";
}
if (strlen($azganun)< 2) {
	$error .= "<br>The lastname was entered incorrectly";
}
if (strlen($gaxtnabar)< 8) {
	$error .= "<br>The password was entered incorrectly";
}
if ($error != "") {
	header("location:register.php?error=$error");
}
else{
	header("location:myaccount.php");
 }
?>
