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
  if($_POST['Submit']=='Update')
  {

  $student_list=$_POST['student_list'];
  $student_list=addslashes($student_list); 


    if($student_list){
      $sql_row=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],  "SELECT ref_id  FROM internship_att_roster ORDER BY  ref_id DESC"));
      $att_ref_id=$sql_row[0]+1;

      $department=$_POST['department'];
      $from_date=$_POST['from_date'];
      $to_date=$_POST['to_date'];
      $from_time=$_POST['from_time'];
      $to_time=$_POST['to_time'];
      $room_no=$_POST['room_no']; 
      for($i=0;$i<=sizeof($department);$i++)
      {
      $final_dept=$department[$i];
      $final_fdate=$from_date[$i];
      $final_tdate=$to_date[$i];

      $final_ftime=$from_time[$i];
      $final_ttime=$to_time[$i];
      $final_rno=$room_no[$i];
      $final_gid=$g_id[$i];
      $final_dept=addslashes($final_dept);
      $final_rno=addslashes($final_rno);
      $final_gid=addslashes($final_gid);
      if($final_ftime)$final_ftime=addslashes($final_ftime.':00');
      if($final_ttime)$final_ttime=addslashes($final_ttime.':00');
      if($final_fdate)
      $final_fdate=date('Y-m-d',strtotime($final_fdate));
      if($final_tdate)
      $final_tdate=date('Y-m-d',strtotime($final_tdate));


            if($final_dept && $final_fdate && $final_tdate && $final_rno){ 
            $sql_query="INSERT INTO internship_att_roster(ref_id, student_list, department, from_date, to_date, from_time, to_time,  room_no, created_dt, created_ip, created_by) VALUES ('$att_ref_id', '$student_list', '$final_dept', '$final_fdate', '$final_tdate', '$final_ftime', '$final_ttime', '$final_rno',  '$a_user_dt', '$a_user_ip', '$a_username') ";
            $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
 
          }
    }

    }



  if($result)
  {
  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are added...</div>';
  $log_object=array($url_ref,'Update','Successful',$att_ref_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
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
$batch_no_ref=$_POST['batch_no'];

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
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'].$basic_style_details_array['drop_down']; ?>
<style>
.marks{ width:50px; padding-left:5px; padding-right:2px;}
.ms-drop {width: 100%; }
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


    <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >


       <section class="panel">
       <header class="panel-heading">
       <?PHP echo $fbatch_no ?>
       </header>
       <div class="panel-body">
       <div class="form">

         <div class="form-group ">
             <label for="course_name" class="control-label col-sm-2">Course & Year <span class="text-danger" >*</span></label>
             <div class="col-sm-5">
               <select name="course_name[]" id="course_name" class="form-control" multiple onchange="callGetRegno()">
           
          <?PHP 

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
                 
                 
                $a_year_temp1=explode('-',$academic_year_array[$course_name]['regular']);
               $a_year_1=$a_year_temp1[0];

                 for($i=$a_year_1;$i>=$year_of_start;$i--)
                 {
                    $ac_year=$i.'-'.($i+1);

                    $cstr=$c_id.'___'.$ac_year.'___regular'; 
                    $sql_batch=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT batch_no FROM basic_subject_batch_tb WHERE course_id="'.$c_id.'" AND academic_year="'.$ac_year.'" AND current_year="'.$course_duration.'" AND academic_type="regular" AND del=1 ORDER BY batch_no+0 DESC LIMIT 0,1'));
                    $total_batch_ref=1;
                    if($sql_batch[0]>0)
                    $total_batch_ref=$sql_batch[0];
                    $batch='A';
                    $fbatch_no='';
                 echo '<optgroup label="'.$course_name.' | '.$degree_name.$department_name.' | '.$ac_year.' | Regular">';
                    for($b=1;$b<=$total_batch_ref;$b++)
                    { 
                    echo '<option value="'.$cstr.'___'.$b.'">'.$degree_name.$department_name.' | Reg | '.$ac_year.' | '.$batch.'</option>';  
                    $batch++;
                    }  
                echo '</optgroup>';
                    
                } 
                 
                 
                 
                 
                 
                 $a_year_temp1=explode('-',$academic_year_array[$course_name]['additional']);
                 $a_year_1=$a_year_temp1[0];
                

                 for($i=$a_year_1;$i>=$year_of_start;$i--)
                 {
                    $ac_year=$i.'-'.($i+1);
                     
                      $cstr=$c_id.'___'.$ac_year.'___additional'; 
                    $sql_batch=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT batch_no FROM basic_subject_batch_tb WHERE course_id="'.$c_id.'" AND academic_year="'.$ac_year.'" AND current_year="'.$course_duration.'" AND academic_type="additional" AND del=1 ORDER BY batch_no+0 DESC LIMIT 0,1'));
                    $total_batch_ref=1;
                    if($sql_batch[0]>0)
                    $total_batch_ref=$sql_batch[0];
                    $batch='A';
                    $fbatch_no='';
                      echo '<optgroup label="'.$course_name.' | '.$degree_name.$department_name.' | '.$ac_year.' | Additional">';
                     
                    for($b=1;$b<=$total_batch_ref;$b++)
                    { 
                    echo '<option value="'.$cstr.'___'.$b.'">'.$degree_name.$department_name.' | Add | '.$ac_year.' | '.$batch.'</option>';  
                    $batch++;
                    }   
                      echo '</optgroup>';
                } 
                 
                 
               }
               ?>
           </select>
             </div>
         </div>


         <div class="form-group ">
             <label for="course_name" class="control-label col-sm-2">Student List<span class="text-danger" >*</span></label>
             <div class="col-sm-8">
                 <textarea name="student_list" id="student_list" class="form-control" required ></textarea>
             </div>
           </div>

 

<?
$final_department_str='';
$department_array=array();
$sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  master_setup WHERE category="Internship Department"  AND del!=0 ORDER BY category_order ASC');
while(($row_section=mysqli_fetch_array($sql_section))!=false)
{
$a_id=$row_section['id'];
$category_name=$row_section['category_name'];
$department_array[$a_id]=$category_name;
$final_department_str.='<option value="'.$a_id.'">'.$category_name.'</option>';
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


$final_student_profile.=' 
 <div class="form-group ">
 <div class="col-sm-9"><table width="700" cellpadding="3" cellspacing="0" id="internshipTable" class="table table-bordered">
<tr bgcolor="#DDDDDD">
<td width="5%" valign="middle" nowrap="nowrap" rowspan="2">S.No.</td>
<td width="30%"  valign="middle" nowrap="nowrap" rowspan="2">Department</td>
<td width="15%" valign="middle" nowrap="nowrap" rowspan="2">From</td>
<td width="15%"  height="15" valign="middle" nowrap="nowrap" rowspan="2">To</td>
<td width="20%" colspan="2">Timings (24 hrs format)</td>
<td width="10%" valign="middle" nowrap="nowrap" rowspan="2">Room No</td>
<td width="5%" rowspan="2"></td>
</tr>
<tr bgcolor="#DDDDDD">
<td width="10%" valign="middle" nowrap="nowrap">In</td>
<td width="10%"  height="15" valign="middle" nowrap="nowrap">Out</td>
</tr>
 <tr>
<td height="30" valign="middle" nowrap="nowrap" >1</td>
<td valign="middle" nowrap="nowrap">
<select name="department[]" id="department_0"  class="form-control" style="width:150px;"><option value="">--Select--</option> '.$final_department_str.'</select></td>
<td valign="middle" ><input name="from_date[]" id="from_date_0" class="form-control calendar" type="text" maxlength="10" placeholder="dd-mm-yyyy"  /></td>
<td valign="middle" ><input name="to_date[]" id="to_date_0" class="form-control calendar" type="text" maxlength="10" placeholder="dd-mm-yyyy" /></td>
<td valign="middle" ><input name="from_time[]" id="from_time_0" class="form-control dtime" type="text" maxlength="5"   /></td>
<td valign="middle" ><input name="to_time[]" id="to_time_0" class="form-control dtime" type="text" maxlength="5"   /></td>
<td><select name="room_no[]" id="room_no_0"  class="form-control" style="width:100px;"><option value="">--Select--</option>'.$block_details_string.'</select></td>
<td></td>
    </tr> </table></div></div>
 <div class="form-group ">
  <div class="col-sm-9 text-right">
  <input name="button3" class="btn btn-sm btn-info " onclick="ex_subject_addRow()" title="Add Row" value="+" type="button">
</div></div>';

echo $final_student_profile;
?>



      <div class="form-group ">
    <div class="col-sm-offset-2 col-sm-10 padding-tb15">
<button class="btn  btn-danger" name="Submit" type="submit" value="Update">Save</button>
<input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111) ?>" />
</div>  </div>
 
        </div>
       </div>
       </section>




<?PHP   echo $report ?>

                    </form>
                    </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>
<textarea id="hd_dept_str" style="display:none;"><?PHP echo htmlentities($final_department_str,ENT_QUOTES); ?></textarea>
<textarea id="hd_room_str" style="display:none;"><?PHP echo htmlentities($block_details_string,ENT_QUOTES); ?></textarea>
 <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['date_picker'].$basic_js_details_array['drop_down']; ?>
 <script src="intern_holiday_roster.js"></script>

 <?PHP if($final_student_profile) echo '<script>$(document).ready(function() { callDatepicker(); $("#course_name").change(function(){}).multipleSelect({ filter: true });  });</script>'; ?>
  </body>
</html>
