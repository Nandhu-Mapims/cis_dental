<?
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=="GET")
{

$flag=$_GET['flag'];
$a_year=$_GET['a_year'];
if($flag==1)
{
$r_id=$_GET['id'];
$admission_number_temp=$_GET['admission_number'];
$admission_number_temp=trim($admission_number_temp);
$admission_number=explode(',',$admission_number_temp);
$student_name_list='';
for($i=0;$i<sizeof($admission_number);$i++)
{
$admission_number[$i]=trim($admission_number[$i]);
if($admission_number[$i]!='')
{
$sql_academic_details="select  A.student_name, A.student_initial, A.academic_year, B.degree_name, B.department_short_name  from student_profile_tb as A inner join basic_setup_course_tb as B on A.course_id=B.id  where A.register_no='$admission_number[$i]' AND B.del=1 AND B.del=1 ";
$result_academic_details=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_academic_details);
if(mysqli_num_rows($result_academic_details)>0)
{
$row_academic_details=mysqli_fetch_array($result_academic_details);
$student_name=$row_academic_details[0];
$student_initial=$row_academic_details[1];
$student_acyear=$row_academic_details[2];
$student_degree=$row_academic_details[3];
$student_dept=$row_academic_details[4];


if($student_name!='')
$student_name_list.=stripslashes(ucwords($student_name)).' '.$student_initial.' ('.$student_degree.(trim($student_dept)?'-'.$student_dept:'').', '.substr($student_acyear,2,3).substr($student_acyear,7,2)."),\n";
}
else
{
$sql = "SELECT * FROM staff_profile_tb where staff_id = '$admission_number[$i]' AND del=1";
$result = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
$rows=mysqli_fetch_array($result);
$s_name=$rows['staff_name'];
$s_initial=$rows['staff_initial'];
if($s_name!='')
$student_name_list.=stripslashes(ucwords($s_name)).' '.$s_initial."(Staff),\n";
else
$error_message.=$admission_number[$i]." is an invalid admission number...<br>";
}

}
}
if($error_message!='')
$error_message="<p class='wrong'>".$error_message."</p>";

echo $r_id."^".$student_name_list."^".$error_message;

}
else if($flag==2)
{
$r_id=$_GET['id'];
$admission_number_temp=$_GET['admission_number'];
$admission_number_check_temp=$_GET['admission_number_check'];

$admission_number_check_temp=trim($admission_number_check_temp);
$admission_number_check=explode(',',$admission_number_check_temp);


$admission_number_temp=trim($admission_number_temp);
$admission_number=explode(',',$admission_number_temp);
$student_name_list='';
for($i=0;$i<sizeof($admission_number);$i++)
{
$admission_number[$i]=trim($admission_number[$i]);
$admission_number_check[$i]=trim($admission_number_check[$i]);
$allow_flag=0;
for($j=0;$j<sizeof($admission_number_check);$j++)
{
if($admission_number[$i]==$admission_number_check[$j])
{
$allow_flag=1;
}
}
if($admission_number[$i]!='' && $allow_flag==1)
{
$sql_academic_details="select  A.student_name, A.student_initial, A.academic_year, B.degree_name, B.department_short_name  from student_profile_tb as A inner join basic_setup_course_tb as B on A.course_id=B.id  where A.register_no='$admission_number[$i]' AND B.del=1 AND B.del=1 ";
$result_academic_details=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_academic_details);
if(mysqli_num_rows($result_academic_details)>0)
{
$row_academic_details=mysqli_fetch_array($result_academic_details);
$student_name=$row_academic_details[0];
$student_initial=$row_academic_details[1];
$student_acyear=$row_academic_details[2];
$student_degree=$row_academic_details[3];
$student_dept=$row_academic_details[4];
 

if($student_name!='')
$student_name_list.=stripslashes(ucwords($student_name)).' '.$student_initial.' ('.$student_degree.(trim($student_dept)?'-'.$student_dept:'').', '.substr($student_acyear,2,3).substr($student_acyear,7,2)."),\n";
}
else
{
$sql = "SELECT * FROM staff_profile_tb where staff_id = '$admission_number[$i]' AND del=1";
$result = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
$rows=mysqli_fetch_array($result);
$s_name=$rows['staff_name'];
$s_initial=$rows['staff_initial'];
if($s_name!='')
$student_name_list.=stripslashes(ucwords($s_name)).' '.$s_initial."(Staff),\n";
else
$error_message_1.=$admission_number[$i]." is an invalid admission number...<br>";
}

}
else if($allow_flag==0 && $admission_number[$i]!='')
{
$error_message.=$admission_number[$i]." not added participated list...<br>";
}
}
if($error_message!='')
$error_message="<p class='wrong'>".$error_message."</p>";
if($error_message_1!='')
$error_message_1="<p class='wrong'>".$error_message_1."</p>";

echo $r_id."^".$student_name_list."^".$error_message.$error_message_1;

}
}
?>
