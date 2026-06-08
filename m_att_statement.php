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

    $a_id=$_POST['a_id'];
    $a_name=$_POST['a_name'];
    $a_status=$_POST['a_status'];
    $st_id=$_POST['staff_category'];
    $st_id=addslashes($st_id);
    if($st_id){

      $sql = 'UPDATE att_statement SET
      del= "0",
      updated_dt= "'.$a_user_dt.'",
      updated_ip= "'.$a_user_ip.'",
      updated_by= "'.$a_username.'"
      where staff_cat = "'.$st_id.'" AND del=1';
      $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);

    for($i=0;$i<sizeof($a_name);$i++)
    {
      $stmt_id=addslashes($a_id[$i]);
      $stmt_name=addslashes($a_name[$i]);
      $stmt_status=addslashes($a_status[$i]);

      if($stmt_id=='' && $stmt_status==1)
      {
        $sql="INSERT INTO att_statement( staff_cat, stmt_option, a_status, created_dt, created_ip, created_by) VALUES ('$st_id','$stmt_name', '$stmt_status', '$a_user_dt', '$a_user_ip', '$a_username')";
        $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
      }
      else if($stmt_id)
      {
        $sql = 'UPDATE att_statement SET
        staff_cat= "'.$st_id.'",
        stmt_option= "'.$stmt_name.'",
        a_status= "'.$stmt_status.'",
        del="1",
        updated_dt= "'.$a_user_dt.'",
        updated_ip= "'.$a_user_ip.'",
        updated_by= "'.$a_username.'"
        where id = "'.$stmt_id.'"';
        $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
      }
    }
  }
  if($result)
  {
  ////////////Update Log///////////////
  $log_object=array($url_ref,'Update','Successful',$st_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
  }
  else
  {

   ////////////Update Log///////////////
  $log_object=array($url_ref,'Update','Unsuccessful',$st_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  $report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong> Please try again...</div>';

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
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down']; ?>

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
            <label for="search_category" class="control-label col-sm-2">Category<span class="text-danger" >*</span></label>
            <div class="col-sm-3">
              <select name="staff_category" id="staff_category" class="form-control" onchange="this.form.submit()">
              <option value="">--Select--</option> <?
              $staff_category_ref=$_REQUEST['staff_category'];
              $sql_c_academic="Select DISTINCT(B.id),B.category_name from staff_profile_tb AS A INNER JOIN edu_setup_tb AS B ON A.job_category = B.id where A.del=1  AND B.category='Category' ORDER BY A.job_category ASC ";
              $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
              while(($row_c_academic=mysqli_fetch_array($result_c_academic))!=false)
              {
                $ct_id=$row_c_academic[0];
                $category_name=$row_c_academic[1];
                if(($ct_id==$staff_category_ref))
                echo '<option value="'.$ct_id.'"  selected>'.$category_name.'</option>';
                else
                echo '<option value="'.$ct_id.'"  >'.$category_name.'</option>';
              }
              ?>
               </select>

            </div>
            </div>

<?PHP if($staff_category_ref){ ?>

    <div class="form-group ">
    <div class="col-sm-6">
<?

     $subject_details='
     <table cellpadding="3" cellspacing="0" id="ex_mySampleTable" class="table table-bordered">
 <tr>
 <td width="10%" valign="middle" nowrap="nowrap" bgcolor="#DDDDDD">S.No.</td>
 <td width="60%" valign="middle" nowrap="nowrap" bgcolor="#DDDDDD"> Option</td>
 <td width="30%" height="35" valign="middle" align="center" bgcolor="#DDDDDD" nowrap><label><input name="e_check_all" id="e_check_all" type="checkbox"   value="1" onclick="call_checkall()"/> Enable</label></td>
 </tr>
  ';
  $leave_option = array("periods_attended_allocated" => "Periods Attended/Allocated",
  "deputation_periods" => "Deputation Periods",
  "od" => "OD",
  "non_fp_punch" => "Non FP Punch - Modified (days)",
  "pre_approval" => "Pre Approval Leave/Permission",
  "post_approval" => "Post Approval Leave/Permission",
  "total_working" => "No. of Working Days",
  "present" => "Present",
  "leave" => "Total Leave ",
  "late" => "Late",
  "permission" => "Permission",
  "lop" => "LOP Deduction");
  $ecounter=0;
  foreach($leave_option as $opt_name => $opt_label)
  {

    $sql_she="SELECT * FROM att_statement WHERE del=1  AND staff_cat ='$staff_category_ref'  AND stmt_option ='$opt_name' ";
    $result_she=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_she);
    $row_she=mysqli_fetch_array($result_she);
    $a_id=$row_she['id'];
    $a_status=$row_she['a_status'];
    if($a_status==1)
    $a_status=' checked="checked"';
    else
    $a_status='';

    $subject_details.='<tr>
        <td height="30" valign="middle" nowrap="nowrap">'.($ecounter+1).'</td>
         <td >
         <input name="a_id[]" id="a_id[]" type="hidden" value="'.$a_id.'" />
         <input name="a_name[]" id="a_name[]" type="hidden" value="'.$opt_name.'" />
         '.$opt_label.'
       </td>
         <td valign="middle" nowrap="nowrap"><input name="a_status['.$ecounter.']" id="a_status_'.$ecounter.'" type="checkbox"  class="form-control"  value="1" '.$a_status.'/></td>
          </tr>';
    $ecounter++;
  }
  $subject_details.='
  </table>';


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
<?PHP } ?>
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
   <script>


   function call_checkall()
   {
     var e_check=document.getElementById('e_check_all').checked;
     var a_name=document.getElementsByName('a_name[]');
     for(var i=0;i<a_name.length;i++)
     document.getElementById('a_status_'+i).checked=e_check;
   }
   </script>
  </body>
</html>
