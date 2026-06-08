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
$result_time_zone=mysqli_query($query_time_zone);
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

	
/////////////////LEft & Right Menu////////////////////
$left_menu_widget_details=left_menu_widget($url_parameter[0]);
$right_widget_details=right_widget_details($left_menu_widget_details);
$page_color=$left_menu_widget_details[6];
////////////////Bread Crumbs//////////////////
$about_query="SELECT * FROM web_pages where  del=1 AND page_type='Page2'  ORDER BY page_order ASC" ;
$about_result=mysqli_query($about_query);
$department_array=array();
while(($rows_about= mysqli_fetch_array($about_result))!==false)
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
$result_visibility=mysqli_query($query_visibility);
if($result_visibility)
	{
	$rows_visibility = mysqli_fetch_array($result_visibility);
	$bs_widget_style = $rows_visibility['widget_type'];
	$bs_share_enable = $rows_visibility['share_enable'];

	}

if($right_widget_details[9])
$right_widget_details[9]='style="background-color:#'.$right_widget_details[9].'"';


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
		  $result_member=mysqli_query($sql_member);
		  $row_member=mysqli_fetch_array($result_member);
		        $id=$row_member['id'];
				$alumni_name=$row_member['alumni_name']; 	
				$alumni_initial =$row_member['alumni_initial'];	
				$alumni_email=$row_member['alumni_email'];
				$alumni_mobile=$row_member['alumni_mobile'];
				$academic_year=$row_member['academic_year'];
				$degree_name=$row_member['degree_name'];
				$department_id=$row_member['department_name'];
		     	$attachment=$row_member['alumni_new_photo'];
                      if($attachment!='')
					   $attachment_link="<img src='../download/alumni/".$attachment."' width='150' height='150'/>";
					   else
					   $attachment_link="<img src='../download/alumni/empty_photo.jpg' width='150' height='150'/>";
 
	 
		  ?>
		  <?php
 $host="localhost"; // Host name
$username_db="apdchedu_cisapp"; // mysqli username
$password_db="Qw4)u[cdgTSE"; // mysqli password
$db_name="apdchedu_cisapp"; // Database name

$a_user_ip=$_SERVER['REMOTE_ADDR'];
//Connect to server and select database.
($GLOBALS["___mysqli_conn"] = mysqli_connect("$host",  "$username_db",  "$password_db"))or die("cannot connect to server");
mysqli_select_db($GLOBALS["___mysqli_conn"], $db_name)or die("cannot select DB");

$sql_section='SELECT * FROM basic_setup_course_tb WHERE  id="'.$department_id.'"   AND del=1';

$result_section=mysqli_query($sql_section);
if($result_section)
	   {
	   $row_section=mysqli_fetch_array($result_section);
	 	 	$c_id=$row_section['id'];
			$full_part_time=$row_section['full_part_time'];
			$degree_name=$row_section['degree_name'];
			$course_name=$row_section['course_name'];			
			$department_name=$row_section['department_name'];		
		
		
       } 


?>

 <form action="" method="post"  name="cv_form"  id="cv_form"  onsubmit="return validate_form(this)">
 <div class="form-group " >  <div class="create_account_text">Welcome <?PHP echo $alumni_name ?>!</div></div>
 
 <div id="right_content">
    
	 <div id="left_navigation"><div id="left_navigation">
       
	   <? echo alumni_left_menu('alumni_dashboard', 'ea0eb2'); ?>
		</div>
		
      <div id="left_bottom_bg"></div></div>
	
    </div>
              
			  <div class="row">
                <div class="col-md-3">
			<div class="profile-sidebar">
				
				<div class="profile-userpic">
				<? echo	$attachment_link ?>
				</div>
				<div class="profile-usertitle">
					<div class="profile-usertitle-name">
						<?PHP echo $alumni_name." ".$alumni_initial ?>
					</div>
					<div class="profile-usertitle-job">
						<?PHP echo $alumni_email ?>
					</div>
					<div class="profile-usertitle-job">
						<?PHP echo $alumni_mobile ?>
					</div>
					<div class="profile-usertitle-job">
						<?PHP echo $academic_year ?>
					</div>
					<div class="profile-usertitle-job">
						<?PHP echo $course_name." ".$full_part_time ?>
					</div>
						<div class="profile-usertitle-job">
						<?PHP echo $degree_name ." ".$department_name?>
					</div>
					
					
				</div>
				</div></div>
				
				
				
				    
  
  
  
  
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
