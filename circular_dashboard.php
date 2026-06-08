<?PHP  
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE);
$a_username=$_SESSION['empusername_login'];
require('widget.php');

$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);

$academic_date=$_POST['attendance_date'];
if($academic_date=='')
$academic_date=date('d-m-Y');
else
$academic_date=date('d-m-Y',strtotime($academic_date));
$current_date=date('Y-m-d',strtotime($academic_date));


?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP    echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker']; ?>
     <style>

     .table td, .table th{ padding:3px 10px 0px 5px !important; border-color:rgba(120, 47, 47, 0.1) !important;height: 30px!important;}
    .table td p{ margin: 1px 0px  !important; }
   .att_in_header{ background: #DA0000; color:#FFF; text-align:center;}
   .att_in_body{ background: #F80000; color:#FFF; text-align:right; }
   .att_out_header{ background: #FCB322; color:#000; text-align:center;}
   .att_out_body{ background: #F8D347; color:#000; text-align:right; }
   .att_work_header{ text-align:right; }/* background: #EF410A;*/
   .att_work_body{  text-align:right; }/*background: #EF5829;*/
   .att_in_header.ar, .att_out_header.ar{ text-align:right;}
   .att_in_body.trans{background:rgba(255, 24, 24, 0.9);}
   .att_out_body.trans{background: rgba(248,211,71,0.7); }
   .pie-foot.lib{width:100%; white-space:nowrap; overflow:hidden; text-overflow: ellipsis; }
    .cinfo{cursor:pointer;}
    .dashboard-panel { height:316px; }
    
    
     </style>
  </head>

  <body>

  <section id="container" class="">
      <!--header start-->
      <?PHP    require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP    require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
      <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >
		   <?PHP     echo $breadcrumb_details ?>
		   <div class="col-sm-12 student_container ">
           <div class="row ">
          <div class="col-sm-12">
       <div class="form">       
       <?PHP 
$last_sreport='';
$url_1=explode('?',$url_ref);
$url_2=explode('/',$url_1[0]);
$url_3=$url_2[sizeof($url_2)-1];
$sql_last_search="SELECT log_timestamp, log_username FROM log_tb WHERE del=1 AND log_page='".$url_3."' AND log_operation='View'  ORDER BY log_timestamp DESC LIMIT 1,1";

$result_last_search=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_last_search);
if(mysqli_num_rows($result_last_search)>0)
{
 $row_last_search=mysqli_fetch_array($result_last_search);
 $last_search_date=date("d-m-Y H:i",strtotime($row_last_search[0]));
 $last_search_by=$row_last_search[1];
 $last_sreport.= ' Last View by <span style="color:#e44">'.ucfirst(strtolower($last_search_by)).'</span> on <span style="color:#e44">'.$last_search_date.'</span>';
} 
?>
 <div class="form-group " style=" text-align:right;padding-right:20px;">
    <?PHP  echo $last_sreport ?>
     </div> 
       </div></div>
       </div></div>
</form>
		      <div class="row">
<?PHP   echo   $pageloader ?>
	 <aside class="profile-info container col-lg-12 page_container">

 
<div class="col-sm-12">


       
     
       
       
     </div>
 </aside></div>
 
 <?php
 //for payroll year
    $payroll_year_res=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT academic_start FROM `basic_setup_payroll_tb` WHERE payroll_type='Professor' AND del=1"));
    $payroll_year_date=date("Y")."-".$payroll_year_res[0];
    // echo $payroll_year;
    
    $this_week_from=$this_week_to='';
    $last_week_from=$last_week_to='';
    $this_month_from=$this_month_to='';
    $last_month_from=$last_month_to='';
    $yesterday=date('Y-m-d',strtotime($current_date." -1 day "));
    
    $last_7days=date('Y-m-d',strtotime('-7 days'));
    $last_15days=date('Y-m-d',strtotime('-15 days'));
    $last_1month=date('Y-m-d',strtotime('-1 month'));
    // echo $last_7days."-".$last_15days."-".$last_1month;
    
    $yesterday=$payroll_year_date<=$yesterday?$yesterday:"0000-00-00";
    
    $this_month_from=date('Y-m',strtotime($current_date)).'-01';
    $this_month_to=$current_date;
    
    $last_month_from=date('Y-m',strtotime($this_month_from.' -1 month')).'-01';
    $last_month_to=date('Y-m-t',strtotime($last_month_from));
    
    $last_3month_from=date('Y-m-d', strtotime('-3 months'));
    $last_6month_from=date('Y-m-d', strtotime('-6 months'));
    
    $last_15days=$payroll_year_date<=$last_15days?$last_15days:$payroll_year_date;
    $last_7days=$payroll_year_date<=$last_7days?$last_7days:$payroll_year_date;
    $last_1month=$payroll_year_date<=$last_1month?$last_1month:$payroll_year_date;
    $last_3month_from=$payroll_year_date<=$last_3month_from?$last_3month_from:$payroll_year_date;
    
     $last_6month_from=$payroll_year_date<=$last_6month_from?$last_6month_from:$payroll_year_date;
   
    
    if(date('w',strtotime($current_date))=='1')
    {
        $this_week_from=$this_week_to=$current_date;
    }
    else
    {
        $this_week_from=date('Y-m-d',strtotime($current_date." Last Monday "));
        $this_week_to=$current_date;
    }
    
    $this_week_from=$payroll_year_date<=$this_week_from?$this_week_from:$payroll_year_date;
    
    
    $last_week_from=date('Y-m-d',strtotime($this_week_from." -7 day "));
    $last_week_to=date('Y-m-d',strtotime($this_week_from." -1 day "));
    
    $last_week_from=$payroll_year_date<=$last_week_from?$last_week_from:$payroll_year_date;
    
    
        // "This Payroll Year" => array( "M" => " AND c_date >= '".$payroll_year_date."' AND c_date <= '".$current_date."' ")
        
        $day_dates=array("Total" => $payroll_year_date,
        "Today" =>$current_date, 
        "Yesterday" => $yesterday, 
        "last7days" => $last_7days,
                              
        "last15days" => $last_15days, 
                              
                              
        "Last1Month" => $last_1month,
        "Last 3 Month" => $last_3month_from,
        "Last 6 Month" => $last_6month_from
        );
        
        // print_r($day_dates);
    
    $day_list=array(
        "Total" => array( "M" => " AND c_date >= '".$payroll_year_date."' AND c_date <= '".$current_date."' "),
        "Today" => array( "M" => " AND  c_date = '".$current_date."' "), 
        "Yesterday" => array( "M" => " AND c_date = '".$yesterday."' "), 
        "last7days" => array( "M" => " AND c_date >= '".$last_7days."'  " ),
                              
        "last15days" => array( "M" => " AND c_date >= '".$last_15days."'  "), 
                              
                              
        "Last1Month" => array( "M" => " AND c_date >= '".$last_1month."'  "),
        "Last 3 Month" => array( "M" => " AND c_date >= '".$last_3month_from."' "),
        "Last 6 Month" => array( "M" => " AND c_date >= '".$last_6month_from."' ")
        );
        
        //  $department_array=array();
        //                                             $sql_section='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
        //                                             $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
        //                                             while(($row_section=mysqli_fetch_array($result_section))!=false)
        //                                             {
        //                                             $c_id=$row_section['id'];
        //                                             $category_name=$row_section['name'];
        //                                             $category_name=stripslashes($category_name);
        //                                             $department_array[$c_id]=$category_name;
        //                                             }
        
        $departments_arr=array();
        
        $department_sel=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT B.id,B.name FROM circular_tb AS A INNER JOIN staff_dept_master AS B ON A.c_from=B.id WHERE A.del=1 AND  B.del=1 AND A.c_from!='' order by B.d_order ASC ");
        while(($department_res=mysqli_fetch_array($department_sel))!=false)
        {
            $did=$department_res[0];
            $dname=$department_res[1];
            $dname=stripslashes($dname);
            
               $departments_arr[$did]=$dname;
            
            
        }
        
        
        $department_wise_data='';
        
        $department_wise_cards_data='';
        
        $staff_student_data=array();
        
        foreach($departments_arr as $did=>$dname)
        {
            $department_wise_data.='<tr>
            <td>'.$dname.'</td>
            ';
            
            $department_wise_cards_data.='<div class="col-sm-3 dashboard-container">
           <section class="panel">
                <div class="revenue-head">
                
                    <h3>'.$dname.'</h3>
                </div>
                <div class="dashboard-panel">
                    <table class="table table-bordered staff_attendance" cellspacing="0" cellpadding="0" width="283">
                      <tr class="td_head_color">
                        <th  width="80%" height="30">#Days</th>
                        <th  width="20%">Count</th> 
                        </tr>';
            foreach($day_list as $c_day => $srch_str)
            {
                $rows_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM circular_tb where  del =1 ".$srch_str["M"]." AND c_from='$did' ") );
                $department_wise_data.='
            <td class="cinfo" style="text-align:right" onclick="calltrans(\''.$c_day.'\',\''.$day_dates[$c_day].'\',\'department\',\''.$did.'\')">'.$rows_count.'</td>';
            
            $department_wise_cards_data.='<tr>
                              <td>'.$c_day.'</td>
                              <td class="cinfo" style="text-align:right" onclick="calltrans(\''.$c_day.'\',\''.$day_dates[$c_day].'\',\'department\',\''.$did.'\')">'.$rows_count.'</td>
                              </tr>';
            
            $staff_student_data['overall'][$c_day]+=$rows_count;
            
            $staff_rows_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM circular_tb where  del =1 ".$srch_str["M"]." AND c_from='$did' AND (a_for='all' or a_for='staff') ") );
            
            $staff_student_data['staff'][$c_day]+=$staff_rows_count;
            
            $student_rows_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM circular_tb where  del =1 ".$srch_str["M"]." AND c_from='$did' AND (a_for='all' or a_for='student') ") );
            
            $staff_student_data['student'][$c_day]+=$student_rows_count;
            
            }
            
            $department_wise_data.='</tr>';
            
                $department_wise_cards_data.='</table>
                    </div>
                </section>
          </div>';
        }
        
        
        // ksort($departments_arr);
        // print_r($departments_arr);
        
        // print_r($day_list);
        // print_r($staff_student_data);
  ?>   
    <div class="row container">
       <div class="col-sm-3 dashboard-container">
           <section class="panel">
                <div class="revenue-head">
                
                    <h3>Overall</h3>
                </div>
                <div class="dashboard-panel">
                    <table class="table table-bordered staff_attendance" cellspacing="0" cellpadding="0" width="283">
                      <tr class="td_head_color">
                        <th  width="80%" height="30">#Days</th>
                        <th  width="20%">Count</th> 
                        </tr>
                        <?php
                        //   onclick="calltrans(\''.$c_day.'\',\''.$current_date.'\',\'M\')"
                          foreach($day_list as $c_day => $srch_str)
                          {
                              echo '<tr>
                              <td>'.$c_day.'</td>
                              <td class="cinfo" style="text-align:right" onclick="calltrans(\''.$c_day.'\',\''.$day_dates[$c_day].'\',\'overall\',\'\')">'.$staff_student_data['overall'][$c_day].'</td>
                              </tr>
                              ';
                          }
                          ?>
        
                    </table>
                </div>
            </section>
      </div>
      <?php echo $department_wise_cards_data;?>
       <div class="col-sm-3 dashboard-container">
           <section class="panel">
                <div class="revenue-head">
                
                    <h3>Staff</h3>
                </div>
                <div class="dashboard-panel">
                    <table class="table table-bordered staff_attendance" cellspacing="0" cellpadding="0" width="283">
                      <tr class="td_head_color">
                        <th  width="80%" height="30">#Days</th>
                        <th  width="20%">Count</th> 
                        </tr>
                        <?php
                        //   onclick="calltrans(\''.$c_day.'\',\''.$current_date.'\',\'M\')"
                          foreach($day_list as $c_day => $srch_str)
                          {
                              echo '<tr>
                              <td>'.$c_day.'</td>
                              <td class="cinfo" style="text-align:right" onclick="calltrans(\''.$c_day.'\',\''.$day_dates[$c_day].'\',\'staff\',\'\')">'.$staff_student_data['staff'][$c_day].'</td>
                              </tr>
                              ';
                          }
                          ?>
        
                    </table>
                </div>
            </section>
      </div>
      
       <div class="col-sm-3 dashboard-container">
           <section class="panel">
                <div class="revenue-head">
                
                    <h3>Student</h3>
                </div>
                <div class="dashboard-panel">
                    <table class="table table-bordered staff_attendance" cellspacing="0" cellpadding="0" width="283">
                      <tr class="td_head_color">
                        <th  width="80%" height="30">#Days</th>
                        <th  width="20%">Count</th> 
                        </tr>
                        <?php
                        //   onclick="calltrans(\''.$c_day.'\',\''.$current_date.'\',\'M\')"
                          foreach($day_list as $c_day => $srch_str)
                          {
                              echo '<tr>
                              <td>'.$c_day.'</td>
                              <td class="cinfo" style="text-align:right" onclick="calltrans(\''.$c_day.'\',\''.$day_dates[$c_day].'\',\'student\',\'\')">'.$staff_student_data['student'][$c_day].'</td>
                              </tr>
                              ';
                          }
                          ?>
        
                    </table>
                </div>
            </section>
      </div>
    </div>
  
     <div class="row container">
         
       <!--pre leave request data starting-->
       
       <div class="col-sm-12 dashboard-container">
           <section class="panel" style="height: auto;">
                <div class="revenue-head">
                    <span>
                        <i class="icon-notebook"></i>
                    </span>
                    <h3>Circular Details </h3>
                </div>
        
       

                <div class="dashboard-panel" style="height: auto;">
                  <table class="table table-bordered staff_attendance" cellspacing="0" cellpadding="0">
                      <tr>
                        <th  ># </th>
                        <th class="att_work_header"   style="text-align:center">Total</th>
                         <th class="att_work_header"   style="text-align:center" >Today</th>
                          <th class="att_work_header"  style="text-align:center" >Yesterday</th>
                          <th class="att_work_header"  style="text-align:center">L 7D</th>
                          <th class="att_work_header"  style="text-align:center">L 15D</th>
                          <th class="att_work_header"  style="text-align:center" >L 1M</th>
                          <th class="att_work_header"  style="text-align:center">L 3M</th>
                          <th class="att_work_header"  style="text-align:center">L 6M</th>
                      </tr>
                      
                      
                      <tr>
                          <td>Overall</td>
                          <?php
                        //   onclick="calltrans(\''.$c_day.'\',\''.$current_date.'\',\'M\')"
                          foreach($day_list as $c_day => $srch_str)
                          {
                              echo '<td class="cinfo" style="text-align:right" onclick="calltrans(\''.$c_day.'\',\''.$day_dates[$c_day].'\',\'overall\',\'\')">'.$staff_student_data['overall'][$c_day].'</td>';
                          }
                          ?>
                      </tr>
                      
                      <?php echo $department_wise_data;?>
                      <tr>
                          <td>Staff</td>
                          <?php
                          foreach($day_list as $c_day => $srch_str)
                          {
                              echo '<td class="cinfo" style="text-align:right" onclick="calltrans(\''.$c_day.'\',\''.$day_dates[$c_day].'\',\'staff\',\'\')">'.$staff_student_data['staff'][$c_day].'</td>';
                          }
                          ?>
                      </tr>
                      
                      <tr>
                          <td>Student</td>
                          <?php
                          foreach($day_list as $c_day => $srch_str)
                          {
                              echo '<td class="cinfo" style="text-align:right" onclick="calltrans(\''.$c_day.'\',\''.$day_dates[$c_day].'\',\'student\',\'\')">'.$staff_student_data['student'][$c_day].'</td>';
                          }
                          ?>
                      </tr>
                      
                  </table>
                </div>
            </section>
       </div>
       
       
       
       
       <!--pre leave request data ending-->
       
       
       <!--post leave request data starting-->
       
       
       
       
       
       <!--post leave request data ending-->
   
   </div>


          </section>
      </section>
      <!--main content end-->
  </section>

   <?PHP    echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker']; ?>
<script>
$(document).ready(function() {
 $( "#attendance_date" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0, endDate:"<?PHP   echo date('d-m-Y'); ?>"   });
});



function callstaffattendance(cat,cdate,ctype)
{
     var url="dashboard_sms_report.php?cat="+encodeURIComponent(cat)
     +"&cdate="+encodeURIComponent(cdate)
     +"&ctype="+encodeURIComponent(ctype)
     +"&flag=1";
     var pwin=window.open(url,'Report','scrollbars=1');
     pwin.focus();
}


function callstudentattendance(course,cyear,cdate,ctype)
{
     var url="dashboard_sms_report.php?course="+encodeURIComponent(course)
     +"&cyear="+encodeURIComponent(cyear)
     +"&cdate="+encodeURIComponent(cdate)
     +"&ctype="+encodeURIComponent(ctype)
     +"&flag=2";
     var pwin=window.open(url,'Report','scrollbars=1');
     pwin.focus();
}

// function callstafftrans(cat,cdate,ctype)
// {
//      var url="dashboard_sms_report.php?cat="+encodeURIComponent(cat)+
//      +"&cdate="+encodeURIComponent(cdate)
//      +"&ctype="+encodeURIComponent(ctype)
//      +"&flag=3";
//      var pwin=window.open(url,'Report','scrollbars=1');
//      pwin.focus();
// }

// function callstudenttrans(course,cyear,cdate,ctype)
// {
//      var url="dashboard_sms_report.php?course="+encodeURIComponent(course)
//      +"&cyear="+encodeURIComponent(cyear)
//      +"&cdate="+encodeURIComponent(cdate)
//      +"&ctype="+encodeURIComponent(ctype)
//      +"&flag=4";
//      var pwin=window.open(url,'Report','scrollbars=1');
//      pwin.focus();
// }

function calltrans(cat,cdate,ctype,did)
{
     var url="circular_dashboard_report.php?&cat="+encodeURIComponent(cat)
     +"&cdate="+encodeURIComponent(cdate)
     +"&ctype="+encodeURIComponent(ctype)
     +"&did="+encodeURIComponent(did)
     +"&flag=1";
     var pwin=window.open(url,'Report','scrollbars=1');
     pwin.focus();
}
// function callbooks(ctype, cdate)
// {
//      var url="dashboard_sms_report.php?&cdate="+encodeURIComponent(cdate)
//      +"&ctype="+encodeURIComponent(ctype)
//      +"&flag=6";
//      var pwin=window.open(url,'Report','scrollbars=1');
//      pwin.focus();
// }
// function calltotalattendance(cdate, ctype)
// {
//      var url="dashboard_sms_report.php?&cdate="+encodeURIComponent(cdate)
//      +"&ctype="+encodeURIComponent(ctype)
//      +"&flag=7";
//      var pwin=window.open(url,'Report','scrollbars=1');
//      pwin.focus();
// }
</script>
  </body>
</html>
