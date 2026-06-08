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
  $receipt_no=$_POST['receipt_no'];
  $remarks=$_POST['remarks'];

  $receipt_no=trim(strtoupper(strtolower($receipt_no)));
  $remarks=addslashes($remarks);


  $update_query="INSERT INTO fee_delete_tb(  receipt_no, comments, created_dt, created_by, created_ip) VALUES ( '$receipt_no', '$remarks', '$a_user_dt', '$a_username', '$a_user_ip')";
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $update_query);
    if($result)
    {
        ////////////Update Log///////////////
        $log_object=array($url_ref,'Add','Successful',$receipt_no,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
        insert_log($log_object);
        $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are added...</div>';


    }
  else
  {
   ////////////Update Log///////////////
  $log_object=array($url_ref,'Update','Unsuccessful','',$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  $report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong>  Please try later..</div>';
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
<form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" onSubmit="return validate_form(this)">

    <div class="row"><div class="col-sm-8 student_container">
  <section class="panel">
  <header class="panel-heading">
  Receipt
  </header>
    <div class="col-sm-12">
  <div class="form">
   <div class="form-group ">
  <label  for="receipt_no" class="control-label col-sm-2">Receipt No<span class="text-danger">*</span>
  </label>
  <div class="col-sm-3">
    <input name="receipt_no" type="text" class="form-control" id="receipt_no"  size="20" maxlength="70"  required/></div>
  <div class="col-sm-3">
    <input type="button"  name="Search" value="Search" class="btn btn-info" onclick="call_receipt_details()"/>
  </div>
  </div>
  <div class="form-group">
   <div class="col-sm-10" id="form-content-span">

   </div>
 </div>
 <span id="form-submit-id" style="display:none;">
  <div class="form-group">
 <label  for="receipt_no" class="control-label col-sm-2">Remarks 
 </label>
 <div class="col-sm-5">
   <textarea name="remarks" id="remarks" cols="30" rows="4" class="form-control"></textarea>
 </div>
 </div>


<div class="form-group ">
<div class="col-sm-offset-2 col-sm-2 padding-tb15">
    <button class="btn btn-lg btn-danger" name="Submit" type="submit" value="Update">Send Delete Request</button>
  </div>
    <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111) ?>" />
</div>
</span>

<?PHP   echo $report ?>

  </div>
  </div>
  </section>
  </div>

    <div class="col-sm-4 student_container">
    <section class="panel">
    <header class="panel-heading">
    Last Recipt
    </header>
      <div class="col-sm-12">
        <table width="100%" border="0" cellspacing="0" cellpadding="0" class="table table-bordered">
        <?
              $sql_report="SELECT * FROM fee_delete_tb WHERE del=1 and created_by='$a_username' ORDER BY status ASC, created_dt DESC";
              $result_report=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_report);
              while(($row_report=mysqli_fetch_array($result_report))!=false)
              {
                  $receipt_no=$row_report['receipt_no'];
                  $comments=$row_report['comments'];
                  $status=$row_report['status'];
                  $created_dt=$row_report['created_dt'];
                  if($status==1)
                  $bgcolor=' bgcolor="#D0F1CD" ';
                  else
                  $bgcolor=' bgcolor="#F9CAD1" ';

                  echo '<tr '.$bgcolor.'>
                  <td  height="30">'.date('d-m-y h:i a',strtotime($created_dt)).'</td>
                  <td >'.strtoupper($receipt_no).'</td>
                  <td >'.stripslashes($comments).'</td>
                  </tr>';
              }

         ?> </table>
  </div>
</div>
   </form>
  </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>
  <?PHP   echo $basic_js_details_array['basic']; ?>
  <script>
  function call_receipt_details()
  {
    var receipt_no=document.getElementById('receipt_no').value;
    document.getElementById('form-submit-id').style.display='none';
    document.getElementById('form-content-span').innerHTML='';
    if(receipt_no){
    $.ajax({
    type:"GET",
    url:"fee_delete_request_more.php?receipt_no="+receipt_no+"&flag=1",
    cache:false,
    success:function(rsponse)
      {
	  var rsponse_array = rsponse.split( "^^^^^" );
	  document.getElementById('form-content-span').innerHTML=rsponse_array[0];
    if(rsponse_array[1]=='allow')
	  {
    document.getElementById('form-submit-id').style.display='block';
	  }
    else {
      document.getElementById('form-submit-id').style.display='none';
  	  document.getElementById('receipt_no').value='';
    }
      }
    });
    }
  }
  </script>
  </body>
</html>
