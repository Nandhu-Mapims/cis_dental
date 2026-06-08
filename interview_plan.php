<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$edit_row_id=''; 
if($_SERVER['REQUEST_METHOD']=='POST')
{

if($_POST['Submit']=='Save')
{
$edit_row_id=$_POST['edit_row_id'];
$stage_ref_id=$_POST['stage_ref_id']; 
$stage_name=$_POST['stage_name']; 
$stage_order=$_POST['stage_order']; 
$stage_name=addslashes($stage_name);
$stage_order=addslashes($stage_order);

$sub_order1=$_POST['sub_order1']; 
$sub_stage1=$_POST['sub_stage1']; 
if($stage_ref_id=='Add New Stage')
{
$sql_query="INSERT INTO interview_stage(job_id, stage_name, s_order, created_dt, created_ip, created_by) VALUES ('$edit_row_id', '$stage_name', '$stage_order', '$a_user_dt', '$a_user_ip', '$a_username')";
$insert_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);

$sql='SELECT id FROM interview_stage WHERE del=1 AND stage_name="'.$stage_name.'" AND created_dt="'.$a_user_dt.'" AND created_ip="'.$a_user_ip.'" AND created_by="'.$a_username.'"  ORDER BY id DESC';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
$row=mysqli_fetch_array($result);
$stage_ref_id=$row[0];

}
else
{
$sql_query='UPDATE interview_stage SET 
	stage_name= "'.$stage_name.'",
	s_order= "'.$stage_order.'",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$stage_ref_id.'"';
$insert_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
}
if($insert_result)
{
for($s=0;$s<sizeof($sub_stage1);$s++)
{
$s_stage=trim(addslashes($sub_stage1[$s]));
$s_order=trim(addslashes($sub_order1[$s]));
if($s_stage)
{
$sql_query="INSERT INTO interview_substage(stage_id, sub_stage, s_order, created_dt, created_ip, created_by) VALUES ('$stage_ref_id', '$s_stage', '$s_order', '$a_user_dt', '$a_user_ip', '$a_username')";
mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
}
}
 
$report='<br><div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Successful',$stage_ref_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$stage_ref_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
} 
 }
else if($_POST['delete']=='Confirm')
{
$edit_row_id=$_POST['edit_row_id'];
$stage_ref_id=$_POST['stage_ref_id']; 
$confirm=$_POST['confirm'];
if($confirm)
{
$sql_query_del='UPDATE interview_substage SET 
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
else if($_POST['saveKit']=='saveKit')
{
$from_date=$_POST['from_date'];
$to_date=$_POST['to_date'];
$location=$_POST['location'];
$position_temp=$_POST['position'];
$position_head=$_POST['position_head'];
$notes=$_POST['notes'];
$substageid=$_POST['substageid'];

if($from_date!='')
$from_date=date('Y-m-d H:i:s',strtotime($from_date));
if($to_date!='')
$to_date=date('Y-m-d H:i:s',strtotime($to_date));
$position=implode(',',$position_temp);
$location=addslashes($location);
$notes=addslashes($notes);
if($substageid)
{
$sql_query='UPDATE interview_substage SET 
	from_date= "'.$from_date.'",
	to_date= "'.$to_date.'",
	location= "'.$location.'",
	position_head= "'.$position_head.'",
	position= "'.$position.'",
	description= "'.$notes.'",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$substageid.'"';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
}

if($result)
{
$report='<br><div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Successful',$u_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$u_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}





$edit_row_id=$_POST['edit_row_id'];
$stage_ref_id=$_POST['stage_ref_id'];
}
else if(sizeof($_POST['update'])>0)
{
$update=$_POST['update'];
foreach($update as $edit_row_id)
break;
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{


$updatestage=$_POST['updatestage'];
$sub_order=$_POST['sub_order'];
$sub_stage=$_POST['sub_stage']; 
for($s=0;$s<sizeof($sub_stage);$s++)
{
if($updatestage[$s]!='')
{
$u_id=$updatestage[$s];
$s_stage=trim(addslashes($sub_stage[$s]));
$s_order=trim(addslashes($sub_order[$s])); 

$sql_query='UPDATE interview_substage SET 
	sub_stage= "'.$s_stage.'",
	s_order= "'.$s_order.'",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$u_id.'"';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{
$report='<br><div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Successful',$u_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$u_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
}
}


$edit_row_id=$_POST['edit_row_id'];
$stage_ref_id=$_POST['stage_ref_id'];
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
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'].$basic_style_details_array['date_range'].$basic_style_details_array['drop_down'].$basic_style_details_array['time_picker'].$basic_style_details_array['drop_down']; ?> 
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
					  
					  <?PHP  if($edit_row_id=='')
					  { ?> 
					<form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >
					<div class="form-group ">
                       <label class="col-sm-1 no-padding-right"> Search</label>
                    <div class="col-sm-5"> 
										  <div class="col-xs-10 no-padding-right no-padding-left" >
										   <input class="form-control " id="search" name="search" type="text" autocomplete="off" value="<?PHP echo $_REQUEST['search']; ?>" onKeyUp="dodacheckalphanum(this)"  />
										   </div>
										   <div class="col-xs-2 no-padding-left"> 
										   <button class="btn btn-md btn-info no-radius"   title="Search" id="searchbtn" name="searchbtn"  value="Search" >&nbsp; <i class=" icon-search"></i> &nbsp; </button>  
										   </div>                                          
                                          </div>
										  
										   <div  class="col-sm-6">
										   <ul class="pagination pagination-sm pull-right">
										   <?
										
										if (ctype_alnum(str_replace(' ','',$_REQUEST['search'])) || ctype_alnum(str_replace(',','',$_REQUEST['search'])) || ctype_alnum(str_replace('-','',$_REQUEST['search'])) || ctype_alnum(str_replace('.','',$_REQUEST['search'])))
										{
										 
										  $search_string=" AND (job_title LIKE '%".addslashes($_REQUEST['search'])."%'  OR job_skill LIKE '%".addslashes($_REQUEST['search'])."%' OR created_by LIKE '%".addslashes($_REQUEST['search'])."%') ";
										  
										   $news_link_details="search=".addslashes($_REQUEST['search'])."&";
										}
										
							 		
										
										
										 
										
										 $sql_section_region='SELECT * FROM  job_post_tb WHERE del=1 AND job_enable=1  '.$search_string.' ORDER BY id DESC ';
										   $total_pages=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_region));
										  $limit=10;
										  $start=0;
										  $page=$_REQUEST['page'];
										  $pagenation_details=call_pagenation($total_pages,$url,$page,$news_link_details,$limit);
										  if($pagenation_details[1])
										  $start=$pagenation_details[1];
	  
										if(($start+$limit)>$total_pages)
										$current_count=$total_pages;
										else
										$current_count=($start+$limit);
										if($total_pages>0)
										echo 'Showing '.($start+1).' to '.($current_count).' of '.$total_pages.' entries'; 
										else
										echo 'Showing 0 to 0 of 0 entries'; 
	                                  ?>  
									  </ul>
                                </div> 
                               </div> 
							  				  
                          <table class="table table-hover" id="sample_1">
                            <thead>
                              <tr> 
                                <th>Title </th>	
								<th class="hidden-phone">Posted </th>
								<th class="hidden-phone">Status </th>		 					
                                <th></th>
                              </tr>
                            </thead>
                            <tbody>
		<?PHP  
											
	  $sql_section='SELECT * FROM  job_post_tb WHERE del=1 AND job_enable=1  '.$search_string.' ORDER BY id DESC LIMIT '.$start.','.$limit;
	 // echo $sql_section;
      $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
	   $row_count= mysqli_num_rows($result_section);
	  $counter=0;
	   
	  $priority_array=array('Low','Medium','High');
	  if($row_count>0){
	  while(($row_section=mysqli_fetch_array($result_section))!=false)
	   {			
			$p_id=$row_section['id']; 
			$t_job_ref_no=$row_section['job_ref_no'];
			$job_title=$row_section['job_title']; 
			$job_enable=$row_section['job_enable']; 
			$created_by=$row_section['created_by']; 
			$deleted_option='';
			if($job_enable==1)
			$job_enable='Process';
			else if($job_enable==2)
			$job_enable='Closed';
			else if($job_enable==3)
			$job_enable='Rejected';
			else
			{
			$job_enable='Pending'; 
			}
			if($t_job_ref_no)$t_job_ref_no.=": ";
                    echo '<tr class="odd gradeX">                
                                <td>'.$t_job_ref_no.stripslashes($job_title).'</td> 
								 <td class="hidden-phone">'.stripslashes($created_by).'</td>
								 <td class="hidden-phone">'.$job_enable.'</td>                                
                                <td nowrap>								
								
								<button class="btn btn-sm btn-primary" id="inline_save_'.$counter.'" name="update['.$counter.']"  value="'.$p_id.'" ><i class="icon-pencil"></i></button> 
														  
								</td>                                
                           </tr>';
						   $counter++;
			}
			}else{
			echo '<tr class="odd gradeX"><td colspan="4">No data available</td> </tr>';
			
			}
			?>
                           
                          
                             
                            </tbody>
                          </table>
						  <div class="col-sm-12">
						   <div  class="text-center">
								<?PHP echo  $pagenation_details[0] ?>
                          </div>
						  </div>
						  </form>						  
				      <?PHP 
					  }
					  else
					  {  
					   $sql_section='SELECT * FROM  job_post_tb WHERE del=1 AND id="'.$edit_row_id.'"';
                       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
	                   $row_section=mysqli_fetch_array($result_section); 
					   $t_job_ref_no=$row_section['job_ref_no'];
					   $t_job_title=$row_section['job_title']; 
					    $t_created_by=$row_section['created_by']; 
					   
					   $t_job_ref_no=stripslashes($t_job_ref_no);
					   $t_job_title=stripslashes($t_job_title);
					   
					  ?>
				   
				   <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post"  enctype="multipart/form-data">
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
											  <input type="hidden" id="confirm" name="confirm" value=""/> 
                                              <button class="btn btn-warning" type="submit" value="Confirm" name="delete" >Confirm</button>
                                          </div>
                                      </div>
                                  </div>
                              </div>
							      <div class="modal fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                  <div class="modal-dialog">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                              <h4 class="modal-title">Interview Kit</h4>
                                          </div>
                                          <div class="modal-body">
											<div class="form-group">
											  <label class="control-label col-sm-2" for="from_date">When<span class="text-danger" >*</span></label> <div class="col-sm-4"> <input id="from_date"   name="from_date" type="text" size="16"  maxlength="20" class="form-control dtcalendar" autocomplete="off" required > 
											  </div>
											  <label class="control-label col-sm-1" for="to_date">To<span class="text-danger" >*</span></label> <div class="col-sm-4"> <input id="to_date"   name="to_date" type="text" size="16"  maxlength="20" class="form-control dtcalendar" autocomplete="off" required > 
											  </div> 
										  </div>
										  <div class="form-group ">
                                          <label for="event_title" class="control-label col-sm-2">Where<span class="text-danger" >*</span></label><div class="col-sm-8">
										  <input class="form-control" id="location" name="location" type="text" required  /> 
                                          </div>
                                          </div>
										  <div class="form-group ">
                                          <label for="event_title" class="control-label col-sm-2">Head<span class="text-danger" >*</span></label><div class="col-sm-8">
										  <select class="form-control  input-sm" name="position_head"  id="position_head" > <option value="">--Select--</option>
                                              
											   <?PHP 
											  
																						   $sql_c_academic='SELECT * FROM  edu_setup_tb WHERE category="Category"  AND del!=0 ORDER BY category_order ASC';
        $result_student=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
        while(($rows_student=mysqli_fetch_array($result_student))!=false)
        {
                  $job_category=$rows_student['id'];
                   $category_name=$rows_student['category_name'];
				   echo '<optgroup label="'.stripslashes($category_name).'">';		
        $sql_staff_id="Select staff_id, staff_name, staff_initial from staff_profile_tb  where del=1 AND (releaving_date > DATE(NOW()) OR releaving_date='0000-00-00') AND job_category='$job_category' ORDER BY staff_id ASC ";
        $result_staff_id=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_staff_id);
        $staff_id_list='';
		$options='';
         if(mysqli_num_rows( $result_staff_id)>0){
		 	$options=' (All)';
		while(($rows_staff_id=mysqli_fetch_array($result_staff_id))!=false)
        {
        $staff_id=$rows_staff_id['staff_id'];
        $staff_name=$rows_staff_id['staff_name'];
        $staff_initial=$rows_staff_id['staff_initial'];
        if($staff_id)
        $staff_id_list.=$staff_id.',';
echo '<option value="'.$staff_id.'" >'.$staff_id.' | '.stripslashes($staff_name).' '.stripslashes($staff_initial).'</option>';
          } 
      }
	  echo '</optgroup>';		
        }
											  ?>
                                            </select>
                                          </div>
                                          </div>
										  
										  <div class="form-group ">
                                          <label for="event_title" class="control-label col-sm-2">Incharge<span class="text-danger" >*</span></label><div class="col-sm-8">
										  <select class="form-control  input-sm" name="position[]" multiple="multiple" id="position" >
                                              
											   <?PHP 
											  
																						   $sql_c_academic='SELECT * FROM  edu_setup_tb WHERE category="Category"  AND del!=0 ORDER BY category_order ASC';
        $result_student=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
        while(($rows_student=mysqli_fetch_array($result_student))!=false)
        {
                  $job_category=$rows_student['id'];
                   $category_name=$rows_student['category_name'];
				   echo '<optgroup label="'.stripslashes($category_name).'">';		
        $sql_staff_id="Select staff_id, staff_name, staff_initial from staff_profile_tb  where del=1 AND (releaving_date > DATE(NOW()) OR releaving_date='0000-00-00') AND job_category='$job_category' ORDER BY staff_id ASC ";
        $result_staff_id=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_staff_id);
        $staff_id_list='';
		$options='';
         if(mysqli_num_rows( $result_staff_id)>0){
		 	$options=' (All)';
		while(($rows_staff_id=mysqli_fetch_array($result_staff_id))!=false)
        {
        $staff_id=$rows_staff_id['staff_id'];
        $staff_name=$rows_staff_id['staff_name'];
        $staff_initial=$rows_staff_id['staff_initial'];
        if($staff_id)
        $staff_id_list.=$staff_id.',';
echo '<option value="'.$staff_id.'" >'.$staff_id.' | '.stripslashes($staff_name).' '.stripslashes($staff_initial).'</option>';
          } 
      }
	  echo '</optgroup>';		
        }
											  ?>
                                            </select>
                                          </div>
                                          </div>
										  
										  
										  <div class="form-group ">
                                          <label for="event_title" class="control-label col-sm-2">Notes</label><div class="col-sm-8">
										  <textarea class="form-control" id="notes" name="notes"></textarea>
                                          </div>
                                          </div>
								  
								  
                                          </div>
                                          <div class="modal-footer">
                                              <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
											  <input type="hidden" id="substageid" name="substageid" value=""/> 
                                              <button class="btn btn-warning" type="submit" value="saveKit" name="saveKit" >Save</button>
                                          </div>
                                      </div>
                                  </div>
                              </div>
								 <div class="form-group ">
                                        <div class="col-sm-12" style="text-align:right;"><a href="<?PHP   echo $url.''.$_REQUEST['page'].'&search='.$_REQUEST['search'] ?>" ><i class="icon-arrow-left"></i> Back</a></div>
                                  </div> 
								  
								    <div class="form-group ">
									<label for="stage_ref" class="control-label col-sm-2">Job</label>
									<div class="col-sm-8"> <?PHP echo $t_job_ref_no." : ".$t_job_title ?>  
									</div>
									</div>
									
    
									<div class="form-group ">
									<label for="stage_ref" class="control-label col-sm-2">Select Stage</label>
									<div class="col-sm-3">  
	                               <input type="hidden" name="edit_row_id" value="<?PHP  echo $edit_row_id ?>" /> 
									<select name="stage_ref_id" id="stage_ref_id" class="form-control" onChange="this.form.submit()" >
									<option value="">--Select Stage--</option>
									<?
									$ref_stage_name='';
									$ref_stage_order='';
									$sql_section='SELECT * FROM  interview_stage WHERE del=1  AND job_id="'.$edit_row_id.'" ORDER BY s_order ASC';
									$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
									$row_count= mysqli_num_rows($result_section);
									if($stage_ref_id=='Add New Stage')
									{ 
									$ref_stage_order=($row_count+1);
									echo '<option value="Add New Stage" selected>Add New Stage</option>';
									}
									else
									echo '<option value="Add New Stage">Add New Stage</option>';
									
									while(($row_section=mysqli_fetch_array($result_section))!=false)
									{			
									$s_id=$row_section['id'];
									$stage_name=$row_section['stage_name'];
									$stage_order=$row_section['s_order'];
									$stage_name=stripslashes($stage_name);
									if($s_id==$stage_ref_id)
									{
									$ref_stage_name=$stage_name;
									$ref_stage_order=$stage_order;
									echo '<option value="'.$s_id.'" selected>'.$stage_name.'</option>';
									}
									else
									echo '<option value="'.$s_id.'">'.$stage_name.'</option>';
									} 
									?> 
									</select>
									</div>
									</div>	
 
								  <?PHP if($stage_ref_id){?>  
								  
								  	<div class="form-group ">
									<label for="stage_name" class="control-label col-sm-2">Stage Name <span class="text-danger" >*</span></label>
									<div class="col-sm-3">
									<input name="stage_name" id="stage_name" class="form-control" value="<?PHP  echo  htmlentities($ref_stage_name, ENT_QUOTES) ?>" required />
									</div>
									</div>
									<div class="form-group ">
									<label for="stage_order" class="control-label col-sm-2">Stage Order <span class="text-danger" >*</span></label>
									<div class="col-sm-3">
									<input name="stage_order" id="stage_order" class="form-control" value="<?PHP  echo  htmlentities($ref_stage_order, ENT_QUOTES) ?>" required />
									</div>
									</div>
									<div class="form-group ">
                             <div class="col-sm-2"> <h4>Interviews</h4></div>
							 <div class="col-sm-3">
							  <button name="button" id="button_add1" type="button" class="btn btn-info" onClick="call_add_rows()"> + Add Interview</button> 
							  </div>
							  </div>
							  <div class="form-group ">
							  <div class="col-sm-9">
							
									   <table class="table table-hover" id="sample_1">
                            <thead>
                              <tr>
                                <th class="col-sm-2">Order</th>
                                <th class="col-sm-5">Interview</th> 
                                 <th class="col-sm-3">&nbsp;&nbsp;&nbsp;&nbsp;</th>
								<th class="col-sm-2"></th>
                              </tr>
                            </thead>
                            <tbody>
							<?PHP  
	  $counter_chapter=0;					
      if($stage_ref_id!='Add New Stage')
	  {
	  $sql_chapter='SELECT * FROM  interview_substage WHERE del=1 AND stage_id= "'.$stage_ref_id.'" ORDER BY s_order ASC';
      $result_chapter=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_chapter);
	  
	  while(($row_chapter=mysqli_fetch_array($result_chapter))!=false)
	  {			
			$s_id=$row_chapter['id'];
			$sub_stage=$row_chapter['sub_stage'];
			$sub_order=$row_chapter['s_order'];
			
			 

			$sub_stage=stripslashes($sub_stage);
					
		echo '    <tr class="odd gradeX">                              
								 <td>
								<span class="data_label_'.$counter_chapter.'">'. htmlentities($sub_order, ENT_QUOTES) .'</span>
								<input class="form-control data_text_'.$counter_chapter.'" style="display:none;" id="sub_order'.$counter_chapter.'" name="sub_order[]" type="text"  value="'.htmlentities($sub_order, ENT_QUOTES) .'" />
                                </td>  
                                <td>
								<span class="data_label_'.$counter_chapter.'">'. htmlentities($sub_stage, ENT_QUOTES) .'</span>
								<input class="form-control  data_text_'.$counter_chapter.'" style="display:none;" id="sub_stage'.$counter_chapter.'" name="sub_stage[]" type="text"  value="'.htmlentities($sub_stage, ENT_QUOTES) .'" />
								<input class="form-control "  name="s_id[]" type="hidden"  value="'.htmlentities($s_id, ENT_QUOTES) .'" />
                                </td> 
								
								<td><div class="col-sm-12"><a class="btn btn-sm btn-primary" id="inline_edit_'.$counter_chapter.'" onclick="call_edit('.$counter_chapter.')"><i class="icon-pencil"></i></a> &nbsp;<button class="btn btn-sm btn-primary" id="inline_save_'.$counter_chapter.'" name="updatestage['.$counter_chapter.']"  value="'.$s_id.'" disabled="disabled" ><i class="icon-save"></i></button> <a class="btn btn-sm btn-danger padding_8"  id="inline_delete_'.$counter_chapter.' " data-toggle="modal" href="#myModal2"  onClick="document.getElementById(\'confirm\').value=\''.$s_id.'\'" ><i class="icon-trash "></i></a></div></td> 
								
								<td><a class="btn btn-sm btn-info" id="interview_kit_'.$counter_chapter.' " data-toggle="modal" href="#myModal3" onClick="callInterviewKit(\''.$s_id.'\')"><i class="icon-pencil"></i> Edit Interview Kit</a></td> 
                              </tr>';
							 
							   $counter_chapter++;
						}
	  }
	  if($counter_chapter==0)
	  {
	  echo '    <tr class="odd gradeX">                              
				 <td><input class="form-control" name="sub_order1[]" id="sub_order1[]" type="text" value="1" />	</td>  
				<td> <input class="form-control" name="sub_stage1[]" id="sub_stage1[]" type="text"  /> </td> 
				<td> </td> 
				<td> </td> 
			  </tr>';
	   }
	  ?>
                            
							  </tbody>
							   </table>
							  
							  
							  
							  </div>
							  </div>
							  
							  	  
								  <div class="form-group"  id="f_status">
	  <div class="col-sm-offset-2 col-sm-10"><br> 
	  <button class="btn btn-danger" name="Submit" type="submit" value="Save">Save</button>
	  </div>
  </div>
								  
								  
								  <?PHP } ?>
								   
								  
								   
													   
								   
								
								    		  
		 
  <?PHP echo $report ?>
								
 
							
							 
									  <div class="form-group ">
                                        <div class="col-sm-12" style="text-align:right;"><a href="<?PHP   echo $url.''.$_REQUEST['page'].'&search='.$_REQUEST['search'] ?>" ><i class="icon-arrow-left"></i> Back</a></div>
                                  </div>
								
                                  </form>
                              </div>
							   <?PHP  } ?>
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

   <?PHP  echo $basic_js_details_array['basic'].$basic_js_details_array['advance'];  
  if($stage_ref_id && $stage_ref_id!='Add New Stage')
  {
   echo  $basic_js_details_array['drop_down'].$basic_js_details_array['text_editor'].$basic_js_details_array['date_time_picker'];  
   ?>
   <script>
   function callInterviewKit(ID)
   { 
    $("#substageid").val('');
     if(ID)
	 {
	 $.ajax({
		type:"GET",
		url:"interview_plan_more.php?id="+ID+"&flag=1",
		cache:false,
		success:function(rsponse)
		{		
	 var obj = jQuery.parseJSON(rsponse); 
 
	 $.each( obj, function( key, value ) { 
	 
		if(key=='position_array')
		{  
		var position_list = document.getElementById('position');
		 
		for(var i = 0; i < position_list.options.length; i++){   
		  if($.inArray(position_list.options[i].value, value )>=0 && position_list.options[i].value!='')
		   position_list.options[i].selected=true;
		  else
		   position_list.options[i].selected=false;  
		}
		}
		else
		$("#"+key).val(value);
		
	 });
	 $('#position').change(function(){}).multipleSelect({ });
	$('#from_date').datetimepicker({
  	format: "DD-MM-YYYY HH:mm"});
    $('#to_date').datetimepicker({
  	format: "DD-MM-YYYY HH:mm",
        useCurrent: false
    });
    $("#from_date").on("dp.change", function (e) {
        $('#to_date').data("DateTimePicker").minDate(e.date);
    });
    $("#to_date").on("dp.change", function (e) {
        $('#from_date').data("DateTimePicker").maxDate(e.date);
    });
	
		}
	 });
	 }
   } 

$(function() {

$('#from_date').datetimepicker({
  	format: "DD-MM-YYYY HH:mm"});
    $('#to_date').datetimepicker({
  	format: "DD-MM-YYYY HH:mm",
        useCurrent: false
    });
    $("#from_date").on("dp.change", function (e) {
        $('#to_date').data("DateTimePicker").minDate(e.date);
    });
    $("#to_date").on("dp.change", function (e) {
        $('#from_date').data("DateTimePicker").maxDate(e.date);
    });


 });
   </script>
   <?PHP 
  }
   ?>
   <script>
//////////////////////////Row Add//////////////////////////
function call_add_rows()
{
          var tbl = document.getElementById('sample_1');
          var lastRow = tbl.rows.length;
		  
		  
          var iteration = lastRow; 
          var row = tbl.insertRow(lastRow);
		  row.className='odd gradeX';
		  
		  var cellTwo = row.insertCell(0);	
	      var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control';
          el.name = 'sub_order1[]';
		  el.id = 'sub_order1[]';
		  el.value =iteration;
		  cellTwo.appendChild(el);
		    
		
		  var cellTwo = row.insertCell(1);	
	      var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control';
          el.name = 'sub_stage1[]';
		  el.id = 'sub_stage1[]';
		  cellTwo.appendChild(el); 
		  
		  var cellTwo = row.insertCell(2);	
		   var cellTwo = row.insertCell(3);	

 }
 
 
 function call_edit(id)
{
if($("#inline_save_"+id).is(":disabled"))
{
$("#inline_save_"+id).prop("disabled",false);
$("#inline_save_"+id).removeClass("btn-primary");
$("#inline_save_"+id).addClass("btn-success");
$("#inline_edit_"+id+" i").removeClass("icon-pencil");
$("#inline_edit_"+id+" i").addClass("icon-reply");
$(".data_label_"+id).css("display","none");
$(".data_text_"+id).css("display", "block");
}
else
{
$("#inline_save_"+id).prop("disabled",true);
$("#inline_save_"+id).removeClass("btn-success");
$("#inline_save_"+id).addClass("btn-primary");
$("#inline_edit_"+id+" i").removeClass("icon-reply");
$("#inline_edit_"+id+" i").addClass("icon-pencil");
$(".data_label_"+id).css("display","block");
$(".data_text_"+id).css("display", "none");
}

}

 $(document).ready(function() { 
$('#position').change(function(){}).multipleSelect({ });
});
 </script>


  </body>
</html>
