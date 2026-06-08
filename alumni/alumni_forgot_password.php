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


	
if($_SERVER['REQUEST_METHOD']=='POST')
{
$button=$_POST['btnSubmit_Login'];
if($button=="Submit")
{
$myusername_login=$_POST['user_name'];
$myusername_login = stripslashes($myusername_login);
if(trim($myusername_login)!='')
{

$sql="SELECT * FROM   alumni_profile_tb WHERE alumni_email='$myusername_login'  AND del=1 AND  	account_enable=1 AND  	account_validity>=DATE(NOW()) ";
$result=mysql_query($sql);
if(mysql_num_rows($result)==1)
{
$rows=mysql_fetch_array($result);
$alumni_name =$rows['alumni_name'];	
$alumni_initial =$rows['alumni_initial'];		
$alumni_email =$rows['alumni_email'];		
$alumni_password=$rows['alumni_password'];	

$alumni_name=stripslashes($alumni_name);
$alumni_initial=stripslashes($alumni_initial);
$alumni_email=stripslashes($alumni_email);
$alumni_password=trim($alumni_password);
$alumni_password=decrypt($alumni_password);
$alumni_name=$alumni_name.' '.$alumni_initial;


$sql_sent_email="SELECT * FROM  basic_setup_email_tb WHERE del=1 and page_name='alumni_admin'";
$result_sent_email=mysql_query($sql_sent_email);
$row_sent_email=mysql_fetch_array($result_sent_email);
$bs_to_email =$row_sent_email['to_email'];


$to  = $alumni_email;
$subject = $logo_company_name." Alumni: Forgot Password"; 

$from=$bs_to_email;



$message ="<html>
<head>
<meta http-equiv='Content-Type' content='text/html; charset=iso-8859-1' />
<title>".$logo_company_name."</title>
</head>

<body>
<table width='100%' border='0' align='center' style='background-color: #E0E0E0; margin: 0px; padding: 0px;'>
<tr>
    <td>
<table width='618' border='0' align='center' style='background-color: #FFFFFF; padding: 10px;'>
 
  <tr>
    <td colspan='2' style='font-family: Arial, Helvetica, sans-serif; font-size:13px; padding-left:5px;'>Dear <strong>$alumni_name,</strong></td>
  </tr>
  <tr>
    <td colspan='2'>
	<br> <br>
Account Details: <br>
username: $alumni_email<br>
password: $alumni_password<br> <br> <br>
<a href='$bs_site_url/alumni_login'>Click here</a> to login... </td>
  </tr>
 
  <tr>
    <td colspan='3'><p style='font-family: Arial, Helvetica, sans-serif; font-size:13px; padding-left:5px;'>
      <br />
      Thanks & Regards,<br />
      <strong>Admin Team</strong><br />
      <strong>$bs_company_name</strong><br />
      <br />
      <br>
    </p></td>
  </tr>
  
</table>
</td>
  </tr>
</table>
</body>
</html>";

// limit line length to 70 characters
$headers= "MIME-Version: 1.0\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

$headers .= "From: $from \r\n";

$headers .="Reply-To: ".$bs_to_email." \r\n";
$headers .="Return-path: ".$bs_to_email." \r\n"; 

// send it
$mailSent =  mail($to, $subject, $message,$headers); 

if($mailSent)
{
$report='<br><div class="alert alert-block alert-success fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Success! </strong>An email has been sent to your registered email address containing your account details</div>';
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>OOPS! </strong> Email not found in our database</div>';	
}
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>OOPS! </strong> Email not found in our database</div>';
	
}
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>OOPS! </strong> Email not found in our database</div>';

}


		
}
}
	
	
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
	
 <div    class="col-9" >
  <div class="form-group " >   To recover your password, enter your email below and press submit. You will receive an email shortly with account information </div>
 <div class="form-group " >
                    <label for="user_name" class="control-label col-sm-2">Email<span class="text-danger" >*</span> </label>
                    <div class="col-sm-3"><input name="user_name" type="text" class="input" id="user_name" size="35">
     </div>
                </div> 
        
      <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-lg btn-primary" name="btnSubmit_Login" type="submit" value="Submit">Submit</button>
										<? echo $report;?>	  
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
