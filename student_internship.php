<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
  $form_reset=$_POST['form_reset'];
  if($_SESSION['check_form_submit']!=$form_reset)
  {
  $_SESSION['check_form_submit']=$form_reset;
  if($_POST['delete']=='Confirm')
  {
  $confirm=$_POST['confirm'];
  $sql_query='UPDATE student_internship_tb SET
  	del= "0",
  	updated_dt= "'.$a_user_dt.'",
  	updated_ip= "'.$a_user_ip.'",
  	updated_by= "'.$a_username.'"
  	where id = "'.$confirm.'"';
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
  if($result)
  {
  $report='<div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are deleted...</div>';
  ///////////////Update Log////////////////
  $log_object=array($url_ref,'Delete','Successful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  }
  else
  {
  $report='<div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
  ///////////////Update Log////////////////
  $log_object=array($url_ref,'Delete','Unsuccessful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  }
  }
  else if($_POST['Submit']=='Update')
  {
    $s_id=$_POST['student_id'];
  	$department=$_POST['department'];
  	$el_department=$_POST['el_department'];
  	$total_period=$_POST['total_period'];
  	$from_date=$_POST['from_date'];
  	$to_date=$_POST['to_date'];
  	$grade=$_POST['grade'];
  	$g_id=$_POST['g_id'];


  	$i_id=$_POST['i_id'];
  	$leave_fdate=$_POST['leave_fdate'];
  	$leave_tdate=$_POST['leave_tdate'];
  	$leave_date=$_POST['leave_date'];
  	$study_date=$_POST['study_date'];
  	$final_year=$_POST['final_year'];
  	$leave_reason=$_POST['leave_reason'];
  	$lrno1=$_POST['lrno1'];
  	$lrdate1=$_POST['lrdate1'];
  	$lrno2=$_POST['lrno2'];
  	$lrdate2=$_POST['lrdate2'];
  	$character=$_POST['character'];
  	
  	$final_year=addslashes($final_year);

   if($leave_fdate!="")
  	$leave_fdate=date('Y-m-d',strtotime($leave_fdate));
  	 if($leave_tdate!="")
  	$leave_tdate=date('Y-m-d',strtotime($leave_tdate));
  	if($lrdate1!="")
  	$lrdate1=date('Y-m-d',strtotime($lrdate1));
  	if($lrdate2!="")
  	$lrdate2=date('Y-m-d',strtotime($lrdate2));
 /*  if($final_year!="")
  	$final_year=date('Y-m-d',strtotime($final_year)); */

  	$s_id=addslashes($s_id);
  	for($i=0;$i<sizeof($department);$i++)
  	{
  		$t_department=addslashes($department[$i]);
  		$ele_department=addslashes($el_department[$i]);
  		$t_total_period=addslashes($total_period[$i]);
  	/*	 if($from_date[$i]!="")
  		$t_from_date=date('Y-m-d',strtotime($from_date[$i]));
  		if($to_date[$i]!="")
  		$t_to_date=date('Y-m-d',strtotime($to_date[$i]));*/
  		
  		 
  		$t_from_date=$from_date[$i];
  		$t_to_date=$to_date[$i];
  		
  		$t_grade=addslashes($grade[$i]);

  		if($g_id[$i]=='')
  		{
  		$sql_query="INSERT INTO student_internship_tb(s_id, department,el_department, total_period,from_date,to_date,grade,  created_dt, created_ip, created_by)values('$s_id', '$t_department', '$ele_department', '$t_total_period', '$t_from_date', '$t_to_date', '$t_grade', '$a_user_dt', '$a_user_ip', '$a_username')";
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);

  		}
  		else if($g_id[$i]) {
  		$sql_query="UPDATE student_internship_tb SET
  			department='$t_department',
  			el_department='$ele_department',
  			total_period='$t_total_period',
  			from_date='$t_from_date',
  			to_date='$t_to_date',
  			grade='$t_grade',
  			del=1,
  			updated_dt='$a_user_dt',
  			updated_ip='$a_user_ip',
  			updated_by='$a_username'
  			where
  			id='$g_id[$i]' ";
  			$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
 
  		}

  	}//for
  	if($i_id=='')
  		{
  		  $sql_query="INSERT INTO student_internship_related_tb(s_id, leave_fdate, leave_tdate, study_date, leave_date, leave_reason, lrno1, lrdate1,lrno2, lrdate2,conduct_character, final_year, created_dt, created_ip, created_by)values('$s_id', '$leave_fdate', '$leave_tdate', '$study_date', '$leave_date', '$leave_reason', '$lrno1', '$lrdate1', '$lrno2', '$lrdate2', '$character', '$final_year','$a_user_dt', '$a_user_ip', '$a_username')";
  $result2=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);

  		}
  		else if($i_id) {
  		$sql_query="UPDATE student_internship_related_tb SET
  			leave_fdate='$leave_fdate',
  			leave_tdate='$leave_tdate',
  			leave_date='$leave_date',
  			study_date='$study_date',
  			final_year='$final_year',
  			leave_reason='$leave_reason',
  			lrno1='$lrno1',
  			lrdate1='$lrdate1',
  			lrno2='$lrno2',
  			lrdate2='$lrdate2',
  			conduct_character='$character',
  			del=1,
  			updated_dt='$a_user_dt',
  			updated_ip='$a_user_ip',
  			updated_by='$a_username'
  			where 
  			id='$i_id' ";
  			$result2=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
  			
  		}

      if($result && $result2)
      {

      ////////////Update Log///////////////
      $log_object=array($url_ref,'Update','Successful',$s_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
      insert_log($log_object);
      $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';

    }
    else
    {

     ////////////Update Log///////////////
    $log_object=array($url_ref,'Update','Unsuccessful',$s_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
    insert_log($log_object);
    $report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong> Please try later..</div>';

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
$academic_year_array['U.G']=$row_c_academic['ug_academic_year'];
$academic_year_array['P.G']=$row_c_academic['pg_academic_year'];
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
    <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >
      <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                         <div class="modal-dialog">
                             <div class="modal-content">
                                 <div class="modal-header">
                                     <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                     <h4 class="modal-title">Confirm</h4>
                                 </div>
                                 <div class="modal-body">

                                     Are you sure to delete...

                                 </div>
                                 <div class="modal-footer">
                                     <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
               <input type="hidden" id="confirm" name="confirm" value=""/>
                                     <button class="btn btn-warning" type="submit" value="Confirm" name="delete" >Confirm</button>
                                 </div>
                             </div>
                         </div>
                     </div>

    <div class="col-sm-3">
      <?
        $search_by_ref=$_POST['search_by'];
        $c1=$c2='';
        if($search_by_ref=='batch')
        $c2='checked';
        else
        $c1='checked';
      ?>
      <section class="panel">
      <header class="panel-heading">
      Filter
      </header>
      <div class="col-sm-12">
      <div class="form">
      <div class="form-group ">
      <label  class="control-label col-sm-12">
      Search By
      </label>
      <div class="col-sm-12">
        <label>    <input name="search_by" type="radio" value="roll_no" <?PHP echo $c1 ?> onclick="callSearchOption()"/>
           Roll No</label>
        <label>  <input name="search_by" type="radio" value="batch" <?PHP echo $c2 ?> onclick="callSearchOption()"/>
            Batch </label>
      </div>
      </div>
      <div class="form-group ">
      <?
      $hide_1=$hide_2=' style="display:none;" ';
      if($search_by_ref=='batch')
      $hide_2='';
      else
      $hide_1='';

          $final_result_details='<div  id="rollno_search" '.$hide_1.'> <div class="col-xs-10"><input name="search_input" type="text" class="form-control" id="search_input" placeholder="Roll No. seperated by ," value="'.$_POST['search_input'].'"/></div>      <div class="col-xs-2"><input name="Submit" type="button" class="btn btn-info btn-sm pull-right" value="Go" onclick="callstudentDetails()"  /></div></div>';

          $final_result_details.='<div class="col-sm-12" id="batch_search" '.$hide_2.'> <select name="search_course" id="search_course" class="form-control" onchange="callstudentDetails()">
          <option value="">--Select--</option>';
          $sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1 AND course_name="U.G"  ORDER BY c_order ASC';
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
          if($full_part_time=='Full Time')
          $full_part_time='FT';
          else
          $full_part_time='PT';
          $degree_name=stripslashes($degree_name);
          $course_duration=stripslashes($course_duration);
          $department_name=stripslashes($department_name);
          $full_part_time=stripslashes($full_part_time);
          if(trim($department_name)!='' && trim($department_name)!='-')
          $department_name=' - '.$department_name;
          else
          $department_name='';
          $a_year_temp1=explode('-',$academic_year_array[$ref_course_name]);
          $a_year_1=$a_year_temp1[1];
          $final_result_details.='<optgroup label="'.$ref_course_name.' | '.$degree_name.$r_section_name.$department_name.' | '.$full_part_time.'">';
          for($i=($a_year_1-$course_duration);$i>=$year_of_start;$i--)
          {
          $ac_year=$i.'-'.($i+1);
          if($_POST['search_course']==$c_id.'___'.$ac_year)
          $final_result_details.='<option value="'.$c_id.'___'.$ac_year.'" selected>'.$degree_name.$department_name.' |  '.$ac_year.' </option>';
          else
          $final_result_details.='<option value="'.$c_id.'___'.$ac_year.'">'.$degree_name.$department_name.' |  '.$ac_year.' </option>';
          }
          $final_result_details.='</optgroup>';
          }
          $final_result_details.='</select></div>';



          echo $final_result_details;


      ?>
      </div>
      <div class="form-group" id="sResult_pane">
      <?
      $final_search_result=array();
        if($_SERVER['REQUEST_METHOD']=='POST')
        {
          $search_opt=0;
          $student_id=$_POST['student_id'];
          if($search_by_ref=='batch')
          {
            $search_string=$_POST['search_course'];
            $search_opt=2;
          }
          else
          {
            $search_string=$_POST['search_input'];
            $search_opt=1;
          }
          if($search_string && $search_opt)
          {
            include_once("student_internship_more.php");
            $temp_result=searchByRollNo($search_string, $search_opt,  $student_id);
            $final_search_result=explode('^^^^^',$temp_result);
          }
          echo $final_search_result[0];
        }
      ?>
      </div>

      </div>
      </div>
      </section>
    </div>
      <div class="col-sm-9" id="form_details_pane">
    <?PHP   if($final_search_result[1])echo $final_search_result[1];
    echo $report; ?>
      </div>
    </form>
  </aside>
  </div>
  </section>
  </section>
  <!--main content end-->
  </section>
  <span id="update_script">  </span>
   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker']; ?>

   <script src="student_internship.js" type="text/javascript"></script>
   <?PHP if($final_search_result[1]) echo '<script>$(document).ready(function() { callDatepicker() });$(document).ready(function() { setdate() });</script>'; ?>
  </body>
</html>
