<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{

  $exam_name_ref=$_POST['exam_name'];
  $course_name_ref=$_POST['course_name'];
  $mark_option_ref=$_POST['mark_option'];
  $process_option_ref=$_POST['process_option'];
  if($_POST['Submit']=='Go')
  {
    $view_str=$exam_name_ref.'-'.$course_name_ref.' - '.$mark_option_ref.' - '.$process_option_ref;
  //////////////Update Log////////////////
  $log_object=array($url_ref,'Generate','Successful',$view_str,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);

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

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic']; ?>
<style>
.marks{ width:50px; padding-left:5px; padding-right:2px;}
.ms-drop {width: 250px; }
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
       <div class="panel-body">
       <div class="form">
         <div class="form-group ">
             <label for="course_name" class="control-label col-sm-2">Exam <span class="text-danger" >*</span></label>
             <div class="col-sm-3">
          <select name="exam_name" id="exam_name" class="form-control"  onchange="this.form.submit();">
          <option value="">--Select Exam--</option>
          <?
          $ref_academic_year='';
          $ref_course_name='';
          $ref_academic_type='';
          $ref_exam_id='';
          $ref_course_id='';
          $ref_current_year='';
          $ref_subject_name='';
          $ref_mark_option='';
          $ref_exam_label=array();
          $ref_exam_option=array();
          $exam_name_array=array();
          $sql_dept="SELECT * FROM  cia_exam_name WHERE del=1  ORDER BY exam_order ASC";
          $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_dept);
          while(($row_dept=mysqli_fetch_array($result_dept))!=false)
          {
               $r_e_name=$row_dept['exam_name'];
               $r_id=$row_dept['id'];
               $r_exam_month=$row_dept['exam_month'];
               $r_e_name=stripslashes($r_e_name).($r_exam_month?" ($r_exam_month)":'');
               $exam_name_array[$r_id]=$r_e_name;
          }
           $sql_section='SELECT DISTINCT(course_name) FROM basic_setup_course_tb WHERE  del=1 ORDER BY c_order ASC';
             $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
             $atype_array=array('regular' => 'Regular', 'additional' => 'Additional');
             while(($row_section=mysqli_fetch_array($result_section))!=false)
               {
                $course_name=$row_section['course_name'];

                foreach($atype_array as $atype => $alabel)
                {
                  $sql_acyear=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT DISTINCT(academic_year) FROM  cia_setup WHERE del=1 AND course_name="'.$course_name.'" AND academic_type="'.$atype.'" AND exam_status="0" ORDER BY academic_year DESC');
                  while(($row_acyear=mysqli_fetch_array($sql_acyear))!=false)
                  {
                    $ac_year=$row_acyear[0];
                    $sql_exam=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, exam_name, exam_internal, exam_viva, exam_external, mark_option FROM  cia_setup WHERE del=1 AND course_name="'.$course_name.'" AND academic_year="'.$ac_year.'"  AND academic_type="'.$atype.'" AND exam_status="0" ORDER BY id ASC');
                    echo '<optgroup label="'.$course_name.' | '.$ac_year.' ('.$alabel.')">';
                    while(($row_exam=mysqli_fetch_array($sql_exam))!=false)
                    {
                      $exam_id=$row_exam[0];
                      $exam_name=$row_exam[1];
                 			$exam_internal=$row_exam[2];
                 			$exam_viva=$row_exam[3];
                 			$exam_external=$row_exam[4];
                 			$mark_option=$row_exam[5];
                              $exam_name=$exam_name_array[$exam_name];
                      if($exam_name_ref==$exam_id)
                    {
                     $ref_academic_year=$ac_year;
                     $ref_course_name=$course_name;
                     $ref_academic_type=$atype;
                     $ref_exam_id=$exam_id;
                     $ref_exam_label['exam_name']=$exam_name;
                     if($exam_internal==1)
                     $ref_exam_option['exam_sheet']['Internal']='I';
                     if($exam_viva==1)
                     $ref_exam_option['exam_sheet']['Viva']='V';
                     if($exam_external==1)
                     $ref_exam_option['exam_sheet']['Theory']='E';

                     $ref_exam_option['mark_option']=$mark_option;
                    echo '<option value="'.$exam_id.'" selected="selected">'.$exam_name.' </option>';
                    }
                    else
                   echo '<option value="'.$exam_id.'">'.$exam_name.' </option>';
                     }
                    echo '</optgroup>';
                  }
                }

               }
               ?>
           </select>
             </div>
         </div>
         <?
         if($ref_academic_year && $ref_course_name && $ref_academic_type && $ref_exam_id)
         {
         ?>

         <div class="form-group ">
               <?

             $sql_section='SELECT * FROM basic_setup_course_tb WHERE course_name="'.$ref_course_name.'"  AND del=1 ORDER BY course_name ASC';
             $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
             while(($row_section=mysqli_fetch_array($result_section))!=false)
             {
              $c_id=$row_section['id'];
              $total_semester=$row_section['total_semester'];
              $degree_name=$row_section['degree_name'];
              $degree_short_name=$row_section['degree_short_name'];
              $department_name=$row_section['department_name'];
              $department_short_name=$row_section['department_short_name'];
              $course_name=$row_section['course_name'];

              $degree_name=stripslashes($degree_name);
              $department_name=stripslashes($department_name);
              if(trim($department_name)!='' && trim($department_name)!='-')
              $department_name=' - '.$department_name;
              else
              $department_name='';
              echo '<label for="course_name" class="control-label col-sm-2">'.$degree_name.' | '.$department_short_name.' | '.$ref_academic_year.'</label><div class="col-sm-10">';
              for($i=1;$i<=$total_semester;$i++)
              {
              if($course_name_ref==$c_id.'___'.$i || $course_name_ref=='')
              {
              $ref_course_id=$c_id;
              $ref_current_year=$i;
              $course_name_ref=$c_id.'___'.$i;
              $ref_exam_label['course']=convertNYear($i, $course_name).' - '.$degree_name;
              echo '<label><input type="radio" name="course_name"  value="'.$c_id.'___'.$i.'" checked> '.$i.' Year </label> ';
              }
              else
              echo '<label><input type="radio" name="course_name"  value="'.$c_id.'___'.$i.'"> '.$i.' Year </label> ';
              }
              echo '</div>';
             }

             $process_type_list=array('Completed','Pending', 'Printed', 'Not Printed');
             $mark_type_array=array();
             $process_type_array=array();

             if(sizeof($mark_option_ref)==0)
             $mark_option_ref=$ref_exam_option['exam_sheet'];
             if(sizeof($process_option_ref)==0)
             $process_option_ref=$process_type_list;

               ?>
         </div>

         <div class="form-group ">
             <label for="course_name" class="control-label col-sm-2">Marks <span class="text-danger" >*</span></label>
             <div class="col-sm-8">
                <?
                foreach($ref_exam_option['exam_sheet'] as $mark_label => $marks_type)
                {
                  if(in_array($marks_type,$mark_option_ref)==true)
                  {
                    $mark_type_array[$mark_label]=$marks_type;
                    if($mark_label=='Theory')
                    $mark_label.='/Clinical';
                    echo '<label><input type="checkbox" name="mark_option[]"  value="'.$marks_type.'" checked> '.$mark_label.'  </label> &nbsp; ';
                  }
                  else
                  echo '<label><input type="checkbox" name="mark_option[]"  value="'.$marks_type.'" > '.$mark_label.'  </label> &nbsp; ';
                }
                ?>
             </div>
         </div>

         <div class="form-group ">
             <label for="course_name" class="control-label col-sm-2">Marks <span class="text-danger" >*</span></label>
             <div class="col-sm-8">
                <?
                foreach($process_type_list as $p_type)
                {
                  if(in_array($p_type,$process_option_ref)==true)
                  {
                    $process_type_array[]=$p_type;
                    echo '<label><input type="checkbox" name="process_option[]"  value="'.$p_type.'" checked> '.$p_type.'  </label> &nbsp; ';
                  }
                  else
                  echo '<label><input type="checkbox" name="process_option[]"  value="'.$p_type.'" > '.$p_type.'  </label> &nbsp; ';
                }
                ?>
             </div>
         </div>
         <div class="form-group"  id="f_status">
                          <div class="col-sm-offset-2 col-sm-10">
         <button class="btn btn-danger" name="Submit" type="submit" value="Go">Go</button>
         <?PHP if($_POST['Submit']=='Go') { ?> &nbsp; &nbsp; &nbsp;
         <input type="button" name="Submit" value="Print" class="btn btn-info" onclick="callPrintContent('att_report_span','0','marks_style_id')" /></div>
         <?PHP } ?>

                          </div>
                      </div>

     <?
          } ?>



       <?
        if($ref_academic_year && $ref_course_name && $ref_academic_type  && $ref_exam_id && $ref_course_id && $ref_current_year)
       {



       ?>


<?PHP if($_POST['Submit']=='Go') { ?>
         <div class="form-group ">
           <div class="col-sm-12" id="att_report_span">

             <?
             $final_subject_status_string='';
             $badge_class_array=array('Completed' => 'badge bg-success',
             'Pending' => 'badge bg-warning',
             'Printed' => 'badge bg-info',
             'Not Printed' => 'badge');
             $pending_status_ref=array();
             $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id, category_name  FROM  subject_master WHERE del=1 ");
             while(($row_dept=mysqli_fetch_array($result_dept))!=false)
             {
             $r_department_name=$row_dept['category_name'];
             $r_id=$row_dept['id'];
             $r_department_name=stripslashes($r_department_name);
             $subject_category_array[$r_id]=$r_department_name;
             }
             $sql_batch=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT batch_no FROM cia_batch_tb WHERE course_id="'.$ref_course_id.'" AND academic_year="'.$ref_academic_year.'" AND current_year="'.$ref_current_year.'" AND academic_type="'.$ref_academic_type.'" AND del=1 ORDER BY batch_no+0 DESC LIMIT 0,1'));
             $total_batch_ref=1;
             $f_batch_str=array();
             if($sql_batch[0]>0)
             $total_batch_ref=$sql_batch[0];
             $bstr='A';
             for($b=1;$b<=$total_batch_ref;$b++)
             {
               $f_batch_str[$b]=$bstr++;
             }



             $sql_section="SELECT A.exam_date, A.exam_session,  A.internal_max, A.viva_max, A.external_max, A.pass_mark, B.subject_id, B.subject_name, B.subject_category, C.subject_id, C.subject_name, A.id, A.batch_no  FROM cia_schedule_tb AS A INNER JOIN basic_subject_marks_tb  AS B ON A.subject_id=B.subject_id INNER JOIN basic_setup_subject_tb AS C ON C.id=B.rid  WHERE A.del=1  AND B.del=1  AND A.academic_year ='$ref_academic_year'  AND A.current_year ='$ref_current_year'  AND A.academic_type ='$ref_academic_type'  AND A.course_id ='$ref_course_id' AND  A.exam_name='$ref_exam_id' AND C.del=1 AND C.academic_year='$ref_academic_year' AND C.course_id='$ref_course_id' AND C.semester_no='$ref_current_year' AND C.subject_enable=1 ORDER BY C.subject_order ASC";
             $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);

             $counter=0;
             while(($row_section=mysqli_fetch_array($result_section))!=false)
             {
              $c_exam_date=$row_section[0];
              $c_exam_session=$row_section[1];
              $c_internal_max=$row_section[2];
              $c_viva_max=$row_section[3];
              $c_external_max=$row_section[4];
              $c_pass_mark=$row_section[5];

              $c_subject_id=$row_section[6];
              $c_subject_name=$row_section[7];
              $c_subject_cat=$row_section[8];
              $c_subject_mainid=$row_section[9];
              $c_subject_main=$row_section[10];
              $c_exam_sub_id=$row_section[11];
              $c_batch=$row_section[12];
              $c_subject_id=stripslashes($c_subject_id);
              $c_subject_name=stripslashes($c_subject_name);
              $c_subject_main=stripslashes($c_subject_main);
              $c_batch_list=explode(',',$c_batch);
              $batch_str='';
              if(sizeof($c_batch_list)==$total_batch_ref)
              $batch_str='All';
              else {
                foreach($c_batch_list as $bid)
                  $batch_str.=$f_batch_str[$bid].', ';
                $batch_str=substr($batch_str,0,-2);
              }

              $subject_label_tmp='
                <td height="35" >'.$c_subject_id.'</td>
                <td>'.$c_subject_name.'</td>
                <td>'.$subject_category_array[$c_subject_cat].'</td>
                <td>'.$batch_str.'</td>
                <td>'.date('d-m-Y',strtotime($c_exam_date)).' & '.$c_exam_session.'</td> ';


                $ref_max_marks['I']=$c_internal_max;
                $ref_max_marks['V']=$c_viva_max;
                $ref_max_marks['E']=$c_external_max;





              $print_details_text='';
              foreach($mark_type_array as $mark_label => $marks_type)
              {
                if($ref_max_marks[$marks_type]>0)
                {
                $sql_check=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM cia_omr_sheet_tb WHERE del=1 AND exam_name="'.$ref_exam_id.'" AND course_id="'.$ref_course_id.'" AND academic_year="'.$ref_academic_year.'" AND current_year="'.$ref_current_year.'" AND academic_type="'.$ref_academic_type.'" AND subject_id="'.$c_subject_id.'"  AND schedule_id="'.$c_exam_sub_id.'" AND mark_type="'.$marks_type.'" ORDER BY page_no');
                if(mysqli_num_rows($sql_check)>0)
                {
                while(($row_check=mysqli_fetch_array($sql_check))!=false)
                {
                  $folio_no=$row_check['id'];
                  $page_no=$row_check['page_no'];
                  $sheet_status=$row_check['status'];
                  $search_str=$status_str=$remarks_str=$ref_sheet='';
                  if($sheet_status==1)
                  {
                  $search_str=" AND status='Completed' ";
                  $status_str='Completed';
                  }
                  else {
                  $status_str='Pending';
                  }

                  $sql_status=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM cia_omr_log_tb WHERE del=1 AND foil_sheet_no='$folio_no' $search_str  ORDER BY created_dt DESC");
                  $row_status=mysqli_fetch_array($sql_status);
                  $sheet_id=$row_status['id'];
                  if($sheet_id)
                  {
                  $sdt=$row_status['created_dt'];
                  $ref_sheet="files/omr/".date('ym',strtotime($sdt))."/".$row_status['store_sheet'];
                  if($sheet_status!=1)
                  $remarks_str=$row_status['status'];
                  }
                  else {
                  $status_str='Printed';
                  }


                  if(in_array($status_str,$process_type_array)==true)
                  {
                    if($ref_sheet)
                    $status_str1='<a href="'.$ref_sheet.'" class="'.$badge_class_array[$status_str].'" target="_blank">'.$status_str.'</a>';
                    else
                    $status_str1='<span class="'.$badge_class_array[$status_str].'">'.$status_str.'</span>';
                    $pending_status_ref[$status_str]++;

                $final_subject_status_string.='<tr>
                <td>'.($counter+1).'</td>'.$subject_label_tmp.'
                <td>'.$mark_label.'</td>
                <td>'.$page_no.'</td>
                <td>'.$status_str1.'</td>
                <td>'.$remarks_str.'</td></tr>';
                $counter++;
                 }

                }
                }
                else {
                  if(in_array('Not Printed',$process_type_array)==true)
                  {
                  $final_subject_status_string.='<tr>
                  <td>'.($counter+1).'</td>'.
                  $subject_label_tmp.'
                 <td>'.$mark_label.'</td>
                 <td>All</td>
                 <td><span class="'.$badge_class_array['Not Printed'].'">Not Printed</span></td>
                 <td></td></tr>';
                 $pending_status_ref['Not Printed']++;
                 $counter++;
                  }
                }
               }
              }




             }
             if($final_subject_status_string){
               echo '<h3>'.$ref_exam_label['exam_name'].' | '.$ref_exam_label['course'].'</h3>';
               $total_txt='';
               foreach($process_type_array as $option)
               $total_txt.='<td  height="35" class="text-right" width="120">'.$option.'</td><td width="120"> <strong>'.($pending_status_ref[$option]+0).'</strong>'.
               ($option=='Not Printed'?' Subject':' Sheet')."</td>";

               echo '<table class="table table-bordered col-sm-6"  cellpadding="5" ><tr>'.$total_txt.'</tr></table>';

             ?>
             <table class="table table-bordered" cellpadding="3">
               <tr>
                 <td width="5%" height="35" bgcolor="#CCCCCC"><strong>#</strong></td>
                 <td width="5%" height="35" bgcolor="#CCCCCC"><strong>Subject ID</strong></td>
                 <td width="25%"  bgcolor="#CCCCCC"><strong>Name</strong></td>
                 <td width="10%"  bgcolor="#CCCCCC"><strong>Category</strong></td>
                 <td width="5%"  bgcolor="#CCCCCC"><strong>Batch</strong></td>
                 <td width="10%"  bgcolor="#CCCCCC"><strong>Date</strong></td>
                 <td width="5%"  bgcolor="#CCCCCC"><strong>M.Type</strong></td>
                 <td width="5%"  bgcolor="#CCCCCC"><strong>Page</strong></td>
                 <td width="10%"  bgcolor="#CCCCCC"><strong>Status</strong></td>
                 <td width="20%"  bgcolor="#CCCCCC"><strong>Remarks</strong></td>
               </tr>
               <?PHP echo $final_subject_status_string ?>
           </table>
           <?PHP } ?>
           </div>
       </div>
        <?PHP } } ?>


      </div>
      </div>
      </section>


                    </form>
                    </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<textarea id="marks_style_id" style="display:none;"><?PHP $style_txt="<link href='css/exam.css?v=1' rel='stylesheet' type='text/css' />"; echo htmlentities($style_txt, ENT_QUOTES); ?></textarea>
<?
   echo $basic_js_details_array['basic']; ?>



  </body>
</html>
