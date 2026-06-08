<?PHP

if($_SERVER['REQUEST_METHOD']=="GET")
{
$a_year_temp=$_GET['a_year'];
$course_name=$_GET['course_name'];
$a_class=$_GET['a_class'];
$flag=$_GET['flag'];

if($flag==1)
{
$host="localhost"; // Host name
$username_db="apdchedu_cisapp"; // mysqli username
$password_db="Qw4)u[cdgTSE"; // mysqli password
$db_name="apdchedu_cisapp"; // Database name 
($GLOBALS["__CIS_MYSQLI"] = mysqli_connect($host,  $username_db,  $password_db))or die("cannot connect to server");
mysqli_select_db($GLOBALS["__CIS_MYSQLI"], $db_name)or die("cannot select DB");

$a_year_temp1=explode('-',$a_year_temp);
$a_year_1=$a_year_temp1[0];

 $section_details='<select name="a_class" id="a_class" class="input" ><option value="">--Select one--</option>';
 $sql_section='SELECT * FROM basic_setup_course_tb WHERE year_of_start<="'.$a_year_1.'"   AND course_name="'.$course_name.'"   AND del=1 ORDER BY c_order ASC';
//  echo $sql_section;
   $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_section);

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

		$section_details.='<option value="'.$c_id.'">'.$degree_name.$department_name.' | '.$full_part_time.' ('.$course_duration.' Years)</option>';

	   }
	   $section_details.='</select>';



echo $section_details;
	
}

}
?>
