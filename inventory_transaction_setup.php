<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
  $form_reset=$_POST['form_reset'];
  if($_SESSION['check_form_submit']!=$form_reset)
  {
  $_SESSION['check_form_submit']=$form_reset;

 if($_POST['Submit']=='Update')
  {
$ug_limit=$_POST['ug_limit'];
$ug_duration=$_POST['ug_duration'];
$pg_limit=$_POST['pg_limit']; 
$pg_duration=$_POST['pg_duration'];
$staff_limit=$_POST['staff_limit'];
$staff_duration=$_POST['staff_duration']; 

$sql="UPDATE inventory_setup_tb SET 
ug_limit='".$ug_limit."',
ug_duration='".$ug_duration."',
pg_limit='".$pg_limit."',
pg_duration='".$pg_duration."',
staff_limit='".$staff_limit."',
staff_duration='".$staff_duration."',
updated_dt='$a_user_dt', 
updated_ip='$a_user_ip', 
updated_by='$a_username'
WHERE
id='1' ";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);

  if($result)
  {
   ////////////Update Log///////////////
  $log_object=array($url_ref,'Update','Successful','',$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are Updated...</div>';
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
         <div id="top_notification"><div class="top_notification_message"><?PHP echo $report; ?></div></div>

                  <div class="col-lg-12"><section class="panel">
                       <div class="panel-body">

						  <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >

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


    <div class="form-group ">
    <div class="col-sm-6">
<?

     $subject_details='<table width="100%" border="0" cellspacing="0" cellpadding="5" class="table table-bordered" id="mySampleTable">
    	  <tr bgcolor="#CCCCCC">
		  <td width="60%" nowrap="nowrap" ></td>
          <td width="20%" nowrap="nowrap" >Inventory Limit </td>
          <td width="20%" nowrap="nowrap" >Duration (Days)</td>
          
              </tr>';
		
 
$sql_c_academic='SELECT * FROM inventory_setup_tb WHERE id=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic); 
$row_c_academic=mysqli_fetch_array($result_c_academic);
$ug_limit=$row_c_academic['ug_limit'];
$ug_duration=$row_c_academic['ug_duration'];
$pg_limit=$row_c_academic['pg_limit'];
$pg_duration=$row_c_academic['pg_duration'];
$staff_limit=$row_c_academic['staff_limit'];
$staff_duration=$row_c_academic['staff_duration'];
 	


		$subject_details.=' 
		<tr style="display:none">
		   <td >U.G Student</td>
		   <td height="30"><input name="ug_limit" type="input" class="form-control" id="ug_limit" value="'.$ug_limit.'" maxlength="2"  size="1" /></td>
            <td height="30"><input name="ug_duration" type="input" class="form-control" id="ug_duration" value="'.$ug_duration.'" maxlength="2"  size="1"/>		</td>			 
          </tr>
		  	<tr style="display:none">
		   <td >P.G Student</td>
		   <td height="30"><input name="pg_limit" type="input"  class="form-control" id="pg_limit" value="'.$pg_limit.'" maxlength="2" size="1" /></td>
            <td height="30"><input name="pg_duration" type="input" class="form-control"  id="pg_duration" value="'.$pg_duration.'" maxlength="2"  size="1"/>		</td>			 
          </tr>
		  	  	<tr>
		   <td >Staff</td>
		   <td height="30"><input name="staff_limit" type="input"  class="form-control" id="staff_limit" value="'.$staff_limit.'" maxlength="2" size="1" /></td>
            <td height="30"><input name="staff_duration" type="input" class="form-control"  id="staff_duration" value="'.$staff_duration.'" maxlength="2"  size="1"/>		</td>			 
          </tr>';
    
    		
    	
     $subject_details.='</table>';

    echo $subject_details;
?>

                                          </div>
                                      </div>
                                      
								   <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Update">Save</button>
											  <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111);?>" />
                                          </div>
                                      </div>

                                  </form>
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



   <?PHP   echo $basic_js_details_array['basic']; ?>

  </body>
</html>
