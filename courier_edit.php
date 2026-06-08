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
$sql_query='UPDATE courier_tb SET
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
$c_date=$_POST['c_date'];
$c_inout=$_POST['c_inout'];
$from_name=$_POST['from_name'];
$to_name=$_POST['to_name'];
$c_category=$_POST['c_category'];
$c_type=$_POST['c_type'];
$c_number=$_POST['c_number'];
$c_company=$_POST['c_company'];
$h_name=$_POST['h_name'];
$h_designation=$_POST['h_designation'];
$item_name=$_POST['item_name'];
$quantity=$_POST['quantity'];
$c_receiver=$_POST['c_receiver'];

if($c_type =="Courier")
{
$h_name="";
$h_designation="";
}
if($c_type =="Hand")
{
$c_number="";
$c_company="";
}
if($c_type =="Postal")
{
$c_number="";
$c_company="";
$h_name="";
$h_designation="";
}


if($c_date!='')
{
$c_date.=':00';
$c_date=date('Y-m-d H:i:s',strtotime($c_date));
}
$from_name=addslashes($from_name);
$to_name=addslashes($to_name);
$c_category=addslashes($c_category);
$c_type=addslashes($c_type);
$c_number=addslashes($c_number);
$c_company=addslashes($c_company);
$h_name=addslashes($h_name);
$h_designation=addslashes($h_designation);
$item_name=addslashes($item_name);
$quantity=addslashes($quantity);
$c_receiver=addslashes($c_receiver);

//the submit button has been pressed
$sql_update='UPDATE courier_tb SET
courier_date= "'.$c_date.'",
courier_inout= "'.$c_inout.'",
category= "'.$c_category.'",
 courier_from= "'.$from_name.'",
  courier_to= "'.$to_name.'",
  c_type= "'.$c_type.'",
   courier_no= "'.$c_number.'",
    courier_company= "'.$c_company.'",
	 h_name= "'.$h_name.'",
	  h_designation= "'.$h_designation.'",
	   item_name= "'.$item_name.'",
	    quantity= "'.$quantity.'",
	 courier_receiver= "'.$c_receiver.'",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
where id ="'.$edit_row_id.'"';

$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_update);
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

										   $search_string=" AND ( courier_inout LIKE '%".addslashes($_REQUEST['search'])."%' OR courier_from LIKE '%".addslashes($_REQUEST['search'])."%' OR courier_to LIKE '%".addslashes($_REQUEST['search'])."%'   OR DATE(courier_date) LIKE '%".date('Y-m-d',strtotime($_REQUEST['search']))."%' ) ";


 $news_link_details="search=".addslashes($_REQUEST['search'])."&";
										}

										 $sql_section_region='SELECT * FROM courier_tb  where  del =1  '.$search_string.' ';
										 //echo $sql_section_region;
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

                                <th>Date </th>
								  <th>In/Out </th>
								    <th>From </th>
									  <th>To </th>
                                <th></th>

                              </tr>
                            </thead>
                            <tbody>
		<?PHP 



		$sql='SELECT * FROM  courier_tb WHERE del=1 '.$search_string.' ORDER BY courier_date DESC LIMIT '.$start.','.$limit;
		$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
 $row_count= mysqli_num_rows($result);
 if($row_count>0){
		while(($row=mysqli_fetch_array($result))!=false)
	   {
			$p_id = $row['id'];
$rc_date=$row['courier_date'];
$rc_io=$row['courier_inout'];
$rc_category=$row['category'];
$rc_from=$row['courier_from'];
$rc_to=$row['courier_to'];

if($rc_io=='in')
{
$op_1_check=" checked='checked'";
$op_2_check="";
$cate_2_details= $i_category_details;
$cate_1_details='';

}
else
{
$op_1_check="";
$op_2_check=" checked='checked' ";
$cate_2_details='';
$cate_1_details= $i_category_details;
}
$rc_date = date("d-m-Y H:i",strtotime ($rc_date));
$rc_from=stripslashes($rc_from);
 $rc_to=stripslashes($rc_to);

                    echo '<tr class="odd gradeX" >
                                <td >'.$rc_date.'</td>
								 <td >'.ucwords($rc_io).'</td>
								  <td >'.$rc_from.'</td>
								   <td >'.$rc_to.'</td>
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
     $class_type_array=array("School", "Management", "Administration", "IT Dept", "Teaching Staff", "Non Teaching Staff", "Student", "Library", "Transport", "Others");
	 $c_type_array=array("Postal", "Courier", "Hand");

	 $sql_section='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
     $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
      $department_array=array();
      while(($row_section=mysqli_fetch_array($result_section))!=false)
       {
         $s_id=$row_section['id'];
         $category_name=$row_section['name'];
         $category_name=stripslashes($category_name);
         $department_array[$s_id]=$category_name;
		 $t_category_details.='<option value="'.$s_id.'" >'.$category_name.'</option>';
        }

	 $sql='SELECT * FROM  courier_tb WHERE del=1 and id="'.$edit_row_id.'" ';
	 $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
	 $rows=mysqli_fetch_array($result);
$p_id = $rows['id'];
$rc_date=$rows['courier_date'];
$rc_io=$rows['courier_inout'];
$rc_category=$rows['category'];
$rc_from=$rows['courier_from'];
$rc_to=$rows['courier_to'];
$c_type=$rows['c_type'];
$rc_no=$rows['courier_no'];
$rc_company=$rows['courier_company'];
$h_name=$rows['h_name'];
$h_designation=$rows['h_designation'];
$item_name=$rows['item_name'];
$quantity=$rows['quantity'];
$c_receiver=$rows['courier_receiver'];

 $i_category_details='<label class="control-label col-sm-2">Department<span class="text-danger">*</span> </label><div class="col-sm-3"> <select name="c_category" id="c_category" class="form-control" style="width:150px;"> <option value="" >--Select--</option>';


foreach($department_array as $deptid => $deptname)
{
if($deptid==$rc_category)
$i_category_details.='<option value="'.$deptid.'" selected="selected" >'.$deptname.'</option>';
else
$i_category_details.='<option value="'.$deptid.'" >'.$deptname.'</option>';
}
$i_category_details.='</select></div>';


$c_type_details='<select name="c_type" id="c_type" class="form-control" onchange="SelectType()">';
for($x=0;$x<sizeof($c_type_array);$x++)
{
if($c_type_array[$x]==$c_type)
 $c_type_details.='<option value="'.$c_type_array[$x].'" selected="selected" >'.$c_type_array[$x].'</option>';
 else
  $c_type_details.='<option value="'.$c_type_array[$x].'" >'.$c_type_array[$x].'</option>';
}
 $c_type_details.='</select>';

 if($c_type=="Courier")
	{$disp_c ="block";}else{$disp_c ="none";}
		if($c_type=="Hand")
	{$disp_h ="block";}else{$disp_h ="none";}

if($rc_io=='in')
{
$op_1_check=" checked='checked'";
$op_2_check="";
$cate_2_details= $i_category_details;
$cate_1_details='';

}
else
{
$op_1_check="";
$op_2_check=" checked='checked' ";
$cate_2_details='';
$cate_1_details= $i_category_details;
}
 $rc_date = date("d-m-Y H:i",strtotime ($rc_date));
 $rc_from=stripslashes($rc_from);
 $rc_to=stripslashes($rc_to);
 $rc_no=stripslashes($rc_no);
 $rc_company=stripslashes($rc_company);
 $h_name=stripslashes($h_name);
 $h_designation=stripslashes($h_designation);
 $item_name=stripslashes($item_name);
 $quantity=stripslashes($quantity);
 $c_receiver=stripslashes($c_receiver);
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
                                          <label for="c_date" class="control-label col-sm-2">Date <span class="text-danger" >*</span></label>
                                          <div class="col-sm-3">
                                     	 <input name="c_date" type="text"  class="form-control dtcalendar"  id="c_date"  required value="<?PHP    echo htmlentities($rc_date, ENT_QUOTES) ?>"  maxlength="16" />
                                          </div>
                                      </div>

                                      <div class="form-group ">
                                          <label for="c_inout" class="control-label col-sm-2">In / Out<span class="text-danger" >*</span></label>
                                          <div class="col-sm-3">
										  <input name="c_inout" type="radio" value="in"  <?PHP echo $op_1_check ?> checked="checked"  onclick="document.getElementById('to_department_id').innerHTML=document.getElementById('hd_list').value; document.getElementById('from_department_id').innerHTML='';" />
        In
          <input name="c_inout" type="radio" value="out" <?PHP echo $op_2_check ?> onClick="document.getElementById('from_department_id').innerHTML=document.getElementById('hd_list').value; document.getElementById('to_department_id').innerHTML='';" />
          Out
                                         </div>
                                      </div>

								   <div class="form-group ">
								    <label for="from_name" class="control-label col-sm-2">From <span class="text-danger">*</span> </label>
								    <div class="col-sm-3">  <input name="from_name" type="text" class="form-control" id="from_name" size="35" maxlength="255" required value="<?PHP    echo htmlentities($rc_from, ENT_QUOTES) ?>" /></div>
								   <div id="from_department_id"><?PHP echo  $cate_1_details ?></div>
								  </div>


								   <div class="form-group ">
								   <label for="to_name" class="control-label col-sm-2">To  <span class="text-danger">*</span> </label>
								    <div class="col-sm-3"><input name="to_name" type="text" class="form-control" id="to_name" size="35" maxlength="255" required value="<?PHP    echo htmlentities($rc_to, ENT_QUOTES) ?>" /> </div>

                   <div  id="to_department_id"><?PHP echo  $cate_2_details ?></div>
</div>
                    <div class="form-group ">
                     <label for="department_short_name" class="control-label col-sm-2">Type <span class="text-danger">*</span></label>
                     <div class="col-sm-3"><?PHP echo  $c_type_details ?>
                     </div>
                     </div>

                    <div class="form-group " id="courier_details" style="display:<?PHP echo $disp_c; ?>">
                     <label for="c_number" class="control-label col-sm-2">Courier No </label>
                     <div class="col-sm-3"> <input name="c_number" type="text" class="form-control" id="c_number" size="30" maxlength="255" value="<?PHP    echo htmlentities($rc_no, ENT_QUOTES) ?>" /></div>
					   <label for="c_company" class="control-label col-sm-2">Courier Company </label>
                     <div class="col-sm-3">  <input name="c_company" type="text" class="form-control" id="c_company" size="35" maxlength="255" value="<?PHP    echo htmlentities($rc_company, ENT_QUOTES) ?>" /></div>
                     </div>
<div class="form-group " id="hand_details"  style="display:<?PHP echo $disp_h ?>">
                     <label for="h_name" class="control-label col-sm-2">Name </label>
                     <div class="col-sm-3"><input name="h_name" type="text" class="form-control" id="h_name" size="35" maxlength="255" value="<?PHP    echo htmlentities($h_name, ENT_QUOTES) ?>"/></div>
					   <label for="h_designation" class="control-label col-sm-2">Designation </label>
                     <div class="col-sm-3">  <input name="h_designation" type="text" class="form-control"  id="h_designation" size="35" maxlength="255" value="<?PHP    echo htmlentities($h_designation, ENT_QUOTES) ?>"/></div>
                     </div>
                    <div class="form-group ">
					<label for="item_name" class="control-label col-sm-2">Item Name  <span class="text-danger">*</span>  </label>
                    <div class="col-sm-3"> <input name="item_name" type="text" class="form-control" id="item_name" size="35" maxlength="255" value="<?PHP    echo htmlentities($item_name, ENT_QUOTES) ?>" />
                    </div>
                    <label for="quantity" class="control-label col-sm-2">Quantity  <span class="text-danger">*</span>  </label>
                    <div class="col-sm-1"> <input name="quantity" type="text" class="form-control" id="quantity" required maxlength="5" size="5" onKeyUp="validatenumber(this)" value="<?PHP    echo htmlentities($quantity, ENT_QUOTES) ?>" />
                    </div>
                    </div>

                    <div class="form-group ">
                    <label for="c_receiver" class="control-label col-sm-2">Receiver/Sender  <span class="text-danger">*</span></label>
                    <div class="col-sm-3"> <input name="c_receiver" type="text" class="form-control" id="c_receiver" size="35" maxlength="255" value="<?PHP    echo htmlentities($c_receiver, ENT_QUOTES) ?>" />
                    </div>
                    </div>

                   		   <div class="form-group">
                                          <div class="col-sm-offset-2 col-sm-10">
										  <input type="hidden" name="edit_row_id" value="<?PHP   echo $edit_row_id ?>" />
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Save">Save</button>
                                              <button class="btn btn-default" type="reset">Reset</button>
                                          </div>
                                      </div>
<input type='hidden' name='hd_list' id='hd_list' value='<?PHP echo $i_category_details?>' />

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

   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['date_time_picker'];?>
<script>
$(function() {

  $('#c_date').datetimepicker({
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
