<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
$a_username=$_SESSION['empusername_login'];
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
date_default_timezone_set('Asia/Kolkata');
require_once 'config.php';

function dbconnect()
{
  $host="localhost"; // Host name
  $username_db="apdchedu_cisapp"; // mysqli username
  $password_db="Qw4)u[cdgTSE"; // mysqli password
  $db_name="apdchedu_cisapp"; // Database name
  $charset="utf8";
try
{
    $pdo_opt = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $PDO_CON = new PDO("mysqli:host=$host;dbname=$db_name;charset=$charset",$username_db,$password_db,$pdo_opt);
    $PDO_CON ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $PDO_CON;
}
catch(PDOException $e)
{
  return 0;
}
}

function attendance_details($current_date,$academic_year_array)
{
  $period_day=date('l',strtotime($current_date));
  $period_day_string=' AND (p_days="'.$period_day.'" OR p_days LIKE "'.$period_day.',%" OR p_days LIKE "%,'.$period_day.'" OR p_days LIKE "%,'.$period_day.',%")';
  $PDO_CON=dbconnect();
  $stmt = $PDO_CON -> prepare('SELECT DISTINCT(period_no), course_name, academic_year, academic_type, from_time, to_time FROM  period_set_up WHERE del!=0 AND period_no!="Break" '.$period_day_string.' ORDER BY  period_no+0 ASC');
  $stmt -> execute();
  $session_details=array();
  $period_details=array();
  while($row_period=$stmt->FETCH(PDO::FETCH_NUM))
  {
  $period_no=$row_period[0];
  $course_name=$row_period[1];
  $academic_year=$row_period[2];
  $academic_type=$row_period[3];
  $from_time=$row_period[4];
  $to_time=$row_period[5];

  $session_details[$course_name][$academic_year][$academic_type][$period_no]['from']=$from_time;
  $session_details[$course_name][$academic_year][$academic_type][$period_no]['to']=$to_time;
  $period_details[$period_no]=$period_no;
  }
  $total_present_details=array();

  $stmt = $PDO_CON -> prepare("SELECT id, machine_id, room_name from  rooms_tb where del=1");
  $stmt -> execute();
  $machine_array=array();
  $room_array=array();
  while($row_room=$stmt->FETCH(PDO::FETCH_NUM))
  {
    $room_id=$row_room[0];
    $machine_id=$row_room[1];
    $room_name=$row_room[2];
    $machine_array_string='';
    if($room_id && $machine_id)
    {
      $machine_id_list=explode(',',$machine_id);
      foreach($machine_id_list as $mid)
      {
        $mid=trim($mid);
        if($mid)
        $machine_array_string.=" flag='$mid' OR";
      }
    }
    if($room_id && $room_name)
    {
      $machine_id_list=explode(',',$room_name);
      foreach($machine_id_list as $mid)
      {
        $mid=trim($mid);
        if($mid)
        $machine_array_string.=" flag='$mid' OR";
      }
    }
    if($machine_array_string)
    {
      $machine_array_string=" AND ( ".substr($machine_array_string,0,-2)." )";
      $machine_array[$room_id]=$machine_array_string;
    }
  }

   $c_counter=0;
   $year_label_array=array('I','II','III','IV','V','VI','VII','VIII');
   $stmt = $PDO_CON -> prepare('SELECT * FROM basic_setup_course_tb WHERE  del=1  ORDER BY degree_name ASC');
   $stmt -> execute();
   $final_att_counter=0;
   while($row_section=$stmt->FETCH(PDO::FETCH_ASSOC))
   {
        $c_id=$row_section['id'];
        $ref_course_name=$row_section['course_name'];
        $full_part_time=$row_section['full_part_time'];
        $degree_name=$row_section['degree_name'];
        $degree_short_name=$row_section['degree_short_name'];
        $department_name=$row_section['department_name'];
        $department_short_name=$row_section['department_short_name'];
        $year_of_start=$row_section['year_of_start'];
        $course_duration=$row_section['course_duration'];
         $semester_per_year=$row_section['semester_per_year'];
        $degree_name=stripslashes($degree_name);
        $course_duration=stripslashes($course_duration);
        $department_name=stripslashes($department_name);
        $full_part_time=stripslashes($full_part_time);


        if(trim($department_short_name)!='' && trim($department_short_name)!='-')
        $department_short_name=' - '.$department_short_name;
        else
        $department_short_name='';
        $academic_year_ref=$academic_year_array[$ref_course_name];
        if($ref_course_name=='U.G')
        $course_duration=$course_duration-1;
        for($cx=1;$cx<=$course_duration;$cx++)
        {
          $reg_no_list=array();
          $stmt1 = $PDO_CON -> prepare("SELECT count(A.id), GROUP_CONCAT( A.register_no SEPARATOR ',') FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$c_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date')  AND B.del=1 AND B.academic_year='$academic_year_ref' AND B.current_year='$cx' ");
        //  echo " <br> <br> <br> SELECT count(A.id), GROUP_CONCAT( A.register_no SEPARATOR ',') FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$c_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date')  AND B.del=1 AND B.academic_year='$academic_year_ref' AND B.current_year='$cx'";
          $stmt1 -> execute();
          $f_result_stu=$stmt1->FETCH(PDO::FETCH_NUM);
          $stu_count=$f_result_stu[0];
          $student_regno=$f_result_stu[1];
          if($student_regno)
          {
          $student_regno_list=explode(',',$student_regno);
          $reg_no_tmp=implode("' OR tktno='",$student_regno_list);
          if(trim(str_replace("' OR tktno='",'',$reg_no_tmp)))
          $reg_no_list['all']=" AND (tktno='$reg_no_tmp') ";
          }
          $stmt_batch = $PDO_CON -> prepare('SELECT * FROM basic_subject_batch_tb WHERE course_id="'.$c_id.'" AND academic_year="'.$academic_year_ref.'" AND current_year="'.$cx.'" AND academic_type="Regular" AND del=1');
          $stmt_batch -> execute();
          while($row_batch=$stmt_batch->FETCH(PDO::FETCH_ASSOC))
          {
            $roll_no=$row_batch['roll_no'];
            $batch_no=$row_batch['batch_no'];
            if($roll_no)
            {
            $student_regno_list=explode(',',$roll_no);
            $reg_no_tmp=implode("' OR tktno='",$student_regno_list);
            if(trim(str_replace("' OR tktno='",'',$reg_no_tmp)))
            $reg_no_list[$batch_no]=" AND (tktno='$reg_no_tmp') ";
            }
          }


          $class_attendance_details.='<tr>
          <td ><p class="class_name">'.convertNYear($cx, $ref_course_name).' '.$degree_name.$department_short_name.'</p></td>
          <td ><p class="class_name">'.$stu_count.'</p></td>
          ';
          foreach($period_details as $period)
          {
            $btch_info='';

            $stmt_tsub= $PDO_CON -> prepare("SELECT A.id, A.subject_id, A.batch_no, A.staff_id, B.room_no, B.subject_id, B.subject_name, B.s_batch, B.subject_category, B.department FROM timetable_tb AS A INNER JOIN basic_subject_tt_tb AS B ON A.subject_id=B.id WHERE A.del=1 AND A.course_id='$c_id' AND A.academic_year='$academic_year_ref' AND A.current_year='$cx' AND A.academic_type='Regular' AND A.t_day='$period_day' AND A.period='$period' AND (A.from_date<='$current_date' AND (A.to_date>='$current_date' OR A.to_date='0000-00-00' )) AND B.del=1 ORDER BY A.id ASC");
          //  echo "<br><br>SELECT A.id, A.subject_id, A.batch_no, A.staff_id, B.room_no, B.subject_id, B.subject_name, B.s_batch, B.subject_category, B.department FROM timetable_tb AS A INNER JOIN basic_subject_tt_tb AS B ON A.subject_id=B.id WHERE A.del=1 AND A.course_id='$c_id' AND A.academic_year='$academic_year_ref' AND A.current_year='$cx' AND A.academic_type='Regular' AND A.t_day='$period_day' AND A.period='$period' AND (A.from_date<='$current_date' AND (A.to_date>='$current_date' OR A.to_date='0000-00-00' )) AND B.del=1 ORDER BY A.id ASC";
            $stmt_tsub -> execute();
            $total_attended='-';
            if($stmt_tsub->rowCount()>0)
            {
              $total_attended=0;
            while($row_tt=$stmt_tsub->FETCH(PDO::FETCH_NUM))
            {
              $tt_id=$row_tt[0];
              $tt_subid=$row_tt[1];
              $tt_batch_temp=$row_tt[2];
              $tt_staff_id=$row_tt[3];
              $tt_room_no=$row_tt[4];
              $tt_subject_id=$row_tt[5];
              $tt_subject_name=$row_tt[6];
              $tt_subject_batch=$row_tt[7];

              $from_time=$current_date.' '.$session_details[$ref_course_name][$cx]['Regular'][$period]['from'];
              $to_time=$current_date.' '.$session_details[$ref_course_name][$cx]['Regular'][$period]['to'];
              $from_time=date('Y-m-d H:i:s',strtotime($from_time." -10 minutes"));
              $tt_batch_no_list=explode(',',$tt_batch_temp);
              foreach($tt_batch_no_list as $tt_batch_no){
            //  $btch_info.=$period.':'.$from_time.' '.$to_time.'<br>';
              $reg_search_str=$reg_no_list['all'];
              if($tt_subject_batch==1)
              $reg_search_str=$reg_no_list[$tt_batch_no];
              $machine_id=$machine_array[$tt_room_no];
              if($machine_id){
              $stmt_att=  $PDO_CON -> prepare("SELECT DISTINCT(tktno)  FROM punchtimedetails WHERE  p_date>='$from_time' AND p_date<='$to_time' $machine_id $reg_search_str ");
              $stmt_att -> execute();
              $total_attended+=$stmt_att->rowCount();
              }

              }
//$btch_info.="SELECT DISTINCT(tktno) FROM punchtimedetails WHERE flag='$machine_id' AND p_date>='$from_time' AND   p_date<='$to_time' $reg_search_str <br>";


            }
          }


              $class_attendance_details.='<td><p class="no_right cinfo" onclick="call_stuattendance(\''.$c_id.'\',\''.$academic_year_ref.'\',\''.$cx.'\',\''.strtotime($current_date).'\',\''.$period.'\')">'.$total_attended.'</p></td>';


          }
          $class_attendance_details.='</tr>';
        }
  /*  $a_year_temp1=explode('-',$academic_year_ref);
      $a_year_1=$a_year_temp1[0];
      $end_year=$a_year_temp1[0]-$course_duration;
  if($year_of_start>$end_year)
  $end_year=$year_of_start-1;
  $year_count=0;
  $mperiod=$session_details[$ref_course_name]['morning'];
  $eperiod=$session_details[$ref_course_name]['evening'];
  if($mperiod)
  $mperiod=" AND (".substr($mperiod,0,-2).")";
  if($eperiod)
  $eperiod=" AND (".substr($eperiod,0,-2).")";

  for($acy=$a_year_1;$acy>$end_year;$acy--)
  {
  $ac_year=$acy.'-'.($acy+1);
  $year_diff=$a_year_1-$acy;

  $row_class=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(id), GROUP_CONCAT( register_no SEPARATOR ',') FROM student_profile_tb WHERE academic_year='$ac_year' AND course_id='$c_id' AND (releaving_date='0000-00-00' OR releaving_date>'$current_date')  AND del=1 "));
  $number_of_student=$row_class[0];
  $student_regno=$row_class[1];

  $student_regno_list=explode(',',$student_regno);
  $m_absent=0;
  $e_absent=0;
  if($mperiod)
  {
    $row_class=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(id), GROUP_CONCAT( att_absent SEPARATOR ',') FROM student_att_tb WHERE academic_year='$academic_year_ref' AND academic_date='$current_date'  AND course_id ='$c_id'  AND admission_year = '$ac_year'  AND del=1 $mperiod "));
    $mcount=$row_class[0];
    $mabsent=$row_class[1];
    if($mcount>0){
      $mabsent_list=explode(',',$mabsent);
      $mabsent_list=array_unique($mabsent_list);
      for($i=0;$i<sizeof($mabsent_list);$i++)
      {
        $mabsent_list[$i]=trim($mabsent_list[$i]);
        if(in_array($mabsent_list[$i],$student_regno_list)==true)
          $m_absent++;
      }
    }
  }
  if($eperiod)
  {
    $row_class=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(id), GROUP_CONCAT( att_absent SEPARATOR ',') FROM student_att_tb WHERE academic_year='$academic_year_ref' AND academic_date='$current_date'  AND course_id ='$c_id'  AND admission_year = '$ac_year'  AND del=1 $eperiod "));
    $ecount=$row_class[0];
    $eabsent=$row_class[1];
    if($ecount>0){
      $eabsent_list=explode(',',$eabsent);
      $eabsent_list=array_unique($eabsent_list);
      for($i=0;$i<sizeof($eabsent_list);$i++)
      {
        $eabsent_list[$i]=trim($eabsent_list[$i]);
        if(in_array($eabsent_list[$i],$student_regno_list)==true)
          $e_absent++;
      }
    }
  }

  $total_present_details['t']+=$number_of_student;
  if($mcount>0 || $ecount>0)
  {
    $mpresent=$number_of_student-$m_absent;
    $epresent=$number_of_student-$e_absent;

    $total_present_details['m']+=$mpresent;
    $total_present_details['e']+=$epresent;

    $clsname=' class="td_bottom_border_color" ';
    if($c_counter%2==0)
    $clsname=' class="td_bottom_border" ';
    $c_counter++;

//onclick="call_attendance_details('.$m_att_id.','.$e_att_id.')" title="Click and View Details.."  style="cursor:pointer;"
  $class_attendance_details.='<tr '.$clsname.'>
          <td  width="113"><p class="class_name">'.$year_label_array[$year_count].' '.$degree_name.$department_short_name.'</p></td>
          <td  width="40" bgcolor="#E5E5E5"><p class="no_right cinfo"  onclick="callattendance(\''.$c_id.'\',\''.$ac_year.'\',\''.$current_date.'\',\'t\')">'.$number_of_student.'</p></td>
          <td  width="40"><p class="no_right cinfo" onclick="callattendance(\''.$c_id.'\',\''.$ac_year.'\',\''.$current_date.'\',\'m\')">'.$mpresent.'</p></td>
          <td  width="40"><p class="no_right cinfo" onclick="callattendance(\''.$c_id.'\',\''.$ac_year.'\',\''.$current_date.'\',\'e\')">'.$epresent.'</p></td>
        </tr>';
  }


  $year_count++;
  }
  */

   }

//////////////////////////Internship Details///////////////////////////////


$idepartment_array=array();
$stmt_section= $PDO_CON -> prepare('SELECT * FROM  master_setup WHERE category="Internship Department"  AND del!=0 ORDER BY category_order ASC');
$stmt_section -> execute();
while($row_section=$stmt_section->FETCH(PDO::FETCH_ASSOC))
{
$a_id=$row_section['id'];
$category_name=$row_section['category_sname'];
$idepartment_array[$a_id]=$category_name;
}

  $sql_query= $PDO_CON -> prepare('SELECT * FROM  internship_timetable WHERE del=1 AND  from_date<="'.$current_date.'" AND to_date>="'.$current_date.'" ORDER BY academic_year ASC');
  $sql_query -> execute();
  $total_intern_student=0;
  $total_intern_in=0;
  $total_intern_out=0;
  $intern_attendance_details='';
  $total_intern=array();
  while($row_query=$sql_query->FETCH(PDO::FETCH_ASSOC))
  {
    $i_course_id=$row_query['course_id'];
    $i_academic_year=$row_query['academic_year'];
    $i_current_year=$row_query['current_year'];
    $i_academic_type=$row_query['academic_type'];
    $i_batch_no=$row_query['batch_no'];
    $i_department=$row_query['department'];
    $i_from_time=$row_query['from_time'];
    $i_to_time=$row_query['to_time'];
    $i_room_no=$row_query['room_no'];


    $machine_id=$machine_array[$i_room_no];
    $i_ftime=$current_date.' '.$i_from_time;
    $i_ttime=$current_date.' '.$i_to_time;
    $intern_in_from=date('Y-m-d H:i:s',strtotime($i_ftime." +30 minutes"));
    $intern_in_to=date('Y-m-d H:i:s',strtotime($i_ttime." -30 minutes"));

    $sql_stu=$PDO_CON -> prepare('SELECT roll_no FROM  basic_subject_batch_tb WHERE del=1 AND  course_id="'.$i_course_id.'" AND academic_year="'.$i_academic_year.'" AND current_year="'.$i_current_year.'" AND academic_type="'.$i_academic_type.'" AND batch_no="'.$i_batch_no.'"');
    $sql_stu -> execute();
    $row_stu=$sql_stu->FETCH(PDO::FETCH_NUM);
    $student_regno=$row_stu[0];

    if($student_regno && $machine_id)
    {
    $student_regno_list=explode(',',$student_regno);
    $reg_no_tmp=implode("' OR tktno='",$student_regno_list);
    if(trim(str_replace("' OR tktno='",'',$reg_no_tmp)))
    $reg_no_list=" AND (tktno='$reg_no_tmp') ";
    $in_tot=sizeof($student_regno_list)+0;

    $stmt_in=$PDO_CON -> prepare("SELECT DISTINCT(tktno)  FROM punchtimedetails WHERE DATE(p_date)='$current_date' AND p_date<='$intern_in_from' $machine_id $reg_no_list ");
    $stmt_in -> execute();
    $intern_in=$stmt_in->rowCount();
    $stmt_out=$PDO_CON -> prepare("SELECT DISTINCT(tktno)  FROM punchtimedetails WHERE  DATE(p_date)='$current_date' AND p_date>='$intern_in_to' $machine_id $reg_no_list ");
    $stmt_out -> execute();
    $intern_out=$stmt_out->rowCount();
    $total_intern_student+=$in_tot;
    $total_intern_in+=$intern_in;
    $total_intern_out+=$intern_out;

    $total_intern[$i_department]['in']+=$intern_in;
    $total_intern[$i_department]['out']+=$intern_out;
    $total_intern[$i_department]['total']+=$in_tot;

    }
  }
  foreach($idepartment_array as $idept => $idpt_name)
  {
    if($total_intern[$idept]['total']>0){
    $intern_attendance_details.='<tr class="td_bottom_border">
    <td nowrap><p class="class_name" > &nbsp; &nbsp; '.$idpt_name.' </p></td>
    <td class="att_work_body"><p class="class_name cinfo" onclick="call_internatt(\''.$idept.'\',\''.strtotime($current_date).'\',\'all\')"><strong>'.($total_intern[$idept]['total']+0).'</strong></p></td>
    <td class="att_in_body"><p class="class_name cinfo" onclick="call_internatt(\''.$idept.'\',\''.strtotime($current_date).'\',\'in\')"><strong>'.($total_intern[$idept]['in']+0).'</strong></p></td>
    <td class="att_out_body"><p class="class_name cinfo" onclick="call_internatt(\''.$idept.'\',\''.strtotime($current_date).'\',\'out\')"><strong>'.($total_intern[$idept]['out']+0).'</strong></p></td>
    </tr>';
  }
  }
  if($intern_attendance_details)
  $intern_attendance_details='<table width="283" cellpadding="0" cellspacing="0" class="table table-bordered staff_attendance">
  <tr class="td_head_color">
    <th width="100" >Dept.</th>
    <th width="60" title="Working" class="att_work_header">#W</th>
    <th width="60" class="text-center att_in_header" height="30" >Clock In</th>
    <th width="60" class="text-center att_out_header" nowrap>Clock Out</th>
    </tr>
    '.$intern_attendance_details.'<tr class="td_bottom_border" bgcolor="#F4F4F4">
    <td ><p class="class_name"> &nbsp; &nbsp; Total </p></td>
    <td class="att_work_header"><p class="class_name cinfo" onclick="call_internatt(\'\',\''.strtotime($current_date).'\',\'all\')"><strong>'.($total_intern_student+0).'</strong></p></td>
    <td class="att_in_header ar"><p class="class_name cinfo" onclick="call_internatt(\'\',\''.strtotime($current_date).'\',\'in\')"><strong>'.($total_intern_in+0).'</strong></p></td>
    <td class="att_out_header ar"><p class="class_name cinfo" onclick="call_internatt(\'\',\''.strtotime($current_date).'\',\'out\')"><strong>'.($total_intern_out+0).'</strong></p></td>
    </tr></table>';




$attendance_details[0]='  <div class="col-sm-4 dashboard-container">
  <section class="panel">
  <div class="revenue-head">
      <span>
          <i class="icon-bar-chart"></i>
      </span>
      <h3>Student Attendance</h3>
  </div>
  <div class="dashboard-panel no-padding">
  <div class="weather-bg">
      <div class="panel-body">
          <div class="row">
              <div class="col-xs-6">
                  Forenoon
                  <div class="degree">
                      '.($total_present_details['m']+0).'
                  </div>
              </div>
              <div class="col-xs-6 border-left">
                Afternoon
                  <div class="degree">
                      '.($total_present_details['e']+0).'
                  </div>
              </div>
          </div>
      </div>
  </div>
  <footer class="weather-category">
      <ul>
          <li>
              of '.($total_present_details['t']+0).'
          </li>
      </ul>
  </footer>
   </div>
  </section>
</div>';

$attendance_details[0]='';
$attendance_details[1]='<div class="col-sm-4 dashboard-container">
  <section class="panel">
  <div class="revenue-head">
      <span>
          <i class="icon-note"></i>
      </span>
      <h3>Student Attendance</h3>
  </div>


  <div class="dashboard-panel">
  <table width="283" cellpadding="0" cellspacing="0" class="table table-bordered">
<tr class="td_head_color">
      <th width="100" ><p class="staff_period">Course</p></th>
      <th width="25" ><p class="staff_period">#T</p></th>';

foreach($period_details as $period)
$attendance_details[1].='<th width="25" ><p class="staff_period">'.$period.'</p></th>';

$attendance_details[1].='
    </tr>
    '.$class_attendance_details.'
  </table></div></section>
</div>
   <div class="col-sm-4 dashboard-container">
  <section class="panel">
  <div class="revenue-head">
      <span>
          <i class="icon-bar-chart"></i>
      </span>
      <h3>Internship Attendance</h3>
  </div>
  <div class="dashboard-panel no-padding">
  '.$intern_attendance_details.'

   </div>
  </section>
</div>';

return $attendance_details;
}

function student_details($current_date,$academic_year_array)
{
$final_course_list=array();
$total_student=array('t'=>0,'m'=>0,'f'=>0);
$final_course_details='';
$year_str=array('0'=>'','1'=>'I - ','2'=>'II - ','3'=>'III - ','4'=>'IV - ','5'=>'Int. - ','6'=>'VI - ','7'=>'VII - ','8'=>'VIII - ','9'=>'IX - ','10'=>'X - ');
$final_course_list['ystr']=$year_str;
$class_type_array=array(
  'R' => " AND B.academic_type!='break' AND B.academic_type!='additional' ",
  'A' => " AND B.academic_type='additional' ",
  'B' => " AND B.academic_type='break' ");

$sql_course=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(course_name) FROM basic_setup_course_tb WHERE del=1 ORDER BY c_order ASC");
while(($row_course=mysqli_fetch_array($sql_course))!=false)
{
$ref_course_name=$row_course[0];
$academic_year_ref=$academic_year_array[$ref_course_name];
$a_year_temp1=explode('-',$academic_year_ref);
$a_year_1=$a_year_temp1[0];

$sql_degree=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM basic_setup_course_tb WHERE course_name="'.$ref_course_name.'"   AND del=1 ORDER BY course_name ASC');
if(mysqli_num_rows($sql_degree)>0)
{

$final_course_details_temp='';
$total_student_temp=array('t'=>0,'m'=>0,'f'=>0);
while(($row_degree=mysqli_fetch_array($sql_degree))!=false)
{
$course_id=$row_degree['id'];
$semester_per_year=$row_degree['semester_per_year'];
$course_duration=$row_degree['course_duration'];
$degree_name=$row_degree['degree_name'];
$department_short_name=$row_degree['department_short_name'];
$full_part_time=$row_degree['full_part_time'];
$s_year=$a_year_1;
if($full_part_time=='Part Time')
$full_part_time=' (P)';
else
$full_part_time='';
if($final_course_list['max']=='' || $final_course_list['max']<$course_duration)
$final_course_list['max']=$course_duration;
$cx=0;
for($cx=1;$cx<=$course_duration;$cx++)
{
$f_count=0;
$m_count=0;
$final_course_details_temp1='';
foreach($class_type_array as $ft_txt => $ft_str)
{
$m_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$course_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND A.student_gender='Female' AND B.del=1 AND B.academic_year='$academic_year_ref'  AND B.current_year='$cx' $ft_str"));
$f_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$course_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND A.student_gender='Male' AND B.del=1 AND B.academic_year='$academic_year_ref' AND B.current_year='$cx' $ft_str"));

$f_count+=$m_result_stu[0];
$m_count+=$f_result_stu[0];
$final_course_details_temp1.='<tr class="td_bottom_border">
<td height="20"><small>'.$ft_txt.'</small></td>
<td  style="text-align:right; padding-right:15px;"><span class="cinfo"  onclick="callstudent(\''.$course_id.'\',\''.$cx.'\',\''.$current_date.'\',\'t\',\''.$ft_txt.'\')">'.($m_result_stu[0]+$f_result_stu[0]).'</span></td>
<td  style="text-align:right; padding-right:15px;"><span class="cinfo"  onclick="callstudent(\''.$course_id.'\',\''.$cx.'\',\''.$current_date.'\',\'m\',\''.$ft_txt.'\')">'.$m_result_stu[0].'</span></td>
<td  style="text-align:right; padding-right:15px;"><span class="cinfo"  onclick="callstudent(\''.$course_id.'\',\''.$cx.'\',\''.$current_date.'\',\'f\',\''.$ft_txt.'\')">'.$f_result_stu[0].'</span></td>
</tr>';

}


$t_count=$f_count+$m_count;

$final_course_list['course'][$ref_course_name][$course_id][$cx]['year']=$year_str[($cx)];
$final_course_list['course'][$ref_course_name][$course_id][$cx]['t']=$t_count;
$final_course_list['course'][$ref_course_name][$course_id][$cx]['m']=$m_count;
$final_course_list['course'][$ref_course_name][$course_id][$cx]['f']=$f_count;
$final_course_list['degree'][$course_id]['degree']=$degree_name;
$final_course_list['degree'][$course_id]['department']=$department_short_name;
$final_course_list['degree'][$course_id]['name']=$degree_name.' '.$department_short_name.$full_part_time;

$final_course_list['ayear'][$ref_course_name][]=$cx;

$final_course_details_temp.='<tr class="td_bottom_border">
<td rowspan="4"><p class="class_name" style="padding-left:10px;">'.$year_str[$cx].' '.$degree_name.' '.$department_short_name.$full_part_time.'</p></td>
<td></td>
<td  style="text-align:right; padding-right:15px;"><p class="class_name cinfo"  onclick="callstudent(\''.$course_id.'\',\''.$cx.'\',\''.$current_date.'\',\'t\',\'\')"><strong>'.$t_count.'</strong></p></td>
<td  style="text-align:right; padding-right:15px;"><p class="class_name cinfo"  onclick="callstudent(\''.$course_id.'\',\''.$cx.'\',\''.$current_date.'\',\'m\',\'\')"><strong>'.$m_count.'</strong></p></td>
<td  style="text-align:right; padding-right:15px;"><p class="class_name cinfo"  onclick="callstudent(\''.$course_id.'\',\''.$cx.'\',\''.$current_date.'\',\'f\',\'\')"><strong>'.$f_count.'</strong></p></td>
</tr>'.$final_course_details_temp1;

$total_student_temp['t']+=$t_count;
$total_student_temp['m']+=$m_count;
$total_student_temp['f']+=$f_count;
}
}
if($final_course_details_temp)
{
  $final_course_details.='<tr class="td_bottom_border"  bgcolor="#F0F0F0">
  <td colspan="2"><p class="class_name" style="padding-left:10px;"><strong>  '.$ref_course_name.'</strong></p></td>

  <td  style="text-align:right; padding-right:15px;"><p class="class_name"><strong>'.$total_student_temp['t'].'</strong></p></td>
  <td  style="text-align:right; padding-right:15px;"><p class="class_name"><strong>'.$total_student_temp['m'].'</strong></p></td>
  <td  style="text-align:right; padding-right:15px;"><p class="class_name"><strong>'.$total_student_temp['f'].'</strong></p></td>
  </tr>'.$final_course_details_temp;

  $total_student['t']+=$total_student_temp['t'];
  $total_student['m']+=$total_student_temp['m'];
  $total_student['f']+=$total_student_temp['f'];
}

}
}

$final_course_details='
<div class="col-sm-4 dashboard-container">
  <section class="panel">
      <div class="revenue-head">
          <span>
              <i class="icon-users"></i>
          </span>
          <h3>Student Details</h3>
          <span class="rev-combo pull-right">
            '.($total_student['t']).'
          </span>
      </div>
<div class="dashboard-panel"><table width="283" cellpadding="0" cellspacing="0" class="table table-bordered">
<tr class="td_head_color">
      <th width="130"  colspan="2"><p class="staff_period">Class</p></th>
  <th width="55"  align="center" ><p class="staff_period" title="Total">#T</p></th>
      <th width="55"  align="center"><p class="staff_period" title="Boys">#B</p></th>
  <th width="55"  align="center" ><p class="staff_period" title="Girls">#G</p></th>
      </tr>
      <tr class="td_bottom_border" bgcolor="#F4F4F4">
      <td  colspan="2"><p class="class_name" style="padding-left:10px;">  <strong>Total</strong></p></td>
      <td  style="text-align:right; padding-right:15px;"><p class="class_name"><strong>'.$total_student['t'].'</strong></p></td>
      <td  style="text-align:right; padding-right:15px;"><p class="class_name"><strong>'.$total_student['m'].'</strong></p></td>
      <td  style="text-align:right; padding-right:15px;"><p class="class_name"><strong>'.$total_student['f'].'</strong></p></td>
      </tr>
        '.$final_course_details.' </table></div></section>
</div>';
if(sizeof($final_course_list['ayear'])>0)
{
  foreach($final_course_list['ayear'] as $cname => $cayear)
  {
  $final_course_list['ayear'][$cname]=array_unique($final_course_list['ayear'][$cname]);
  sort($final_course_list['ayear'][$cname]);
  }
}


return  array($final_course_details,$final_course_list);
}

function staff_details($current_date)
{
$sql_staff="SELECT COUNT( A.id ) , B.category_name, B.id
FROM staff_profile_tb AS A
INNER JOIN edu_setup_tb AS B ON A.job_category = B.id
WHERE A.del =1  AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date')
AND B.category = 'Category'
GROUP BY B.id
ORDER BY B.category_order ASC ";
$final_info_temp='<tr class="td_head_color">
      <th width="190" ><p class="staff_period">Category</p></th>
      <th  align="right" width="100" ><p class="staff_period" >#T</p></th>
      </th>';
$result_staff=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_staff);
$total_staff=0;
while(($row_staff=mysqli_fetch_array($result_staff))!=false)
{
  $category_count=$row_staff[0];
  $category_name=$row_staff[1];
  $category_id=$row_staff[2];

  $final_info_temp.='<tr class="td_bottom_border">
  <td ><p class="class_name" style="padding-left:10px;">'.stripslashes($category_name).'</p></td><td width="'.$col_width.'"  style="text-align:right; padding-right:15px;"><p class="class_name cinfo"  onclick="callstaff(\''.$category_id.'\',\''.$current_date.'\')">'.$category_count.'</p></td></tr>';
  $total_staff+=$category_count;
}

$final_course_details='
<div class="col-sm-4 dashboard-container">
  <section class="panel">
  <div class="revenue-head">
      <span>
          <i class="icon-bar-chart"></i>
      </span>
      <h3>Staff Details</h3>
      <span class="rev-combo pull-right">
        '.($total_staff).'
      </span>
  </div>
<div class="dashboard-panel"><table width="283" cellpadding="0" cellspacing="0" class="table table-bordered">

        '.$final_info_temp.' </table></div></section>
</div>';

return $final_course_details;
}

function staff_attendance($current_date)
{
  $total_staff_count=0;
  $total_in_count=0;
  $total_out_count=0;
  include_once('staff_attendance.php');

  $attendance_details[1]='
  <div class="col-sm-4 dashboard-container">
    <section class="panel">
        <div class="revenue-head">
            <span>
                <i class="icon-note"></i>
            </span>
            <h3>Staff Attendance Statistics</h3>
        </div>
  <div class="dashboard-panel"><table width="283" cellpadding="0" cellspacing="0" class="table table-bordered staff_attendance">
  <tr class="td_head_color">
    <th width="40" rowspan="2">Cat.</th>
    <th width="30" rowspan="2" title="Total">#T</th>
    <th width="30" rowspan="2" title="Working" class="att_work_header">#W</th>
    <th colspan="3" class="text-center att_in_header" height="10" >Clock In</th>
    <th colspan="3" class="text-center att_out_header">Clock Out</th>
    </tr>
    <tr class="td_head_color">
    <th width="20" height="10" title="IN" class="att_in_header">I</th>
    <th width="20" title="Late" class="att_in_header">L</th>
    <th width="20" title="Premission" class="att_in_header">P</th>
    <th width="20" title="Out" class="att_out_header">O</th>
    <th width="20" title="Late" class="att_out_header">L</th>
    <th width="20" title="Premission" class="att_out_header">P</th>
    </tr>';

    $attendance_details[2]='
    <div class="col-sm-4 dashboard-container">
      <section class="panel">
          <div class="revenue-head">
              <span>
                  <i class="icon-note"></i>
              </span>
              <h3>Staff Leave/Absent</h3>
          </div>
    <div class="dashboard-panel"><table width="283" cellpadding="0" cellspacing="0" class="table table-bordered staff_attendance">
    <tr class="td_head_color">
      <th width="40" rowspan="2">Cat.</th>
      <th width="30" rowspan="2" title="Total">#T</th>
      <th width="30" rowspan="2" title="Working" class="att_work_header">#W</th>
      <th colspan="3" class="text-center att_in_header" height="10" >Clock In</th>
      <th colspan="3" class="text-center att_out_header">Clock Out</th>
      </tr>
      <tr class="td_head_color">
      <th width="20" height="10" title="Not Showing" class="att_in_header">N</th>
      <th width="20" title="Leave" class="att_in_header">L</th>
      <th width="20" title="Waiting for Approval" class="att_in_header">WA</th>
      <th width="20" title="Not Showing" class="att_out_header">N</th>
      <th width="20" title="Leave" class="att_out_header">L</th>
      <th width="20" title="Waiting for Approval" class="att_out_header">WA</th>
      </tr>';
  $category_wise_att=array();
  $total_att_array=array();
  $sql_staff=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT  A.id , A.staff_id, A.att_category, B.category_sname, B.id
  FROM staff_profile_tb AS A
  INNER JOIN edu_setup_tb AS B ON A.job_category = B.id
  WHERE A.del =1  AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date')
  AND B.category = 'Category'
  AND B.category_name!='hostel'
  AND B.category_name!='Teaching Basic Science'
  AND B.category_name!='College Support' ORDER BY B.category_order ASC ");
  while(($row_staff=mysqli_fetch_array($sql_staff))!=false)
  {
    $st_id=$row_staff[0];
    $staff_id=$row_staff[1];
    $att_category=$row_staff[2];
    $category_name=$row_staff[3];
    $cat_id=$row_staff[4];

    $late_permission=getLPTime($att_category);
    $attendance_status=getAttendance($st_id,$staff_id,$current_date,$late_permission,'actual');

    $category_wise_att[$cat_id]['name']=$category_name;
    $category_wise_att[$cat_id]['total']++;
    $l_apply=0;
    if($attendance_status['s']!='H')
    {
      $category_wise_att[$cat_id]['w']++;
      $row_l=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT status,id FROM att_leave_request_more WHERE del=1 AND req_date='$current_date' AND staff_id='$st_id' AND (r_session='fullday' OR r_session='forenoon') AND status<=1"));
      if($row_l[1])
      {
      $category_wise_att[$cat_id]['f_leave']++;
      if($row_l[0]==0)
      $category_wise_att[$cat_id]['f_approve']++;
      $l_apply++;
      }

      $row_l=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT status,id FROM att_leave_request_more WHERE del=1 AND req_date='$current_date' AND staff_id='$st_id' AND (r_session='fullday' OR r_session='afternoon') AND status<=1"));
      if($row_l[1])
      {
      $category_wise_att[$cat_id]['a_leave']++;
      if($row_l[0]==0)
      $category_wise_att[$cat_id]['a_approve']++;
      $l_apply++;
      }
      if($l_apply==0)$category_wise_att[$cat_id]['la_total']++;
    }
    if($attendance_status['mt'])$category_wise_att[$cat_id]['in']++;
    if($attendance_status['et'])$category_wise_att[$cat_id]['out']++;
    if($attendance_status['m']=='la')$category_wise_att[$cat_id]['late']++;
    if($attendance_status['m']=='pe')$category_wise_att[$cat_id]['permission']++;
    if($attendance_status['e']=='la')$category_wise_att[$cat_id]['o_late']++;
    if($attendance_status['e']=='pe')$category_wise_att[$cat_id]['o_permission']++;
    if($attendance_status['m']=='a')$category_wise_att[$cat_id]['f_absent']++;
    if($attendance_status['e']=='a')$category_wise_att[$cat_id]['a_absent']++;



  }

  foreach($category_wise_att as $cid => $c_details)
  {
    $total_att_array['total']+=$c_details['total'];
    $total_att_array['la_total']+=$c_details['la_total'];
    $total_att_array['w']+=$c_details['w'];
    $total_att_array['in']+=$c_details['in'];
    $total_att_array['out']+=$c_details['out'];
    $total_att_array['late']+=$c_details['late'];
    $total_att_array['permission']+=$c_details['permission'];
    $total_att_array['o_late']+=$c_details['o_late'];
    $total_att_array['o_permission']+=$c_details['o_permission'];
    $total_att_array['f_approve']+=$c_details['f_approve'];
    $total_att_array['a_approve']+=$c_details['a_approve'];
    $total_att_array['f_leave']+=$c_details['f_leave'];
    $total_att_array['a_leave']+=$c_details['a_leave'];

    $attendance_details[1].='<tr class="td_bottom_border">
    <td nowrap><p class="class_name" > '.$c_details['name'].' </p></td>
    <td style="text-align:right;"><p class="class_name" style="color:#666;"><strong>'.$c_details['total'].'</strong></p></td>
    <td class="att_work_body"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'working\')"><strong>'.$c_details['w'].'</strong></p></td>
    <td class="att_in_body"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'in\')"><strong>'.($c_details['in']+0).'</strong></p></td>
    <td class="att_in_body trans"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'late\')">'.($c_details['late']+0).'</p></td>
    <td class="att_in_body trans"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'permission\')">'.($c_details['permission']+0).'</p></td>
    <td class="att_out_body"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'out\')"><strong>'.($c_details['out']+0).'</strong></p></td>
    <td class="att_out_body trans"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'out late\')">'.($c_details['o_late']+0).'</p></td>
    <td class="att_out_body trans"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'out permission\')">'.($c_details['o_permission']+0).'</p></td>
    </tr>';

    $attendance_details[2].='<tr class="td_bottom_border">
    <td nowrap><p class="class_name" > '.$c_details['name'].' </p></td>
    <td style="text-align:right;"><p class="class_name" style="color:#666;"><strong>'.$c_details['total'].'</strong></p></td>
    <td class="att_work_body"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'working\')"><strong>'.$c_details['w'].'</strong></p></td>
    <td class="att_in_body"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'Forenoon Not Showing\')"><strong>'.($c_details['w']-($c_details['f_leave']+$c_details['in']+0)+0).'</strong></p></td>
    <td class="att_in_body trans"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'Forenoon Leave\')">'.($c_details['f_leave']+0).'</p></td>
    <td class="att_in_body trans"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'Forenoon Leave Approval\')">'.($c_details['f_approve']+0).'</p></td>
    <td class="att_out_body"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'Afternoon Not Showing\')"><strong>'.($c_details['w']-($c_details['a_leave']+$c_details['out']+0)+0).'</strong></p></td>
    <td class="att_out_body trans"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'Afternoon Leave\')">'.($c_details['a_leave']+0).'</p></td>
    <td class="att_out_body trans"><p class="class_name cinfo" onclick="callstaffatt(\''.$cid.'\',\''.$current_date.'\',\'Afternoon Leave Approval\')">'.($c_details['a_approve']+0).'</p></td>
    </tr>';

  }
  $attendance_details[1].='<tr class="td_bottom_border" bgcolor="#F4F4F4">
  <td ><p class="class_name"> Total </p></td>
  <td style="text-align:right;"><p class="class_name" style="color:#666;"><strong>'.$total_att_array['total'].'</strong></p></td>
  <td class="att_work_header"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'working\')"><strong>'.$total_att_array['w'].'</strong></p></td>
  <td class="att_in_header ar"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'in\')"><strong>'.($total_att_array['in']+0).'</strong></p></td>
  <td class="att_in_header ar"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'late\')"><strong>'.($total_att_array['late']+0).'</strong></p></td>
  <td class="att_in_header ar"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'permission\')"><strong>'.($total_att_array['permission']+0).'</strong></p></td>
  <td class="att_out_header ar"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'out\')"><strong>'.($total_att_array['out']+0).'</strong></p></td>
  <td class="att_out_header ar"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'out late\')"><strong>'.($total_att_array['o_late']+0).'</strong></p></td>
  <td class="att_out_header ar"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'out permission\')"><strong>'.($total_att_array['o_permission']+0).'</strong></p></td>
  </tr>';


  $attendance_details[2].='<tr class="td_bottom_border" bgcolor="#F4F4F4">
  <td ><p class="class_name"> Total </p></td>
  <td style="text-align:right;"><p class="class_name" style="color:#666;"><strong>'.$total_att_array['total'].'</strong></p></td>
  <td class="att_work_header"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'working\')"><strong>'.$total_att_array['w'].'</strong></p></td>
  <td class="att_in_header ar"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'Forenoon Not Showing\')"><strong>'.($total_att_array['w']-($total_att_array['in']+$total_att_array['f_leave']+0)+0).'</strong></p></td>
  <td class="att_in_header ar"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'Forenoon Leave\')"><strong>'.($total_att_array['f_leave']+0).'</strong></p></td>
  <td class="att_in_header ar"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'Forenoon Leave Approval\')"><strong>'.($total_att_array['f_approve']+0).'</strong></p></td>
  <td class="att_out_header ar"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'Afternoon Not Showing\')"><strong>'.($total_att_array['w']-($total_att_array['out']+$total_att_array['a_leave']+0)+0).'</strong></p></td>
  <td class="att_out_header ar"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'Afternoon Leave\')"><strong>'.($total_att_array['a_leave']+0).'</strong></p></td>
  <td class="att_out_header ar"><p class="class_name cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'Afternoon Leave Approval\')"><strong>'.($total_att_array['a_approve']+0).'</strong></p></td>
  </tr>';

  $attendance_details[1].=' </table></div></section> </div>';
    $attendance_details[2].=' </table></div></section> </div>';

    $last_atime=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT log_timestamp FROM log_tb WHERE log_page='cron' AND log_operation='Sync' ORDER BY log_timestamp DESC LIMIT 0,1"));

  $attendance_details[0]='  <div class="col-sm-4 dashboard-container">
    <section class="panel">
    <div class="revenue-head">
        <span>
            <i class="icon-bar-chart"></i>
        </span>
        <h3>Staff Attendance</h3>
    </div>
    <div class="dashboard-panel no-padding">
    <div class="weather-bg">
        <div class="panel-body">
            <div class="row">
                <div class="col-xs-6">
                    Clock In
                    <div class="degree cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'in\')">
                        '.($total_att_array['in']).'
                    </div>
                </div>
                <div class="col-xs-6 border-left">
                  Clock Out
                    <div class="degree cinfo" onclick="callstaffatt(\'\',\''.$current_date.'\',\'out\')">
                        '.($total_att_array['out']).'
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="weather-category">
        <ul>
            <li>
                <span style="font-size:26px; line-height:50px;">of '.($total_att_array['w']+0).' | '.($total_att_array['la_total']+0).'</span>
                <small style="font-size:11px; color:#333; line-height:30px;"> <br> Last sync: '.date('d-m-Y h:i a',strtotime($last_atime[0])).'</small>
            </li>
        </ul>
    </footer>
     </div>
    </section>
  </div>';
return $attendance_details;
}

function staff_permission($current_date)
{
  $total_staff_count=0;
  $total_in_count=0;
  $total_out_count=0;
  include_once('staff_attendance.php');

  $attendance_details='
  <div class="col-sm-4 dashboard-container">
    <section class="panel">
        <div class="revenue-head">
            <span>
                <i class="icon-note"></i>
            </span>
            <h3>Staff Permission </h3>
        </div>
  <div class="dashboard-panel"><table width="283" cellpadding="0" cellspacing="0" class="table table-bordered staff_attendance">
  <tr class="td_head_color">
    <th width="40" rowspan="2">Cat.</th>
    <th width="30" rowspan="2" title="Total" class="att_work_header">#T</th>
    <th colspan="2" class="text-center att_in_header" height="10" >Personal</th>
    <th colspan="2" class="text-center att_out_header">Official</th>
    </tr>
    <tr class="td_head_color">
    <th width="20" height="10" title="Apply" class="att_in_header">A</th>
    <th width="20" title="Waiting for Approval" class="att_in_header">WA</th>
    <th width="20" title="Apply" class="att_out_header">A</th>
    <th width="20" title="Waiting for Approval" class="att_out_header">WA</th>
    </tr>';
    $category_wise_att=array();
    $total_att_array=array();
    $sql_c_academic="Select DISTINCT(B.id),B.category_sname from staff_profile_tb AS A INNER JOIN edu_setup_tb AS B ON A.job_category = B.id where A.del=1 AND (A.releaving_date > '$current_date' OR A.releaving_date='0000-00-00') AND B.category='Category'  AND B.category_name!='hostel'
    AND B.category_name!='Teaching Basic Science'
    AND B.category_name!='College Support' ORDER BY A.job_category ASC ";
    $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
    while(($row_c_academic=mysqli_fetch_array($result_c_academic))!=false)
    {
      $cid=$row_c_academic[0];
      $category_name=$row_c_academic[1];
      $category_wise_att=array();
    $sql_l=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.status, A.p_type FROM att_permission_request AS A INNER JOIN staff_profile_tb AS B ON A.staff_id=B.id WHERE A.del=1 AND DATE(A.from_date)='$current_date' AND A.status<=1 AND B.del=1 AND B.job_category='$cid' AND (B.releaving_date > '$current_date' OR B.releaving_date='0000-00-00')");
      while(($row_l=mysqli_fetch_array($sql_l))!=false)
      {
      if($row_l[1]){
      $category_wise_att[$row_l[1]]['apply']++;
      if($row_l[0]==0)
      $category_wise_att[$row_l[1]]['approve']++;
      }
      }
      $tapply=$category_wise_att['personal']['apply']+$category_wise_att['official']['apply']+0;
      $total_att_array['personal']['apply']+=$category_wise_att['personal']['apply'];
      $total_att_array['personal']['approve']+=$category_wise_att['personal']['approve'];
      $total_att_array['official']['apply']+=$category_wise_att['official']['apply'];
      $total_att_array['official']['approve']+=$category_wise_att['official']['approve'];
      $total_att_array['total']+=$tapply;

      $attendance_details.='<tr class="td_bottom_border">
      <td nowrap><p class="class_name" > '.$category_name.' </p></td><td class="att_work_body"><p class="class_name cinfo" onclick="callstaffpermission(\''.$cid.'\',\''.$current_date.'\',\'Personal & Official\')"><strong>'.$tapply.'</strong></p></td>
      <td class="att_in_body"><p class="class_name cinfo" onclick="callstaffpermission(\''.$cid.'\',\''.$current_date.'\',\'Personal\')"><strong>'.($category_wise_att['personal']['apply']+0).'</strong></p></td>
      <td class="att_in_body trans"><p class="class_name cinfo" onclick="callstaffpermission(\''.$cid.'\',\''.$current_date.'\',\'Personal Approve\')">'.($category_wise_att['personal']['approve']+0).'</p></td>
      <td class="att_out_body"><p class="class_name cinfo" onclick="callstaffpermission(\''.$cid.'\',\''.$current_date.'\',\'Official\')"><strong>'.($category_wise_att['official']['apply']+0).'</strong></p></td>
      <td class="att_out_body trans"><p class="class_name cinfo" onclick="callstaffpermission(\''.$cid.'\',\''.$current_date.'\',\'Official Approve\')">'.($category_wise_att['official']['approve']+0).'</p></td>
      </tr>';
    }

    $attendance_details.='<tr class="td_bottom_border" bgcolor="#F4F4F4">
    <td nowrap><p class="class_name" > Total </p></td>
    <td class="att_work_header"><p class="class_name cinfo" onclick="callstaffpermission(\'\',\''.$current_date.'\',\'Personal & Official\')"><strong>'.$total_att_array['total'].'</strong></p></td>
    <td class="att_in_header ar"><p class="class_name cinfo" onclick="callstaffpermission(\'\',\''.$current_date.'\',\'Personal\')"><strong>'.($total_att_array['personal']['apply']+0).'</strong></p></td>
    <td class="att_in_header ar"><p class="class_name cinfo" onclick="callstaffpermission(\'\',\''.$current_date.'\',\'Personal Approve\')">'.($total_att_array['personal']['approve']+0).'</p></td>
    <td class="att_out_header ar"><p class="class_name cinfo" onclick="callstaffpermission(\'\',\''.$current_date.'\',\'Official\')"><strong>'.($total_att_array['official']['apply']+0).'</strong></p></td>
    <td class="att_out_header ar"><p class="class_name cinfo" onclick="callstaffpermission(\'\',\''.$current_date.'\',\'Official Approve\')">'.($total_att_array['official']['approve']+0).'</p></td>
    </tr>
   </table></div></section> </div>';

return $attendance_details;
}

function student_academic($current_date,$academic_year_array,$course_name_ref,$option)
{


$title=$search_str='';
  if($option=='hostel')
    $title='Hostel';
  else if($option=='transport')
    $title='Transport';
  else if($option=='scholarship')
    $title='Scholarship';
  else if($option=='firstgraduate')
    $title='First Graduate';

if($title)
{
  $final_hostel_info='';
  $col_width=30;
  $a_year_1=substr($academic_year_array['P.G'],-4);
  $lg_cid='P.G';
  $t_acyear=sizeof($course_name_ref['ayear']['P.G']);
  if(sizeof($course_name_ref['ayear']['U.G'])>$t_acyear)
  {
    $lg_cid='U.G';
    $t_acyear=sizeof($course_name_ref['ayear']['U.G']);
  }


    $col_width=round(180/($t_acyear+1),0);
  $table_header='<tr class="td_head_color">
        <th width="80" ><p class="staff_period">Class</p></th>'.($option=='scholarship'?'<th width="30" ><p class="staff_period">#</p></th>':'').'
        <th width="'.$col_width.'"  align="center" ><p class="staff_period" >T</p></th>';
  for($cyear=0;$cyear<$t_acyear;$cyear++)
  {
    $a_year=$course_name_ref['ystr'][($cyear+1)];
    $table_header.='<th width="'.$col_width.'"  align="center" ><p class="staff_period" >'.substr($a_year,0,-3).'</p></th>';
  }
  $table_header.='</tr>';
  $year_wise_total=array();
  foreach($course_name_ref['course'] as $cname => $cinfo)
  {
     $academic_year_ref=$academic_year_array[$cname];
    $final_hostel_info_temp='';
    $dcount=0;
    $year_wise_total_temp=array();
    foreach($cinfo as $dname => $dinfo)
    {
      $dtemp_str='';
      $dtemp_str1=array();
      $total=0;
      $total1=array();
      $row_count=0;
      foreach($course_name_ref['ayear'][$cname] as $ayear)
      {
        if($option=='scholarship')
       {
         $result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$dname'  AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND B.del=1 AND B.academic_year='$academic_year_ref' AND B.current_year='$ayear' AND A.scholar_ship='1' AND A.caste_scholar_ship='scst'"));
         $scst_count=$result_stu[0]+0;
         $result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$dname'  AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND B.del=1 AND B.academic_year='$academic_year_ref' AND B.current_year='$ayear' AND A.scholar_ship='1' AND A.caste_scholar_ship='bc'"));
         $bc_count=$result_stu[0]+0;
         $result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$dname'  AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND B.del=1 AND B.academic_year='$academic_year_ref' AND B.current_year='$ayear' AND A.scholar_ship='1' AND A.caste_scholar_ship='mbc'"));
         $mbc_count=$result_stu[0]+0;

         $f_count=$scst_count+$bc_count+$mbc_count;

         $dtemp_str1[0].='<td style="text-align:right; padding-right:15px;" title="'.$academic_year_ref.'"><span class="cinfo"  onclick="callstudent1(\''.$dname.'\',\''.$ayear.'\',\''.$current_date.'\',\''.$option.'\',\'dind\',\'scst\')">'.$scst_count.'</span></td>';
         $dtemp_str1[1].='<td style="text-align:right; padding-right:15px;" title="'.$academic_year_ref.'"><span class="cinfo"  onclick="callstudent1(\''.$dname.'\',\''.$ayear.'\',\''.$current_date.'\',\''.$option.'\',\'dind\',\'bc\')">'.$bc_count.'</span></td>';
         $dtemp_str1[2].='<td style="text-align:right; padding-right:15px;" title="'.$academic_year_ref.'"><span class="cinfo" onclick="callstudent1(\''.$dname.'\',\''.$ayear.'\',\''.$current_date.'\',\''.$option.'\',\'dind\',\'mbc\')">'.$mbc_count.'</span></td>';

         $dtemp_str.='<td style="text-align:right; padding-right:15px;" title="'.$academic_year_ref.'"><p class="class_name cinfo"  onclick="callstudent1(\''.$dname.'\',\''.$ayear.'\',\''.$current_date.'\',\''.$option.'\',\'dind\',\'\')">'.$f_count.'</p></td>';
         $year_wise_total_temp[$row_count]+=$f_count;
         $total+=$f_count;
         $row_count++;
         $total1[0]+=$scst_count;
         $total1[1]+=$bc_count;
         $total1[2]+=$mbc_count;



       }
       else {


        if($option=='hostel')
        {
          $result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id INNER JOIN student_hostel_tb AS C ON A.id=C.s_id WHERE A.del=1 AND A.course_id='$dname' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND B.del=1 AND B.academic_year='$academic_year_ref' AND B.current_year='$ayear' AND C.del=1 AND (C.to_month='0000-00-00' OR C.to_month>'$current_date')"));
          $f_count=$result_stu[0]+0;
        }
        else if($option=='transport')
        {
          $result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id INNER JOIN student_transport_tb AS C ON A.id=C.s_id WHERE A.del=1 AND A.course_id='$dname' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND B.del=1 AND B.academic_year='$academic_year_ref' AND B.current_year='$ayear' AND C.del=1 AND (C.to_month='0000-00-00' OR C.to_month>'$current_date')"));
          $f_count=$result_stu[0]+0;
        }
        else if($option=='firstgraduate')
        {
          $result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$dname'  AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND B.del=1 AND B.academic_year='$academic_year_ref' AND B.current_year='$ayear' AND A.first_graduate='1'"));
          $f_count=$result_stu[0]+0;
        }

        $dtemp_str.='<td style="text-align:right; padding-right:15px;" title="'.$academic_year_ref.'"><p class="class_name cinfo"  onclick="callstudent1(\''.$dname.'\',\''.$ayear.'\',\''.$current_date.'\',\''.$option.'\',\'dind\',\'\')">'.$f_count.'</p></td>';
        $year_wise_total_temp[$row_count]+=$f_count;
        $total+=$f_count;
        $row_count++;
        }
      }
      for($cyear=$row_count;$cyear<$t_acyear;$cyear++)
      {
        if($option=='scholarship')
        {
          $dtemp_str1[0].='<td    style="text-align:right; padding-right:15px;" >-</td>';
          $dtemp_str1[1].='<td    style="text-align:right; padding-right:15px;" >-</td>';
          $dtemp_str1[2].='<td    style="text-align:right; padding-right:15px;" >-</td>';
        }

          $dtemp_str.='<td    style="text-align:right; padding-right:15px;" ><p class="class_name cinfo">-</p></td>';
      }

        $final_hostel_info_temp.='<tr class="td_bottom_border">
        <td '.($dtemp_str1[0]?'rowspan="4"':'').'><p class="class_name" style="padding-left:10px;" >'.$course_name_ref['degree'][$dname]['name'].'</p></td>
        '.($dtemp_str1[0]?'<td></td>':'').'
        <td  style="text-align:right; padding-right:15px;"><p class="class_name cinfo"  onclick="callstudent1(\''.$dname.'\',\'\',\''.$current_date.'\',\''.$option.'\',\'dcmb\',\'\')">'.$total.'</p></td>'.$dtemp_str.'</tr>
        ';
        if($dtemp_str1[0])
        {
          $final_hostel_info_temp.='<tr>
          <td><small>SC/ST</small></td>
          <td style="text-align:right; padding-right:15px; height:20px;"><span class="cinfo"  onclick="callstudent1(\''.$dname.'\',\'\',\''.$current_date.'\',\''.$option.'\',\'dcmb\',\'scst\')">'.$total1[0].'</span></td>'.$dtemp_str1[0].'</tr>
          <tr>
          <td><small>BC</small></td>
          <td style="text-align:right; padding-right:15px; height:20px;"><span class="cinfo"  onclick="callstudent1(\''.$dname.'\',\'\',\''.$current_date.'\',\''.$option.'\',\'dcmb\',\'bc\')">'.$total1[1].'</span></td>'.$dtemp_str1[1].'</tr>
          <tr>
          <td ><small>MBC</small></td>
          <td style="text-align:right; padding-right:15px; height:20px;"><span class="cinfo"  onclick="callstudent1(\''.$dname.'\',\'\',\''.$current_date.'\',\''.$option.'\',\'dcmb\',\'mbc\')">'.$total1[2].'</span></td>'.$dtemp_str1[2].'</tr>
          ';
        }
        $dcount++;
    }

    $dtemp_str='';
    $total=0;
    $row_count=0;
    foreach($course_name_ref['ayear'][$cname] as $ayear)
    {
      $dtemp_str.='<td   style="text-align:right; padding-right:15px;"><p class="class_name "  onclick="callstudent1(\''.$cname.'\',\''.$ayear.'\',\''.$current_date.'\',\''.$option.'\',\'cind\',\'\')"><strong>'.$year_wise_total_temp[$row_count].'</strong></p></td>';
      $year_wise_total[$row_count]+=$year_wise_total_temp[$row_count];
      $total+=$year_wise_total_temp[$row_count];
      $row_count++;
    }

    for($cyear=$row_count;$cyear<$t_acyear;$cyear++)
    {
        $dtemp_str.='<td    style="text-align:right; padding-right:15px;" ><p class="class_name cinfo">-</p></td>';
    }
    if($dcount>1)
      $final_hostel_info.='<tr class="td_bottom_border" bgcolor="#F0F0F0">
      <td '.($option=='scholarship'?"colspan='2'":'').'><p class="class_name" style="padding-left:10px;"><strong>'.$cname.'</strong></p></td><td width="'.$col_width.'"  style="text-align:right; padding-right:15px;"><p class="class_name "  onclick="callstudent1(\''.$cname.'\',\'\',\''.$current_date.'\',\''.$option.'\',\'ccmb\',\'\')"><strong>'.$total.'</strong></p></td>'.$dtemp_str.'</tr>'.$final_hostel_info_temp;
    else
    $final_hostel_info.=$final_hostel_info_temp;
  }


  $dtemp_str='';
  $total=0;
  $row_count=0;
  foreach($course_name_ref['ayear'][$lg_cid] as $ayear)
  {
    $dtemp_str.='<td width="'.$col_width.'"  style="text-align:right; padding-right:15px;"><p class="class_name "  onclick="callstudent1(\'\',\''.$ayear.'\',\''.$current_date.'\',\''.$option.'\',\'oind\',\'\')"><strong>'.$year_wise_total[$row_count].'</strong></p></td>';
    $total+=$year_wise_total[$row_count];
    $row_count++;
  }

    $final_hostel_info='<tr class="td_bottom_border" bgcolor="#F4F4F4">
    <td '.($option=='scholarship'?"colspan='2'":'').'><p class="class_name" style="padding-left:10px;"><strong>Total</strong></p></td><td width="'.$col_width.'"  style="text-align:right; padding-right:15px;"><p class="class_name "  onclick="callstudent1(\'\',\'\',\''.$current_date.'\',\''.$option.'\',\'ccmb\',\'\')"><strong>'.$total.'</strong></p></td>'.$dtemp_str.'</tr>'.$final_hostel_info;


  $final_course_details='
  <div class="col-sm-4 dashboard-container">
    <section class="panel">
    <div class="revenue-head">
        <span>
            <i class="icon-bar-chart"></i>
        </span>
        <h3>'.$title.'</h3>
        <span class="rev-combo pull-right">
          '.($total).'
        </span>
    </div>
  <div class="dashboard-panel"><table width="283" cellpadding="0" cellspacing="0" class="table table-bordered">
   '.$table_header.'
          '.$final_hostel_info.' </table></div></section>
  </div>';
}

return $final_course_details;
}
