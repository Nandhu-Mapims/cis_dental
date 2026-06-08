<?PHP 
session_start();
if(!$_SESSION['stclgusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);

$sql_search="SELECT id FROM staff_profile_tb WHERE del=1 AND staff_id='$a_username' ";
$result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_search);
$rows=mysqli_fetch_array($result_search);
$g_s_id = $rows[0];






?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
		<?PHP   echo $basic_style_details_array['basic']; ?>
    <style>
    .shide{ display:none; }
    </style>
  </head>

  <body>

  <section id="container" >

      <!--header start-->
      <?PHP   require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP   require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
		  <?PHP   echo $breadcrumb_details ?>
              <div class="row">
				<?PHP 
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
			  else
			  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
			   ?>
			   <!-- Popup message-->




<?

$sql_month="SELECT  A.payroll_month,  B.total_amount FROM staff_payroll_log AS A INNER JOIN staff_payroll_tb AS B ON A.payroll_month=B.payroll_month WHERE A.del=1 AND A.payroll_type='Salary' AND A.payroll_complete=1 AND B.del=1 AND B.total_amount>0 AND B.staff_id='$g_s_id'  ORDER BY A.payroll_month DESC ";
$result_month=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_month);
while(($row_month=mysqli_fetch_array($result_month))!=false)
{
$month_start_date=$row_month['payroll_month'];
$pmonth_start_date=date('F Y',strtotime($month_start_date));
$payroll_month_ref=date('Y-m-d',strtotime($month_start_date));

echo '<div class="col-sm-2">
   <section class="panel">
   <header class="panel-heading text-center">
   '.$pmonth_start_date.'
   </header>
   <div class="panel-body text-center">
    <a href="payslip_view.php?month='.strtotime($month_start_date).'" target="_blank">Download</a>
   </div>
   </section>
   </div>
 ';
}

?>





                      </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>



   <?PHP   echo $basic_js_details_array['basic'];?>

  </body>
</html>
