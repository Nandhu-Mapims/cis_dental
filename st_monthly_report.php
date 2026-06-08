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
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'].$basic_style_details_array['drop_down']; ?>
 <style > 
 #ddcl-member_id, #ddcl-client_name  {width:100%;}  
 .ui-dropdownchecklist-text { width: 100%; } .hcursor{cursor:pointer; }
 .vertical_name{-webkit-transform: rotate(270deg); -moz-transform: rotate(270deg); -o-transform: rotate(270deg); -ms-transform: rotate(270deg); transform: rotate(270deg); margin: 0px -120px 0px 0px;height: 120px;padding: 0px;text-align: left;width: 120px;text-overflow: clip;overflow: hidden;white-space: nowrap;position: relative; }.task_sfont{ font-size:10px; }.main_task_name{font-size:12px; font-weight:bold; color:#666666; } .task_time_status{ font-size:12px; color: #333;} .task-status{font-size:11px; color:#666666; }  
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
								  
						  
							  
				<div class="form-group ">
				<label for="from_date" class="control-label col-sm-2">From </label> 
				<div class="col-sm-2">
				<input name="from_date" id="from_date" type="text" class="form-control dob_datepicker calendar" value="<?PHP echo $from_date ?>">&nbsp;
				</div><label for="to_date" class="control-label col-sm-1 text-center">To </label>
				<div class="col-sm-2"> 
				<input name="to_date" id="to_date" type="text" class="form-control dob_datepicker calendar" value="<?PHP echo $to_date ?>">&nbsp;
				</div>  
				</div> 		  
				<div class="form-group " >
				<label for="news_title" class="control-label col-sm-2">Employee </label>
				<div class="col-sm-3"  id="employee_list_id" > 
				<select class="form-control  input-sm" name="member_id[]" id="member_id" multiple="multiple" > 
				<?PHP 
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

$task_date_ref1=date('Y-m-d');					
$sql="SELECT A.staff_id, A.staff_name, A.staff_initial  FROM  staff_profile_tb AS A inner join  staff_designation_tb AS B ON A.id=B.staff_id  WHERE A.del=1  AND B.del=1  AND B.from_date <= '$task_date_ref1' AND ( B.to_date = '0000-00-00' OR B.to_date >= '$task_date_ref1') $comm_member_search_str  ORDER BY A.staff_id ASC"; 
$mResult=memberProfile('', $sql);  
foreach($mResult as $member_id => $member_name)
{ 
$employee_name_list[$member_id]=$member_name;
if(in_array($member_id,$emp_list)==true)
echo '<option value="'.$member_id.'" selected>'.stripslashes($member_name).'</option>';
else
echo '<option value="'.$member_id.'">'.stripslashes($member_name).'</option>';
}
 											  
												  
			 
				
				?>
				</select>
				</div> 
				<?PHP 
				////////////////Working MISCELLANEOUS Start/////////////////////
				if(MISCELLANEOUS==1) { 
				?>  
				</div>
				
				<div class="form-group " >
				<label for="task_type" class="control-label col-sm-2">Type </label>
				<div class="col-sm-3"  id="task_type" > 
				  <label class="label_radio" for="billed" style="float:left; padding-left: 15px;">
				  <input type="radio" name="billed" id="billed"   value="1" <?PHP if($_POST['billed']==1 || $_SERVER['REQUEST_METHOD']!='POST') echo 'checked'; ?>> Billed </label>
				  <label class="label_radio" for="unbilled" style="float:left; padding-left: 15px;">
				  <input type="radio" name="billed" id="unbilled"   value="2" <?PHP if($_POST['billed']==2) echo 'checked'; ?>> Unbilled </label> 
				  <label class="label_radio" for="bbilled" style="float:left; padding-left: 15px;">
				  <input type="radio" name="billed" id="bothbilled"  id="bbilled"  value="3" <?PHP if($_POST['billed']==3) echo 'checked'; ?>> Both </label> 
				  
				</div>
				<?PHP }
				////////////////Working MISCELLANEOUS End/////////////////////
				?>
				<div class="col-sm-2">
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
						if($from_date)  
						$date_search_label=" from ".$from_date;  
						if($to_date)  
						$date_search_label.=" to ".$to_date;  
						if(sizeof($emp_list)==0)
						{
							foreach($employee_name_list as $empid=>$empname) 
							  $emp_list[]=$empid ;
						}
						$search_results_array=array();
						$total_results_array=array();
						$sort_order_array=array(); 
						 $task_date=date('Y-m-d',strtotime($from_date)); 
						 $billed=$_POST['billed'];
						 $unbilled=$_POST['billed'];
						 $search_string='';
						 if($billed==1)
						 {
						 $search_string='AND client_id!=0';
						 $date_search_label.=' | Billed';
						 }
						 else if($billed==2)
						 {
						 $search_string='AND client_id=0'; 
						 $date_search_label.=' | Unbilled';
						 }
						 
						 for($i=strtotime($from_date);$i<=strtotime($to_date);$i=strtotime($task_date." +1 day"))
						 {
						  $task_date=date('Y-m-d',$i); 
						  $task_date_temp=date('Ymd',strtotime($task_date));
						  $sort_order_array['task_date'][$task_date_temp]=$task_date; 
						  foreach($emp_list as $empid)
						  { 
						  if($empid)
						  {
						  $sql_section='SELECT  SEC_TO_TIME( SUM( TIME_TO_SEC(no_hours)))  FROM  t_task_tb  WHERE del=1 AND staff_id="'.$empid.'"  AND task_date="'.$task_date.'" '.$search_string.' group by task_date  ORDER BY task_id+0 ASC'; 
						  $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
						  if(mysqli_num_rows($result_section)==1) 
						  {
						  $row_section=mysqli_fetch_array($result_section);
						  $working_hours=$row_section[0];  
						  $search_results_array[$empid][$task_date_temp]=$working_hours;  
						  $sort_order_array['task_hour'][$task_date_temp]+=str_to_time($working_hours); 
						  $sort_order_array['emp_hour'][$empid]+=str_to_time($working_hours);
						  $sort_order_array['emp_thour']+=str_to_time($working_hours);
						  } 
						  } 
						  }
						} 
						$counter=0;  
						ksort($sort_order_array['task_date']);
						foreach($sort_order_array['task_date'] as $taskdt => $task_date)
						{   
							$total_results_array['head'].='<th><div class="vertical_name">'.date('d M Y',strtotime($task_date)).'</div></th>'; 
							$total_results_array['foot'].='<th>'.time_to_str($sort_order_array['task_hour'][$taskdt]).'</th>'; 
							foreach($emp_list as $empid)
							{
								if($empid)
								{ 
								if($search_results_array[$empid][$taskdt])
								{
								$total_results_array['body'][$empid].='
								<td class="'.((WORKING_HOURS==1)?'text-right':'text-center').' hcursor" onclick="call_subtask_details(\''.$empid.'\',\''.strtotime($task_date).'\',\''.$billed.'\')" >
								'.((WORKING_HOURS==1)?(substr($search_results_array[$empid][$taskdt],0,-3)):'<strong>C</strong>').'</td>';   
								}
								else
								$total_results_array['body'][$empid].='<td class="text-center" >&nbsp;x&nbsp;</td>'; 
								}
							} 
						} 
				 
						 $activity_details_title=
						 '<h4>Activity Details '.$date_search_label.'</h4>
						 <p style="font-size:11px;" class="visible-print">Generate On '.date('d-m-y h:i a').' by '.$a_username.'</p> 
						 <table class="table table-bordered"  >
                            <thead>
                              <tr> 
                                <th width="5%" style="height:150px;">#</th> 
                                <th width="40%" nowrap >Name</th> '.$total_results_array['head'].((WORKING_HOURS==1)?'<th> Total </th>':'').'</tr></thead>';  
                               $activity_details_body='';
							   $ecount=0;
								foreach($emp_list as $empid)
								{
								 if($empid)
								 { 
								  $activity_details_body.='<tr> 
                                <td style="height:30px;">'.(++$ecount).'</td>  
								<td >'.$employee_name_list[$empid].'</td>  '.$total_results_array['body'][$empid].
								((WORKING_HOURS==1)?'<td ><strong>'.time_to_str($sort_order_array['emp_hour'][$empid]).'</strong></td>':''). '</tr>'; 
								 }
								 }
								 $activity_details_foot='';
								 if(WORKING_HOURS==1) 
								 $activity_details_foot='<tfoot><tr><th colspan="2"nowrap >Total</th> '.$total_results_array['foot'].'<td >'.time_to_str($sort_order_array['emp_thour']).'</td> </tr></tfoot>'; 
								 
					  
							 
							  $activity_details_title.='<tbody>'.$activity_details_body.'</tbody>'.$activity_details_foot.'</table> ';
							 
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
                                          <div class="modal-body" id="subtask_details_id" style="height:400px; overflow:auto;"> 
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

   <?PHP  echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'].$basic_js_details_array['drop_down'];  ?>
 <script>
 function call_subtask_details(empid, task_date,billed )
 { 
     $.ajax({
		type:"GET",
		url:"st_monthly_report_more.php?empid="+empid+"&task_date="+task_date+"&billed="+billed+"&flag=1",
		cache:false,
		success:function(rsponse)
			{			
			 $("#subtask_details_id").html(rsponse);
			 $('#myModal2').modal('show');	 
			}
		});
 }
 $(document).ready(function() { 
$('#from_date').datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 1, startView: 0});
$('#to_date').datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 1, startView: 0}); 
$('#from_date').change(function() {var fdt=$('#from_date').val();if(fdt){$('#to_date').datepicker('remove');$('#to_date').datepicker({format: "dd-mm-yyyy",	weekStart: 1, autoclose: 1, todayHighlight: 1, startView: 0, startDate: fdt });}});
$('#to_date').change(function() {var fdt=$('#to_date').val();if(fdt){$('#from_date').datepicker('remove');$('#from_date').datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 1, startView: 0,  endDate: fdt });}});
 
 $('#member_id').multipleSelect({ filter: true });   
 });
 
 function call_print()
{
var content=document.getElementById('print_content').innerHTML;
var pwin=window.open('','print_content',"scrollbars=yes");
pwin.document.open();
pwin.document.write('<html><link href="css/style_print.css" rel="stylesheet"><style> .vertical_name{-webkit-transform: rotate(270deg); -moz-transform: rotate(270deg); -o-transform: rotate(270deg); -ms-transform: rotate(270deg); transform: rotate(270deg);  margin: 0px -120px 0px 0px;height: 120px;padding: 0px;text-align: left;width: 120px; position: relative;  }.task_sfont{ font-size:10px; }.main_task_name{font-size:12px; font-weight:bold; color:#666666; } .task_time_status{ font-size:12px; color: #333;} .task-status{font-size:11px; color:#666666; }  </style><body onload="window.print()" style="margin:50px;">'+content+'</body></html>');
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