<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST'){
  $search_subject=$_POST['search_subject'];
  $report_type=$_POST['report_type'];
  $from_date_ref=$_POST['from_date'];
  $to_date_ref=$_POST['to_date'];
 $postdata=addslashes(implode(',',$search_subject).' __ '.$report_type.' __ '.$from_date_ref.' __ '.$to_date_ref);
  ///////////////Update Log////////////////
  $log_object=array($url_ref,'Generate','Successful',$postdata,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
}
else {
$from_date_ref=date('d-m-Y', strtotime('-1 month +1 day'));
$to_date_ref=date('d-m-Y');
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']=$row_c_academic['ug_academic_year'];
$academic_year_array['P.G']=$row_c_academic['pg_academic_year'];
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'].$basic_style_details_array['drop_down']; ?>
  <style>
  .att_vtext{
    -webkit-transform-origin: 100% 100%;
    -webkit-transform: rotate(270deg);
    -moz-transform: rotate(270deg);
    -o-transform: rotate(270deg);
    width: 5px;
    height: 7px;
    font-size:10px;
  }
  .att_report_span table { background: #FFF;  }
  .progress-striped{ height:25px; margin-bottom: 3px;}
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
	   ?>
     <div id="top_notification"><div class="top_notification_message"><?PHP echo $report; ?></div></div>
    <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >
    <div class="col-sm-12 student_container2">
      <?
        $search_by_ref=$_POST['search_by'];
        $c1=$c2='';
        if($search_by_ref=='year')
        $c2='checked';
        else
        $c1='checked';
      ?>
      <section class="panel">
      <header class="panel-heading">
      Filter
      </header>
      <div class="panel-body">
<div class="form">
        <div class="form-group ">
        <label  class="control-label col-sm-2">
        Category
        </label>
        <div class="col-sm-2">
          <select name="course_name" id="course_name" class="form-control"  onchange="this.form.submit()" >
     <option value="">--Select Course--</option>
     <?
     $ref_course_id='';
     $ref_academic_year='';
     $ref_current_year='';
     $ref_course_name='';
     $ref_academic_type='';
     $course_list_string='';
     $course_name_ref=$_POST['course_name'];
     $search_subject_ref=$_POST['search_subject'];

      $sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1 ORDER BY c_order ASC';
        $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);

        while(($row_section=mysqli_fetch_array($result_section))!=false)
         {
          $c_id=$row_section['id'];
          $course_name=$row_section['course_name'];
          $full_part_time=$row_section['full_part_time'];
          $degree_name=$row_section['degree_name'];
          $degree_short_name=$row_section['degree_short_name'];
          $department_name=$row_section['department_name'];
          $department_short_name=$row_section['department_short_name'];
          $year_of_start=$row_section['year_of_start'];
          $course_duration=$row_section['course_duration'];

          $degree_name=stripslashes($degree_name);
          $course_duration=stripslashes($course_duration);
          $department_name=stripslashes($department_name);
          $full_part_time=stripslashes($full_part_time);
          if($course_name=='U.G')
          $course_duration--;

          if(trim($department_name)!='' && trim($department_name)!='-')
          $department_name=' - '.$department_name;
          else
          $department_name='';
          $a_year_temp1=explode('-',$academic_year_array[$course_name]);
          $a_year_1=$a_year_temp1[0];
           if($full_part_time=='Full Time')
          $full_part_time='FT';
          else
          $full_part_time='PT';


      $ac_year=$academic_year_array[$course_name];//$i.'-'.($i+1);
      echo '<optgroup label="'.$degree_name.$department_name.' | '.$ac_year.'" />';
      for($i=1;$i<=$course_duration;$i++)
     	{
      $cyear=$i;
      $cyear_label=convertNYear($cyear, $course_name);

      if($course_name_ref==$c_id.'___'.$ac_year.'___'.$cyear)
      {
      $ref_course_id=$c_id;
      $ref_academic_year=$ac_year;
      $ref_course_name=$course_name;
      $ref_current_year=$cyear;
      $ref_academic_type='Regular';

      $course_list_string=$ref_course_id.'___'.$ref_academic_year.'___'.$ref_current_year.'___'.$ref_academic_type.'___'.$ref_course_name;
        echo '<option value="'.$c_id.'___'.$ac_year.'___'.$cyear.'" selected="selected">'.$cyear_label.' Year </option>';
      }
      else
      echo '<option value="'.$c_id.'___'.$ac_year.'___'.$cyear.'">'.$cyear_label.' Year </option>';




     	}
      echo '</optgroup>';


         }

         $c1=$c2='';
         if($report_type=='Overall')
         $c2='checked';
         else
         $c1='checked';
         ?>
       </select>



        </div>
      </div>

      <div class="form-group ">
      <label  class="control-label col-sm-2">
      Subject
      </label>
      <div class="col-sm-4">
        <select name="search_subject[]" id="search_subject" class="form-control" multiple>
      <?
      $subject_subcat_array=array();
      $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM  subject_master WHERE del=1 AND category='Timetable' ORDER BY category_order ASC");
      while(($row_dept=mysqli_fetch_array($result_dept))!=false)
      {
      $r_department_name=$row_dept['category_name'];
      $r_id=$row_dept['id'];
      $r_department_name=stripslashes($r_department_name);
      $subject_subcat_array[$r_id]=$r_department_name;
      }

      $subject_list_array=array();
      $subject_list_string='';
      $subject_list_string1='';
      $subject_list_string2='';
      $subject_batch_flag=0;
      $sql_sub="SELECT A.subject_id, A.subject_name, B.id, B.subject_id, B.subject_name, B.subject_category, B.s_batch, B.department FROM basic_setup_subject_tb AS A INNER JOIN basic_subject_tt_tb AS B ON A.id=B.rid WHERE A.del=1 AND A.academic_year='$ref_academic_year' AND A.course_id='$ref_course_id' AND A.semester_no='$ref_current_year' AND B.del=1 ORDER BY A.subject_order ASC";
      $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
      while(($row_tsection=mysqli_fetch_array($result_sub))!=false)
      {
          $subject_id=$row_tsection[0];
          $subject_name=$row_tsection[1];
          $t_sid=$row_tsection[2];
          $t_subject_id=$row_tsection[3];
          $t_subject_name=$row_tsection[4];
          $t_subject_cat=$row_tsection[5];
          $t_batch=$row_tsection[6];
          $t_dept=$row_tsection[7];

          $subject_id=stripslashes($subject_id);
          $subject_name=stripslashes($subject_name);
          $t_subject_id=stripslashes($t_subject_id);
          $t_subject_name=stripslashes($t_subject_name);
          $t_subject_cat=$subject_subcat_array[$t_subject_cat];


            $subject_id_tmp=$t_sid;
            $fname=$t_subject_id.' | '.$t_subject_name.' | '.$t_subject_cat;
            $sname=$t_subject_id.$batch_str.' ('.substr($t_subject_cat,0,2).')';

            if(in_array($subject_id_tmp,$search_subject_ref)==true)
            {
              echo '<option value="'.$subject_id_tmp.'" selected>'.$fname.'</option>';
              $subject_list_array[$subject_id_tmp]['name']=$fname;
              $subject_list_array[$subject_id_tmp]['sname']=$sname;
              $subject_list_array[$subject_id_tmp]['dept']=$t_dept;
              $subject_list_array[$subject_id_tmp]['batch']=$t_batch;
              if($t_batch==0)
              $subject_batch_flag=1;
              else
              $subject_list_string.=' subject_id="'.$subject_id_tmp.'" OR';
              $subject_list_string1.=$subject_id_tmp.',';
              $subject_list_string2.=' subject_id="'.$subject_id_tmp.'" OR';
            }
            else
              echo '<option value="'.$subject_id_tmp.'">'.$fname.'</option>';


      }
      if($subject_list_string)
      $subject_list_string=" AND (".substr($subject_list_string,0,-2).")";
      if($subject_list_string1)
      {
        $subject_list_string1=substr($subject_list_string1,0,-1);
        $subject_list_string2=" AND (".substr($subject_list_string2,0,-2).")";
      }
      ?>
    </select>
    </div>
  </div>

      <div class="form-group ">
        <label  class="control-label col-sm-2"> Show </label>
        <div class="col-sm-8">
          <label ><input name="report_type" type="radio" id="report_type" value="Monthly" <?PHP echo $c1 ?> /> Monthly &nbsp; </label>
          <label ><input name="report_type" type="radio" id="report_type" value="Overall" <?PHP echo $c2 ?> /> Over All &nbsp; </label> </div>
      </div>

      <div class="form-group ">
        <label  class="control-label col-sm-2"> Date </label>
        <div class="col-sm-2">
          <input name="from_date" type="text" class="form-control calendar" id="from_date"  value="<?PHP echo $from_date_ref ?>" /></div>
        <div class="col-sm-2">
          <input name="to_date" type="text" class="form-control calendar" id="to_date"  value="<?PHP echo $to_date_ref ?>" />  </div>
      </div>

      <?
        if($_POST['Submit']=='Generate' && $course_name_ref && $report_type && $from_date_ref && $to_date_ref && $course_list_string && $subject_list_string1)
        {
          $a_year_temp=$ref_academic_year;
          $course_name=$ref_course_name;
          $degree_name=$ref_course_id;
          $current_year=$ref_current_year;



          $from_date_ref=date('Y-m-d',strtotime($from_date_ref));
          $to_date_ref=date('Y-m-d',strtotime($to_date_ref));
          $from_date_str=strtotime($from_date_ref);
          $to_date_str=strtotime($to_date_ref);


          $batch_string='';
          if($subject_batch_flag==0)
          {
            $sql_tsub=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(batch_no) FROM timetable_tb WHERE del=1 AND course_id='$degree_name' AND academic_year='$a_year_temp' AND current_year='$current_year' AND academic_type='$ref_academic_type' AND
            (
            (from_date>='$from_date_ref' AND (to_date<='$to_date_ref' OR to_date='0000-00-00')) OR
            (from_date<='$from_date_ref' AND (to_date>='$to_date_ref' OR to_date='0000-00-00')) OR (from_date<='$from_date_ref' AND to_date>='$from_date_ref' AND (to_date<='$to_date_ref' OR to_date='0000-00-00') ) OR
            (from_date>='$from_date_ref' AND from_date<='$to_date_ref' AND  to_date>='$to_date_ref' ))

            $subject_list_string   ORDER BY id ASC");
            while(($row_section=mysqli_fetch_array($sql_tsub))!=false)
            {
              $bno=$row_section[0];
              $batch_string.=' batch_no="'.$bno.'" OR';
            }
            if($batch_string)
            $batch_string=" AND (".substr($batch_string,0,-2).")";
          }
          $sql_sub='SELECT GROUP_CONCAT( roll_no SEPARATOR ",") FROM basic_subject_batch_tb WHERE del=1 AND course_id="'.$degree_name.'" AND academic_year="'.$a_year_temp.'" AND academic_type="'.$ref_academic_type.'" AND current_year="'.$current_year.'" '.$batch_string.' ';
          $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
          $row_section=mysqli_fetch_array($result_sub);
          $s_id_tmp=$row_section[0];

          if($s_id_tmp){
            $s_id_list=explode(',',$s_id_tmp);

            $search_details_input_list='
            <input type="hidden" id="fmonth" name="fmonth" value="'.strtotime($from_date_ref).'"/>
            <input type="hidden" id="tmonth" name="tmonth" value="'.strtotime($to_date_ref).'"/>
            <input type="hidden" id="rtype" name="rtype" value="'.($report_type).'"/>
            <input type="hidden" id="rcourse" name="rcourse" value="'.($course_list_string).'"/>
            <input type="hidden" id="rsubject" name="rsubject" value="'.($subject_list_string1).'"/>
            ';
          $attendance_header='
          <table border="0" cellpadding="0" cellspacing="0" class="table table-bordered"  id="payroll">
          <thead>
          <tr>
          <th height="100" width="30">S.No</th>
          <th width="100" nowrap>Roll No</th>
          <th width="200">Student Name</th>';

          if($report_type=='Overall')
          {
            $att_from_date=strtotime(date('Y-m',$from_date_str).'-01');
            $att_to_date=strtotime(date('Y-m',$to_date_str).'-01');
            $att_current_date=date('Y-m-d',$att_from_date);
            for($m=$att_from_date;$m<=$att_to_date;$m=strtotime(date('Y-m-d',strtotime($att_current_date.' +1 month'))))
            {
              $att_current_date=date('Y-m-d',$m);
              $attendance_header.='
              <th width="20" nowrap><div class="att_vtext">'.date('M Y',$m).'</div></th>';
            }

          }
          else {
            $att_from_date=$from_date_str;
            $att_to_date=$to_date_str;
            $att_current_date=date('Y-m-d',$att_from_date);
            for($m=$att_from_date;$m<=$att_to_date;$m=strtotime(date('Y-m-d',strtotime($att_current_date.' +1 day'))))
            {
              $att_current_date=date('Y-m-d',$m);
              $att_current_day=strtolower(date('l',$m));

              $sql_tsub=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT GROUP_CONCAT( DISTINCT(period) ORDER BY period ASC SEPARATOR ',')  FROM timetable_tb WHERE del=1 AND course_id='$degree_name' AND academic_year='$a_year_temp' AND current_year='$current_year' AND academic_type='$ref_academic_type' AND from_date<='$att_current_date' AND to_date>='$att_current_date' AND t_day='$att_current_day' AND subject_id!='' AND period!='' $subject_list_string2 ORDER BY period+0 ASC"));






              $attendance_header.='
              <th width="20" nowrap><div class="att_vtext">'.substr(date('d-m-y | D',$m),0,-1).($sql_tsub[0]?' ('.$sql_tsub[0].')':'').'</div></th>';
            }
          }

          $attendance_header.='
          <th width="40">T.D</th>
          <th width="40">T.P</th>
          <th width="40">Pr</th>
          <th width="40">Ab</th>
          <th width="40">%</th>
          <th width="40"> </th>
          </tr>
          </thead>
          <tbody>
          </tbody></table>';


          $counter=0;
          $sid_fill=array();
          foreach($s_id_list as $sid)
          {
              $sid=trim($sid);
              if(in_array($sid,$sid_fill)==false)
              {
                $sid_fill[]=$sid;
                $search_details_input_list.='
                <input type="hidden" name="s_student[]" value="'.$sid.'" />';
                $counter++;
              }
          }

        }
      }
      ?>

      <div class="form-group " id="generate_btn"
      <?PHP  if($search_details_input_list) echo "style='display:none;'"; ?>>
        <label  class="control-label col-sm-2"> </label>
        <div class="col-sm-3">
        <button type="submit" name="Submit" value="Generate" class="btn btn-lg btn-danger">Go</button> </div>

        <?
        if($search_details_input_list)
        { ?>
        <div class="col-sm-3">
      <input type="button" name="Submit" value="Print" class="btn btn-info" onclick="callPrintContent('att_report_span','1','')" /></div>
          <?



          $att_header=array();
          $att_header[0]=$report_type.' Attendance Report';
          $att_header[1]=$from_date_ref.' to '.$to_date_ref;
          callPrintHeader($att_header);

        }
        ?>

      </div>
      <?PHP if($search_details_input_list){ ?>
      <div class="form-group ">
      <div class="col-sm-12 att_report_span" id="att_report_span" style="display:none;">
      <?PHP echo $attendance_header ?>
          </div>
          <?PHP echo $search_details_input_list; ?>
            <label  class="control-label col-sm-2"> </label>
            <div class="col-sm-6" id="gen-container">
               <div class="progress progress-striped active progress-sm">
                 <div id="progress_counter" class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style=" width: 1%" > </div>
                 </div>
                 <p  id="gen-text">0/0 Generated...</p>
            </div>

              </div>

              <?PHP } ?>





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
   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['drop_down'].$basic_js_details_array['date_picker']; ?>
   <script>

   $(function(){
     $('#search_subject').change(function(){}).multipleSelect({ });
     setDatepicker("#from_date","#to_date");
   });

      <?PHP if($search_details_input_list) echo "$(document).ready(function() { generateAttendance(0); $('#gen-container').css('display','block'); });"; ?>

      function generateAttendance(i)
      {
        var s_student=document.getElementsByName('s_student[]');
        var fmonth=document.getElementById('fmonth').value;
        var tmonth=document.getElementById('tmonth').value;
        var rtype=document.getElementById('rtype').value;
        var rcourse=document.getElementById('rcourse').value;
        var rsubject=document.getElementById('rsubject').value;
        var slength=s_student.length;
        var precentage=0;
        $('#gen-text').html(i+' of '+slength+' Generated...');
        if(slength>0)
        {
          var sid=i;
          if(sid==0)
          sid=0.5;
        $('#progress_counter').css('width',parseInt((sid/slength)*100)+'%');
        }
        if(i<slength && s_student[i].value){
        $.ajax({
        type:"GET",
        url:"attendance_report_more.php?fmonth="+fmonth+"&tmonth="+tmonth+"&rtype="+rtype+"&id="+i+"&s_student="+s_student[i].value+"&rcourse="+encodeURIComponent(rcourse)+"&rsubject="+encodeURIComponent(rsubject)+"&flag=1",
        cache:false,
        success:function(responseText)
          {
          var obj = JSON.parse(responseText);
          precentage=parseInt(i/slength);
          $(obj[0]).appendTo("table#payroll");
          generateAttendance(i+1);
          }
        });
      } else if (i<slength && s_student[i].value=='') {
        generateAttendance(i+1);
      }
      else {
               $('#att_report_span').css('display','block');
               $('#generate_btn').css('display','block');
               $('#gen-container').css('display','none');
      }
      }

function setDatepicker(frange,trange)
{

$( frange ).datepicker( "remove" );
$( trange ).datepicker( "remove" );

var frval=$(frange).val();
var trval=$(trange).val();
if(trval)
{
$(frange).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, startView: 0,
endDate: "'"+trval+"'" });
}
else{
  $(frange ).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0  });
}
if(frval)
{
$(trange).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, startView: 0,
startDate: "'"+frval+"'"  , endDate: "<?PHP echo date('d-m-Y') ?>" });
}
else {
  $( trange ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0 , endDate: "<?PHP echo date('d-m-Y') ?>"   });
}


$(frange+", "+trange).change(function(){
var frval=$(frange).val();
var trval=$(trange).val();
if(trval)
{
$( frange ).datepicker( "remove" );
$(frange).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, startView: 0,
endDate: "'"+trval+"'" });
}
if(frval)
{
$( trange ).datepicker( "remove" );
$(trange).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, startView: 0,
startDate: "'"+frval+"'" , endDate: "<?PHP echo date('d-m-Y') ?>"  });
}
});

}

   </script>
  </body>
</html>
