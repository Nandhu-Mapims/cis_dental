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
  $sql_query='UPDATE basic_setup_subject_tb SET
  	del= "0",
  	updated_dt= "'.$a_user_dt.'",
  	updated_ip= "'.$a_user_ip.'",
  	updated_by= "'.$a_username.'"
  	where id = "'.$confirm.'"';
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
  if($result)
  {
  $sql_query='UPDATE basic_subject_tt_tb SET
  	del= "0",
  	updated_dt= "'.$a_user_dt.'",
  	updated_ip= "'.$a_user_ip.'",
  	updated_by= "'.$a_username.'"
  	where rid = "'.$confirm.'"';
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);

  $sql_query='UPDATE basic_subject_marks_tb SET
  	del= "0",
  	updated_dt= "'.$a_user_dt.'",
  	updated_ip= "'.$a_user_ip.'",
  	updated_by= "'.$a_username.'"
  	where rid = "'.$confirm.'"';
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);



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
  else if($_POST['Submit']=='Update' || $_POST['Save']=='Save')
  {
  $a_year=$_POST['hd_academic_year'];
  $course_name=$_POST['hd_course_name'];
  $course_id=$_POST['hd_course_id'];
  $semester_name=$_POST['semester_name'];
  $s_id=$_POST['s_id'];
  $sub_id=$_POST['sub_id'];
  $sub_name=$_POST['sub_name'];
  $short_sub_name=$_POST['short_sub_name'];
  $sub_category=$_POST['sub_category'];
  $sub_type=$_POST['sub_stype'];
  $sub_order=$_POST['sub_order'];
  $subject_enable=$_POST['subject_enable'];

  $sql_change="UPDATE basic_setup_subject_tb SET del=0,  updated_by= '$a_username', updated_ip= '$a_user_ip', updated_dt = '$a_user_dt' WHERE del=1 AND academic_year ='$a_year' AND course_id='$course_id' AND semester_no='$semester_name'";
  mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_change);
  for($i=0;$i<sizeof($sub_name);$i++)
  {
  $sub_id[$i]=addslashes($sub_id[$i]);
  $sub_name[$i]=addslashes($sub_name[$i]);
  $short_sub_name[$i]=addslashes($short_sub_name[$i]);
  if($short_sub_name[$i]=='')
  {
  $short_sub_name[$i]=trim(substr($sub_name[$i],0,5));
  }
  $f_subject_id='';
  if($s_id[$i]=='' && $sub_id[$i] && $sub_name[$i])
  {
  $sql_query="INSERT INTO basic_setup_subject_tb(academic_year, 	course_id, 	semester_no, 	subject_id, subject_category, subject_type,   subject_name,  short_subject_name,    subject_order,  subject_enable,  created_dt, created_ip, created_by) VALUES ('$a_year', '$course_id', '$semester_name',    '$sub_id[$i]', '$sub_category[$i]', '$sub_type[$i]',  '$sub_name[$i]', '$short_sub_name[$i]',     '$sub_order[$i]',  '$subject_enable[$i]', '$a_user_dt', '$a_user_ip', '$a_username') ";
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
  if($result){
  $sql_tsub=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM basic_setup_subject_tb WHERE del=1 AND academic_year='$a_year' AND course_id='$course_id' AND semester_no='$semester_name' AND subject_id='$sub_id[$i]' AND created_dt='$a_user_dt' AND created_ip='$a_user_ip' AND created_by='$a_username' ORDER BY id DESC"));
  $f_subject_id=$sql_tsub[0];
  }
  }
  else
  {
  $sql_query='UPDATE basic_setup_subject_tb SET
  academic_year= "'.$a_year.'",
  course_id= "'.$course_id.'",
  semester_no= "'.$semester_name.'",
  subject_id= "'.$sub_id[$i].'",
  subject_category= "'.$sub_category[$i].'",
  subject_type= "'.$sub_type[$i].'",
  subject_name= "'.$sub_name[$i].'",
  short_subject_name= "'.$short_sub_name[$i].'",
  subject_order= "'.$sub_order[$i].'",
  subject_enable = "'.$subject_enable[$i].'",
  del= "1",
  updated_by= "'.$a_username.'",
  updated_ip= "'.$a_user_ip.'",
  updated_dt = "'.$a_user_dt.'"
  where id ="'.$s_id[$i].'"';
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
  if($result)
  $f_subject_id=$s_id[$i];
  }
  if($f_subject_id)
  {
    $ts_id_temp='ts_id_'.$i;
    $tsub_cat_temp='tsub_cat_'.$i;
    $tsub_id_temp='tsub_id_'.$i;
    $tsub_name_temp='tsub_name_'.$i;
    $tsub_sname_temp='tsub_sname_'.$i;
    $tsub_bacth_temp='tsub_bacth_'.$i;
    $troom_no_temp='troom_no_'.$i;


    $tsub_cat=$_POST[$tsub_cat_temp];
    $tsub_id=$_POST[$tsub_id_temp];
    $tsub_name=$_POST[$tsub_name_temp];
    $tsub_sname=$_POST[$tsub_sname_temp];
    $ts_id=$_POST[$ts_id_temp];
    $tsub_bacth=$_POST[$tsub_bacth_temp];
    $troom_no=$_POST[$troom_no_temp];
    mysqli_query($GLOBALS["__CIS_MYSQLI"], "UPDATE basic_subject_tt_tb SET  del=0,  updated_by= '$a_username', updated_ip= '$a_user_ip', updated_dt = '$a_user_dt' WHERE del=1 AND rid ='$f_subject_id' ");
    for($t=0;$t<sizeof($tsub_cat);$t++)
    {
    $tsub_id[$t]=addslashes($tsub_id[$t]);
    $tsub_name[$t]=addslashes($tsub_name[$t]);
    $tsub_sname[$t]=addslashes($tsub_sname[$t]);
    $tsub_bacth[$t]=addslashes($tsub_bacth[$t]);
    $troom_no[$t]=addslashes($troom_no[$t]);
    $dtemp='tsub_department_'.$i.'_'.$t;
    $dtlist=array();
    $dtlist=$_POST[$dtemp];
    $tdepartments='';
    if(sizeof($dtlist)>0)
    $tdepartments=implode(',',$dtlist);
	if($tsub_sname[$i]=='')
	{
		$tsub_sname[$i]=trim(substr($tsub_name[$i],0,5));
	}
  
    if($ts_id[$t]=='' && $tsub_name[$t] && $tsub_id[$t])
    {
    $sql_query1="INSERT INTO basic_subject_tt_tb(rid, 	subject_id, subject_category, subject_name, short_subject_name, department, room_no, s_batch, created_dt, created_ip, created_by) VALUES ('$f_subject_id', '$tsub_id[$t]', '$tsub_cat[$t]', '$tsub_name[$t]', '$tsub_sname[$t]', '$tdepartments', '$troom_no[$t]', '$tsub_bacth[$t]', '$a_user_dt', '$a_user_ip', '$a_username') ";
    $result1=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query1);
    }
    else
    {
    $sql_query1='UPDATE basic_subject_tt_tb SET
    rid= "'.$f_subject_id.'",
    subject_id= "'.$tsub_id[$t].'",
    subject_category= "'.$tsub_cat[$t].'",
    subject_name= "'.$tsub_name[$t].'",
    short_subject_name= "'.$tsub_sname[$t].'",
    department= "'.$tdepartments.'",
    room_no= "'.$troom_no[$t].'",
    s_batch= "'.$tsub_bacth[$t].'",
    del= "1",
    updated_by= "'.$a_username.'",
    updated_ip= "'.$a_user_ip.'",
    updated_dt = "'.$a_user_dt.'"
    where id ="'.$ts_id[$t].'"';
    $result1=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query1);
    }
    }



      $tmsub_name_temp='tmsub_name_'.$i;
	  $tmsub_sname_temp='tmsub_sname_'.$i;
      $tm_id_temp='tm_id_'.$i;
      $tm_sub_id_temp='tm_sub_id_'.$i;
      $tm_imax_temp='tm_imax_'.$i;
      $tm_emax_temp='tm_emax_'.$i;
      $tm_vmax_temp='tm_vmax_'.$i;
      $tm_pmark_temp='tm_pmark_'.$i;
      $eroom_no_temp='eroom_no_'.$i;
      $tmsub_cat_temp='tmsub_cat_'.$i;

      $tmsub_name=$_POST[$tmsub_name_temp];
	  $tmsub_sname=$_POST[$tmsub_sname_temp];
      $tm_id=$_POST[$tm_id_temp];
      $tm_sub_id=$_POST[$tm_sub_id_temp];
      $tm_imax=$_POST[$tm_imax_temp];
      $tm_emax=$_POST[$tm_emax_temp];
      $tm_vmax=$_POST[$tm_vmax_temp];
      $tm_pmark=$_POST[$tm_pmark_temp];
      $eroom_no=$_POST[$eroom_no_temp];
      $tmsub_cat=$_POST[$tmsub_cat_temp];

      mysqli_query($GLOBALS["__CIS_MYSQLI"], "UPDATE basic_subject_marks_tb SET  del=0,  updated_by= '$a_username', updated_ip= '$a_user_ip', updated_dt = '$a_user_dt' WHERE del=1 AND rid ='$f_subject_id' ");
      for($t=0;$t<sizeof($tmsub_name);$t++)
      {
      $tmsub_name[$t]=addslashes($tmsub_name[$t]);
	  $tmsub_sname[$t]=addslashes($tmsub_sname[$t]);
      $tm_sub_id[$t]=addslashes($tm_sub_id[$t]);
      $tm_imax[$t]=addslashes($tm_imax[$t]);
      $tm_emax[$t]=addslashes($tm_emax[$t]);
      $tm_vmax[$t]=addslashes($tm_vmax[$t]);
      $tm_pmark[$t]=addslashes($tm_pmark[$t]);
      $eroom_no[$t]=addslashes($eroom_no[$t]);
      $tmsub_cat[$t]=addslashes($tmsub_cat[$t]);
	  
	  
	  if($tmsub_sname[$i]=='')
	  {
		$tmsub_sname[$i]=trim(substr($tmsub_name[$i],0,5));
	  }

      $dtemp='esub_department_'.$i.'_'.$t;
      $dtlist=array();
      $dtlist=$_POST[$dtemp];
      $tdepartments='';
      if(sizeof($dtlist)>0)
      $tdepartments=implode(',',$dtlist);

      if($tm_id[$t]=='' && $tm_sub_id[$t] )
      {
      $sql_query1="INSERT INTO basic_subject_marks_tb(rid, subject_id, subject_category, subject_name, short_subject_name, department, internal_max, viva_max, external_max, pass_mark, ex_room_no, created_dt, created_ip, created_by) VALUES ('$f_subject_id',  '$tm_sub_id[$t]', '$tmsub_cat[$t]', '$tmsub_name[$t]',  '$tmsub_sname[$t]', '$tdepartments', '$tm_imax[$t]', '$tm_vmax[$t]', '$tm_emax[$t]', '$tm_pmark[$t]', '$eroom_no[$t]', '$a_user_dt', '$a_user_ip', '$a_username') ";
      $result1=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query1);
      }
      else
      {
      $sql_query1='UPDATE basic_subject_marks_tb SET
      rid= "'.$f_subject_id.'",
      subject_id= "'.$tm_sub_id[$t].'",
      subject_category= "'.$tmsub_cat[$t].'",
      subject_name= "'.$tmsub_name[$t].'",
      short_subject_name= "'.$tmsub_sname[$t].'",
      department= "'.$tdepartments.'",
      internal_max= "'.$tm_imax[$t].'",
      viva_max= "'.$tm_vmax[$t].'",
      external_max= "'.$tm_emax[$t].'",
      pass_mark= "'.$tm_pmark[$t].'",
      ex_room_no= "'.$eroom_no[$t].'",
      del= "1",
      updated_by= "'.$a_username.'",
      updated_ip= "'.$a_user_ip.'",
      updated_dt = "'.$a_user_dt.'"
      where id ="'.$tm_id[$t].'"';
      $result1=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query1);
      }
      }



  }


  }

  if($result)
  {
  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are added...</div>';
  $log_object=array($url_ref,'Update','Successful',$degree_name.'^'.$semester_name.'^'.$a_year,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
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

$course_name_ref=$_POST['course_name'];
$semester_name_ref=$_POST['semester_name'];

// $sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
// $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
// $row_c_academic=mysqli_fetch_array($result_c_academic);
// $c_reg=$row_c_academic['ug_academic_year'];
// $c_add=$row_c_academic['uga_academic_year']; 
// $academic_year_array['U.G']=(substr($c_add,0,4)>substr($c_reg,0,4)?$c_add:$c_reg);
// $academic_year_array['P.G']=$row_c_academic['pg_academic_year'];
// $academic_year_array1['U.G']['regular']=$row_c_academic['ug_academic_year'];
// $academic_year_array1['U.G']['additional']=$row_c_academic['uga_academic_year'];
// $academic_year_array1['P.G']['additional']=$row_c_academic['pg_academic_year'];
// $academic_year_exam=$row_c_academic['exam_academic_year'];
// $academic_year_array['EXAM']=explode(',',$academic_year_exam);
$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
$academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
$academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year'];
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down']; ?>
<style>
.marks{ width:50px; padding-left:5px; padding-right:2px;}
.ms-drop {width: 250px; }
.modal-dialog{ width:80%!important; }
.form-control[readonly] { width:100px!important; }
</style>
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
      <input type="hidden" id="confirm" name="confirm1" value=""/>
      <button class="btn btn-warning" type="submit" value="Confirm1" name="delete" >Confirm</button>
      </div>
      </div>
      </div>
      </div>

      <div class="form-group ">
          <label for="course_name" class="control-label col-sm-2">Course & Academic year <span class="text-danger" >*</span></label>
          <div class="col-sm-3">
             <select name="course_name" id="course_name" class="form-control"  onchange="this.form.submit();">
          <option value="">--Select Course--</option>
          <?
          $ref_course_id='';
          $ref_academic_year='';
          $ref_course_name='';
          $ref_academic_batch='';

           $sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1 ORDER BY c_order ASC';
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

                if(trim($department_name)!='' && trim($department_name)!='-')
                $department_name=' - '.$department_name;
                else
                $department_name='';
                 if($full_part_time=='Full Time')
                $full_part_time='FT';
                else
                $full_part_time='PT';
               if($year_of_start<ATT_EOS)
               $year_of_start=ATT_EOS;
                 
                 echo '<optgroup label="'.$course_name.' | '.$degree_name.$department_name.' | '.$full_part_time.$self_finance_label.' | Regular">'; 
                 
                $a_year_temp1=explode('-',$academic_year_array[$course_name]['regular']);
                $a_year_1=$a_year_temp1[0];
                for($i=$a_year_1;$i>=$year_of_start;$i--)
                {
                    $ac_year=($i+1).'-'.($i+2); 
                    if($course_name_ref==$c_id.'___'.$ac_year.'___regular')
                    {
                    $ref_course_id=$c_id;
                    $ref_academic_year=$ac_year;
                    $ref_course_name=$course_name;
                    $ref_academic_batch='regular';
                    echo '<option value="'.$c_id.'___'.$ac_year.'___regular" selected="selected">'.$degree_name.$department_name.' | '.$ac_year.' | Regular</option>';
                    }
                    else
                    echo '<option value="'.$c_id.'___'.$ac_year.'___regular">'.$degree_name.$department_name.' | '.$ac_year.'</option>'; 
                }
                 
            echo '</optgroup>';
                 
                 if($academic_year_array[$course_name]['additional']){
                     echo '<optgroup label="'.$course_name.' | '.$degree_name.$department_name.' | '.$full_part_time.$self_finance_label.' | Additional">';  
                    $a_year_temp1=explode('-',$academic_year_array[$course_name]['additional']);
                    $a_year_1=$a_year_temp1[0];
                    for($i=$a_year_1;$i>=$year_of_start;$i--)
                    {
                        $ac_year=$i.'-'.($i+1); 
                        if($course_name_ref==$c_id.'___'.$ac_year.'___additional')
                        {
                        $ref_course_id=$c_id;
                        $ref_academic_year=$ac_year;
                        $ref_course_name=$course_name;
                        $ref_academic_batch='additional';
                        echo '<option value="'.$c_id.'___'.$ac_year.'___additional" selected="selected">'.$degree_name.$department_name.' | '.$ac_year.' | Additional</option>';
                        }
                        else
                        echo '<option value="'.$c_id.'___'.$ac_year.'___additional">'.$degree_name.$department_name.' | '.$ac_year.'</option>'; 
                    }
                 }

            echo '</optgroup>';
               }
               ?>
           </select>
          </div>
      </div>
      <?
      if($ref_academic_year!='' && $ref_course_id!='')
      {
      ?>
      <div class="form-group ">
          <label   class="control-label col-sm-2">Year <span class="text-danger" >*</span></label>
          <div class="col-sm-8">
            <?

          $sql_section='SELECT * FROM basic_setup_course_tb WHERE id="'.$ref_course_id.'"  AND del=1 ORDER BY course_name ASC';
          $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
          $row_section=mysqli_fetch_array($result_section);
         	$c_id=$row_section['id'];
         	$total_semester=$row_section['total_semester'];
         	for($i=1;$i<=$total_semester;$i++)
         	{
         	if($semester_name_ref==$i)
         	echo '<label><input name="semester_name" type="radio" id="semester_name"  value="'.$i.'" onclick="this.form.submit()" checked> '.$i.' &nbsp; </label>';
         	else
         	echo '<label><input name="semester_name" type="radio" id="semester_name"  value="'.$i.'" onclick="this.form.submit()"> '.$i.' &nbsp; </label>';
         	}

         	 ?>

          </div>
      </div>


      <?
      if($ref_academic_year!=''  && $ref_course_name!='' && $ref_course_id!=''   && $semester_name_ref!='')
      {
      $a_year_temp=$ref_academic_year;
      $course_name=$ref_course_name;
      $degree_name=$ref_course_id;
      $semester_name=$semester_name_ref;

      $department_array=array();
      $department_select_details='';
      $sql_dept="SELECT * FROM  staff_dept_master WHERE del=1  ORDER BY d_order ASC";
      $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_dept);
      while(($row_dept=mysqli_fetch_array($result_dept))!=false)
      {
      $r_department_name=$row_dept['name'];
      $r_id=$row_dept['id'];
      $r_department_name=stripslashes($r_department_name);
      $department_array[$r_id]=$r_department_name;
      $department_select_details.='<option value="'.$r_id.'">'.$r_department_name.'</option>';
      }

      $subject_category_array=array();
      $subject_type_array=array();
      $subject_subcat_array=array();
      $category_select_details='';
      $subject_subtype_array=array();
      $subtype_select_details='';
      $type_select_details='';
      $subcat_select_details='';
      $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM  subject_master WHERE del=1 AND category='Category' ORDER BY category_order ASC");
      while(($row_dept=mysqli_fetch_array($result_dept))!=false)
      {
      $r_department_name=$row_dept['category_name'];
      $r_id=$row_dept['id'];
      $r_department_name=stripslashes($r_department_name);
      $subject_category_array[$r_id]=$r_department_name;
      $category_select_details.='<option value="'.$r_id.'">'.$r_department_name.'</option>';
      }
      $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM  subject_master WHERE del=1 AND category='Sub-Type' ORDER BY category_order ASC");
      while(($row_dept=mysqli_fetch_array($result_dept))!=false)
      {
      $r_department_name=$row_dept['category_name'];
      $r_id=$row_dept['id'];
      $r_department_name=stripslashes($r_department_name);
      $subject_subtype_array[$r_id]=$r_department_name;
      $subtype_select_details.='<option value="'.$r_id.'">'.$r_department_name.'</option>';
      }
      $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM  subject_master WHERE del=1 AND category='Type' ORDER BY category_order ASC");
      while(($row_dept=mysqli_fetch_array($result_dept))!=false)
      {
      $r_department_name=$row_dept['category_name'];
      $r_id=$row_dept['id'];
      $r_department_name=stripslashes($r_department_name);
      $subject_type_array[$r_id]=$r_department_name;
      $type_select_details.='<option value="'.$r_id.'">'.$r_department_name.'</option>';
      }


      $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM  subject_master WHERE del=1 AND category='Timetable' ORDER BY category_order ASC");
      while(($row_dept=mysqli_fetch_array($result_dept))!=false)
      {
      $r_department_name=$row_dept['category_name'];
      $r_id=$row_dept['id'];
      $r_department_name=stripslashes($r_department_name);
      $subject_subcat_array[$r_id]=$r_department_name;
      $subcat_select_details.='<option value="'.$r_id.'">'.$r_department_name.'</option>';
      }


      $sql_section='SELECT * FROM blocks_tb WHERE  del=1   ORDER BY block_name ASC';
      $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
      $block_details_array=array();
      $block_details_string='';
      while(($row_section=mysqli_fetch_array($result_section))!=false)
      {
         $block_id=$row_section['id'];
         $blocks_name=$row_section['block_name'];
         $blocks_name=stripslashes($blocks_name);
         $sql_sroom='SELECT * FROM rooms_tb WHERE  del=1  AND block_id="'.$block_id.'" ORDER BY room_name ASC';
         $result_sroom=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sroom);
         if(mysqli_num_rows($result_sroom)>0){
         $block_details_array[$block_id]['name']=$blocks_name;
         $block_details_string.='<optgroup label="'.$blocks_name.'">';
         while(($row_sroom=mysqli_fetch_array($result_sroom))!=false)
         {
           $r_room_id=$row_sroom['id'];
           $r_room_name= $row_sroom['room_name'];
           $r_room_name=stripslashes($r_room_name);
           $block_details_array[$block_id]['room'][$r_room_id]=$r_room_name;
           $block_details_string.='<option value="'.$r_room_id.'">'.$r_room_name.'</option>';
         }
         $block_details_string.='</optgroup>';
         }

      }



      $sql_sub="SELECT * FROM basic_setup_subject_tb WHERE del=1 AND academic_year='$a_year_temp' AND course_id='$degree_name' AND semester_no='$semester_name' ORDER BY subject_order ASC";
      $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
      $subject_details='
      <input name="hd_academic_year" id="hd_academic_year" type="hidden" value="'.$ref_academic_year.'"/>
      <input name="hd_course_name" id="hd_course_name" type="hidden" value="'.$ref_course_name.'"/>
      <input name="hd_course_id" id="hd_course_id" type="hidden" value="'.$ref_course_id.'"/>
      <table width="53%" border="0" cellspacing="0" cellpadding="5" id="mySampleTable" class="table table-bordered">
              <tr bgcolor="#CCCCCC">
      		      <td width="5%" nowrap="nowrap" >E </td>
      	        <td width="10%" nowrap="nowrap" >Order </td>
                <td width="15%" height="30" >Category</td>
                <td width="15%" height="30" >Basic</td>
                <td width="15%" nowrap="nowrap" >Subject Id </td>
                <td width="30%" nowrap="nowrap" >Subject Name </td>
                <td width="10%" nowrap="nowrap" >Short Name </td>
      		      <td width="10%" nowrap="nowrap" >Exam</td>
                <td width="10%" nowrap="nowrap" >Time Table </td>
         		    <td width="5%" nowrap="nowrap" > </td>
              </tr>';

$time_table_data='';
$exam_marks_data='';
      if(mysqli_num_rows($result_sub)>0)
      {

      $counter=0;
        while(($row_section=mysqli_fetch_array($result_sub))!=false)
        {

            $s_id=$row_section['id'];
      			$subject_id=$row_section['subject_id'];
      			$a_subject_name=$row_section['subject_name'];
      			$a_short_subject_name=$row_section['short_subject_name'];
      			$a_subject_category=$row_section['subject_category'];
      			$a_subject_type=$row_section['subject_type'];
      			$a_subject_order=$row_section['subject_order'];
      			$a_subject_enable=$row_section['subject_enable'];

      			$a_subject_name=stripslashes($a_subject_name);
      			$a_short_subject_name=stripslashes($a_short_subject_name);
            $subject_id=stripslashes($subject_id);

      			if($a_subject_enable==1)
      			$a_subject_enable_label=' checked="checked" ';
      			else
      			$a_subject_enable_label='';


      	$sub_category_details='<select name="sub_category[]" id="sub_category[]" class="form-control ">';
      	foreach($subject_category_array as $c_id => $c_name)
      	{
      	if($c_id==$a_subject_category)
      	$sub_category_details.='<option value="'.$c_id.'" selected="selected">'.$c_name.'</option>';
      	else
      	$sub_category_details.='<option value="'.$c_id.'">'.$c_name.'</option>';
      	}
      	$sub_category_details.='</select>';



        $sub_stype_details='<select name="sub_stype[]" id="sub_stype[]" class="form-control ">';
      	foreach($subject_subtype_array as $c_id => $c_name)
      	{
      	if($c_id==$a_subject_type)
      	$sub_stype_details.='<option value="'.$c_id.'" selected="selected">'.$c_name.'</option>';
      	else
      	$sub_stype_details.='<option value="'.$c_id.'">'.$c_name.'</option>';
      	}
      	$sub_stype_details.='</select>';



        $temp_sub_list='';
        $sql_tsub="SELECT * FROM basic_subject_tt_tb WHERE del=1 AND rid='$s_id'  ORDER BY id ASC";
        $result_tsub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_tsub);
        $total_row=mysqli_num_rows($result_tsub);
        $scount=0;
        while(($row_tsection=mysqli_fetch_array($result_tsub))!=false)
        {
            $t_s_id=$row_tsection['id'];
            $t_a_subject_category=$row_tsection['subject_category'];
            $t_subject_id=$row_tsection['subject_id'];
            $t_a_subject_name=$row_tsection['subject_name'];
            $t_a_subject_sname=$row_tsection['short_subject_name'];
			$t_a_department=$row_tsection['department'];
			$t_s_batch=$row_tsection['s_batch'];
			$t_room_no=$row_tsection['room_no'];
			$t_a_department_array=array();
			$t_a_department_array=explode(',',$t_a_department);
            $t_subject_id=stripslashes($t_subject_id);
            $t_a_subject_name=stripslashes($t_a_subject_name);
            $t_a_subject_sname=stripslashes($t_a_subject_sname);


          	$subject_scat_details='<select name="tsub_cat_'.$counter.'[]" id="tsub_cat_'.$counter.'[]" class="form-control " >';
          	foreach($subject_subcat_array as $c_id => $c_name)
          	{
          	if($c_id==$t_a_subject_category)
          	$subject_scat_details.='<option value="'.$c_id.'" selected="selected">'.$c_name.'</option>';
          	else
          	$subject_scat_details.='<option value="'.$c_id.'">'.$c_name.'</option>';
          	}
          	$subject_scat_details.='</select>';

          	$tsub_department_details='<select name="tsub_department_'.$counter.'_'.$scount.'[]" id="tsub_department_'.$counter.'_'.$scount.'" class="form-control multiple_check" multiple="multiple">';
          	foreach($department_array as $keys => $values )
          	{
          	if(in_array($keys,$t_a_department_array)==true)
          	$tsub_department_details.='<option value="'.$keys.'" selected="selected">'.$values.'</option>';
          	else
          	$tsub_department_details.='<option value="'.$keys.'">'.$values.'</option>';
          	}
          	$tsub_department_details.='</select>';



            $room_details='';
            foreach($block_details_array as $block_id => $block_details)
            {
              $room_details.='<optgroup label="'.$block_details['name'].'">';
              foreach($block_details['room'] as $room_id => $room_name)
              {
              if($t_room_no==$room_id)
              $room_details.='<option value="'.$room_id.'" selected >'.$room_name.'</option>';
              else
              $room_details.='<option value="'.$room_id.'">'.$room_name.'</option>';
             }
              $room_details.='</optgroup>';
            }
            
            

            $temp_sub_list.='<tr>
            <td>'.$subject_scat_details.'
            <input name="ts_id_'.$counter.'[]" type="hidden" value="'.$t_s_id.'" /></td>
            <td><input name="tsub_id_'.$counter.'[]" readonly type="text" class="form-control " id="tsub_id_'.$counter.'[]" size="8" maxlength="70" value="'.$t_subject_id.'"/>
            <input name="hd_tsub_id_'.$counter.'[]" type="hidden" value="'.substr($t_subject_id,-1).'"/></td>
            <td><input name="tsub_name_'.$counter.'[]" type="text" class="form-control" id="tsub_name_'.$counter.'[]" size="20" value="'.$t_a_subject_name.'" /></td>
            <td><input name="tsub_sname_'.$counter.'[]" type="text" class="form-control" id="tsub_sname_'.$counter.'[]" size="10" value="'.$t_a_subject_sname.'" /></td>
            <td>'.$tsub_department_details.'</td>
            <td><select name="troom_no_'.$counter.'[]" id="troom_no_'.$counter.'[]" class="form-control"><option value="">--Sel--</option>'.$room_details.' </select></td>
            <td><input name="tsub_bacth_'.$counter.'['.$scount.']" type="checkbox"  id="tsub_bacth_'.$counter.'['.$scount.']" value="1"  '.($t_s_batch==1?'checked':'').'/></td>
            </tr>';
            $scount++;
       }

       if($temp_sub_list=='')
       $temp_sub_list='<tr>
       <td><select name="tsub_cat_'.$counter.'[]" id="tsub_cat_'.$counter.'[]" class="form-control">'.$subcat_select_details.' </select></td>
       <td><input name="tsub_id_'.$counter.'[]" readonly type="text" class="form-control " id="tsub_id_'.$counter.'[]" size="8" maxlength="70" value="'.$subject_id.'A"/>
       <input name="hd_tsub_id_'.$counter.'[]" type="hidden" value="A"/></td>
       <td><input name="tsub_name_'.$counter.'[]" type="text" class="form-control" id="tsub_name_'.$counter.'[]" size="20" /></td>
       <td><input name="tsub_sname_'.$counter.'[]" type="text" class="form-control" id="tsub_sname_'.$counter.'[]" size="10" /></td>
       <td><select name="tsub_department_'.$counter.'_0[]" id="tsub_department_'.$counter.'_0" class="form-control multiple_check" multiple="multiple" >'.$department_select_details.'</select></td>
       <td><select name="troom_no_'.$counter.'[]" id="troom_no_'.$counter.'[]" class="form-control"><option value="">--Sel--</option>'.$block_details_string.' </select></td>
       <td><input name="tsub_bacth_'.$counter.'[0]" type="checkbox"  id="tsub_bacth_'.$counter.'[0]" value="1"  /></td>

       </tr>';









 $time_table_data.='
 <div class="modal fade" id="mytimetable_'.$counter.'" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> 
 <div class="modal-dialog"> 
 <div class="modal-content"> 
 <div class="modal-header"> 
 <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button> 
 <h4 class="modal-title">Time Table</h4>  
 </div> 
 <div class="modal-body">
 <table border="0" cellspacing="0" cellpadding="5"  class="table table-bordered" style="margin:0px;"> 
 <tr >
 <td width="30%" height="30" ><strong>Subject ID</strong></td>
 <td width="70%" id="txt_subid_'.$counter.'">'.$subject_id.'</td>
 </tr>
 <tr >
 <td height="30" ><strong>Subject Name</strong></td>
 <td id="txt_subname_'.$counter.'">'.$a_subject_name.'</td>
 </tr>
 </table>
 <table width="53%" border="0" cellspacing="0" cellpadding="5" id="mySubTable_'.$counter.'" class="table table-bordered" style="margin:0px;"> <tr bgcolor="#F4F4F4"> <td width="20%" height="30" >Category</td> <td width="10%" nowrap="nowrap" >Subject Id </td> <td width="25%" nowrap="nowrap" >Subject Name </td><td width="10%" nowrap="nowrap" >Sort Name </td> <td width="20%" nowrap="nowrap" >Department </td><td width="15%" nowrap="nowrap" >Room No. </td><td width="10%" nowrap="nowrap" >Batch </td> </tr> '.$temp_sub_list.' </table><table width="53%" border="0" cellspacing="0" cellpadding="5"  class="table" style="margin:0px;"> <tr > <td width="100%" height="30" class="text-right"><input name="button3" type="button" class="btn btn-sm btn-primary" onclick="tsubject_addRow('.$counter.')" value="+" /> &nbsp; <input name="button3" type="button" class="btn btn-sm btn-primary" onclick="tsubject_deleteRow('.$counter.')" value="-" /></td></tr></table> </div> <div class="modal-footer"> <button data-dismiss="modal" class="btn btn-default" type="button">Close</button> <button class="btn btn-danger" type="submit" value="Save" name="Save" >Save</button> </div> </div> </div> </div>';



 $temp_sub_list='';
 $sql_tsub="SELECT * FROM basic_subject_marks_tb WHERE del=1 AND rid='$s_id'  ORDER BY id ASC";
 $result_tsub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_tsub);
 $total_row=mysqli_num_rows($result_tsub);
 $scount=0;
 while(($row_tsection=mysqli_fetch_array($result_tsub))!=false)
 {
     $tm_s_id=$row_tsection['id'];
     $tm_a_subject_name=$row_tsection['subject_name'];
     $tm_a_subject_sname=$row_tsection['short_subject_name'];
     $tm_a_subject_id=$row_tsection['subject_id'];
     $tm_a_subject_cat=$row_tsection['subject_category'];
     $tm_a_department=$row_tsection['department'];
     $tm_a_imax=$row_tsection['internal_max'];
     $tm_a_vmax=$row_tsection['viva_max'];
     $tm_a_emax=$row_tsection['external_max'];
     $tm_a_pmark=$row_tsection['pass_mark'];
     $tm_a_room_no=$row_tsection['ex_room_no'];
     $tm_a_subject_id=stripslashes($tm_a_subject_id);
     $tm_a_subject_name=stripslashes($tm_a_subject_name);
     $tm_a_subject_sname=stripslashes($tm_a_subject_sname);
     $tm_a_imax=stripslashes($tm_a_imax);
     $tm_a_vmax=stripslashes($tm_a_vmax);
     $tm_a_emax=stripslashes($tm_a_emax);
     $tm_a_pmark=stripslashes($tm_a_pmark);
     $tm_a_department_array=array();
     $tm_a_department_array=explode(',',$tm_a_department);

     $subject_scat_details='<select name="tmsub_cat_'.$counter.'[]" id="tmsub_cat_'.$counter.'[]" class="form-control " >';
      foreach($subject_type_array as $c_id => $c_name)
      {
      if($c_id==$tm_a_subject_cat)
      $subject_scat_details.='<option value="'.$c_id.'" selected="selected">'.$c_name.'</option>';
      else
      $subject_scat_details.='<option value="'.$c_id.'">'.$c_name.'</option>';
      }
      $subject_scat_details.='</select>';

      $tmsub_department_details='<select name="esub_department_'.$counter.'_'.$scount.'[]" id="esub_department_'.$counter.'_'.$scount.'" class="form-control multiple_check" multiple="multiple">';
      foreach($department_array as $keys => $values )
      {
      if(in_array($keys,$tm_a_department_array)==true)
      $tmsub_department_details.='<option value="'.$keys.'" selected="selected">'.$values.'</option>';
      else
      $tmsub_department_details.='<option value="'.$keys.'">'.$values.'</option>';
      }
      $tmsub_department_details.='</select>';

        $ex_room_details='';
            foreach($block_details_array as $block_id => $block_details)
            {
              $ex_room_details.='<optgroup label="'.$block_details['name'].'">';
              foreach($block_details['room'] as $eroom_id => $eroom_name)
              {
              if($tm_a_room_no==$eroom_id)
              $ex_room_details.='<option value="'.$eroom_id.'" selected >'.$eroom_name.'</option>';
              else
              $ex_room_details.='<option value="'.$eroom_id.'">'.$eroom_name.'</option>';
             }
              $ex_room_details.='</optgroup>';
            }

     $temp_sub_list.='<tr>
     <td>'.$subject_scat_details.'</td>
     <td><input name="tm_sub_id_'.$counter.'[]" readonly type="text" class="form-control " id="tm_sub_id_'.$counter.'[]" size="8" maxlength="70" value="'.$tm_a_subject_id.'"/>
     <input name="hd_tm_sub_id_'.$counter.'[]" type="hidden" value="'.substr($tm_a_subject_id,-1).'"/></td>
     <td> <input name="tmsub_name_'.$counter.'[]" type="text" class="form-control" id="tmsub_name_'.$counter.'[]" size="20" value="'.$tm_a_subject_name.'" />
     <input name="tm_id_'.$counter.'[]" type="hidden" value="'.$tm_s_id.'" /></td>
	 <td><input name="tmsub_sname_'.$counter.'[]" type="text" class="form-control" id="tmsub_sname_'.$counter.'[]" size="20" value="'.$tm_a_subject_sname.'" /> </td>
     <td>'.$tmsub_department_details.'</td>
     <td><input name="tm_imax_'.$counter.'[]"   type="text" class="form-control " id="tm_imax_'.$counter.'[]"  maxlength="3" value="'.$tm_a_imax.'"/> </td>
     <td><input name="tm_vmax_'.$counter.'[]"   type="text" class="form-control " id="tm_vmax_'.$counter.'[]"  maxlength="3" value="'.$tm_a_vmax.'"/> </td>
     <td><input name="tm_emax_'.$counter.'[]"   type="text" class="form-control " id="tm_emax_'.$counter.'[]"  maxlength="3" value="'.$tm_a_emax.'"/> </td>
     <td><input name="tm_pmark_'.$counter.'[]"   type="text" class="form-control " id="tm_pmark_'.$counter.'[]"  maxlength="3" value="'.$tm_a_pmark.'"/> </td>
     <td><select name="eroom_no_'.$counter.'[]" id="eroom_no_'.$counter.'[]" class="form-control"><option value="">--Sel--</option>'.$ex_room_details.' </select></td>
     </tr>';
     $scount++;
 }

 if($temp_sub_list=='')
 $temp_sub_list='<tr>
 <td><select name="tmsub_cat_'.$counter.'[]" id="tmsub_cat_'.$counter.'[]" class="form-control">'.$type_select_details.' </select></td>
 <td><input name="tm_sub_id_'.$counter.'[]" readonly type="text" class="form-control " id="tm_sub_id_'.$counter.'[]" size="8" maxlength="70" value="'.$subject_id.'A"/>
 <input name="hd_tm_sub_id_'.$counter.'[]" type="hidden" value="A"/></td>
 <td> <input name="tmsub_name_'.$counter.'[]" type="text" class="form-control" id="tmsub_name_'.$counter.'[]" size="20" /> </td>
 <td> <input name="tmsub_sname_'.$counter.'[]" type="text" class="form-control" id="tmsub_sname_'.$counter.'[]" size="20" /> </td>
 <td><select name="esub_department_'.$counter.'_0[]" id="esub_department_'.$counter.'_0" class="form-control multiple_check" multiple="multiple" >'.$department_select_details.'</select></td>
 <td><input name="tm_imax_'.$counter.'[]"   type="text" class="form-control " id="tm_imax_'.$counter.'[]"  maxlength="3" /> </td>
 <td><input name="tm_vmax_'.$counter.'[]"   type="text" class="form-control " id="tm_vmax_'.$counter.'[]"  maxlength="3" /> </td>
 <td><input name="tm_emax_'.$counter.'[]"   type="text" class="form-control " id="tm_emax_'.$counter.'[]"  maxlength="3" /> </td>
 <td><input name="tm_pmark_'.$counter.'[]"   type="text" class="form-control " id="tm_pmark_'.$counter.'[]"  maxlength="3" /> </td>
 <td><select name="eroom_no_'.$counter.'[]" id="eroom_no_'.$counter.'[]" class="form-control"><option value="">--Sel--</option>'.$block_details_string.' </select></td>
 </tr>  ';


  $exam_marks_data.='<div class="modal fade" id="myexam_'.$counter.'" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> <div class="modal-dialog"> <div class="modal-content"> <div class="modal-header"> <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button> <h4 class="modal-title">Marks</h4>  </div> <div class="modal-body"><table border="0" cellspacing="0" cellpadding="5"  class="table table-bordered" style="margin:0px;"> <tr ><td width="30%" height="30" ><strong>Subject ID</strong></td><td width="70%" id="txt_msubid_'.$counter.'">'.$subject_id.'</td></tr><tr ><td height="30" ><strong>Subject Name</strong></td><td id="txt_msubname_'.$counter.'">'.$a_subject_name.'</td></tr></table><table width="53%" border="0" cellspacing="0" cellpadding="5" id="mymarkTable_'.$counter.'" class="table table-bordered" style="margin:0px;"> <tr bgcolor="#F4F4F4"><td width="15%" nowrap="nowrap" >Category </td><td width="15%" nowrap="nowrap" >Subject ID </td> <td width="25%" height="30" >Title</td><td width="10%" nowarp >Short Name</td><td width="15%" nowrap="nowrap" >Department </td><td width="10%" nowrap="nowrap" >I.Mark </td><td width="10%" nowrap="nowrap" >V.Mark</td> <td width="10%" nowrap="nowrap" >T.Mark </td><td width="10%" nowrap="nowrap" >P.Mark </td><td width="15%" nowrap="nowrap" >Room No. </td></tr> '.$temp_sub_list.' </table><table width="53%" border="0" cellspacing="0" cellpadding="5"  class="table" style="margin:0px;"> <tr > <td width="100%" height="30" class="text-right"><input name="button3" type="button" class="btn btn-sm btn-primary" onclick="texam_addRow('.$counter.')" value="+" /> &nbsp; <input name="button3" type="button" class="btn btn-sm btn-primary" onclick="texam_deleteRow('.$counter.')" value="-" /></td></tr></table> </div> <div class="modal-footer"> <button data-dismiss="modal" class="btn btn-default" type="button">Close</button> <button class="btn btn-danger" type="submit" value="Save" name="Save" >Save</button> </div> </div> </div> </div>';








      			$subject_details.='
      			<tr><td>
      		  <input name="subject_enable['.$counter.']" type="checkbox" id="subject_enable['.$counter.']" value="1" '.$a_subject_enable_label.' /></td>
      		  <td><input name="s_id[]" type="hidden" class="form-control" id="s_id[]"  value="'.$s_id.'" /> <input name="sub_order[]" type="text" class="form-control marks" id="sub_order[]" size="8" maxlength="70" value="'.$a_subject_order.'"/></td>
      		  <td nowrap="nowrap"> '.$sub_category_details.' </td>
            <td nowrap="nowrap"> '.$sub_stype_details.' </td>
            <td><input name="sub_id[]" type="text" class="form-control " id="sub_id[]" size="8" maxlength="70" title="'.$subject_id.'"  value="'.$subject_id.'" onchange="callTimeTable('.$counter.')"/></td>
            <td><input name="sub_name[]" type="text" class="form-control" id="sub_name[]" size="20" maxlength="155"  title="'.$a_subject_name.'" value="'.$a_subject_name.'" onchange="callTimeTable('.$counter.')"/></td>
            <td><input name="short_sub_name[]" type="text" class="form-control" id="short_sub_name[]"  maxlength="12"  title="'.$a_short_subject_name.'" value="'.$a_short_subject_name.'" /></td>
      		  <td><a class="btn btn-sm btn-primary padding_8" title="Exam"  data-toggle="modal" href="#myexam_'.$counter.'" > Exam  </a></td>
      		  <td><a class="btn btn-sm btn-primary padding_8" title="Timetable"  data-toggle="modal" href="#mytimetable_'.$counter.'" > Timetable  </a></td>
      		  <td><a class="btn btn-sm btn-danger padding_8" title="Trash"  data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$s_id.'\';"><i class="icon-trash " ></i></a></td>

      		</tr>';
      		$counter++;


        }

       $subject_details.='</table>';
       $results=$subject_details;

      }
      else
      {
      $results=$subject_details.'<tr>
            <td  ><input name="subject_enable[0]" type="checkbox" id="subject_enable[0]" value="1" checked="checked" /></td>
      			<td><input name="sub_order[]" type="text" class="form-control marks" id="sub_order[]" size="8" maxlength="70" value="1"/></td>
            <td><select name="sub_category[]" id="sub_category[]" class="form-control">'.$category_select_details.'   </select> </td>
            <td><select name="sub_stype[]" id="sub_stype[]" class="form-control">'.$subtype_select_details.'   </select> </td>
            <td><input name="sub_id[]" type="text" class="form-control " id="sub_id[]" size="8" maxlength="70" onchange="callTimeTable(0)" /></td>
            <td><input name="sub_name[]" type="text" class="form-control" id="sub_name[]" size="20" maxlength="155" onchange="callTimeTable(0)"/></td>
            <td><input name="short_sub_name[]" type="text" class="form-control" id="short_sub_name[]"  maxlength="12"   /></td>
      		  <td><a class="btn btn-sm btn-primary padding_8" title="Exam"  data-toggle="modal" href="#myexam_0" > Exam  </a></td>
      		  <td><a class="btn btn-sm btn-primary padding_8" title="Timetable"  data-toggle="modal" href="#mytimetable_0" > Timetable  </a></td>
      		  <td> </td>
      		</tr>
          </table>';


 $time_table_data.='<div class="modal fade" id="mytimetable_0" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> <div class="modal-dialog"> <div class="modal-content"> <div class="modal-header"> <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button> <h4 class="modal-title">Time Table</h4>  </div> <div class="modal-body"><table border="0" cellspacing="0" cellpadding="5"  class="table table-bordered" style="margin:0px;"> <tr ><td width="30%" height="30" ><strong>Subject ID</strong></td><td width="70%" id="txt_subid_0"> </td></tr><tr ><td height="30" ><strong>Subject Name</strong></td><td id="txt_subname_0"> </td></tr></table><table width="53%" border="0" cellspacing="0" cellpadding="5" id="mySubTable_0" class="table table-bordered" style="margin:0px;"> <tr bgcolor="#F4F4F4"> <td width="20%" height="30" >Category</td> <td width="10%" nowrap="nowrap" >Subject Id </td> <td width="25%" nowrap="nowrap" >Subject Name </td><td width="10%" nowrap="nowrap" >Short Name </td> <td width="20%" nowrap="nowrap" >Department </td><td width="15%" nowrap="nowrap" >Room No. </td><td width="10%" nowrap="nowrap" >Batch </td> </tr> <tr> <td><select name="tsub_cat_0[]" id="tsub_cat_0[]" class="form-control">'.$subcat_select_details.'  </select></td> <td><input name="tsub_id_0[]" readonly type="text" class="form-control " id="tsub_id_0[]" size="8" maxlength="70" value="A"/><input name="hd_tsub_id_0[]" type="hidden" value="A"/></td> <td><input name="tsub_name_0[]" type="text" class="form-control" id="tsub_name_0[]" size="20" /></td><td><input name="tsub_sname_0[]" type="text" class="form-control" id="tsub_sname_0[]" size="10" /></td> <td><select name="tsub_department_0_0[]" id="tsub_department_0_0" class="form-control multiple_check" multiple="multiple" >'.$department_select_details.'</select></td><td><select name="troom_no_0[]" id="troom_no_0[]" class="form-control"><option value="">--Sel--</option>'.$block_details_string.' </select></td><td><input name="tsub_bacth_0[0]" type="checkbox"  id="tsub_bacth_0[0]" value="1"  /></td>  </tr> </table><table width="53%" border="0" cellspacing="0" cellpadding="5"  class="table" style="margin:0px;"> <tr > <td width="100%" height="30" class="text-right"><input name="button3" type="button" class="btn btn-sm btn-primary" onclick="tsubject_addRow(0)" value="+" /> &nbsp; <input name="button3" type="button" class="btn btn-sm btn-primary" onclick="tsubject_deleteRow(0)" value="-" /></td></tr></table> </div> <div class="modal-footer"> <button data-dismiss="modal" class="btn btn-default" type="button">Close</button> <button class="btn btn-danger" type="submit" value="Save" name="Save" >Save</button> </div> </div> </div> </div>';
$exam_marks_data.='<div class="modal fade" id="myexam_0" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> <div class="modal-dialog"> <div class="modal-content"> <div class="modal-header"> <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button> <h4 class="modal-title">Marks</h4>  </div> <div class="modal-body"><table border="0" cellspacing="0" cellpadding="5"  class="table table-bordered" style="margin:0px;"> <tr ><td width="30%" height="30" ><strong>Subject ID</strong></td><td width="70%" id="txt_msubid_0"> </td></tr><tr ><td height="30" ><strong>Subject Name</strong></td><td id="txt_msubname_0"> </td></tr></table><table width="53%" border="0" cellspacing="0" cellpadding="5" id="mymarkTable_0" class="table table-bordered" style="margin:0px;"> <tr bgcolor="#F4F4F4"> <td width="15%" nowrap="nowrap" >Category </td><td width="15%" nowrap="nowrap" >Subject ID </td> <td width="25%" height="30" >Title</td> <td width="15%" nowarp>Short Name</td><td width="20%" nowrap="nowrap" >Department </td>  <td width="10%" nowrap="nowrap" >I.Mark </td><td width="10%" nowrap="nowrap" >V.Mark</td> <td width="10%" nowrap="nowrap" >T.Mark </td><td width="10%" nowrap="nowrap" >P.Mark </td><td width="15%" nowrap="nowrap" >Room No. </td> </tr><tr><td><select name="tmsub_cat_0[]" id="tmsub_cat_0[]" class="form-control">'.$type_select_details.' </select></td><td><input name="tm_sub_id_0[]" readonly type="text" class="form-control " id="tm_sub_id_0[]" size="8" maxlength="70" value="A"/>
<input name="hd_tm_sub_id_0[]" type="hidden" value="A"/></td><td> <input name="tmsub_name_0[]" type="text" class="form-control" id="tmsub_name_0[]" size="20" /> </td><td> <input name="tmsub_sname_0[]" type="text" class="form-control" id="tmsub_sname_0[]" size="10" /> </td><td><select name="esub_department_0_0[]" id="esub_department_0_0" class="form-control multiple_check" multiple="multiple" >'.$department_select_details.'</select></td><td><input name="tm_imax_0[]"   type="text" class="form-control " id="tm_imax_0[]"  maxlength="3" /> </td><td><input name="tm_vmax_0[]"   type="text" class="form-control " id="tm_vmax_0[]"  maxlength="3" /> </td><td><input name="tm_emax_0[]"   type="text" class="form-control " id="tm_emax_0[]"  maxlength="3" /> </td><td><input name="tm_pmark_0[]"   type="text" class="form-control " id="tm_pmark_0[]"  maxlength="3" /> </td><td><select name="eroom_no_0[]" id="eroom_no_0[]" class="form-control"><option value="">--Sel--</option>'.$block_details_string.' </select></td></tr> </table><table width="53%" border="0" cellspacing="0" cellpadding="5"  class="table" style="margin:0px;"> <tr > <td width="100%" height="30" class="text-right"><input name="button3" type="button" class="btn btn-sm btn-primary" onclick="texam_addRow(0)" value="+" /> &nbsp; <input name="button3" type="button" class="btn btn-sm btn-primary" onclick="texam_deleteRow(0)" value="-" /></td></tr></table> </div> <div class="modal-footer"> <button data-dismiss="modal" class="btn btn-default" type="button">Close</button> <button class="btn btn-danger" type="submit" value="Save" name="Save" >Save</button> </div> </div> </div> </div>';






      }

      ?>




        <div class="form-group "><div class="col-sm-12"><?PHP echo $results; ?></div></div>

        <div class="form-group "><div class="col-sm-12 text-right"><input name="button3" type="button" class="btn btn-sm btn-info" onclick="subject_addRow()" value="Add Subject" /> </div></div>

        <div class="form-group"  id="f_status">
                              <div class="col-sm-offset-2 col-sm-10">


                                  <button class="btn btn-danger" name="Submit" type="submit" value="Update">Save</button>
                                  <button class="btn btn-default" type="reset">Reset</button>
            <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111);?>" />
                              </div>
                          </div>

       	 <?PHP echo $time_table_data.$exam_marks_data;
        } }?>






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
<textarea id="category_text" style="display:none; width:10px; height:10x" cols="1" rows="1"><?PHP echo htmlentities($category_select_details,ENT_QUOTES); ?></textarea>
<textarea id="subjecttype_text" style="display:none; width:10px; height:10x" cols="1" rows="1"><?PHP echo htmlentities($subtype_select_details,ENT_QUOTES); ?></textarea>
<textarea id="type_text" style="display:none; width:10px; height:10x" cols="1" rows="1"><?PHP echo htmlentities($type_select_details,ENT_QUOTES); ?></textarea>
<textarea id="subcat_text" style="display:none; width:10px; height:10x" cols="1" rows="1"><?PHP echo htmlentities($subcat_select_details,ENT_QUOTES); ?></textarea>
<textarea id="department_text" style="display:none; width:10px; height:10x" cols="1" rows="1"><?PHP echo htmlentities($department_select_details,ENT_QUOTES); ?></textarea>
<textarea id="room_no_text" style="display:none; width:10px; height:10x" cols="1" rows="1"><?PHP echo htmlentities($block_details_string,ENT_QUOTES); ?></textarea>






   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['drop_down']; ?>
<script>
function subject_addRow()
{
    var tbl = document.getElementById('mySampleTable');
    var lastRow = tbl.rows.length;

    var iteration = lastRow;
    var row = tbl.insertRow(lastRow);
    row.style.verticalAlign ='top';
    var i=iteration-1;

    var cellTwo = row.insertCell(0);
    var el = document.createElement('input');
    el.type = 'checkbox';
    el.name = 'subject_enable['+i+']';
    el.id = 'subject_enable['+i+']';
    el.value=1;
    el.checked=true;
    cellTwo.appendChild(el);


    var cellTwo = row.insertCell(1);
    var el = document.createElement('input');
    el.type = 'text';
    el.className = 'form-control marks';
    el.name = 'sub_order[]';
    el.id = 'sub_order[]';
    el.size = 8;
    el.value=iteration;
    cellTwo.appendChild(el);


    var cellTwo = row.insertCell(2);
    cellTwo.innerHTML='<select name="sub_category[]" id="sub_category[]" class="form-control" >'+document.getElementById('category_text').value+'</select>';

    var cellTwo = row.insertCell(3);
    cellTwo.innerHTML='<select name="sub_stype[]" id="sub_stype[]" class="form-control" >'+document.getElementById('subjecttype_text').value+'</select>';

    var cellTwo = row.insertCell(4);
    var el = document.createElement('input');
    el.type = 'text';
    el.className = 'form-control';
    el.name = 'sub_id[]';
    el.id = 'sub_id[]';
    el.onchange =function() {callTimeTable(i)};
    el.size = 8;
    cellTwo.appendChild(el);

    var cellTwo = row.insertCell(5);
    var el = document.createElement('input');
    el.type = 'text';
    el.className = 'form-control';
    el.name = 'sub_name[]';
    el.id = 'sub_name[]';
    el.onchange =function() {callTimeTable(i)};
    el.size = 20;
    cellTwo.appendChild(el);

    var cellTwo = row.insertCell(6);
    var el = document.createElement('input');
    el.type = 'text';
    el.className = 'form-control';
    el.name = 'short_sub_name[]';
    el.id = 'short_sub_name[]';
    cellTwo.appendChild(el);


    var cellTwo = row.insertCell(7);
    cellTwo.innerHTML='<a class="btn btn-sm btn-primary padding_8" title="Exam"  data-toggle="modal" href="#myexam_'+i+'" > Exam  </a><div class="modal fade" id="myexam_'+i+'" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> <div class="modal-dialog"> <div class="modal-content"> <div class="modal-header"> <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button> <h4 class="modal-title">Marks</h4>  </div> <div class="modal-body"><table border="0" cellspacing="0" cellpadding="5"  class="table table-bordered" style="margin:0px;"> <tr ><td width="30%" height="30" ><strong>Subject ID</strong></td><td width="70%" id="txt_msubid_'+i+'"> </td></tr><tr ><td height="30" ><strong>Subject Name</strong></td><td id="txt_msubname_'+i+'"> </td></tr></table><table width="53%" border="0" cellspacing="0" cellpadding="5" id="mymarkTable_'+i+'" class="table table-bordered" style="margin:0px;"> <tr bgcolor="#F4F4F4"><td width="15%" nowrap="nowrap" >Category </td> <td width="15%" nowrap="nowrap" >Subject ID </td> <td width="25%" height="30" >Title</td><td width="10%" nowrap="nowrap" >Short Name</td><td width="20%" nowrap="nowrap" >Department </td><td width="10%" nowrap="nowrap" >I.Mark </td><td width="10%" nowrap="nowrap" >V.Mark</td> <td width="10%" nowrap="nowrap" >T.Mark </td><td width="10%" nowrap="nowrap" >P.Mark </td><td width="15%" nowrap="nowrap" >Room No. </td></tr> <tr><td><select name="tmsub_cat_'+i+'[]" id="tmsub_cat_'+i+'[]" class="form-control">'+document.getElementById('type_text').value+'  </select></td> <td><input name="tm_sub_id_'+i+'[]" readonly type="text" class="form-control " id="tm_sub_id_'+i+'[]" size="8" maxlength="70" value="A"/><input name="hd_tm_sub_id_'+i+'[]" type="hidden" value="A"/></td><td> <input name="tmsub_name_'+i+'[]" type="text" class="form-control" id="tmsub_name_'+i+'[]" size="20" /> </td><td> <input name="tmsub_sname_'+i+'[]" type="text" class="form-control" id="tmsub_sname_'+i+'[]" size="10" /> </td><td><select name="esub_department_'+i+'_0[]" id="esub_department_'+i+'_0" class="form-control multiple_check" multiple="multiple" >'+document.getElementById('department_text').value+'</select></td> <td><input name="tm_imax_'+i+'[]"   type="text" class="form-control " id="tm_imax_'+i+'[]"  maxlength="3" /> </td><td><input name="tm_vmax_'+i+'[]"   type="text" class="form-control " id="tm_vmax_'+i+'[]"  maxlength="3" /> </td> <td><input name="tm_emax_'+i+'[]"   type="text" class="form-control " id="tm_emax_'+i+'[]"  maxlength="3" /> </td> <td><input name="tm_pmark_'+i+'[]"   type="text" class="form-control " id="tm_pmark_'+i+'[]"  maxlength="3" /> </td><td><select name="eroom_no_'+i+'[]" id="eroom_no_'+i+'[]" class="form-control"><option value="">--Sel--</option>'+document.getElementById('eroom_no_text').value+'  </select></td> </tr></table><table width="53%" border="0" cellspacing="0" cellpadding="5"  class="table" style="margin:0px;"> <tr > <td width="100%" height="30" class="text-right"><input name="button3" type="button" class="btn btn-sm btn-primary" onclick="texam_addRow('+i+')" value="+" /> &nbsp; <input name="button3" type="button" class="btn btn-sm btn-primary" onclick="texam_deleteRow('+i+')" value="-" /></td></tr></table> </div> <div class="modal-footer"> <button data-dismiss="modal" class="btn btn-default" type="button">Close</button> <button class="btn btn-danger" type="submit" value="Save" name="Save" >Save</button> </div> </div> </div> </div>';

    var cellTwo = row.insertCell(8);
    cellTwo.innerHTML='<a class="btn btn-sm btn-primary padding_8" title="Timetable"  data-toggle="modal" href="#mytimetable_'+i+'" > Timetable  </a> <div class="modal fade" id="mytimetable_'+i+'" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> <div class="modal-dialog"> <div class="modal-content"> <div class="modal-header"> <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button> <h4 class="modal-title">Time Table</h4>  </div> <div class="modal-body"><table border="0" cellspacing="0" cellpadding="5"  class="table table-bordered" style="margin:0px;"> <tr ><td width="30%" height="30" ><strong>Subject ID</strong></td><td width="70%" id="txt_subid_'+i+'"> </td></tr><tr ><td height="30" ><strong>Subject Name</strong></td><td id="txt_subname_'+i+'"> </td></tr></table><table width="53%" border="0" cellspacing="0" cellpadding="5" id="mySubTable_'+i+'" class="table table-bordered" style="margin:0px;"> <tr bgcolor="#F4F4F4"> <td width="20%" height="30" >Category</td> <td width="10%" nowrap="nowrap" >Subject Id </td> <td width="25%" nowrap="nowrap" >Subject Name </td> <td width="10%" nowrap="nowrap" >Short Name</td> <td width="20%" nowrap="nowrap" >Department </td><td width="10%" nowrap="nowrap" >Room No.</td><td width="10%" nowrap="nowrap" >Batch </td>  </tr> <tr> <td><select name="tsub_cat_'+i+'[]" id="tsub_cat_'+i+'[]" class="form-control">'+document.getElementById('subcat_text').value+'  </select></td> <td><input name="tsub_id_'+i+'[]" readonly type="text" class="form-control " id="tsub_id_'+i+'[]" size="8" maxlength="70" value="A"/><input name="hd_tsub_id_'+i+'[]" type="hidden" value="A"/></td> <td><input name="tsub_name_'+i+'[]" type="text" class="form-control" id="tsub_name_'+i+'[]" size="20" /></td> <td><input name="tsub_sname_'+i+'[]" type="text" class="form-control" id="tsub_sname_'+i+'[]" size="20" /></td> <td><select name="tsub_department_'+i+'_0[]" id="tsub_department_'+i+'_0" class="form-control multiple_check" multiple="multiple" >'+document.getElementById('department_text').value+'</select></td><td><select name="troom_no_'+i+'[]" id="troom_no_'+i+'[]" class="form-control"><option value="">--Sel--</option>'+document.getElementById('room_no_text').value+'  </select></td><td><input name="tsub_bacth_'+i+'[0]" type="checkbox"  id="tsub_bacth_'+i+'[0]" value="1"  /></td> </tr> </table><table width="53%" border="0" cellspacing="0" cellpadding="5"  class="table" style="margin:0px;"> <tr > <td width="100%" height="30" class="text-right"><input name="button3" type="button" class="btn btn-sm btn-primary" onclick="tsubject_addRow('+i+')" value="+" /> &nbsp; <input name="button3" type="button" class="btn btn-sm btn-primary" onclick="tsubject_deleteRow('+i+')" value="-" /></td></tr></table> </div> <div class="modal-footer"> <button data-dismiss="modal" class="btn btn-default" type="button">Close</button> <button class="btn btn-danger" type="submit" value="Save" name="Save" >Save</button> </div> </div> </div> </div>';

    $('#tsub_department_'+i+'_0').multipleSelect({ });
    $('#esub_department_'+i+'_0').multipleSelect({ });

}

function callTimeTable(tid)
{
var msubid=document.getElementsByName('sub_id[]');
var msubname=document.getElementsByName('sub_name[]');
var tsubid=document.getElementsByName('tsub_id_'+tid+'[]');
var hsubid=document.getElementsByName('hd_tsub_id_'+tid+'[]');
var tmsubid=document.getElementsByName('tm_sub_id_'+tid+'[]');
var hmsubid=document.getElementsByName('hd_tm_sub_id_'+tid+'[]');


document.getElementById('txt_subid_'+tid).innerHTML=msubid[tid].value;
document.getElementById('txt_subname_'+tid).innerHTML=msubname[tid].value;
document.getElementById('txt_msubid_'+tid).innerHTML=msubid[tid].value;
document.getElementById('txt_msubname_'+tid).innerHTML=msubname[tid].value;
for(var i=0;i<tsubid.length;i++)
{
  tsubid[i].value=msubid[tid].value+''+hsubid[i].value;
}
for(var i=0;i<tmsubid.length;i++)
{
  tmsubid[i].value=msubid[tid].value+''+hmsubid[i].value;
}
}
function tsubject_addRow(tid)
{
  var alpha_array=new Array("A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z");
  var tbl = document.getElementById('mySubTable_'+tid);
  var lastRow = tbl.rows.length;
  var iteration = lastRow;
  var row = tbl.insertRow(lastRow);
  row.style.verticalAlign ='top';
  var i=iteration-1;
  var msubid=document.getElementsByName('sub_id[]');
  var hsubid=document.getElementsByName('hd_tsub_id_'+tid+'[]');
  var lastval=hsubid[(hsubid.length)-1].value;
  var indx=alpha_array.indexOf(lastval);
  var newval=alpha_array[(indx+1)];
  var fsubid=msubid[tid].value+''+newval;

  var cellTwo = row.insertCell(0);
  cellTwo.innerHTML='<select name="tsub_cat_'+tid+'[]" id="tsub_cat_'+tid+'[]" class="form-control">'+document.getElementById('subcat_text').value+'</select>';

  var cellTwo = row.insertCell(1);
  cellTwo.innerHTML='<input name="tsub_id_'+tid+'[]" readonly type="text" class="form-control " id="tsub_id_'+tid+'[]" size="8" maxlength="70" value="'+fsubid+'"/><input name="hd_tsub_id_'+tid+'[]" type="hidden" value="'+newval+'" />';

  var cellTwo = row.insertCell(2);
  cellTwo.innerHTML='<input name="tsub_name_'+tid+'[]" type="text" class="form-control" id="tsub_name_'+tid+'[]" size="20" />';

  var cellTwo = row.insertCell(3);
  cellTwo.innerHTML='<input name="tsub_sname_'+tid+'[]" type="text" class="form-control" id="tsub_sname_'+tid+'[]" size="10" />';

  var cellTwo = row.insertCell(4);
  cellTwo.innerHTML='<select name="tsub_department_'+tid+'_'+i+'[]" id="tsub_department_'+tid+'_'+i+'" class="form-control" multiple="multiple" >'+document.getElementById('department_text').value+'</select>';


  var cellTwo = row.insertCell(5);
  cellTwo.innerHTML='<select name="troom_no_'+tid+'[]" id="troom_no_'+tid+'[]" class="form-control"><option value="">--Sel--</option>'+document.getElementById('room_no_text').value+'</select>';

  var cellTwo = row.insertCell(6);
  cellTwo.innerHTML='<input name="tsub_bacth_'+tid+'['+i+']" type="checkbox"  id="tsub_bacth_'+tid+'['+i+']" value="1"  />';

  $('#tsub_department_'+tid+'_'+i).multipleSelect({ });
}

/////////////////////Remove Row////////////////////////////
function tsubject_deleteRow(tid)
{
    // grab the element again!
    var tbl = document.getElementById('mySubTable_'+tid);
    // grab the length!
    var lastRow = tbl.rows.length;
    if (lastRow > 2){
    var r=confirm("Confirm to remove!");
    if (r==true)
    {
     tbl.deleteRow(lastRow-1);  }
    }
}




function texam_addRow(tid)
{
  var alpha_array=new Array("A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z");
  var tbl = document.getElementById('mymarkTable_'+tid);
  var lastRow = tbl.rows.length;
  var iteration = lastRow;
  var row = tbl.insertRow(lastRow);
  row.style.verticalAlign ='top';
  var i=iteration-1;
  var msubid=document.getElementsByName('sub_id[]');
  var hsubid=document.getElementsByName('hd_tm_sub_id_'+tid+'[]');
  var lastval=hsubid[(hsubid.length)-1].value;
  var indx=alpha_array.indexOf(lastval);
  var newval=alpha_array[(indx+1)];
  var fsubid=msubid[tid].value+''+newval;

  var cellTwo = row.insertCell(0);
  cellTwo.innerHTML='<select name="tmsub_cat_'+tid+'[]" id="tmsub_cat_'+tid+'[]" class="form-control">'+document.getElementById('type_text').value+'</select>';

  var cellTwo = row.insertCell(1);
  cellTwo.innerHTML='<input name="tm_sub_id_'+tid+'[]" readonly type="text" class="form-control " id="tm_sub_id_'+tid+'[]" size="8" maxlength="70" value="'+fsubid+'"/><input name="hd_tm_sub_id_'+tid+'[]" type="hidden" value="'+newval+'" />';

  var cellTwo = row.insertCell(2);
  cellTwo.innerHTML='<input name="tmsub_name_'+tid+'[]" type="text" class="form-control" id="tmsub_name_'+tid+'[]" />';

  var cellTwo = row.insertCell(3);
  cellTwo.innerHTML='<input name="tmsub_sname_'+tid+'[]" type="text" class="form-control" id="tmsub_sname_'+tid+'[]" />';

  var cellTwo = row.insertCell(4);
  cellTwo.innerHTML='<select name="esub_department_'+tid+'_'+i+'[]" id="esub_department_'+tid+'_'+i+'" class="form-control" multiple="multiple" >'+document.getElementById('department_text').value+'</select>';

  var cellTwo = row.insertCell(5);
  cellTwo.innerHTML='<input name="tm_imax_'+tid+'[]"   type="text" class="form-control " id="tm_imax_'+tid+'[]"  maxlength="3" />';

  var cellTwo = row.insertCell(6);
  cellTwo.innerHTML='<input name="tm_vmax_'+tid+'[]"   type="text" class="form-control " id="tm_vmax_'+tid+'[]"  maxlength="3" />';

  var cellTwo = row.insertCell(7);
  cellTwo.innerHTML='<input name="tm_emax_'+tid+'[]"   type="text" class="form-control " id="tm_emax_'+tid+'[]"  maxlength="3" />';

  var cellTwo = row.insertCell(8);
  cellTwo.innerHTML='<input name="tm_pmark_'+tid+'[]"   type="text" class="form-control " id="tm_pmark_'+tid+'[]"  maxlength="3" />';

  var cellTwo = row.insertCell(9);
  cellTwo.innerHTML='<select name="eroom_no_'+tid+'[]" id="eroom_no_'+tid+'[]" class="form-control"><option value="">--Sel--</option>'+document.getElementById('eroom_no_text').value+'</select>';

    $('#esub_department_'+tid+'_'+i).multipleSelect({ });
}

/////////////////////Remove Row////////////////////////////
function texam_deleteRow(tid)
{
    // grab the element again!
    var tbl = document.getElementById('mymarkTable_'+tid);
    // grab the length!
    var lastRow = tbl.rows.length;
    if (lastRow > 2){
    var r=confirm("Confirm to remove!");
    if (r==true)
    {
     tbl.deleteRow(lastRow-1);  }
    }
}

 $(document).ready(function() {
   $('.multiple_check').multipleSelect({ });
 });
</script>
  </body>
</html>
