<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
  $category_ref=$_POST['category'];
  $course_name_ref=$_POST['course_name'];
  $subject_name_ref=$_POST['subject_name'];
	
 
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
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down']; ?>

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
          <label for="course_name" class="control-label col-sm-2">Feedback <span class="text-danger" >*</span></label>
          <div class="col-sm-3">
          <select name="category" id="category" class="form-control"  >
          <option value="">--Select--</option>
		  <?
			
			$final_feedback=array();
			
		 
			$sql_section='SELECT * FROM  feedback_master WHERE   del=1 ORDER BY from_date ASC';
			$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
			while(($row_section=mysqli_fetch_array($result_section))!=false)
			{
				$f_id=$row_section['id'];
				$f_title=$row_section['title']; 
				$f_from_date=$row_section['from_date']; 
				$f_to_date=$row_section['to_date'];
				
				if($f_from_date && $f_from_date!='0000-00-00 00:00:00')
					$f_from_date=date('d-m-Y H:i',strtotime($f_from_date));
				else
					$f_from_date='';
				
				if($f_to_date && $f_to_date!='0000-00-00 00:00:00')
					$f_to_date=date('d-m-Y H:i',strtotime($f_to_date));
				else
					$f_to_date='';
				
				if($category_ref==$f_id)
				{
					$final_feedback['id']=$f_id;
					$final_feedback['from_date']=$f_from_date;
					$final_feedback['to_date']=$f_to_date;
					$final_feedback['title']=$f_title; 
					
					echo '<option value="'.$f_id.'" selected>'.stripslashes($f_title).'</option>';
				}
				else
					echo '<option value="'.$f_id.'" >'.stripslashes($f_title).'</option>';
			}   
	     ?> 
          </select>
          </div>
          </div>	
		  
		<div class="form-group"  >
		<label  class="control-label col-sm-2"> 
		</label>
		<div class="col-sm-3"> 
		<button class="btn btn-info" name="Submit" type="submit" value="Generate">Go</button>
		<?PHP if($_POST['Submit']=='Generate')
		{ ?> 
		<input type="button" name="Submit" value="Print" class="btn btn-info" onclick="callPrintContent('feedback_report_span','0','')" /> 
		<?PHP } ?>
		</div> 
		</div>
		<?PHP if($final_feedback['id']) { 
	 
	    $final_feedback_id=$final_feedback['id'];
		$selected_course=array();
        $sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT DISTINCT(course_id) FROM feedback_subject WHERE  del=1 AND f_id="'.$final_feedback_id.'"');
		while(($row_section=mysqli_fetch_array($sql_section))!=false)
        {
			$selected_course[]=$row_section[0];
		}$final_course_list_array=array();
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


			$ac_year=$academic_year_array[$course_name];//$i.'-'.($i+1); 
			$tmp_clist='';
			for($i=1;$i<=$course_duration;$i++)
			{
				$cyear=$i;
				$cyear_label=convertNYear($cyear, $course_name); 
				if(in_array($c_id.'___'.$ac_year.'___'.$cyear,$selected_course)==true)
				{
					$final_course_list_array[]=array($c_id,$ac_year,$cyear,$c_id.'___'.$ac_year.'___'.$cyear,$cyear_label.' Year '.$degree_name );
					 
				}
			} 
        }
 
		
		
		
		?>
 
		
		 
		
	
		 <?PHP if($_POST['Submit']=='Generate')
		{ 
		if(sizeof($final_course_list_array)>0){
			
			$staff_order=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT GROUP_CONCAT( s_order SEPARATOR ', ') FROM staff_order "));
			$result_list=trim($staff_order[0]);
			$staff_order_list=explode(',',$result_list);
			
			$result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM  subject_master WHERE del=1 AND category='Timetable' ORDER BY category_order ASC");
			while(($row_dept=mysqli_fetch_array($result_dept))!=false)
			{
			$r_department_name=$row_dept['category_name'];
			$r_id=$row_dept['id'];
			$r_department_name=stripslashes($r_department_name);
			$subject_subcat_array[$r_id]=$r_department_name;
			}
			$sql_section='SELECT * FROM  feedback_topic WHERE   del!=0 ORDER BY category ASC, t_order ASC';
		    $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
		    $cat_topic_array=array();
		    while(($row_section=mysqli_fetch_array($result_section))!=false)
		    {
				$s_id=$row_section['id'];
				$category_name=$row_section['topic_name']; 
				$category_type=$row_section['category'];  
				$category_name=stripslashes($category_name); 
				$category_type=strtolower($category_type);
				$cat_topic_array[$category_type][$s_id]=$category_name; 
		    } 
			
			$department_array=array(); 
			$sql_section='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
			$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
			while(($row_section=mysqli_fetch_array($result_section))!=false)
			{
			$c_id=$row_section['id'];
			$category_name=$row_section['name'];
			$category_name=stripslashes($category_name);
			$department_array[$c_id]=$category_name;
			}
			 
			$current_date=date('Y-m-d');
			foreach($final_course_list_array as $cid => $cdetails)
			{
				$final_course_id=$cdetails[0];
				$final_academic_year=$cdetails[1];
				$final_current_year=$cdetails[2];
				$final_cid_str=$cdetails[3];
				$course_name_str=$cdetails[4];
				
				$f_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id), GROUP_CONCAT( A.register_no SEPARATOR ',') FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$final_course_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date')  AND B.del=1 AND B.academic_year='$final_academic_year' AND B.current_year='$final_current_year' "));
				$final_total_student=$f_result_stu[0];
				$final_student_list=explode(',',$f_result_stu[1]);
				$student_fill_status=array();
				
				
				$sql_sub="SELECT A.subject_id, A.subject_name, B.id, B.subject_id, B.subject_name, B.subject_category, B.s_batch, B.department, C.id, C.staff_id FROM basic_setup_subject_tb AS A INNER JOIN basic_subject_tt_tb AS B ON A.id=B.rid INNER JOIN feedback_subject AS C ON B.id=C.subject_id WHERE A.del=1 AND A.academic_year='$final_academic_year' AND A.course_id='$final_course_id' AND A.semester_no='$final_current_year' AND B.del=1 AND C.del=1 AND C.f_id='$final_feedback_id' AND C.course_id='$final_cid_str' AND C.staff_id!='' ORDER BY B.subject_category ASC, A.subject_order ASC"; 
				$result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
				$total_sub_count=0;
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
					$t_fbrow=$row_tsection[8];
					$t_fbstaff=$row_tsection[9];
					
					$t_subject_id=stripslashes($t_subject_id);
					$t_subject_name=stripslashes($t_subject_name);
					$t_subject_category=$subject_subcat_array[$t_subject_cat];
					
		 
					 $final_subject_type='Practical';
					 if(strtolower($t_subject_category)=='theory' || strtolower($t_subject_category)=='lecture' )
					 $final_subject_type='Theory'; 
					 $stype_str=strtolower($final_subject_type);
					 $total_topic=sizeof($cat_topic_array[$category_type])*5;
					 
					$staff_list=explode(',',$t_fbstaff); 
					foreach($staff_list as $stf_id)
					{
						$stf_id=trim($stf_id);
						if($stf_id)
						{ 
							$total_sub_count++;
							$sql_rate=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT GROUP_CONCAT(student_id SEPARATOR ",")   FROM  feedback_tb WHERE  feedback_id="'.$final_feedback_id.'" AND course_id="'.$final_cid_str.'" AND	 subject_id="'.$t_sid.'" AND staff_id="'.$stf_id.'" AND  del=1  '));
						 
							if($sql_rate[0]){ 
								$student_id_list=explode(',',$sql_rate[0]); 
								foreach($student_id_list as $stuid)
								$student_fill_status[$stuid][$stf_id]=$stf_id; 
							}
						}
					}  
				}
				
				$filled_student=0;
				$unfilled_student=0;
				$unfilled_list=array();
				foreach($final_student_list as $stuid)
				{
					if(sizeof($student_fill_status[$stuid])==$total_sub_count)
					$filled_student++;	
					else{
					$unfilled_student++;	
					$unfilled_list[$stuid]=sizeof($student_fill_status[$stuid]);
					}
				}
				 $feedback_cat_body.='<tr>
				<td height="30" >'.$course_name_str.'</td>
				<td align="right">'.($filled_student+$unfilled_student).'</td>
				<td align="right">'.$filled_student.'</td>
				<td align="right">'.$unfilled_student.'</td>
				</tr>';
				 
		
				
			} 
			 
			
			
			$print_setup=callPrintSetup(17); 
			$g_payroll_generated_by='Generated by '.$a_username.' on '.date('d-m-Y').' at '.date('h:i a');
			echo '<div class="form-group "> <div class="col-sm-10" id="feedback_report_span"><style>
			.att_vtext{
			-webkit-transform: rotate(-90deg);
			-webkit-transform-origin: right bottom;
			-moz-transform: rotate(-90deg);
			-moz-transform-origin:  right bottom;
			-o-transform: rotate(-90deg);
			-o-transform-origin:  right bottom;
			transform: rotate(-90deg);
			transform-origin:  right bottom;
			width:20px;
			font-size:12px; 
			margin-top:105px;
			font-weight:normal;
			white-space:nowrap;
			} 
			.header_table{ width:800px;} 
			#printHeaderpanel .sub-title-1 { 
			margin: 0px 10px -10px 0; 
			}
			table th.vbottom { vertical-align:bottom!important; }
			</style>';
			
			$header_text=array();
			$header_text[0]=$print_setup['title'];
			$header_text[1]=$final_feedback['title'];
			$header_text[2]='Filled Status';
			$header_text['generated_by']=$g_payroll_generated_by;
			$print_setup['page_no']='manual';
			$print_setup['c_page_no']='';
			$print_setup['hstr_inner']=1;
			$print_setup['right_text']=0;
			$print_setup['home_header']=1;
			$print_setup['footer']=1;
			$g_page_height=$print_setup['home_height'];
			$header_text1=callPrintHeader($header_text,$print_setup,'large','pass');
			$cat_body='';
			
			

		 
				
				$cat_body='<table class="table table-bordered" cellpadding="5">
				<thead>
				<tr>
				<th width="200" height="30" >Course</th>
				<th width="50" >#T</th>
				<th width="50" >Completed</th>
				<th width="50" >Pending</th>
				</tr>
				</thead>'.$feedback_cat_body.'</table>';
				
				
		 
			if($cat_body)
				echo $header_text1[0].'<div class="printingBody" style="'.($g_page_height>0?'height:'.$g_page_height.'px;':'').'">'.$cat_body.'<br><br>'.$print_setup['signature'].'</div>'.$header_text1[1];
			
			echo '</div></div>';
				
		?> 
		
		
		
	  <?}  
        } } ?>  
	
	
 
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



   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['drop_down']; ?>
<script>
 

</script>
  </body>
</html>
