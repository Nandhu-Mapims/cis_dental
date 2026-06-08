<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
$a_username=$_SESSION['empusername_login'];
$a_user_ip=$_SERVER['REMOTE_ADDR'];
$a_user_os=$_SERVER['HTTP_USER_AGENT'];
$url_ref=$_SERVER['REQUEST_URI'];

//////////////Log////////////
include('widget.php'); 
//////////////Set Time Zone/////////////////
$query_time_zone="SELECT * FROM basic_setup_tb Where del = 1" ;
$result_time_zone=mysqli_query($GLOBALS["__CIS_MYSQLI"], $query_time_zone);
if($result_time_zone)
{
$rows_time_zone = mysqli_fetch_array($result_time_zone);
$time_zone = $rows_time_zone['time_zone'];
$bs_site_url = $rows_time_zone['site_url'];
}
date_default_timezone_set($time_zone); 
$a_user_dt=date("Y-m-d H:i:s"); 
if($_SERVER['REQUEST_METHOD']!='POST')
{
$a_username=$_SESSION['empusername_login'];
$log_object=array($url_ref,'View','Successful','',$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}


error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
$ip_address=$_SERVER['REMOTE_ADDR'];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title> Image Upload</title>
<link type="text/css" rel="stylesheet" href="igrapix_calendar_css.css?random=20051112" media="screen"></LINK>
<script src="log.js"></script> 
<link href="bs/style.css" rel="stylesheet" type="text/css">

<style type="text/css">
.title {
	font-family: Georgia, "Times New Roman", Times, serif;
	font-size: 16px;
	color: #000000;
	background-color: #B8DC6B;
	padding-left: 10px;
	font-weight: bold;
}
.label {
	font-family: Georgia, "Times New Roman", Times, serif;
	font-size: 12px;
	padding-left: 10px;
	font-weight: bold;
}
.button {
	font-family: Georgia, "Times New Roman", Times, serif;
	font-size: 10px;
	color: #0099FF;
}
</style>
<script language="javascript">
var progressEnd = 12; // set to number of progress <span>'s.
var progressColor = '#0099FF'; // set to progress bar color
var progressInterval = 850; // set to time between updates (milli-seconds)

var progressAt = progressEnd;
var progressTimer;
function progress_clear() {
for (var i = 1; i <= progressEnd; i++) document.getElementById('progress'+i).style.backgroundColor = 'transparent';
progressAt = 0;
}
function progress_update() {
document.getElementById('showbar').style.visibility = 'visible';
progressAt++;
if (progressAt > progressEnd) progress_clear();
else document.getElementById('progress'+progressAt).style.backgroundColor = progressColor;
progressTimer = setTimeout('progress_update()',progressInterval);
}
function progress_stop() {
clearTimeout(progressTimer);
progress_clear();
document.getElementById('showbar').style.visibility = 'hidden';
}
//progress_update(); // start progress bar
function progress_updateFun()
{
  var events_image = document.getElementById("events_image").value;
  var events_image = document.getElementById("events_image").value;
  if (events_image !="")
  {
  progress_update();
  }
  if (events_image !="")
  {
  progress_update();
  }
}

function InsertCode(fName,fName_id)
{
var fName_Path='';;
for(i=0;i<fName.length;i++)
{
fName_Path =fName_Path + "<div style='float:left; height:70px;	width:70px;	margin: 5px; padding: 5px; border:1px solid #CCCCCC;'><img src='img/gallery/"+fName[i]+"' width='55' height='55' ><br /> <a  onclick='javascript:callRemove("+fName_id[i]+")' style='position:relative; float:right;  z-index:10; margin-top:-67px; margin-right:-8px;'><i class='icon-remove-sign'></i></a> </div>";
}
self.opener.document.getElementById("span_events_image_link").innerHTML = fName_Path;
window.close();
<!--
//Usage: writeRichText(fieldname, html, width, height, buttons, readOnly)
//self.opener.writeRichText('rte1', 'fName_Path', 400, 200, true, false);
//-->


}
</script>

	
</head>
<?PHP 
include('config.php');
$button = $_POST['btnSubmit']; 	
date_default_timezone_set('Asia/Kuwait');
$created_dt=date("Y-m-d H:i:s");
if($button=="Upload")
{
$upload_condition = $_FILES['events_image']['name'];
 	



$gallery_array = sizeof($_FILES['events_image']['name']);   
for($i=0;$i<$gallery_array;$i++)
{
$insert_count=0;
$picture_1= $_FILES['events_image']['name'][$i];
if($picture_1!='')
{
$path_info = pathinfo($_FILES['events_image']['name'][$i]);

if (!in_array(strtolower($path_info['extension']),array('png','gif','jpeg','jpg')))//array('jpeg','gif','jpg') 
{
//  die ("Cannot Upload This Type of File:: Only MS Word Format");
echo '<script language="javascript">alert("Please Upload  JPEG,GIF,PNG Formats.")</script>';
 $report = "Please Upload  JPEG,GIF,PNG Formats.";
$insert_count=1;			 
  }else{

	// remove escape characters from $_POST array
    $fileName = $_FILES['events_image']['name'][$i];
	$tmpName  = $_FILES['events_image']['tmp_name'][$i];
	$fileSize = $_FILES['events_image']['size'][$i];
	$fileType = $_FILES['events_image']['type'][$i];
	
	$fp      = fopen($tmpName, 'r');
	$content = fread($fp, filesize($tmpName));
	$content = addslashes($content);
	fclose($fp);

		if(!get_magic_quotes_gpc())
		{
			$fileName = addslashes($fileName);
		}
//generate random number
$random_digit=rand(0000,9999);
$new_file_name=$random_digit.$fileName;

$path= "img/gallery/".$new_file_name;
$temp_file_name[$i]=$new_file_name;
//echo $path;
//$path= "admin/upload_news_documents/".$new_file_name;
//if( copy($HTTP_POST_FILES['g_picture']['tmp_name'][$i], $path))
			if( copy($_FILES['events_image']['tmp_name'][$i], $path))
				{
				compressImage($path, $path, 90);
				}
			else
				{
					echo "Error";				
				}
		$picture_1 =str_replace(" ","%20",$new_file_name);
		
		
 $sql="INSERT INTO upload_image_tb(image_filename,created_dt) VALUES('$picture_1','$created_dt')";
//echo $sql;
if($insert_count==0)
{
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);	
if($result)
{
		///////////////Update Log////////////////
		$des=$picture_1;
		$log_object=array($url_ref,'Update','Successful',$des,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
        insert_log($log_object);
		
$sql_select="select id from upload_image_tb where image_filename='$picture_1' and del=1";
$result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
$row=mysqli_fetch_array($result_select);
$id[$i]=$row['id'];
}

}	

}
}
}
?>
<script type="text/javascript">
var fName=new Array();
var fName_id=new Array();
<?PHP 
for($j=0;$j<$i;$j++)
{
print "fName.push(\"$temp_file_name[$j]\");";
print "fName_id.push(\"$id[$j]\");";
}
?>
//alert(fName);
InsertCode(fName,fName_id);

</script>
<?PHP 
}
?>
<body>
<form action="" method="post"  enctype="multipart/form-data"  >

<table width="485" border="0">
  <tr>
    <td width="92" valign="top" class="label">Image</td>
    <td colspan="2" class="label"><input name="events_image[]" type="file" multiple class="input" id="events_image" size="50"/></td>
  </tr>
  <tr>
    <td></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td></td>
    <td width="277"><label>
      <input name="btnSubmit" type="submit"  class='edit_button' id="btnSubmit" value="Upload" onclick="progress_updateFun()" />
  <?PHP  echo $report ?></label></td>
    <td width="102"><div id="showbar" style="font-size:5pt;padding:2px;border:solid black 1px;visibility:hidden"> <span id="progress1">&nbsp; &nbsp;</span> <span id="progress2">&nbsp; &nbsp;</span> <span id="progress3">&nbsp; &nbsp;</span> <span id="progress4">&nbsp; &nbsp;</span> <span id="progress5">&nbsp; &nbsp;</span> <span id="progress6">&nbsp; &nbsp;</span> <span id="progress7">&nbsp; &nbsp;</span> <span id="progress8">&nbsp; &nbsp;</span> <span id="progress9">&nbsp; &nbsp;</span>  <span id="progress10">&nbsp; &nbsp;</span>  <span id="progress11">&nbsp; &nbsp;</span>  <span id="progress12">&nbsp; &nbsp;</span></div></td>
  </tr>
</table>
</form>
</body>
</html>
