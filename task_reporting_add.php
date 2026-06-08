<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_POST['Submit']=='Save')
{
$region_from=$_POST['region_from'];
$region_to=$_POST['region_to'];
$position_from_temp=$_POST['position_from'];
$position_to=$_POST['position_to'];


$sql_gp=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT  group_id FROM  t_task_reporting  ORDER BY group_id DESC');
$row_gp=mysqli_fetch_array($sql_gp);
$group_id=$row_gp['group_id'];
$group_id++;

foreach($position_from_temp as $postion_val)
{
if($postion_val)
{
$fpos_temp=array();
$fpos_temp=explode('___',$postion_val);
$department_from=$fpos_temp[0];
$desigantion_from=$fpos_temp[1];
foreach($position_to as $value)
{
$value=trim($value);
$tpos_temp=array();
$tpos_temp=explode('___',$value);

$dept_to=$tpos_temp[0];
$desig_to=$tpos_temp[1];

if($dept_to!='')
{
$sql_query="INSERT INTO t_task_reporting(group_id, category_from, category_to, department_from, designation_from, department_to, designation_to, created_dt, created_ip, created_by) VALUES ('$group_id', '$region_from', '$region_to', '$department_from', '$desigantion_from', '$dept_to', '$desig_to', '$a_user_dt', '$a_user_ip', '$a_username') ";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
}
}
}
}
if($result)
{
$report='<br><div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Add','Successful',$group_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Add','Unsuccessful',$group_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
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
      <!--header start-->
      <?PHP  require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
      
         <?PHP  require('sidebar.php'); ?> 
     
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
		  <?PHP  echo $breadcrumb_details ?>	
              <div class="row">
			 <?PHP 			  
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.'<aside class="profile-info col-lg-9">';
			  else
			  echo '<aside class="profile-info container col-lg-12">';
			   ?>
							  
                  <div class="col-lg-12"><section class="panel">
                          
							 
                          <div class="panel-body"> 					  
							  
						  <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" action="#f_status">
								  <h4>From</h4>
								  <div class="form-group ">
                                          <label for="region_from" class="control-label col-sm-2">Category <span class="text-danger" >*</span></label>
                                          <div class="col-sm-5">
                                            <select class="form-control  input-sm" name="region_from" >
                                               <option value="All">All</option>
											   <?PHP 
											  $sql='SELECT id,category_name  FROM edu_setup_tb WHERE del=1 AND category="Category" ORDER BY category_order ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
												while(($row=mysqli_fetch_array($result))!=false)
												{
												$region_id=$row[0];
												$region=$row[1]; 
												echo '<option value="'.$region_id.'">'.stripslashes($region).'</option>';
												}
											  ?>
                                            </select>
											</div>
											
                                    </div>
									
									 <div class="form-group ">
                                          <label for="position_from" class="control-label col-sm-2">Designation <span class="text-danger" >*</span></label>
                                          <div class="col-sm-5">
                                           
											  <select multiple="multiple" name="position_from[]" id="position_from" class="form-control" > 
											   <?PHP 
											  $sql='SELECT id,name  FROM staff_dept_master WHERE del=1 ORDER BY d_order ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
												while(($row=mysqli_fetch_array($result))!=false)
												{
												$dept_id=$row[0];
												$dept=$row[1]; 
												
												echo '<optgroup label="'.stripslashes($dept).'">';												
												$options='';		
												
												
												$sql1='SELECT id, name   FROM staff_desg_master WHERE del=1 AND d_id="'.$dept_id.'" ORDER BY d_order ASC';
												$result1=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql1); 
												
												while(($row1=mysqli_fetch_array($result1))!=false)
												{
												 $desig_id=$row1['id'];										
												 $desig=$row1['name'];
												 $desig=stripslashes($desig);												
												 echo '<option value="'.$dept_id.'___'.$desig_id.'">&nbsp;&nbsp;&nbsp;'.stripslashes($dept).' ('.$desig.')</option>';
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
                                               <option value="All">All</option>
											  <?PHP 
											  $sql='SELECT id,category_name  FROM edu_setup_tb WHERE del=1 AND category="Category" ORDER BY category_order ASC';
												$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
												while(($row=mysqli_fetch_array($result))!=false)
												{
												$region_id=$row[0];
												$region=$row[1]; 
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
												$dept_id=$row[0];
												$dept=$row[1]; 
												
												echo '<optgroup label="'.stripslashes($dept).'">';												
												$options='';		
												
												
												$sql1='SELECT id, name   FROM staff_desg_master WHERE del=1 AND d_id="'.$dept_id.'" ORDER BY d_order ASC';
												$result1=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql1);  
												
												while(($row1=mysqli_fetch_array($result1))!=false)
												{
												 $desig_id=$row1['id'];										
												 $desig=$row1['name'];
												 $desig=stripslashes($desig);												
												 echo '<option value="'.$dept_id.'___'.$desig_id.'">&nbsp;&nbsp;&nbsp;'.stripslashes($dept).' ('.$desig.')</option>';
												}
												echo '</optgroup>';	
												}
											  ?>
                                            </select>
                                          </div>
                                    </div>
									 
								   <div class="form-group">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Save">Save</button>
                                              <button class="btn btn-default" type="reset">Reset</button>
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

   <?PHP  echo $basic_js_details_array['basic'].$basic_js_details_array['drop_down']; ?>
<script>$(document).ready(function() {

	$('#position_from').change(function(){}).multipleSelect({ filter: true });

	$('#position_to').change(function(){}).multipleSelect({ filter: true });
 });
</script>


  </body>
</html>
