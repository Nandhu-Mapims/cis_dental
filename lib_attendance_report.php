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
  $show_empty_ref=$_POST['show_empty']+0;
 $postdata=addslashes(implode(',',$search_subject).' __ '.$report_type.' __ '.$from_date_ref.' __ '.$to_date_ref.' __ '.$show_empty_ref);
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

function getLibAtt($s_id, $register_no, $current_date)
{

     $sql_att=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM library_attendance WHERE  date(p_date)='$current_date' AND tktno='$register_no' ORDER BY p_date ASC");
     $counter=0;
     $total_time=0;
     $previous_time='';
     $from_time='';
     $to_time='';
     $ctime=array();
     $latt_time='';
     while(($row_att=mysqli_fetch_array($sql_att))!=false)
     {
          $p_date=$row_att['p_date'];
          
          if($latt_time=='' || strtotime($p_date)-$latt_time>600){ 
              $latt_time=strtotime($p_date);
              if($counter%2==0)
              {
                   $previous_time=$p_date;
              }
              else
              {
                   if($previous_time){
                        $total_time+=(strtotime($p_date)-strtotime($previous_time));
                        $from_time.=(date("h:i a",strtotime($previous_time))).' to '.(date("h:i a",strtotime($p_date))).',';
                        
                   }
                   $from_time=substr($from_time,0,-1);
                   $previous_time='';
              }
              $counter++;
          }
     }
     if($counter>1)$ctime=converttime($total_time);
     $fresult=array($total_time, $ctime, $counter, $from_time);
     return $fresult;
}

function converttime($diff)
{
  $hours=0;
  $mins=0;
  $seconds=0;
  if($diff>0)
  {
  $hours   = floor($diff/ (60*60));
  $mins  = floor(($diff - $hours*60*60)/ 60);
  $seconds = floor(($diff - $hours*60*60 - $mins*60));
  }
  $hours=str_pad($hours,2,'0',STR_PAD_LEFT);
  $mins=str_pad($mins,2,'0',STR_PAD_LEFT);
  $seconds=str_pad($seconds,2,'0',STR_PAD_LEFT);
  $combine=$hours.":".$mins.":".$seconds;
  return array($combine,$hours, $mins, $seconds);
}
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
        <div class="col-sm-3">
          <select name="course_name[]" id="course_name" class="form-control"  multiple> 
     <?PHP 
     $course_name_ref=$_POST['course_name'];
     $search_subject_ref=$_POST['search_subject']; 
    $sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1  ORDER BY c_order ASC';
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
         

          if(trim($department_name)!='' && trim($department_name)!='-')
          $department_name=' - '.$department_name;
          else
          $department_name='';
          
            
           if($full_part_time=='Full Time')
          $full_part_time='FT';
          else
          $full_part_time='PT';


          $ac_year=$academic_year_array[$course_name];//$i.'-'.($i+1);
          echo '<optgroup label="'.$degree_name.$department_name.' | '.$ac_year.($course_name=='U.G'?' | Regular':'').'" />';
          for($i=1;$i<=$course_duration;$i++)
          {
                $cyear=$i;
                $cyear_label=convertNYear($cyear, $course_name);
                $cstr=$c_id.'___'.$ac_year.'___'.$cyear.'___regular';
                if(in_array($cstr,$course_name_ref)==true)
                {
                $final_course_name_ref[$cstr]['id']=$cstr.'___'.$course_name;
                $final_course_name_ref[$cstr]['name']=$cyear_label.' Year '.$degree_name.$department_name;
                $final_course_name_ref[$cstr]['sname']=$cyear_label.' - '.$degree_name.$department_name;
                $final_course_name_ref[$cstr]['year']=$ac_year;   
                echo '<option value="'.$cstr.'" selected="selected">'.$cyear_label.' Year </option>';
                }
                else
                echo '<option value="'.$cstr.'">'.$cyear_label.' Year </option>';

          }
          echo '</optgroup>';
            
          if($course_name=='U.G'){
            echo '<optgroup label="'.$degree_name.$department_name.' | '.$ac_year.' | Additional " />';
            for($i=1;$i<=$course_duration;$i++)
            {
                $cyear=$i;
                $cyear_label=convertNYear($cyear, $course_name);
                $cstr=$c_id.'___'.$ac_year.'___'.$cyear.'___additional';
                if(in_array($cstr,$course_name_ref)==true)
                {
                $final_course_name_ref[$cstr]['id']=$cstr.'___'.$course_name;
                $final_course_name_ref[$cstr]['name']=$cyear_label.' Year '.$degree_name.$department_name;
                $final_course_name_ref[$cstr]['sname']=$cyear_label.' - '.$degree_name.$department_name;
                $final_course_name_ref[$cstr]['year']=$ac_year;  
                echo '<option value="'.$cstr.'" selected="selected">'.$cyear_label.' Year </option>';
                }
                else
                echo '<option value="'.$cstr.'">'.$cyear_label.' Year </option>'; 
            }
            echo '</optgroup>';
          } 

         }
         
 


         ?>
       </select>
        </div>
      </div>



      <div class="form-group ">
        <label  class="control-label col-sm-2"> Date </label>
        <div class="col-sm-2">
          <input name="from_date" type="text" class="form-control calendar" id="from_date"  value="<?PHP echo $from_date_ref ?>" /></div>
        <div class="col-sm-2">
          <input name="to_date" type="text" class="form-control calendar" id="to_date"  value="<?PHP echo $to_date_ref ?>" />  </div>
      </div>
      
      
      <div class="form-group ">
        <label  class="control-label col-sm-2"> Show Empty </label>
        <div class="col-sm-2">
            <label><input type="checkbox" name="show_empty" value="1" <?PHP echo ($show_empty_ref==1?'checked':'') ?> /> Yes</label>
            
        </div>
      </div>
      
            

      <?
        if($_POST['Submit']=='Generate' &&  $from_date_ref && $to_date_ref && sizeof($final_course_name_ref)>0)
        {

          $from_date_ref=date('Y-m-d',strtotime($from_date_ref));
          $to_date_ref=date('Y-m-d',strtotime($to_date_ref));
          $from_date_str=strtotime($from_date_ref);
          $to_date_str=strtotime($to_date_ref);
          
          
          $lib_attendance_report='
          <style>
          .att_vtext{
	-webkit-transform: rotate(-90deg);
	-webkit-transform-origin: left top;
	-moz-transform: rotate(-90deg);
	-moz-transform-origin:  right bottom;
	-o-transform: rotate(-90deg);
	-o-transform-origin:  left top;
	transform: rotate(-90deg);
	transform-origin:  right bottom;
            white-space: nowrap;
            font-size:10px;
			 height:30px;
			 width:30px
          }
          .att_report_span table { background: #FFF;  }
          .progress-striped{ height:25px; margin-bottom: 3px;}
          </style>';
          $attendance_header='<table border="0" cellpadding="8" cellspacing="0" class="table table-bordered"  id="payroll">
          <thead> <tr bgcolor="#f4F4F4">
          <th height="100" width="30">S.No</th>
          <th width="100" nowrap>Roll No</th>
          <th width="200">Student Name</th>';


            $att_from_date=$from_date_str;
            $att_to_date=$to_date_str;
            $att_current_date=date('Y-m-d',$att_from_date);
            $final_attendance_list=array();
            $tdays=0;
            for($m=$att_from_date;$m<=$att_to_date;$m=strtotime(date('Y-m-d',strtotime($att_current_date.' +1 day'))))
            {
              $att_current_date=date('Y-m-d',$m);
              $att_current_day=strtolower(date('l',$m));


                   $attendance_header.='
                   <th width="20" nowrap><div class="att_vtext">'.substr(date('d-m-y | D',$m),0,-1).'</div></th>';
                   $final_attendance_list[]=$m;
                   $tdays++;

            }


          $attendance_header.='
          <th width="40"><div class="att_vtext">Total Days</div></th>
          <th width="40"><div class="att_vtext">Punched Days</div></th>
          <th width="40">Time</th>
          <th width="40">Avg.</th>
          </tr>
          </thead>
          <tbody> ';
          
         
         
		$table_flag=0;
        $t_course_count=sizeof($final_course_name_ref);
         
         foreach($final_course_name_ref as $crs_id => $course_array)
		{
			
		$course_id=$course_array['id'];
		$course_name_str=$course_array['name'];
		$course_sname_str=$course_array['sname'];
		$course_year=$course_array['year'];
		$course_array_tmp=explode('___',$course_id);
		$degree_name=$course_array_tmp[0];
		$a_year_temp=$course_array_tmp[1];
		$current_year=$course_array_tmp[2];
		$ref_academic_type=$course_array_tmp[3];
		$course_name=$course_array_tmp[4];
	 
      

          $from_date_ref=date('Y-m-d',strtotime($from_date_ref));
          $to_date_ref=date('Y-m-d',strtotime($to_date_ref));
          $from_date_str=strtotime($from_date_ref);
          $to_date_str=strtotime($to_date_ref);

          $sql_sub='SELECT GROUP_CONCAT( register_no SEPARATOR ",") FROM student_academic_tb WHERE del=1 AND course_id="'.$degree_name.'" AND academic_year="'.$a_year_temp.'" AND academic_batch="'.$ref_academic_type.'" AND current_year="'.$current_year.'" '; 
          $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
          $row_section=mysqli_fetch_array($result_sub);
          $s_id_tmp=$row_section[0];
           

 
          if($s_id_tmp){
            $s_id_list=explode(',',$s_id_tmp); 
           
           
            if($t_course_count==1)
            {
                $single_course_header= $course_sname_str.' | '.substr($subject_list_string_report[$crs_id],0,-1).$fBatchList.' | ';
			} 
            else
            {
                $lib_attendance_report.='
        		  <p style="margin: 5px 0px;"><strong>Course:</strong> '.$course_sname_str.'</p>';
			}
           
           $lib_attendance_report.=$attendance_header;
          
	 

 
          $sid_fill=array();
          $lib_attendance_array=array();
          foreach($s_id_list as $sid)
          {
              $sid=trim($sid);
              if(in_array($sid,$sid_fill)==false)
              {
                $sid_fill[]=$sid;

                $sql_sub="SELECT * FROM student_profile_tb WHERE del=1 AND register_no='$sid' ";
                $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
                $row_section=mysqli_fetch_array($result_sub);
                $s_id=$row_section['id'];
                $s_student=$row_section['register_no'];
                $name_title=$row_section['student_title'];
                $staff_name=$row_section['student_name'];
                $staff_initial=$row_section['student_initial'];
                if(trim($name_title))
                $name_title.='. ';
                $staff_name=$name_title.trim($staff_name.' '.$staff_initial);
                $lib_attendance_tmp='';
                $pcount=0;
                $ptotal=0;
                foreach($final_attendance_list as $m)
                {
                  $att_current_date=date('Y-m-d',$m);
                  $att_current_day=strtolower(date('l',$m));
                  $get_att=getLibAtt($s_id, $s_student, $att_current_date);

                  $att_flag='-';
                  if($get_att[2]>1)
                  {
                    // $att_flag=$get_att[1][0];
                    $att_flag=$get_att[3];
                     $pcount++;
                     $ptotal+=$get_att[0];
                  }
                  

                  $lib_attendance_tmp.='
                  <td width="20" nowrap class="text-right"><small>'.$att_flag.'</small></td>';
                }
                $tot_duration='';
                $avg_duration='';
                if($ptotal>0)
                {
                    $avg_duration= floor($ptotal/$pcount);

                    $ptotal_tmp=converttime($ptotal);
                    $tot_duration=$ptotal_tmp[0];
                    $ptotal_tmp=converttime($avg_duration);
                    $avg_duration=$ptotal_tmp[0];
                }
                if(($show_empty_ref==0 && $tot_duration!="") || $show_empty_ref==1){
                $lib_attendance_tmp='
                <td>'.$s_student.'</td>
                <td nowrap>'.$staff_name.'</td>
                '.$lib_attendance_tmp.'
                <td width="40">'.$tdays.'</td>
                <td width="40">'.$pcount.'</td>
                <td width="40">'.$tot_duration.'</td>
                <td width="40">'.$avg_duration.'</td>
                </tr>';
                $lib_attendance_array[$ptotal][]=$lib_attendance_tmp;
                }



              }
          }
          $counter=0;
          if(sizeof($lib_attendance_array)>0){
              krsort($lib_attendance_array);
              foreach($lib_attendance_array as $att_rows){
                  foreach($att_rows as $att_row){
                      $lib_attendance_report.='<tr> <td>'.(++$counter).'</td>'.$att_row;
                  } 
              }
          }
                
                 
                
           
           $lib_attendance_report.='</table>';
		  
		$table_flag++;
		
		if($table_flag%3==0)
                $lib_attendance_report.='<div style="width:100%;height:10px; clear:both; page-break-after:always;"> </div>';

        }
		 }
		
         
          
          
          
      }
      ?>

      <div class="form-group " id="generate_btn" >
        <label  class="control-label col-sm-2"> </label>
        <div class="col-sm-3">
        <button type="submit" name="Submit" value="Generate" class="btn btn-lg btn-danger">Go</button> </div>

        <?
        if($lib_attendance_report)
        { ?>
        <div class="col-sm-3">
      <input type="button" name="Submit" value="Print" class="btn btn-info" onclick="callPrintContent('att_report_span','1','')" /></div>
          <?



          $att_header=array();
          $att_header[0]=$report_type.' Attendance Report';
          if($single_course_header)
          $att_header[1]=$single_course_header.$course_year; 
          else
          $att_header[1]='Academic Year: '.$course_year;  
         
          $att_header[2]=$from_date_ref.' to '.$to_date_ref; 
          $print_setup=callPrintSetup(16);    
          callPrintHeader($att_header,$print_setup); 

        }
        ?>

      </div>
      <?PHP if($lib_attendance_report){ ?>
      <div class="form-group ">
      <div class="col-sm-12 att_report_span" id="att_report_span"  >
      <?PHP echo $lib_attendance_report ?>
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
     $('#course_name').change(function(){}).multipleSelect({ });
     setDatepicker("#from_date","#to_date");
   });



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
