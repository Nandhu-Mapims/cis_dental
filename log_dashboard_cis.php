<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE);
$a_username=$_SESSION['empusername_login'];
require('widget.php');

$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);

if($_SERVER['REQUEST_METHOD']=='POST')
$c_date=$_POST['s_date'];
if($c_date=='')
$c_date=date('Y-m-d');
else
$c_date=date('Y-m-d',strtotime($c_date));
$c_date_type_5=date('d-m-Y',strtotime($c_date));


?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker']; ?>

  </head>

  <body>

  <section id="container" class="">
      <!--header start-->
      <?PHP  require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP  require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
		   <?PHP   echo $breadcrumb_details ?>
		      <div class="row">
<?PHP echo   $pageloader ?>
	 <aside class="profile-info container col-lg-12 page_container">


<div class="col-lg-12">

<?
     $att_header=array();
     $att_header[0]='Log Dashboard';
     callPrintHeader($att_header,'1');


 $r_class_type_str=str_replace('-','',strtolower($c_date));
      $jfile_name='assets/json/log/log_'.$r_class_type_str.'.json';
$log_details_temp='';
if(file_exists($jfile_name) && $_POST['Submit']!='Regenerate')
{
$getcon=file_get_contents($jfile_name);
$timestamp = filemtime($jfile_name);
$last_modified_date = date('Y-m-d h:i a', $timestamp);
$final_log_details=json_decode($getcon, true);
$log_details_temp=' Calculate on: <strong>'.$last_modified_date.'</strong> &nbsp;&nbsp;&nbsp;  <input name="Submit" type="submit" class="btn btn-sm btn-primary" value="Regenerate" />   ';

}
else
{

$total_logins=0;
$active_logins=0;
$inactive_logins=0;
$today=$c_date;
$last_fivemin=date('Y-m-d H:i:s',strtotime("-5 minutes"));

$yesterday=date('Y-m-d',strtotime($today.' -1 days'));
$dayesterday=date('Y-m-d',strtotime($today.' -2 days'));
$thisweekday=date('Y-m-d',strtotime($today.' -7 days'));
$thismonthday=date('Y-m-d',strtotime($today.' -1 months'));
$date_search_details[0]=array("Today","Yesterday",date('d-m-Y',strtotime($dayesterday)),"Last 7 Days","Last 30 Days");
$date_search_details[1]=array($today,$yesterday,$dayesterday,$thisweekday,$thismonthday);
$date_search_details[2]=array(
"AND DATE(log_timestamp)='$today'",
"AND DATE(log_timestamp)='$yesterday'",
"AND DATE(log_timestamp)='$dayesterday'",
"AND DATE(log_timestamp)>='$thisweekday' AND DATE(log_timestamp)<='$today'",
"AND DATE(log_timestamp)>='$thismonthday' AND DATE(log_timestamp)<='$today'");
$final_log_details[0]='';

$total_logins=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM  student_profile_tb WHERE del=1"))+0;
$active_logins=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(B.log_username) FROM student_log_tb AS A INNER JOIN student_profile_tb AS B ON A.log_username=B.regiser_no WHERE A.del=1 AND  B.del=1  AND DATE(A.log_timestamp)>='$thisweekday' AND DATE(A.log_timestamp)<='$today'"))+0;
$inactive_logins=$total_logins-$active_logins;
$live_logins=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM  student_log_tb WHERE del=1 AND log_timestamp>='$last_fivemin'"))+0;


$final_log_details[0].='
<div class="col-sm-4 dashboard-container">
  <section class="panel">
  <div class="revenue-head">
      <span>
          <i class="icon-bar-chart"></i>
      </span>
      <h3>Users</h3>
      <span class="rev-combo pull-right">
        '.($total_logins+0).'
      </span>
  </div>
  <div class="dashboard-panel no-padding"  style="height:270px;">
  <div class="weather-bg">
      <div class="panel-body">
          <div class="row">
              <div class="col-xs-6">
                  Active
                  <div class="degree">
                      '.($active_logins+0).'
                  </div>
              </div>
              <div class="col-xs-6 border-left">
                Inactive
                  <div class="degree">
                      '.($inactive_logins+0).'
                  </div>
              </div>
              </div>
<div class="row">
              <div class="col-xs-12 border-top">
                <br>Live
                  <div class="degree">
                      '.($live_logins+0).'
                  </div>
              </div>
          </div>
      </div>
  </div>
  </section>
</div>


<div class="col-sm-8 dashboard-container"">
  <section class="panel">
  <div class="revenue-head">
      <span>
          <i class="icon-bar-chart"></i>
      </span>
      <h3>Activities</h3>
  </div>
  <div class="dashboard-panel no-padding" style="height:270px;">

<table  cellpadding="0" cellspacing="0" class="table table-bordered">
<tr class="td_head_color">
  <td width="15" valign="top"><p class="staff_period">Student ID</p></td>
<td width="150" valign="top" align="right" ><p class="staff_period floatnone">Student Name</p></td>
<td width="50" valign="top" align="right" nowrap><p class="staff_period floatnone">Student Year</p></td>

  </tr> ';

for($i=0;$i<sizeof($date_search_details[0]);$i++)
{

$f_result_stu=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id, A.register_no, A.academic_year, A.student_name, A.student_initial, FROM student_profile_tb AS A INNER JOIN student_log_tb AS B ON A.register_no=B.log_username WHERE A.del=1 AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date')   AND B.del=1  AND B.log_page='index' AND B.log_operation='login' AND B.log_status='successful' $report_search");
	while(($f_row_stu=mysqli_fetch_array($f_result_stu))!=false)
	{
		$stu_id=$f_row_stu[0];
		$stu_rno=$f_row_stu[1];
		$stu_adm_year=$f_row_stu[2];
		$stu_name=$f_row_stu[3];
		$stu_initial=$f_row_stu[4];
		






$final_log_details[0].='<tr '.$td_bgcolor.'>
<td  valign="top"><p class="class_name" style="padding-left:10px;">'.$stu_rno.'</p></td>
<td  valign="top" style="text-align:right; padding-right:15px;"><p class="class_name">'.$stu_name.'</p></td>
<td  valign="top" style="text-align:right; padding-right:15px;"><p class="class_name">'.$stu_adm_year.'</p></td>
</tr>';

}

$final_log_details[0].='</table></div>
</div>

';
}
$json=json_encode($final_log_details);
file_put_contents($jfile_name, utf8_encode($json));

}

?>
<div class="col-sm-12">
<section class="panel"><div class="col-sm-12">
  <div class="row "><br>
    <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post"  >
      <label for="s_date" class="control-label col-sm-1">Date<span class="text-danger" >*</span></label>
    <div class="col-sm-2"><input name="s_date" type="text" class="form-control calendar" id="s_date"  maxlength="10" value="<?PHP echo $c_date_type_5;?>" onchange="this.form.submit()"/></div>
  <div class="col-sm-4"><?PHP echo  $log_details_temp ?> </div>

  <div class="col-sm-2">
<button class="btn btn-info pull-right" name="Submit" type="button" value="Print" onclick="callPrintContent('printContent','1','')"><i class=" icon-printer" ></i> Print</button><br><br>
</div>
</form>
</div>
</div>
</section>
</div>
  <div class="row ">
<div class="col-sm-12" id="printContent">
<?PHP echo $final_log_details[0]; ?>
</div></div>
   </div> </aside></div>
          </section>
      </section>
      <!--main content end-->
  </section>

   <?PHP  echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker']; ?>
<script>
$(document).ready(function() {
 $('#s_date').datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 1, startView: 0   });
});
</script>
  </body>
</html>
