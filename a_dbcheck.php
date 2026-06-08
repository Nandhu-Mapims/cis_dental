<?
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE);
$a_username=$_SESSION['empusername_login'];
require('a_config_sqli.php');
require('widget.php');
$academic_date=$_POST['attendance_date'];
if($academic_date=='')
$academic_date='2017-04-27';
else
$academic_date=date('d-m-Y',strtotime($academic_date));

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP  echo $basic_style_details_array['basic'] ?>

  </head>

  <body>

  <section id="container" class="">
      <!--header start-->
      <?PHP  require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP  require('sidebar.php');
		 ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">

           <?PHP  echo $breadcrumb_details ;	?>


			  <div class="row">
			  <br>  
			  
                      <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >
      		   <div class="col-sm-3"><input name="attendance_date" type="text" class="form-control calendar pull-right" id="attendance_date"   value="<?PHP echo $academic_date; ?>"   /></div><div class="col-sm-3">
                  <button type="submit" class="btn btn-danger" value="Go"> Go </button></div>
                     </form>
                </div>
                  <div class="row">
                      <?
                      include_once("a_attWidget.php");
                      $fdata=staff_attendance($academic_date);

                      echo $fdata[0].$fdata[1].$fdata[2];

                      ?>


              </div>




          </section>
      </section>
      <!--main content end-->
  </section>

   <?PHP  echo $basic_js_details_array['basic'] ?>

  </body>
</html>



<?



?>
