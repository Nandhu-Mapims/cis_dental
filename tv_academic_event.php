<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$con_st=$con_st1=' style="display:none;"';
$call_ajax_data='';
if($_SERVER['REQUEST_METHOD']=='POST')
{
  $form_reset=$_POST['form_reset'];
  if($_SESSION['check_form_submit']!=$form_reset)
  {
	  $_SESSION['check_form_submit']=$form_reset;
	  if($_POST['Submit']=='Update')
	  { 
		 
		$ref_event_date=$_POST['ref_event_date'];
		$ge_id=$_POST['ge_id'];
		$g_event_id=$_POST['event_id'];
		$event_title=$_POST['event_title'];
		$event_type=$_POST['event_type'];
		$event_category=$_POST['event_category'];
		$from_date=$_POST['from_date'];
		$to_date=$_POST['to_date'];
    $event_decription=$_POST['event_decription'];
    $e_icampus=$_POST['e_icampus'];
    $e_ilocation=$_POST['e_ilocation'];
    $e_ocampus=$_POST['e_ocampus'];
    $e_olocation=$_POST['e_olocation'];
    $e_task=$_POST['e_task'];
    $hd_e_task=$_POST['hd_e_task'];
    $e_towner=$_POST['e_towner'];

		if($ref_event_date && is_numeric($ref_event_date))
		{
		  $call_ajax_data='callEventDetails(\''.$ref_event_date.'\')'; 
		  $con_st1='';
		  $f_event_date=date('Y-m-d',$ref_event_date);
		  
		
		  for($i=0;$i<sizeof($event_title);$i++)
		  {
			$f_event_title=addslashes($event_title[$i]);
			$f_event_type=addslashes($event_type[$i]);
			$f_event_category=addslashes($event_category[$i]);
			$f_event_category=($f_event_category?$f_event_category:1);
			$f_event_decription=addslashes($event_decription[$i]); 
      $f_eid=addslashes($g_event_id[$i]); 
      
      $f_icampus=addslashes($e_icampus[$i]); 
      $f_ilocation=addslashes($e_ilocation[$i]); 
      $f_ocampus=addslashes($e_ocampus[$i]); 
      $f_olocation=addslashes($e_olocation[$i]); 
      $f_task=addslashes($e_task[$i]); 
      $f_htask=addslashes($hd_e_task[$i]); 
      $f_towner=addslashes($e_towner[$i]); 
      $task_dt='';
      $task_updt_str='';
        if($f_htask!=$f_task){
            if($f_task==1){
                $task_dt=$a_user_dt;
            } 
            $task_updt_str='e_task_created="'.$task_dt.'", ';
        }


			$from_date_ref='';
			if($from_date[$i])
			$from_date_ref=date('Y-m-d H:i:s',strtotime($from_date[$i]));
			$to_date_ref='';
			if($to_date[$i])
			$to_date_ref=date('Y-m-d H:i:s',strtotime($to_date[$i]));
			$e_dept_id="dept_type_".$i;
			$e_dept_list=$_POST[$e_dept_id];
			$f_dept_list=addslashes(implode(',',$e_dept_list));
			$f_event_id=addslashes($ge_id[$i]);

            $f_approve = 0;
            $f_approve_dt='0000-00-00';
            if($f_task==1){
                $f_approve=1;
                $f_approve_dt=date('Y-m-d H:i:s',strtotime($from_date_ref));
            }

			  
			if($f_event_id=='' && $f_event_title)
			{
			    
			    
       
       	
				$sql="INSERT INTO tv_academic_event( event_date, event_id, title, from_date, to_date, e_category, e_type, e_department, e_description, e_icampus, e_ilocation, e_ocampus, e_olocation, e_towner, e_rowner,e_task, e_task_created, e_status, approved_date, created_dt, created_ip, created_by)
				VALUES ('$f_event_date', '$f_eid', '$f_event_title','$from_date_ref','$to_date_ref', '$f_event_category', '$f_event_type', '$f_dept_list','$f_event_decription', '$f_icampus', '$f_ilocation', '$f_ocampus', '$f_olocation', '$f_towner', '$f_towner', '$f_task', '$task_dt', '$f_approve', '$f_approve_dt', '$a_user_dt', '$a_user_ip', '$a_username')";
				$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
			}
			else if(is_numeric($f_event_id))
			{
			    $sql_check = 1; // mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id FROM  tv_academic_event  WHERE   del=1  AND id="'.$f_event_id.'" AND e_status!=1 ')); 
		        if($sql_check==1){
    				$sql = 'UPDATE tv_academic_event SET
    				title= "'.$f_event_title.'",
    				from_date= "'.$from_date_ref.'",
    				to_date= "'.$to_date_ref.'",
    				e_category= "'.$f_event_category.'",
    				e_type= "'.$f_event_type.'",
    				e_department= "'.$f_dept_list.'",
                    e_description= "'.$f_event_decription.'", 
                    e_icampus= "'.$f_icampus.'",
                    e_ilocation= "'.$f_ilocation.'",
                    e_ocampus= "'.$f_ocampus.'",
                    e_olocation= "'.$f_olocation.'",
                    e_towner= "'.$f_towner.'",
                    e_rowner= "'.$f_towner.'",
                    e_task = "'.$f_task.'",
                    '.$task_updt_str.'
                    e_status	= "'.$f_approve.'",
                    approved_date	= "'.$f_approve_dt.'",
    				del="1",
    				updated_dt= "'.$a_user_dt.'",
    				updated_ip= "'.$a_user_ip.'",
    				updated_by= "'.$a_username.'"
    				where id = "'.$f_event_id.'"';
    				$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
		        }
			}   
		  } 
		}  
	  if($result)
	  {
	  ////////////Update Log///////////////
	  $log_object=array($url_ref,'Update','Successful',$eid,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
	  insert_log($log_object);
	  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
	  }
	  else
	  {
	   ////////////Update Log///////////////
	  $log_object=array($url_ref,'Update','Unsuccessful',$eid,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
	  insert_log($log_object);
	  $report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong> Please try again...</div>';
	  } 
     }
     else if($_POST['delete']!=''){
		$ref_event_date=$_POST['ref_event_date'];
		$did=$_POST['delete'];
		if($ref_event_date && is_numeric($ref_event_date)){
		    
		  $call_ajax_data='callEventDetails(\''.$ref_event_date.'\')'; 
		  if($did && is_numeric($did)){
		    
		    $sql = 'UPDATE tv_academic_event SET
            del= "0",
            updated_dt= "'.$a_user_dt.'",
            updated_ip= "'.$a_user_ip.'",
            updated_by= "'.$a_username.'"
            where id = "'.$did.'" AND del=1';
            $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql); 
		  }
		    
		} 
		
		
	  if($result)
	  {
	  ////////////Update Log///////////////
	  $log_object=array($url_ref,'Update','Successful',$did,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
	  insert_log($log_object);
	  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Deleted...</div>';
	  }
	  else
	  {
	   ////////////Update Log///////////////
	  $log_object=array($url_ref,'Update','Unsuccessful',$eid,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
	  insert_log($log_object);
	  $report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong> Please try again...</div>';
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
if($con_st1!='')$con_st='';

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
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down']; ?>
      <style>
      ul.list-group{ margin-left: 15px; }
 ul.list-group li {
    list-style: decimal;
    padding: 0px;
    margin: 0px; 
    
          } 
  .calendar-day:hover{
     cursor:pointer;
     background-color:#f1dbb1;
       
   } 
   tr:hover{
     background-color:#fff!important;  
   }
.event_txt{ /*height:60px; overflow: hidden; white-space: nowrap;*/}
          #remarks_container{ display: none;}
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
     <div class="col-lg-12"><section class="panel">
          <div class="panel-body">

   <div class="form">

     <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post">
	 
      <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		  <div class="modal-dialog">
			  <div class="modal-content">
				  <div class="modal-header">
					  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					  <h4 class="modal-title">Event Description</h4>
				  </div>
				  <div class="modal-body">
				  <p id="subtask_title_id"></p>
				 <textarea id="elm2" name="elm2" class="form-control" style="height:200px;" ></textarea> 
				 <input type="hidden" id="subtask_description_id" name="subtask_description_id" /> 
				  </div>
				  <div class="modal-footer">  
					  <button class="btn btn-danger btn-lg btn-block" type="button" value="Update" name="Update" onClick="call_subtask_update()" >Update</button>
				  </div>
			  </div>
		  </div>
	  </div>
 
<div id="event_table_container" <?PHP echo $con_st ?>> 
         <?PHP 
         /* draws a calendar */
         function draw_calendar($month,$year,$bgcolor_array){

           /* draw table */
           $calendar = '<table cellpadding="3" cellspacing="0" border="0" class="table table-bordered">';

           /* table headings */
          // $headings = array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');
           $calendar.= '<thead><tr class="calendar-row" bgcolor="#F4F4F4"><th width="14.3%">Sunday</th>
           <th width="14.3%" height="35">Monday</th>
           <th width="14.3%">Tuesday</th>
           <th width="14.3%">Wednesday</th>
           <th width="14.3%">Thursday</th>
           <th width="14.3%">Friday</th>
           <th width="14.3%">Saturday</th>
           </tr></thead><tbody>';

           /* days and weeks vars now ... */
           $present_day = date('w',mktime(0,0,0,$month,1,$year));
           $days_in_month = date('t',mktime(0,0,0,$month,1,$year));
           $days_in_this_week = 1;
           $day_count = 0;

            /* row for week one */
           $calendar.= '<tr class="calendar-row">';

           //space for current day starts
           for($j = 0; $j < $present_day; $j++)
           {
             $calendar.= '<td class="calendar-day-np" height="100">&nbsp;</td>';
             $days_in_this_week=$days_in_this_week+1;
         }

           /* keep going with days.... */
           for($day_no = 1; $day_no <= $days_in_month; $day_no++)
           { 
                $cur_date = $year.'-'.$month.'-'.$day_no;

         	   $cur_date_check= date("Y-m-d",strtotime($cur_date));
         	   
         	    $calendar.= '<td class="calendar-day" '.$bgcolor_array[$day_no].'  onclick="callEventDetails(\''.strtotime($cur_date).'\')"  width="150" height="150">';
               /* add in the day number */
               $calendar.= '<div class="text-right" style="font-size:18px; font-weight:bold; padding:0px 5px;">'.str_pad($day_no,2,'0',STR_PAD_LEFT).'</div>';
               
			   $bgcolor='btn btn-success btn-sm hide-default';
			 
         	  
        		 $sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT title,e_status,e_task,ref_id,reschedule_date,id FROM  tv_academic_event  WHERE   del=1 AND DATE(from_date)<="'.$cur_date_check.'" AND DATE(to_date)>="'.$cur_date_check.'" ');
        		$txt_label='';
        		 while(($row_event=mysqli_fetch_array($sql_section))!=false)
                  {
        		 //$row_event=mysqli_fetch_array($sql_section);
        		 $holiday_list=$row_event[0]; 
        		 $status_list=$row_event[1]; 
        		 $task_list=$row_event[2]; 
        		 $status_complete_id=$row_event[3];
        		 $reschedule_date=$row_event[4];
        		 $tv_academic_event_id=$row_event[5];
        		 
        		 $sql_s=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT status FROM  t_task_allocation  WHERE del=1 AND id="'.$status_complete_id.'" ');
        		 $row_s=mysqli_fetch_array($sql_s);
        		 $status_complete=$row_s[0]; 
        		
        		  
        		 $areschedule_str='';
        		  if($reschedule_date!='0000-00-00') {
        	    $sql_reschedule='SELECT IF(A.from_date >=B.from_date, "Post","Pre") as Result FROM tv_academic_event AS A INNER JOIN tv_academic_event_log AS B ON A.id=B.tv_academic_event_id  WHERE A.del=1 AND  (A.id='.$tv_academic_event_id.' AND  A.ref_id='.$status_complete_id.') '; 
        	    $result_reschedule=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_reschedule); 
                $row_reschedule=mysqli_fetch_array($result_reschedule);
                $areschedule_prepost=$row_reschedule[0];
               
                $areschedule_str='<span style="background-color:red;color:white;padding:2px;font-size:9px">'.$areschedule_prepost.'</span>';

               
        		 }
        		 
        		 
		         if($status_complete=='Completed')
		         $status_color='style="color:#008000"';
		         else if($status_list=='1' && $task_list=='1')
                 $status_color='style="color:#FF8C00"';
                 else if($task_list=='1' && $status_list=='0')
                 $status_color='style="color:#0000FF"';
                 else if($task_list=='1' && $status_list=='2')
                 $status_color='style="color:red"';
                 else
                 $status_color='';
               
			   if($holiday_list)
			   {
			   $bgcolor='event_txt';
			   $txt_label.='<li '.$status_color.'>'.$areschedule_str.' '.$holiday_list.'</li>';
			   }
               }//while
 
             
              if($txt_label)
              $txt_label='<ul class="list-group">'.$txt_label.'</ul>';
              else
              $txt_label='<i class="icon-plus"></i> Add Event';

         	   $calendar.= '
         	   <div class="'.$bgcolor.'"  style="width:150px" >'.$txt_label.'</div>
         	   <p id="load_'.strtotime($cur_date).'" style="text-align:center; display:none;"><img src="img/loading.gif" width="20" /><br>Processing...</p>';

             $calendar.= '</td>';
             if(($present_day == 6) && ($day_count+1) !=($days_in_month))
         	{
               $calendar.= '</tr>';
               if(($day_count+1) !=$days_in_month)
         	  {
                 $calendar.= '<tr class="calendar-row">';
              }
               $present_day = -1;
               $days_in_this_week = 0;
             }
             $days_in_this_week++; $present_day++; $day_count++;
           }

           /* finish the rest of the days in the week */
           if($days_in_this_week < 8)
           {
             for($x = 1; $x <= (8 - $days_in_this_week); $x++)
         	{
               $calendar.= '<td class="calendar-day-np"  height="100">&nbsp;</td>';
            }
         }

           /* final row */
           $calendar.= '</tr>';


           /* end the table */
           $calendar.= '</tbody></table>';


           /* all done, return result */
           return $calendar;
         }
         function nextmonth($month,$year)
         {
             $f_month=($month !=12 ? $month + 1 : 1);
             $f_year=($month !=12 ? $year : $year + 1);
             $next_month = '<a href="?cal_month='.$f_month.'&cal_year='.$f_year.'">'.date('F Y',strtotime($f_year.'-'.$f_month.'-01')).' &gt;&gt;</a>';
             return $next_month;
         }
         /* "previous month"  */
         function prevmonth($month,$year)
         {
             $f_month=($month !=1 ? $month - 1 : 12);
             $f_year=($month !=1 ? $year : $year - 1);
             $previous_month = '<a href="?cal_month='.$f_month.'&cal_year='.$f_year.'">&lt;&lt; '.date('F Y',strtotime($f_year.'-'.$f_month.'-01')).'</a>';
             return $previous_month;
         }
         /* date settings */
         $cal_month =($_REQUEST['cal_month'] ? $_REQUEST['cal_month'] : date('m'));
         $cal_year = ($_REQUEST['cal_year'] ? $_REQUEST['cal_year'] : date('Y'));

         /* select month control */
         $select_month = '<select name="cal_month" id="cal_month" class="form-control" style="width:100px;" >';
         for($x = 1; $x <= 12; $x++) {
           $select_month.= '<option value="'.$x.'"'.($x !=$cal_month ? '' : ' selected="selected"').'>'.date('F',mktime(0,0,0,$x,1,$cal_year)).'</option>';

         }
         $select_month.='</select>';
         /* select year control */
         $academic_year_ref_temp=date('Y')+1;
         $select_year = '<select name="cal_year" id="cal_year" class="form-control"  style="width:80px;">';
         for($x = $academic_year_ref_temp; $x >= 2017; $x--) {
           $select_year.= '<option value="'.$x.'"'.($x !=$cal_year ? '' : ' selected="selected"').'>'.$x.'</option>';
         }
         $select_year.= '</select>';

         echo '
         <div class="form-group ">
         <div class="col-sm-1">'.$select_month.'</div>
         <div class="col-sm-1">'.$select_year.'</div>
         <div class="col-sm-6"><input type="submit" name="submit" value="Go" class="btn btn-sm btn-info"/>
         &nbsp;&nbsp; <span style="font-size:20px;color:#0000FF;">&#9632;</span>Task Created  <span style="font-size:20px;color:#FF8C00;">&#9632;</span> Task Approved <span style="font-size:20px;color:red">&#9632;</span> Task Rejected <span style="font-size:20px;color:#008000;">&#9632;</span> Task Completed <span style="background-color:red;color:white;padding:2px;font-size:9px">Pre/Post</span> Reschedule</div>
         <div class="col-sm-3 text-right">'.prevmonth($cal_month,$cal_year).' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.nextmonth($cal_month,$cal_year).'
         </div>
         </div> ';
 
         	
     
          $att_header=array();
          $att_header[0]='Event Report';
          $att_header[1]=date('F Y',strtotime($cal_year.'-'.$cal_month.'-01'));
          callPrintHeader($att_header,'');
     
		 
         

         echo '  <div class="form-group "><div class="col-sm-9" id="monthly_event_panel"><br>'. draw_calendar($cal_month,$cal_year,$bgcolor_array). '<br><div id="remarks_container"></div></div></div>
         
         
        ';
         ?>
</div>
<div id="event_data_container" <?PHP echo $con_st1 ?>>


</div>



     <?PHP   echo $report ?>
    </form>
      </div>
      </div>
      </section>
        </div>

  </aside>
  </div>
  </section>
  </section>
  <!--main content end-->
  </section>
  <span id="update_script">  </span>
<?PHP 
$sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  master_setup WHERE category="Event Type"  AND del!=0 ORDER BY category_order ASC');
$event_type_list='';
while(($row_section=mysqli_fetch_array($sql_section))!=false)
{
$s_id=$row_section['id'];
$category_name=$row_section['category_name'];
$category_sname=$row_section['category_sname'];
$event_type_list.="<option value='$s_id'>".stripslashes($category_name)."</option>";
}
echo '<textarea id="event_type_list" style="display:none;">'.htmlentities($event_type_list, ENT_QUOTES).'</textarea>';

$sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  master_setup WHERE category="Event Location"  AND del!=0 ORDER BY category_order ASC');
$event_location_list='';
while(($row_section=mysqli_fetch_array($sql_section))!=false)
{
$s_id=$row_section['id'];
$category_name=$row_section['category_name'];
$category_sname=$row_section['category_sname'];
$event_location_list.="<option value='$s_id'>".stripslashes($category_name)."</option>";
}
echo '<textarea id="event_location_list" style="display:none;">'.htmlentities($event_location_list, ENT_QUOTES).'</textarea>';

$sql_section='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
$dept_type_list='';
if(mysqli_num_rows($result_section)>0){
$dept_type_list = '<optgroup label="Department" >';
while(($row_section=mysqli_fetch_array($result_section))!=false)
{
	$s_id=$row_section['id'];
	$category_name=$row_section['name'];
	$category_name=stripslashes($category_name);
	$dept_type_list.="<option value='$s_id' >".$category_name."</option>";
}
$dept_type_list.='</optgroup>';
}
$sql_section = 'SELECT * FROM  t_committee WHERE   del=1 ORDER BY title ASC';
$result_section = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
$committee_type_array = array();
if(mysqli_num_rows($result_section)>0){
$dept_type_list .= '<optgroup label="Committee" >';
while (($row_section = mysqli_fetch_array($result_section)) != false) {
    $s_id = $row_section['id'];
    $category_name = $row_section['title'];
    $category_name = stripslashes($category_name);
    $committee_type_array['c_'.$s_id] = $category_name;
    $dept_type_list .= "<option value='c_".$s_id."' >" . $category_name . "</option>";
}
$dept_type_list.='</optgroup>';
}
echo '<textarea id="dept_type_list" style="display:none;">'.htmlentities($dept_type_list, ENT_QUOTES).'</textarea>';


$sql_section='SELECT * FROM  t_client_master WHERE del=1  ORDER BY client_name ASC';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
$event_cat_list='';
while(($row_section=mysqli_fetch_array($result_section))!=false)
{			
$c_id=$row_section['id']; 
$client_name=$row_section['client_name'];  
$event_cat_list.=" <option $bgcolor value='$c_id' >$client_name</option>";
} 
echo '<textarea id="event_cate_list" style="display:none;">'.htmlentities($event_cat_list, ENT_QUOTES).'</textarea>';
													
?>
   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['drop_down'].$basic_js_details_array['date_time_picker_1'].$basic_js_details_array['text_editor']; ?>
   <script src="tv_academic_event.js?v=4" type="text/javascript"></script> 
   
 <?PHP if($call_ajax_data) echo '<script>$(document).ready(function() {  '.$call_ajax_data.' });</script>'; ?>
   
  </body>
</html>
