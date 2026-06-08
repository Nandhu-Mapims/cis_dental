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

    include('sms_sender.php');
    $sms_message=$_POST['sms_message'];
    $mobile_number=$_POST['mobile_number'];
    $mobile_number_list=explode(',',$mobile_number);
    array_unique($mobile_number_list);
    $message_counter=0;
    $mobile_no_list=array();
    $url_added_string='&msgtype=4&dcs=8&ishex=1';
    $sms_message1=utftotsciihex($sms_message);
    if($sms_message1){
    for($i=0;$i<sizeof($mobile_number_list);$i++)
    {
    $s_mobile_number=trim($mobile_number_list[$i]);
    if($s_mobile_number)
    {
    $mobile_no_list[]=$s_mobile_number;
    }
    }
    if(sizeof($mobile_no_list)>0)
    {
    $mobile_no_array=array();
    $mobile_no_array=array_chunk($mobile_no_list,1);
    foreach($mobile_no_array as $key => $value)
    {
    $mobile_no_string=implode(',',$mobile_no_array[$key]);
    sendSMS($mobile_no_string,$sms_message1,$url_added_string);
    }
    $sent_number_list=implode(', ',$mobile_no_list);
    $sms_message=addslashes($sms_message);
    $sql="INSERT INTO sms_message_tb (mobile_no, message_type, sample_message, created_dt,created_ip, created_by) VALUES ('$sent_number_list','Announcement','$sms_message','$a_user_dt', '$a_user_ip', '$a_username')";
    $result = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
    $message_counter=sizeof($mobile_no_list);
    }
    if($message_counter>0)
    {
    ////////////Update Log///////////////
    $log_object=array($url_ref,'Send SMS ','Successful',$message_counter,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
    insert_log($log_object);

    $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Message Sent  to '.$message_counter.' mobile(s)...</div>';
    }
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
                                          <label for="group_title" class="control-label col-sm-2">Mobile Number <span class="text-danger" >*</span></label>
                                          <div class="col-sm-5">
                                            <textarea name="mobile_number"  id="mobile_number" class="form-control"   rows="3"  onkeyup="validatemnumber(this)" placeholder="9999999999,9999999999" required></textarea>
                                            <br><strong>Note:</strong> <br />
                                        Mobile number Seperated by &quot; , &quot; <br />
                                        Maximum mobile number 100.
                                          </div>
                                      </div>

								   <div class="form-group "> <label for="group_mobile" class="control-label col-sm-2">Message <span id="remain"> </span> <span class="text-danger">*</span> </label> <div class="col-sm-5">
                     <textarea name="sms_message"  id="sms_message" class="form-control"  rows="6" onkeyup="get_count(this.value);" onmouseup="get_count(this.value);" onblur="get_count(this.value);" onmousedown="get_count(this.value);" ></textarea></div> </div>




								   <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">



                                      <a class="btn btn-danger " data-toggle="modal" href="#myModal2" >Send SMS</a>

											  <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111);?>" />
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

                 Are you sure to send sms...

             </div>
             <div class="modal-footer">
                 <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                 <button class="btn btn-danger" name="Submit" type="submit" value="Update">Send SMS</button>
             </div>
         </div>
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
<script>

/////////////Message Count 160 Char/////////////
function get_count(sms_message)
{
var message_length = sms_message.length;
var remain_char=800-message_length;
var alert_text= remain_char+"/800";
if(remain_char<0)
{
	var message=document.getElementById("sms_message").value;
	message=message.substr(0,800);
	document.getElementById("sms_message").value=message;
}

document.getElementById("remain").innerHTML=alert_text;
}

function validatemnumber(xxxxx)
{
	var maintainplus = '';
	var numval = xxxxx.value
	if ( numval.charAt(0)=='+' ){ var maintainplus = '+';}
	curphonevar = numval.replace(/[\\A-Za-z!"$%^&*_={};:'@#~\/<>?|`\]\[]/g,'');
	xxxxx.value = maintainplus + curphonevar;
	var maintainplus = '';
	xxxxx.focus;
}
</script>
  </body>
</html>
