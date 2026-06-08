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

$academic_year_ref=$_POST['a_year'];
$course_id=$_POST['a_class'];
	
if($_SERVER['REQUEST_METHOD']=='POST')
{
$button=$_POST['Submit'];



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
 <div class="container-fluid" >
        <div class="row mh-100vh">
            
            <div class="col-10 col-sm-8 col-md-6 col-lg-6 offset-1 offset-sm-2 offset-md-3 offset-lg-0 align-self-center d-lg-flex align-items-lg-center align-self-lg-stretch p-5 rounded rounded-lg-0 my-5 my-lg-0" id="login-block">
 <form class="cmxform form-horizontal tasi-form" id="name1" name="name1" method="post" >
<!-- onSubmit="return validate_form(this)"    -->     
<h2> Alumni Report </h2>	
 
            
            
            <?PHP 
//             $host="localhost"; // Host name

// $username_db="mucollegeacweb_muw20201"; // Mysql username
// $password_db="xEFArs{lNc6E"; // Mysql password
// $db_name="mucollegeacweb_web2020"; // Database name
// mysqli_connect($host, $username_db, $password_db)or die("cannot connect to server");
// mysqli_select_db($db_name)or die("cannot select DB");
?>
           <div class="form-group " >
                    <label for="a_year" class="form-label">Year of Passing </label>
                    <div class="col-sm-3"><select name="a_year"   id="a_year"  >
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
              
               
                    <label for="a_class" class="form-label">Course </label>
                    <div class="col-sm-3" id="degree_span"> 			 
			
              	         <select  name="a_class" id="a_class"    >
										   	<option value="">--Select Course--</option>
										   	
										   	<?php
										   	$sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1 ORDER BY c_order ASC';
                                 //echo $sql_section;
                                   $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_section);
                                $section_details='';
                                   while(($row_section=mysqli_fetch_array($result_section))!=false)
                                	   {
                                	 	 	$c_id=$row_section['id'];
                                			$full_part_time=$row_section['full_part_time'];
                                			$degree_name=$row_section['degree_name'];
                                			$degree_short_name=$row_section['degree_short_name'];
                                			$department_name=$row_section['department_name'];
                                			$department_short_name=$row_section['department_short_name'];
                                			$year_of_start=$row_section['year_of_start'];
                                			$course_duration=$row_section['course_duration'];
                                
                                
                                			$degree_name=stripslashes($degree_name);
                                			$course_duration=stripslashes($course_duration);
                                			$department_name=stripslashes($department_name);
                                			$full_part_time=stripslashes($full_part_time);
                                
                                			if(trim($department_name)!='' && trim($department_name)!='-')
                                			$department_name=' - '.$department_name;
                                			else
                                			$department_name='';
                                			
                                        $selected='';
                                        if($course_id==$c_id)
                                        {
                                          $selected='Selected' ; 
                                        }
                                		$section_details.='<option value="'.$c_id.'" '.$selected.'>'.$degree_name.$department_name.' | '.$full_part_time.' ('.$course_duration.' Years)</option>';
                                
                                	   }
                                	   
                                	   echo $section_details;
                                	  ?>
												
						</select>            
					</div>
					
					<div class="col-sm-3">
					    <input type="submit" value="Go" name="submit" /> 
					</div>
											
			
			
			<?php
			
			if($_POST['submit']=='Go')
			{
			    ?>
			  <div class="col-sm-3">
					    <input type="button" value="Print" name="print_btn" /> 
			  </div> 
			  
			<?php
			}
			
			?>
			</div>								
											
			<table classs="table" border="1" cellpadding="5">
			    <tr>
			        <th>#</th>
			        <th>Register No</th>
			        <th>Name</th>
			        <th>Date of Birth</th>
			        <th>Gender</th>
			         <th>Course</th>
			          <th>Year Of Pass</th>
			         <th>Email</th>
			          <th>Mobile No</th>
			           <th>Address</th>
			           <th>Photo</th>
			    </tr>
			    <?php
			    
			    $academic_year_str='';
			    
			    if($academic_year_ref)
			    {
			       $academic_year_str=' AND alumni_yop="'.$academic_year_ref.'"' ;
			    }
			    
			    $course_id_str='';
			    
			    if($course_id)
			    {
			       $course_id_str=' AND alumni_dept="'.$course_id.'"'; 
			    }
			    
			    $alumni_sel=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT * FROM alumni_tb WHERE del=1 $academic_year_str $course_id_str ");
			    $counter=0;
			    if(mysqli_num_rows($alumni_sel)>0)
			    {
			        while(($alumni_res=mysqli_fetch_array($alumni_sel))!=false)
			        {
			            $a_name=$alumni_res['alumni_name'];
			            $a_email=$alumni_res['alumni_email'];
			            $a_mobile=$alumni_res['alumni_mobile'];
			            $a_address=$alumni_res['alumni_address'];
			            $a_yop=$alumni_res['alumni_yop'];
			            $a_course=$alumni_res['alumni_course'];
			            $a_dept=$alumni_res['alumni_dept'];
			            $a_regno=$alumni_res['alumni_regno'];
			            $a_dob=$alumni_res['alumni_dob'];
			            $a_gender=$alumni_res['alumni_gender'];
			            $a_file=$alumni_res['alumni_file'];
			            $photo_link='';
			            if($a_file)
			            {
			              $photo_link='<a href="alumni_photos/'.$a_file.'" target="new">View</a>';  
			            }
			           
			            if($a_dob!="0000-00-00")
			            {
			                $a_dob=date('d-m-Y',strtotime($a_dob));
			            }
			            else
			            {
			                $a_dob="";
			            }
			         
			            $counter++;
			            
			            	$sql_section=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT * FROM basic_setup_course_tb WHERE  del=1 AND id="'.$a_dept.'" ORDER BY c_order ASC'));
			            	
			            		$degree_name=$sql_section['degree_name'];
                                			$department_name=$sql_section['department_name'];
			            
			            echo '<tr>
			            <td>'.$counter.'</td>
			            <td style="text-align:right">'.$a_regno.'</td>
			            <td style="text-align:right">'.$a_name.'</td>
			            <td style="text-align:right">'.$a_dob.'</td>
			            <td style="text-align:right">'.$a_gender.'</td>
			            <td style="text-align:right">'.$degree_name.' - '.$department_name.'</td>
			            <td style="text-align:right">'.$a_yop.'</td>
			            <td style="text-align:right">'.$a_email.'</td>
			            <td style="text-align:right">'.$a_mobile.'</td>
			            <td style="text-align:right">'.$a_address.'</td>
			            <td style="text-align:right">'.$photo_link.'</td>
			            
			            
			            </tr>';
			        }
			    }
			    ?>
			</table>								

<!--         <div class="form-group " style="font-size:20px;font-weight:bold;"> Security Check </div>-->
            
<!--           <div class="form-group " >-->
<!--                     <div class="col-sm-3"> 	<div class="contact_label">&nbsp;</div></div>-->
<!--             <div class="col-sm-3"> 	<div class="g-recaptcha" data-sitekey="6LeL3mwUAAAAAN0Wh9IjL2plY78oN6kK98mkGHyP"></div>       </div>-->
<!--</div>-->
            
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

<script>
  var scrollLoadingID=0;
  $(document).ready(function(){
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
