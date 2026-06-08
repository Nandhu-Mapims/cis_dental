<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$edit_row_id='';
$ref_t_type='worktype';

if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_POST['delete1']=='Confirm')
{
$confirm=$_POST['confirm1'];
if($confirm)
{
$sql_query_del='UPDATE t_budget SET 
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$confirm.'"';	
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_del);
}
if($result)
{
$report='<br><div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are deleted...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Successful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Unsuccessful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
} 
}
else if($_POST['Submit']=='Save')
{
$task_id=$_POST['task_id']; 
$budget_id=$_POST['budget_id']; 
$budget_title=$_POST['budget_title']; 
$budget_details=$_POST['budget_details']; 
$budget_amount=$_POST['budget_amount']; 
$budget_income=$_POST['total_income']; 
$budget_expenses=$_POST['total_expenses']; 
$budget_tamount=$_POST['total_amount']; 
$budget_required=$_POST['required_amount']; 

for($i=0;$i<sizeof($budget_title);$i++)
{

$budget_id[$i]=addslashes($budget_id[$i]);
$budget_title[$i]=addslashes($budget_title[$i]); 
$budget_details[$i]=addslashes($budget_details[$i]);
$budget_amount[$i]=addslashes($budget_amount[$i]);

if($task_id && $budget_id[$i]=='')
{
$sql_query="INSERT INTO t_budget(task_allocation_id, budget_title, budget_details, budget_amount,budget_expenses, budget_income,budget_tamount,budget_required,created_dt, created_ip, created_by) VALUES ( '$task_id', '$budget_title[$i]', '$budget_details[$i]', '$budget_amount[$i]', '$budget_expenses', '$budget_income', '$budget_tamount', '$budget_required', '$a_user_dt', '$a_user_ip', '$a_username') ";
}
else if(is_numeric($budget_id[$i]) && $budget_id[$i])
{

$sql_query='UPDATE t_budget SET 
	budget_title= "'.$budget_title[$i].'",
	budget_details= "'.$budget_details[$i].'",
	budget_amount= "'.$budget_amount[$i].'",
	budget_expenses= "'.$budget_expenses.'",
	budget_income= "'.$budget_income.'",
	budget_tamount= "'.$budget_tamount.'",
	budget_required= "'.$budget_required.'",
	del=1,
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$budget_id[$i].'"';	 
	

}

$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);

}

if($result)
{
    $sql_query2='UPDATE t_budget SET 
	send_approval=0,
	send_approval_date="0000-00-00",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where task_allocation_id = "'.$task_id.'"';
	$result2=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query2);
	
$report='<br><div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,$opt,'Successful','',$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful','',$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

}else if($_POST['Submit']=='Send'){
   
 $task_id=$_POST['task_id'];
 $send_approval_date=date('Y-m-d');
 
 $budget_expenses=$_POST['total_expenses']; 
$budget_required=$_POST['required_amount']; 

 $sql_query='UPDATE t_budget SET 
	send_approval=1,
	send_approval_date="'.$send_approval_date.'",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where task_allocation_id = "'.$task_id.'"';

  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);   
  
  
  if($result){
      
      
    $sms_title_allow=array(1 => 'Staff Manage Task');
    $sms_allow=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM sms_config_tb WHERE del=1 AND c_status=1 AND c_title="'.$sms_title_allow[1].'"'))+0;
       
    if($sms_allow>0)
    {
    include_once('sms_sender.php');
    
    
      $sql_towner=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT A.mobile_1,B.title,A.staff_name,A.staff_id FROM  staff_profile_tb AS A INNER JOIN tv_academic_event AS B ON A.id=B.e_towner WHERE A.del=1 AND B.del=1 AND B.ref_id="'.$task_id.'"');
                $row_towner=mysqli_fetch_array($sql_towner);
                $towner=$row_towner[0];
                $task_title=$row_towner[1];
                $owner_name=$row_towner[2];
                 $owner_id=$row_towner[3];
 
       	 $sql_app=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT c_mobile FROM  sms_config_task  WHERE del=1 AND c_status=1 AND  c_title="Correspondent"');
                $row_app=mysqli_fetch_array($sql_app);
                $mobile_no=$row_app[0];
      
           $sms_mobile_no=$mobile_no;
           // $sms_mobile_no="9894453358";
            $sms_mobile_list=explode(",",$sms_mobile_no);
            $url_added_string='&msgtype=4&dcs=8&ishex=1';
            for($s=0;$s<sizeof($sms_mobile_list); $s++)
           {
           
            $sms_message="Dear Sir, Budget Proposal,$task_title requested by  $owner_id - $owner_name, Total amount:$budget_expenses Required advance:$budget_required";
            $sms_message1=utftotsciihex($sms_message);
          //  echo  $sms_message;
           sendSMS($sms_mobile_list[$s],$sms_message1,$url_added_string);
         // sendSMS($sms_mobile_list[$s],$sms_message,'');
        
            }
             $sql="INSERT INTO sms_message_tb (register_no, mobile_no, message_type, sample_message, created_dt,created_ip, created_by) VALUES ('$sms_staff_id', '$sms_mobile_no', 'Budget Approval', '$sms_message', '$a_user_dt', '$a_user_ip', '$a_username')";
             $result = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
  
    } 
      
   $report='<br><div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are send to Correspondent...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,$opt,'Successful','',$a_user_dt,$a_user_ip,$a_user_os,$a_username);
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
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down']; ?>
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
			  echo $bs_sidebar_details.'<aside class="profile-info col-lg-9">';
			  else
			  echo '<aside class="profile-info container col-lg-12">';
			   ?>			  
                  <div class="col-lg-12">
				  <section class="panel">
                      <div class="panel-body"> 	
                      
                      
                      <?
                     $result_q= mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT e_category,title FROM tv_academic_event WHERE del=1 AND ref_id="'.$_REQUEST["id"] .'"');
                $row_q=mysqli_fetch_array($result_q);
                $cid=$row_q[0];
                $ctitle=$row_q[1];
                      
                      
                      ?>
                      <div align="right"><a href="st_task_allocation_approved.php?id=<?PHP echo $_REQUEST["id"] ?>&c=<?PHP echo $cid ?>"  class="btn btn-sm btn-default" ><i class="icon-arrow-left"></i> Back</a></div>
				   <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post">
								  <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                  <div class="modal-dialog">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                              <h4 class="modal-title">Confirm</h4>
                                          </div>
                                          <div class="modal-body">
                                              Are you sure to delete...
                                          </div>
                                          <div class="modal-footer">
                                              <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
											  <input type="hidden" id="confirm1" name="confirm1" value=""/> 							  
                                              <button class="btn btn-warning" type="submit" value="Confirm" name="delete1" >Confirm</button>
                                          </div>
                                      </div>
                                  </div>
                              </div> 
                             
                               <div class="form-group ">
							    <div class="col-sm-6"> <h2><?PHP echo $ctitle ?> </h2>   <h2>Income </h2>       </div>
							    </div>
							    <?PHP 
							       $ta_id=$_REQUEST["id"];
							       $sql_sum='SELECT SUM(participator_amount) FROM  t_task_allocation_participator WHERE del=1 AND  participator_registration="1" AND t_task_allocation_id ="'.$ta_id.'"'; 
                                   $result_sum=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sum);
                            	   $row_sum=mysqli_fetch_array($result_sum); 
                            	   $income=$row_sum[0];
							    ?>
							
							  <div class="form-group ">
							  <div class="col-sm-6"> 
                              
     <?PHP                           /*************************Participate *************************/
	  
$participator_str='';
$participator_array=array();
$sql_p=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, title FROM  t_participator_setup WHERE del=1 ORDER BY t_order ASC'); 
while(($row_p=mysqli_fetch_array($sql_p))!=false)
{			
$pp_id=$row_p['id']; 
$pp_title=$row_p['title']; 
$participator_str.='<option value="'.$pp_id.'">'.$pp_title.'</option>';
$participator_array[$pp_id]=$pp_title;
}

	  
$budget_str='';
$budget_array=array();
$sql_b=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, title FROM  t_budget_expenses WHERE del=1 ORDER BY t_order ASC'); 
while(($row_b=mysqli_fetch_array($sql_b))!=false)
{			
$bb_id=$row_b['id']; 
$bb_title=$row_b['title']; 
$budget_str.='<option value="'.$bb_id.'">'.$bb_title.'</option>';
$budget_array[$bb_id]=$bb_title;
}
	if($income>0){
	
   $sql_section='SELECT id, task_name FROM  t_task_allocation WHERE del=1 AND id="'.$ta_id.'" '; 
       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
	   $row_section=mysqli_fetch_array($result_section); 
	   $task_name=$row_section['task_name'];
	   
	$div_participate='<table class="table table-hover" id="sample_participate">
		     <thead>
		    <tr> 
		    <th style="background-color:#CCC;" colspan="6">Participate List of '.$task_name.' </th>
			</tr>
			<tr> 
							    <th style="background-color:#CCC;">#</th>
                                <th style="background-color:#DDD;">Participators</th>
								<th style="background-color:#DDD;">Member</th> 
								<th style="background-color:#DDD;">Nos.</th>
								<th style="background-color:#DDD;">Amount</th>
                              </tr>
                            </thead>
                            <tbody>';
     	$div_participate_print='<table class="table table-hover" >
		     <thead>
		    <tr> 
		    <th style="border-bottom:thin solid #CCC;" colspan="6">Participate List of '.$task_name.' </th>
			</tr>
			<tr> 
							    <th style="border-bottom:thin solid #CCC;width:30px;">#</th>
                                <th style="border-bottom:thin solid #CCC;width:200px;text-align:left;">Participators</th>
								<th style="border-bottom:thin solid #CCC;width:300px;text-align:left;">Member</th> 
								<th style="border-bottom:thin solid #CCC;width:100px;text-align:left;">Nos.</th>
								<th style="border-bottom:thin solid #CCC;text-align:right;">Amount</th>
                              </tr>
                            </thead>
                            <tbody>';         
					
	 $sql_part='SELECT id,t_task_allocation_id,participator_id,participator_member,participator_count, participator_registration, participator_amount, created_dt, created_by FROM t_task_allocation_participator WHERE del=1  AND t_task_allocation_id ="'.$ta_id.'" ORDER BY id ASC '; 
      $result_part=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_part);
	  $row_count_part= mysqli_num_rows($result_part);
	  $counter_t=0;
	  if( $row_count_part>0){
		  while(($row_part=mysqli_fetch_array($result_part))!=false)
	   {
	        $part_id=$row_part['id'];
		    $part_tid=$row_part['t_task_allocation_id'];
			$participator_id=$row_part['participator_id'];
			$participator_member=$row_part['participator_member'];
			$participator_count=$row_part['participator_count'];
	        $participator_registration=$row_part['participator_registration'];
	        $participator_amount=$row_part['participator_amount'];
	        $participator_created_dt=$row_part['created_dt'];
		    $participator_created_by=$row_part['created_by'];

   
$participator_str1='';
foreach($participator_array as $pid => $ptitle){
if($participator_id==$pid)
$participator_str1.=$ptitle;
else
$participator_str1.='';
}	

$div_participate.='<tr class="odd gradeX"> 
<td>'.($counter_t+1).'</td>
<td>'.$participator_str1.'</td>
<td>'.$participator_member .'</td>
<td>'.$participator_count .'</td>
<td align="right">'.$participator_amount .'</td>
</tr>';

$div_participate_print.='<tr class="odd gradeX"> 
<td>'.($counter_t+1).'</td>
<td>'.$participator_str1.'</td>
<td>'.$participator_member .'</td>
<td>'.$participator_count .'</td>
<td align="right">'.$participator_amount .'</td>
</tr>';
					$counter_t++;		  
	  }
	  } 
	  
	  $div_participate.='</tbody> </table>';
	 $div_participate_print.='</tbody> </table>';
	 echo $div_participate;
	  } ?>
	  </div></div>  
	  <div class="form-group ">
							    <div class="col-sm-6"> 
							    <table class="table table-hover" >
                                <tr>
                                <td style="width:650"> Particpate Registraion Fee:</td>
							    <td align="right">  Rs: <?PHP echo  ($income?$income:0) ?></td>
							    </tr>
							    </table></div>
							    </div>
	      <?PHP $income_print='<div class="form-group ">
							    <div class="col-sm-6"> 
							    <table class="table table-hover" style="border-top:thin solid #CCC; border-bottom:thin solid #CCC">
                                <tr>
                                <td style="width:650"> Particpate Registraion Fee:</td>
							    <td align="right">  Rs: '.($income?$income:0).'</td>
							    </tr>
							    </table></div>
							    </div>';
							    ?>
	   <div class="form-group ">
		 <div class="col-sm-6">  <h2>Expenses </h2>       </div>
	  </div>
							  <div class="form-group ">
    							  <div class="col-sm-6"> 
    	 <?PHP 
    	 
    	     	 
    	 
	    
$div_budget='<table class="table table-hover" id="sample_budget">
                            <thead>
                               <tr> 
							 <th style="background-color:#CCC;">#</th>
							 	<th style="background-color:#DDD;" style="width:200px">Title</th>
                                <th style="background-color:#CCC;">Detail</th>
								<th style="background-color:#CCC;">Amount</th>
                               	<th style="background-color:#DDD;">&nbsp;</th> 
                              </tr>
                            </thead>
                            <tbody>';
 $div_budget_print='<table class="table table-hover">
                            <thead>
                               <tr> 
							 <th style="border-bottom:thin solid #CCC;width:30px;">#</th>
							 	<th style="border-bottom:thin solid #CCC;width:300px;text-align:left;">Title</th>
                                <th style="border-bottom:thin solid #CCC;width:300px;text-align:left;">Detail</th>
								<th style="border-bottom:thin solid #CCC;text-align:right;">Amount</th>
                              </tr>
                            </thead>
                            <tbody>';
        
        
   $sql_tt=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM t_budget WHERE del=1  AND task_allocation_id='.$ta_id.''); 
   $result_count_tt=mysqli_num_rows($sql_tt);
     if($result_count_tt > 0)
  {

 $trId=0;
 $trows=mysqli_num_rows($sql_tt);
while(($row_tt=mysqli_fetch_array($sql_tt))!=false)
{
$budget_id=$row_tt['id']; 
$budget_title=$row_tt['budget_title']; 
$budget_details=$row_tt['budget_details'];
$budget_amount=$row_tt['budget_amount'];

$budget_arr_str='';
 foreach($budget_array as $ttid => $ttlabel){
if($ttid==$budget_title){
  $budget_arr_str='<input type="hidden" class="form-control " id="budget_title_'.$trId.'" name="budget_title[]" value="'.$ttid.'"/>'.$ttlabel.''  ;   
  $budget_arr_str_print=$ttlabel;
}
 }  
 
 
                         $div_budget.=' <tr class="odd gradeX">
                                 <td><input class="form-control" name="budget_id[]" id="budget_id_'.$trId.'" type="hidden" value="'.$budget_id.'" >'.($trId+1).'</td>
                                 <td style="width:200px">'.$budget_arr_str.'</td>
                                <td > <input class="form-control" name="budget_details[]" id="budget_details_'.$trId.'" type="text" size="50"  required value="'.$budget_details.'" ></td>
                                <td > <input class="form-control" name="budget_amount[]" id="budget_amount_'.$trId.'" type="text" size="10"  required style="text-align:right" value="'.$budget_amount.'"  onblur="call_total_expenses()"></td>
                                <td>'.($trows==($trId+1)?'<input name="button" id="button_'.($trId+1).'" type="button" class="btn btn-info" onClick="call_add_rows()" value="+" />':'').'</td>
                              </tr>';
                               
                         $div_budget_print.=' <tr class="odd gradeX">
                                 <td>'.($trId+1).'</td>
                                 <td style="width:200px">'.$budget_arr_str_print.'</td>
                                <td >'.$budget_details.'</td>
                                <td align="right">'.$budget_amount.'</td>
                               
                              </tr>';
                              
                               $trId++;
    
  }    
      
  }else{
                            
 $sql_tt=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM t_budget_expenses WHERE del=1  ORDER BY t_order ASC '); 
 $result_count_tt=mysqli_num_rows($sql_tt);
 $trId=0;
 $trows=mysqli_num_rows($sql_tt);
while(($row_tt=mysqli_fetch_array($sql_tt))!=false)
{			
$tt_id=$row_tt['id']; 
$tt_type=$row_tt['title']; 
$budget_arr_str='';
 foreach($budget_array as $ttid => $ttlabel){
if($ttid==$tt_id)
  $budget_arr_str='<input type="hidden" class="form-control " id="budget_title_'.$trId.'" name="budget_title[]" value="'.$ttid.'"/>'.$tt_type.''  ;      
 }
                           $div_budget.='<tr class="odd gradeX">
                                 <td>'.($trId+1).'</td>
                                <td style="width:200px">'.$budget_arr_str.'</td>
                                <td> <input class="form-control" name="budget_details[]" id="budget_details_'.$trId.'" type="text" size="50"  required  ></td>
                                <td> <input class="form-control" name="budget_amount[]" id="budget_amount_'.$trId.'" type="text" size="10"  required style="text-align:right" onblur="call_total_expenses()"></td>
                                <td>'.($trows==($trId+1)?'<input name="button" id="button_'.($trId+1).'" type="button" class="btn btn-info" onClick="call_add_rows()" value="+" />':'').'</td>
                              </tr>';
                             
                              $trId++;
                            
}  
}

                            
	$div_budget.='</tbody> </table>';
  $div_budget_print.='</tbody></table>';
	  echo $div_budget;
	  ?>

							  </div>
							  </div>		
							  <?PHP 
							   $sql_bud='SELECT budget_expenses,budget_income,budget_tamount,budget_required,send_approval,send_approval_date,budget_status,budget_approved_date FROM  t_budget WHERE del=1 AND  task_allocation_id ="'.$ta_id.'"'; 
                               $result_bud=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_bud);
                               $row_bud=mysqli_fetch_array($result_bud); 
                                $budget_expenses=$row_bud['budget_expenses'];
                                $budget_income=$row_bud['budget_income'];
                                $budget_tamount=$row_bud['budget_tamount'];
                                $budget_required=$row_bud['budget_required'];
                                $send_approval=$row_bud['send_approval'];
                                $send_approval_date=$row_bud['send_approval_date'];
                                $budget_status=$row_bud['budget_status'];
                                $budget_approved_date=$row_bud['budget_approved_date'];
?>
							    <div class="form-group " id="div_total_amount" >
    							  <div class="col-sm-6"> 
    							  <table>
    							      <tr><td width="450">Total Expenses</td><td><input id="total_expenses" name="total_expenses" type="text" class="form-control" size="10" style="text-align:right" value="<?PHP echo $budget_expenses; ?>" readonly/></td></tr>
    							      <tr><td width="450">Total Income</td><td><input id="total_income" name="total_income" type="text" class="form-control" size="10" style="text-align:right" value="<?PHP echo $income ?>" readonly /></td></tr>
    							      <tr><td width="450">Gain<span id="Pl" style="padding-left:300px"></span></td><td><input id="total_amount" name="total_amount" type="text" class="form-control" size="10" style="text-align:right"  value="<?PHP echo $budget_tamount ?>"  readonly /></td></tr>
    							      <tr><td width="450">Required Advance</td><td><input id="required_amount" name="required_amount" type="text" class="form-control" size="10" style="text-align:right"  value="<?PHP echo $budget_required ?>"  /></td></tr>
    							  
    							  
    							  </table>
    							  <?PHP 
    							  $sum_budget=' <table style="border-top:thin solid #CCC;">
    							      <tr><td width="672">Total Expenses</td><td align="right">'.$budget_expenses.'</td></tr>
    							      <tr><td >Total Income</td><td align="right">'.$income.'</td></tr>
    							      <tr><td  style="border-top:thin solid #CCC;border-bottom:thin solid #CCC;" >Gain<span id="Pl" style="padding-left:300px"></span></td><td align="right" style="border-top:thin solid #CCC;border-bottom:thin solid #CCC;">'.$budget_tamount.'</td></tr>
    							      <tr height="30"><td colspan="2" ></td></tr>
    							      <tr><td >Required Advance</td><td align="right">'.$budget_required.'</td></tr>
    							  </table>';
    							  ?>
    							  </div></div>
    							 
    							  
 <textarea id="idcard_style_id" style="display:none;"><?PHP $style_txt="<link href='css/circular.css?v=2' rel='stylesheet' type='text/css' />"; echo htmlentities($style_txt, ENT_QUOTES); ?></textarea>
         
   
  <div class="col-sm-12" id="div_budget_print"  style="display:none;">
       
<div class="container"  style="background: url(files/certificate/letterhead_color_circular.jpg);  background-size:  100%; ">
<div class="pheader" style="height:auto;"> 
<p class="top_content1" style="text-align:center;">Budget</p> 
<table width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
<tbody> 
<td width="45%" valign="top" align="left" class="top_content1">Ref: BUD/APDCH/<?PHP echo str_pad($ta_id,5,'0',STR_PAD_LEFT) ?> </td>
<td width="45%" valign="top" align="right" class="top_content1"><?PHP echo  date('d.m.Y') ?></td>
</tr>
</table>

<p class="top_heading" style="text-align:center; text-decoration:underline;font-size: 22px!important;"><?PHP echo $task_name ?></br></br></p>
</div>
<div class="pbody" style="height:auto; min-height:500px;font-size: 16px!important;"> 
 <?PHP echo '<h3>Income</h3>'.$div_participate_print .'</br>'.$income_print.'<br><h3> Expenses </h3>'. $div_budget_print.'<br>'.$sum_budget;

 
 ?>

 
 <p><table cellpadding="0" cellspacing="0" border="0" width="100%" style="margin-top:150px" ><tr><td width="250px">Process Owner</td><td>Principal</td></tr></table></p> </div>

</div> </div>
</div>
								    <div class="form-group">
                                          <div class="col-sm-offset-2 col-sm-10">
                                            <?PHP if($budget_status==0)
                                              { ?>
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Save">Save & Draft</button>
                                              <?PHP if($send_approval==0){ ?>
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Send">Send to Approval</button>
                                              <?PHP } else { ?>
                                               <button class="btn btn-default" name="Submit2" type="button" value="Wait">Waiting for Approval</button>
                                               <?PHP }   ?>
                                              <button class="btn btn-danger" name="Submit3" type="button" value="Print" onclick="callPrintContent('div_budget_print','0','idcard_style_id')">Print</button>
                                              <?PHP }else{
                                                  if($budget_status==2)
                                                  {
                                         echo '<span style="background-color:red;color:white;padding:2px;margin-left:140px;">Rejected</span> On '.date('d-m-Y',strtotime($budget_approved_date));
                                                  }else if($budget_status==1)
                                                  {
                                                       echo '<span style="background-color:green;color:white;padding:2px;margin-left:140px;">Approved</span> On '.date('d-m-Y',strtotime($budget_approved_date)) .' 	<a data-toggle="modal" href="#myModalBudDetails"  style="color:#0000CC; " ><i class="icon-arrow-right"></i>&nbsp;&nbsp;View Details</a>';
                                                  }
                                              
                                              } ?>
											  <input type="hidden" name="edit_row_id" value="<?PHP  echo $edit_row_id ?>" />
											   <input type="hidden" name="task_id" value="<?PHP  echo $ta_id ?>" />
											  
                                          </div>
                                      </div>
                                      
                                      		<div class="modal fade" id="myModalBudDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                  <div class="modal-dialog">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                              <h4 class="modal-title">Budget Details</h4>
                                          </div>
            <div class="modal-body">
                             
							    <?PHP 
							       $ta_id=$ta_id;
$budget_str='';
$budget_array=array();
$sql_b=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, title FROM  t_budget_expenses WHERE del=1 ORDER BY t_order ASC'); 
while(($row_b=mysqli_fetch_array($sql_b))!=false)
{			
$bb_id=$row_b['id']; 
$bb_title=$row_b['title']; 
$budget_str.='<option value="'.$bb_id.'">'.$bb_title.'</option>';
$budget_array[$bb_id]=$bb_title;
}
	
	
   $sql_section='SELECT id, task_name FROM  t_task_allocation WHERE del=1 AND id="'.$ta_id.'" '; 
       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
	   $row_section=mysqli_fetch_array($result_section); 
	   $task_name=$row_section['task_name'];
	?>
	   <div class="form-group ">
		 <div class="col-sm-6">  <h2>Expenses </h2>       </div>
	  </div>
							  <div class="form-group ">
    							  <div class="col-sm-6"> 
    	 <?PHP 

 $div_budget_print='<table class="table table-hover">
                            <thead>
                               <tr> 
							 <th style="border-bottom:thin solid #CCC;width:30px;">#</th>
							 	<th style="border-bottom:thin solid #CCC;width:300px;text-align:left;">Title</th>
                                <th style="border-bottom:thin solid #CCC;width:300px;text-align:left;">Detail</th>
								<th style="border-bottom:thin solid #CCC;text-align:right;">Amount</th>
								<th style="border-bottom:thin solid #CCC;text-align:right;" width="80">Revised Amount</th>
                              </tr>
                            </thead>
                            <tbody>';
        
        
   $sql_tt=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM t_budget WHERE del=1  AND task_allocation_id='.$ta_id.' AND send_approval=1'); 
   $result_count_tt=mysqli_num_rows($sql_tt);
     if($result_count_tt > 0)
  {

 $trId=0;
 $trows=mysqli_num_rows($sql_tt);
while(($row_tt=mysqli_fetch_array($sql_tt))!=false)
{
$budget_id=$row_tt['id']; 
$budget_title=$row_tt['budget_title']; 
$budget_details=$row_tt['budget_details'];
$budget_amount=$row_tt['budget_amount'];
$budget_ramount=$row_tt['budget_ramount'];

$budget_arr_str='';
 foreach($budget_array as $ttid => $ttlabel){
if($ttid==$budget_title){
   
  $budget_arr_str_print=$ttlabel;
}
 }        
                         $div_budget_print.=' <tr class="odd gradeX">
                                 <td>'.($trId+1).'</td>
                                 <td style="width:200px">'.$budget_arr_str_print.'</td>
                                <td >'.$budget_details.'</td>
                                <td align="right">'.$budget_amount.'</td>
                                 <td align="right">'.$budget_ramount.'</td>
                               
                              </tr>';
                              
                               $trId++;
    
  }    
      
  }
  
  $div_budget_print.='</tbody></table>';
	 
	  ?>

							  </div>
							  </div>		
							  <?PHP 
							   $sql_bud='SELECT budget_expenses,budget_income,budget_tamount,budget_required,send_approval,send_approval_date,budget_rexpenses,budget_rrequired,budget_status,budget_rtamount FROM  t_budget WHERE del=1 AND  task_allocation_id ="'.$ta_id.'"  AND send_approval=1'; 
                               $result_bud=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_bud);
                               $row_bud=mysqli_fetch_array($result_bud); 
                                $budget_expenses=$row_bud['budget_expenses'];
                                $budget_income=$row_bud['budget_income'];
                                $budget_tamount=$row_bud['budget_tamount'];
                                $budget_required=$row_bud['budget_required'];
                                $send_approval=$row_bud['send_approval'];
                                $send_approval_date=$row_bud['send_approval_date'];
                                $budget_rrequired=$row_bud['budget_rrequired'];
                                $budget_rexpenses=$row_bud['budget_rexpenses'];
                                $budget_status=$row_bud['budget_status'];
                                 $budget_rtamount=$row_bud['budget_rtamount'];
?>
							    <div class="form-group "  >
    							  <div class="col-sm-6"> 
    							  <?PHP 
    							  $sum_budget=' <table style="border-top:thin solid #CCC;">
    							      <tr><td>Total Expenses</td><td align="right" width="365">'.$budget_expenses.'</td>
    							      <td align="right" width="80">'.$budget_rexpenses.'</td></tr>
    							      <tr><td >Total Income</td><td align="right">'.$budget_income.'</td>
    							      <td align="right">'.$budget_income.'</td></tr>
    							      <tr><td  style="border-top:thin solid #CCC;border-bottom:thin solid #CCC;" >Gain<span id="Pl" style="padding-left:300px"></span></td><td align="right" style="border-top:thin solid #CCC;border-bottom:thin solid #CCC;">'.$budget_tamount.'</td>
    							      <td align="right" style="border-top:thin solid #CCC;border-bottom:thin solid #CCC;">'.$budget_rtamount.'</td></tr>
    							      <tr height="30"><td colspan="2" ></td></tr>
    							      <tr><td >Required Advance</td><td align="right">'.$budget_required.'</td>
    							      <td align="right">'.$budget_rrequired.'</td></tr>
    							  </table>';
    							  ?>
    							  </div></div>
    							    <div class="form-group ">
    							  <?
           $c1=$c2=$c3='';
           if($budget_status=='2')
           {
           $c3=' checked ';
           $print_status='<span style="border: thin solid red;padding: 10px;
color: red;font-size: 25px;box-shadow: 2px 5px red;">Rejected</span>';
           }
           else if($budget_status=='1')
           {
           $c2=' checked ';
           $print_status='<span style="border: thin solid green;padding: 10px;
color: green;font-size: 25px;box-shadow: 2px 5px green; ">Approved</span>';
           }
           else
           {
           $c1=' checked ';
           $print_status='<span style="text-decoration: underline overline dotted #d5d532;border: thin solid #d5d532;padding: 10px;
color: #d5d532;font-size: 25px;box-shadow: 2px 5px #d5d532;">Waiting</span>';
           }
         
          ?>
        </div>


 <?PHP echo $div_budget_print.'<br>'.$sum_budget.'<br>'.$print_status; ?>


    </div>
                                     
                                      </div>
                                  </div>
                              </div>
							  
                                  </form>
                              </div>
                              
							   <?PHP   echo $report ?>
						</div>	 
                  </section>
                  </div>
				</aside>   	  
              </div>
          </section>
      </section>
      <!--main content end-->
  </section>

 
     </section>
<textarea id="budget_str_ref" style="display:none;"><?PHP echo htmlentities($budget_str, ENT_QUOTES); ?></textarea>
<textarea id="format_str_ref" style="display:none;"><?PHP echo htmlentities($m_name_str, ENT_QUOTES); ?></textarea>
  <?PHP  echo $basic_js_details_array['basic'].$basic_js_details_array['advance'];?>

<script> 
//////////////////////////Row Add//////////////////////////
function call_add_rows()
{
 var tbl = document.getElementById('sample_budget');
          var lastRow = tbl.rows.length; 
          var iteration = lastRow;
          var row = tbl.insertRow(lastRow);
		  row.className='odd gradeX';
		  var i=iteration-1;	
		  var cellTwo = row.insertCell(0);
		  cellTwo.innerHTML='<input class="form-control" name="budget_id[]" id="budget_id_'+i+'" type="hidden">'+iteration+'';
		  
		   var cellTwo = row.insertCell(1);
          cellTwo.innerHTML='<select class="form-control " id="budget_title_'+i+'" name="budget_title[]" style="width:200px;"> '+document.getElementById('budget_str_ref').value+'</select>';
    
	      var cellTwo = row.insertCell(2);
		  cellTwo.innerHTML='<input name="budget_details[]" id="budget_details_'+i+'" class="form-control"  type="text" size="50" maxlength="100"  >';
		 
		  var cellTwo = row.insertCell(3);
		  cellTwo.innerHTML='<input name="budget_amount[]" id="budget_amount_'+i+'" class="form-control"  type="text" size="10"  style="text-align:right" onblur="call_total_expenses()" >';
		  
		   var cellTwo = row.insertCell(4);	
	      var el = document.createElement('span');
		  el.innerHTML = '<input name="button" id="button_'+iteration+'" type="button" class="btn btn-info" onClick="call_add_rows()" value="+" />';
		  cellTwo.appendChild(el);
	     
	      var btnid='button_'+(iteration-1);
		  document.getElementById(btnid).style.display='none';
}
/////////////////////Remove Row////////////////////////////
function call_remove_rows()
{ 
	var tbl = document.getElementById('sample_budget'); 
	var lastRow = tbl.rows.length;
	var lastRow_count=parseInt(lastRow-2);
	var r=confirm("Confirm to remove last row!");
	if (r==true)
	{
	if (lastRow > 2) tbl.deleteRow(lastRow - 1);	 
	}
}  
function call_total_expenses()
{
          var tbl = document.getElementById('sample_budget');
          var lastRow = tbl.rows.length;
     
          var exp=0;
    for(var i=0; i < (lastRow-1); i++)
    {
        budget_amount=document.getElementById("budget_amount_"+i).value;
        exp+=Number(budget_amount);
    }
   
   document.getElementById("total_expenses").value=exp;
   var income=document.getElementById("total_income").value;
   if(income && exp)
   {
   document.getElementById("total_amount").value=Number(income)-Number(exp);
     if(document.getElementById("total_amount").value > 0)
     {
      document.getElementById("Pl").innerHTML ="Profit";
      
     }
     else
     {
        document.getElementById("Pl").innerHTML ="Non-Profit";
       
     }
   }
   
   
   
}
</script>	 
  </body>
</html>