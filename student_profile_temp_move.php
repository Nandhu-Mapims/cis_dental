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
$sql_query1='UPDATE student_profile_temp_tb SET
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$confirm.'"';
$result1=mysqli_query($GLOBALS["___mysqli_conn"],  $sql_query1);

$sql_query2='UPDATE student_academic_tb_temp SET
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where temp_staff_id = "'.$confirm.'"';
$result2=mysqli_query($GLOBALS["___mysqli_conn"],  $sql_query2);
if($result1 && $result2)
{
$report='<div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are deleted...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Successful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
if($_POST['searchbtn']=='Search')  
  {
  $bs_post_data = print_r($_REQUEST, true);
  $bs_post_data =addslashes($bs_post_data);
  ///////////////Update Log////////////////
  $log_object=array($url_ref,'Generate','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  }
}
else
{
$report='<div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Unsuccessful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
}
else if($_POST['move']=='Move')
{

$temp_id=$_POST['confirm_move'];
$temp_date=$_POST['attendance_date'];
//echo $temp_date;
if($temp_date!='')
$joined_date=date('Y-m-d',strtotime($temp_date));

$sql_section_temp='SELECT A.staff_id+1 FROM student_profile_temp_profile_tb AS A INNER JOIN staff_profile_temp_tb AS B ON A.job_category=B.job_category WHERE B.id="'.$temp_id.'"  AND A.del!=0 AND B.del!=0 ORDER BY  A.staff_id+0 DESC, A.staff_id DESC LIMIT 1';
// $sql_section_temp;
$result_section_temp=mysqli_query($GLOBALS["___mysqli_conn"],  $sql_section_temp);
$row_section_temp=mysqli_fetch_array($result_section_temp);
$staff_id=$row_section_temp[0];

$sql_search="SELECT * FROM staff_profile_temp_tb WHERE del=1 AND id='$temp_id' ORDER BY created_dt DESC";
$result_search=mysqli_query($GLOBALS["___mysqli_conn"],  $sql_search);
$row_search=mysqli_fetch_array($result_search);
//$joined_date=$row_search['joined_date'];
$staff_name=$row_search['staff_name'];
$staff_initial=$row_search['staff_initial'];
$staff_title=$row_search['staff_title'];
$staff_photo=$row_search['staff_photo'];
$staff_gender=$row_search['staff_gender'];
$staff_dob=$row_search['staff_dob'];
$staff_anniversary=$row_search['staff_anniversary'];
$staff_bg=$row_search['staff_bg'];
$staff_religion=$row_search['staff_religion'];
$staff_community=$row_search['staff_community'];
$staff_caste =$row_search['staff_caste'];
$qualification =$row_search['qualification'];
$mobile_1=$row_search['mobile_1'];
$mobile_2=$row_search['mobile_2'];
$email_id=$row_search['email_id'];
$permanent_address=$row_search['permanent_address'];
$door_no=$row_search['door_no'];
$street=$row_search['street'];
$post=$row_search['post'];
$taluk=$row_search['taluk'];
$district=$row_search['district'];
$state=$row_search['state'];
$country=$row_search['country'];
$pincode=$row_search['pincode'];
$t_class_type=$row_search['class_type'];
$t_subject_specialization=$row_search['subject_specialization'];
$job_category=$row_search['job_category'];
//$designation=$row_search['designation'];
$job_type=$row_search['job_type'];
$att_category=$row_search['att_category'];
$marital_status=$row_search['marital_status'];
$father_name=$row_search['father_name'];
$s_pan_no=$row_search['pan_no'];
$s_pf_ac_no=$row_search['pf_ac_no'];
$s_reg_no=$row_search['reg_no'];
$s_reg_date=$row_search['reg_date'];
$s_dental_council=$row_search['dental_council'];
$s_address_proof=$row_search['address_proof'];
$s_address_proof_id=$row_search['address_proof_id'];
$s_identity_proof=$row_search['identity_proof'];
$s_identity_proof_id=$row_search['identity_proof_id'];
$pf_calculation =$row_search['pf_calculation'];
$esi_calculation =$row_search['esi_calculation'];
$basic_pay =$row_search['basic_pay'];
$d_allowance=$row_search['d_allowance'];
$hra_allowance=$row_search['hra_allowance'];
$m_allowance=$row_search['m_allowance'];
$c_allowance=$row_search['c_allowance'];
$total_amount =$row_search['total_amount'];
$login_pass=generate_password(6);
$login_pin=generate_pin(4);



$sql_search2="SELECT * FROM student_academic_tb_temp WHERE del=1 AND temp_staff_id='$temp_id'";
$result_search2=mysqli_query($GLOBALS["___mysqli_conn"],  $sql_search2);
$row_search2=mysqli_fetch_array($result_search2);
$subject_specialization=$row_search2['department'];
$designation=$row_search2['designation'];

$insert_query="INSERT INTO student_profile_temp_profile_tb(staff_id, joined_date, staff_name, staff_initial,staff_title, staff_photo, staff_gender, staff_dob, staff_bg, staff_religion, staff_community, staff_caste, mobile_1, mobile_2, email_id, permanent_address, door_no,street, post, taluk, district, state, country, pincode,  job_category, class_type,  job_type,  att_category, marital_status, father_name,  pan_no,  pf_ac_no, reg_no, reg_date, dental_council, address_proof, address_proof_id, identity_proof, identity_proof_id, temp_password, a_pin, created_dt, created_ip, created_by) VALUES('$staff_id', '$joined_date', '$staff_name', '$staff_initial','$staff_title', '$staff_photo', '$staff_gender', '$staff_dob', '$staff_bg', '$staff_religion', '$staff_community','$staff_caste','$mobile_1', '$mobile_2', '$email_id', '$permanent_address', '$door_no', '$street', '$post', '$taluk', '$district', '$state', '$country', '$pincode',  '$job_category', '$t_class_type',  '$job_type',  '$attendance',   '$marital_status', '$father_name', '$s_pan_no',  '$s_pf_ac_no', '$s_reg_no', '$s_reg_date',  '$s_dental_council', '$s_address_proof', '$s_address_proof_id', '$s_identity_proof', '$s_identity_proof_id',  '$login_pass', '$login_pin', '$a_user_dt', '$a_user_ip', '$a_username')";
//echo $insert_query;
$result=mysqli_query($GLOBALS["___mysqli_conn"],  $insert_query);

if($result)
{
$sql_section='SELECT id FROM student_profile_temp_academic_tb WHERE staff_id="'.$staff_id.'"  AND created_dt="'.$a_user_dt.'"  AND created_ip="'.$a_user_ip.'"  AND created_by="'.$a_username.'"  AND del=1 ORDER BY id DESC';
$result_section=mysqli_query($GLOBALS["___mysqli_conn"],  $sql_section);
$row_section=mysqli_fetch_array($result_section);
$r_id=$row_section['id'];

///////////////Designation////////////////////

$result=mysqli_query($GLOBALS["___mysqli_conn"],  "INSERT INTO student_profile_temp_academic_tb( staff_id, department, designation, from_date, created_dt, created_ip, created_by ) VALUES ('$r_id','$subject_specialization', '$designation', '$joined_date',  '$a_user_dt', '$a_user_ip', '$a_username')");


   $sql_query3='UPDATE staff_profile_temp_tb SET
	del= "2",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$temp_id.'"';
$result3=mysqli_query($GLOBALS["___mysqli_conn"],  $sql_query3);

$sql_query4='UPDATE student_academic_tb_temp SET
	del= "2",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where temp_staff_id = "'.$temp_id.'"';
$result4=mysqli_query($GLOBALS["___mysqli_conn"],  $sql_query4); 
    
$report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Successful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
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

function generate_pin( $length = 4 ) {
$chars = "0123456789";
$password = substr( str_shuffle( $chars ), 0, $length );
if(strlen($password)==$length)
return $password;
else
generate_pin( $length );
}
function generate_password( $length = 6 ) {
$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%&*?";
$password = substr( str_shuffle( $chars ), 0, $length );
if(strlen($password)==$length)
return $password;
else
generate_password( $length );
}



?>
<!DOCTYPE html>
<html lang="en">
  <head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP    echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker']; ?>

	<script>


	</script>
  </head>

  <body>

  <section id="container" class="">
      <!--header start-->
      <?PHP    require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP    require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
		     <?PHP    echo $breadcrumb_details ;	?>
              <div class="row">
				<?PHP 
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
			  else
			  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
			   ?>
         <div id="top_notification"><div class="top_notification_message"><?PHP  echo $report; ?></div></div>
                  <div class="col-lg-12">
				  <section class="panel">
                      <div class="panel-body">

					  <?PHP    if($edit_row_id=='')
					  { ?>
					<form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >
					   <div class="col-sm-12 student_container ">
           <div class="row ">
          <div class="col-sm-12">
       <div class="form">       
       <?PHP
$last_sreport='';
$url_1=explode('?',$url_ref);
$url_2=explode('/',$url_1[0]);
$url_3=$url_2[sizeof($url_2)-1];
$sql_last_search="SELECT log_timestamp, log_username FROM log_tb WHERE del=1 AND log_page='".$url_3."' AND log_operation='Update'  ORDER BY log_timestamp DESC LIMIT 0,1";

$result_last_search=mysqli_query($GLOBALS["___mysqli_conn"], $sql_last_search);
if(mysqli_num_rows($result_last_search)>0)
{
 $row_last_search=mysqli_fetch_array($result_last_search);
 $last_search_date=date("d-m-Y H:i",strtotime($row_last_search[0]));
 $last_search_by=$row_last_search[1];
 $last_sreport.= ' Last Updated by <span style="color:#e44">'.ucfirst(strtolower($last_search_by)).'</span> on <span style="color:#e44">'.$last_search_date.'</span>';
}
?>
 <div class="form-group " style=" text-align:right;padding-right:20px;">
    <?PHP echo $last_sreport ?>
     </div> 
       </div></div>
        </div></div>



							 <div class="form-group ">

                                          <div class="col-sm-6">

										  <div class="col-sm-6">

										   <input class="form-control " id="search" name="search" type="text" autocomplete="off" placeholder="Enter Staff ID Temp/Staff Name" value="<?PHP  echo $_REQUEST['search']; ?>" onKeyUp="dodacheckalphanum(this)"  />
										   </div>
										   <div class="col-sm-2" style="padding-left:0px;">

										   <button class="btn btn-sm btn-info icon-search"   title="Search" id="searchbtn" name="searchbtn"  value="Search" >
										 </button>
										   </div>
                                          </div>

										   <div  class="col-sm-6">
										   <ul class="pagination pagination-sm pull-right">
										   <?PHP 

										if (ctype_alnum(str_replace(' ','',$_REQUEST['search'])) || ctype_alnum(str_replace(',','',$_REQUEST['search'])) || ctype_alnum(str_replace('-','',$_REQUEST['search'])) || ctype_alnum(str_replace('.','',$_REQUEST['search'])))
										{
										  $search_string=" AND ( staff_name LIKE '%".addslashes($_REQUEST['search'])."%' OR temp_staff_id LIKE '%".addslashes($_REQUEST['search'])."%' ) ";
 											$news_link_details="search=".addslashes($_REQUEST['search'])."&";
										}

										 $sql_section_region='SELECT id FROM staff_profile_temp_tb WHERE del=1 '.$search_string;
										  $total_pages=mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_conn"],  $sql_section_region));
										  $limit=20;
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
                               		 <div class="modal fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                  <div class="modal-dialog">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                              <h4 class="modal-title">Confirm To Move</h4>
                                          </div>
                                               <div class="form-group " style="padding-top:10px;">
              <label for="attendance_date" class="control-label col-sm-3">&nbsp;&nbsp;&nbsp;Joined Date <span class="text-danger" >*</span></label>
              <div class="col-sm-2">
<input name="attendance_date" type="text" class="form-control calendar" id="attendance_date" required  value="<?PHP  echo ($_POST['attendance_date']?$_POST['attendance_date']:''); ?>"  />
              </div>

          </div> 
                                          <div class="modal-body">

                                              Are you sure to Move Profile...

                                          </div>
                                          <div class="modal-footer">
                                              <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
											  <input type="hidden" id="confirm_move" name="confirm_move" value=""/>
                                              <button class="btn btn-warning" type="submit" value="Move" name="move" >Confirm</button>
                                          </div>
                                      </div>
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
                                  <th style="display:none"><input type="checkbox" class="check" id="checkAll" name="checkAll" />&nbsp;Check All</th>
                                <th>Staff Id Temp </th>
                                <th>Staff Name </th>
                                <th>Unit </th>
                                <th>Department </th>
                                <th>Designation </th>
                                <th></th>

                              </tr>
                            </thead>
                            <tbody>
		<?PHP 
		$sql_section_region='SELECT * FROM  staff_profile_temp_tb WHERE del=1 '.$search_string.' ORDER BY temp_staff_id ASC LIMIT '.$start.','.$limit;
		$result_section_region=mysqli_query($GLOBALS["___mysqli_conn"],  $sql_section_region);
 $row_count= mysqli_num_rows($result_section_region);
 if($row_count>0){
		while(($row_section_region=mysqli_fetch_array($result_section_region)))
	   {
			 $p_id = $row_section_region['id'];
			 $temp_staff_id= $row_section_region['temp_staff_id'];
			 $staff_name= $row_section_region['staff_name'];
             $job_category= $row_section_region['job_category'];

			 $temp_staff_id=stripslashes($temp_staff_id);
			 $staff_name=stripslashes($staff_name);
	 $e_department=$e_designation='';		
	 $sql_desc="SELECT * FROM student_academic_tb_temp WHERE del=1 AND temp_staff_id='$p_id' ";
	 $result_desc=mysqli_query($GLOBALS["___mysqli_conn"],  $sql_desc);
	 $row_desc=mysqli_fetch_array($result_desc);
	 $e_department=$row_desc['department'];
	 $e_designation=$row_desc['designation']; 

 $department_name='';
$sql_dept='SELECT * FROM  staff_dept_master WHERE   del=1 AND id="'.$e_department.'" ';
 $result_dept=mysqli_query($GLOBALS["___mysqli_conn"],  $sql_dept);
 if($result_dept)
 {
 $row_dept=mysqli_fetch_array($result_dept);
 $d_id=$row_dept['id'];
 $department_name=$row_dept['name'];
 $department_name=stripslashes($department_name);
 }
    $designation_name='';
 if($e_department){
  
 $sql_design='SELECT * FROM  staff_desg_master WHERE d_id="'.$e_department.'" AND  id="'.$e_designation.'" AND del=1 ';
 $result_design=mysqli_query($GLOBALS["___mysqli_conn"],  $sql_design);
 if($result_design)
 {
 $row_design=mysqli_fetch_array($result_design);
 $de_id=$row_design['id'];
 $designation_name=$row_design['name'];
 $designation_name=stripslashes($designation_name);
 }
 }

		 $sql_unit=mysqli_query($GLOBALS["___mysqli_conn"],  'SELECT * FROM  edu_setup_tb WHERE category="Category"  AND del!=0  AND id='.$job_category.' ');
		 if($sql_unit)
		 {
	       $row_unit=mysqli_fetch_array($sql_unit);
           $s_id=$row_unit['id'];
           $unit_name=$row_unit['category_name'];
 	     }


$position_name=substr($position_name,0,-2);
                    echo '<tr class="odd gradeX" >
                     <td style="display:none"><input type="checkbox" id="check_id" name="check_id" class="check"/></td>
                                <td >'.$temp_staff_id.'</td>
                                 <td >'.$staff_name.'</td>
                                  <td >'.$unit_name.'</td>
                                   <td >'.$department_name.'</td>
                                    <td >'.$designation_name.'</td>
                                <td nowrap>
                               	<a class="btn btn-sm btn-danger padding_8" title="Move"  data-toggle="modal" href="#myModal3" onClick="document.getElementById(\'confirm_move\').value=\''.$p_id.'\'"><i class="icon-arrow-right " ></i></a>
								<a class="btn btn-sm btn-danger padding_8" title="Trash"  data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$p_id.'\'"><i class="icon-trash " ></i></a>
								</td>
                           </tr>';
						   $counter++;
			}

			}else{
			echo '<tr class="odd gradeX"><td colspan="3">No data available</td> </tr>';

			}

//	<button class="btn btn-sm btn-primary"   title="Move" id="inline_save_'.$counter.'" name="update['.$counter.']"  value="'.$p_id.'" href="#myModal3" onClick="document.getElementById(\'confirm2\').value=\''.$p_id.'\'"><i class="icon-pencil"></i></button>

			?>



                            </tbody>
                          </table>

						   <div class="col-sm-12">
						   <div  class="text-center">
								<?PHP  echo  $pagenation_details[0] ?>
                          </div>
						  </div>
						  </form>
				      <?PHP 
					  }
					  echo $report ?>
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
<span id="update_script">  </span>
  <?PHP      echo $basic_js_details_array['basic'].$basic_js_details_array['date_picker']; ?>


<script>
$( "#attendance_date" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0, startDate: '<?PHP  echo date('d-m-Y'); ?>'    });
$("#checkAll").click(function () {
    $(".check").prop('checked', $(this).prop('checked'));
});</script>


  </body>
</html>
