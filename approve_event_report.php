<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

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
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'].$basic_style_details_array['drop_down']; ?>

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



      <div class="col-sm-9" >
        <?
          $from_date_ref=$_REQUEST['from_date'];
          $to_date_ref=$_REQUEST['to_date'];
          $status_ref=$_REQUEST['a_status'];
          $pstatus_ref=$_REQUEST['p_status'];
          $staffid_ref=$_REQUEST['a_staff'];
          if($status_ref=="")
          {
            $status_ref='1';
          }
          
          
        ?>
        

          <div class="row"><div class="col-sm-12 student_container2">
          <section class="panel">

            <header class="panel-heading">
            Filter
            </header>
          <div class="panel-body">
          <div class="form">
            <div class="form-group ">
             
            <label  class="control-label col-sm-1">
            Date
            </label>
            <div class="col-sm-2">
              <input name="from_date" type="text" class="form-control calendar" id="from_date"  value="<?PHP echo $from_date_ref ?>" placeholder="From Date" />
            </div>

            <div class="col-sm-2">
              <input name="to_date" type="text" class="form-control calendar" id="to_date"  value="<?PHP echo $to_date_ref ?>" placeholder="To Date"/>
            </div>
 
          <?
           $c1=$c2=$c3=$c4=$c5='';
           if($status_ref=='3')
           $c4=' checked ';
           else if($status_ref=='2')
           $c3=' checked ';
           else if($status_ref=='1')
           $c2=' checked ';
           else
           $c1=' checked ';
           
           
           if($pstatus_ref=='1')
            $c5=' checked ';
           else
             $c5='  ';
          ?>
          <label  class="control-label col-sm-1">
          Status
          </label>
            <div class="col-sm-6">
                 <label><input name="a_status" type="radio" id="a_status2" <?PHP echo $c2 ?>  value="1"  /> Approved</label>
              <label><input name="a_status" type="radio" id="a_status1" <?PHP echo $c1 ?>  value="0" /> Pending</label>
             
              <label><input name="a_status" type="radio" id="a_status3" <?PHP echo $c3 ?>  value="2" /> Rejected</label>
               <label><input name="a_status" type="radio" id="a_status4" <?PHP echo $c4 ?>  value="3" /> OnHold</label>
              <label style="display:none"><input name="p_status" type="checkbox" id="p_status" <?PHP echo $c5 ?>  value="1" /> ShowAll</label>
           &nbsp; &nbsp; &nbsp; <input type="submit" name="Submit" value="Search"   class="btn btn-info"  />
                <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111); ?>" />
              </div></div>
            <?

             $from_date=$from_date_ref;
             $to_date=$to_date_ref;
             $str_date_ref='';
            if($from_date!='')
            {
            $from_date=date('Y-m-d',strtotime($from_date));
            $str_date_ref="AND  event_date >='$from_date' ";
            }
            if($to_date!='')
            {
            $to_date=date('Y-m-d',strtotime($to_date));
            $str_date_ref.="AND  event_date  <='$to_date' ";
            } 

             if( $status_ref>=0 )
             {
            ?>
            <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
                               <div class="modal-dialog" style="width:800px !important">
                                   <div class="modal-content" >
                                       <div class="modal-header">
                                           <button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="approve_content_data.innerHTML='';">&times;</button>
                                           <h4 class="modal-title">Approve Report Print</h4>
                                       </div>
                                       <div class="modal-body" id="approve_content_data" >

                                       </div>
                                       
                                       <div class="modal-footer" >
                                           <button data-dismiss="modal" class="btn btn-primary" type="button" onclick="callPrintContent()"  style="line-height:2em;" >Print</button> 
                                        <button data-dismiss="modal" class="btn btn-default" type="button" onclick="approve_content_data.innerHTML='';"  style="line-height:2em;" >Close</button>
                                         
                                       </div>
                                   </div>
                               </div>
                           </div>
             <div class="form-group ">
 <div class="col-sm-12">
               <ul class="pagination pagination-sm pull-right">
            <?
            $current_date=date('Y-m-d');
            if($pstatus_ref=='1'){
             $str_show_ref=" ";    
            }else{
              $str_show_ref="AND from_date >= '$current_date'";
            }
        
            
             $sql_section_region="SELECT id FROM tv_academic_event where del=1  AND e_task=1 AND e_status='$status_ref' $str_show_ref $str_date_ref ORDER BY event_date ASC";
              $total_pages=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_region));
              $limit=20;
              $start=0;
              $page=$_REQUEST['page'];
              $news_link_details='a_status='.$status_ref.'&p_status='.$pstatus_ref.'&from_date='.$from_date_ref.'&to_date='.$to_date_ref.'&';
              $pagenation_details=call_pagenation($total_pages,$url,$page,$news_link_details,$limit);
              if($pagenation_details[1])
              $start=$pagenation_details[1];

            if(($start+$limit)>$total_pages)
            $current_count=$total_pages;
            else
            $current_count=($start+$limit);
            if($total_pages>0)
            echo 'Showing '.($start+1).' to '.($current_count).' of '.$total_pages.' entries';
            else
            echo 'Showing 0 to 0 of 0 entries';
                            ?>
            </ul> 
             </div>
             </div>

             <div class="form-group ">
               <div class="col-sm-12">
            <div class="col-sm-12" id="form_details_panel">
               <?
            $att_header=array();
             $att_header[0]=$search_label.' Event Report';
             $att_header[1]=$str_label_ref;
             callPrintHeader($att_header);

               $s_no=1;
                $sql_fee="SELECT * FROM tv_academic_event where del=1 AND e_task=1 AND e_status='$status_ref' $str_show_ref $str_date_ref ORDER BY event_date ASC LIMIT  $start , $limit";
               $result_fee=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_fee);
               if(mysqli_num_rows($result_fee)>0)
               {
               echo '
               		 <table cellpadding="0" cellspacing="0" border="0" width="100%"  class="table table-bordered" >
               		 <thead>
               		 <tr bgcolor="#CCCCCC">
               		 <th width="10%">E.ID</th>
               		 <th width="25%">Title</th>
                     <th width="25%">Department</th>
               		 <th width="15%">Schedule</th>
               		 <th width="15%">Status</th>
               		 <th width="10%"></th>
                   </tr></thead> ';
                   
                $sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  master_setup WHERE category="Event Type"  AND del!=0 ORDER BY category_order ASC');
                $event_type_list=array();
                while(($row_section=mysqli_fetch_array($sql_section))!=false)
                {
                $s_id=$row_section['id'];
                $category_name=$row_section['category_name']; 
                $event_type_list[$s_id]=stripslashes($category_name);
                } 
                $sql_section='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
                $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
                $dept_type_list=array();
                while(($row_section=mysqli_fetch_array($result_section))!=false)
                {
                $s_id=$row_section['id'];
                $category_name=$row_section['name'];
                $dept_type_list[$s_id]=stripslashes($category_name); 
                }  
                $sql_section='SELECT * FROM  t_client_master WHERE del=1  ORDER BY client_name ASC';
                $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
                $event_cat_list=array();
                while(($row_section=mysqli_fetch_array($result_section))!=false)
                {			
                $c_id=$row_section['id']; 
                $client_name=$row_section['client_name'];  
                $event_cat_list[$c_id]=stripslashes($client_name); 
                }  


echo '<textarea id="event_location_list" style="display:none;">'.htmlentities($event_location_list, ENT_QUOTES).'</textarea>';

                   
                   
               $job_category_array=array();
               $counter=0;
               $status_name_array=array('Pending','Approved','Rejected','OnHold');
               while(( $row_fee=mysqli_fetch_array($result_fee))!=false)
               {
               $r_id=$row_fee['id'];
               $event_id=$row_fee['event_id'];
               $event_date=$row_fee['event_date'];
               $e_title=$row_fee['title'];
               $e_from_date=$row_fee['from_date'];
               $e_to_date=$row_fee['to_date'];
               $e_category=$row_fee['e_category'];
               $e_type=$row_fee['e_type'];
               $e_department=explode(',',$row_fee['e_department']);
               $l_status=$row_fee['e_status']; 
			   $e_description = $row_fee['e_description'];
			   $e_icampus = $row_fee['e_icampus'];
			   $e_ilocation = $row_fee['e_ilocation'];
			   $e_ocampus = $row_fee['e_ocampus'];
			   $e_olocation = $row_fee['e_olocation'];
			   $e_towner = $row_fee['e_towner'];
			   $e_rowner = $row_fee['e_rowner'];
			   $e_task = $row_fee['e_task'];
			   $e_task_created = $row_fee['e_task_created'];
			   $e_reason = $row_fee['e_reason'];
			   $e_created_dt = $row_fee['created_dt'];
			   $e_approved_date=$row_fee['approved_date'];
               $e_title=stripslashes($e_title); 
			   $e_description = stripslashes($e_description);
			   $e_olocation = stripslashes($e_olocation);
               
                    $dept_str='';
                   foreach($e_department as $deptid){
                       if($dept_type_list[$deptid])
                       $dept_str.=$dept_type_list[$deptid].', ';
                   }
                   $dept_str=substr($dept_str,0,-2);
                   
               $sql_cat='SELECT * FROM  t_client_master WHERE del=1  AND id ="'.$e_category.'" ';
                $result_cat=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_cat); 
                $row_cat=mysqli_fetch_array($result_cat);
                $c_id=$row_cat['id']; 
                $client_name=$row_cat['client_name'];  
               
                
             
             $sql_ltype=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  master_setup WHERE category="Event Location"  AND del!=0 AND id="'.$e_ilocation.'"');
    	        $row_ltype=mysqli_fetch_array($sql_ltype);
                $ltype_name=$row_ltype['category_name'];      
         
               $date_str='';
               $current_date=date('Y-m-d');
              $c_from_date=date('d-m-y',strtotime($e_from_date));
              $c_to_date=date('d-m-y',strtotime($e_to_date));
              
             if($c_from_date!=$c_to_date){
               if($e_from_date!='0000-00-00 00:00:00' && $e_from_date) 
                 $date_str=date('d M Y h:i a',strtotime($e_from_date));
               if($e_to_date!='0000-00-00 00:00:00' && $e_to_date) 
                 $date_str.=($date_str?' - ':'').date('d M Y h:i a',strtotime($e_to_date)); 
             }else{
                if($e_from_date!='0000-00-00 00:00:00' && $e_from_date) 
                 $date_str=date('d M Y h:i a',strtotime($e_from_date)); 
                if($e_to_date!='0000-00-00 00:00:00' && $e_to_date) 
                 $date_str.=($date_str?' - ':'').date('h:i a',strtotime($e_to_date)); 
             }
             
               if($event_date && $event_date!='0000-00-00')
                   $event_date=date('d M Y',strtotime($event_date));
               else
                   $event_date='';
                   
            if($e_created_dt && $e_created_dt!='0000-00-00 00:00:00')
                   $e_created_dt=date('d M Y h:i a',strtotime($e_created_dt));
            else
                   $e_created_dt='';
                   
           if($e_task_created && $e_task_created!='0000-00-00 00:00:00')
                   $e_task_created=date('d M Y h:i a',strtotime($e_task_created));
            else
                   $e_task_created='';
                   
            if($e_approved_date && $e_approved_date!='0000-00-00 00:00:00')
	  	$e_approved_date=date('d M Y h:i a',strtotime($e_approved_date));
		else 
		$e_approved_date='';

              $current_date_cal=date('d-m-Y');


			
				//	$e_department_list = explode(',', $e_department);
					$dept_type_str = '';
					foreach ($dept_type_list as $cid => $cname) {
						if (in_array($cid, $e_department) == true)
							$dept_type_str .= '<option value="' . $cid . '" selected >' . $cname . '</option>';
						else
							$dept_type_str .= '<option value="' . $cid . '" >' . $cname . '</option>';
					}
	
					$st_list=getDeptStaff($e_department);
					
					$event_staff_str = '';
					foreach ($st_list['array'] as $cid => $cname) {
						if ($cid == $e_towner)
						$event_staff_str= $cname;
					}
					
					$request_staff_str = '';
					foreach ($st_list['array'] as $cid => $cname) {
						if ($cid == $e_rowner)
						$request_staff_str= $cname;
					}


					if ($e_from_date && $e_from_date !='0000-00-00 00:00:00')
						$e_from_date = date('d M Y h:i a', strtotime($e_from_date));
					else
						$e_from_date = '';
					if ($e_to_date && $e_to_date !='0000-00-00 00:00:00')
						$e_to_date = date('d M Y h:i a', strtotime($e_to_date));
					else
						$e_to_date = '';
                  

  
                $c1=$c2=$c3=$c4='';
                 if($l_status=='3')
                $c4=' checked ';
                else if($l_status=='2')
                $c3=' checked ';
                else if($l_status=='1')
                $c2=' checked ';
                else
                $c1=' checked ';
                
            ////////////////////////Task Allocation    
                
       $sql_section='SELECT id, task_name, task_id, start_date, target_date, priority, staff_id, agenda,created_dt, created_by, ref_id FROM  t_task_allocation WHERE del=1 AND ref_id="'.$r_id.'" '; 
       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
	   $row_section=mysqli_fetch_array($result_section); 
	   $task_name=$row_section['task_name'];
	   $task_id=$row_section['task_id'];
	   $task_start_date=$row_section['start_date'];
	   $task_target_date=$row_section['target_date'];
	   $task_priority=$row_section['priority'];
	   $staff_id=$row_section['staff_id'];
	   $task_agenda=$row_section['agenda'];
	   $task_allocation_id=$row_section['id'];
	   
	   $t_created_dt=$row_section['created_dt'];
	   $t_created_by=$row_section['created_by'];
	   $t_ref_id=$row_section['ref_id'];
	   
	    if($task_start_date && $task_start_date!='0000-00-00 00:00:00')
	  	$task_start_date=date('d M Y h:i a',strtotime($task_start_date));
		else 
		$task_start_date='';
		
		if($task_target_date && $task_target_date!='0000-00-00 00:00:00')
	  	$task_target_date=date('d M Y h:i a',strtotime($task_target_date));
		else 
		$task_target_date='';
		
	
		
		 	 if($t_created_dt && $t_created_dt!='0000-00-00 00:00:00')
	  	$t_created_dt=date('d M Y h:i a',strtotime($t_created_dt));
		else 
		$t_created_dt='';
		
		$task_name=addslashes($task_name);
		$task_id=addslashes($task_id); 
		$task_priority=addslashes($task_priority);
		$task_agenda=addslashes($task_agenda);
		$emp_list=explode(',',$staff_id);  
                
          // $employee_list_details[$member_id]=$member_name;     
          
          		 $sub_staff_name='';
	 for($s=0;$s<sizeof($emp_list); $s++)
     {
     	$sql_section_s=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT staff_name FROM  staff_profile_tb WHERE del=1 AND staff_id="'.$emp_list[$s].'"');
                $row_section_s=mysqli_fetch_array($sql_section_s);
                $sub_staff_name.=$row_section_s['staff_name'].', ';
             
     }
  $sub_staff_name=substr($sub_staff_name,0,-2);
                

   $approve_html=' <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" viewBox="0 0 550 235" xml:space="preserve">
<defs>
</defs>
<rect x="0" y="0" width="100%" height="100%" fill="rgba(255,255,255,1)"></rect>
<g transform="matrix(0.64 0 0 0.94 431.27 170.97)" id="path__156016085236003s7okvazv"  >
<path style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(236,236,236); fill-rule: nonzero; opacity: 1;"  transform=" translate(-175.5, -72)" d="M 0 0 L 351 0 L 351 144 L 0 144 L 0 0 Z" stroke-linecap="round" />
</g>
<g transform="matrix(0.84 0 0 0.94 151.87 171.03)" id="path__15601608523600e5dny0ekg"  >
<path style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(238,238,238); fill-rule: nonzero; opacity: 1;"  transform=" translate(-175.5, -72)" d="M 0 0 L 351 0 L 351 144 L 0 144 L 0 0 Z" stroke-linecap="round" />
</g>
<g transform="matrix(1 0 0 1 274.35 38)" id="path__15601608523600n5u8trt2d"  >
<path style="stroke: rgb(0,0,0); stroke-width: 2; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-opacity: 0; fill-rule: nonzero; opacity: 1;"  transform=" translate(-271, 0)" d="M 0 0 L 542 0 L 542 0 L 0 0 L 0 0 Z" stroke-linecap="round" />
</g>
<g transform="matrix(1.64 0 0 1.64 183.74 73.47)" style="" id="textbox__156016085236007nu4fskoq"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-103.5" y="-9.04" width="207.01" height="18.08"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 2; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-103.5" y="5.03" lheight="18.08" >'.$e_title.'</tspan></text>
</g>
<g transform="matrix(1 0 0 1 275.85 94.5)" id="path__15601608523600fmpjhzkqh"  >
<path style="stroke: rgb(0,0,0); stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-opacity: 0; fill-rule: nonzero; opacity: 1;"  transform=" translate(-271, 0)" d="M 0 0 L 542 0 L 542 0 L 0 0 L 0 0 Z" stroke-linecap="round" />
</g>
<g transform="matrix(0.88 0 0 0.88 75.74 25.17)" style="" id="textbox__15601608523600vzi5wrlwl"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-69.97" y="-6.78" width="139.93" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-69.97" y="3.77" lheight="13.56" >'.$dept_str.'</tspan></text>
</g>
<g transform="matrix(0.88 0 0 0.88 308.41 25.65)" style="" id="textbox__15601608523600sz0ydzur1"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-90.11" y="-6.78" width="180.21" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-90.11" y="3.77" lheight="13.56" >'.$date_str.'</tspan></text>
</g>
<g transform="matrix(1.43 0 0 1.43 513.82 25.75)" style="" id="textbox__15601608523600apocov2cv"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-20.29" y="-6.78" width="40.58" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-20.29" y="3.77" lheight="13.56" >'.$task_id.'</tspan></text>
</g>
<g transform="matrix(0.88 0 0 0.88 108.84 119.09)" style="" id="textbox__156016085236003879lxxii"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-111.69" y="-6.78" width="223.38" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-111.69" y="3.77" lheight="13.56" style="white-space: pre; ">Task Owner : '.$request_staff_str.'</tspan></text>
</g>
<g transform="matrix(0.88 0 0 0.88 108.84 155.09)" style="" id="textbox__15601608523600h0ixouydh"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-111.69" y="-6.78" width="223.38" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-111.69" y="3.77" lheight="13.56" style="white-space: pre; ">Request Date :  '.$e_task_created.'</tspan></text>
</g>
<g transform="matrix(0.88 0 0 0.88 147.3 206.09)" style="" id="textbox__15601608523600og8b47ksb"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-155.4" y="-6.78" width="310.8" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-155.4" y="3.77" lheight="13.56" >Assigned Process Owner : '.$event_staff_str.'</tspan></text>
</g>
<g transform="matrix(0.88 0 0 0.88 147.84 226.09)" style="" id="textbox__15601608523600deeg4wa73"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-156.01" y="-6.78" width="312.02" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-156.01" y="3.77" lheight="13.56" style="white-space: pre; ">Principal '.$status_name_array[$l_status].' on :  '.$e_approved_date.'</tspan></text>
</g>
<g transform="matrix(0.88 0 0 0.88 439.87 120.09)" style="" id="textbox__15601608523600w2fqlsowr"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-111.69" y="-6.78" width="223.38" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-111.69" y="3.77" lheight="13.56" style="white-space: pre; ">Initiated Date :  '.$t_created_dt.'</tspan></text>
</g>
<g transform="matrix(0.88 0 0 0.88 439.87 136.09)" style="" id="textbox__15601608523600qtnciyn5d"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-111.69" y="-6.78" width="223.38" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-111.69" y="3.77" lheight="13.56" >Start Date :'.$task_start_date.'</tspan></text>
</g>
<g transform="matrix(0.88 0 0 0.88 108.84 136.09)" style="" id="textbox__15601608523600oun14owy4"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-111.69" y="-6.78" width="223.38" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-111.69" y="3.77" lheight="13.56" style="white-space: pre; ">Request ID :  '.$r_id.'</tspan></text>
</g>
<g transform="matrix(-0.01 -2.21 2.21 -0.01 319.87 163.46)" style="" id="textbox__15601608523600i3t26919e"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-24.84" y="-6.78" width="49.67" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-24.84" y="3.77" lheight="13.56" >PROCESS</tspan></text>
</g>
<g transform="matrix(0.88 0 0 0.88 439.87 154.09)" style="" id="textbox__15601608523600re3v6ck50"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-111.69" y="-6.78" width="223.38" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-111.69" y="3.77" lheight="13.56" >End Date : '.$task_target_date.'</tspan></text>
</g>
<g transform="matrix(0.88 0 0 0.88 60.37 52.71)" style="" id="textbox__156016085236008g5furcs0"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-52.06" y="-6.78" width="104.13" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-52.06" y="3.77" lheight="13.56" >'.$ltype_name.' ' .$e_olocation.'</tspan></text>
</g>
<g transform="matrix(1 0 0 1 129.85 165)" id="path__156016085236008gsftw5qc"  >
<path style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(238,238,238); fill-rule: nonzero; opacity: 1;"  transform=" translate(-116, -3.5)" d="M 0 0 L 232 0 L 232 7 L 0 7 L 0 0 Z" stroke-linecap="round" />
</g>
<g transform="matrix(1 0 0 1 149.85 168)" id="path__15601608523600l49u2dnoh"  >
<path style="stroke: rgb(139,139,139); stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-opacity: 0; fill-rule: nonzero; opacity: 1;"  transform=" translate(-138, -0.5)" d="M 0 0 L 276 0 L 276 1 L 0 1 L 0 0 Z" stroke-linecap="round" />
</g>
<g transform="matrix(0.88 0 0 0.88 145.84 187.09)" style="" id="textbox__15601608523600sceju3w1n"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-153.74" y="-6.78" width="307.48" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-153.74" y="3.77" lheight="13.56" >Category : ' . $client_name . '</tspan></text>
</g>

</svg><div style="width:100%;"><table width="100%" class="table table-bordered-bottom" id="mySampleTable" cellspacing="0" cellpadding="5" border="0" style="border-bottom:1px solid #CCCCCC;font-size:14px;">
  <tr>
  <td height="25" style="padding:20px;"><strong>Team Members :</strong> '.$sub_staff_name.'</td>
</tr></table>';

 $sql_section='SELECT id,task_id,sub_task_name,start_date,target_date, staff_id,sub_task_id,sub_task_details, created_dt, created_by, task_type, report_type,staff_participant FROM t_task_sub_allocation WHERE del=1 AND task_id="'.$task_allocation_id.'" ORDER BY id ASC '; 

      $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
	  $row_count= mysqli_num_rows($result_section);
	  $counter_s=0;
	  if( $row_count>0){
		  while(($row_section=mysqli_fetch_array($result_section))!=false)
	   {
	        $sub_id=$row_section['id'];
			 $sub_tid=$row_section['task_id'];
			$sub_task_name=$row_section['sub_task_name'];
			$sub_start_date=$row_section['start_date'];
			$sub_end_date=$row_section['target_date'];
	        $sub_staff_id=$row_section['staff_id'];
	        $sub_staff_part=$row_section['staff_participant'];
	        $sub_task_id=$row_section['sub_task_id'];
	        $sub_task_details=$row_section['sub_task_details'];
            $sub_task_type=$row_section['task_type'];
            $sub_report_type=$row_section['report_type'];
		    $t_created_dt=$row_section['created_dt'];
		    $t_created_by=$row_section['created_by'];
			$sub_task_details=stripslashes($sub_task_details);
			if($sub_start_date && $sub_start_date!='0000-00-00 00:00:00')
			$sub_start_date=date('d M Y h:i a',strtotime($sub_start_date));
			else 
			$sub_start_date='';
			
			if($sub_end_date && $sub_end_date!='0000-00-00 00:00:00')
			$sub_end_date=date('d M Y h:i a',strtotime($sub_end_date));
			else 
			$sub_end_date='';
		 	
			$sub_task_name=addslashes($sub_task_name); 
			$sub_employee_list=array();
			$sub_employee_list=explode(',',$sub_staff_id);
			$sub_employee_part_list=array();
			$sub_employee_part_list=explode(',',$sub_staff_part);
			
			   $sql_ttype=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT title  FROM  t_task_type WHERE del=1 AND  t_type="worktype" AND id="'.$sub_task_type.'"');
    	        $row_ttype=mysqli_fetch_array($sql_ttype);
                $ttype_name=$row_ttype['title'];
                
                $sql_rtype=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT title  FROM  t_task_type WHERE del=1 AND  t_type="report" AND id="'.$sub_report_type.'"');
    	        $row_rtype=mysqli_fetch_array($sql_rtype);
                $rtype_name=$row_rtype['title'];
                
              $date_str_s='';
              
              $c_from_date=date('d-m-y',strtotime($sub_start_date));
              $c_to_date=date('d-m-y',strtotime($sub_end_date));
              
             if($c_from_date!=$c_to_date){
               if($sub_start_date!='0000-00-00 00:00:00' && $sub_start_date) 
                 $date_str_s=date('d M Y h:i a',strtotime($sub_start_date));
               if($sub_end_date!='0000-00-00 00:00:00' && $sub_end_date) 
                 $date_str_s.=($date_str_s?' - ':'').date('d M Y h:i a',strtotime($sub_end_date)); 
             }else{
                if($sub_start_date!='0000-00-00 00:00:00' && $sub_start_date) 
                 $date_str_s=date('d M Y h:i a',strtotime($sub_start_date)); 
                if($sub_end_date!='0000-00-00 00:00:00' && $sub_end_date) 
                 $date_str_s.=($date_str_s?' - ':'').date('h:i a',strtotime($sub_end_date)); 
             }
		
		$f_event_date=$date_str_s;
	

  
   $sub_assigned_staff_name='';
	 for($q=0;$q<sizeof($sub_employee_list); $q++)
     {
     	$sql_section_q=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT staff_name FROM  staff_profile_tb WHERE del=1 AND staff_id="'.$sub_employee_list[$q].'"');
                $row_section_q=mysqli_fetch_array($sql_section_q);
                $sub_assigned_staff_name.=$row_section_q['staff_name'].', ';
             
     }
  $sub_assigned_staff_name=substr($sub_assigned_staff_name,0,-2);
  
     $sub_part_staff_name='';
	 for($q=0;$q<sizeof($sub_employee_part_list); $q++)
     {
     	$sql_section_p=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT staff_name FROM  staff_profile_tb WHERE del=1 AND staff_id="'.$sub_employee_part_list[$q].'"');
                $row_section_p=mysqli_fetch_array($sql_section_p);
                $sub_part_staff_name.=$row_section_p['staff_name'].', ';
             
     }
  $sub_part_staff_name=substr($sub_part_staff_name,0,-2);

$approve_html.='<div style="float:left;width:300px;padding:10px;"><table width="280" class="table table-bordered-bottom" id="mySampleTable" cellspacing="0" cellpadding="5" border="0" style="border-bottom:1px solid #CCCCCC;font-size:12px;">
  <tr>
  <td height="25" >'.$sub_task_id.'</td>
</tr>
    <tr>
      <td height="25"><strong style="font-size:18px">'.$ttype_name.'</strong></td>
    </tr>
    <tr>
      <td height="25">'.$f_event_date.'</td>
    </tr>
    <tr>
      <td height="25"><strong>Assigned Head : </strong>'.$sub_assigned_staff_name.'</td>
    </tr>   
    <tr>
      <td height="25"><strong>Team Members : </strong>'.$sub_part_staff_name.'</td>
    </tr>
	 <tr>
      <td height="25"><strong>Report Submit : </strong>'.$rtype_name.'</td>
    </tr>
</table>
</div>

';
   $counter_s++;
}
}
$approve_html.='</div>';


            //   $approve_content_data.='<textarea id="approve_count_'.$counter.'" style="display:none;">'.htmlentities($approve_html, ENT_QUOTES).'</textarea>';
 $approve_content_data.='
               <div id="approve_count_'.$counter.'" style="display:none;">'.$approve_html.'</div>';

               echo  '
                <tr >
                <td height="35">'.$event_id.'</td>
                <td><strong>'.$e_title.'</strong><br>
                '.$event_cat_list[$e_category].' | '.$event_type_list[$e_type].' | Created at '.$event_date.'</td>
                <td>'.$dept_str.' </td>
               	<td>'.$date_str.'</td>
               	<td>'.$status_name_array[$l_status].'</td>
               	<td><button type="button" class="btn btn-sm btn-danger padding_8" title="Trash"   onClick="callPrintContent(\'approve_count_'.$counter.'\',\'\',\'\')" > Print</button></td>
                </tr>';
               $counter++;
               }
               echo '</table>';
             }
             else {
               echo "<p class='text-danger'> No data found...</p>";
             }


               ?>
            </div>
            </div>
            </div>
            <?PHP }
            else { ?>
            </div>
            <?PHP } ?>
            <div class="form-group ">
            <div class="col-sm-12">
            <div  class="text-center">
             <?PHP echo  $pagenation_details[0]; ?>
                       </div>
           </div>
</div>

          </div>
    </div>
          </section>
          </div></div>
        </div>


            <div class="col-sm-3">

            
              <section class="panel">
           
             
              <header class="panel-heading">
               Report
              </header>
              <div class="panel-body">
              <div class="col-sm-12">
              <div class="form">
              <div class="form-group">
                <table cellpadding="0" cellspacing="0" border="0" width="100%"  class="table table-bordered" >
                    <tr><td>Status</td><td>Overall</td><td>This Week</td><td>This Month</td></tr>
                
                  <?
                      $current_date=date('Y-m-d');
                   $sql_o_report=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT e_status, count(e_status) FROM tv_academic_event WHERE del=1 AND from_date >= '$current_date' AND e_task=1 GROUP BY e_status order by e_status ASC");
                   $status_o_array=array();
                   $total_o_req=0;
                   while(($row_o_report=mysqli_fetch_array($sql_o_report))!=false)
                   {
                     $status_o_id=$row_o_report[0];
                     $status_o_count=$row_o_report[1];
                     $status_o_array[$status_o_id]=$status_o_count;
                     $total_o_req+=$status_o_count;
                   }
                   
                   
                   $week7days = date('Y-m-d', strtotime('+7 days'));
                  
                    $sql_w_report=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT e_status, count(e_status) FROM tv_academic_event WHERE del=1 AND e_task=1 AND (from_date >= '$current_date' AND from_date  <= '$week7days') GROUP BY e_status order by e_status ASC");
                    
                   $status_w_array=array();
                   $total_w_req=0;
                   while(($row_w_report=mysqli_fetch_array($sql_w_report))!=false)
                   {
                     $status_w_id=$row_w_report[0];
                     $status_w_count=$row_w_report[1];
                     $status_w_array[$status_w_id]=$status_w_count;
                     $total_w_req+=$status_w_count;
                   }
                   
                    $monthdays = date('Y-m-d', strtotime('+1 month'));
                  
                      $sql_m_report=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT e_status, count(e_status) FROM tv_academic_event WHERE del=1 AND e_task=1 AND (from_date >= '$current_date' AND from_date  <= '$monthdays')  GROUP BY e_status order by e_status ASC");
                   $status_m_array=array();
                   $total_m_req=0;
                   while(($row_m_report=mysqli_fetch_array($sql_m_report))!=false)
                   {
                     $status_m_id=$row_m_report[0];
                     $status_m_count=$row_m_report[1];
                     $status_m_array[$status_m_id]=$status_m_count;
                     $total_m_req+=$status_m_count;
                   }
                   echo '
                   <tr><td>Requested</td><td>'.$total_o_req.'</td><td>'.$total_w_req.'</td><td>'.$total_m_req.'</td></tr>
                   <tr><td>Approved</td><td>'.($status_o_array[1]+0).'</td><td>'.($status_w_array[1]+0).'</td><td>'.($status_m_array[1]+0).'</td></tr>
                   <tr><td>Pending</td><td>'.($status_o_array[0]+0).'</td><td>'.($status_w_array[0]+0).'</td><td>'.($status_m_array[0]+0).'</td></tr>
                   <tr><td>Rejected</td><td>'.($status_o_array[2]+0).'</td><td>'.($status_w_array[2]+0).'</td><td>'.($status_m_array[2]+0).'</td></tr>
                    <tr><td>OnHold</td><td>'.($status_o_array[3]+0).'</td><td>'.($status_w_array[3]+0).'</td><td>'.($status_m_array[3]+0).'</td></tr>';

                  ?>

              </table>
              </div>
              </div>
              </div>
              </div>
              
                   <header class="panel-heading">
              Last Approved
              </header>
              <div class="panel-body">
              <div class="col-sm-12">
              <div class="form">


              <div class="form-group" >

                <table cellpadding="0" cellspacing="0" border="0" width="100%"  class="table table-bordered" >
                  <?
               
                $sql_report=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT event_id,title,from_date,to_date,e_department,updated_dt  FROM tv_academic_event WHERE del=1 AND e_status = '1'  AND e_task=1  order by updated_dt DESC LIMIT 2");
               
                while(($row_fee=mysqli_fetch_array($sql_report))!=false)
                   {  
               $event_id=$row_fee['event_id'];
               $event_date=$row_fee['event_date'];
               $e_title=$row_fee['title'];
               $e_from_date=$row_fee['from_date'];
               $e_to_date=$row_fee['to_date'];
               $e_updated_dt=$row_fee['updated_dt'];
               $e_department=explode(',',$row_fee['e_department']);
                  $dept_str='';
                   foreach($e_department as $deptid){
                       if($dept_type_list[$deptid])
                       $dept_str.=$dept_type_list[$deptid].', ';
                   }
                   $dept_str=substr($dept_str,0,-2);
                   
                  
               $current_date=date('Y-m-d');  
                $date_str='';
              
              $c_from_date=date('d-m-y',strtotime($e_from_date));
              $c_to_date=date('d-m-y',strtotime($e_to_date));
              
             if($c_from_date!=$c_to_date){
               if($e_from_date!='0000-00-00 00:00:00' && $e_from_date) 
                 $date_str=date('d-m-y h:i a',strtotime($e_from_date));
               if($e_to_date!='0000-00-00 00:00:00' && $e_to_date) 
                 $date_str.=($date_str?' - ':'').date('d-m-y h:i a',strtotime($e_to_date)); 
             }else{
                if($e_from_date!='0000-00-00 00:00:00' && $e_from_date) 
                 $date_str=date('d-m-y h:i a',strtotime($e_from_date)); 
                if($e_to_date!='0000-00-00 00:00:00' && $e_to_date) 
                 $date_str.=($date_str?' - ':'').date('h:i a',strtotime($e_to_date)); 
             }
                      
                $adate_str='';
              
               if($e_updated_dt!='0000-00-00 00:00:00' && $e_updated_dt) 
                 $adate_str=date('d-m-y h:i a',strtotime($e_updated_dt));
              
                 
                  
                   echo '
                   <tr><td>'.$event_id.' | '.$dept_str.'</br><strong>'.$e_title.'</strong><br>Event On: '.$date_str.'</br>Approved On: '.$adate_str.'</td></tr>';
}
                  ?>

              </table>
              </div>

              </div>
              </div>
              </div>
              
              </section>
            </div>
  </form>
  <?PHP echo $approve_content_data ?>
  </aside>
  </div>
  </section>
  </section>
  <!--main content end-->
  </section>
  <span id="update_script">  </span> <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'].$basic_js_details_array['drop_down'].$basic_js_details_array['date_time_picker_1'];
  
  
  
  
 function getDeptStaff($dpt_list){ 
	$staff_id_array=array();
	$staff_mobile_array=array();
	$staff_id_str='';

	$dept_search='';
	foreach($dpt_list as $dept_id){
			$dept_id=trim($dept_id);
			if($dept_id){
					$dept_search.=" department='$dept_id' OR";
			}  
		}
			$to_dtstr=date('Y-m-d');
			if($dept_search){
					$dept_search=" AND (".substr($dept_search,0,-2).")";
					
					$sql_stf=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT(staff_id) FROM staff_designation_tb WHERE del=1 AND from_date<='$to_dtstr' AND 
					(to_date>='$to_dtstr' OR  to_date='0000-00-00') $dept_search ORDER BY from_date DESC");
					while(($row_stf=mysqli_fetch_array($sql_stf))!=false)
					{
							$staff_id_search.=" id='".$row_stf[0]."' OR";
					}
					if($staff_id_search){
							$staff_id_search=" AND (".substr($staff_id_search,0,-2).")";
							$result_staff=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, staff_id, staff_title, staff_initial, staff_name,mobile_1 FROM  staff_profile_tb WHERE del=1 AND (releaving_date > DATE(NOW()) OR releaving_date="0000-00-00")  '.$staff_id_search.'  ORDER BY staff_id ASC');	
							
        			while(($row_staff=mysqli_fetch_array($result_staff))!=false)
							{			 
								$st_id=$row_staff[0];
								$st_name=$row_staff[1].' - '.stripslashes(trim($row_staff[2].' '.$row_staff[3].' '.$row_staff[4]));
                                $st_mobile=$row_staff[5];
                                
								$staff_id_str.="<option value='$st_id'>$st_name</option>";
								$staff_id_array[$st_id]=$st_name;
								$staff_mobile_array[$st_id]=$st_mobile;
							}
					} 
			}  
			return array('array' => $staff_id_array, 'list' => $staff_id_str, 'mobile' => $staff_mobile_array);
		
} 
  
  
  ?>
   <script>

   function getStaffList(){
     
	var dept_list=$("#dept_type").val();
	if(dept_list.length>0){	
		$('#towner_con').html('<select name="e_towner" id="e_towner"   class="form-control"  style="width:180px;"><option value="">--Task Owner--</option> </select>');

		$.ajax({
				url: 'tv_aevent_more.php?flag=2',
				type: 'POST',
				data: {
						dept: dept_list 
				},
				success: function (response_text) {
						var obj = JSON.parse(response_text);
						var staff_list='';
						if (obj[0] == 1) {
									staff_list=obj[1];  
						} 
						$('#towner_con').html('<select name="e_towner" id="e_towner"   class="form-control" style="width:180px;" ><option value="">--Task Owner--</option> '+staff_list+'</select>');
				}
		});
	}
	else{
		$('#towner_con').html('<select name="e_towner" id="e_towner"   class="form-control"  style="width:180px;"><option value="">--Task Owner--</option> </select>');
	}
}
   


   setDatepicker("#from_date","#to_date");
//$('#dept_type').multipleSelect({ filter: true });



function setDateTimepicker(frange,trange)
{
//var revent_dt = document.getElementById("revent_dt").value;
	var revent_dt=$("#revent_dt").val();
$( frange ).datetimepicker( "remove" );
$( trange ).datetimepicker( "remove" );

var frval=$(frange).val();
var trval=$(trange).val();
if(trval)
{
$(frange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0,  startView: 2, startDate: "'"+revent_dt+"'", endDate: "'"+trval+"'", forceParse: 0 });
}
else{
$(frange ).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startDate: "'"+revent_dt+"'", startView: 2, forceParse: 0  });
}
if(frval)
{
$(trange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0,  startView: 2, startDate: "'"+frval+"'", forceParse: 0  });
}
else {
$( trange ).datetimepicker({ format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 2, startDate: "'"+revent_dt+"'", forceParse: 0   });
}


$(frange+", "+trange).change(function(){
var frval=$(frange).val();
var trval=$(trange).val();
if(trval)
{
$( frange ).datetimepicker( "remove" );
$(frange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 2, forceParse: 0, startDate: "'"+revent_dt+"'", endDate: "'"+trval+"'" });
}
if(frval)
{
$( trange ).datetimepicker( "remove" );
$(trange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 2, forceParse: 0, startDate: "'"+frval+"'"  });
}
});
}
function callApprove(appid)
{
 $("#approve_content_data").html($("#"+appid).val());
   $("#myModal2").modal("show");
setDateTimepicker("#e_from_date","#e_to_date");
$('.multiple_check').multipleSelect(); 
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
startDate: "'"+frval+"'"  });
}
else {
  $( trange ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0   });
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
startDate: "'"+frval+"'"  });
}
});

}


   </script>

  </body>
</html>
