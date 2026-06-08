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


$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_ref['U.G']=$row_c_academic['ug_academic_year'];
$academic_year_ref['P.G']=$row_c_academic['pg_academic_year'];


$academic_date=$_POST['attendance_date'];
if($academic_date=='')
$academic_date=date('d-m-Y');
else
$academic_date=date('d-m-Y',strtotime($academic_date));

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'] ?>
  <style>
  .table td, .table th{ padding:5px 10px 0px 5px !important; border-color:rgba(120, 47, 47, 0.1) !important;}
 .table td p{ margin: 6px 0px 3px !important; }
.att_in_header{ background: #DA0000; color:#FFF; text-align:center;}
.att_in_body{ background: #F80000; color:#FFF; text-align:right; }
.att_out_header{ background: #FCB322; color:#000; text-align:center;}
.att_out_body{ background: #F8D347; color:#000; text-align:right; }
.att_work_header{ background: #EF410A; text-align:right; }
.att_work_body{ background: #EF5829; text-align:right; }
.att_in_header.ar, .att_out_header.ar{ text-align:right;}
.att_in_body.trans{background:rgba(255, 24, 24, 0.9);}
.att_out_body.trans{background: rgba(248,211,71,0.7); }
  </style>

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
      <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >
		   <?PHP   echo $breadcrumb_details ?>
     </form>
     <div class="row">
<?PHP echo   $pageloader ?>
	 <aside class="profile-info container col-lg-12 page_container">

                  <div class="col-lg-12">

<?

include('dashboard_more_pdo.php');
$academic_date=date('Y-m-d',strtotime($academic_date));
$student_info=student_details($academic_date,$academic_year_ref);

$sql_check='SELECT * FROM  web_account_setup WHERE member_id="'.$a_username.'"  AND del=1';
$result_check=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_check);
$row_check=mysqli_fetch_array($result_check);
$a_username_id=$row_check['id'];

$sql_select="SELECT * FROM basic_setup_dashboard_tb WHERE del=1 and user_id='$a_username_id'";
$result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
$row_select=mysqli_fetch_array($result_select);
$authentication_temp=$row_select['option_details'];
$row_id=$row_select['id'];
$authentication_list=explode(',',$authentication_temp);

$final_order_details=array();
$pre_filled_details=array();
$staff_attendance_details=array();
foreach($authentication_list as $auth_category)
{
  $category_details=explode('-',$auth_category);
	$cat_name=$category_details[0];
	$cat_enable=$category_details[1]+0;
	$cat_order=$category_details[2]+0;

	//echo $cat_name.'->'.$cat_enable.'->'.$cat_order.'<br>';

if($cat_name=='overall_attendance' || $cat_name=='class_attendance')
{
	if($cat_name=='overall_attendance' && $cat_enable==1)
	{
		if($pre_filled_details['overall_attendance'])
			$final_order_details[$cat_order].=$pre_filled_details['overall_attendance'];
		else {
			$res=attendance_details($academic_date,$academic_year_ref);
			$final_order_details[$cat_order].=$res[0];
			$pre_filled_details['class_attendance']=$res[1];
		}
	}
	else if($cat_name=='class_attendance' && $cat_enable==1)
	{
		if($pre_filled_details['class_attendance'])
			$final_order_details[$cat_order].=$pre_filled_details['class_attendance'];
		else {
			$res=attendance_details($academic_date,$academic_year_ref);
			$final_order_details[$cat_order].=$res[1];
			$pre_filled_details['overall_attendance']=$res[0];
		}
	}
}
else if($cat_name=='student_details' && $cat_enable==1)
	$final_order_details[$cat_order].=$student_info[0];
else if($cat_name=='staff_details' && $cat_enable==1)
	$final_order_details[$cat_order].=staff_details($academic_date);
else if($cat_name=='staff_attendance' && $cat_enable==1)
{
  if($staff_attendance_details[0]=='')
  $staff_attendance_details=staff_attendance($academic_date);
  $final_order_details[$cat_order].=$staff_attendance_details[0];
}
else if($cat_name=='staff_category_attendance' && $cat_enable==1)
{
if($staff_attendance_details[1]=='')
$staff_attendance_details=staff_attendance($academic_date);
$final_order_details[$cat_order].=$staff_attendance_details[1];
}
else if($cat_name=='staff_leave_request' && $cat_enable==1)
{
if($staff_attendance_details[2]=='')
$staff_attendance_details=staff_attendance($academic_date);
$final_order_details[$cat_order].=$staff_attendance_details[2];
}
else if($cat_name=='staff_permission_request' && $cat_enable==1)
	$final_order_details[$cat_order].=staff_permission($academic_date);
else if($cat_name=='student_hostel' && $cat_enable==1)
	$final_order_details[$cat_order].=student_academic($academic_date,$academic_year_ref,$student_info[1],'hostel');
//else if($cat_name=='student_transport' && $cat_enable==1)
//	$final_order_details[$cat_order].= student_academic($academic_date,$academic_year_ref,$student_info[1],'transport');
else if($cat_name=='student_scholarship' && $cat_enable==1)
	$final_order_details[$cat_order].=student_academic($academic_date,$academic_year_ref,$student_info[1],'scholarship');
else if($cat_name=='student_firstgraduate' && $cat_enable==1)
	$final_order_details[$cat_order].=student_academic($academic_date,$academic_year_ref,$student_info[1],'firstgraduate');


}
if(sizeof($final_order_details)>0){
ksort($final_order_details);
echo implode(' ',$final_order_details);
}


?>

			  <div class="row">
			  <div class="col-lg-12">



                  </div>
			  </div>


                  </div> </aside></div>
          </section>
      </section>
      <!--main content end-->
  </section>

  <?PHP   echo $basic_js_details_array['basic'] . $basic_js_details_array['color_picker'] . $basic_js_details_array['date_picker']; ?>
 <script>
 $( "#attendance_date" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0, endDate:"<?PHP echo date('d-m-Y'); ?>"   });

function callattendance(course,ayear,cdate,rtype)
{
	var url="dashboard_report.php?course="+course+"&ayear="+ayear+"&cdate="+cdate+"&rtype="+rtype+"&flag=1";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}
function callstudent(course,ayear,cdate,rtype,rcat)
{
	var url="dashboard_report.php?course="+course+"&ayear="+ayear+"&cdate="+cdate+"&rtype="+rtype+"&rcat="+rcat+"&flag=2";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}
function callstudent1(course,ayear,cdate,rtype,ropt,tcat)
{
	var url="dashboard_report.php?course="+course+"&ayear="+ayear+"&cdate="+cdate+"&rtype="+rtype+"&ropt="+ropt+"&tcat="+tcat+"&flag=3";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}
function callstaff(cat,cdate)
{
	var url="dashboard_report.php?cat="+cat+"&cdate="+cdate+"&flag=4";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}
function callstaffatt(cat,cdate,atype)
{
	var url="dashboard_report.php?cat="+cat+"&cdate="+cdate+"&atype="+atype+"&flag=5";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}
function callstaffpermission(cat,cdate,atype)
{
	var url="dashboard_report.php?cat="+cat+"&cdate="+cdate+"&atype="+encodeURIComponent(atype)+"&flag=6";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}

function  call_stuattendance( c_id, a_year, cx, c_date, period)
{
	var url = "dashboard_report.php?c_id="+c_id+"&a_year="+a_year+"&cx="+cx+"&c_date="+c_date+"&period="+period+"&flag=7";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}

function  call_internatt(dept, c_date, c_type)
{
  var url = "dashboard_report.php?c_date="+c_date+"&c_type="+c_type+"&dept="+dept+"&flag=8";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}



</script>
  </body>
</html>
