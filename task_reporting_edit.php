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
if($_POST['delete']=='Confirm')
{
$confirm=$_POST['confirm'];


$sql_query='UPDATE t_task_reporting SET 
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where group_id = "'.$confirm.'"';	

$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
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

$edit_row_id=$_POST['edit_row_id'];


$region_from=$_POST['region_from'];
$region_to=$_POST['region_to'];
$position_from_temp=$_POST['position_from'];
$position_to=$_POST['position_to'];


$sql_query='UPDATE t_task_reporting SET 
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where group_id = "'.$edit_row_id.'" and del=1';	
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);


foreach($position_to as $value)
{

foreach($position_from_temp as $postion_val)
{
if($postion_val)
{
$fpos_temp=array();
$fpos_temp=explode('___',$postion_val);
$department_from=$fpos_temp[0];
$desigantion_from=$fpos_temp[1];
$value=trim($value);
$tpos_temp=array();
$tpos_temp=explode('___',$value);

$dept_to=$tpos_temp[0];
$desig_to=$tpos_temp[1];
if($dept_to!='')
{

$sql_query="INSERT INTO t_task_reporting(group_id, category_from, category_to, department_from, designation_from, department_to, designation_to, created_dt, created_ip, created_by) VALUES ('$edit_row_id', '$region_from', '$region_to', '$department_from', '$desigantion_from', '$dept_to', '$desig_to', '$a_user_dt', '$a_user_ip', '$a_username') ";

$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
}
}
}
}

if($result)
{
$report='<br><div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Successful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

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
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down']; ?>
     
  </head>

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
			  echo '<aside class="profile-info container col-lg-12">';
			   ?>
							  
                  <div class="col-lg-12">
				  
				  <section class="panel">
				  
                      <div class="panel-body"> 		 
					  
					  <?PHP   
					  	
					  if($edit_row_id=='')
					  { 
					    $position_order=array();
						$region_order=array();
					    $ref_region_id=array();
						$ref_region_id['All']="All Region";
						$sql='SELECT id,category_name  FROM edu_setup_tb WHERE del=1 AND category="Category" ORDER BY category_order ASC';
						$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
						while(($row=mysqli_fetch_array($result))!=false)
						{
						$region_id=$row[0];
						$region=$row[1]; 
						$ref_region_id[$region_id]=stripslashes($region);
						$region_order[]=$region_id;
						}
						$ref_postion_id=array();
						$ref_postion_id['All']="All Departments";
					  	$sql='SELECT id,name  FROM staff_dept_master WHERE del=1 ORDER BY d_order ASC';
						$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
						while(($row=mysqli_fetch_array($result))!=false)
						{
						$postion_id=$row[0];
						$position=$row[1]; 
						$ref_postion_id[$postion_id]=stripslashes($position);
						$position_order[]=$postion_id;
						}
						
						$ref_department_id=array();
						$ref_department_id['All']="All Designation";
					  	$sql='SELECT id, name   FROM staff_desg_master WHERE del=1 ORDER BY d_order ASC';
						$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
						while(($row=mysqli_fetch_array($result))!=false)
						{
						$department_id=$row[0];
						$department=$row[1]; 
						$ref_department_id[$department_id]=stripslashes($department);
						$department_order[]=$department_id;
						}
						?> 
					<form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" action="#f_status">
					<div class="form-group ">
                                          
                                         <div class="col-sm-6">
										 </div> 
										  
										   <div  class="col-sm-6">
										   <ul class="pagination pagination-sm pull-right">
										   <?
						$order_by_search='';
						if(sizeof($region_order)>0)
						$order_by_search=" FIELD(category_from,'".implode("','",$position_order)."'), ";
						if(sizeof($position_order)>0)
						$order_by_search.=" FIELD(category_from,'".implode("','",$position_order)."'), ";
								
								if($order_by_search)	
								$order_by_search=' ORDER BY '.substr($order_by_search,0,-2);
								
$sql_section_region='SELECT  DISTINCT(group_id) FROM  t_task_reporting  WHERE del=1 '.$order_by_search;
   								//	echo	  $sql_section_region;
										 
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
							  			
										
										<table class="table table-hover" id="sample_1">
                            <thead>
							<tr>
                                 <th></th>
                                <th colspan="2"  align="left">From</th>
                                <th colspan="2" align="left">To</th>
                                <th rowspan="2" class="hidden-phone"></th>
                              </tr>
                              <tr>
                                <tr>
								
                                  <th class="col-sm-2">Category </th>
                                <th class="col-sm-2">Designation </th>
								  <th class="col-sm-2">Category</th>
								    <th class="col-sm-4">Designation </th>
                                <th></th>
                              
                              </tr>
                            </thead>
                            <tbody>
		<?PHP  
							
	  $sql_section='SELECT  DISTINCT(group_id) FROM  t_task_reporting  WHERE del=1  '.$order_by_search.' LIMIT '.$start.','.$limit;
      $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
	  $counter=0;
	  while(($row_section=mysqli_fetch_array($result_section))!=false)
	   {			
			
			$group_id=$row_section[0];
			
		  $from_positon_details=array();
		  $to_position_details=array();		  
		  $from_region_details=array();
		  $to_region_details=array();
		  
		  $sql_section11='SELECT  * FROM  t_task_reporting  WHERE del=1  AND group_id="'.$group_id.'" ORDER BY id ASC';
		  $result_section11=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section11);
		  while(($row_section11=mysqli_fetch_array($result_section11))!=false)
		   {
		      $region_from =$row_section11['category_from'];	
			  $region_to =$row_section11['category_to'];	
			  $position_from =$row_section11['department_from'];	
			  $position_to=$row_section11['department_to'];
			  $department_from =$row_section11['designation_from'];	
			  $department_to=$row_section11['designation_to'];
			  if($department_from=='')
			  $department_from='All';
			  
			  if($department_to=='')
			  $department_to='All';
			  
			  
			  $from_region_details[] =$ref_region_id[$region_from];	
			  $to_region_details[] =$ref_region_id[$region_to];	
			  $from_positon_details[] =$ref_postion_id[$position_from].' ('.$ref_department_id[$department_from].')';	
			  $to_position_details[]=$ref_postion_id[$position_to].' ('.$ref_department_id[$department_to].')';
			  
			  
		   }
			
			$from_region_details=array_unique($from_region_details);
			$to_region_details=array_unique($to_region_details);
			$from_positon_details=array_unique($from_positon_details);
			$to_position_details=array_unique($to_position_details);
			
			
		
                    echo '<tr class="odd gradeX">                              
                               
                                <td >'.implode(', ',$from_region_details).'</td> 	
								<td >'.implode(', ',$from_positon_details).'</td> 	
								<td ><div class="col-sm-12">'.implode(', ',$to_region_details).' </div></td>
							    <td><div class="col-sm-12">'.implode(', ',$to_position_details).' </div> </td> 							                                
                                <td nowrap>	
								<button class="btn btn-sm btn-primary" id="inline_save_'.$counter.'" name="update['.$counter.']"  value="'.$group_id.'" title="Edit"><i class="icon-pencil"></i></button>
								<a class="btn btn-danger"  id="inline_delete_'.$counter.'" data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$group_id.'\'" title="Trash"><i class="icon-trash "></i></a>							  
								</td>                                
                           </tr>';
						   
						 
						   $counter++;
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
					  
					  if($edit_row_id!='')
					  {
					  
					  	$from_positon_details=array();
					  	$to_position_details=array();		  
					 	$from_region_details=array();
					  	$to_region_details=array();
		  
					   $sql_section='SELECT * FROM  t_task_reporting WHERE del=1 AND group_id="'.$edit_row_id.'" ORDER BY  created_dt DESC';
                       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
					   while(($row_section11=mysqli_fetch_array($result_section))!=false)
		               {			  
					    $department_from =$row_section11['designation_from'];	
			            $department_to=$row_section11['designation_to']; 
					  
					   $from_region_details[]=$row_section11['category_from'];	
					   $to_region_details[]=$row_section11['category_to'];	
					   $from_positon_details[]=$row_section11['department_from'].'___'.$department_from;	
					   $to_position_details[]=$row_section11['department_to'].'___'.$department_to;	
					   
					   }



		    

					
					  
					    $from_region_details=array_unique($from_region_details);
						$to_region_details=array_unique($to_region_details);
						$from_positon_details=array_unique($from_positon_details);
						$to_position_details=array_unique($to_position_details);
					
					  }
					  
					  
					  ?>
				   
				   <div class="form">
                     <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" action="#f_status" enctype="multipart/form-data">
								  
								   <div class="form-group ">
                                        <div class="col-sm-12" style="text-align:right;"><a href="<?PHP   echo $url.'?page='.$_REQUEST['page'].'&search='.$_REQUEST['search'] ?>" ><i class="icon-arrow-left"></i> Back</a></div>
                                  </div> 
									
								    <h4>From</h4>
								  <div class="form-group ">
                                          <label for="region_from" class="control-label col-sm-2">Category <span class="text-danger" >*</span></label>
                                          <div class="col-sm-5">
                                            <select class="form-control  input-sm" name="region_from" >
                                               
											   <?PHP 
											   if(in_array('All',$from_region_details))
											   		echo '<option value="All" selected>All</option>';
											   else
													echo '<option value="All">All</option>';
											  $sql='SELECT id,category_name  FROM edu_setup_tb WHERE del=1 AND category="Category" ORDER BY category_order ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
												while(($row=mysqli_fetch_array($result))!=false)
												{
												$region_id=$row[0];
												$region=$row[1]; 
												if(in_array($region_id,$from_region_details))
												echo '<option value="'.$region_id.'" selected>'.stripslashes($region).'</option>';
												else
												echo '<option value="'.$region_id.'">'.stripslashes($region).'</option>';
												}
											  ?>
                                            </select>
											</div>
											
                                    </div>
									
									 <div class="form-group ">
                                          <label for="position_from" class="control-label col-sm-2">Designation <span class="text-danger" >*</span></label>
                                          <div class="col-sm-5">
											<select multiple="multiple" name="position_from[]" id="position_from" class="form-control"> 
											   <?PHP 
											   
									
													
											  $sql='SELECT id,name  FROM staff_dept_master WHERE del=1 ORDER BY d_order ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
												while(($row=mysqli_fetch_array($result))!=false)
												{
												$postion_id=$row[0];
												$position=$row[1]; 
												
												echo '<optgroup label="'.stripslashes($position).'">';												
												$options='';
												
												$sql1='SELECT id, name   FROM staff_desg_master WHERE del=1 AND d_id="'.$postion_id.'" ORDER BY d_order ASC';
												$result1=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql1);
												 
												while(($row1=mysqli_fetch_array($result1))!=false)
												{
												 $d_id=$row1['id'];										
												 $depart=$row1['name'];
												 $depart=stripslashes($depart);	
												 $dept_temp=$postion_id.'___'.$d_id;
												 if(in_array($dept_temp,$from_positon_details))										
												 echo '<option value="'.$postion_id.'___'.$d_id.'" selected>&nbsp;&nbsp;&nbsp;'.stripslashes($position).' ('.$depart.')</option>';
												 else
												 echo '<option value="'.$postion_id.'___'.$d_id.'">&nbsp;&nbsp;&nbsp;'.stripslashes($position).' ('.$depart.')</option>';
												}
												echo '</optgroup>';	
												}
											  ?>
                                            </select>
											</div>
										
                                          
                                    </div>
									
									
									
									<h4> To  </h4>
                                   
									<div class="form-group ">
                                         
											 <label for="region_to" class="control-label col-sm-2"> Category <span class="text-danger" >*</span></label>
                                          <div class="col-sm-5">
                                            <select class="form-control  input-sm" name="region_to" >
                                               
											  <?PHP 
											  
											  if(in_array('All',$to_region_details))
											   		echo '<option value="All" selected>All</option>';
											   else
													echo '<option value="All">All</option>';
											  
											  $sql='SELECT id,category_name  FROM edu_setup_tb WHERE del=1 AND category="Category" ORDER BY category_order ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
												while(($row=mysqli_fetch_array($result))!=false)
												{
												$region_id=$row[0];
												$region=$row[1]; 
												if(in_array($region_id,$to_region_details))
												echo '<option value="'.$region_id.'" selected>'.stripslashes($region).'</option>';
												else
												echo '<option value="'.$region_id.'">'.stripslashes($region).'</option>';
												}
											  ?>
                                            </select>
                                          </div>
                                    </div>
									
									<div class="form-group ">
                                          
											 <label for="position_to" class="control-label col-sm-2"> Designation <span class="text-danger" >*</span></label>
                                          <div class="col-sm-5">
                                            <select multiple="multiple" name="position_to[]" id="position_to" class="form-control"> 
											   <?PHP 
											   
											  $sql='SELECT id,name  FROM staff_dept_master WHERE del=1 ORDER BY d_order ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
												while(($row=mysqli_fetch_array($result))!=false)
												{
												$postion_id=$row[0];
												$position=$row[1]; 
												echo '<optgroup label="'.stripslashes($position).'">';												
												 											
												$sql1='SELECT id, name   FROM staff_desg_master WHERE del=1 AND d_id="'.$postion_id.'" ORDER BY d_order ASC';
												$result1=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql1);
												 
												while(($row1=mysqli_fetch_array($result1))!=false)
												{
												 $d_id=$row1['id'];										
												 $depart=$row1['name'];
												 $depart=stripslashes($depart);	
												 $dept_temp=$postion_id.'___'.$d_id;
												 if(in_array($dept_temp,$to_position_details))										
												 echo '<option value="'.$postion_id.'___'.$d_id.'" selected>&nbsp;&nbsp;&nbsp;'.stripslashes($position).' ('.$depart.')</option>';
												 else
												 echo '<option value="'.$postion_id.'___'.$d_id.'">&nbsp;&nbsp;&nbsp;'.stripslashes($position).' ('.$depart.')</option>';
												}
												echo '</optgroup>';	
												}
											  ?>
                                            </select>
                                          </div>
                                    </div>
									 
								   								
									
								  <br>
											
								   <div class="form-group" >
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Save">Save</button>
											   <input type="hidden" name="edit_row_id" value="<?PHP   echo $edit_row_id ?>" />
                                             
                                          </div>
                                      </div>
									  
									   <div class="form-group ">
                                        <div class="col-sm-12" style="text-align:right;"><a href="<?PHP   echo $url.'?page='.$_REQUEST['page'].'&search='.$_REQUEST['search'] ?>" ><i class="icon-arrow-left"></i> Back</a></div>
                                  </div> 
								
                                  </form>
                              </div>
							  
				   	 <?PHP   } ?>
					 
					 </div>
					 <?PHP    echo $report ?> 
                  </section>
				  
                  </div>
                
				 </aside>     
							  
              </div>
			  
			  
            
          </section>
		  
      </section>
	  
      <!--main content end-->	  
  </section>
     

   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['advance'].$basic_js_details_array['drop_down']; ?>
<script>$(document).ready(function() {

	$('#position_from').change(function(){}).multipleSelect({ filter: true });

	$('#position_to').change(function(){}).multipleSelect({ filter: true });
 });</script>

  </body>
</html>
