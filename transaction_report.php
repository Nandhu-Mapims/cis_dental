<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{

  if($_POST['Submit']=='Search')
  {

      $issue_return_ref=$_POST['issue_return'];
      $from_date_ref=$_POST['from_date'];
      $to_date_ref=$_POST['to_date'];
      $student_id_ref=$_POST['student_id'];
      $is_damaged_ref=$_POST['is_damaged'];
  
      $search_str=addslashes($from_date_ref.' - '.$to_date_ref.' - '.$issue_return_ref.' - '.$student_id_ref);
      ///////////////Update Log////////////////
      $log_object=array($url_ref,'View','Successful',$search_str,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
      insert_log($log_object);
    $search_string_id='';
    $search_string_damage='';
      $search_final_label='';
       if($from_date_ref!='')
      {
       $search_final_label.=' from  '.$from_date_ref.' ';
       if($to_date_ref=='')
       $search_final_label.=' till now  ';
      }

      if($to_date_ref!='')
      {
      if($from_date_ref=='')
      $search_final_label.=' up ';
      $search_final_label.=' to  '.$to_date_ref.' ';
      }
      $from_date=$to_date=date('Y-m-d');
      if($from_date_ref)
      $from_date=date('Y-m-d',strtotime($from_date_ref));
      if($to_date_ref)
      $to_date=date('Y-m-d',strtotime($to_date_ref));
      if($issue_return_ref=='')
      {
      $search_string=" AND ((A.check_out_date>='$from_date' AND A.check_out_date<='$to_date') OR  (A.check_in_date>='$from_date' AND A.check_in_date<='$to_date'))";
      $issue_return_ref=' Issued & Return';
      }
      if($issue_return_ref=='Issued')
      $search_string=" AND (A.check_out_date>='$from_date' AND A.check_out_date<='$to_date')";
      if($issue_return_ref=='Return')
      $search_string=" AND (A.check_in_date>='$from_date' AND A.check_in_date<='$to_date')";
      if($issue_return_ref=='Due')
      $search_string=" AND (A.due_date>='$from_date' AND A.due_date<='$to_date' AND A.check_in_date='0000-00-00 00:00:00')";

 if($student_id_ref!='')
      $search_string_id=" AND A.register_no='$student_id_ref' ";
      
       if($is_damaged_ref!='')
      $search_string_damage=" AND A.is_damage='$is_damaged_ref' ";
      
      $search_final_label_ref[0]=' Library '.  $issue_return_ref;
      $search_final_label_ref[1]= $search_final_label ;
      $search_final_label=$issue_return_ref.' | '.$search_final_label.' | '.$student_id_ref.' | '.($is_damaged_ref==1?"Damaged":"").' ';
      $search_transaction_details='';

   /*   if($search_final_label)
      $search_final_label=substr($search_final_label,0,-2);*/

      if($search_string)
      {
      $query2="SELECT A.register_no, A.book_id, A.check_out_date, A.due_date, A.check_in_date, B.course_type, B.resource_type, B.resource_name, B.author_name,A.is_damage FROM library_transaction_tb AS A INNER JOIN book_tb AS B ON A.book_id=B.accession_no  where  A.del =1 AND B.del=1 $search_string $search_string_id $search_string_damage ORDER BY A.id ASC";
      $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $query2);
      if(mysqli_num_rows($result)>0)
      {


      $search_transaction_details='
      <table width="895" border="0" cellpadding="4" cellspacing="0" class="table table-bordered">
       <thead>
          <tr>
          <th width="5%" height="35" align="left" nowrap="nowrap" bgcolor="#F4F4F4" >S.No. </th>
          <th width="7%" align="center" nowrap="nowrap" bgcolor="#F4F4F4" >Reg. No.&nbsp;&nbsp; </th>
          <th width="8%" align="center" nowrap="nowrap" bgcolor="#F4F4F4" >Name&nbsp;&nbsp; </th>
      	<th width="8%" align="center" nowrap="nowrap" bgcolor="#F4F4F4" >Branch&nbsp;&nbsp;</th>
          <th width="8%" align="left" nowrap="nowrap" bgcolor="#F4F4F4" >Resource </th>
          <th width="8%" align="left" nowrap="nowrap" bgcolor="#F4F4F4" >Accession No </th>
          <th width="13%" align="left" nowrap="nowrap" bgcolor="#F4F4F4" >Title&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
          <th width="7%" align="center" nowrap="nowrap" bgcolor="#F4F4F4" >Author &nbsp;&nbsp;</th>
          <th width="7%" align="center" nowrap="nowrap" bgcolor="#F4F4F4" >Issue Date&nbsp;&nbsp; </th>
          <th width="12%" align="center" nowrap="nowrap" bgcolor="#F4F4F4" >Due Date&nbsp;&nbsp;</th>
          <th width="7%" align="center" nowrap="nowrap" bgcolor="#F4F4F4" >Return Date&nbsp;&nbsp;</th>
          <th width="7%" align="center" nowrap="nowrap" bgcolor="#F4F4F4" >Status&nbsp;&nbsp;</th>

        </tr>
         </thead>
        ';
      $counter = 0;

      $resource_type_array=array();
      $sql_section='SELECT * FROM  book_category_tb WHERE category="Resource"  AND del=1 ORDER BY category_order ASC';
      $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
      while(($row_section=mysqli_fetch_array($result_section))!=false)
      {
      		$s_id=$row_section['id'];
      		$category_name=$row_section['category_name'];
      		$category_name=stripslashes($category_name);
      		$resource_type_array[$s_id]=stripslashes($category_name);
      }
      $student_details_array=array();
      while(($rows = mysqli_fetch_array($result)) != false)
      {
      $lib_register_no= $rows['register_no'];
      $lib_book_id= $rows['book_id'];
      $lib_check_out_date= $rows['check_out_date'];
      $lib_due_date= $rows['due_date'];
      $lib_check_in_date= $rows['check_in_date'];
      $lib_course_type= $rows['course_type'];
      $lib_resource_type= $rows['resource_type'];
      $lib_resource_name= $rows['resource_name'];
      $lib_author_name= $rows['author_name'];
      $lib_is_damaged= $rows['is_damage'];

      $lib_resource_name=stripslashes($lib_resource_name);
      $lib_author_name=stripslashes($lib_author_name);
      $lib_resource_type=$resource_type_array[$lib_resource_type];
      $lib_check_out_date=date('d-m-Y h:i a',strtotime($lib_check_out_date));
      $lib_due_date=date('d-m-Y',strtotime($lib_due_date));
      if($lib_check_in_date && $lib_check_in_date!='0000-00-00 00:00:00')
      $lib_check_in_date=date('d-m-Y h:i a',strtotime($lib_check_in_date));
      else
      $lib_check_in_date='';
      $lib_register_no=trim($lib_register_no);
      if(sizeof($student_details_array[$lib_register_no])==0)
      {
      $res=array();
      $res=student_details($lib_register_no);
      $student_details_array[$lib_register_no]['name']=$res[0];
      $student_details_array[$lib_register_no]['designation']=$res[1];
      }
      $s_name=$student_details_array[$lib_register_no]['name'];
      $s_designation=$student_details_array[$lib_register_no]['designation'];



       $search_transaction_details.='
      <tr>
      	<td height="25" align="left" >'.(++$counter).'&nbsp;</td>
      	<td align="left" >'.$lib_register_no.'&nbsp;</td>
      	<td align="left"  nowrap>'.$s_name.'&nbsp;</td>
      	<td align="left" >'.$s_designation.'&nbsp;</td>
      	<td align="left" >'.$lib_resource_type.'&nbsp;</td>
      	<td align="left" >'.$lib_book_id.'&nbsp;</td>
      	<td align="left" >'.$lib_resource_name.'&nbsp;</td>
      	<td align="left" >'.$lib_author_name.'&nbsp;</td>
      	<td align="left" >'.$lib_check_out_date.'&nbsp;</td>
      	<td align="left" >'.$lib_due_date.'&nbsp;</td>
      	<td align="left" >'.$lib_check_in_date.'&nbsp;</td>
      	<td align="left" >'.($lib_is_damaged==1?'(Damaged)':'').'&nbsp;</td>
      </tr>';


      }
      $search_transaction_details.='</table>';
      }
      $search_final_label="<p class='text-danger'>$search_final_label : $counter results found... </p>";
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

function student_details($student_id)
{
$student_details=array();
$sql_student="Select A.register_no, A.student_name, A.student_initial, A.student_photo, A.academic_year, B.degree_name, B.department_name  from student_profile_tb as A inner join basic_setup_course_tb as B on A.course_id=B.id where A.register_no='$student_id' AND B.del=1 AND A.del=1";
$result_student=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_student);
if(mysqli_num_rows($result_student)==1)
{
$rows_student=mysqli_fetch_array($result_student);
$register_no=$rows_student[0];
$student_name=$rows_student[1];
$student_initial=$rows_student[2];
$student_photo=$rows_student[3];
$academic_year=$rows_student[4];
$degree_name=$rows_student[5];
$department_name=$rows_student[6];
$section_name=$rows_student[7];
if(trim($department_name))
$degree_name.=' - '.$department_name;

$student_details[0]=trim(ucwords(stripslashes($student_name)).' '.strtoupper(stripslashes($student_initial)));
$student_details[1]=stripslashes($degree_name);
}
else
{
$sql_student="Select staff_id, staff_name, staff_initial, staff_photo,  job_category  from staff_profile_tb where staff_id='$student_id'  AND del=1";
$result_student=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_student);
if(mysqli_num_rows($result_student)==1)
{
$rows_student=mysqli_fetch_array($result_student);
$staff_id=$rows_student[0];
$staff_name=$rows_student[1];
$staff_initial=$rows_student[2];
$staff_photo=$rows_student[3];
$job_category=$rows_student[4];

$student_details[0]=trim(stripslashes($staff_name).' '.stripslashes($staff_initial));
$student_details[1]=stripslashes($job_category);
}
}

return $student_details;
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker']; ?>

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
      <?
        $issue_return_ref=$_POST['issue_return'];
        $from_date_ref=$_POST['from_date'];
        $to_date_ref=$_POST['to_date'];
        $student_id_ref=$_POST['student_id'];
        $is_damaged_ref=$_POST['is_damaged'];
        if($_SERVER['REQUEST_METHOD']!="POST")
        $from_date_ref=$to_date_ref=date('d-m-Y');
$checked='';
if($is_damaged_ref==1)$checked="checked";

      ?>
      <section class="panel">
      <header class="panel-heading">
      Filter
      </header>
      <div class="col-sm-12">
      <div class="form">


      <div class="form-group ">
      <label  class="control-label col-sm-3">
      From
      </label>
      <div class="col-sm-8">
        <input name="from_date" type="text" class="form-control calendar" id="from_date"  value="<?PHP echo $from_date_ref ?>" />
      </div>
      </div>
      <div class="form-group ">
      <label  class="control-label col-sm-3">
      To
      </label>
      <div class="col-sm-8">
        <input name="to_date" type="text" class="form-control calendar" id="to_date"  value="<?PHP echo $to_date_ref ?>" />
      </div>
      </div>
      <div class="form-group ">
      <label  class="control-label col-sm-3">
      Student Reg.No.
      </label>
      <div class="col-sm-8">
        <input name="student_id" type="text" class="form-control" id="student_id"  value="<?PHP echo $student_id_ref ?>" />
      </div>
      </div>
      <div class="form-group ">
      <label for="photo_enable"  class="control-label col-sm-3"> Type </label>
      <div class="col-sm-8"><select class="form-control" name="issue_return" id="issue_return">
		  <option value="">All</option>
		  <option value="Issued" <?PHP if($issue_return_ref=='Issued') echo 'selected'; ?>>Issue</option>
		  <option value="Return" <?PHP if($issue_return_ref=='Return') echo 'selected'; ?>>Return</option>
		  <option value="Due" <?PHP if($issue_return_ref=='Due') echo 'selected'; ?>>Due</option>
		  </select>
      </div>
      </div>
    <div class="form-group ">
      <label for="damaged"  class="control-label col-sm-3"> Damaged </label>
      <div class="col-sm-8"> <input name="is_damaged" type="checkbox" class="form-control" id="is_damaged"  <?PHP echo $checked ?> value="1" />
      </div>
      </div>
      <div class="form-group ">
        <label  class="control-label col-sm-3">
        </label>
        <div class="col-sm-8"> <input type="submit" name="Submit" value="Search"   class="btn btn-danger"  />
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
             <div class="col-sm-8" id="report_panel">
             <?PHP echo  $search_final_label; ?>
             </div>
              <div class="col-sm-2">
                <?
                if($search_transaction_details){ ?>
                  <button class="btn btn-info" name="Printbtn" type="button" value="print" onclick="callPrintContent('form_details_panel','1','')"> Print</button>
                  <?PHP } ?>
              </div>
          </div>
          </div>
          </section>
          </div></div>
          <?
          if($search_transaction_details){

          $att_header=$search_final_label_ref;
          callPrintHeader($att_header,'1');

          ?>
          <div class="row"><div class="col-sm-12 student_container2">
          <section class="panel">
          <div class="row col-sm-12">
          <div class="form">
             <div class="form-group ">
            <div class="col-sm-12" id="form_details_panel">
               <?PHP echo $search_transaction_details ?>
            </div>
            </div>
                </div>
          </div>
          </section>
          </div></div>
          <?PHP } ?>
        </div>


  </form>
  </aside>
  </div>
  </section>
  </section>
  <!--main content end-->
  </section>
  <span id="update_script">  </span> <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'] ?>
      <script src="certificate_receipt.js" type="text/javascript"></script>
   <script>
   setDatepicker("#from_date","#to_date");
   $( "#a_date" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0   });
   <?
   if($print_content){ echo "$(document).ready(function() {printReceipt() });"; } ?>
   </script>

  </body>
</html>
