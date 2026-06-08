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





?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'] ?>

<style>
.ex_link{
    color:#666683; 
}
.ex_link:hover{
     color:#b67704;

}
.foot_text{
    color:#666683; 
    font-size: 19px;
}
</style>
  </head>

  <body>

  <section id="container" class="">
      <!--header start-->
      <?PHP  require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP  require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
      <section class=" wrapper">
      <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >
		   <?PHP   echo $breadcrumb_details ?>
     </form>
     <div class="row" >
         <div class="col-lg-12" align="right" style="display:none"><input name="Submit" value="Print" class="btn btn-info" onclick="callPrintContent('exam_report_span','1','marks_style_id')" type="button">
     <?PHP $att_header=array();
               $att_header[0]='Committee Report';
               callPrintHeader($att_header,''); 
 ?></div>
<?PHP echo   $pageloader ?>

	 <aside class="profile-info container col-lg-12 page_container">
 <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >
 <div class="col-lg-12" id="exam_report_span" name="exam_report_span">
     <div class="row">
    <div class="col-lg-9"></div>
    <div class="col-sm-2" >
         <select name="calendar_month" id="calendar_month" class="form-control"  aria-describedby="sizing-addon1">
           <option value="">--Select Month--</option>
        <?
          $calendar_month_ref='';
          $end_month='2020-09-01';
          
          $start_month=date('Y',strtotime("+1 year")).'-09-01'; 
          $att_from_date=strtotime($start_month);
          $att_to_date=strtotime($end_month);
          $att_current_date=date('Y-m-d',$end_month);
          $pervious_year='';
          for($m=$att_to_date;$m<$att_from_date;$m=strtotime(date('Y-m-d',strtotime($att_current_date.' +1 month'))))
          {
            $att_current_date=date('Y-m-d',$m);
            $current_year=date('m',$m);
            if($pervious_year=='' || $current_year=='3')
            {
              $cyear=date('Y',$m);
              if($pervious_year=='')
              echo '<optgroup label="'.($cyear+1).'-'.$cyear.'">';
              else
              echo '</optgroup> <optgroup label="'.($cyear-1).'-'.$cyear.'">';
              $pervious_year=$current_year;
            }
            
            
            $c_month_str=date('F Y',$m);
            if(($m==$_POST['calendar_month']))
            {
            $calendar_month_ref=$att_current_date;
            echo '<option value="'.$m.'"  selected>'.$c_month_str.'</option>';
            }
            else
            echo '<option value="'.$m.'"  >'.$c_month_str.'</option>';
          }
          if($pervious_year!='')
          echo '</optgroup>';
      ?>

       </select></div>
       <div class="col-sm-1" >
       <span class="input-group-btn">
                <button class="btn btn-info" type="submit">Go</button>
              </span></div>
       </div> </br> </br>
      
     
 <?PHP 
        if($calendar_month_ref!="") 
        $current_date=$calendar_month_ref;
        else
       $current_date=date('Y-m-d'); 

   function CateogryType($current_date)
{
     $attendance_details='<div class="col-sm-12">';
     $dcount=0;

      
        $sql_section='SELECT * FROM  t_client_master WHERE  del!=0 ORDER BY client_name ASC';
      
       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
       $f_total=0;
       while(($row_section=mysqli_fetch_array($result_section))!=false)
       {
       	  $s_id=$row_section['id'];
       	  $category_name=$row_section['client_name'];
           
      $query2=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM  t_committee  where  del =1  AND ((c_category = '$s_id') OR (c_category LIKE '%,$s_id') OR (c_category LIKE '%,$s_id,%') OR (c_category LIKE '$s_id,%') )") ;
   //   echo "^^^^" .$query2;
          $total_books_count=mysqli_num_rows($query2);

            if($total_books_count>0){
            $attendance_details.=' <div class="col-sm-2">
                 <section class="panel cinfo"">
                  <footer class="pie-foot lib" style="background:#909090;">
                       <small>'.stripslashes($category_name).'</small>
                     </footer>
                     <div class="panel-body">
                       <div class="row"> <div class="col-xs-12">
                         <div class="library_count" > <a data-toggle="modal" href="#myModal2" class="ex_link" onClick="callWindow(\'' .$category_name.'\',\'' .$s_id.'\')">'.($total_books_count+0).'</a></div>
                       </div> </div>
                     </div>
                    
                 </section>
             </div> ';
            $dcount++;
            if($dcount%6==0)
            $attendance_details.='</div> <div class="col-sm-12">';
            }
// onClick="callWindow(\'' .$s_id. '\',\'e_date\')"

      }
      

         $attendance_details.='</div>';

        return $attendance_details;
}
   
      function EventType($current_date)
{
    
     $attendance_details='<div class="col-sm-12">';
     $dcount=0;

      
        $sql_section='SELECT * FROM  master_setup WHERE category="Event Type"  AND del!=0 ORDER BY category_order ASC';
      
       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
       $f_total=0;
       while(($row_section=mysqli_fetch_array($result_section))!=false)
       {
       	  $s_id=$row_section['id'];
       	  $category_name=$row_section['category_name'];
           
            $query2a=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id,B.status FROM  tv_academic_event AS A INNER JOIN t_task_allocation AS B ON A.ref_id=B.id where  A.del=1 AND B.del=1 AND A.e_type='$s_id' AND MONTH(A.from_date) = MONTH('$current_date') AND YEAR(A.from_date) = YEAR('$current_date')") ;
          
          $query2=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM  tv_academic_event  where  del =1  AND e_type='$s_id' AND MONTH(from_date) = MONTH('$current_date') AND YEAR(from_date) = YEAR('$current_date')") ;
          
          $query2b=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id,B.status FROM  tv_academic_event AS A INNER JOIN t_task_allocation AS B ON A.ref_id=B.id where  A.del=1 AND B.del=1 AND A.e_type='$s_id' AND MONTH(A.from_date) = MONTH('$current_date') AND YEAR(A.from_date) = YEAR('$current_date') AND B.status='completed' ") ;
          
           $query3=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM  tv_academic_event  where  del =1  AND e_type='$s_id' AND WEEK(from_date) = WEEK('$current_date')") ;
            
           $query4=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM  tv_academic_event  where  del =1  AND e_type='$s_id' AND from_date='$current_date'") ;
           
            $total_books_month=mysqli_num_rows($query2);
            $total_task_created=mysqli_num_rows($query2a);
            $total_task_open=mysqli_num_rows($query2b);
            $total_books_week=mysqli_num_rows($query3);
            $total_books_today=mysqli_num_rows($query4);
            $task_pending=$total_books_month-$total_task_created;
            $task_open_com=$total_task_created-$total_task_open;

            if($total_books_month>0 || $total_books_week>0 || $total_books_today>0){
            $attendance_details.=' <div class="col-sm-3">
                 <section class="panel cinfo"">
                  <footer class="pie-foot lib" style="background:#ff7a00;">
                       <small>'.stripslashes($category_name).'</small>
                     </footer>
                     <div class="panel-body">
                       <div class="row"> <div class="col-xs-12">
                         <div class="library_count"><a data-toggle="modal" href="#myModal2" class="ex_link" onClick="callWindow2(\'' .$s_id.'\',\'' .$current_date.'\',\'' .$category_name.'\')">'.($total_books_month+0).'</a>
                         <p class="foot_text"><small>Start: '.($total_task_created+0).' / Not Yet: '.($task_pending+0).'</small></p>
                         <p class="foot_text"><small>Completed: '.($total_task_open+0).' / Open: '.($task_open_com+0).'</small></p>
                         </div>
                         
                        
                       </div> </div>
                     </div>
                    
                 </section>
             </div> ';
            $dcount++;
            if($dcount%6==0)
            $attendance_details.='</div> <div class="col-sm-12">';
            }


      }
      

         $attendance_details.='</div>';

        return $attendance_details;
} 


$event_type_array=array();
$sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  master_setup WHERE category="Event Type"  AND del!=0 ORDER BY category_order ASC');
while(($row_section=mysqli_fetch_array($sql_section))!=false)
{
$s_id=$row_section['id'];
$category_name=$row_section['category_name'];
$category_sname=$row_section['category_sname'];
$event_type_array[$s_id]=$category_name;
}
$dept_array=array();
$sql_section='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
if(mysqli_num_rows($result_section)>0){
while(($row_section=mysqli_fetch_array($result_section))!=false)
{
	$s_id=$row_section['id'];
	$category_name=$row_section['name'];
	$category_name=stripslashes($category_name);
	$dept_array[$s_id]=$category_name;
}
}

	$committee_type_array = array();
$sql_section = 'SELECT * FROM  t_committee WHERE   del=1 ORDER BY title ASC';
			$result_section = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
		
			if(mysqli_num_rows($result_section)>0){
			while (($row_section = mysqli_fetch_array($result_section)) != false) {
				$s_id = $row_section['id'];
				$category_name = $row_section['title'];
				$category_name = stripslashes($category_name);
				$committee_type_array['c_'.$s_id] = $category_name;
			}
		
			}

echo CateogryType($current_date);
echo '<div class="row"   ></div>';
 echo EventType($current_date);
 echo '<div class="row"   ></div>';
?>




<?PHP 
 

echo '<div class="row"   >';
            echo '<div class="col-sm-4 " >
             <section class="panel" style="height:450px;">
             <header class="panel-heading">
                 <strong>Today Event</strong>
             </header>
             <div class="panel-body">
             <table class="table table-bordered">
             <thead><tr><th class="text-right">Time</th><th>Event</th></tr></thead>
             <tbody>';
    
         $sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT title,from_date,id,e_type,e_department FROM  tv_academic_event  WHERE   del=1 AND DATE(from_date)="'.$current_date.'" ORDER BY from_date ASC');
        //DATE(from_date)<="'.$cur_date_check.'" AND DATE(to_date)>="'.$current_date.'"
         while(($row_event=mysqli_fetch_array($sql_section))!=false)
         {
           	     $event_title=$row_event[0]; 
        		 $from_date=$row_event[1];
        	     $event_time= date("H:i",strtotime($from_date));
        	     $tv_academic_event_id=$row_event[2];
        		 $event_type=$row_event[3];
        		  $event_department=$row_event[4];
        		  
        		  $dept_type_str='';
        		  	$g_e_department_list = explode(',', $event_department);
					if(sizeof($dept_array)>0) {
					foreach ($dept_array as $cid => $cname) {
					if (in_array($cid, $g_e_department_list) == true)
						$dept_type_str .=  $cname;
						
					}
				    }
				    if(sizeof($committee_type_array)>0){
					foreach ($committee_type_array as $cid => $cname) {
						if (in_array($cid, $g_e_department_list) == true)
							$dept_type_str .=  $cname ;
					}
				    }
				    
        $event_title = wordwrap($event_title, 35, "<br />\n");		 
         echo '<tr>
         <td class="text-right" nowrap>'.$event_time.'</td>
         <td nowrap><span style="font-size:11px">'.$event_type_array[$event_type].'</span><br>
         <strong>'.$event_title.'</strong></td>
         
             </tr>';

          }
          echo '</tbody>
             </table>
              </div>
             </section>
           </div>
          ';
     echo '<div class="col-sm-4 " >
             <section class="panel" style="height:450px;">
             <header class="panel-heading">
                 <strong>Upcoming Event</strong>
             </header>
             <div class="panel-body">
             <table class="table table-bordered">
             <thead><tr><th class="text-right">Date & Time</th><th>Event</th></tr></thead>
             <tbody>';
    
         $sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT title,from_date,id,e_type,e_department FROM  tv_academic_event  WHERE   del=1 AND DATE(from_date)>"'.$current_date.'" ORDER BY from_date ASC LIMIT 0,6');
         //DATE(from_date)<="'.$cur_date_check.'" AND DATE(to_date)>="'.$current_date.'"
         while(($row_event=mysqli_fetch_array($sql_section))!=false)
         {
           	     $event_title=$row_event[0]; 
        		 $from_date=$row_event[1];
        	     $event_time= date("d-m-Y H:i",strtotime($from_date));
        	     $tv_academic_event_id=$row_event[2];
        	      $event_type=$row_event[3];
        		 $event_department=$row_event[4];
        		  
        		  $dept_type_str='';
        		  	$g_e_department_list = explode(',', $event_department);
        		  	if(sizeof($dept_array)!=sizeof($g_e_department_list))
        		  	{
					if(sizeof($dept_array)>0) {
					foreach ($dept_array as $cid => $cname) {
					if (in_array($cid, $g_e_department_list) == true)
						$dept_type_str .=  $cname;
					   }
				     }
        		  	}else
        		  	$dept_type_str.="All Department";
        		  	
				    if(sizeof($committee_type_array)>0){
					foreach ($committee_type_array as $cid => $cname) {
						if (in_array($cid, $g_e_department_list) == true)
							$dept_type_str .=  $cname ;
					}
				    }
				    $event_title = wordwrap($event_title, 35, "<br />\n");	
				    
		  echo '<tr>
         <td class="text-right" nowrap>'.$event_time.'</td>
           <td nowrap><span style="font-size:11px">'.$event_type_array[$event_type].'</span><br>
         <strong>'.$event_title.'</strong></td>
         
             </tr>';

          }
          echo '</tbody>
             </table>
              </div>
             </section>
           </div>
           
           ';
   
            echo '<div class="col-sm-4 " >
             <section class="panel" style="height:450px;">
             <header class="panel-heading">
                 <strong>Past Event</strong>
             </header>
             <div class="panel-body">
             <table class="table table-bordered">
             <thead><tr><th class="text-right">Date & Time</th><th>Event</th></tr></thead>
             <tbody>';
    
         $sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT title,from_date,id,e_type,e_department FROM  tv_academic_event  WHERE   del=1 AND DATE(from_date)<"'.$current_date.'" ORDER BY from_date DESC  LIMIT 0,6');
         //DATE(from_date)<="'.$cur_date_check.'" AND DATE(to_date)>="'.$current_date.'"
         while(($row_event=mysqli_fetch_array($sql_section))!=false)
         {
           	     $event_title=$row_event[0]; 
        		 $from_date=$row_event[1];
        	     $event_time= date("d-m-Y H:i",strtotime($from_date));
        	     $tv_academic_event_id=$row_event[2];
        		  $event_type=$row_event[3];
        		  $event_department=$row_event[4];
        		  
        		  $dept_type_str='';
        		  	$g_e_department_list = explode(',', $event_department);
					if(sizeof($dept_array)>0) {
					foreach ($dept_array as $cid => $cname) {
					if (in_array($cid, $g_e_department_list) == true)
						$dept_type_str .=  $cname;
						
					}
				    }
				    if(sizeof($committee_type_array)>0){
					foreach ($committee_type_array as $cid => $cname) {
						if (in_array($cid, $g_e_department_list) == true)
							$dept_type_str .=  $cname ;
					}
				    }
				    $event_title = wordwrap($event_title, 35, "<br />\n");	
        		  
         echo '<tr>
          <td class="text-right" nowrap>'.$event_time.'</td>
           <td nowrap><span style="font-size:11px">'.$event_type_array[$event_type].'</span><br>
         <strong>'.$event_title.'</strong></td>
        
             </tr>';
          }
          echo '</tbody>
             </table>
              </div>
             </section>
           </div>
           </div>';

?>
                  </div>
                  
       <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog" style="width: 60%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" id="event_header"></h4>
                    </div>
                    <div class="modal-body" id="event_details">
                    </div>
                    <div class="modal-footer">
                       
                    </div>
                </div>
            </div>
        </div>             
                  
                  </form></aside></div>
          </section>
      </section>
      <!--main content end-->
  </section>
  <textarea id="marks_style_id" style="display:none;"><?PHP $style_txt="<style>.panel {height:auto!important;}.panel-body{height:auto!important;}</style>"; echo htmlentities($style_txt, ENT_QUOTES); ?></textarea>

  <?PHP   echo $basic_js_details_array['basic'] ?>
<script>

   function callWindow(e_type,e_id) {
            var event_type = e_type;
            var event_type_id = e_id;
           
            if (event_type !='') {
                $.ajax({
                    type: "GET",
                    url: "committee_dashboard_more.php?e_type="+event_type+"&e_type_id="+event_type_id+"&flag=1",
                    cache: false,
                    async: false,
                    success: function(rsponse) {
                var array_return = rsponse.split("^^^^^");
                document.getElementById('event_header').innerHTML = array_return[0];
                document.getElementById('event_details').innerHTML = array_return[1];
                                          }
                });
            } 
           
        }
    function callWindow2(e_id,e_date,e_type) {
            var event_type = e_type;
            var event_date = e_date;
            var event_type_id = e_id;
            
            if (event_type !='') {
                $.ajax({
                    type: "GET",
                    url: "committee_dashboard_more.php?e_type="+event_type+"&e_date="+event_date+"&e_type_id="+event_type_id+"&flag=2",
                    cache: false,
                    async: false,
                    success: function(rsponse) {
                var array_return = rsponse.split("^^^^^");
                document.getElementById('event_header').innerHTML = array_return[0];
                document.getElementById('event_details').innerHTML = array_return[1];
                                          }
                });
            } 
           
        }
        
</script>
  </body>
</html>
