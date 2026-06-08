<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
include_once('password.php');
$edit_row_id='';

if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_POST['delete']=='Confirm')
{
$confirm=$_POST['confirm'];


$sql_query='UPDATE web_account_setup SET
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$confirm.'"';

$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{
$sql='SELECT member_id FROM web_account_setup WHERE  id="'.$confirm.'"';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
$row=mysqli_fetch_array($result);
$member_id=$row[0];

$report='<div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are deleted...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Successful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Unsuccessful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
}
else if($_POST['Submit0']=='Save')
{
$edit_row_id=$_POST['edit_row_id'];
$member_name=$_POST['member_name'];
$address_mobile=$_POST['address_mobile'];
$address_email=$_POST['address_email'];
$address_mobile=addslashes($address_mobile);
$address_email=addslashes($address_email);
$member_name=addslashes($member_name);
$search_string='';
if($address_email)
$search_string.=' AND address_email="'.$address_email.'" ';

$sql_section_region=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id FROM web_account_setup WHERE del=1 AND id !="'.$edit_row_id.'"  '.$search_string.' ');
if(mysqli_num_rows($sql_section_region)==0)
{
/*********************Upload Condition One*********************/
$attach_condition1 = $_FILES['photo']['name'];
if( $attach_condition1 !="")
{
$path_info = pathinfo($_FILES['photo']['name']);
// remove escape characters from $_POST array
$fileSize = $_FILES['photo']['size'];
$fileSize= $fileSize/1024;
if($fileSize<1024)
{
if (!in_array(strtolower($path_info['extension']),array('jpeg','gif','jpg','png')))//array('jpeg','gif','jpg')
{
//  die ("Cannot Upload This Type of File:: Only MS Word Format");
$upload_flag="0";
$report='<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please Upload '.$attachment_config_label.'...</div>';

}else{
// remove escape characters from $_POST array
$fileName = $_FILES['photo']['name'];
//generate random number
$random_digit=date('dmyHis').rand('1000','9999').'.';
$new_file_name=$random_digit.strtolower($path_info['extension']);
$path= "img/member/".$new_file_name;
if(copy($_FILES['photo']['tmp_name'], $path))
{
$attachment1 =$new_file_name;
}
else
{
$upload_flag="0";
$report='<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> File upload error try again....</div>';
}
}//else condition for jpeg document file
}
else
{
$upload_flag="0";
$report='<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please Upload less than 1 MB file...</div>';
}
}
else
{
$attachment1=$_POST['hd_photo'];
}



$sql_query='UPDATE web_account_setup SET
	member_name= "'.$member_name.'",
	address_mobile="'.$address_mobile.'",
	address_email="'.$address_email.'",
	photo="'.$attachment1.'",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$edit_row_id.'"';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{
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
else
{
$report='<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Email ID already exists...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

}
else if($_POST['Submit3']=='Save')
{
$edit_row_id=$_POST['edit_row_id'];
$password=$_POST['password'];
$confirm_password=$_POST['confirm_password'];
$password=trim($password);
if(trim($password)==trim($confirm_password))
{
$password=trim(encrypt($password));

$sql_query='UPDATE web_account_setup SET
	password= "'.$password.'",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$edit_row_id.'"';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{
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
else
{
$report='<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Password not match...</div>';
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
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'].$basic_style_details_array['date_range'].$basic_style_details_array['drop_down']; ?>

	<script>


	</script>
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
			  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
			  else
			  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
			   ?>
         <div id="top_notification"><div class="top_notification_message"><?PHP echo $report; ?></div></div>
                  <div class="col-lg-12">
				  <section class="panel">
                      <div class="panel-body">

					  <?PHP   if($edit_row_id=='')
					  { ?>
					<form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >


							 <div class="form-group ">

                                          <div class="col-sm-6">

										  <div class="col-sm-6">

										   <input class="form-control " id="search" name="search" type="text" autocomplete="off" value="<?PHP echo $_REQUEST['search']; ?>" onKeyUp="dodacheckalphanum(this)"  />
										   </div>
										   <div class="col-sm-2" style="padding-left:0px;">

										   <button class="btn btn-sm btn-info icon-search"   title="Search" id="searchbtn" name="searchbtn"  value="Search" >
										 </button>
										   </div>
                                          </div>

										   <div  class="col-sm-6">
										   <ul class="pagination pagination-sm pull-right">
										   <?

										if (ctype_alnum(str_replace(' ','',$_REQUEST['search'])) || ctype_alnum(str_replace(',','',$_REQUEST['search'])) || ctype_alnum(str_replace('-','',$_REQUEST['search'])) || ctype_alnum(str_replace('.','',$_REQUEST['search'])))
										{
										  $search_string=" AND ( member_id LIKE '%".addslashes($_REQUEST['search'])."%' OR member_name LIKE '%".addslashes($_REQUEST['search'])."%' ) ";
 $news_link_details="search=".addslashes($_REQUEST['search'])."&";
										}

										 $sql_section_region='SELECT id FROM  web_account_setup WHERE del=1 AND  member_id!="igrapix" '.$search_string.' ORDER BY member_id ASC';
										  $total_pages=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_region));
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

                                <th class="hidden-phone">Member ID </th>
								<th class="hidden-phone">Member Name </th>
                                <th></th>
                                <th></th>

                              </tr>
                            </thead>
                            <tbody>
		<?PHP 
		$sql_section_region='SELECT * FROM  web_account_setup WHERE del=1 AND  member_id!="igrapix" '.$search_string.' ORDER BY member_id ASC LIMIT '.$start.','.$limit;
		$result_section_region=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_region);
 $row_count= mysqli_num_rows($result_section_region);
 if($row_count>0){
		while(($row_section_region=mysqli_fetch_array($result_section_region))!=false)
	   {


			$p_id=$row_section_region['id'];
			$member_id=$row_section_region['member_id'];
			$member_name=$row_section_region['member_name'];

$position_name=substr($position_name,0,-2);
                    echo '<tr class="odd gradeX" >
                                <td class="hidden-phone">'.$member_id.'</td>
								 <td class="hidden-phone">'.stripslashes($member_name).'</td>
                                <td nowrap>

								<button class="btn btn-sm btn-primary"   title="Edit" id="inline_save_'.$counter.'" name="update['.$counter.']"  value="'.$p_id.'" ><i class="icon-pencil"></i></button>

								<a class="btn btn-sm btn-danger padding_8" title="Trash" id="inline_delete_'.$counter.'" data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$p_id.'\'"><i class="icon-trash " ></i></a>
								</td>
                           </tr>';
						   $counter++;
			}

			}else{
			echo '<tr class="odd gradeX"><td colspan="3">No data available</td> </tr>';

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


					$sql='SELECT * FROM  web_account_setup WHERE del=1 and id="'.$edit_row_id.'" ';
					$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
					$row=mysqli_fetch_array($result);
					$member_id=$row['member_id'];
					$member_name=$row['member_name'];
					$address_mobile=$row['address_mobile'];
					$address_email=$row['address_email'];
					$password=$row['password'];
					$photo=$row['photo'];

					$password_temp=trim(decrypt($password));
					$member_name=stripslashes($member_name);
					$address_mobile=stripslashes($address_mobile);
					$address_email=stripslashes($address_email);

					if($photo!='')
					$photo_link="<img src='img/member/$photo' width='30' height='30' />";

					}


					  ?>

				   <div class="form">

								 <div class="form-group ">
                                        <div class="col-sm-12" style="text-align:right;"><a href="<?PHP   echo $url.'?page='.$_REQUEST['page'].'&search='.$_REQUEST['search'] ?>" ><i class="icon-arrow-left"></i> Back</a></div>
                                  </div>


                      <div class="row">
                      <section class="panel">

                          <div class="panel-body bio-graph-info">

						  <div class="form" id="f_status0">
                                  <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="fm_validation" method="post"  >
                              <h1>Basic Information</h1>

							  <div class="form-group " >
							  <label for="member_name" class="control-label col-sm-2">Member ID<span class="text-danger" >*</span></label>
							  <div class="col-sm-3">
								<?PHP    echo htmlentities($member_id, ENT_QUOTES) ?>
							  </div>
						     </div>


							  <div class="form-group " >
							  <label for="member_name" class="control-label col-sm-2">Member Name<span class="text-danger" >*</span></label>
							  <div class="col-sm-5">
								  <input class="form-control" id="member_name" name="member_name" maxlength="70" type="text" required value="<?PHP    echo htmlentities($member_name, ENT_QUOTES) ?>"  onKeyUp="dodacheck(this)"/>
							  </div>
						     </div>
						  <div class="form-group "> <label for="address_mobile" class="control-label col-sm-2">Mobile  </label> <div class="col-sm-5"> <input class="form-control" id="address_mobile" name="address_mobile"  maxlength="15"  type="number"   value="<?PHP    echo htmlentities($address_mobile, ENT_QUOTES) ?>" /> </div> </div>



								   <div class="form-group "> <label for="address_email" class="control-label col-sm-2">Email </label> <div class="col-sm-5"> <input class="form-control" id="address_email" name="address_email"  maxlength="70"  type="email"   value="<?PHP    echo htmlentities($address_email, ENT_QUOTES) ?>" /> </div> </div>


							      <div class="form-group" >
                                              <label for="photo" class="control-label col-sm-2">Photo</label>
                                              <div class="col-sm-3">
                                                  <input id="photo"  name="photo" type="file" size="16"  class="form-control" >

												   </div>
												   <div class="col-sm-3" id="hd_photo_div">
												   <?PHP    echo $photo_link ?>
												   <input id="hd_photo"  name="hd_photo" type="hidden" size="16"  class="form-control"  value="<?PHP    echo htmlentities($photo, ENT_QUOTES) ?>">
												   </div>
												   <div class="col-sm-1">
												   <?PHP   if($photo_link  !=""){?>
												   <input  type="button" readonly="true" class="btn btn-info" value="Remove" onClick="ConfirmDelete('hd_photo_div');">
												   <?PHP } ?>
												   </div>
                                    </div>



                                    <div class="form-group">
                                          <div class="col-sm-offset-2 col-sm-10">
										  <input type="hidden" name="edit_row_id" value="<?PHP   echo $edit_row_id ?>" />
                                              <button class="btn btn-danger" name="Submit0" type="submit" value="Save">Save</button>
                                              <button class="btn btn-default" type="reset">Reset</button>
                                          </div>
                                      </div>

							</form></div> 
                          </div>
                      </section>
					  </div>



					  <div class="row">
                      <section class="panel">
                       <div class="panel-info" id="f_status3">
                              <div class="panel-heading"> Change Password</div>
							</div>
                          <div class="panel-body bio-graph-info">
						  <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post"  >



						 <div class="form-group ">
									  <label for="password" class="control-label col-sm-2">Current Password</label>
									  <div class="col-sm-3" style="font-family:Times New Roman, Times, serif; color:#fff;">
										  <?PHP   echo $password_temp ?>
									  </div>


								  </div>

								  <div class="form-group ">
									  <label for="password" class="control-label col-sm-2">New Password</label>
									  <div class="col-sm-3">
										  <input class="form-control " id="password" name="password" type="password" autocomplete="off" style="font-family:Times New Roman, Times, serif" required/>
									  </div>
									   <div class="col-sm-6">
									  <input  type="button" readonly="true" class="btn btn-info" value="Show" id="show_id" onClick="populateform()">
									  <input  type="button" readonly="true"  class="btn btn-info" id="generate_password" onClick="generatepass(6)" value="Generate Password">
									  </div>

								  </div>
								  <div class="form-group ">
									  <label for="confirm_password" class="control-label col-sm-2">Confirm New Password</label>
									  <div class="col-sm-3">
										  <input class="form-control " id="confirm_password" name="confirm_password" type="password" style="font-family:Times New Roman, Times, serif" required/>
									  </div>
								  </div>


                                    <div class="form-group">
                                          <div class="col-sm-offset-2 col-sm-10">
										  <input type="hidden" name="edit_row_id" value="<?PHP   echo $edit_row_id ?>" />
                                              <button class="btn btn-danger" name="Submit3" type="submit" value="Save">Save</button>
                                              <button class="btn btn-default" type="reset">Reset</button>
                                          </div>
                                      </div>

							</form></div>
                          </div>
                      </section>
					  </div>


									  <div class="form-group ">
                                        <div class="col-sm-12" style="text-align:right;"><a href="<?PHP   echo $url.'?page='.$_REQUEST['page'].'&search='.$_REQUEST['search'] ?>" ><i class="icon-arrow-left"></i> Back</a></div>
                                  </div>


                              </div>
							   <?PHP   } echo $report ?>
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
  <?PHP     echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'].$basic_js_details_array['date_range'].$basic_js_details_array['text_editor'].$basic_js_details_array['advance'].$basic_js_details_array['drop_down']; ?>


<script>$(document).ready(function() {<?PHP  echo $region_js ?>});</script>

<script>
$(document).ready(function() {
$('.join_datepicker').datepicker({startDate: "01-01-1980", endDate: "<?PHP    echo date('d-m-Y') ?>", format: "dd-mm-yyyy", autoclose: true });
$('.join_datepicker1').datepicker({startDate: "<?PHP echo  $do_initiation? date('d-m-Y',strtotime($do_initiation)): "01-01-1980"; ?>", endDate: "<?PHP    echo date('d-m-Y') ?>", format: "dd-mm-yyyy", autoclose: true });
$('.dob_datepicker').datepicker({startDate: "01-01-1940", endDate: "<?PHP    echo date('d-m-Y',strtotime("-15 year")) ?>", format: "dd-mm-yyyy", autoclose: true });
$('.member_datepicker').datepicker({startDate: "01-01-1940", endDate: "<?PHP    echo date('d-m-Y')  ?>", format: "dd-mm-yyyy", autoclose: true });
$('.dateofmarried').datepicker({startDate: "01-01-1940", endDate: "<?PHP    echo date('d-m-Y') ?>", format: "dd-mm-yyyy", autoclose: true });

<?PHP echo $date_reference_details; ?>
});
function call_do_initiation(dt)
{
if(!dt)
dt="01-01-1980";
$('.join_datepicker1').datepicker('remove');
$('.join_datepicker1').datepicker({startDate: "'"+dt+"'", endDate: "<?PHP echo date('d-m-Y') ?>", format: "dd-mm-yyyy", autoclose: true });

};




function generatepass(plength){
var keylist="ABCDEFGHIJKLMOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz123456789!@#%*+";
var temp='';
for (i=0;i<plength;i++)
temp+=keylist.charAt(Math.floor(Math.random()*keylist.length))
document.getElementById("password").value=temp;
document.getElementById("confirm_password").value=temp;
document.getElementById("show_id").value="Hide"
document.getElementById("password").type="text";
document.getElementById("confirm_password").type="text";
}

function populateform()
{
if(document.getElementById("show_id").value=="Hide")
{
document.getElementById("show_id").value="Show"
document.getElementById("password").type="password";
document.getElementById("confirm_password").type="password";
}
else
{
document.getElementById("show_id").value="Hide"
document.getElementById("password").type="text";
document.getElementById("confirm_password").type="text";
}

}
//////////////////////////Row Add//////////////////////////
function call_add_rows()
{
          var tbl = document.getElementById('sample_1');
          var lastRow = tbl.rows.length;
		  if(lastRow<=13)
		  {
		  var blood_group='<?PHP   echo $blood_group_option; ?>';


          var iteration = lastRow;
		  var it = parseInt(iteration)-3
          var row = tbl.insertRow(lastRow);
		  row.className='odd gradeX';
	     var cellTwo = row.insertCell(0);
		 cellTwo.className='col-lg-1';
	       cellTwo.innerHTML ='-';

		  var cellTwo = row.insertCell(1);
		  cellTwo.className='col-lg-2';
	      var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control input-sm';
          el.name = 'fmember_name[]';
		  el.id = 'fmember_name[]';
		  el.maxLength = 155;
		  cellTwo.appendChild(el);


		  var cellTwo = row.insertCell(2);
		  cellTwo.className='col-lg-2';
	      var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control input-sm member_datepicker';
          el.name = 'fmember_dob[]';
		  el.id = 'fmember_dob[]';
		  el.maxLength = 10;
		  cellTwo.appendChild(el);



		  var cellTwo = row.insertCell(3);
		  cellTwo.className='col-lg-2';
	      var el = document.createElement('div');
		  el.className = 'radios';
          el.innerHTML = '<label class="label_radio r_on" for="fmember_gender_'+it+'1" id="0label_fmember_gender_'+it+'" style="float:left; padding-right:5px;"> <input type="radio" name="fmember_gender_'+it+'" id="fmember_gender_'+it+'1"  value="Male" checked="checked" onclick="call_check_box(\'fmember_gender_'+it+'\')"  >M</label> <label class="label_radio r_off" id="1label_fmember_gender_'+it+'" for="fmember_gender_'+it+'2" style="float:left; padding-right:5px;">  <input type="radio" name="fmember_gender_'+it+'" id="fmember_gender_'+it+'2"   value="Female"  onclick="call_check_box(\'fmember_gender_'+it+'\')" >F</label>';
		  cellTwo.appendChild(el);


		   var cellTwo = row.insertCell(4);
		  cellTwo.className='col-lg-2';
	       cellTwo.innerHTML =blood_group;




		  var cellTwo = row.insertCell(5);
		  cellTwo.className='col-lg-2';
	      var el = document.createElement('div');
		  el.className = 'radios';
          el.innerHTML = '<label class="label_radio r_on" for="fmember_stay_'+it+'1" id="0label_fmember_stay_'+it+'" style="float:left; padding-right:5px;"> <input type="radio" name="fmember_stay_'+it+'" id="fmember_stay_'+it+'1"  value="1" checked="checked" onclick="call_check_box(\'fmember_stay_'+it+'\')">Y</label> <label class="label_radio r_off" for="fmember_stay_'+it+'2"  id="1label_fmember_stay_'+it+'"style="float:left; padding-right:5px;"> <input type="radio" name="fmember_stay_'+it+'" id="fmember_stay_'+it+'2" onclick="call_check_box(\'fmember_stay_'+it+'\')"  value="0" >N</label>';
		  cellTwo.appendChild(el);




		  $('.fbutton_add').remove();
		  cellTwo.className='col-lg-1';
		  var cellTwo = row.insertCell(6);
	      var el = document.createElement('span');
		  el.innerHTML = '<input name="button" id="button_'+(iteration)+'" type="button" class="btn btn-info fbutton_add" onClick="call_add_rows()" value="+" />';
		  cellTwo.appendChild(el);



$('.member_datepicker').datepicker({startDate: "01-01-1940", endDate: "<?PHP     echo date('d-m-Y')  ?>", format: "dd-mm-yyyy", autoclose: true });


		  }

 }


function call_check_box(cid)
{

$( "#1label_"+cid ).removeClass();

if(document.getElementById(cid+'1').checked==true)
{
$( "#1label_"+cid ).removeClass('label_radio r_on');
$( "#0label_"+cid ).addClass( 'label_radio r_on');
$( "#1label_"+cid ).addClass('label_radio r_off');
}
else
{
$( "#0label_"+cid ).removeClass('label_radio r_on');
$( "#0label_"+cid ).addClass( 'label_radio r_off');
$( "#1label_"+cid ).addClass('label_radio r_on');
}

}

function call_marrage_status()
{
if(document.getElementById('marital_status_1').checked==true)
{
  document.getElementById('ms1').style.display="none";
  document.getElementById('ms2').style.display="none";
}
else
{
  document.getElementById('ms1').style.display="block";
  document.getElementById('ms2').style.display="block";
}

}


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



		  $('.psbutton_add').remove();

		  var cellTwo = row.insertCell(6);
		  cellTwo.className='col-sm-2';
	      var el = document.createElement('span');
		  el.innerHTML = '<input name="button" id="button_'+(iteration)+'" type="button" class="btn btn-info psbutton_add" onClick="call_add_position()" value="+" />';
		  cellTwo.appendChild(el);





	$( "#update_script" ).append(unescape('%3Cscript%3E')+'$(document).ready(function() {  $("#from_date_'+it+'").datepicker({format: "dd-mm-yyyy", autoclose: true, todayHighlight: true }); $("#to_date_'+it+'").datepicker({format: "dd-mm-yyyy", autoclose: true, todayHighlight: true }); $("#from_date_'+it+'").change(function() {var fdt=$("#from_date_'+it+'").val();if(fdt){$("#to_date_'+it+'").datepicker("remove");$("#to_date_'+it+'").datepicker({format: "dd-mm-yyyy", startDate: fdt, autoclose: true, todayHighlight: true });}}); $("#to_date_'+it+'").change(function() {var fdt=$("#to_date_'+it+'").val();if(fdt){$("#from_date_'+it+'").datepicker("remove");$("#from_date_'+it+'").datepicker({format: "dd-mm-yyyy", endDate: fdt, autoclose: true, todayHighlight: true });}}); });'+unescape('%3C/script%3E'));
	$("#region"+it).dropdownchecklist({firstItemChecksAll: true});
$("#department"+it).dropdownchecklist({firstItemChecksAll: true});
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
