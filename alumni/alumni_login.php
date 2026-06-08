<?
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('./web/views/header_footer.php');
include('./web/views/widget.php');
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


	
if($_SERVER['REQUEST_METHOD']=='POST')
{
$button=$_POST['btnSubmit_Login'];
if($button=="Login")
{


$myusername_login=$_POST['user_name'];
$mypassword_login=$_POST['password'];

$myusername_login = stripslashes($myusername_login);
$mypassword_login = stripslashes($mypassword_login);
$myusername_login = mysqli_real_escape_string($myusername_login);
$mypassword_login = mysqli_real_escape_string($mypassword_login);
if(trim($myusername_login)!='' && $mypassword_login!='')
{
$mypassword_login=encrypt($mypassword_login);
$sql="SELECT * FROM   alumni_profile_tb WHERE alumni_email='$myusername_login' AND alumni_password='$mypassword_login' AND del=1 AND  	account_enable=1 ";
$result=mysqli_query($sql);
if(mysqli_num_rows($result)==1)
{
$rows = mysqli_fetch_array($result);
$alumni_name = $rows['alumni_name'];
$alumni_initial = $rows['alumni_initial'];
$alumni_email = $rows['alumni_email'];
$alumni_password = $rows['alumni_password'];
$account_validity = $rows['account_validity'];

$alumni_name=$alumni_name.' '.$alumni_initial;
$account_validity_str=strtotime($account_validity);
$today_date=date('d-m-Y');
$today_date_str=strtotime($today_date);
if($account_validity=='0000-00-00')
{
$report='<br><div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Your account is not activate!</strong> Please contact admin</div>';
/*echo '<script language="javascript">alert("Your account is not activate, please contact admin...")</script>';
$report = "<p class='wrong'>Your account is not activate, please contact admin...</p>";*/
}
else if($account_validity_str<$today_date_str)
{
$report='<br><div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button> Your account is inactivate!</div>';
/*echo '<script language="javascript">alert("Your account is inactivate...")</script>';
$report = "<p class='wrong'>Your account is inactivate...</p>";*/
}
else
{
$_SESSION['alumni_login_username'] = $alumni_email;
$_SESSION['alumni_login_name'] = $alumni_name;
header("location:'".CSERVER_PATH."'/alumni_dashboard/");
}

}
else
{
$report='<br><div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>OOPS!</strong>  Incorrect username or password!</div>';
/*echo '<script language="javascript">alert("Incorrect username or password...")</script>';
$report = "<p class='wrong'>Incorrect username or password...</p>";	*/
}
}
else
{
$report='<br><div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>OOPS!</strong>  Incorrect username or password!</div>';
/*echo '<script language="javascript">alert("Incorrect username or password...")</script>';
$report = "<p class='wrong'>Incorrect username or password...</p>";	*/
}


		
}
}
	
	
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

function encrypt($data_input){     
 
    $key = "key1";
    $td = mcrypt_module_open('cast-256', '', 'ecb', '');
    $iv = mcrypt_create_iv (mcrypt_enc_get_iv_size($td), MCRYPT_RAND);
    mcrypt_generic_init($td, $key, $iv);
    $encrypted_data = mcrypt_generic($td, $data_input);
    mcrypt_generic_deinit($td);
    mcrypt_module_close($td);
    $encoded_64=base64_encode($encrypted_data);
    return $encoded_64;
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

 <form class="cmxform form-horizontal tasi-form" id="cv_form" name="cv_form" method="post" >

 <div    class="col-6" style="float: left;  border-right: solid thin #8c88c3;     box-shadow: 5px 0px #9fc7b8;" >
  <div class="form-group " >  <div class="create_account_text"> I already have an account </div> </div>
 <div class="form-group " >
                    <label for="user_name" class="control-label col-sm-2">Email<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3"><input name="user_name" type="text" class="input" id="user_name" size="35">
     </div>
                </div> 
       <div class="form-group ">
                                          <label for="password" class="control-label col-sm-2">Password<span class="text-danger" >*</span></label>
                                          <div class="col-sm-3">
        <input name="password" type="password" class="input" id="password" size="35"> </div>
                </div> 
      <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-lg btn-primary" name="btnSubmit_Login" type="submit" value="Login">Login</button>
											  <? echo $report;?>
											  
         </div>
                                          </div>
       
       <div class="form-group ">
                               <a href="<?PHP echo CSERVER_PATH ?>/alumni_forgot_password">Forgot username/password?</a></div>
							   </div>
	 <div   class="col-6"> 
	   <div class="form-group " style="padding-left: 20px;">                                    
 

	  <div class="create_account_text">... or create an account now!</div><br />

	  <div class="btn btn-lg btn-primary">
    	        <a href="<?PHP echo CSERVER_PATH ?>/alumni_registration" style="color:#ffffff!important;">Create My Account</a> </div>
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
