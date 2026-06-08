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
 
    $l_roll_no=$_POST['roll_no'];
    $l_punch_time=$_POST['punch_time'];
    for($i=0;$i<sizeof($l_roll_no);$i++)
    { 
        if($l_roll_no[$i] && $l_punch_time[$i])
        {
            $user_id=addslashes($l_roll_no[$i] );
            $punch_dt=date('Y-m-d H:i:s',strtotime($l_punch_time[$i]));
            
            $tbl_name='punchtimedetails_'.date('Y',strtotime($punch_dt)).ceil(date('m',strtotime($punch_dt))/4);
            $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], "INSERT INTO $tbl_name( tktno, p_date ) VALUES ('$user_id', '$punch_dt' )"); 
        }
    }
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
    <style>.dtcalendar{ width:180px; }</style>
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



          <div class="form-group ">
              <div class="col-sm-5">
                <table   cellpadding="0" cellspacing="0" class="table table-bordered">
                  <tr bgcolor="#CCC">
                    <td height="30" width="10%"> #</td>
                    <td height="30" width="50%"> Roll No. </td>
                    <td width="40%"> Date & Time </td>
                  </tr>
                <?PHP 
 
               for($i=0;$i<10;$i++)
               {
                

               echo ' <tr   >
                       <td height="30" valign="middle" nowrap="nowrap"> '.($i+1).' </td>
                       <td ><input name="roll_no[]" type="text"  class="form-control" /> </td>
                       <td ><input name="punch_time[]" type="text" id="punch_time_'.$i.'"  class="form-control dtcalendar" placeholder="DD-MM-YYYY HH:MM" /> </td>
                       </tr>';
               		$count++;
               }

               ?>


                           </table>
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
   
<link rel="stylesheet" type="text/css" href="assets/dtpicker/css/bootstrap-datetimepicker.min.css" /> 
<script src="assets/dtpicker/js/bootstrap-datetimepicker.min.js"></script>
<script>
 $(function () { 
     for(var i=0;i<10;i++)
     {
       $('#punch_time_'+i).datetimepicker({ format: "dd-mm-yyyy hh:ii"  });  
     }
    
 });
</script>
  </body>
</html>
