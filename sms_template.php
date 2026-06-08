<?
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
include_once('config.php');
$query2="SELECT * FROM sms_template_tb  where  del =1 ORDER BY id DESC " ;
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $query2);
$sms_template_details="<div style='height:300px; overflow: scroll;'>
<table width='90%' border='0' cellpadding='5' cellspacing='0'  class='table table-bordered' >";
$counter=0;
while(($rows = mysqli_fetch_array($result)) != false)
{


$id = $rows['id'];
$template_id=$rows['template_id'];
$template_content=$rows['sms_template'];
$template_sample=$rows['sample_message'];
$template_id=stripslashes($template_id);
$template_content=stripslashes($template_content);
$template_sample=stripslashes($template_sample);



$sms_template_details.="<tr >
	<td height='30' >$template_id</td>
		<td height='30' >$template_content</td>
		<td ><input type='hidden' name='template_id' id='template_id$counter' value='$template_id'/><textarea name='template_content' id='template_content$counter' style='display:none;' >".$template_content."</textarea>
		 <input   type='button' data-dismiss='modal' name='button' class='btn btn-sm btn-info' id='button'  value='Add' Onclick='call_add_message($counter)' />
		</td>
	</tr>";

$counter++;

}
$sms_template_details.="</table></div>";




	echo $sms_template_details;

?>
