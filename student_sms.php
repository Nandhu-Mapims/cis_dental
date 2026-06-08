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
  $template_id=$_POST['template_id'];
  $mobile_number=$_POST['mobile_number'];  
  $group_id=$_POST['search_course']; 
  //$message_text_type=$_POST['message_text_type'];
  $group_id_list=implode(', ',$group_id);
  $mobile_number_list=explode(',',$mobile_number);
  array_unique($mobile_number_list);
  $message_counter=0;
  $mobile_no_list=array();
  if(trim($sms_message)){

  $url_added_string='';
 /* if($message_text_type=='tamil')
  {
  $url_added_string='&msgtype=4&dcs=8&ishex=1';
  $sms_message1=utftotsciihex($sms_message);
  }
  else*/
  $sms_message1=$sms_message;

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
  $sms_report=sendSMS($mobile_no_string,$sms_message1,$template_id);
  }
  $sent_number_list=implode(', ',$mobile_no_list);
   $template_id=addslashes($template_id);
  $sms_message=addslashes($sms_message);
  $sql="INSERT INTO sms_message_tb (register_no, mobile_no, message_type, sample_message,sms_report,template_id,  created_dt,created_ip, created_by) VALUES ('$group_id_list', '$sent_number_list', 'Student Announcement', '$sms_message','$sms_report','$template_id', '$a_user_dt', '$a_user_ip', '$a_username')";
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


$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
$academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
$academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year'];

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down']; ?>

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
          <label for="group_title" class="control-label col-sm-2">Class <span class="text-danger" >*</span></label>
          <div class="col-sm-3">
            <?
       
            $group_mobile_list=$group_mobile_list_2='';
            $group_total_mobile_no=0;

            $final_result_details.=' 
            <select name="search_course[]" id="search_course" class="form-control multiple_select"  multiple="multiple">'; 
            $sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1  ORDER BY c_order ASC';
            $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
            while(($row_section=mysqli_fetch_array($result_section))!=false)
            {
            $c_id=$row_section['id'];
            $ref_course_name=$row_section['course_name'];
            $full_part_time=$row_section['full_part_time'];
            $degree_name=$row_section['degree_name'];
            $degree_short_name=$row_section['degree_short_name'];
            $department_name=$row_section['department_name'];
            $department_short_name=$row_section['department_short_name'];
            $year_of_start=$row_section['year_of_start'];
            $course_duration=$row_section['course_duration'];
            if($full_part_time=='Full Time')
            $full_part_time='FT';
            else
            $full_part_time='PT';
            $degree_name=stripslashes($degree_name);
            $course_duration=stripslashes($course_duration);
            $department_name=stripslashes($department_name);
            $full_part_time=stripslashes($full_part_time);
            if(trim($department_name)!='' && trim($department_name)!='-')
            $department_name=' - '.$department_name;
            else
            $department_name='';
            $acd_year=$academic_year_array[$ref_course_name]['regular'];
            $final_result_details.='<optgroup label="'.$ref_course_name.' | '.$degree_name.$r_section_name.$department_name.' | '.$full_part_time.' | Regular">';
            for($i=1;$i<=$course_duration;$i++)
            {
            $ac_year=convertNYear($i,$ref_course_name);
                
            $sql_mob=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id), GROUP_CONCAT(A.mobile_no SEPARATOR ',') FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND B.del=1 AND A.course_id='$c_id' AND A.mobile_no!='' AND (A.releaving_date > DATE(NOW()) OR A.releaving_date='0000-00-00') AND B.course_id='$c_id' AND B.academic_year='$acd_year'  AND B.current_year='$i' AND B.academic_type='regular'"));
            $group_count=$sql_mob[0];
            $group_mobile=$sql_mob[1];
            
              $sql_mob_2=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id),  GROUP_CONCAT(A.mobile_no, '(', A.student_name, ')' SEPARATOR ',\n') FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND B.del=1 AND A.course_id='$c_id' AND A.mobile_no!='' AND (A.releaving_date > DATE(NOW()) OR A.releaving_date='0000-00-00') AND B.course_id='$c_id' AND B.academic_year='$acd_year'  AND B.current_year='$i' AND B.academic_type='regular'"));
            $group_count_2=$sql_mob_2[0];
            $group_mobile_2=$sql_mob_2[1];
                
            if(in_array($c_id.'___'.$acd_year.'___'.$i.'___regular',$_POST['search_course'])==true){
            $final_result_details.='<option value="'.$c_id.'___'.$acd_year.'___'.$i.'___regular" selected> '.$ac_year.' - '.$degree_name.$department_name.' ('.$group_count.')</option>';
            $group_mobile_list.=$group_mobile.',';
            $group_mobile_list_2.=$group_mobile_2.', <br/>';
            $group_total_mobile_no+=$group_count;
            }
            else
            $final_result_details.='<option value="'.$c_id.'___'.$acd_year.'___'.$i.'___regular"> '.$ac_year.' - '.$degree_name.$department_name.' ('.$group_count.')</option>';
            }
            $final_result_details.='</optgroup>';


            if($ref_course_name=='U.G'){
              $acd_year=$academic_year_array[$ref_course_name]['additional'];
              $final_result_details.='<optgroup label="'.$ref_course_name.' | '.$degree_name.$r_section_name.$department_name.' | '.$full_part_time.' | Additional">';
              for($i=1;$i<=$course_duration;$i++)
              {
              $ac_year=convertNYear($i,$ref_course_name);
                
              $sql_mob=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id), GROUP_CONCAT(A.mobile_no SEPARATOR ',') FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND B.del=1 AND A.course_id='$c_id' AND A.mobile_no!='' AND (A.releaving_date > DATE(NOW()) OR A.releaving_date='0000-00-00') AND B.course_id='$c_id' AND B.academic_year='$acd_year'  AND B.current_year='$i' AND B.academic_type='additional'"));
              $group_count=$sql_mob[0];
              $group_mobile=$sql_mob[1];
                  
               $sql_mob_2=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(A.id), GROUP_CONCAT(A.mobile_no, '(', A.student_name, ')' SEPARATOR ',\n') FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND B.del=1 AND A.course_id='$c_id' AND A.mobile_no!='' AND (A.releaving_date > DATE(NOW()) OR A.releaving_date='0000-00-00') AND B.course_id='$c_id' AND B.academic_year='$acd_year'  AND B.current_year='$i' AND B.academic_type='additional'"));
              $group_count_2=$sql_mob_2[0];
              $group_mobile_2=$sql_mob_2[1];    
                  
              if(in_array($c_id.'___'.$acd_year.'___'.$i.'___additional',$_POST['search_course'])==true){
              $final_result_details.='<option value="'.$c_id.'___'.$acd_year.'___'.$i.'___additional" selected> '.$ac_year.' - '.$degree_name.$department_name.' ('.$group_count.')</option>';
                $group_mobile_list.=$group_mobile.',';
                 $group_mobile_list_2.=$group_mobile_2.', <br/>';
                $group_total_mobile_no+=$group_count;
              }
              else
              $final_result_details.='<option value="'.$c_id.'___'.$acd_year.'___'.$i.'___additional"> '.$ac_year.' - '.$degree_name.$department_name.' ('.$group_count.')</option>';
              }
              $final_result_details.='</optgroup>';  
            }
            }
              
               
            $final_result_details.='</select> ';
 
            echo $final_result_details;
            ?>
          </div>
          <div class="col-sm-5">
            <input name="Go" id="Go" type="submit" class="btn btn-info" value="Go" />
          </div>
          </div>

<?PHP if($group_mobile_list) { ?>
          <div class="form-group ">
              <label for="group_title" class="control-label col-sm-2">Mobile Number <span class="text-danger" >*</span></label>
              <div class="col-sm-5">
                <textarea name="mobile_number"  id="mobile_number" class="form-control"   rows="3"  onkeyup="validatemnumber(this)" placeholder="9999999999,9999999999" required><?PHP echo $group_mobile_list ?></textarea>
                <br><strong>Note:</strong> <br />
            Mobile number Seperated by &quot; , &quot; <br />
            Maximum mobile number 100.
              </div>
              <div class="col-sm-4" style="width:250px;height:150px;overflow-y:scroll;">
             <?PHP echo nl2br($group_mobile_list_2); ?>
            </div>
          </div>
 <h3>Total Mobile No.:  <?PHP echo $group_total_mobile_no ?></h3>
			   <div class="form-group "> <label for="group_mobile" class="control-label col-sm-2">Insert Message  <span class="text-danger">*</span> </label> <div class="col-sm-6">

        <a class="badge bg-info" data-toggle="modal" href="#myModal3" >[Insert Message]</a>

        </div> </div>
 <div class="form-group ">
        <label for="template_id" class="control-label col-sm-2">Template Id <span class="text-danger" >*</span></label>
            <div class="col-sm-5">
            <input name="template_id" class="form-control" id="template_id" required disabled="disabled">
                 </div>
                                      </div>
			   <div class="form-group "> <label for="group_mobile" class="control-label col-sm-2">Message <span id="remain"> </span> <span class="text-danger">*</span> </label> <div class="col-sm-5">
           <textarea name="sms_message"  id="sms_message" class="form-control" disabled="disabled" rows="6" onkeyup="get_count(this.value);" onmouseup="get_count(this.value);" onblur="get_count(this.value);" onmousedown="get_count(this.value);" ></textarea></div> </div>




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
 <?PHP } ?>

                                  </form>
      <?PHP if($group_mobile_list) { ?>
<div class="modal fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
     <div class="modal-dialog">
         <div class="modal-content">
             <div class="modal-header">
                 <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                 <h4 class="modal-title">Template</h4>
             </div>
             <div class="modal-body" id="template_body">

               <?PHP include_once("sms_template.php") ?>

             </div>
             <div class="modal-footer">
                 <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
             </div>
         </div>
     </div>
 </div>
 <?PHP } ?>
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



   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['drop_down']; ?>
<script>
$(document).ready(function() {$('.multiple_select').change(function(){}).multipleSelect({filter: true}); callSearchOption()});

 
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

function call_add_message(counter)
{
var id='template_content'+counter;
var tid='template_id'+counter;
document.getElementById("sms_message").value=document.getElementById(id).value;
document.getElementById("sms_message").disabled=false;
document.getElementById("sms_message").readOnly=true;
document.getElementById("template_id").value=document.getElementById(tid).value;
document.getElementById("template_id").disabled=false;
document.getElementById("template_id").readOnly=true;
}
</script>
  </body>
</html>
