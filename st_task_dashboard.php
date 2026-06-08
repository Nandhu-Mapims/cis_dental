<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE); 
require('widget.php'); 
include('task_config.php');
$a_username=$_SESSION['empusername_login'];
$email_postion_search_str=getMemberCurrent($a_username);


$academic_date=$_POST['attendance_date'];
if($academic_date=='')
$academic_date=date('d-m-Y');
else
$academic_date=date('d-m-Y',strtotime($academic_date));

$task_date=$academic_date; 

$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$task_date,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);


function CalculateRemainingDays($targetDate,$currentDate)
{
$days=0;
$targetDate=date('Y-m-d',strtotime($targetDate));
$currentDate=date('Y-m-d',strtotime($currentDate)); 
$diff = abs(strtotime($targetDate) - strtotime($currentDate)); 
$days = floor(($diff/(60*60*24))); 
return $days;
} 

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'] ?>
  <style>
  .table td, .table th{ padding:5px 10px 0px 5px !important; border-color:rgba(120, 47, 47, 0.1) !important;}
 .table td p{ margin: 6px 0px 3px !important; }
.att_in_header{ background: #d5d5d5; color:#000; text-align:center;}
.att_in_body{ background: #d4d4d4; color:#000; text-align:right; }
.att_out_header{ background: #E0E0E0; color:#000; text-align:center;}
.att_out_body{ background: #E3E3E3; color:#000; text-align:right; }
.att_work_header{ background: #c0c0c0; text-align:right; }
.att_work_body{ background: #c4c4c4; text-align:right; }
.att_in_header.ar, .att_out_header.ar{ text-align:right;} 
.dashboard-container .td_head_color {  background: #E7E7E7; }
      
      .class_name{ font-size:16px}
.class_name.cinfo{ font-size:20px}
.table thead > tr > th, .table tbody > tr > th, .table tfoot > tr > th, .table thead > tr > td, .table tbody > tr > td, .table tfoot > tr > td {
    padding: 6px 10px 4px !important; 
    font-size: 15px;
  height:40px;
  
}
.dashboard-panel { height:auto}
      
.table.panel1 tbody > tr > td{font-size:18px; font-weight:normal; line-height:25px!important; text-align: center; padding:10px 0px!important;}
.table.panel1 tbody > tr > td .degree{ font-size:55px; line-height:55px!important; font-weight: bold;}
.table.panel1 tbody > tr > td .class_name{ font-size:50px; line-height:45px!important; font-weight: bold;}
      .st_desig{font-size: 11px;
margin: 0px;
padding: 0px;
line-height: 3px;}
  </style>

  </head>

  <body>

  <section id="container" class="">
      <!--header start-->
      <?PHP  require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP  require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
      <section class=" wrapper">
      <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >
		   <?PHP   echo $breadcrumb_details ?>
     </form>
     <div class="row">
<?PHP echo   $pageloader ?>
	 <aside class="profile-info container col-lg-12 page_container">

                  <div class="row">

<?PHP 
			 $final_task_details=array();
             $final_mtask_details=array();
             $final_stask_details=array();
             $employee_name_list=array();
             $employee_name_list1=array();	
            $task_date_ref=date('Y-m-d',strtotime($task_date));	
            $task_date_time_ref=$task_date_ref.' 23:59:59';				 
            $comm_member_search_str='';				 
            if($email_postion_search_str) {
            $sql_mem="SELECT category_to, designation_to, department_to FROM  t_task_reporting WHERE del=1 $email_postion_search_str";  
            $result_mem=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_mem);												  
            while(($row_mem=mysqli_fetch_array($result_mem))!=false)
            {
            $category_to=$row_mem['category_to'];
            $designation_to=$row_mem['designation_to'];
            $department_to=$row_mem['department_to'];

            $department_to_str=''; 
            if($category_to!='All')
            $comm_member_search_str.='(B.department="'.$department_to.'" AND B.designation="'.$designation_to.'"  AND A.job_category="'.$category_to.'") OR ';
            else
            $comm_member_search_str.='(B.department="'.$department_to.'" AND B.designation="'.$designation_to.'") OR '; 
            }
            }
            if($comm_member_search_str) 
            $comm_member_search_str=' AND (( '.substr($comm_member_search_str,0,-4).' ) OR A.staff_id="'.$a_username.'") '; 
            else 
            $comm_member_search_str=' AND A.staff_id="'.$a_username.'" ';
            if( $allow_individual_search==1)
             $comm_member_search_str=' AND A.staff_id="'.$a_username.'" ';
            $task_date_ref1=date('Y-m-d');	
          
            
          
           
          
          
          
            $sql="SELECT A.staff_id, A.staff_name, A.staff_initial  FROM  staff_profile_tb AS A inner join  staff_designation_tb AS B ON A.id=B.staff_id  WHERE A.del=1  AND B.del=1  AND B.from_date <= '$task_date_ref1' AND ( B.to_date = '0000-00-00' OR B.to_date >= '$task_date_ref1') $comm_member_search_str  ORDER BY A.staff_id ASC";  
            $mResult=memberProfile('', $sql);  
            foreach($mResult as $member_id => $member_name)
            {   
            $employee_name_list[$member_id]=$member_name;
            $employee_name_list1[$member_id]=$member_name;
            } 	
			$task_search=" AND start_date<='$task_date_ref'	 AND target_date>='$task_date_ref'  ";  
			$counter=0;
		    $pending_task_details=array(); 
			$pending_onging_task_details=array(); 	
            $gSubTask=getSTask();
          
             
           
		
				
		    $priority_array=array('High' => 'color:#E02700;', 'Medium' => 'color:#F07007;','Low' =>'color:#327393;');	
			$sql_select="SELECT A.id,A.task_name,A.client_id,A.start_date,A.target_date,B.client_name, A.task_id, A.priority, A.created_by, A.status FROM t_task_allocation AS A INNER JOIN t_client_master AS B ON A.client_id=B.id WHERE A.del=1 AND B.del=1 AND (A.status='Open' OR (A.status='Onhold' AND (A.closed_date='0000-00-00' OR A.closed_date<='$task_date_ref'))) ORDER BY  A.target_date DESC"; 
			$result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
			while(($row_select=mysqli_fetch_array($result_select))!=false)
			{
			$task_id= $row_select[0];
			$task_name= $row_select[1];
			$client_id= $row_select[2];
		  	$task_start_date=$row_select[3];
	  		$task_target_date=$row_select[4];
			$client_name=$row_select[5]; 
			$job_id= $row_select[6];
	  		$task_priority=$row_select[7];
	  		$created_by=$row_select[8];
	  		$task_status=$row_select[9];
			$client_name=stripslashes($client_name);  
			$task_name=stripslashes($task_name); 
                
            
            $is_start=$is_end=$od_days=0;
            if($task_date_ref==date('Y-m-d',strtotime($task_start_date))) $is_start=1;
            if($task_date_ref==date('Y-m-d',strtotime($task_target_date))) $is_end=1;
                
			$task_priority='<span style="'.$priority_array[$task_priority].' font-weight:bold;">'.substr($task_priority,0,1).'</span>';
			
			if($task_start_date && $task_start_date!='0000-00-00 00:00:00')
			$task_start_date=date('d-m-Y h:i a',strtotime($task_start_date));
			else 
			$task_start_date='';
			
			if($task_target_date && $task_target_date!='0000-00-00 00:00:00')
			$task_target_date=date('d-m-Y h:i a',strtotime($task_target_date));
			else 
			$task_target_date='';
			
			 if($task_target_date)
			{	  
			if(strtotime($task_target_date) >= strtotime($task_date_ref))
			{
			$days=CalculateRemainingDays($task_target_date,$task_date_ref)+0; 
                         if($days==0)
						 $task_days="<span style='color:#DB860D;'><strong>Last day</strong></span>";
                         else if($days==1)
                         $task_days="<span style='color:#336600;'><strong>".$days." day remain</strong></span>";
                         else
                         $task_days="<span style='color:#336600;'><strong>".$days." days remain</strong></span>";
						 $mttype=1;
						 $mtdays=$days;
			}
			else
			{
			$days=CalculateRemainingDays($task_date_ref,$task_target_date)+0;
            $od_days=$days;
                         if($days==1)
			$task_days="<span style='color:#ff0000;'><strong>OD by ".$days." day</strong></span>";
                         else
                        $task_days="<span style='color:#ff0000;'><strong>OD by ".$days." days</strong></span>";
						$mttype=2;
						$mtdays=$days;
			} 
			}
                 
                    
            $final_mtask_details['total']++;
            $final_mtask_details['type'][$client_id]['task']++;
            $final_mtask_details['type'][$client_id]['name']=$client_name;
            if($is_start==1) $final_mtask_details['open']++;
            else if($is_end==1) $final_mtask_details['close']++;
            else if(strtolower($task_status)=='onhold') $final_mtask_details['onhold']++; 
            else if($od_days>0) $final_mtask_details['od']++;
            else $final_mtask_details['progress']++;
                    

			   
			foreach($employee_name_list as $member_id_ref => $member_name_ref)
		    {
			$task_details_temp=array();					

		    $pending_task_details=array(); 
			$member_search="AND (staff_id='$member_id_ref' OR staff_id LIKE '$member_id_ref,%' OR staff_id LIKE '%,$member_id_ref' OR staff_id LIKE '%,$member_id_ref,%')   "; 
			$member_search_a="AND (A.staff_id='$member_id_ref' OR A.staff_id LIKE '$member_id_ref,%' OR A.staff_id LIKE '%,$member_id_ref' OR A.staff_id LIKE '%,$member_id_ref,%')   ";
			$member_search_b="AND (B.staff_id='$member_id_ref' OR B.staff_id LIKE '$member_id_ref,%' OR B.staff_id LIKE '%,$member_id_ref' OR B.staff_id LIKE '%,$member_id_ref,%')   "; 
			 
			$sub_sql_select="SELECT DISTINCT(A.id), A.sub_task_name, A.sub_task_details, A.start_date, A.target_date, A.sub_task_id, A.staff_id, A.report_type, A.task_type  FROM t_task_sub_allocation AS A inner join t_task_tb AS B ON A.id=B.sub_task_id WHERE A.del=1 AND A.start_date<='$task_date_ref' AND B.del=1  AND B.task_date<'$task_date_ref' AND (B.task_status=0 OR (B.task_status=1  AND B.task_approve='NA')) $member_search_a $member_search_b   AND A.task_id='$task_id' ORDER BY A.target_date DESC"; 
			$sub_result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sub_sql_select);
			if(mysqli_num_rows($sub_result_select)>0)
			{
			
			while(($sub_row_select=mysqli_fetch_array($sub_result_select))!=false)
			{
			$sub_task_id= $sub_row_select[0];
			$sub_task_name= $sub_row_select[1];
			$sub_task_details=$sub_row_select[2];			
			$stask_start_date=$sub_row_select[3];
	  		$stask_target_date=$sub_row_select[4]; 
			$sub_job_id=$sub_row_select[5]; 
			$sub_empid=$sub_row_select[6]; 
			$sub_report_type=$sub_row_select[7];  
			$sub_task_type=$sub_row_select[8];  
			$sub_task_name=stripslashes($sub_task_name);  
			$sub_task_details=stripslashes($sub_task_details);
            $allow_stask=1;
            $stask_format=$gSubTask[$sub_report_type]+0;  
                
             if($stask_format>1){
                $ttype_array=array('start_date' => $stask_start_date, 'target_date' => $stask_target_date);
                $allow_stask=checkSTask($stask_format, $task_date_time_ref, $ttype_array);
            } 
                    
            if($allow_stask==1){    
            $is_start=$is_end=$od_days=0;
            if($task_date_ref==date('Y-m-d',strtotime($stask_start_date))) $is_start=1;
            if($task_date_ref==date('Y-m-d',strtotime($stask_target_date))) $is_end=1;
                
			
			if($stask_start_date && $stask_start_date!='0000-00-00 00:00:00')
			$stask_start_date=date('d-m-Y h:i a',strtotime($stask_start_date));
			else 
			$stask_start_date=''; 
			if($stask_target_date && $stask_target_date!='0000-00-00 00:00:00')
			$stask_target_date=date('d-m-Y h:i a',strtotime($stask_target_date));
			else 
			$stask_target_date=''; 
			
			if($stask_start_date==$stask_target_date)
			$temp_task_date=date('d-m-Y h:i a',strtotime($stask_start_date));
			else
			$temp_task_date=date('d-m-Y h:i a',strtotime($stask_start_date)).' to '.date('d-m-Y h:i a',strtotime($stask_target_date));
			
			
				$subtask_days='';
			 if($stask_target_date)
			{	  
			if(strtotime($stask_target_date) >= strtotime($task_date_ref))
			{
			$days=CalculateRemainingDays($stask_target_date,$task_date_ref)+0; 
			if($days==0)
			$subtask_days="<span style='color:#DB860D;'><strong>Last day</strong></span>";
                         else if($days==1)
                        $subtask_days="<span style='color:#336600;'><strong>".$days." day remain</strong></span>";
                         else
                        $subtask_days="<span style='color:#336600;'><strong>".$days." days remain</strong></span>";
						$sttype=1;
						$stdays=$days;
			}
			else
			{
			$days=CalculateRemainingDays($task_date_ref,$stask_target_date)+0;
                $od_days=$days;
			if($days==1)
			$subtask_days="<span style='color:#ff0000;'><strong>OD by ".$days." day</strong></span>";
                         else
                        $subtask_days="<span style='color:#ff0000;'><strong>OD by ".$days." days</strong></span>";
						$sttype=2;
						$stdays=$days;
			} 
			}
		
			 //AND A.start_date<='$task_date_ref'
			if(mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(A.id), A.sub_task_name FROM t_task_sub_allocation AS A inner join t_task_tb AS B ON A.id=B.sub_task_id WHERE A.del=1 AND B.del=1  AND B.task_date<'$task_date_ref' AND B.task_status=1  AND (B.task_approve='W' OR B.task_approve='AP') $member_search_a $member_search_b   AND A.task_id='$task_id'  AND B.task_id='$task_id'  AND A.id='$sub_task_id' AND B.sub_task_id='$sub_task_id'"))==0)
			{
			 
			$pending_task_details[]=$task_id.'___'.$sub_task_id;
		
		 if($allow_individual_search==0 || ($allow_individual_search==1 && ($individual_search_type=='total' ||
		  ($individual_search_type=='today' && $stdays==0 && $sttype==1) ||
		  ($individual_search_type=='tomorrow' && $stdays==1 && $sttype==1) ||
		  ($individual_search_type=='dtdays' && $stdays>1 && $sttype==1) ||
		  ($individual_search_type=='oyday' && $stdays==1 && $sttype==2) ||
		  ($individual_search_type=='otday' && $stdays>1 && $sttype==2) 
		 
		  ))) 
			 {
			 
			 $previous_task_history='';
			$sql_task=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM t_task_tb WHERE del=1 AND staff_id='$member_id_ref' AND task_id='$task_id' AND sub_task_id='$sub_task_id' ORDER BY task_date DESC");
			if(mysqli_num_rows($sql_task)>0)
			{
			  $frow_check=mysqli_fetch_array($sql_task);
			  $task_approve=$frow_check['task_approve'];
			  if($task_approve=='NA')
			  $rejcolor="style='color:#FF0000;' title='Task Reject'";
			  else
			  $rejcolor="";
			  
			  $previous_task_history=' | <a data-toggle="modal" href="#myModal2"  onclick="call_subtask_details(\''.$member_id_ref.'\',\''.$client_id.'\',\''.$task_id.'\',\''.$sub_task_id.'\')" class="task_details" '.$rejcolor.'> Review history  </a>';
			}
			
			
			 if($sub_task_details)
			 {
			$task_note='<br><a data-toggle="modal" href="#myModal2"  onclick="call_subtaskdetails('.$counter.')" class="task_details">Details click here </a>'; 
			$task_note_details.='<textarea   name="subtask_description[]" id="subtask_description_'.$counter.'" style="display:none;" >'.htmlentities($sub_task_details, ENT_QUOTES).'</textarea>';
			$counter++;
            }
			else
			$task_note='';
			 
 
 
				$diff = abs(strtotime($stask_target_date) - strtotime($stask_start_date)); 
				$days = floor(($diff/(60*60*24))); 
				if($days>0)
				$actual_days=($days+1).' days';
				else
				$actual_days='1 day';

                $final_task_details[$member_id_ref]['total']++;
                $final_stask_details[$sub_task_id]['total']++;
             
                $final_stask_details[$sub_task_id]['type'][$sub_task_type]++; 
                $final_task_details[$member_id_ref]['type'][$sub_task_type]++;
             
                 
             
                if($is_start==1) {
                    $final_task_details[$member_id_ref]['open']++;
                    $final_stask_details[$sub_task_id]['open']++;
                } 
                else if($is_end==1){ 
                    $final_task_details[$member_id_ref]['close']++;
                    $final_stask_details[$sub_task_id]['close']++;
                } 
                else if(strtolower($task_status)=='onhold'){ 
                    $final_task_details[$member_id_ref]['onhold']++; 
                    $final_stask_details[$sub_task_id]['onhold']++;
                } 
                else if($od_days>0){
                    $final_task_details[$member_id_ref]['od']++;
                    $final_stask_details[$sub_task_id]['od']++;
                } 
                else{
                    $final_task_details[$member_id_ref]['progress']++;
                    $final_stask_details[$sub_task_id]['progress']++;
                } 
              
               
                 
             
                
                 $tkey=date('Ymd',strtotime($stask_target_date)) ;
				$task_details_temp[$tkey][]='
                                <td >
								 <span class="main_task_names">'.$task_name.'<br></span>
								<span class="sub_task_names"><strong>'.$sub_job_id.' | '.$sub_task_name.'</strong></span><br><span class="task_time_status">'.$client_name.' | '.$task_priority.' | '.$created_by.'<br>'.$temp_task_date.' | '.$actual_days.$previous_task_history.$task_note.'</span>   
								
								</td> 
								<td >'.substr($associate_emp_list,0,-2).'</td> 
								<td >'.$subtask_days.'</td>
								<td >&nbsp;</td>
                              </tr>';
							  
		    }
			
			} 
            }
			} 
			} 
			//AND A.start_date<='$task_date_ref'
			 /*
			 //////////////////////////////////////////////////////////////////////////
			//////////////////////Main Task Details///////////////////////////////////
			//////////////////////////////////////////////////////////////////////////	
			 
			if(mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id FROM t_task_allocation AS A INNER JOIN t_task_tb AS B ON A.id=B.task_id WHERE A.del=1 AND B.del=1 AND A.id='$task_id' AND B.task_id='$task_id' AND B.sub_task_id=''  AND B.task_date<'$task_date_ref' AND (B.task_status=0 OR (B.task_status=1  AND B.task_approve='NA')) $member_search_a  $member_search_b  ORDER BY A.start_date ASC"))>0)
			{	
			//AND A.start_date<='$task_date_ref'
			$ns_sql_select="SELECT A.id FROM t_task_allocation AS A INNER JOIN t_task_tb AS B ON A.id=B.task_id WHERE A.del=1 AND B.del=1 AND A.id='$task_id' AND B.task_id='$task_id' AND B.sub_task_id=''  AND B.task_date<'$task_date_ref' AND B.task_status=1  AND (B.task_approve='W' OR B.task_approve='AP') $member_search_a  $member_search_b  ORDER BY A.start_date ASC"; 			

			$ns_result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $ns_sql_select);
			if(mysqli_num_rows($ns_result_select)==0)
			{
			$pending_task_details[]=$task_id.'___';
		  
		   if($allow_individual_search==0 || ($allow_individual_search==1 && ($individual_search_type=='total' ||
		  ($individual_search_type=='today' && $mtdays==0 && $mttype==1) ||
		  ($individual_search_type=='tomorrow' && $mtdays==1 && $mttype==1) ||
		  ($individual_search_type=='dtdays' && $mtdays>1 && $mttype==1) ||
		  ($individual_search_type=='oyday' && $mtdays==1 && $mttype==2) ||
		  ($individual_search_type=='otday' && $mtdays>1 && $mttype==2)  
		 
		  ))) 
			 {
			 $task_details_temp[0][]='
                                <td >'.$client_name.'</td>
								<td >'.$task_name.'</td>
								<td nowrap>'.$task_start_date.'</td>
								<td nowrap>'.$task_target_date.'</td>
								<td >'.$task_days.'</td>
								<td >&nbsp;</td>
								<td >&nbsp;</td>
								<td >&nbsp;</td>
								<td >&nbsp;</td> 
                              </tr>';
				}
			}
			} 
			//////////////////////////////////////////////////////////////////////////
			//////////////////////Main Task Details///////////////////////////////////
			//////////////////////////////////////////////////////////////////////////	
			*/
			//$sub_sql_select="SELECT * FROM t_task_sub_allocation WHERE del=1 $member_search $task_search AND task_id='$task_id' ORDER BY start_date ASC";
			$sub_sql_select="SELECT * FROM t_task_sub_allocation WHERE del=1 $member_search AND start_date<='$task_date_ref'  AND task_id='$task_id' ORDER BY target_date DESC";
			$sub_result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sub_sql_select);
			if(mysqli_num_rows($sub_result_select)>0)
			{
			while(($sub_row_select=mysqli_fetch_array($sub_result_select))!=false)
			{
			$sub_task_id= $sub_row_select['id'];
			$sub_task_name= $sub_row_select['sub_task_name']; 
			$sub_task_details=$sub_row_select['sub_task_details'];
			$stask_start_date=$sub_row_select['start_date'];
	  		$stask_target_date=$sub_row_select['target_date']; 
			$sub_job_id=$sub_row_select['sub_task_id']; 
			$sub_empid=$sub_row_select['staff_id'];
            $sub_report_type=$sub_row_select['report_type']; 
			$sub_task_type=$sub_row_select['task_type'];    
            $allow_stask=1;
                $stask_format=$gSubTask[$sub_report_type]+0; 
           
            if($stask_format>1){
                $ttype_array=array('start_date' => $stask_start_date, 'target_date' => $stask_target_date);
                $allow_stask=checkSTask($stask_format, $task_date_time_ref, $ttype_array);
            }  
            if($allow_stask==1){
			
            $is_start=$is_end=$od_days=0;
            if($task_date_ref==date('Y-m-d',strtotime($stask_start_date))) $is_start=1;
            if($task_date_ref==date('Y-m-d',strtotime($stask_target_date))) $is_end=1;
                
			if($stask_start_date && $stask_start_date!='0000-00-00 00:00:00')
			$stask_start_date=date('d-m-Y h:i a',strtotime($stask_start_date));
			else 
			$stask_start_date=''; 
			if($stask_target_date && $stask_target_date!='0000-00-00 00:00:00')
			$stask_target_date=date('d-m-Y h:i a',strtotime($stask_target_date));
			else 
			$stask_target_date=''; 

            if($stask_start_date==$stask_target_date)
			$temp_task_date=date('d-m-Y h:i a',strtotime($stask_start_date));
			else
			$temp_task_date=date('d-m-Y h:i a',strtotime($stask_start_date)).' to '.date('d-m-Y h:i a',strtotime($stask_target_date));
		    

			$subtask_days='';
			 if($stask_target_date)
			{	  
			if(strtotime($stask_target_date) >= strtotime($task_date_ref))
			{
			$days=CalculateRemainingDays($stask_target_date,$task_date_ref)+0; 
			if($days==0)
			$subtask_days="<span style='color:#DB860D;'><strong>Last day</strong></span>";
                         else if($days==1)
                        $subtask_days="<span style='color:#336600;'><strong>".$days." day remain</strong></span>";
                         else
                        $subtask_days="<span style='color:#336600;'><strong>".$days." days remain</strong></span>";
						$sttype=1;
						$stdays=$days;
			}
			else
			{
			$days=CalculateRemainingDays($task_date_ref,$stask_target_date)+0;
                $od_days=$days;
			if($days==1)
			$subtask_days="<span style='color:#ff0000;'><strong>OD by ".$days." day</strong></span>";
                         else
                        $subtask_days="<span style='color:#ff0000;'><strong>OD by ".$days." days</strong></span>";
						$sttype=2;
						$stdays=$days;
			} 
			}
			
			$sub_task_name=stripslashes($sub_task_name);  
			$sub_task_details=stripslashes($sub_task_details); 
			
		 
			
			if(mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(A.id), A.sub_task_name FROM t_task_sub_allocation AS A inner join t_task_tb AS B ON A.id=B.sub_task_id WHERE A.del=1 AND B.del=1  AND B.task_date<'$task_date_ref' AND B.task_status=1  AND (B.task_approve='W' OR B.task_approve='AP') $member_search_a $member_search_b   AND A.task_id='$task_id'  AND B.task_id='$task_id'  AND A.id='$sub_task_id' AND B.sub_task_id='$sub_task_id'"))==0)
			{ 
			if(in_array($task_id.'___'.$sub_task_id,$pending_task_details)==false) 
			{
			   if($allow_individual_search==0 || ($allow_individual_search==1 && ($individual_search_type=='total' ||
		  ($individual_search_type=='today' && $stdays==0 && $sttype==1) ||
		  ($individual_search_type=='tomorrow' && $stdays==1 && $sttype==1) ||
		  ($individual_search_type=='dtdays' && $stdays>1 && $sttype==1) ||
		  ($individual_search_type=='oyday' && $stdays==1 && $sttype==2) ||
		  ($individual_search_type=='otday' && $stdays>1 && $sttype==2) 
		 
		  ))) 
			 {
			 
			$previous_task_history='';
			$sql_task=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM t_task_tb WHERE del=1 AND staff_id='$member_id_ref' AND task_id='$task_id' AND sub_task_id='$sub_task_id' ORDER BY task_date DESC");
			if(mysqli_num_rows($sql_task)>0)
			{
			  $frow_check=mysqli_fetch_array($sql_task);
			  $task_approve=$frow_check['task_approve'];
			  if($task_approve=='NA')
			  $rejcolor="style='color:#FF0000;' title='Task Reject'";
			  else
			  $rejcolor="";
			  
			  $previous_task_history='<a data-toggle="modal" href="#myModal2"  onclick="call_subtask_details(\''.$member_id_ref.'\',\''.$client_id.'\',\''.$task_id.'\',\''.$sub_task_id.'\')" class="task_details" '.$rejcolor.'> Review history  </a>';
			}
			
			 
			 if($sub_task_details)
			 {
			$task_note='<br><a data-toggle="modal" href="#myModal2"  onclick="call_subtaskdetails('.$counter.')" class="task_details">Details click here </a>'; 
			$task_note_details.='<textarea   name="subtask_description[]" id="subtask_description_'.$counter.'" style="display:none;" >'.htmlentities($sub_task_details, ENT_QUOTES).'</textarea>';
			$counter++;
            }
			else
			$task_note='';
			$associate_emp_list='';
			 
			$diff = abs(strtotime($stask_target_date) - strtotime($stask_start_date)); 
			$days = floor(($diff/(60*60*24))); 
			if($days>0)
			$actual_days=($days+1).' days';
			else
			$actual_days='1 day';
			 $tkey=date('Ymd',strtotime($stask_target_date)) ;
                   
                $final_task_details[$member_id_ref]['total']++;
                $final_stask_details[$sub_task_id]['total']++;
                   
                   
                $final_stask_details[$sub_task_id]['type'][$sub_task_type]++; 
                $final_task_details[$member_id_ref]['type'][$sub_task_type]++;
                   
             
                if($is_start==1) {
                    $final_task_details[$member_id_ref]['open']++;
                    $final_stask_details[$sub_task_id]['open']++;
                } 
                else if($is_end==1){ 
                    $final_task_details[$member_id_ref]['close']++;
                    $final_stask_details[$sub_task_id]['close']++;
                } 
                else if(strtolower($task_status)=='onhold'){ 
                    $final_task_details[$member_id_ref]['onhold']++; 
                    $final_stask_details[$sub_task_id]['onhold']++;
                } 
                else if($od_days>0){
                    $final_task_details[$member_id_ref]['od']++;
                    $final_stask_details[$sub_task_id]['od']++;
                }  
                else{
                    $final_task_details[$member_id_ref]['progress']++;
                    $final_stask_details[$sub_task_id]['progress']++;
                } 
                   
                    
                   
			 $task_details_temp[$tkey][]='
                              <td >
								 <span class="main_task_names">'.$task_name.'<br></span>
								<span class="sub_task_names"><strong>'.$sub_job_id.' | '.$sub_task_name.'</strong></span><br><span class="task_time_status">'.$client_name.' | '.$task_priority.' | '.$created_by.'<br>'.$temp_task_date.' | '.$actual_days.$previous_task_history.$task_note.'</span>    
								</td> 
								<td >'.substr($associate_emp_list,0,-2).'</td> 
								<td >'.$subtask_days.'</td>
								<td >&nbsp;</td>
                              </tr> ';
				}
			}
			}
            }
			
			}
			}
			 /*
			 //////////////////////////////////////////////////////////////////////////
			//////////////////////Main Task Details///////////////////////////////////
			//////////////////////////////////////////////////////////////////////////	
			else
			{
			$ns_sql_select="SELECT * FROM t_task_allocation WHERE del=1 AND id='$task_id' $member_search $task_search ORDER BY start_date ASC";  
			$ns_result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $ns_sql_select);
			if(mysqli_num_rows($ns_result_select)>0)
			{

			if(mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(A.id) FROM t_task_allocation AS A inner join t_task_tb AS B ON A.id=B.task_id WHERE A.del=1 AND B.del=1  AND B.task_date<'$task_date_ref' AND B.task_status=1  AND (B.task_approve='W' OR B.task_approve='AP') $member_search_a $member_search_b   AND A.id='$task_id'  AND B.task_id='$task_id'"))==0)
			{ 
			if(in_array($task_id.'___',$pending_task_details)==false) 
			{
			
			 if($allow_individual_search==0 || ($allow_individual_search==1 && ($individual_search_type=='total' ||
		  ($individual_search_type=='today' && $mtdays==0 && $mttype==1) ||
		  ($individual_search_type=='tomorrow' && $mtdays==1 && $mttype==1) ||
		  ($individual_search_type=='dtdays' && $mtdays>1 && $mttype==1) ||
		  ($individual_search_type=='oyday' && $mtdays==1 && $mttype==2) ||
		  ($individual_search_type=='otday' && $mtdays>1 && $mttype==2)  
		 
		  ))) 
			 {
			 $task_details_temp[0][]='
                                <td >'.$client_name.'</td>
								<td >'.$task_name.'</td>
								<td nowrap>'.$task_start_date.'</td>
								<td nowrap>'.$task_target_date.'</td>
								<td >'.$task_days.'</td>
								<td >&nbsp;</td>
								<td >&nbsp;</td>
								<td >&nbsp;</td>
								<td >&nbsp;</td> 
                              </tr>';
			 }
			}
			}
			}
			}
 			//////////////////////////////////////////////////////////////////////////
			//////////////////////Main Task Details///////////////////////////////////
			//////////////////////////////////////////////////////////////////////////	
			*/
			 krsort($task_details_temp);
			 foreach($task_details_temp as $tid =>$ttemp)
			 { 
			 foreach($task_details_temp[$tid] as $taskdetails)
			 {  
			 if(sizeof($pending_onging_task_details[$member_id_ref])==0)
			 $pending_onging_task_details[$member_id_ref][]='<td nowrap>'.$employee_name_list[$member_id_ref].'</td>'.$taskdetails;
			 else			 
			 $pending_onging_task_details[$member_id_ref][]='<td>&nbsp;</td>'.$taskdetails;
			 }
			 }
			 
			}
			 
			
			} 
          /*
			$counter=1;
			$final_details='';
			foreach($employee_name_list as $member_id_ref => $mtemp)
		    {
			$bgcolor='bgcolor="#F4F4F4"';
                        $scounter=1;
			foreach($pending_onging_task_details[$member_id_ref] as $member_id_ref)
		    {
			$final_details.='<tr '.$bgcolor.'><td>'.$counter.'.'.str_pad($scounter,2,'0',STR_PAD_LEFT).'</td>'.$member_id_ref;
			$bgcolor='';
			$scounter++;
			}
			if($scounter>1)
			$counter++;
			}*/ 
			 
          
          $final_details='';
          $ft_details=array();
          foreach($final_task_details as $st_id => $t_details){
             $ft_details['total']+=$t_details['total']; 
             $ft_details['od']+=$t_details['od']; 
             $ft_details['onhold']+=$t_details['onhold']; 
             $ft_details['open']+=$t_details['open']; 
             $ft_details['close']+=$t_details['close']; 
             $ft_details['progress']+=$t_details['progress']; 
              
              
              $s_desig=getDesignation($st_id,$task_date_ref);
            if($s_desig)$s_desig='<p class="st_desig">'.$s_desig.'</p>';
              
               
                  
            $final_details.='<tr class="td_bottom_border">
        <td nowrap=""><p class="class_name"> '.$employee_name_list[$st_id].$s_desig.' </p></td> 
        <td class="att_work_body"><p class="class_name cinfo" ><strong>'.($t_details['total']+0).'</strong></p></td>
        <td class="att_out_body"><p class="class_name cinfo" ><strong>'.($t_details['progress']+0).'</strong></p></td>
        <td class="att_in_body"><p class="class_name cinfo" ><strong>'.($t_details['od']+0).'</strong></p></td>
        <td class="att_out_body"><p class="class_name cinfo"><strong>'.($t_details['open']+0).'</strong></p></td>
        <td class="att_in_body"><p class="class_name cinfo">'.($t_details['close']+0).'</p></td> 
        <td class="att_out_body trans"><p class="class_name cinfo">'.($t_details['onhold']+0).'</p></td> 
        </tr>';
               
              
              
          }
			if($ft_details['total']>0  ){
                
                $final_details.=' <tr class="td_bottom_border" bgcolor="#F4F4F4">
  <td><p class="class_name"> Total </p></td> 
  <td class="att_work_header"><p class="class_name cinfo"><strong>'.($ft_details['total']+0).'</strong></p></td>
  <td class="att_out_header ar"><p class="class_name cinfo" ><strong>'.($t_details['progress']+0).'</strong></p></td>
  <td class="att_in_header ar"><p class="class_name cinfo"><strong>'.($ft_details['od']+0).'</strong></p></td>
  <td class="att_out_header ar"><p class="class_name cinfo"><strong>'.($ft_details['open']+0).'</strong></p></td>
  <td class="att_in_header ar"><p class="class_name cinfo"><strong>'.($ft_details['close']+0).'</strong></p></td>
  <td class="att_out_header ar"><p class="class_name cinfo"><strong>'.($ft_details['onhold']+0).'</strong></p></td> 
  </tr> ';
                
        
                
                
            }
          
           $final_details1=' 
<table class="table table-bordered panel1">
<tbody><tr> <td rowspan="2" width="20%" bgcolor="#F4F4F4"> Total <br>  <p class="degree cinfo"> '.($final_mtask_details['total']+0).' </p>  
<p style="font-size:11px;">Task(s)</p>  </td>
    <td width="16%"> Progress </td>
    <td width="16%"> Overdue </td>
    <td width="16%"> Start </td>
    <td width="16%"> End </td> 
    <td width="16%"> Onhold </td>
</tr>
<tr>
   <td><p class="class_name cinfo"><strong>'.($final_mtask_details['progress']+0).'</strong></p></td>
   <td><p class="class_name cinfo"><strong>'.($final_mtask_details['od']+0).'</strong></p></td>
   <td><p class="class_name cinfo"><strong>'.($final_mtask_details['open']+0).'</strong></p></td>
   <td><p class="class_name cinfo"><strong>'.($final_mtask_details['close']+0).'</strong></p></td>
   <td><p class="class_name cinfo"><strong>'.($final_mtask_details['onhold']+0).'</strong></p></td>
</tr>
</tbody></table>

';
          
      
 $fs_details=array(); 
 $fsub_task_details=array();        
 foreach($final_stask_details as $tid => $t_details){
     $fs_details['total']++;
     if($t_details['onhold']>0)
      $fs_details['onhold']++;
     else if($t_details['od']>0)
      $fs_details['od']++;
     else if($t_details['open']>0)
      $fs_details['open']++;
     else if($t_details['close']>0)
      $fs_details['close']++;
     else 
      $fs_details['progress']++; 
     
     foreach($t_details['type'] as $stask => $stcount)
     {
          $fsub_task_details[$stask]['t']++;
          $fsub_task_details[$stask]['i']+=$stcount;
     }
     
 }  
          
           $final_details2='

<table class="table table-bordered panel1">
<tbody><tr> <td rowspan="2" width="20%" bgcolor="#F4F4F4"> Total <br>  <p class="degree cinfo"> '.($fs_details['total']+0).' </p>  
<p style="font-size:11px;">Task(s)</p>  </td>
    <td width="16%"> Progress </td>
    <td width="16%"> Overdue </td>
    <td width="16%"> Start </td>
    <td width="16%"> End </td> 
    <td width="16%"> Onhold </td> 
</tr>
<tr>
   <td><p class="class_name cinfo"><strong>'.($fs_details['progress']+0).'</strong></p></td>
   <td><p class="class_name cinfo"><strong>'.($fs_details['od']+0).'</strong></p></td>
   <td><p class="class_name cinfo"><strong>'.($fs_details['open']+0).'</strong></p></td>
   <td><p class="class_name cinfo"><strong>'.($fs_details['close']+0).'</strong></p></td>
   <td><p class="class_name cinfo"><strong>'.($fs_details['onhold']+0).'</strong></p></td>
</tr>
</tbody></table>';
          
          $final_details3='

<table class="table table-bordered panel1">
<tbody><tr> <td rowspan="2" width="20%" bgcolor="#F4F4F4"> Total <br>  <p class="degree cinfo"> '.($ft_details['total']+0).' </p>  
<p style="font-size:11px;">Task(s)</p>  </td>
    <td width="16%"> Progress </td>
    <td width="16%"> Overdue </td>
    <td width="16%"> Start </td>
    <td width="16%"> End </td> 
    <td width="16%"> Onhold </td>
</tr>
<tr>
   <td><p class="class_name cinfo"><strong>'.($ft_details['progress']+0).'</strong></p></td>
   <td><p class="class_name cinfo"><strong>'.($ft_details['od']+0).'</strong></p></td>
   <td><p class="class_name cinfo"><strong>'.($ft_details['open']+0).'</strong></p></td>
   <td><p class="class_name cinfo"><strong>'.($ft_details['close']+0).'</strong></p></td>
   <td><p class="class_name cinfo"><strong>'.($ft_details['onhold']+0).'</strong></p></td>
</tr>
</tbody></table>';
          
          
 $final_details4='';         
$sql_tt=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, title  FROM  t_task_type WHERE del=1 AND t_type="worktype" ORDER BY t_order ASC'); 
while(($row_tt=mysqli_fetch_array($sql_tt))!=false)
{			
$tt_id=$row_tt['id']; 
$tt_title=$row_tt['title'];   
    
    if($fsub_task_details[$tt_id]['t']>0){
    $final_details4.='<tr class="td_bottom_border">
        <td nowrap=""><p class="class_name"> '.$tt_title.' </p></td> 
        <td class="att_work_body"><p class="class_name cinfo" ><strong>'.($fsub_task_details[$tt_id]['t']+0).'</strong></p></td> 
        <td class="att_out_body"><p class="class_name cinfo"><strong>'.($fsub_task_details[$tt_id]['i']+0).'</strong></p></td> 
        </tr>';
    } 
}
   
$final_details5='';       
  foreach($final_mtask_details['type'] as $cid => $cdetails){
      
       $final_details5.='<tr class="td_bottom_border">
        <td nowrap=""><p class="class_name"> '.$cdetails['name'].' </p></td> 
        <td class="att_work_body"><p class="class_name cinfo" ><strong>'.($cdetails['task']+0).'</strong></p></td>  
        </tr>';
      
  }        
 
        				 

?>

                      <div class="col-sm-6 dashboard-container">
    <section class="panel">
        <div class="revenue-head">
            <span>
                <i class="icon-speedometer"></i>
            </span>
            <h3>Main Task</h3>
        </div>
  <div class="dashboard-panel"><?PHP echo $final_details1 ?></div></section> 
                          
             </div>
                      
                      
                      <div class="col-sm-6 dashboard-container">             
    <section class="panel">
        <div class="revenue-head">
            <span>
                <i class="icon-speedometer"></i>
            </span>
            <h3>Sub Task</h3>
        </div>
  <div class="dashboard-panel"><?PHP echo $final_details2 ?></div></section> </div>
                      
                      
                    </div>
         
         <div class="row">  
             
              <div class="col-sm-6 dashboard-container">             
    <section class="panel">
        <div class="revenue-head">
            <span>
                <i class="icon-user-follow"></i>
            </span>
            <h3>Individual Task</h3>
        </div>
  <div class="dashboard-panel"><?PHP echo $final_details3 ?></div></section> </div>
                      
             
             <div class="col-sm-4 dashboard-container">
    <section class="panel">
        <div class="revenue-head">
            <span>
                <i class="icon-list"></i>
            </span>
            <h3>Task Category</h3>
        </div>
  <div class="dashboard-panel"><table class="table table-bordered staff_attendance" width="283" cellspacing="0" cellpadding="0">
  <tbody><tr class="td_head_color">
    <th width="75%">Category</th>
    <th class="att_work_header" width="25%">Main Task</th> 
    </tr> 
    <?PHP echo $final_details5 ?>
  </tbody></table></div></section> </div>
             
              
             
             </div>
         
         <div class="row">  
             <div class="col-sm-5 dashboard-container">
    <section class="panel">
        <div class="revenue-head">
            <span>
                <i class="icon-grid"></i>
            </span>
            <h3>WorkType</h3>
        </div>
  <div class="dashboard-panel"><table class="table table-bordered staff_attendance" width="283" cellspacing="0" cellpadding="0">
  <tbody><tr class="td_head_color">
    <th width="50%">Type</th>
    <th class="att_work_header" width="25%">Sub Task</th>
    <th class="att_out_header" width="25%" nowrap>Individual Task </th>  
    </tr> 
    <?PHP echo $final_details4 ?>
  </tbody></table></div></section> </div>
             
                      <div class="col-sm-7 dashboard-container">
    <section class="panel">
        <div class="revenue-head">
            <span>
                <i class="icon-user-following"></i>
            </span>
            <h3>Employee Task</h3>
        </div>
  <div class="dashboard-panel"><table class="table table-bordered staff_attendance" width="283" cellspacing="0" cellpadding="0">
  <tbody><tr class="td_head_color">
    <th width="35%">Employee</th>
    <th class="att_work_header" width="13%">Task</th>
    <th class="att_out_header" width="13%">Progress </th> 
    <th class="att_in_header" width="13%">Overdue </th>
    <th class="att_out_header" width="13%">Start</th>
    <th class="att_in_header" width="13%">End</th> 
    <th class="att_out_header" width="13%">Onhold </th> 
    </tr> 
    <?PHP echo $final_details ?>
  </tbody></table></div></section> </div>
                      



                  </div> </aside></div>
          </section>
      </section>
      <!--main content end-->
  </section>
<input type="hidden" id="setSkip" value="0" />
  <?PHP   echo $basic_js_details_array['basic'] . $basic_js_details_array['color_picker'] . $basic_js_details_array['date_picker']; ?>
      <script>
      
       $(document).ready(function(){
 
 $( "#attendance_date" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0   }); 
});
      
      </script>
  
  </body>
</html>
