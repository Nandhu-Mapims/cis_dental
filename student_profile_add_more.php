<?
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
include('config.php');
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
if($_SERVER['REQUEST_METHOD']=='GET')
{
$a_year_temp=$_GET['a_year'];
$course_name=$_GET['course_name'];
$flag=$_GET['flag'];

if($flag==1)
{
$a_year_temp1=explode('-',$a_year_temp);
$a_year_1=$a_year_temp1[0];





 $section_details='<select name="degree_name" id="degree_name" class="form-control" ><option value="">--Select one--</option>';
 $sql_section='SELECT * FROM basic_setup_course_tb WHERE year_of_start<="'.$a_year_1.'"   AND course_name="'.$course_name.'"   AND del=1 ORDER BY c_order ASC';
   $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);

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
else if($flag==2)
{
  $s_location=$_GET['s_location'];
  $t_sql="select * from transport_tb where del=1 AND id='$s_location'";
  $t_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $t_sql);
  $t_location='<select name="t_stopping" id="t_stopping" class="input" style="width:80px;" ><option value="">--Stop--</option>';
  $t_location_details='';
  while(($t_row=mysqli_fetch_array($t_result)))
  {
  $t_s_name=$t_row['stoping_details'];
  $t_s_count=$t_row['trip_count'];

  $t_s_name=stripslashes($t_s_name);
  $t_s_name=$t_s_name.",";
  $temp_stops=explode(',',$t_s_name);

  for($i=0;$i<sizeof($temp_stops);$i++)
  {
  $location_check=','.$temp_stops[$i].",";

  if(!stristr($t_location_details,$location_check))
  {
  $t_location.='<option value="'.$temp_stops[$i].'">'.$temp_stops[$i].'</option>';
  $t_location_details.=','.$temp_stops[$i].',';
  }
  }
  }
  $t_location.='</select>';
  $trip_details='<select name="t_trip" id="t_trip" class="input" style="width:80px;"><option value="1">--Trip--</option>';
  for($t=1;$t<=$t_s_count;$t++)
  {
  $trip_details.='<option value="'.$t.'">'.$t.'</option>';
  }
  $trip_details.='</select>';

    echo  $t_location."^^^".$trip_details;


}
else if($flag==3)
{
$block_no=$_GET['block_no'];
$t_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $t_sql);
$t_location='<select name="h_room_no" id="h_room_no" class="input" style="width:80px;" ><option value="">--Room no--</option>';
if($block_no && is_numeric($block_no)){
$room_query="SELECT * FROM hostel_rooms_tb  where  del =1 AND block_id='$block_no' ORDER BY room_id ASC" ;
$room_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $room_query);
while(($room_rows = mysqli_fetch_array($room_result)) != false)
{
$rmid = $room_rows['id'];
$room_id = $room_rows['room_id'];
$room_name = $room_rows['room_name'];
$t_location.='<option value="'.$rmid.'">'.trim(($room_id?$room_id.":":"").' '.$room_name).'</option>';
}}
$t_location.='</select>';
echo  $t_location."^^^ ";
}
}

?>
