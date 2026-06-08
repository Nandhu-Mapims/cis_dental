<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
} 
 
  

function getPeriodTime($f,$cname){
    
    $day=date('l',strtotime($f['date']));
    $pdate=$f['date'];
    
    $period_day_string=' AND (p_days="'.$day.'" OR p_days LIKE "'.$day.',%" OR p_days LIKE "%,'.$day.'" OR p_days LIKE "%,'.$day.',%")';
     $sql_period=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT from_time, to_time FROM  period_set_up WHERE del!=0 AND period_no="'.$f['period'].'" AND course_name="'.$cname.'" AND academic_year="'.$f['cyear'].'" AND academic_type="'.$f['atype'].'"  '.$period_day_string.'  ORDER BY  period_no+0 ASC');
     $row_period=mysqli_fetch_array($sql_period);
     $from_time=$row_period[0];
     $to_time=$row_period[1];
     $ftime=$ttime='';
     if($from_time!='00:00:00' && $from_time)
     $ftime=$pdate.' '.$from_time;
     if($to_time!='00:00:00' && $to_time)
     $ttime=$pdate.' '.$to_time; 
     
     return array($ftime,$ttime);  
}
$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
$academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
$academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year'];

$academic_oesem_array['U.G']['regular']=$row_c_academic['ug_odd_even_sem'];
$academic_oesem_array['U.G']['additional']=$row_c_academic['ug_odd_even_sem'];
$academic_oesem_array['P.G']['regular']=$row_c_academic['pg_odd_even_sem'];
 
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker']; ?>
    <style>
        .calendar { float: left; }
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
 
                      	 <div class="form-group ">
                                        <div class="col-sm-12" style="text-align:right;"></div>
                                  </div>

					  <?PHP 
					   
                    
                     $sql="SELECT * FROM activity_task_tb WHERE del=1 AND
                     course_id='".$f_test_list['course']."' AND
                     academic_year='".$f_test_list['ayear']."' AND
                     current_year='".$f_test_list['cyear']."' AND
                     course_type='".$f_test_list['atype']."' AND
                     subject_id='".$f_test_list['subject']."' AND 
                     exam_date='".$f_test_list['date']."'  AND 
                     exam_period='".$f_test_list['period']."' ";  
                     $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
                     $rows=mysqli_fetch_array($result); 
                     $edit_row_id = $rows['id'];
                     $rc_from=date('d-m-Y H:i');
                     $rc_to=date('d-m-Y H:i',strtotime($rc_from.' +5 day'));
                     $is_active=1;
                     $r_exam_period=$f_test_list['period'];
					  if($edit_row_id!='')
					  {  
                            $p_id = $rows['id'];
                            $r_exam_name=$rows['exam_name'];
                            $r_exam_period=$rows['exam_period'];
                            $r_course_id=$rows['course_id'];
                            $r_course_type=$rows['course_type'];
                            $r_academic_year=$rows['academic_year'];
                            $r_current_year=$rows['current_year'];
                            $r_semester_no=$rows['semester_no'];
                            $r_subject_id=$rows['subject_id'];
                            $r_chapter_list=explode(',',$rows['chapter_list']);
                            $rc_from=$rows['from_date'];
                            $rc_to=$rows['to_date'];
                            $is_active=$rows['is_active'];
                            $total_question=$rows['total_question'];
                            
                            $r_class_info=$rows['class_info'];
                            $r_handle_link=$rows['handle_link'];
                            $r_material_link1=$rows['material_link1'];
                            $r_material_link2=$rows['material_link2'];
                            $r_assignment_link=$rows['assignment_link'];
                            $r_assignment_info=$rows['assignment_info'];
                            $r_cls_from=$rows['class_from'];
                            $r_cls_to=$rows['class_to'];
                            $r_ass_from=$rows['asmt_from'];
                            $r_ass_to=$rows['asmt_to'];
                            $rc_from=$rows['from_date'];
                            $rc_to=$rows['to_date'];
                            $rc_exam_date=$rows['exam_date'];
                            $r_created_by=$rows['created_by'];
                                
     
        
                            $r_exam_name=stripslashes($r_exam_name); 
                            $r_class_info=stripslashes($r_class_info);
                            $r_handle_link=stripslashes($r_handle_link); 
                            $r_material_link1=stripslashes($r_material_link1); 
                            $r_material_link2=stripslashes($r_material_link2); 
                            $r_assignment_link=stripslashes($r_assignment_link);
                            $r_assignment_info=stripslashes($r_assignment_info);  
                  
                  $row_section=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM basic_setup_course_tb WHERE  del=1 AND id="'.$r_course_id.'" '));
            $c_id=$row_section['id'];
            $course_name=$row_section['course_name']; 
            $degree_name=$row_section['degree_name']; 
            $department_name=$row_section['department_name']; 
            $course_list[$rc_course]['c']=$course_name;
            $course_name_ref=convertNYear($r_current_year,$course_name).' - '.stripslashes($degree_name.' '.$department_name);
            
                            
                             $att_header=array();
                              $att_header[0]=' E-Learning';
                              $att_header[1]=date('d-m-Y',strtotime($rc_exam_date)).' | '.$course_name_ref;
                              callPrintHeader($att_header);
          
					      
					      ?>
					      
				 
   <div class="col-lg-12">  
       <input type="button" name="Submit" value="Print" class="btn btn-info pull-right" onclick="callPrintContent('form_details_panel','1','')" />
       </div>
                  
       <div  id="form_details_panel" >
        <?PHP            
            
             
            $sql_sub="SELECT A.subject_id, A.subject_name, B.id, B.subject_id, B.subject_name, B.subject_category, B.s_batch, B.department FROM basic_setup_subject_tb AS A INNER JOIN basic_subject_tt_tb AS B ON A.id=B.rid WHERE A.del=1 AND A.academic_year='$r_academic_year' AND A.course_id='$r_course_id' AND A.semester_no='$r_semester_no' AND B.del=1 AND B.id='$r_subject_id' ORDER BY A.subject_order ASC";
          
            $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
            $row_tsection=mysqli_fetch_array($result_sub); 
            $t_subject_id=$row_tsection[3];
            $t_subject_name=$row_tsection[4];
            
            $cid_list='';
            $cid_list_str='';
            foreach($r_chapter_list as $cid){
                $cid_list.= " A.id='$cid' OR";
            }
            if($cid_list){
                $cid_list=" AND (".substr($cid_list,0,-2).")"; 
            	$sqlc="SELECT A.id, A.name, B.id, B.name FROM  basic_subject_chapter AS A INNER JOIN  basic_subject_unit AS B ON A.u_id=B.id WHERE A.del=1 AND B.del=1 AND course_id='$r_course_id' AND academic_year='$r_academic_year' AND current_year='$r_semester_no' AND subject_id='$r_subject_id'  $cid_list  ORDER BY B.u_order ASC, A.c_order ASC";
                $resultc=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sqlc); 
                if(mysqli_num_rows($resultc)>0){ 
                    $temp_unit_str=array();
                    while(($rowc=mysqli_fetch_array($resultc))!=false)
                    { 
                        $cpt_id=$rowc[0];
                        $cpt_name=$rowc[1]; 
                        $unt_id=$rowc[2];
                        $unt_name=$rowc[3];   
            			$temp_unit_str[$unt_id]['u']=stripslashes($unt_name);
            			$temp_unit_str[$unt_id]['c'][]=stripslashes($cpt_name); 
                    }
                    foreach($temp_unit_str as $uid => $udetails){
                        
                        $cid_list_str.='<strong>'.$udetails['u'].': </strong><i>'.implode(', ',$udetails[c]).'</i>';
                    }
                }
            }
            
             if($staff_list_array[$r_created_by]==''){
            $sql_staff="SELECT A.id, A.staff_id, A.staff_title, A.staff_name, A.staff_initial FROM staff_profile_tb AS A  WHERE A.del=1   AND A.staff_id='$r_created_by' ";
             $result_staff=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_staff);
             while(($row_staff=mysqli_fetch_array($result_staff))!=false)
             {
               $st_id=$row_staff['id'];
               $staff_id=$row_staff['staff_id'];
               $name_title=$row_staff['staff_title'];
               $staff_name=$row_staff['staff_name'];
               $staff_initial=$row_staff['staff_initial'];
               $st_label=stripslashes(trim($name_title.'. '.$staff_initial.' '.$staff_name)).' ('.$staff_id.')';
               $staff_list_array[$r_created_by]=$st_label;
             }
        }
         
        $created_by= $staff_list_array[$r_created_by];  
        

            
            
            $exam_details['title']=stripslashes($r_exam_name);
            $exam_details['course']=$course_name_ref;
            $exam_details['subject']=stripslashes($t_subject_id.' - '.$t_subject_name);
            $exam_details['unit']=$cid_list_str;
            $exam_details['date']=($rc_from?"From ".date('h:i a',strtotime($rc_from)):'').
            ($rc_to?" to ".date('h:i a',strtotime($rc_to)):'');
            $exam_details['period']=$r_exam_period.' ('.($r_cls_from?date('h:i a',strtotime($r_cls_from)):'').
            ($r_cls_to?" to ".date('h:i a',strtotime($r_cls_to)):'').')';
            
            $table_row_details='
            <table width="70%" class="table-bordered" cellpadding="5">
            <tr>
            <td width="20%" height="30" class="border_top border_left border_right border_bottom">E-learning</td>
            <td width="80%" class="border_top border_right border_bottom">'.$exam_details['title'].'</td>
            </tr>
            <tr>
            <td height="30" class="border_left border_right border_bottom">Course</td>
            <td class="border_right border_bottom">'.$exam_details['course'].'</td>
            </tr>
            <tr>
            <td height="30" class="border_left border_right border_bottom">Subject</td>
            <td class="border_right border_bottom">'.$exam_details['subject'].'</td>
            </tr>
            <tr>
            <td height="30" class="border_left border_right border_bottom">Handle by</td>
            <td class="border_right border_bottom">'.$created_by.'</td>
            </tr>
            <tr>
            <td height="30" class="border_left border_right border_bottom">Unit</td>
            <td class="border_right border_bottom">'.$exam_details['unit'].'</td>
            </tr>
            <tr>
            <td height="30" class="border_left border_right border_bottom">Date</td>
            <td class="border_right border_bottom">'.date('d-m-Y',strtotime($rc_exam_date)).'</td>
            </tr>
            <tr>
            <td height="30" class="border_left border_right border_bottom">Period</td>
            <td class="border_right border_bottom">'.$exam_details['period'].'</td>
            </tr>
            
            <tr>
            <td height="30" valign="top" class="border_left border_right border_bottom">Class Details</td>
            <td class="border_right border_bottom"> <div class="list-group-item-text">'.$r_class_info.' </div>
            <div class="list-group-item-text"  >
                    '.($r_handle_link?'<p>Live Lecture: <a href="'.$r_handle_link.'" target="_blank">'.$r_handle_link.'</a> </p>':'').
                    ($r_material_link1?'<p> Material Link1: <a href="'.$r_material_link1.'"  target="_blank">'.$r_material_link1.'</a> </p>':'').
                    ($r_material_link2?'<p> Material Link2: <a href="'.$r_material_link2.'" target="_blank">'.$r_material_link2.'</a> </p>':'').' 
            </div></td>
            </tr>
            <tr>
            <td height="30" valign="top" class="border_left border_right border_bottom">Assessment Details</td>
            <td class="border_right border_bottom"> <div class="list-group-item-text">'.$r_assignment_info.'</div>
            <div class="list-group-item-text"  >
            '.($r_assignment_link?'<p> Assignment Link: <a href="'.$r_assignment_link.'" target="_blank"   >'.$r_assignment_link.'</a> </p>':'').' 
            </div></td>
            </tr>
            
            <tr>
            <td height="30" class="border_left border_right border_bottom">Test Time</td>
            <td class="border_right border_bottom">'.$exam_details['date'].'</td>
            </tr>
            <tr>
            <td height="30" class="border_left border_right border_bottom">Total Question</td>
            <td class="border_right border_bottom">'.$total_question.'</td>
            </tr>
            
            
            ';
            
            
      $sql_question=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM  activity_question_tb WHERE del=1 AND exam_id='$edit_row_id' ORDER BY q_order ASC");
      $final_question_list=array();
      while(($row_question=mysqli_fetch_array($sql_question))!=false)
      {
        $q_id=$row_question['id'];
        $q_question=$row_question['question'];
        $q_answer=$row_question['answer'];
        $q_order=$row_question['q_order'];
        $q_question=stripslashes($q_question); 
        $q_answer=stripslashes($q_answer);  
        
        $final_question_list[$q_id]['que']=$q_question;
        $final_question_list[$q_id]['ans']=$q_answer; 
      }
      
         

        $student_marks=array();
        $sql_sub="SELECT A.id, A.academic_year, A.register_no, A.student_name, A.student_initial, A.course_id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND B.del=1 AND A.course_id='$r_course_id' AND B.course_id='$r_course_id' AND B.academic_year='$r_academic_year'  AND B.current_year='$r_current_year' AND B.academic_batch='$r_course_type' ORDER BY FIELD(B.academic_type , '','Regular','Additional','Break'),  A.student_name ASC, A.student_initial ASC"; 
        $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub); 
        $total_student=mysqli_num_rows($result_sub);
        $student_mark_list='<table width="50%"  class="table-bordered" cellpadding="8">
            <thead> 
            <tr bgcolor="#CCC">
            <th height="30" class="border_top border_left border_right border_bottom" width="5%">S.No</th>
            <th class="border_top border_right border_bottom" width="20%" nowrap >Admission No.</th>
            <th class="border_top border_right border_bottom" width="35%">Name</th> 
            <th class="border_top border_right border_bottom" width="10%">Attended</th>
            <th class="border_top border_right border_bottom" width="10%">Correct</th>
            <th class="border_top border_right border_bottom" width="10%">Wrong</th>
            <th class="border_top border_right border_bottom" width="10%" nowrap>Not Answer</th>
            </tr>
            </thead>';
            $scount=0;
            
        while(($row_section=mysqli_fetch_array($result_sub))!=false)
        {
            $s_id=$row_section[0];
            $academic_year=$row_section[1];
            $register_no=$row_section[2];
            $student_name=$row_section[3];
            $student_initial=$row_section[4];
            $course_id=$row_section[5];
            $student_name=stripslashes($student_name);
            $student_initial=stripslashes($student_initial);
            
        
            
            $sql_mark=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.question_id, A.cmarks, A.marks, B.a_status FROM  activity_marks_tb AS A INNER JOIN activity_answer_tb AS B ON B.id=A.a_no WHERE A.del=1 AND B.del=1 AND B.exam_id='$edit_row_id' AND B.register_no='$register_no' ");
            $m_details=array();
            if(mysqli_num_rows($sql_mark)>0){
                $student_marks['att']++; 
                while(($row_mark=mysqli_fetch_array($sql_mark))!=false)
                {
                    $m_qid=$row_mark[0];
                    $m_cmark=$row_mark[1];
                    $m_mark=$row_mark[2];
                    $m_status=$row_mark[3];
                    
                    
                    $final_question_list[$m_qid]['att']++; 
                    $m_details['att']++;
                    if($m_cmark==$m_mark){
                    $final_question_list[$m_qid]['cr']++; 
                    $m_details['cr']++;
                    }
                    else if($m_mark==""){
                    $final_question_list[$m_qid]['na']++; 
                    $m_details['na']++;
                    }
                    else if($m_cmark!=$m_mark){
                    $final_question_list[$m_qid]['wa']++; 
                    $m_details['wa']++;
                    } 
                }
                $student_marks['cr']+=$m_details['cr'];
                $student_marks['na']+=$m_details['na'];
                $student_marks['wa']+=$m_details['wa'];
            }
            
            $student_mark_list.='<tr>
            <td height="30" class="border_left border_right border_bottom">'.(++$scount).'</td>
            <td class="border_right border_bottom">'.$register_no.'</td>
            <td class="border_right border_bottom" nowrap>'.$student_name.' '.$student_initial.'</td>
            <td class="border_right border_bottom" align="right">'.($m_details['att']+0).'</td>
            <td class="border_right border_bottom" align="right">'.($m_details['cr']+0).'</td>
            <td class="border_right border_bottom" align="right">'.($m_details['wa']+0).'</td>
            <td class="border_right border_bottom" align="right">'.($m_details['na']+0).'</td>
            </tr>';
     
        
        } 
        $student_mark_list.='</table>';
        $avg_pre=0;
        if($student_marks['att']>0){
            $avg_pre=round((($student_marks['cr']/$student_marks['att'])*$total_question),0);
        }
        
        $table_row_details.=' 
            <tr>
            <td height="30" class="border_left border_right border_bottom">Attended</td>
            <td class="border_right border_bottom"><strong>'.($student_marks['att']+0).'</strong> of '.$total_student.'</td>
            </tr>
            <tr>
            <td height="30" class="border_left border_right border_bottom">Average</td>
            <td class="border_right border_bottom"><strong>'.$avg_pre.'%</strong></td>
            </tr>
            </table>';
            if($total_question>0){ 
                
        $table_row_details.='<div style="page-break-before:always; clear:both; width:100%; height:10px;">&nbsp;</div>
        '.$student_mark_list.'
            <div style="page-break-before:always; clear:both; width:100%; height:10px;">&nbsp;</div>
            
            <table width="80%"  class="table-bordered" cellpadding="8">
            <thead> 
            <tr bgcolor="#CCC">
            <th height="30" class="border_top border_left border_right border_bottom" width="5%">S.No</th>
            <th class="border_top border_right border_bottom" width="40%" >Question</th>
            <th class="border_top border_right border_bottom" width="15%">Answer</th>
            <th class="border_top border_right border_bottom" width="10%">Attended</th>
            <th class="border_top border_right border_bottom" width="10%">Correct</th>
            <th class="border_top border_right border_bottom" width="10%">Wrong</th>
            <th class="border_top border_right border_bottom" width="10%">Not Answer</th>
            </tr>
            </thead>';
        $q_count=1;
        
        foreach($final_question_list as $qid => $qdetails){
            
            $table_row_details.='<tr>
            <td height="30" class="border_left border_right border_bottom">'.$q_count.'</td>
            <td class="border_right border_bottom">'.$qdetails['que'].'</td>
            <td class="border_right border_bottom">'.$qdetails['ans'].'</td>
            <td class="border_right border_bottom" align="right">'.($qdetails['att']+0).'</td>
            <td class="border_right border_bottom" align="right">'.($qdetails['cr']+0).'</td>
            <td class="border_right border_bottom" align="right">'.($qdetails['wa']+0).'</td>
            <td class="border_right border_bottom" align="right">'.($qdetails['na']+0).'</td>
            </tr>';
            $q_count++;
        }
        $table_row_details.='</table>';
            }
        echo $table_row_details.'</div>';
        
            
	  }
					  
					  ?>
 





								 
                             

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
 
  </body>
</html>
