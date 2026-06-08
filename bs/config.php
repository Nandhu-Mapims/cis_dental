<?PHP 
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);
$host="localhost"; // Host name
$username_db="apdchedu_cisapp"; // Mysql username
$password_db="Qw4)u[cdgTSE"; // Mysql password
$db_name="apdchedu_cisapp"; // Database name
//Connect to server and select database.
($GLOBALS["__CIS_MYSQLI"] = mysqli_connect($host,  $username_db,  $password_db))or die("cannot connect to server");
mysqli_select_db($GLOBALS["__CIS_MYSQLI"], $db_name)or die("cannot select DB");
?>
