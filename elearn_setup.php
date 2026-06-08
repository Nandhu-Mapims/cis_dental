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

 

    $atype=$_POST['id'];
    $from_time=$_POST['from_time'];
    $to_time=$_POST['to_time'];
    for($i=0;$i<sizeof($atype);$i++){
        $f_atype=addslashes($atype[$i]);
        $f_from_time=addslashes($from_time[$i]);
        $f_to_time=addslashes($to_time[$i]);
        
        $sql="UPDATE activity_time_tb SET 
        from_time='".$f_from_time."',
        to_time='".$f_to_time."',
        updated_dt='$a_user_dt',
        updated_ip='$a_user_ip',
        updated_by='$a_username'
        WHERE
        id='".$f_atype."' ";
        $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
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
              <div class="col-sm-4">
                <table   cellpadding="0" cellspacing="0" class="table table-bordered">
                  <tr bgcolor="#CCC">
                    <td height="30" width="10%"> Year </td>
                    <td width="30%"> From Time  (24 hour format)</td>
                    <td width="30%"> To Time  (24 hour format)</td>
                  </tr>
                <?PHP 

               $sql_c_academic='SELECT * FROM activity_time_tb WHERE del=1 ORDER BY ayear ASC';
               $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
               while(($row_c_academic=mysqli_fetch_array($result_c_academic))!=false){
               $id=$row_c_academic['id'];
               $ayear=$row_c_academic['ayear'];
               $from_time=substr($row_c_academic['from_time'],0,-3);
               $to_time=substr($row_c_academic['to_time'],0,-3);

               $c1=$c2='';
               if($atype==1)$c2='checked'; else $c1='checked';
               echo ' <tr  >
                       <td width="115" height="30" valign="middle" nowrap="nowrap"> '.$ayear.' <input   name="id[]"  type="hidden" value="'.$id.'" >  </td>
                       
                       
                        <td   valign="middle" > <input  class="form-control dtime" name="from_time[]" id="from_time" type="input" value="'.$from_time.'" >  </td>
                       
                        <td   valign="middle" > <input  class="form-control dtime" name="to_time[]" id="to_time" type="input" value="'.$to_time.'" >  </td>
                     
                       
                       
                       </tr>';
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
 
  </body>
</html>
