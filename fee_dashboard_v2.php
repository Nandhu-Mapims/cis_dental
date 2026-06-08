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

$cRefresh=$_POST['cRefresh'];
$academic_date=$_POST['attendance_date'];
if($academic_date=='')
$academic_date=date('d-m-Y');
else
$academic_date=date('d-m-Y ',strtotime($academic_date)); 
$cur_date=date('Y-m-d h:i:s',strtotime($academic_date));
//$cur_date='2022-03-31';
$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND id=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array1['U.G']['regular']=$row_c_academic['ug_academic_year'];
$academic_year_array1['U.G']['additional']=$row_c_academic['uga_academic_year'];
$academic_year_array1['P.G']['regular']=$row_c_academic['pg_academic_year']; 

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'] ?>
  <style>
   .clevent{ cursor:pointer; }
   .dashboard-panel{ height:450px; font-size: 10px; }
    .panel-body-height{padding:15px;height: 150px;}
   .pie-foot.lib{width:100%; white-space:nowrap; overflow:hidden; text-overflow: ellipsis; }
      .library_count{ height:70px; }
      .library_count p{font-size: 20px; line-height: 20px; clear: both; color: #333; }
      .library_count p small{ font-size: 15px; color:#999;  }
      .library_count p.subFee{font-size: 15px; line-height:17px; clear: both; color: #333; font-weight: normal;  padding: 0px; margin:0px; }
      .library_count p.subFee small{ color:#999;  }
      .library_count_h{text-align: center; font-size:20px; font-weight:bold; } 
      .pie-foot-s {background: #6b6b6b;padding: 10px 8px;color: #fff;
            border-radius: 0 0 4px 4px;-webkit-border-radius: 0 0 4px 4px;
            text-align: center;font-size: 13px;font-weight: 600;}
       .panel-header {border-color:#eff2f7;font-size: 18px;font-weight: 300;
    background-color: #864101;color: white;padding: 15px;} 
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
     <div class="row">
<?PHP echo   $pageloader ?>
	 <aside class="profile-info container col-lg-12 page_container">
     <div class="col-lg-12"> 
 
                    <?PHP 
  function callYear($acyear,$cur_date){                     
if($r_type=='55'){
$room_fee_string=" AND (A.fee_name NOT IN ('8','24','25'))"; }
else if($r_type=='56'){
$room_fee_string=" AND (A.fee_name NOT IN ('23','24','25'))"; }
else if($r_type=='57'){
$room_fee_string=" AND (A.fee_name NOT IN ('8','24','23'))"; }
else if($r_type=='58'){
$room_fee_string=" AND (A.fee_name NOT IN ('8','23','25'))"; }
$sql_t="SELECT DISTINCT(A.fee_type), B.fee_id, B.fee_type from fee_name_master AS A INNER JOIN fee_type_master AS B ON A.fee_type=B.id WHERE A.del=1 $room_fee_string ORDER BY  B.fee_order ASC,  A.fee_order ASC";
//echo "^^^^".$sql_t;
$result_t=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_t);
$fee_category_array=array();
$fee_h_category_array=array();
$fee_e_category_array=array();
$fee_s_category_array=array();
$final_fee_paid_upaid=array();
$final_total_fee_amt[0]='<table class="table table-bordered" ><thead><tr><th width="7%">Course</th><th width="7%">Total</th>';
$hostel_header=$hostel_header1=$hostel_body_merge='';
$examh_header=$examh_header1=$examh_body_merge='';
$stationary_header=$stationary_header1=$stationary_body_merge='';
while(($rows_t=mysqli_fetch_array($result_t))!=false)
{
$ref_fee_type=$rows_t[0];
$rfee_id=$rows_t[1];
$rfee_type=$rows_t[2];
$fee_category_array[$ref_fee_type]=$rfee_type;
if(strstr(strtolower($rfee_type),'hostel')==true)
{  
$hostel_header.='<th colspan="3">'.$rfee_type.'</th>';
$hostel_header1.='<th>Fee Amount</th><th>Fee Paid</th><th>Fee Pending</th>';
$hostel_body_merge.='<td  bgcolor="#F4F4F4"></td><td></td><td></td>';
$fee_h_category_array[$ref_fee_type]=$rfee_type;
}
else if(strstr(strtolower($rfee_type),'examination')==true)
{  
$examh_header.='<th colspan="4">'.$rfee_type.'</th>';
$examh_header1.='<th>Fee Amount</th><th>Fee Paid</th><th>Fee Pending</th>';
$examh_body_merge.='<td  bgcolor="#F4F4F4"></td><td></td><td></td>';
$fee_e_category_array[$ref_fee_type]=$rfee_type;
}
else if(strstr(strtolower($rfee_type),'stationary')==true)
{  
$stationary_header.='<th colspan="5">'.$rfee_type.'</th>';
$stationary_header1.='<th>Fee Amount</th><th>Fee Paid</th><th>Fee Pending</th>';
$stationary_body_merge.='<td  bgcolor="#F4F4F4"></td><td></td><td></td>';
$fee_s_category_array[$ref_fee_type]=$rfee_type;
}
else 
$final_total_fee_amt[0].='<th width="7%">'.$rfee_id.'</th>';
}
$final_total_fee_amt[0].='</tr></thead><tbody>';
$final_total_fee_amt[1]=$final_total_fee_amt[0];
$final_total_fee_amt[2]=$final_total_fee_amt[0];




if(sizeof($fee_h_category_array)>1)
{
$final_total_fee_amt[3]='<table class="table table-bordered" ><thead>
<tr  bgcolor="#F4F4F4"><th rowspan="2" width="20%">Course</th>'.$hostel_header.'</tr><tr  bgcolor="#F4F4F4">'.$hostel_header1.'</tr></thead><tbody>';
}
else
{
	
$final_total_fee_amt[3]='<table class="table table-bordered" ><thead><tr  bgcolor="#F4F4F4"><th  width="20%">Course</th><th>Fee Amount</th><th>Fee Paid</th><th>Fee Pending</th></tr></thead><tbody>';
}
if(sizeof($fee_e_category_array)>1)
{
$final_total_fee_amt[4]='<table class="table table-bordered" ><thead>
<tr  bgcolor="#F4F4F4"><th rowspan="2" width="20%">Course</th>'.$hostel_header.'</tr><tr  bgcolor="#F4F4F4">'.$hostel_header1.'</tr></thead><tbody>';
}
else
{
	
$final_total_fee_amt[4]='<table class="table table-bordered" ><thead><tr  bgcolor="#F4F4F4"><th  width="20%">Course</th><th>Fee Amount</th><th>Fee Paid</th><th>Fee Pending</th></tr></thead><tbody>';
}
if(sizeof($fee_s_category_array)>1)
{
$final_total_fee_amt[5]='<table class="table table-bordered" ><thead>
<tr  bgcolor="#F4F4F4"><th rowspan="2" width="20%">Course</th>'.$hostel_header.'</tr><tr  bgcolor="#F4F4F4">'.$hostel_header1.'</tr></thead><tbody>';
}
else
{
	
$final_total_fee_amt[5]='<table class="table table-bordered" ><thead><tr  bgcolor="#F4F4F4"><th  width="20%">Course</th><th>Fee Amount</th><th>Fee Paid</th><th>Fee Pending</th></tr></thead><tbody>';
}

 $final_total_fee_amt[6]='<table class="table table-bordered" ><thead><tr  bgcolor="#F4F4F4"><th  width="20%">Course</th><th>Fine</th><th>Discount</th></tr></thead><tbody>';
 
  $final_total_fee_amt[7]='<table class="table table-bordered" ><thead><tr  bgcolor="#F4F4F4">
  <th  width="20%" rowspan="3">Course</th> 
  <th colspan="2" style="border: none;text-align: center; background:#A3C39E;">Scholarship</th>
  <th colspan="2" style="border: none;text-align: center; background:#A3C39E;">DME</th> 
    <th colspan="2" style="border: none;text-align: center; background:#A3C39E;">ACMEC</th> 
  </tr>
  <tr> 
  <th>Received</th>
  <th>Pending</th>
  <th>Received</th>
  <th>Pending</th>
  <th>Received</th>
  <th>Pending</th>
  </tr></thead><tbody>';
          

$sql="SELECT id FROM  fee_label_master WHERE  del=1 AND fee_name LIKE 'hostel%' ORDER BY fee_order ASC";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
$hostel_fee_name_except='';
while(($rows=mysqli_fetch_array($result))!=false)
{
$id=$rows['id']; 
$hostel_fee_name_except.=" AND fee_name!='$id' ";
}

$sql="SELECT id FROM  fee_label_master WHERE  del=1 AND fee_name LIKE 'examination%' ORDER BY fee_order ASC";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
$exam_fee_name_except=''; 
while(($rows=mysqli_fetch_array($result))!=false)
{
$id=$rows['id']; 
$exam_fee_name_except.=" AND fee_name!='$id' "; 
} 

$sql="SELECT id FROM  fee_label_master WHERE  del=1 AND fee_name LIKE 'stationary%' ORDER BY fee_order ASC";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
$stationary_fee_name_except=''; 
while(($rows=mysqli_fetch_array($result))!=false)
{
$id=$rows['id']; 
$stationary_fee_name_except.=" AND fee_name!='$id' "; 
} 

$fee_scholar_array=array();  
$sql="SELECT * FROM  fee_label_master WHERE  del=1 ORDER BY fee_order ASC";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
while(($rows=mysqli_fetch_array($result))!=false)
{
$id=$rows['id']; 
$is_scholar=$rows['is_scholar']; 
if($is_scholar==1){  $fee_scholar_array[]=$id; } 
}
          

$course_array=array("U.G___regular", "U.G___additional","P.G___regular");
$current_date=date('Y-m-d h:i:s');
foreach($course_array as $crs_abatch)
{
    $crs_abatch_list=explode('___',$crs_abatch); 
    $crs_name = $crs_abatch_list[0];
    $crs_type = $crs_abatch_list[1]; 
    
     
    
	$sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1 AND course_name="'.$crs_name.'" ORDER BY c_order ASC';
	$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
	$final_course_wise_fee=array();
//	$ac_year=$academic_year_array[$crs_name][$crs_type]; 
    $ac_year=$acyear;
    
    $sql_adt=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT from_date FROM  basic_setup_academic WHERE course_name='$crs_name' AND academic_year='$ac_year' AND academic_batch='$crs_type' AND del=1"));
    $hf_date=$sql_adt[0];
    
    if($hf_date && $hf_date!='0000-00-00 00:00:00')
        $hf_date=date('Y-m-d h:i:s',strtotime($hf_date));
    else
        $hf_date=substr($ac_year,0,4).'-06-01';
    
    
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
		 
 


		for($i=1;$i<=$course_duration;$i++)
		{
			$cyear=$i;
			$cyear_label=convertNYear($cyear, $course_name);
			
			$final_course_wise_fee[$cyear]['name']=$cyear_label.' Yr ';
            
            //AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$current_date')   
            
			
			$f_result_stu=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id, A.register_no, A.academic_year, A.admission_source, A.scholar_ship, A.caste_scholar_ship, A.first_graduate, A.acmec_trust, A.tf_amount, A.acmec_amount  FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$c_id' AND B.del=1  AND B.course_id='$c_id' AND B.academic_year='$ac_year' AND B.current_year='$cyear' AND B.academic_batch='$crs_type'");
		$acmec_pending_amount=0;
			while(($f_row_stu=mysqli_fetch_array($f_result_stu))!=false)
			{
				$stu_id=$f_row_stu[0];
				$stu_rno=$f_row_stu[1];
				$stu_adm_year=$f_row_stu[2];
			    $stu_adm_src=$f_row_stu[3];
			    $stu_scholar=$f_row_stu[4];
			    $stu_scholar_com=($f_row_stu[6]==1?'firstgraduate':$f_row_stu[5]);
			    //$stu_scholar_com=($f_row_stu[7]==1?'acmec_tst':$f_row_stu[5]);
                $stu_tf_amount=$f_row_stu[8];
				$stu_acmec_amount=$f_row_stu[9];
			//	echo $stu_id."^^^".$stu_acmec_amount."<br>";
				
				$sql_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT academic_year, academic_type FROM student_academic_tb WHERE  del=1 AND s_id="'.$stu_id.'" AND course_id="'.$c_id.'" AND current_year="'.$cyear.'" AND academic_batch="'.$crs_type.'" ORDER BY academic_year DESC');
				$class_array_string=array();
				while(($row_academic=mysqli_fetch_array($sql_academic))!=false)
				{
					$stu_academic_year=$row_academic['academic_year']; 
					$stu_ac_type=$row_academic['academic_type'];
					 
					/*if(sizeof($class_array_string)==0){
					$class_array_string[$stu_academic_year]='regular';  
					}
					else
					{*/
					$class_array_string[$stu_academic_year]=$stu_ac_type; 
					//}  
				}
				$stu_final_actype=$class_array_string[$ac_year];
                $tf_fee_amount=$tf_fee_amount1=0;
                $acmec_fee_amount=$acmec_fee_amount1=0;
                $sc_fee_amount=$sc_fee_amount1=0;
                $sql_tsub=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT s_amount FROM student_fee_scholarship WHERE del=1 AND course_id='$c_id' AND academic_year='$ac_year' AND academic_batch='$crs_type' AND current_year='$cyear' AND s_id='$stu_id' ")); 
                $sc_fee_amount=$sql_tsub[0]+0;
                if($cyear==1 && $crs_type=='regular'){
                $sql_tsub=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT s_amount FROM student_fee_dme WHERE del=1 AND course_id='$c_id' AND academic_year='$ac_year' AND academic_batch='$crs_type' AND current_year='$cyear'   AND s_id='$stu_id' ")); 
                if($sql_tsub[0]>0)
                    $tf_fee_amount1= $sql_tsub[0]+0; 
                else 
                    $tf_fee_amount=$stu_tf_amount+0;
                } 
                
                if($crs_type=='regular' || $crs_type=='additional'){
                   $sql_tsuba=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT s_amount FROM student_fee_acmec WHERE del=1 AND course_id='$c_id' AND academic_year='$ac_year' AND academic_batch='$crs_type' AND current_year='$cyear'   AND s_id='$stu_id' ")); 
                         if($sql_tsuba[0]>0)
                    $acmec_fee_amount1= $sql_tsuba[0]+0; 
                else 
                    $acmec_fee_amount=$stu_acmec_amount+0;
                }
              
                $scholarship_amt=$sc_fee_amount+$tf_fee_amount+$tf_fee_amount1+$acmec_fee_amount+$acmec_fee_amount1;
                
                 
                
				
				
				if($stu_final_actype)
				{
					
					$room_query="SELECT A.room_id, C.block_id, A.room_type FROM hostel_rooms_tb AS A INNER JOIN  student_hostel_tb AS B ON A.id=B.room_no INNER JOIN hostel_blocks_tb AS C ON B.block_no=C.id where  A.del =1 AND B.del =1 AND C.del =1 AND B.s_id='$stu_id' AND (B.to_month>='$hf_date' OR B.to_month='0000-00-00')  " ;
					$room_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $room_query);
					$room_rows = mysqli_fetch_array($room_result);
					$room_id = $room_rows[0]; 
					$r_type = $room_rows[2];

					
					$academic_search_string=" AND (admission_year='$stu_adm_year' AND class_year='$cyear'  AND (academic_type='".$stu_final_actype."' OR  academic_type LIKE '".$stu_final_actype.",%' OR  academic_type LIKE '%,".$stu_final_actype."' OR academic_type LIKE '%,".$stu_final_actype.",%' )) AND (fee_for='$stu_adm_src' OR fee_for='') ";
					if($room_id=='') 
						$academic_search_string.=$hostel_fee_name_except; 
					
					if($stu_scholar==1 && $stu_scholar_com)
					{
						$academic_search_string.=" AND (fee_caste='' OR 
						(fee_include!='except' AND ( fee_caste='".$stu_scholar_com."' OR  fee_caste LIKE '".$stu_scholar_com.",%' OR  fee_caste LIKE '%,".$stu_scholar_com."' OR fee_caste LIKE '%,".$stu_scholar_com.",%' ) )  OR 
						(fee_include='except' AND  fee_caste!='".$stu_scholar_com."' AND  fee_caste NOT LIKE '".$stu_scholar_com.",%' AND  fee_caste NOT LIKE '%,".$stu_scholar_com."' AND fee_caste NOT LIKE '%,".$stu_scholar_com.",%'   ) 
						)"; 
					}
					else
					{
						$academic_search_string.=" AND (fee_caste='' OR (fee_include='except' AND fee_caste!='' ) )"; 
					} 
					$ind_paid_amt=array();
					foreach($fee_category_array as $ftype => $ftype_str)
					{ 
				  if($r_type=='55'){
$room_fee_string=" AND (fee_name NOT IN ('8','24','25'))"; }
else if($r_type=='56'){
$room_fee_string=" AND (fee_name NOT IN ('23','24','25'))"; }
else if($r_type=='57'){
$room_fee_string=" AND (fee_name NOT IN ('8','24','23'))"; }
else if($r_type=='58'){
$room_fee_string=" AND (fee_name NOT IN ('8','23','25'))"; }
						$sql_fee=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT sum(fee_amount), GROUP_CONCAT( id SEPARATOR ','), GROUP_CONCAT( fee_name SEPARATOR ','), GROUP_CONCAT( fee_amount SEPARATOR ','), GROUP_CONCAT( fee_scholarship SEPARATOR ',') from fee_name_master WHERE del=1  AND course_id='$c_id' AND fee_type='$ftype' $academic_search_string $room_fee_string "));
						$stu_total_fee_amount=$sql_fee[0];
                         
                            $sc_list=explode(',',$sql_fee[2]);
                            $sc_amt=explode(',',$sql_fee[3]);
                            $sc_tmpamt=explode(',',$sql_fee[4]);
                            $sc_count=0; 
                            
                            foreach($sc_list as $scid){  
                               if(in_array($scid,$fee_scholar_array)==true){ 
                                   if($sc_fee_amount==0 && $sc_tmpamt[$sc_count]>0){
                                    $scholarship_amt+=$sc_tmpamt[$sc_count];
                                    $sc_fee_amount1+=$sc_tmpamt[$sc_count]; 
                                   } 
                                   if($scholarship_amt>0){ 
                                       $sc_famt=$sc_amt[$sc_count];
                                       $fsc_amt=0;
                                       if($sc_famt>=$scholarship_amt){
                                        $fsc_amt=$scholarship_amt;
                                        $scholarship_amt=0; 
                                       }
                                       else if($sc_famt<$scholarship_amt){
                                        $fsc_amt=$sc_famt;
                                        $scholarship_amt=$scholarship_amt-$sc_famt;
                                       }   
                                       $final_course_wise_fee[$cyear]['aspaid'][$ftype]+=$fsc_amt;
                                       $final_course_wise_fee[$cyear]['aspaid_total']+=$fsc_amt; 
                                   } 
                               } 
                               $sc_count++;
                            } 
                        
                        
                        
                            
                        
						if(in_array($ftype_str,$fee_h_category_array)==true)
						{
						$final_course_wise_fee[$cyear]['hfee'][$ftype]+=$stu_total_fee_amount;
						$final_course_wise_fee[$cyear]['htotal']+=$stu_total_fee_amount;
						}
						else 	if(in_array($ftype_str,$fee_e_category_array)==true)
						{
						$final_course_wise_fee[$cyear]['examfee'][$ftype]+=$stu_total_fee_amount;
						$final_course_wise_fee[$cyear]['examtotal']+=$stu_total_fee_amount;
						}
						else 	if(in_array($ftype_str,$fee_s_category_array)==true)
						{
						$final_course_wise_fee[$cyear]['srifee'][$ftype]+=$stu_total_fee_amount;
						$final_course_wise_fee[$cyear]['sritotal']+=$stu_total_fee_amount;
						}
						else
						{
						$final_course_wise_fee[$cyear]['fee'][$ftype]+=$stu_total_fee_amount;
						$final_course_wise_fee[$cyear]['total']+=$stu_total_fee_amount; 
						}
						
						$fee_regno_list=explode(',',$sql_fee[1]);
						$fee_id_tmp=implode("' OR fee_id='",$fee_regno_list);
						if(trim(str_replace("' OR fee_id='",'',$fee_id_tmp)))
						{
						 $fee_id_list=" AND (fee_id='$fee_id_tmp') "; 
						 $sql_paid_fee=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT sum(fee_amount) FROM student_fee  where  del =1 AND register_no='$stu_rno' $fee_id_list AND academic_year='$ac_year' AND paid_date<='$cur_date'  AND academic_batch='$crs_type' "));
						 
						
						
						if(in_array($ftype_str,$fee_h_category_array)==true)
						{
						 $final_course_wise_fee[$cyear]['hpaid'][$ftype]+=$sql_paid_fee[0]; 
						 $final_course_wise_fee[$cyear]['hpaid_total']+=$sql_paid_fee[0];
						}
						else if(in_array($ftype_str,$fee_e_category_array)==true)
						{
						 $final_course_wise_fee[$cyear]['exampaid'][$ftype]+=$sql_paid_fee[0]; 
						 $final_course_wise_fee[$cyear]['exampaid_total']+=$sql_paid_fee[0];
						}
						else if(in_array($ftype_str,$fee_s_category_array)==true)
						{
						 $final_course_wise_fee[$cyear]['sripaid'][$ftype]+=$sql_paid_fee[0]; 
						 $final_course_wise_fee[$cyear]['sripaid_total']+=$sql_paid_fee[0];
						}
						else
						{
						 $final_course_wise_fee[$cyear]['paid'][$ftype]+=$sql_paid_fee[0]; 
						 $final_course_wise_fee[$cyear]['paid_total']+=$sql_paid_fee[0]; 
						}
						} 
						 
					}
					 
					
					 
                    
                    $sql_paid_fee=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT sum(fine_amount), sum(discount_amount) FROM student_fee  where  del =1 AND register_no='$stu_rno'   AND academic_year='$ac_year' AND academic_batch='$crs_type' ")); 
                     $final_course_wise_fee[$cyear]['fpaid']+=$sql_paid_fee[0]; 
                     $final_course_wise_fee[$cyear]['fpaid_total']+=$sql_paid_fee[0];
                        
                     $final_course_wise_fee[$cyear]['dpaid']+=$sql_paid_fee[1]; 
                     $final_course_wise_fee[$cyear]['dpaid_total']+=$sql_paid_fee[1];
                    
                     $final_course_wise_fee[$cyear]['spaid']+=$sc_fee_amount1; 
                     $final_course_wise_fee[$cyear]['spaid_total']+=$sc_fee_amount1; 
                    
                     $final_course_wise_fee[$cyear]['srpaid']+=$sc_fee_amount; 
                     $final_course_wise_fee[$cyear]['srpaid_total']+=$sc_fee_amount; 
                    
                     $final_course_wise_fee[$cyear]['tpaid']+=$tf_fee_amount; 
                     $final_course_wise_fee[$cyear]['tpaid_total']+=$tf_fee_amount;
                    
                     $final_course_wise_fee[$cyear]['trpaid']+=$tf_fee_amount1; 
                     $final_course_wise_fee[$cyear]['trpaid_total']+=$tf_fee_amount1;
                     
                    
                     $final_course_wise_fee[$cyear]['acpaid']+=$acmec_fee_amount;
                     $final_course_wise_fee[$cyear]['acpaid_total']+=$acmec_fee_amount;
                    
                     $final_course_wise_fee[$cyear]['acrpaid']+=$acmec_fee_amount1; 
                     $final_course_wise_fee[$cyear]['acrpaid_total']+=$acmec_fee_amount1;
                     
                    
				} //if
			} //while
	 
 
		} 
	}
	
	$tmp_course_str='<tr bgcolor="#F4F4F4"><td nowrap colspan="6">'.$course_name.($crs_type=='regular'?' -Reg.':' -Add.').' ('.substr($ac_year,2,3).substr($ac_year,7,2).')</td>';
	foreach($fee_category_array as $ftype => $ftype_str) 
	{
		if(in_array($ftype_str,$fee_h_category_array)==false)
		 $tmp_course_str.='</tr>';
		 else if(in_array($ftype_str,$fee_e_category_array)==false)
		 $tmp_course_str.='</tr>';
		 else if(in_array($ftype_str,$fee_s_category_array)==false)
		 $tmp_course_str.='</tr>';
	}
	
	$tmp_course_str.='';
	
	$final_total_fee_amt[0].=$tmp_course_str;
	$final_total_fee_amt[1].=$tmp_course_str;
	$final_total_fee_amt[2].=$tmp_course_str;

	$final_total_fee_amt[3].='<tr bgcolor="#F4F4F4"><td nowrap>'.$course_name.($crs_type=='regular'?' -Reg.':' -Add.').' ('.substr($ac_year,2,3).substr($ac_year,7,2).')</td>
	'.$hostel_body_merge.'</tr>';
    
    	$final_total_fee_amt[4].='<tr bgcolor="#F4F4F4"><td nowrap>'.$course_name.($crs_type=='regular'?' -Reg.':' -Add.').' ('.substr($ac_year,2,3).substr($ac_year,7,2).')</td>
	'.$examh_body_merge.'</tr>';
	
    	$final_total_fee_amt[5].='<tr bgcolor="#F4F4F4"><td nowrap>'.$course_name.($crs_type=='regular'?' -Reg.':' -Add.').' ('.substr($ac_year,2,3).substr($ac_year,7,2).')</td>
	'.$stationary_body_merge.'</tr>';
    
    $final_total_fee_amt[6].='<tr bgcolor="#F4F4F4"><td nowrap colspan="3">'.$course_name.($crs_type=='regular'?' -Reg.':' -Add.').' ('.substr($ac_year,2,3).substr($ac_year,7,2).')</td></tr>';
    
    $final_total_fee_amt[7].='<tr bgcolor="#F4F4F4"><td nowrap colspan="7">'.$course_name.($crs_type=='regular'?' -Reg.':' -Add.').' ('.substr($ac_year,2,3).substr($ac_year,7,2).')</td></tr>';
    
   
	
	
	foreach($final_course_wise_fee as $cyear => $clabel)
	{
		$final_total_fee_amt[0].='<tr><td>'.$clabel['name'].'</td><td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'total\',\'\',\'0\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['total']+0).'</td>';
		$final_total_fee_amt[1].='<tr><td>'.$clabel['name'].'</td><td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'paid\',\'\',\'0\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['paid_total']+0).'</td>';
		$fee_pending=$clabel['total']-($clabel['paid_total']+$clabel['aspaid_total']);
		if($fee_pending<0)$fee_pending=0;
		$final_total_fee_amt[2].='<tr><td>'.$clabel['name'].'</td><td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'unpaid\',\'\',\'0\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($fee_pending+0).'</td>';
		$fee_hostel_body='<tr><td>'.$clabel['name'].'</td>';
		$fee_examh_body='<tr><td>'.$clabel['name'].'</td>';
		$fee_stationary_body='<tr><td>'.$clabel['name'].'</td>';
		foreach($fee_category_array as $ftype => $ftype_str)
		{
		if(in_array($ftype_str,$fee_h_category_array)==true)
		{
			
		$fee_pending=$clabel['hfee'][$ftype]-$clabel['hpaid'][$ftype];
		if($fee_pending<0)$fee_pending=0;
		$fee_hostel_body.='<td align="right" bgcolor="#F4F4F4" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'total\',\''.$ftype.'\',\'1\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['hfee'][$ftype]+0).'</td> <td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'paid\',\''.$ftype.'\',\'1\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['hpaid'][$ftype]+0).'</td> <td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'unpaid\',\''.$ftype.'\',\'1\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($fee_pending+0).'</td>';
		
		$final_fee_paid_upaid['total']+=$clabel['hfee'][$ftype];
		$final_fee_paid_upaid['paid']+=$clabel['hpaid'][$ftype];
		$final_fee_paid_upaid['unpaid']+=$fee_pending;
            
        $final_fee_paid_upaid['h_total']+=$clabel['hfee'][$ftype];
		$final_fee_paid_upaid['h_paid']+=$clabel['hpaid'][$ftype];
		$final_fee_paid_upaid['h_unpaid']+=$fee_pending;   
        
		 
		}
		else if(in_array($ftype_str,$fee_e_category_array)==true)
		{
			
		$fee_pending=$clabel['examfee'][$ftype]-$clabel['exampaid'][$ftype];
		if($fee_pending<0)$fee_pending=0;
		$fee_examh_body.='<td align="right" bgcolor="#F4F4F4" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'total\',\''.$ftype.'\',\'3\',\'1\',\'3\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['examfee'][$ftype]+0).'</td> <td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'paid\',\''.$ftype.'\',\'3\',\'1\',\'3\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['exampaid'][$ftype]+0).'</td> <td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'unpaid\',\''.$ftype.'\',\'3\',\'1\',\'3\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($fee_pending+0).'</td>';
		
		$final_fee_paid_upaid['total']+=$clabel['examfee'][$ftype];
		$final_fee_paid_upaid['paid']+=$clabel['exampaid'][$ftype];
		$final_fee_paid_upaid['unpaid']+=$fee_pending;
            
        $final_fee_paid_upaid['exam_total']+=$clabel['examfee'][$ftype];
		$final_fee_paid_upaid['exam_paid']+=$clabel['exampaid'][$ftype];
		$final_fee_paid_upaid['exam_unpaid']+=$fee_pending;   
        
		 
		}
		else if(in_array($ftype_str,$fee_s_category_array)==true)
		{
			
		$fee_pending=$clabel['srifee'][$ftype]-$clabel['sripaid'][$ftype];
		if($fee_pending<0)$fee_pending=0;
		$fee_stationary_body.='<td align="right" bgcolor="#F4F4F4" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'total\',\''.$ftype.'\',\'3\',\'3\',\'1\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['srifee'][$ftype]+0).'</td> <td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'paid\',\''.$ftype.'\',\'3\',\'3\',\'1\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['sripaid'][$ftype]+0).'</td> <td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'unpaid\',\''.$ftype.'\',\'3\',\'3\',\'1\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($fee_pending+0).'</td>';
		
		$final_fee_paid_upaid['total']+=$clabel['srifee'][$ftype];
		$final_fee_paid_upaid['paid']+=$clabel['sripaid'][$ftype];
		$final_fee_paid_upaid['unpaid']+=$fee_pending;
            
        $final_fee_paid_upaid['sri_total']+=$clabel['srifee'][$ftype];
		$final_fee_paid_upaid['sri_paid']+=$clabel['sripaid'][$ftype];
		$final_fee_paid_upaid['sri_unpaid']+=$fee_pending;   
        
		 
		}
		else
		{
		 $final_total_fee_amt[0].='<td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'total\',\''.$ftype.'\',\'0\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['fee'][$ftype]+0).'</td>';
		 $final_total_fee_amt[1].='<td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'paid\',\''.$ftype.'\',\'0\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['paid'][$ftype]+0).'</td>';
		$fee_pending=$clabel['fee'][$ftype]-($clabel['paid'][$ftype]+$clabel['aspaid'][$ftype]);
		if($fee_pending<0)$fee_pending=0;
		 $final_total_fee_amt[2].='<td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'unpaid\',\''.$ftype.'\',\'0\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($fee_pending+0).'</td>';
		 
		$final_fee_paid_upaid['total']+=$clabel['fee'][$ftype];
		$final_fee_paid_upaid['paid']+=$clabel['paid'][$ftype];
		$final_fee_paid_upaid['unpaid']+=$fee_pending;
		 
		$final_fee_paid_upaid['c_total']+=$clabel['fee'][$ftype];
		$final_fee_paid_upaid['c_paid']+=$clabel['paid'][$ftype];
		$final_fee_paid_upaid['c_unpaid']+=$fee_pending;
		
		}
		}
		
		$final_total_fee_amt[0].='</tr>';
		$final_total_fee_amt[1].='</tr>';
		$final_total_fee_amt[2].='</tr>';
		$final_total_fee_amt[3].=$fee_hostel_body.'</tr>';
		$final_total_fee_amt[4].=$fee_examh_body.'</tr>';
		$final_total_fee_amt[5].=$fee_stationary_body.'</tr>';
        
        $final_total_fee_amt[6].='<tr><td>'.$clabel['name'].'</td><td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'paid\',\'fine\',\'2\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['fpaid']+0).'</td> <td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'paid\',\'discount\',\'2\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['dpaid']+0).'</td>';
        
        $trpaid=($clabel['tpaid']-$clabel['trpaid'])+0;
        $acrpaid=($clabel['acpaid']-$clabel['acrpaid'])+0;
      //  echo "PP".$clabel['acpaid']."<br>";
        $final_total_fee_amt[7].='<tr><td>'.$clabel['name'].'</td><td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'paid\',\'scholarshipreceived\',\'2\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['srpaid']+0).'</td><td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'paid\',\'scholarship\',\'2\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['spaid']+0).'</td><td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'paid\',\'dmerfee\',\'2\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['trpaid']+0).'</td><td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'paid\',\'dmefee\',\'2\')" nowrap> <i class="icon-inr"></i> '.IND_money_format(($trpaid>0?$trpaid:0)).'</td><td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'paid\',\'acmecrfee\',\'2\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['acrpaid']+0).'</td><td align="right" class="clevent" onclick="callFeeReport(\''.$course_name.'\',\''.$ac_year.'\',\''.$crs_type.'\',\''.$cyear.'\',\''.$cur_date.'\',\'paid\',\'acmecfee\',\'2\')" nowrap> <i class="icon-inr"></i> '.IND_money_format($clabel['acpaid']).'</td>';
        $final_fee_paid_upaid['scholarship']+=$clabel['spaid'];
        $final_fee_paid_upaid['scholarshipreceived']+=$clabel['srpaid'];
        
         
        
        $trReceive=($clabel['tpaid_total']-$clabel['trpaid_total']); 
        $final_fee_paid_upaid['dmefee']+=($trReceive>0?$trReceive:0);
        $final_fee_paid_upaid['dmefeereceived']+=$clabel['trpaid_total'];
        
        $acrReceive=($clabel['acpaid_total']-$clabel['acrpaid_total']);
        $final_fee_paid_upaid['acmecfee']+=($acrReceive>0?$acrReceive:0);
        $final_fee_paid_upaid['acmecfeereceived']+=$clabel['acrpaid_total'];
        
        $final_fee_paid_upaid['finereceived']+=$clabel['fpaid_total']; 
        $final_fee_paid_upaid['discountamt']+=$clabel['dpaid_total'];
         
        
        
	}
	
} 
$final_total_fee_amt[0].='</tbody></table>';
$final_total_fee_amt[1].='</tbody></table>';
$final_total_fee_amt[2].='</tbody></table>';
$final_total_fee_amt[3].='</tbody></table>';
$final_total_fee_amt[4].='</tbody></table>';
$final_total_fee_amt[5].='</tbody></table>';
$final_total_fee_amt[6].='</tbody></table>';
$final_total_fee_amt[7].='</tbody></table>';
$final_total_fee_amt[8]=$final_fee_paid_upaid['total'];
$final_total_fee_amt[9]=$final_fee_paid_upaid['c_total'];
$final_total_fee_amt[10]=$final_fee_paid_upaid['h_total'];
$final_total_fee_amt[11]=$final_fee_paid_upaid['exam_total'];
$final_total_fee_amt[12]=$final_fee_paid_upaid['sri_total'];
$final_total_fee_amt[13]=$final_fee_paid_upaid['paid'];
$final_total_fee_amt[14]=$final_fee_paid_upaid['c_paid'];
$final_total_fee_amt[15]=$final_fee_paid_upaid['h_paid'];
$final_total_fee_amt[16]=$final_fee_paid_upaid['exam_paid'];
$final_total_fee_amt[17]=$final_fee_paid_upaid['sri_paid'];
$final_total_fee_amt[18]=$final_fee_paid_upaid['unpaid'];
$final_total_fee_amt[19]=$final_fee_paid_upaid['c_unpaid'];
$final_total_fee_amt[20]=$final_fee_paid_upaid['h_unpaid'];
$final_total_fee_amt[21]=$final_fee_paid_upaid['exam_unpaid'];
$final_total_fee_amt[22]=$final_fee_paid_upaid['sri_unpaid'];
$final_total_fee_amt[23]=$final_fee_paid_upaid['scholarship'];
$final_total_fee_amt[24]=$final_fee_paid_upaid['scholarshipreceived'];
$final_total_fee_amt[25]=$final_fee_paid_upaid['scholarshipreceived']+$final_fee_paid_upaid['scholarship'];
$final_total_fee_amt[26]=$final_fee_paid_upaid['dmefee'];
$final_total_fee_amt[27]=$final_fee_paid_upaid['dmefeereceived'];
$final_total_fee_amt[28]=$final_fee_paid_upaid['dmefeereceived']+$final_fee_paid_upaid['dmefee'];
$final_total_fee_amt[29]=$final_fee_paid_upaid['acmecfee'];
$final_total_fee_amt[30]=$final_fee_paid_upaid['acmecfeereceived'];
$final_total_fee_amt[31]=$final_fee_paid_upaid['acmecfeereceived']+$final_fee_paid_upaid['acmecfee'];
$final_total_fee_amt[32]=$final_fee_paid_upaid['finereceived'];
$final_total_fee_amt[33]=$final_fee_paid_upaid['discountamt'];

return $final_total_fee_amt;
	}

$fee_amount_total=$fee_paid_total=$fee_unpaid_total=$fee_sship_total=$fee_dme_total=$fee_acme_total=0;
$display='';
           
 $year_list=array('2018','2019','2019');
     $academic_year_array=$academic_year_array1;
        for($i=substr($academic_year_array1['P.G']['regular'],0,4);$i>=$year_list[0];$i--){
            $ac_year=$i.'-'.($i+1);
         
$cy=callYear($ac_year,$cur_date);
	
$today=date('Y-m-d');
$yesterday=date('Y-m-d',strtotime($today.' -1 day'));
$this_week=date('Y-m-d',strtotime($today.' -6 day'));
$this_month=date('Y-m').'-01';
$last_month=date('Y-m',strtotime($today.' -1 month')).'-01';
$prevlast_month=date('Y-m',strtotime($today.' -2 month')).'-02';


$sql_today=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT SUM( t_collect )
FROM (SELECT total_amount AS t_collect FROM  student_fee WHERE del=1 AND  paid_date='$today' GROUP BY receipt_no) AS feecollection"));
$sql_yday=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT SUM( t_collect )
FROM (SELECT total_amount AS t_collect FROM  student_fee WHERE del=1 AND  paid_date='$yesterday' GROUP BY receipt_no) AS feecollection"));
$sql_tweek=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT SUM( t_collect )
FROM (SELECT total_amount AS t_collect FROM  student_fee WHERE del=1 AND  paid_date>='$this_week'  AND  paid_date<='$today' GROUP BY receipt_no) AS feecollection"));
$sql_tmonth=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT SUM( t_collect )
FROM (SELECT total_amount AS t_collect FROM  student_fee WHERE del=1 AND  paid_date>='$this_month'  AND  paid_date<='$today' GROUP BY receipt_no) AS feecollection"));
$sql_pmonth=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT SUM( t_collect )
FROM (SELECT total_amount AS t_collect FROM  student_fee WHERE del=1 AND  paid_date>='$last_month'  AND  paid_date<'$this_month' GROUP BY receipt_no) AS feecollection"));
$sql_prevmonth=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT SUM( t_collect )
FROM (SELECT total_amount AS t_collect FROM  student_fee WHERE del=1 AND  paid_date>='$prevlast_month'  AND  paid_date<'$last_month' GROUP BY receipt_no) AS feecollection"));


           $display.= '<div class="row">
	 <section class="panel"  >
             <header class="panel-header" style="background-color:#682222;">
             <div style="float:left;text-align:left;font-size:24px;width:80%;""><strong>Academic Year : '.$ac_year.'</strong>  </div>
            <div>
            <input type="checkbox" id="fee_report_'.$i.'" onclick="call_fee_report('.$i.')"/>
        </div>
             </header>
             </section>	 </div>	  
             
    <div class="row" id="feedetail_'.$i.'" style="display:block;">    
           <div class="col-sm-2"><section class="panel">
           <div class="panel-body"><div class="row"> <div class="col-xs-12">
           <div class="library_count_h"> <i class="icon-inr"></i> '.IND_money_format($cy[8]+0).'
           </div></div></div></div>
           <footer class="pie-foot-s lib" style="background:#ff7a00;">
           Fee Amount 
           </footer></section></div>
	  
           <div class="col-sm-2"><section class="panel">
           <div class="panel-body"><div class="row"> <div class="col-xs-12">
           <div class="library_count_h"> <i class="icon-inr"></i> '.IND_money_format($cy[13]+0).'
           </div></div></div></div>
           <footer class="pie-foot-s lib" style="background:#ff7a00;">
               Fee Paid 
           </footer></section></div>
	  
           <div class="col-sm-2"><section class="panel">
           <div class="panel-body"><div class="row"> <div class="col-xs-12">
           <div class="library_count_h"> <i class="icon-inr"></i> '.IND_money_format($cy[18]+0).'
           </div></div></div></div>
           <footer class="pie-foot-s lib" style="background:#ff7a00;">
              Fee Unpaid 
           </footer></section></div>
	  
           <div class="col-sm-2"><section class="panel">
           <div class="panel-body"><div class="row"> <div class="col-xs-12">
           <div class="library_count_h"> <i class="icon-inr"></i> '.IND_money_format($cy[23]+0).'
           </div></div></div></div>
           <footer class="pie-foot-s lib" style="background:#ff7a00;">
              Scholarship
           </footer></section></div>
	  
           <div class="col-sm-2"><section class="panel">
           <div class="panel-body"><div class="row"> <div class="col-xs-12">
           <div class="library_count_h"> <i class="icon-inr"></i> '.IND_money_format($cy[26]+0).'
           </div></div></div></div>
           <footer class="pie-foot-s lib" style="background:#ff7a00;">
              DME Tuition Fee
           </footer></section></div>
      
           <div class="col-sm-2"><section class="panel">
           <div class="panel-body"><div class="row"> <div class="col-xs-12">
           <div class="library_count_h"> <i class="icon-inr"></i> '.IND_money_format($cy[29]+0).'
           </div></div></div></div>
           <footer class="pie-foot-s lib" style="background:#ff7a00;">
              ACMEC Sholorship
           </footer></section></div>
</div> ';




	 $display.='       
             
<div class="row" id="fee_detail_'.$i.'" style="display:none;">
       <div class="col-sm-4">
          <section class="panel">
              <div class="panel-body-height">
               <div class="row"> <div class="col-xs-12">
                  <div class="library_count"> <i class="icon-inr"></i> '.IND_money_format($cy[8]+0).'
                  <p class="subFee"><small>College Fee </small>  <i class="icon-inr"></i> '.IND_money_format($cy[9]+0).'</p>
                  <p class="subFee"><small>Hostel Fee </small>  <i class="icon-inr"></i> '.IND_money_format($cy[10]+0).'</p>
                  <p class="subFee"><small>Exam Fee </small>  <i class="icon-inr"></i> '.IND_money_format($cy[11]+0).'</p>
                  <p class="subFee"><small>Stationary Fee </small>  <i class="icon-inr"></i> '.IND_money_format($cy[12]+0).'</p>
                  </div></div></div></div>
              <footer class="pie-foot lib" style="background:#ff7a00;">
               Fee Amount 
              </footer>
          </section>
      </div>
	  
	  <div class="col-sm-4">
          <section class="panel">
              <div class="panel-body-height">
               <div class="row"> <div class="col-xs-12">
                  <div class="library_count"> <i class="icon-inr"></i>  '.IND_money_format($cy[13]+0).'
                  <p class="subFee"><small>College Fee </small> <i class="icon-inr"></i> '.IND_money_format($cy[14]+0).'</p>
                  <p class="subFee"><small>Hostel Fee </small> <i class="icon-inr"></i>  '.IND_money_format($cy[15]+0).'</p>
                  <p class="subFee"><small>Exam Fee </small> <i class="icon-inr"></i> '.IND_money_format($cy[16]+0).'</p>
                  <p class="subFee"><small>Stationary Fee </small> <i class="icon-inr"></i>  '.IND_money_format($cy[17]+0).'</p>
                  </div>
               </div> </div>
              </div>
              <footer class="pie-foot lib" style="background:#ff7a00;">
               Fee Paid 
              </footer>
          </section>
      </div>
	  
	  <div class="col-sm-4">
          <section class="panel">
              <div class="panel-body-height">
               <div class="row"> <div class="col-xs-12">
                  <div class="library_count">  <i class="icon-inr"></i> '.IND_money_format($cy[18]+0).'
                  <p class="subFee"><small>College Fee </small>  <i class="icon-inr"></i> '.IND_money_format($cy[19]+0).'</p>
                  <p class="subFee"><small>Hostel Fee </small>  <i class="icon-inr"></i> '.IND_money_format($cy[20]+0).'</p>
                  <p class="subFee"><small>Exam Fee </small>  <i class="icon-inr"></i> '.IND_money_format($cy[21]+0).'</p>
                  <p class="subFee"><small>Stationary Fee </small>  <i class="icon-inr"></i> '.IND_money_format($cy[22]+0).'</p>
                  </div>
               </div> </div>
              </div>
              <footer class="pie-foot lib" style="background:#ff7a00;">
              Fee Unpaid 
              </footer>
          </section>
      </div>
	  
	  <div class="col-sm-3">
          <section class="panel">
              <div class="panel-body">
               <div class="row"> <div class="col-xs-12">
                  <div class="library_count">  <i class="icon-inr"></i> '.IND_money_format($cy[23]+0).'
                  <p class="subFee"><small>Received </small> <i class="icon-inr"></i> '.IND_money_format($cy[24]+0).'</p> 
                  <p class="subFee"><small>Total </small> <i class="icon-inr"></i> '.IND_money_format($cy[25]+0).' </p></div>
               </div> </div>
              </div>
              <footer class="pie-foot lib" style="background:#ff7a00;">
              Scholarship
              </footer>
          </section>
      </div>
	  
	  <div class="col-sm-3">
          <section class="panel">
              <div class="panel-body">
               <div class="row"> <div class="col-xs-12">
                  <div class="library_count"> <i class="icon-inr"></i> '.IND_money_format($cy[26]+0).'
                  <p class="subFee"><small>Received </small>  <i class="icon-inr"></i> '.IND_money_format($cy[27]+0).'</p> 
                  <p class="subFee"><small>Total </small>  <i class="icon-inr"></i> 
                  '.IND_money_format($cy[28]+0).' </p>
                  </div>
               </div> </div>
              </div>
              <footer class="pie-foot lib" style="background:#ff7a00;">
              DME Tuition Fee
              </footer>
          </section>
      </div>
      
      <div class="col-sm-3">
          <section class="panel">
              <div class="panel-body">
               <div class="row"> <div class="col-xs-12">
                  <div class="library_count"> <i class="icon-inr"></i> '.IND_money_format($cy[29]+0).'
                  <p class="subFee"><small>Received </small>  <i class="icon-inr"></i> '.IND_money_format($cy[30]+0).'</p> 
                  <p class="subFee"><small>Total </small>  <i class="icon-inr"></i> 
                  '.IND_money_format($cy[31]+0).' </p>
                  </div>
               </div> </div>
              </div>
              <footer class="pie-foot lib" style="background:#ff7a00;">
              ACMEC Sholorship
              </footer>
          </section>
      </div>
	  
	  <div class="col-sm-3">
          <section class="panel">
              <div class="panel-body">
               <div class="row"> <div class="col-xs-12">
                  <div class="library_count">
                  <p><br> <small>Fine Received </small>  <i class="icon-inr"></i> '.IND_money_format($cy[32]+0).'</p>
                  <p> <small>Discounted </small>  <i class="icon-inr"></i> '.IND_money_format($cy[33]+0).'</p></div>
               </div> </div>
              </div>
              <footer class="pie-foot lib" style="background:#ff7a00;">
              Fine & Discounted
              </footer>
          </section>
      
	   
        
	  
	  
	  </div>


             
             <div class="row">
		  <div class="col-sm-4 " >
             <section class="panel" >
             <header class="panel-heading">
                 <strong>Fee Amount</strong>
             </header>
             <div class="dashboard-panel">
			 '.$cy[0]. '
			 </div>
			 </section>
		  </div>
			 
		  <div class="col-sm-4 " >
             <section class="panel" >
             <header class="panel-heading">
                 <strong>Fee Paid</strong>
             </header>
             <div class="dashboard-panel">
			 '.$cy[1]. '
			 </div>
			 </section>
		  </div>
		
	 
		     <div class="col-sm-4 " >
             <section class="panel" >
             <header class="panel-heading">
                 <strong>Fee Pending</strong>
             </header>
             <div class="dashboard-panel">
			 '.$cy[2]. '
			 </div>
			 </section>
			 </div></div>
		 <div class="row">
			 <div class="col-sm-4">
             <section class="panel"  >
             <header class="panel-heading">
                 <strong>Exam Fee</strong>
             </header>
             <div class="dashboard-panel">
			 '.$cy[4]. '
			 </div></section></div>
			 
			 <div class="col-sm-4 " >
             <section class="panel"  >
             <header class="panel-heading">
                 <strong>Stationary Fee</strong>
             </header>
             <div class="dashboard-panel">
			 '.$cy[5]. '
			 </div></section></div>
			 
			 <div class="col-sm-4 " >
             <section class="panel"  >
             <header class="panel-heading">
                 <strong>Hostel Fee</strong>
             </header>
             <div class="dashboard-panel">
			 '.$cy[3]. '
			 </div></section></div>

			 <div class="col-sm-3 " >
             <section class="panel"  >
             <header class="panel-heading">
                 <strong>Fine & Discount</strong>
             </header>
             <div class="dashboard-panel">
			 '.$cy[6]. '
			 </div></section></div>
			 
			 <div class="col-sm-6 " >
             <section class="panel"  >
             <header class="panel-heading">
                 <strong>Scholarship, DME & ACMEC</strong>
             </header>
             <div class="dashboard-panel">
			 '.$cy[7]. '
			 </div></section></div>
             
           
           <div class="col-sm-3 " >
             <section class="panel" style="height:330px;">
             <header class="panel-heading">
                 <strong>Fee Collection</strong>
             </header>
             <div class="panel-body">
             <table class="table table-bordered">
             <thead><tr><th>Day</th><th>Amount</th> </tr></thead>
             <tbody>
             <tr><td>Today</td>
             <td class="text-right"> <i class="icon-inr"></i> '.(IND_money_format($sql_today[0]+0)).'</td></tr>
             <tr><td>Yesterday</td>
             <td class="text-right"> <i class="icon-inr"></i> '.(IND_money_format($sql_yday[0]+0)).'</td></tr>
             <tr><td>Last 7 days</td>
             <td class="text-right"> <i class="icon-inr"></i> '.(IND_money_format($sql_tweek[0]+0)).'</td></tr>
             <tr><td>'.date('F Y',strtotime($this_month)).'</td>
             <td class="text-right"> <i class="icon-inr"></i> '.(IND_money_format($sql_tmonth[0]+0)).'</td></tr>
             <tr><td>'.date('F Y',strtotime($last_month)).'</td>
             <td class="text-right"> <i class="icon-inr"></i> '.(IND_money_format($sql_pmonth[0]+0)).'</td></tr>
             <tr><td>'.date('F Y',strtotime($prevlast_month)).'</td>
             <td class="text-right"> <i class="icon-inr"></i> '.(IND_money_format($sql_prevmonth[0]+0)).'</td></tr>
             </tbody>
             </table>
              </div>
             </section></div></div></div>';

$fee_amount_total+=$cy[8];
$fee_paid_total+=$cy[13];
$fee_unpaid_total+=$cy[18];
$fee_unpaid_college+=$cy[19];
$fee_unpaid_hostel+=$cy[20];
$fee_unpaid_exam+=$cy[21];
$fee_unpaid_shree+=$cy[22];
$fee_sship_total+=$cy[23];
$fee_dme_total+=$cy[26];
$fee_acme_total+=$cy[29];

}//for ac_year

echo '
<div class="row">
	 <section class="panel"  >
             <header class="panel-header" style="background-color:#682222;">
             <div style="float:left;text-align:left;font-size:24px;width:80%;height:20%"><strong>Overall</strong>  </div>
            <div>&nbsp;
        </div>
             </header>
             </section>	 </div>	 
<div class="row" id="feedetail_'.$i.'" style="display:block;">    
           <div class="col-sm-2"><section class="panel">
           <div class="panel-body"><div class="row"> <div class="col-xs-12">
           <div class="library_count_h"> <i class="icon-inr"></i> '.IND_money_format($fee_unpaid_college+0).'
           </div></div></div></div>
           <footer class="pie-foot-s lib" style="background:#ff7a00;">
              Fee Unpaid - College
           </footer></section></div>
	  
           <div class="col-sm-2"><section class="panel">
           <div class="panel-body"><div class="row"> <div class="col-xs-12">
           <div class="library_count_h"> <i class="icon-inr"></i> '.IND_money_format($fee_unpaid_hostel+0).'
           </div></div></div></div>
           <footer class="pie-foot-s lib" style="background:#ff7a00;">
              Fee Unpaid - Hostel
           </footer></section></div>
	  
           <div class="col-sm-2"><section class="panel">
           <div class="panel-body"><div class="row"> <div class="col-xs-12">
           <div class="library_count_h"> <i class="icon-inr"></i> '.IND_money_format($fee_unpaid_exam+0).'
           </div></div></div></div>
           <footer class="pie-foot-s lib" style="background:#ff7a00;">
              Fee Unpaid - Exam
           </footer></section></div>
	  
           <div class="col-sm-2"><section class="panel">
           <div class="panel-body"><div class="row"> <div class="col-xs-12">
           <div class="library_count_h"> <i class="icon-inr"></i> '.IND_money_format($fee_unpaid_shree+0).'
           </div></div></div></div>
           <footer class="pie-foot-s lib" style="background:#ff7a00;">
              Fee Unpaid - Stationary
           </footer></section></div>
	  
           <div class="col-sm-2"><section class="panel">
           <div class="panel-body"><div class="row"> <div class="col-xs-12">
           <div class="library_count_h"> <i class="icon-inr"></i> '.IND_money_format($fee_sship_total+0).'
           </div></div></div></div>
           <footer class="pie-foot-s lib" style="background:#ff7a00;">
              Scholarship
           </footer></section></div>
	  
           <div class="col-sm-2"><section class="panel">
           <div class="panel-body"><div class="row"> <div class="col-xs-12">
           <div class="library_count_h"> <i class="icon-inr"></i> '.IND_money_format($fee_dme_total+0).'
           </div></div></div></div>
           <footer class="pie-foot-s lib" style="background:#ff7a00;">
              DME Tuition Fee
           </footer></section></div>
      
           
</div>'.$display;


?>



                  </div> </aside></div>
          </section>
      </section>
      <!--main content end-->
  </section>

  <?PHP    echo $basic_js_details_array['basic'] . $basic_js_details_array['color_picker'] . $basic_js_details_array['date_picker']; ?>
 <script>
 $(document).ready(function(){
 


 $( "#attendance_date" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0, endDate:"<?PHP  echo date('d-m-Y'); ?>"   }); 
});

function callFeeReport(course,ayear,atype,cyear,cdate,ctype,fcat,hostel,examination,stationary)
{
	var url="fee_dashboard_report_v2.php?course="+course+"&ayear="+ayear+"&atype="+atype+"&cyear="+cyear+"&cdate="+cdate+"&ctype="+ctype+"&fcat="+fcat+"&hostel="+hostel+"&examination="+examination+"&stationary="+stationary+"&flag=1";
	var pwin=window.open(url,'Report','scrollbars=1');
	pwin.focus();
}
function call_fee_report(acyear)
{
   
var checkBox = document.getElementById("fee_report_"+acyear);
  var text = document.getElementById("fee_detail_"+acyear);
  if (checkBox.checked == true){
    text.style.display = "block";
  } else {
     text.style.display = "none";
  }
  var text = document.getElementById("feedetail_"+acyear);
  if (checkBox.checked == false){
    text.style.display = "block";
  } else {
     text.style.display = "none";
  }
}
function call2222_fee_report(acyear)
{

  if(document.getElementById('fee_report').checked==true)
    document.getElementById('fee_detail').style.display='block';
    
  else 
    document.getElementById('fee_detail').style.display='none';

 
}
</script>
  </body>
</html>
