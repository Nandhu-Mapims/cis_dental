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
   $from_date=$_POST['from_date'];
   $to_date=$_POST['to_date'];

  $course_details_details='';



   if($from_date=='' && $to_date=='')
   $from_date=date('d-m-Y');

   if($from_date!='')
  {
   $search_final_label.=' From  '.$from_date.' ';
  $from_date=date('Y-m-d',strtotime($from_date));
  $from_date_details="AND date(updated_dt)>='$from_date'";

  if($to_date=='')
   $search_final_label.=' to now ';
  }

  if($to_date!='')
  {
  if($from_date=='')
  $search_final_label.=' Up';
   $search_final_label.=' to  '.$to_date.' ';
  $to_date=date('Y-m-d',strtotime($to_date));
  $to_date_details="AND date(updated_dt)<='$to_date'";
  }



  $final_report_details="<table cellpadding='3' cellspacing='0' class='table'>
  <thead>
  <tr> <th class='label' colspan='11' nowrap style='background:none; border:none;'> </th></tr>
  <tr bgcolor='#CCCCCC'>
  <th nowrap align='center' height='30'  width='10' >#</th>
  <th nowrap align='center' width='80' >Receipt</th>
  <th nowrap align='center' width='80' >Date</th>
  <th nowrap align='center' width='80' >Roll No.</th>
  <th nowrap align='center' width='150' >Name</th>
  <th nowrap align='center' width='150' >Course</th>
  <th nowrap align='center' width='80' >Fee Type</th>
  <th nowrap align='center' width='80' >Amount</th>
  <th nowrap align='center' width='150' >Reason</th>
  <th nowrap align='center' width='80' >Deleted on</th>
  </tr> </thead><tbody>";
  
  	$sql="SELECT * FROM  fee_label_master WHERE  del=1 ORDER BY fee_order ASC";
	$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
	while(($rows=mysqli_fetch_array($result))!=false)
	{
	$id=$rows['id'];
	$category_name=$rows['fee_name'];
	$final_fee_name_details[$id]=stripslashes($category_name); 
	}
	

  $s_no=1;
  $sql_fee="SELECT receipt_no, comments, updated_dt FROM fee_delete_tb  where  del=1 AND status=1   $from_date_details  $to_date_details ORDER BY id ASC" ;


  $final_total_amount=0;
  $result_fee=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_fee);
  while(( $row_fee=mysqli_fetch_array($result_fee))!=false)
  {
  $ref_receipt_no=$row_fee[0];
  $delete_reason=$row_fee[1];
  $updated_date=$row_fee[2];

  $sql_2="SELECT * FROM student_fee  WHERE del =0 AND receipt_no='$ref_receipt_no' ORDER BY id ASC";
  $result_2=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_2);
  $a_counter=0;
  $final_fee_type='';
  $final_discount_amount=0;
  $final_total_amount='';
  $final_fine_amount=0;
  $final_receipt_no='';
  $final_paid_date='';
  $final_fee_amount=0;
  $admission_no_ref='';
  while(($row_2=mysqli_fetch_array($result_2))!=false)
  {
  $f_id=$row_2['id'];
  $fee_id=$row_2['fee_id'];
  $ref_fee_type=$row_2['fee_name'];
  $admission_no=$row_2['register_no'];
  $ref_receipt_no =$row_2['receipt_no'];
  $ref_paid_date=$row_2['paid_date'];
  $ref_fee_amount=$row_2['amount'];
  $ref_fine_amount=$row_2['fine_amount'];
  $ref_discount_amount=$row_2['discount_amount'];
  $ref_total_amount=$row_2['total_amount'];

  if($a_counter==0)
  {
  $admission_no_ref=$admission_no;
  $final_discount_amount=$ref_discount_amount;
  $final_receipt_no=$ref_receipt_no;
  $final_fine_amount=$ref_fine_amount;
  $final_paid_date=date('d-m-Y', strtotime($ref_paid_date));
  }
  $final_fee_type.=$final_fee_name_details[$ref_fee_type].', ';
  //$final_fee_type.='<tr><td valign="top" height="20" class="class_name" nowrap>'.$ref_fee_type.'</td> <td valign="top" height="20" width="40" align="right" class="class_name">'.$ref_fee_amount.'</td></tr>';
  $final_fee_amount+=$ref_fee_amount;
  $a_counter++;
  }
  if($final_fine_amount>0)
  $final_fee_type.='Fine, ';

  //$final_fee_type.='<tr><td valign="top" height="20" class="class_name" nowrap>Fine</td> <td valign="top" height="20" width="40" align="right" class="class_name">'.$final_fine_amount.'</td></tr>';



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

  $student_name=ucwords($student_name).' '.strtoupper($student_initial);
  $degree_name=ucwords($degree_name).' '.strtoupper($department_name).$section_name.' '.$academic_year;



  if($s_no%2==0)
  $row_bgcolor=' bgcolor="#F4F4F4"';
  else
  $row_bgcolor=' bgcolor="#FFFFFF"';

   $final_report_details.= '
   <tr '.$row_bgcolor.'>
    <td height="30" valign="top">'.$s_no.'</td>
    <td valign="top" >'.$final_receipt_no.'</td>
    <td valign="top" >'.$final_paid_date.'</td>
    <td valign="top" >'.$admission_no_ref.'</td>
    <td valign="top" >'.$student_name.'</td>
    <td valign="top"  >'.$degree_name.' </td>
    <td valign="top">'.substr($final_fee_type,0,-2).'</td>
    <td valign="top" align="right">'.($final_fee_amount-$final_discount_amount).'</td>
    <td valign="top">'.($delete_reason).'</td>
    <td valign="top" align="right">'.date('d-m-Y',strtotime($updated_date)).'</td>
          </tr>';
  $s_no++;
  }
  $final_report_details.="
  </tbody></table>";




  if( $search_final_label)
  {
   $search_final_label=substr( $search_final_label,0,-1);

    $search_final_label1=" ".$search_final_label." ";
    }

///////////////Update Log////////////////
$log_object=array($url_ref,'Generate','Successful',$search_final_label,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);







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
        $search_type_ref=$_POST['search_type'];
        $from_date_ref=$_POST['from_date'];
        $to_date_ref=$_POST['to_date'];
        if($_SERVER['REQUEST_METHOD']!="POST")
        $from_date_ref=date('d-m-Y');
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
	    <?
          if($final_report_details){ 
		  
               $att_header=array();
               $att_header[0]='Deleted Receipt';
               $att_header[1]=$search_final_label;
               callPrintHeader($att_header);
			   
	   ?>
        <div class="student_container2">
        <section class="panel">
        <div class="panel-body">
          <div class="form">
             <div class="col-sm-8" id="report_panel">
             <?PHP echo  $final_search_result[0]; ?>
             </div>
              <div class="col-sm-2">
                <?
                if($final_report_details){ ?>
                  <button class="btn btn-info" name="Printbtn" type="button" value="print" onclick="callPrintContent('form_details_panel','1','')"> Print</button>
                  <?PHP } ?>
              </div>
          </div>
		   <div class="form-group ">
            <div class="col-sm-12" id="form_details_panel">
               <?PHP echo $final_report_details ?>
            </div>
            </div>
			
          </div>
          </section>
          </div> 
        
          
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
