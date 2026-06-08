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


       
     <!-- Material Request -->    
  <div class="col-sm-4 dashboard-container"><section class="panel" style="height: 300px;">
        <div class="revenue-head">
            <span>
                <i class="icon-notebook"></i>
            </span>
            <h3>  Requested </h3>
        </div>
  <div class="dashboard-panel">
      <table class="table table-bordered staff_attendance" cellspacing="0" cellpadding="0" width="283">
  <tbody>
      <tr class="td_head_color">
    <th  width="55%">Days </th>
    <th class="att_work_header" width="15%">#</th>
    </tr>
    <?PHP  
    $this_week_from=$this_week_to='';
    $last_week_from=$last_week_to='';
    $this_month_from=$this_month_to='';
    $last_month_from=$last_month_to='';
    $yesterday=date('Y-m-d',strtotime($current_date." -1 day "));
    
    $this_month_from=date('Y-m',strtotime($current_date)).'-01';
    $this_month_to=$current_date;
    
    $last_month_from=date('Y-m',strtotime($this_month_from.' -1 month')).'-01';
    $last_month_to=date('Y-m-t',strtotime($last_month_from));
    
    if(date('w',strtotime($current_date))=='1')
    {
        $this_week_from=$this_week_to=$current_date;
    }
    else
    {
        $this_week_from=date('Y-m-d',strtotime($current_date." Last Monday "));
        $this_week_to=$current_date;
    }
    $last_week_from=date('Y-m-d',strtotime($this_week_from." -7 day "));
    $last_week_to=date('Y-m-d',strtotime($this_week_from." -1 day "));
    
    $day_list=array(
        "Today" => array( "M" => " AND  DATE(created_dt) = '".$current_date."' "), 
        "Yesterday" => array( "M" => " AND DATE(created_dt) = '".$yesterday."' "), 
        "This Week" => array( "M" => " AND DATE(created_dt) >= '".$this_week_from."' AND DATE(created_dt) <= '".$this_week_to."' " ),
                              
        "Last Week" => array( "M" => " AND DATE(created_dt) >= '".$last_week_from."' AND DATE(created_dt) <= '".$last_week_to."' "), 
                              
        "This Month" => array( "M" => " AND DATE(created_dt) >= '".$this_month_from."' AND DATE(created_dt) <= '".$this_month_to."' " ), 
                              
        "Last Month" => array( "M" => " AND DATE(created_dt) >= '".$last_month_from."' AND DATE(created_dt) <= '".$last_month_to."' ")
        );
        
        foreach($day_list as $c_day => $srch_str)
        { 
            $query2=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM certificate_receipt_tb where  del =1 ".$srch_str["M"]."") ;
         
            $total_check_out=mysqli_num_rows($query2);


            echo '<tr class="td_bottom_border">
           <td nowrap="" height="30"><p class="class_name"> '.$c_day.'</p></td>
           <td class="att_work_body" align="right"><p class="class_name cinfo" onclick="calltrans(\''.$c_day.'\',\''.$current_date.'\',\'M\')"><strong>'.$total_check_out.'</strong></p></td>
           </tr>';
        }
    
    ?>
    
     
      </tbody> </table></div>
       
       </section></div>
       
     <!-- Approved -->  
       <div class="col-sm-4 dashboard-container"><section class="panel" style="height: 300px;">
        <div class="revenue-head">
            <span>
                <i class="icon-notebook"></i>
            </span>
            <h3> Approved </h3>
        </div>
  <div class="dashboard-panel">
      <table class="table table-bordered staff_attendance" cellspacing="0" cellpadding="0" width="283">
  <tbody>
      <tr class="td_head_color">
    <th  width="55%">Days </th>
    <th class="att_work_header" width="15%">#</th>
    </tr>
    <?PHP  
    $this_week_from=$this_week_to='';
    $last_week_from=$last_week_to='';
    $this_month_from=$this_month_to='';
    $last_month_from=$last_month_to='';
    $yesterday=date('Y-m-d',strtotime($current_date." -1 day "));
    
    $this_month_from=date('Y-m',strtotime($current_date)).'-01';
    $this_month_to=$current_date;
    
    $last_month_from=date('Y-m',strtotime($this_month_from.' -1 month')).'-01';
    $last_month_to=date('Y-m-t',strtotime($last_month_from));
    
    if(date('w',strtotime($current_date))=='1')
    {
        $this_week_from=$this_week_to=$current_date;
    }
    else
    {
        $this_week_from=date('Y-m-d',strtotime($current_date." Last Monday "));
        $this_week_to=$current_date;
    }
    $last_week_from=date('Y-m-d',strtotime($this_week_from." -7 day "));
    $last_week_to=date('Y-m-d',strtotime($this_week_from." -1 day "));
    
    $day_list=array(
        "Today" => array( "I" => " AND  DATE(updated_dt) = '".$current_date."' "), 
        "Yesterday" => array( "I" => " AND DATE(updated_dt) = '".$yesterday."' "), 
        "This Week" => array( "I" => " AND DATE(updated_dt) >= '".$this_week_from."' AND DATE(updated_dt) <= '".$this_week_to."' " ),
                              
        "Last Week" => array( "I" => " AND DATE(updated_dt) >= '".$last_week_from."' AND DATE(updated_dt) <= '".$last_week_to."' "), 
                              
        "This Month" => array( "I" => " AND DATE(updated_dt) >= '".$this_month_from."' AND DATE(updated_dt) <= '".$this_month_to."' " ), 
                              
        "Last Month" => array( "I" => " AND DATE(updated_dt) >= '".$last_month_from."' AND DATE(updated_dt) <= '".$last_month_to."' ")
        );
        
        foreach($day_list as $c_day => $srch_str)
        { 
           $query2=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM certificate_receipt_tb where  del =1 AND status=1 ".$srch_str["I"]."") ;
           //echo "SELECT id FROM certificate_receipt_tb where  del =1 AND status=1 ".$srch_str["I"]."";
            $total_check_out=mysqli_num_rows($query2);


            echo '<tr class="td_bottom_border">
           <td nowrap="" height="30"><p class="class_name"> '.$c_day.'</p></td>
           <td class="att_work_body" align="right"><p class="class_name cinfo" onclick="calltrans(\''.$c_day.'\',\''.$current_date.'\',\'I\')"><strong>'.$total_check_out.'</strong></p></td>
           </tr>';
        }
    
    ?>
    
     
      </tbody> </table></div>
       
       </section></div>
       <!-- Reject -->  
       <div class="col-sm-4 dashboard-container"><section class="panel" style="height: 300px;">
        <div class="revenue-head">
            <span>
                <i class="icon-notebook"></i>
            </span>
            <h3> Rejected </h3>
        </div>
  <div class="dashboard-panel">
      <table class="table table-bordered staff_attendance" cellspacing="0" cellpadding="0" width="283">
  <tbody>
      <tr class="td_head_color">
    <th  width="55%">Days </th>
    <th class="att_work_header" width="15%">#</th>
    </tr>
    <?PHP  
    $this_week_from=$this_week_to='';
    $last_week_from=$last_week_to='';
    $this_month_from=$this_month_to='';
    $last_month_from=$last_month_to='';
    $yesterday=date('Y-m-d',strtotime($current_date." -1 day "));
    
    $this_month_from=date('Y-m',strtotime($current_date)).'-01';
    $this_month_to=$current_date;
    
    $last_month_from=date('Y-m',strtotime($this_month_from.' -1 month')).'-01';
    $last_month_to=date('Y-m-t',strtotime($last_month_from));
    
    if(date('w',strtotime($current_date))=='1')
    {
        $this_week_from=$this_week_to=$current_date;
    }
    else
    {
        $this_week_from=date('Y-m-d',strtotime($current_date." Last Monday "));
        $this_week_to=$current_date;
    }
    $last_week_from=date('Y-m-d',strtotime($this_week_from." -7 day "));
    $last_week_to=date('Y-m-d',strtotime($this_week_from." -1 day "));
    
    $day_list=array(
        "Today" => array( "R" => " AND  DATE(updated_dt) = '".$current_date."' "), 
        "Yesterday" => array( "R" => " AND DATE(updated_dt) = '".$yesterday."' "), 
        "This Week" => array( "R" => " AND DATE(updated_dt) >= '".$this_week_from."' AND DATE(updated_dt) <= '".$this_week_to."' " ),
                              
        "Last Week" => array( "R" => " AND DATE(updated_dt) >= '".$last_week_from."' AND DATE(updated_dt) <= '".$last_week_to."' "), 
                              
        "This Month" => array( "R" => " AND DATE(updated_dt) >= '".$this_month_from."' AND DATE(updated_dt) <= '".$this_month_to."' " ), 
                              
        "Last Month" => array( "R" => " AND DATE(updated_dt) >= '".$last_month_from."' AND DATE(updated_dt) <= '".$last_month_to."' ")
        );
        
        
        foreach($day_list as $c_day => $srch_str)
        { 
            $query2=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM certificate_receipt_tb where  del =1 AND status=2 ".$srch_str["R"]."") ;
            $total_check_out=mysqli_num_rows($query2);

            

            echo '<tr class="td_bottom_border">
           <td nowrap="" height="30"><p class="class_name"> '.$c_day.'</p></td>
           <td class="att_work_body" align="right"><p class="class_name cinfo" onclick="calltrans(\''.$c_day.'\',\''.$current_date.'\',\'R\')"><strong>'.$total_check_out.'</strong></p></td>
           </tr>';
        }
    
    ?>
    
     
      </tbody> </table></div>
       
       </section></div>  
       <!-- Inventory -->
            	<div class="row state-overview">
                          <?PHP   
                               $final_product_details='';  
                     
                            $sql_select="SELECT * FROM `cer_subcategory_tb` WHERE  del=1 ORDER BY name ASC";
							$result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
							$counter=0;
							while(($row_select=mysqli_fetch_array($result_select))!=false)
							{
								$c_id=$row_select['id'];
								$c_title=$row_select['name']; 
								$final_scat_array[$c_id]=$c_title;
								
							 $afile=$c_icon;
								$sql_icount=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(id) FROM certificate_receipt_tb  WHERE  del=1 AND apply_for='$c_id'"));
								
						            

								$final_product_details.='
				                     <div class="col-sm-2">
                 <section class="panel cinfo">
                    <div class="panel-body">
                       <div class="row"> <div class="col-xs-12">
                         <div class="library_count">'.($sql_icount[0]+0).'</div>
                       </div> </div>
                     </div>
                     <footer class="pie-foot lib" style="background:#ff7a00;">
                      <small>'.stripslashes($c_title).'</small>
                     </footer>
                 </section>
             </div>  ';
				                          

								$counter++;
								if($counter%6==0)
								$final_product_details.='</div><div class="row state-overview">';
							} 
						    
						    echo $final_product_details;
                          ?> 
                      </div> 

</div>
 </aside></div>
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
     var url="dashboard_certificate_report.php?cat="+encodeURIComponent(cat)
     +"&cdate="+encodeURIComponent(cdate)
     +"&ctype="+encodeURIComponent(ctype)
     +"&flag=1";
     var pwin=window.open(url,'Report','scrollbars=1');
     pwin.focus();
}


function callstudentattendance(course,cyear,cdate,ctype)
{
     var url="dashboard_certificate_report.php?course="+encodeURIComponent(course)
     +"&cyear="+encodeURIComponent(cyear)
     +"&cdate="+encodeURIComponent(cdate)
     +"&ctype="+encodeURIComponent(ctype)
     +"&flag=2";
     var pwin=window.open(url,'Report','scrollbars=1');
     pwin.focus();
}

function callstafftrans(cat,cdate,ctype)
{
     var url="dashboard_certificate_report.php?cat="+encodeURIComponent(cat)+
     +"&cdate="+encodeURIComponent(cdate)
     +"&ctype="+encodeURIComponent(ctype)
     +"&flag=3";
     var pwin=window.open(url,'Report','scrollbars=1');
     pwin.focus();
}

function callstudenttrans(course,cyear,cdate,ctype)
{
     var url="dashboard_certificate_report.php?course="+encodeURIComponent(course)
     +"&cyear="+encodeURIComponent(cyear)
     +"&cdate="+encodeURIComponent(cdate)
     +"&ctype="+encodeURIComponent(ctype)
     +"&flag=4";
     var pwin=window.open(url,'Report','scrollbars=1');
     pwin.focus();
}

function calltrans(cat,cdate,ctype)
{
     var url="dashboard_certificate_report.php?&cat="+encodeURIComponent(cat)
     +"&cdate="+encodeURIComponent(cdate)
     +"&ctype="+encodeURIComponent(ctype)
     +"&flag=5";
     var pwin=window.open(url,'Report','scrollbars=1');
     pwin.focus();
}
function callbooks(ctype, cdate)
{
     var url="dashboard_certificate_report.php?&cdate="+encodeURIComponent(cdate)
     +"&ctype="+encodeURIComponent(ctype)
     +"&flag=6";
     var pwin=window.open(url,'Report','scrollbars=1');
     pwin.focus();
}
function calltotalattendance(cdate, ctype)
{
     var url="dashboard_certificate_report.php?&cdate="+encodeURIComponent(cdate)
     +"&ctype="+encodeURIComponent(ctype)
     +"&flag=7";
     var pwin=window.open(url,'Report','scrollbars=1');
     pwin.focus();
}
</script>
  </body>
</html>
