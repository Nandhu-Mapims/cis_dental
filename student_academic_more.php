<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
include_once('widget.php');
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
if($_SERVER['REQUEST_METHOD']=='GET')
{
$search_str=$_GET['search_str'];
$flag=$_GET['flag'];

if($flag==1)
{
echo searchByRollNo($search_str, 1,  $student_id);
}
else if($flag==2)
{
echo searchByRollNo($search_str, 2,  $student_id);
}
else if($flag==3)
{
echo searchByRollNo($search_str, 3,  $student_id);
}
else if($flag==4)
{
$s_id=$_GET['sid'];
$sql_sub="SELECT A.id,  B.course_name FROM student_profile_tb AS A INNER JOIN basic_setup_course_tb AS B ON A.course_id=B.id WHERE A.del=1  AND A.id='$s_id' AND B.id";
$result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
while(($row_section=mysqli_fetch_array($result_sub))!=false)
{
$s_id=$row_section[0];
$course_name=$row_section[1];
$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
$academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
$academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year'];
$student_subject_details=call_student_details($s_id,$academic_year_array[$course_name]);
}
if($student_subject_details=='')
$student_subject_details="<p class='wrong'>No details found...</p>";
echo $student_subject_details;
}
}

function searchByRollNo($search_input, $soption, $student_id)
{
  $sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
  $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
  $row_c_academic=mysqli_fetch_array($result_c_academic);
  $academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
  $academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
  $academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year'];
    
  $course_name_array=array();
  $course_type_array=array();
  $sql_course='SELECT id, course_name FROM basic_setup_course_tb WHERE  del=1   ORDER BY c_order ASC';
  $result_course=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_course);
  while(($row_course=mysqli_fetch_array($result_course))!=false)
  {
  $course_ref_id=$row_course['id'];
  $course_name_ref=$row_course['course_name'];
  $course_name_array[$course_ref_id]=$academic_year_array[$course_name_ref];
  $course_type_array[$course_ref_id]=$course_name_ref;
  }

  $sql_sub='';
  if($soption==1 && $search_input)
  {
  $search_input_temp=explode(',',$search_input);
  for($i=0;$i<sizeof($search_input_temp);$i++)
  {
  $search_input_temp[$i]=trim($search_input_temp[$i]);
  if($search_input_temp[$i]!='')
  {
  $search_input_list.= ' register_no="'.$search_input_temp[$i].'" OR';
  }
  }
  if($search_input_list)
  {
  $search_input_list=substr($search_input_list,0,-2);
  $search_input_list=" AND ( $search_input_list ) ";
  $sql_sub="SELECT id, academic_year, register_no, student_name, student_initial, course_id FROM student_profile_tb WHERE del=1  $search_input_list ORDER BY student_name ASC, student_initial ASC";
  }
  }
  else if($soption==2 && $search_input)
  {
    $ref_search_course_temp=explode('___',$search_input);
    $search_course=$ref_search_course_temp[0];
    $s_admission_year=$ref_search_course_temp[1];
    $s_admission_batch=$ref_search_course_temp[2];
      
    $academic_year_ref=$course_name_array[$search_course][$s_admission_batch];
    if($search_course && $s_admission_year &&  $s_admission_batch)
    {

      $sql_sub="SELECT A.id, A.academic_year, A.register_no, A.student_name, A.student_initial, A.course_id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND B.del=1 AND A.course_id='$search_course' AND B.course_id='$search_course' AND B.academic_year='$academic_year_ref' AND B.academic_batch='$s_admission_batch'  AND B.current_year='$s_admission_year' ORDER BY   A.student_name ASC, A.student_initial ASC";

    }
  }
  else if($soption==3 && $search_input)
  {
    $ref_search_course_temp=explode('___',$search_input);
    $search_course=$ref_search_course_temp[0];
    $s_admission_year=$ref_search_course_temp[1];
    if($search_course && $s_admission_year)
    {
      $sql_sub="SELECT id, academic_year, register_no, student_name, student_initial, course_id FROM student_profile_tb WHERE del=1 AND course_id='$search_course' AND academic_year='$s_admission_year' ORDER BY   student_name ASC, student_initial ASC";
    }
  }

  $student_subject_details='';
  if($sql_sub)
  {
  $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
  $counter=0;
  while(($row_section=mysqli_fetch_array($result_sub))!=false)
    {
        $s_id=$row_section[0];
  			$academic_year=$row_section[1];
  			$register_no=$row_section[2];
  			$student_name=$row_section[3];
  			$student_initial=$row_section[4];
  			$course_id=$row_section[5];
  			$student_name=stripslashes($student_name);
  			$student_initial=stripslashes($student_initial);
        $st_color=''; 
        $pcheck=checkstudentacademic($s_id,$course_name_array[$course_id],$course_type_array[$course_id]);
        if($soption!=3 || ($pcheck!='' && $soption==3))
        {
  			if(($counter==0 && $student_id=='') || ($student_id==$s_id))
  			{
  			$student_subject_details=call_student_details($s_id,$course_name_array[$course_id]);
        $st_color=' style="color:#7AB12C;"';
  			}
  			$subject_details.='<button type="button" onclick="getStudent(\''.$s_id.'\')" id="st_'.$s_id.'" class="btn_result" '.$st_color.'>'.$register_no.' - '.trim($student_name.' '.$student_initial).checkstudentacademic($s_id,$course_name_array[$course_id],$course_type_array[$course_id]).'</button>';
  			$counter++;
      }
    }
  }

  if($student_subject_details=='')
  $student_subject_details="<p class='text-danger'>No details found...</p>";
  return $subject_details."^^^^^".$student_subject_details;
}

function checkstudentacademic($s_id,$academic_year_ref, $ctype)
{
  if($ctype!="U.G") return;
    
  $a_search_str=array();
  if($academic_year_ref['regular'] && $academic_year_ref['additional'])
  {
    $a_search_str[0]=" AND  ((B.academic_year='".$academic_year_ref['regular']."' AND  B.academic_batch='regular') OR (B.academic_year='".$academic_year_ref['additional']."' AND  B.academic_batch='additional'))";
    $a_search_str[1]=" AND  ((B.academic_year!='".$academic_year_ref['regular']."' AND  B.academic_batch!='regular') OR (B.academic_year!='".$academic_year_ref['additional']."' AND  B.academic_batch!='additional'))";
  } 
  else
  {
    $a_search_str[0]=" AND B.academic_year='".$academic_year_ref['regular']."' AND  B.academic_batch='regular' ";
    $a_search_str[1]=" AND B.academic_year!='".$academic_year_ref['regular']."' AND  B.academic_batch!='regular' ";
  }
          
  $sql_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND B.del=1 AND A.id='$s_id'  ".$a_search_str[0]))+0;
  if($sql_count==0)
  {
    $sql_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id INNER JOIN basic_setup_course_tb AS C ON A.course_id=C.id AND B.current_year=C.course_duration WHERE A.del=1 AND B.del=1 AND A.id='$s_id' ".$a_search_str[1]." AND C.del=1 AND C.course_name='U.G'"))+0;
    if($sql_count==0)
    return "*";
    else
    return "";
  }
  else
  return "";
}
function call_student_details($s_id,$academic_year_ref)
{
$sql_stu="SELECT * FROM student_profile_tb WHERE del=1 and id='$s_id' ";
$result_stu=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_stu);

if(mysqli_num_rows($result_stu)>0)
{
  $row_stu=mysqli_fetch_array($result_stu);
  $u_sid=$row_stu['id'];
  $u_admission_no=$row_stu['admission_no'];
  $u_admission_date=$row_stu['admission_date'];
  $u_academic_year=$row_stu['academic_year'];
  $u_admission_source=$row_stu['admission_source'];
  $u_course_id=$row_stu['course_id'];
  $u_uregister_no=$row_stu['uregister_no'];
  $u_register_no=$row_stu['register_no'];
  $u_student_photo =$row_stu['student_photo'];
  $u_student_name=$row_stu['student_name'];
  $u_student_initial=$row_stu['student_initial'];
    
    if($academic_year_ref['regular'] && $academic_year_ref['additional']) 
   {
    $a_search_str[0]=" AND  ((academic_year='".$academic_year_ref['regular']."' AND  academic_batch='regular') OR (academic_year='".$academic_year_ref['additional']."' AND  academic_batch='additional'))";
    $a_search_str[1]=" AND  ((academic_year!='".$academic_year_ref['regular']."' AND  academic_batch!='regular') OR (academic_year!='".$academic_year_ref['additional']."' AND  academic_batch!='additional'))";
  } 
  else
  {
    $a_search_str[0]=" AND academic_year='".$academic_year_ref['regular']."' AND  academic_batch='regular' ";
    $a_search_str[1]=" AND academic_year!='".$academic_year_ref['regular']."' AND  academic_batch!='regular' ";
  }
    

  $sql_ac=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM student_academic_tb WHERE del=1 AND  s_id='$s_id'  AND course_id='$u_course_id' ".$a_search_str[0]." ORDER BY academic_year DESC, academic_batch DESC");
  $row_ac=mysqli_fetch_array($sql_ac);
  $ua_id =$row_ac['id'];
  $ua_current_year=$row_ac['current_year'];
  $ua_student_activity=$row_ac['student_activity'];
  $ua_student_boarding=$row_ac['student_boarding'];
  $ua_student_transport=$row_ac['student_transport'];
  $ua_academic_type=$row_ac['academic_type'];
    
  $ua_academic_year=$row_ac['academic_year'];
  $ua_academic_batch=$row_ac['academic_batch'];
  $u_student_activity=explode(',', $ua_student_activity);
 

  $hd_input_value='
  <input type="hidden" name="student_id" value="'.$u_sid.'"/>
  <input type="hidden" name="aid" value="'.$ua_id.'"/>
  <input type="hidden" name="ac_course" value="'.$u_course_id.'"/>
  <input type="hidden" name="acd_year" value="'.$ua_academic_year.'"/>
  <input type="hidden" name="acd_batch" value="'.$ua_academic_batch.'"/>
  <input type="hidden" name="acd_reg_no" value="'.$u_register_no.'"/>
  ';


  $sql_course=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT degree_name, department_name, course_duration FROM basic_setup_course_tb WHERE  del=1 AND id="'.$u_course_id.'"');
  $row_course=mysqli_fetch_array($sql_course);
  $degree_name=$row_course['degree_name'];
  $department_name=$row_course['department_name'];
  $course_duration=$row_course['course_duration'];
  $course_name_ref=$row_course['course_name'];
  $degree_name=stripslashes($degree_name);
  $department_name=stripslashes($department_name);
  if(trim($department_name)!='' && trim($department_name)!='-')
  $department_name=' - '.$department_name;
  else
  $department_name='';
  $u_course_name=$degree_name.$department_name;


  $path1="student_idcard/".$u_register_no.".png";
  if(file_exists($path1))
  $student_photo_link="<img src='$path1' width=80 height=100 />";
  $ua_from_year=0;
  $ua_to_year=0;
  if($ua_current_year=='')
  {
    $prev_acyear=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT current_year, academic_year, academic_type FROM student_academic_tb WHERE del=1 AND  s_id='$s_id'  AND course_id='$u_course_id' ".$a_search_str[1]." ORDER BY academic_year DESC, academic_batch DESC, current_year DESC"));
    $ua_previous_academic_year=$prev_acyear['academic_year'];
    $ua_academic_batch=$prev_acyear['academic_batch'];
    $ua_academic_type=$prev_acyear['academic_type'];
    if($ua_previous_academic_year){
    if(substr($ua_previous_academic_year,0,4)<substr($academic_year_ref,0,4))
    {
        $ua_previous_year=$prev_acyear['current_year']+0;
        $ua_from_year=$ua_previous_year;
        $ua_to_year=$ua_previous_year+1;
    }
    else
    {
      $ua_from_year=1;
      $ua_to_year=$course_duration;
    }
    }
  }
  else {
    $ua_from_year=$ua_current_year-1;
    $ua_to_year=$ua_current_year;
  }



  for($i=$ua_from_year;$i<=($ua_to_year);$i++)
  {
    if($i>0){
  $ac_year=convertNYear($i,$course_name_ref);
  if($ua_current_year==$i)
  $current_year_str.='<label><input name="current_year" id="current_year" type="radio" value="'.$i.'" checked="checked"> &nbsp; '.$ac_year.' &nbsp; </label>';
  else
  $current_year_str.='<label><input name="current_year" id="current_year" type="radio" value="'.$i.'"  > &nbsp; '.$ac_year.' &nbsp; </label>';}
  }

    
   
   
    $ac_year_checkbox='<label>
    <input type="radio" name="a_year_batch" value="'.$academic_year_ref['regular'].'___regular" checked/> '.$academic_year_ref['regular'].' (Regular) </label>';
    
    if($academic_year_ref['additional'] && $ua_academic_batch=='additional')
    {
         $ac_year_checkbox='<label>
        <input type="radio" name="a_year_batch" value="'.$academic_year_ref['regular'].'___regular" /> '.$academic_year_ref['regular'].' (Regular) </label> 
        <label>
        <input type="radio" name="a_year_batch" value="'.$academic_year_ref['additional'].'___additional" checked/> '.$academic_year_ref['additional'].' (Additional) </label>';
    }
    else if($academic_year_ref['additional'])
    {
        $ac_year_checkbox.='<label>
        <input type="radio" name="a_year_batch" value="'.$academic_year_ref['additional'].'___additional"/> '.$academic_year_ref['additional'].' (Additional) </label>';
    }



  ////////////////////////////////Admission //////////////////////////////
  $final_student_profile='  <div class="row"><div class="col-sm-12 student_container2">
'.$hd_input_value.'
<section class="panel">
  <header class="panel-heading">
  Student
  </header>
  <div class="row col-sm-12">
  <div class="form">
     <div class="col-sm-6">
     <div class="form-group ">
    <label class="control-label col-sm-4">
      Name
    </label>
    <div class="col-sm-7">
       '.$u_student_name.' '.$u_student_initial.'
    </div>
    </div>

    <div class="form-group ">
    <label class="control-label col-sm-4">
      Roll No
    </label>
    <div class="col-sm-7">
      '.$u_register_no.'
    </div>
    </div>

    <div class="form-group ">
    <label  class="control-label col-sm-4">
      Course <br><br>
    </label>
    <div class="col-sm-8">'.$u_academic_year.' | '.$u_course_name.' </div>
    </div>
    </div>



    <div class="col-sm-6 text-center">
      '.$student_photo_link.'

    </div>
        </div>

  </div>
  </section>
  </div></div>';

   ////////////////////////////////Register //////////////////////////////
  $final_student_profile.='<div class="row"><div class="col-sm-6 student_container">
  <section class="panel">
  <header class="panel-heading">
  Academic
  </header>
    <div class="col-sm-12">
  <div class="form">


  <div class="form-group ">
  <label   class="control-label col-sm-4">
      Academic Year
  </label>
  <div class="col-sm-7">
    '.$ac_year_checkbox.'  
  </div>
  </div>

  <div class="form-group ">
  <label   class="control-label col-sm-4">
      Current Year
  </label>
  <div class="col-sm-7">
    '.$current_year_str.'
  </div>
  </div>
  <div class="form-group ">
    <label for="academic_type" class="control-label col-sm-4">
    Academic  Type
    </label>
    <div class="col-sm-7">';
    $g1=$g2=$g3='';
    if(strtolower($ua_academic_type)=='break')
    $g3=' checked ';
    else if(strtolower($ua_academic_type)=='additional')
    $g2=' checked ';
    else
    $g1=' checked ';

    $final_student_profile.='

    <label title="Regular">    <input name="academic_type" type="radio" value="Regular" '.$g1.' /> &nbsp; Reg. &nbsp;</label>
    <label title="Additional">  <input name="academic_type" type="radio" value="Additional" '.$g2.' /> &nbsp; Add. &nbsp;</label>
     <label title="Break">  <input name="academic_type" type="radio" value="Break" '.$g3.' /> &nbsp; Break &nbsp;</label>

  </div>
  </div>
<!--
  <div class="form-group ">
  <label for="student_boarding" class="control-label col-sm-4">
    Hostel
  </label>
  <div class="col-sm-7">
    <label>  <input name="student_boarding" id="student_boarding" type="checkbox" value="1" '.($ua_student_boarding==1?"checked":"").' />
  Yes</label>
  </div>
  </div> -->

  <div class="form-group ">
    <label for="student_transport" class="control-label col-sm-4">
      Transport
    </label>
    <div class="col-sm-7">
      <label>  <input name="student_transport" id="student_transport" type="checkbox" value="1" '.($ua_student_transport==1?"checked":"").' />
    Yes</label>
  </div>
  </div>


  </div>
  </div>
  </section>
  </div>

  <div class="col-sm-6 student_container">
  <section class="panel">
  <header class="panel-heading">
  Activities
  </header>
    <div class="col-sm-12">
  <div class="form">';
  $sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  master_setup WHERE category="Activity"  AND del!=0 ORDER BY category_order ASC');
  $act=0;
  while(($row_section=mysqli_fetch_array($sql_section))!=false)
  {
  $s_id=$row_section['id'];
  $category_name=$row_section['category_name'];
  $category_sname=$row_section['category_sname'];

  if($act%2==0)
  $bgc=' class="inner_content_bg2" ';
  else
  $bgc='';
  $act++;
  $ckd='';
  if(in_array($s_id,$u_student_activity)==true)
  $ckd='checked';
  $final_student_profile.='<div class="form-group ">
<label   class="control-label col-sm-6">
    '.$category_name.'
</label>
<div class="col-sm-4">
  <label><input name="activity[]" type="checkbox" id="activity[]" value="'.$s_id.'" '.$ckd.'/> Yes </label>
</div>
</div> ';
  }


    $final_student_profile.='


  </div>
  </div>
  </section>
  </div>
  </div>

  <div class="row">

    <div class="col-sm-12">
    <section class="panel">  <div class="form">
      <div class="form-group ">
    <div class="col-sm-offset-2 col-sm-10 padding-tb15">
          <button class="btn btn-lg btn-danger" name="Submit" type="submit" value="Update">Save</button>
          <input type="hidden" name="form_reset" value="'.date('His').rand(0000,1111).'" />
    </div>  </div>  </div>
    </section>
    </div>
  </div>

  ';


return  $final_student_profile;



}



return  '';
}








?>
