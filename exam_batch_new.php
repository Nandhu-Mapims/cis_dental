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

  $bt_course=$_POST['bt_course'];
  $bt_ayear=$_POST['bt_ayear'];
  $bt_cyear=$_POST['bt_cyear'];
  $bt_academic=$_POST['bt_academic'];
  $s_exam=$_POST['s_exam'];
  $rollno=$_POST['rollno'];
  $total_batch=$_POST['total_batch'];
  $bt_course=addslashes($bt_course);
  $bt_ayear=addslashes($bt_ayear);
  $bt_cyear=addslashes($bt_cyear);
  $bt_academic=addslashes($bt_academic);
  $total_batch=addslashes($total_batch);
  $s_exam=addslashes($s_exam);
  if($s_exam && $bt_course && $bt_ayear && $bt_cyear && $bt_academic && $total_batch){
    $rollno_list=array();
    for($i=0;$i<sizeof($rollno);$i++)
    {
    if($rollno[$i]){
    $batch_tmp='batch_'.$i;
    $batch_sel=$_POST[$batch_tmp];
    $rollno_list[$batch_sel].=$rollno[$i].',';
    }
    }

    mysqli_query($GLOBALS["__CIS_MYSQLI"], "UPDATE cia_batch_new SET del=0,  updated_by= '$a_username', updated_ip= '$a_user_ip', updated_dt = '$a_user_dt' WHERE del=1 AND course_id='$bt_course' AND academic_year='$bt_ayear' AND current_year='$bt_cyear' AND academic_type='$bt_academic' AND exam_name='$s_exam'");
    for($i=1;$i<=$total_batch;$i++)
    {
    $roll_list='';
    if($rollno_list[$i])
    $roll_list=substr($rollno_list[$i],0,-1);

    $sql_tsub=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM cia_batch_new WHERE del=0 AND course_id='$bt_course' AND academic_year='$bt_ayear' AND current_year='$bt_cyear' AND academic_type='$bt_academic' AND batch_no='$i' AND updated_dt='$a_user_dt' AND updated_ip='$a_user_ip' AND updated_by='$a_username'"));
    $batch_id=$sql_tsub[0];
    if($batch_id=='' && $roll_list)
    {
    $sql_query="INSERT INTO cia_batch_new( exam_name, course_id, academic_year, current_year, academic_type,	batch_no, 	roll_no, created_dt, created_ip, created_by) VALUES ('$s_exam', '$bt_course', '$bt_ayear', '$bt_cyear', '$bt_academic',  '$i', '$roll_list',  '$a_user_dt', '$a_user_ip', '$a_username') ";
    $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
    }
    else {
    $sql_query='UPDATE cia_batch_new SET
    course_id= "'.$bt_course.'",
    exam_name= "'.$s_exam.'",
    academic_year= "'.$bt_ayear.'",
    current_year= "'.$bt_cyear.'",
    academic_type= "'.$bt_academic.'",
    batch_no= "'.$i.'",
    roll_no= "'.$roll_list.'",
    del= "1",
    updated_by= "'.$a_username.'",
    updated_ip= "'.$a_user_ip.'",
    updated_dt = "'.$a_user_dt.'"
    where id ="'.$batch_id.'"';
    $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
    }
    }
  }
  if($result)
  {
  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are added...</div>';
  $log_object=array($url_ref,'Update','Successful',$subject_name,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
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
$course_name_ref=$_POST['course_name'];
///$semester_name_ref=$_POST['semester_name'];
$subject_name_ref=$_POST['subject_name'];
$total_batch_ref=$_POST['total_batch'];
$exam_name_ref=$_POST['exam_name'];

$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
$academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
$academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year'];
$academic_year_exam=$row_c_academic['exam_academic_year'];
$academic_year_array['EXAM']=explode(',',$academic_year_exam);

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic']; ?>
<style>
.marks{ width:50px; padding-left:5px; padding-right:2px;}
.ms-drop {width: 250px; }
</style>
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

        $bstr='';
        if($total_batch_ref || $ref_current_year)
        $bstr="clearBatch();  ";

			   ?>
         <div id="top_notification"><div class="top_notification_message"><?PHP echo $report; ?></div></div>


    <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" > 
       <section class="panel">
       <div class="panel-body">
       <div class="form">
         <div class="form-group ">
             <label for="course_name" class="control-label col-sm-3">Exam <span class="text-danger" >*</span></label>
             <div class="col-sm-3">
          <select name="exam_name" id="exam_name" class="form-control"  onchange="this.form.submit();">
          <option value="">--Select Exam--</option>
          <?
          $ref_academic_year='';
          $ref_course_name='';
          $ref_academic_type='';
          $ref_exam_id='';
          $ref_course_id='';
          $ref_current_year='';
          $ref_exam_option=array();

          $exam_name_array=array();
         $sql_dept="SELECT * FROM  cia_exam_name WHERE del=1  ORDER BY exam_order ASC";
         $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_dept);
         while(($row_dept=mysqli_fetch_array($result_dept))!=false)
         {
         $r_e_name=$row_dept['exam_name'];
         $r_id=$row_dept['id'];
         $r_exam_month=$row_dept['exam_month'];
         $r_e_name=stripslashes($r_e_name).($r_exam_month?" ($r_exam_month)":'');
         $exam_name_array[$r_id]=$r_e_name;
         }

           $sql_section='SELECT DISTINCT(course_name) FROM basic_setup_course_tb WHERE  del=1 ORDER BY c_order ASC';
             $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
             $atype_array=array('regular' => 'Regular', 'additional' => 'Additional');
             while(($row_section=mysqli_fetch_array($result_section))!=false)
               {
                $course_name=$row_section['course_name'];

                foreach($atype_array as $atype => $alabel)
                {
                  $sql_acyear=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT DISTINCT(academic_year) FROM  cia_setup WHERE del=1 AND course_name="'.$course_name.'" AND academic_type="'.$atype.'" AND exam_status="0" ORDER BY academic_year DESC');
                  while(($row_acyear=mysqli_fetch_array($sql_acyear))!=false)
                  {
                    $ac_year=$row_acyear[0];
                    if($academic_year_array[$course_name][$atype]==$ac_year || in_array($ac_year,$academic_year_array['EXAM'])==true)
                    {

                    $sql_exam=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, exam_name FROM  cia_setup WHERE del=1 AND course_name="'.$course_name.'" AND academic_year="'.$ac_year.'"  AND academic_type="'.$atype.'" AND exam_status="0" ORDER BY id ASC');
                    echo '<optgroup label="'.$course_name.' | '.$ac_year.' ('.$alabel.')">';
                    while(($row_exam=mysqli_fetch_array($sql_exam))!=false)
                    {
                      $exam_id=$row_exam[0];
                      $exam_name=$row_exam[1];
                 			
                              $exam_name=$exam_name_array[$exam_name];
                      if($exam_name_ref==$exam_id)
                    {
                     $ref_academic_year=$ac_year;
                     $ref_course_name=$course_name;
                     $ref_academic_type=$atype;
                     $ref_exam_id=$exam_id;
                     

                    echo '<option value="'.$exam_id.'" selected="selected">'.$exam_name.' </option>';
                    }
                    else
                   echo '<option value="'.$exam_id.'">'.$exam_name.' </option>';
                     }
                    echo '</optgroup>';
                    }
                  }
                }

               }
               ?>
           </select>
             </div>
         </div>
         <?
         if($ref_academic_year && $ref_course_name && $ref_academic_type && $ref_exam_id)
         {
         ?>
         <div class="form-group ">
               <?

             $sql_section='SELECT * FROM basic_setup_course_tb WHERE course_name="'.$ref_course_name.'"  AND del=1 ORDER BY course_name ASC';
             $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
             while(($row_section=mysqli_fetch_array($result_section))!=false)
             {
              $c_id=$row_section['id'];
              $total_semester=$row_section['total_semester'];
              $degree_name=$row_section['degree_name'];
              $degree_short_name=$row_section['degree_short_name'];
              $department_name=$row_section['department_name'];
              $department_short_name=$row_section['department_short_name'];

              $degree_name=stripslashes($degree_name);
              $department_name=stripslashes($department_name);
              echo '<label for="course_name" class="control-label col-sm-3">'.$degree_name.' | '.$department_short_name.' | '.$ref_academic_year.'</label><div class="col-sm-8">';
              for($i=1;$i<=$total_semester;$i++)
              {
              if($course_name_ref==$c_id.'___'.$i)
              {
              $ref_course_id=$c_id;
              $ref_current_year=$i;
              echo ' <label><input type="radio" name="course_name" onclick="this.form.submit();" value="'.$c_id.'___'.$i.'" checked> '.$i.' Year </label> ';
              }
              else
              echo ' <label><input type="radio" name="course_name" onclick="this.form.submit();" value="'.$c_id.'___'.$i.'"> '.$i.' Year </label> ';
              }
              echo '</div>';
             }
               ?>
         </div>


         <?
         if($ref_academic_year && $ref_course_name && $ref_academic_type  && $ref_exam_id && $ref_course_id && $ref_current_year)
         {

         $a_year_temp=$ref_academic_year;
         $course_name=$ref_course_name;
         $degree_name=$ref_course_id;
         $semester_name=$ref_current_year;
         $academic_type=$ref_academic_type;



         if($total_batch_ref==''){
         $sql_batch=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT batch_no FROM cia_batch_new WHERE course_id="'.$degree_name.'" AND academic_year="'.$a_year_temp.'" AND current_year="'.$semester_name.'" AND academic_type="'.$academic_type.'" AND del=1 ORDER BY batch_no+0 DESC LIMIT 0,1'));
         $total_batch_ref=1;
         if($sql_batch[0]>0)
         $total_batch_ref=$sql_batch[0];
         }
         ?>
           <div class="form-group ">
               <label   class="control-label col-sm-2">Batch <span class="text-danger" >*</span></label>
               <div class="col-sm-1">
                <input name="total_batch" id="total_batch" type="text" class="form-control"  value="<?PHP echo $total_batch_ref ?>"  >
               </div>
                   <div class="col-sm-2">
                    <button class="btn btn-info" type="submit" value="Go" name="Save" >Go</button>
                   </div>
                   <div class="col-sm-2"> <input type="button" name="Submit" value="Print" class="btn btn-info" onclick="callPrintContent('form_details_panel','1','')" />
                <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111); ?>" />
              </div>
       </div> 

        <?PHP 
    }
         }
          if($total_batch_ref) { ?>
       <div class="form-group ">
       <div class="col-sm-12">
         <?
         echo '
     <input type="hidden" name="bt_course" value="'.$degree_name.'" />
     <input type="hidden" name="bt_ayear" value="'.$a_year_temp.'" />
     <input type="hidden" name="bt_cyear" value="'.$semester_name.'" />
     <input type="hidden" name="bt_academic" value="'.$academic_type.'" />
     <input type="hidden" name="s_exam" value="'.$ref_exam_id.'" />
     <table cellpadding="3" cellspacing="0" id="form_details_pane" class="table-bordered">
     <tr>
     <td width="10%" valign="middle" nowrap="nowrap" bgcolor="#DDDDDD">#</td>
     <td width="10%" valign="middle" nowrap="nowrap" bgcolor="#DDDDDD">Roll.No.</td>
     <td width="30%" valign="middle" nowrap="nowrap" bgcolor="#DDDDDD">Student Name</td>';
     $batch_list_details=array();
     $batch_str='A';
     for($i=1;$i<=$total_batch_ref;$i++)
     {
       echo '<td width="60"  valign="middle" nowrap="nowrap" bgcolor="#DDDDDD" ><label><input type="checkbox" id="call_batch_'.$i.'" class="callbatch_'.$i.'" value="1" onchange="callCheckAll('.$i.')"/> Batch '.$batch_str.'</label></td>';
       $sql_batch='SELECT * FROM cia_batch_new WHERE course_id="'.$degree_name.'" AND academic_year="'.$a_year_temp.'" AND current_year="'.$semester_name.'" AND academic_type="'.$academic_type.'" AND batch_no="'.$i.'" AND del=1 AND exam_name="'.$ref_exam_id.'"';
       $result_batch=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_batch);
       $row_batch=mysqli_fetch_array($result_batch);
       $roll_no=$row_batch['roll_no'];
       $batch_list_details[$i]=explode(',',$roll_no);
       $batch_str++;
     }
     echo '</tr>';


         
$current_date=date('Y-m-d');
         $sql_sub="SELECT A.id, A.academic_year, A.register_no, A.student_name, A.student_initial, A.course_id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND B.del=1 AND A.course_id='$degree_name' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND B.course_id='$degree_name' AND B.academic_year='$a_year_temp'  AND B.current_year='$semester_name' AND B.academic_batch='$academic_type' ORDER BY FIELD(B.academic_type , '','Regular','Additional','Break'),  A.student_name ASC, A.student_initial ASC";

         $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
         $counter=0;
         while(($row_section=mysqli_fetch_array($result_sub))!=false)
           {
               $s_id=$row_section[0];
         			$academic_year=$row_section[1];
         			$register_no=$row_section[2];
         			$student_name=$row_section[3];
         			$student_initial=$row_section[4];
         			$course_id=$row_section[5];
         			$student_name=stripslashes($student_name);
         			$student_initial=stripslashes($student_initial);
              echo ' <tr>
              <td valign="top" nowrap="nowrap">'.($counter+1).'</td>
          <td valign="top" nowrap="nowrap">'.$register_no.'
          <input type="hidden" name="rollno[]" value="'.$register_no.'" /></td>
          <td valign="top" nowrap="nowrap">'.$student_name.' '.$student_initial.'</td>';
          for($i=1;$i<=$total_batch_ref;$i++)
          {
            $checked='';
            if(in_array($register_no,$batch_list_details[$i])==true)
            $checked=' checked ';
            echo '<td valign="top" >
                  <input type="checkbox" class="cbatch_'.$i.'" name="batch_'.$counter.'" value="'.$i.'" '.$checked.' onchange="callCheckbox()"/>
                  </td>';
          }
          echo '</tr>';
          $counter++;
           }

           echo '</table>';


         ?>
      </div>
    <div style="display: none;width: 100%;" id="form_details_panel">
               <div class="row">
                   <section>
               <?
               $batch_str='A';
               for($t=1;$t<=$total_batch_ref;$t++)
            {
               echo '<div style="float: left;margin: 15px;width:22%;"> <table cellpadding="3" cellspacing="0" id="form_details_pane" style="width: 100%;" class="table-bordered">
               <tr>
               <td style="text-align: center;font-size: 20px;" colspan=4>Batch '.$batch_str.'</td></tr>
     <tr>
     <td width="10%" valign="middle" nowrap="nowrap" bgcolor="#DDDDDD">#</td>
     <td width="25%" valign="middle" nowrap="nowrap" bgcolor="#DDDDDD">Reg. No.</td>
     <td width="25%" valign="middle" nowrap="nowrap" bgcolor="#DDDDDD">Roll.No.</td>
     <td width="75%" valign="middle" nowrap="nowrap" bgcolor="#DDDDDD">Student Name</td></tr>';
     $sql_batch='SELECT * FROM cia_batch_new WHERE course_id="'.$degree_name.'" AND academic_year="'.$a_year_temp.'" AND current_year="'.$semester_name.'" AND academic_type="'.$academic_type.'" AND batch_no="'.$t.'" AND del=1';
       $result_batch=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_batch);
       $row_batch=mysqli_fetch_array($result_batch);
       $roll_no=$row_batch['roll_no'];
       $batch_list_details[$i]=explode(',',$roll_no);
       $batch_str++;
       
     $sql_sub="SELECT A.id, A.academic_year, A.register_no, A.student_name, A.student_initial, A.course_id, A.uregister_no FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND B.del=1 AND A.course_id='$degree_name' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date') AND B.course_id='$degree_name' AND B.academic_year='$a_year_temp'  AND B.current_year='$semester_name' AND B.academic_batch='$academic_type' ORDER BY FIELD(B.academic_type , '','Regular','Additional','Break'),  A.student_name ASC, A.student_initial ASC";

         $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
         $count=0;
         while(($row_section=mysqli_fetch_array($result_sub))!=false)
           {
               $s_id=$row_section[0];
         			$academic_year=$row_section[1];
         			$register_no=$row_section[2];
         			$student_name=$row_section[3];
         			$student_initial=$row_section[4];
         			$course_id=$row_section[5];
         			$uregister_no=$row_section[6];
         			$student_name=stripslashes($student_name);
         			$student_initial=stripslashes($student_initial);
              
             if(in_array($register_no,$batch_list_details[$t])==true)
             {
              echo ' <tr>
              <td style="text-align: center;" valign="top" nowrap="nowrap">'.($count+1).'</td>
              <td style="text-align: center;" valign="top" nowrap="nowrap">'.$uregister_no.'</td>
          <td style="text-align: center;" valign="top" nowrap="nowrap">'.$register_no.'
          <input type="hidden" name="rollno[]" value="'.$register_no.'" /></td>
          <td valign="top" nowrap="nowrap">'.$student_name.' '.$student_initial.'</td></tr>';
          $count++;
             }
            }
            echo '</table></div>';
            
            } 
            $batch_str++;
            $total_student+=$count;
            echo '</br>
             <table cellpadding="0" cellspacing="0" border="0" width="100%"  style="font-family: bookman antique;text-align: center;padding: 20px;height: 150px;">
             <tr>
             <td nowrap="nowrap" valign="bottom" >
    	      <p style="font-family: bookman antique;font-size: 15px;text-align: left;padding-left: 150px;padding-bottom: 50px;"><strong>Total Student : '.$counter.'</strong></p></td>
    	      <td nowrap="nowrap" valign="bottom" >
    	      <p style="font-family: bookman antique;font-size: 15px;text-align: right;padding-right: 150px;padding-bottom: 50px;"><strong>Principal</strong></p></td>
    	      
    	      </tr>
    	      </table>'
               ?>
               </section></div>
              </div>
              </div>
      </div>
      <div class="form-group ">
    <div class="col-sm-offset-2 col-sm-10 padding-tb15">
<button class="btn  btn-danger" name="Submit" type="submit" value="Update">Save</button>
<input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111) ?>" />
</div>  </div>
<?PHP } ?>
<?PHP   echo $report ?>
        </div>
       </div>
       </section>







                    </form>
                    </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>
 <?PHP   echo $basic_js_details_array['basic']; ?>
 <script src="js/jquery.shiftcheckbox.js"></script>
<script>
function clearBatch()
{
 document.getElementById("total_batch").value='';
}
function callCheckAll(cval)
{
var cstatus=document.getElementById('call_batch_'+cval).checked;

var rno=document.getElementsByName('rollno[]');
for(var r=0;r<rno.length;r++)
{
var chk_list=document.getElementsByName('batch_'+r);
for(var i=0;i<chk_list.length;i++)
{
  if(cstatus==true && chk_list[i].disabled==false && chk_list[i].value==cval)
    chk_list[i].checked=true
  else if(cstatus==false && chk_list[i].value==cval)
    chk_list[i].checked=false
}
}
callCheckbox()
}
function callCheckbox()
{
  var rno=document.getElementsByName('rollno[]');
  for(var r=0;r<rno.length;r++)
  {
  var chk_list=document.getElementsByName('batch_'+r);
  var sel_val='';
  for(var i=0;i<chk_list.length;i++)
  {
    if(chk_list[i].checked==true)
    sel_val=chk_list[i].value;
    chk_list[i].disabled=false;
  }
  if(sel_val!=''){
  for(var i=0;i<chk_list.length;i++)
  {
    if(chk_list[i].value!=sel_val){
    chk_list[i].disabled=true;
    chk_list[i].checked=false;
    }
  }
  }
  }
}
<?
if($total_batch_ref>0){
  echo "$(document).ready(function() { ";
for($i=1;$i<=$total_batch_ref;$i++)
{

  echo "$('#form_details_pane :checkbox.cbatch_$i').shiftcheckbox();";


}
 echo " callCheckbox(); });";
}
?>
</script>
  </body>
</html>
