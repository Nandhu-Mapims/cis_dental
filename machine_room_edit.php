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
$sql_query='UPDATE rooms_tb SET
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$confirm.'"';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{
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
else if($_POST['Submit']=='Save')
{
$edit_row_id=$_POST['edit_row_id'];
$blocks_name=$_POST['blocks_name'];
$room_no=$_POST['room_no'];
$machine_name=$_POST['machine_name'];
$machine_ip=$_POST['machine_ip'];
$room_description=$_POST['room_description'];
$block_name_ref=$_POST['block_name_ref'];

$blocks_name=addslashes($blocks_name);
$room_no=addslashes($room_no);
$machine_name=addslashes($machine_name);
$machine_ip=addslashes($machine_ip);
$room_description=addslashes($room_description);
$block_name_ref=addslashes($block_name_ref);
$edit_row_id=addslashes($edit_row_id);


if($block_name_ref=='add_new')
{
$sql_query="INSERT INTO blocks_tb(block_name, created_dt, created_ip, created_by) VALUES ('$blocks_name', '$a_user_dt', '$a_user_ip', '$a_username') ";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{
$sql_sel="SELECT id from blocks_tb WHERE block_name='$blocks_name' AND created_dt='$a_user_dt' AND created_ip='$a_user_ip' AND created_by='$a_username' AND del=1 ORDER BY created_dt DESC";
$result_sel=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sel);
$row_sel=mysqli_fetch_array($result_sel);
$block_name_ref=$row_sel[0];
}
}
else if($block_name_ref && is_numeric($block_name_ref))
{
$sql_change="UPDATE blocks_tb SET
block_name= '".$blocks_name."',
updated_by= '".$a_username."',
updated_ip= '".$a_user_ip."',
updated_dt = '".$a_user_dt."'
WHERE del =1 AND id= '".$block_name_ref."'";
mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_change);
}

if($block_name_ref && is_numeric($block_name_ref) && $edit_row_id )
{
$sql_query='UPDATE rooms_tb SET
	block_id= "'.$block_name_ref.'",
	room_name="'.$room_no.'",
	machine_id="'.$machine_name.'",
	machine_ip="'.$machine_ip.'",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$edit_row_id.'"';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
}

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


$sql_section='SELECT * FROM blocks_tb WHERE  del=1   ORDER BY block_name ASC';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
$block_details_array=array();
$r_hd_block_name='';
$r_search_block_name='';
while(($row_section=mysqli_fetch_array($result_section))!=false)
{
	 $block_id=$row_section['id'];
	 $blocks_name=$row_section['block_name'];
	 $blocks_name=stripslashes($blocks_name);
	 $r_hd_block_name.='<input type="hidden" id="blk_id_'.$block_id.'" value="'.$blocks_name.'" />';
	 $block_details_array[$block_id]=$blocks_name;
	 if(strstr(strtolower($_REQUEST['search']),strtolower($blocks_name))==true)
	 $r_search_block_name.=' block_id="'.$block_id.'" OR';
}



?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic']; ?>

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
										  $search_string=" AND ($r_search_block_name room_no LIKE '%".addslashes($_REQUEST['search'])."%' OR machine_id LIKE '%".addslashes($_REQUEST['search'])."%' ) ";
 										  $news_link_details="search=".addslashes($_REQUEST['search'])."&";
										}

										 $sql_section_region='SELECT id FROM  rooms_tb WHERE del=1   '.$search_string.' ';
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

                                <th>Block </th>
															  <th>Hall/Room No.</th>
															  <th>Machine ID </th>
                                <th></th>

                              </tr>
                            </thead>
                            <tbody>
		<?PHP 
		$sql_section_region='SELECT * FROM  rooms_tb WHERE del=1 '.$search_string.' ORDER BY room_name ASC  LIMIT '.$start.','.$limit;
		$result_section_region=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_region);
 $row_count= mysqli_num_rows($result_section_region);
 if($row_count>0){
		while(($row_section_region=mysqli_fetch_array($result_section_region))!=false)
	   {
			 $p_id = $row_section_region['id'];
			 $t_block_id= $row_section_region['block_id'];
			 $t_room_name= $row_section_region['room_name'];
			 $t_machine_id= $row_section_region['machine_id'];


			 $t_block_id=stripslashes($t_block_id);
			 $t_room_name=stripslashes($t_room_name);
			 $t_machine_id=stripslashes($t_machine_id);



$position_name=substr($position_name,0,-2);
                    echo '<tr class="odd gradeX" >
                                <td >'.$block_details_array[$t_block_id].'</td>
						                    <td >'.$t_room_name.'</td>
												        <td >'.$t_machine_id.'</td>
                                <td nowrap>

								<button class="btn btn-sm btn-primary"   title="Edit" id="inline_save_'.$counter.'" name="update['.$counter.']"  value="'.$p_id.'" ><i class="icon-pencil"></i></button>

								<a class="btn btn-sm btn-danger padding_8" title="Trash"  data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$p_id.'\'"><i class="icon-trash " ></i></a>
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


					$sql='SELECT * FROM  rooms_tb WHERE del=1 and id="'.$edit_row_id.'" ';
					$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
					$rows=mysqli_fetch_array($result);

					$r_id = $rows['id'];
					$r_block_id= $rows['block_id'];
					$r_room_name= $rows['room_name'];
					$r_machine_id= $rows['machine_id'];
					$r_machine_ip= $rows['machine_ip'];
					$r_remarks= $rows['remarks'];


					$r_block_id=stripslashes($r_block_id);
					$r_room_name=stripslashes($r_room_name);
					$r_machine_id=stripslashes($r_machine_id);
					$r_machine_ip=stripslashes($r_machine_ip);
					$r_remarks=stripslashes($r_remarks);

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
								<div class="form-group ">
										<label for="block_name_ref" class="control-label col-sm-2">Block <span class="text-danger" >*</span></label>
										<div class="col-sm-3">
												<select name="block_name_ref" type="text" class="form-control" id="block_name_ref"    onchange="call_fillTitle()" >
														<option value="">--Select One--</option>
							 	  <?
										  echo '<option value="add_new" >Add New Block</option>';
											foreach($block_details_array as $block_id => $blocks_name)
											{
											if(stripslashes($r_block_id)==$block_id)
											echo '<option value="'.$block_id.'" selected="selected" >'.$blocks_name.'</option>';
											else
											echo '<option value="'.$block_id.'" >'.$blocks_name.'</option>';
											}

									?>
										</select>
										</div>
										<div class="col-sm-3"><input name="blocks_name" type="text" class="form-control" id="blocks_name" size="25" value="<?PHP echo $block_details_array[$r_block_id] ?>" /> </div>
								</div>

								<div class="form-group "> <label for="room_no" class="control-label col-sm-2">Hall/Room No. <span class="text-danger">*</span> </label> <div class="col-sm-3"> <input name="room_no" type="text" class="form-control" id="room_no" required maxlength="255" value="<?PHP echo $r_room_name ?>" /></div> </div>


						    <div class="form-group "> <label for="machine_name" class="control-label col-sm-2">Machine ID (, separated) </label> <div class="col-sm-3"><input name="machine_name" type="text" class="form-control" id="machine_name"  maxlength="255" value="<?PHP echo $r_machine_id ?>" /> </div></div>

						    <div class="form-group "> <label for="machine_ip" class="control-label col-sm-2">IP Address </label> <div class="col-sm-3"><input name="machine_ip" type="text" class="form-control" id="machine_ip"  maxlength="15" value="<?PHP echo $r_machine_ip ?>"/> </div></div>

						    <div class="form-group "> <label for="room_description" class="control-label col-sm-2">Description </label> <div class="col-sm-3"><textarea name="room_description" class="form-control" id="room_description"><?PHP echo $r_remarks ?></textarea></div></div>



                                    <div class="form-group">
                                          <div class="col-sm-offset-2 col-sm-10">
										  <input type="hidden" name="edit_row_id" value="<?PHP   echo $edit_row_id ?>" />
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Save">Save</button>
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
		 <?PHP echo $r_hd_block_name ?>
	 <span id="update_script">  </span>
	 <?PHP   echo $basic_js_details_array['basic']; ?>

	<script>
	function call_fillTitle()
	{
	var cval=$("#block_name_ref").val();
	$("#blocks_name").val('');
	if(cval && cval!='add_new')
	$("#blocks_name").val($("#blk_id_"+cval).val())


	}
	</script>




  </body>
</html>
