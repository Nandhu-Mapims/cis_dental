<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);


?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic']; ?>
  <link href="css/receipt_new.css" rel="stylesheet" type="text/css" />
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
    <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >



    <div class="col-sm-3">

      <section class="panel">
      <header class="panel-heading">
      Filter
      </header>
      <div class="col-sm-12">
      <div class="form">

      <div class="form-group ">
      <label  class="control-label col-sm-12">
    Receipt Number
      </label>
      <div class="col-sm-12">
<textarea name="search_input" class="form-control" id="search_input"></textarea>
      </div>
      </div>
      <div class="form-group ">
        <label  class="control-label col-sm-2">
        </label>
        <div class="col-sm-8"> <input type="button" name="Submit" value="Search"   class="btn btn-danger" onclick="call_search_student()"  />
        </div>
      </div>
      <div class="form-group" id="sResult_pane">

      </div>

      </div>
      </div>
      </section>
    </div>
      <div class="col-sm-9" >
        <div class="row"><div class="col-sm-12 student_container2">
        <section class="panel">
        <div class="row col-sm-12 padding-tb15">
          <div class="form">
             <div class="form-group ">
             <div class="col-sm-8" >
             </div>
              <div class="col-sm-2">
                  <button class="btn btn-info" name="Printbtn" type="button" value="print" onclick="print_bonafide_certificate()"> Print</button>

              </div>
              </div>

              <div class="form-group ">
             <div class="col-sm-12" id="form_details_panel">
                <?PHP echo $final_report_details ?>
             </div>
             </div>

          </div>
          </div>
          </section>
          </div></div>


        </div>


  </form>
  </aside>
  </div>
  </section>
  </section>
  <!--main content end-->
  </section>
  <span id="update_script">  </span> <?PHP   echo $basic_js_details_array['basic'] ; ?>
  <script  src="certificate_generate.js" type="text/javascript"></script>


  </body>
</html>
