<?PHP
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

include_once('config.php');
include_once('../password.php');
// include('../../web/views/widget.php');
// $header_details=header_footer();
if(substr($url_parameter[0],-4,4)=='.php')
{
$page_check=substr($url_parameter[0],0,-4);
$url_parameter[0]=get_pagetitle($page_check);
}
$first_link_ref=$url_parameter[0];

$today_date=date('Y-m-d');




//////////////Set Time Zone/////////////////
$query_time_zone="SELECT * FROM basic_setup_tb Where del = 1" ;
$result_time_zone=mysqli_query($GLOBALS["__CIS_MYSQLI"],$query_time_zone);
if($result_time_zone)
	{
	$rows_time_zone = mysqli_fetch_array($result_time_zone);
	$time_zone = $rows_time_zone['time_zone'];
	$logo_company_name = $rows_time_zone['logo_company_name'];
	$logo_company_slogan = $rows_time_zone['logo_company_slogan'];
	$bs_site_url = $rows_time_zone['site_url'];
	$logo_company_name=strtoupper(stripslashes($logo_company_name));
	$logo_company_slogan=strtoupper(stripslashes($logo_company_slogan));
	}
date_default_timezone_set($time_zone); 
$a_user_dt=date("Y-m-d H:i:s"); 
$a_user_ip=$_SERVER['REMOTE_ADDR']; 


	
if($_SERVER['REQUEST_METHOD']=='POST')
{
$button=$_POST['Submit'];

if($button=="Create My Account")
{

 
//$recaptcha_secret = "6LeL3mwUAAAAAOxHl_gSGRVVNa_x7kg-rpSLiLMY";
// $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$recaptcha_secret."&response=".$_POST['g-recaptcha-response']);
// $response = json_decode($response, true);
 //if($response["success"] === true){
$a_name=$_POST['a_name'];
$a_initial=$_POST['a_initial'];
$a_email=$_POST['a_email'];
$a_mobile=$_POST['a_mobile'];
$a_degree=$_POST['a_degree'];
$a_class=$_POST['a_class'];
$a_year=$_POST['a_year'];
$course_type=$_POST['course_type'];
$pg_details=$_POST['a_pg'];
$clinic_details=$_POST['a_clinic'];
$work_details=$_POST['a_work'];
$a_address=$_POST['a_address'];

$a_regno=$_POST['reg_no'];
$a_gender=$_POST['gender'];
$a_dob=$_POST['dob'];
$a_transaction_id=isset($_POST['transaction_id']) ? trim($_POST['transaction_id']) : '';
$a_file='';

if($a_dob)
{
    $a_dob=date('Y-m-d',strtotime($a_dob));
    
}


/************File Attachment****************/
$insert_count=0;
$attach_condition1 = $_FILES['a_photo']['name'];
/*********************Upload Condition One*********************/
if( $attach_condition1 !="")
{
$path_info = pathinfo($_FILES['a_photo']['name']);
// remove escape characters from $_POST array
$fileSize = $_FILES['a_photo']['size'];
$fileSize= $fileSize/1024;
if($fileSize<2048)
{
if (!in_array(strtolower($path_info['extension']),array('jpeg','gif','jpg','png')))//array('jpeg','gif','jpg')
{
//  die ("Cannot Upload This Type of File:: Only Image Format");
$insert_count="1";
 $report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Wrong!</strong>Please Upload  PNG,JPEG,GIF Formats...</div>';
}else{

// remove escape characters from $_POST array
$fileName = $_FILES['a_photo']['name'];
$tmpName  = $_FILES['a_photo']['tmp_name'];
$fileSize = $_FILES['a_photo']['size'];
$fileType = $_FILES['a_photo']['type'];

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
//echo "New_file_name".$new_file_name;
$path= "alumni_photos/".$new_file_name;

// ***********************************
//if(copy($HTTP_POST_FILES['p_picture']['tmp_name'], $path))(some timesthis code  works in some servers)
if(copy($_FILES['a_photo']['tmp_name'], $path))//(some times this code works in some servers)
{ }
else
{
echo "Error";
}
}//else condition for jpeg document file
$a_file =str_replace(" ","%20",$new_file_name);


}else
{
$insert_count="1";
 $report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Wrong!</strong> Image Size Must be less than 2 MB..</div>';
}
}


$a_name=addslashes($a_name);
$a_initial=addslashes($a_initial);
$a_email=addslashes($a_email);
$a_mobile=addslashes($a_mobile);
$a_degree=addslashes($a_degree);
$a_class=addslashes($a_class);
$a_year=addslashes($a_year);
$course_type=addslashes($course_type);
$pg_details=addslashes($pg_details);
$clinic_details=addslashes($clinic_details);
$work_details=addslashes($work_details);
$a_address=addslashes($a_address);
$a_transaction_id=addslashes($a_transaction_id);
/*
$department_array=explode('***',$a_class);
$department_name=$department_array[0];
$course_category=$department_array[1];*/

$password = rand(115842,999987);
$password_1 =encrypt($password);

if(trim($a_transaction_id)==''){
  $report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Required!</strong> Transaction Id (mandatory) is required.</div>';
} else {
$sql_search="SELECT * FROM alumni_tb WHERE del=1 AND alumni_email='$a_email'";
$result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_search);
if(mysqli_num_rows($result_search)==0)
{
// Insert data into database
$sql="INSERT INTO alumni_tb(alumni_name,  alumni_email, alumni_mobile, alumni_address,alumni_course,alumni_dept,alumni_yop,alumni_pgd,alumni_cp,alumni_ws,alumni_regno,alumni_gender,alumni_dob,alumni_file, transaction_id, created_dt, created_ip) VALUES ('$a_name',  '$a_email', '$a_mobile','$a_address',  '$a_degree','$a_class','$a_year','$pg_details','$clinic_details','$work_details','$a_regno','$a_gender','$a_dob','$a_file', '$a_transaction_id', '$a_user_dt', '$a_user_ip')";
//echo $sql;
$result = mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql);
if($result)
{

$sql_sent_email="SELECT * FROM  basic_setup_email_tb WHERE del=1 and page_name='alumni_admin'";
$result_sent_email=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_sent_email);
$row_sent_email=mysqli_fetch_array($result_sent_email);
$bs_to_email =$row_sent_email['to_email'];
$logo_company_name=ucwords($logo_company_name);
$message ="<html> 
<body>
<table width='100%' border='0' align='center' style='background-color: #E0E0E0; margin: 0px; padding: 0px;'>
<tr>
    <td>
<table width='637' border='0' align='center' style='background-color: #FFFFFF; padding: 10px;'>
  <tr>
    <td >&nbsp;</td>
  </tr>
  <tr>
    <td style='font-family: Arial, Helvetica, sans-serif; font-size:13px; padding-left:5px;'><p>Dear <strong>$a_name,</strong><br />
      <br />
      Welcome to ".$logo_company_name." Alumni,&nbsp;<br />
  	  Your registration is awaitng for verification...<br />
	  Your account information will be sent shortly...
  
  <br><br /><br />
            <p>        Thanks & Regards,<br />
              <strong>Alumni Team,</strong><br />
              <strong>".$logo_company_name.",</strong>
                   </td>
  </tr>

  </table>
  </td>
  </tr>
</table>
</body></html>";



$subject = $logo_company_name." Alumni: Registration";

		
$headers= "MIME-Version: 1.0\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= "Reply-To: ".$bs_to_email." \r\n";
$headers .= "From: ".$bs_to_email." \r\n";

  $mailSent =  mail($a_email,$subject,$message,$headers); 
  

// if your email succesfully sent*****************************************
if($mailSent){
$report='<br><div class="alert alert-success"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> An email has been sent to your registered email address containing  further procedure for activating your account...</div>';
/*echo '<script language="javascript">alert("An email has been sent to your registered email address containing further procedure for activating your account...")</script>';
$report = "<p class='correct'>An email has been sent to your registered email address containing  further procedure for activating your account...</p>";*/	
		$flag=1;
	}
	else
	{
	$report='<br><div class="alert alert-success"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Registration successfully completed</div>';
/*echo '<script language="javascript">alert("Registration successfully completed...")</script>';
$report = "<p class='correct'>Registration successfully completed...</p>";	*/
}
$report='<br><div class="alert alert-success"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your Alumni Registration Successfully registered...</div>';		
}
}
else
{
$report='<br><div class="alert alert-block alert-danger"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Email already exists!</strong> Please try again...</div>';
/*echo '<script language="javascript">alert("Email already exists. Please try again...")</script>';
$report = "<p class='wrong'>Email already exists. Please try again...</p>";	*/
}
//}
// else
// {
// $report='<br><div class="alert alert-block alert-danger"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Captcha mismatched!</strong> Please try again...</div>';
// /*echo '<script language="javascript">alert("Captcha mismatched...")</script>';
// $report = "<p class='wrong'>Captcha mismatched...</p>";	*/
// }
}

}
}
	
	
/////////////////LEft & Right Menu////////////////////
//$left_menu_widget_details=left_menu_widget($url_parameter[0]);
//$right_widget_details=right_widget_details($left_menu_widget_details);
$page_color=$left_menu_widget_details[6];
////////////////Bread Crumbs//////////////////
$about_query="SELECT * FROM web_pages where  del=1 AND page_type='Page2'  ORDER BY page_order ASC" ;
$about_result=mysqli_query($GLOBALS["__CIS_MYSQLI"],$about_query);
$department_array=array();
while(($rows_about= mysqli_fetch_array($about_result))!=false)
{
$p_id=$rows_about['id'];
$p_title=$rows_about['page_title'];
$p_title=stripslashes($p_title);
$pr_title=urlparseString($p_title);
$department_array['id'][$pr_title]=$p_id;
$department_array['name'][$p_id]=$p_title;
}

$events_flag=0;

if($events_flag==0)
{
$p_content='';
$anno_month= $_GET['anno_month'];
$anno_year= $_GET['anno_year'];
$anno_dept= $_GET['dept'];

	$sub_title_link='';
if($anno_month!='' && $anno_year!='')
		{
		$sub_title_link=' | '.$anno_month.' - '.$anno_year ;
		}
else if($anno_dept!='' && $anno_month=='' && $anno_year=='')
{
$department_search=call_department_name($department_array,$anno_dept,'search');
$sub_title_link=' | '.$department_search[1];
}

// if($left_menu_widget_details[2]!='')
// {
// $p_title=$left_menu_widget_details[2].$sub_title_link;
// $h_link=urlparseString($left_menu_widget_details[1]);

// $bread_crumb_text_array=array(_HOME_,$left_menu_widget_details[1],$p_title);
// $bread_crumb_link_array=array('index',$h_link);
// $page_title_details=array($header_details[1],$left_menu_widget_details[1],$p_title);

// //$bread_crumb_details=bread_crumb($bread_crumb_text_array,$bread_crumb_link_array,$page_title_details,$page_color);
// }
// else
// {
// $p_title=$left_menu_widget_details[1].$sub_title_link;

// $bread_crumb_text_array=array(_HOME_,$left_menu_widget_details[1]);
// $bread_crumb_link_array=array('index');
// $page_title_details=array($header_details[1],$left_menu_widget_details[1]);

// //$bread_crumb_details=bread_crumb($bread_crumb_text_array,$bread_crumb_link_array,$page_title_details,$page_color);
// }


}



 $query_visibility="SELECT * FROM basic_child_theme_tb Where del = 1 AND page_name='events' AND widget_enable=1" ;
$result_visibility=mysqli_query($GLOBALS["__CIS_MYSQLI"],$query_visibility);
if($result_visibility)
	{
	$rows_visibility = mysqli_fetch_array($result_visibility);
	$bs_widget_style = $rows_visibility['widget_type'];
	$bs_share_enable = $rows_visibility['share_enable'];

	}

if($right_widget_details[9])
$right_widget_details[9]='style="background-color:#'.$right_widget_details[9].'"';

// function encrypt($data_input){     
 
//     $key = "key1";
//     $td = mcrypt_module_open('cast-256', '', 'ecb', '');
//     $iv = mcrypt_create_iv (mcrypt_enc_get_iv_size($td), MCRYPT_RAND);
//     mcrypt_generic_init($td, $key, $iv);
//     $encrypted_data = mcrypt_generic($td, $data_input);
//     mcrypt_generic_deinit($td);
//     mcrypt_module_close($td);
//     $encoded_64=base64_encode($encrypted_data);
//     return $encoded_64;
// }
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252">

<?PHP
  $page_type_details="inner";
  //include('./web/views/index_widget.php'); ?>
<?PHP echo  $header_details[12]; ?>
<?PHP echo $header_details[4] ?>
<title><?PHP echo $bread_crumb_details[0]  ?></title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="../assets/bootstrap-datepicker/css/datepicker.css" />
<script src='https://www.google.com/recaptcha/api.js'></script>

<style type="text/css">
<?PHP echo $theme_style_content; ?>
</style>
<style type="text/css">

.font_default { text-transform:none; }

.login_signup {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 0.8em;
	color: #4e4f5c;
	margin: 0px;
	padding-top: 0px;
	padding-right: 0px;
	padding-bottom: 0px;
	padding-left: 5px;
}
.login_signup a {
	color: #666666;
	text-decoration: underline;
}
.login_signup a:hover{
	color: #333333;
	text-decoration: none;
}
.already_account {
	font-size: 1.1em;
	color: #333333;
	margin: 0px;
	font-family: Arial, Helvetica, sans-serif;
	padding-top: 6px;
	padding-right: 5px;
	padding-bottom: 6px;
	padding-left: 10px;
} 
.login_button {
	font-family: Arial, Helvetica, sans-serif;
	color: #FFFFFF;
	background-color: #3399FF;
	border: 1px solid #006CD9;
	padding-top: 3px;
	padding-right: 20px;
	padding-bottom: 3px;
	padding-left: 20px;
	font-size: 0.85em;
	cursor:pointer;
	margin-top: 5px;
	margin-right: 5px;
	margin-bottom: 5px;
	margin-left: 6px;
}
.login_button:hover {
	background-color: #525252;
	border: 1px solid #000000;
}
.create_account_button {
	color: #FFFFFF;
	margin-top: 10px;
	margin-bottom: 10px;
}
.create_account_button a {
	font-family: Arial, Helvetica, sans-serif;
	color: #FFFFFF;
	background-color: #3399FF;
	border: 1px solid #006CD9;
	padding-top: 8px;
	padding-right: 45px;
	padding-bottom: 8px;
	padding-left: 45px;
	font-size: 0.9em;
	cursor:pointer;
	margin-top: 5px;
	margin-right: 5px;
	margin-bottom: 5px;
	margin-left: 6px;
	text-decoration: none;
}
.create_account_button a:hover {
	background-color: #525252;
	border: 1px solid #000000;
}
.create_account_text {
	font-size: 1.4em;
	color: #000000;
	font-family: Arial, Helvetica, sans-serif;
	padding-top: 10px;
	padding-right: 0px;
	padding-bottom: 10px;
	padding-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 10px;
	margin-left: 0px;
}
.contact_label {
    font-family: Arial, Helvetica, sans-serif;
	font-size: 0.8em;
	color: #000000;
	padding: 0px;
	margin-top: 0.7em;
	margin-right: 1em;
	margin-bottom: 0.7em;
	margin-left: 0.7em;
	line-height: 1.5em;
}
.registration_title {

	font-size: 1.1em;
	color: #333333;
	margin: 0px;
	font-family: Arial, Helvetica, sans-serif;
	padding-top: 6px;
	padding-right: 5px;
	padding-bottom: 6px;
	padding-left: 10px;
}
.dashboard_box
{
	width:215px;
	height:200px;
	border:1px solid #CCCCCC;
	float: left;
	margin-top: 0px;
	margin-right: 8px;
	margin-bottom: 10px;
	margin-left: 0px;
	overflow: hidden;
}
.dashboard_box_title
{
	height:25px;
	background-color:#CCCCCC;
	color:#000000;
	padding-left:10px;
	font-family: Arial, Helvetica, sans-serif;
	font-size: 0.95em;
	font-weight: bold;
	padding-top: 5px;
	cursor: move;
}
.dashboard_box_body
{
height:160px; 
 padding-top:10px;
 padding-left:10px;
 overflow:hidden;
}
.registration_title {

	font-size: 1.1em;
	color: #333333;
	margin: 0px;
	font-family: Arial, Helvetica, sans-serif;
	padding-top: 6px;
	padding-right: 5px;
	padding-bottom: 6px;
	padding-left: 10px;
}
.dashboard_link{
	font-size:0.8em;
	font-family: Arial, Helvetica, sans-serif;
	color: #238FC7;
	padding-top: 0px;
	padding-right: 0px;
	padding-bottom: 0px;
	padding-left: 0px;
	line-height: 1.1em;
	margin: 0px;
	font-weight: bold;
}
.dashboard_link a{
	color: #666666;
	text-decoration: underline;
}
.dashboard_link a:hover{
	color: #CC0000;
	text-decoration: none;
}
.dashboard_small_content{
	font-size:0.7em;
	font-family: Arial, Helvetica, sans-serif;
	color: #989796;
	padding-top: 3px;
	padding-right: 0px;
	padding-bottom: 6px;
	padding-left: 3px;
	line-height: 1.35em;
	margin: 0px;
}
.dashboard_small_content_1 {
	font-size:0.7em;
	font-family: Arial, Helvetica, sans-serif;
	color: #989796;
	padding-top: 0px;
	padding-right: 0px;
	padding-bottom: 0px;
	padding-left: 0px;
	line-height: 1.35em;
	margin: 0px;
}
.batchmate_div{
	width:130px;
	height:140px;
	border:solid #CCCCCC 1px;
	float:left;
	overflow: hidden;
	margin-top: 10px;
	margin-right: 20px;
	margin-bottom: 10px;
	margin-left: 0px;
	-moz-transition:all 0.2s ease 0s;
	-webkit-transition:all 0.2s ease 0s;
	-o-transition:all 0.2s ease 0s;
	}
	.batchmate_div:hover{
	box-shadow: 0px 0px 8px #CCCCCC;
	}
	
	.volunteer_div{
	width:130px;
	height:165px;
	border:solid #CCCCCC 1px;
	float:left;
	overflow: hidden;
	margin-top: 10px;
	margin-right: 20px;
	margin-bottom: 10px;
	margin-left: 0px;
	-moz-transition:all 0.2s ease 0s;
	-webkit-transition:all 0.2s ease 0s;
	-o-transition:all 0.2s ease 0s;
	}
	.volunteer_div:hover{
	box-shadow: 0px 0px 8px #CCCCCC;
	}
.view_profile{
	width:130px;
	height:83px;
	padding-top: 58px;
	background-image: url(../menu_total_bg.png);
	font-family: Arial, Helvetica, sans-serif;
	font-size: 16px;
	text-align: center;
	position: absolute;
	margin-top: -135px;
	color: #FFF;
	text-decoration: underline;
	-moz-transition:all 0.2s ease 0s;
	-webkit-transition:all 0.2s ease 0s;
	-o-transition:all 0.2s ease 0s;
	-moz-opacity:0 ;filter:alpha(opacity: 0);opacity: 0;
	}
	.view_profile:hover{
	text-decoration: none;
	}
.batchmate_div:hover .view_profile{
	width:130px;
	height:83px;
	background-image: url(../menu_total_bg.png);
	padding-top: 58px;
	font-family: Arial, Helvetica, sans-serif;
	font-size: 16px;
	text-align: center;
	position: absolute;
	visibility: visible;
	margin-top: -135px;
	color: #FFF;
	text-decoration: underline;	
	-moz-transition:all 0.2s ease 0s;
	-webkit-transition:all 0.2s ease 0s;
	-o-transition:all 0.2s ease 0s;
	-moz-opacity:10 ;filter:alpha(opacity: 50);opacity: 10;
	}
	.dashboard_small_content_1 {
	font-size:0.7em;
	font-family: Arial, Helvetica, sans-serif;
	color: #989796;
	padding-top: 0px;
	padding-right: 0px;
	padding-bottom: 0px;
	padding-left: 0px;
	line-height: 1.35em;
	margin: 0px;
}
.alumni_events_date {
	font-size:0.75em;
	font-family: Arial, Helvetica, sans-serif;
	color: #989796;
	padding-top: 0px;
	padding-right: 0px;
	padding-bottom: 2px;
	padding-left: 0px;
	line-height: 1.35em;
	margin: 0px;
}
.alumni_events_div {
border-bottom:solid 1px #CCCCCC; margin-bottom:15px;padding-bottom:10px;}
.alumni_read_more{
	font-size:0.75em;
	font-family: Arial, Helvetica, sans-serif;
	color: #238FC7;
	padding-top: 0px;
	padding-right: 0px;
	padding-bottom: 0px;
	padding-left: 0px;
	line-height: 1.1em;
	margin: 0px;
}
.alumni_read_more a{
	color: #666666;
	text-decoration: underline;
}
.alumni_read_more a:hover{
	color: #CC0000;
	text-decoration: none;
}
.discution_content {
	font-size:0.8em;
	font-family: Arial, Helvetica, sans-serif;
	color: #333333;
	padding-top: 0px;
	padding-right: 0px;
	padding-bottom: 7px;
	padding-left: 10px;
	line-height: 1.1em;
	margin: 0px;
}
.discution_date {
	font-size:0.7em;
	font-family: Arial, Helvetica, sans-serif;
	color: #989796;
	padding-top: 5px;
	padding-right: 0px;
	padding-bottom: 3px;
	padding-left: 10px;
	line-height: 1.35em;
	margin: 0px;
}
.style1 {color: #FF0000}
</style>

<script>
function validate_form(thisform)
{
with (thisform)
{

if (validate_required(a_name)==false) 
  {return false;}
// if (validate_required(a_initial)==false)
//   {return false;}
if (validate_required_email(a_email)==false)
  {return false;}
if (validate_required(a_mobile)==false)
  {return false;}
if (validate_required(transaction_id)==false)
  {return false;}
if (validate_required_select(a_year)==false)
  {return false;}  
if (validate_required_select(a_degree)==false)
  {return false;}
if (validate_required_select(a_class)==false)
  {return false;}
  
}
}
function validate_required(field)
{
with (field)
{
if (value==null||value=="")
  {   
   field.style.background='#FFD9D9';
   field.focus();
   return false;
  }
else {
field.style.background='#FFFFFF';
		return true}
}
}
/**************************/
function validate_required_select(field)
{
if (field.options[field.selectedIndex].value=="")
  {   
   field.style.background='#FFD9D9';
   field.focus();
   return false;
  }
else {
field.style.background='#FFFFFF';
		return true}

}
/**************** Validation only numbers**********/
function validatephone(xxxxx) {
     var maintainplus = '';
    var numval = xxxxx.value
    if ( numval.charAt(0)=='+' ){ var maintainplus = '+';}
    curphonevar = numval.replace(/[\\A-Za-z!"�$%^&*_=+{};:'@#~,�\/<>?|`�\]\[]/g,'');
    xxxxx.value = maintainplus + curphonevar;
    var maintainplus = '';
    xxxxx.focus;
}

/******************NAME**********************/
var mikExp = /[$\\@\\\#%\^\&\*\(\)\[\]\+\_\{\}\`\~\=\|\/\,\>\<\?\:\;\'\"\-\'0'\'1'\'2'\'3'\'4'\'5'\'6'\'7'\'8'\'9'\!]/;
function dodacheck(val) {
	
var strPass = val.value;
var strLength = strPass.length;
var lchar = val.value.charAt((strLength) - 1);
if(lchar.search(mikExp) != -1) {
var tst = val.value.substring(0, (strLength) - 1);
val.value = tst;
   }
}
/************************for Email validation*********************/
function validate_required_email(field)
{
	
with (field)
{
	if (value==null||value=="")
  	{
  	    field.style.background='#FFD9D9';
    	field.focus();
	    return false;
  }
	if (echeck(field)==false){
		field.style.background='#FFD9D9';
		field.focus();
		return false;
	}
	field.style.background='#FFFFFF';
	return true
}
}
function echeck(field) {
	
var str = field.value; 
		var at="@"
		var dot="."
		var que="?"
	//	var ash="#"
		var lat=str.indexOf(at)
		var lstr=str.length
		var ldot=str.indexOf(dot)
		var lque=str.indexOf(que)
//		var lash=str.indexOf(ash)
		if (str.indexOf(at)==-1){
		field.style.background='#FFD9D9';
		   return false
		}
		if (str.indexOf(at)==-1 || str.indexOf(at)==0 || str.indexOf(at)==lstr){
		   field.style.background='#FFD9D9';
		   return false
		}
		if (lque==0 || lstr==lque+1/* || lash==0 || lstr==lash+1*/){
		   field.style.background='#FFD9D9';
		   return false
		}
		if (str.indexOf(dot)==-1 || str.indexOf(dot)==0 || str.indexOf(dot)==lstr){
		   field.style.background='#FFD9D9';
		    return false
		}
		 if (str.indexOf(at,(lat+1))!=-1){
		  field.style.background='#FFD9D9';
		    return false
		 }
		 if (str.substring(lat-1,lat)==dot || str.substring(lat+1,lat+2)==dot){
		    field.style.background='#FFD9D9';
		    return false
		 }
		 if (str.indexOf(dot,(lat+2))==-1){
		   field.style.background='#FFD9D9';
		    return false
		 }
		 if (str.indexOf(" ")!=-1){
		    field.style.background='#FFD9D9';
		    return false
		 }
 		 return true					
	}
/**********************************Ajax********************************/
/* function getXmlHttpRequestObject() {
   if (window.XMLHttpRequest) {
      return new XMLHttpRequest();
   } else if(window.ActiveXObject) {
      return new ActiveXObject("Microsoft.XMLHTTP");
   } else {
      alert("Please upgrade your browser to gain full functionality.");
   }
}
 
//Our XmlHttpRequest object
var AJAXObject = getXmlHttpRequestObject();
var AJAXObject1 = getXmlHttpRequestObject();
 
function ajaxcall(url,functionname){
   if (AJAXObject.readyState == 4 || AJAXObject.readyState == 0) {
      AJAXObject.open("GET", url, true);
      AJAXObject.onreadystatechange = functionname;
      AJAXObject.send(null);
   }
}*/
/**********************get sponsor images***************************/

function call_course_name()
{

var a_year=$("#a_year").val();
var course_name=$("#a_degree").val();

$("#degree_span").html('<select name="a_class" id="a_class" class="input" required><option value="">--Select one--</option></select>');

// if(a_year && course_name)
// {

// $.ajax({
// type:"GET",
// url:"https://cis.apdch.edu.in/alumni/alumni_registration_more.php?a_year="+a_year+"&course_name="+course_name+"&flag=1",cache:false,success:function(rsponse)
//   {
//   $('#degree_span').html(rsponse);
//   }
// });
// }
if (a_year && course_name) {
    $.ajax({
        type: "GET",
        url: "https://cis.apdch.edu.in/alumni/alumni_registration_more.php",
        data: {
            a_year: a_year,
            course_name: course_name,
            flag: 1
        },
        cache: false,
        success: function(response) {
            $('#degree_span').html(response);
        },
        error: function(xhr, status, error) {
            console.error("AJAX request failed:", error);
        }
    });
}

}




</script>
</head>

<body>
  <div id="wrapper"> </div>

<?PHP echo $theme_header_content; ?>



<?PHP
    ////////////////Image, Bread Crumb, Title DIV/////////////////////////////
	$other_inputs=array($page_color,$p_title,$right_widget_details[0],$bread_crumb_details[1],$left_menu_widget_details);
    // echo inner_widget('inner_banner_large', '', '', '',$other_inputs);
    // echo inner_widget('inner_banner_title', '', '', '',$other_inputs);
 ?>


  <div class="content-pane" <?PHP if($right_widget_details[8]) echo 'style="background-color:#'.$right_widget_details[8].'"'; ?>>
		<?PHP echo $left_menu_widget_details[0][0] ?>
   <?PHP if($right_widget_details[4]==1) { ?>
  <div class="col-3 w-left">

	  <?PHP echo $left_menu_widget_details[0][1].$right_widget_details[1][0]; ?>

    </div>
	<?PHP } //4 ?>
    <div class="<?PHP echo $right_widget_details[3]; ?> grid-list-container" >
	  <?PHP
// 	  if($right_widget_details[5]==1) { 
	  ?>
		<?PHP
// 		echo $left_menu_widget_details[0][2]
		?>
 <?PHP
     ////////////////Image, Bread Crumb, Title DIV/////////////////////////////
    // echo inner_widget('inner_title', '', '', '',$other_inputs);
 ?>
 <div class="col-lg-12">
				  <section class="panel">
							 
                          <div class="panel-body"> 					  
							  
						  <div class="form">
 <div class="container-fluid" style="background: url(&quot;assets_index/img/login_bg.jpg&quot;) center center / cover;">
        <div class="row mh-100vh">
            <div class="col-lg-6 d-flex" id="bg-block" >
<h2 title="Employee Login" class="form-signin-heading"><img src="https://www.cis.apdch.edu.in/img/global_images/5516std_apdch_logo.png" width="100%">   </h2>
            </div>
            <div class="col-10 col-sm-8 col-md-6 col-lg-6 offset-1 offset-sm-2 offset-md-3 offset-lg-0 align-self-center d-lg-flex align-items-lg-center align-self-lg-stretch p-5 rounded rounded-lg-0 my-5 my-lg-0" id="login-block">
 <form class="cmxform form-horizontal tasi-form" id="name1" name="name1" method="post" onSubmit="return validate_form(this)" enctype="multipart/form-data">
<!-- onSubmit="return validate_form(this)"    -->     
<h2> Alumni Registration </h2>	
  <div class="form-group "  style="font-size:20px;font-weight:bold">Personal Information </div>
  
         <div class="form-group " >
                    <label for="a_name" class="form-label">Name<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3">
             <input name="a_name" type="text" maxlength="70" size="35"/></div>
			 
             </div>
             
             <!--<label for="a_initial" class="form-label" style="display:none">Initial<span class="text-danger" >*</span> </label>-->
             <!--       <div class="col-sm-3"  style="display:none">-->
             <!--<input name="a_initial" type="text" maxlength="10" size="35" />-->
             <!--</div>-->
             
             <div class="form-group " >
                    <label for="a_regno" class="form-label">Register No<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3">
                     <input name="reg_no" type="text" maxlength="155" size="35"/></div>
			 <label for="a_gender" class="form-label">Gender<span class="text-danger" >*</span> </label>
                    <div class="col-sm-6"><input name="gender" type="radio"   value="male"  />Male
                    <input name="gender" type="radio" value="female"  />Female
                    </div>
             </div>
             
             <div class="form-group " >
                    <label for="a_dob" class="form-label">Date Of Birth<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3">
                     <input name="dob"  type="date" maxlength="155" size="35"/></div>
			 <label for="a_photo" class="form-label">Photo<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3"><input name="a_photo" type="file"   />
                    </div>
             </div>
             
             
           <div class="form-group " >
                    <label for="depaa_emailrtment" class="form-label">E-Mail<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3">
                     <input name="a_email" type="text" maxlength="155" size="35"/></div>
			 <label for="a_mobile" class="form-label">Mobile<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3"><input name="a_mobile" type="text"  size="35" onkeyup="validatephone(this);"  maxlength="15" /></div>
             </div>
              <div class="form-group " >
                    <label for="transaction_id" class="form-label">Transaction Id<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3"><input name="transaction_id" type="text" size="35" maxlength="155" required="required" /></div>
             </div>
              <div class="form-group " >
                    <label for="a_address" class="form-label">Address<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3">
             <textarea id="a_address" name="a_address" rows="3" cols="50"></textarea>
             </div>
             </div>
         
             <div class="form-group " style="font-size:20px;font-weight:bold" > Alumni Information </div>
            
            
            <?PHP 
//             $host="localhost"; // Host name

// $username_db="mucollegeacweb_muw20201"; // Mysql username
// $password_db="xEFArs{lNc6E"; // Mysql password
// $db_name="mucollegeacweb_web2020"; // Database name
// mysqli_connect($host, $username_db, $password_db)or die("cannot connect to server");
// mysqli_select_db($db_name)or die("cannot select DB");
?>
           <div class="form-group " >
                    <label for="a_year" class="form-label">Year of Passing<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3"><select name="a_year"   id="a_year" onchange="call_course_name()" >
                <option value=''>--YOP--</option>
				 <?PHP
              $sql_academic='SELECT * FROM basic_setup_course_tb ORDER BY year_of_start ASC';
              $result_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_academic);
              $row_academic=mysqli_fetch_array($result_academic);
              $e_year=$row_academic['year_of_start'];
              $e_year="1994";
              for($i=date('Y');$i>=$e_year;$i--)
              {
              $a_year=$i.'-'.($i+1);
             if($academic_year_ref==$a_year)
              echo '<option value="'.$a_year.'" selected="selected" >'.$a_year.'</option>';
              else 
              echo  '<option value="'.$a_year.'">'.$a_year.'</option>';
              }
            ?>
              </select> </div>
              
                </div> 
             
           <div class="form-group " >
                    <label for="a_degree" class="form-label">Degree<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3">              
			 
			  <select name="a_degree"  id="a_degree" onchange="call_course_name()"  >
			  <option value=''>--Degree--</option>
			  <?PHP
			 
          $sql_academic='SELECT DISTINCT(course_name) FROM basic_setup_course_tb WHERE del=1  ORDER BY c_order ASC';
          $result_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_academic);
          while(($row_academic=mysqli_fetch_array($result_academic))!=false)
          {
          $course_name=$row_academic['course_name'];

          echo  '<option value="'.$course_name.'">'.$course_name.'</option>';
          }
          ?>
			  </select>	</div></div>
            <div class="form-group " >
                    <label for="a_class" class="form-label">Course<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3" id="degree_span"> 			 
			
              	<select  name="a_class" id="a_class"  required  >
										   	<option value="">--Select Course--</option>
												
											</select>            </div></div>
											
											
	 <div class="form-group " >
                    <label for="a_pg" class="form-label">PG Details (If Any)<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3">
             <input name="a_pg" type="text" maxlength="70" size="50"/></div>
             </div>
                  <div class="form-group " >
                    <label for="a_clinic" class="form-label">Clinical Practice(If Any)<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3">
             <input name="a_clinic" type="text" maxlength="70" size="50"/></div>
             </div>
               <div class="form-group " >
                    <label for="a_work" class="form-label">Current Working Status (If Any)<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3">
             <textarea id="a_work" name="a_work" rows="3" cols="50" placeholder="Current Working Status (If Any)"></textarea>
             </div>
             </div>
<!--         <div class="form-group " style="font-size:20px;font-weight:bold;"> Security Check </div>-->
            
<!--           <div class="form-group " >-->
<!--                     <div class="col-sm-3"> 	<div class="contact_label">&nbsp;</div></div>-->
<!--             <div class="col-sm-3"> 	<div class="g-recaptcha" data-sitekey="6LeL3mwUAAAAAN0Wh9IjL2plY78oN6kK98mkGHyP"></div>       </div>-->
<!--</div>-->
            <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-lg btn-primary" name="Submit" type="submit" value="Create My Account">Register</button>  
											   <?PHP echo $report;?>
            </div>
                                          </div>
		</form>	</div></div></div>
		</div></div></section></div>
   	<?PHP 
   	// } //5
   	?></div>

	</div>



<?PHP echo $theme_footer_content ?>
 <?PHP if($events_flag==0)
{ ?>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script type="text/javascript" src="../assets/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
<script>
  var scrollLoadingID=0;
  $(document).ready(function(){
      
       $( "#dob" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0, endDate:"<?PHP echo date('d-m-Y'); ?>"   });
      
      
		function last_msg_funtion()
		{
		var ID=$(".grid-list:last").attr("id");
		if(ID && scrollLoadingID!=ID)
		{
		scrollLoadingID=ID;
		if(ID%<?PHP echo ($limits-1) ?>==0)
		$('#loader').html('<img src="<?PHP echo WEBSITE_URL ?>/images/spinner.gif" width="25">');
		$.ajax({
		type:"GET",
		url:"<?PHP echo WEBSITE_URL ?>/announcements_more/?id="+ID+"&limit=<?PHP echo $limits ?>&src=<?PHP echo $first_link_ref ?>&<?PHP echo $news_link_details ?>",
		cache:false,
		success:function(rsponse)
			{
			 $(".grid-list:last").after(rsponse);
			 $('#loader').empty();
			}
		});
		}
		};



if(window.addEventListener){
    window.addEventListener('scroll',scroll)
}else if(window.attachEvent){
    window.attachEvent('onscroll',scroll);
}

function scroll(ev){
    var st = Math.max(document.documentElement.scrollTop,document.body.scrollTop);
    if((!st) || ((st+document.documentElement.clientHeight)>=document.documentElement.scrollHeight ))
    return true;
    else
	last_msg_funtion();
}

	});
</script>
<?PHP }
?>
</body>
</html>
