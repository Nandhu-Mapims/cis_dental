<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
 $from_date_ref=$_POST['from_date'];
 $to_date_ref=$_POST['to_date'];
$postdata=addslashes($from_date_ref.' __ '.$to_date_ref);
 ///////////////Update Log////////////////
 $log_object=array($url_ref,'Generate','Successful',$postdata,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
 insert_log($log_object);
}
else
{

$from_date_ref=date('d-m-Y', strtotime('-1 month +1 day'));
$to_date_ref=date('d-m-Y');
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

function studentLibraryAttendance($current_date,$course_name)
{

 $sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
 $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
 $row_c_academic=mysqli_fetch_array($result_c_academic);
 $academic_year_ref['U.G']=$row_c_academic['ug_academic_year'];
 $academic_year_ref['P.G']=$row_c_academic['pg_academic_year'];
 $ac_year=$academic_year_ref[$course_name];
 $course_id_str='';
 $sql_section="SELECT * FROM basic_setup_course_tb WHERE  del=1 AND course_name='$course_name' ORDER BY c_order ASC";
 $tyear=0;
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
while(($row_section=mysqli_fetch_array($result_section))!=false)
{
$c_id=$row_section['id'];
$course_duration=$row_section['course_duration'];
if($course_duration>$tyear)
$tyear=$course_duration;
$course_id_str.=' A.course_id="'.$c_id.'" OR';
}

  $total_staff_count=0;
  $total_in_count=0;
  $total_out_count=0;
    $total_att_array=array();
    if($course_id_str){
    $course_id_str=' AND ('.substr($course_id_str,0,-2).') ';
    for($i=1;$i<=$tyear;$i++)
    {
        if($course_name=='U.G' && $i==$tyear)
        {
              $c_year=convertNYear($i,$course_name);
              $f_course_id_str=$course_id_str;
        }
       else
       {
               $c_year=convertNYear($i,$course_name).' Year ';
               $f_course_id_str=$course_id_str." AND A.academic_year='$ac_year' ";
       }
      $sql_in=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(A.id), B.id FROM student_academic_tb AS A INNER JOIN library_attendance AS B ON A.register_no=B.tktno WHERE A.del=1 $f_course_id_str AND A.current_year='$i' AND date(B.p_date)='$current_date'    GROUP BY B.tktno "))+0;

      $sql_out=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(A.id), B.id FROM student_academic_tb AS A INNER JOIN library_attendance AS B ON A.register_no=B.tktno WHERE A.del=1 $f_course_id_str AND A.current_year='$i' AND date(B.p_date)='$current_date'   GROUP BY B.tktno having count(A.id)>1 "))+0;

      $total_att_array['in']+=$sql_in;
      $total_att_array['out']+=$sql_out;
    }
   }

$fresult=array(($total_att_array['in']+0),($total_att_array['out']+0));
return $fresult;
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

      <section class="panel">
      <header class="panel-heading">
      Filter
      </header>
      <div class="panel-body">
<div class="form">
      <div class="form-group ">
        <label  class="control-label col-sm-1"> Date </label>
        <div class="col-sm-2">
          <input name="from_date" type="text" class="form-control calendar" id="from_date"  value="<?PHP echo $from_date_ref ?>" /></div>
        <div class="col-sm-2">
          <input name="to_date" type="text" class="form-control calendar" id="to_date"  value="<?PHP echo $to_date_ref ?>" />  </div>


      <?
        if($_POST['Submit']=='Generate' && $from_date_ref && $to_date_ref)
        {

          $from_date_ref=date('Y-m-d',strtotime($from_date_ref));
          $to_date_ref=date('Y-m-d',strtotime($to_date_ref));
          $from_date_str=strtotime($from_date_ref);
          $to_date_str=strtotime($to_date_ref);



          $attendance_header='

          <table border="0" cellpadding="8" cellspacing="0" class="table table-bordered"  id="payroll">
          <thead> <tr bgcolor="#f4F4F4">
          <th height="30" width="30" rowspan="2" >S.No</th>
          <th width="100" rowspan="2" >Date</th>
          <th width="50" rowspan="2" >Issued</th>
          <th width="50" rowspan="2" >Return</th>
          <th width="50" rowspan="2" >Due</th>
          <th width="100" colspan="2" >U.G</th>
          <th width="100" colspan="2" >P.G</th>
          <th width="100" colspan="2" >Staff</th>
          </tr>
          <tr bgcolor="#f4F4F4">
          <th width="50" >In</th>
          <th width="50" >Out</th>
          <th width="50" >In</th>
          <th width="50" >Out</th>
          <th width="50" >In</th>
          <th width="50" >Out</th>
          </tr>
          </thead>
          <tbody>';


            $att_from_date=$from_date_str;
            $att_to_date=$to_date_str;
            $att_current_date=date('Y-m-d',$att_from_date);
            $final_attendance_list=array();
            $counter=0;
            for($m=$att_from_date;$m<=$att_to_date;$m=strtotime(date('Y-m-d',strtotime($att_current_date.' +1 day'))))
            {
              $att_current_date=date('Y-m-d',$m);
              $att_current_day=strtolower(date('l',$m));


              $query2=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id FROM library_transaction_tb AS A INNER JOIN book_tb AS B ON A.book_id=B.accession_no  where  A.del =1 AND A.check_out_date = '$att_current_date' AND B.del=1  ") ;
              $total_check_out=mysqli_num_rows($query2)+0;
              $query2=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id FROM library_transaction_tb AS A INNER JOIN book_tb AS B ON A.book_id=B.accession_no  where  A.del =1 AND A.check_in_date = '$att_current_date' AND B.del=1  ") ;
              $total_check_in=mysqli_num_rows($query2)+0;
              $query2=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id FROM library_transaction_tb AS A INNER JOIN book_tb AS B ON A.book_id=B.accession_no  where  A.del =1 AND A.check_in_date='0000-00-00' AND A.due_date = '$att_current_date' AND B.del=1  ") ;
              $total_due_date=mysqli_num_rows($query2)+0;
              $query2=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id FROM library_transaction_tb AS A INNER JOIN book_tb AS B ON A.book_id=B.accession_no  where  A.del =1  AND A.due_date = '$att_current_date' AND B.del=1  ") ;
              $total_due_date_of=mysqli_num_rows($query2)+0;


              $staff_in=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(A.id), B.id FROM staff_profile_tb AS A INNER JOIN library_attendance AS B ON (A.staff_id=B.tktno OR CONCAT('0',A.staff_id)=B.tktno) WHERE A.del=1 AND date(B.p_date)='$att_current_date' AND mod(B.sno,2)=1"))+0;
              $staff_out=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(A.id), B.id FROM staff_profile_tb AS A INNER JOIN library_attendance AS B ON (A.staff_id=B.tktno OR CONCAT('0',A.staff_id)=B.tktno) WHERE A.del=1 AND date(B.p_date)='$att_current_date' AND mod(B.sno,2)=0"))+0;

              $ugs=studentLibraryAttendance($att_current_date,'U.G');
              $pgs=studentLibraryAttendance($att_current_date,'U.G');



                   $attendance_header.='
                  <tr>
                  <td>'.($counter+1).'</td>
                  <td nowrap>'.date('d-m-y | l',$m).'</td>
                  <td class="text-right">'.$total_check_out.'</td>
                  <td class="text-right">'.$total_check_in.'</td>
                  <td class="text-right">'.$total_due_date.'<small style="color:#CCC;">of '.$total_due_date_of.'</small></td>


                  <td class="text-right">'.$ugs[0].'</td>
                  <td class="text-right">'.$ugs[1].'</td>

                  <td class="text-right">'.$pgs[0].'</td>
                  <td class="text-right">'.$pgs[1].'</td>

                  <td class="text-right">'.$staff_in.'</td>
                  <td class="text-right">'.$staff_out.'</td>';


                   $counter++;

            }



          $attendance_header.='
          </tbody></table>';


      }
      ?>


        <div class="col-sm-3">
        <button type="submit" name="Submit" value="Generate" class="btn btn-danger">Go</button> </div>

        <?
        if($attendance_header)
        { ?>
        <div class="col-sm-3">
      <input type="button" name="Submit" value="Print" class="btn btn-info" onclick="callPrintContent('att_report_span','1','')" /></div>
          <?



          $att_header=array();
          $att_header[0]='Daily Summary';
          $att_header[1]=$from_date_ref.' to '.$to_date_ref;
          callPrintHeader($att_header,'1');

        }
        ?>

      </div>
      <?PHP if($attendance_header){ ?>
      <div class="form-group ">
      <div class="col-sm-12 att_report_span" id="att_report_span"  >
      <?PHP echo $attendance_header ?>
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
