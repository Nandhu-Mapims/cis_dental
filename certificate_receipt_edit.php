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

  if($_POST['Submit']=='Update' || $_POST['Submit']=='Update_Print')
  {
    $count_id=$_POST['app_no'];
    $a_date=$_POST['a_date'];
    $register_no=$_POST['register_no'];
    $application_fee=$_POST['application_fee'];
    $a_id=$_POST['a_id'];


    $apply_for=$_POST['certificate_name'];
    $other_apply_name='';
    if($apply_for=='Bonafide')
    {
    $apply_reason=$_POST['apply_for'];
    $apply_others=$_POST['apply_others'];
    $apply_for_name=$_POST['apply_for_name'];
    }
    else if($apply_for=='Fee')
    {
    $apply_reason=$_POST['fee_apply'];
    }
    else if($apply_for=='Others')
    {
    $apply_reason=$_POST['other_apply'];
    if($apply_reason[0]=='Others')
    $other_apply_name=$_POST['other_apply_name'];
    }
    $reason='';
    $reason_string='';
    foreach($apply_reason as $val)
    {
    $reason.=$val.', ';
    $reason_string.=$val.'^^^';
    }
    if($reason_string)
    $reason_string=substr($reason_string,0,-3);
    if($apply_others)
    {
    if($apply_for_name)
    $reason.=$apply_for_name.', ';
    $reason_string.='^^^^^'.$apply_for_name;
    }

    if($reason)
    $reason=substr($reason,0,-2);
    if($other_apply_name)
    {
    $reason_string.='^^^^^'.$other_apply_name;
    }

    $student_result=call_student_details($register_no);
    if($student_result==0 && $apply_for=='Others')
    $student_result=array('','');
    if(sizeof($student_result)>1 && trim($register_no))
    {

    $application_fee=addslashes($application_fee);
    $apply_for=addslashes($apply_for);
    $register_no=addslashes($register_no);
    $reason=addslashes($reason);
    if($a_date!='')
    $a_date=date('Y-m-d',strtotime($a_date));



    $insert_query="Update certificate_receipt_tb
    SET
    application_date='$a_date',
    register_no='$register_no',
    apply_for='$apply_for',
    application_fee='$application_fee',
    apply_reason='$reason_string',
    updated_dt='$a_user_dt',
    updated_ip='$a_user_ip',
    updated_by='$a_username'
    WHERE id='$a_id'";

    $results=mysqli_query($GLOBALS["__CIS_MYSQLI"], $insert_query);

    if($results)
    {
    	if($_POST['Submit']=='Update_Print')
    	{
      include_once("files/certificate/barcode.inc.php");
    $student_result=call_student_details($register_no);
    if(trim($reason))
    $reason='for '.$reason;
    $bar= new BARCODE();
    	if($bar==false)
    	{
    		die($bar->error());
    	}
    	$barnumber=$count_id;  // Data
    	$encode='CODE128';
    	$bar->setSymblogy($encode);
    	$bar->setHeight(30);  // Height
    	$bar->setScale(1);    // Scale
    	$bar->setHexColor('#000000','#FFFFFF');  // Font Color && Bg Color
    	$return = $bar->genBarCode($barnumber,'png',$barnumber); //file_type, File Name

    		$barcode_image="<img src='files/certificate/images/$barnumber.png' />";

    		$receipt_title=strtolower($apply_for);
    		if($receipt_title!='others')
    		{
    		$apply_for='Apply '.$apply_for;
    		}
    		if($receipt_title!='bonafide' && $receipt_title!='others')
    		{
    		$receipt_title="Fee";
    		$apply_for=$apply_for.' certificate';
    		}
    		if($receipt_title=='others')
    		{
    		$receipt_title="Fee";
    		if($other_apply_name)
    		{
    		$apply_for=$other_apply_name;
    		$reason='';
    		}
    		else
    		$apply_for=$apply_for.' fee';
    		}

    if($student_result[0])
    $student_result[0]='<strong>'.($student_result[0]).'</strong><br> ';
    if($student_result[1])
    $student_result[1]=$student_result[1].'<br>';

    $sql_c_academic='SELECT * FROM basic_banner_tb WHERE del=1 AND id=1';
    $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
    $row_c_academic=mysqli_fetch_array($result_c_academic);
    $banner_image=$row_c_academic['banner_image'];
    if($banner_image)
    {
    $i_logo_link="<img src='img/global_images/$banner_image'  width='350'   />";
    }

    	$print_content='

    	<div id="container" style="height:auto;">
      <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%">

    	<tbody><tr>
    	  <td colspan="2" valign="top"><div id="top">
    	  <table border="0" cellpadding="0" cellspacing="0" width="100%">
      <tbody><tr>
    	  <td height="92" valign="middle" width="552">'.$i_logo_link.'</td>
    	  </tr>
    </tbody></table>
    	  </div></td>
    	</tr>
    	<tr>
    	  <td height="81" colspan="2"><table border="0" cellpadding="0" cellspacing="0" width="95%">
    		<tbody>
    		  <tr>
    			<td valign="top">
    			<table align="right" border="0" cellpadding="0" cellspacing="0" width="100%">
    			  <tbody>
    				<tr>
    				  <td rowspan="2" style="border-right:solid 1px #999999;" align="left" valign="middle" width="45%"><p class="receipt">Miscellaneous Receipt</p></td>
    				  <td align="center" valign="middle" width="55%" colspan="2" ><p class="receipt"  ><strong>'.str_replace($rfee_id,$rfee_id.' ',$barnumber).'</strong></p></td>
    				</tr>
    				<tr>
    				  <td align="center" valign="middle"  colspan="2"><p class="content3"  ><strong>Date :</strong> '.date('d-m-Y', strtotime($a_date)).'</p></td>
    				</tr>
    				<tr>
    				  <td colspan="3" height="10" align="left" valign="bottom"> </td>
    				  </tr>
    			  </tbody>
    			</table>
    			</td>
    		  </tr>
    	  </tbody></table> </td>
    	</tr>
    	<tr>
    	  <td colspan="2"><table width="98%" border="0" align="right" cellpadding="0" cellspacing="0" class="fees_table">
    		<tbody>
    		  <tr>
    			<td class="fees_table_td" align="left" bgcolor="#FFFFFF" valign="middle" width="37%" style="padding: 15px 0px;"><p class="name">'.$student_result[0].$register_no.'<br>'.$student_result[1].'
    			    '.strtoupper($apply_for).' '.$reason.'<br>( Rupees '.convertNumberToWords(preg_replace('/[^0-9]/', '', $application_fee)).' )
    			</p></td>
    			<td class="fees_table_td" align="center" bgcolor="#F0F0F0" width="21%" valign="middle"><p class="amount"><img src="img/indian_rupees.png" alt="Rs." class="rs2">'.$application_fee.'</p>
    			  </td>

    		  </tr>
    		</tbody>
    	  </table></td>
    	</tr>
    	<tr>
    	  <td colspan="2" height="65"><table border="0" cellpadding="0" cellspacing="0" width="95%">
    		<tbody><tr>
    		  <td height="17" align="center">&nbsp; '.$barcode_image.' </td>
    		  <td align="center" width="37%"><img src="img/seal.png" alt="Seal" class="seal"  ></td>
    		  </tr>

    		<tr>
    		  <td> </td>
    		  <td height="23" align="center"><p class="content">Clerk</p></td>
    		</tr>
    	  </tbody></table></td>
    	</tr>
      </tbody></table>
    </div>';
    $print_content='<div id="receipt_container">'.$print_content.$print_content.'</div>';
    }
    $log_object=array($url_ref,'Update','Successful',$a_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
    insert_log($log_object);

      $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
    }
    }
    else
    {
     ////////////Update Log///////////////
    $log_object=array($url_ref,'Update','Unsuccessful',$a_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
    insert_log($log_object);
    $report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong> Invalid Roll Number..</div>';
    }

  }
  else if($_POST['Submit']=='Delete')
  {
  $a_id=$_POST['a_id'];
  $insert_query="Update certificate_receipt_tb
  SET
  del=0,
  updated_dt='$a_user_dt',
  updated_ip='$a_user_ip',
  updated_by='$a_username'
  WHERE id='$a_id'";
  $results=mysqli_query($GLOBALS["__CIS_MYSQLI"], $insert_query);

  if($results)
  {
  $log_object=array($url_ref,'Delete','Successful',$a_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are deleted...</div>';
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

function call_student_details($reg_no)
{

$sql_sub="SELECT A.student_name, A.student_initial, A.register_no, A.course_id, A.academic_year, B.degree_name, B.department_name, B.course_duration, B.course_name, A.id   FROM student_profile_tb AS A INNER JOIN basic_setup_course_tb AS B ON A.course_id=B.id WHERE A.del=1 AND B.del=1    AND  A.register_no='$reg_no' ";
$result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
if(mysqli_num_rows($result_sub)>0)
{
$row_section=mysqli_fetch_array($result_sub);
$student_name=$row_section[0];
$student_initial=$row_section[1];
$register_no=$row_section[2];
$course_id=$row_section[3];
$academic_year =$row_section[4];
$degree_name=$row_section[5];
$department_name=$row_section[6];
$course_duration=$row_section[7];
$ref_course_name=$row_section[8];
$ref_sid=$row_section[9];

$student_name=trim(stripslashes($student_name).' '.stripslashes($student_initial));

$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND id=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']=$row_c_academic['ug_academic_year'];
$academic_year_array['P.G']=$row_c_academic['pg_academic_year'];
$academic_year_ref=$academic_year_array[$ref_course_name];
$sql_ac=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM student_academic_tb WHERE del=1 AND  s_id='$ref_sid' AND academic_year='$academic_year_ref' AND course_id='$course_id'");
$row_ac=mysqli_fetch_array($sql_ac);
$ua_current_year=$row_ac['current_year'];
$s_year='';
if($ua_current_year)
$s_year=convertNYear($ua_current_year,$ref_course_name).' Year, ';


$degree_name=stripslashes($degree_name);
if(trim($department_name)!='' && trim($department_name)!='-')
$department_name=' - '.$department_name;
else
$department_name='';


$results[0]=$student_name;
$results[1]=$s_year.$degree_name.$department_name.$section_name;
return $results;
}
else
{
return 0;
}
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker']; ?>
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
      <div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                         <div class="modal-dialog">
                             <div class="modal-content">
                                 <div class="modal-header">
                                     <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                     <h4 class="modal-title">Confirm</h4>
                                 </div>
                                 <div class="modal-body">

                                     Are you sure to delete...

                                 </div>
                                 <div class="modal-footer">
                                     <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
               <input type="hidden" id="confirm" name="confirm" value=""/>
                                     <button class="btn btn-warning" type="submit" value="Delete" name="Submit" >Confirm</button>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                                    <h4 class="modal-title">Print</h4>
                                                </div>
                                                <div class="modal-body" style="height:200px; overflow-y:auto;">
                                                  <div  id="final_print_content" >
                                                   <?PHP echo $print_content ?>
                                                 </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                              <input type="hidden" id="confirm" name="confirm" value=""/>
                                                    <button class="btn btn-warning" type="button" value="Confirm" name="delete" onclick="printReceipt()" >Print</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

    <div class="col-sm-3">
      <?
        $search_str_ref=$_POST['search_str'];
        $search_by_ref=$_POST['search_by'];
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
        Find
        </label>
        <div class="col-sm-8">
        <input name="search_str" type="text" class="form-control" id="search_str" size="8" value="<?PHP echo $search_str_ref?>" />
        </div>
        </div>

      <div class="form-group ">
      <label  class="control-label col-sm-3">
      Search By
      </label>
      <div class="col-sm-8">
        <select name="search_by" class="form-control" id="search_by">
        <option value="">--All--</option>
        <option value="id" <?PHP if($search_by_ref=='application_no') echo "selected" ?>>Appication No.</option>
        <option value="register_no" <?PHP if($search_by_ref=='register_no') echo "selected" ?>>Roll No.</option>
        <option value="apply_for" <?PHP if($search_by_ref=='apply_for') echo "selected" ?>>Apply For</option>
        <option value="application_fee" <?PHP if($search_by_ref=='application_fee') echo "selected" ?>>Fee</option>
        <option value="apply_reason" <?PHP if($search_by_ref=='apply_reason') echo "selected" ?>>Reason</option>
        </select>
      </div>
      </div>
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
        <div class="col-sm-8"> <input type="button" name="Submit" value="Search" onclick="call_application_report()" class="btn btn-info"  />
        </div>
      </div>
      <div class="form-group" id="sResult_pane">
        <?
        $final_search_result=array();
          if($_SERVER['REQUEST_METHOD']=='POST')
          {
            $a_id_ref=$_POST['a_id'];
            if($from_date_ref || $to_date_ref ||  $search_str_ref)
            {
            include_once("certificate_receipt_more.php");
            $search_opt=getstudentList($from_date_ref,$to_date_ref,$search_str_ref,$search_by_ref,$a_id_ref);
            $final_search_result=explode('^^^^^',$search_opt);
            }

            echo $final_search_result[1];
          }
        ?>
      </div>

      </div>
      </div>
      </section>
    </div>
      <div class="col-sm-9" >
        <div class="row"><div class="col-sm-12  padding-tb15">
        <section class="panel">
          <div class="row col-sm-12  padding-tb15">
          <div class="form">
             <div class="col-sm-8" id="report_panel">
             <?PHP echo  $final_search_result[0]; ?>
             </div>
              <div class="col-sm-2">
                <?
                if($print_content){ ?>
                  <button class="btn btn-info" name="Printbtn" type="button" value="print" onclick="printReceipt()"> Print</button>
                  <?PHP } ?>
              </div>


          </div>
          </div>
          </section>
          </div></div>


  <div id="form_details_pane"><?PHP echo  $final_search_result[2]; ?>
  </div>


  </div>
  </form>
  </aside>
  </div>
  </section>
  </section>
  <!--main content end-->
  </section>
  <span id="update_script">  </span> <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'].$basic_js_details_array['printelement']; ?>
      <script src="certificate_receipt.js" type="text/javascript"></script>
   <script>
   setDatepicker("#from_date","#to_date");
   $( "#a_date" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0   });
   <?
   if($print_content){ echo "$(document).ready(function() {printReceipt() });"; } ?>
   </script>

  </body>
</html>
