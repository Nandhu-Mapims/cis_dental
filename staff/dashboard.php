<?PHP 
session_start();
if(!$_SESSION['stclgusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$a_username=$_SESSION['stclgusername_login']; 
if($_SERVER['REQUEST_METHOD']=='POST')
{
/*** F5 ****/
  $form_reset=$_POST['form_reset'];
  if($_SESSION['check_form_submit']!=$form_reset)
  {
  $_SESSION['check_form_submit']=$form_reset;
/*** F5 ****/

}//f5
}
else
{
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
 
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
		<?PHP    echo $basic_style_details_array['basic']; ?>
    <style>
    .shide{ display:none; }
    .table thead > tr > th { background: none; border-bottom: 1px; }
    .lr_title{font-size:18px; color:#fff; text-align:left; padding:10px 10px; border-bottom: dotted 1px #F4F4F4; background-color:#D2259F;}
    .leave_request{ border-bottom: dotted 1px #000; margin: 0px; padding:8px 10px; }
    .leave_request_id{ font-size:16px; font-weight:bold; padding:0px; margin:0px; }
    .leave_request_status{ font-size:14px; padding:0px; margin:0px; }.title .value{ font-size:18px;  line-height:28px; }
    </style>
  </head>

  <body>

  <section id="container" >

      <!--header start-->
      <?PHP    require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP    require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
		  <?PHP    echo $breadcrumb_details ?>
              <div class="row">
				<?PHP 
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
			  else
			  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">'; ?>
			
		   <div class="row">	                   
                                <?PHP 
                                           $today_date2=date('Y-m-d');
                         $sql_chapter = 'SELECT 
        c.*, IF(cr.id IS NULL, 0, 1) AS is_read 
    FROM circular_tb c LEFT JOIN 
        circular_read_tb cr 
    ON c.id = cr.circular_id 
        AND cr.del = 1 
        AND cr.staff_id = '.$a_username.' 
        AND cr.circular_from = "general"
    WHERE c.del = 1 
        AND DATE(c.c_date) <= "'.$today_date2.'"  
        AND DATE(c.to_date) >= "'.$today_date2.'" 
        AND (c.a_for = "all" OR c.a_for = "staff")   
        AND c.c_status = 1 ORDER BY is_read ASC, c.c_date DESC';                  
                                           
                                           
                                           
                    // $sql_chapter = 'SELECT * FROM  circular_tb WHERE del=1  AND DATE(c_date) <="'.$today_date2.'"  AND DATE(to_date) >="'.$today_date2.'" AND (a_for="all" OR a_for="staff")   AND c_status=1 ORDER BY c_date DESC'; 
                        
                    $result_chapter = mysqli_query($GLOBALS["__CIS_MYSQLI"],  $sql_chapter);
                    if (mysqli_num_rows($result_chapter) > 0) {
                    
                       
                                        

                                        while (($row_chapter = mysqli_fetch_array($result_chapter)) != false) {
                                            $event_id = $row_chapter['id'];
                                            $event_stitle =$row_chapter['s_title'];
                                            $event_title = $row_chapter['title'];
                                            $circular_from_date = $row_chapter['c_date'];
                                            $event_to_date = $row_chapter['to_date'];
                                    $event_c_attach = $row_chapter['c_attach'];
                                            $event_stitle=stripslashes(utf8_decode($event_stitle)) ;
                                            
                  /**** new or read ********/    
$sql_check_region=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id,c_read FROM circular_read_tb WHERE del=1 AND  circular_id='.$event_id.' AND staff_id='.$a_username.' AND circular_from="general"');
if(mysqli_num_rows($sql_check_region)==0){
//$new_read='<sup style="font-size: 13px;color:#e30f0f;margin-left:10px;">New</sup>'; 
$new_read='<img src="../staff/circular_new_tag.gif" />';
}
else
$new_read='<sup style="font-size: 13px;color:#1fa258;margin-left:10px;">Read</sup>';   
               
                    $event_id=$event_id.'___'.md5($event_id.'__stu_cur');
                    $circular_from_date = date('d-m-Y', strtotime($circular_from_date));
                                            $event_to_date = date('d-m-Y', strtotime($event_to_date));
                          if($event_c_attach!='') 
                          $event_c_attach_str='<div style="font-size:11px;color:#000;">Attachment: <a href="../files/circular/'.$event_c_attach.'" target="_blank"><span style="color:blue;display:inline;text-decoration:underline">'.$event_c_attach.'</span></a></div>';
                         else
                         $event_c_attach_str='';
                                            
                            //  echo '
                            //     <tr>
                            //         <td>
                            //         <h4 style="margin-bottom:0px;"><a href="circular.php?id='.$event_id.'&c=c">' . $event_stitle.' - ' . $event_title .'</a>'.$new_read.'</h4>
                            //         <div style="font-size:11px;">on ' . $event_from_date . '</div>
                            //       '.$event_c_attach_str.'
                            //         <a href="circular.php?id='.$event_id.'&c=c">Read More</a>
                            //          </td>
                            //             <td> </td>
                            //     </tr>
                            //     ';
                                
                                $circular_notification_str.='<div class="heading leave_request" >
                      <p class="leave_request_id" >
                       <div style="font-size:14px;color:#000;">' . $circular_from_date . '</div>
                      <h4 style="margin-bottom:0px;"><a href="circular.php?id='.$event_id.'&c=c" style="color:#000 !important;">' . $event_stitle.' - ' . $event_title .'</a>'.$new_read.'</h4>
                                   
                                  '.$event_c_attach_str.'
                                    <a href="circular.php?id='.$event_id.'&c=c"><span style="color:blue;font-weight:bold;">Read More</span></a>
                      </p>
                      </div>';
                                //'.(($event_to_date!=$event_from_date)? '-'.'.$event_to_date . ':'').'
                                        
                     
         }
                               }
 
                    echo  '<div class="col-sm-4"> <div class="panel green-chart" style="background-color:#fff;">
                            <div class="chart-tittle" style="background-color:#ed6464;">
                                <h3 class="title"  style="margin:0px;" ><strong>Latest Circular</strong></h3>
                                <span class="value"></span>
                            </div>
                                <div class="panel-body" style="height: 317px; overflow-y: auto; padding:0;">
                                    <div class="chart">'.$circular_notification_str.'
                                    
                                    </div>
                                </div>
                            </div>
                     
               </div>';
                       ?> 
			  
			  <?PHP
			   $sql_search="SELECT id, staff_id, staff_name, staff_initial, staff_title,  staff_gender, job_category, att_category FROM staff_profile_tb WHERE del=1 AND  staff_id='$a_username' AND (releaving_date>DATE(NOW()) OR releaving_date='0000-00-00')   ";  
              $result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_search);
              if(mysqli_num_rows($result_search)>0)
              {
              $row_search=mysqli_fetch_array($result_search);
              $st_id=$row_search[0];
              $staff_id=$row_search[1];
              $staff_name=$row_search[2];
              $staff_initial=$row_search[3];
              $staff_title=$row_search[4];
              $staff_gender=$row_search[5];
              $job_category=$row_search[6];
              $att_category=$row_search[7];
              $staff_image='';
              $created_dt=$a_user_dt;
              include_once('../staff_attendance.php');
              ///////////////////Get Attendance Setup/////////////////////
              $leave_ava_month=date('Y-m-d');
              $late_permission=getLPTime($att_category);
              $available_leave=getAvailableLeave($st_id, $leave_ava_month, $late_permission);
  
   $lp_month=$late_permission['payroll_start'];
    if($lp_month=='')
    $lp_month='01';

    ///////////////////Get Remaining CL ML OD/////////////////////
    $available_cl=$available_leave['a_cl'];
    $available_el=$available_leave['a_el'];
    $available_od=$available_leave['a_od'];
    $available_off=$available_leave['a_off'];

    $m_total_cl=$available_leave['m_cl'];
    $m_total_el=$available_leave['m_el'];
    $m_total_od=$available_leave['m_od'];
    
    /*$available_cl1=$available_cl;
    if($available_cl!='Unlimited' && $available_cl>0)
    {
    $available_cl1=$available_cl-$m_total_cl;
    if($available_cl1<0)
    $available_cl1=0;
    }
    $available_cl=$available_cl1;*/
    
    if($late_permission['o']['allow_leave']==1 && $late_permission['o']['max_leave']==1 && $available_cl!='Unlimited'){
        if($m_total_cl>=1)
        $available_cl=0;
        else
        $available_cl=1-$m_total_cl;
    }
    
    $total_leave=0;
    if($available_cl!='Unlimited')
      $total_leave+=$available_cl;
    if($available_el!='Unlimited')
      $total_leave+=$available_el;
    if($available_od!='Unlimited')
      $total_leave+=$available_od;
    if($available_off!='Unlimited')
      $total_leave+=$available_off;
if($late_permission['payroll_start']=='01')
$att_month_label=date('M Y',strtotime($leave_ava_month));
else
{
if(date('d',strtotime($leave_ava_month))>=$lp_month)
$att_month_label=date('M',strtotime($leave_ava_month)).' - '.date('M Y',strtotime($leave_ava_month." +1 month "));
else
$att_month_label=date('M',strtotime($leave_ava_month." -1 month ")).' - '.date('M Y',strtotime($leave_ava_month));
}
$permission_count=$late_permission['min_permission']+0;
$late_count=$late_permission['min_late']+0;

    echo '
 
    <div class="col-sm-4">
    <div class="panel terques-chart" style="background-color:#77509F;">
    <div class="chart-tittle" style="background-color:#502D74;">
        <h3 class="title" style="margin:0px;" ><strong>Leave Available</strong> <span class="value">'.$att_month_label.' </span></h3>

    </div>
        <div class="panel-body" style=" ">
            <div class="chart">

            <table class="table table-bordered" >
            <thead>
            <tr>
            <th height="35" width="60%" class="text-left">Leave Type</th>
            <th width="40%" class="text-center">Available </th>
            </tr>
            </thead>
            <tbody>
            <tr>
            <td class="text-left"><p style="font-size:18px;">OD</p></td>
            <td><p style="font-size:18px; font-weight:bold;">'.$available_od.'</p></td>
            </tr>
            <tr>
            <td class="text-left"><p style="font-size:18px;">CL</p></td>
            <td><p style="font-size:18px; font-weight:bold;">'.$available_cl.'</p></td>
            </tr>
            <tr>
            <td class="text-left"><p style="font-size:18px;">EL</p></td>
            <td><p style="font-size:18px; font-weight:bold;">'.$available_el.'</p></td>
            </tr>
            <tr>
            <td class="text-left"><p style="font-size:18px;">OFF</p></td>
            <td><p style="font-size:18px; font-weight:bold;">'.$available_off.'</p></td>
            </tr>
            <tr>
            <td class="text-left"><p style="font-size:18px;">Total</p></td>
            <td><p style="font-size:18px; font-weight:bold;">'.$total_leave.'</p></td>
            </tr>
            </tbody>
            </table>

            </div>
            </div>
            </div></div>';
            ?>
            <?PHP
            $result_cat=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id, category_name  FROM  subject_master WHERE del=1 ");
               while(($row_cat=mysqli_fetch_array($result_cat))!=false)
               {
               $tr_department_name=$row_cat['category_name'];
               $tr_id=$row_cat['id'];
               $tr_department_name=stripslashes($tr_department_name);
               $subject_category_array[$tr_id]=$tr_department_name;
               }
              
              $batchstr=array('1' => 'A','2' => 'B','3' => 'C','4' => 'D','5' => 'E','6' => 'F','7' => 'G','8' => 'H','9' => 'I','10' => 'J','11' => 'K','12' => 'L','1,2' => 'A,B','3,4' => 'C,D','1,3' => 'A,C','2,4' => 'B,D'); 
              
              
              $event_name='';
              $today_date=date('Y-m-d');
           
                      
                               
                            ?>
                             <div class="col-sm-4">
                                  <div class="panel green-chart" >
                            <div class="chart-tittle" style="background-color:#13D00C;">
                                <h3 class="title"  style="margin:0px;" ><strong>Exam Schedule</strong></h3>
                             
                             </div>
                                 <?PHP
                                 $sql_exam='SELECT DISTINCT(B.short_subject_name),A.exam_name,A.subject_id,A.current_year,A.exam_date,B.subject_category,A.batch_no,A.academic_type,A.exam_session FROM  cia_schedule_tb AS A INNER JOIN basic_subject_marks_tb AS B ON A.subject_id=B.subject_id WHERE A.del=1 AND B.del=1 AND A.exam_date>="'.$today_date.'" AND (A.invigilator="'.$st_id.'" OR A.invigilator LIKE "%,'.$st_id.'" OR A.invigilator LIKE "'.$st_id.',%" OR A.invigilator LIKE "%,'.$st_id.',%")  ORDER BY A.exam_date ASC';
                           //   echo $sql_exam;
                               $result_exam=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_exam);
                               while(($row_exam=mysqli_fetch_array($result_exam)))
                               {
                                   
                                $e_sub_name=$row_exam['0'];  
                                $event_name=$row_exam['1'];
                                $event_description=$row_exam['2'];
                                $exam_year=$row_exam['3'];
                                $event_from_date=$row_exam['4'];
                                $e_sub_cate=$row_exam['5'];
                                $e_sub_bat=$row_exam['6'];
                                $e_academic_type=$row_exam['7'];
                                $e_exam_session=$row_exam['8'];
                                
                                $event_from_date=date('d-m-Y',strtotime($event_from_date));
                              
                                if($subject_category_array[$e_sub_cate]=='Theory'){$batch_str=' ';}
                                else
                                {$batch_str=': Batch - '.$batchstr[$e_sub_bat].' ';}
                                
                                $sql_dept="SELECT A.exam_name,B.session_fn,B.session_an FROM  cia_exam_name AS A INNER JOIN cia_setup AS B ON B.exam_name=A.id WHERE A.del=1 AND B.del=1 AND B.id='$event_name' ORDER BY exam_order ASC";
         $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_dept);
         while(($row_dept=mysqli_fetch_array($result_dept))!=false)
         {
         $r_e_name=$row_dept['0'];
         $r_session_fn=$row_dept['1'];
         $r_session_an=$row_dept['2'];
         
         $ex_sub_bat=explode(',', $e_sub_bat);

           if(trim(strtolower($e_exam_session))=='an')
           $exam_session=$r_session_an;
           else
           $exam_session=$r_session_fn;

                                echo '<div class="panel-body" style="overflow-y: auto; padding:20px;">
                                    
                                    <h4 style="font-size:20px; font-weight:bold;">'.stripslashes(utf8_decode($r_e_name)).'</h4>
                                    <div class="leave_request_id"> <p >'.$exam_year.' Year : '.ucfirst($e_academic_type).' '.$batch_str.' : '.$subject_category_array[$e_sub_cate].' : '.$e_sub_name.'</p>
                                    <p style="font-size: 13px;font-style: italic;">on '.stripslashes($event_from_date).' Time : '.$exam_session.'</p></div>
                                </div>';
         }
                               }
    $sql_exam='SELECT DISTINCT(B.short_subject_name),A.exam_name,A.subject_id,A.current_year,A.exam_date,B.subject_category,A.batch_no,A.academic_type,A.exam_session FROM  cia_schedule_the_tb AS A INNER JOIN basic_subject_marks_tb AS B ON A.subject_id=B.subject_id WHERE A.del=1 AND B.del=1  AND (A.evaluator="'.$st_id.'" OR A.evaluator LIKE "%,'.$st_id.'" OR A.evaluator LIKE "'.$st_id.',%" OR A.evaluator LIKE "%,'.$st_id.',%")  ORDER BY A.pap_eva_frm ASC';
                          //    echo $sql_exam;
                               $result_exam=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_exam);
                               while(($row_exam=mysqli_fetch_array($result_exam)))
                               {
                                   
                                $e_sub_name=$row_exam['0'];  
                                $event_name=$row_exam['1'];
                                $event_description=$row_exam['2'];
                                $exam_year=$row_exam['3'];
                                $event_from_date=$row_exam['4'];
                                $e_sub_cate=$row_exam['5'];
                                $e_sub_bat=$row_exam['6'];
                                $e_academic_type=$row_exam['7'];
                                $e_exam_session=$row_exam['8'];
                                
                                $event_from_date=date('d-m-Y',strtotime($event_from_date));
                              
                                if($subject_category_array[$e_sub_cate]=='Theory'){$batch_str=' ';}
                                else
                                {$batch_str=': Batch - '.$batchstr[$e_sub_bat].' ';}
                                
                                $sql_dept="SELECT A.exam_name,B.session_fn,B.session_an FROM  cia_exam_name AS A INNER JOIN cia_setup AS B ON B.exam_name=A.id WHERE A.del=1 AND B.del=1 AND B.id='$event_name' ORDER BY exam_order ASC";
         $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_dept);
         while(($row_dept=mysqli_fetch_array($result_dept))!=false)
         {
         $r_e_name=$row_dept['0'];
         $r_session_fn=$row_dept['1'];
         $r_session_an=$row_dept['2'];
         
         $ex_sub_bat=explode(',', $e_sub_bat);

           if(trim(strtolower($e_exam_session))=='an')
           $exam_session=$r_session_an;
           else
           $exam_session=$r_session_fn;

                                echo '<div class="panel-body" style="overflow-y: auto; padding:20px;">
                                    
                                    <h4 style="font-size:20px; font-weight:bold;">'.stripslashes(utf8_decode($r_e_name)).'</h4>
                                    <div class="leave_request_id"> <p >'.$exam_year.' Year : '.ucfirst($e_academic_type).' '.$batch_str.' : '.$subject_category_array[$e_sub_cate].' : '.$e_sub_name.'</p>
                                    <p style="font-size: 13px;font-style: italic;">on '.stripslashes($event_from_date).' Time : '.$exam_session.'</p></div>
                                </div>';
         }
                               }
                               ?>
                               
                                 
                         </div>
                         </div></div>
<?PHP
$postleave_request_status='';
$od_request_status='';

          $status_string=array(
            '0'=>'<span style="color:#FFF; background:#FD9000; padding:2px 5px; display:inline;">Pending</span>',
            '1' => '<span style="color:#FFF; background:#337100; padding:2px 5px; display:inline;">Approved</span>',
            '2' => '<span style="color:#FFF; background:#D20000; padding:2px 5px; display:inline;">Rejected</span>',
            '3' => '<span style="color:#FFF; background:#FD00D5; padding:2px 5px; display:inline;">Cancelled</span>');
          $request_sdate= date('Y-m-d',strtotime(' -'.$late_permission['leave_apply'].' day'));
          ///////////////////////Leave Request///////////////////////
          $sql_fee="SELECT * FROM 	att_leave_request  where del=1 AND staff_id='$st_id' AND status<'4'  ORDER BY created_dt DESC LIMIT 0,5";
          $result_fee=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_fee);
          if(mysqli_num_rows($result_fee)>0)
          {
            // $leave_request_status.='<p class="lr_title">Pre Leave Request</p>';
            while(( $row_fee=mysqli_fetch_array($result_fee)))
            {
              $r_id=$row_fee['id'];
              $request_id=$row_fee['request_id'];
              $from_date=$row_fee['from_date'];
              $to_date=$row_fee['to_date'];
              $leave_type=$row_fee['leave_type'];
              $l_comments=$row_fee['comments'];
              $l_status=$row_fee['status'];
              $req_session='';
              $leave_date_string='';
              $sql_leave=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM att_leave_request_more WHERE del=1 AND request_id='$r_id' ");
              while(($row_leave=mysqli_fetch_array($sql_leave)))
              {
                $req_date=$row_leave['req_date'];
                $r_session=$row_leave['r_session'];
                $r_att=$row_leave['r_att'];
                $m_att=$row_leave['m_att'];
                
                $leave_date_string.=date('d M',strtotime($req_date)).(strtolower($r_session)!='fullday'?' ('.ucwords(substr($r_session,0,1)).')':'')." : ".(($r_att==$m_att || $l_status!=1)? $r_att.', ' : '<del>'.$r_att.'</del> '.$m_att.', ');
              }
              if($leave_date_string)
              $leave_date_string=substr($leave_date_string,0,-2);
              
              $leave_type_check=substr($leave_type,0,2);
            //   echo $leave_type_check."<br>";
            
                if($leave_type_check!="OD")
                {
                   $leave_request_status.='<div class="heading leave_request" >
                  <p class="leave_request_id" >LR'.$request_id.(trim($leave_type)?' | '.$leave_type:'').'</p>
                  <p class="leave_request_status">  '.$status_string[$l_status].' '.$leave_date_string.(trim($l_comments)?'<br>'.$l_comments:'').'</p>
                  </div>
                  '; 
                }
                else
                {
                    $od_request_status.='<div class="heading leave_request" >
                  <p class="leave_request_id" >LR'.$request_id.(trim($leave_type)?' | '.$leave_type:'').'</p>
                  <p class="leave_request_status">  '.$status_string[$l_status].' '.$leave_date_string.(trim($l_comments)?'<br>'.$l_comments:'').'</p>
                  </div>
                  '; 
                }
              
           }
          }

          ///////////////////////Permission Request///////////////////////
          $sql_fee="SELECT * FROM att_permission_request  where del=1 AND staff_id='$st_id' AND status<'4' ORDER BY created_dt DESC LIMIT 0,5";
          $result_fee=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_fee);
          if(mysqli_num_rows($result_fee)>0)
          {
            // $leave_request_statusp.='<p class="lr_title">Permission Request</p>';
            while(( $row_fee=mysqli_fetch_array($result_fee)))
            {
              $r_id=$row_fee['id'];
              $request_id=$row_fee['request_id'];
              $from_date=$row_fee['from_date'];
              $to_date=$row_fee['to_date'];
              $leave_type=$row_fee['p_type'];
              $l_comments=$row_fee['comments'];
              $l_status=$row_fee['status'];


              $date_str=date('d M',strtotime($from_date)).' : '.
              date('h:i a',strtotime($from_date)).' to '.date('h:i a',strtotime($to_date));



              $leave_request_statusp.='<div class="heading leave_request" >
              <p class="leave_request_id" >PR'.$request_id.' | '.$leave_type.'</p>
              <p class="leave_request_status">  '.$status_string[$l_status].' '.$date_str.(trim($l_comments)?'<br>'.$l_comments:'').'</p>
              </div>
              ';
           }
          }

          ///////////////////////Defaulter Request///////////////////////
          $leave_type_array=array('a'=>'Absent', 'la' => 'Late', 'pe' => 'Permission', 'p' => 'Present');
          $sql_fee="SELECT * FROM 	att_defaulter  where del=1 AND staff_id='$st_id' ORDER BY created_dt DESC LIMIT 0,5";
          $result_fee=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_fee);
          if(mysqli_num_rows($result_fee)>0)
          {
            // $leave_request_status.='<p class="lr_title">Defaulter Request</p>';
            while(( $row_fee=mysqli_fetch_array($result_fee)))
            {
              $r_id=$row_fee['id'];
              $request_id=$row_fee['request_id'];
              $from_date=$row_fee['from_date'];
              $to_date=$row_fee['to_date'];
              $leave_type=$row_fee['leave_type'];
              $leave_stype=$row_fee['leave_stype'];
              $l_comments=$row_fee['comments'];
              $l_status=$row_fee['status'];
              $fsession=$row_fee['f_session'];
              $tsession=$row_fee['t_session'];
              $req_session='';
              $date_str='';
              $fsn=$tsn='';



              $sql_leave=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM att_defaulter_more WHERE del=1 AND request_id='$r_id' ORDER BY req_date ASC");
              $leave_date_string='';
              while(($row_leave=mysqli_fetch_array($sql_leave)))
              {
                $req_date=$row_leave['req_date'];
                $r_session=$row_leave['r_session'];
                $r_a_matt=$row_leave['a_matt'];
                $r_a_eatt=$row_leave['a_eatt'];
                $r_m_att=$row_leave['m_att'];
                $r_e_att=$row_leave['e_att'];
                $r_a_info=$row_leave['a_info'];
                $ref_id=$row_leave['id'];

                if($leave_type_array[$r_m_att])
                $r_m_att=$leave_type_array[$r_m_att];
                if($leave_type_array[$r_e_att])
                $r_e_att=$leave_type_array[$r_e_att];
                if($leave_type_array[$r_a_matt])
                $r_a_matt=$leave_type_array[$r_a_matt];
                if($leave_type_array[$r_a_eatt])
                $r_a_eatt=$leave_type_array[$r_a_eatt];

                $leave_date_tmp=($r_a_matt).(($r_a_matt!=$r_a_eatt && ($r_a_eatt))? (($r_a_matt)?" & ":"").($r_a_eatt):"");
                $leave_date_tmp1=($r_m_att).(($r_m_att!=$r_e_att && ($r_e_att))? (($r_m_att)?" & ":"").($r_e_att):"");
                $fdtmp='';
                if($leave_date_tmp==$leave_date_tmp1 || $l_status!=1)
                $fdtmp=$leave_date_tmp1;
                else
                $fdtmp='<del>'.$leave_date_tmp.'</del> '.$leave_date_tmp1;

                if($leave_date_tmp1!="OD")
                {
                   $leave_date_string.=date('d M',strtotime($req_date)).(strtolower($r_session)!='fullday'?' ('.ucwords(substr($r_session,0,1)).')':'')." : ".$fdtmp.", ";  
                }
                else
                {
                    $leave_date_string1=date('d M',strtotime($req_date)).(strtolower($r_session)!='fullday'?' ('.ucwords(substr($r_session,0,1)).')':'')." : ".$fdtmp.", ";
                    $od_request_status.='<div class="heading leave_request" >
                      <p class="leave_request_id" >DR'.$request_id.' | '.$leave_type_array[$leave_type].' '.($leave_stype?' | '.$leave_stype:'').'</p>
                      <p class="leave_request_status">   '.$status_string[$l_status].' '.$leave_date_string1.(trim($l_comments)?'<br>'.$l_comments:'').'</p>
                      </div>
                      '; 
                }
                

              }
              if($leave_date_string)
              $leave_date_string=substr($leave_date_string,0,-2);
              
            //   echo $leave_date_string."hi";

                if($leave_type!="pe")
                {
                    if($leave_date_string!="")
                    {
                       $postleave_request_status.='<div class="heading leave_request" >
                      <p class="leave_request_id" >DR'.$request_id.' | '.$leave_type_array[$leave_type].' '.($leave_stype?' | '.$leave_stype:'').'</p>
                      <p class="leave_request_status">   '.$status_string[$l_status].' '.$leave_date_string.(trim($l_comments)?'<br>'.$l_comments:'').'</p>
                      </div>
                      '; 
                    }
                }
                else
                {
                    
                        $leave_request_statusp.='<div class="heading leave_request" >
                      <p class="leave_request_id" >DR'.$request_id.' | '.$leave_type_array[$leave_type].' '.($leave_stype?' | '.$leave_stype:'').'</p>
                      <p class="leave_request_status">   '.$status_string[$l_status].' '.$leave_date_string.(trim($l_comments)?'<br>'.$l_comments:'').'</p>
                      </div>
                      '; 
                    
                    
                }
              
           }
          }
          
          
          echo ' 
    <div class="col-sm-4"> <div class="panel green-chart" style="background-color:#ad2589;">
                            <div class="chart-tittle" style="background-color:#aa0a80;">
                                <h3 class="title"  style="margin:0px;" ><strong>Pre-Leave Request</strong></h3>
                                <span class="value"></span>
                            </div>
                                <div class="panel-body" style="height: 317px; overflow-y: auto; padding:0;">
                                    <div class="chart">'.$leave_request_status.'</div>
                                </div>
                            </div>
                            </div>
                            
                            <div class="col-sm-4"> <div class="panel green-chart" style="background-color:#ad7825;">
                            <div class="chart-tittle" style="background-color:#aa7a0a;">
                                <h3 class="title"  style="margin:0px;" ><strong>Post-Leave Request</strong></h3>
                                <span class="value"></span>
                            </div>
                                <div class="panel-body" style="height: 317px; overflow-y: auto; padding:0;">
                                    <div class="chart">'.$postleave_request_status.'</div>
                                </div>
                            </div>
                            </div>
                            
                            
                            <div class="col-sm-4"> <div class="panel green-chart" style="background-color:#e59393;">
                            <div class="chart-tittle" style="background-color:#ed6464;">
                                <h3 class="title"  style="margin:0px;" ><strong>OD & Permission Request</strong></h3>
                                <span class="value"></span>
                            </div>
                                <div class="panel-body" style="height: 317px; overflow-y: auto; padding:0;">
                                    <div class="chart">'.$leave_request_statusp.'
                                     <p class="lr_title">OD</p>
                                     '.$od_request_status.'
                                    </div>
                                </div>
                            </div>
                            </div>';
                      
              }
              ?>
        
       
            

           <!-- Popup message-->

                               <?PHP 
                               			
                               
                               $sql_chapter = 'SELECT * FROM  circular_tb WHERE del=1 AND (a_for!="student") AND c_status=1 AND to_date >="'.$today_date.'" ORDER BY c_date DESC';
                    $result_chapter = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_chapter);
                    if (mysqli_num_rows($result_chapter) > 0) {
                    ?>
                            <!--<section class="panel">
                         <div class="panel-body progress-panel">
                             <div class="task-progress">
                                 <h1>Circular</h1>
                             </div>
                             <div class="task-option">
                             </div>
                         </div>
                         <table class="table table-hover personal-task">
                             <tbody>
                                        <?PHP

                                        while (($row_chapter = mysqli_fetch_array($result_chapter)) != false) {
                                            $event_id = $row_chapter['id'];
                                            $event_title = $row_chapter['title'];
                                            $event_stitle = $row_chapter['s_title'];
                                            $event_from_date = $row_chapter['c_date'];
                                            $event_stitle=stripslashes(utf8_decode($event_stitle)) ;
                                           
	                                        $event_id=$event_id.'___'.md5($event_id.'__stu_cur');
                                            $event_from_date = date('d-m-Y', strtotime($event_from_date));
                                            echo '
                                <tr>
                                    <td>
                                    <h4 style="margin-bottom:0px;"><a href="circular.php?id='.$event_id.'">' . stripslashes(utf8_decode($event_title)).'</a>'.($event_stitle?'<small><br>'.$event_stitle.'</small>':''). '  </h4>
                                    <div style="font-size:11px;">on ' . stripslashes($event_from_date) . '</div>
                                    <a href="circular.php?id='.$event_id.'">Read More</a>
                                     </td>
                                        <td> </td>
                                </tr>
                                ';
                                        }
                                        ?> </tbody>
                         </table>
                     </section>-->

                        <?PHP
                    }
                    
                               $sql_chapter='SELECT title, description, from_date FROM  staff_announcement WHERE del=1  AND (a_for="all" or a_for="staff") AND from_date<="'.$today_date.'" AND to_date>="'.$today_date.'" ORDER BY from_date DESC, id ASC';
                               $result_chapter=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_chapter);
                               if(mysqli_num_rows($result_chapter)>0)
                               {
                            ?>
                             <section class="panel">
                         <div class="panel-body progress-panel">
                             <div class="task-progress">
                                 <h1>Announcements</h1>
                             </div>
                             <div class="task-option">
                             </div>
                         </div>
                         <table class="table table-hover personal-task">
                             <tbody>
                                 <?PHP
                                 
                               while(($row_chapter=mysqli_fetch_array($result_chapter)))
                               {
                                $event_title=$row_chapter['title'];
                                $event_description=$row_chapter['description'];
                                $event_from_date=$row_chapter['from_date'];
                                $event_from_date=date('d-m-Y',strtotime($event_from_date));

                                echo '
                                <tr>
                                    <td>
                                    <h4>'.stripslashes(utf8_decode($event_title)).'</h4>
                                    <div style="font-size:11px;">on '.stripslashes($event_from_date).'</div>
                                    '.stripslashes($event_description).'

                                    </td>
                                        <td> </td>
                                </tr>

                                ';
                               }
                               ?>
                               
                                 </tbody>
                         </table>
                     </section>
                     
               
                     
                     <?PHP
                               }
                               
                        

                               ?>
                               <?PHP
 /////////////circular notification/////////////////
        $cmm_fdate=date('Y-m-d', strtotime('+5 days'));
        $today_date=date('Y-m-d', strtotime('-65 days'));
        $sql_search="SELECT * FROM t_committee_member WHERE del=1 AND staff_id='$st_id'  AND from_date<='$cmm_fdate' AND (to_date>='$today_date' OR  to_date='0000-00-00')  ";  
        $result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_search); 
        $committee_str='';
        while(($row_search=mysqli_fetch_array($result_search))!=false)
        { 
            $e_committee_id=$row_search['committee_id']; 
            $committee_str.=" (B.e_department='c_".$e_committee_id."' OR B.e_department LIKE 'c_".$e_committee_id.",%' OR B.e_department LIKE '%,c_".$e_committee_id."' OR B.e_department LIKE '%,c_".$e_committee_id.",%') OR";
        }
        $committee_str.=" (A.t_committee='".$s_id."' OR A.t_committee LIKE '".$s_id.",%' OR A.t_committee LIKE '%,".$s_id."' OR A.t_committee LIKE '%,".$s_id.",%') OR";
        if($committee_str){
            $committee_str=" AND (".substr($committee_str,0,-2)." )";
        }
         
         
         $circular_notification_str="";
         
         $today_date=date('Y-m-d');
         $sql_chapter = 'SELECT A.id, A.task_id, A.task_name, A.start_date, A.target_date FROM  t_task_allocation AS A INNER JOIN tv_academic_event AS B ON A.ref_id=B.id WHERE 
                               A.del=1 AND B.del=1 AND DATE(A.start_date) <="'.$cmm_fdate.'" AND DATE(A.target_date) >="'.$today_date.'" '.$committee_str.' 
                               ORDER BY A.start_date DESC'; 
                    $result_chapter = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_chapter);
                    if (mysqli_num_rows($result_chapter) > 0) {
                    

                                        while (($row_chapter = mysqli_fetch_array($result_chapter)) != false) {
                                            $event_id = $row_chapter[0];
                                            $event_stitle = $row_chapter[1];
                                            $event_title = $row_chapter[2];
                                            $event_from_date = $row_chapter[3];
                                            $event_to_date = $row_chapter[4];
                                            $event_stitle=stripslashes(utf8_decode($event_stitle)) ;
                                           
	                                        $event_id=$event_id.'___'.md5($event_id.'__stu_cur');
                                            $event_from_date = date('d-m-Y h:i a', strtotime($event_from_date));
                                            $event_to_date = date('d-m-Y h:i a', strtotime($event_to_date));
                                            
                                            
                                            
                  $circular_notification_str.='
                   <tr><td scope="row">
                 <a style="color:#000" href="circular.php?id='.$event_id.'" target="_blank">' . $event_stitle.' - ' . $event_title .'</a><br>
                  '.$event_from_date.'(Circular)
                  </td></tr>';
                                //             echo '
                                // <tr>
                                //     <td>
                                //     <h4 style="margin-bottom:0px;"><a href="circular.php?id='.$event_id.'">' . $event_stitle.' - ' . $event_title .'</a></h4>
                                //     <div style="font-size:11px;">on ' . $event_from_date . ' - ' . $event_to_date . '</div>
                                //     <a href="circular.php?id='.$event_id.'">Read More</a>
                                //      </td>
                                //         <td> </td>
                                // </tr>
                                // ';
                                        }
                                        
                    }
         
//           /*********** General Circular *****/
                  $today_date2=date('Y-m-d');
                     $sql_chapter = 'SELECT * FROM  circular_tb WHERE del=1  AND DATE(c_date) <="'.$cmm_fdate.'"  AND DATE(to_date) >="'.$today_date2.'" AND (a_for="all" OR a_for="staff")   AND c_status=1 ORDER BY c_date DESC'; 
                        
                    $result_chapter = mysqli_query($GLOBALS["__CIS_MYSQLI"],  $sql_chapter);
                    if (mysqli_num_rows($result_chapter) > 0) {
                    
                       
                                        

                                        while (($row_chapter = mysqli_fetch_array($result_chapter)) != false) {
                                            $event_id = $row_chapter['id'];
                                            $event_stitle =$row_chapter['s_title'];
                                            $event_title = $row_chapter['title'];
                                            $event_from_date = $row_chapter['c_date'];
                                            $event_to_date = $row_chapter['to_date'];
                                    $event_c_attach = $row_chapter['c_attach'];
                                            $event_stitle=stripslashes(utf8_decode($event_stitle)) ;
                                            
                  /**** new or read ********/    
$sql_check_region=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id,c_read FROM circular_read_tb WHERE del=1 AND  circular_id='.$event_id.' AND staff_id='.$a_username.' AND circular_from="general"');
if(mysqli_num_rows($sql_check_region)==0)
$new_read='<sup style="font-size: 13px;color:#e30f0f;margin-left:10px;">New</sup>';   
else
$new_read='<sup style="font-size: 13px;color:#1fa258;margin-left:10px;">Read</sup>';   
               
                    $event_id=$event_id.'___'.md5($event_id.'__stu_cur');
                    $event_from_date = date('d-m-Y', strtotime($event_from_date));
                                            $event_to_date = date('d-m-Y', strtotime($event_to_date));
                          if($event_c_attach!='') 
                          $event_c_attach_str='<div style="font-size:11px;">Attachment:<a href="../files/circular/'.$event_c_attach.'" target="_blank">'.$event_c_attach.'</a></div>';
                         else
                         $event_c_attach_str='';
                                            
                            //  echo '
                            //     <tr>
                            //         <td>
                            //         <h4 style="margin-bottom:0px;"><a href="circular.php?id='.$event_id.'&c=c">' . $event_stitle.' - ' . $event_title .'</a>'.$new_read.'</h4>
                            //         <div style="font-size:11px;">on ' . $event_from_date . '</div>
                            //       '.$event_c_attach_str.'
                            //         <a href="circular.php?id='.$event_id.'&c=c">Read More</a>
                            //          </td>
                            //             <td> </td>
                            //     </tr>
                            //     ';
                                
                                $circular_notification_str.='<div class="heading leave_request" >
                      <p class="leave_request_id" >
                      <h4 style="margin-bottom:0px;"><a href="circular.php?id='.$event_id.'&c=c">' . $event_stitle.' - ' . $event_title .'</a>'.$new_read.'</h4>
                                    <div style="font-size:11px;">on ' . $event_from_date . '</div>
                                  '.$event_c_attach_str.'
                                    <a href="circular.php?id='.$event_id.'&c=c">Read More</a>
                      </p>
                      </div>';
                                //'.(($event_to_date!=$event_from_date)? '-'.'.$event_to_date . ':'').'
                                        }
                                        
                    }
                     
                    /*************************/
         
         /////////////circular notification///////////////// 


?>

                           


                      </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>



   <?PHP    echo $basic_js_details_array['basic'];?>

  </body>
</html>
