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

       <section class="panel">
         <div class="panel-body">
           <div class="form">
    <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >
   <div class="form-group ">
      <div class="col-xs-3" id="category_search" <?PHP echo $hide_2 ?>><select name="search_category" id="search_category" class="form-control" > <option value="All">All</option> <?
       $sql_c_academic="Select DISTINCT(B.id),B.category_name from staff_profile_tb AS A INNER JOIN edu_setup_tb AS B ON A.job_category = B.id where A.del=1 AND (A.releaving_date > DATE(NOW()) OR A.releaving_date='0000-00-00') AND B.category='Category' ORDER BY A.job_category ASC ";
       $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
       $cat_array=array();
       while(($row_c_academic=mysqli_fetch_array($result_c_academic))!=false)
       {
         $ct_id=$row_c_academic[0];
         $category_name=$row_c_academic[1];
         $cat_array[$ct_id]=$category_name;
         if(($ct_id==$_POST['search_category']))
         echo '<option value="'.$ct_id.'"  selected>'.$category_name.'</option>';
         else
         echo '<option value="'.$ct_id.'"  >'.$category_name.'</option>';
       }
       ?>
        </select></div>      <div class="col-xs-1"><input name="Submit" type="submit" class="btn btn-lg btn-info btn-sm pull-right" value="Go"   /> </div>
	<?PHP if($_POST['search_category']){ ?>	<div class="col-xs-6  text-right">
            <input type="button" name="Submit" value="Print" class="btn btn-info" onclick="callPrintContent('form_details_span','1','')" />

          </div> <?PHP } ?></div>
<?
$att_header=array();
$att_header[0]='Salary Report';
callPrintHeader($att_header,'1');  ?>
<div class="form-group ">
      <div class="col-sm-12" id="form_details_span">

      <?
if($_SERVER['REQUEST_METHOD']=='POST')
        {


              $search_string=$_POST['search_category'];

			  if ($search_string!='All')
			  $search_input_list= ' AND job_category LIKE "%'.$search_string.'%" ';
		      else
              $search_input_list='';


  $final_student_profile='<div class="row" id="print_content"><div class="col-sm-12 student_container2" >
'.$hd_input_value.'
<table cellpadding="3" cellspacing="0" class="table table-bordered" style="background-color:#fff;">
<thead>
<tr bgcolor="#DDDDDD">
<th width="5%" align="center" height="35">S.No.</th>
<th width="10%" align="center" height="35">S.ID</th>
<th width="25%" align="center" height="35">Name</th>
<th width="15%" align="center" height="35">Category</th>
<th width="5%" align="center">From</th>
<th width="5%" align="center">To</th>
<th width="5%" align="center">Basic</th>
<th width="5%" align="center">Margin</th>
<th width="5%" align="center">D.A</th>
<th width="5%" align="center">HRA</th>
<th width="5%" align="center">Medical</th>
<th width="5%" align="center">Conveyance</th>
<th width="5%" align="center">Total</th>
</tr>
</thead><tbody>';
$staff_order=getstaffOrder();
$staff_order_str="";
if($staff_order)
$staff_order_str=" ORDER BY FIELD(id, $staff_order)";

 $sql_stu="SELECT * FROM staff_profile_tb WHERE del=1 AND (releaving_date ='0000-00-00' OR releaving_date>DATE(NOW()))  $search_input_list $staff_order_str ";
 //echo $sql_stu;
//$sql_stu="SELECT * FROM staff_profile_tb WHERE del=1";
$result_stu=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_stu);

if(mysqli_num_rows($result_stu)>0)
{
$wcounter=0;
 while(($row_search=mysqli_fetch_array($result_stu))!=false)
    {
 // $row_search=mysqli_fetch_array($result_stu);
  $st_id=$row_search['id'];
  $staff_id=$row_search['staff_id'];
  $staff_name=$row_search['staff_name'];
  $staff_initial=$row_search['staff_initial'];
  $staff_title=$row_search['staff_title'];
  $job_category=$row_search['job_category'];

  $st_id=stripslashes($st_id);
  $staff_id=stripslashes($staff_id);
  $staff_name=stripslashes($staff_name);
  $staff_initial=stripslashes($staff_initial);
  $staff_title=stripslashes($staff_title);
  if($staff_title)$staff_title.='. ';




$final_student_profile_temp='';
$final_student_profile_temp1='';
 $sql_group="SELECT * FROM salary_tb  WHERE del=1 AND staff_id='".$st_id."'  ORDER BY from_date ASC";
 $result_group=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_group);
 $ecounter=0;
 if(mysqli_num_rows($result_group)>0)
 {
 while(($row_group=mysqli_fetch_array($result_group))!=false)
 {
      $g_id=$row_group['id'];
      $g_from_date=$row_group['from_date'];
      $g_to_date=$row_group['to_date'];

      $g_basic_pay=$row_group['basic_pay'];
      $g_basic_margin=$row_group['basic_margin'];
      $g_d_allowance=$row_group['d_allowance'];
      $g_hra_allowance=$row_group['hra_allowance'];
      $g_m_allowance=$row_group['m_allowance'];
      $g_c_allowance=$row_group['c_allowance'];
      $g_total_amount=$row_group['total_amount'];

      if($g_from_date && $g_from_date!='0000-00-00')
      $g_from_date=date('m-Y',strtotime($g_from_date));
      else
      $g_from_date='';

      if($g_to_date && $g_to_date!='0000-00-00')
      $g_to_date=date('m-Y',strtotime($g_to_date));
      else
      $g_to_date='';


if($final_student_profile_temp=='')
$final_student_profile_temp='
 	   <td valign="middle" nowrap="nowrap">'.$g_from_date.'</td>
 	   <td valign="middle" nowrap="nowrap">'.$g_to_date.'</td>
 	   <td valign="middle" nowrap="nowrap">'.$g_basic_pay.'</td>
 	   <td valign="middle" nowrap="nowrap">'.$g_basic_margin.'</td>
        <td valign="middle" nowrap="nowrap">'.$g_d_allowance.'</td>
        <td valign="middle" nowrap="nowrap">'.$g_hra_allowance.'</td>
        <td valign="middle" nowrap="nowrap">'.$g_m_allowance.'</td>
        <td valign="middle" nowrap="nowrap">'.$g_c_allowance.'</td>
        <td valign="middle" nowrap="nowrap">'.$g_total_amount.'</td> ';
else
$final_student_profile_temp1.='<tr>
 	   <td valign="middle" nowrap="nowrap">'.$g_from_date.'</td>
 	   <td valign="middle" nowrap="nowrap">'.$g_to_date.'</td>
 	   <td valign="middle" nowrap="nowrap">'.$g_basic_pay.'</td>
 	   <td valign="middle" nowrap="nowrap">'.$g_basic_margin.'</td>
        <td valign="middle" nowrap="nowrap">'.$g_d_allowance.'</td>
        <td valign="middle" nowrap="nowrap">'.$g_hra_allowance.'</td>
        <td valign="middle" nowrap="nowrap">'.$g_m_allowance.'</td>
        <td valign="middle" nowrap="nowrap">'.$g_c_allowance.'</td>
        <td valign="middle" nowrap="nowrap">'.$g_total_amount.'</td> </tr>';
 $ecounter++;
 }
 }


$rowspan='';
if($ecounter>1)
$rowspan=" rowspan='$ecounter' ";
if($final_student_profile_temp=='')
$final_student_profile_temp='
 	   <td valign="middle" nowrap="nowrap"> </td>
 	   <td valign="middle" nowrap="nowrap"> </td>
 	   <td valign="middle" nowrap="nowrap"> </td>
 	   <td valign="middle" nowrap="nowrap"> </td>
        <td valign="middle" nowrap="nowrap"> </td>
        <td valign="middle" nowrap="nowrap"> </td>
        <td valign="middle" nowrap="nowrap"> </td>
        <td valign="middle" nowrap="nowrap"> </td>
        <td valign="middle" nowrap="nowrap"> </td> ';

 ////////////////////////////////Admission //////////////////////////////
 $final_student_profile.='<tr>
 <td  height="30"   '.$rowspan.'>'.($wcounter+1).'</td>
<td '.$rowspan.'>'.$staff_id.' </td>
<td '.$rowspan.'>'.trim($staff_title.$staff_name.' '.$staff_initial).'</td>
<td '.$rowspan.'>'.$cat_array[$job_category].' </td>
'.$final_student_profile_temp.'</tr>
'.$final_student_profile_temp1;

 $wcounter++;

}//last while
 $final_student_profile.='</tbody></table>';
echo $final_student_profile;

}//last if



echo '';
}//post if

      ?>
      </div>
      </div>
    </form>

            </div>
          </div>
        </section>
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
