<?PHP 
session_start();
if(!$_SESSION['stclgusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
		<?PHP   echo $basic_style_details_array['basic']; ?>
    <style>
    .shide{ display:none; }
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
			   <!-- Popup message-->

         <section class="panel">
           <div class="panel-body">

             <?
                 $req_from_month=$_REQUEST['m'];
                 $current_date=date('Y-m-d');
                 if($req_from_month=='')
                 {
                   $req_from_month=date('Y-m').'-01';
                 }

                 $current_month=date('M Y',strtotime($req_from_month));


                 $pre_from_month=date('Y-m-d',strtotime($req_from_month.' -1 month'));
                 $next_from_month=date('Y-m-d',strtotime($req_from_month.' +1 month'));
                 $pre_month_link="m=".$pre_from_month;
                 $next_month_link="m=".$next_from_month;
                 $pre_month=date('M Y',strtotime($pre_from_month));
                 $next_month=date('M Y',strtotime($next_from_month));

                 if(strtotime($pre_month) < strtotime('2016-11-01') )
                  $pre_month_link='#';
                 if(strtotime($next_from_month) >= strtotime($current_date.'+2 month') )
                  $next_month_link='#';



             ?>
             <div class="form-group" id="session_ref">
             <div class="col-xs-3 text-center"> <a href="sub_time_table.php?<?PHP echo $pre_month_link ?>" class="btn btn-default"> &lt; &lt; <?PHP echo $pre_month ?></a>
             </div>
               <div class="col-xs-6 text-center">
               <h4>  <?PHP echo $current_month ?> </h4>

               </div>
                 <div class="col-xs-3 text-center">
               <a href="sub_time_table.php?<?PHP echo $next_month_link ?>" class="btn btn-default">  <?PHP echo  $next_month  ?> &gt; &gt;</a>
             </div>
             </div>

             <?
             include_once('staff_attendance.php');
             $req_from_month=date('Y-m-d',strtotime($req_from_month));
             $req_to_month=date('Y-m-t',strtotime($req_from_month));

             $sql_search="SELECT * FROM staff_profile_tb WHERE del=1 AND staff_id='$a_username' ";
             $result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_search);
             $row_search=mysqli_fetch_array($result_search);
             $st_id=$row_search['id'];
             $att_category=$row_search['att_category'];                                      
             $late_permission=getLPTime($att_category);

             $course_name_array=array();
             $degree_name_array=array();
             $room_details_array=array();
             $subject_list_array=array();
             $subject_subcat_array=array();
             $period_list_array=array();
             
             ?>
        /*     $sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1 ORDER BY c_order ASC';
               $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
               while(($row_section=mysqli_fetch_array($result_section))!=false)
                 {
                  $c_id=$row_section['id'];
                  $degree_name=$row_section['degree_name'];
                  $course_name=$row_section['course_name'];
                  $department_short_name=$row_section['department_short_name'];

                  $degree_name=stripslashes($degree_name);
                  $department_name=stripslashes($department_name);
                  if(trim($department_short_name)!='' && trim($department_short_name)!='-')
                  $department_short_name=' - '.$department_short_name;
                  else
                  $department_short_name='';
                  $degree_name_array[$c_id]=$degree_name.$department_short_name;
                  $course_name_array[$c_id]=$course_name;
                }

                
                $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM  subject_master WHERE del=1 AND category='Timetable' ORDER BY category_order ASC");
                while(($row_dept=mysqli_fetch_array($result_dept))!=false)
                {
                $r_department_name=$row_dept['category_name'];
                $r_id=$row_dept['id'];
                $r_department_name=stripslashes($r_department_name);
                $subject_subcat_array[$r_id]=$r_department_name;
                }
                */
                
        <div class="form-group ">
            <label  class="control-label col-sm-2">
            Course
            </label>
            <div class="col-sm-2">
             <select name="course_name" id="course_name" class="form-control" onchange="this.form.submit()" >
            <option value="">--Select Course--</option>
            <?
            $ref_course_id='';
            $ref_academic_year='';
            $ref_current_year='';
            $ref_course_name='';
            $ref_academic_type='';
            $course_list_string='';
            $selected_course_name='';
            $ref_subject_id='';

            $course_name_ref=$_POST['course_name'];
            $subject_id_ref=$_POST['subject_id'];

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
             if($course_name=='U.G')
             $course_duration--;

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


            $ac_year=$academic_year_array[$course_name]['regular'];//$i.'-'.($i+1);
            echo '<optgroup label="'.$degree_name.$department_name.' | '.$ac_year.' | Regular" />';
            for($i=1;$i<=$course_duration;$i++)
            {
            $cyear=$i;
            $cyear_label=convertNYear($cyear, $course_name);

            if($course_name_ref==$c_id.'___'.$ac_year.'___'.$cyear)
            {
                 $ref_course_id=$c_id;
                 $ref_academic_year=$ac_year;
                 $ref_course_name=$course_name;
                 $ref_current_year=$cyear;
                 $ref_academic_type='Regular';
                 $selected_course_name=$cyear_label.'  '.$degree_name.$department_name;
                 $course_list_string=$ref_course_id.'___'.$ref_academic_year.'___'.$ref_current_year.'___'.$ref_academic_type.'___'.$ref_course_name;
                 echo '<option value="'.$c_id.'___'.$ac_year.'___'.$cyear.'" selected="selected">'.$cyear_label.' Year </option>';
            }
            else
               echo '<option value="'.$c_id.'___'.$ac_year.'___'.$cyear.'">'.$cyear_label.' Year </option>';
           }
            echo '</optgroup>';
                
            if($academic_year_array[$course_name]['additional']){
                $ac_year=$academic_year_array[$course_name]['additional'];//$i.'-'.($i+1);
                echo '<optgroup label="'.$degree_name.$department_name.' | '.$ac_year.' | Additional" />';
                for($i=1;$i<=$course_duration;$i++)
                {
                $cyear=$i;
                $cyear_label=convertNYear($cyear, $course_name);

                if($course_name_ref==$c_id.'___'.$ac_year.'___'.$cyear)
                {
                     $ref_course_id=$c_id;
                     $ref_academic_year=$ac_year;
                     $ref_course_name=$course_name;
                     $ref_current_year=$cyear;
                     $ref_academic_type='Regular';
                     $selected_course_name=$cyear_label.'  '.$degree_name.$department_name;
                     $course_list_string=$ref_course_id.'___'.$ref_academic_year.'___'.$ref_current_year.'___'.$ref_academic_type.'___'.$ref_course_name;
                     echo '<option value="'.$c_id.'___'.$ac_year.'___'.$cyear.'" selected="selected">'.$cyear_label.' Year </option>';
                }
                else
                   echo '<option value="'.$c_id.'___'.$ac_year.'___'.$cyear.'">'.$cyear_label.' Year </option>';
               }
                echo '</optgroup>';
            }
            }

            ?>
            </select>
            </div>
            </div>

            <div class="form-group ">
            <label  class="control-label col-sm-2">
            Subject
            </label>
            <div class="col-sm-3">
              <select name="subject_id" id="subject_id" class="form-control" onchange="this.form.submit()"  >
                  <option value="">--Select Subject--</option>
            <?
            if($ref_course_id){
            $subject_subcat_array=array();
            $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM  subject_master WHERE del=1 AND category='Timetable' ORDER BY category_order ASC");
            while(($row_dept=mysqli_fetch_array($result_dept))!=false)
            {
            $r_department_name=$row_dept['category_name'];
            $r_id=$row_dept['id'];
            $r_department_name=stripslashes($r_department_name);
            $subject_subcat_array[$r_id]=$r_department_name;
            }

            $subject_list_array=array();
            $subject_list_string='';
            $subject_list_string1='';
            $subject_list_string2='';
            $subject_batch_flag=0;

 $staff_authentication_str=staffAuthentication("B.");

$sql_sub="SELECT A.subject_id, A.subject_name, B.id, B.subject_id, B.subject_name, B.subject_category, B.s_batch, B.department FROM basic_setup_subject_tb AS A INNER JOIN basic_subject_tt_tb AS B ON A.id=B.rid WHERE A.del=1 AND A.academic_year='$ref_academic_year' AND A.course_id='$ref_course_id' AND A.semester_no='$ref_current_year' AND B.del=1 $staff_authentication_str ORDER BY A.subject_order ASC";
//echo $sql_sub;
            $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
            while(($row_tsection=mysqli_fetch_array($result_sub))!=false)
            {
                $subject_id=$row_tsection[0];
                $subject_name=$row_tsection[1];
                $t_sid=$row_tsection[2];
                $t_subject_id=$row_tsection[3];
                $t_subject_name=$row_tsection[4];
                $t_subject_cat=$row_tsection[5];
                $t_batch=$row_tsection[6];
                $t_dept=$row_tsection[7];

                $subject_id=stripslashes($subject_id);
                $subject_name=stripslashes($subject_name);
                $t_subject_id=stripslashes($t_subject_id);
                $t_subject_name=stripslashes($t_subject_name);
                $t_subject_cat=$subject_subcat_array[$t_subject_cat];

                  $fname=$t_subject_id.' | '.$t_subject_name.' | '.$t_subject_cat;
                  if($t_sid==$subject_id_ref)
                  {
                    echo '<option value="'.$t_sid.'" selected>'.$fname.'</option>';
                    $ref_subject_id=$t_sid;
                  }
                  else
                    echo '<option value="'.$t_sid.'">'.$fname.'</option>';
                 }
               }
            ?>
          </select>
          </div>
        </div>



          <?PHP if($ref_course_id && $ref_academic_year && $ref_current_year && $ref_subject_id)         
                
                
                $sub_batch=array();
                $bch_str='A';
                for($bch=1;$bch<=26;$bch++)
                $sub_batch[$bch]=$bch_str++;
                
              //  $sql_dt=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT from_time FROM activity_time_tb WHERE id=1')); 
                $f_date=$sql_dt['from_time']; 
                $c_date=strtotime($a_user_dt);
                $today_date=strtotime(date('Y-m-d'));
                            
             $time_table='
             <table width="100%"   border="0" cellpadding="0" cellspacing="0" class="table table-bordered">
             <thead>
             <tr>
               <th width="10%" height="35"  nowrap>Day</th>
               <th width="5%" align="center" >Period</th>
               <th width="15%" align="center" >Time</th>
               <th width="10%" align="center" >Course</th>
               <th width="5%" align="center" >Batch</th>
               <th width="20%" align="center" >Subject</th>
               <th width="10%" align="center" >Type</th>
               <th width="10%" align="center" >Room</th>
               <th width="15%" align="center" >E-Learning</th>
               </tr>
               </thead>
               <tbody>';
               $day_str=array('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday');

               $att_from_date=strtotime($req_from_month);
               $att_to_date=strtotime($req_to_month);
               $cur_date=date('Y-m-d',$att_from_date);
               $counter=0;
               for($m=$att_from_date;$m<=$att_to_date;$m=strtotime(date('Y-m-d',strtotime($cur_date.' +1 day'))))
               {
                 $cur_date=date('Y-m-d',$m);
                 $day=strtolower(date('l',$m));

               // timetable_tb :course_id, academic_year, current_year, academic_type, t_day, period, subject_id, batch_no, staff_id, from_date, to_date ;

               

                 if(1)//strtolower($atteandance_status[4])!='h')
                 {

                   $sql_tsub="SELECT  DISTINCT(subject_id) , course_id, academic_year, current_year, academic_type,  period, batch_no  FROM timetable_tb WHERE del=1 AND t_day='$day' AND academic_type='additional' AND subject_id='$ref_subject_id' AND current_year='$ref_current_year'  AND academic_year='$ref_academic_year' AND from_date<='$cur_date' AND from_date!='0000-00-00' AND (to_date>='$cur_date' OR to_date='0000-00-00')   ORDER BY period ASC";
                   $result_tsub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_tsub);
                   $trow=mysqli_num_rows($result_tsub);
                   if($trow>0){
                   $bgcolor='';
                   $counter++;
                     if($counter%2==0)
                     $bgcolor=' bgcolor="#f4f4f4" ';

                     $rspan='';
                     if($trow>1)
                     $rspan=' rowspan="'.$trow.'" ';
                     $tt_date=date('Y-m-d',$m);
                     $time_table_day='<tr '.$bgcolor.'> <td '.$rspan.' nowrap   valign="top">'.date('d-m-Y',$m).'<br>'.ucwords($day).'</td>';

                   while(($row_tt=mysqli_fetch_array($result_tsub))!=false)
                   {

                     $tt_subject_id=$row_tt['subject_id'];
                     $tt_course_id=$row_tt['course_id'];
                     $tt_academic_year=$row_tt['academic_year'];
                     $tt_current_year=$row_tt['current_year'];
                     $tt_academic_type=$row_tt['academic_type'];
                     $tt_period=$row_tt['period'];
                     $tt_batch_no=$row_tt['batch_no'];
                     $tt_from_date=$row_tt['from_date'];
                     $tt_to_date=$row_tt['to_date'];
                     $cname=$course_name_array[$tt_course_id];
                     $ayear=convertNYear($tt_current_year, $cname);

                     $pno_str=$cname.'_'.$tt_current_year.'_'.$tt_academic_type.'_'.$day.'_'.$tt_period;
                     if($period_list_array[$pno_str]==''){
                     $period_day_string=' AND (p_days="'.$day.'" OR p_days LIKE "'.$day.',%" OR p_days LIKE "%,'.$day.'" OR p_days LIKE "%,'.$day.',%")';
                     $sql_period=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT from_time, to_time FROM  period_set_up WHERE del!=0 AND period_no="'.$tt_period.'" AND course_name="'.$cname.'" AND academic_year="'.$tt_current_year.'" AND academic_type="'.$tt_academic_type.'"  '.$period_day_string.'  ORDER BY  period_no+0 ASC');
                     $row_period=mysqli_fetch_array($sql_period);
                     $from_time=$row_period[0];
                     $to_time=$row_period[1];
                     $ftime=$ttime='';
                     if($from_time!='00:00:00' && $from_time)
                     $ftime=date('h:i a',strtotime(date('d-m-Y').' '.$from_time));
                     if($to_time!='00:00:00' && $to_time)
                     $ttime=date('h:i a',strtotime(date('d-m-Y').' '.$to_time));
                     $period_list_array[$pno_str]=$ftime.' - '.$ttime;
                     }
                     $period_time=$period_list_array[$pno_str];
                    
                     $f_tt_link=$tt_course_id.'___'.$tt_academic_year.'___'.$tt_current_year.'___'.$tt_academic_type.'___'.$tt_subject_id.'___'.$tt_period.'___'.$m;
                     $f_tt_link=md5("apdch_test_".$f_tt_link).'_____'.$f_tt_link;
                     if($subject_list_array[$tt_subject_id]['id']=='')
                     {
                       $sql_sub="SELECT  subject_id, subject_category, subject_name,  room_no, s_batch FROM basic_subject_tt_tb WHERE del=1 AND id='$tt_subject_id' ";
                       $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
                       $row_tsection=mysqli_fetch_array($result_sub);
                       $t_subject_id=$row_tsection['subject_id'];
                       $t_subject_category=$row_tsection['subject_category'];
                       $t_subject_name=$row_tsection['subject_name'];
                       $t_room_no=$row_tsection['room_no'];
                       $t_s_batch=$row_tsection['s_batch'];
                       $subject_list_array[$tt_subject_id]['id']=$t_subject_id;
                       $subject_list_array[$tt_subject_id]['name']=stripslashes($t_subject_name);
                       $subject_list_array[$tt_subject_id]['cat']=$subject_subcat_array[$t_subject_category];
                       $subject_list_array[$tt_subject_id]['room']=$room_details_array[$t_room_no];
                       $subject_list_array[$tt_subject_id]['batch']=$t_s_batch;
                     }
                     $f_sub_name=$subject_list_array[$tt_subject_id]['name'];
                     $f_sub_cat=$subject_list_array[$tt_subject_id]['cat'];
                     $f_sub_room=$subject_list_array[$tt_subject_id]['room'];
                     $f_sub_batch=$subject_list_array[$tt_subject_id]['batch'];


                     $tt_batch_str='';
                     if($f_sub_batch==1)
                     {
                       $tt_batch_list=explode(',',$tt_batch_no);
                       foreach($tt_batch_list as $btchno)
                       $tt_batch_str.=$sub_batch[$btchno].', ';
                     }
                     if($tt_batch_str)
                     $tt_batch_str=substr($tt_batch_str,0,-2);
                     else
                     $tt_batch_str='-';
                     
                     $test_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM activity_task_tb WHERE del=1 AND
                     course_id='".$tt_course_id."' AND
                     academic_year='".$tt_academic_year."' AND
                     current_year='".$tt_current_year."' AND
                     course_type='".$tt_academic_type."' AND
                     subject_id='".$tt_subject_id."' AND 
                     exam_period='".$tt_period."' AND 
                     exam_date='".$tt_date."' LIMIT 0,1")); 
                      
                     $f_dt_str=strtotime($tt_date.' '.$f_date);

                     $time_table.=$time_table_day.'
                       <td height="35" align="center" >'.$tt_period.'</td>
                       <td align="center" >'.$period_time.'</td>
                       <td   >'.$ayear.' '.$degree_name_array[$tt_course_id].(strtolower($tt_academic_type)=='additional'?" (Add.)":"") .'</td>
                       <td align="center" >'.$tt_batch_str.'</td>
                       <td align="center" >'.$f_sub_name.'</td>
                       <td align="center" >'.$f_sub_cat.'</td>
                       <td align="center" >'.$f_sub_room.'</td>
                       <td nowrap >'.(strtolower($f_sub_cat)=='lecture' || strtolower($f_sub_cat)=='e-learning' || strtolower($f_sub_cat)=='online-exam'? ($test_count>0?'<a href="subject_test.php?id='.$f_tt_link.'"  class="btn btn-sm btn-success"> Edit </a>':($today_date<=$m?' <a href="subject_test.php?id='.$f_tt_link.'" class="btn btn-sm btn-info"> Create </a>':'')).' &nbsp; '.($c_date>=$f_dt_str?'<a href="subject_report.php?id='.$f_tt_link.'"  class="btn btn-sm btn-primary"> Report  </a>':''):'').'</td>
                       </tr>';
                     $time_table_day='<tr  '.$bgcolor.'>';
                   }

                 }
               }
               }
               $time_table.='
               </tbody></table>';




               echo $time_table;

               function convertNYear($year, $ctype='1')
               {
               if(strtolower($ctype)=="u.g")
               $year_label_array=array('','I','II','III','IV','Int.','VI','VII','VIII','IX','X');
               else if(strtolower($ctype)=="p.g")
               $year_label_array=array('','I','II','III','IV','V','VI','VII','VIII','IX','X');
               else
               $year_label_array=array('','I','II','III','IV','V','VI','VII','VIII','IX','X');

               return $year_label_array[$year];
               }
             ?> </div>
                     </section>


                      </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>



   <?PHP   echo $basic_js_details_array['basic'];?>

  </body>
</html>
