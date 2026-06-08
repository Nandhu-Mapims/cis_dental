<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
  $course_name_ref=$_POST['course_name'];
  $semester_name_ref=$_POST['semester_name'];
  $report_type_ref=$_POST['report_type'];
  ///////////////Update Log////////////////
  $log_object=array($url_ref,'View','Successful',$course_name_ref.','.$semester_name_ref.','.$report_type_ref,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);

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
$c_reg=$row_c_academic['ug_academic_year'];
$c_add=$row_c_academic['uga_academic_year']; 
$academic_year_array['U.G']=(substr($c_add,0,4)>substr($c_reg,0,4)?$c_add:$c_reg);
$academic_year_array['P.G']=$row_c_academic['pg_academic_year'];
$academic_year_exam=$row_c_academic['exam_academic_year'];
$academic_year_array['EXAM']=explode(',',$academic_year_exam);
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


      <section class="panel">
      <header class="panel-heading">
      Filter
      </header>
      <div class="panel-body">
      <div class="form">

        <div class="form-group ">
        <label  class="control-label col-sm-2">
        Course & Academic year
        </label>
        <div class="col-sm-3">
          <select name="course_name" id="course_name" class="form-control"   onchange="this.form.submit()">
     <option value="">--Select Course--</option>
     <?
     $ref_course_id='';
     $ref_academic_year='';
     $ref_course_name='';
     $ref_degree_name='';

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
           $a_year_temp1=explode('-',$academic_year_array[$course_name]);
                $a_year_1=$a_year_temp1[0];
           if($full_part_time=='Full Time')
          $full_part_time='FT';
          else
          $full_part_time='PT';

           echo '<optgroup label="'.$course_name.' | '.$degree_name.$department_name.' | '.$full_part_time.$self_finance_label.'">';

           for($i=$a_year_1;$i>=$year_of_start;$i--)
      {
      $ac_year=$i.'-'.($i+1);
      if($academic_year_array[$course_name]==$ac_year || in_array($ac_year,$academic_year_array['EXAM'])==true)
      {
      if($course_name_ref==$c_id.'___'.$ac_year)
      {
      $ref_course_id=$c_id;
      $ref_academic_year=$ac_year;
      $ref_course_name=$course_name;
      $ref_degree_name=$degree_name.$department_name;
        echo '<option value="'.$c_id.'___'.$ac_year.'" selected="selected">'.$degree_name.$department_name.' | '.$ac_year.'</option>';
      }
      else
      echo '<option value="'.$c_id.'___'.$ac_year.'">'.$degree_name.$department_name.' | '.$ac_year.'</option>';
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
            <label   class="control-label col-sm-2">Year<span class="text-danger" >*</span></label>
            <div class="col-sm-4">
              <?

            $sql_section='SELECT * FROM basic_setup_course_tb WHERE id="'.$ref_course_id.'"  AND del=1 ORDER BY course_name ASC';
            $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
            $row_section=mysqli_fetch_array($result_section);
            $c_id=$row_section['id'];
            $total_semester=$row_section['total_semester'];
            for($i=1;$i<=$total_semester;$i++)
            {
            if($semester_name_ref==$i || $semester_name_ref=='')
            {
              $semester_name_ref=$i;
              echo '<label><input name="semester_name" type="radio" id="semester_name"   value="'.$i.'"  checked> '.$i.' &nbsp; </label>';
            }
            else
            echo '<label><input name="semester_name" type="radio" id="semester_name"  value="'.$i.'" > '.$i.' &nbsp; </label>';
            }

             ?>

            </div>
        </div>
        <div class="form-group ">
          <label  class="control-label col-sm-2">Subject Category
          </label>
          <div class="col-sm-3">
               <?
                    $c1=$c2='';
                    if($report_type_ref=='exam')
                    $c2=' checked ';
                    else
                    {
                         $c1=' checked ';
                         $report_type_ref='timetable';
                    }
               ?>
               <label><input name="report_type" type="radio" id="report_type" <?PHP echo $c1 ?>  value="timetable"  > Time Table &nbsp; </label>
               <label><input name="report_type" type="radio" id="report_type" <?PHP echo $c2 ?>  value="exam"  > Exam &nbsp; </label>

          </div>
     </div>

      <div class="form-group ">
        <label  class="control-label col-sm-2">
        </label>
        <div class="col-sm-2"> <input type="submit" name="Submit" value="Go"   class="btn btn-danger btn-md"  />
        </div>
     <?

     if($ref_academic_year!=''  && $ref_course_name!='' && $ref_course_id!=''   && $semester_name_ref!='')
     { ?>
<div class="col-sm-3">
         <input type="button" name="Submit" value="Print" class="btn btn-info" onclick="callPrintContent('form_details_panel','1','')" />  </div>
         <?PHP } ?>
      </div>
 <?PHP } ?>



        <?

        if($ref_academic_year!=''  && $ref_course_name!='' && $ref_course_id!=''   && $semester_name_ref!='')
        {
          $a_year_temp=$ref_academic_year;
          $course_name=$ref_course_name;
          $degree_name=$ref_course_id;
          $semester_name=$semester_name_ref;
          $academic_type='regular';

          $subject_category_array=array();
          $department_array=array();
          $sql_dept="SELECT * FROM  staff_dept_master WHERE del=1  ORDER BY d_order ASC";
          $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_dept);
          while(($row_dept=mysqli_fetch_array($result_dept))!=false)
          {
          $r_department_name=$row_dept['name'];
          $r_id=$row_dept['id'];
          $r_department_name=stripslashes($r_department_name);
          $department_array[$r_id]=$r_department_name;
          }

          $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM  subject_master WHERE del=1  ORDER BY category_order ASC");
          while(($row_dept=mysqli_fetch_array($result_dept))!=false)
          {
          $r_department_name=$row_dept['category_name'];
          $r_id=$row_dept['id'];
          $r_department_name=stripslashes($r_department_name);
          $subject_category_array[$r_id]=$r_department_name;
          }



          $block_details_array=array();
          $block_details_string='';
          if($report_type_ref=='timetable')
          {
          $sql_section='SELECT * FROM blocks_tb WHERE  del=1   ORDER BY block_name ASC';
          $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
          while(($row_section=mysqli_fetch_array($result_section))!=false)
          {
             $block_id=$row_section['id'];
             $blocks_name=$row_section['block_name'];
             $blocks_name=stripslashes($blocks_name);
             $sql_sroom='SELECT * FROM rooms_tb WHERE  del=1  AND block_id="'.$block_id.'" ORDER BY room_name ASC';
             $result_sroom=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sroom);
             if(mysqli_num_rows($result_sroom)>0){
             while(($row_sroom=mysqli_fetch_array($result_sroom))!=false)
             {
               $r_room_id=$row_sroom['id'];
               $r_room_name= $row_sroom['room_name'];
               $r_room_name=stripslashes($r_room_name);
               $block_details_array[$r_room_id]=$r_room_name;
             }
             }
           }
          }



          $sql_sub="SELECT * FROM basic_setup_subject_tb WHERE del=1 AND academic_year='$a_year_temp' AND course_id='$degree_name' AND semester_no='$semester_name' ORDER BY subject_order ASC";
          $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
          if(mysqli_num_rows($result_sub)>0)
          {
            $final_result='<div>
                   <table border="0" cellpadding="0" cellspacing="0" width="100%" class="table">

                           <tr>
                  <td height="35" ><strong>Course</strong></td>
                      <td nowrap width="70%">'.convertNYear($semester_name_ref,$course_name).' year | '.$ref_degree_name.'</td>
                   </tr>
                   <tr>
                      <td height="35"  width="10%" nowrap><strong>Academic Year</strong> </td>
                      <td >'.$a_year_temp.'</td>

                    </tr></table>


                      <table width="100%" border="0" cellspacing="0" cellpadding="5" class="table table-bordered" style="margin:0px;">
                      <thead>
                      <tr bgcolor="#F4F4F4">
                      <th width="10%" nowrap="nowrap" height="30" ># </th>
                      <th width="10%" >Category</th>
                      <th width="10%" nowrap="nowrap" >Subject Id </th>
                      <th width="20%" nowrap="nowrap" >Subject Name </th>
                      <th width="20%" nowrap="nowrap" >Department </th>
                      '.($report_type_ref=='timetable'?'
                      <th width="20%" nowrap="nowrap" >Room No. </th>
                      <th width="10%" nowrap="nowrap" >Batch </th>
                      <th width="10%" nowrap="nowrap" >Period </th>':'
                      <th width="5%" nowrap="nowrap" >Internal </th>
                      <th width="5%" nowrap="nowrap" >Viva </th>
                      <th width="5%" nowrap="nowrap" >Theory </th>
                      <th width="5%" nowrap="nowrap" >Pass Mark </th>').'
                      </tr>
                      </thead><tbody> ';

            $counter=1;
            while(($row_section=mysqli_fetch_array($result_sub))!=false)
            {
                $s_id=$row_section['id'];
                $subject_id=$row_section['subject_id'];
                $a_subject_name=$row_section['subject_name'];
			$a_subject_category=$row_section['subject_category'];
 			$a_subject_enable=$row_section['subject_enable'];
                $a_subject_name=stripslashes($a_subject_name);


                if($report_type_ref=='timetable'){
                $sql_tsub="SELECT * FROM basic_subject_tt_tb WHERE del=1 AND rid='$s_id'  ORDER BY id ASC";
                $result_tsub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_tsub);
                $total_row=mysqli_num_rows($result_tsub);
                if($total_row>0)
                {
                  $scount=1;
                  $final_result.='<tr bgcolor="#F0F0F0">
                  <td><strong>'.$counter.'</strong></td>
                  <td height="30"><strong>'.$subject_category_array[$a_subject_category].'</strong></td>
                  <td><strong>'.$subject_id.'</strong></td>
                  <td colspan="5"><strong>'.$a_subject_name.'</strong></td>
                  </tr>';

                  while(($row_tsection=mysqli_fetch_array($result_tsub))!=false)
                  {
                      $t_s_id=$row_tsection['id'];
                      $t_a_subject_category=$row_tsection['subject_category'];
                      $t_subject_id=$row_tsection['subject_id'];
                      $t_a_subject_name=$row_tsection['subject_name'];
           			$t_a_department=$row_tsection['department'];
           			$t_s_batch=$row_tsection['s_batch'];
           			$t_room_no=$row_tsection['room_no'];
           			$t_a_department_array=array();
           			$t_a_department_array=explode(',',$t_a_department);
                      $t_subject_id=stripslashes($t_subject_id);
                      $t_a_subject_name=stripslashes($t_a_subject_name);
                      $dept_str='';
                      foreach($t_a_department_array as $dptstr)
                      $dept_str.=$department_array[$dptstr].', ';

                      $sql_sub=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.from_date FROM timetable_tb AS A INNER JOIN basic_subject_tt_tb AS B ON A.subject_id=B.id WHERE A.del=1 AND A.academic_year='$a_year_temp' AND A.course_id='$degree_name' AND A.current_year='$semester_name' AND A.academic_type='$academic_type' AND A.from_date!='0000-00-00' AND B.del=1 AND B.id='$t_s_id' ORDER BY A.from_date ASC LIMIT 0,1"));
                      $form_date_ref=$sql_sub[0];

                      $sql_sub=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.to_date FROM timetable_tb AS A INNER JOIN basic_subject_tt_tb AS B ON A.subject_id=B.id WHERE A.del=1 AND A.academic_year='$a_year_temp' AND A.course_id='$degree_name' AND A.current_year='$semester_name' AND A.academic_type='$academic_type' AND A.to_date!='0000-00-00' AND B.del=1 AND B.id='$t_s_id' ORDER BY A.to_date DESC LIMIT 0,1"));
                      $to_date_ref=$sql_sub[0];

                      if($form_date_ref && $form_date_ref!='0000-00-00')
                      $form_date_ref=date('d-m-y',strtotime($form_date_ref));
                      else
                      $form_date_ref='';

                      if($to_date_ref && $to_date_ref!='0000-00-00')
                      $to_date_ref=date('d-m-y',strtotime($to_date_ref));
                      else
                      $to_date_ref='';


                      $final_result.='<tr>
                      <td height="30">'.$counter.'.'.$scount.'</td>
                      <td>'.$subject_category_array[$t_a_subject_category].'</td>
                      <td>'.$t_subject_id.'</td>
                      <td>'.$t_a_subject_name.'</td>
                      <td>'.substr($dept_str,0,-2).'</td>
                      <td>'.$block_details_array[$t_room_no].'</td>
                      <td>'.($t_s_batch==1?'Yes':'-').'</td>
                      <td>'.$form_date_ref.' to '.$to_date_ref.'</td>
                      </tr>';

                      $scount++;

                  }
                  $counter++;
                }
               }
               else if($a_subject_enable==1) {

                   $sql_tsub="SELECT * FROM basic_subject_marks_tb WHERE del=1 AND rid='$s_id'  ORDER BY id ASC";
                   $result_tsub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_tsub);
                   $total_row=mysqli_num_rows($result_tsub);
                   if($total_row>0)
                   {
                     $scount=1;
                     $final_result.='<tr bgcolor="#F0F0F0">
                     <td><strong>'.$counter.'</strong></td>
                     <td height="30"><strong>'.$subject_category_array[$a_subject_category].'</strong></td>
                     <td><strong>'.$subject_id.'</strong></td>
                     <td colspan="6"><strong>'.$a_subject_name.'</strong></td>
                     </tr>';

                     while(($row_tsection=mysqli_fetch_array($result_tsub))!=false)
                     {
                         $t_s_id=$row_tsection['id'];
                         $t_a_subject_category=$row_tsection['subject_category'];
                         $t_subject_id=$row_tsection['subject_id'];
                         $t_a_subject_name=$row_tsection['subject_name'];
              			$t_a_department=$row_tsection['department'];
                         $t_a_imax=$row_tsection['internal_max'];
                         $t_a_vmax=$row_tsection['viva_max'];
                         $t_a_emax=$row_tsection['external_max'];
                         $t_a_pmark=$row_tsection['pass_mark'];
              			$t_a_department_array=array();
              			$t_a_department_array=explode(',',$t_a_department);
                         $t_subject_id=stripslashes($t_subject_id);
                         $t_a_subject_name=stripslashes($t_a_subject_name);
                         $dept_str='';
                         foreach($t_a_department_array as $dptstr)
                         $dept_str.=$department_array[$dptstr].', ';






                         $final_result.='<tr>
                         <td height="30">'.$counter.'.'.$scount.'</td>
                         <td>'.$subject_category_array[$t_a_subject_category].'</td>
                         <td>'.$t_subject_id.'</td>
                         <td>'.$t_a_subject_name.'</td>
                         <td>'.substr($dept_str,0,-2).'</td>
                         <td>'.$t_a_imax.'</td>
                         <td>'.$t_a_vmax.'</td>
                         <td>'.$t_a_emax.'</td>
                         <td>'.$t_a_pmark.'</td>
                         </tr>';

                         $scount++;

                     }
                     $counter++;
                   }

               }


            }
            $final_result.='</tbody></table> </div>';
          }
        }

        ?>





           <?
               $att_header=array();
               if($report_type_ref=='timetable')
                    $att_header[0]='Time Table | Subject List';
               else
                    $att_header[0]='Exam | Subject List';
 
                    callPrintHeader($att_header,'1');

           ?>

             <div class="form-group ">
               <div class="col-sm-12">
            <div class="col-sm-12" id="form_details_panel">
               <?PHP echo $final_result ?>
            </div>
            </div>
            </div>

       </div>
      </div>
      </section>


               </div>
        </div>


  </form>
  </aside>
  </div>
  </section>
  </section>
  <!--main content end-->
  </section>
  <span id="update_script">  </span>
  <?PHP   echo $basic_js_details_array['basic']; ?>


  </body>
</html>
