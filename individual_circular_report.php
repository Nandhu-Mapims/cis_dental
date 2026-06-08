<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
  if($_POST['Submit']=='Go')
  {
    $a_year=$_POST['a_year'];
    $search_by=$_POST['search_by'];
    $search_input=$_POST['search_input'];
    $search_category=$_POST['search_category'];
    $front_enable=$_POST['front_enable'];
    $back_enable=$_POST['back_enable'];
    $circular_id=$_POST['circular_id']; 
    $current_date=date('Y-m-d');
    
    
    if($circular_id && is_numeric($circular_id))
	{
		
	$sql='SELECT * FROM  circular_tb WHERE del=1 and id="'.$circular_id.'" ';
	$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
	$rows=mysqli_fetch_array($result);
	$f_circular_id = $rows['id'];
	$f_circular_title= $rows['title'];
	$f_circular_s_title= $rows['s_title'];
	$f_circular_c_date= $rows['c_date'];
	$f_circular_to_date= $rows['to_date'];
	$f_circular_a_for= $rows['a_for'];
	$f_circular_c_format= $rows['c_format'];
	$f_circular_dear_include= $rows['dear_include'];
	$f_circular_address_type= $rows['address_type'];
	$f_circular_description= $rows['description'];
    $c_signature= $rows['c_signature'];
    $f_c_venue= $rows['c_venue'];
    $c_signature_list=explode(',',$c_signature);
    
    $c_acknowledge=$rows['c_acknowledge'];
    
    $f_circular_from=$rows['c_from'];
	
	$f_circular_title=stripslashes($f_circular_title);
	$f_circular_s_title=stripslashes($f_circular_s_title);
	$f_circular_a_for=stripslashes($f_circular_a_for);
	$f_circular_c_format=stripslashes($f_circular_c_format);
	$f_circular_dear_include=stripslashes($f_circular_dear_include);
	$f_circular_address_type=stripslashes($f_circular_address_type);
	$f_circular_description=stripslashes($f_circular_description);
	$f_c_venue=($f_c_venue?'<p>Venue: '. stripslashes($f_c_venue).'</p><br>':'');
	if($f_circular_to_date && $f_circular_to_date!='0000-00-00')$f_circular_to_date=date('d M Y',strtotime($f_circular_to_date));
        
    $scount=sizeof($c_signature_list);
    $talign='center';
    $row_width=100;
    $signature_row='';
    
    
    $department_array=array();
    $designation_array=array();
    $sql_section='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
    $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
    while(($row_section=mysqli_fetch_array($result_section))!=false)
    {
    $c_id=$row_section['id'];
    $category_name=$row_section['name'];
    $category_name=stripslashes($category_name);
    $department_array[$c_id]=$category_name;
    }
    $sql_section='SELECT * FROM  staff_desg_master WHERE  del=1 ORDER BY d_order ASC';
    $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
    while(($row_section=mysqli_fetch_array($result_section))!=false)
    {
    $c_id=$row_section['id'];
    $category_name=$row_section['name'];
    $category_name=stripslashes($category_name);
    $designation_array[$c_id]=$category_name;
    }
    $student_subject_details='';
    $result_found_count=0;
    $sql_sub='';
    
    $overview_tr_heading_str='';
    $viewedlist_tr_heading_str='';
    $pending_list_tr_heading_str='';
    
    $ack_type="";
    if($c_acknowledge==1)
    {
        $ack_type="Acknowledge";
        $overview_tr_heading_str='<tr>
            <th>Total Circular Viewers</th>
    		<th>Total Viewed</th>
    		<th>Pending View</th>
    		<th>Total Acknowledged</th>
    		<th>Total Acknowledge Pending</th>
        </tr>';
        
        $viewedlist_tr_heading_str='<tr>
            <th>S.No</th>
    		<th>Staff ID</th>
    		<th>Staff Name</th>
    		<th>Department & Designation</th>
    		<th>Viewed Date</th>
    		<th>Acknowledge Status</th>
    		<th>Acknowledge Date</th>
        </tr>';
        
        
    }
    else if($c_acknowledge==2)
    {
       $ack_type="Acknowledge & Reply";  
       $overview_tr_heading_str='<tr>
            <th>Total Circular Viewers</th>
    		<th>Total Viewed</th>
    		<th>Pending View</th>
    		<th>Total Acknowledged</th>
    		<th>Total Acknowledge Pending</th>
        </tr>';
        
        $viewedlist_tr_heading_str='<tr>
            <th>S.No</th>
    		<th>Staff ID</th>
    		<th>Staff Name</th>
    		<th>Department & Designation</th>
    		<th>Viewed Date</th>
    		<th>Acknowledge Status</th>
    		<th>Acknowledge Date</th>
        </tr>';
    }
    else
    {
       $ack_type="None";
       $overview_tr_heading_str='<tr>
            <th>Total Circular Viewers</th>
    		<th>Total Viewed</th>
    		<th>Pending View</th>
    		
        </tr>';
        
        $viewedlist_tr_heading_str='<tr>
            <th>S.No</th>
    		<th>Staff ID</th>
    		<th>Staff Name</th>
    		<th>Department & Designation</th>
    		<th>Viewed Date</th>
    		
        </tr>';
    }
    
    $final_data='';
    
    
    
    
    	$sql='SELECT * FROM  circular_tb WHERE del=1 AND id="'.$f_circular_id.'" ';
		
// 		echo $sql;
		
		$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
 $row_count= mysqli_num_rows($result);
 if($row_count>0){
		while(($rows=mysqli_fetch_array($result))!=false)
	   {
			$p_id = $rows['id'];
			 $p_title= $rows['title'];
			  $p_from_date= $rows['c_date'];
			 $p_a_for= $rows['a_for'];
            $p_c_status=$rows['c_status'];
            $p_from_dept=$rows['c_from'];
            $p_to_dept=$rows['to_dept'];
            $p_to_staff=$rows['to_staff'];
            $c_acknowledge=$rows['c_acknowledge'];
            $sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
              $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
              $row_c_academic=mysqli_fetch_array($result_c_academic);
              $ugr_ayear=$row_c_academic['ug_academic_year'];
              $uga_ayear=$row_c_academic['uga_academic_year'];
              $pg_ayear=$row_c_academic['pg_academic_year'];
              
            
            $department_list=array();
            if($p_from_dept)
            {
                $department_list=explode(",",$p_to_dept);
                
            }
            
            $staff_list=array();
            
            if($p_to_staff)
            {
              $staff_list=explode(",",$p_to_staff);  
            }
            
            $to_dept_list="";
            
            $department_id_str='';
            $i=0;
            foreach($department_list as $did)
            {
                if($department_array[$did]!="")
                {
                   $i++;
                    if($i<=3)
                    {
                   $to_dept_list.= $department_array[$did].",";
                    } 
                }
            //   $to_dept_list.= $department_array[$did].",";
               $department_id_str.=' B.department="'.$did.'" OR';  
            }
            
            if($department_id_str)
            {
                $department_id_str=" AND (".substr($department_id_str,0,-2).")";
            }
            
            $staff_count=0;
            
            $student_count=0;
            
            $cur_date=date("Y-m-d");
            
            $total_viewed_count=0;
            
            $viewed_staff_count=0;
            $viewed_student_count=0;
            
            $ack_count=$replied_count=0;
            
            $ack_staff_count=$ack_student_count=0;
            
            $reply_staff_count=$reply_student_count=0;
            
            $viewed_list_staff_td_data='';
            $viewed_list_student_td_data='';
            $pending_list_staff_td_data='';
            $pending_list_student_td_data='';
            
            if($p_a_for=="all" || $p_a_for=='staff')
            {
                if($p_to_dept=="")
                {
                    $staff_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT id FROM staff_profile_tb WHERE del=1 AND(releaving_date='0000-00-00' OR releaving_date>'$cur_date')"));
                    $staff_sel=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT * FROM staff_profile_tb WHERE del=1 AND(releaving_date='0000-00-00' OR releaving_date>'$cur_date')");
                    if($staff_count>0)
                    {
                        $pe_staff=0;
                       while(($staff_res=mysqli_fetch_array($staff_sel)) !=false)
                       {
                           
                           
                           $stid=$staff_res['id'];
                           $staffid=$staff_res['staff_id'];
                           $staff_name=$staff_res['staff_name'];
                           $staff_initial=$staff_res['staff_initial'];
                           
                           $dept_design_res=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT department,designation FROM `staff_designation_tb` WHERE del=1 AND staff_id='$stid'"));
                           $depart_name=$department_array[$dept_design_res[0]];
                           $designation_name=$designation_array[$dept_design_res[1]];
                           $staff_viewed_sel=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.id FROM staff_profile_tb AS A INNER JOIN circular_read_tb AS B ON A.staff_id=B.staff_id WHERE A.del=1 AND B.del=1 AND B.c_read>1 AND B.circular_id='$p_id' AND B.staff_id='$staffid' ");
                           
                           if(mysqli_num_rows($staff_viewed_sel)>0)
                           {
                               
                           }
                           else
                           {
                               $pe_staff++;
                               
                              $pending_list_staff_td_data.='
                              <tr>
                                <td>'.$pe_staff.'</td>
                                <td>'.$staffid.'</td>
                                <td>'.$staff_name.' '.$staff_initial.'</td>
                                <td>'.$depart_name.' & '.$designation_name.'</td>
                              </tr>
                              '; 
                           }
                           
                           
                       }
                    }
                    
                }
                
                if($p_to_dept)
                {
                    if($p_to_staff=="")
                    {
                      $staff_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],'select A.id FROM staff_profile_tb AS A INNER JOIN staff_designation_tb AS B ON B.staff_id=A.id WHERE  A.del=1 AND B.del=1 AND (A.releaving_date="0000-00-00" or A.releaving_date>"'.$cur_date.'") '.$department_id_str.' '));
                      $staff_sel=mysqli_query($GLOBALS["__CIS_MYSQLI"],'select DISTINCT A.id,A.staff_id,A.staff_name,A.staff_initial FROM staff_profile_tb AS A INNER JOIN staff_designation_tb AS B ON B.staff_id=A.id WHERE  A.del=1 AND B.del=1 AND (A.releaving_date="0000-00-00" or A.releaving_date>"'.$cur_date.'") '.$department_id_str.'  ');
                    //   echo 'select A.id,A.staff_id,A.staff_name,A.staff_initial FROM staff_profile_tb AS A INNER JOIN staff_designation_tb AS B ON B.staff_id=A.id WHERE  A.del=1 AND B.del=1 AND (A.releaving_date="0000-00-00" or A.releaving_date>"'.$cur_date.'") '.$department_id_str.' GROUP BY B.department ';
                    
                        if($staff_count>0)
                        {
                            $pe_staff=0;
                            $view_staff=0;
                           while(($staff_res=mysqli_fetch_array($staff_sel)) !=false)
                           {
                               
                               
                               $stid=$staff_res['id'];
                               $staffid=$staff_res['staff_id'];
                               $staff_name=$staff_res['staff_name'];
                               $staff_initial=$staff_res['staff_initial'];
                               
                               $dept_design_res=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT department,designation FROM `staff_designation_tb` WHERE del=1 AND staff_id='$stid'"));
                               $depart_name=$department_array[$dept_design_res[0]];
                               $designation_name=$designation_array[$dept_design_res[1]];
                               $staff_viewed_sel=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.id,B.updated_dt FROM staff_profile_tb AS A INNER JOIN circular_read_tb AS B ON A.staff_id=B.staff_id WHERE A.del=1 AND B.del=1 AND B.c_read>1 AND B.circular_id='$p_id' AND B.staff_id='$staffid' ");
                               
                               if(mysqli_num_rows($staff_viewed_sel)>0)
                               {
                                   $staff_viewed_res=mysqli_fetch_array($staff_viewed_sel);
                                   $viewed_date=date('d-m-Y',strtotime($staff_viewed_res[1]));
                                   $view_staff++;
                                  $viewed_list_staff_td_data.=' <tr>
                                    <td>'.$view_staff.'</td>
                                    <td>'.$staffid.'</td>
                                    <td>'.$staff_name.' '.$staff_initial.'</td>
                                    <td>'.$depart_name.' & '.$designation_name.'</td>
                                    <td>'.$viewed_date.'</td>
                                  </tr>';
                               }
                               else
                               {
                                   $pe_staff++;
                                   
                                  $pending_list_staff_td_data.='
                                  <tr>
                                    <td>'.$pe_staff.'</td>
                                    <td>'.$staffid.'</td>
                                    <td>'.$staff_name.' '.$staff_initial.'</td>
                                    <td>'.$depart_name.' & '.$designation_name.'</td>
                                  </tr>
                                  '; 
                               }
                               
                               
                           }
                        }
                    }
                    
                    if($p_to_staff)
                    {
                        $staff_count=sizeof($staff_list);
                    }
                   
                }
                
                if($p_a_for=="all")
                {
                   
                   $ugr_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT A.id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id INNER JOIN basic_setup_course_tb AS C ON C.id=B.course_id WHERE A.del=1 AND B.del=1 AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cur_date') AND B.academic_year='$ugr_ayear' AND B.academic_batch='regular'  AND C.course_name='U.G' AND C.del=1 ")) ;
                   
                   $uga_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT A.id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id INNER JOIN basic_setup_course_tb AS C ON C.id=B.course_id WHERE A.del=1 AND B.del=1 AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cur_date') AND B.academic_year='$uga_ayear' AND B.academic_batch='additional'  AND C.course_name='U.G' AND C.del=1 ")) ;
                   $pg_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT A.id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id INNER JOIN basic_setup_course_tb AS C ON C.id=B.course_id WHERE A.del=1 AND B.del=1 AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cur_date') AND B.academic_year='$pg_ayear' AND B.academic_batch='regular' AND C.course_name='P.G'  AND C.del=1 ")) ;
                   $student_count=$ugr_count+$uga_count+$pg_count;
                }
                
                
                $viewed_staff_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.id FROM staff_profile_tb AS A INNER JOIN circular_read_tb AS B ON A.staff_id=B.staff_id WHERE A.del=1 AND B.del=1 AND B.c_read>1 AND B.circular_id='$p_id' "));
                
                $viewed_student_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.id FROM student_profile_tb AS A INNER JOIN circular_read_tb AS B ON A.register_no=B.staff_id WHERE A.del=1 AND B.del=1 AND B.c_read>1 AND B.circular_id='$p_id' "));
                
                if($c_acknowledge>0 )
                {
                    $ack_staff_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.id FROM staff_profile_tb AS A INNER JOIN circular_read_tb AS B ON A.staff_id=B.staff_id WHERE A.del=1 AND B.del=1 AND B.c_acknowledge>0 AND B.circular_id='$p_id' "));
                
                $ack_student_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.id FROM student_profile_tb AS A INNER JOIN circular_read_tb AS B ON A.register_no=B.staff_id WHERE A.del=1 AND B.del=1 AND B.c_acknowledge>0 AND B.circular_id='$p_id' "));
                }
                
                if($c_acknowledge==2)
                {
                    // $reply_staff_count=$reply_student_count=0;
                    
                    $reply_staff_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.id FROM staff_profile_tb AS A INNER JOIN circular_read_tb AS B ON A.staff_id=B.staff_id WHERE A.del=1 AND B.del=1 AND B.c_acknowledge=2 AND B.ack_reply!='' AND B.circular_id='$p_id' "));
                
                $reply_student_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.id FROM student_profile_tb AS A INNER JOIN circular_read_tb AS B ON A.register_no=B.staff_id WHERE A.del=1 AND B.del=1 AND B.c_acknowledge=2 AND B.ack_reply!='' AND B.circular_id='$p_id' "));
                }
                
            }
            
            
             if($p_a_for=="student")
                {
                   
                //   $student_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1  AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cur_date') AND (B.academic_year='$ugr_ayear' OR B.academic_year='$uga_ayear' OR B.academic_year='$pg_ayear') ")) ;
                   
                //   echo  "SELECT A.id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1  AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cur_date') AND (B.academic_year='$ugr_ayear' OR B.academic_year='$uga_ayear' OR B.academic_year='$pg_ayear') ";
                
                    $ugr_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT A.id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id INNER JOIN basic_setup_course_tb AS C ON C.id=B.course_id WHERE A.del=1 AND B.del=1 AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cur_date') AND B.academic_year='$ugr_ayear' AND B.academic_batch='regular' AND C.course_name='U.G' AND C.del=1 ")) ;
                   
                   $uga_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT A.id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id INNER JOIN basic_setup_course_tb AS C ON C.id=B.course_id WHERE A.del=1 AND B.del=1 AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cur_date') AND B.academic_year='$uga_ayear' AND B.academic_batch='additional' AND C.course_name='U.G' AND C.del=1 ")) ;
                   $pg_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT DISTINCT A.id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id INNER JOIN basic_setup_course_tb AS C ON C.id=B.course_id WHERE A.del=1 AND B.del=1 AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cur_date') AND B.academic_year='$pg_ayear' AND B.academic_batch='regular' AND C.course_name='P.G' AND C.del=1 ")) ;
                   $student_count=$ugr_count+$uga_count+$pg_count;
                   
                   $viewed_student_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.id FROM student_profile_tb AS A INNER JOIN circular_read_tb AS B ON A.register_no=B.staff_id WHERE A.del=1 AND B.del=1 AND B.c_read>1 AND B.circular_id='$p_id' "));
                   
                        if($c_acknowledge>0 )
                        {
                            
                        
                        $ack_student_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.id FROM student_profile_tb AS A INNER JOIN circular_read_tb AS B ON A.register_no=B.staff_id WHERE A.del=1 AND B.del=1 AND B.c_acknowledge>0 AND B.circular_id='$p_id' "));
                        }
                   
                        if($c_acknowledge==2)
                        {
                            // $reply_staff_count=$reply_student_count=0;
                            
                            
                        
                        $reply_student_count=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.id FROM student_profile_tb AS A INNER JOIN circular_read_tb AS B ON A.register_no=B.staff_id WHERE A.del=1 AND B.del=1 AND B.c_acknowledge=2 AND B.ack_reply!='' AND B.circular_id='$p_id' "));
                        }
                }
                
                 
            
            $total_viewed_count=$viewed_student_count+$viewed_staff_count;
            
            $total_viewers=0;
            
            $total_viewers=$student_count+$staff_count;
            
            $ack_count=$ack_staff_count+$ack_student_count;
            
            $replied_count=$reply_staff_count+$reply_student_count;
            
            $to_dept_list=$to_dept_list?substr($to_dept_list,0,-1):"";
            $dept_name=$department_array[$p_from_dept];
            
            if($i>3)
            {
              $to_dept_list=$to_dept_list."...........";  
            } 

			$p_from_date = date("d-m-Y",strtotime ($p_from_date)); 
// 			echo '<tr class="odd gradeX" >
// 					      <td >'.ucwords($p_title).'</td>
                                
//                                 <td align="right">'.$p_from_date.'</td>
								
								 
// 								 <td >'.($p_c_status==1?'Approved':'Pending').'</td>
								 
// 								 <td >'.$dept_name.'</td>
// 								 <td >'.$to_dept_list.'</td>
								 
//                                   <td >'.ucwords($p_a_for).'</td>
//                                   <td align="right">'.$total_viewers.'</td>
//                                   <td align="right">'.$total_viewed_count.'</td>
//                                   <td align="right">'.($total_viewers-$total_viewed_count).'</td>
//                                   <td align="right">'.$ack_count.'</td>
//                                   <td align="right">'.$replied_count.'</td>
                                  
								
//                           </tr>';
                   
						   $counter++;
			}

			}
			
			$overview_td_ack_str='';
			if($c_acknowledge>0 )
            {
               $overview_td_ack_str='<td align="right">'.$ack_count.'</td>
        <td align="right">'.($total_viewers-$ack_count).'</td>'; 
            }
    
    $final_data='
    <div class="col-sm-12">
        <h4>Individual Circular Report(Acknowledge Type: '.$ack_type.')</h4>
        <h4>Circular Title : '.$f_circular_title.'</h4>
        <h4>Date : '.date('d-m-Y',strtotime($f_circular_c_date)).'</h4>
        <h4>Circular Department : '.$department_array[$f_circular_from].'</h4>
    </div>
    
    <div class="col-sm-12">
        <h4>Overview</h4>
        <table border="0" cellpadding="5" cellspacing="0" class="table table-bordered" id="sample_1">
        
        '.$overview_tr_heading_str.'
        <tr>
        <td align="right">'.$total_viewers.'</td>
        <td align="right">'.$total_viewed_count.'</td>
        <td align="right">'.($total_viewers-$total_viewed_count).'</td>
        '.$overview_td_ack_str.'
        </tr>
        
        </table>
                        
    </div>
    
    <div class="col-sm-12">
        <h4>Viewed List</h4>
        <table border="0" cellpadding="5" cellspacing="0" class="table table-bordered" id="sample_1">
        <thead>
        '.$viewedlist_tr_heading_str.'
        </thead>
        '.$viewed_list_staff_td_data.'
        </table>
                        
    </div>
    
    <div class="col-sm-12">
        <h4>Pending List</h4>
        <table border="0" cellpadding="5" cellspacing="0" class="table table-bordered" id="sample_1">
        <thead>
        <tr>
            <th>S.No</th>
    		<th>Staff ID</th>
    		<th>Staff Name</th>
    		<th>Department & Designation</th>
    	</tr>
    	
        </thead>
        '.$pending_list_staff_td_data.'
        </table>
                        
    </div>
    
    ';
    
    // if($scount>0){ 
    // $row_width=floor(100/$scount);
    // if($scount==1)$talign='right';
    // foreach($c_signature_list as $sign_id){
    //     $sql_sign=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT name, attach FROM  circular_setup WHERE del=1 AND id="'.$sign_id.'"')); 
    //     $copyto=$sql_sign['name']; 
    //     $attach=$sql_sign['attach']; 
    //     $signature_row.='<td align="'.$talign.'" width="'.$row_width.'">
    //     '.($attach?'<img src="files/certificate/sign/'.$attach.'" class="asignimg" />':'').'
    //     <p class="asign">'.$copyto.'</p>
    //     </td>';

    // }
    // }
    // if($signature_row){
    //     $signature_row='<table cellpadding="0" cellspacing="0" border="0" width="100%" ><tr>'.$signature_row.'</tr></table>';
    // }
	
	  
    // if($f_circular_c_format=='format3')
    // $container_style='background: url(files/certificate/letterhead_color_circular.jpg);  background-size:  100%; ';
    // else if($f_circular_c_format=='format2')
    // $container_style='background: url(files/certificate/letterhead_bw_circular_bottom.jpg);  background-size:  100%; ';
    // else
    // $container_style='background: url(files/certificate/letterhead_bw_circular.jpg);  background-size:  100%; ';
	  
    
    // if($search_by=='roll_no')
    // {
    // $search_input_temp=explode(',',$search_input);
    // for($i=0;$i<sizeof($search_input_temp);$i++)
    // {
    // $search_input_temp[$i]=trim($search_input_temp[$i]);
    // if($search_input_temp[$i]!='')
    // {
    // $search_input_list.= ' staff_id="'.$search_input_temp[$i].'" OR';
    // }
    // }
    // if($search_input_list)
    // {
    // $search_input_list=substr($search_input_list,0,-2);
    // $search_input_list=" AND ( $search_input_list ) ";
    // }
    // $sql_sub="SELECT * FROM staff_profile_tb WHERE del=1 AND (releaving_date ='0000-00-00' OR releaving_date>DATE(NOW())) $search_input_list ORDER BY staff_id";
    // }
    // else if($search_by=='category' && $search_category)
    // {
    // $sql_sub="SELECT * FROM staff_profile_tb WHERE del=1 AND job_category='$search_category' AND (releaving_date ='0000-00-00' OR releaving_date>DATE(NOW())) ORDER BY staff_id";
    // }

//     if($sql_sub)
//     {
//     $final_student_circular='';
//     $total_student_count=0;
//     $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
//     $counter=0;
//     $t_count=mysqli_num_rows($result_sub);
//     while(($row_section=mysqli_fetch_array($result_sub))!=false)
//     {
//         $total_student_count++;
//         $s_id=$row_section['id'];
//         $staff_id=$row_section['staff_id'];
//         $name_title=$row_section['staff_title'];
//         $staff_name=$row_section['staff_name'];
//         $staff_initial=$row_section['staff_initial'];
//         $staff_bg=$row_section['staff_bg'];
//         $staff_dob=$row_section['staff_dob'];
//         $mobile=$row_section['mobile_1'];
//         $email_id=$row_section['email_id'];
//         $father_name=$row_section['father_name'];
//         $district=$row_section['district'];
//         $pincode=$row_section['pincode'];
//         $post=$row_section['post'];
//         $state=$row_section['state'];
//         $street=$row_section['street'];
//         $taluk=$row_section['taluk'];
//         $door_no=$row_section['door_no'];
//         $staff_gender=$row_section['staff_gender'];
        
//         $addr['door_no']=$door_no;
// 		$addr['street']=$street;
// 		$addr['post']=$post;
// 		$addr['taluk']=$taluk;
// 		$addr['district']=$district;
// 		$addr['state']=$state;
// 		$addr['pincode']=$pincode;
// 		$addr['mobile']=$mobile;
        



//     $staff_name=stripslashes($staff_name);
//     $staff_initial=stripslashes($staff_initial);

//     $door_no=trim(stripslashes($door_no));
//     $street=trim(stripslashes($street));
//     $post=trim(stripslashes($post));
//     $taluk=trim(stripslashes($taluk));
//     $district=trim(stripslashes($district));
//     $state=trim(stripslashes($state));
//     $pincode=trim(stripslashes($pincode));
    
//     if($name_title)$name_title.='. ';
//     $staff_name=trim(addslashes($name_title.' '.strtoupper(strtolower($staff_name.' '.$staff_initial)))); 
//     $father_name=trim(addslashes(strtoupper(strtolower($father_name))));
// 	if(strtolower($staff_gender)=='female')
// 	{
// 	$fr_so_do='D/o. ';
// 	$fr_his_her='her';
// 	$fr_he_she='she'; 
// 	}
// 	else if(strtolower($staff_gender)=='male')
// 	{
// 	$fr_so_do='S/o. ';
// 	$fr_his_her='his';
// 	$fr_he_she='he'; 
// 	}
// 	else
// 	{
// 	$fr_so_do='';
// 	$fr_his_her='his / her';
// 	$fr_he_she='he / she';
// 	}
//     $addr['staff_name']=$staff_name;
//     $addr['father_name']=$staff_name; 
//     $addr['so_do']=$fr_so_do;
//     $addr['his_her']=$fr_his_her;
//     $addr['he_she']=$fr_he_she;
		 
//     $department='';
//     $designation='';
//     $sql_search="SELECT * FROM staff_designation_tb WHERE del=1 AND staff_id='$s_id'  ORDER BY id DESC";
//     $result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_search);
//     if(mysqli_num_rows($result_search)>0)
//     {
//     $row_search=mysqli_fetch_array($result_search);
//     $e_department=$row_search['department'];
//     $e_designation=$row_search['designation'];

//     $designation=$designation_array[$e_designation];
//     $department=$department_array[$e_department]; 
//     }
    
//     $addr['designation']=$designation;
//     $addr['department']=$department;
//  	$student_address=formatAddress($addr);
 	
//  			$dear_str='';
// 		if($f_circular_dear_include=='student_name')
// 			$dear_str='<p><strong> Dear '.$staff_name.',</strong></p>';
// 		else if($f_circular_dear_include=='father_name')
// 			$dear_str='<p><strong> Dear '.$staff_name.',</strong></p>';
			
// 		$f_replace=array( 
// 		"_insert_student_staff_name_" => $staff_name, 
// 		"_insert_parent_name_" => $staff_name, 
// 		"_insert_parent_relation_" => $fr_so_do, 
// 		"_insert_he_she_tc_" => ucwords($fr_he_she), 
// 		"_insert_his_her_tc_" => ucwords($fr_his_her), 
// 		"_insert_he_she_" => $fr_he_she, 
// 		"_insert_his_her_" => $fr_his_her, 
// 		"_insert_register_no_" => "", 
// 		"_insert_course_name_" => 	"", 
// 		"_insert_current_year_" => "", 
// 		"_insert_staff_id_" => $staff_id, 
// 		"_insert_staff_designation_" => $designation, 
// 		"_insert_staff_department_" => $department
// 		);
// 		foreach($f_replace as $find_str => $replace_str)
// 		{
// 		   $f_circular_description=str_replace($find_str,$replace_str,$f_circular_description);
// 		}
		
		
// 		$final_student_circular.='<div class="container" style="'.$container_style.'">
// <div class="pheader">
// <div class="title_div">
// <p class="top_heading">'.$f_circular_title.'</p>
// <p class="top_content">'.$f_circular_s_title.'</p></div>
// </div>
// <div class="pbody"> 
//  '.$dear_str.'
//  '.$f_circular_description.$f_c_venue.$signature_row.'
 
  
// </div>
// <div class="pfooter">
// <table width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
// <tbody>
// <tr>
// <td style="padding-left:23px;" width="45%" valign="top" align="left">
// <div class="title_div" style=" margin-top:50px; padding:0px;">
// <p class="top_heading">'.$f_circular_title.'</p>
// <p class="top_content">'.$f_circular_s_title.'</p></div>


// <div style=" margin-top:100px; width:100%; float:left;">
// <p class="footer_company"><strong>From<br>Adhiparasakthi Dental College &amp; Hospital</strong>
// <br>GST Road, Melmaruvathur - 603319.
// <br>Ph: 044 - 2752 8082 &amp; 83.<br>https://www.apdch.edu.in</p>
// </div>
// </td>
// <td width="55%" valign="top" align="left">
// <table width="100%" border="0">
// <tbody><tr>
// <td height="50"><div style=" margin:30px 30px 0 0; float:right; border:dashed 1px #999; width:55px; height:65px; line-height:65px; font-size:11px; color:#999; text-align:center;"> Stamp </div></td>
// </tr>
// <tr>
// <td align="center"> </td>
// </tr>
// <tr>
// <td>&nbsp;</td>
// </tr>
// <tr>
// <td>
// <div style=" margin-top:50px;">
// <p class="student_address"><strong>To</strong><br>'.$student_address.'</p></div></td>
// </tr>
// </tbody></table></td>
// </tr><tr>
// <td colspan="2" style="padding-left:23px;" valign="top" align="left">
// <p class="footer_message"> Knowledge coming from experience is more important than knowledge coming from education alone. - "AMMA"</p></td>
// </tr>
// </tbody>
// </table>
// </div></div>
//   ';
	

 
 

//     			$counter++;
//       }


//     }
	}

        $bs_post_data = print_r($_REQUEST, true);
        $bs_post_data =addslashes($bs_post_data);
        ///////////////Update Log////////////////
        $log_object=array($url_ref,'Generate','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
        insert_log($log_object);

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



function formatAddress($addr)
{ 
     $door_no=$addr['door_no'];
     $street=$addr['street'];
     $post=$addr['post'];
     $taluk=$addr['taluk'];
     $district=$addr['district'];
     $state=$addr['state'];
     $pincode=$addr['pincode']; 
     $designation=$addr['designation']; 
     $u_father_mobile_1=$addr['mobile']; 
     $staff_name=$addr['staff_name'];  
     $so_do=$addr['so_do']; 
 
  
     if($designation)  
     $designation=$designation.",<br>"; 
     if($u_father_mobile_1)
     $u_father_mobile_1="<br>M: ".$u_father_mobile_1;

     $street=trim(stripslashes($street));
     $post=trim(stripslashes($post));
     $taluk=trim(stripslashes($taluk));
     $district=trim(stripslashes($district));
     $state=trim(stripslashes($state));
     $pincode=trim(stripslashes($pincode));
     $door_no=trim(stripslashes($door_no));
     
    if(substr(trim($door_no),-1)==',') $door_no=substr(trim($door_no),0,-1);
    if(substr(trim($street),-1)==',') $street=substr(trim($street),0,-1);
    if(substr(trim($post),-1)==',') $post=substr(trim($post),0,-1);
    if(substr(trim($taluk),-1)==',') $taluk=substr(trim($taluk),0,-1);
    if(substr(trim($district),-1)==',') $district=substr(trim($district),0,-1);
    if(substr(trim($state),-1)==',') $state=substr(trim($state),0,-1);
    if(substr(trim($pincode),-1)==',') $pincode=substr(trim($pincode),0,-1);

    $caddress='';
    $schar_remove=array('-',',','.','--');
    if(trim($door_no) && in_array(trim($door_no),$schar_remove)==false) $caddress.=trim($door_no).', ';
    if(trim($street) && in_array(trim($street),$schar_remove)==false)  $caddress.=trim($street).', ';
    if(trim($post) && in_array(trim($post),$schar_remove)==false) $caddress.=($caddress?'<br>':'').trim($post).', ';
    if(trim($taluk) && in_array(trim($taluk),$schar_remove)==false) $caddress.=($caddress && trim($post)==''?'<br>':'').trim($taluk).', ';
    if(trim($district) && in_array(trim($district),$schar_remove)==false) $caddress.=($caddress?'<br>':'').trim($district).', ';
    if(trim($state) && in_array(trim($state),$schar_remove)==false) $caddress.=($caddress && trim($district)==''?'<br>':'').trim($state).', ';
    if(trim($pincode) && in_array(trim($pincode),$schar_remove)==false) $caddress.=trim($pincode).', ';
	
	if($caddress)
    $caddress=stripslashes(substr($caddress,0,-2).'.');

   
 
	$address_details='<strong>'.$staff_name.'</strong><br>'.$designation.$caddress.$u_father_mobile_1;

return $address_details;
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
	<?PHP   echo $basic_style_details_array['basic']; ?>
<link href='css/staff_id_card.css?v=1' rel='stylesheet' type='text/css' media="print" /> 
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
    <div class="col-sm-3">
      <?
        $search_by_ref=$_POST['search_by'];
        $c1=$c2='';
        if($search_by_ref=='category')
        $c2='checked';
        else
        $c1='checked';

 		    
      ?>
      <section class="panel">
      <header class="panel-heading">
      Filter
      </header>
      <div class="col-sm-12">
      <div class="form">
         <div class="form-group ">
        <label  class="control-label col-sm-12">
        Circular
        </label>
        <div class="col-sm-12">
         <select name="circular_id" id="circular_id" class="form-control" >
          <option value="">--Select--</option>
		  <?PHP 
			$sql='SELECT * FROM  circular_tb WHERE del=1 AND (a_for="student" OR a_for="all" OR a_for="staff") AND c_status=1 AND to_date >=DATE(NOW()) ORDER BY c_date DESC  ';
			$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
			$row_count= mysqli_num_rows($result); 
			while(($rows=mysqli_fetch_array($result))!=false)
			{
				$p_id = $rows['id'];
				$p_title= $rows['title']; 
				
				
				if($_POST['circular_id']==$p_id)
				echo '<option value="'.$p_id.'" selected="selected">'.$p_title.' </option>'; 
				else
				echo '<option value="'.$p_id.'">'.$p_title.' </option>'; 
				
			}
		  ?>
		  </select>
        </div>
        </div>
      <div class="form-group " style="display:none">
      <label  class="control-label col-sm-12">
      Search By
      </label>
      <div class="col-sm-12">
        <label>    <input name="search_by" type="radio" value="roll_no" <?PHP echo $c1 ?> onclick="callSearchOption()"/>
           Staff ID</label>
        <label>  <input name="search_by" type="radio" value="category" <?PHP echo $c2 ?> onclick="callSearchOption()"/>
            Category </label>
      </div>
      </div>
      <div class="form-group " style="display:none">
      <?
      $hide_1=$hide_2=' style="display:none;" ';
      if($search_by_ref=='category')
      $hide_2='';
      else
      $hide_1='';

          $final_result_details='<div  id="rollno_search" '.$hide_1.'> <div class="col-xs-12"><input name="search_input" type="text" class="form-control" id="search_input" placeholder="staff ID seperated by ," value="'.$_POST['search_input'].'"/></div>   </div>';

          $final_result_details.='<div class="col-sm-12" id="batch_search" '.$hide_2.'> <select name="search_category" id="search_category" class="form-control" >
          <option value="">--Select--</option>';
          $sql_c_academic='SELECT * FROM  edu_setup_tb WHERE category="Category"  AND del!=0 ORDER BY category_order ASC';
          $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
          while(($row_c_academic=mysqli_fetch_array($result_c_academic))!=false)
          {
$s_id=$row_c_academic['id'];    
                                                                  $category_name=$row_c_academic['category_name'];	
         
          if(($s_id==$_POST['search_category']))
          $final_result_details.='<option value="'.$s_id.'"  selected>'.$category_name.'</option>';
          else
          $final_result_details.='<option value="'.$s_id.'"  >'.$category_name.'</option>';
          }
          $final_result_details.='</select></div></div>
             <div class="form-group "><div class="col-xs-12"><button class="btn btn-lg btn-danger pull-right" name="Submit" type="submit" value="Go">Go</button></div>';

          echo $final_result_details;
      ?>
      </div>
      <div class="form-group" id="sResult_pane">

      </div>

      </div>
      </div>
      </section>
    </div>
      <div class="col-sm-9" id="form_details_pane">
  <?PHP 
  if($_SERVER['REQUEST_METHOD']=='POST')
  {
      echo  '<div class="row"><div class="col-sm-12  padding-tb15">
      <section class="panel">
        <div class="row col-sm-12  padding-tb15">
        <div class="form">
            '.$final_data.'
        </div>
        </div>
        </section>
        </div></div>';
        if($final_student_circular)
        echo '<div class="col-sm-12" id="idcard_details_span" style="display:none;">'.$final_student_circular.'</div>';

  }   ?>
      </div>
    </form>
    <textarea id="idcard_style_id" style="display:none;"><?PHP $style_txt="<link href='css/circular.css?v=1' rel='stylesheet' type='text/css' />"; echo htmlentities($style_txt, ENT_QUOTES); ?></textarea>
  </aside>
  </div>
  </section>
  </section>
  <!--main content end-->
  </section>
  <span id="update_script">  </span>
   <?PHP   echo $basic_js_details_array['basic']; ?>
   <script type="text/javascript">

   function callSearchOption()
   {
     var sopt=document.getElementsByName('search_by');
     if(sopt[0].checked==true){
       document.getElementById('rollno_search').style.display='block';
       document.getElementById('batch_search').style.display='none';
     }
     else{
       document.getElementById('rollno_search').style.display='none';
       document.getElementById('batch_search').style.display='block';
     }
   }

 <?
  if($id_cards_details) echo "$(document).ready(function() { callPrintContent('idcard_details_span','0','idcard_style_id') });";
 ?>
   </script>
  </body>
</html>
