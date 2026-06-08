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

$academic_date=$_POST['attendance_date'];
if($academic_date=='')
$academic_date=date('d-m-Y');
else
$academic_date=date('d-m-Y',strtotime($academic_date));
$current_date=date('Y-m-d',strtotime($academic_date));





function patientAttendance($current_date)
{
  //  echo $current_date;
  $total_staff_count=0;
  $total_in_count=0;
  $total_out_count=0;
  $last_atime=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT log_timestamp FROM log_tb WHERE log_page='cron patient' AND log_operation='Sync' ORDER BY log_timestamp DESC LIMIT 0,1"));

    mysqli_query($GLOBALS["__CIS_MYSQLI"], "SET SQL_BIG_SELECTS=1");
  $sql_nop=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(A.registration_ID)  FROM patient_registration AS A INNER JOIN patient_master AS B ON A.Patient_ID=B.Patient_ID WHERE   DATE(A.Date_Time)='$current_date' AND A.pat_type='N' AND B.user_name!='99' "))+0;
  $sql_oop=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(A.registration_ID)  FROM patient_registration AS A INNER JOIN patient_master AS B ON A.Patient_ID=B.Patient_ID WHERE   DATE(A.Date_Time)='$current_date' AND A.pat_type='O' AND B.user_name!='99' "))+0;

//echo "SELECT DISTINCT(A.registration_ID)  FROM patient_registration AS A INNER JOIN patient_master AS B ON A.Patient_ID=B.Patient_ID WHERE   DATE(A.Date_Time)='$current_date' AND A.pat_type='N' AND B.user_name!='99'";
$attendance_details1='<div class="col-sm-4 dashboard-container">
      <section class="panel">
      <div class="revenue-head">
          <span>
              <i class="icon-user"></i>
          </span>
          <h3>Patient </h3>
      </div>
      <div class="dashboard-panel no-padding">
      <div class="weather-bg">
          <div class="panel-body">
              <div class="row">
                  <div class="col-xs-6">
                     New
                     <div class="degree cinfo" onclick="callPatient(\''.$current_date.'\',\'N\', \'\')">
                         '.($sql_nop+0).'
                     </div>
                  </div>
                  <div class="col-xs-6 border-left">
                    Old
                     <div class="degree cinfo" onclick="callPatient(\''.$current_date.'\', \'O\', \'\')">
                         '.($sql_oop+0).'
                     </div>
                  </div>
              </div>
          </div>
      </div>
      <footer class="weather-category">
          <ul>
              <li onclick="callPatient(\''.$current_date.'\', \'\', \'\')"> Total '.($sql_nop+$sql_oop+0).'
                  <small style="font-size:11px; color:#333; line-height:30px;"> <br> Last sync: '.date('d-m-Y h:i a',strtotime($last_atime[0])).'</small>
              </li>
          </ul>
      </footer>
       </div>
      </section>
   </div>';

   $attendance_details2='
 <div class="col-sm-4 dashboard-container">
   <section class="panel">
        <div class="revenue-head">
            <span>
               <i class="icon-users"></i>
            </span>
            <h3>Gender  </h3>
        </div>
 <div class="dashboard-panel"><table width="283" cellpadding="0" cellspacing="0" class="table table-bordered staff_attendance">
 <tr class="td_head_color">
   <th width="55%" >Cat.</th>
   <th width="15%" class="att_work_header">Total</th>
   <th width="15%" class="text-center att_in_header" height="30" >New</th>
   <th width="15%" class="text-center att_out_header">Old</th>
   </tr>';
$gender_array=array("M" => "Male", "F" => "Female") ;
$total_att_array=array();
foreach($gender_array as $gstr => $glabel)
{
     $sql_nop=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(A.registration_ID)  FROM patient_registration AS A INNER JOIN patient_master AS B ON A.Patient_ID=B.Patient_ID WHERE   DATE(A.Date_Time)='$current_date' AND A.pat_type='N' AND B.user_name!='99'  AND B.Patient_Sex='$gstr'"))+0;
     $sql_oop=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(A.registration_ID)  FROM patient_registration AS A INNER JOIN patient_master AS B ON A.Patient_ID=B.Patient_ID WHERE   DATE(A.Date_Time)='$current_date' AND A.pat_type='O' AND B.user_name!='99' AND B.Patient_Sex='$gstr'"))+0;
     $total_att_array['new']+=$sql_nop;
     $total_att_array['old']+=$sql_oop;

 $attendance_details2.='<tr class="td_bottom_border">
 <td nowrap><p class="class_name" > '.$glabel.' </p></td>
 <td class="att_work_body"><p class="class_name cinfo"
 onclick="callPatient(\''.$current_date.'\',\'\', \''.$gstr.'\')"><strong>'.($sql_nop+$sql_oop).'</strong></p></td>
 <td class="att_in_body"><p class="class_name cinfo"
 onclick="callPatient(\''.$current_date.'\',\'N\', \''.$gstr.'\')"><strong>'.($sql_nop).'</strong></p></td>
 <td class="att_out_body trans"><p class="class_name cinfo" onclick="callPatient(\''.$current_date.'\',\'O\', \''.$gstr.'\')">'.($sql_oop).'</p></td>
 </tr>';


}
$attendance_details2.='<tr class="td_bottom_border" bgcolor="#F4F4F4">
<td nowrap><p class="class_name" > Total </p></td>
<td class="att_work_header"><p class="class_name cinfo"
onclick="callPatient(\''.$current_date.'\',\'\', \'\')" ><strong>'.($total_att_array['new']+$total_att_array['old']+0).'</strong></p></td>
<td class="att_in_header ar"><p class="class_name cinfo"
onclick="callPatient(\''.$current_date.'\',\'N\', \'\')" ><strong>'.($total_att_array['new']+0).'</strong></p></td>
<td class="att_out_header ar"><p class="class_name cinfo"
onclick="callPatient(\''.$current_date.'\',\'O\', \'\')" ><strong>'.($total_att_array['old']+0).'</strong></p></td>
</tr>
</table></div></section> </div>';


$sql_area=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(B.Patient_Area)  FROM patient_registration AS A INNER JOIN patient_master AS B ON A.Patient_ID=B.Patient_ID WHERE   DATE(A.Date_Time)='$current_date'  AND B.user_name!='99'  ORDER BY B.Patient_Area ASC");
$attendance_details3='';
if(mysqli_num_rows($sql_area)>0){
$attendance_details3='
<div class="col-sm-4 dashboard-container">
<section class="panel">
     <div class="revenue-head">
         <span>
            <i class="icon-bar-chart"></i>
         </span>
         <h3>Area  </h3>
     </div>
<div class="dashboard-panel"><table width="283" cellpadding="0" cellspacing="0" class="table table-bordered staff_attendance">
<tr class="td_head_color">
 <th width="55%" >Area</th>
 <th width="15%" class="att_work_header">Total</th>
 <th width="15%" class="text-center att_in_header" height="30" >New</th>
 <th width="15%" class="text-center att_out_header">Old</th>
</tr>';
$total_att_array=array();
while(($row_area=mysqli_fetch_Array($sql_area))!=false)
{
  $p_area=$row_area[0];

  $sql_nop=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(A.registration_ID)  FROM patient_registration AS A INNER JOIN patient_master AS B ON A.Patient_ID=B.Patient_ID WHERE   DATE(A.Date_Time)='$current_date' AND A.pat_type='N' AND B.user_name!='99'  AND B.Patient_Area='$p_area'"))+0;
  $sql_oop=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(A.registration_ID)  FROM patient_registration AS A INNER JOIN patient_master AS B ON A.Patient_ID=B.Patient_ID WHERE   DATE(A.Date_Time)='$current_date' AND A.pat_type='O'  AND B.user_name!='99' AND B.Patient_Area='$p_area'"))+0;
  $total_att_array['new']+=$sql_nop;
  $total_att_array['old']+=$sql_oop;

$attendance_details3.='<tr class="td_bottom_border">
<td ><p class="class_name" > '.ucwords(strtolower($p_area)).' </p></td>
<td class="att_work_body"><p class="class_name cinfo"
onclick="callArea(\''.$current_date.'\',\'\', \''.addslashes($p_area).'\')"><strong>'.($sql_nop+$sql_oop).'</strong></p></td>
<td class="att_in_body"><p class="class_name cinfo"
onclick="callArea(\''.$current_date.'\',\'N\', \''.addslashes($p_area).'\')"><strong>'.($sql_nop).'</strong></p></td>
<td class="att_out_body trans"><p class="class_name cinfo" onclick="callArea(\''.$current_date.'\',\'O\', \''.addslashes($p_area).'\')">'.($sql_oop).'</p></td>
</tr>';


}
$attendance_details3.='<tr class="td_bottom_border" bgcolor="#F4F4F4">
<td nowrap><p class="class_name" > Total </p></td>
<td class="att_work_header"><p class="class_name cinfo"
onclick="callArea(\''.$current_date.'\',\'\', \'\')" ><strong>'.($total_att_array['new']+$total_att_array['old']+0).'</strong></p></td>
<td class="att_in_header ar"><p class="class_name cinfo"
onclick="callArea(\''.$current_date.'\',\'N\', \'\')" ><strong>'.($total_att_array['new']+0).'</strong></p></td>
<td class="att_out_header ar"><p class="class_name cinfo"
onclick="callArea(\''.$current_date.'\',\'O\', \'\')" ><strong>'.($total_att_array['old']+0).'</strong></p></td>
</tr>
</table></div></section> </div>';
}

$fresult=array($attendance_details1,$attendance_details2,$attendance_details3);
return $fresult;
}




?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker']; ?>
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
   .pie-foot.lib{width:100%; white-space:nowrap; overflow:hidden; text-overflow: ellipsis; }
    .cinfo{cursor:pointer;}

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


<?
$staff_lib=patientAttendance($current_date);

?>

<div class="col-sm-12">



<?PHP echo $staff_lib[0].$staff_lib[1].$staff_lib[2]; ?>


</div>




 </aside></div>
          </section>
      </section>
      <!--main content end-->
  </section>

   <?PHP  echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker']; ?>
<script>
$(document).ready(function() {
 $( "#attendance_date" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0, endDate:"<?PHP echo date('d-m-Y'); ?>"   });
});



function callPatient(cdate, cat, ctype)
{
     var url="dashboard_patient_report.php?cat="+encodeURIComponent(cat)
     +"&cdate="+encodeURIComponent(cdate)
     +"&ctype="+encodeURIComponent(ctype)
     +"&flag=1";
     var pwin=window.open(url,'Report','scrollbars=1');
     pwin.focus();
}

function callArea(cdate, cat, ctype)
{
     var url="dashboard_patient_report.php?cat="+encodeURIComponent(cat)
     +"&cdate="+encodeURIComponent(cdate)
     +"&carea="+encodeURIComponent(ctype)
     +"&flag=1";
     var pwin=window.open(url,'Report','scrollbars=1');
     pwin.focus();
}

</script>
  </body>
</html>
