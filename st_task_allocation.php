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

$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
$a_user_ip ="";
$a_user_os="";
$url_ref="project_allocation.php";
if($_SERVER['REQUEST_METHOD']=='POST')
{
$form_reset=$_POST['form_reset'];
if($_SESSION['check_form_submit']!=$form_reset)
{
$_SESSION['check_form_submit']=$form_reset;
if($_POST['Submit']=='Save')
{
$task_id=$_POST['task_id'];
$task_sid=$_POST['task_sid'];
$task_id_ref=$_POST['task_id_ref'];
$task_name=$_POST['task_name'];
$client_name=$_POST['client_name'];
$start_date=$_POST['start_date'];
$target_date=$_POST['target_date'];
$priority=$_POST['priority'];

$staff_id=$_POST['staff_id'];

$sub_task=$_POST['sub_task'];
$sub_taskid=$_POST['sub_taskid'];
$from_date=$_POST['from_date'];
$to_date=$_POST['to_date'];


$client_name=$_POST['client_name'];
$task_id_ref=$_POST['task_id_ref'];
$task_name=$_POST['task_name'];
$task_id=$_POST['task_id'];
$start_date=$_POST['start_date'];
$target_date=$_POST['target_date'];
$priority=$_POST['priority'];
$staff_id=$_POST['staff_id'];

$sub_task_id=$_POST['sub_task_id'];
$sub_task=$_POST['sub_task'];
$from_date=$_POST['from_date'];
$to_date=$_POST['to_date'];
$stask_type=$_POST['stask_type'];
$stask_report=$_POST['stask_report'];

$sub_taskid=$_POST['sub_taskid'];
$subtask_description=$_POST['subtask_description'];


if($start_date)
$start_date=date('Y-m-d H:i:s',strtotime($start_date));
if($target_date)
$target_date=date('Y-m-d H:i:s',strtotime($target_date));
$task_name=addslashes($task_name);
$task_name=strtoupper($task_name);
$task_id=addslashes($task_id);
$client_name=addslashes($client_name);
$priority=addslashes($priority);
$employee_list=implode(',',$staff_id);

if($task_id_ref=='Add_New_Task')
{
$opt='Add';
$task_id_replace=''; 
$task_id_find=$task_id;
$sql_query="SELECT task_id  FROM t_task_allocation WHERE del=1 ORDER BY substr(task_id,3)+0 DESC LIMIT 0,1"; 
$results=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
$rows=mysqli_fetch_array($results);
$task_id=$rows[0];
$task_id=substr($task_id,2);
$task_id++; 
if($task_id==0)$task_id=1;

$task_id=JOB_ID.str_pad($task_id,2,'0',STR_PAD_LEFT);
$task_id_replace=$task_id; 

$sql="INSERT INTO t_task_allocation(staff_id,  task_id, task_name, client_id, start_date, target_date, priority,  created_dt, created_ip, created_by) VALUES ( '$employee_list',  '$task_id', '$task_name', '$client_name', '$start_date', '$target_date', '$priority', '$a_user_dt', '$a_user_ip', '$a_username')"; 
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql); 

if($result)
{
$sql='SELECT id FROM t_task_allocation WHERE del=1 AND task_id="'.$task_id.'"  AND client_id="'.$client_name.'"  AND created_dt="'.$a_user_dt.'" AND created_ip="'.$a_user_ip.'" AND created_by="'.$a_username.'"  ORDER BY id DESC';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
$row=mysqli_fetch_array($result);
$task_id_ref=$row[0];

for($i=0;$i<sizeof($sub_task);$i++)
{
if($from_date[$i]!='')
$from_date[$i]=date('Y-m-d H:i:s',strtotime($from_date[$i]));
if($to_date[$i]!='')
$to_date[$i]=date('Y-m-d H:i:s',strtotime($to_date[$i]));
$sub_task[$i]=addslashes($sub_task[$i]);
$assign_emp='emp_assign_'.$i;
$assign_emp_temp=array();
$assign_emp_temp=$_POST[$assign_emp];
$assign_emp=implode(',',$assign_emp_temp); 
$subtask_description[$i]=addslashes($subtask_description[$i]);
$stask_type[$i]=addslashes($stask_type[$i]);
$stask_report[$i]=addslashes($stask_report[$i]);
    

if($sub_task[$i])
{
if($task_id_replace)
$sub_task_id[$i]=str_replace($task_id_find,$task_id_replace,$sub_task_id[$i]);

$sql_query="INSERT INTO t_task_sub_allocation(task_id, sub_task_id, sub_task_name, task_type, report_type, sub_task_details, start_date, target_date, staff_id,  created_dt, created_ip, created_by) VALUES ('$task_id_ref',  '$sub_task_id[$i]', '$sub_task[$i]', '$stask_type[$i]', '$stask_report[$i]', '$subtask_description[$i]',  '$from_date[$i]', '$to_date[$i]', '$assign_emp', '$a_user_dt', '$a_user_ip', '$a_username') "; 
$result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
}
}
}
}
else if($task_id_ref && is_numeric($task_id_ref))
{
$opt='Update';

$sql='UPDATE t_task_allocation SET
task_name= "'.$task_name.'", 
start_date= "'.$start_date.'",  
target_date= "'.$target_date.'", 
priority= "'.$priority.'",
staff_id= "'.$employee_list.'",
updated_by= "'.$a_username.'",
updated_ip= "'.$a_user_ip.'", 
updated_dt = "'.$a_user_dt.'" 
where id ="'.$task_id_ref.'"'; 
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql); 

mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE t_task_sub_allocation SET del= "0",  updated_by= "'.$a_username.'", updated_ip= "'.$a_user_ip.'", updated_dt = "'.$a_user_dt.'" where task_id ="'.$task_id_ref.'"');

for($i=0;$i<sizeof($sub_task);$i++)
{
if($from_date[$i]!='')
$from_date[$i]=date('Y-m-d H:i:s',strtotime($from_date[$i]));
if($to_date[$i]!='')
$to_date[$i]=date('Y-m-d H:i:s',strtotime($to_date[$i]));
$assign_emp='emp_assign_'.$i;
$assign_emp_temp=array();
$assign_emp_temp=$_POST[$assign_emp];
$assign_emp=implode(',',$assign_emp_temp); 
$subtask_description[$i]=addslashes($subtask_description[$i]);
$stask_type[$i]=addslashes($stask_type[$i]);
$stask_report[$i]=addslashes($stask_report[$i]);

if($sub_taskid[$i]=="")
{
$sql_query="INSERT INTO t_task_sub_allocation(task_id, sub_task_id, sub_task_name, task_type, report_type, sub_task_details, start_date, target_date, staff_id,  created_dt, created_ip, created_by) VALUES ('$task_id_ref',  '$sub_task_id[$i]', '$sub_task[$i]', '$stask_type[$i]', '$stask_report[$i]', '$subtask_description[$i]', '$from_date[$i]', '$to_date[$i]',  '$assign_emp', '$a_user_dt', '$a_user_ip', '$a_username') "; 
$result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
}else{
$st_update=0;
if(mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id FROM t_task_sub_allocation WHERE sub_task_name="'.$sub_task[$i].'"  AND sub_task_details="'.$subtask_description[$i].'"  AND start_date="'.$from_date[$i].'" AND target_date="'.$to_date[$i].'" AND staff_id="'.$assign_emp.'" AND id="'.$sub_taskid[$i].'"'))==0)
$st_update=1;

$sql_query='UPDATE t_task_sub_allocation SET
sub_task_name= "'.$sub_task[$i].'", 
task_type= "'.$stask_type[$i].'", 
report_type= "'.$stask_report[$i].'", 
sub_task_details= "'.$subtask_description[$i].'", 
start_date= "'.$from_date[$i].'",  
target_date= "'.$to_date[$i].'", 
staff_id= "'.$assign_emp.'", 
del=1,
updated_by= "'.$a_username.'",
updated_ip= "'.$a_user_ip.'", 
updated_dt = "'.$a_user_dt.'" 
where id ="'.$sub_taskid[$i].'"'; 
$result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($st_update==1 && $result_sub)
{
$log_object=array($url_ref,'ST Update','Successful',$sub_taskid[$i],$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
}
}//for 
} 
if($result)
{
$report='<br><div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,$opt,'Successful',$task_id_ref,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,$opt,'Unsuccessful',$task_id_ref,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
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

$memresult=memberString($email_postion_search_str, $a_username, date('Y-m-d'));
 
$member_name_filter_str=$memresult[0];

$task_type_str=''; 
$task_rtype_str='';
$sql_tt=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, title, t_type  FROM  t_task_type WHERE del=1 ORDER BY t_order ASC'); 
while(($row_tt=mysqli_fetch_array($sql_tt))!=false)
{			
$tt_id=$row_tt['id']; 
$tt_title=$row_tt['title']; 
$tt_type=$row_tt['t_type'];
if($tt_type=='worktype')
$task_type_str.='<option value="'.$tt_id.'">'.$tt_title.'</option>';
else if($tt_type=='report')
$task_rtype_str.='<option value="'.$tt_id.'">'.$tt_title.'</option>';   
}
 
?>
<!DOCTYPE html>
<html lang="en">
 <head>
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down']; ?>
 <style> 
  #employee_list_id #ddcl-staff_id {width:100%;} 
  #employee_list_id #ddcl-staff_id span{width:100%!important; padding-right:20px} 
  #selected_employee_list_id{padding: 5px 0px 0px 15px;}
  .table tbody > tr > td{vertical-align: middle;}
  .modal-dialog { width:auto;}
 .uctext{ text-transform:uppercase; }
     .ms-parent, .ms-drop{ min-width: 160px;}
  </style>
  </head> 
  <body> 
  <section id="container" class=""> 
      <?PHP  require('header.php'); ?>    
         <?PHP  require('sidebar.php'); ?>     
      <section id="main-content">
          <section class=" wrapper">
		     <?PHP  echo $breadcrumb_details ;	?>			 
              <div class="row">
			  <?PHP 			  
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.'<aside class="profile-info col-lg-9 no-padding">';
			  else
			  echo '<aside class="profile-info container col-lg-12 no-padding">';
			   ?> 
   <aside class="profile-info container col-lg-10 no-padding">
                 
				  <section class="panel"> 
                          <div class="panel-body"> 	 
						  <div class="form"> 
                                  <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" action="#f_status"> 
								    <div class="form-group ">
                                          <label for="client_name" class="control-label col-sm-2">Task Category</label>
                                          <div class="col-sm-3">
										  <select name="client_name" id="client_name" class="form-control" required onChange="CallClientTask()">
											<option value="" style="background-color:#FFFFFF;">--Select Task Category--</option>
											   <?PHP 	
											        $ref_client_name=$_POST['client_name']; 
													$sql_section='SELECT * FROM  t_client_master WHERE del=1  ORDER BY client_name ASC';
													$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
													$row_count= mysqli_num_rows($result_section);
													$counter=0;
													while(($row_section=mysqli_fetch_array($result_section))!=false)
													{			
													$c_id=$row_section['id'];
													$client_id=$row_section['client_id'];
													$client_name=$row_section['client_name']; 
													$open_task_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id FROM t_task_allocation WHERE del=1 AND client_id="'.$c_id.'" AND status="Open" '.$member_name_filter_str));
													if($open_task_count>0)
													{
													$open_task_count=" ($open_task_count)";
													$bgcolor="style='background-color:#BDFDC2;'";
													}
													else
													{
													$open_task_count="";
													$bgcolor="style='background-color:#FFFFFF;'";
													}
													 
			


													if($ref_client_name==$c_id)
													echo " <option $bgcolor value='$c_id' title='$client_id' selected>$client_name$open_task_count</option>";
													else
													echo " <option $bgcolor value='$c_id' title='$client_id'>$client_name$open_task_count</option>";
													
													} 
										       ?>  
										   </select> 
</div>
										 
                                    </div> 
								    <div id="client_details" style="display:none;">
								    <div class="form-group ">
                                          <label for="select_task" class="control-label col-sm-2">Task Title</label>
                                          <div class="col-sm-3"><span id="span_task">
	<select name="task_id_ref" id="task_id_ref" onChange="CallTaskDetails()" class="form-control"> 
	   <option value="Add_New_Task">Add New Task</option>
	  <?
	  $c_a_year='';
	  $sql_academic='SELECT DISTINCT(task_name) FROM t_task_allocation WHERE del=1  AND status="Open" ORDER BY start_date ASC';
	  $result_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_academic);
	  while(($row_academic=mysqli_fetch_array($result_academic))!=false)
	  {
	 
	           $task_sid=$row_section['id'];
			$task_title=$row_section['task_title'];
			$task.='<option value="$task_sid" title="$su_service_name">'.$task_title.'</option>';
	  }
	  ?>
	 
      </select></span>    
</div>
</div>
								<div class="task_details" style="display:none;">	 
								 	<div class="form-group">
		<label for="select_task" class="control-label col-sm-2">Add / Edit Title</label>
<div class="col-sm-3">
	<input class="form-control uctext" name="task_name" id="task_name" type="text" required  maxlength="255"> 
</div>						 
                                    </div> 
									
                                    <div class="form-group ">
                                          <label for="project_id" class="control-label col-sm-2">Task Id</label>
                                          <div class="col-sm-3">
	 <input class="form-control" name="task_id" id="task_id" type="text" size="10" maxlength="20" readonly="true"  > 
</div> 	   </div>
								    <div class="form-group " id="display_date2"  >
                                          <label for="start_date" class="control-label col-sm-2">Start Date <span class="text-danger" >*</span></label>
                                        
										  <div class="col-sm-2">
	 <input name="start_date" id="start_date" type="text" class="form-control dtcalendar" value="<?PHP echo $from_date ?>" required autocomplete="off"> 
</div></div>
									 
								 	<div class="form-group">
										  <label for="target_date" class="control-label col-sm-2">Target Date <span class="text-danger" > *</span></label>
<div class="col-sm-2">
	 <input name="target_date" id="target_date" type="text" class="form-control dtcalendar" required autocomplete="off" >  </div> 
  
                                      </div>
									 
								 	<div class="form-group">
                                      <label class="control-label col-sm-2" for="inputSuccess">Priority</label>
                                      <div class="col-sm-12 radios">
									  <label class="label_radio" for="priority1" style="float:left; padding-left: 15px;">
									  <input type="radio" name="priority" id="priority1"   value="High" > High </label>
									  <label class="label_radio" for="priority2" style="float:left; padding-left: 15px;">
									  <input type="radio" name="priority" id="priority2"   value="Medium" > Medium </label>
									    <label class="label_radio" for="priority3" style="float:left; padding-left: 15px;">
									  <input type="radio" name="priority" id="priority3"   value="Low" > Low </label> 
									 </div>
								</div> 
								
							        <div class="form-group ">
                                          <label for="client_name" class="control-label col-sm-2">Choose Employees</label>
                                          <div class="col-sm-3" id="employee_list_id">
										  <select name="staff_id[]" id="staff_id" class="form-control" required >
										   </select>
	 
</div> 	 <div class="col-sm-7" id="selected_employee_list_id"></div>
                                    </div>
									<div class="form-group ">
							  <div class="col-sm-12" id="div_sub_task">
									   <table class="table table-hover" id="sample_1">
                            <thead>
                              <tr> 
							 <th style="background-color:#CCC;">#</th>
                                <th style="background-color:#CCC;">Sub Task  & Description</th>
								<th style="background-color:#CCC;">&nbsp;</th>
                                <th style="background-color:#DDD;">Start Date</th>
								<th style="background-color:#EEE;">Target Date</th> 
								<th style="background-color:#DDD;">Type</th> 
								<th style="background-color:#DDD;">Report</th> 
								<th style="background-color:#DDD;">Assign To</th> 
                               	<th style="background-color:#DDD;">&nbsp;</th> 
                              </tr>
                            </thead>
                            <tbody>
                              <tr class="odd gradeX">
                              <td></td>
                                <td> <input class="form-control" name="sub_task[]" id="sub_task_0" type="text" size="50" maxlength="100" required   ></td>
								<td ><a data-toggle="modal" href="#myModal2"  style="color:#0000CC; text-decoration:underline;" onClick="call_subtaskdetails(0)">Details</a></td>
                                <td><input name="from_date[]" id="from_date_0" type="text" class="form-control" onChange="changedaterange('0','from')" required  autocomplete="off"></td>
								<td><input name="to_date[]" id="to_date_0" type="text" class="form-control" onChange="changedaterange('0','to')" required autocomplete="off" ></td>
                                   <td><select class="form-control " id="stask_type_0" name="stask_type[]" style="width:80px;"><?PHP echo $task_type_str ?></select></td>
                                    <td><select class="form-control " id="stask_report_0" name="stask_report[]" style="width:80px;"><?PHP echo $task_rtype_str ?></select></td>
								<td id="assign_0"><select name="emp_assign_0[]" id="emp_assign_0"  multiple="multiple"  class="form-control"></select></td>
                                <td><input name="button" id="button_1" type="button" class="btn btn-info" onClick="call_add_rows()" value="+" /></td>
                              </tr>
                            
							  </tbody>
							  </table>
							  </div>
							  </div>	 	  	
								    <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-1 col-sm-3">
 <button class="btn btn-danger btn-lg btn-block" name="Submit" id="submit_button" type="submit" value="Save" > Create / Update Task </button>
											  <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111);?>" />
											  <input type="hidden" id="fresult"  />
                                          </div> 
                                      </div>
									  
									  
								<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                  <div class="modal-dialog">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                              <h4 class="modal-title">Sub Task Description</h4>
                                          </div>
                                          <div class="modal-body">
										  <p id="subtask_title_id"></p>
										 <textarea id="elm2" name="elm2" class="form-control" style="height:200px;" ></textarea> 
										 <input type="hidden" id="subtask_description_id" name="subtask_description_id" /> 
                                          </div>
                                          <div class="modal-footer">  
                                              <button class="btn btn-danger btn-lg btn-block" type="button" value="Update" name="Update" onClick="call_subtask_update()" >Update</button>
                                          </div>
                                      </div>
                                  </div>
                              </div>
							  
									</div>
									</div>  
									   <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">  
										  <span id="hvalidate">&nbsp;</span>
										  </div>
                                      </div>
								
                                  </form>
                              </div>
						  <?PHP  echo $report ?>
						  <input type="hidden" id="hdtaskid" value="<?PHP echo $task_id_ref ?>" />
						   </div>
                      </section> 
           
			     </aside>  
<aside class="profile-info container col-lg-2">
				
				<section class="panel">
                          <header class="panel-heading">
                              Last Task
                          </header>
                          <div class="list-group">
						   <div class="col-sm-12">  
						 <?
							 $sql='SELECT  A.task_id, A.task_name, B.client_name  FROM t_task_allocation AS A INNER JOIN t_client_master AS B ON A.client_id=B.id WHERE A.del=1  AND A.status="Open"  '.str_replace('created_by=', 'A.created_by=',$member_name_filter_str).' ORDER BY  substr(A.task_id,3)+0 DESC LIMIT 0,1'; 
							$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql); 
							$row=mysqli_fetch_array($result);
							$task_id=$row[0];
							$task_name=$row[1];									
							$client_name=$row[2];
							echo '<h4>'.$task_id.' - '.stripslashes($task_name).'<br><span style="font-size:11px;">'.stripslashes($client_name).'</span></h4>';
									  
						 ?>
						 <h3>&nbsp;</h3>
						 </div>
						  </div>
                      </section>
					  
				<section class="panel" id="availability_status">
				
					  
				</section>
				
				<section class="panel" id="task_updated_status">
				
					  
				</section>
				  
			     </aside>
			     
				 </aside>   
							  
              </div>
			  
			  
            
          </section>
      </section>
      <!--main content end-->
  </section>

<textarea id="sttype_str_ref" style="display:none;"><?PHP echo htmlentities($task_type_str, ENT_QUOTES); ?></textarea>
<textarea id="streport_str_ref" style="display:none;"><?PHP echo htmlentities($task_rtype_str, ENT_QUOTES); ?></textarea>
   <?PHP  echo $basic_js_details_array['basic'].$basic_js_details_array['date_time_picker_1'].$basic_js_details_array['drop_down'].$basic_js_details_array['text_editor'];  ?>
<script type="text/javascript">
$(document).ready(function() {
$(document).unbind('keypress', 'ctrl+s',function (evt){return false;});
$(document).bind('keydown', function(event) {
    if (event.ctrlKey || event.metaKey) {
        switch (String.fromCharCode(event.which).toLowerCase()) { 
		case 's':
            $('#submit_button').click();
			return false;
            break;
        }
    }
});
});
     
        
///////////////////task title call/////////////////////////
function CallClientTask(){
var client_name=document.getElementById('client_name').value;
$("#client_details").css("display","none");
$(".task_details").css("display","none"); 
$("#client_name").attr('style', $("#client_name").find('option:selected').attr('style'));
if(client_name!='')
{ 		
$.ajax({
		type:"GET",
		url:"st_task_allocation_more.php?client_id="+client_name+"&flag=1",
		cache:false,
		async: false,
		success:function(rsponse)
		{ 
		    var array_return = rsponse.split( "^^^^^" ); 
			document.getElementById('span_task').innerHTML=array_return[1]; 
			$("#client_details").css("display","block");	 
		    if(document.getElementById('hdtaskid').value)
			{	
			document.getElementById('task_id_ref').value=document.getElementById('hdtaskid').value;
			document.getElementById('hdtaskid').value=''; 
			}
			CallTaskDetails();
		}
	});	
}
}
///////////////////clear details /////////////////////////
function clear_input()
{ 
document.getElementById('task_name').value='';
document.getElementById('task_id').value='';
document.getElementById('start_date').value='';
document.getElementById('target_date').value='';
document.getElementById('priority1').checked=true;
document.getElementById('selected_employee_list_id').innerHTML='';
document.getElementById('employee_list_id').innerHTML='<select name="staff_id[]" id="staff_id" class="form-control" required ></select>';
document.getElementById('div_sub_task').innerHTML='<table class="table table-hover" id="sample_1"> <thead> <tr>  <th>Sub Task Name</th> <th>Start Date</th> <th>Target Date</th> <th>Assign</th>  <th>&nbsp;</th>   </tr> </thead>  <tbody> <tr class="odd gradeX">  <td> <input class="form-control" name="sub_task[]" id="sub_task_0" type="text" size="50" maxlength="100"  ></td>  <td><input name="from_date[]" id="from_date_0" type="text" class="form-control" autocomplete="off"></td> <td><input name="to_date[]" id="to_date_0" type="text" class="form-control" autocomplete="off" ></td> <td id="assign_0"><select name="emp_assign_0[]" id="emp_assign_0" multiple="multiple" class="form-control" required ></select></td><td><input name="button" id="button_1" type="button" class="btn btn-info" onClick="call_add_rows()" value="+" /></td>  </tr> </tbody> </table>';
}

///////////////////task details call/////////////////////////
function CallTaskDetails()
{
var client_name=document.getElementById('client_name').value;
var task_id_ref=document.getElementById('task_id_ref').value; 
clear_input();
$(".task_details").css("display","none"); 
$("#task_id_ref").attr('style', $("#task_id_ref").find('option:selected').attr('style'));
if(task_id_ref){
$.ajax({
		type:"GET",
		url:"st_task_allocation_more.php?client_id="+client_name+"&task_id="+task_id_ref+"&flag=2",
		cache:false,
		async: false,
		success:function(rsponse)
		{
		   $(".task_details").css("display","block"); 
			var array_return = rsponse.split( "^^^^^" ); 
			document.getElementById('task_name').value=array_return[0];
			document.getElementById('task_id').value=array_return[1]; 
			document.getElementById('start_date').value=array_return[2];
			document.getElementById('target_date').value=array_return[3];
			if(array_return[4]=="High")
			document.getElementById('priority1').checked =true;
			else if(array_return[4]=="Medium")
			document.getElementById('priority2').checked =true;
			else if(array_return[4]=="Low")
			document.getElementById('priority3').checked =true;
	        document.getElementById('employee_list_id').innerHTML=array_return[5];
			document.getElementById('div_sub_task').innerHTML=array_return[6];
			document.getElementById('task_updated_status').innerHTML=array_return[7];
			
			$('#staff_id').multipleSelect({ filter: true });
            setDatepicker('#start_date','#target_date');
             
 
			setdaterange(1);	
			call_assign_employee('');
		}
	});
	}	
}
///////////////////task date update///////////////////////// 
$(document).ready(function() { 
    setDatepicker('#start_date','#target_date');
});
    
function setDatepicker(frange,trange)
{

$( frange ).datetimepicker( "remove" );
$( trange ).datetimepicker( "remove" );

var frval=$(frange).val();
var trval=$(trange).val();    
if(trval)
{
$(frange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 0, startView: 2, endDate: "'"+trval+"'", forceParse: 0 });
}
else{
$(frange ).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 0, startView: 2, forceParse: 0  });
}
if(frval)
{
$(trange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 0, startView: 2, startDate: "'"+frval+"'", forceParse: 0  });
}
else {
$( trange ).datetimepicker({ format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 0, startView: 2, forceParse: 0   });
}


$(frange+", "+trange).change(function(){
var frval=$(frange).val();
var trval=$(trange).val(); 
if(trval)
{
$( frange ).datetimepicker( "remove" );
$(frange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 0, startView: 2, forceParse: 0, endDate: "'"+trval+"'" });
setdaterange(0);
}
if(frval)
{
$( trange ).datetimepicker( "remove" );
$(trange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 0, startView: 2, forceParse: 0, startDate: "'"+frval+"'"  });
setdaterange(0);
}
});
}
    
function setDateTimepicker(frange,trange,rf,rt)
{

$( frange ).datetimepicker( "remove" );
$( trange ).datetimepicker( "remove" );

var frval=$(frange).val();
var trval=$(trange).val();
var fdt=$(rf).val();   
var tdt=$(rt).val();    
if(trval)
{
$(frange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 0, startView: 2, startDate: "'"+fdt+"'", endDate: "'"+trval+"'", forceParse: 0 });
}
else{
$(frange ).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 0, startView: 2, forceParse: 0, startDate: "'"+fdt+"'", endDate: "'"+tdt+"'"  });
}
if(frval)
{
$(trange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 0, startView: 2, startDate: "'"+frval+"'", endDate: "'"+tdt+"'", forceParse: 0  });
}
else {
$( trange ).datetimepicker({ format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 0, startView: 2, forceParse: 0, startDate: "'"+fdt+"'", endDate: "'"+tdt+"'"   });
}


$(frange+", "+trange).change(function(){
var frval=$(frange).val();
var trval=$(trange).val();
var fdt=$('#start_date').val();   
var tdt=$('#target_date').val();  
        
if(trval)
{
$( frange ).datetimepicker( "remove" );
$(frange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 0, startView: 2, forceParse: 0, startDate: "'"+fdt+"'", endDate: "'"+trval+"'" });
}
if(frval)
{
$( trange ).datetimepicker( "remove" );
$(trange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 0, startView: 2, forceParse: 0, startDate: "'"+frval+"'", endDate: "'"+tdt+"'"   });
}
});
}


///////////////////Subtask details update/////////////////////////
function call_assign_employee(rowid)
{
//var empcolor=new Array("#62071f", "#1fb496", "#9f79ee", "#62183f", "#5d478b", "#12034e", "#0c83a9", "#074c62", "#07624a", "#62071f", "#ac0d36", "#de1146", "#38034e", "#4a0d65", "#12034e", "#46c27d", "#e0bc63", "#ee6aaf", "#62183f", "#ff82ab", "#821471", "#9b30ff", "#5d478b", "#DDA0DD", "#A9A9A9", "#FF69B4", "#E9967A");
var empcolor=new Array("#62071f","#fe0002", "#008102", "#0000fe", "#ff7e02","#840185",  "#12034e", "#0c83a9", "#074c62", "#07624a", "#62071f", "#ac0d36", "#de1146", "#38034e", "#4a0d65", "#12034e", "#46c27d", "#e0bc63", "#ee6aaf", "#62183f", "#ff82ab", "#821471", "#9b30ff", "#5d478b", "#DDA0DD", "#A9A9A9", "#FF69B4", "#E9967A");
var staff_id=document.getElementById('staff_id');
var empassign_list='',colors=0;
var selected_empassign_list='';
var hd_employee=document.getElementById('hd_employee_list').value;
var hd_employee_list=new Array();
if(hd_employee)hd_employee_list=hd_employee.split(",");
for(var e=0;e<staff_id.options.length;e++)
{
if((staff_id.options[e].selected || hd_employee_list.indexOf(staff_id.options[e].value)>=0)  && staff_id.options[e].value)
{
staff_id.options[e].selected=true;
empassign_list+='<option value="'+staff_id.options[e].value+'">'+staff_id.options[e].text+'</option>';
colors=(e%empcolor.length)+0; 
selected_empassign_list+=', <span style="color:'+empcolor[colors]+';">'+staff_id.options[e].text+'</span>';
}
}

 
if(rowid!='')
{
$('#staff_id').multipleSelect({ filter: true });
var s=rowid;
document.getElementById('assign_'+s).innerHTML='<select name="emp_assign_'+s+'[]" id="emp_assign_'+s+'"   multiple="multiple" class="form-control" >'+empassign_list+'</select>';
$("#emp_assign_"+s ).multipleSelect({ filter: true }); 
}
else
{
var sub_task=document.getElementsByName('sub_task[]');  
document.getElementById('selected_employee_list_id').innerHTML=selected_empassign_list.substr(2);
for(var s=0;s<sub_task.length;s++)
{
var semp_assign=document.getElementById('emp_assign_'+s);
var semp_assign_list=new Array();
for(var e=0;e<semp_assign.options.length;e++)
{
if(semp_assign.options[e].selected) 
semp_assign_list.push(semp_assign.options[e].value);
} 
document.getElementById('assign_'+s).innerHTML='<select name="emp_assign_'+s+'[]" id="emp_assign_'+s+'"   multiple="multiple" class="form-control" onchange="call_assign_check('+s+')">'+empassign_list+'</select>';
$('#emp_assign_'+s).val(semp_assign_list); 
$('#emp_assign_'+s).multipleSelect({ filter: true });
 	
}
call_availability();
}
}
///////////////////Subtask assign validation/////////////////////////
function call_assign_check(i)
{
var hd_emp_assign=document.getElementById('hd_emp_assign_'+i).value; 
if(hd_emp_assign.length>0)
{
var hd_emp_assign_list=new Array();
if(hd_emp_assign)
hd_emp_assign_list=hd_emp_assign.split(",");
var emp_assign=document.getElementById('emp_assign_'+i);
for(var e=0;e<emp_assign.options.length;e++)
{
if(emp_assign.options[e].selected) 
hd_emp_assign_list.push(emp_assign.options[e].value);
} 
$('#emp_assign_'+i).val(hd_emp_assign_list);  
$('#emp_assign_'+i).multipleSelect({ filter: true });
 
}

}
///////////////////Subtask details update/////////////////////////
function setdaterange(id)
{ 
var from_date=document.getElementsByName('from_date[]');
var to_date=document.getElementsByName('to_date[]'); 
for(var s=0;s<from_date.length;s++)
{  
setDateTimepicker('#from_date_'+s,'#to_date_'+s,'#start_date','#target_date'); 
}
if(id==1)
call_availability();
}
///////////////////Subtask date update/////////////////////////
function changedaterange(i,label)
{/*
if(label=='from')
{
var fdt=document.getElementById('from_date_'+i).value;
var tdt=document.getElementById('target_date').value;
$('#to_date_'+i).datepicker('remove');
$('#to_date_'+i).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0, startDate: fdt, endDate: tdt});
}
else if(label=='to')
{
var fdt=document.getElementById('start_date').value;
var tdt=document.getElementById('to_date_'+i).value;
$('#from_date_'+i).datepicker('remove');
$('#from_date_'+i).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0, startDate: fdt, endDate: tdt});
}*/
}

///////////////////Subtask details call/////////////////////////
function call_subtaskdetails(i)
{
var tid=document.getElementsByName('sub_task_id[]');
var tname=document.getElementById('sub_task_'+i).value;
var tdetails=document.getElementById('subtask_description_'+i).value;
var titledetails=tid[i].value+' - '+tname;  
document.getElementById('subtask_description_id').value=i;
document.getElementById('subtask_title_id').innerHTML=titledetails;
tinyMCE.get('elm2').setContent(tdetails);
}


///////////////////Subtask details update/////////////////////////
function call_subtask_update()
{
var ti=document.getElementById('subtask_description_id').value;
var term = tinyMCE.get('elm2').getContent();  
document.getElementById('subtask_description_'+ti).value=term;  
$('#myModal2').modal('hide');
tinyMCE.get('elm2').setContent('');
document.getElementById('subtask_description_id').value='';

}
/////////////////////Call Availability/////////////////////////////
function call_availability()
{

var staff_id=document.getElementById('staff_id');
var emplist='';
for(var e=0;e<staff_id.options.length;e++)
{
if(staff_id.options[e].selected && staff_id.options[e].value) 
emplist+=staff_id.options[e].value+",";
}
var sdt=document.getElementById('start_date').value;
var tdt=document.getElementById('target_date').value;

$.ajax({
		type:"GET",
		url:"st_task_allocation_more.php?emplist="+emplist+"&sdt="+sdt+"&tdt="+tdt+"&flag=3",
		cache:false,
		async: false,
		success:function(rsponse)
		{ 
		  document.getElementById('availability_status').innerHTML=rsponse;  
		}
	});
}

///////////////////Create Sub Task details/////////////////////////	
function call_add_rows()
{
          var tbl = document.getElementById('sample_1');
          var lastRow = tbl.rows.length; 
          var iteration = lastRow;
		  var apha=toLetters(lastRow);
          var row = tbl.insertRow(lastRow);
		  row.className='odd gradeX';
		  var i=	iteration-1;	
		  var cellTwo = row.insertCell(0);	
		  var task_id=document.getElementById('task_id').value;
		  cellTwo.innerHTML='<input class="form-control" name="sub_task_id[]" id="sub_task_id[]" type="hidden" value="'+task_id+''+apha+'" ><span id="sub_task_id_'+i+'">'+task_id+''+apha+'</span>';  
		  var cellTwo = row.insertCell(1);	
		  cellTwo.innerHTML='<input name="sub_task[]" id="sub_task_'+i+'" class="form-control"  type="text" size="50" maxlength="100"  ><input name="sub_taskid[]" id="sub_taskid_'+i+'" class="form-control"  type="hidden" size="50" maxlength="100"  >'; 
		  var cellTwo = row.insertCell(2);	
		  cellTwo.innerHTML='<a data-toggle="modal" href="#myModal2"  style="color:#0000CC; text-decoration:underline;" onclick="call_subtaskdetails('+i+')">Details</a><textarea   id="subtask_description_'+i+'" name="subtask_description[]" style="display:none;" ></textarea>'; 
		  var cellTwo = row.insertCell(3);	
		  cellTwo.innerHTML='<input name="from_date[]" id="from_date_'+i+'" type="text" class="form-control dtcalendar" onChange="changedaterange(\''+i+'\',\'from\')"   autocomplete="off">'; 
    
		  var cellTwo = row.insertCell(4);	
		  cellTwo.innerHTML='<input name="to_date[]" id="to_date_'+i+'" type="text" class="form-control dtcalendar" onChange="changedaterange(\''+i+'\',\'to\')"  autocomplete="off" >'; 
    
          var cellTwo = row.insertCell(5);
          cellTwo.innerHTML='<select class="form-control " id="stask_type_'+i+'" name="stask_type[]" style="width:80px;"> '+document.getElementById('sttype_str_ref').value+'</select>';
    
          var cellTwo = row.insertCell(6);
          cellTwo.innerHTML='<select class="form-control " id="stask_report_'+i+'" name="stask_report[]" style="width:80px;"> '+document.getElementById('streport_str_ref').value+'</select>';
		
	      var cellTwo = row.insertCell(7);	
		  cellTwo.id ='assign_'+i; 
		 cellTwo.innerHTML='<select name="emp_assign_'+i+'[]" id="emp_assign_'+i+'"    class="form-control"></select>';
		 		 
		  var cellTwo = row.insertCell(8);	
	      var el = document.createElement('span');
		  el.innerHTML = '<input name="button" id="button_'+iteration+'" type="button" class="btn btn-info" onClick="call_add_rows()" value="+" />';
		  cellTwo.appendChild(el);
		  
		  var btnid='button_'+(iteration-1);
		  document.getElementById(btnid).style.display='none';
		   
          setDateTimepicker('#from_date_'+i,'#to_date_'+i,'#start_date','#target_date');
      
          call_assign_employee(i);	  
 }
///////////////////Letter ++ /////////////////////////	 
 function toLetters(num) {
    "use strict";
    var mod = num % 26;
    var pow = num / 26 | 0;
    var out = mod ? String.fromCharCode(64 + mod) : (pow--, 'Z');
    return pow ? toLetters(pow) + out : out;
}
 

 <?PHP if($ref_client_name) echo "CallClientTask();" ?>
</script>

 
  </body>
</html>