<?
session_start();
if(!$_SESSION['alumni_login_username']){
header("location:alumni_login");
session_destroy();
}

error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('./web/views/header_footer.php');
include('./web/views/widget.php');
include('alumni_left_menu.php');
$req_url=$_SERVER['REQUEST_URI'];
$user_login_name=$_SESSION['alumni_login_name'];
$a_username=$_SESSION['alumni_login_username'];
$today_date=date('Y-m-d');

date_default_timezone_set($time_zone); 
$a_user_dt=date("Y-m-d H:i:s"); 
$a_user_ip=$_SERVER['REMOTE_ADDR']; 


	
if($_SERVER['REQUEST_METHOD']=='POST')
{
$button=$_POST['Submit'];
if($button=="Update My Account")
{

$hd_id=$_POST['hd_id'];
$a_mobile=$_POST['a_mobile'];
$a_mobile1=$_POST['a_mobile1'];
$permanent_address=$_POST['permanent_address'];
$communication_address=$_POST['communication_address'];
$a_dob=$_POST['a_dob'];


$a_mobile=addslashes($a_mobile);
$a_mobile1=addslashes($a_mobile1);
$permanent_address=addslashes($permanent_address);
$communication_address=addslashes($communication_address);

if($a_dob!='')
$a_dob=date('Y-m-d',strtotime($a_dob));

$upload_flag=1;
$attach_condition1 = $_FILES['attachment']['name'];

/*********************Upload Condition One*********************/
if( $attach_condition1 != "")
{
$path_info = pathinfo($_FILES['attachment']['name']);
// remove escape characters from $_POST array
$fileSize = $_FILES['attachment']['size'];
$fileSize= $fileSize/1024;
if($fileSize<10240)
{
if (!in_array(strtolower($path_info['extension']),array('jpeg','gif','jpg','png') ))//array('jpeg','gif','jpg') 
{
//  die ("Cannot Upload This Type of File:: Only MS Word Format");
$upload_flag="0";
$report='<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please Upload jpeg,jpg,gif,png..</div>';

}else{
// remove escape characters from $_POST array
$fileName = $_FILES['attachment']['name'];
//generate random number
$random_digit=date('dmyHis').rand('1000','9999').'.';
$new_file_name=$random_digit.strtolower($path_info['extension']);
$path= "./download/alumni/".$new_file_name;

if(copy($_FILES['attachment']['tmp_name'], $path))
{ 
$attachment =$new_file_name;	
}
else
{

$upload_flag="0";	
$report='<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> File upload error try again....</div>';		
}

}//else condition for jpeg document file

}
else
{
$upload_flag="0";
$report='<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please Upload less than 10 MB file...</div>';
}	
}
else
{
$attachment=$_POST['hd_attachment'];
}

if($upload_flag==1)
{
// Insert data into database
$sql="UPDATE alumni_profile_tb SET 
alumni_mobile = '$a_mobile',	
alumni_mobile1 = '$a_mobile1',	
permanent_address = '$permanent_address',	
communication_address = '$communication_address',
alumni_new_photo ='$attachment',
alumni_dob ='$a_dob',
updated_dt='$a_user_dt', 
updated_ip='$a_user_ip'  WHERE id='$hd_id'";
$result = mysql_query($sql);
if($result){
$report='<br><div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are saved.</div>';
	}
	else
	{
	$report='<br><div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>OOps!</strong> Please try again.</div>';
    }
}
else
{
///////////////Update Log////////////////
	$report='<br><div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>OOps!</strong> Please Upload jpeg,jpg,gif,png format.</div>';
}


}

}
	



$header_details=header_footer();
if(substr($url_parameter[0],-4,4)=='.php')
{
$page_check=substr($url_parameter[0],0,-4);
$url_parameter[0]=get_pagetitle($page_check);
}
$first_link_ref=$url_parameter[0];

$today_date=date('Y-m-d');
//////////////Set Time Zone/////////////////
$query_time_zone="SELECT * FROM basic_setup_tb Where del = 1" ;
$result_time_zone=mysql_query($query_time_zone);
if($result_time_zone)
	{
	$rows_time_zone = mysql_fetch_array($result_time_zone);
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

	
/////////////////LEft & Right Menu////////////////////
$left_menu_widget_details=left_menu_widget($url_parameter[0]);
$right_widget_details=right_widget_details($left_menu_widget_details);
$page_color=$left_menu_widget_details[6];
////////////////Bread Crumbs//////////////////
$about_query="SELECT * FROM web_pages where  del=1 AND page_type='Page2'  ORDER BY page_order ASC" ;
$about_result=mysql_query($about_query);
$department_array=array();
while(($rows_about= mysql_fetch_array($about_result))!==false)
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

if($left_menu_widget_details[2]!='')
{
$p_title=$left_menu_widget_details[2].$sub_title_link;
$h_link=urlparseString($left_menu_widget_details[1]);

$bread_crumb_text_array=array(_HOME_,$left_menu_widget_details[1],$p_title);
$bread_crumb_link_array=array('index',$h_link);
$page_title_details=array($header_details[1],$left_menu_widget_details[1],$p_title);

$bread_crumb_details=bread_crumb($bread_crumb_text_array,$bread_crumb_link_array,$page_title_details,$page_color);
}
else
{
$p_title=$left_menu_widget_details[1].$sub_title_link;

$bread_crumb_text_array=array(_HOME_,$left_menu_widget_details[1]);
$bread_crumb_link_array=array('index');
$page_title_details=array($header_details[1],$left_menu_widget_details[1]);

$bread_crumb_details=bread_crumb($bread_crumb_text_array,$bread_crumb_link_array,$page_title_details,$page_color);
}


}
 $query_visibility="SELECT * FROM basic_child_theme_tb Where del = 1 AND page_name='events' AND widget_enable=1" ;
$result_visibility=mysql_query($query_visibility);
if($result_visibility)
	{
	$rows_visibility = mysql_fetch_array($result_visibility);
	$bs_widget_style = $rows_visibility['widget_type'];
	$bs_share_enable = $rows_visibility['share_enable'];

	}

if($right_widget_details[9])
$right_widget_details[9]='style="background-color:#'.$right_widget_details[9].'"';

function decrypt($encoded_64){
    $decoded_64=base64_decode($encoded_64);
    $key = "key1";// same as you used to encrypt
    $td = mcrypt_module_open('cast-256', '', 'ecb', '');
    $iv = mcrypt_create_iv (mcrypt_enc_get_iv_size($td), MCRYPT_RAND);
    mcrypt_generic_init($td, $key, $iv);
    $decrypted_data = mdecrypt_generic($td, $decoded_64);
    mcrypt_generic_deinit($td);
    mcrypt_module_close($td);
    return $decrypted_data;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<?
  $page_type_details="inner";
  include('./web/views/index_widget.php'); ?>
<? echo  $header_details[12]; ?>
<? echo $header_details[4] ?>
<title><? echo $bread_crumb_details[0]  ?></title>

<script src='https://www.google.com/recaptcha/api.js'></script>
<style type="text/css">
<? echo $theme_style_content; ?>
</style>
<style type="text/css">

.font_default { text-transform:none; }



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



.style1 {color: #FF0000}
</style>

<script>
function validate_form(thisform)
{
with (thisform)
{

if (validate_required(user_name)==false) 
  {return false;}
if (validate_required(password)==false)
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
</script>
</head>

<body>
  <div id="wrapper"> </div>

<? echo $theme_header_content; ?>
<?
    ////////////////Image, Bread Crumb, Title DIV/////////////////////////////
	$other_inputs=array($page_color,$p_title,$right_widget_details[0],$bread_crumb_details[1],$left_menu_widget_details);
    echo inner_widget('inner_banner_large', '', '', '',$other_inputs);
    echo inner_widget('inner_banner_title', '', '', '',$other_inputs);
 ?>


  <div class="content-pane" <?PHP if($right_widget_details[8]) echo 'style="background-color:#'.$right_widget_details[8].'"'; ?>>
		<? echo $left_menu_widget_details[0][0] ?>
   <? if($right_widget_details[4]==1) { ?>
  <div class="col-3 w-left">

	  <? echo $left_menu_widget_details[0][1].$right_widget_details[1][0]; ?>

    </div>
	<? } //4 ?>
    <div class="<? echo $right_widget_details[3]; ?> grid-list-container" >
	  <? if($right_widget_details[5]==1) { ?>
		<? echo $left_menu_widget_details[0][2] ?>
 <?
     ////////////////Image, Bread Crumb, Title DIV/////////////////////////////
     echo inner_widget('inner_title', '', '', '',$other_inputs);
 ?>
 
  <?PHP 
		 
		  $sql_member="SELECT * FROM alumni_profile_tb where  del!=0 AND account_enable=1 AND  	account_validity>=DATE(NOW()) AND  alumni_email='$a_username' ";
		  $result_member=mysql_query($sql_member);
		  $row_member=mysql_fetch_array($result_member);
		        $id=$row_member['id'];
				$alumni_name=$row_member['alumni_name']; 	
				$alumni_initial =$row_member['alumni_initial'];	
				$alumni_email=$row_member['alumni_email'];
				$alumni_mobile=$row_member['alumni_mobile'];
				$alumni_mobile1=$row_member['alumni_mobile1'];
				$academic_year=$row_member['academic_year'];
				$degree_name=$row_member['degree_name'];
				$department_id=$row_member['department_name'];
				$permanent_address=$row_member['permanent_address'];
				$communication_address=$row_member['communication_address'];
		    	$alumni_dob=$row_member['alumni_dob'];
		    	$attachment=$row_member['alumni_new_photo'];
                      if($attachment!='')
					   $attachment_link="<img src='../download/alumni/".$attachment."' width='50' height='50'/>";
					   else
					   $attachment_link="<img src='../download/alumni/empty_photo.jpg' width='50' height='50'/>";
					   
					   	   
					   if($alumni_dob!='0000-00-00')
					   $alumni_dob=date('d-m-Y',strtotime($alumni_dob));
					   else
					   $alumni_dob='';
	 
		  ?>
		  
 <form action="" method="post"  name="cv_form"  id="cv_form"  onsubmit="return validate_form(this)" enctype="multipart/form-data">
 <div class="form-group " >  <div class="create_account_text">Welcome <?PHP echo $alumni_name ?>!</div></div>
 <div class="row">
 <div id="right_content">
    
	 <div id="left_navigation"><div id="left_navigation">
       
	   <? echo alumni_left_menu('alumni_profile', 'ea0eb2'); ?>
		</div>
		
      <div id="left_bottom_bg"></div></div>
	
    </div>   <? echo $report;?>
              
			  <div id="left_content">
                 <div class="form-group "  style="font-size:20px;">Personal Information </div>
  
         <div class="form-group " >
                    <div class="col-sm-3">
            <?PHP echo $alumni_name." ".$alumni_initial ?><input type="hidden" id="hd_id" name="hd_id" value="<? echo $id?>"/></div>
             </div>
           <div class="form-group " >
                    <label for="depaa_emailrtment" class="form-label">E-Mail<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3">
                    <?PHP echo $alumni_email ?></div>
			 <label for="a_mobile" class="form-label">Mobile1<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3"><input name="a_mobile" type="text"  size="15" required onkeyup="validatephone(this);"  maxlength="15"  value="<? echo $alumni_mobile?>"/></div>
					 <label for="a_mobile" class="form-label">Mobile2 </label>
                    <div class="col-sm-3"><input name="a_mobile1" type="text"  size="15" onkeyup="validatephone(this);"  maxlength="15"  value="<? echo $alumni_mobile1?>"/></div>
             </div>
              <div class="form-group"  >
                 <label for="page_type">Date of Birth</label> 
                 <div class="col-sm-3"> <input id="a_dob"  name="a_dob" type="text" size="16"  maxlength="10"  autocomplete="off" required value="<?PHP  echo $alumni_dob ?>" >eg., 04-05-2000
                 </div>
                  </div>
               
                <div class="form-group" >
                  
                  <label  for="attachment">Photo</label>
                <div class="col-sm-3"> <input  id="attachment" name="attachment" type="file"  /></div>
                 </div>
                  <div class="form-group" ><label class="col-sm-2"  >&nbsp;</label>
                  <div class="col-sm-3 help-block">
					<span id="remove-attach"><span class="btn-white">  <input id="hd_attachment" name="hd_attachment" type="hidden" value="<?PHP  echo htmlentities($attachment, ENT_QUOTES) ?>"  /><?PHP if($attachment){  
					echo "<img src='./download/alumni/".$attachment."' width='50' height='50' />"; ?> 
					 <i onClick="document.getElementById('remove-attach').innerHTML=''"  class="btn icon-remove-circle">&nbsp;Remove</i> <? }else{	echo "<img src='../download/alumni/empty_photo.jpg' width='50' height='50' />"; } ?> </span></span>  <br>Support: jpeg,jpg,gif </div>
                     </div>
                   <div class="form-group " >
                    <label for="a_name" class="form-label">Permanent Address</label>
                    <div class="col-sm-5">
           <textarea id="permanent_address" name="permanent_address" rows="3" cols="30"><? echo $permanent_address ?></textarea></div>
             </div>
			  <div class="form-group " >
                    <label for="a_name" class="form-label">Communication Address</label>
                    <div class="col-sm-5">
           <textarea id="communication_address" name="communication_address" rows="3" cols="30"><? echo $communication_address ?></textarea></div>
             </div>
           
           
            <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-lg btn-primary" name="Submit" type="submit" value="Update My Account">Update My Account</button>  
											   <? echo $report;?>
            </div>
                                          </div>
				
				
				    
  
  
  
  
  </div>
  
	</div>	     
		
        </form>
   	<? } //5?></div>

	</div>



<? echo $theme_footer_content ?>
 <? if($events_flag==0)
{ ?>
<script>
  var scrollLoadingID=0;
  $(document).ready(function(){
		function last_msg_funtion()
		{
		var ID=$(".grid-list:last").attr("id");
		if(ID && scrollLoadingID!=ID)
		{
		scrollLoadingID=ID;
		if(ID%<? echo ($limits-1) ?>==0)
		$('#loader').html('<img src="<? echo WEBSITE_URL ?>/images/spinner.gif" width="25">');
		$.ajax({
		type:"GET",
		url:"<? echo WEBSITE_URL ?>/announcements_more/?id="+ID+"&limit=<? echo $limits ?>&src=<? echo $first_link_ref ?>&<? echo $news_link_details ?>",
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
<? }
?>
</body>
</html>
