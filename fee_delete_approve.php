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

  if($receipt_no!='')
  {
  $update_query="UPDATE student_fee SET
  del='0',
  updated_dt='".$a_user_dt."',
  updated_ip='".$a_user_ip."',
  updated_by='".$a_username."'
  WHERE receipt_no='".$receipt_no."'";
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $update_query);



  $update_query="UPDATE fee_delete_tb SET
  status='1',
  updated_dt='".$a_user_dt."',
  updated_ip='".$a_user_ip."',
  updated_by='".$a_username."'
  WHERE receipt_no='".$receipt_no."'";
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $update_query);

  }
    if($result)
    {
        ////////////Update Log///////////////
        $log_object=array($url_ref,'Delete','Successful',$receipt_no,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
        insert_log($log_object);
        $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are deleted...</div>';


    }
  else
  {
   ////////////Update Log///////////////
  $log_object=array($url_ref,'Update','Unsuccessful','',$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  $report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong> Please try later..</div>';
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
  <div class="col-sm-4"><select name="receipt_no"   class="form-control" id="receipt_no" onchange="this.form.submit()">
<option value="">--Select Receipt--</option>
<?
$receipt_no=$_POST['receipt_no'];
$receipt_no_ref='';
$receipt_comment_details='';
$sql_report="SELECT receipt_no, created_dt, comments FROM fee_delete_tb WHERE del=1 and status='0'  ORDER BY created_dt ASC";
$result_report=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_report);
while(($row_report=mysqli_fetch_array($result_report))!=false)
{
$rec_no=$row_report['receipt_no'];
$created_dt=$row_report['created_dt'];
$comments=$row_report['comments'];
if($receipt_no==$rec_no)
{
echo '<option value="'.$rec_no.'" selected="selected">'.date('d-m-y h:i a',strtotime($created_dt)).' | '.$rec_no.'</option>';
$receipt_comment_details=$comments;
$receipt_no_ref=$rec_no;
}
else
echo '<option value="'.$rec_no.'">'.date('d-m-y h:i a',strtotime($created_dt)).' | '.$rec_no.'</option>';

}
?>
</select></div>
  </div>
  <?PHP if($receipt_no_ref!='')
      { ?>
  <div class="form-group">
   <div class="col-sm-10" id="form-content-span">
     <?
     $s_count=0;

     $sql_2="SELECT * FROM student_fee WHERE del =1 AND receipt_no='$receipt_no_ref' ORDER BY id ASC";
     $result_2=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_2);
     $a_counter=0;
     $final_fee_type='';
     $final_fee_amount_temp=0;
     $final_discount_amount=0;
     $final_paid_date='';
	 $final_fee_name_details=array(); 
	$sql="SELECT * FROM  fee_label_master WHERE  del=1 ORDER BY fee_order ASC";
	$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
	while(($rows=mysqli_fetch_array($result))!=false)
	{
	$id=$rows['id'];
	$category_name=$rows['fee_name'];
	$final_fee_name_details[$id]=stripslashes($category_name); 
	}

     while(($row_2=mysqli_fetch_array($result_2))!=false)
     {

       $f_id=$row_2['id'];
       $fee_id=$row_2['fee_id'];
       $fee_name=$row_2['fee_name'];
       $admission_no=$row_2['register_no'];
       $ref_receipt_no =$row_2['receipt_no'];
       $ref_paid_date=$row_2['paid_date'];
       $ref_fee_amount=$row_2['amount'];
       $ref_fine_amount=$row_2['fine_amount'];
       $ref_discount_amount=$row_2['discount_amount'];
       $ref_total_amount=$row_2['total_amount'];



       if($a_counter==0)
       {
       $sql_academic_details="select  	A.register_no, A.student_name, A.student_initial, A.academic_year, B.degree_name, B.department_name  from student_profile_tb as A inner join basic_setup_course_tb as B on A.course_id=B.id  where A.del=1 AND B.del=1 AND A.register_no='$admission_no'  ";
       $result_academic_details=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_academic_details);
       $row_academic_details=mysqli_fetch_array($result_academic_details);
       $admission_no=$row_academic_details[0];
       $student_name=$row_academic_details[1];
       $student_initial=$row_academic_details[2];
       $academic_year=$row_academic_details[3];
       $degree_name=$row_academic_details[4];
       $department_name=$row_academic_details[5];
       $section_name=$row_academic_details[6];
       $final_discount_amount=$ref_discount_amount;
       $final_paid_date=date('d-m-Y', strtotime($ref_paid_date));
       $a_counter++;
       }
       $final_fee_type.=$final_fee_name_details[$fee_name].'</br>';
       $final_fee_amount_temp+=$ref_fee_amount;

     }


     $student_name=ucwords($student_name).' '.strtoupper($student_initial);
     $degree_name=ucwords($degree_name).' '.strtoupper($department_name).$section_name.' '.$academic_year;



     $final_fee_amount_temp+=$ref_fine_amount;
     $final_fee_amount_temp-=$final_discount_amount;


     echo '
      <table width="400" height="100%" border="0" cellpadding="0" cellspacing="0" class="table table-bordered">
      <tr>
      <td height="30" width="100" valign="top"><strong>Receipt</strong></td>
      <td width="300" valign="top">'.$ref_receipt_no.'</td>
      </tr>
      <tr>
      <td height="30" valign="top"><strong>Date</strong></td>
      <td valign="top">'.$final_paid_date.'</td>
      </tr>
      <tr>
      <td height="30" valign="top"><strong>Roll No.</strong></td>
      <td valign="top">'.$admission_no.'</td>
      </tr>
      <tr>
      <td height="30" valign="top" ><strong>Name</strong></td>
      <td valign="top">'.$student_name.'</td>
      </tr>
      <tr>
      <td height="30" valign="top"><strong>Class</strong></td>
      <td valign="top">'.$degree_name.'</td>
      </tr>
      <tr>
      <td height="30" valign="top"><strong>Fee Details</strong></td>
      <td valign="top">'.$final_fee_type.'</td>
      </tr>
       <tr>
      <td height="30" valign="top"><strong>Fee Amount</strong></td>
      <td valign="top">'.$final_fee_amount_temp.'</td>
      </tr>

   <tr>
       <td height="35" valign="top" bgcolor="#FFFFFF"><span class="database_content">Remarks</span></td>
       <td height="35" bgcolor="#FFFFFF" class="class_name">'.$receipt_comment_details.'</td>
     </tr>
     </table>';


     ?>
   </div>
 </div>



<div class="form-group ">
<div class="col-sm-offset-2 col-sm-2 padding-tb15">
    <button class="btn btn-lg btn-danger" name="Submit" type="submit" value="Update">Delete</button>
  </div>
    <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111) ?>" />
</div>


<?PHP }
  echo $report; ?>

  </div>
  </div>
  </section>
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
  </body>
</html>
