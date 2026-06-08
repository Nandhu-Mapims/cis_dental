<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
/*** F5 ****/
  $form_reset=$_POST['form_reset'];
  if($_SESSION['check_form_submit']!=$form_reset)
  {
  $_SESSION['check_form_submit']=$form_reset;
/*** F5 ****/
  if($_POST['Submit']=='Submit')
  {

$c_date=$_POST['c_date'];
$c_inout=$_POST['c_inout'];
$from_name=$_POST['from_name'];
$to_name=$_POST['to_name'];


$c_category=$_POST['c_category'];
$c_number=$_POST['c_number'];
$c_company=$_POST['c_company'];
$c_type=$_POST['c_type'];
$c_number=$_POST['c_number'];
$c_company=$_POST['c_company'];
$h_name=$_POST['h_name'];
$h_designation=$_POST['h_designation'];
$item_name=$_POST['item_name'];
$quantity=$_POST['quantity'];
$c_receiver=$_POST['c_receiver'];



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



$sql_leave="INSERT INTO courier_tb(courier_date, courier_inout, category, courier_from, courier_to,c_type, courier_no, courier_company,  h_name,h_designation, item_name,quantity,courier_receiver,  created_dt, created_ip, created_by) VALUES ('$c_date', '$c_inout', '$c_category',  '$from_name', '$to_name', '$c_type', '$c_number', '$c_company', '$h_name', '$h_designation', '$item_name', '$quantity',  '$c_receiver',  '$a_user_dt', '$a_user_ip', '$a_username')";
$result_leave=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_leave);
if($result_leave)
{
  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are added...</div>';
  $log_object=array($url_ref,'Add','Successful','',$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  }
}

}//f5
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

  </head>

  <body>

  <section id="container" >

      <!--header start-->
      <?PHP   require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP   require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
		  <?PHP   echo $breadcrumb_details ?>
              <div class="row">
				<?PHP 
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
			  else
			  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
			   ?>
			   <!-- Popup message-->
         <div id="top_notification"><div class="top_notification_message"><?PHP echo $report; ?></div></div>

                  <div class="col-lg-12"><section class="panel">
                       <div class="panel-body">

						  <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >


                                      <div class="form-group ">
                                          <label for="c_date" class="control-label col-sm-2">Date <span class="text-danger" >*</span></label>
                                          <div class="col-sm-3">
                                     	 <input name="c_date" type="text"  class="form-control dtcalendar"  id="c_date"  required value="<?PHP echo date('d-m-Y H:i'); ?>"  maxlength="16" />
                                          </div>
                                      </div>

                                      <div class="form-group ">
                                          <label for="c_inout" class="control-label col-sm-2">In / Out<span class="text-danger" >*</span></label>
                                          <div class="col-sm-3">
										  <input name="c_inout" type="radio" value="in" checked="checked"  onclick="document.getElementById('to_department_id').innerHTML=document.getElementById('hd_list').value; document.getElementById('from_department_id').innerHTML='';" />
        In
          <input name="c_inout" type="radio" value="out" onClick="document.getElementById('from_department_id').innerHTML=document.getElementById('hd_list').value; document.getElementById('to_department_id').innerHTML='';" />
          Out
                                         </div>
                                      </div>

								   <div class="form-group ">
								    <label for="from_name" class="control-label col-sm-2">From <span class="text-danger">*</span> </label>
								    <div class="col-sm-3">  <input name="from_name" type="text" class="form-control" id="from_name" size="35" maxlength="255" required/></div>
								   <div id="from_department_id"> </div>
								  </div>


								   <div class="form-group ">
								   <label for="to_name" class="control-label col-sm-2">To  <span class="text-danger">*</span> </label>
								    <div class="col-sm-3"><input name="to_name" type="text" class="form-control" id="to_name" size="35" maxlength="255" required/> </div>

                   <div  id="to_department_id">
                    <label for="c_category" class="control-label col-sm-2"> Department <span class="text-danger">*</span></label>
                    <div class="col-sm-3">
        <select name="c_category" id="c_category" class="form-control"  style="width:150px;">
            <option value="" >--Select--</option>
						<?
						$sql_section='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
						$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
						while(($row_section=mysqli_fetch_array($result_section))!=false)
						{
								$s_id=$row_section['id'];
								$category_name=$row_section['name'];
								$category_name=stripslashes($category_name);
							echo "<option value='$s_id' >".htmlentities($category_name,ENT_QUOTES)."</option>";
							$dept_str.="<option value='$s_id' >".htmlentities($category_name,ENT_QUOTES)."</option>";
						}
						?>
            </select>
                    </div>
                    </div>
</div>
                    <div class="form-group ">
                     <label for="department_short_name" class="control-label col-sm-2">Type <span class="text-danger">*</span></label>
                     <div class="col-sm-3"><select name="c_type" id="c_type" class="form-control" onChange="SelectType()" required>
        <option value='Postal' >Postal</option>
        <option value='Courier' >Courier</option>
        <option value='Hand' >Hand</option>
       </select>
                     </div>
                     </div>
                    <div class="form-group " id="courier_details" style="display:none">
                     <label for="c_number" class="control-label col-sm-2">Courier No </label>
                     <div class="col-sm-3"> <input name="c_number" type="text" class="form-control" id="c_number" size="30" maxlength="255" /></div>
					   <label for="c_company" class="control-label col-sm-2">Courier Company </label>
                     <div class="col-sm-3">  <input name="c_company" type="text" class="form-control" id="c_company" size="35" maxlength="255" /></div>
                     </div>
<div class="form-group " id="hand_details" style="display:none">
                     <label for="h_name" class="control-label col-sm-2">Name </label>
                     <div class="col-sm-3"><input name="h_name" type="text" class="form-control" id="h_name" size="35" maxlength="255" /></div>
					   <label for="h_designation" class="control-label col-sm-2">Designation </label>
                     <div class="col-sm-3">  <input name="h_designation" type="text" class="form-control"  id="h_designation" size="35" maxlength="255" /></div>
                     </div>
                    <div class="form-group ">
					<label for="item_name" class="control-label col-sm-2">Item Name  <span class="text-danger">*</span>  </label>
                    <div class="col-sm-3"> <input name="item_name" type="text" class="form-control" id="item_name" size="35" maxlength="255" />
                    </div>
                    <label for="quantity" class="control-label col-sm-2">Quantity  <span class="text-danger">*</span>  </label>
                    <div class="col-sm-1"> <input name="quantity" type="text" class="form-control" id="quantity" required maxlength="5" size="5" onKeyUp="validatenumber(this)" />
                    </div>
                    </div>

                    <div class="form-group ">
                    <label for="c_receiver" class="control-label col-sm-2">Receiver/Sender  <span class="text-danger">*</span></label>
                    <div class="col-sm-3"> <input name="c_receiver" type="text" class="form-control" id="c_receiver" size="35" maxlength="255" />
                    </div>
                    </div>

                   		   <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">


                                              <button class="btn btn-danger" name="Submit" type="submit" value="Submit">Save</button>
                                              <button class="btn btn-default" type="reset">Reset</button>
											  <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111);?>" />
                                          </div>
                                      </div>

                                  </form><textarea style="display:none;" name="hd_list" id="hd_list"><label class='control-label col-sm-2'>Department<span class='text-danger'>*</span> </label><div class='col-sm-3'> <select name='c_category' id='c_category' class='form-control' style='width:150px;'> <option value='' >--Select--</option> <?PHP echo $dept_str ?>  </select></div></textarea>
                              </div>
						  <?PHP   echo $report ?>
						   </div>
                      </section></div>    </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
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
