<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
  

  if($_POST['Submit3']=='Save')
{
$confirm=$_SESSION['empuserid_login'];
$prev_password=$_POST['prev_password'];
$password=$_POST['password'];
$confirm_password=$_POST['confirm_password'];
  
$sql='SELECT member_id,password FROM web_account_setup WHERE  id="'.$confirm.'"';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
$row=mysqli_fetch_array($result);
$member_id=$row[0];
$previous_password=decrypt($row[1]);


if(trim($prev_password)==trim($previous_password))
{
if(trim($password)==trim($confirm_password))
{
$password=trim(encrypt($password));

$sql_query='UPDATE web_account_setup SET
	password= "'.$password.'",
	reset_password="",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$confirm.'"';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{
    $_SESSION['empusername_login']='';
    header("location:index.php");
}
else
{
$report='<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
}
else
{
$report='<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Password not match...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
}
else
{
$report='<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Current Password not a valid password...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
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

function encrypt($data_input){
    $key = "igrapixkey1";
    $td = mcrypt_module_open('cast-256', '', 'ecb', '');
    $iv = mcrypt_create_iv (mcrypt_enc_get_iv_size($td), MCRYPT_RAND);
    mcrypt_generic_init($td, $key, $iv);
    $encrypted_data = mcrypt_generic($td, $data_input);
    mcrypt_generic_deinit($td);
    mcrypt_module_close($td);
    $encoded_64=base64_encode($encrypted_data);
    return $encoded_64;
}

function decrypt($encoded_64){
    $decoded_64=base64_decode($encoded_64);
    $key = "igrapixkey1";// same as you used to encrypt
    $td = mcrypt_module_open('cast-256', '', 'ecb', '');
    $iv = mcrypt_create_iv (mcrypt_enc_get_iv_size($td), MCRYPT_RAND);
    mcrypt_generic_init($td, $key, $iv);
    $decrypted_data = mdecrypt_generic($td, $decoded_64);
    mcrypt_generic_deinit($td);
    mcrypt_module_close($td);
    return $decrypted_data;
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP    echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down']; ?>

  </head>

  <body>

  <section id="container" >

     <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
		  <?PHP    echo $breadcrumb_details ?>
              <div class="row">
				<?PHP 
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
			  else
			  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
			   ?>
         <div id="top_notification"><div class="top_notification_message"><?PHP  echo $report; ?></div></div>

                  <div class="col-lg-12"><section class="panel">
                       <div class="panel-body">
<h2  title="Employee Login" class="form-signin-heading"><img src="https://www.apdch.edu.in/images/page_gallery/apdch_logo.jpg" style="margin-left:-12px;"/>   </h2>
						  <div class="form">
            <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >

	  <div class="row">
                      <section class="panel">
                       <div class="panel-info" id="f_status3">
                              <div class="panel-heading">Secuirty policies require that you change your password </div>
							</div>
                          <div class="panel-body bio-graph-info">
						  <div class="form">
                                 
						 <div class="form-group ">
									  <label for="password" class="control-label col-sm-2">Current Password</label>
									  <div class="col-sm-3" style="font-family:Times New Roman, Times, serif; color:#fff;">
										 <input class="form-control " id="prev_password" name="prev_password" type="password" autocomplete="off" style="font-family:Times New Roman, Times, serif" required/>
									  </div>


								  </div>

								  <div class="form-group ">
									  <label for="password" class="control-label col-sm-2">Enter New Password</label>
									  <div class="col-sm-3">
										  <input class="form-control " id="password" name="password" type="password" autocomplete="off" style="font-family:Times New Roman, Times, serif" required/>
									  </div>
									   <div class="col-sm-6">
									  <input  type="button" readonly="true" class="btn btn-info" value="Show" id="show_id" onClick="populateform()">
									  <input  type="button" readonly="true"  class="btn btn-info" id="generate_password" onClick="generatepass(6)" value="Generate Password">
									  </div>

								  </div>
								  <div class="form-group ">
									  <label for="confirm_password" class="control-label col-sm-2">Confirm New Password</label>
									  <div class="col-sm-3">
										  <input class="form-control " id="confirm_password" name="confirm_password" type="password" style="font-family:Times New Roman, Times, serif" required/>
									  </div>
								  </div>


                                    <div class="form-group">
                                          <div class="col-sm-offset-2 col-sm-10">
										  <input type="hidden" name="edit_row_id" value="<?PHP    echo $edit_row_id ?>" />
                                              <button class="btn btn-danger" name="Submit3" type="submit" value="Save">Save</button>
                                              <button class="btn btn-default" type="reset">Reset</button>
                                          </div>
                                      </div>

						</div>
                          </div>
                      </section>
					  </div>

            </form>

                              </div>
						  <?PHP    echo $report ?>
						   </div>
                      </section></div>    </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>



   <?PHP    echo $basic_js_details_array['basic'].$basic_js_details_array['drop_down']; ?>
<script>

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

function generatepass(plength){
var keylist="ABCDEFGHIJKLMOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz123456789!@#%*+";
var temp='';
for (i=0;i<plength;i++)
temp+=keylist.charAt(Math.floor(Math.random()*keylist.length))
document.getElementById("password").value=temp;
document.getElementById("confirm_password").value=temp;
document.getElementById("show_id").value="Hide"
document.getElementById("password").type="text";
document.getElementById("confirm_password").type="text";
}

function populateform()
{
if(document.getElementById("show_id").value=="Hide")
{
document.getElementById("show_id").value="Show"
document.getElementById("password").type="password";
document.getElementById("confirm_password").type="password";
}
else
{
document.getElementById("show_id").value="Hide"
document.getElementById("password").type="text";
document.getElementById("confirm_password").type="text";
}

}
</script>
  </body>
</html>
