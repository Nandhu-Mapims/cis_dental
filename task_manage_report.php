<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$edit_row_id='';
$ref_t_type='worktype';
$show_budget_task=1;



    $ref_task_id=$_REQUEST['id'];
    if($ref_task_id)
    $show_budget_task=0;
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
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down'].$basic_style_details_array['date_picker']; ?>
 	<style>


@media print 
{
    @page {
      size: A4; /* DIN A4 standard, Europe */
      margin:0;
        @bottom-center {
            counter-increment: page;
            content: "Page " counter(page) "/" counter(pages);
            margin-bottom: 1cm;
        }
    }
    html, body {
        width: 210mm;
        /* height: 297mm; */
        height: 282mm;
        font-size: 11px;
        background: #FFF;
        overflow:visible;
    }
    body {
        padding-top:15mm;
    }
}

.table.nopadding tbody > tr > td  {
    padding: 3px; 
}

.report_con .row { display: -ms-flex; display: -webkit-flex; display: flex; 
  flex-wrap: wrap;}
.report_con .ft-mtask { height:95%; }
	</style>
	</head>
  <body>
  <section id="container" class=""> 
      <?PHP  require('header.php'); ?>  
         <?PHP  require('sidebar.php'); ?>       
      <section id="main-content">
          <section class=" wrapper">
		     <?PHP  echo $breadcrumb_details ;	?>			 
              <div class="row">
	  	 <?PHP 			  
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.'<aside class="profile-info col-lg-9">';
			  else
			  echo '<aside class="profile-info container col-lg-12">';
			   ?>			  
                  <div class="col-lg-12">
<section >
<div class="row">
<form class="cmxform form-horizontal tasi-form" id="signupForm" method="post"   > 

  <div class="row">
            <section class="panel">  
                    <div class="panel-body"> 
                    
                    <?PHP 
                        $search_event_status=$_POST['search_event_status'];
                        $search_task_status=$_POST['search_task_status'];
                        $search_category_status=$_POST['search_category_status'];
                        
                         $search_category=$_POST['search_category'];
                         $from_date_ref=$_POST['from_date'];
                         $to_date_ref=$_POST['to_date'];
                       
                        $sel_eopt=array();
                        $sel_topt=array();
                        if($search_event_status==2) $sel_eopt[3]='selected';
                        else if($search_event_status==3){  $sel_eopt[2]='selected';  }
                        else if($search_event_status=='all') $sel_eopt[0]='selected';
                        else { $sel_eopt[1]='selected'; $search_event_status=1; } 
                         
                        if($search_task_status=='Not Yet Started') $sel_topt[5]='selected';
                        else if($search_task_status=='Cancelled') $sel_topt[4]='selected';
                        else if($search_task_status=='Onhold') $sel_topt[3]='selected';
                        else if($search_task_status=='Completed') $sel_topt[2]='selected';
                        else if($search_task_status=='all') $sel_topt[0]='selected';
                        else { $sel_topt[1]='selected'; $search_task_status='Open'; } 
                         
                        
                    ?>
                    
                         
                            <div class="col-sm-3">
       <label  class="control-label col-sm-4">   From Date</label> <input name="from_date" type="text" class="form-control calendar" id="from_date"  value="<?PHP echo $from_date_ref ?>" /></div>
        <div class="col-sm-3">
      <label  class="control-label col-sm-4">   To Date</label> <input name="to_date" type="text" class="form-control calendar" id="to_date"  value="<?PHP echo $to_date_ref ?>" />  </div>
             <label  class="control-label col-sm-1">Department</label>
        <div class="col-sm-3">
          <select name="search_category[]" id="search_category" multiple class="form-control"  required>
          <?
          $sql_student="SELECT id,name FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC";
          $result_student=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_student);
          while(($rows_student=mysqli_fetch_array($result_student))!=false)
          {
          $class_course_id=$rows_student[0];
          $class_course_ref=$rows_student[1];
          if(in_array($class_course_id,$search_category)==true)
          echo "<option value='".$class_course_id."' selected>".$class_course_ref."</option>";
          else
          echo "<option value='".$class_course_id."' >".$class_course_ref."</option>";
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
            <div class="panel-body"> 
             
              <div class="col-sm-1">Event Status</div>
                       <div class="col-sm-2"><select class="form-control" name="search_event_status">
                           <option value="all" <?PHP echo $sel_eopt[0] ?>>All</option>
                           <option value="1" <?PHP echo $sel_eopt[1] ?>>Approved</option>
                           <option value="3" <?PHP echo $sel_eopt[2] ?>>Pending</option>
                           <option value="2" <?PHP echo $sel_eopt[3] ?>>Reject</option> 
                       </select></div>
                       <div class="col-sm-1">Task Status</div>
                       <div class="col-sm-2"><select class="form-control" name="search_task_status">
                           <option value="all" <?PHP echo $sel_topt[0] ?>>All</option>
                           <option value="Open" <?PHP echo $sel_topt[1] ?>>Open</option>
                           <option value="Completed" <?PHP echo $sel_topt[2] ?>>Completed</option>
                           <option value="Onhold" <?PHP echo $sel_topt[3] ?>>Onhold</option>
                           <option value="Cancelled" <?PHP echo $sel_topt[4] ?>>Cancelled</option>
                           <option value="Not Yet Started" <?PHP echo $sel_topt[5] ?>>Not Yet Started</option> 
                           </select></div>
                           
                             <div class="col-sm-1">Event Type</div>
                       <div class="col-sm-2"><select class="form-control" name="search_category_status">
                           <option value="0"  <?PHP ($_POST["search_category_status"]==0?'selected':'') ?>>All</option>
                <?PHP 
                $sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  master_setup WHERE category="Event Type"  AND del!=0 ORDER BY category_order ASC');
                $event_type_list=array();
                while(($row_section=mysqli_fetch_array($sql_section))!=false)
                {
                $s_id=$row_section['id'];
                $category_name=$row_section['category_name']; 
                $event_type_list[$s_id]=stripslashes($category_name);
                if($s_id==$search_category_status){
                 echo  '<option value="'.$s_id.'" selected>'.$event_type_list[$s_id].'</option>';
               
                }
                else 
                {
                 echo  '<option value="'.$s_id.'" >'.$event_type_list[$s_id].'</option>';
               
                }
                } ?>
                </select></div>
                       <div class="col-sm-2"><button type="submit" class="btn btn-primary" >Go</button></div>
                       
                    </div> 
            </section>
        </div>
        
        
           <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
                               <div class="modal-dialog" style="width:800px !important">
                                   <div class="modal-content" >
                                       <div class="modal-header">
                                           <button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="approve_content_data.innerHTML='';">&times;</button>
                                           <h4 class="modal-title">Manage Task Print</h4>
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
                           <div class="report_con">
<div class="row">
 <?PHP 	  
 
 $sql_chapter='SELECT id, title, t_order FROM  t_doc_type WHERE del=1 ORDER BY t_order ASC';
$result_chapter=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_chapter);  
$doc_categroy_array=array();
while(($row_chapter=mysqli_fetch_array($result_chapter))!=false)
{			
	$u_id=$row_chapter['id']; 
	$title=$row_chapter['title'];
	$t_order=$row_chapter['t_order'];
	$doc_categroy_array[$u_id]=stripslashes($title); 
} 

$sql_section='SELECT * FROM  master_setup WHERE category="Committee Designation"  AND del=1 ORDER BY category_order ASC';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
$comm_designation_array=array();
while(($row_section=mysqli_fetch_array($result_section))!=false)
{
    $s_id=$row_section['id'];
    $category_name=$row_section['category_name'];
    $category_name=stripslashes($category_name); 
    $comm_designation_array[$s_id]=$category_name;
}

$sql_search="SELECT * FROM staff_profile_tb WHERE del=1   ORDER BY staff_id ASC";
$result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_search); 
$comm_staff_name_array=array();
while(($row_search=mysqli_fetch_array($result_search))!=false)
{
    $st_id=$row_search['id'];
    $staff_id=$row_search['staff_id'];
    $staff_name=$row_search['staff_name'];
    $staff_initial=$row_search['staff_initial'];
    $staff_title=$row_search['staff_title'];
    
    $st_id=stripslashes($st_id);
    $staff_id=stripslashes($staff_id);
    $staff_name=stripslashes($staff_name);
    $staff_initial=stripslashes($staff_initial);
    $staff_title=stripslashes($staff_title);
    $staff_name=$staff_id.' - '.trim($staff_title.' '.$staff_name.' '.$staff_initial);  
    $comm_staff_name_array[$st_id]=$staff_name; 
}

$sql='SELECT * FROM  t_committee WHERE del=1 ORDER BY title ASC';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql); 
$comm_committee_list=array();
while(($rows=mysqli_fetch_array($result))!=false)
{
    $p_id = $rows['id'];
    $p_title= $rows['title']; 
    $p_title=stripslashes($p_title); 
    $comm_committee_list[$p_id]=$p_title;
}
            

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


                $budget_str='';
                $budget_array=array();
                $sql_b=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, title FROM  t_budget_expenses WHERE del=1 ORDER BY t_order ASC'); 
                while(($row_b=mysqli_fetch_array($sql_b))!=false)
                {			
                $bb_id=$row_b['id']; 
                $bb_title=$row_b['title']; 
                $budget_array[$bb_id]=$bb_title;
                }    
		  $status_name_array=array('Pending','Approved','Rejected','OnHold');											
	  $task_counter=0;	$areschedule_str='';
	  $row_count=0;
	  if($_POST["search_category_status"]!=0){
	      $search_string='AND e_type="'.$_POST["search_category_status"].'"';}
	      else{$search_string='';}
	      
	      $search_input_list='';
          for($i=0;$i<sizeof($search_category);$i++)
          {
          $search_category[$i]=trim($search_category[$i]);
          if($search_category[$i]!='')
          $search_input_list.= ' (e_department="'.$search_category[$i].'" OR e_department="%,'.$search_category[$i].',%" OR e_department="%,'.$search_category[$i].'" OR e_department="'.$search_category[$i].',%") OR';
          }
          if($search_input_list){
          $search_input_list=substr($search_input_list,0,-2);
          $search_input_list=" AND ( $search_input_list ) ";
          }   
	      
	        $to_date_ref1=date('Y-m-d',strtotime($to_date_ref));
            $from_date_ref1=date('Y-m-d',strtotime($from_date_ref));
            $search_date='';
            if($from_date_ref && $to_date_ref)
            {
              $search_date=' AND ((from_date>="'.$from_date_ref1.'") AND (from_date<="'.$to_date_ref1.'"))';  
            }else if($from_date_ref)
            {
             $search_date=' AND from_date>="'.$from_date_ref1.'" ';
            }
            
	  $dept_auth_str=committeeAuthentication('e_department',  'c_');
                
	  $sql_section='SELECT * FROM tv_academic_event where del=1 AND e_task=1  '.$search_string.$dept_auth_str.$search_input_list.$search_date.' ORDER BY event_date DESC ';  
	  //echo $sql_section;
	  $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
      $row_count= mysqli_num_rows($result_section); 
          if($row_count>0){  
              while(($row_fee=mysqli_fetch_array($result_section))!=false)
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
               $ftask_cattendees = $row_fee['e_department'];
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
			   $e_updated_dt = $row_fee['updated_dt'];
			   $areschedule_date=$row_fee['reschedule_date'];
               $e_title=stripslashes($e_title); 
			   $e_description = stripslashes($e_description);
			   $e_olocation = stripslashes($e_olocation);
			   
			   
                $sql_ltype = mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT sub_category FROM  master_setup WHERE category="Event Type"  AND del=1 AND id="' . $e_type . '"')); 
                if($sql_ltype['sub_category'])
                $f_sevent_list = explode(',',strtolower($sql_ltype['sub_category']));
                else
                $f_sevent_list=explode(',',strtolower("Participants,Sponsors,Budget,To-Do List,Circular,Chief Guest,Agenda,Meeting Agenda,Minutes of Meeting,Media Content,Gallery,Resources,Status,Event Logo,Attendance"));
                
    
        	
                $sql_ltype=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  master_setup WHERE category="Event Location"  AND del!=0 AND id="'.$e_ilocation.'"');
    	        $row_ltype=mysqli_fetch_array($sql_ltype);
                $ltype_name=$row_ltype['category_name'];  
                
                $venue = $ltype_name.' '.$e_olocation;
               
            /*************Reschedule ******************/
        		$reschedule_str='';
        	
        		 if($areschedule_date!='0000-00-00') {
        	    $sql_reschedule='SELECT IF(A.from_date >=B.from_date, "Post","Pre") as Result FROM tv_academic_event AS A INNER JOIN tv_academic_event_log AS B ON A.id=B.tv_academic_event_id  WHERE A.del=1 AND  A.id='.$r_id.' '; 
                $result_reschedule=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_reschedule);  
                $row_reschedule=mysqli_fetch_array($result_reschedule);
                $areschedule_prepost=$row_reschedule[0];
                $reschedule_str=$areschedule_prepost.'-Reschedule';
                
                  $sql_resch=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  tv_academic_event_log WHERE  del!=0 AND tv_academic_event_id='.$r_id.' ');
    	          $row_resch=mysqli_fetch_array($sql_resch);
                  $resch_from_date=$row_resch['from_date'];
                  $resch_to_date=$row_resch['to_date']; 
                  
                    $rc_from_date=date('d-m-y',strtotime($resch_from_date));
                    $rc_to_date=date('d-m-y',strtotime($resch_to_date));
              $before_date_str='';
               if($rc_from_date!=$rc_to_date){
               if($resch_from_date!='0000-00-00 00:00:00' && $resch_from_date) 
                 $before_date_str=date('d M Y h:i a',strtotime($resch_from_date));
               if($resch_to_date!='0000-00-00 00:00:00' && $resch_to_date) 
                 $before_date_str.=($before_date_str?' - ':'').date('d M Y h:i a',strtotime($resch_to_date)); 
             }else{
                if($resch_from_date!='0000-00-00 00:00:00' && $resch_from_date) 
                 $before_date_str=date('d M Y h:i a',strtotime($resch_from_date)); 
                if($resch_to_date!='0000-00-00 00:00:00' && $resch_to_date) 
                 $before_date_str.=($before_date_str?' - ':'').date('h:i a',strtotime($resch_to_date)); 
             }
                
        		 }else{
        	      $reschedule_str='Schedule';
        		 }
               /*******************/
              
               
                    $sql_section_count='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
                $result_section_count=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_count);
                $deppt_count=mysqli_num_rows($result_section_count);
                $departmen_section_count= sizeof($e_department);
               
                    $dept_str='';
                    if($deppt_count!=$departmen_section_count){
                   foreach($e_department as $deptid){
                       
                       if($dept_type_list[$deptid])
                       $dept_str.=$dept_type_list[$deptid].', ';
                       else if(substr($deptid,0,2)=='c_' &&  $comm_committee_list[substr($deptid,2)])
                       $dept_str.=$comm_committee_list[substr($deptid,2)].', ';
                       
                   }
                   $dept_str=substr($dept_str,0,-2);
                    }else{
                      $dept_str='All Departments';  
                    }
                   
                $sql_cat='SELECT * FROM  t_client_master WHERE del=1  AND id ="'.$e_category.'" ';
                $result_cat=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_cat); 
                $row_cat=mysqli_fetch_array($result_cat);
                $c_id=$row_cat['id']; 
                $client_name=$row_cat['client_name'];  
           
         
               $date_str='';
               $current_date=date('Y-m-d');
              $c_from_date=date('d-m-y',strtotime($e_from_date));
              $c_to_date=date('d-m-y',strtotime($e_to_date));
              
             if($c_from_date!=$c_to_date){
               if($e_from_date!='0000-00-00 00:00:00' && $e_from_date) 
                 $date_str=date('d M Y',strtotime($e_from_date));
               if($e_to_date!='0000-00-00 00:00:00' && $e_to_date) 
                 $date_str.=($date_str?' - ':'').date('d M Y',strtotime($e_to_date)); 
             }else{
                if($e_from_date!='0000-00-00 00:00:00' && $e_from_date) 
                 $date_str=date('d M Y',strtotime($e_from_date)); 
               /* if($e_to_date!='0000-00-00 00:00:00' && $e_to_date) 
                 $date_str.=($date_str?' - ':'').date('h:i a',strtotime($e_to_date)); */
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
                  
  
        		
        		
        		 ////////////////////////Task Allocation  ///////////////  
         $row_count_process= 0;       
       $sql_section1='SELECT * FROM  t_task_allocation WHERE del=1 AND ref_id="'.$r_id.'" '; 
       $result_section1=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section1);
       $row_count_process= mysqli_num_rows($result_section1);
	   $row_section1=mysqli_fetch_array($result_section1); 
	   $task_id_ref=$row_section1['id'];
	   $task_name=$row_section1['task_name'];
	   $task_id=$row_section1['task_id'];
	   $task_start_date=$row_section1['start_date'];
	   $task_target_date=$row_section1['target_date'];
	   $task_priority=$row_section1['priority'];
	   $staff_id=$row_section1['staff_id'];
	   $task_agenda=$row_section1['agenda'];
	   $task_allocation_id=$row_section1['id'];
	   $t_created_dt=$row_section1['created_dt'];
	   $t_created_by=$row_section1['created_by'];
	   $t_ref_id=$row_section1['ref_id'];
	   $t_circular_notes=$row_section1['circular_notes'];
	   $t_circular_agenda=$row_section1['circular_agenda'];
	   $t_circular_copyto=$row_section1['circular_copyto'];
	   $t_circular_created=$row_section1['circular_created'];
	   $t_minutes_meeting=$row_section1['minutes_meeting'];
	   $t_minutes_created=$row_section1['minutes_created'];
       $t_minutes_attach=$row_section1['minutes_attach'];
	   $task_status=$row_section1['status'];
	   $task_status_date=$row_section1['closed_date'];
       $ftask_committee = $row_section1['t_committee'];
       $ftask_attendees = $row_section1['t_attendees'];
	   $circular_copyto_list=explode(',',$t_circular_copyto); 
	   $t_minutes_meeting=stripslashes($t_minutes_meeting);
	   
	   $p_task = mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT minutes_meeting, start_date FROM  t_task_allocation WHERE del=1 AND task_name="' . $task_name . '" AND  id!="'.$task_id_ref.'" AND start_date<"'.$task_start_date.'"  ORDER BY start_date DESC LIMIT 0,1'));
        $p_minutes_meeting =$p_task[0]; 
        $p_minutes_meeting_dt=(($p_task[1]!='0000-00-00' && $p_task[1])?' ('.date('d-m-Y',strtotime($p_task[1])).') ': '');
        if($p_minutes_meeting){
            $t_minutes_meeting.='<br><h3>Review Meeting '.$p_minutes_meeting_dt.'</h3>
                   ' . $p_minutes_meeting .' ';
        } 
        $minutes_attach_str='';
        $web_gallery_list = explode(',', $t_minutes_attach); 
        $acounter=0;
        for ($w = 0; $w < sizeof($web_gallery_list); $w++) {
            if(trim($web_gallery_list[$w])){
                $fname=$web_gallery_list[$w];
                $furl=ADMIN_PATH.'/files/task_document/'.$fname; 
                $minutes_attach_str .= 'Attachment '.(++$acounter).':  <a href="' . $furl . '" target="_blank"> '.substr($fname,9).' </a>  <br>';
            }
        } 
        if($minutes_attach_str){ 
            $t_minutes_meeting.='<br><h3>Attachment</h3>
                   ' . $minutes_attach_str .' ';
        }
	    $sql_media='SELECT * FROM  t_task_allocation_media WHERE del=1 AND t_task_allocation_id="'.$task_allocation_id.'" ';
	    $result_media=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_media);
        $row_count_media= mysqli_num_rows($result_media);
        $row_media=mysqli_fetch_array($result_media); 
	    $t_web_content=$row_media['web_content'];
	    $t_web_gallery=$row_media['web_gallery'];
	    $t_web_facebook=$row_media['web_facebook'];
	    $t_web_twitter=$row_media['web_twitter'];
	    $t_web_instagram=$row_media['web_instagram'];
	    $t_web_youtube=$row_media['web_youtube'];
	    $t_web_created_dt=$row_media['created_dt'];
	    $t_web_content=stripslashes($t_web_content);

        /*************** Attendance ********************/
        $fcommittee_details=''; 
        if(($ftask_committee || $ftask_cattendees) && in_array('attendance',$f_sevent_list)==true){
       
        $comm_task_date=date('Y-m-d',strtotime($task_target_date));    
        $committee_list=explode(',',$ftask_cattendees);
        $dcommittee_list=explode(',',$ftask_committee);           
        $attendees_list=explode(',',$ftask_attendees);
        $com_str='';
        foreach($committee_list as $cid){ 
            if(substr($cid,0,2)=='c_' ) 
                $com_str.=" committee_id='".substr($cid,2)."' OR";    
        } 
        $com_str1=array();
        foreach($dcommittee_list as $cid){
            if($cid)
            $com_str1[]=$cid;
        } 
       // $com_att_str='';
       // foreach($attendees_list as $cid){
       //     $com_att_str.=" id='$cid' OR";
        //} 
        $fcommittee_details='';
        if($com_str){
            $com_str= " AND (".substr($com_str,0,-2).") ";
            //if($com_att_str)
            //$com_str.= " AND (".substr($com_att_str,0,-2).") ";
             
             
            $sql_search="SELECT * FROM t_committee_member WHERE del=1   AND from_date<='$comm_task_date' AND (to_date>='$comm_task_date' OR  to_date='0000-00-00') $com_str  ORDER BY committee_id ASC, s_order ASC";  
            $result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_search);
            $p_committee_id='';
            $btop='border_top ';
            $bleft='border_left ';
            if(mysqli_num_rows($result_search)>0){
            
            $scount=0;
            while(($row_search=mysqli_fetch_array($result_search))!=false)
            {
                 $e_id=$row_search['id'];
                 $e_committee_id=$row_search['committee_id'];
                 $e_staff_id=$row_search['staff_id'];
                 $e_designation=$row_search['designation']; 
                 $e_sorder=$row_search['s_order'];
                 
                 if($p_committee_id=='' || $p_committee_id!=$e_committee_id){
                     $p_committee_id=$e_committee_id;
                     $fcommittee_details.='</tr>
                     <tr><td colspan="6" height="40" bgcolor="#EEE" class="'.$btop.'border_left border_right border_bottom">  
                     <h4>'.$comm_committee_list[$e_committee_id].'</h4>
                     </td></tr><tr>';
                     $scount=0;
                     $btop='';
                 }
                 $staff_name=$comm_staff_name_array[$e_staff_id]; 
                 $staff_designation=$comm_designation_array[$e_designation];
                 if($staff_name){ 
                 $scount++;       
                 $fcommittee_details.=' 
                     <td height="30" width="30" class="'.$bleft.'border_right border_bottom"><img src="'.(in_array('c_'.$e_id,$attendees_list)==true?'img/check.png':'img/uncheck.png').'" width="16" /></td> 
                     <td width="280" class="border_right border_bottom" >'.$staff_name.'<br><small>'.$staff_designation.'</small></td>'; 
                     $bleft='';
                if($scount%3==0){ $fcommittee_details.='</tr><tr>'; $bleft='border_left '; }
                 }
            }
            } 
        }
        if(sizeof($com_str1)>0){
           // $com_str1= " AND (".substr($com_str1,0,-2).") ";
            //if($com_att_str)
            //$com_str.= " AND (".substr($com_att_str,0,-2).") ";
            
            $fcommittee_details.='</tr>
                 <tr><td colspan="6" height="40" bgcolor="#EEE" class="'.$btop.'border_left border_right border_bottom">  
                 <h4>Staff</h4>
                 </td></tr><tr>';
             $btop='';
             $bleft='border_left ';
             
             $scount=0;
             foreach($com_str1 as $sid){
                 $staff_name=$comm_staff_name_array[$sid];  
                 if($staff_name){
                    $scount++;
                    $fcommittee_details.=' 
                     <td height="30" width="30" class="'.$bleft.'border_right border_bottom"><img src="'.(in_array($sid,$attendees_list)==true?'img/check.png':'img/uncheck.png').'" width="16" /></td> 
                     <td  width="280" class="border_right border_bottom">'.$staff_name.'</td>   '; 
                     $bleft='';
                    if($scount%3==0){ $fcommittee_details.='</tr><tr>'; $bleft='border_left '; }
                 }
                 
             }        
              
        }
        
        if($fcommittee_details){
            
         
 
 
                $fcommittee_details='
                <div class="div_a4"><table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table><table  class="table_1" >
                <tr>
                <td class="title_2">
                '.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
                </tr>
                <tr>
                  <td class="title_1">Attendance</td>
                </tr>
                </table>
                <div class="pbody" >
                <table class="table table-bordered" cellpadding="0" cellspacing="0"><tr>'.
                $fcommittee_details.'</tr></table></div></div>'; 
            }
            
    } 
    

      	/************ Outside status ********************/
        	   $status_str='';
        	   $e_status_check=$l_status;
        	   $t_status_check=$task_status;
        	    $c_status_check=$e_type;
        		if($l_status==1 ){
        		    $areschedule_str='<span style="background-color:#0f460f;color:white;padding:5px;">Approved</span>';
        		   if($task_status && $t_ref_id ){
        		       if($task_status=="Open")
        		       $areschedule_str.='<span style="background-color:#26be5e;color:white;padding:5px;">'.$task_status.'</span> ';   
        		       else
        		        $areschedule_str.='<span style="background-color:#dc293b;color:white;padding:5px;">'.$task_status.'</span> ';   
        		   } else{
        		       $areschedule_str.='<span style="background-color:#36cbde;color:white;padding:5px;">Process not yet started</span> ';
        		       $t_status_check='Not Yet Started';
        		   }
        		    $status_str=' Approved On: '.date('d M Y h:i a',strtotime($e_approved_date));
        		 }else if($l_status==0) {        	   
                  $areschedule_str='<span style="background-color:#eeb528;color:white;padding:5px;">Pending</span>';
                  $status_str='Waiting From: '.date('d M Y h:i a',strtotime(e_task_created));
                  $e_status_check=3;
        		 }else if($l_status==2){
        		  $areschedule_str='<span style="background-color:red;color:white;padding:5px;">Rejected</span>';
        		  $status_str='Rejected On: '.date('d M Y h:i a',strtotime($e_updated_dt));
        		}
$view_flag=0;

if($search_event_status=='all' || $search_event_status==$e_status_check){
    if($search_task_status=='all' || $search_task_status==$t_status_check){
         if($search_category_status==0 || $search_category_status==$e_type){
    $view_flag=1;
         }
    }
}
         
if($view_flag==1){
 
	    $count_copy_to_str='';	 
// $copy_to_str='<ol>';   
	$copy_to_str='';				  
$sql_section3='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';	
$result_section3=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section3);
  while(($row_section3=mysqli_fetch_array($result_section3))!=false)
    {
    $c_id=$row_section3['id'];
    $category_name=$row_section3['name'];
    $category_name=stripslashes($category_name); 
    $dept_type_list[$c_id]=$category_name; 
	if(in_array($c_id,$circular_copyto_list)==true)
	{
	//$copy_to_str.='<li>'.$category_name.'</li>';
	$copy_to_str.=$category_name.', ';
	$count_copy_to_str=1;
	}
    }  
   $copy_to_str=substr($copy_to_str,0,-2);
// $copy_to_str.='</ol>';   
	   
	   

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
              
         $sub_staff_name='';
	 for($s=0;$s<sizeof($emp_list); $s++)
     {
     	$sql_section_s=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT staff_name FROM  staff_profile_tb WHERE del=1 AND staff_id="'.$emp_list[$s].'"');
                $row_section_s=mysqli_fetch_array($sql_section_s);
                $sub_staff_name.=$row_section_s['staff_name'].', ';
             
     }
  $sub_staff_name=substr($sub_staff_name,0,-2);
                

$approve_html=' <table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" viewBox="0 0 550 235" xml:space="preserve">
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
<g transform="matrix(1 0 0 1 116.74 73.47)" style="" id="textbox__156016085236007nu4fskoq"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-103.5" y="-9.04" width="207.01" height="18.08"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="14" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 2; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-103.5" y="5.03" lheight="18.08" >'.$e_title.'</tspan></text>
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
<g transform="matrix(0.88 0 0 0.88 444.57 68.17)" style="" id="Copy__156378609583468n4qnhke3"  >
		<rect opacity="0" fill="rgb(0,0,0)" x="-54.98" y="-6.78" width="109.96" height="13.56"></rect>
		<text xml:space="preserve" font-family="fonts_124" font-size="18" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 5; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-dashoffset: 0; stroke-linejoin: miter; stroke-miterlimit: 4; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-54.98" y="3.77" lheight="13.56" >To-Do List</tspan></text>
</g>
</svg><div style="width:100%;"><table width="100%" class="table table-bordered-bottom" id="mySampleTable" cellspacing="0" cellpadding="5" border="0" style="font-family: Arial, Helvetica, sans-serif;font-size: 14px;line-height: 20px;border-bottom:1px solid #808080;">
  <tr>
  <td height="25" style="padding:20px;"><strong>Team Members :</strong> '.$sub_staff_name.'</td>
</tr></table>';

      $row_count_s=0;
      $sql_section_s='SELECT id,task_id,sub_task_name,start_date,target_date, staff_id,sub_task_id,sub_task_details, created_dt, created_by, task_type, report_type,staff_participant FROM t_task_sub_allocation WHERE del=1 AND task_id="'.$task_allocation_id.'" ORDER BY id ASC '; 
      $result_section_s=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_s);
	  $row_count_s= mysqli_num_rows($result_section_s);
	  $counter_s=0;
	  if( $row_count_s>0){
		  while(($row_section_s=mysqli_fetch_array($result_section_s))!=false)
	   {
	        $sub_id=$row_section_s['id'];
			$sub_tid=$row_section_s['task_id'];
			$sub_task_name=$row_section_s['sub_task_name'];
			$sub_start_date=$row_section_s['start_date'];
			$sub_end_date=$row_section_s['target_date'];
	        $sub_staff_id=$row_section_s['staff_id'];
	        $sub_staff_part=$row_section_s['staff_participant'];
	        $sub_task_id=$row_section_s['sub_task_id'];
	        $sub_task_details=$row_section_s['sub_task_details'];
            $sub_task_type=$row_section_s['task_type'];
            $sub_report_type=$row_section_s['report_type'];
		    $t_created_dt=$row_section_s['created_dt'];
		    $t_created_by=$row_section_s['created_by'];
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

$approve_html.='<div style="float:left;width:310px;padding:10px;"><table width="290" class="table table-bordered-bottom" id="mySampleTable" cellspacing="0" cellpadding="5" border="0" style="font-family: Arial, Helvetica, sans-serif;font-size: 12px;line-height: 20px;border-bottom:1px solid #808080;">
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


/*********************** Task Created ************************/
  $task_html='<div class="div_a4"><table class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:right; border: none;">&nbsp;</span></th></tr></tfoot></table><table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Meeting/Event Information</td>
</tr>
</table>
<table width="700" border="0" class="table_2" >
  <tr>
    <td width="300" height="30">Task Owner </td>
    <td width="13">:</td>
    <td width="373">'.$request_staff_str.'</td>
  </tr>
  <tr>
    <td  height="32">Request ID </td>
    <td>:</td>
    <td>'.$r_id.'</td>
  </tr>
    <tr>
    <td  height="32">Request Date </td>
    <td>:</td>
    <td>'.$e_task_created.'</td>
  </tr>
    <tr>
      <td  height="32">Category </td>
      <td>:</td>
      <td>' . $client_name . '</td>
    </tr>
    <tr>
      <td  height="32">Assigned Process Owner </td>
      <td>:</td>
      <td>'.$event_staff_str.'</td>
    </tr>
</table></div>';
        /*
        
    <tr s>
      <td  height="32">Principal '.$status_name_array[$l_status].' on </td>
      <td>:</td>
      <td>'.$e_approved_date.'</td>
    </tr>
    */
 /*************************Participate  Planned *************************/
	  
$participator_str='';
$participator_array=array();
$sql_p=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, title FROM  t_participator_setup WHERE del=1 ORDER BY t_order ASC'); 
while(($row_p=mysqli_fetch_array($sql_p))!=false)
{			
$pp_id=$row_p['id']; 
$pp_title=$row_p['title']; 
$participator_array[$pp_id]=$pp_title;
}
                 	$income=$aincome=0;   
               $sql_sum='SELECT participator_count,participator_amount,participator_acount,participator_aamount FROM  t_task_allocation_participator WHERE del=1  AND t_task_allocation_id ="'.$task_allocation_id.'"';              	   
               $result_sum=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sum);
               $participator_tamount=$participator_ttamount=$participator_atamount=$participator_attamount=0;
               while(($row_sum=mysqli_fetch_array($result_sum))!=false)
	                 {
			        $participator_count=$row_sum['participator_count'];
	                $participator_amount=$row_sum['participator_amount'];
	                $participator_acount=$row_sum['participator_acount'];
	                $participator_aamount=$row_sum['participator_aamount'];
	                
	                $participator_tamount=$participator_amount * $participator_count;
	                $participator_ttamount+=$participator_tamount;
	                
	                $participator_atamount=$participator_aamount * $participator_acount;
	                $participator_attamount+=$participator_atamount;
	               }
	               $income=$participator_ttamount;
	               $aincome=$participator_attamount;
	               
		$div_part='<h2> Participants</h2><table class="table table-hover table_2" id="sample_participate" width="700px" >
                            <thead>
                               <tr> 
							    <th class="border_all" style="text-align:left;">#</th>
                                <th class="border_top border_bottom border_right" style="width:200px;text-align:left;">Participants</th>
								<th class="border_top border_bottom border_right" style="width:300px;text-align:left;">Details(Nos. X Per Person)</th> 
								<th class="border_top border_bottom border_right" style="width:100px;text-align:right;" > Amount(Rs.)</th>
                              </tr>
                            </thead>
                            <tbody>';
$row_count_part=0;				
$sql_part='SELECT * FROM t_task_allocation_participator WHERE del=1 AND  t_task_allocation_id="'.$task_allocation_id.'" ORDER BY id ASC '; 
      $result_part=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_part);
	  $row_count_part= mysqli_num_rows($result_part);
	  $counter_p=0;
	  if( $row_count_part>0){
		  while(($row_part=mysqli_fetch_array($result_part))!=false)
	   {
	        $part_id=$row_part['id'];
		    $part_tid=$row_part['t_task_allocation_id'];
			$participator_id=$row_part['participator_id'];
			$participator_member=$row_part['participator_member'];
			$participator_count=$row_part['participator_count'];
	        $participator_registration=$row_part['participator_registration'];
	        $participator_amount=$row_part['participator_amount'];
	        $participator_acount=$row_part['participator_acount'];
	        $participator_aregistration=$row_part['participator_aregistration'];
	        $participator_created_dt=$row_part['created_dt'];
		    $participator_created_by=$row_part['created_by'];


$participator_str1='';
foreach($participator_array as $pid => $ptitle){
if($participator_id==$pid)
$participator_str1.=$ptitle;

}	
$c1=$c2='';
if($participator_registration==1){ $c1='Yes';$c2=$participator_amount;}else {$c1='No';$c2='-';}


$participator_tamount =$participator_amount * $participator_count;

$div_part.='<tr class="odd gradeX" height="30px"> 
 <td  valign="top" class="border_left border_right border_bottom" >'.($counter_p+1).'</td>
<td  valign="top"  class="border_right border_bottom" >'.$participator_str1.'</td>
<td  valign="top"  class="border_right border_bottom" >'.$participator_member.' ('.$participator_count.' X Rs.'.$c2.')</td>
<td  valign="top" align="right"  class="border_right border_bottom" >'.IND_money_format($participator_tamount).'</td>
</tr>';
$counter_p++;		  
	  }
	  }
	  $div_part.='<tr class="odd gradeX" > 
<td  class=" border_bottom border_left" ></td>
<td  class=" border_bottom"></td>
<td  class=" border_right border_bottom"  align="right">Sub Total</td>
<td  class=" border_right border_bottom" align="right">'.($income?IND_money_format($income):0).'</td>
</tr></tbody>
	  </table>';
	/*************************Participate  Actual *************************/
	  $div_part2='';
	 $row_count_part3=0;				
 	 $sql_part3='SELECT * FROM t_task_allocation_participator WHERE del=1 AND  t_task_allocation_id="'.$task_allocation_id.'" AND participator_acount !=0 ORDER BY id ASC '; 
 	  $result_part3=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_part3);
	  $row_count_part3= mysqli_num_rows($result_part3);
	  	if($row_count_part3>0){
		$div_part2='<h2>Participants </h2><table class="table table-hover table_2" id="sample_participate" width="800px" >
         <thead>
                               <tr> 
							    <th rowspan="2" class="border_all" style="width:30px;text-align:left;">#</th>
                                <th rowspan="2" class="border_top border_bottom border_right" style="width:200px;text-align:left;">Participants</th>
								<th rowspan="2" class="border_top border_bottom border_right" style="width:400px;text-align:left;">Details(Nos. X Per Person)</th> 
								<th colspan="2" class="border_top border_bottom border_right"  style="width:100px;text-align:center;" >Amount(Rs.)</th>
							  </tr>
                               <tr>
                                 <th  class="border_bottom border_right" style="width:100px;text-align:center;" >Planned</th>
                                 <th  class="border_bottom border_right" style="width:100px;text-align:center;" >Actual</th>
                               </tr>
                            </thead>
                            <tbody>';
	$row_count_part2=0;				
 	 $sql_part2='SELECT * FROM t_task_allocation_participator WHERE del=1 AND  t_task_allocation_id="'.$task_allocation_id.'" ORDER BY id ASC '; 
 	 
      $result_part2=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_part2);
	  $row_count_part2= mysqli_num_rows($result_part2);
	  $counter_p2=0;
	  if( $row_count_part2>0){
		  while(($row_part2=mysqli_fetch_array($result_part2))!=false)
	   {
	        $part_id=$row_part2['id'];
		    $part_tid=$row_part2['t_task_allocation_id'];
			$participator_id=$row_part2['participator_id'];
			$participator_member=$row_part2['participator_member'];
			$participator_count=$row_part2['participator_count'];
	        $participator_registration=$row_part2['participator_registration'];
	        $participator_amount=$row_part2['participator_amount'];
	        $participator_acount=$row_part2['participator_acount'];
	        $participator_aregistration=$row_part2['participator_aregistration'];
	        $participator_aamount=$row_part2['participator_aamount'];
	        $participator_created_dt=$row_part2['created_dt'];
		    $participator_created_by=$row_part2['created_by'];


$participator_str1='';
foreach($participator_array as $pid => $ptitle){
if($participator_id==$pid)
$participator_str1.=$ptitle;

}
$c1=$c2='';
if($participator_registration==1){ $c1='Yes';$c2=$participator_amount;}else {$c1='No';$c2='-';}
$c3=$c4='';
if($participator_aregistration==1){ $c3='Yes';$c4=$participator_aamount;}else {$c3='No';$c4='-';}
$participator_tamount =$participator_amount * $participator_count;
$participator_atamount =$participator_aamount * $participator_acount;

$div_part2.='<tr class="odd gradeX" height="30px"> 
 <td valign="top" class="border_left border_right border_bottom">'.($counter_p2+1).'</td>
<td  valign="top" class="border_right border_bottom">'.$participator_str1.'</td>
<td  valign="top" class="border_right border_bottom">'.$participator_member.'(P:'.$participator_count.'X Rs.'.$c2.') (A:'.$participator_acount.'X Rs.'.$c4.')</td>
<td  align="right" valign="top" class="border_right border_bottom">'.IND_money_format($participator_tamount).'</td>
<td  align="right" valign="top" class="border_right border_bottom">'.IND_money_format($participator_atamount).'</td>
</tr>';
					$counter_p2++;		  
	  }
	  }
	  $div_part2.='<tr class="odd gradeX" > 
<td class=" border_bottom border_left" ></td>
<td class=" border_bottom"></td>
<td  class=" border_bottom border_right" align="right"> Sub Total</td>
<td  class=" border_bottom border_right" align="right">'.($income?IND_money_format($income):0).'</td>
<td  class=" border_bottom border_right" align="right">'.($aincome?IND_money_format($aincome):0).'</td>
</tr></tbody>
	  </table>';
	  	}
	  	
	  	
	  	
 /*************************partners list Planned*************************/
	  
$partners_str='';
$partners_array=array();
$sql_ps=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, title FROM  t_organization_setup WHERE del=1 ORDER BY t_order ASC'); 
while(($row_ps=mysqli_fetch_array($sql_ps))!=false)
{			
$ps_id=$row_ps['id']; 
$ps_title=$row_ps['title']; 
$partners_str.='<option value="'.$ps_id.'">'.$ps_title.'</option>';
$partners_array[$ps_id]=$ps_title;
}
	
		$div_partners='<h2> Partners / Sponsors</h2><table class="table table-hover table_2" id="sample_partners" width="700px" >
                            <thead>
                                <tr>
    <th class="border_all" style="width:30px;text-align:left;">#</th>
    <th class="border_top border_bottom border_right" style="width:200px;text-align:left;">Partners/Sponsors</th>
    <th class="border_top border_bottom border_right" style="width:300px;text-align:left;">Organization Name</th>
    <th class="border_top border_bottom border_right" style="width:100px;text-align:right;" >Amount(Rs.)</th>
   
     </tr>
                            </thead>
                            <tbody>';
					
	 $sql_partners='SELECT id,t_task_allocation_id,organization_id,organ_name,organ_logo,organ_amount,organ_aamount,  created_dt, created_by FROM t_task_allocation_organization WHERE del=1 AND  t_task_allocation_id="'.$task_allocation_id.'" ORDER BY id ASC '; 
      $result_partners=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_partners);
	  $row_count_partners= mysqli_num_rows($result_partners);
	  $counter_partners=$partners_ttamount=$partners_attamount=$participant_partners_ttamount=0;
	  if( $row_count_partners>0){
		  while(($row_partners=mysqli_fetch_array($result_partners))!=false)
	   {
	        $partrs_id=$row_partners['id'];
		    $partners_tid=$row_partners['t_task_allocation_id'];
			$partners_id=$row_partners['organization_id'];
			$partners_name=$row_partners['organ_name'];
			$partners_logo=$row_partners['organ_logo'];
			$partners_amount=$row_partners['organ_amount'];
			$partners_aamount=$row_partners['organ_aamount'];
	        $partners_created_dt=$row_partners['created_dt'];
		    $partners_created_by=$row_partners['created_by'];
		    
   $partners_ttamount+=$partners_amount;
   $partners_attamount+=$partners_aamount;
$partners_str1='';
foreach($partners_array as $oid => $otitle){
if($partners_id==$oid)
$partners_str1.=$otitle;

}	

$participant_partners_ttamount=$income+$partners_ttamount;

$div_partners.='<tr class="odd gradeX" height="30px"> 
 <td  valign="top" class="border_bottom border_left border_right">'.($counter_partners+1).'</td>
<td  valign="top" class="border_bottom border_right">'.$partners_str1.'</td>
<td  valign="top" class="border_bottom border_right">'.$partners_name.'</td>
<td  align="right"  valign="top" class="border_bottom border_right">'.IND_money_format($partners_amount).'</td>
</tr>';
					$counter_partners++;		  
	  }
	  }
	
	  $div_partners.='<tr class="odd gradeX" > 
<td class="border_bottom border_left border_right" ></td>
<td class="border_bottom border_right"></td>
<td class="border_bottom border_right" align="right">Sub Total</td>
<td class="border_bottom border_right" align="right">'.($partners_ttamount?IND_money_format($partners_ttamount):0).'</td>
</tr>
<tr class="odd gradeX"> 
<td class="border_bottom border_left border_right" ></td>
<td class="border_bottom border_right"></td>
<td class="border_bottom border_right" align="right">Total Income(Participants & Sponsors)</td>
<td class="border_bottom border_right" align="right">'.($participant_partners_ttamount?IND_money_format($participant_partners_ttamount):0).'</td>
</tr></tbody>
	  </table>';
	  	
 /*************************Partners List Actual*************************/							    
	$div_partners_a='<h2>  Partners / Sponsors</h2><table class="table table-hover table_2" id="sample_partners" width="800px"  >
                            <thead>
    <tr>
    <th rowspan="2" class="border_all" style="width:30px;text-align:left;">#</th>
    <th rowspan="2" class="border_top border_bottom border_right" style="width:200px;text-align:left;">Partners/Sponsors</th>
    <th rowspan="2" class="border_top border_bottom border_right" style="width:400px;text-align:left;">Organization Name</th>
    <th colspan="2" class="border_top border_bottom  border_right" style="width:100px;text-align:center;">Amount(Rs.)</th>
    </tr>
    <tr>
      <th class="border_bottom  border_right" style="width:100px;text-align:center;">Planned </th>
      <th class="border_bottom border_right" style="width:100px;text-align:center;">Actual</th>
    </tr>
                            </thead>
                            <tbody>';
					
	 $sql_partners_a='SELECT id,t_task_allocation_id,organization_id,organ_name,organ_logo,organ_amount,organ_aamount,  created_dt, created_by FROM t_task_allocation_organization WHERE del=1 AND  t_task_allocation_id="'.$task_allocation_id.'" ORDER BY id ASC '; 
      $result_partners_a=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_partners_a);
	  $row_count_partners_a= mysqli_num_rows($result_partners_a);
	  $counter_partners_a=$partners_ttamount=$partners_attamount=$participant_partners_ttamount=$participant_partners_attamount=0;
	  if( $row_count_partners_a>0){
		  while(($row_partners_a=mysqli_fetch_array($result_partners_a))!=false)
	   {
	        $partrs_id=$row_partners_a['id'];
		    $partners_tid=$row_partners_a['t_task_allocation_id'];
			$partners_id=$row_partners_a['organization_id'];
			$partners_name=$row_partners_a['organ_name'];
			$partners_logo=$row_partners_a['organ_logo'];
			$partners_amount=$row_partners_a['organ_amount'];
			$partners_aamount=$row_partners_a['organ_aamount'];
	        $partners_created_dt=$row_partners_a['created_dt'];
		    $partners_created_by=$row_partners_a['created_by'];
		    
   $partners_ttamount+=$partners_amount;
   $partners_attamount+=$partners_aamount;
$partners_str1_a='';
foreach($partners_array as $oid => $otitle){
if($partners_id==$oid)
$partners_str1_a.=$otitle;

}
$participant_partners_ttamount=$income+$partners_ttamount;
$participant_partners_attamount=$aincome+$partners_attamount;

$div_partners_a.='<tr class="odd gradeX"  > 
<td valign="top" class="border_left border_right border_bottom">'.($counter_partners_a+1).'</td>
<td  valign="top" class="border_bottom border_right">'.$partners_str1_a.'</td>
<td  valign="top"  class="border_bottom border_right">'.$partners_name.'</td>
<td  valign="top" align="right" class="border_bottom border_right">'.IND_money_format($partners_amount).'</td>
<td  valign="top" align="right" class="border_bottom border_right">'.IND_money_format($partners_aamount).'</td>
</tr>';
					$counter_partners_a++;		  
	  }
	  }
	
	  $div_partners_a.='<tr class="odd gradeX"> 
 <td class="border_bottom border_left"></td>
<td class="border_bottom"></td>
<td class="border_bottom border_right" align="right">Sub Total</td>
<td class="border_bottom border_right" align="right">'.($partners_ttamount?IND_money_format($partners_ttamount):0).'</td>
<td class="border_bottom border_right" align="right">'.($partners_attamount?IND_money_format($partners_attamount):0).'</td>
</tr>
<tr class="odd gradeX" > 
 <td class="border_bottom border_left"></td>
<td class="border_bottom"></td>
<td class="border_bottom border_right" align="right">Total Income(Participants & Sponsors)</td>
<td class="border_bottom border_right" align="right">'.($participant_partners_ttamount>0?IND_money_format($participant_partners_ttamount):0).'</td>
<td class="border_bottom border_right"  align="right">'.($participant_partners_attamount>0?IND_money_format($participant_partners_attamount):0).'</td>
</tr></tbody>
	  </table>';
	  
$div_participate_print='<div class="div_a4"><table class="table_3" valign="bottom"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table><table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Participants '.($counter_partners>0?' & Sponsors':'').'</td>
</tr>
</table>
<div class="pbody" >'; 
if(($row_count_part2>0))
 {
     $div_participate_print.=$div_part2;
 }else{
      $div_participate_print.=$div_part;
 }
 if($counter_partners_a>0)
 {
      $div_participate_print.=$div_partners_a;
 }else{
      if($counter_partners>0)
      $div_participate_print.=$div_partners;
      else
      $div_participate_print.='';
 }
 
 $div_participate_print.='<table cellpadding="0" class="consol_disp signature" cellspacing="0" border="0" width="94%"  ><tr><td width="250px">Process Owner</td><td>Principal</td></tr></table> 
</div>


 </div>';
 
 
/*************************Agenda *************************/

$div_circular_agenda='<table class="table_2" id="sample_cagenda">
                            <thead>
                               <tr> 
							    <th class="border_all" style="width:30px;">#</th>
                                <th class="border_top border_bottom border_right" style="width:150px;text-align:left;"> Date</th>
                                <th class="border_top border_bottom border_right" style="width:150px;text-align:left;display:none"> Date</th>
								<th class="border_top border_bottom border_right" style="width:250px;text-align:left;">Title</th> 
								<th class="border_top border_bottom border_right" style="width:20px;text-align:left;">Whom</th>
							
                              </tr>
                            </thead>
                            <tbody>';
	 $row_count_agenda=0;				
	 $sql_agenda='SELECT * FROM t_task_allocation_agenda WHERE del=1 AND  t_task_allocation_id="'.$task_allocation_id.'" ORDER BY id ASC '; 
     $result_agenda=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_agenda);
	  $row_count_agenda= mysqli_num_rows($result_agenda);
	  $counter_a=0;
	  if($row_count_agenda>0){
		  while(($row_agenda=mysqli_fetch_array($result_agenda))!=false)
	   {
	        $agenda_id=$row_agenda['id'];
		    $agenda_tid=$row_agenda['t_task_allocation_id'];
			$agenda_date=$row_agenda['agenda_date'];
			$agenda_duration=$row_agenda['agenda_duration'];
	        $agenda_title=$row_agenda['agenda_title'];
	        $agenda_whom=$row_agenda['agenda_whom'];
	        $agenda_created_dt=$row_agenda['created_dt'];
		    $agenda_created_by=$row_agenda['created_by'];
		
			if($agenda_date && $agenda_date!='0000-00-00 00:00:00')
			$agenda_date=date('d-m-Y H:i',strtotime($agenda_date));
			else 
			$agenda_date='';
		
$div_circular_agenda.='<tr class="odd gradeX"> 
 <td class="border_left border_bottom border_right">'.($counter_a+1).'</td>
<td class="border_bottom border_right">'.$agenda_date.'</td>
<td class="border_bottom border_right" style="display:none;">'.$agenda_duration.'</td>
<td class="border_bottom border_right" nowrap>'.$agenda_title.'</td>
<td class="border_bottom border_right" nowrap>'.$agenda_whom.'</td>
</tr>';


					$counter_a++;		  
	  } 
	      
	  }
 
	  $div_circular_agenda.='</tbody> </table>';
	  

     
if($row_count_agenda>0)
        $agenda_details.='<p style="font-size:16px;font-weight:bold; text-decoration:underline;">Agenda</p> <p>'.$div_circular_agenda.'</p>';	  
 
  
  $div_agenda_print='<div class="div_a4"> <table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table><table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Agenda</td>
</tr>
</table>
<div class="pbody" > 
 '.$div_circular_agenda.'
</div>
<table cellpadding="0" class="consol_disp signature" cellspacing="0" border="0" width="94%"  ><tr><td width="250px">Process Owner</td><td>Principal</td></tr></table>
</div>';

 /*********************Reschedule***********************/

       
  $signature_row='<table cellpadding="0" class="consol_disp signature" cellspacing="0" border="0" width="550px" ><tr><td width="250px">Process Owner</td><td>Principal</td></tr></table>';

$div_reschedule_print='<div class="div_a4"><table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table><table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Reschedule</td>
</tr>
</table>
<p class="top_heading" style="text-align:center; text-decoration:underline;font-size: 22px!important;width:94%;margin-top:30px">'.$reschedule_str.',  '.$date_str .'</br></br></p>

<div class="pbody" > 
 <p>This is to inform that the <strong>'.$task_name.'</strong> scheduled for '.$before_date_str.' has been '.$reschedule_str.' on '.$date_str .'</p> 
 </div>
 '.$signature_row.'
 

</div>';   
        
 /*********************Circular***********************/
        $circular_details='<p>This is to inform that the <strong>'.$task_name.'</strong> will be held on '.$date_str.' at '.$venue.'. All the  '.$commitee_str.' members have to attend the same.</p> ';
        if($row_count_agenda>0 && $t_circular_agenda==1)
        $circular_details.='<p style="font-size:16px;font-weight:bold; text-decoration:underline;">Agenda</p> <p>'.$div_circular_agenda.'</p>';	  
  $signature_row='<table cellpadding="0" class="consol_disp signature" cellspacing="0" border="0" width="94%" ><tr><td width="250px">Process Owner</td><td>Principal</td></tr></table>';

$div_circular_print='<div class="div_a4"><table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table><table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Circular</td>
</tr>
</table>
<div class="pbody" > 
 '.$circular_details.'
 '.($t_circular_notes?'<p>'.$t_circular_notes.'</p><br>':'').'
 '.($count_copy_to_str?'<p>Copy To:</p> <p style="font-size:13px">'.$copy_to_str.'</p><br>':'').'
</div>
'.$signature_row.' 

</div>';   


/*************************MM Agenda *************************/
$div_mm_agenda=''; 
if(in_array('meeting agenda',$f_sevent_list)==true){
$sql_agenda='SELECT * FROM t_task_allocation_mmagenda WHERE del=1 AND  t_task_allocation_id="'.$task_allocation_id.'" ORDER BY id ASC '; 
$result_agenda=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_agenda);
$row_count_agenda= mysqli_num_rows($result_agenda);
$counter_a=0;
if($row_count_agenda>0){
    $div_mm_agenda='<h4>Agenda</h4> <table class="table_2" id="sample_cagenda" cellspacing="0">
    <thead>
    <tr> 
    <th class="border_all" style="width:30px;">#</th> 
    <th class="border_top border_bottom border_right" style="width:95%;text-align:left;">Title</th>  
    </tr>
    </thead>
    <tbody>';
    while(($row_agenda=mysqli_fetch_array($result_agenda))!=false)
    {
        $agenda_id=$row_agenda['id']; 
        $agenda_title=$row_agenda['agenda_title'];
        $div_mm_agenda.='<tr class="odd gradeX"> 
        <td class="border_left border_bottom border_right">'.($counter_a+1).'</td> 
        <td class="border_bottom border_right" nowrap>'.stripslashes($agenda_title).'</td> 
        </tr>';
        $counter_a++;		  
    } 
    $div_mm_agenda.='</tbody> </table>';
}
 $t_minutes_meeting=$div_mm_agenda.$t_minutes_meeting;
}
	  
/*********************Minutes of Meeting***********************/
      

$div_minutes_print='<div class="div_a4"><table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table><table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Minutes of Meeting</td>
</tr>
</table>
<div class="pbody" > 
 '.$t_minutes_meeting.'
</div>
 <table cellpadding="0" class="consol_disp signature" cellspacing="0" border="0" width="94%"  ><tr><td width="250px">Process Owner</td><td>Principal</td></tr></table>
 </div>';

/*********************Web Content***********************/
      

$div_web_print='<div class="div_a4"><table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table><table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Web Content</td>
</tr>
</table>
<div class="pbody" > 
 '.$t_web_content.'
</div>
 <table cellpadding="0" class="consol_disp signature" cellspacing="0" border="0" width="94%"  ><tr><td width="250px">Process Owner</td><td>Principal</td></tr></table>
 
 </div>';


/******************* Budget ***************************/
	  $sql_tta=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM t_budget WHERE del=1  AND task_allocation_id='.$task_allocation_id.' '); 
    	
          $row_tta=mysqli_fetch_array($sql_tta);
          $dis_send_approval=$row_tta['send_approval'];
          $dis_rsend_approval=$row_tta['rsend_approval'];
           $dis_revis_exp=$row_tta['budget_rexpenses'];
           
          if($dis_rsend_approval==1 && $dis_send_approval==1 )
        { 
            $rev_disp ='readonly'; 
            $rev_final_disp='visibility: visible;';
            $rev_fcheckbox_disp='display:block';
            $rev_checkbox_disp='display:none';
            
        }else if($dis_rsend_approval==0 && $dis_send_approval==1){
             $rev_disp='';  
            $rev_final_disp=' visibility: hidden;';
             $rev_fcheckbox_disp='display:none';
            $rev_checkbox_disp='display:block';
        }
        
        if(($row_count_part2>0) || ($counter_partners_a>0)){ $arev_final_disp='visibility: visible;';}else{$arev_final_disp='visibility: hidden;';}
 $div_budget_print_final='<table class="table table-hover table_2" >
                            <thead>
                               <tr> 
							 <th class="border_all" style="width:30px;">#</th>
							 	<th class="border_bottom border_right border_top" style="width:300px;text-align:left;">Title</th>
                                <th class="border_bottom border_right border_top" style="width:300px;text-align:left;">Detail</th>
								<th class="border_bottom border_right border_top" style="text-align:right;width:100px;">Amount(Rs.)</th>';
								 if($dis_revis_exp>0) 
								 $div_budget_print_final.='<th class="border_bottom border_right border_top" style="text-align:right;width:100px;">Approved Amount(Rs.)</th>';
								  if($dis_rsend_approval>0) 
								 $div_budget_print_final.='<th class="border_bottom border_right border_top" style="text-align:right;width:100px;" > Final Amount(Rs.)</th>';
								 if($aincome>0 || $partners_attamount>0)
								 $div_budget_print_final.='<th class="border_bottom border_right border_top" style="text-align:right;width:100px;" > Actual Amount(Rs.)</th>';
                              $div_budget_print_final.='</tr>
                            </thead>
                            <tbody>';        
   $result_count_tt=0;
 $sql_tt=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM t_budget WHERE del=1  AND task_allocation_id='.$task_allocation_id.' '); 
 $result_count_tt=mysqli_num_rows($sql_tt);
     if($result_count_tt > 0)
  {

 $trId=0;
 $trows=mysqli_num_rows($sql_tt);
while(($row_tt=mysqli_fetch_array($sql_tt))!=false)
{
$budget_id=$row_tt['id']; 
$budget_title=$row_tt['budget_title']; 
$budget_details=$row_tt['budget_details'];
$budget_amount=$row_tt['budget_amount'];
$budget_ramount=$row_tt['budget_ramount'];
$budget_rramount=$row_tt['budget_rramount'];
$budget_send_approval=$row_tta['send_approval'];
$budget_rsend_approval=$row_tta['rsend_approval'];
 
$budget_arr_str='';
 foreach($budget_array as $ttid => $ttlabel){
if($ttid==$budget_title){
   $fbudget_arr_str='<input type="hidden" class="form-control " id="budget_title_'.$trId.'" name="budget_title[]" value="'.$ttid.'"/>'.$ttlabel.''  ;   
  $fbudget_arr_str_print=$ttlabel;
}
 }  
 
 if($budget_ramount==0)$budget_ramount=$budget_amount;
  if($budget_rramount==0)$budget_rramount=$budget_ramount;
 
   $div_budget_print_final.=' <tr class="odd gradeX">
                                 <td class="border_bottom border_right border_left">'.($trId+1).'</td>
                                 <td  class="border_bottom border_right" style="width:250px">'.$fbudget_arr_str_print.'</td>
                                 <td class="border_bottom border_right" style="width:250px">'.$budget_details.'</td>
                                 <td class="border_bottom border_right" align="right">'.IND_money_format($budget_amount).'</td>';
                                  if($dis_revis_exp>0) 
                                 $div_budget_print_final.='<td class="border_bottom border_right" align="right">'.IND_money_format($budget_ramount).'</td>';
                                  if($dis_rsend_approval>0) 
                                 $div_budget_print_final.='<td class="border_bottom border_right" align="right" >'.IND_money_format($budget_rramount).'</td>';
                               	 if($aincome>0 || $partners_attamount>0)
                                  $div_budget_print_final.='<td class="border_bottom border_right" align="right" >'.IND_money_format($budget_rramount).'</td>';
                                  $div_budget_print_final.='</tr>';
                              
                                    $trId++;
    
  }    
      
  }
  
  	   $sql_bud='SELECT * FROM  t_budget WHERE del=1 AND  task_allocation_id ="'.$task_allocation_id.'" '; 
                               $result_bud=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_bud);
                               $row_bud=mysqli_fetch_array($result_bud); 
                                $budget_expenses=$row_bud['budget_expenses'];
                                $budget_rexpenses=$row_bud['budget_rexpenses'];
                                $budget_rrexpenses=$row_bud['budget_rrexpenses'];
                                $budget_income=$row_bud['budget_income'];
                                $budget_tamount=$row_bud['budget_tamount'];
                                $budget_rtamount=$row_bud['budget_rtamount'];
                                $budget_rrtamount=$row_bud['budget_rrtamount'];
                                $budget_required=$row_bud['budget_required'];
                                $budget_rrequired=$row_bud['budget_rrequired'];
                                $budget_rrrequired=$row_bud['budget_rrrequired'];
                                $budget_required_whom=$row_bud['budget_required_whom'];
                                $send_approval=$row_bud['send_approval'];
                                $send_approval_date=$row_bud['send_approval_date'];
                                $rsend_approval=$row_bud['rsend_approval'];
                                $rsend_approval_date=$row_bud['rsend_approval_date'];
                                $budget_status=$row_bud['budget_status'];
                                $budget_fstatus=$row_bud['budget_fstatus'];
                                $budget_sms=$row_bud['budget_sms'];
                                $budget_created_date=$row_bud['created_dt'];
                                
 /* if($budget_rexpenses==0)$budget_rexpenses=$budget_expenses; 
 if($budget_rrexpenses==0)$budget_rrexpenses=$budget_rexpenses; 
 if($budget_rtamount==0)$budget_rtamount=$budget_tamount;
 if($budget_rrtamount==0)$budget_rrtamount=$budget_rtamount; 
  if($budget_rrequired==0)$budget_rrequired=$budget_required;
 if($budget_rrrequired==0)$budget_rrrequired=$budget_rrequired;  */             
                                
        $budget_tamount=$budget_rtamount=$budget_rrtamount=$budget_artamount=0;						  
        $budget_tamount=($participant_partners_ttamount- $budget_expenses);
        $budget_rtamount=($participant_partners_ttamount- $budget_rexpenses);
        $budget_rrtamount=($participant_partners_ttamount- $budget_rrexpenses);
     /*   $budget_aarrtamount=($participant_partners_attamount- $budget_rrexpenses); */
        
                         /*  if($participator_attamount>0 && $partners_attamount>0){
                                  $budget_aincome=  $participator_attamount+$partners_attamount;
                                  $budget_artamount=($participator_attamount+$partners_attamount)-$budget_rexpenses;  
                                }else if($participator_attamount>0 && $partners_attamount==0){
                                  $budget_aincome=  $participator_attamount+$partners_ttamount;
                                 $budget_artamount=($participator_attamount+$partners_ttamount)-$budget_rexpenses;
                                }
                                else if($participator_attamount==0 && $partners_attamount>0){
                                  $budget_aincome=  $participator_ttamount+$partners_attamount;
                                  $budget_aarrtamount=($participator_ttamount+$partners_attamount)-$budget_rexpenses;
                                }
     
      $budget_rpending=($budget_rrequired+$participant_partners_ttamount)-$budget_rexpenses;
      $budget_rrpending=($budget_rrrequired+$participant_partners_ttamount)-$budget_rrexpenses;
      $budget_arrpending=($budget_rrrequired+$budget_aincome)-$budget_rrexpenses;*/
      
                                 if($aincome>0 && $partners_attamount>0){
                                    
                                  $budget_aincome=  $aincome+$partners_attamount;
                                  if($budget_rrexpenses>0)
                                  $budget_artamount=($aincome+$partners_attamount)-$budget_rrexpenses;  
                                  else if($budget_rexpenses>0)
                                  $budget_artamount=($aincome+$partners_attamount)-$budget_rexpenses;  
                                  else
                                  $budget_artamount=($aincome+$partners_attamount)-$budget_expenses;
                                }else if($aincome>0 && $partners_attamount==0){
                                   
                                  $budget_aincome=  $aincome+$partners_ttamount;
                                   if($budget_rrexpenses>0)
                                  $budget_artamount=($aincome+$partners_ttamount)-$budget_rrexpenses;  
                                  else if($budget_rexpenses>0)
                                 $budget_artamount=($aincome+$partners_ttamount)-$budget_rexpenses;
                                 else
                                  $budget_artamount=($aincome+$partners_ttamount)-$budget_expenses;
                                }
                                else if($aincome==0 && $partners_attamount>0){
                                    
                                  $budget_aincome=  $income+$partners_attamount;
                                   if($budget_rrexpenses>0)
                                  $budget_artamount=($income+$partners_attamount)-$budget_rrexpenses;  
                                  else  if($budget_rexpenses>0)
                                  $budget_artamount=($income+$partners_attamount)-$budget_rexpenses;
                                  else
                                   $budget_artamount=($income+$partners_attamount)-$budget_expenses;
                                }
                              
                                
                                  if($budget_rrexpenses>0 ){
                                  /* $budget_arrpending=($budget_rrrequired+$budget_aincome)-$budget_rrexpenses; 
                                   $budget_rrpending=($budget_rrrequired+$budget_income)-$budget_rrexpenses;
                                   $budget_rpending=($budget_rrequired+$budget_income)-$budget_rexpenses;
                                   $budget_pending=($budget_income+$budget_required)-$budget_expenses; */
                                   $budget_arrpending=$budget_rrexpenses-$budget_rrrequired; 
                                   $budget_rrpending=$budget_rrexpenses-$budget_rrrequired;
                                   $budget_rpending=$budget_rexpenses-$budget_rrequired;
                                   $budget_pending=$budget_expenses-$budget_required; 
                                   
                                   $budget_arrequired=$budget_rrrequired;
                                   $budget_arexpenses=$budget_rrexpenses;
                              }else if($budget_rexpenses>0 )
                              {
                                /* $budget_arrpending=($budget_rrequired+$budget_aincome)-$budget_rexpenses;
                                  $budget_rpending=($budget_rrequired+$budget_income)-$budget_rexpenses;
                                  $budget_pending=($budget_income+$budget_required)-$budget_expenses; */
                                  $budget_arrpending=$budget_rexpenses-$budget_rrequired;
                                  $budget_rpending=$budget_rexpenses-$budget_rrequired;
                                  $budget_pending=$budget_expenses-$budget_required; 
                                    $budget_arrequired=$budget_rrequired;
                                       $budget_arexpenses=$budget_rexpenses;
                              }else if($budget_expenses>0 )
                              {
                                  /*$budget_arrpending=($budget_required+$budget_aincome)-$budget_expenses;
                                  $budget_pending=($budget_income+$budget_required)-$budget_expenses;*/
                                  $budget_arrpending=$budget_expenses-$budget_required;
                                  $budget_pending=$budget_expenses-$budget_required;
                                  $budget_arrequired=$budget_required;
                                  $budget_arexpenses=$budget_expenses;
                              }
                              
      
      $div_budget_print_final.=' <tr class="odd gradeX">
                                 <td class="border_bottom border_left" >&nbsp;</td>
                                 <td  class="border_bottom " >&nbsp;</td>
                                 <td  class="border_bottom border_right"><strong>Total Expenses</strong></td>
                                 <td class="border_bottom border_right" align="right">'.IND_money_format($budget_expenses).'</td>';
                                  if($dis_revis_exp>0) 
                                  $div_budget_print_final.='<td class="border_bottom border_right" align="right" >'.IND_money_format($budget_rexpenses).'</td>';
                                  if($dis_rsend_approval>0) 
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right" >'.IND_money_format($budget_rrexpenses).'</td>';
                                  if($aincome>0 || $partners_attamount>0)
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right">'.IND_money_format($budget_arexpenses).'</td>';
                              $div_budget_print_final.='</tr>
                              <tr class="odd gradeX">
                                 <td class="border_bottom  border_left" >&nbsp;</td>
                                 <td  class="border_bottom" >&nbsp;</td>
                                 <td  class="border_bottom border_right" ><strong>Total Participants Income</strong> </td>
                                 <td align="right" class="border_bottom border_right">'.IND_money_format($income).'</td>';
                                   if($dis_revis_exp>0)
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right" >'.IND_money_format($income).'</td>';
                                 if($dis_rsend_approval>0) 
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right" >'.IND_money_format($income).'</td>';
                                  if($aincome>0 || $partners_attamount>0)
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right" >'.($aincome>0?IND_money_format($aincome):IND_money_format($income)).'</td>';
                                 $div_budget_print_final.='</tr>
                               <tr class="odd gradeX">
                                 <td class="border_bottom  border_left" >&nbsp;</td>
                                 <td  class="border_bottom" >&nbsp;</td>
                                 <td  class="border_bottom border_right" ><strong>Total Sponsors Income</strong> </td>
                                 <td align="right" class="border_bottom border_right">'.IND_money_format($partners_ttamount).'</td>';
                                  if($dis_revis_exp>0)
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right" >'.IND_money_format($partners_ttamount).'</td>';
                                   if($dis_rsend_approval>0) 
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right" >'.IND_money_format($partners_ttamount).'</td>';
                                  if($aincome>0 || $partners_attamount>0)
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right" >'.($partners_attamount>0?IND_money_format($partners_attamount):IND_money_format($partners_ttamount)).'</td>';
                              $div_budget_print_final.='</tr>
                               <tr class="odd gradeX" >
                                 <td class="border_bottom border_left" ></td>
                                 <td  class="border_bottom " ></td>
                                 <td class="border_bottom border_right" ><strong>Gain/Loss</strong></td>
                                 <td class="border_bottom border_right" align="right" >'.IND_money_format($budget_tamount).'</td>';
                                  if($dis_revis_exp>0)
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right" >'.IND_money_format($budget_rtamount).'</td>';
                                  if($dis_rsend_approval>0) 
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right" >'.IND_money_format($budget_rrtamount).'</td>';
                                 if($aincome>0 || $partners_attamount>0)
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right" >'.IND_money_format($budget_artamount).'</td>';
                                $div_budget_print_final.='</tr>
                                <tr class="odd gradeX" >
                                 <td class="border_bottom  border_left" ></td>
                                 <td  class="border_bottom " ></td>
                                 <td class="border_bottom border_right" ><strong>Advanced Amount</strong></td>
                                 <td class="border_bottom border_right" align="right">'.IND_money_format($budget_required).'</td>';
                                  if($dis_revis_exp>0)
                                  $div_budget_print_final.='<td align="right" class="border_bottom border_right" >'.IND_money_format($budget_rrequired).'</td>';
                                  if($dis_rsend_approval>0) 
                                  $div_budget_print_final.='<td align="right" class="border_bottom border_right"  >'.IND_money_format($budget_rrrequired).'</td>';
                                  if($aincome>0 || $partners_attamount>0)
                                  $div_budget_print_final.='<td align="right"  class="border_bottom border_right" >'.IND_money_format($budget_arrequired).'</td>';
                                 $div_budget_print_final.='</tr> 
                               <tr class="odd gradeX" >
                                 <td class="border_bottom  border_left" ></td>
                                 <td  class="border_bottom " ></td>
                                 <td class="border_bottom border_right" ><strong>Pending Amount</strong></td>
                                 <td class="border_bottom border_right" align="right">'.IND_money_format($budget_pending).'</td>';
                                 if($dis_revis_exp>0)
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right" >'.IND_money_format($budget_rpending).'</td>';
                                 if($dis_rsend_approval>0) 
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right"  >'.IND_money_format($budget_rrpending).'</td>';
                                  if($aincome>0 || $partners_attamount>0)
                                 $div_budget_print_final.='<td align="right"  class="border_bottom border_right" >'.IND_money_format($budget_arrpending).'</td>';
                              $div_budget_print_final.='</tr> 
                              <tr class="odd gradeX" >
                                 <td class="border_bottom  border_left" ></td>
                                 <td  class="border_bottom " ></td>
                                 <td class="border_bottom border_right" ><strong>Required Whom :'.$budget_required_whom.'</strong></td>
                                 <td class="border_bottom border_right" align="right"></td>';
                                 if($dis_revis_exp>0)
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right" ></td>';
                                 if($dis_rsend_approval>0) 
                                 $div_budget_print_final.='<td align="right" class="border_bottom border_right"  ></td>';
                                  if($aincome>0 || $partners_attamount>0)
                                 $div_budget_print_final.='<td align="right"  class="border_bottom border_right" ></td>';
                              $div_budget_print_final.='</tr>
                              
                              ';  
   
   $div_budget_print_final.='</tbody></table>';
   

						
   
   
   
   
         
       if($budget_fstatus=='1' && $budget_status=='1')
           {
           $print_status_f='<span style="border: thin solid green;padding: 20px;
color: green;font-size: 20px;box-shadow: 2px 5px green; ">Final Approved</span>';
           }  else if($budget_fstatus=='0' && $rsend_approval=='0' && $budget_status=='1')
           {
           $print_status_f='<span style="border: thin solid green;padding: 20px;
color: green;font-size: 20px;box-shadow: 2px 5px green; ">Approved</span>';
           }
           else if($budget_fstatus=='0' && ($rsend_approval=='1' || $send_approval=='1'))
           {
           $print_status_f='<span style="border: thin solid green;padding: 20px;
color: #d5d532;font-size: 20px;box-shadow: 2px 5px green; ">Waiting</span>';
           }

$div_budget_print='<div class="div_a4">
<table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table><table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Budget</td>
</tr>
</table>
<div class="pbody" > ';
$div_budget_print.='<h3> Expenses </h3>'. $div_budget_print_final.'<br>';

 
 $div_budget_print.='</div><table cellpadding="0" class="consol_disp signature" cellspacing="0" border="0" width="94%" ><tr><td height="100" valign="top"></td></td><td width="250px"></td><td></td><td></td></tr><tr><td></td></td><td width="150px">Process Owner</td><td width="150px">Principal</td><td>Correspondent Signature</td></tr></table>


 </div>';


/*************************Social Links *************************/

$div_social_print='<div class="div_a4">
<table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table><table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Social Links</td>
</tr>
</table>
<div class="pbody" > 
 
 '.($t_web_facebook || $t_web_twitter ||$t_web_instagram || $t_web_youtube ?'<p>Social Links:</p>':'').'
 '.($t_web_facebook?'<p>Facebook: '.$t_web_facebook.'</p>':'').'
  '.($t_web_twitter?'<p>Twitter: '.$t_web_twitter.'</p>':'').'
   '.($t_web_instagram?'<p>Instagram: '.$t_web_instagram.'</p>':'').'
    '.($t_web_youtube?'<p>YouTube: '.$t_web_youtube.'</p>':'').'
 </div><table cellpadding="0" class="consol_disp signature" cellspacing="0" border="0" width="94%" ><tr><td width="250px">Process Owner</td><td>Principal</td></tr></table>


 </div>';


/*************************Documents Links *************************/



$attached_document_str=''; 
$sql_doc=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM t_document WHERE del=1 AND t_id="'.$task_id_ref.'" ORDER BY d_order ASC ');  
$row_count= mysqli_num_rows($sql_doc);
if($row_count>0){  
  while(($row_doc=mysqli_fetch_array($sql_doc))!=false)
  {			
        $d_id=$row_doc['id'];
        $d_title=$row_doc['title'];
        $d_type=$row_doc['d_type'];
        $d_attach=$row_doc['d_attach'];
        $d_order=$row_doc['d_order'];
        $dtype_str=$doc_categroy_array[$d_type];
         
        $d_attach_label="";
        if($d_attach){
            
            $attached_document_str.=
            ($attached_document_str?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>':''). '
            <div class="div_a4">
<table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table><table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Document</td>
</tr>
</table>
<div class="pbody" > 
 
  <h3>'.stripslashes($d_title).'<small style="font-weight:normal;"><br>'.$dtype_str.'</small></h3>
            <img src="files/task_document/'.$d_attach.'" width="500" />
 </div>


 </div>
 
           ';
        }
        
          
  }
}
 
 $div_document_print=$attached_document_str;
 


/*************************Letter Links *************************/


 
$letter_document_str=''; 
$sql_doc=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM t_task_allocation_letter WHERE del=1  AND  t_task_allocation_id ="'.$task_allocation_id.'" ORDER BY id ASC '); 
$row_count= mysqli_num_rows($sql_doc);
if($row_count>0){  
  while(($row_doc=mysqli_fetch_array($sql_doc))!=false)
  {			
        $d_id=$row_doc['id'];
        $d_letter_title=$row_doc['letter_title'];
        $d_letter_incharge=$row_doc['letter_incharge'];
        $d_letter_description=$row_doc['letter_description']; 
        $dtype_str=$doc_categroy_array[$d_type];
         
        $d_attach_label="";
        if($d_letter_title && $d_letter_incharge){
            
            $letter_document_str.= ' 
 <div class="container_group">
  <h3>'.stripslashes($d_letter_title).'<small style="font-weight:normal;"><br>
  Responsibility: '.stripslashes($d_letter_incharge).'</small></h3>
            '.stripslashes($d_letter_description).'
 
            </div>
 
           ';
        }
        
          
  }
}
 
 $div_letter_print= '
            <div class="div_a4">
<table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table><table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Resources</td>
</tr>
</table>
<div class="pbody" > 
<p>
To<br>
The Principal,<br>
Adhiparasakthi Dental College & Hospital,<br>
Melmaruvathur.
</p>  
 <br> 
            '.$letter_document_str.'
 </div>
 <table cellpadding="0" class="consol_disp signature" cellspacing="0" border="0" width="94%"  ><tr><td width="250px">Process Owner</td><td>Principal</td></tr></table>

 </div>
 
           ';
            
 
 
 /*************************Chief Guest Links *************************/


 
$chief_guest_str=''; 
$sql_doc=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM t_task_allocation_cguest WHERE del=1  AND  t_task_allocation_id ="'.$task_allocation_id.'" ORDER BY id ASC '); 
$row_count= mysqli_num_rows($sql_doc);
if($row_count>0){  
  while(($row_doc=mysqli_fetch_array($sql_doc))!=false)
  {			
        $cg_id=$row_doc['id'];
        $cg_name=$row_doc['name'];
        $cg_designation=$row_doc['designation'];
        $cg_organisation=$row_doc['organisation'];
        $cg_mobile=$row_doc['mobile'];
        $cg_email=$row_doc['email'];
        $cg_title=$row_doc['title']; 
        $cg_about=$row_doc['about']; 
        $cg_photo=$row_doc['photo']; 
        $desg_list=array();
        if(trim($cg_designation))$desg_list[]=stripslashes($cg_designation);
        if(trim($cg_organisation))$desg_list[]=stripslashes($cg_organisation);
        
        
         
         
        if($cg_name){
            
            $chief_guest_str.='<div class="container_group">'. (trim($cg_title)?'<h3 style="margin:5px 0px; border-bottom:1px solid #ccc;">'.stripslashes($cg_title).' </h3>':'').'
            <table width="800">
                <tr>
                    <td width="130" valign="top">'.($cg_photo?'<img src="files/task_document/'.$cg_photo.'" width="100" height="120">':'<div style="width:100px; height:120px; background:#ccc;"></div>').'</td>
                    <td width="670" valign="top"> 
                    <p style="margin:5px 0px;"><strong>'.stripslashes($cg_name).'</strong> 
                    <br>'.implode(', ',$desg_list).' 
                    '.(trim($cg_mobile)?'<br>M: '.$cg_mobile:''). (trim($cg_email)?'<br>E: '.$cg_email:'').' </p> 
                    </td>
                </tr>
            </table> 
            '.stripslashes($cg_about).'
            <p>&nbsp;</p>
            </div>
           ';
        }
        
          
  }
}
 
 $chief_guest_print=
            ($letter_document_str?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>':''). '
            <div class="div_a4">
<table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table><table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Chief Guest</td>
</tr>
</table>
<div class="pbody" > 
   '.$chief_guest_str.'
 </div>
 
 </div>
 
           ';
           


 /*************************Partners/Sponsors *************************/

	$organization_part='';
	$organization_part2='';
	$organization_part3='';
	$organ_gallery='';
	$row_count_organ=0;
	 $sql_organ2='SELECT DISTINCT A.organization_id,B.title FROM t_task_allocation_organization  AS A INNER JOIN t_organization_setup AS B ON A.organization_id=B.id  WHERE A.del=1 AND B.del=1 AND  A.t_task_allocation_id="'.$task_allocation_id.'" ORDER BY B.t_order ASC '; 
       $result_organ2=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_organ2);
       $row_count_organ= mysqli_num_rows($result_organ2);
      $counter_organ2=0;
       if( $row_count_organ>0){
       while(($row_organ2=mysqli_fetch_array($result_organ2))!=false)
	   {
	       $organ_group=$row_organ2[0];
	       $organ_title=$row_organ2[1];
		       
	 $sql_organ='SELECT id,t_task_allocation_id,organization_id,organ_name,organ_logo,organ_amount,organ_aamount , created_dt, created_by FROM t_task_allocation_organization WHERE del=1 AND  organization_id="'.$organ_group.'" AND  t_task_allocation_id="'.$task_allocation_id.'" ORDER BY id ASC '; 
	
      $result_organ=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_organ);
	  $counter_organ=0;
	  
	 $organization_part2='';
		  while(($row_organ=mysqli_fetch_array($result_organ))!=false)
	   {
	        $organ_id=$row_organ['id'];
		    $organ_tid=$row_organ['t_task_allocation_id'];
			$organization_id=$row_organ['organization_id'];
			$organ_name=$row_organ['organ_name'];
			$organ_logo=$row_organ['organ_logo'];
			$organ_amount=$row_organ['organ_amount'];
			$organ_aamount=$row_organ['organ_aamount'];
	        $organ_created_dt=$row_organ['created_dt'];
		    $organ_created_by=$row_organ['created_by'];


if($organ_amount!=0 && $organ_aamount!=0)
$or_amount='<table style="font-size:13px;width:150px;border:1px solid #666;" align="center" ><tr ><td colspan="2" align="center" style="border-bottom:1px solid #666;" >Sponsored</td></tr><tr ><td style="border-bottom:1px solid #666;border-right:1px solid #666;" >Planned</td><td style="border-bottom:1px solid #666;">Actual</td></tr><tr ><td style="border-right:1px solid #666;">'.$organ_amount.'</td><td >'.$organ_aamount.'</td></tr></table>';
else if($organ_amount!=0 && $organ_aamount==0)
$or_amount='<p style="font-size:13px;"> Sponsored: '.$organ_amount.'</p>';
else
$or_amount='';
  if($organ_logo!=''){
  $organ_gallery='
     <div id="organ_link_'.$counter_organ.'" style="float:left;width:150px;border:1px solid #999;text-align:center;padding:5px;margin:5px;">';
   
     $organ_gallery.=' <img src="https://cis.apdch.edu.in/files/task_document/'.$organ_logo.'" style="margin:5px;" width="100px" height="100px"  border="0" /><br> ';
	  
	   //$organ_gallery.=$organ_name.''.$or_amount.' </div>';
$organ_gallery.=$organ_name.' </div>';
 }
$organization_part2.=$organ_gallery;
		$counter_organ++;		  
	  }
	 
 $organization_part3.='<div style="clear:both; width:94%;padding-top:5px;"><h3>'.$organ_title.'</h3>'.$organization_part2.'</div>';
 $counter_organ2++;		
	   }//organ2
       }
	  $organization_part=$organization_part3;

$div_organization_print='<div class="div_a4">
<table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table>
<table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Partners / Sponsors</td>
</tr>
</table>
<div class="pbody" > 
 '.$organization_part.'
</div>
 <table cellpadding="0" class="consol_disp signature" cellspacing="0" border="0" width="94%"  ><tr><td width="250px">Process Owner</td><td>Principal</td></tr></table>

 </div>';

 /*************************Photos *************************/

					
	 $sql_photo='SELECT id,t_task_allocation_id,photo_title,photo_pictures,  created_dt, created_by FROM t_task_allocation_photo WHERE del=1 AND  t_task_allocation_id="'.$task_allocation_id.'" ORDER BY id ASC '; 
      $result_photo=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_photo);
	  $row_count_photo= mysqli_num_rows($result_photo);
	  $counter_photo=0;
	  if( $row_count_photo>0){
	      	 $photo_part2='';
		  while(($row_photo=mysqli_fetch_array($result_photo))!=false)
	   {
	        $photo_id=$row_photo['id'];
		    $photo_tid=$row_photo['t_task_allocation_id'];
			$photo_title=$row_photo['photo_title'];
			$photo_pictures=$row_photo['photo_pictures'];
	        $photo_created_dt=$row_photo['created_dt'];
		    $photo_created_by=$row_photo['created_by'];
		    $photo_pictures_li='';
if($photo_pictures!="")
{
 $photo_pictures_lis=explode(',',$photo_pictures);
for($w=0;$w<sizeof($photo_pictures_lis);$w++){
    
     $photo_pictures_li.='
     <div id="photo_gal_'.$photo_id.'_'.$w.'" style="float:left;width:120px;">
     <img src="https://cis.apdch.edu.in/files/task_document/'.$photo_pictures_lis[$w].'" style="margin:5px;" width="100px" height="100px"  border="0" />
     </div>';
}    
 
}
$photo_part2.='<div style="clear:both; width:94%;padding-top:5px;"> 
 <h3>'.$photo_title.'</h3>
 '.$photo_pictures_li.'

</div>';
					$counter_photo++;		  
	  }
	  $photo_part=$photo_part2;
	  }

$div_photo_print='<div class="div_a4">
<table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table>
<table  class="table_1" >
<tr>
<td class="title_2">
'.$e_title.' |  '.$dept_str.' | '.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>
<tr>
  <td class="title_1">Photos</td>
</tr>
</table>
<div class="pbody" > 
 '.$photo_part.'
</div>
 <table cellpadding="0" class="consol_disp signature" cellspacing="0" border="0" width="94%"  ><tr><td width="250px">Process Owner</td><td>Principal</td></tr></table>
 
 </div>';

/***********************Consolidate ********************************/


$div_consolidate_print='<div class="div_a4 mom"><table valign="bottom" class="table_3"><tfoot><tr><th><span  id="print_page_no" style="text-align:center; border: none;">&nbsp;</span></th></tr></tfoot></table>  
<div style=" margin:0px; padding:0px;  width:100%; height:100%; ">
<table width="98%">
<tr>
<td style=" font-size:18px;text-align:left;  ">
 '.$dept_str.'</td>
</tr>
<tr>
  <td style="  font-size:36px;text-align:left;border-bottom:8px solid #000;line-height: 60px;">'.$e_title.'</td>
</tr>
<tr>
  <td style=" font-size:18px;text-align:left;line-height: 30px;  ">'.$date_str.' | '.$ltype_name.' ' .$e_olocation.'</td>
</tr>

</table>
<div><table cellpadding="0" cellspacing="0" border="0" width="100%" style="font-family: Arial, Helvetica, sans-serif;font-size: 14px;line-height: 20px;margin-top:100px" class="signature_con"><tr><td></td><td width="150px">Process Owner</td><td width="150px">Principal</td><td>Correspondent Signature</td></tr></table></div>
  </div>  
'.($e_task==1?''.$task_html:'').'

'.($areschedule_date!='0000-00-00'?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$div_reschedule_print:'').'

'.(($row_count_part>0 && in_array('participants',$f_sevent_list)==true)?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$div_participate_print:'').'
'.(($row_count_organ>0 && in_array('sponsors',$f_sevent_list)==true)?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$div_organization_print:'').'
'.(($result_count_tt>0 && in_array('budget',$f_sevent_list)==true)?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$div_budget_print:'').'
'.(($row_count_process>0 && $approve_html&& in_array('to-do list',$f_sevent_list)==true)?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$approve_html:'').'
 '.(($row_count_process>0 && $t_circular_created!="0000-00-00" && in_array('circular',$f_sevent_list)==true)?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$div_circular_print:'').'
'.(($chief_guest_str!='' && in_array('chief guest',$f_sevent_list)==true)?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$chief_guest_print:'').'
'.(($row_count_agenda>0 && in_array('agenda',$f_sevent_list)==true)?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$div_agenda_print:'').' 
 '.(($t_minutes_meeting!='' && in_array('minutes of meeting',$f_sevent_list)==true)?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$div_minutes_print:'').'
 '.(($fcommittee_details!='' && in_array('attendance',$f_sevent_list)==true)?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$fcommittee_details:'').' 
'.(($letter_document_str!='' && in_array('resources',$f_sevent_list)==true)?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$div_letter_print:'').'
'.($attached_document_str?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$div_document_print:'').'
 '.($t_web_facebook || $t_web_twitter ||$t_web_instagram || $t_web_youtube?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$div_social_print:'').'
'.(($row_count_media>0 && in_array('media content',$f_sevent_list)==true)?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$div_web_print:'').'
'.(($row_count_photo>0 && in_array('gallery',$f_sevent_list)==true)?'<div style="clear:both;height:5px; width:100%; page-break-after: always;"></div>'.$div_photo_print:'').' 

 
                
 </div>
 </div>
 ';

/**************************************/

$style_print2='
<style>

</style>
';

$style_print='
<style>
.div_a4{
 	   min-height:842px; 
 	}
  body{
        margin:0px 40px 0px 60px;
    }	
.title_1{
 	    font-size:36px;text-align:right;border-top:4px solid #000;border-bottom:8px solid #000;line-height: 80px;
 	}
 	
.title_2{
    font-size:18px;text-align:right;line-height: 50px;  
}

.table_1{
  margin-left:10px;width:98%;
}

.table_2{
   font-family: Arial, Helvetica, sans-serif;font-size: 13px;line-height: 20px;margin-left:20px;margin-top: 30px;
    }
    
.table_3{
   width: 98%;
    text-align:right;margin-top: 30px;
}
.pbody{
    width:94%!important;
    border-bottom:none;
    font-family: Arial, Helvetica, sans-serif;
    line-height: 20px;
    height:auto; 
    min-height:500px;
    font-size: 13px!important;
    margin-top:30px;
}
.border_all{
    border-top: 2px solid #808080;
    border-bottom: 2px solid #808080;
    border-left: 2px solid #808080;
    border-right: 2px solid #808080;
}
.border_top{
    border-top: 2px solid #808080;
}
.border_bottom{
    border-bottom: 2px solid #808080;
}
.border_left{
    border-left: 2px solid #808080;padding-right:5px; padding-left:5px;
   
}
.border_right{
    border-right: 2px solid #808080;
 padding-right:5px; padding-left:5px;
}

.signature{
    font-family: Arial, Helvetica, sans-serif;font-size: 14px;line-height: 20px;margin-top:100px; margin-left: 30px;
}


@media print {
    @page {
     
      margin:40px;
    }
    body{
        width:800px!important;
    }
#print_page_no {	font-family: Arial, Helvetica, sans-serif;	font-size: 14px;	color: #fff;	margin: 0px;	padding: 5px;background-color:#000;}
#print_page_no:after{counter-increment:section;content:  counter(section);
}

.container_group{ page-break-inside: avoid; }
    
}
</style>';
$style_print1='
<style>
.div_a4{
 	   min-height:842px; 
 	}
   body{
        margin:0px 40px 0px 60px;
    }	
.title_1{
 	    font-size:36px;text-align:right;border-top:4px solid #000;border-bottom:8px solid #000;padding-right:20px;line-height: 80px;
 	}
 	
.title_2{
    font-size:18px;text-align:right;padding-right:20px;line-height: 50px;  
}

.table_1{
  margin-left:10px;width:98%;
}

.table_2{
   font-family: Arial, Helvetica, sans-serif;font-size: 13px;line-height: 20px;margin-left:20px;margin-top: 30px;
}
    
.table_3{
    width: 98%;
    text-align:right;margin-top: 30px;
}
.pbody{
     width:94%!important;
    border-bottom:none;
    font-family: Arial, Helvetica, sans-serif;
    line-height: 20px;
    height:auto; 
    min-height:500px;
    font-size: 13px!important;
    margin-top:30px;
}
.signature{
    font-family: Arial, Helvetica, sans-serif;font-size: 14px;line-height: 20px;margin-top:100px; margin-left: 30px;
}
.border_all{
    border-top: 1px solid #808080;
    border-bottom: 1px solid #808080;
    border-left: 1px solid #808080;
    border-right: 1px solid #808080;
}
.border_top{
    border-top: 1px solid #808080;
}
.border_bottom{
    border-bottom: 1px solid #808080;
}
.border_left{
    border-left: 1px solid #808080;padding-right:5px; padding-left:5px;
}
.border_right{
    border-right: 1px solid #808080;padding-right:5px; padding-left:5px;
}

@media print {
    @page {
     
      margin:40px;
    }
    body{
        width:800px!important;
        counter-reset:section;
    }
    table{border:1px solid black}
#print_page_no {	font-family: Arial, Helvetica, sans-serif;	font-size: 14px;	color: #fff;	margin: 5px;	padding: 0px;background-color:#000;}
#print_page_no:after{counter-increment:section;content:  counter(section);}

.container_group{ page-break-inside: avoid; }

    .consol_disp   { display:none; }
    .pbody{border-bottom:0px!important;}
    }</style>';
$approve_content_data.='
               <div id="approve_count_'.$task_counter.'" style="display:none;">'.$style_print.$approve_html.'</div>
               <div id="participate_count_'.$task_counter.'" style="display:none;">'.$style_print.$div_participate_print.'</div>
               <div id="agenda_count_'.$task_counter.'" style="display:none;">'.$style_print.$div_agenda_print.'</div>
               <div id="circular_count_'.$task_counter.'" style="display:none;">'.$style_print.$div_circular_print.'</div>
               <div id="minutes_count_'.$task_counter.'" style="display:none;">'.$style_print.$div_minutes_print.'</div>
               <div id="web_count_'.$task_counter.'" style="display:none;">'.$style_print.$div_web_print.'</div>
               <div id="social_count_'.$task_counter.'" style="display:none;">'.$style_print.$div_social_print.'</div>
               <div id="budget_count_'.$task_counter.'" style="display:none;">'.$style_print.$div_budget_print.'</div>
               <div id="reschedule_count_'.$task_counter.'" style="display:none;">'.$style_print.$div_reschedule_print.'</div>
               <div id="task_count_'.$task_counter.'" style="display:none;">'.$style_print.$task_html.'</div> 
               <div id="organ_count_'.$task_counter.'" style="display:none;">'.$style_print.$div_organization_print.'</div> 
               <div id="document_count_'.$task_counter.'" style="display:none;">'.$style_print.$div_document_print.'</div> 
               <div id="letter_count_'.$task_counter.'" style="display:none;">'.$style_print.$div_letter_print.'</div> 
               <div id="chief_guest_count_'.$task_counter.'" style="display:none;">'.$style_print.$chief_guest_print.'</div>
                <div id="photo_count_'.$task_counter.'" style="display:none;">'.$style_print.$div_photo_print.'</div>
                <div id="attendance_count_'.$task_counter.'" style="display:none;">'.$style_print.$fcommittee_details.'</div>
               <div id="consolidate_count_'.$task_counter.'" style="display:none;">'.$style_print.$style_print2.$div_consolidate_print.'</div>';   

        	
    	 
    	 

        			echo '<div class="col-sm-3">
        			
        			<div class="ft-mtask"> <span class="ft-close-modal">'.$areschedule_str.'</span>
                    <div class="ft-mtask-content"> 
                    <div class="row-wrapper">
                    <p class="mtask-categroy">' . $event_cat_list[$e_category] .' | '. $event_type_list[$e_type] .'</p>
                    <h2 class="mtask-title">' . $e_title . '</h2>
                    </div>
                     Created at '.$event_date.'<br>'.$dept_str.'<br>'.$reschedule_str.': '.$date_str.'<br>Status: '.$status_name_array[$l_status].' 
                     
                     <table class="table table-bordered nopadding"> 
                    '.($e_task==1?'<tr ><td> Event Information Created On: '.date('d-M-Y',strtotime($e_task_created)).'</td><td><a style="cursor:pointer;" onClick="callPrintContent(\'task_count_'.$task_counter.'\',\'\',\'idcard_style_id\')" > Print</a></td></tr>':'').' 
                    '.($areschedule_date!='0000-00-00'?' <tr ><td>Rescheduled On: '.date('d-M-Y',strtotime($areschedule_date)).' </td><td><a  style="cursor:pointer;" onClick="callPrintContent(\'reschedule_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').' 
                    
                    '.(($row_count_part>0 && in_array('participants',$f_sevent_list)==true)?' <tr ><td>Particpants Created On: '.date('d-M-Y',strtotime($participator_created_dt)).' </td><td><a  style="cursor:pointer;" onClick="callPrintContent(\'participate_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').' 
                    '.(($row_count_organ>0 && in_array('sponsors',$f_sevent_list)==true)?' <tr ><td>Partners Created On: '.date('d-M-Y',strtotime($organ_created_dt)).' </td><td><a  style="cursor:pointer;" onClick="callPrintContent(\'organ_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').'
                    '.(($result_count_tt>0 && in_array('budget',$f_sevent_list)==true)?' <tr ><td>Budget Created On: '.date('d-M-Y',strtotime($budget_created_date)).' </td><td><a  style="cursor:pointer;" onClick="callPrintContent(\'budget_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').' 
                    
                    '.(($row_count_process>0 && $approve_html&& in_array('to-do list',$f_sevent_list)==true)?'<tr ><td> To-Do List Created On: '.date('d-M-Y',strtotime($t_created_dt)).'</td><td><a style="cursor:pointer;" onClick="callPrintContent(\'approve_count_'.$task_counter.'\',\'\',\'\')" > Print</a></td></tr>':'').'
                    '.(($row_count_process>0 && $t_circular_created!="0000-00-00" && in_array('circular',$f_sevent_list)==true)?'<tr ><td> Circular Created On: '.date('d-M-Y',strtotime($t_circular_created)).'</td><td><a  style="cursor:pointer;" onClick="callPrintContent(\'circular_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').' 
                    '.(($chief_guest_str!='' && in_array('chief guest',$f_sevent_list)==true)?' <tr ><td>Chief Guest</td><td><a style="cursor:pointer;" onClick="callPrintContent(\'chief_guest_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').'
                    '.(($row_count_agenda>0 && in_array('agenda',$f_sevent_list)==true)?'<tr ><td> Agenda Created On: '.date('d-M-Y',strtotime($agenda_created_dt)).'</td><td><a  style="cursor:pointer;" onClick="callPrintContent(\'agenda_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').' 
                    '.(($t_minutes_meeting!='' && in_array('minutes of meeting',$f_sevent_list)==true)?' <tr ><td>Minutes of Meeting'.(($t_minutes_created!='0000-00-00' && $t_minutes_created)?' Created On: '.date('d-M-Y',strtotime($t_minutes_created)):'').' </td><td><a style="cursor:pointer;" onClick="callPrintContent(\'minutes_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').'
                    '.(($fcommittee_details!='' && in_array('attendance',$f_sevent_list)==true)?' <tr ><td>Attendance </td><td><a style="cursor:pointer;" onClick="callPrintContent(\'attendance_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').' 
                    '.(($letter_document_str!='' && in_array('resources',$f_sevent_list)==true)?' <tr ><td>Task Resources</td><td><a style="cursor:pointer;" onClick="callPrintContent(\'letter_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').'
                    '.($attached_document_str!='' ?' <tr ><td>Task Document</td><td><a style="cursor:pointer;" onClick="callPrintContent(\'document_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').'
                    
                    '.(($t_web_facebook || $t_web_twitter ||$t_web_instagram || $t_web_youtube)?' <tr ><td>Social Content Created On: '.date('d-M-Y',strtotime($t_web_created_dt)).'</td><td><a style="cursor:pointer;" onClick="callPrintContent(\'social_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').'  
                    '.(($row_count_media>0 && in_array('media content',$f_sevent_list)==true)?' <tr ><td>Media Content Created On: '.date('d-M-Y',strtotime($t_web_created_dt)).'</td><td><a style="cursor:pointer;" onClick="callPrintContent(\'web_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').' 
                    '.(($row_count_photo>0 && in_array('gallery',$f_sevent_list)==true)?' <tr ><td>Photos Created On: '.date('d-M-Y',strtotime($photo_created_dt)).' </td><td><a  style="cursor:pointer;" onClick="callPrintContent(\'photo_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').'
                    '.($e_task==1?' <tr style="display:none"><td>Consolidate </td><td><a style="cursor:pointer;" onClick="callPrintContent(\'consolidate_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a></td></tr>':'').'
                    '.($e_task==1?' <tr ><td>ConsolidatePDF </td><td><a style="cursor:pointer;" href="task_manage_pdf_report.php?id='.$task_allocation_id.'&type=pdf" target="_SELF"> PDF</a>
                    <a style="cursor:pointer;" onClick="callPrintContent(\'consolidate_count_'.$task_counter.'\',\'0\',\'idcard_style_id\')" > Print</a>
                    </td></tr>':'').' 
                    </table>   
                    </div>
                    </div>  
                          </div>';
			    $task_counter++;
			    if($task_counter%4==0) echo '</div><div class="row">';
}        
              }       
          } 
        
       


 
               
               
?>
	 <textarea id="idcard_style_id" style="display:none;"><?PHP $style_txt="<link href='css/circular.css?v=2' rel='stylesheet' type='text/css' />"; echo htmlentities($style_txt, ENT_QUOTES); ?></textarea>  </div> 
	 </div>
          </form>  <?PHP echo $approve_content_data ?></div>
					

                  	
                  	  </section>
                  </div>
				</aside>   	  
              </div>
          </section>
      </section>
      <!--main content end-->
  </section>

 
     </section>

  <?PHP  echo $basic_js_details_array['basic'].$basic_js_details_array['drop_down'].$basic_js_details_array['advance'].$basic_js_details_array['date_picker'];;
  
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
   $(function(){
     $('#search_category').change(function(){}).multipleSelect({ });
     setDatepicker("#from_date","#to_date");
   });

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
startDate: "'"+frval+"'"  , endDate: "'"+trval+"'" });
}
else {
  $( trange ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0 , endDate: "'"+trval+"'"    });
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
startDate: "'"+frval+"'" , endDate: "'"+trval+"'"   });
}
});

}

</script>	 
</body>
</html>