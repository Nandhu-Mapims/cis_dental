<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
ini_set('max_execution_time', 5 );
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

$cRefresh=$_POST['cRefresh'];
$academic_date=$_POST['attendance_date'];
if($academic_date=='')
$academic_date=date('d-m-Y');
else
$academic_date=date('d-m-Y',strtotime($academic_date)); 
$el_list=array();
$el_list['title'][0]='Classes/Materials';
$el_list['title'][1]='Assignments';
$el_list['title'][2]='Tests';
$cur_date=date('Y-m-d',strtotime($academic_date));
$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
$academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
$academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year'];


$course_name_list=array();
$student_strength=array();
$sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1 AND course_name="U.G" ORDER BY c_order ASC';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
while(($row_section=mysqli_fetch_array($result_section))!=false)
{
    $c_id=$row_section['id'];
    $course_name=$row_section['course_name'];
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
    if($course_name=='U.G')
    $course_duration--; 
    if(trim($department_name)!='' && trim($department_name)!='-')
    $department_name=' - '.$department_name;
    else
    $department_name=''; 
    if($full_part_time=='Full Time')
    $full_part_time='FT';
    else
    $full_part_time='PT'; 
    $ac_year=$academic_year_array[$course_name]['regular'];
    for($i=1;$i<=$course_duration;$i++)
    {
        $cyear=$i;
        $cyear_label=convertNYear($cyear, $course_name);
        $cstr=strtolower($c_id.'___'.$ac_year.'___'.$cyear.'___regular');  
        $course_name_list[$cstr]=$cyear_label.' - '.$degree_name.$department_name;  
        
        $m_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$c_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cur_date')  AND B.del=1  AND B.academic_year='$ac_year'AND B.academic_batch='regular'  AND B.current_year='$cyear' "));
       $student_strength[$cstr]=$m_result_stu[0];
        
    }  
    if($course_name=='U.G'){ 
        $ac_year=$academic_year_array[$course_name]['additional'];
        for($i=1;$i<=$course_duration;$i++)
        {
            $cyear=$i;
            $cyear_label=convertNYear($cyear, $course_name);
            $cstr=strtolower($c_id.'___'.$ac_year.'___'.$cyear.'___additional');
            $course_name_list[$cstr]=$cyear_label.' - '.$degree_name.$department_name.'(Additional)'; 
            
        $m_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$c_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cur_date')  AND B.del=1  AND B.academic_year='$ac_year'AND B.academic_batch='additional'  AND B.current_year='$cyear' "));
       $student_strength[$cstr]=$m_result_stu[0];
        } 
    } 

}
         

  
        
        

$dat_list=array('c' => $cur_date, 'p' => date('Y-m-d',strtotime($cur_date.' -1 day')));
$elearn_data=array();
$lsync=0;
foreach($dat_list as $cur_id => $cur_dt){
    $sql_sub="(SELECT * FROM activity_task_tb WHERE del=1   AND  exam_date='".$cur_dt."')  "; 
    $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
    $final_class_count=array();
    while(($row_test=mysqli_fetch_array($result_sub))!=false)
    {
        
         
        $class=strtolower($row_test['course_id'].'___'.$row_test['academic_year'].'___'.$row_test['current_year'].'___'.$row_test['course_type']);
        $subid=$row_test['subject_id'];
        $edit_row_id=$row_test['id'];
        $final_class_count[$class]['elearn']++;
        $final_class_count[$class]['subject'][$subid]++;
        if(trim(strip_tags($row_test['class_info']))!="" || trim($row_test['handle_link'])!="" || trim($row_test['material_link1'])!="" || trim($row_test['material_link2'])!="" )
        $final_class_count[$class]['class']++;
        if(trim(strip_tags($row_test['assignment_info']))!="" || trim($row_test['assignment_link'])!="")
        $final_class_count[$class]['assessment']++;
        if($row_test['total_question']>0){
            $final_class_count[$class]['test']++;
            $att_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM activity_answer_tb WHERE del=1 AND exam_id='$edit_row_id'"));
            $final_class_count[$class]['tattcount']+=$att_count;
            $final_class_count[$class]['tattended'][$edit_row_id]=$att_count;
        } 
        if(strtotime($row_test['created_dt'])>$lsync)$lsync=strtotime($row_test['created_dt']);
        if(strtotime($row_test['updated_dt'])>$lsync)$lsync=strtotime($row_test['updated_dt']);
    } 
    $elearn_data[$cur_id]=$final_class_count;
} 
$class_name_str='
<table class="table table-bordered">
<tr bgcolor="#CCC"> 
    <td width="30%" height="20"><strong>Course</strong></td>
    <td width="10%" align="center"><strong>#Stu</strong></td>
    <td width="10%" align="center"><strong>#Sub(s)</strong></td>
    <td width="10%" align="center"><strong>#Sch(s)</strong></td>
    <td width="10%" align="center"><strong>C/M</strong></td>
    <td width="10%" align="center"><strong>A</strong></td>
    <td width="10%" align="center"><strong>T</strong></td>
    <td width="10%" align="center"><strong>Att</strong></td>
</tr>
';
foreach($elearn_data as $cur_id => $final_class_count){
    foreach($course_name_list as $cid => $clabel){
       
        if($final_class_count[$cid]['elearn']>0){ 
            if($final_class_count[$cid]['class']>0){    
                $el_list[$cur_id]['total'][0]+=$final_class_count[$cid]['class'];
                $el_list[$cur_id]['subject'][0]+=sizeof($final_class_count[$cid]['subject']);
                $el_list[$cur_id]['class'][0]++;
                $el_list[$cur_id]['student'][0]+=$student_strength[$cid];
            }
            if($final_class_count[$cid]['assessment']>0){    
                $el_list[$cur_id]['total'][1]+=$final_class_count[$cid]['assessment'];
                $el_list[$cur_id]['subject'][1]+=sizeof($final_class_count[$cid]['subject']);
                $el_list[$cur_id]['class'][1]++;
                $el_list[$cur_id]['student'][1]+=$student_strength[$cid];
            }
            if($final_class_count[$cid]['test']>0){    
                $el_list[$cur_id]['total'][2]+=$final_class_count[$cid]['test'];
                $el_list[$cur_id]['subject'][2]+=sizeof($final_class_count[$cid]['subject']);
                $el_list[$cur_id]['class'][2]++;
                $el_list[$cur_id]['student'][2]+=$student_strength[$cid];
            }
            if($cur_id=='c'){
                $test_avg=0;
                if($final_class_count[$cid]['test']>0){
                    $test_avg=round(($final_class_count[$cid]['tattcount']/$final_class_count[$cid]['test']),0);
                }
                $class_name_str.='<tr>
                <td>'.$clabel.'</td>
                <td align="right">'.($student_strength[$cid]+0).'</td>
                <td align="right">'.sizeof($final_class_count[$cid]['subject']).'</td>
                <td align="right">'.($final_class_count[$cid]['elearn']+0).'</td>
                <td align="right">'.($final_class_count[$cid]['class']+0).'</td>
                <td align="right">'.($final_class_count[$cid]['assessment']+0).'</td>
                <td align="right">'.($final_class_count[$cid]['test']+0).'</td>
                <td align="right">'.$test_avg.'</td>
                </tr>';
            }
        }
    }
}
$class_name_str.='</table>';

 
 
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'] ?>
  <style>
  .table td, .table th{ padding:5px 10px 0px 5px !important; border-color:rgba(120, 47, 47, 0.1) !important;}
 .table td p{ margin: 6px 0px 3px !important; }
 .el_title{ font-size:20px; color:#000; }
 .weather-bg .degree { line-height: 50px; }
 .el_subject{ color:#999; font-size:12px;  }
 .el_section{ color:#333; font-size:14px; margin:0px; }
  </style>
  </head>

   <body>

  <section id="container" class="">
      <!--header start-->
      <?PHP   require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP   require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
      <section class=" wrapper">
      <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >
		   <?PHP    echo $breadcrumb_details ?>
     </form>
     <div class="row">
<?PHP  echo   $pageloader ?>
	 <aside class="profile-info container col-lg-12 page_container">

                  <div class="col-lg-12"> 
                  <?PHP for($i=0;$i<3;$i++) { ?>
                        <div class="col-sm-4 dashboard-container">
                            <section class="panel">
                            <div class="revenue-head">
                                <span>
                                    <i class="icon-speedometer"></i>
                                </span>
                                <h3><?PHP echo $el_list['title'][$i]; ?></h3>
                            </div>
                            <div class="dashboard-panel no-padding">
                            <div class="weather-bg">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-xs-6">
                                            <h2 class="el_title">Yesterday</h2>
                                            <div class="degree cinfo" > <?PHP echo ($el_list['p']['total'][$i]+0); ?> </div>
                                            <p class="el_subject">Subject(s)</p> 
                                            <p class="el_section"><strong><?PHP echo ($el_list['p']['class'][$i]+0); ?></strong> Section(s)</p>
                                            <p class="el_section"><strong><?PHP echo ($el_list['p']['student'][$i]+0); ?></strong> Student(s)</p>
                                        </div>
                                        <div class="col-xs-6 border-left">
                                            <h2 class="el_title">Today</h2>
                                            <div class="degree cinfo" > <?PHP echo ($el_list['c']['total'][$i]+0); ?> </div>
                                            <p class="el_subject">Subject(s)</p> 
                                            <p class="el_section"><strong><?PHP echo ($el_list['c']['class'][$i]+0); ?></strong> Section(s)</p>
                                            <p class="el_section"><strong><?PHP echo ($el_list['c']['student'][$i]+0); ?></strong> Student(s)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <footer class="weather-category">
                                <ul>
                                    <li> 
                                        <small style="font-size:11px; color:#333; line-height:30px;"> <br> Last sync: <?PHP echo ($lsync>0?date('d-m-Y h:i a',$lsync):'-'); ?></small>
                                    </li>
                                </ul>
                            </footer>
                             </div>
                            </section>
                          </div>
                <?PHP } ?>
                  </div>
                  
                  <div class="col-lg-12"> 
                  <div class="col-sm-6 dashboard-container">
    <section class="panel">
        <div class="revenue-head">
            <span>
                <i class="icon-users"></i>
            </span>
            <h3>E-Learing Class</h3>
        </div>
  <div class="dashboard-panel"> 
  <?PHP echo $class_name_str; ?>
  </div></section> </div>
  
                  </div>
  
  </aside></div>
          </section>
      </section>
      <!--main content end-->
  </section>
<input type="hidden" id="setSkip" value="0" />
  <?PHP    echo $basic_js_details_array['basic'] . $basic_js_details_array['color_picker'] . $basic_js_details_array['date_picker']; ?>
 <script>
 $(document).ready(function(){
 


 $( "#attendance_date" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0, endDate:"<?PHP  echo date('d-m-Y'); ?>"   }); 
});
  

</script>
  </body>
</html>