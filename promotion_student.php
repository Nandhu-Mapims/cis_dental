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
  if($_POST['Submit']=='Go')
  {
    $view_str=$exam_name_ref.'-'.$course_name_ref.' - '.$roll_no_list_ref;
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
$academic_year_array['U.G']=$row_c_academic['ug_academic_year'];
$academic_year_array['P.G']=$row_c_academic['pg_academic_year'];
$academic_year_exam=$row_c_academic['exam_academic_year'];
$academic_year_array['EXAM']=explode(',',$academic_year_exam);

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
          $ref_promote_year=array();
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
         $sql_dept="SELECT DISTINCT(exam_id) FROM  cia_promotion_config WHERE del=1";
         $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_dept);
         $exam_id_string='';
         while(($row_dept=mysqli_fetch_array($result_dept))!=false)
         {
              $ex_id=$row_dept[0];
              $exam_id_string.=' exam_name="'.$ex_id.'" OR';
         }
         if($exam_id_string)
         {
         $exam_id_string=' AND ('.substr($exam_id_string,0,-2).') ';




         $exam_name_string=' academic_year="'.$academic_year_array['U.G'].'" OR academic_year="'.$academic_year_array['P.G'].'" OR';
         foreach($academic_year_array['EXAM'] as $eac_year)
         $exam_name_string.=' academic_year="'.$eac_year.'" OR';
         $exam_name_string=' AND ('.substr($exam_name_string,0,-2).') ';

           $sql_section='SELECT DISTINCT(course_name) FROM basic_setup_course_tb WHERE  del=1 ORDER BY c_order ASC';
             $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
             $atype_array=array('Regular', 'Additional');
             while(($row_section=mysqli_fetch_array($result_section))!=false)
               {
                $course_name=$row_section['course_name'];

                foreach($atype_array as $atype)
                {
                  $sql_acyear=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT DISTINCT(academic_year) FROM  cia_setup WHERE del=1 AND course_name="'.$course_name.'" AND academic_type="'.$atype.'" '.$exam_name_string.$exam_id_string.'   ORDER BY academic_year DESC');
                  while(($row_acyear=mysqli_fetch_array($sql_acyear))!=false)
                  {
                    $ac_year=$row_acyear[0];
                    $sql_exam=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, exam_name, exam_internal, exam_viva, exam_external, mark_option FROM  cia_setup WHERE del=1 AND course_name="'.$course_name.'" AND academic_year="'.$ac_year.'"  AND academic_type="'.$atype.'" AND exam_status="0" ORDER BY id ASC');
                    echo '<optgroup label="'.$course_name.' | '.$ac_year.' ('.$atype.')">';
                    while(($row_exam=mysqli_fetch_array($sql_exam))!=false)
                    {
                      $exam_id=$row_exam[0];
                      $exam_name=$row_exam[1];
            			$exam_internal=$row_exam[2];
            			$exam_viva=$row_exam[3];
            			$exam_external=$row_exam[4];
            			$mark_option=$row_exam[5];
                         $exam_name1=$exam_name;
                         $exam_name=$exam_name_array[$exam_name];
                      if($exam_name_ref==$exam_id)
                    {
                     $ref_academic_year=$ac_year;
                     $ref_course_name=$course_name;
                     $ref_academic_type=$atype;
                     $ref_exam_id=$exam_id;
                     $ref_exam_label['exam_name_id']=$exam_name1;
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
              echo '<label for="course_name" class="control-label col-sm-2">'.$degree_name.' | '.$ref_academic_year.'</label><div class="col-sm-10">';
              for($i=1;$i<=$total_semester;$i++)
              {
              if($course_name_ref==$c_id.'___'.$i || $course_name_ref=='')
              {
              $ref_course_id=$c_id;
              $ref_current_year=$i;
              $course_name_ref=$c_id.'___'.$i;
              $ref_exam_label['course']=convertNYear($i, $course_name).' - '.$degree_name;
              echo '<label><input type="radio" name="course_name"  value="'.$c_id.'___'.$i.'" checked> '.$i.' Year </label> ';
              $split_ac=explode('-',$ref_academic_year);
              $ref_promote_year['next']['ayear']=($split_ac[0]+1).'-'.($split_ac[1]+1);
              $ref_promote_year['next']['cyear']=$i+1;
              $ref_promote_year['current']['ayear']=$ref_academic_year;
              $ref_promote_year['current']['cyear']=$i;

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




         <div class="form-group"  id="f_status">
                          <div class="col-sm-offset-2 col-sm-10">
         <button class="btn btn-danger" name="Submit" type="submit" value="Go">Go</button>
                          </div>
                      </div>

     <?
          } ?>



       <?
        if($ref_academic_year && $ref_course_name && $ref_academic_type  && $ref_exam_id && $ref_course_id && $ref_current_year && $_POST['Submit']=='Go')
       {

       $scat_order_str='';
       $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM  subject_master WHERE del=1 AND category='Type' ORDER BY category_order ASC");
       while(($row_dept=mysqli_fetch_array($result_dept))!=false)
       {
       $r_department_name=$row_dept['category_name'];
       $r_id=$row_dept['id'];
       $r_department_name=stripslashes($r_department_name);
       $subject_type_array[$r_id]=$r_department_name;
       $scat_order_str.="'$r_id',";
       }
       if($scat_order_str)
       $scat_order_str=", FIELD(B.subject_category,".substr($scat_order_str,0,-1).")";

       $promotion_details=array();
       $sql_section='SELECT * FROM  cia_promotion_config WHERE exam_id="'.$ref_exam_label['exam_name_id'].'"  AND del=1 ORDER BY subject_count ASC';
       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
       while(($row_section=mysqli_fetch_array($result_section))!=false)
       {
            $s_id=$row_section['id'];
            $promotion_details[$s_id]['scount']=$row_section['subject_count'];
            $promotion_details[$s_id]['smove']=$row_section['move_to'];
            $promotion_details[$s_id]['sconstrain']=$row_section['s_constrain'];
       }


       $sql_section="SELECT A.exam_date, A.exam_session, A.internal_max, A.viva_max, A.external_max, A.pass_mark, B.subject_id, B.subject_name, B.subject_category, B.rid, C.subject_name, C.short_subject_name FROM cia_schedule_tb AS A INNER JOIN basic_subject_marks_tb AS B ON A.subject_id=B.subject_id  INNER JOIN basic_setup_subject_tb AS C ON C.id=B.rid WHERE A.del=1 AND B.del=1 AND A.academic_year ='$ref_academic_year'  AND A.current_year ='$ref_current_year'  AND A.academic_type ='$ref_academic_type'  AND A.course_id ='$ref_course_id' AND  A.exam_name='$ref_exam_id' AND C.del=1 AND C.academic_year='$ref_academic_year' AND C.course_id='$ref_course_id' AND C.semester_no='$ref_current_year' AND C.subject_enable=1 ORDER BY C.subject_order+0 ASC".$scat_order_str;
       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
       $subject_id_list=array();
       $subject_id_string1='';
       $subject_id_string2='';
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
        $c_rid=$row_section[9];
        $c_rsub_name=$row_section[10];
        $c_rshort_sub_name=$row_section[11];
        if($c_rshort_sub_name=='')
        $c_rshort_sub_name=$c_rsub_name;
        $c_subject_category=$subject_type_array[$c_subject_cat];
        $c_subject_id=stripslashes($c_subject_id);
        $c_subject_name=stripslashes($c_subject_name);
        $tmark=$c_internal_max+$c_viva_max+$c_external_max;
        $subject_id_list[$c_rid]['name']=stripslashes($c_rsub_name);
        $subject_id_list[$c_rid]['sname']=stripslashes($c_rshort_sub_name);
        $subject_id_list[$c_rid]['exam'][$c_subject_id]['id']=$c_subject_id;
        $subject_id_list[$c_rid]['exam'][$c_subject_id]['pmark']=$c_pass_mark;
        $subject_id_list[$c_rid]['exam'][$c_subject_id]['tmark']=$tmark;
        $subject_id_list[$c_rid]['exam'][$c_subject_id]['cat']=$c_subject_category;
       }
       $total_no_of_subject=0;
       $total_subject_marks=0;
       $tcolspan=7;
       $theory_practial_list=array();
       $theory_practial_marks=array();
       $max_sub_marks_str='';
       foreach($subject_id_list as $rsubid => $rsub_details)
       {
         $esize=sizeof($rsub_details['exam'])+1;
         $tcolspan+=$esize;
        $tmark=0;
        $max_ssub_marks_str='';
        foreach($rsub_details['exam'] as $subid => $sub_details)
        {
          $tmark+=$sub_details['tmark'];
          $scat=$sub_details['cat'];
          $theory_practial_list[$scat][$rsubid]=$subid;
          $theory_practial_marks['I'][$scat][]=$sub_details['tmark'];
          $max_ssub_marks_str.=' subject_id="'.$subid.'" OR';
          $max_sub_marks_str.=' subject_id="'.$subid.'" OR';
        }
        $subject_id_list[$rsubid]['tmark']=$tmark;
        if($max_ssub_marks_str)
        {
          $max_ssub_marks_str=' AND ('.substr($max_ssub_marks_str,0,-2).') ';
          $sql_max=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT SUM(t_marks) AS TMARK FROM cia_marks_tb WHERE del=1 AND exam_name="'.$ref_exam_id.'" AND course_id="'.$ref_course_id.'" AND academic_year="'.$ref_academic_year.'" AND current_year="'.$ref_current_year.'" AND academic_type="'.$ref_academic_type.'" AND t_marks!="A" '.$max_ssub_marks_str.' GROUP BY register_no ORDER BY TMARK DESC'));
          $subject_id_list[$rsubid]['tmax']=$sql_max[0];
        }
        $theory_practial_marks['T'][]=$tmark;
        $total_subject_marks+=$tmark;
        $total_no_of_subject++;
       }


        $subject_details='';

         $sql_sub='SELECT GROUP_CONCAT( roll_no SEPARATOR ",") FROM cia_batch_tb WHERE del=1 AND course_id="'.$ref_course_id.'" AND academic_year="'.$ref_academic_year.'" AND academic_type="'.$ref_academic_type.'" AND current_year="'.$ref_current_year.'" ';
         $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
         $row_section=mysqli_fetch_array($result_sub);
         $roll_no=$row_section[0];
         $reg_no_string='';
         $student_regno_list=explode(',',$roll_no);
         $reg_no_tmp=implode("' OR register_no='",$student_regno_list);
         if(trim(str_replace("' OR register_no='",'',$reg_no_tmp)))
         $reg_no_string=" AND (register_no='$reg_no_tmp') ";

         $f_result_stu=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id, uregister_no, register_no, student_name, student_initial, district, pincode, post, state, street, taluk, door_no, father_name, student_gender, father_mobile_1 FROM student_profile_tb WHERE del=1 $reg_no_string ORDER BY academic_year DESC, uregister_no ASC");
         $student_regno=array();
         $student_total_marks=array();
         $student_progress_card=array();
         $student_promote_status=array();
         $counter=0;
         while(($row_stu=mysqli_fetch_array($f_result_stu))!=false)
         {
               $register_no=$row_stu['register_no'];
               $uregister_no=$row_stu['uregister_no'];
               $student_name=$row_stu['student_name'];
               $student_initial=$row_stu['student_initial'];
               $student_id=$row_stu['id'];

               $student_name=trim(stripslashes($student_name.' '.$student_initial));


               $overall_total=0;
               $overall_result=array('NONE'=>0, 'FAIL'=>0, 'AB'=>0, 'PASS'=>0);
               $sub_count=0;
               foreach($subject_id_list as $rsubid => $rsub_details)
               {
                $r_status=array();
                $c_status=0;
                $t_exam=sizeof($rsub_details['exam']);
                $c_total=0;

              foreach($theory_practial_list as $scat => $rsubtmp)
              {
                  $subid=$theory_practial_list[$scat][$rsubid];

                if($subid)
                {
                     $sub_details=$rsub_details['exam'][$subid];
               /*foreach($rsub_details['exam'] as $subid => $sub_details)
               {*/
                 $sql_marks='SELECT id, i_marks, v_marks, e_marks, t_marks, p_status FROM cia_marks_tb WHERE del=1 AND exam_name="'.$ref_exam_id.'" AND course_id="'.$ref_course_id.'" AND academic_year="'.$ref_academic_year.'" AND current_year="'.$ref_current_year.'" AND academic_type="'.$ref_academic_type.'" AND subject_id="'.$subid.'" AND register_no="'.$register_no.'" ';
                 $result_marks=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_marks);
                 $row_marks=mysqli_fetch_array($result_marks);
                 $i_marks=$row_marks['i_marks'];
                 $v_marks=$row_marks['v_marks'];
                 $e_marks=$row_marks['e_marks'];
                 $t_marks=$row_marks['t_marks'];
                 $p_status=$row_marks['p_status'];
                 $m_id=$row_marks['id'];
                 if($p_status)
                 {
                   if(strtolower($t_marks)!='a' && strtolower($t_marks)!='na')
                   {
                     $c_total+=$t_marks;
                     $overall_total+=$t_marks;
                   }
                   $r_status[$p_status]++;
                 }
                 else
                 $r_status['NONE']++;
                 $c_status++;


                }
               }
               $tmp_total=$c_total;
               if($r_status['NONE']>0)
               {
                 $p_label='-';
                 $overall_result['NONE']++;
               }
               else if($r_status['NA']>0)
               {
                $overall_result['NA']++;
                $p_label='NA'; 
               }
               else if($r_status['FAIL']>0)
                {
                  $p_label='FAIL';
                  $overall_result['FAIL']++;
                }
                else if($r_status['AB']==$c_status)
                {
                  $p_label='AB';
                  $overall_result['AB']++;
                  $tmp_total='AB';
                }
                else if($r_status['PASS']==$c_status)
                {
                  $p_label='PASS';
                  $overall_result['PASS']++;
                }
                else
                {
                  $p_label='FAIL';
                  $overall_result['FAIL']++;
                }

               }
		           $student_total_marks[$student_id]=$overall_total;

               //$total_no_of_subject

                     $counter++;
               if($overall_result['NONE']==0)
               {
               $fail_count=$overall_result['NONE']+$overall_result['FAIL']+$overall_result['AB']+$overall_result['NA'];
               $pass_count=$overall_result['PASS'];
               /*$student_progress_card[$student_id]['rollno']=$register_no;
               $student_progress_card[$student_id]['regno']=$uregister_no;
               $student_progress_card[$student_id]['pass']=$pass_count;
               $student_progress_card[$student_id]['fail']=$fail_count;


               echo $register_no.'--'.$pass_count.'--'.$fail_count.'<br>';
                    */
                    foreach($promotion_details as $pid => $pdetails)
                    {
                         $move_status=$pdetails['smove'];
                         if($pdetails['sconstrain']=='less_than_equal' && $fail_count<=$pdetails['scount'])
                         {
                              $student_progress_card[$move_status][]=$register_no;
                         }
                         else if($pdetails['sconstrain']=='greater_than_equal' && $fail_count>=$pdetails['scount'])
                         {
                              $student_progress_card[$move_status][]=$register_no;
                         }
                    }

               }


         }
         $total_number_of_student=$counter;

         $move_to_list=array(
                   'pormote_next_year' => "Move to Next Year Regular/Break",
                   'break_current_year' => "Move to Current Year Break",
                   'additional_current_year' => "Move to Current Year Additional"
              );
        $move_to_year['pormote_next_year']['ayear']=$ref_promote_year['next']['ayear'];
        $move_to_year['pormote_next_year']['cyear']=$ref_promote_year['next']['cyear'];
        $move_to_year['pormote_next_year']['csyear']=convertNYear($ref_promote_year['next']['cyear'], $ref_course_name).' Year';
        $move_to_year['pormote_next_year']['atype']=$ref_academic_type;

        $move_to_year['break_current_year']['ayear']=$ref_promote_year['current']['ayear'];
        $move_to_year['break_current_year']['cyear']=$ref_promote_year['current']['cyear'];
        $move_to_year['break_current_year']['csyear']=convertNYear($ref_promote_year['current']['cyear'], $ref_course_name).' Year';
        $move_to_year['break_current_year']['atype']='Break';

        $move_to_year['additional_current_year']['ayear']=$ref_promote_year['current']['ayear'];
        $move_to_year['additional_current_year']['cyear']=$ref_promote_year['current']['cyear'];
        $move_to_year['additional_current_year']['csyear']=convertNYear($ref_promote_year['current']['cyear'], $ref_course_name).' Year';
        $move_to_year['additional_current_year']['atype']='Additional';



     if(sizeof($student_progress_card)>0)
     {
          echo '<div class="form-group "><div class="col-sm-10" >
          <table class="table table-bordered"><thead><tr>
          <th width="20%"> Title</th>
          <th width="40%">Roll No.</th>
          <th width="5%">#Total</th>
          <th width="25%">Info</th>
          </tr></thead><tbody>';
          foreach($move_to_list as $mid => $mlabel)
          {
               $m_student_total=sizeof($student_progress_card[$mid]);
               $m_student_list=implode(',',$student_progress_card[$mid]);

               echo '<tr>
                <td>'.$mlabel.'</td>
                <td> <textarea name="roll_no_list" id="roll_no_list" class="form-control">'.$m_student_list.'</textarea></td>
                <td class="text-right">'.$m_student_total.'</td>
                 <td> '. $move_to_year[$mid]['csyear'].'<br>'.
                  $move_to_year[$mid]['ayear'].'<br>'.
                  $move_to_year[$mid]['atype'].'</td>
                </tr>';
          }
          echo '</tbody></table></div>
          </div>
          <div class="form-group"  id="f_status">
                          <div class="col-sm-offset-2 col-sm-10">
         <button class="btn btn-danger" name="Submit" type="submit" value="Promote">Promote</button>
                          </div>
                      </div>
                      ';
     }

   ?>


   <?PHP } ?>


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
<?


   echo $basic_js_details_array['basic']; ?>



  </body>
</html>
