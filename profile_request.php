<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$all_region_list='';
if($_SERVER['REQUEST_METHOD']=='POST')
{
 if($_POST['Submit']=='Save' || sizeof($_POST['PositionDelete'])>0)
{
$form_reset=$_POST['form_reset'];
if($_SESSION['check_form_submit']!=$form_reset)
{
$_SESSION['check_form_submit']=$form_reset;
  if($_POST['Submit']=='Save')
{
$position=$_POST['position']; 
$member_id=$_POST['candidate_id'];
$pid=$_POST['pid'];
$member_level=$_POST['member_level'];
$from_date=$_POST['from_date'];
$to_date=$_POST['to_date'];
$join_date=$_POST['doj'];
 if($join_date)$join_date=date('Y-m-d',strtotime($join_date));

$sql_query1='UPDATE telephonic_interview_tb SET 
	join_date= "'.$join_date.'",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where candidate_id = "'.$member_id.'" AND del=1';	
mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query1);	
$sql_query1='UPDATE interview_postion SET 
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where member_id = "'.$member_id.'" AND del=1';	
mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query1);	
for($p=0;$p<sizeof($position);$p++)
{
$region_temp='region_'.$p;
$depart_temp='department_'.$p;
$mregion=array();
$mregion=$_POST[$region_temp];
$mregion_list='';
if(sizeof($mregion)>0)
{
sort($mregion);
foreach($mregion as $value)
if($value!='')
$mregion_list.=$value.',';
$mregion_list=substr($mregion_list,0,-1);
}

$mdepart=$_POST[$depart_temp];
$mdepart_list='';
if(sizeof($mdepart)>0)
{
sort($mdepart);
foreach($mdepart as $value)
if($value!='')
$mdepart_list.=$value.',';
$mdepart_list=substr($mdepart_list,0,-1);
}

if($from_date[$p]!='')
$from_date[$p]=date('Y-m-d',strtotime($from_date[$p]));
else
$from_date[$p]='';

if($to_date[$p]!='')
$to_date[$p]=date('Y-m-d',strtotime($to_date[$p]));
else
$to_date[$p]='';

if($pid[$p]=='')
{
if($position[$p]!='')
{
$sql_query="INSERT INTO interview_postion(member_id, position, department, region, member_level, from_date, to_date, created_dt, created_ip, created_by) VALUES ('$member_id', '$position[$p]', '$mdepart_list',  '$mregion_list', '$member_level[$p]', '$from_date[$p]', '$to_date[$p]', '$a_user_dt', '$a_user_ip', '$a_username')";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
}
}
else
{
$sql_query='UPDATE interview_postion SET 
	del= "1",
	position= "'.$position[$p].'",
	department= "'.$mdepart_list.'",
	region= "'.$mregion_list.'",
	member_level= "'.$member_level[$p].'", 
	from_date= "'.$from_date[$p].'", 
	to_date= "'.$to_date[$p].'",	
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$pid[$p].'"';	
	
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
} 
}

 
if($result)
{
$report='<br><div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,$opt,'Successful',$member_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,$opt,'Unsuccessful',$member_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

}
else if(sizeof($_POST['PositionDelete'])>0)
{ 
$PositionDelete=$_POST['PositionDelete'];
foreach($PositionDelete as $confirm)
break;


$sql_query='UPDATE interview_postion SET 
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$confirm.'" AND del=1';	


$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{
$report1='<br><div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are deleted...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Successful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report1='<br><div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Unsuccessful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

							  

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
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'].$basic_style_details_array['date_range'].$basic_style_details_array['drop_down']; ?>
    <!-- HTML5 shim and Respond.js IE8 support of HTML5 tooltipss and media queries -->
    <!--[if lt IE 9]>
      <script src="js/html5shiv.js"></script>
      <script src="js/respond.min.js"></script>
    <![endif]-->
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
	  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
	  else
	  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
	   ?>
     <div id="top_notification"><div class="top_notification_message"><?PHP echo $report; ?></div></div>
	  
                  <div class="col-lg-12">
				  <section class="panel">
							 
                          <div class="panel-body"> 					  
							  
						  <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post"  enctype="multipart/form-data">
								  <div class="form-group ">
                                          <label for="news_title" class="control-label col-sm-2">Select Job<span class="text-danger" >*</span></label>
										  <div class="col-sm-3"> 
										  <select class="form-control  input-sm" name="job_ref_no" id="job_ref_no" onChange="<?PHP if($_POST['candidate_id']) echo "candidate_id.value='';" ?> this.form.submit()" >
                                              <option value="">--Select--</option>
											   <?PHP 
$final_job_details=array();
									$sql_sel = "SELECT DISTINCT A.job_ref_no, A.job_title FROM job_post_tb AS A INNER JOIN resumes_tb AS B ON A.job_ref_no=B.job_ref_no INNER JOIN  telephonic_interview_tb AS C ON B.id=C.candidate_id  WHERE A.del = 1 AND A.job_ref_no!='' AND A.job_enable=1 AND (B.del=1 OR B.del=2) AND B.w_select=1 AND C.del=1  AND C.telephonic_sel=1 AND C.technical_schedule!='0000-00-00 00:00:00' AND C.technical_sel=1 AND C.general_sel=1 AND C.send_offer=1 ORDER BY A.id DESC"; 
	$result_sel = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sel); 
	while (($rows_sel=mysqli_fetch_array($result_sel))!=false)
	{ 
	 $job_ref_no =$rows_sel['job_ref_no'];
	 $job_title =$rows_sel['job_title'];
	 $job_title=stripslashes($job_title);
	if($_REQUEST['job_ref_no']==$job_ref_no)
	{
	$final_job_details['job_id']=$job_ref_no;
	$final_job_details['job_title']=$job_title;
	 echo"<option value='$job_ref_no' selected>$job_ref_no - $job_title</option>"; 
	 }
	else
	 echo"<option value='$job_ref_no'>$job_ref_no - $job_title</option>";		
		}
											  ?>
                                            </select>
                                          </div>
                                  </div>	
								  
								  
						<?PHP if($_REQUEST['job_ref_no']) { ?>		  
								  
								  <div class="form-group ">
                                          <label for="news_title" class="control-label col-sm-2">Select Candidate<span class="text-danger" >*</span></label>
										  <div class="col-sm-3"> 
										  <select class="form-control  input-sm" name="candidate_id" id="candidate_id" onChange="this.form.submit()" >
                                              <option value="">--Select--</option>
											   <?PHP 
											   
	  $job_id_ref=$_REQUEST['job_ref_no'];									
      $sql_section='SELECT A.id,  A.title, A.first_name, A.last_name, A.mobile, A.email_id, B.join_date, B.profile_created  FROM  resumes_tb AS A INNER JOIN telephonic_interview_tb AS B ON A.id=B.candidate_id  WHERE (A.del=1 OR A.del=2) AND A.job_ref_no="'.$job_id_ref.'" AND A.w_select=1 AND B.del=1  AND B.telephonic_sel=1 AND B.technical_schedule!="0000-00-00 00:00:00" AND B.technical_sel=1 AND B.general_sel=1 AND B.send_offer=1 ORDER BY B.profile_created ASC, A.first_name ASC, A.last_name ASC';	
      $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
	  while(($row_section=mysqli_fetch_array($result_section))!=false)
	   {			
			$c_id=$row_section[0];
			$title=$row_section[1];
			$first_name=$row_section[2];
			$last_name=$row_section[3];
			$mobile=$row_section[4];
			$email_id=$row_section[5];
			$join_date=$row_section[6];
			$profile_created=$row_section[7];
			$name=$title." ".$first_name." ".$last_name; 
			if($profile_created==1)
			$mbg='style="background-color:#D3E9A7;"';
			else
			$mbg='';
			if($c_id==$_POST['candidate_id'])
			{
			if($join_date!='0000-00-00' && $join_date)
			$join_date=date('d-m-Y');
			else
			$join_date='';
			$final_job_details['cid']='C'.str_pad($c_id,4,'0',STR_PAD_LEFT);
			$final_job_details['name']=stripslashes($name);
			$final_job_details['mobile']=stripslashes($mobile);
			$final_job_details['email']=stripslashes($email_id); 
			$final_job_details['profile_created']=stripslashes($profile_created);
			$final_job_details['join_date']=$join_date;
			
			echo '<option value="'.$c_id.'" selected title="'.stripslashes($email_id).'" '.$mbg.'>C'.str_pad($c_id,4,'0',STR_PAD_LEFT).' - '.stripslashes($name).'</option>';
			}
			else
			echo '<option value="'.$c_id.'" title="'.stripslashes($email_id).'" '.$mbg.'>C'.str_pad($c_id,4,'0',STR_PAD_LEFT).' - '.stripslashes($name).'</option>';
			
     } 
											  ?>
                                            </select>
                                          </div>
                                  </div>				    
							
<?PHP 	 
$member_id_ref=$_POST['candidate_id'];
if($member_id_ref )	
{
				echo '<div class="form-group">
				<label class="col-sm-2">Job
				</label><div class="col-sm-8">'.$final_job_details['job_id'].' | '.$final_job_details['job_title'].'</div>
				</div>
				<div class="form-group">
				<label class="col-sm-2">Candidate
				</label>
				<div class="col-sm-8">'.$final_job_details['cid'].' | '.$final_job_details['name'].'</div>
				</div>
				<div class="form-group">
				<label class="col-sm-2">Mobile
				</label>
				<div class="col-sm-8">'.$final_job_details['mobile'].'</div>
				</div>
				<div class="form-group">
				<label class="col-sm-2">Email
				</label>				
				<div class="col-sm-8">'.$final_job_details['email'].'</div>
				</div>';

 if($final_job_details['profile_created']==0)
{	
               echo '<div class="form-group">
				<label class="col-sm-2">Joining Date
				</label>				
				<div class="col-sm-2"><input id="doj"  name="doj" type="text" size="16"  maxlength="10" class="form-control join_datepicker" value="'.$final_job_details['join_date'].'" required></div>
				</div>';
								  
							$sqlp='SELECT * FROM  interview_postion WHERE del=1 and member_id="'.$member_id_ref.'" ORDER BY id ASC ';
						 
							$resultp=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sqlp);
							$total_counterp=mysqli_num_rows($resultp);
					 
							if($total_counterp>0)
							{
							
						 echo '<div class="form-group">
							  <div class="col-sm-12">
							
									   <table class="table table-hover" id="sample_2">
                            <thead>
                              <tr>                               
                                <th class="col-sm-2">Region</th>
                                <th class="col-sm-2">Department</th>
								<th class="col-sm-2">Position</th>
								<th class="col-sm-2">Level</th>
								<th class="col-sm-2">From</th>
								<th class="col-sm-2">To</th>
								<th class="col-sm-1"></th>
                              </tr>
                            </thead>
                            <tbody>';
							
							$counter=0;
							while(($rowp=mysqli_fetch_array($resultp))!=false)
							{
							$mempositionid=$rowp['id'];
							$memposition=$rowp['position'];
							$region=$rowp['region'];
							$department=$rowp['department'];
							
							$amember_level=$rowp['member_level'];
							$afrom_date=$rowp['from_date'];
							$ato_date=$rowp['to_date'];
						
							$region_list=array();
							$region_list=explode(',',$region);
							
							$department_list=array();
							$department_list=explode(',',$department);
							
							if($afrom_date && $afrom_date!='0000-00-00')
							{
							$afrom_date=date('d-m-Y',strtotime($afrom_date));
							$str2=', startDate: "'.$afrom_date.'"';
							}
							else
							{
							$afrom_date='';
							$str2='';
							}
									
							if($ato_date && $ato_date!='0000-00-00')
							{
							$ato_date=date('d-m-Y',strtotime($ato_date));
							$str1=', endDate: "'.$ato_date.'"';
							}
							else
							{
							$ato_date='';
							$str1='';
							}

$date_reference_details.=' $("#from_date_'.$counter.'").datepicker({format: "dd-mm-yyyy", autoclose: true, todayHighlight: true '.$str1.' }); $("#to_date_'.$counter.'").datepicker({format: "dd-mm-yyyy", autoclose: true, todayHighlight: true '.$str2.' }); $("#from_date_'.$counter.'").change(function() {var fdt=$("#from_date_'.$counter.'").val();if(fdt){$("#to_date_'.$counter.'").datepicker("remove");$("#to_date_'.$counter.'").datepicker({format: "dd-mm-yyyy", startDate: fdt, autoclose: true, todayHighlight: true });}}); $("#to_date_'.$counter.'").change(function() {var fdt=$("#to_date_'.$counter.'").val();if(fdt){$("#from_date_'.$counter.'").datepicker("remove");$("#from_date_'.$counter.'").datepicker({format: "dd-mm-yyyy", endDate: fdt, autoclose: true, todayHighlight: true });}});';

							?>
							
							<tr class="odd gradeX">                              
                          <td>
								<select class="form-control  input-sm" name="region_<?PHP  echo $counter ?>[]" multiple="multiple" id="region<?PHP  echo $counter ?>" required >
											   <?PHP  
											   
											   $region_js.='$("#region'.$counter.'").dropdownchecklist({firstItemChecksAll: true});';
											   
											   $region_option='';
											  $sql='SELECT Distinct(region_id),region  FROM web_region_setup WHERE del=1 ORDER BY region ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
						if(mysqli_num_rows($result)>1)
												{
												 $region_option='<option value="">All</option>';
												 echo '<option value="">All</option>';
												 }						while(($row=mysqli_fetch_array($result))!=false)
												{
												$region_id=$row[0];
												$region=$row[1]; 
												if(in_array($region_id,$region_list))
												echo '<option value="'.$region_id.'" selected="selected">'.stripslashes($region).'</option>';
												else
												echo '<option value="'.$region_id.'">'.stripslashes($region).'</option>';
												
												$region_option.='<option value="'.$region_id.'">'.stripslashes($region).'</option>';
												}
												$region_option.='</select>';
											  ?>
                                            </select>
								</td>
                                <td>
							
								<input type="hidden" name="pid[]" value="<?PHP  echo $mempositionid ?>" />
							<select class="form-control  input-sm" name="position[]" id="position[]" required onChange="call_department(this.value,<?PHP  echo $counter ?>)" >
                                              <option value="">--Select--</option>
											   <?PHP  
											    $position_option='';
											  $sql='SELECT id,position  FROM web_positions_setup WHERE del=1 ORDER BY position ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
												while(($row=mysqli_fetch_array($result))!=false)
												{
												$postion_id=$row[0];
												$position=$row[1]; 
												if($memposition==$postion_id)
												echo '<option value="'.$postion_id.'" selected="selected">'.stripslashes($position).'</option>';
												else
												echo '<option value="'.$postion_id.'">'.stripslashes($position).'</option>';
												
												 $position_option.='<option value="'.$postion_id.'">'.stripslashes($position).'</option>';
												}
												$position_option.='</select>';
											  ?>
                                            </select>
											</td> 
											<td id="depart_<?PHP  echo $counter ?>">
							<select class="form-control  input-sm" name="department_<?PHP  echo $counter ?>[]" multiple="multiple" id="department<?PHP  echo $counter ?>" required ><option value="">All</option>
											   <?PHP  
											   
											   $region_js.='$("#department'.$counter.'").dropdownchecklist({firstItemChecksAll: true});';
											  $sql='SELECT id, department   FROM web_positions_dept WHERE del=1 AND position  = "'.$memposition.'" ORDER BY department ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
												while(($row=mysqli_fetch_array($result))!=false)
												{
												$dept_id=$row[0];
												$dept=$row[1]; 
												if(in_array($dept_id,$department_list))
												echo '<option value="'.$dept_id.'" selected="selected">'.stripslashes($dept).'</option>';
												else
												echo '<option value="'.$dept_id.'">'.stripslashes($dept).'</option>';
												}
											  ?>
                                          
                                            </select>
											</td> 
								
								<td  >
								  
								 
								  <select class="form-control  input-sm" name="member_level[]" id="member_level0" required >
                                              <option value="">--Select--</option>
											   <?PHP 
											   $levels_option=''; 
											  $sql='SELECT id,level_title  FROM web_member_level_setup WHERE del=1 ORDER BY id ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
												while(($row=mysqli_fetch_array($result))!=false)
												{
												$level_id=$row[0];
												$level_title=$row[1]; 
												if($amember_level==$level_id)
												echo '<option value="'.$level_id.'" selected>'.stripslashes($level_title).'</option>';
												else
												echo '<option value="'.$level_id.'">'.stripslashes($level_title).'</option>';
												
											$levels_option.='<option value="'.$level_id.'">'.stripslashes($level_title).'</option>';
												}
											  ?>
                                            </select>
											
											 
								</td>
								<td> <input id="from_date_<?PHP echo $counter; ?>"  name="from_date[]" type="text" size="50"  maxlength="10" class="form-control input-sm" required value="<?PHP echo $afrom_date; ?>" ></td>
								<td> <input id="to_date_<?PHP echo $counter; ?>"  name="to_date[]" type="text" size="50"  maxlength="10" class="form-control input-sm"  value="<?PHP echo $ato_date; ?>" ></td>
								
								<td>
								<?PHP  
								if($counter>0)
								echo '<button class="btn btn-danger" name="PositionDelete['.$counter.']" type="submit" value="'.$mempositionid.'">Del</button></td>';
								
                                ?>
                              </tr>
							  
                          
							<?PHP 
							$counter++;
							}
							
							echo '</tbody>
							  
							  </table>
							  <table width="100%">
							  <tr>
							  <td colspan="2" align="right">
							 <input name="button" id="button_add1" type="button" class="btn btn-info fbutton_add" onClick="call_add_position()" value="+" />
							</td>
							 <td >&nbsp;
							
							</td>
							</tr>
							</table>
							  
							  </div>
							  </div>';
							}
							else
							{
							?>
							
							
							<div class="form-group">
							  <div class="col-sm-12">
							
									   <table class="table table-hover" id="sample_2">
                            <thead>
                              <tr>                               
                                <th class="col-sm-2">Region</th>
                                <th class="col-sm-2">Department</th>
								<th class="col-sm-2">Position</th>
								<th class="col-sm-2">Level</th>
								<th class="col-sm-2">From</th>
								<th class="col-sm-2">To</th>
								<th class="col-sm-1"></th>
                              </tr>
                            </thead>
                            <tbody>
						
				
							
							
							<tr class="odd gradeX">                              
                          <td >
								<select class="form-control  input-sm" name="region_0[]" multiple="multiple" id="region0" required >
											   <?PHP  
											   $region_option='';
											   $region_js.='$("#region0").dropdownchecklist({firstItemChecksAll: true});';
											   
											  $sql='SELECT Distinct(region_id),region  FROM web_region_setup WHERE del=1 ORDER BY region ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
if(mysqli_num_rows($result)>1)
												{
												 $region_option='<option value="">All</option>';
												 echo '<option value="">All</option>';
												 }

											while(($row=mysqli_fetch_array($result))!=false)
												{
												$region_id=$row[0];
												$region=$row[1]; 
												echo '<option value="'.$region_id.'">'.stripslashes($region).'</option>';
												$region_option.='<option value="'.$region_id.'">'.stripslashes($region).'</option>';
												}
												$region_option.='</select>';
											  ?>
                                            </select>
								</td>
                                <td>
							<select class="form-control  input-sm" name="position[]" id="position[]" required onChange="call_department(this.value,0)" >
                                              <option value="">--Select--</option>
											   <?PHP  
											    $position_option='';
											  $sql='SELECT id,position  FROM web_positions_setup WHERE del=1 ORDER BY position ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
												while(($row=mysqli_fetch_array($result))!=false)
												{
												$postion_id=$row[0];
												$position=$row[1]; 
												echo '<option value="'.$postion_id.'">'.stripslashes($position).'</option>';
												 $position_option.='<option value="'.$postion_id.'">'.stripslashes($position).'</option>';
												}
												$position_option.='</select>';
											  ?>
                                            </select>
											</td> 
											<td  id="depart_0">
											
							<select class="form-control  input-sm" name="department_0[]" multiple="multiple" id="department0" required >
                                          
                                            </select>
											</td> 
								
									<td  >
								  
								 
								  <select class="form-control  input-sm" name="member_level[]" id="member_level0" required >
                                              <option value="">--Select--</option>
											   <?PHP  
											  $sql='SELECT id,level_title  FROM web_member_level_setup WHERE del=1 ORDER BY id ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
												while(($row=mysqli_fetch_array($result))!=false)
												{
												$level_id=$row[0];
												$level_title=$row[1]; 
												echo '<option value="'.$level_id.'">'.stripslashes($level_title).'</option>';
											$levels_option.='<option value="'.$level_id.'">'.stripslashes($level_title).'</option>';
												}
											  ?>
                                            </select>
											
											 
								</td>
								<td> <input id="from_date_0"  name="from_date[]" type="text" size="50"  maxlength="10" class="form-control  input-sm" required ></td>
								<td> <input id="to_date_0"  name="to_date[]" type="text" size="50"  maxlength="10" class="form-control  input-sm"  ></td>
								
								<td></td>
								
                                
                              </tr>
							  <?
$date_reference_details=' $("#from_date_0").datepicker({format: "dd-mm-yyyy", autoclose: true, todayHighlight: true }); $("#to_date_0").datepicker({format: "dd-mm-yyyy", autoclose: true, todayHighlight: true }); $("#from_date_0").change(function() {var fdt=$("#from_date_0").val();if(fdt){$("#to_date_0").datepicker("remove");$("#to_date_0").datepicker({format: "dd-mm-yyyy", startDate: fdt, autoclose: true, todayHighlight: true });}}); $("#to_date_0").change(function() {var fdt=$("#to_date_0").val();if(fdt){$("#from_date_0").datepicker("remove");$("#from_date_0").datepicker({format: "dd-mm-yyyy", endDate: fdt, autoclose: true, todayHighlight: true });}});';
							  ?>
							  </tbody>
							  
							  </table>
							  <table width="100%">
							  <tr>
							  <td colspan="2" align="right">
							 <input name="button" id="button_add1" type="button" class="btn btn-info fbutton_add" onClick="call_add_position()" value="+" />
							</td>
							 <td >&nbsp;
							
							</td>
							</tr>
							</table>
							  
							  </div>
							  </div>
							  
							<?PHP 
							
							}
						
echo ' 
   <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Save" >Save</button>  <input type="hidden" name="form_reset" value="'.date('His').rand(0000,1111).'" />
                                          </div>
                                      </div>
									  ';								   	
}
else
{
$sqlp='SELECT * FROM  interview_postion WHERE del=1 and member_id="'.$member_id_ref.'" ORDER BY id ASC ';
$resultp=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sqlp);
$total_counterp=mysqli_num_rows($resultp);
if($total_counterp>0)
{

echo '<div class="row">
<div class="col-sm-12">
<table class="table table-hover" id="sample_2">
<thead>
<tr>                               
<th class="col-sm-2">Region</th>
<th class="col-sm-2">Department</th>
<th class="col-sm-2">Position</th>
<th class="col-sm-2">Level</th>
<th class="col-sm-2">From</th>
<th class="col-sm-2">To</th> 
</tr>
</thead>
<tbody>';

$counter=0;
while(($rowp=mysqli_fetch_array($resultp))!=false)
{
$mposition=$rowp['position'];
$mregion=$rowp['region'];
$department=$rowp['department'];

$amember_level=$rowp['member_level'];
$afrom_date=$rowp['from_date'];
$ato_date=$rowp['to_date'];

if($afrom_date && $afrom_date!='0000-00-00')
$afrom_date=date('d-m-Y',strtotime($afrom_date));
else
$afrom_date='';

if($ato_date && $ato_date!='0000-00-00')
$ato_date=date('d-m-Y',strtotime($ato_date));
else
$ato_date='';


$sql_position='SELECT position FROM  web_positions_setup WHERE del=1 and id = "'.$mposition.'"';
$result_position=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_position);
$row_position=mysqli_fetch_array($result_position);		
$position_name=$row_position['position'];

$sql_level='SELECT level_title FROM web_member_level_setup WHERE del=1 and id = "'.$amember_level.'"';
$result_level=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_level);
$row_level=mysqli_fetch_array($result_level); 
$amember_level=$row_level['level_title']; 


$region_list=explode(',',$mregion);
$region_list_details='';
foreach($region_list as $val)
{
if($val!='')
{
$sql_region='SELECT region  FROM web_region_setup WHERE del=1 AND region_id="'.$val.'"';
$result_region=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_region);
$row_region=mysqli_fetch_array($result_region);
$reg=$row_region['region'];	
$region_list_details.=$reg.', ';
}
}
$region_list_details=substr($region_list_details,0,-2);

$department_list=array();
$department_list=explode(',',$department);
$department_list_details='';
foreach($department_list as $val)
{
if($val!='')
{
$sql_region='SELECT department  FROM web_positions_dept WHERE del=1 AND id="'.$val.'"';
$result_region=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_region);
$row_region=mysqli_fetch_array($result_region);
$reg=$row_region['department'];	
$department_list_details.=$reg.', ';
}
}
$department_list_details=substr($department_list_details,0,-2);

echo ' 							 
<tr class="odd gradeX">                              
<td>'.$region_list_details.'</td>
	<td>'.$position_name.'</td>
<td>'.$department_list_details.'</td> 

<td>'.$amember_level.'</td>
<td>'.$afrom_date.'</td>
<td>'.$ato_date.'</td>								
</tr> ';
}			

echo '</tbody></table></div></div>';

}
							
						
}				 

}
}
?>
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
  <span id="update_script">  </span>
  <?PHP     echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'].$basic_js_details_array['date_range'].$basic_js_details_array['advance'].$basic_js_details_array['drop_down']; ?>
<script>$(document).ready(function() {
$('.join_datepicker').datepicker({startDate: "<?PHP    echo date('d-m-Y') ?>", format: "dd-mm-yyyy", autoclose: true });
<?PHP  echo $region_js ?>   <?PHP echo $date_reference_details; ?>});

//////////////////////////Row Add//////////////////////////
function call_add_position()
{
          var tbl = document.getElementById('sample_2');
          var lastRow = tbl.rows.length;
		  var position_option='<?PHP  echo addslashes($position_option); ?>';
		  var region_option='<?PHP   echo addslashes($region_option); ?>';
		  var levels_option='<?PHP   echo addslashes($levels_option); ?>';
		  
		  
          var iteration = lastRow;
		  var it = parseInt(iteration)-1
          var row = tbl.insertRow(lastRow);
		  row.className='odd gradeX';
	    
		var cellTwo = row.insertCell(0);	 
	       cellTwo.innerHTML ='<select class="form-control  input-sm" name="region_'+it+'[]" multiple="multiple" id="region'+it+'" required >'+region_option; 
		  
		   var cellTwo = row.insertCell(1); 
	       cellTwo.innerHTML ='<select class="form-control  input-sm" name="position[]" id="position[]" required onChange="call_department(this.value,'+it+')" ><option value="">--Select--</option>'+position_option;
		   
		   var cellTwo = row.insertCell(2);	 
		   cellTwo.id='depart_'+it;	 	
	       cellTwo.innerHTML ='<select class="form-control  input-sm" name="department_'+it+'[]" multiple="multiple" id="department'+it+'" required ></select>'; 	  
		  
		   var cellTwo = row.insertCell(3);	 
	       cellTwo.innerHTML ='  <select class="form-control  input-sm" name="member_level[]" id="member_level'+it+'" required ><option value="">--Select--</option>'+levels_option; 
		  
		 var cellTwo = row.insertCell(4);	 
	       cellTwo.innerHTML ='<input id="from_date_'+it+'"  name="from_date[]" type="text" size="50"  maxlength="10" class="form-control mdatepicker  input-sm"  >'; 
		   
		   var cellTwo = row.insertCell(5);	 
	       cellTwo.innerHTML ='<input id="to_date_'+it+'"  name="to_date[]" type="text" size="50"  maxlength="10" class="form-control mdatepicker  input-sm"  >';  
		  
		  
		  
		  $('.fbutton_add').remove();
		  
		  var cellTwo = row.insertCell(6);	
		  cellTwo.className='col-sm-2';	
	      var el = document.createElement('span');
		  el.innerHTML = '<input name="button" id="button_'+(iteration)+'" type="button" class="btn btn-info fbutton_add" onClick="call_add_position()" value="+" />';
		  cellTwo.appendChild(el);
		  
		  

        $("#region"+it).dropdownchecklist({firstItemChecksAll: true});
	$("#department"+it).dropdownchecklist({firstItemChecksAll: true});
	$( "#update_script" ).append(unescape('%3Cscript%3E')+'$(document).ready(function() {  $("#from_date_'+it+'").datepicker({format: "dd-mm-yyyy", autoclose: true, todayHighlight: true }); $("#to_date_'+it+'").datepicker({format: "dd-mm-yyyy", autoclose: true, todayHighlight: true }); $("#from_date_'+it+'").change(function() {var fdt=$("#from_date_'+it+'").val();if(fdt){$("#to_date_'+it+'").datepicker("remove");$("#to_date_'+it+'").datepicker({format: "dd-mm-yyyy", startDate: fdt, autoclose: true, todayHighlight: true });}}); $("#to_date_'+it+'").change(function() {var fdt=$("#to_date_'+it+'").val();if(fdt){$("#from_date_'+it+'").datepicker("remove");$("#from_date_'+it+'").datepicker({format: "dd-mm-yyyy", endDate: fdt, autoclose: true, todayHighlight: true });}}); });'+unescape('%3C/script%3E')); 
		   
 }
 
 
 function call_department(position,id)
{
$('#depart_'+id).html('<div class="col-sm-10"> <select class="form-control  input-sm" name="department_'+id+'[]" multiple="multiple" id="department'+id+'" required > </select></div>');

if(position!='')
{	
$.ajax({
		type:"GET",
		url:"account_add_more.php?position="+position+"&flag=1",
		cache:false,
		async: false,
		success:function(rsponse)
		{
			var array_return = rsponse.split( "^" );	
			document.getElementById('depart_'+id).innerHTML='<select class="form-control  input-sm" name="department_'+id+'[]" multiple="multiple" id="department'+id+'" required ><option value="">All</option>'+array_return+'</select>';	
			$('#ddcl-department'+id).remove();
            $('#ddcl-department'+id+'-ddw').remove();
		    $("#department"+id).dropdownchecklist({firstItemChecksAll: true});	
		}
	});	
}

}

</script>
  </body>
</html>