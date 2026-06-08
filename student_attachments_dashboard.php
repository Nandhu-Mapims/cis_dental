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


$acd_year=$_POST['acad_year'];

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
<div class="row">
             <div class="col-lg-7"></div>
          <div class="col-lg-5">
            <div class="input-group input-group-md">
                
                
                    <?PHP 
                    if($acd_year=='2022-2023')$c2=' checked ';
                    else $c1=' checked ';
           
           
                    ////<select class="form-control" name="acad_year" aria-describedby="sizing-addon1">
                 /*       $year_list=array('2017','2018','2018');
                        $academic_year_array=$academic_year_array1;
                        for($i=substr($academic_year_array1['U.G']['regular'],0,4);$i>=$year_list[0];$i--){
                            $ac_year=$i.'-'.($i+1);
                            if($ac_year==$_POST['ug_regular']){
                             $academic_year_array['U.G']['regular']=$ac_year;
                             echo '<option value="'.$ac_year.'" selected>'.$ac_year.'</option>';
                            }
                            else
                            echo '<option value="'.$ac_year.'">'.$ac_year.'</option>';
                        }  */
                        ///</select>
                        
                  /*      echo '<label>Ac Yr: 2021-2021<input class="form-control" type="radio"  value="2021-2022" onclick="this.form.submit();" id="acad_year" "'.$c1.'"></label><label>Ac Yr: 2022-2023
                        <input class="form-control" type="radio"  value="2022-2023" onclick="this.form.submit();" id="acad_year" "'.$c2.'"></label>';
                        
                        <label><input name="acad_year" onclick="this.form.submit();" type="radio" id="acad_year1" <?PHP echo $c1 ?>  value="2021-2022" /> 2021-2022</label>
              <label><input name="acad_year" onclick="this.form.submit();" type="radio" id="acad_year2" <?PHP echo $c2 ?>  value="2022-2023" /> 2022-2023</label> */
                    ?>
                
              
                
              
            </div><!-- /input-group -->
              <br>
          </div>
         </div>
<?

$dashboard_list=array( 

"student_details" => "Student Details (Reg.)",
 
"student_add_details" => "Student Details (Add.)");

$academic_date=strtotime($academic_date);


$sql_check='SELECT * FROM  web_account_setup WHERE member_id="'.$a_username.'"  AND del=1';
$result_check=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_check);
$row_check=mysqli_fetch_array($result_check);
$a_username_id=$row_check['id'];

$widget_call_details=array();
$widget_url_string='';
$widget_content_string='';
$sql_select="SELECT * FROM dashboard_access WHERE del=1 AND status=1 AND user_id='$a_username_id' ORDER BY widget_order ASC";
$result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
while(($row_select=mysqli_fetch_array($result_select))!=false)
{
  $cat_name=$row_select['widget_name'];
if($dashboard_list[$cat_name]){
  $widget_content_string.='<div id="'.$cat_name.'" class="widget_container"><div class="col-sm-4 dashboard-container" style="opacity: 0.2;">
    <section class="panel">
    <div class="revenue-head">
        <span>

        </span>
        <h3>'.$dashboard_list[$cat_name].'</h3>
    </div>
    <div class="dashboard-panel no-padding text-center">
     </div>
    </section>
  </div></div>';

  if($cat_name=='student_details' || $cat_name=='student_scholarship' || $cat_name=='student_firstgraduate')
    $widget_call_details['student'][]=$cat_name;
  else if($cat_name=='ug_attendance' || $cat_name=='pg_attendance' || $cat_name=='internship_attendance' || $cat_name=='internship_attendance_batch' || $cat_name=='internship_leave_absent' || $cat_name=='internship_permission' || $w_name=='pg_attendance_dept' || $w_name=='pg_leave_absent' || $w_name=='pg_permission')
    $widget_call_details['student_att'][]=$cat_name;
  else if($cat_name=='staff_attendance' || $cat_name=='staff_attendance_incampus' || $cat_name=='staff_leave_absent')
    $widget_call_details['staff_att'][]=$cat_name;
  else if($cat_name=='student_hostel' || $cat_name=='gents_hostel_attendance' || $cat_name=='ladies_hostel_attendance')
    $widget_call_details['student_hostel'][]=$cat_name;
  else
    $widget_call_details[$cat_name][]=$cat_name;
}
}

// foreach($widget_call_details as $wcat => $warray)
// $widget_url_string.='
// $.ajax({
//   type: "GET",
//   url: "dashboard_more.php?w='.implode(',',$warray).'&d='.$academic_date.'&flag=1",
//   cache:true,
//   success:function(responseText)
//   {
//   var obj = JSON.parse(responseText);
//   var len=obj[0];
//   for(var i=0;i<len;i++)
//   {
//     var w_id=obj[1][i];
//     var w_content=obj[2][i];
//     if(w_id)
//     $("#"+w_id).hide().html(w_content).fadeIn("slow");
//   }
//   },

//     beforeSend: function(jqXHR) {
//         $.xhrPool.push(jqXHR);
//     },
//     complete: function(jqXHR) {
//         var index = $.xhrPool.indexOf(jqXHR);
//         if (index > -1) {
//             $.xhrPool.splice(index, 1);
//         }
//     }
// })';



// if($widget_content_string)
// {

// echo '<section class="panel" id="loading_message">

// <div class="panel-body">
//  Dashboard Loading start from <span id="dload">10</span> sec...
//  &nbsp; &nbsp; <a href="#" class="btn btn-primary" onclick="callSkip()"> Skip </a>



// </div>
// </section>';
// echo $widget_content_string;
// }












$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
  $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
  $row_c_academic=mysqli_fetch_array($result_c_academic);
  $academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
  $academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
  $academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year'];
  
  $current_date=date('Y-m-d');

// echo $current_date;

$final_course_list=array(); 
$final_course_details=array();;
$year_str=array('0'=>'','1'=>'I - ','2'=>'II - ','3'=>'III - ','4'=>'IV - ','5'=>'Int. - ','6'=>'VI - ','7'=>'VII - ','8'=>'VIII - ','9'=>'IX - ','10'=>'X - '); 
 

$total_certificates=array();
$total_student_year1=array();
$ug_c_count=$pg_c_count=0;

$sql_course=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(course_name) FROM basic_setup_course_tb WHERE del=1 ORDER BY c_order ASC");
while(($row_course=mysqli_fetch_array($sql_course))!=false)
{
    $ug_pg_c_count=0;
$ref_course_name=$row_course[0];
$acyear_search=array();
if($ref_course_name=='U.G'){
    $academic_year_ref=$academic_year_array[$ref_course_name]['regular']; 
    $academic_year_ref1=$academic_year_array[$ref_course_name]['additional'];  ; 
    
    $acyear_search=array('regular' => $academic_year_ref, 'additional' => $academic_year_ref1);
    
    $ug_pg_c_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT * FROM master_setup  WHERE ug=1 and del=1") );
    $ug_c_count=$ug_pg_c_count;
}
else{
    $academic_year_ref=$academic_year_array[$ref_course_name]['regular'];   
    $acyear_search=array('regular' => $academic_year_ref);
    $ug_pg_c_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT * FROM master_setup  WHERE pg=2 and del=1") );
    $pg_c_count=$ug_pg_c_count;
} 
 

$sql_degree=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM basic_setup_course_tb WHERE course_name="'.$ref_course_name.'"   AND del=1 ORDER BY course_name ASC');
if(mysqli_num_rows($sql_degree)>0)
{
 
 
 
//  if($ref_course_name=='U.G')
//  {
    
//  }
 
//  if($ref_course_name=='P.G')
//  {
    
//  }
 
$total_student_year=array();
while(($row_degree=mysqli_fetch_array($sql_degree))!=false)
{
$course_id=$row_degree['id']; 
$course_duration=$row_degree['course_duration'];
   
foreach($acyear_search as $abatch => $ayear){
for($cx=1;$cx<=$course_duration;$cx++)
{
 
$m_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$course_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND A.student_gender='Male' AND B.del=1  AND B.academic_year='$ayear'AND B.academic_batch='$abatch'  AND B.current_year='$cx' "));
$f_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$course_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND A.student_gender='Female' AND B.del=1 AND B.academic_year='$ayear'AND B.academic_batch='$abatch' AND B.current_year='$cx' "));

$receive_c_res=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id INNER JOIN student_attachment_tb AS C ON A.id=C.s_id WHERE A.del=1 AND A.course_id='$course_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date')  AND B.del=1 AND B.academic_year='$ayear'AND B.academic_batch='$abatch' AND B.current_year='$cx' AND C.del=1 AND C.attach_file!='' "));

$receive_c_count=$receive_c_res[0];

// echo  "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$course_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND A.student_gender='Male' AND B.del=1  AND B.academic_year='$ayear'AND B.academic_batch='$abatch'  AND B.current_year='$cx' ";
// echo "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$course_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND A.student_gender='Female' AND B.del=1 AND B.academic_year='$ayear'AND B.academic_batch='$abatch' AND B.current_year='$cx' ";

$f_count=$f_result_stu[0];
$m_count=$m_result_stu[0];

$total_student_year1[$ref_course_name][$cx]['ts']+=$m_count+$f_count;
$total_student_year1[$ref_course_name][$cx]['ms']+=$m_count;
$total_student_year1[$ref_course_name][$cx]['fs']+=$f_count;

$f_count=$ug_pg_c_count*$f_count;
$m_count=$ug_pg_c_count*$m_count;
    
$total_student_year[$abatch][$cx]['m']+=$m_count;
$total_student_year[$abatch][$cx]['f']+=$f_count;
$total_student_year[$abatch][$cx]['t']+=$m_count+$f_count;


$total_student_year1[$ref_course_name][$cx]['t']+=$m_count+$f_count;
$total_student_year1[$ref_course_name][$cx]['r']+=$receive_c_count;

$total_certificates['total']+=$m_count+$f_count;
$total_certificates[$ref_course_name]['total']+=$m_count+$f_count;    
$total_certificates['received']+=$receive_c_count;
$total_certificates[$ref_course_name]['received']+=$receive_c_count;
 
}   
}
}



$final_ctemp1=array();
$course_total=array();
foreach($total_student_year as $ctype => $cdetails){
  foreach($cdetails as $cx => $cstrength){
    $final_ctemp1[$ctype].='<tr class="td_bottom_border">
        <td height="20"><small>'.$year_str[$cx].' Year</small></td>
        <td  style="text-align:right; padding-right:15px;" bgcolor="#F4F4F4"><span class="cinfo"  onclick="callstudent(\''.$ref_course_name.'\',\''.$cx.'\',\''.$current_date.'\',\'t\',\''.$ctype.'\')">'.($cstrength['t']+0).'</span></td>
        <td  style="text-align:right; padding-right:15px;"><span class="cinfo"  onclick="callstudent(\''.$ref_course_name.'\',\''.$cx.'\',\''.$current_date.'\',\'m\',\''.$ctype.'\')">'.($cstrength['m']+0).'</span></td>
        <td  style="text-align:right; padding-right:15px;"><span class="cinfo"  onclick="callstudent(\''.$ref_course_name.'\',\''.$cx.'\',\''.$current_date.'\',\'f\',\''.$ctype.'\')">'.($cstrength['f']+0).'</span></td>
        </tr>';
      
        $course_total[$ctype]['m']+=$cstrength['m'];
        $course_total[$ctype]['f']+=$cstrength['f'];
        $course_total[$ctype]['t']+=$cstrength['t'];
      
        $total_student[$ctype]['m']+=$cstrength['m'];
        $total_student[$ctype]['f']+=$cstrength['f'];
        $total_student[$ctype]['t']+=$cstrength['t']; 
      
  }
}
    
foreach($total_student_year as $ctype => $cdetails){ 
    $final_course_details[$ctype].='<tr class="td_bottom_border" bgcolor="#F4F4F4">
    <td  ><p class="class_name" style="padding-left:10px;">'.$ref_course_name.'</p></td> 
    <td  style="text-align:right; padding-right:15px;" bgcolor="#F4F4F4"><p class="class_name cinfo"  onclick="callstudent(\''.$ref_course_name.'\',\'\',\''.$current_date.'\',\'t\',\''.$ctype.'\')"><strong>'.($course_total[$ctype]['t']+0).'</strong></p></td>
    <td  style="text-align:right; padding-right:15px;"><p class="class_name cinfo"  onclick="callstudent(\''.$ref_course_name.'\',\'\',\''.$current_date.'\',\'m\',\''.$ctype.'\')"><strong>'.($course_total[$ctype]['m']+0).'</strong></p></td>
    <td  style="text-align:right; padding-right:15px;"><p class="class_name cinfo"  onclick="callstudent(\''.$ref_course_name.'\',\'\',\''.$current_date.'\',\'f\',\''.$ctype.'\')"><strong>'.($course_total[$ctype]['f']+0).'</strong></p></td>
    </tr>'.$final_ctemp1[$ctype];
}
  
}
}
    
 
    

$final_reg_course_details='
<div class="col-sm-4 dashboard-container">
  <section class="panel">
      <div class="revenue-head">
          <span>
              <i class="icon-users"></i>
          </span>
          <h3>UG Year-wise</h3>
          <span class="rev-combo pull-right">
            '.($total_student['t']).'
          </span>
      </div>
<div class="dashboard-panel"><table width="283" cellpadding="0" cellspacing="0" class="table table-bordered">
<tr class="td_head_color">
      <th width="130"  ><p class="staff_period">Year</p></th>
  <th width="55"  align="center" ><p class="staff_period" title="Total">#T</p></th>
      <th width="55"  align="center"><p class="staff_period" title="Boys">#B</p></th>
  <th width="55"  align="center" ><p class="staff_period" title="Girls">#G</p></th>
      </tr>
      <tr class="td_bottom_border" bgcolor="#EEEEEE">
      <td  ><p class="class_name" style="padding-left:10px;" bgcolor="#F4F4F4">  <strong>Total</strong></p></td>
      <td  style="text-align:right; padding-right:15px;"><p class="class_name"><strong>'.$total_student['regular']['t'].'</strong></p></td>
      <td  style="text-align:right; padding-right:15px;"><p class="class_name"><strong>'.$total_student['regular']['m'].'</strong></p></td>
      <td  style="text-align:right; padding-right:15px;"><p class="class_name"><strong>'.$total_student['regular']['f'].'</strong></p></td>
      </tr>
        '.$final_course_details['regular'].' </table></div></section>
</div>';
    
    
$final_add_course_details='
<div class="col-sm-4 dashboard-container">
  <section class="panel">
      <div class="revenue-head">
          <span>
              <i class="icon-users"></i>
          </span>
          <h3>Student Details (Add.)</h3>
          <span class="rev-combo pull-right">
            '.($total_student['t']).'
          </span>
      </div>
<div class="dashboard-panel"><table width="283" cellpadding="0" cellspacing="0" class="table table-bordered">
<tr class="td_head_color">
      <th width="130" ><p class="staff_period">Year</p></th>
  <th width="55"  align="center" ><p class="staff_period" title="Total">#T</p></th>
      <th width="55"  align="center"><p class="staff_period" title="Boys">#B</p></th>
  <th width="55"  align="center" ><p class="staff_period" title="Girls">#G</p></th>
      </tr>
      <tr class="td_bottom_border" bgcolor="#EEEEEE">
      <td ><p class="class_name" style="padding-left:10px;" bgcolor="#F4F4F4">  <strong>Total</strong></p></td>
      <td  style="text-align:right; padding-right:15px;"><p class="class_name"><strong>'.$total_student['additional']['t'].'</strong></p></td>
      <td  style="text-align:right; padding-right:15px;"><p class="class_name"><strong>'.$total_student['additional']['m'].'</strong></p></td>
      <td  style="text-align:right; padding-right:15px;"><p class="class_name"><strong>'.$total_student['additional']['f'].'</strong></p></td>
      </tr>
        '.$final_course_details['additional'].' </table></div></section>
</div>';


 


// echo $final_reg_course_details;

// print_r($total_certificates);

// print_r($total_student_year1);

$final_ug_course_details='';
foreach($total_student_year1['U.G'] as $cx => $cdetails)
{
    $final_ug_course_details.='<tr class="td_bottom_border" bgcolor="#F4F4F4">
    <td  ><p class="class_name" style="padding-left:10px;">'.$year_str[$cx].' Year</p></td> 
    <td  style="text-align:right; padding-right:15px;" bgcolor="#F4F4F4"><p class="class_name cinfo"  ><strong>'.($total_student_year1['U.G'][$cx]['ts']+0).'</strong></p></td>
    <td  style="text-align:right; padding-right:15px;" bgcolor="#F4F4F4"><p class="class_name cinfo"  ><strong>'.($total_student_year1['U.G'][$cx]['t']+0).'</strong></p></td>
    <td  style="text-align:right; padding-right:15px;"><p class="class_name cinfo"  ><strong>'.($total_student_year1['U.G'][$cx]['r']+0).'</strong></p></td>
    <td  style="text-align:right; padding-right:15px;"><p class="class_name cinfo"  ><strong>'.($total_student_year1['U.G'][$cx]['t']-$total_student_year1['U.G'][$cx]['r']).'</strong></p></td>
    </tr>';
}

$final_pg_course_details='';
foreach($total_student_year1['P.G'] as $cx => $cdetails)
{
    $final_pg_course_details.='<tr class="td_bottom_border" bgcolor="#F4F4F4">
    <td  ><p class="class_name" style="padding-left:10px;">'.$year_str[$cx].' Year</p></td> 
    <td  style="text-align:right; padding-right:15px;" bgcolor="#F4F4F4"><p class="class_name cinfo"  ><strong>'.($total_student_year1['P.G'][$cx]['ts']+0).'</strong></p></td>
    <td  style="text-align:right; padding-right:15px;" bgcolor="#F4F4F4"><p class="class_name cinfo"  ><strong>'.($total_student_year1['P.G'][$cx]['t']+0).'</strong></p></td>
    
    <td  style="text-align:right; padding-right:15px;"><p class="class_name cinfo"  ><strong>'.($total_student_year1['P.G'][$cx]['r']+0).'</strong></p></td>
    <td  style="text-align:right; padding-right:15px;"><p class="class_name cinfo"  ><strong>'.($total_student_year1['P.G'][$cx]['t']-$total_student_year1['P.G'][$cx]['r']).'</strong></p></td>
    </tr>';
}

?>




<div  class="widget_container"><div class="col-sm-4 dashboard-container" >
    <section class="panel">
    <div class="revenue-head">
        <span>

        </span>
        <h3>Overall Student Attachments</h3>
    </div>
    <div class="col-sm-12  text-center" style="display:flex">
        <div class="col-sm-4" style="margin:10px">
            <h4>Total</h4>
            <h5><?php echo $total_certificates['total'];?></h5>
        </div>
        <div class="col-sm-4 " style="margin:10px;border-left: solid 1px #ff3100;">
            <h4>Received</h4>
            <h5><?php echo $total_certificates['received'];?></h5>
        </div>
        <div class="col-sm-4 " style="margin:10px;border-left: solid 1px #ff3100;">
            <h4>Pending</h4>
            <h5><?php echo $total_certificates['total']-$total_certificates['received'];?></h5>
        </div>
     </div>
    </section>
  </div>
  
  
 <div  class="widget_container"><div class="col-sm-4 dashboard-container" >
    <section class="panel">
    <div class="revenue-head">
        <span>

        </span>
        <h3>UG Student Attachments</h3>
    </div>
    <div class="col-sm-12  text-center" style="display:flex">
        <div class="col-sm-4" style="margin:10px">
            <h4>Total</h4>
            <h5><?php echo $total_certificates['U.G']['total'];?></h5>
        </div>
        <div class="col-sm-4" style="margin:10px;border-left: solid 1px #ff3100;">
            <h4>Received</h4>
            <h5><?php echo $total_certificates['U.G']['received'];?></h5>
        </div>
        <div class="col-sm-4" style="margin:10px;border-left: solid 1px #ff3100;">
            <h4>Pending</h4>
            <h5><?php echo $total_certificates['U.G']['total']-$total_certificates['U.G']['received'];?></h5>
        </div>
     </div>
    </section>
  </div> 
  
  <div  class="widget_container"><div class="col-sm-4 dashboard-container" >
    <section class="panel">
    <div class="revenue-head">
        <span>

        </span>
        <h3>PG Student Attachments</h3>
    </div>
    <div class="col-sm-12  text-center" style="display:flex">
        <div class="col-sm-4" style="margin:10px">
            <h4>Total</h4>
            <h5><?php echo $total_certificates['P.G']['total'];?></h5>
        </div>
        <div class="col-sm-4" style="margin:10px;border-left: solid 1px #ff3100;">
            <h4>Received</h4>
            <h5><?php echo $total_certificates['P.G']['received'];?></h5>
        </div>
        <div class="col-sm-4" style="margin:10px;border-left: solid 1px #ff3100;">
            <h4>Pending</h4>
             <h5><?php echo $total_certificates['P.G']['total']-$total_certificates['P.G']['received'];?></h5>
        </div>
     </div>
    </section>
  </div> 
  
  
    <div class="col-sm-4 dashboard-container">
      <section class="panel">
          <div class="revenue-head">
              <span>
                  <i class="icon-users"></i>
              </span>
              <h3>UG Year-wise</h3>
             
          </div>
            <div class="dashboard-panel">
                 <h4>No.of Attachments : <?php echo $ug_c_count;?></h4>
                <table width="283" cellpadding="0" cellspacing="0" class="table table-bordered">
                    <tr class="td_head_color">
                          <th width="130" ><p class="staff_period">Year</p></th>
                          <th width="100"  align="center" ><p class="staff_period" title="Total"> # Student</p></th>
                      <th width="55"  align="center" ><p class="staff_period" title="Total">Total</p></th>
                          <th width="55"  align="center"><p class="staff_period" title="Boys">Received</p></th>
                      <th width="55"  align="center" ><p class="staff_period" title="Girls">Pending</p></th>
                    </tr>
              
              <?php echo $final_ug_course_details;?>
              
                </table>
            </div>
       </section>
    </div>
    
    
    <div class="col-sm-4 dashboard-container">
      <section class="panel">
          <div class="revenue-head">
              <span>
                  <i class="icon-users"></i>
              </span>
              <h3>PG Year-wise</h3>
              
          </div>
            <div class="dashboard-panel">
                <h4>No.of Attachments : <?php echo $pg_c_count;?></h4>
                <table width="283" cellpadding="0" cellspacing="0" class="table table-bordered">
                    <tr class="td_head_color">
                          <th width="130" ><p class="staff_period">Year</p></th>
                          <th width="100"  align="center" ><p class="staff_period" title="Total"> # Student</p></th>
                      <th width="55"  align="center" ><p class="staff_period" title="Total">Total</p></th>
                          <th width="55"  align="center"><p class="staff_period" title="Boys">Received</p></th>
                      <th width="55"  align="center" ><p class="staff_period" title="Girls">Pending</p></th>
                    </tr>
              
               <?php echo $final_pg_course_details;?>
              
                </table>
            </div>
       </section>
    </div>











                  </div> </aside></div>
          </section>
      </section>
      <!--main content end-->
  </section>
<input type="hidden" id="setSkip" value="0" />
  <?PHP   echo $basic_js_details_array['basic'] . $basic_js_details_array['color_picker'] . $basic_js_details_array['date_picker']; ?>
 <script>
 $(document).ready(function(){

$.xhrPool = [];
$( "#signupForm .navbar a" ).on( "click", function() {
$.xhrPool.abortAll = function() {
    $(this).each(function(idx, jqXHR) {
        jqXHR.abort();
    });
    $.xhrPool = [];
return false;
}
});


 $( "#attendance_date" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0, endDate:"<?PHP echo date('d-m-Y'); ?>"   });
 callBRGenrate(1);
});
function callreport()
{
     if($("#setSkip").val()==0)
     {
        <?PHP echo $widget_url_string ?>
     }
}
function callBRGenrate(id)
{
     $("#dload").html(id);
     id--;
     if($("#setSkip").val()==0)
     {
     if(id==0)
     {
     $("#loading_message").css('display','none');
     $(".widget_container").css('display','block');
     callreport()
     }
     else {
          $("#loading_message").css('display','block');
          $(".widget_container").css('display','none');
          setTimeout("callBRGenrate("+id+")", 999);
     }
     }

}

function callSkip()
{
     $("#setSkip").val(1);
     $("#loading_message").css('display','none');
     $(".widget_container").css('display','none');
}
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
function callstudent1(course,ayear,cdate,rtype)
{
	var url="dashboard_report.php?course="+course+"&ayear="+ayear+"&cdate="+cdate+"&rtype="+rtype+"&flag=3";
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

function  call_stuattendance( c_id, a_year, cx, c_date, period,abatch)
{
	var url = "dashboard_report.php?c_id="+c_id+"&a_year="+a_year+"&cx="+cx+"&c_date="+c_date+"&period="+period+"&abatch="+abatch+"&flag=7";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}

function  call_internatt(dept, c_date, c_type)
{
  var url = "dashboard_report.php?c_date="+c_date+"&c_type="+encodeURIComponent(c_type)+"&dept="+dept+"&flag=8";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}

function callstudentH(course,ayear,cdate,rtype,rcat)
{
	var url="dashboard_report.php?course="+course+"&ayear="+ayear+"&cdate="+cdate+"&rtype="+rtype+"&rcat="+rcat+"&flag=9";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}
function callstudentHA(course,ayear,cdate,rcat,rtype)
{
    
    
	var url="dashboard_report.php?course="+course+"&ayear="+ayear+"&cdate="+cdate+"&rtype="+rtype+"&rcat="+rcat+"&flag=16";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}
function callhostelatt(course,cdate,cat,gen)
{
  var url="dashboard_report.php?cat="+cat+"&gen="+gen+"&cdate="+cdate+"&flag=10";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}


function callhostelatt_overall(course,cdate,cat,gen)
{
  var url="dashboard_report.php?cat="+cat+"&gen="+gen+"&cdate="+cdate+"&flag=15";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}
function callinternpermission(cat,cdate,atype)
{
  var url="dashboard_report.php?cat="+cat+"&cdate="+cdate+"&atype="+encodeURIComponent(atype)+"&flag=11";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();
}
function callscourse(cat,cdate,atype)
{
  var url="dashboard_report.php?cat="+cat+"&cdate="+cdate+"&atype="+encodeURIComponent(atype)+"&flag=12";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();  
}
function callfeedbackfill(fid,cdate,atype,cstr)
{
  var url="dashboard_report.php?fid="+fid+"&cdate="+encodeURIComponent(cdate)+"&atype="+atype+"&cstr="+encodeURIComponent(cstr)+"&flag=13";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus();   
}
function call_pgatt(dept, c_date, c_type)
{
  var url="dashboard_report.php?c_date="+c_date+"&c_type="+encodeURIComponent(c_type)+"&dept="+dept+"&flag=14";
  var pwin=window.open(url,'Report','scrollbars=1');
  pwin.focus(); 
}
function callStaffCurrent()
{
  var attendance_date=document.getElementById('attendance_date').value;
  var attendance_time=document.getElementById('attendance_time').value;
  if(attendance_time && attendance_date)
  {
  $.ajax({
    type: "GET",
    url: "dashboard_more.php?w=staff_current&d="+encodeURIComponent(attendance_date)+"&t="+encodeURIComponent(attendance_time)+"&c=1&flag=1",
    cache:true,
    success:function(responseText)
    {
    var obj = JSON.parse(responseText);
    var len=obj[0];
    for(var i=0;i<len;i++)
    {
      var w_id=obj[1][i];
      var w_content=obj[2][i];
      if(w_id)
      $("#"+w_id).hide().html(w_content).fadeIn("slow");
    }
    },

      beforeSend: function(jqXHR) {
          $.xhrPool.push(jqXHR);
      },
      complete: function(jqXHR) {
          var index = $.xhrPool.indexOf(jqXHR);
          if (index > -1) {
              $.xhrPool.splice(index, 1);
          }
      }
  });
  }

}

</script>
  </body>
</html>
