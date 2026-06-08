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
$sql_query='UPDATE transport_tb SET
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
$t_number=$_POST['t_number'];
$s_location=$_POST['s_location'];
$s_location_id=implode(',',$s_location);
$t_type=$_POST['t_type'];
$reg_number=$_POST['reg_number'];
$t_capacity=$_POST['t_capacity'];
$t_route=$_POST['t_route'];
$t_contact=$_POST['t_contact'];
$trip_count=$_POST['trip_count'];



$t_route=addslashes($t_route);
// $s_location=addslashes($s_location);

$insert_count="0";
$attach_condition1 = $_FILES['t_photo']['name'];

/*********************Upload Condition One*********************/
if( $attach_condition1 !="")
{
$path_info = pathinfo($_FILES['t_photo']['name']);
// remove escape characters from $_POST array
$fileSize = $_FILES['t_photo']['size'];
$fileSize= $fileSize/1024;
if($fileSize<2048)
{
if (!in_array(strtolower($path_info['extension']),array('jpeg','gif','jpg','png')))//array('jpeg','gif','jpg')
{
//  die ("Cannot Upload This Type of File:: Only MS Word Format");
$insert_count="1";
$report='<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong>Please Upload  PNG,JPEG,GIF Formats...</div>';
}else{

// remove escape characters from $_POST array
$fileName = $_FILES['t_photo']['name'];
$tmpName  = $_FILES['t_photo']['tmp_name'];
$fileSize = $_FILES['t_photo']['size'];
$fileType = $_FILES['t_photo']['type'];

$fp      = fopen($tmpName, 'r');
$content = fread($fp, filesize($tmpName));
$content = addslashes($content);
fclose($fp);

if(!get_magic_quotes_gpc())
{
$fileName = addslashes($fileName);
}
//generate random number
$random_digit=rand(0000,9999);
$new_file_name=$random_digit.$fileName;
//echo "New_file_name".$new_file_name;
$path= "files/transport/".$new_file_name;

// ***********************************
//if(copy($HTTP_POST_FILES['p_picture']['tmp_name'], $path))
if(copy($_FILES['t_photo']['tmp_name'], $path))
{ }
else
{
echo "Error";
}
}//else condition for jpeg document file
$attach_file_1 =str_replace(" ","%20",$new_file_name);


}else
{
$insert_count="1";
$report='<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Image Size Must be less than 2 MB...</div>';
}
}
else
{
$attach_file_1 =$_POST['hd_t_photo'];
}
if($insert_count==0)
{
//the submit button has been pressed
$sql_update='UPDATE transport_tb SET
transport_number= "'.$t_number.'",
transport_type= "'.$t_type.'",
reg_number= "'.$reg_number.'",
transport_capacity= "'.$t_capacity.'",
transport_image= "'.$attach_file_1.'",
transport_contact= "'.$t_contact.'",
transport_route= "'.$t_route.'",
stoping_details= "'.$s_location_id.'",
trip_count= "'.$trip_count.'",
updated_dt="'.$a_user_dt.'",
updated_ip="'.$a_user_ip.'",
updated_by="'.$a_username.'"
where id ="'.$edit_row_id.'"';

$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_update);
if($result)
{
$report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Successful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
$flag=1;
}
else
{
$report='<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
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

										   $search_string=" AND ( transport_number LIKE '%".addslashes($_REQUEST['search'])."%'  OR reg_number LIKE '%".addslashes($_REQUEST['search'])."%'  ) ";


 $news_link_details="search=".addslashes($_REQUEST['search'])."&";
										}

										 $sql_section_region='SELECT * FROM transport_tb  where  del =1  '.$search_string.' ';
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

                                <th>Vehicle Id </th>
								 <th>Vehicle No </th>
								 <th></th>
                              </tr>
                            </thead>
                            <tbody>
		<?PHP 



		$sql='SELECT * FROM  transport_tb WHERE del=1 '.$search_string.' ORDER BY created_dt DESC LIMIT '.$start.','.$limit;
		$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
 $row_count= mysqli_num_rows($result);
 if($row_count>0){
		while(($rows=mysqli_fetch_array($result))!=false)
	   {
			$p_id = $rows['id'];
$t_number=$rows['transport_number'];
$reg_number=$rows['reg_number'];

                    echo '<tr class="odd gradeX" >
                                <td >'.$t_number.'</td>
								 <td >'.$reg_number.'</td>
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

	 $sql='SELECT * FROM  transport_tb WHERE del=1 and id="'.$edit_row_id.'" ';
	 $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
	 $rows=mysqli_fetch_array($result);
$p_id = $rows['id'];
$t_number=$rows['transport_number'];
$s_location=$rows['stoping_details'];
$s_stops=explode(',', $s_location);
$t_type=$rows['transport_type'];
$reg_number=$rows['reg_number'];
$t_capacity=$rows['transport_capacity'];
$t_image=$rows['transport_image'];
$t_contact=$rows['transport_contact'];
$t_route=$rows['transport_route'];
$trip_count=$rows['trip_count'];

 $trip_count_details='<select name="trip_count" id="trip_count" class="form-control">';
for($t=1;$t<6;$t++)
{
if($t==$trip_count)
$trip_count_details.='<option value="'.$t.'" selected="selected">'.$t.'</option>';
else
$trip_count_details.='<option value="'.$t.'">'.$t.'</option>';
}
$trip_count_details.='</select>';

if($t_type=='Auto')
{
	$t_type_details="<input name='t_type' type='radio' value='Bus' />
      Bus
        <input name='t_type' type='radio' value='Van' />
        Van
        <input name='t_type' type='radio' value='Auto' checked='checked' />
        Auto";
}
else if($t_type=='Van')
{
	$t_type_details="<input name='t_type' type='radio' value='Bus'  />
      Bus
        <input name='t_type' type='radio' value='Van' checked='checked'/>
        Van
        <input name='t_type' type='radio' value='Auto' />
        Auto";
}
else
{
	$t_type_details="<input name='t_type' type='radio' value='Bus' checked='checked' />
      Bus
        <input name='t_type' type='radio' value='Van' />
        Van
        <input name='t_type' type='radio' value='Auto' />
        Auto";
}
$t_contact=stripslashes($t_contact);
$t_route=stripslashes($t_route);
$s_location=stripslashes($s_location);

$t_image_details='';
if($t_image!='')
$t_image_details='<img src="files/transport/'.$t_image.'"  width="50" height="50" />';
					}


					  ?>

				   <div class="form">

								 <div class="form-group ">
                                        <div class="col-sm-12" style="text-align:right;"><a href="<?PHP   echo $url.'?page='.$_REQUEST['page'].'&search='.$_REQUEST['search'] ?>" ><i class="icon-arrow-left"></i> Back</a></div>
                                  </div>


                      <div class="row">
                      <section class="panel">

                          <div class="panel-body bio-graph-info">

						  <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >

                    <div class="form-group ">
                   		 <label for="t_number" class="control-label col-sm-2">Vehicle Id  <span class="text-danger">*</span></label>
                   		 <div class="col-sm-3"><input name="t_number" type="text" class="form-control" id="t_number" size="20" maxlength="30" required value="<?PHP    echo htmlentities($t_number, ENT_QUOTES) ?>" />
                   		 </div>
                    </div>
                     <div class="form-group ">
                     		<label for="reg_number" class="control-label col-sm-2">Vehicle No <span class="text-danger" >*</span></label>
                     		<div class="col-sm-3">
                     		 <input name="reg_number" type="text" class="form-control" id="reg_number" size="20" maxlength="20" required value="<?PHP    echo htmlentities($reg_number, ENT_QUOTES) ?>"/>
                       		</div>
							<label for="t_type" class="control-label col-sm-2">Vehicle Type</label>
                     		 <div class="col-sm-3"><?PHP    echo $t_type_details ?> </div>
                       </div>

                     <div class="form-group ">
                       <label for="t_capacity" class="control-label col-sm-2">Capacity<span class="text-danger" >*</span></label>
                             <div class="col-sm-3">
							<input name="t_capacity" type="number" class="form-control" id="t_capacity" size="20" maxlength="6"  required value="<?PHP    echo htmlentities($t_capacity, ENT_QUOTES) ?>"/>
                            </div>
							</div>
							  <div class="form-group ">
							 <label for="t_photo" class="control-label col-sm-2">Photo</label>
                             <div class="col-sm-3"><input name="t_photo" type="file" class="form-control" id="t_photo"  /><input name="hd_t_photo" type="hidden" class="input" id="hd_t_photo" value="<?PHP    echo htmlentities($t_image, ENT_QUOTES) ?>" /> </div>

                             <div class="col-sm-3"> <?PHP    echo $t_image_details ?> </div>


                                      </div>
                <div class="form-group ">
				 <label for="t_route" class="control-label col-sm-2">Route </label>
				 <div class="col-sm-3"> <input name="t_route" type="text" class="form-control" id="t_route" size="20" maxlength="20" value="<?PHP    echo htmlentities($t_route, ENT_QUOTES) ?>"/></div>

				  <label for="t_contact" class="control-label col-sm-2">Contact </label>
				 <div class="col-sm-3"><input name="t_contact" type="text" class="form-control" id="t_contact" size="20" maxlength="15"  onkeyup="validatephone(this)" value="<?PHP    echo htmlentities($t_contact, ENT_QUOTES) ?>"/></div>
					  </div>

					            <div class="form-group ">
                    <label for="trip_count" class="control-label col-sm-2">Trip <span class="text-danger">*</span></label>
                    <div class="col-sm-1"><?PHP    echo $trip_count_details ?>
                    </div>
                    </div>


                    <!--<div class="form-group ">-->
                    <!--<label for="s_location" class="control-label col-sm-2">Stops <span class="text-danger">*</span></label>-->
                    <!--<div class="col-sm-3"><textarea name="s_location" class="form-control"    id="s_location" required><?PHP    echo htmlentities($s_location, ENT_QUOTES) ?></textarea>-->
                    <!--</div>-->
                    <!--</div>-->
                    
                    
                     <div class="form-group ">
                    <label for="s_location" class="control-label col-sm-2">Stops <span class="text-danger">*</span></label>
                    <div class="col-sm-3">
                        <?PHP         
                          $sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  transport_stopping_tb WHERE  del!=0 ORDER BY stopping_order ASC');
                          $act=0;
                          while(($row_section=mysqli_fetch_array($sql_section)))
                          {
                          $s_id=$row_section['id'];
                          $stopping_name=$row_section['stopping_name'];
                         
                          if($act%2==0)
                          $bgc=' class="inner_content_bg2" ';
                          else
                          $bgc='';
                          $act++;
                          $ckd='';
                         if(in_array($s_id,$s_stops)==true)
                          $ckd='checked';
                          echo '<div class="col-sm-6">
                          <label><input name="s_location[]" type="checkbox" id="s_location[]" value="'.$s_id.'" '.$ckd.'/> '.$stopping_name.' </label>
                        </div> ';
                          }       
                                              
                               ?>  
                        <!--<textarea name="s_location" class="form-control"    id="s_location" required><?PHP     /*echo htmlentities($s_location, ENT_QUOTES)*/ ?></textarea>-->
                    </div>
                    </div>
                    

                   		   <div class="form-group">
                                          <div class="col-sm-offset-2 col-sm-10">
										  <input type="hidden" name="edit_row_id" value="<?PHP   echo $edit_row_id ?>" />
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Save">Save</button>
                                              <button class="btn btn-default" type="reset">Reset</button>
                                          </div>
                                      </div>

                                  </form>
                              </div>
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

   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['date_time_picker'].$basic_js_details_array['text_editor'];?>
<script>
$(function() {

  $('#i_date').datetimepicker({
	format: "DD-MM-YYYY HH:mm"
    });
 });

 function SelectType()
{

var type=document.getElementById('c_type').value;

if(type == "Postal"){

document.getElementById('courier_details').style.display = 'none';
document.getElementById('hand_details').style.display = 'none';
}
if(type == "Courier"){

document.getElementById('courier_details').style.display = 'block';
document.getElementById('hand_details').style.display = 'none';
}
if(type == "Hand"){
document.getElementById('courier_details').style.display = 'none';
document.getElementById('hand_details').style.display = 'block';
}

}

</script>




  </body>
</html>
