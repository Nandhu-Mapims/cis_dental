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
 
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
 
$to_date=$_POST['to_date'];
$from_date=$_POST['from_date'];  
$emp_list= $_POST['member_id'];
$client_list= $_POST['client_name'];

}
else
{ 
$to_date=date('d-m-Y');	
$from_date=date('d-m-Y');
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
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down']; ?>
 <style > 
 #ddcl-member_id, #ddcl-client_name  {width:100%;}  
 .ui-dropdownchecklist-text { width: 100%; } .hcursor{cursor:pointer; }
 .vertical_name{-webkit-transform: rotate(270deg); -moz-transform: rotate(270deg); -o-transform: rotate(270deg); -ms-transform: rotate(270deg); transform: rotate(270deg);  margin: 0px -120px 0px 0px;height: 120px;padding: 0px;text-align: left;width: 120px;text-overflow: clip;overflow: hidden;white-space: nowrap;position: relative;  }
.task_sfont{ font-size:10px; }.main_task_name{font-size:12px; font-weight:bold; color:#666666; } .task_time_status{ font-size:12px; color: #333;} .task-status{font-size:11px; color:#666666; }  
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
		     <?PHP  echo $breadcrumb_details ;	?>			 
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
                <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >
								  
						  
		 	<?PHP 
					$employee_select_details='<select class="form-control  input-sm" name="member_id[]" id="member_id" multiple="multiple" >  ';
				
			
					$employee_name_list=array();	
									 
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
					$member_name_filter_str='';
	             	$task_date_ref1=date('Y-m-d');							 
					$sql="SELECT A.staff_id, A.staff_name, A.staff_initial  FROM  staff_profile_tb AS A inner join  staff_designation_tb AS B ON A.id=B.staff_id  WHERE A.del=1  AND B.del=1  AND B.from_date <= '$task_date_ref1' AND ( B.to_date = '0000-00-00' OR B.to_date >= '$task_date_ref1') $comm_member_search_str  ORDER BY A.staff_id ASC"; 
					$mResult=memberProfile('', $sql);  
					foreach($mResult as $member_id => $member_name)
					{  
					$member_name_filter_str.=' A.created_by="'.$member_id.'" OR';
					$employee_name_list[$member_id]=$member_name;
					if(in_array($member_id,$emp_list)==true)
					$employee_select_details.='<option value="'.$member_id.'" selected>'.stripslashes($member_name).'</option>';
					else
					$employee_select_details.='<option value="'.$member_id.'">'.stripslashes($member_name).'</option>';
					} 			 						  
					if($member_name_filter_str && strtolower($a_username)!='igrapix')
					$member_name_filter_str=' AND ('.substr($member_name_filter_str,0,-2).')';	
					else
					$member_name_filter_str='';							 
					$employee_select_details.='</select>';				
				?>
				 
				<div class="form-group " >
				<label for="client_name" class="control-label col-sm-2">Task </label>
				<div class="col-sm-3" > 
				<select name="client_name[]" id="client_name" class="form-control"   multiple="multiple"  >
					  
				     <?PHP 	  
						 $sql_section='SELECT A.id, A.task_id, A.task_name FROM t_task_allocation AS A INNER JOIN t_client_master AS B ON A.client_id=B.id WHERE A.del=1  '.$member_name_filter_str.' ORDER BY A.task_id ASC '; 
						
					 
					 $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
						while(($row_section=mysqli_fetch_array($result_section))!=false)
						{			
						$c_id=$row_section[0];
						$client_id=$row_section[1];
						$client_name=$row_section[2];   
						if(in_array($c_id,$client_list)==true)
						{
						$client_list_str.=" task_id='$c_id' OR";
						echo " <option $bgcolor value='$c_id'   selected>$client_id | $client_name</option>";
						}
						else
						echo " <option $bgcolor value='$c_id' >$client_id | $client_name</option>"; 
						}   
					    ?>  
					 </select> 
				 </div> 
				</div>
				
				<div class="form-group " >
				<label for="news_title" class="control-label col-sm-2">Employee </label>
				<div class="col-sm-3"  id="employee_list_id" > 
				<?PHP  
				echo $employee_select_details; ?>
				</div><div class="col-sm-2">
				<input name="Search" type="submit" class="btn btn-danger" value="Go" />
				<?PHP  if($_SERVER['REQUEST_METHOD']=='POST')
				{
				echo '<button type="button" name="print" class="btn btn-info" value="Print" onClick="call_print();" ><i class="icon-print"></i> Print</button> '; 
				}  ?>
				
				</div>
				</div>		  
				
				 		   
				<div class="form-group "> 
				<div class="col-sm-10" id="print_content">
				
								
                  <?
						if($_POST['Search']=='Go'){ 
						 
						$client_name_list=array();						
						$client_name_list[0]="Miscellaneous";
						$sql_section='SELECT * FROM  t_client_master WHERE del=1  ORDER BY client_name ASC';
						$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
						while(($row_section=mysqli_fetch_array($result_section))!=false)
						{			
						$c_id=$row_section['id'];
						$client_id=$row_section['client_id'];
						$client_name=$row_section['client_name']; 
						$client_name_list[$c_id]=$client_name;
						}
						
						if($client_list_str)
						$client_list_str=' AND ('.substr($client_list_str,0,-2).') ';
						
						
						if(sizeof($emp_list1)==0)
						{
							foreach($employee_name_list as $empid=>$empname) 
							  $emp_list1[]=$empid ;
						}
						
						$search_results_array=array();
						$total_results_array=array();
						$sort_order_array=array();
						$emp_list=array();
						foreach($emp_list1 as $empid)
						{

						 if($empid)
						 {
						  $sql_section='SELECT  SEC_TO_TIME( SUM( TIME_TO_SEC(no_hours))), client_id, task_id  FROM  t_task_tb  WHERE del=1 AND staff_id="'.$empid.'" '.$client_list_str.' AND task_id!="" GROUP BY task_id, client_id ORDER BY task_id+0 ASC'; 
						  $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
						  if(mysqli_num_rows($result_section)>0)
						  $emp_list[]=$empid;
						  while(($row_section=mysqli_fetch_array($result_section))!=false)
						  {
						  $working_hours=$row_section[0];
						  $clients_id=$row_section[1];
						  $task_id=$row_section[2];
                          if(!is_numeric($task_id) && $clients_id>0)
						  $task_id=$clients_id.$task_id; 
						  
						  $search_results_array[$empid][$clients_id][$task_id]=$working_hours; 
						  $task_name_list[$clients_id][]=$task_id;
						  $sort_order_array['task'][$task_id]+=str_to_time($working_hours);
						  $sort_order_array['client'][$task_id]=$clients_id;
						  } 
						 }
						} 
						$emp_list=array_unique($emp_list);
						$counter=0;  
						//   arsort($sort_order_array['task']);
						   
						   foreach($sort_order_array['task'] as $task_id => $totaltime)
						   {
						   
						   $client_id=$sort_order_array['client'][$task_id];
						   $client_name=$client_name_list[$client_id];
						   
							  
							  if($client_id==0)
							  {
							   $mactivity_details_list='
								<td>'.strtoupper(strtolower($task_id)).'</td>
								';
								$e=0;
								foreach($emp_list as $empid)
								{
								 if($empid)
								 {  
								  $mactivity_details_list.='<td class="'.((WORKING_HOURS==1)?'text-right':'text-center').' hcursor" style="color:#D76B00;" onclick="call_subtask_details(\''.$empid.'\',\''.$client_id.'\',\''.$task_id.'\')" >'.((WORKING_HOURS==1)?($search_results_array[$empid][$client_id][$task_id]):'<strong>C</strong>').'</td> ';
								  $total_results_array['emp'][$empid]+=str_to_time($search_results_array[$empid][$client_id][$task_id])+0;
								  $total_results_array['totaltask']+=str_to_time($search_results_array[$empid][$client_id][$task_id])+0;
								  $total_results_array['task'][$clients_id][$task_id]+=str_to_time($search_results_array[$empid][$client_id][$task_id])+0;
								  $e++;
								 }
								 }
								if($e>1 && WORKING_HOURS==1)
								 $mactivity_details_list.='<td class="text-right" ><strong>'.time_to_str($total_results_array['task'][$clients_id][$task_id]).'</strong></td> ';
								 if($mactivity_details_list) 
							 	$mactivity_details_list.='</tr>'; 
								
							  }
							  else
							  { 
							   if(is_numeric($task_id))
							  {
							   
							  $sql_task='SELECT task_name, task_id, priority, start_date, target_date, created_by, status  FROM  t_task_allocation WHERE del=1 AND id="'.$task_id.'" '; 
							  $result_task=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_task);
							  $row_task=mysqli_fetch_array($result_task); 
							  $task_name=$row_task[0];  
							  $job_id=$row_task[1].' : '; 
							  $priority=$row_task[2];   
							  $start_date=$row_task[3];
							  $target_date=$row_task[4]; 
							  $created_by=$row_task[5];  
		  					  $task_status=$row_task[6];
							  $tid=$task_id;
							  if($priority=="High")
							  $priority_display='<span style="color:#E02700;" >'.substr($priority,0,1).'</span>';
							  else if($priority=="Medium")
							  $priority_display='<span style="color:#F07007;" >'.substr($priority,0,1).'</span>';
							  else
							  $priority_display='<span style="color:#327393;" >'.substr($priority,0,1).'</span>';
							  if($start_date==$target_date)
							  $temp_task_date=date('d-m-Y',strtotime($start_date));
							  else
							  $temp_task_date=date('d-m-Y',strtotime($start_date)).' to '.date('d-m-Y',strtotime($target_date));
							  $diff = abs(strtotime($target_date) - strtotime($start_date)); 
							  $days = floor(($diff/(60*60*24))); 
							  if($days>0)
							  $temp_task_date.=' | '.($days+1).' days';
							  else
							  $temp_task_date.=' | 1 day'; 
							  if($employee_name_list[$created_by]=='')
							  {
							    $mResult1=memberProfile($created_by, '');  
							    $employee_name_list[$created_by]=stripslashes($mResult1[1]);  
							  }
							  $created_by_label=$employee_name_list[$created_by]?$employee_name_list[$created_by]:$created_by;
							  $task_label_details=' | '.$priority_display.' | '.$created_by_label.' | '.$task_status.'<br>'.$temp_task_date;
							  }
							  else
							  {
							  $task_name=$tid='MISCELLANEOUS';  
							  $job_id='';   
							  $task_label_details='';					  
							  }  
							  
							 $activity_details_list.='<tr class="odd gradeX"> 
								<td>'.($counter+1).'</td> 
								<td><span class="main_task_name">'.$job_id.$task_name.'</span>
							    <span class="task-status"><br>'.stripslashes($client_name).$task_label_details.'</span>
							   </td> 
								';
								$e=0;
								foreach($emp_list as $empid)
								{
								 if($empid)
								 { 
								 
$entered_task=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(sub_task_id) FROM t_task_tb WHERE del=1 AND task_id='$task_id'  AND staff_id='$empid'"));
$completed_task=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(sub_task_id) FROM t_task_tb WHERE del=1 AND task_status=1  AND (task_approve='W' OR task_approve='AP')  AND task_id='$task_id'  AND staff_id='$empid'"));

									$bgcolors="";
									$task_task="<strong>P</strong>";
									if(!is_numeric($task_id))
									{
									$bgcolors="style='color:#D76B00;'";  										 
									}                                     
									else if(str_to_time($search_results_array[$empid][$client_id][$task_id])>0)
									{
									if($entered_task==$completed_task && $entered_task>0) 
									{
									$bgcolors="style='color:#009900;'";
									$task_task="<strong>C</strong>";		
									}		 
									else if($entered_task>0)
									{
									$bgcolors="style='color:#ff0000; text-decoration:underline;'";  		
									}
									}
if($search_results_array[$empid][$client_id][$task_id])
 $activity_details_list.='<td class="'.((WORKING_HOURS==1)?'text-right':'text-center').' hcursor" onclick="call_subtask_details(\''.$empid.'\',\''.$client_id.'\',\''.$tid.'\')" '.$bgcolors.'>'.((WORKING_HOURS==1)?substr($search_results_array[$empid][$client_id][$task_id],0,-3):$task_task).'</td> ';
else
 $activity_details_list.='<td class="text-center"  '.$bgcolors.'>&nbsp;x&nbsp;</td> ';

								  $total_results_array['emp'][$empid]+=str_to_time($search_results_array[$empid][$client_id][$task_id])+0;
								  $total_results_array['totaltask']+=str_to_time($search_results_array[$empid][$client_id][$task_id])+0;
								  $total_results_array['task'][$clients_id][$task_id]+=str_to_time($search_results_array[$empid][$client_id][$task_id])+0;
								  $e++;
								 }
								 }
								if($e>1 && WORKING_HOURS==1)
								 $activity_details_list.='<td class="text-right"><strong>'.time_to_str($total_results_array['task'][$clients_id][$task_id]).'</strong></td> ';
								  
							 	$activity_details_list.='</tr>';
								$counter++;
							  }
							  

	 					  } 
						  if($mactivity_details_list)
						 $activity_details_list.=' <tr class="odd gradeX"> 
								<td>'.($counter+1).'</td>'.$mactivity_details_list;
								
						 
						
						 $activity_details_title=
						 '<h4>Task Report '.$date_search_label.'</h4>
						 <p style="font-size:11px;" class="visible-print">Generate On '.date('d-m-y h:i a').' by '.$a_username.'</p> 
						 <table class="table table-bordered"  >
                            <thead>
                              <tr> 
                                <th width="5%" style="height:70px;">#</th> 
                                <th width="40%" nowrap >Task</th> ';  
                         
							
						if(WORKING_HOURS==1) {
						 $activity_details_list.='<tr class="odd gradeX"> 
								<td>&nbsp;</td> 
								<td><strong>Total No. of Hours</strong></td> ';
								}
								$e=0;
								foreach($emp_list as $empid)
								{
								 if($empid)
								 {
								 if(WORKING_HOURS==1)
								  $activity_details_list.='<td  class="text-right"><strong>'.time_to_str($total_results_array['emp'][$empid]).'</strong></td> ';
							     $activity_details_title.='<th nowrap  ><div class="vertical_name">'.$employee_name_list[$empid].'</div></th> '; 
								  $e++;
								 }
								 }
								if($e>1)
								{
								if(WORKING_HOURS==1)
								 $activity_details_list.='<td class="text-right"><strong>'.time_to_str( $total_results_array['totaltask']).'</strong></td> '; 
								  $activity_details_title.='<th  nowrap><div class="vertical_name"># Hours</div></th> '; 
								}
								if(WORKING_HOURS==1)
							     $activity_details_list.='</tr>';
							 
							  $activity_details_title.='  </tr>  </thead>  <tbody>'.$activity_details_list.'</tbody></table> ';
							 
						}  
						echo $activity_details_title;
				  
				      
					
					
				  ?>
                
					
					
                                          </div>
                                      </div>
									   
									  	 	
								<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                  <div class="modal-dialog">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                              <h4 class="modal-title">Task Details</h4>
                                          </div>
                                          <div class="modal-body" id="subtask_details_id"> 
                                          </div>
                                          <div class="modal-footer">
                                              
                                          </div>
                                      </div>
                                  </div>
                              </div>			
								    
								
                                  </form>
                              </div>
						  <?PHP  echo $report ?>
						   </div>
                      </section></div>
           
			   
			     
				 </aside>   
							  
              </div>
			  
			  
            
          </section>
      </section>
      <!--main content end-->
  </section>

   <?PHP  echo $basic_js_details_array['basic'].$basic_js_details_array['drop_down'];  ?>
 <script>
 function call_subtask_details(empid, client_id, task_id)
 {
     $.ajax({
		type:"GET",
		url:"st_activity_report_more.php?empid="+empid+"&client_id="+client_id+"&task_id="+task_id+"&from_date=&to_date=&flag=1",
		cache:false,
		success:function(rsponse)
			{			
			 $("#subtask_details_id").html(rsponse);
			 $('#myModal2').modal('show');	 
			}
		});
 }
 $(document).ready(function() {  
$('#member_id').multipleSelect({ filter: true });  
$('#client_name').multipleSelect({ filter: true });
 });
 
 function call_print()
{
var content=document.getElementById('print_content').innerHTML;
var pwin=window.open('','print_content',"scrollbars=yes");
pwin.document.open();
pwin.document.write('<html><link href="css/style_print.css" rel="stylesheet"><style>.vertical_name{-webkit-transform: rotate(270deg); -moz-transform: rotate(270deg); -o-transform: rotate(270deg); -ms-transform: rotate(270deg); transform: rotate(270deg); margin: 0px -120px 0px 0px;height: 120px;padding: 0px;text-align: left;width: 120px; position: relative;  }.task_sfont{ font-size:10px; }.main_task_name{font-size:12px; font-weight:bold; color:#666666; } .task_time_status{ font-size:12px; color: #333;} .task-status{font-size:11px; color:#666666; }  </style><body onload="window.print()" style="margin:50px;">'+content+'</body></html>');
pwin.document.close(); 
setTimeout(function(){},1000);
}

function callEmployee(){
var staff_id=document.getElementById('member_id');
var empassign_list='';
var selected_empassign_list='';
for(var e=0;e<staff_id.options.length;e++)
{
if(staff_id.options[e].selected)
{
empassign_list+='<option value="'+staff_id.options[e].value+'">'+staff_id.options[e].text+'</option>';
selected_empassign_list+=', '+staff_id.options[e].text;
}
}
document.getElementById('selected_employee_list_id').innerHTML=selected_empassign_list.substr(2);
}

 </script>
 <?PHP 

function str_to_time($diff)
{
$tarr=explode(':',$diff);
$time=($tarr[0]*60*60)+($tarr[1]*60)+$tarr[2];
return $time;
}
function time_to_str($diff)
{ 
$days1=0;
$hours=0;
$days1=0;
$hours1=0;
$mins=0;
$seconds=0;

if($diff>0)
{
$years   = floor($diff / (365*60*60*24)); 
$months  = floor(($diff - $years * 365*60*60*24) / (30*60*60*24)); 
$days    = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
$days1    = floor(($diff/(60*60*24)));
$hours   = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24)/ (60*60));
$hours1    = floor($diff/(60*60));
$mins  = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60); 
$seconds = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60 - $mins*60));
}
return str_pad($hours1,2,'0',STR_PAD_LEFT).":".str_pad($mins,2,'0',STR_PAD_LEFT);//.":".str_pad($seconds,2,'0',STR_PAD_LEFT);
}

 
 
 
 ?>
  </body>
</html>