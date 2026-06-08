<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php'); 
include('task_config.php');
$a_username=$_SESSION['empusername_login'];
$email_postion_search_str=getMemberCurrent($a_username); 

if($_SERVER['REQUEST_METHOD']=='POST')
{ 
$p_task_id=$_POST['p_task_id'];
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$p_task_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
 
$to_date=$_POST['to_date'];
$from_date=$_POST['from_date'];  
$emp_list= $_POST['staff_id'];
$client_list= $_POST['client_name'];
}
else
{  
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

 
$memresult=memberString($email_postion_search_str, $a_username, date('Y-m-d'));
$member_name_filter_str=$memresult[0];
$member_name_filter_str1=$memresult[1];

function CalculateTaskDays($task_start_date,$task_target_date,$task_date_ref)
{
 		
$days=0;
$diff=0;
if($task_start_date && $task_start_date!='0000-00-00')
$task_start_date=date('d-m-Y',strtotime($task_start_date));
else $task_start_date='';
if($task_target_date && $task_target_date!='0000-00-00')
$task_target_date=date('d-m-Y',strtotime($task_target_date));
else  $task_target_date=''; 

 


if($task_target_date)
{	  
if(strtotime($task_target_date) >= strtotime($task_date_ref))
{ 
$diff = abs(strtotime($task_target_date) - strtotime($task_date_ref)); 
$days = floor(($diff/(60*60*24))); 
if($days>1)	$sstr='s';	else $sstr='';
if($days==0)
$task_days="<span style='color:#DB860D; white-space:nowrap; font-size:10px;'>Last day</span>";
else
$task_days="<span style='color:#008000; white-space:nowrap; font-size:10px;'>".$days." day".$sstr." remain</span>";
}
else
{ 
$diff = abs(strtotime($task_date_ref) - strtotime($task_target_date)); 
$days = floor(($diff/(60*60*24))); 
if($days>1)	$sstr='s';	else $sstr='';
$task_days="<span style='color:#ff0000; white-space:nowrap; font-size:10px;'>OD by ".$days." day".$sstr."</span>";
} 
} 
return $task_days;
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'].$basic_style_details_array['drop_down']; ?>
<link href="assets/texteditor/rte_style.css" rel="stylesheet">
 <style>.table {margin-bottom:0px; table-layout: fixed;  }
.table td { overflow:ellipsis; }
.main_task_name{font-size:12px; font-weight:bold; color:#666666; } 
.task_time_status{ font-size:12px; color: #333;}
tr.even { background:#F4F4F4 } 
.task-status{font-size:11px; color:#666666; }  
.tc-status{ color:#000; font-size:10px;  padding:2px; margin:2px; border-radius: 25%;}
.asso-emp{ line-height: 21px!important; font-size: 12px; }
</style>  </head> 
  <body> 
  <section id="container" class="">
      <!--header start-->
      <?PHP   require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->      
         <?PHP   require('sidebar.php'); ?>      
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
		     <?PHP   echo $breadcrumb_details ;	?>			 
              <div class="row">
	  
	 		<?PHP 			  
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.'<aside class="profile-info col-lg-9">';
			  else
			  echo '<aside class="profile-info col-lg-12">';
			   ?>
		 <div class="col-lg-12">
				  <section class="panel">
							 
                          <div class="panel-body"> 					  
							  
						  <div class="form">
			   <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post"  enctype="multipart/form-data">
								  
					<div class="form-group " >
				<label for="client_name" class="control-label col-sm-2">Task </label>
				<div class="col-sm-3" > 
				<select name="p_task_id" id="p_task_id" class="form-control" >
					 <option value="" >--Select Task--</option>
				     <?PHP 	  
						 $sql_section='SELECT id, task_id, task_name FROM t_task_allocation WHERE del=1  '.$member_name_filter_str.' ORDER BY task_id ASC ';  
					    $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
						while(($row_section=mysqli_fetch_array($result_section))!=false)
						{			
						$c_id=$row_section[0];
						$client_id=$row_section[1];
						$client_name=$row_section[2];   
						if($c_id==$p_task_id)
						{
						$edit_row_id=$c_id;
						echo " <option value='$c_id'   selected>$client_id | $client_name</option>";
						}
						else
						echo " <option value='$c_id' >$client_id | $client_name</option>"; 
						}  
					    ?>  
					 </select> 
				 </div> 
				 <div class="col-sm-3">
				<input name="Search" type="submit" class="btn btn-danger" value="Go" />
				<?PHP  if($edit_row_id!='')
				{
				echo '<button type="button" name="print" class="btn btn-info" value="Print" onClick="call_print();" ><i class="icon-print"></i> Print</button> '; 
				}  ?>
				
				</div>
				</div>
					
					<div class="form-group " >		  
                  <div class="col-lg-12">
				  
		<?PHP   
		
		  if( $edit_row_id!=''  )
		  { 
		  $currentDate = date("Y-m-d");
		  $sql='SELECT *  FROM t_task_allocation WHERE del=1  AND id="'.$edit_row_id.'" ';
		  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
		  $counter=0;
		  if(mysqli_num_rows($result)>0)
		  {
		   $row=mysqli_fetch_array($result);
		   $e_id=$row['id'];	
		   $task_id=$row['task_id'];
		   $task_name=$row['task_name'];									
		   $sclient_id=$row['client_id'];
		   $priority=$row['priority'];
		   $start_date=$row['start_date'];
		   $target_date=$row['target_date'];
		   $status=$row['status'];	
		   $staff_id=$row['staff_id'];	
		   
		   	//////////////////////SUB TASK ONLY/////////////////////////////////
		    $staff_id=''; 
			$sql_check2="SELECT staff_id FROM t_task_sub_allocation WHERE del=1 AND task_id='".$e_id."' ORDER BY id ASC"; 
		    $result_check2=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_check2);
		    $rows_cat = mysqli_fetch_array($result_check2);
			$staff_id.=$rows_cat[0].',';
			//////////////////////SUB TASK ONLY/////////////////////////////////
			
		 
		 
		   $task_staff_id=explode(',',$staff_id);
		   $task_staff_id=array_unique($task_staff_id);
		   
		   $closed_date=$row['closed_date'];
		   $task_remarks=$row['remarks'];
		   	  
		   $created_dt=$row['created_dt'];
	       $created_by=$row['created_by'];
           $updated_dt=$row['updated_dt'];
           $updated_by=$row['updated_by'];
           $updated_ip=$row['updated_ip'];	
		   
		    if($status=="Open") 
			{
			$closed_date='';
		    $task_remarks='';
			}
			
				  	  
		   if($created_dt!='0000-00-00 00:00:00' && $created_dt)
		   $created_dt=date('d-m-Y',strtotime($created_dt));
		   else
		   $created_dt='';
		   
		   if($start_date!='0000-00-00 00:00:00' && $start_date)
		   $start_date=date('d-m-Y',strtotime($start_date));
		   else
		   $start_date='';
		   
		   if($target_date!='0000-00-00' && $target_date)
		   $target_date=date('d-m-Y',strtotime($target_date));
		   else
		   $target_date='';
		   
		   	if($closed_date!='0000-00-00' && $closed_date)
		   $closed_date=date('d-m-Y',strtotime($closed_date));
		   else
		   $closed_date='';
		   $task_remarks=stripslashes($task_remarks);
		   
		   
		     $sql_client='SELECT client_name,client_id  FROM t_client_master WHERE del=1  AND id="'.$sclient_id.'" '.$bs_postion_search_string.' ';
		     $result_client=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_client);
		     $row_client=mysqli_fetch_array($result_client);
			 $client_name=$row_client['client_name'];
			 $client_id=$row_client['client_id'];
			 
			 
			 $created_dt_display=date('d F Y',strtotime($created_dt));
			 
			 if($priority=="High")
			 $priority_display='<span style="color:#E02700;font-weight:bold" >'.$priority.'</span>';
			 else if($priority=="Medium")
			 $priority_display='<span style="color:#F07007;font-weight:bold" >'.$priority.'</span>';
			 else
			 $priority_display='<span style="color:#327393;font-weight:bold" >'.$priority.'</span>';
		 
	
			
		   
 
if($member_name_list[$created_by]=='')
{
$mResult1=memberProfile($created_by, '');  
$member_name_list[$created_by]=$mResult1[1]?$mResult1[1]:$created_by; 
} 
$create_updated_details='<strong style="color:#111;">'.$task_id.' :</strong><br>
Created on '.date('d-m-y h:i a',strtotime($created_dt)).' by '.$member_name_list[$created_by].'<br>';
$uresult=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT log_timestamp, log_username FROM log_tb WHERE (log_page="task_allocation.php" OR log_page="task_allocation")  AND log_operation="Update"  AND log_status="Successful" AND log_description="'.$e_id.'" AND del=1 ORDER BY log_timestamp ASC');
while(($urow=mysqli_fetch_array($uresult))!=false)
{
$t_updated_dt=$urow[0];
$t_updated_by=$urow[1];
if($member_name_list[$t_updated_by]=='')
{
$mResult1=memberProfile($t_updated_by, '');  
$member_name_list[$t_updated_by]=$mResult1[1]?$mResult1[1]:$t_updated_by; 
}
$create_updated_details.='
Updated on '.date('d-m-y h:i a',strtotime($t_updated_dt)).' by '.$member_name_list[$t_updated_by].'<br>';
}

           

		  ?>     
                          <div class="panel-body bio-graph-info" id="print_content">
						
								  
                              <h1><?PHP  echo   $task_id.'-'.$task_name ?></h1>
                              	  
                             
                            <header class="panel-heading" >	
                                      <span><?PHP   echo  '<strong>'.$client_name.'</strong> | '.$priority_display.' | Created by <strong>'.$member_name_list[$created_by].'</strong>  on <strong>'.$created_dt.'</strong>'; ?></span>

                              </header> 
						<header class="panel-heading" >						  
							    Start Date: <?PHP  echo stripslashes($start_date) ?>   Target Date:  <?PHP  echo stripslashes($target_date) ?>				     
								</header>			  
						
													 <?PHP  
							  
if($target_date && $closed_date && strtotime($target_date)==strtotime($closed_date))
{
$days="<span style='color:#009900;'><strong>TC</strong></span>";
}
else if($target_date && $closed_date && strtotime($target_date) > strtotime($closed_date))
{
$days=CalculateRemainingDays($closed_date,$target_date)+0; 
if($days==1)
$days="<span style='color:#009900;'>EC by ".$days." day</span>";
else
$days="<span style='color:#009900;'>EC by ".$days." days</span>"; 
}
else if($target_date)
{	
  /***************Caluculate remaining days****************/
if($closed_date)
$currentDate=$closed_date; 
if(strtotime($target_date) >= strtotime($currentDate))
{
$days=CalculateRemainingDays($target_date,$currentDate)+0;
if($days==0)
$days="<span style='color:#DB860D;'><strong>Last day</strong></span>";
else if($days==1)
$days="<span style='color:#336600;'><strong>".$days." day remain</strong></span>";
else 
$days="<span style='color:#336600;'><strong>".$days." days remain</strong></span>";
}
else
{
$days=CalculateRemainingDays($currentDate,$target_date)+0;
if($days==1)
$task_days="<span style='color:#ff0000;'><strong>OD by ".$days." day</strong></span>";
else
$days="<span style='color:#ff0000;'><strong>OD by ".$days." days</strong></span>";
}
}
    echo '<header class="panel-heading" >  No. of days:  '.$days.'</header>'; 
	echo ' <header class="panel-heading" > Status:  '.$status.'</header>';
	if($closed_date)
	echo '<header class="panel-heading" > Date:  '.$closed_date.'</header>';
	if($task_remarks)
	echo '<header class="panel-heading" > Remarks:  '.$task_remarks.'</header>'; 

?> 
	 <div class="row"> 
	<div class="panel-body">   
	<h3>Sub Task Details</h3>
	<div class="form-group">
		  <div class="col-sm-12">
	  <table class="table table-bordered"  >
	<thead>
	<tr>  
	<th width="35%" >Task/Subtask</th>   
	<th width="25%">Employee</th> 
	<th width="40%">Review History</th>  
	</tr>
	</thead>
	<tbody>
    <?PHP 
			$counter=0;	
			$member_name_list=array();		
			$task_member_name_list=array();	
			/*
			//////////////////////////////////////////////////////////////////////////
			//////////////////////Main Task Details///////////////////////////////////
			//////////////////////////////////////////////////////////////////////////			    
			$ns_sql_select="SELECT B.staff_id , SEC_TO_TIME( SUM( TIME_TO_SEC(B.no_hours))) FROM t_task_allocation AS A INNER JOIN t_task_tb AS B ON A.id=B.task_id WHERE A.del=1 AND B.del=1 AND A.id='$e_id' AND B.task_id='$e_id' AND B.sub_task_id=''   GROUP BY B.staff_id ORDER BY B.staff_id ASC"; 			
			$ns_result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $ns_sql_select);
			if(mysqli_num_rows($ns_result_select)>0)
			{
			while(($row_select=mysqli_fetch_array($ns_result_select))!=false)
			{
			 $emp_id= $row_select[0];
			 $no_hours= $row_select[1];
			 $task_status_details='';
			 $task_approve_id='';
			 $task_member_name_list['t']=$emp_id;
			 $sql_comp=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id,task_approve FROM t_task_tb WHERE del=1 AND task_id='$e_id' AND sub_task_id='' AND staff_id='$emp_id' AND  task_status=1 AND task_approve!='NA'");
			 $sql_tcomp=mysqli_num_rows($sql_comp);
			if($sql_tcomp==1)
			 {
			 $status="C";
			 $status_title="Completed";
			 $bgcolor="bgcolor='#009900'";
			 $row_comp=mysqli_fetch_array($sql_comp); 
			 $approve_id=$row_comp['id'];
			 $task_approve=$row_comp['task_approve'];
			 if($overall_task_details_text=='')
			 {
			 if($task_approve!='AP')
			 {  
				 $task_status_details='
				<input type="radio" name="task_status['.$counter.']" id="task_status0_'.$counter.'" value="AP" checked> A
				<input type="radio" name="task_status['.$counter.']" id="task_status1_'.$counter.'" value="NA"> R 
				';
				 $task_approve_id='<button class="btn btn-danger" name="Submit" type="button" value="Save" onclick="call_approve('.$approve_id.','.$counter.')" >Update</button>';
				 $task_status_tile='';
			}
			else
			{
			  $task_status_details='A';
			  $task_status_tile='Approved';
			}
			}
			 }
			 else
			 {
			 $status="P";
			  $status_title="Pending";
			  $bgcolor="bgcolor='#FF0404'";
			 }
			 if($member_name_list[$emp_id]=='')
			 {
			 $sql_mem=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT staff_name FROM staff_profile_tb WHERE del=1 AND staff_id="'.$emp_id.'"');	
			 $row_mem=mysqli_fetch_array($sql_mem); 
			 $member_name=$row_mem['staff_name']; 
			 $member_name_list[$emp_id]=$member_name;
			 } 
			 
			 
			 echo '<tr class="odd gradeX"> 
			 <td>'.($counter+1).' </td>
			 <td nowrap>'.$member_name_list[$emp_id].' </td>
			 <td>'.$task_name.'</td>
			 <td >'.substr($no_hours,0,-3).'</td>
			 <td '.$bgcolor.' style="color:#fff; font-size:16px; padding: 4px 0px;" id="task_approve_id0_'.$counter.'" title="'.$status_title.'" class="text-center">'.$status.'</td>
			 <td nowrap id="task_approve_id1_'.$counter.'" title="'.$task_status_tile.'" class="text-center">'.$task_status_details.'</td>
			 <td id="task_approve_id2_'.$counter.'">'.$task_approve_id.'</td>
			 </tr>'; 
			 $counter++;
			}
			
			}			
			//////////////////////////////////////////////////////////////////////////
			//////////////////////Main Task Details///////////////////////////////////
			//////////////////////////////////////////////////////////////////////////	
			*/
			 				    
			
		 $subtask_review_by='';	
		 $sql_section='SELECT id, sub_task_name, sub_task_id, staff_id, start_date, target_date, created_dt, created_by FROM  t_task_sub_allocation WHERE del=1 AND task_id="'.$e_id.'" ORDER BY  sub_task_id ASC '; 
		$subtaskcounter=1;	 
      $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
	  if( mysqli_num_rows($result_section)>0){
	   while(($row_section=mysqli_fetch_array($result_section))!=false)
	   {
	        $sub_id=$row_section['id']; 
			$sub_task_name=$row_section['sub_task_name']; 
			$sub_task_id=$row_section['sub_task_id'];
	        $sub_staff_id=$row_section['staff_id'];   
			$stask_start_date=$row_section['start_date'];
	  		$stask_target_date=$row_section['target_date'];  
		    $t_created_dt=$row_section['created_dt'];
		    $t_created_by=$row_section['created_by'];
			$task_current_date=date('Y-m-d'); 
			$sub_task_name=stripslashes($sub_task_name); 
			
			if($member_name_list[$t_created_by]=='')
			{
			$mResult1=memberProfile($t_created_by, '');  
			$member_name_list[$t_created_by]=$mResult1[1]?$mResult1[1]:$t_created_by; 
			}
			$create_updated_details.='<strong style="color:#111;">'.$sub_task_id.' :</strong><br> 
			Created on '.date('d-m-y h:i a',strtotime($t_created_dt)).' by '.$member_name_list[$t_created_by].'<br>';
			$subtask_review_by=$member_name_list[$t_created_by];
			$uresult=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT log_timestamp, log_username FROM log_tb WHERE (log_page="task_allocation.php" OR log_page="task_allocation") AND log_operation="ST Update"  AND log_status="Successful" AND log_description="'.$sub_id.'" AND del=1 ORDER BY log_timestamp ASC');
			while(($urow=mysqli_fetch_array($uresult))!=false)
			{
			$t_updated_dt=$urow[0];
			$t_updated_by=$urow[1];
			if($member_name_list[$t_updated_by]=='')
			{
			$mResult1=memberProfile($t_updated_by, '');  
			$member_name_list[$t_updated_by]=$mResult1[1]?$mResult1[1]:$t_updated_by; 
			}
			$create_updated_details.='
			Updated on '.date('d-m-y h:i a',strtotime($t_updated_dt)).' by '.$member_name_list[$t_updated_by].'<br>';
			}
			
			 
			 
			if($stask_start_date==$stask_target_date)
			$actual_days=date('d-m-Y',strtotime($stask_start_date));
			else
			$actual_days=date('d-m-Y',strtotime($stask_start_date)).' to '.date('d-m-Y',strtotime($stask_target_date));
			 
			$diff = abs(strtotime($stask_target_date) - strtotime($stask_start_date)); 
			$days = floor(($diff/(60*60*24))); 
			if($days>0)
			$actual_days.=' | <span style="white-space:nowrap;">'.($days+1).' days</span>';
			else
			$actual_days.=' | <span style="white-space:nowrap;">1 day</span>';
			$emp_task_status_title='<strong>'.$sub_task_id.'</strong><span class="task_time_status"><br>'.$sub_task_name.'<br><span style="color: #560C52;">'.$actual_days.'</span>  </span>';
            $emp_task_status_details='';
		 
			$sub_employee_list=array();
			$sub_employee_list=explode(',',$sub_staff_id); 
			$emp_counter=0; 
			if($subtaskcounter%2==0)
			$subtask_rows='even';
			else
			$subtask_rows='odd';
			
			for($i=0;$i<sizeof($sub_employee_list);$i++)
			{
			$empid=$sub_employee_list[$i];
			if($empid)
			 {
		  	   // $task_member_name_list[$sub_id]=$empid;
				if($member_name_list[$empid]=='')
				{
				$mResult=memberProfile($empid, '');  
				$member_name_list[$empid]=stripslashes($mResult[1]);  
				} 
				
				if($emp_task_status_details!='')
				$emp_task_status_details.='<tr class="'.$subtask_rows.' gradeX">'; 
			 
			$ns_sql_select="SELECT B.staff_id , B.sub_task_id, A.sub_task_id, A.sub_task_name,  SEC_TO_TIME( SUM( TIME_TO_SEC(B.no_hours))), B.client_id FROM t_task_sub_allocation AS A INNER JOIN t_task_tb AS B ON A.id=B.sub_task_id WHERE A.del=1 AND B.del=1 AND A.task_id='$e_id' AND A.id='$sub_id' AND B.task_id='$e_id' AND B.sub_task_id='$sub_id' AND B.staff_id='$empid' GROUP BY B.staff_id, B.sub_task_id  ORDER BY B.sub_task_id ASC, B.staff_id ASC"; 		
			$ns_result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $ns_sql_select);
			if(mysqli_num_rows($ns_result_select)>0)
			{
			while(($row_select=mysqli_fetch_array($ns_result_select))!=false)
			{
			 $emp_id= $row_select[0];
			 $sub_task_id= $row_select[1];
			 $sub_job_id= $row_select[2];
			 $sub_task_name= $row_select[3]; 
			 $no_hours= $row_select[4]; 
			 $sclient_id= $row_select[5];  
			 $task_current_date=date('Y-m-d'); 
			 $subtask_completed_status='';
			 $sql_comp=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id,task_date,task_approve, task_remarks, created_dt, created_by, updated_dt, updated_by FROM t_task_tb WHERE del=1 AND task_id='$e_id' AND sub_task_id='$sub_task_id' AND staff_id='$emp_id' AND task_status=1   ORDER BY task_date DESC");
			 $sql_tcomp=mysqli_num_rows($sql_comp);
			 if($sql_tcomp==1)
			 { 
			 $row_comp=mysqli_fetch_array($sql_comp);
			 $approve_id=$row_comp['id'];
			 $task_comp_date=$row_comp['task_date'];
			 $task_approve=$row_comp['task_approve'];
			 $task_remarks=$row_comp['task_remarks'];
			 $s_created_dt=$row_comp['created_dt'];
			 $s_created_by=$row_comp['created_by'];
			 $s_updated_dt=$row_comp['updated_dt'];
			 $s_updated_by=$row_comp['updated_by'];
			 $task_remarks_details=stripslashes($task_remarks);
			 
			 if($member_name_list[$s_created_by]=='')
			 {
			 $mResult1=memberProfile($s_created_by, '');  
			 $member_name_list[$s_created_by]=$mResult1[1]?$mResult1[1]:$s_created_by; 
			 } 
			 $subtask_completed_status='<strong>Completed</strong> by '.$member_name_list[$s_created_by].'<br> On '.date('d-m-y h:i a',strtotime($s_created_dt)).' <br>'; 
				 
			 if($task_approve=='AP'){  
			  $task_current_date=$task_comp_date;
			  $uresult=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT log_timestamp, log_username FROM log_tb WHERE (log_page="task_allocation_edit_more.php" OR log_page="task_allocation_edit_more") AND log_operation="ST Review"  AND log_status="Successful" AND log_description="'.$approve_id.'" AND del=1 ORDER BY log_timestamp DESC');
			 if(mysqli_num_rows($uresult)>0)
			 { 
			    $urow=mysqli_fetch_array($uresult); 
				$t_updated_dt=$urow[0];
				$t_updated_by=$urow[1];
				if($member_name_list[$t_updated_by]=='')
				{
				$mResult1=memberProfile($t_updated_by, '');  
				$member_name_list[$t_updated_by]=$mResult1[1]?$mResult1[1]:$t_updated_by; 
				}
			    $create_updated_details.='<strong>Approved</strong> by '.$member_name_list[$t_updated_by].'<br>on '.date('d-m-y h:i a',strtotime($t_updated_dt)).' <br>'; 
			 }
			 else
			 {  
			 if($s_updated_by==$s_created_by)
			 $s_updated_by_label=subtask_review_by;
			 else
			 {
			  if($member_name_list[$s_updated_by]=='')
			 {
			 $mResult1=memberProfile($s_updated_by, '');  
			 $member_name_list[$s_updated_by]=$mResult1[1]?$mResult1[1]:$s_updated_by; 
			 } 
			 $s_updated_by_label=$member_name_list[$s_updated_by];
			 } 
			 $subtask_completed_status.='<strong>Approved</strong> by '.$s_updated_by_label.'<br>On '.date('d-m-y h:i a',strtotime($s_updated_dt)).' <br>'; 
			 }
			 }
			 else if($task_approve=='NA'){  
			 $uresult=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT log_timestamp, log_username FROM log_tb WHERE (log_page="task_allocation_edit_more.php" OR log_page="task_allocation_edit_more") AND log_operation="ST Review"  AND log_status="Successful" AND log_description="'.$approve_id.'" AND del=1 ORDER BY log_timestamp DESC');
			 if(mysqli_num_rows($uresult)>0)
			 { 
			    $urow=mysqli_fetch_array($uresult); 
				$t_updated_dt=$urow[0];
				$t_updated_by=$urow[1];
				if($member_name_list[$t_updated_by]=='')
				{
				$mResult1=memberProfile($t_updated_by, '');  
				$member_name_list[$t_updated_by]=$mResult1[1]?$mResult1[1]:$t_updated_by; 
				}
			    $create_updated_details.='<strong>Rejected</strong> by '.$member_name_list[$t_updated_by].'<br>on '.date('d-m-y h:i a',strtotime($t_updated_dt)).' <br>'; 
			 }
			 else
			 {  
			 if($s_updated_by==$s_created_by)
			 $s_updated_by_label=subtask_review_by;
			 else
			 {
			  if($member_name_list[$s_updated_by]=='')
			 {
			 $mResult1=memberProfile($s_updated_by, '');  
			 $member_name_list[$s_updated_by]=$mResult1[1]?$mResult1[1]:$s_updated_by; 
			 } 
			 $s_updated_by_label=$member_name_list[$s_updated_by];
			 } 
			 $subtask_completed_status.='<strong>Rejected</strong> by '.$s_updated_by_label.'<br>On '.date('d-m-y h:i a',strtotime($s_updated_dt)).'<br>'; 
			 }
			 
			 }
			 else if($task_approve=='W')
			 {
			 $task_current_date=$task_comp_date;
			 $subtask_completed_status.='<strong>Approval pending</strong> <br>by '.$subtask_review_by;
			 }
			  
			 } 
			 if($subtask_completed_status)
			 $subtask_completed_status='<p style=" font-size:11px; padding:6px 2px margin:10px 2px 5px;">'.$subtask_completed_status.'</p>';
			 $review_history=callHistoryRemarks($emp_id,$sclient_id,$e_id,$sub_task_id);
			 $emp_task_status_details.=' 
			 <td nowrap><strong>'.$member_name_list[$emp_id].'</strong>'.$subtask_completed_status.' </td>   
			 <td style=" font-size:12px;"><p>Working: '. ((WORKING_HOURS==1)?(substr($no_hours,0,-3).' | '):'') . CalculateTaskDays($stask_start_date,$stask_target_date,$task_current_date).($review_history?'<br><strong>Review History</strong></p>':'') .$review_history.'</td>  
			 </tr>'; 
			 $counter++;
			}
			
			}
			else
			{ 
				 $emp_task_status_details.='  
				 <td nowrap><strong>'.$member_name_list[$empid].'</strong></td>   
				 <td style=" font-size:12px;"><p>Working: '. ((WORKING_HOURS==1)?(' 00:00 | '):'') . CalculateTaskDays($stask_start_date,$stask_target_date,$task_current_date).'</p></td> 
				 </tr>'; 
				  
			 }
			 $emp_counter++;
			 }  
		    } 
			if($emp_counter>1)
			$rspan='rowspan="'.$emp_counter.'"';
			else
			$rspan=''; 
		    if($emp_task_status_details)
			{
			echo '<tr class="'.$subtask_rows.' gradeX"><td '.$rspan.'>'.$emp_task_status_title.'</td>'.$emp_task_status_details;
			$subtaskcounter++;
			}
	  } 
	  
	  }
	  
			/*			
			//////////////////////////////////////////////////////////////////////////
			//////////////////////Main Task Details///////////////////////////////////
			//////////////////////////////////////////////////////////////////////////
			for($i=0;$i<sizeof($task_staff_id);$i++)
			{
			 $empid=$task_staff_id[$i];
			 if($empid && $member_name_list[$empid]=='')
			 {
				if($member_name_list[$empid]=='')
				{
				$sql_mem=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT staff_name FROM staff_profile_tb WHERE del=1 AND staff_id="'.$empid.'"');	
				$row_mem=mysqli_fetch_array($sql_mem); 
				$member_name=$row_mem['staff_name']; 
				$member_name_list[$empid]=$member_name;
				} 
				 echo '<tr class="odd gradeX"> 
				 <td>'.($counter+1).' </td>
				 <td nowrap>'.$member_name_list[$empid].' </td>
				 <td>'.$task_name.'</td> 
				 <td >00:00</td> 
				 <td bgcolor="#FF0404" style="color:#fff; font-size:18px;" title="Pending" class="text-center" >P</td>
				 <td nowrap >&nbsp;</td>
				 <td >&nbsp;</td> 
				 </tr>'; 
				 $counter++;
			 }
			 
			}
			//////////////////////////////////////////////////////////////////////////
			//////////////////////Main Task Details///////////////////////////////////
			//////////////////////////////////////////////////////////////////////////	
			*/
			 	
			
			
			
			?>
			</tbody>
			</table>
			</div></div>
			<?PHP 
			if($create_updated_details)
			echo '<h3>Log</h3><div class="form-group"><div class="col-sm-12">'.$create_updated_details.'</div></div>';
			?>
						
	
			 
		</div>
		
	  </div>
							  
							   
							  
							  
							
						 
                     
		 <?PHP  
		 }
		 
		  
		  
		  
		  } 
		 ?>   
		   </div>
		   
		   
		     </div>
		    </form>
                          </div>
						  </div>
						  
				  </section>
	     </div>
			  
			
			 </aside>
							  
              </div>
			  
			  
            
          </section>
      </section>
      <!--main content end-->
  </section>

   <?PHP  echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'].$basic_js_details_array['date_range'].$basic_js_details_array['advance'].$basic_js_details_array['drop_down']; ?>
 <script>
     $(document).ready(function() {
 $('#p_task_id').multipleSelect({filter: true, single: true});
     });
     
 function call_print()
{
var content=document.getElementById('print_content').innerHTML;
var pwin=window.open('','print_content',"scrollbars=yes");
pwin.document.open();
pwin.document.write('<html><link href="css/style_print.css" rel="stylesheet"><style>.table {margin-bottom:0px;   } .main_task_name{font-size:12px; font-weight:bold; color:#666666; }.task_time_status{ font-size:12px; color: #333;}tr.even { background:#F4F4F4 } .task-status{font-size:11px; color:#666666; }.tc-status{ color:#000; font-size:10px;  padding:2px; margin:2px; border-radius: 25%;}.asso-emp{ line-height: 21px!important; font-size: 12px; }.panel-heading{ padding:2px; margin:2px; }</style><body onload="window.print()" style="margin:50px;">'+content+'</body></html>');
pwin.document.close(); 
setTimeout(function(){},1000);
}

 </script>
<?
function callHistoryRemarks($empid,$client_id,$task_id,$sub_task_id)
{ 
$empid=addslashes($empid);
$client_id=addslashes($client_id);
$task_id=addslashes($task_id);
$s_sub_task_id=addslashes($sub_task_id);
 
 
if($client_id)
{
$sql_client=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  t_client_master WHERE del=1 AND id="'.$client_id.'"');
$row_client=mysqli_fetch_array($sql_client); 
$client_name=$row_client['client_name'];
$client_name=stripslashes($client_name); 
}			
if($task_id && $s_sub_task_id)
{
$sql_task='SELECT A.task_name, A.task_id, B.sub_task_name, B.sub_task_id FROM  t_task_allocation AS A INNER JOIN t_task_sub_allocation AS B ON A.id=B.task_id WHERE A.del=1 AND A.id="'.$task_id.'" AND B.del=1 AND B.id="'.$sub_task_id.'" '; 
$result_task=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_task);
$row_task=mysqli_fetch_array($result_task); 
$task_name=$row_task[0];
$job_id=$row_task[1]; 
$sub_task_name=$row_task[2];
$sub_job_id=$row_task[3];
$task_name=stripslashes($task_name);  
$sub_task_name=stripslashes($sub_task_name); 
}
 
$final_results=''; 
							
$emp_name_array=array();  
if($empid)
$s_empid_search=' AND staff_id="'.$empid.'" ';
$sql_task='SELECT * FROM  t_task_tb WHERE del=1  AND task_id="'.$task_id.'"  AND sub_task_id="'.$s_sub_task_id.'" AND client_id="'.$client_id.'"  '.$s_empid_search.'  ORDER BY  task_date ASC, created_dt ASC'; 
$result_task=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_task);
$counter=0;
while(($row_task=mysqli_fetch_array($result_task))!=false)
{
$task_date=$row_task['task_date'];
$sub_task_id=$row_task['sub_task_id'];
$task_details=$row_task['task_details'];
$no_hours=$row_task['no_hours'];
$task_client=$row_task['client_id'];
$task_status=$row_task['task_status'];
$task_approve=$row_task['task_approve'];
$task_remarks=$row_task['task_remarks']; 
$staff_id=$row_task['staff_id'];
if($task_date && $task_date!='0000-00-00')
$task_date='On <strong>'.date('d M Y',strtotime($task_date)).'</strong> ';
else
$task_date='';
$task_details=$task_details?stripslashes($task_details):'-';  
$task_remarks=$task_remarks?' | <strong>Remarks:</strong> '.stripslashes($task_remarks):'';  
 
 
$approve_status='';

$task_time='';
if(is_numeric($task_id))
{
if($task_status==1)
{
$task_status=' | Status: <strong>C</strong>';
if($task_approve=='AP')
$approve_status=' | Approve: <strong>A</strong>';
else if($task_approve=='NA')
$approve_status=' | Approve: <strong>R</strong>';
}
else
$task_status=' | Status: <strong>P</strong>';
}
else
$task_status='';
 
if(WORKING_COMMENTS==1) 
{
$task_status_details=$task_details.'<p style="font-size:10px; margin:0px; padding:0px; line-height:12px;">'.((WORKING_HOURS==1)?('W.Time: <strong>'.substr($no_hours,0,-3).'</strong>'.$task_status):substr($task_status,2)).$approve_status.$task_remarks.' </P>';
}
else
{
$task_status_details=substr($task_status,2).'<p style="font-size:10px; margin:0px; padding:0px; line-height:12px;">'.((WORKING_HOURS==1)?'W.Time: <strong>'.substr($no_hours,0,-3).'</strong>':'').$approve_status.$task_remarks.' </P>';
}
 

if($emp_name_array[$staff_id]==''){ 
$mResult=memberProfile($staff_id, '');  
$emp_name_array[$staff_id]=stripslashes($mResult[1]); 
}
if($counter%2==0)
$fcolor='background-color:#D0FFFF;';
else
$fcolor='background-color:#C8C8FF;';
$final_results.='<div style="padding: 3px 5px; '.$fcolor.'"><p style="margin:0px; font-size:12px;">'.$task_date.' by <strong>'.$emp_name_array[$staff_id].'</strong> : '.' '.$task_status_details.'</p></div>';
$counter++;							  
}
return $final_results; 
}

function CalculateRemainingDays($targetDate,$currentDate)
{
$days=0;
$diff = abs(strtotime($targetDate) - strtotime($currentDate)); 
$days = floor(($diff/(60*60*24))); 
return $days;
}
function CalculateWarningDate($targetDate,$before_date)
{
$warningDate =0;
$timestamp = strtotime($targetDate);
$warning_days = $before_date;
$seconds_diff = $warning_days * 24 * 3600; // taking 60 (days) * 24 (hours) * 3600 (seconds)
$warning_timestamp = $timestamp - $seconds_diff;
$warningDate = date('Y-m-d', $warning_timestamp); 
return $warningDate ;
}

?>
  </body>
</html>