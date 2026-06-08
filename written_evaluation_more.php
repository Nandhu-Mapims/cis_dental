<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php'); 
$edit_row_id=$_REQUEST['id']; 
$flag=$_REQUEST['flag'];
$marks=$_REQUEST['marks'];
if(is_numeric($edit_row_id) && $edit_row_id)
{ 
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE written_test_answer SET 
	total_marks= "'.$marks.'",  
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$edit_row_id.'"');	
if($result)
echo 1;	
else
echo 0;
}
else
echo 0;

?>