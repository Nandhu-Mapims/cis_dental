<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
ini_set('max_execution_time', 5 );
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
$form_reset=$_POST['form_reset'];
if($_SESSION['check_form_submit']!=$form_reset)
{
$_SESSION['check_form_submit']=$form_reset;
if($_POST['Submit']=='Update')
{
	$present_list=$_POST['present_list'];
	$att_course_id=$_POST['att_course_id'];
	$att_c_year=$_POST['att_c_year'];
    $att_a_type=$_POST['att_a_type'];
	$att_a_year=$_POST['att_a_year'];
	$attendance_date=$_POST['attendance_date'];
	$att_period=$_POST['att_period'];
	if($attendance_date)
	{
	$attendance_date=date('Y-m-d',strtotime($attendance_date));
	$update_log_details=$attendance_date;
	$course_id_str='';
	$cid_tmp=array();
	for($c=0;$c<sizeof($att_course_id);$c++)
	{
        $cstr=$att_course_id[$c].'__'.$att_a_type[$c];
        if(in_array($cstr,$cid_tmp)==false){
           $cid_tmp[]=$cstr; 
           $course_id_str.=" (course_id='".$att_course_id[$c]."' AND academic_type='".$att_a_type[$c]."') OR"; 
        } 
	}
	if($course_id_str)
	{
		$course_id_str=" AND ( ".substr($course_id_str,0,-2)." )"; 
		$sql_insert=mysqli_query($GLOBALS["__CIS_MYSQLI"], "UPDATE student_att_tb SET
		del=0,
		updated_dt='$a_user_dt',
		updated_ip='$a_user_ip',
		updated_by='$a_username'
		WHERE del='1' AND academic_date='$attendance_date'  $course_id_str");
	}
	for($i=0;$i<sizeof($present_list);$i++)
	{
	$present_list[$i]=strtoupper(strtolower(addslashes($present_list[$i])));

	//$preletter='att_preletter_'.$att_course_id[$i].'_'.$att_c_year[$i];
	$attletter='att_slist_'.$att_course_id[$i].'_'.$att_c_year[$i];
	//$att_preletter=$_POST[$preletter];
	$att_slist=$_POST[$attletter];
	if($att_course_id[$i] && $att_c_year[$i] && $att_a_year[$i] && $att_period[$i] && $att_a_type[$i])
	{
	$sql_att_check="SELECT id FROM student_att_tb WHERE
	del=0 AND
	academic_date='$attendance_date' AND
	academic_year ='".$att_a_year[$i]."' AND
	academic_type ='".$att_a_type[$i]."' AND
	course_id ='".$att_course_id[$i]."'  AND
	current_year = '".$att_c_year[$i]."' AND
	att_period='".$att_period[$i]."' ORDER BY id DESC";
	$result_att_check=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_att_check);
	$row_att_check=mysqli_fetch_array($result_att_check);
	$att_id=$row_att_check['id'];

	$absent_student_list='';
	$absent_register_number_list=array();
	$ref_sno=array();
	$absent_register_number_list=explode(',',$present_list[$i]);
	$ref_sno=explode(',',$att_slist);
	for($r=0;$r<sizeof($absent_register_number_list);$r++)
	{
	if(in_array($absent_register_number_list[$r],$ref_sno)==true)
	$absent_student_list.=strtoupper(strtolower($absent_register_number_list[$r])).',';
	/*$reg=trim($absent_register_number_list[$r]);
	if($reg!='')
	{
	$reg=str_pad($reg,3,"0",STR_PAD_LEFT);
	if(in_array($reg,$ref_sno)==true)
	$absent_student_list.=strtoupper(strtolower($att_preletter)).$reg.',';
}*/
	}
	if($absent_student_list)
	$absent_student_list=substr($absent_student_list,0,-1);

	if($att_id=='' && $absent_student_list)
	{
	$sql_insert="INSERT INTO student_att_tb(academic_date, academic_year, academic_type, course_id, current_year,  att_period, att_present, created_dt, created_ip, created_by) VALUES ('$attendance_date', '$att_a_year[$i]', '$att_a_type[$i]', '$att_course_id[$i]', '$att_c_year[$i]', '$att_period[$i]', '$absent_student_list', '$a_user_dt', '$a_user_ip', '$a_username' )";
	$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_insert);
	}
	else if($att_id)
	{
	$sql_insert="UPDATE student_att_tb SET
	att_present='$absent_student_list',
	del=1,
	updated_dt='$a_user_dt',
	updated_ip='$a_user_ip',
	updated_by='$a_username'
	WHERE
	id='".$att_id."'";
	$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_insert);
	}
	$update_log_details.=$att_course_id[$i].' - '.$att_period[$i].', ';
	}
	}
	if($result)
	{
  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Updated...</div>';
	$log_object=array($url_ref,'Update','Successful',$update_log_details,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
	insert_log($log_object);
	}
  else
  {
  $report='<div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
  ///////////////Update Log////////////////
  $log_object=array($url_ref,'Update','Unsuccessful',$update_log_details,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  }

	}
}
}
}
else
{
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
$academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
$academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year'];

$current_date=date('Y-m-d');
$from_date=date('Y-m-d',strtotime(" -9 month "));
$sql_academic="SELECT DISTINCT(academic_date) FROM academic_calender_tb where del=1 AND academic_events LIKE 'Holiday%'  AND academic_date>='$from_date' AND academic_date<='$current_date' ORDER BY academic_date ASC";
$holiday_list='';
$result_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_academic);
while(($row_academic=mysqli_fetch_array($result_academic))!=false)
{
	$adt=$row_academic[0];
  $holiday_list.="'".date('d-m-Y',strtotime($adt))."', ";
}
if($holiday_list)
$holiday_list=", datesDisabled: [".substr($holiday_list,0,-2)."]";

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker']; ?>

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
         <div id="top_notification"><div class="top_notification_message"><?PHP echo $report; ?></div></div>

                  <div class="col-lg-12"><section class="panel">
                       <div class="panel-body">

						  <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >



          <div class="form-group ">
              <label for="course_name" class="control-label col-sm-2">Date <span class="text-danger" >*</span></label>
              <div class="col-sm-3">
<input name="attendance_date" type="text" class="form-control calendar" id="attendance_date"  value="<?PHP echo ($_POST['attendance_date']?$_POST['attendance_date']:''); ?>" onchange="this.form.submit()" />
              </div>
          </div>

          <div class="form-group ">
              <label for="course_name" class="control-label col-sm-2">Course <span class="text-danger" >*</span></label>
              <div class="col-sm-6">
                <?PHP $att_course_ref=$_POST['att_course'];
                    if($att_course_ref=='')$att_course_ref='U.G___regular';
                  
                  ?>
                  
                <label> <input type="radio" value="U.G___regular" name="att_course" onchange="this.form.submit()" <?PHP if($att_course_ref=='U.G___regular') echo 'checked'; ?> /> U.G (Regular) </label>
                  
                <label> <input type="radio" value="U.G___additional" name="att_course" onchange="this.form.submit()" <?PHP if($att_course_ref=='U.G___additional') echo 'checked'; ?> /> U.G (Additional) </label>
                  
                
              </div>
          </div>

    <?

    $attendance_date=$_POST['attendance_date'];
    $att_course_ref_tmp=$_POST['att_course'];
    if($attendance_date && $att_course_ref_tmp)
    {

			$year_color=array("8A8A8A","AEAEAE","D0D0D0","F4F4F4","8A8A8A","AEAEAE","D0D0D0","F4F4F4");
			$final_attendance_details='';
			 $year_label_array=array('I','II','III','IV','V','VI','VII','VIII','IX','X');
        
            $att_course_ref_tmp1=explode('___',$att_course_ref_tmp);
            $att_course_ref=$att_course_ref_tmp1[0];
            $att_atype_ref=$att_course_ref_tmp1[1];
        

      			if(strtotime($attendance_date)<=strtotime(date('d-m-Y')))
      			{
      			$attendance_date=date('Y-m-d',strtotime($attendance_date));
      			$sql_academic="SELECT * FROM academic_calender_tb where  academic_date='$attendance_date' AND del=1";
      			$result_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_academic);
      			if(mysqli_num_rows($result_academic)>0)
      			{
      			    $row_academic=mysqli_fetch_array($result_academic);
      			    $academic_events=$row_academic['academic_events'];
      	        $comments=$row_academic['comments'];


      			 if($academic_events!='Holiday-Weekly' && $academic_events!='Holiday-Public' && $academic_events!='Holiday-Local' && $academic_events!='Holiday-Govt' && $academic_events!='Holiday-Mgmt' && $academic_events!='Holiday-Exam' && $academic_events!='Holiday-Study')
      			 {
      			 $att_counter=0;
      			  $final_attendance_details='<table  border="0" cellpadding="5" cellspacing="0" width="100%">';

      			  $final_degree_wise_details='';

      			   $input_reference_details='';

      			  $sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1 AND course_name="'.$att_course_ref.'"  ORDER BY c_order ASC';
      			 $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
      			 while(($row_section=mysqli_fetch_array($result_section))!=false)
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
                  $academic_year_ref=$academic_year_array[$ref_course_name][$att_atype_ref];


      						if(trim($department_name)!='' && trim($department_name)!='-')
      						$department_name=' - '.$department_name;
      						else
      						$department_name='';


									$exclude_year='';
									if($ref_course_name=='U.G')
									$exclude_year=" AND B.current_year!='$course_duration' ";

			   $final_class_wise_details='';
				$year_count=0;
        $sql_year=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id), GROUP_CONCAT( A.register_no SEPARATOR ','), B.current_year  FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$c_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$attendance_date')  AND B.del=1 AND B.academic_year='$academic_year_ref' AND B.academic_batch='$att_atype_ref' $exclude_year GROUP BY B.current_year ORDER BY B.current_year ASC ");
                      
				while(($row_year=mysqli_fetch_array($sql_year))!=false)
				{
        $total_no_of_student=$row_year[0];
        $student_reg_no_list=$row_year[1];
				$ac_year=$row_year[2];
        $student_reg_no_array=explode(',',$student_reg_no_list);

      	if($student_reg_no_list)
      	{
      		$final_class_wise_details_header='';
      		$final_class_wise_details_body='';

          $period_day=date('l',strtotime($attendance_date));
            
            
          if($ref_course_name=='P.G'){
              $period_array=array(1 => "In", 2 =>"Out");
              $prd_str='';
          }
            else{
              $prd_str='Period - ';
          $period_day_string=' AND (p_days="'.$period_day.'" OR p_days LIKE "'.$period_day.',%" OR p_days LIKE "%,'.$period_day.'" OR p_days LIKE "%,'.$period_day.',%")';

        $sql_period=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT DISTINCT(period_no), p_combined  FROM  period_set_up WHERE del!=0 AND course_name="'.$ref_course_name.'" AND academic_year="'.$ac_year.'" AND academic_type="'.$att_atype_ref.'" AND period_no!="Break" AND from_time!="00:00:00" AND to_time!="00:00:00" '.$period_day_string.'   ORDER BY  period_no+0 ASC, period_no ASC');
				$period_array=array();
				$previous_period='';
       	while(($row_period=mysqli_fetch_array($sql_period))!=false)
      	{
      	$period=$row_period['period_no'];
      	$p_combined=$row_period['p_combined'];
				if($p_combined==1 && $previous_period!='' && $period!=$previous_period)
				{
				$period_array[$previous_period].=' & '.$period;
				}
				else{
				$period_array[$period]=$period;
				$previous_period=$period;
				}
		  	}
            }
            $row_count=0;
				foreach($period_array as $period => $period_label){
      	$sql_att_check="SELECT att_absent, att_present FROM student_att_tb WHERE
      	del=1 AND
      	academic_date='$attendance_date' AND
      	academic_year ='$academic_year_ref' AND
      	academic_type ='$att_atype_ref' AND
      	course_id ='".$c_id."'  AND
      	current_year = '".$ac_year."' AND
      	att_period='$period'";
      	$result_att_check=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_att_check);
      	$row_att_check=mysqli_fetch_array($result_att_check);
      	$f_absent_list=$row_att_check['att_absent'];
      	$f_present_list=$row_att_check['att_present'];
      	if(mysqli_num_rows($result_att_check)>0)
      	$fbgcolor='#98D69B';
      	else
      	$fbgcolor='#999999';

        $year_count=$ac_year-1;


      	$final_class_wise_details_header.='<td    height="30" bgcolor="'.$year_color[$year_count].'" align="center" ><strong>'.$prd_str.$period_label.'</strong> <br />
      	(<input type="checkbox"   id="all_check_'.$att_counter.'" class="input" value="1"   onClick="call_attendance_all('.$att_counter.')">All Present)</td> ';

      	$final_class_wise_details_body.='<td  bgcolor="'.$fbgcolor.'"><textarea name="present_list[]" class="form-control" cols="8" rows="5"  onkeyup="validaterno(this)" onchange="call_attendance_check('.$att_counter.')" >'.$f_present_list.'</textarea>
      		             <input type="hidden" name="att_course_id[]" value="'.$c_id.'" />
      							   <input type="hidden" name="att_a_year[]" value="'.$academic_year_ref.'" />
      							   <input type="hidden" name="att_a_type[]" value="'.$att_atype_ref.'" />
      							   <input type="hidden" name="att_c_year[]" value="'.$ac_year.'" />
      							   <input type="hidden" name="att_period[]" value="'.$period.'" />

      							    </td>';

       $input_reference_details.='
      							   <input type="hidden" name="att_slist[]" value="'.$student_reg_no_list.'" /> ';


      		$att_counter++;
                    $row_count++;
      		}
					if($final_class_wise_details_body)
      		$final_class_wise_details.=' <table width="100%" height="70" style="float:left; margin:5px;"  border="0" cellpadding="5" cellspacing="0" class="table table-bordered">
      							<tr><td   height="30" colspan="'.$row_count.'" align="left" bgcolor="#'.$year_color[$year_count].'" ><strong>'.$year_label_array[$year_count].' - '.$degree_name.$department_name.$section_name.'</strong>

      							   <input type="hidden" name="att_preletter_'.$c_id.'_'.$ac_year.'" value="'.$first_letters.'" />
      							   <input type="hidden" name="att_slist_'.$c_id.'_'.$ac_year.'" value="'.$student_reg_no_list.'" />
      							   </td></tr>
      							<tr>'.$final_class_wise_details_header.'</tr><tr>'.$final_class_wise_details_body.'</tr></table>';

      		}

 

      			           }

      					   if($final_class_wise_details)
      					   $final_degree_wise_details.='<tr><td   height="30" bgcolor="#CCCCCC"><strong>'.$degree_name.$department_name.$section_name.'</strong></td></tr><tr><td >'.$final_class_wise_details.'</td></tr>';
      			 }

      	         if($final_degree_wise_details)
      	         $final_attendance_details.='<tr><td  height="30" bgcolor="#999999"><strong>'.$att_course_ref.'</strong></td></tr>'.$final_degree_wise_details;


      			 $final_attendance_details.='</table>';
      			 }
      			   else
      			{
      			if(trim($comments))$comments='- '.$comments;
      			$report='<div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong>Selected date  is $academic_events $comments...</div>';
      			}

      			 }
      			else
      			{
      			$report='<div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong>Selected date  is not added in academic calendar...</div>';
      			}
      			 }
      			else
      			{
      			$report='<div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong>Selected date  is greater than current date...</div>';
      			}

if(trim(strip_tags($final_attendance_details))){
      ?>

			<div class="form-group "><div class="col-sm-10">
				<p class="text-danger">Note: Enter Roll No. separated by comma (,). E.g. 1516003,1516006,1516089</p>
				 <?PHP echo $final_attendance_details; ?> </div>
    </div>
								   <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-danger btn-lg" name="Submit" type="submit" value="Update">Save</button>
											  <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111);?>" />
                                          </div>
                                      </div>
<?PHP } } ?>
                                  </form>
                              </div>
						  <?PHP   echo $report ?>
						   </div>
                      </section></div>    </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>


<?PHP echo $input_reference_details ?>

   <?PHP   echo $basic_js_details_array['basic']. $basic_js_details_array['date_picker']; ?>
<script>
$( "#attendance_date" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0, startDate: '<?PHP echo date('d-m-Y', strtotime($from_date)); ?>', endDate:"<?PHP echo date('d-m-Y', strtotime($current_date)); ?>" <?PHP echo $holiday_list ?>  });
function call_attendance_all(id)
{
var all_check='all_check_'+id;
var present_list=document.getElementsByName('present_list[]');
var att_slist=document.getElementsByName('att_slist[]');
if(document.getElementById(all_check).checked==true)
{
present_list[id].value=att_slist[id].value;
}
else
{
present_list[id].value='';
}
}
function call_attendance_check(id)
{
var present_list=document.getElementsByName('present_list[]');
var att_slist=document.getElementsByName('att_slist[]');

var present_list_array=present_list[id].value.split(',');
var student_id_list_array=att_slist[id].value.split(',');
var f_reg_no='';
var counter=0;
for(var r=0;r<student_id_list_array.length;r++)
{
student_id_list_array[r]=trimNumber(student_id_list_array[r]);
}
for(var r=0;r<present_list_array.length;r++)
{
present_list_array[r]=trimNumber(present_list_array[r]);
}

for(var r=0;r<present_list_array.length;r++)
{
if(in_array (present_list_array[r], student_id_list_array)==true)
{
f_reg_no+=present_list_array[r]+",";
counter++;
}
}
f_reg_no=f_reg_no.substr(0,f_reg_no.length-1);
present_list[id].value=f_reg_no;
}

function trimNumber(s) {
  while (s.substr(0,1) == '0' && s.length>1) { s = s.substr(1,9999); }
  return s;
}


function in_array (needle, haystack, argStrict) {
  var key = '',
    strict = !! argStrict;
  if (strict) {
    for (key in haystack) {
      if (haystack[key] === needle) {
        return true;
      }
    }
  } else {
    for (key in haystack) {
      if (haystack[key] == needle) {
        return true;
      }
    }
  }
  return false;
}
</script>
  </body>
</html>
