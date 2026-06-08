<?PHP  
function inner_widget($widget_case,$course_name_list,$academic_year_ref,$bg_image,$other_input)
{
$output='';
$cdate=date('Y-m-d'); 
switch($widget_case)
{

////////////////////////////////////////Activty Report//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "13":

			$total_user=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT id FROM web_account_setup WHERE del=1 ORDER BY id ASC'));
    
$today_logged_in=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT DISTINCT(log_username) FROM log_tb WHERE del=1 AND log_page='index' AND log_operation='login'  AND log_username!='igrapix' AND DATE(log_timestamp)='$cdate' "));

$past_five_min=date('Y-m-d H:i:s',strtotime("-5 minutes"));
    
$today_active=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT DISTINCT(log_username) FROM log_tb WHERE del=1 AND log_username!=''  AND log_username!='igrapix' AND log_timestamp>='$past_five_min' "));


$output.='
                            <li  data-index="gslider-'.$widget_case.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
<svg width=â960â height=â550â viewbox="0 0 50 50" xmlns=âhttp://www.w3.org/2000/svg" xmlns:xlink=âhttp://www.w3.org/1999/xlink">
<linearGradient id="SVGID_81" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="535" y2="514">
<stop offset="0%" style="stop-color:rgb(0,196,244);stop-opacity: 1"/>
<stop offset="100%" style="stop-color:rgb(3,96,120);stop-opacity: 1"/>
</linearGradient>
<path id="square__20188181226465503380010" d="M 0 0 L 535 0 L 535 514 L 0 514 L 0 0 Z" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: url(#SVGID_81); fill-rule: nonzero; opacity: 1;" transform="translate(235.03 341.1) scale(1 1.48) translate(-267.5, -257) " stroke-linecap="round" />
<circle id="circle__20188181218436222141123" cx="0" cy="0" r="82.5" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(241,194,50); fill-rule: nonzero; opacity: 0.6;" transform="translate(363.47 97.59) scale(2.18 2.23) "/>
	<g id="itext__20188181217546010717413" transform="translate(82.93 95.66) scale(2.9 2.64)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-14.1" y="-9.04" width="28.2" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-14.1" y="5.03" >Text</tspan></text>
	</g>
	<g id="Copy__2018818121881941862555" transform="translate(121.99 126.88) scale(1.51 1.37)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-51.98" y="-9.04" width="103.96" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-51.98" y="5.03" >gsjgjcgjxzccjxcj</tspan></text>
	</g>
<linearGradient id="SVGID_82" gradientUnits="userSpaceOnUse" x1="-15.1015625" y1="-9.04" x2="13.1015625" y2="9.04">
<stop offset="0%" style="stop-color:rgb(0,196,244);stop-opacity: 1"/>
<stop offset="100%" style="stop-color:rgb(3,96,120);stop-opacity: 1"/>
</linearGradient>
	<g id="itext__20188181227365854207402" transform="translate(57.84 51.12) scale(1.27 1.27)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-15.1" y="-9.04" width="30.2" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: url(#SVGID_82); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-15.1" y="5.03" >Date</tspan></text>
	</g>
<linearGradient id="SVGID_83" gradientUnits="userSpaceOnUse" x1="-110" y1="0" x2="110" y2="0">
<stop offset="0%" style="stop-color:rgb(0,196,244);stop-opacity: 1"/>
<stop offset="100%" style="stop-color:rgb(3,96,120);stop-opacity: 1"/>
</linearGradient>
<line id="line__20188181229334765807224" x1="-110" y1="0" x2="110" y2="0" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: url(#SVGID_83); fill-rule: nonzero; opacity: 1;" transform="translate(262.03 277.5)"/>
</svg>
                          <div class="widget_container tv_con_'.$widget_case.'">  


<div style="width:90%;height:200px;margin:1%;padding: 10px;float:left;">
  <div style="float:right;width:100%;height:100;line-height;100%" class="tv_title1">CIS Software Log </div>
  <div style="float:left;width:20%;height:150px;border:thin solid #B6B3B7;padding:20px;margin:1%; background-color:#777;   ">
    <div style="width:10%;font-family:Georgia; " class="tv_text2">User Access in database</div>
    
  </div>
  <div style="float:left;width:20%;height:150px;border:thin solid #B6B3B7;padding:20px;margin:1%; background-color:#777;  ">
    <div class="tv_text2">Total Users </div>
    <div class="tv_text1"> '. $total_user.'</div>
  </div>
  <div style="float:left;width:20%;height:150px;border:thin solid #B6B3B7;padding:20px;margin:1%; background-color:#777; ">
    <div class="tv_text2">Today Login </div>
    <div class="tv_text1"> '. ($today_logged_in+0).'</div>
  </div>
	<div style="float:left;width:20%;height:150px;border:thin solid #B6B3B7;padding:20px;margin:1%; background-color:#777; ">
    <div class="tv_text2">Current Login</div>
    <div class="tv_text1"> '. ($today_active+0).'</div>
  </div>
</div>
</div>

</div>

</li>'; 
 

			break;



////////////////////////////////////////Announcements//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "11":

			$sql_chapter='SELECT title, description, from_date,id FROM  staff_announcement WHERE del=1 AND from_date<="'.$cdate.'" AND to_date>="'.$cdate.'" AND tv_widget=1  ORDER BY from_date DESC';
                        $result_chapter=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_chapter); 
                        if(mysqli_num_rows($result_chapter)>0)
                        { 
                        $ann_counter=0;
                        while(($row_chapter=mysqli_fetch_array($result_chapter))!=false)
                        {
                        $event_title=$row_chapter['title'];
                        $event_description=$row_chapter['description'];
                        $event_date=$row_chapter['from_date'];
                        $g_id=$row_chapter['id'];
                             $output.='
                            <li data-index="gslider-'.$widget_case.'-'.$g_id.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'">  
                            <div class="tv_title1"> '.stripslashes($event_title).' </div>
                            <div class="tv_text2">'.date('d-m-Y',strtotime($event_date)).'</div>
                            <div class="tv_text1">'.stripslashes($event_description).'</div>
                             </div> 
                            </div> </li>'; 
}
                        } 
 

			break;



////////////////////////////////////////Circulars//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "15":

			$sql_chapter='SELECT * FROM  circular_tb WHERE del=1 AND c_date<="'.$cdate.'" AND to_date>="'.$cdate.'"   ORDER BY c_date DESC';
                        $result_chapter=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_chapter);
                        $ann_marquee='';
                        if(mysqli_num_rows($result_chapter)>0)
                        { 
                        $ann_counter=0;
                        while(($row_chapter=mysqli_fetch_array($result_chapter))!=false)
                        {
                        $event_title=$row_chapter['title'];
                        $event_s_title=$row_chapter['s_title'];
                        $event_description=$row_chapter['description'];
                        $event_date=$row_chapter['c_date']; 
                        $g_id=$row_chapter['id']; 
                        $c_signature= $row_chapter['c_signature'];
	                    $f_circular_dear_include= $row_chapter['dear_include'];

                        $f_c_from= $row_chapter['c_from'];
                        $f_c_venue= $row_chapter['c_venue'];
                        $f_to_dept= explode(',',$rows['to_dept']);
                        $f_to_board= explode(',',$rows['to_board']);

                        $c_signature_list=explode(',',$c_signature);
                        
                        $f_replace=array( 
                		"_insert_student_staff_name_" => "Student", 
                		"_insert_parent_name_" => "", 
                		"_insert_parent_relation_" => "", 
                		"_insert_he_she_tc_" => "He/She", 
                		"_insert_his_her_tc_" => "His/Her", 
                		"_insert_he_she_" => "he/she", 
                		"_insert_his_her_" => "his/her", 
                		"_insert_register_no_" => "", 
                		"_insert_course_name_" => "", 
                		"_insert_current_year_" => "", 
                		"_insert_staff_id_" => "", 
                		"_insert_staff_designation_" => "", 
                		"_insert_staff_department_" => ""
                		);
                		foreach($f_replace as $find_str => $replace_str)
                		{
                		   $event_description=str_replace($find_str,$replace_str,$event_description);
                		}
                            
                        $scount=sizeof($c_signature_list);
                        $talign='center';
                        $row_width=100;
                        $signature_row='';
                        if($scount>0){ 
                        $row_width=floor(100/$scount);
                        if($scount==1)$talign='right';
                        foreach($c_signature_list as $sign_id){
                            $sql_sign=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT id, name, attach FROM  circular_setup WHERE del=1 AND id="'.$sign_id.'"')); 
                            if($sql_sign['id']){
                            $copyto=$sql_sign['name']; 
                            $attach=$sql_sign['attach']; 
                            $signature_row.='<td align="'.$talign.'" width="'.$row_width.'" class="asignimg">
                            '.($attach?'<img src="../files/certificate/sign/'.$attach.'"   style="width:100px;"/>':'').'
                            <p class="asign">'.$copyto.'</p>
                            </td>';
                            }
                        }
                        }
                        if($signature_row){
                            $signature_row='<table cellpadding="0" cellspacing="0" border="0" width="100%" ><tr>'.$signature_row.'</tr></table>';
                        }
                            
                        $department_array=array();
                        $designation_array=array();
                        $sql_section='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
                        $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_section);
                        while(($row_section=mysqli_fetch_array($result_section))!=false)
                        {
                        $c_id=$row_section['id'];
                        $category_name=$row_section['name'];
                        $category_name=stripslashes($category_name);
                        $department_array[$c_id]=$category_name;
                        }  
                        $sql_section='SELECT * FROM  circular_setup WHERE del=1 AND c_type="copyto" ORDER BY c_order ASC';
                        $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_section);
                        while(($row_section=mysqli_fetch_array($result_section))!=false)
                        {
                        $c_id=$row_section['id'];
                        $category_name=$row_section['name'];
                        $category_name=stripslashes($category_name); 
                        $noticeboard_array[$c_id]=$category_name;

                        } 
                            
                        $dear_str='';
                        if($f_circular_dear_include=='student_name')
                        $dear_str='<p><strong> Dear,</strong></p>';
                        else if($f_circular_dear_include=='father_name')
                        $dear_str='<p><strong> Dear ,</strong></p>';

                        $csfrom=substr(0,5,$department_array[$f_c_from]);   

                        $copy_to_str='';
                        $cpcount=0;
                        if($f_circular_a_for=='staff')
                        $copy_to_str=(++$cpcount).'.Staff, ';
                        if($f_circular_a_for=='student')
                        $copy_to_str.=(++$cpcount).'.Student, ';
                        foreach($f_to_board as $bid){
                        if($noticeboard_array[$bid])
                        $copy_to_str.=(++$cpcount).'.'.$noticeboard_array[$bid].', '; 
                        }
                        foreach($f_to_dept as $bid){
                        if($department_array[$bid])
                        $copy_to_str.=(++$cpcount).'.'.$department_array[$bid].', '; 
                        }
                        if($copy_to_str=='')
                        $copy_to_str=(++$cpcount).'.Staff, '.(++$cpcount).'.Student, ';
                            
		
                           $output.='
                            <li  data-index="gslider-'.$widget_case.'-'.$g_id.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'"> 
                          <div class="tv_text1"  style="text-align:center;">
                                  <table width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
                        <tbody> 
<tr>
                        <td width="45%" valign="top" align="left" class="tv_text1">CIRCULAR      Ref: CIR/APDCH/'.($csfrom?$csfrom.'/':'').str_pad($g_id,5,'0',STR_PAD_LEFT).'</td>
                        <td width="45%" valign="top" align="right" class="tv_text1">'.date('d.m.Y',strtotime($event_date)).'</td>
                        </tr>
                        </table> </div>


                            <div class="tv_title1"> '.stripslashes($event_title).' </div>
                            <div class="tv_title2"> '.stripslashes($event_s_title).' </div> 
                            <div class="tv_text1">'.($csfrom?'<p>From: '.$department_array[$f_c_from].'</p><br>':'').'
 '.$dear_str.'
 '.$event_description.'
  
'.($f_c_venue?'<p>Venue: '.$f_c_venue.'</p><br>':'').$signature_row.'</div>

<div class="tv_text2">Copy To:<br>
 '.substr($copy_to_str,0,-2).'.</div>
 
                             </div> 
                            </div> </li>'; 

   
                             
                        }
                        } 

			break;



////////////////////////////////////////Fee Collection//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "12":

			$today=$cdate;
$yesterday=date('Y-m-d',strtotime($today.' -1 day'));
$this_week=date('Y-m-d',strtotime($today.' -6 day'));
$this_month=date('Y-m').'-01';
$last_month=date('Y-m',strtotime($today.' -1 month')).'-01';

$sql_today=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT SUM( t_collect )
FROM (SELECT total_amount AS t_collect FROM  student_fee WHERE del=1 AND  paid_date='$today' GROUP BY receipt_no) AS feecollection"));
$sql_yday=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT SUM( t_collect )
FROM (SELECT total_amount AS t_collect FROM  student_fee WHERE del=1 AND  paid_date='$yesterday' GROUP BY receipt_no) AS feecollection"));
$sql_tweek=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT SUM( t_collect )
FROM (SELECT total_amount AS t_collect FROM  student_fee WHERE del=1 AND  paid_date>='$this_week'  AND  paid_date<='$today' GROUP BY receipt_no) AS feecollection"));
$sql_tmonth=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT SUM( t_collect )
FROM (SELECT total_amount AS t_collect FROM  student_fee WHERE del=1 AND  paid_date>='$this_month'  AND  paid_date<='$today' GROUP BY receipt_no) AS feecollection"));
$sql_pmonth=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT SUM( t_collect )
FROM (SELECT total_amount AS t_collect FROM  student_fee WHERE del=1 AND  paid_date>='$last_month'  AND  paid_date<'$this_month' GROUP BY receipt_no) AS feecollection"));

    
    
$output.='
                            <li data-index="gslider-'.$widget_case.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'">  
                            <div class="tv_title1"> Student Fees Report</div>
                             <div class="tv_title2">'.date('d-m-Y',strtotime($cdate)).'</div> 
    <div >
      <table > 
    <tr>
        <td class="tv_text1" width="200">Today</td> 
        <td class="tv_text2 text-right" width="300"> <i class="icon-inr"></i> '.(IND_money_format($sql_today[0]+0)).'</td>
    </tr>
    <tr>
        <td class="tv_text1">Yesterday</td> 
        <td class="tv_text2 text-right"> <i class="icon-inr"></i> '.(IND_money_format($sql_yday[0]+0)).'</td>
    </tr>
    <tr>
        <td class="tv_text1">Last 7 days</td> 
        <td class="tv_text2 text-right"> <i class="icon-inr"></i> '.(IND_money_format($sql_tweek[0]+0)).'</td>
    </tr>
    <tr>
        <td class="tv_text1">'.date('F Y',strtotime($this_month)).'</td> 
        <td class="tv_text2 text-right"> <i class="icon-inr"></i> '.(IND_money_format($sql_tmonth[0]+0)).'</td>
    </tr>
    <tr>
        <td class="tv_text1">'.date('F Y',strtotime($last_month)).'</td> 
        <td class="tv_text2 text-right"> <i class="icon-inr"></i> '.(IND_money_format($sql_pmonth[0]+0)).'</td>
    </tr> 
</table>
     </div> 


                    
                             </div> 
                            </div> </li>'; 
 

			break;



////////////////////////////////////////Fee Pending//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "32":

			$academic_year_array=$academic_year_ref;

$sql_t="SELECT DISTINCT(A.fee_type), B.fee_id, B.fee_type from fee_name_master AS A INNER JOIN fee_type_master AS B ON A.fee_type=B.id WHERE A.del=1  ORDER BY  B.fee_order ASC,  A.fee_order ASC";
$result_t=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_t);
$fee_category_array=array();
$fee_h_category_array=array();
$final_fee_paid_upaid=array(); 
$hostel_header=$hostel_header1=$hostel_body_merge='';
while(($rows_t=mysqli_fetch_array($result_t))!=false)
{
$ref_fee_type=$rows_t[0];
$rfee_id=$rows_t[1];
$rfee_type=$rows_t[2];
$fee_category_array[$ref_fee_type]=$rfee_type;
if(strstr(strtolower($rfee_type),'hostel')==true)
{   
$fee_h_category_array[$ref_fee_type]=$rfee_type;
} 
} 
 
$sql="SELECT id FROM  fee_label_master WHERE  del=1 AND fee_name LIKE 'hostel%' ORDER BY fee_order ASC";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql);
$hostel_fee_name_except='';
while(($rows=mysqli_fetch_array($result))!=false)
{
$id=$rows['id']; 
$hostel_fee_name_except.=" AND fee_name!='$id' ";
}

$fee_scholar_array=array();  
$sql="SELECT * FROM  fee_label_master WHERE  del=1 ORDER BY fee_order ASC";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql);
while(($rows=mysqli_fetch_array($result))!=false)
{
$id=$rows['id']; 
$is_scholar=$rows['is_scholar']; 
if($is_scholar==1){  $fee_scholar_array[]=$id; } 
}
          

$course_array=array("U.G___regular", "U.G___additional","P.G___regular"); 
foreach($course_array as $crs_abatch)
{
    $crs_abatch_list=explode('___',$crs_abatch); 
    $crs_name = $crs_abatch_list[0];
    $crs_type = $crs_abatch_list[1]; 
     
	$sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1 AND course_name="'.$crs_name.'" ORDER BY c_order ASC';
	$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_section); 
	$final_course_wise_fee=array();
	$ac_year=$academic_year_array[$crs_name][$crs_type]; 
    
    $sql_adt=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT from_date FROM  basic_setup_academic WHERE course_name='$crs_name' AND academic_year='$ac_year' AND academic_batch='$crs_type' AND del=1"));
    $hf_date=$sql_adt[0];
    
    if($hf_date && $hf_date!='0000-00-00')
        $hf_date=date('Y-m-d',strtotime($hf_date));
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
			$final_course_wise_fee[$cyear]['name']=$cyear_label.' Year '; 
			$f_result_stu=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.id, A.register_no, A.academic_year, A.admission_source, A.scholar_ship, A.caste_scholar_ship, A.first_graduate, A.tf_amount  FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$c_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cdate')   AND B.del=1  AND B.course_id='$c_id' AND B.academic_year='$ac_year' AND B.current_year='$cyear' AND B.academic_batch='$crs_type'");
			while(($f_row_stu=mysqli_fetch_array($f_result_stu))!=false)
			{
				$stu_id=$f_row_stu[0];
				$stu_rno=$f_row_stu[1];
				$stu_adm_year=$f_row_stu[2];
				$stu_adm_src=$f_row_stu[3];
				$stu_scholar=$f_row_stu[4];
				$stu_scholar_com=($f_row_stu[6]==1?'firstgraduate':$f_row_stu[5]);
                $stu_tf_amount=$f_row_stu[7]; 
				$sql_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT academic_year, academic_type FROM student_academic_tb WHERE  del=1 AND s_id="'.$stu_id.'" AND course_id="'.$c_id.'" AND current_year="'.$cyear.'" AND academic_batch="'.$crs_type.'" ORDER BY academic_year DESC');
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
                
                $sql_tsub=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT s_amount FROM student_fee_scholarship WHERE del=1 AND course_id='$c_id' AND academic_year='$ac_year' AND academic_batch='$crs_type' AND current_year='$cyear' AND s_id='$stu_id' ")); 
                $sc_fee_amount=$sql_tsub[0]+0;
                
                $sql_tsub=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT s_amount FROM student_fee_dme WHERE del=1 AND course_id='$c_id' AND academic_year='$ac_year' AND academic_batch='$crs_type' AND current_year='$cyear' AND s_id='$stu_id' ")); 
                $tf_fee_amount=($sql_tsub[0]>0?$sql_tsub[0]:$stu_tf_amount+0);
                $tf_fee_amount1= $sql_tsub[0]+0;
                
                $scholarship_amt=$sc_fee_amount+$tf_fee_amount;
                $sc_fee_amount1=0;
                  
				if($stu_final_actype)
				{
					
					$room_query="SELECT A.room_id, C.block_id FROM hostel_rooms_tb AS A INNER JOIN  student_hostel_tb AS B ON A.id=B.room_no INNER JOIN hostel_blocks_tb AS C ON B.block_no=C.id where  A.del =1 AND B.del =1 AND C.del =1 AND B.s_id='$stu_id' AND (B.to_month>='$hf_date' OR B.to_month='0000-00-00')  " ;
					$room_result=mysqli_query($GLOBALS["__CIS_MYSQLI"],$room_query);
					$room_rows = mysqli_fetch_array($room_result);
					$room_id = $room_rows[0]; 

					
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
					 
					foreach($fee_category_array as $ftype => $ftype_str)
					{  
					
						$sql_fee=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT sum(fee_amount), GROUP_CONCAT( id SEPARATOR ','), GROUP_CONCAT( fee_name SEPARATOR ','), GROUP_CONCAT( fee_amount SEPARATOR ','), GROUP_CONCAT( fee_scholarship SEPARATOR ',') from fee_name_master WHERE del=1  AND course_id='$c_id' AND fee_type='$ftype' $academic_search_string "));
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
						 $sql_paid_fee=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT sum(fee_amount) FROM student_fee  where  del =1 AND register_no='$stu_rno' $fee_id_list AND academic_year='$ac_year' AND academic_batch='$crs_type' "));
						if(in_array($ftype_str,$fee_h_category_array)==true)
						{
						 $final_course_wise_fee[$cyear]['hpaid'][$ftype]+=$sql_paid_fee[0]; 
						 $final_course_wise_fee[$cyear]['hpaid_total']+=$sql_paid_fee[0];
						}
						else
						{
						 $final_course_wise_fee[$cyear]['paid'][$ftype]+=$sql_paid_fee[0]; 
						 $final_course_wise_fee[$cyear]['paid_total']+=$sql_paid_fee[0];
						}
						} 
					} 
                    
                    $sql_paid_fee=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT sum(fine_amount), sum(discount_amount) FROM student_fee  where  del =1 AND register_no='$stu_rno'   AND academic_year='$ac_year' AND academic_batch='$crs_type' ")); 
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
				} 
			}  
		} 
	}
	
  
	foreach($final_course_wise_fee as $cyear => $clabel)
	{ 
		$fee_pending=$clabel['total']-($clabel['paid_total']+$clabel['aspaid_total']);
		if($fee_pending<0)$fee_pending=0; 
		foreach($fee_category_array as $ftype => $ftype_str)
		{
		if(in_array($ftype_str,$fee_h_category_array)==true)
		{ 
		$fee_pending=$clabel['hfee'][$ftype]-$clabel['hpaid'][$ftype];
		if($fee_pending<0)$fee_pending=0;
		  
		$final_fee_paid_upaid['total']+=$clabel['hfee'][$ftype];
		$final_fee_paid_upaid['paid']+=$clabel['hpaid'][$ftype];
		$final_fee_paid_upaid['unpaid']+=$fee_pending;
            
        $final_fee_paid_upaid['h_total']+=$clabel['hfee'][$ftype];
		$final_fee_paid_upaid['h_paid']+=$clabel['hpaid'][$ftype];
		$final_fee_paid_upaid['h_unpaid']+=$fee_pending;   
		}
		else
		{ 
        $fee_pending=$clabel['fee'][$ftype]-($clabel['paid'][$ftype]+$clabel['aspaid'][$ftype]);
		if($fee_pending<0)$fee_pending=0;
            
		$final_fee_paid_upaid['total']+=$clabel['fee'][$ftype];
		$final_fee_paid_upaid['paid']+=$clabel['paid'][$ftype];
		$final_fee_paid_upaid['unpaid']+=$fee_pending;
		 
		$final_fee_paid_upaid['c_total']+=$clabel['fee'][$ftype];
		$final_fee_paid_upaid['c_paid']+=$clabel['paid'][$ftype];
		$final_fee_paid_upaid['c_unpaid']+=$fee_pending;
		
		}
		}
		 
        $trpaid=($clabel['tpaid']-$clabel['trpaid'])+0; 
        $final_fee_paid_upaid['scholarship']+=$clabel['spaid'];
        $final_fee_paid_upaid['scholarshipreceived']+=$clabel['srpaid'];
         
        $trReceive=($clabel['tpaid_total']-$clabel['trpaid_total']); 
        $final_fee_paid_upaid['dmefee']+=($trReceive>0?$trReceive:0);
        $final_fee_paid_upaid['dmefeereceived']+=$clabel['trpaid_total'];
         
        $final_fee_paid_upaid['finereceived']+=$clabel['fpaid_total']; 
        $final_fee_paid_upaid['discountamt']+=$clabel['dpaid_total'];
          
	}
	
}  

$output.='
    <li data-index="gslider-'.$widget_case.'" '.$other_input['effect'].$other_input['delay'].' >
    '.$bg_image.'
    <div  class="tp-caption fullwidth"  data-x="0" 
    data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
    <div class="widget_container tv_con_'.$widget_case.'">  
    <div class="tv_title1"> Student Fees Pending</div>
    <div class="tv_title2">'.date('d-m-Y',strtotime($cdate)).'</div> 
    <div >
    <table > 
    <tr>
    <td class="tv_text1" width="300">Fee</td> 
    <td class="tv_text2 text-right" width="300"> <i class="icon-inr"></i> '.IND_money_format($final_fee_paid_upaid['unpaid']+0).'</td>
    </tr>
    <tr>
    <td class="tv_text1">Scholarship</td> 
    <td class="tv_text2 text-right"> <i class="icon-inr"></i> '.IND_money_format($final_fee_paid_upaid['scholarship']+0).'</td>
    </tr>
    <tr>
    <td class="tv_text1">DME Tuition Fee </td> 
    <td class="tv_text2 text-right"> <i class="icon-inr"></i> '.IND_money_format($final_fee_paid_upaid['dmefee']+0).'</td>
    </tr> 
    </table>
    </div>  
    </div> 
    </div> </li>';

			break;



////////////////////////////////////////Hostel Attendance//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "7":

			$total_student_year=array();
$academic_year_array=$academic_year_ref;
$sql_course=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT DISTINCT(course_name) FROM basic_setup_course_tb WHERE del=1 ORDER BY c_order ASC");
while(($row_course=mysqli_fetch_array($sql_course))!=false)
{
$ref_course_name=$row_course[0];
$acyear_search=array();
if($ref_course_name=='U.G'){
    $academic_year_ref=$academic_year_array[$ref_course_name]['regular']; 
    $academic_year_ref1=$academic_year_array[$ref_course_name]['additional'];  ; 
    
    $acyear_search=array('regular' => $academic_year_ref, 'additional' => $academic_year_ref1);
}
else{
    $academic_year_ref=$academic_year_array[$ref_course_name]['regular'];   
    $acyear_search=array('regular' => $academic_year_ref);
} 
$sql_degree=mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT * FROM basic_setup_course_tb WHERE course_name="'.$ref_course_name.'"   AND del=1 ORDER BY course_name ASC');
if(mysqli_num_rows($sql_degree)>0)
{
while(($row_degree=mysqli_fetch_array($sql_degree))!=false)
{
$course_id=$row_degree['id']; 
$course_duration=$row_degree['course_duration'];
   
foreach($acyear_search as $abatch => $ayear){
for($cx=1;$cx<=$course_duration;$cx++)
{

$m_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT count(DISTINCT(A.id)) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id INNER JOIN student_hostel_tb AS C ON A.id=C.s_id WHERE A.del=1 AND A.course_id='$course_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cdate') AND A.student_gender='Male' AND B.del=1  AND B.academic_year='$ayear'AND B.academic_batch='$abatch' AND B.current_year='$cx' AND C.del=1 AND (C.to_month='0000-00-00' OR C.to_month>'$cdate') $ft_str"));
$f_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT count(DISTINCT(A.id)) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id INNER JOIN student_hostel_tb AS C ON A.id=C.s_id WHERE A.del=1 AND A.course_id='$course_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cdate') AND A.student_gender='Female' AND B.del=1  AND B.academic_year='$ayear'AND B.academic_batch='$abatch' AND B.current_year='$cx' AND C.del=1 AND (C.to_month='0000-00-00' OR C.to_month>'$cdate') $ft_str"));
$f_count=$f_result_stu[0];
$m_count=$m_result_stu[0];
    
$total_student_year['male']+=$m_count;
$total_student_year['female']+=$f_count;
$total_student_year['t']+=$m_count+$f_count;
}   
}
}
}
}

$sql_cat='SELECT * FROM basic_setup_hostelatt WHERE del=1 AND  id="1" ';
$result_cat = mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_cat);
$rows_cat = mysqli_fetch_array($result_cat);
$p_out_from=$rows_cat['out_from'];
$p_out_to=$rows_cat['out_to'];
$p_in_from=$rows_cat['in_from'];
$p_in_to=$rows_cat['in_to'];
$hostel_attendance_total=array('male'=> "Gents Hostel Attendance",
                               'female'=> "Ladies Hostel Attendance");
foreach($hostel_attendance_total as $gender => $gender_label){
$mout_count=0;
$ein_count=0;
if($p_out_from && $p_out_to && $p_out_from!='00:00:00' && $p_out_to!='00:00:00')
{
  $i_ftime=$cdate.' '.$p_out_from;
  $i_ttime=$cdate.' '.$p_out_to;
  $f_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT count(DISTINCT(A.id)) FROM student_profile_tb AS A  INNER JOIN student_hostel_tb AS B ON A.id=B.s_id INNER JOIN hostel_att AS C ON TRIM(LEADING '0' FROM A.bregister_no)=TRIM(LEADING '0' FROM C.tktno) WHERE A.del=1  AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cdate') AND A.student_gender='$gender'  AND B.del=1 AND (B.to_month='0000-00-00' OR B.to_month>'$cdate') AND C.p_date>='$i_ftime' AND C.p_date<='$i_ttime' "));
  $mout_count=$f_result_stu[0];
}
if($p_in_from && $p_in_to && $p_in_from!='00:00:00' && $p_in_to!='00:00:00')
{
  $i_ftime=$cdate.' '.$p_in_from;
  $i_ttime=$cdate.' '.$p_in_to;
  $f_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT count(DISTINCT(A.id)) FROM student_profile_tb AS A  INNER JOIN student_hostel_tb AS B ON A.id=B.s_id INNER JOIN hostel_att AS C ON TRIM(LEADING '0' FROM A.bregister_no)=TRIM(LEADING '0' FROM C.tktno) WHERE A.del=1  AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cdate') AND A.student_gender='$gender'  AND B.del=1 AND (B.to_month='0000-00-00' OR B.to_month>'$cdate') AND C.p_date>='$i_ftime' AND C.p_date<='$i_ttime' "));
  $ein_count=$f_result_stu[0];
}
    
$output.='
    <li data-index="gslider-'.$widget_case.'-'.$gender.'"  '.$other_input['effect'].$other_input['delay'].' >
    '.$bg_image.'
    <div  class="tp-caption fullwidth"  data-x="0" 
     data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
  <div class="widget_container tv_con_'.$widget_case.'">  
    <div class="tv_title1">'.$gender_label.'</div> 
    <div class="tv_title2">'.date('d-m-Y',strtotime($cdate)).'</div> 
    <div >
      <table>
        <tr><td class="tv_text1" width="200">Total</td><td class="tv_text1" width="200">Out</td><td class="tv_text1" width="200">In</td></tr>
        <tr><td class="tv_text2">'.$total_student_year[$gender].'</td><td class="tv_text2">'.$mout_count.'</td><td class="tv_text2">'.$ein_count.'</td></tr> 
      </table> 
     </div> 
     </div> 
    </div> </li>'; 
    
}

			break;



////////////////////////////////////////Image Gallery//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "26":

			$about_query="SELECT A.title, B.attachment, B.g_type, B.id  FROM  web_photo_gallery AS A INNER JOIN web_photo AS B ON A.id=B.ref_id  where A.del = 1 AND B.del=1 AND A.from_date<='$cdate' AND A.to_date>='$cdate' AND B.g_type='photo' ORDER BY A.from_date ASC, A.id ASC, B.photo_order ASC";
                        $about_result=mysqli_query($GLOBALS["__CIS_MYSQLI"],$about_query);
                        while(($rows= mysqli_fetch_array($about_result))!=false)
                        {
                            $p_title= $rows[0];
                            $p_image= $rows[1];
                            $g_type= $rows[2];
                            $g_id= $rows[3];
                            $p_title=addslashes($p_title); 
                            if($p_image && file_exists('../img/gallery/'.$p_image))
                            {

 $output.='
                            <li  data-index="gslider-'.$widget_case.'-'.$g_id.'" '.$other_input['effect'].$other_input['delay'].' >
                   

<img src="../img/gallery/'.$p_image.'" class="rev-slidebg"  data-bgposition="center center"  data-bgfit="cover"  data-bgrepeat="no-repeat"> 

                              </li>'; 


                            
                            }   
                        }

			break;



////////////////////////////////////////KIOSK Activity//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "16":

			$total_staff_user=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT id FROM att_access_tb WHERE del=1 AND s_type="staff" AND DATE(created_dt)="'.$cdate.'" '));
$total_student_user=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT id FROM att_access_tb WHERE del=1 AND s_type="student" AND DATE(created_dt)="'.$cdate.'" '));
   
   

$output.='
                            <li data-index="gslider-'.$widget_case.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'">  
<div class="tv_title2">'.date('d F Y',strtotime($cdate)).'</div>                             
 <div class="tv_title1">KIOSK Activity</div>  
<div>
                            
                            <div class="tv_text1">Staff: '. ($total_staff_user+0).'</div>
                            <div class="tv_text1">Student: '. ($total_student_user+0).'</div>
</div>
                             </div> 
                            </div> </li>'; 
 

			break;



////////////////////////////////////////Ongoing Event//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "24":

			$sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT * FROM  master_setup WHERE category="Event Type"  AND del!=0 ORDER BY category_order ASC'); 
$event_type_array=array();
while(($row_section=mysqli_fetch_array($sql_section))!=false)
{
$s_id=$row_section['id'];
$category_name=$row_section['category_name']; 
$event_type_array[$s_id]=$category_name; 
} 
$sql_section='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_section); 
$dept_type_array=array();
while(($row_section=mysqli_fetch_array($result_section))!=false)
{
	$s_id=$row_section['id'];
	$category_name=$row_section['name'];
	$category_name=stripslashes($category_name);
	$dept_type_array[$s_id]=$category_name; 
}

$sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT * FROM  tv_academic_event  WHERE   del=1 AND (event_date="'.$cdate.'" OR (DATE(from_date)<="'.$cdate.'" AND DATE(to_date)>="'.$cdate.'" )) ORDER BY from_date ASC');
                        if(mysqli_num_rows($sql_section)>0)
                        { 
                         while(($row_group=mysqli_fetch_array($sql_section))!=false)
                         {
                        	$g_id=$row_group['id'];
                        	$g_title=$row_group['title'];
                        	$g_from_date=$row_group['from_date'];
                        	$g_to_date=$row_group['to_date'];
                        	$g_e_type=$row_group['e_type'];
                        	$g_e_department=$row_group['e_department'];
                        	$g_e_description=$row_group['e_description'];
                        	
                        	
                        	$date_f_string='';
                        	if($g_from_date && $g_from_date!='0000-00-00 00:00:00')
                        	{
                        		$date_f_string=date('d-m-Y h:i a',strtotime($g_from_date)); 
                        	} 
                        		
                        	if($g_to_date && $g_to_date!='0000-00-00 00:00:00')
                        	{
                        	    if($g_from_date && $g_to_date && $g_from_date!=$g_to_date)
                        	    {
                        	        if(date('d-m-Y',strtotime($g_from_date))==date('d-m-Y',strtotime($g_to_date)))
                        	        $date_f_string.=' - '.date('h:i a',strtotime($g_to_date));
                        	        else
                        	        $date_f_string.=' - '.date('d-m-Y h:i a',strtotime($g_to_date));
                        	    }
                        	    else 
                        	        $date_f_string.=($date_f_string?' - ':'').date('d-m-Y h:i a',strtotime($g_to_date)); 
                        		
                        	} 
                        		
                        		
                        		
                        	$g_e_department_list=explode(',',$g_e_department);
                        	$g_e_department_str='';
                        	if(sizeof($g_e_department_list)==sizeof($dept_type_array))
                        	$g_e_department_str='All';
                        	else
                        	{
                            	foreach($g_e_department_list as $d_id)
                            	{
                            	    $g_e_department_str.=$dept_type_array[$d_id].', ';
                            	}
                            	if($g_e_department_str)$g_e_department_str=substr($g_e_department_str,0,-2);
                        	}

    $subTaskDetails=''; 
    $sqlSTask=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.sub_task_id, A.sub_task_name, A.staff_id, A.start_date, A.target_date  FROM  t_task_sub_allocation AS A INNER JOIN t_task_allocation AS B ON A.task_id=B.id WHERE A.del=1 AND B.del=1 AND B.ref_id='$g_id' ORDER BY A.sub_task_id ASC"); 
    if(mysqli_num_rows($sqlSTask)>0){
        $subTaskDetails='<table>';
        while(($rowSTask=mysqli_fetch_array($sqlSTask))!=false)
        { 
            $s_tid=$rowSTask[0];
            $s_name=$rowSTask[1];
            $s_stf_list=$rowSTask[2];
            $s_st_date=$rowSTask[3];
            $s_tg_date=$rowSTask[4];
            $dt_str='';
            if($s_st_date && $s_st_date!='0000-00-00 00:00:00')
            $dt_str=date('d-m-Y h:i a',strtotime($s_st_date));
            if($s_tg_date && $s_tg_date!='0000-00-00 00:00:00'){
            if(date('d-m-Y',strtotime($s_st_date))==date('d-m-Y',strtotime($s_tg_date)))
            $dt_str.=' - '.date('h:i a',strtotime($s_tg_date));
            else
            $dt_str.=' - '.date('d-m-Y h:i a',strtotime($s_tg_date));
            }
            
            $subTaskDetails.='<tr>
            <td class="tv_text1" valign="top" width="20%" height="30">'.$s_tid.'
            <br><small>'.$dt_str.'</small></td>
            <td class="tv_text1" valign="top" width="30%">'.stripslashes($s_name).'</td>
            <td class="tv_text1" valign="top" width="40%">'.str_replace(',',', ',$s_stf_list).'</td> 
            </tr>';
        }
        $subTaskDetails.='</table>';
    }
                        	
                            $output.='
                            <li  data-index="gslider-'.$widget_case.'-'.$g_id.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
    <div  class="tp-caption fullwidth"  data-x="0" 
     data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
  <div class="widget_container tv_con_'.$widget_case.'"> 
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" width="960" height="550" viewBox="0 0 960 550" xml:space="preserve">
<desc>Created with Scale Draw 2.2.3</desc>
<defs>
</defs>
<rect x="0" y="0" width="100%" height="100%" fill="rgb(245, 206, 85)"></rect>
	<g id="boxtext__20188161744484496385790" transform="translate(474.03 120.09) scale(3.55 3.55)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-124.8" y="-27.12" width="249.61" height="54.24"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" font-weight="bold" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-124.8" y="-13.05" >'.stripslashes($g_title).'</tspan></text>
	</g>
	<g id="Copy__2018816142144739220799" transform="translate(139.17 187.51) scale(2.57 2.57)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-41.98" y="-9.04" width="83.97" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(204,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-41.98" y="5.03" >Ongoing Event | '.$event_type_array[$g_e_type].($date_f_string?' | '.$date_f_string:'').'</tspan></text>
	</g>
	<g id="Copy__201881614229623888435" transform="translate(82.73 239.33) scale(2.56 2.56)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-20.82" y="-9.04" width="41.65" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(204,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-20.82" y="5.03" >Time</tspan></text>
	</g>
	<g id="Copy__20188161422206584403116" transform="translate(80.21 282.55) scale(1.77 1.77)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-26.23" y="-9.04" width="52.45" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" font-weight="bold" text-decoration="underline " style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-26.23" y="5.03" >Agenda</tspan></text>
	</g>
	<g id="Copy__2018816150471186316373" transform="translate(90.49 322.6) scale(1.55 1.77)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-37.32" y="-9.04" width="74.65" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(153,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-37.32" y="5.03" >Description</tspan></text>
	</g>
<g transform="translate(754.01 355) scale(1.91 1.91)">
	<image id="Copy__2018816181232911991541" xlink:href="data:image/png;base64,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" x="-100" y="-100" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 0; stroke-dasharray: none; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1;" width="200" height="200"></image>
	<rect x="-100" y="-100" width="200" height="200" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 0; stroke-dasharray: none; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: none; fill-rule: nonzero; opacity: 1;"/>
</g>
	<g id="Copy__20188161823169012396000" transform="translate(753.59 393.86) scale(3.44 3.44)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-21.19" y="-14.69" width="42.38" height="29.38"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(204,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-17.51" y="-5.9" style="font-size: 10px; font-weight: bold; ">TODAY</tspan><tspan x="-21.19" y="10.68" style="font-weight: bold; ">TASK</tspan></text>
	</g>
</svg>
<div> '.$subTaskDetails.'</div>
</div></div>
</li>'; 
                         }
                        }


			break;



////////////////////////////////////////Staff Attendance//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "1":

			$category_wise_att=array();
  $total_att_array=array();
  $staff_id_search_str=staffAuthentication('A.');
  $sql_staff=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT  A.id , A.staff_id, A.att_category, B.category_sname, B.id
  FROM staff_profile_tb AS A
  INNER JOIN edu_setup_tb AS B ON A.job_category = B.id
  WHERE A.del =1  AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cdate')
  AND B.category = 'Category'
  AND B.category_name!='hostel'
  AND B.category_name!='Teaching Basic Science'
  AND B.category_name!='College Support' $staff_id_search_str ORDER BY B.category_order ASC ");
  while(($row_staff=mysqli_fetch_array($sql_staff))!=false)
  {
    $st_id=$row_staff[0];
    $staff_id=$row_staff[1];
    $att_category=$row_staff[2];
    $category_name=$row_staff[3];
    $cat_id=$row_staff[4];

    $late_permission=getLPTime($att_category);
    $attendance_status=getAttendance($st_id,$staff_id,$cdate,$late_permission,'actual');

    $category_wise_att[$cat_id]['name']=$category_name;
    $category_wise_att[$cat_id]['total']++;
    $l_apply=0;
    if($attendance_status['s']!='H')
    {
      $category_wise_att[$cat_id]['w']++;
       
    }
    if($attendance_status['mt'])$category_wise_att[$cat_id]['in']++;
    if($attendance_status['et'])$category_wise_att[$cat_id]['out']++;
    if($attendance_status['m']=='la')$category_wise_att[$cat_id]['late']++;
    if($attendance_status['m']=='pe')$category_wise_att[$cat_id]['permission']++;
    if($attendance_status['e']=='la')$category_wise_att[$cat_id]['o_late']++;
    if($attendance_status['e']=='pe')$category_wise_att[$cat_id]['o_permission']++;
    if($attendance_status['m']=='a')$category_wise_att[$cat_id]['f_absent']++;
    if($attendance_status['e']=='a')$category_wise_att[$cat_id]['a_absent']++;



  }
$sql_atime=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT log_timestamp FROM log_tb WHERE log_page='cron' AND log_operation='Sync' ORDER BY log_timestamp DESC LIMIT 0,1"));
$last_atime='';
if($sql_atime[0] && $sql_atime[0]!='0000-00-00 00:00:00')
$last_atime=date('d-m-Y h:i a',strtotime($sql_atime[0]));

  foreach($category_wise_att as $cid => $c_details)
  {
    $total_att_array['total']+=$c_details['total'];
    $total_att_array['la_total']+=$c_details['la_total'];
    $total_att_array['w']+=$c_details['w'];
    $total_att_array['in']+=$c_details['in'];
    $total_att_array['out']+=$c_details['out'];
    $total_att_array['late']+=$c_details['late'];
    $total_att_array['permission']+=$c_details['permission'];
    $total_att_array['o_late']+=$c_details['o_late'];
    $total_att_array['o_permission']+=$c_details['o_permission']; 
      
    
 
        if($c_details['w']>0)  {
    $output.='
    <li data-index="gslider-'.$widget_case.'-cat'.$cid.'"  '.$other_input['effect'].$other_input['delay'].' >
    '.$bg_image.'  
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" width="960" height="550" viewBox="0 0 960 550" xml:space="preserve">
<desc>Created with Scale Draw 2.2.3</desc>
<defs>
</defs>
<rect x="0" y="0" width="100%" height="100%" fill="rgba(106, 168, 79, 0.347)"></rect>
<radialGradient id="SVGID_9" gradientUnits="userSpaceOnUse" cx="0" cy="566" r="977" fx="0" fy="566">
<stop offset="50%" style="stop-color:rgb(243,239,21);stop-opacity: 0.45"/>
<stop offset="100%" style="stop-color:rgb(0,152,133);stop-opacity: 0.43"/>
</radialGradient>
<path id="square__20188201727462479332170" d="M 0 0 L 977 0 L 977 566 L 0 566 L 0 0 Z" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: url(#SVGID_9); fill-rule: nonzero; opacity: 1;" transform="translate(479 274.5) translate(-488.5, -283) " stroke-linecap="round" />
	<g id="itext__2018820105843651426823" transform="translate(74.36 137.9) scale(1.25 1.25)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-23.01" y="-9.04" width="46.02" height="18.08"></rect>
		<text xml:space="preserve" font-family="georgia" font-size="16" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-23.01" y="5.03" style="white-space: pre; ">Date : '.date('d-m-Y',strtotime($cdate)).'</tspan></text>
	</g>
	<g id="Copy__20188201058341352722662" transform="translate(383.21 137.93) scale(1.25 1.25)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-49.24" y="-9.04" width="98.48" height="18.08"></rect>
		<text xml:space="preserve" font-family="georgia" font-size="16" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(153,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-49.24" y="5.03" style="white-space: pre; ">Last Update : '.$last_atime.'</tspan></text>
	</g>
	<g id="itext__2018820105925633325595" transform="translate(98.79 281.54)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-9.25" y="-9.04" width="18.51" height="18.08"></rect>
		<text xml:space="preserve" font-family="georgia" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-9.25" y="5.03" >IN</tspan></text>
	</g>
	<g id="Copy__20188201059143774365082" transform="translate(175 254.26) scale(6.58 6.58)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-8" y="-9.04" width="16" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-8" y="5.03" >'.$c_details['in'].'</tspan></text>
	</g>
	<g id="Copy__2018820110149776490243" transform="translate(370.52 282.59)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-16.95" y="-9.04" width="33.91" height="18.08"></rect>
		<text xml:space="preserve" font-family="georgia" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-16.95" y="5.03" >OUT</tspan></text>
	</g>
	<g id="Copy__2018820110149807728948" transform="translate(451 255.26) scale(6.58 6.58)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-8" y="-9.04" width="16" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-8" y="5.03" >'.$c_details['out'].'</tspan></text>
	</g>
	<g id="itext__2018820110482067547708" transform="translate(224.99 353.87) scale(2.5 2.5)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-22.66" y="-9.04" width="45.33" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-22.66" y="5.03" style="white-space: pre; ">Out of '.$c_details['w'].'</tspan></text>
	</g>
	<g id="itext__201882011247868706369" transform="translate(788.14 201.54)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-109.61" y="-9.04" width="219.23" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" text-decoration="underline " style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-109.61" y="5.03" style="white-space: pre; ">Name : Absent  /  CL  /  EL  /  Off</tspan></text>
	</g>
	<g id="itext__20188201759325399863244" transform="translate(236 62.57)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-197.82" y="-31.07" width="395.63" height="62.15"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="55" font-style="normal" font-weight="bold" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-197.82" y="17.28" >'.$c_details['name'].' Staff Attendance</tspan></text>
	</g>
</svg>
</li>'; 
        }
  }
$output='
    <li data-index="gslider-'.$widget_case.'"  '.$other_input['effect'].$other_input['delay'].' >
    '.$bg_image.'  
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" width="960" height="550" viewBox="0 0 960 550" xml:space="preserve">
<desc>Created with Scale Draw 2.2.3</desc>
<defs>
</defs>
<rect x="0" y="0" width="100%" height="100%" fill="rgba(106, 168, 79, 0.347)"></rect>
<radialGradient id="SVGID_9" gradientUnits="userSpaceOnUse" cx="0" cy="566" r="977" fx="0" fy="566">
<stop offset="50%" style="stop-color:rgb(243,239,21);stop-opacity: 0.45"/>
<stop offset="100%" style="stop-color:rgb(0,152,133);stop-opacity: 0.43"/>
</radialGradient>
<path id="square__20188201727462479332170" d="M 0 0 L 977 0 L 977 566 L 0 566 L 0 0 Z" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: url(#SVGID_9); fill-rule: nonzero; opacity: 1;" transform="translate(479 274.5) translate(-488.5, -283) " stroke-linecap="round" />
	<g id="itext__2018820105843651426823" transform="translate(74.36 137.9) scale(1.25 1.25)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-23.01" y="-9.04" width="46.02" height="18.08"></rect>
		<text xml:space="preserve" font-family="georgia" font-size="16" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-23.01" y="5.03" style="white-space: pre; ">Date : '.date('d-m-Y',strtotime($cdate)).'</tspan></text>
	</g>
	<g id="Copy__20188201058341352722662" transform="translate(383.21 137.93) scale(1.25 1.25)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-49.24" y="-9.04" width="98.48" height="18.08"></rect>
		<text xml:space="preserve" font-family="georgia" font-size="16" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(153,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-49.24" y="5.03" style="white-space: pre; ">Last Update : '.$last_atime.'</tspan></text>
	</g>
	<g id="itext__2018820105925633325595" transform="translate(98.79 281.54)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-9.25" y="-9.04" width="18.51" height="18.08"></rect>
		<text xml:space="preserve" font-family="georgia" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-9.25" y="5.03" >IN</tspan></text>
	</g>
	<g id="Copy__20188201059143774365082" transform="translate(175 254.26) scale(6.58 6.58)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-8" y="-9.04" width="16" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-8" y="5.03" >'.$total_att_array['in'].'</tspan></text>
	</g>
	<g id="Copy__2018820110149776490243" transform="translate(370.52 282.59)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-16.95" y="-9.04" width="33.91" height="18.08"></rect>
		<text xml:space="preserve" font-family="georgia" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-16.95" y="5.03" >OUT</tspan></text>
	</g>
	<g id="Copy__2018820110149807728948" transform="translate(451 255.26) scale(6.58 6.58)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-8" y="-9.04" width="16" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-8" y="5.03" >'.$total_att_array['out'].'</tspan></text>
	</g>
	<g id="itext__2018820110482067547708" transform="translate(224.99 353.87) scale(2.5 2.5)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-22.66" y="-9.04" width="45.33" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-22.66" y="5.03" style="white-space: pre; ">Out of '.$total_att_array['w'].'</tspan></text>
	</g>
	<g id="itext__201882011247868706369" transform="translate(788.14 201.54)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-109.61" y="-9.04" width="219.23" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" text-decoration="underline " style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-109.61" y="5.03" style="white-space: pre; ">Name : Absent  /  CL  /  EL  /  Off</tspan></text>
	</g>
	<g id="itext__20188201759325399863244" transform="translate(236 62.57)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-197.82" y="-31.07" width="395.63" height="62.15"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="55" font-style="normal" font-weight="bold" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-197.82" y="17.28" >Staff Attendance</tspan></text>
	</g>
</svg>

 </li>'.$output; 

			break;



////////////////////////////////////////Staff Birthday//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "9":

			$cur_month=date('m',strtotime($cdate));
$cur_day=date('d',strtotime($cdate));

$sql_sub="SELECT * FROM staff_profile_tb WHERE del=1 AND (releaving_date ='0000-00-00' OR releaving_date>'$cdate') AND MONTH(staff_dob)='$cur_month' AND DAY(staff_dob)='$cur_day'   ORDER BY staff_id ASC"; 
                        $about_result=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_sub); 
                        while(($rows= mysqli_fetch_array($about_result))!=false)
                        {
                            $s_id=$rows['id'];
                            $staff_id=$rows['staff_id'];
                            $name_title=$rows['staff_title'];
                            $staff_name=$rows['staff_name'];
                            $staff_initial=$rows['staff_initial'];
                            $staff_bg=$rows['staff_bg'];
                            $staff_dob=$rows['staff_dob'];


                            $name_title=(trim($name_title)?$name_title.'. ':''); 
                            if(trim($staff_initial)!='') $staff_initial='. '.trim($staff_initial);
                            $staff_name=trim($name_title.$staff_name.$staff_initial);

                            $designation='';
                            $sql_search="SELECT B.name FROM staff_designation_tb AS A INNER JOIN staff_desg_master AS B ON A.designation=B.id 
                            WHERE A.del=1 AND A.staff_id='$s_id' ORDER BY A.id DESC";
                            $result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_search);
                            if(mysqli_num_rows($result_search)>0)
                            {
                            $row_search=mysqli_fetch_array($result_search); 
                            $designation=$row_search[0]; 
                            }

                            $file_name='../img/empty_image.gif';
                            $file_name1="../files/staff_idcard/".strtoupper(strtolower($staff_id)).".png";
                            $file_name2="../files/staff_idcard/".strtoupper(strtolower($staff_id)).".JPG";
                            if(file_exists($file_name1))
                            $file_name=$file_name1;
                            else if(file_exists($file_name2))
                            $file_name=$file_name2;

                            $output.='
                             <li  data-index="gslider-'.$widget_case.'-'.$s_id.'"  '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                              
                            <div  class="tp-caption fullwidth"  data-x="0" 
                                 data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                              <div class="widget_container  tv_con_'.$widget_case.'"> 
                            <div style align="right" class="stbday_image"><img src="'.$file_name.'" /></div>
                            <div style align="right" class="tv_title1">'.$staff_name.'</div>
                            <div style align="right" class="tv_title2">'.$designation.'</div> 
                              </div></div></li>'; 


                        }

			break;



////////////////////////////////////////Staff Defaulter//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "19":

			$total_request=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT id FROM att_defaulter WHERE del=1 AND DATE(created_dt)="'.$cdate.'" '));

$output.='
                            <li data-index="gslider-'.$widget_case.'"  '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'">  
                            <div class="tv_title1">Staff Defaulter Request</div> 
                            <div class="tv_title2">'.date('d F Y',strtotime($cdate)).'</div>  
                            <div class="tv_text1">'.($total_request+0).'</div> 
                             </div> 
                            </div> </li>'; 
    
 

			break;



////////////////////////////////////////Staff Details//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "2":

			$sql_staff="SELECT COUNT( A.id ) , B.category_name, B.id
FROM staff_profile_tb AS A
INNER JOIN edu_setup_tb AS B ON A.job_category = B.id
WHERE A.del =1  AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cdate')
AND B.category = 'Category'
GROUP BY B.id
ORDER BY B.category_order ASC ";
$final_info_temp='';
$result_staff=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_staff);
$total_staff=0; 
while(($row_staff=mysqli_fetch_array($result_staff))!=false)
{
  $category_count=$row_staff[0];
  $category_name=$row_staff[1];
  $category_id=$row_staff[2];
/*


$output.='
                            <li data-index="gslider-'.$widget_case.'-'.$category_id.'"  '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'">  
                            <div class="tv_title1">Staff Strength</div> 
                            <div class="tv_title2">'.$category_name.'</div>  
                            <div class="tv_text1">'.str_pad($category_count, 2, "0", STR_PAD_LEFT).'</div> 

                             </div> 
                            </div> </li>'; 

  */
  $total_staff+=$category_count;
}

$output.='
                            <li data-index="gslider-'.$widget_case.'-'.$category_id.'"  '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'">  
                          
<div class="tv_title1">Staff Strength</div> 
                            <div class="tv_title2"> </div>  
                            <div class="tv_text1">'.str_pad($total_staff, 2, "0", STR_PAD_LEFT).'</div> 
                             </div> 
                            </div>

 </li>'; 


			break;



////////////////////////////////////////Staff Leave//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "17":

			$total_request=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT id FROM att_leave_request WHERE del=1 AND DATE(created_dt)="'.$cdate.'" '));


$output.='
                            <li  data-index="gslider-'.$widget_case.'"  '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'">  
                            <div class="tv_title1">Staff Leave Request</div> 
                            <div class="tv_title2">'.date('d F Y',strtotime($cdate)).'</div>  
                            <div class="tv_text1">'.($total_request+0).'</div> 
                             </div> 
                            </div> </li>'; 
    
 

			break;



////////////////////////////////////////Staff Permission//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "18":

			 $total_request=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT id FROM att_permission_request WHERE del=1 AND DATE(created_dt)="'.$cdate.'" '));

$output.='
                            <li  data-index="gslider-'.$widget_case.'"  '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'">  
                            <div class="tv_title1">Staff Permission Request</div> 
                            <div class="tv_title2">'.date('d F Y',strtotime($cdate)).'</div>  
                            <div class="tv_text1">'.($total_request+0).'</div> 
                             </div> 
                            </div> </li>'; 
    
 

			break;



////////////////////////////////////////Student Attendance//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "4":

			$period_day=date('l',strtotime($cdate));
$ctime=date('Y-m-d H:i:s');
$academic_year_array=$academic_year_ref;
$tbl_name='punchtimedetails_'.date('Y',strtotime($cdate)).ceil(date('m',strtotime($cdate))/4);
$period_day_string=' AND (p_days="'.$period_day.'" OR p_days LIKE "'.$period_day.',%" OR p_days LIKE "%,'.$period_day.'" OR p_days LIKE "%,'.$period_day.',%")'; 
$sql_period=mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT DISTINCT(period_no), course_name, academic_year, academic_type, from_time, to_time FROM  period_set_up WHERE del!=0 AND period_no!="Break" '.$period_day_string.' ORDER BY  period_no+0 ASC');
$session_details=array();
$period_details=array();
while(($row_period=mysqli_fetch_array($sql_period))!=false)
{
    $period_no=$row_period[0];
    $course_name=$row_period[1];
    $academic_year=$row_period[2];
    $academic_type=strtolower($row_period[3]);
    $from_time=$row_period[4];
    $to_time=$row_period[5]; 
    $session_details[$course_name][$academic_year][$academic_type][$period_no]['from']=$from_time;
    $session_details[$course_name][$academic_year][$academic_type][$period_no]['to']=$to_time;
    $period_details[$period_no]=$period_no;
}
$total_present_details=array(); 
$sql_query=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT id, machine_id, room_name from  rooms_tb where del=1");
$machine_array=array();
$room_array=array();
while(($row_room=mysqli_fetch_array($sql_query))!=false)
{
    $room_id=$row_room[0];
    $machine_id=$row_room[1];
    $room_name=$row_room[2];
    $machine_array_string='';
    if($room_id && $machine_id)
    {
        $machine_id_list=explode(',',$machine_id);
        foreach($machine_id_list as $mid)
        {
            $mid=trim($mid);
            if($mid)
                $machine_array_string.=" flag='$mid' OR";
        }
    }
    if($room_id && $room_name)
    {
        $machine_id_list=explode(',',$room_name);
        foreach($machine_id_list as $mid)
        {
            $mid=trim($mid);
            if($mid)
                $machine_array_string.=" flag='$mid' OR";
        }
    }
    if($machine_array_string)
    {
        $machine_array_string=" AND ( ".substr($machine_array_string,0,-2)." )";
        $machine_array[$room_id]=$machine_array_string;
    }

}

$sql_cat='SELECT * FROM basic_setup_stuatt WHERE id="1" ';
$late_permission = mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_cat));

$l_permission_time=t_to_m($late_permission['permission_time']);
$l_late_time=t_to_m($late_permission['late_time']);
$l_sat_time=$late_permission['sat_time'];
$pg_late_permission=array();
$pg_authetication_str=pgAuthentication('department'); 
$student_authetication_str=studAuthentication('B.department');

$year_label_array=array('I','II','III','IV','V','VI','VII','VIII');
$sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1   ORDER BY degree_name ASC';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_section); 
$pg_attendance_details=array(); 
while(($row_section=mysqli_fetch_array($result_section))!=false)
{
    $c_id=$row_section['id'];
    $ref_course_name=$row_section['course_name'];
    $full_part_time=$row_section['full_part_time'];
    $degree_name=$row_section['degree_name'];
    $degree_short_name=$row_section['degree_short_name'];
    $department_name=$row_section['department_name'];
    $department_short_name=$row_section['department_short_name'];
    $year_of_start=$row_section['year_of_start'];
    $course_duration=$row_section['course_duration'];
    $semester_per_year=$row_section['semester_per_year'];
    $c_department=$row_section['course_department'];
    $degree_name=stripslashes($degree_name);
    $course_duration=stripslashes($course_duration);
    $department_name=stripslashes($department_name);
    $full_part_time=stripslashes($full_part_time);  
    $academic_year_ref=$academic_year_array[$ref_course_name]['regular'];
    if($ref_course_name=='U.G'){
        $course_duration=$course_duration-1;
        foreach($academic_year_array[$ref_course_name] as $abatch => $academic_year_ref){  
            for($cx=1;$cx<=$course_duration;$cx++)
            {
                $reg_no_list=array();
                $reg_no_count=array();
                $f_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT count(A.id), GROUP_CONCAT( A.register_no SEPARATOR ',') FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$c_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cdate')  AND B.del=1 AND B.academic_year='$academic_year_ref' AND B.current_year='$cx' AND B.academic_batch='$abatch' "));
                $stu_count=$f_result_stu[0];
                $student_regno=$f_result_stu[1];
                if($student_regno)
                {
                    $student_regno_list=explode(',',$student_regno);
                    $reg_no_tmp=implode("' OR tktno='",$student_regno_list);
                    if(trim(str_replace("' OR tktno='",'',$reg_no_tmp)))
                        $reg_no_list['all']=" AND (tktno='$reg_no_tmp') ";
                    $reg_no_count['all']=sizeof($student_regno_list);
                }
                $sql_batch='SELECT * FROM basic_subject_batch_tb WHERE course_id="'.$c_id.'" AND academic_year="'.$academic_year_ref.'" AND current_year="'.$cx.'" AND academic_type="'.$abatch.'" AND del=1';
                $result_batch=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_batch);
                while(($row_batch=mysqli_fetch_array($result_batch))!=false)
                {
                    $roll_no=$row_batch['roll_no'];
                    $batch_no=$row_batch['batch_no'];
                    if($roll_no)
                    {
                        $student_regno_list=explode(',',$roll_no);
                        $reg_no_tmp=implode("' OR tktno='",$student_regno_list);
                        if(trim(str_replace("' OR tktno='",'',$reg_no_tmp)))
                            $reg_no_list[$batch_no]=" AND (tktno='$reg_no_tmp') ";
                        $reg_no_count[$batch_no]=sizeof($student_regno_list);
                    }
                } 
                if($student_authetication_str=='')
                    $class_attendance_details[$abatch][$cx]['total']=$stu_count;
                $allocated_periods=array();
                foreach($period_details as $period)
                {
                    $sql_tsub="SELECT A.id, A.subject_id, A.batch_no, A.staff_id, B.room_no, B.subject_id, B.subject_name, B.s_batch, B.subject_category, B.department FROM timetable_tb AS A INNER JOIN basic_subject_tt_tb AS B ON A.subject_id=B.id WHERE A.del=1 AND A.course_id='$c_id' AND A.academic_year='$academic_year_ref' AND A.current_year='$cx' AND A.academic_type='$abatch' AND A.t_day='$period_day' AND A.period='$period' AND (A.from_date<='$cdate' AND (A.to_date>='$cdate' OR A.to_date='0000-00-00' )) AND A.academic_type='$abatch' AND B.del=1 $student_authetication_str ORDER BY A.id ASC";
                    $result_tsub=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_tsub);
                    $total_attended='-';
                    $total_stu_count='0';
                    $current_period=0;
                    if(mysqli_num_rows($result_tsub)>0)
                    {
                        $total_attended=0;
                        while(($row_tt=mysqli_fetch_array($result_tsub))!=false)
                        {
                            $tt_id=$row_tt[0];
                            $tt_subid=$row_tt[1];
                            $tt_batch_temp=$row_tt[2];
                            $tt_staff_id=$row_tt[3];
                            $tt_room_no=$row_tt[4];
                            $tt_subject_id=$row_tt[5];
                            $tt_subject_name=$row_tt[6];
                            $tt_subject_batch=$row_tt[7];
                            $from_time=$cdate.' '.$session_details[$ref_course_name][$cx][$abatch][$period]['from'];
                            $to_time=$cdate.' '.$session_details[$ref_course_name][$cx][$abatch][$period]['to'];
                            if(strtotime($from_time)<=strtotime($ctime) && strtotime($to_time)>=strtotime($ctime))
                            $current_period=1;
                            $from_time=date('Y-m-d H:i:s',strtotime($from_time." -10 minutes"));
                            $tt_batch_no_list=explode(',',$tt_batch_temp);
                            foreach($tt_batch_no_list as $tt_batch_no){
                                $reg_search_str=$reg_no_list['all'];
                                if($tt_subject_batch==1)
                                {  
                                    $reg_search_str=$reg_no_list[$tt_batch_no];
                                    $total_stu_count+=$reg_no_count[$tt_batch_no];
                                }
                                else
                                {
                                    $total_stu_count=$reg_no_count['all'];
                                }
                                $machine_id=$machine_array[$tt_room_no];
                                if(in_array($reg_search_str,$allocated_periods[$period])==false)
                                {
                                    $allocated_periods[$period][]=$reg_search_str;
                                    if($machine_id)
                                        $total_attended+=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT DISTINCT(tktno)  FROM $tbl_name WHERE date(p_date)='$cdate' AND p_date>='$from_time' AND p_date<='$to_time' $machine_id $reg_search_str "));
                                } 
                            }
                        }
                    }
                    if($current_period==1)
                        $class_attendance_details[$abatch][$cx]['cperiod']=$period;

                    if($total_attended=='-')
                        $class_attendance_details[$abatch][$cx]['period'][$period]=$total_attended;
                    else
                    {
                        if($student_authetication_str)
                        {
                            if($total_stu_count>$reg_no_count['all'])
                                $total_stu_count=$reg_no_count['all'];
                            $total_stu_count='<small> /'.$total_stu_count.'<small>';
                        }
                        else
                            $total_stu_count='';
                        $class_attendance_details[$abatch][$cx]['period'][$period]=$total_attended.$total_stu_count;
                    }
                } 
            }
        }
    }
    else if($ref_course_name=='P.G' && $c_department){ 
        if($pg_authetication_str[0]=='' || in_array($c_department,$pg_authetication_str[1])==true){
            for($cx=1;$cx<=$course_duration;$cx++){
                $reg_no_list=array();
                $reg_no_count=array();
                $f_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT count(A.id), GROUP_CONCAT( A.register_no SEPARATOR ',') FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$c_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cdate')  AND B.del=1 AND B.academic_year='$academic_year_ref' AND B.current_year='$cx' "));
                $stu_count=$f_result_stu[0];
                $student_regno=$f_result_stu[1];
                $student_regno_list=array();
                if($student_regno)
                {
                    $student_regno_list=explode(',',$student_regno);
                    $reg_no_tmp=implode("' OR tktno='",$student_regno_list);
                    if(trim(str_replace("' OR tktno='",'',$reg_no_tmp)))
                        $reg_no_list['all']=" AND (tktno='$reg_no_tmp') ";
                    $reg_no_count['all']=sizeof($student_regno_list);
                }
                $sql_hr=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT from_time, to_time, room_no  FROM student_pgatt_time WHERE del=1  AND  course_id='$c_id' AND  academic_year='$academic_year_ref' AND  current_year='$cx' AND  academic_type='regular' AND  days='$period_day' AND  from_date<='$cdate' AND to_date>='$cdate' GROUP BY att_group ORDER BY att_group ASC");
                if(mysqli_num_rows($sql_hr)>0)
                { 
                    $row_hr=mysqli_fetch_array($sql_hr);
                    $from_time=$row_hr[0];
                    $to_time=$row_hr[1];
                    $att_room_no=$row_hr[2];
                    $machine_id=$machine_array[$att_room_no]; 
                    $student_regno=$reg_no_list['all'];
                    if($student_regno && $machine_id)
                    {
                        $from_time=$cdate.' '.$from_time;
                        $to_time=$cdate.' '.$to_time;
                        $f_present_time=strtotime($from_time);
                        $f_late_time=strtotime($from_time." +".$l_late_time." minutes");
                        $f_permission_time=strtotime($from_time." +".$l_permission_time." minutes");
                        $t_present_time=strtotime($to_time);
                        $t_late_time=strtotime($to_time." -".$l_late_time." minutes");
                        $t_permission_time=strtotime($to_time." -".$l_permission_time." minutes");
                        $pg_in_from=date('Y-m-d H:i:s',$f_permission_time);
                        $pg_in_to=date('Y-m-d H:i:s',$t_permission_time);
                        $pg_in=0;
                        $pg_out=0; 
                        $fill_reg_no=array();
                        $pg_lp=array();
                        $intern_in_sql=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT DISTINCT(tktno),p_date  FROM $tbl_name WHERE DATE(p_date)='$cdate' AND p_date<='$pg_in_from' $machine_id $student_regno ORDER BY p_date ASC");
                        while(($irow=mysqli_fetch_array($intern_in_sql))!=false)
                        {
                            $tktno=$irow[0];
                            $tdate=strtotime($irow[1]);
                            if(in_array($tktno,$fill_reg_no['m'])==false){
                                $pg_in++;
                                $fill_reg_no['m'][]=$tktno;
                                if($tdate<=$f_present_time)
                                    $pg_lp['mp']++;
                                else if($tdate<=$f_late_time)
                                    $pg_lp['mla']++;
                                else if($tdate<=$f_permission_time)
                                    $pg_lp['mpe']++;
                            }
                        }
                        $intern_out_sql=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT DISTINCT(tktno),p_date  FROM $tbl_name WHERE  DATE(p_date)='$cdate' AND p_date>='$pg_in_to' $machine_id $student_regno ORDER BY p_date ASC");
                        while(($irow=mysqli_fetch_array($intern_out_sql))!=false)
                        {
                            $tktno=$irow[0];
                            $tdate=strtotime($irow[1]);
                            if(in_array($tktno,$fill_reg_no['e'])==false){
                                $fill_reg_no['e'][]=$tktno;
                                $pg_out++;
                                if($tdate>=$t_present_time)
                                    $pg_lp['ep']++;
                                else if($tdate>=$t_late_time)
                                    $pg_lp['ela']++;
                                else if($tdate>=$t_permission_time)
                                    $pg_lp['epe']++;
                            }
                        }  
                        $pg_tot=sizeof($student_regno_list)+0;
                        $pg_attendance_details[$cx]['total']+=$pg_tot;
                        $pg_attendance_details[$cx]['in']+=$pg_in;
                        $pg_attendance_details[$cx]['out']+=$pg_out;
                        /* 
$pg_late_permission['tot']+=$pg_tot;
$pg_late_permission['in']+=$pg_in;
$pg_late_permission['out']+=$pg_out;


$total_pg_lp['mla']+=$pg_lp['mla'];
$total_pg_lp['mpe']+=$pg_lp['mpe'];
$total_pg_lp['mab']+=($pg_tot-$pg_in); 

$total_pg_lp['ela']+=$pg_lp['ela'];
$total_pg_lp['epe']+=$pg_lp['epe'];
$total_pg_lp['eab']+=($pg_tot-$pg_out);  */  
                    } 
                } 
            }
        }
    }
}


//////////////////////////Internship Details/////////////////////////////// 
$intern_search_str=internAuthentication('department'); 
$sql_query=mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT * FROM  internship_timetable WHERE del=1 AND  from_date<="'.$cdate.'" AND to_date>="'.$cdate.'" '.$intern_search_str.' ORDER BY academic_year ASC');
$total_intern_student=0;
$total_intern_in=0;
$total_intern_out=0;
$total_intern_lp=array();
$intern_attendance_details='';
$total_intern=array();
$fill_reg_no=array();
while(($row_query=mysqli_fetch_array($sql_query))!=false)
{
    $i_course_id=$row_query['course_id'];
    $i_academic_year=$row_query['academic_year'];
    $i_current_year=$row_query['current_year'];
    $i_academic_type=$row_query['academic_type'];
    $i_batch_no=$row_query['batch_no'];
    $i_department=$row_query['department'];
    $i_from_time=$row_query['from_time'];
    $i_to_time=$row_query['to_time'];
    $i_room_no=$row_query['room_no'];
    if(strtolower(date('l',strtotime($cdate)))=='saturday')
        $i_to_time=$l_sat_time;
    $machine_id=$machine_array[$i_room_no];
    $sql_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT roll_no FROM  basic_subject_batch_tb WHERE del=1 AND  course_id="'.$i_course_id.'" AND academic_year="'.$i_academic_year.'" AND current_year="'.$i_current_year.'" AND academic_type="'.$i_academic_type.'" AND batch_no="'.$i_batch_no.'"'));
    $student_regno=$sql_stu[0]; 
    if($student_regno && $machine_id)
    {
        $i_ftime=$cdate.' '.$i_from_time;
        $i_ttime=$cdate.' '.$i_to_time;
        $f_present_time=strtotime($i_ftime);
        $f_late_time=strtotime($i_ftime." +".$l_late_time." minutes");
        $f_permission_time=strtotime($i_ftime." +".$l_permission_time." minutes");
        $t_present_time=strtotime($i_ttime);
        $t_late_time=strtotime($i_ttime." -".$l_late_time." minutes");
        $t_permission_time=strtotime($i_ttime." -".$l_permission_time." minutes");
        $intern_in_from=date('Y-m-d H:i:s',$f_permission_time);
        $intern_in_to=date('Y-m-d H:i:s',$t_permission_time);
        $student_regno_list=explode(',',$student_regno);
        $reg_no_tmp=implode("' OR tktno='",$student_regno_list);
        if(trim(str_replace("' OR tktno='",'',$reg_no_tmp)))
            $reg_no_list=" AND (tktno='$reg_no_tmp') ";
        $reg_no_list1=str_replace("tktno='", "B.register_no='",$reg_no_list);
        $in_tot=sizeof($student_regno_list)+0;
        $intern_in=0;
        $intern_out=0;
        $intern_lp=array();
        $intern_in_sql=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT DISTINCT(tktno),p_date  FROM $tbl_name WHERE DATE(p_date)='$cdate' AND p_date<='$intern_in_from' $machine_id $reg_no_list ORDER BY p_date ASC");
        while(($irow=mysqli_fetch_array($intern_in_sql))!=false)
        {
            $tktno=$irow[0];
            $tdate=strtotime($irow[1]);
            if(in_array($tktno,$fill_reg_no['m'])==false){
                $intern_in++;
                $fill_reg_no['m'][]=$tktno;
                if($tdate<=$f_present_time)
                    $intern_lp['mp']++;
                else if($tdate<=$f_late_time)
                    $intern_lp['mla']++;
                else if($tdate<=$f_permission_time)
                    $intern_lp['mpe']++;
            }
        }
        $intern_out_sql=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT DISTINCT(tktno),p_date  FROM $tbl_name WHERE  DATE(p_date)='$cdate' AND p_date>='$intern_in_to' $machine_id $reg_no_list ORDER BY p_date ASC");
 //echo $intern_in_to.'--'.$cdate.'<br>';
        while(($irow=mysqli_fetch_array($intern_out_sql))!=false)
        {
            $tktno=$irow[0];
            $tdate=strtotime($irow[1]);
            if(in_array($tktno,$fill_reg_no['e'])==false){
                $fill_reg_no['e'][]=$tktno;
                $intern_out++;
                if($tdate>=$t_present_time)
                    $intern_lp['ep']++;
                else if($tdate>=$t_late_time)
                    $intern_lp['ela']++;
                else if($tdate>=$t_permission_time)
                    $intern_lp['epe']++;
            }
        }
        $total_intern_student+=$in_tot;
        $total_intern_in+=$intern_in;
        $total_intern_out+=$intern_out;
        /*$total_intern_lp['mla']+=$intern_lp['mla'];
        $total_intern_lp['mpe']+=$intern_lp['mpe'];
        $total_intern_lp['mab']+=($in_tot-$intern_in);
        $total_intern_lp['m_l_ap']+=$intern_lp['m_l_ap'];
        $total_intern_lp['m_l_apr']+=$intern_lp['m_l_apr'];

        $total_intern_lp['ela']+=$intern_lp['ela'];
        $total_intern_lp['epe']+=$intern_lp['epe'];
        $total_intern_lp['eab']+=($in_tot-$intern_out);
        $total_intern_lp['e_l_ap']+=$intern_lp['e_l_ap'];
        $total_intern_lp['e_l_apr']+=$intern_lp['e_l_apr'];*/
    }
}

$output='
    <li data-index="gslider-'.$widget_case.'-intern"  '.$other_input['effect'].$other_input['delay'].' >
    '.$bg_image.'
    <div  class="tp-caption fullwidth"  data-x="0" 
     data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
  <div class="widget_container tv_con_'.$widget_case.'">  
    <div class="tv_title1">Internship  Attendance</div>  
    <div class="tv_title2">'.date('d-m-Y',strtotime($cdate)).'</div> 
    <div >
      <table>
        <tr><td class="tv_text1" width="200">Total</td><td class="tv_text1" width="200">In</td><td class="tv_text1" width="200">Out</td></tr>
        <tr><td class="tv_text2">'.$total_intern_student.'</td><td class="tv_text2">'.$total_intern_in.'</td><td class="tv_text2">'.$total_intern_out.'</td></tr> 
      </table> 
     </div> 
     </div> 
    </div> </li>'; 

 

if(sizeof($pg_attendance_details)>0){
    ksort($pg_attendance_details);
    foreach($pg_attendance_details as $cyear => $adata){
$output.='
    <li data-index="gslider-'.$widget_case.'-pg'.$cyear.'"  '.$other_input['effect'].$other_input['delay'].' >
    '.$bg_image.'
    <div  class="tp-caption fullwidth"  data-x="0" 
     data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
  <div class="widget_container tv_con_'.$widget_case.'">  
    <div class="tv_title1">P.G  '.convertNYear($cyear, 'P.G').' Year  Attendance</div> 
    <div class="tv_title2">'.date('d-m-Y',strtotime($cdate)).'</div> 
    <div >
      <table>
        <tr><td class="tv_text1" width="200">Total</td><td class="tv_text1" width="200">In</td><td class="tv_text1" width="200">Out</td></tr>
        <tr><td class="tv_text2">'.$adata['total'].'</td><td class="tv_text2">'.$adata['in'].'</td><td class="tv_text2">'.$adata['out'].'</td></tr> 
      </table> 
     </div> 
     </div> 
    </div> </li>'; 
        
    }
}
$atype_array=array('regular'=> 'Regular', 'additional' => 'Additional');
foreach($atype_array as $atype => $alabel){
if(sizeof($class_attendance_details[$atype])>0){
    ksort($class_attendance_details[$atype]);
    foreach($class_attendance_details[$atype] as $cyear => $adata){
    ksort($adata['period']);
    $prd_att=array();
     if($adata['total'])  {
         $prd_att['h']='<td class="tv_text1" width="200">Total</td>';
         $prd_att['b']='<td class="tv_text1" width="200">'.$adata['total'].'</td>';
     } 
    foreach($adata['period'] as $prd => $patt){
        
         $bgcolor='';
         if($adata['cperiod']==$prd)
         $bgcolor=' bgcolor="#ADFFBB"'; 
            
         $prd_att['h'].='<td class="tv_text1" width="200"'.$bgcolor.'>'.$prd.' Period</td>';
         $prd_att['b'].='<td class="tv_text1" width="200"'.$bgcolor.'>'.$patt.'</td>';
    }    
    
$output.='
    <li data-index="gslider-'.$widget_case.'-ug-'.$atype.$cyear.'"  '.$other_input['effect'].$other_input['delay'].' >
    '.$bg_image.'
    <div  class="tp-caption fullwidth"  data-x="0" 
     data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
  <div class="widget_container tv_con_'.$widget_case.'">  
    <div class="tv_title1">U.G  '.convertNYear($cyear, 'U.G').' Year  Attendance ('.$alabel.')</div> 
    <div class="tv_title2">'.date('d-m-Y',strtotime($cdate)).'</div>  
    <div >
      <table>
        <tr>'.$prd_att['h'].'</tr>
        <tr>'.$prd_att['b'].'</tr> 
      </table> 
     </div> 
     </div> 
    </div> </li>'; 
        
    }
}
}

			break;



////////////////////////////////////////Student Birthday//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "10":

			$cur_month=date('m',strtotime($cdate));
$cur_day=date('d',strtotime($cdate));

$sql_sub="SELECT * FROM student_profile_tb WHERE del=1 AND (releaving_date ='0000-00-00' OR releaving_date>'$academic_date') AND MONTH(student_dob)='$cur_month' AND DAY(student_dob)='$cur_day'   ORDER BY register_no ASC";
                        $about_result=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_sub); 
                        while(($rows= mysqli_fetch_array($about_result))!=false)
                        {
                            $s_id=$rows['id'];
                            $register_no=$rows['register_no']; 
                            $student_name=$rows['student_name'];
                            $student_initial=$rows['student_initial']; 
                            $course_id=$rows['course_id'];  


                            if(trim($student_initial)!='') $student_initial='. '.trim($student_initial);
                            $student_name=trim($student_name.$student_initial);

                            $designation=''; 

                            $file_name='../img/empty_image.gif';
                            $file_name1="../files/student_idcard/".strtoupper(strtolower($register_no)).".png";
                            $file_name2="../files/student_idcard/".strtoupper(strtolower($register_no)).".JPG";
                            if(file_exists($file_name1))
                            $file_name=$file_name1;
                            else if(file_exists($file_name2))
                            $file_name=$file_name2;

                            $cname=$course_name_list[$course_id][1]; 
                            $cacy=$academic_year_ref[$cname]; 
                            if($cacy){
                             $sql_section='SELECT current_year FROM student_academic_tb WHERE register_no="'.$register_no.'" AND del=1 AND academic_year="'.$cacy.'" ';
                            $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_section);
                            $row_section=mysqli_fetch_array($result_section); 
                            $current_year=$row_section['current_year'];
                            $designation=convertNYear($current_year, $course_name);
                            }
                            $designation=trim($designation.' '.$course_name_list[$course_id][0]);
 
                            $output.=' <li  data-index="gslider-'.$widget_case.'-'.$s_id.'"  '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            
                            
                            <div  class="tp-caption fullwidth"  data-x="0" 
                                 data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                            <div class="widget_container  tv_con_'.$widget_case.'"> 

                            <div style align="right" class="stbday_image"><img src="'.$file_name.'" /></div>
                            <div style align="right" class="tv_title1">'.$student_name.'</div>
                            <div style align="right" class="tv_tile2">'.$designation.'</div>
                        
 
                              </div></div></li>'; 
 }


			break;



////////////////////////////////////////Student Certificate//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "23":

			$total_request=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT id FROM certificate_receipt_tb WHERE del=1 AND DATE(created_dt)="'.$cdate.'" '));


$output.='
                            <li  data-index="gslider-'.$widget_case.'" '.$other_input['effect'].$other_input['delay'].'  >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'">  
                            <div class="tv_title1">Student Certificate Request</div> 
                            <div class="tv_title2">'.date('d F Y',strtotime($cdate)).'</div>  
                            <div class="tv_text1">'.($total_request+0).'</div> 
                             </div> 
                            </div> </li>'; 
    
 

			break;



////////////////////////////////////////Student Defulter//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "22":

			$total_request=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT id FROM stu_att_defaulter WHERE del=1 AND DATE(created_dt)="'.$cdate.'" '));


$output.='
                            <li data-index="gslider-'.$widget_case.'"  '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'">  
                            <div class="tv_title1">Student Defaulter Request</div> 
                            <div class="tv_title2">'.date('d F Y',strtotime($cdate)).'</div>  
                            <div class="tv_text1">'.($total_request+0).'</div> 
                             </div> 
                            </div> </li>'; 
    
 

			break;



////////////////////////////////////////Student Details//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "6":

			$total_student_year=array();
$academic_year_array=$academic_year_ref;
$sql_course=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT DISTINCT(course_name) FROM basic_setup_course_tb WHERE del=1 ORDER BY c_order ASC");
while(($row_course=mysqli_fetch_array($sql_course))!=false)
{
$ref_course_name=$row_course[0];
$acyear_search=array();
if($ref_course_name=='U.G'){
    $academic_year_ref=$academic_year_array[$ref_course_name]['regular']; 
    $academic_year_ref1=$academic_year_array[$ref_course_name]['additional'];  ; 
    
    $acyear_search=array('regular' => $academic_year_ref, 'additional' => $academic_year_ref1);
}
else{
    $academic_year_ref=$academic_year_array[$ref_course_name]['regular'];   
    $acyear_search=array('regular' => $academic_year_ref);
} 
 

$sql_degree=mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT * FROM basic_setup_course_tb WHERE course_name="'.$ref_course_name.'"   AND del=1 ORDER BY course_name ASC');
if(mysqli_num_rows($sql_degree)>0)
{
 
while(($row_degree=mysqli_fetch_array($sql_degree))!=false)
{
$course_id=$row_degree['id']; 
$course_duration=$row_degree['course_duration'];
   
foreach($acyear_search as $abatch => $ayear){
for($cx=1;$cx<=$course_duration;$cx++)
{
$m_result_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT count(A.id) FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND A.course_id='$course_id' AND (A.releaving_date='0000-00-00' OR A.releaving_date>'$cdate') AND B.del=1  AND B.academic_year='$ayear'AND B.academic_batch='$abatch'  AND B.current_year='$cx' "));  
$t_count=$m_result_stu[0]; 
$ctxt='ug';
if($ref_course_name=='P.G')  
$ctxt='pg';
else if($ref_course_name=='U.G' && $cx==5) 
$ctxt='intern';
    
$total_student_year[$ctxt][$abatch]+=$t_count;
    
}   
}
}  
}
}

$ctype_list=array('ug' => 'U.G Student','intern' => 'Internship','pg' => 'P.G Student' );
$atype_list=array('regular' => 'Regular' , 'additional' => 'Additional' );
$total_student=0;
foreach($ctype_list as $ctype => $clabel){
  foreach($atype_list as $atype => $alabel){
      $s_strength=$total_student_year[$ctype][$atype];
      $total_student+=$s_strength;
      if($s_strength>0)
      {
        $output.='
        <li data-index="gslider-'.$widget_case.'-'.$ctype.'-'.$atype.'"  '.$other_input['effect'].$other_input['delay'].' >
        '.$bg_image.'
        <div  class="tp-caption fullwidth"  data-x="0" 
         data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
         <div class="widget_container tv_con_'.$widget_case.'">  
         <div class="tv_title1">'.$clabel.($ctype!='pg'?' ('.$alabel.')':'').'</div> 
         <div class="tv_title2"> </div>  
         <div class="tv_text1">'.str_pad($s_strength, 2, "0", STR_PAD_LEFT).'</div> 
         </div> 
        </div> </li>';  
      }
      
  }  
}



 $output='
    <li data-index="gslider-'.$widget_case.'"  '.$other_input['effect'].$other_input['delay'].' >
    '.$bg_image.'
    <div  class="tp-caption fullwidth"  data-x="0" 
     data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
  
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" width="800" height="500" viewBox="0 0 800 500" xml:space="preserve">

	<g id="itext__20188151313502410499717" transform="translate(560.28 289.43)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-172.78" y="-68.93" width="345.57" height="137.86"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-172.78" y="38.33" style="font-size: 122px; ">INDIA</tspan></text>
	</g>
	<g id="itext__20188151314239741241419" transform="translate(564.18 357.98) scale(0.39 0.39)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-462.41" y="-68.93" width="924.82" height="137.86"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="122" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-462.41" y="38.33" >smart city chennai.</tspan></text>
	</g>
</svg>

<div class="widget_container tv_con_'.$widget_case.'">  
    <div class="tv_title1"> Student Strength</div> 
         <div class="tv_title2"> </div>  
         <div class="tv_text1">'.str_pad($total_student, 2, "0", STR_PAD_LEFT).'</div> 
     </div> 




    </div> </li>'.$output; 

			break;



////////////////////////////////////////Student Leave//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "20":

			$total_request=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT id FROM stu_leave_request WHERE del=1 AND DATE(created_dt)="'.$cdate.'" '));


$output.='
                            <li data-index="gslider-'.$widget_case.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'">  
                            <div class="tv_title1">Student Leave Request</div> 
                            <div class="tv_title2">'.date('d F Y',strtotime($cdate)).'</div>  
                            <div class="tv_text1">'.($total_request+0).'</div> 
                             </div> 
                            </div> </li>'; 
    
 

			break;



////////////////////////////////////////Student Permission//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "21":

			$total_request=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT id FROM stu_permission_request WHERE del=1 AND DATE(created_dt)="'.$cdate.'" '));


$output.='
                            <li data-index="gslider-'.$widget_case.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'">  
                            <div class="tv_title1">Student Permission Request</div> 
                            <div class="tv_title2">'.date('d F Y',strtotime($cdate)).'</div>  
                            <div class="tv_text1">'.($total_request+0).'</div> 
                             </div> 
                            </div> </li>'; 
    
 

			break;



////////////////////////////////////////Upcomming Event//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "31":

			$sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT * FROM  master_setup WHERE category="Event Type"  AND del!=0 ORDER BY category_order ASC'); 
$event_type_array=array();
while(($row_section=mysqli_fetch_array($sql_section))!=alse)
{
$s_id=$row_section['id'];
$category_name=$row_section['category_name']; 
$event_type_array[$s_id]=$category_name; 
} 
$sql_section='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"],$sql_section); 
$dept_type_array=array();
while(($row_section=mysqli_fetch_array($result_section))!=false)
{
	$s_id=$row_section['id'];
	$category_name=$row_section['name'];
	$category_name=stripslashes($category_name);
	$dept_type_array[$s_id]=$category_name; 
}
$nextmonth=date('Y-m-d',strtotime($cdate.'+1 month'));

$sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT * FROM  tv_academic_event  WHERE   del=1 AND event_date>"'.$cdate.'"  AND event_date<="'.$nextmonth.'"   ORDER BY from_date ASC');
if(mysqli_num_rows($sql_section)>0)
{ 
 while(($row_group=mysqli_fetch_array($sql_section))!=false)
 {
    $g_id=$row_group['id'];
    $g_title=$row_group['title'];
    $g_from_date=$row_group['from_date'];
    $g_to_date=$row_group['to_date'];
    $g_e_type=$row_group['e_type'];
    $g_e_department=$row_group['e_department'];
    $g_e_description=$row_group['e_description'];


    $date_f_string='';
    if($g_from_date && $g_from_date!='0000-00-00 00:00:00')
    {
        $date_f_string=date('d-m-Y h:i a',strtotime($g_from_date)); 
    } 

    if($g_to_date && $g_to_date!='0000-00-00 00:00:00')
    {
        if($g_from_date && $g_to_date && $g_from_date!=$g_to_date)
        {
            if(date('d-m-Y',strtotime($g_from_date))==date('d-m-Y',strtotime($g_to_date)))
            $date_f_string.=' - '.date('h:i a',strtotime($g_to_date));
            else
            $date_f_string.=' - '.date('d-m-Y h:i a',strtotime($g_to_date));
        }
        else 
            $date_f_string.=($date_f_string?' - ':'').date('d-m-Y h:i a',strtotime($g_to_date)); 

    } 



    $g_e_department_list=explode(',',$g_e_department);
    $g_e_department_str='';
    if(sizeof($g_e_department_list)==sizeof($dept_type_array))
    $g_e_department_str='All';
    else
    {
        foreach($g_e_department_list as $d_id)
        {
            $g_e_department_str.=$dept_type_array[$d_id].', ';
        }
        if($g_e_department_str)$g_e_department_str=substr($g_e_department_str,0,-2);
    }
    
    $subTaskDetails=''; 
    $sqlSTask=mysqli_query($GLOBALS["__CIS_MYSQLI"],"SELECT A.sub_task_id, A.sub_task_name, A.staff_id, A.start_date, A.target_date  FROM  t_task_sub_allocation AS A INNER JOIN t_task_allocation AS B ON A.task_id=B.id WHERE A.del=1 AND B.del=1 AND B.ref_id='$g_id' ORDER BY A.sub_task_id ASC"); 
    if(mysqli_num_rows($sqlSTask)>0){
        $subTaskDetails='<table>';
        while(($rowSTask=mysqli_fetch_array($sqlSTask))!=false)
        { 
            $s_tid=$rowSTask[0];
            $s_name=$rowSTask[1];
            $s_stf_list=$rowSTask[2];
            $s_st_date=$rowSTask[3];
            $s_tg_date=$rowSTask[4];
            $dt_str='';
            if($s_st_date && $s_st_date!='0000-00-00 00:00:00')
            $dt_str=date('d-m-Y h:i a',strtotime($s_st_date));
            if($s_tg_date && $s_tg_date!='0000-00-00 00:00:00'){
            if(date('d-m-Y',strtotime($s_st_date))==date('d-m-Y',strtotime($s_tg_date)))
            $dt_str.=' - '.date('h:i a',strtotime($s_tg_date));
            else
            $dt_str.=' - '.date('d-m-Y h:i a',strtotime($s_tg_date));
            }
            
            $subTaskDetails.='<tr>
            <td class="tv_text1" valign="top" width="20%" height="30">'.$s_tid.'
            <br><small>'.$dt_str.'</small></td>
            <td class="tv_text1" valign="top" width="30%">'.stripslashes($s_name).'</td>
            <td class="tv_text1" valign="top" width="40%">'.str_replace(',',', ',$s_stf_list).'</td> 
            </tr>';
        }
        $subTaskDetails.='</table>';
    }

    $output.='
    <li  data-index="gslider-'.$widget_case.'-'.$g_id.'" '.$other_input['effect'].$other_input['delay'].' >
    '.$bg_image.'
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" xml:space="preserve" width="960" height="550" viewBox="0 0 960 550"  >
<desc>Created with Scale Draw 2.2.3</desc>
<defs>
</defs>
<linearGradient id="SVGID_1" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="1002" y2="564.0160231824768">
<stop offset="0%" style="stop-color:rgb(0,196,244);stop-opacity: 1"/>
<stop offset="100%" style="stop-color:rgb(3,96,120);stop-opacity: 1"/>
</linearGradient>
<path id="square__20188201829305170194848" d="M 0 0 L 1002 0 L 1002 564.0160231824768 L 0 564.0160231824768 L 0 0 Z" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: url(#SVGID_1); fill-rule: nonzero; opacity: 1;" transform="translate(474.5 271.51) scale(1 1) translate(-501, -282.0080115912384) " stroke-linecap="round" />
<g id="circle-group__201882018341217287574" transform="translate(600.5 861.5) scale(1 1)" style="">
	<circle id="circle__2018820183411883641872" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 -550) "/>
	<circle id="circle__2018820183411893372356" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 -550) "/>
	<circle id="circle__2018820183411903781050" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 -550) "/>
	<circle id="circle__2018820183411903144473" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 -550) "/>
	<circle id="circle__2018820183411903910685" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 -550) "/>
	<circle id="circle__2018820183411903669998" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 -550) "/>
	<circle id="circle__201882018341190353431" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 -550) "/>
	<circle id="circle__2018820183411903958999" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 -550) "/>
	<circle id="circle__2018820183411903103881" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 -550) "/>
	<circle id="circle__2018820183411903314523" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 -550) "/>
	<circle id="circle__2018820183411903835308" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 -550) "/>
	<circle id="circle__2018820183411903768462" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 -550) "/>
	<circle id="circle__201882018341190329298" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 -450) "/>
	<circle id="circle__2018820183411903778198" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 -450) "/>
	<circle id="circle__2018820183411903204070" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 -450) "/>
	<circle id="circle__2018820183411903808999" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 -450) "/>
	<circle id="circle__201882018341190386700" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 -450) "/>
	<circle id="circle__2018820183411913378727" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 -450) "/>
	<circle id="circle__201882018341191346394" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 -450) "/>
	<circle id="circle__2018820183411913692125" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 -450) "/>
	<circle id="circle__2018820183411913184022" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 -450) "/>
	<circle id="circle__2018820183411913496455" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 -450) "/>
	<circle id="circle__2018820183411923931382" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 -450) "/>
	<circle id="circle__2018820183411923100365" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 -450) "/>
	<circle id="circle__2018820183411923445136" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 -350) "/>
	<circle id="circle__2018820183411923375007" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 -350) "/>
	<circle id="circle__2018820183411923842388" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 -350) "/>
	<circle id="circle__2018820183411923781526" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 -350) "/>
	<circle id="circle__2018820183411923500962" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 -350) "/>
	<circle id="circle__2018820183411923851778" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 -350) "/>
	<circle id="circle__2018820183411923496768" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 -350) "/>
	<circle id="circle__2018820183411923210799" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 -350) "/>
	<circle id="circle__2018820183411933267083" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 -350) "/>
	<circle id="circle__2018820183411933436284" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 -350) "/>
	<circle id="circle__2018820183411933367599" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 -350) "/>
	<circle id="circle__2018820183411933935941" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 -350) "/>
	<circle id="circle__2018820183411933878891" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 -250) "/>
	<circle id="circle__2018820183411933262703" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 -250) "/>
	<circle id="circle__2018820183411933915893" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 -250) "/>
	<circle id="circle__2018820183411933720784" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 -250) "/>
	<circle id="circle__2018820183411933319483" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 -250) "/>
	<circle id="circle__2018820183411933728965" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 -250) "/>
	<circle id="circle__2018820183411933325249" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 -250) "/>
	<circle id="circle__2018820183411933571665" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 -250) "/>
	<circle id="circle__201882018341193390920" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 -250) "/>
	<circle id="circle__2018820183411943275492" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 -250) "/>
	<circle id="circle__2018820183411943256514" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 -250) "/>
	<circle id="circle__2018820183411943911414" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 -250) "/>
	<circle id="circle__2018820183411953658042" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 -150) "/>
	<circle id="circle__2018820183411953871722" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 -150) "/>
	<circle id="circle__2018820183411953313860" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 -150) "/>
	<circle id="circle__2018820183411953265528" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 -150) "/>
	<circle id="circle__2018820183411953663196" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 -150) "/>
	<circle id="circle__2018820183411953161383" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 -150) "/>
	<circle id="circle__2018820183411953791060" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 -150) "/>
	<circle id="circle__2018820183411973233091" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 -150) "/>
	<circle id="circle__2018820183411973522790" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 -150) "/>
	<circle id="circle__2018820183411973716480" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 -150) "/>
	<circle id="circle__2018820183411973784077" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 -150) "/>
	<circle id="circle__2018820183411973107478" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 -150) "/>
	<circle id="circle__2018820183411973937978" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 -50) "/>
	<circle id="circle__2018820183411973623078" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 -50) "/>
	<circle id="circle__2018820183411973560136" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 -50) "/>
	<circle id="circle__2018820183411973362233" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 -50) "/>
	<circle id="circle__2018820183411973702525" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 -50) "/>
	<circle id="circle__2018820183411973821976" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 -50) "/>
	<circle id="circle__2018820183411983365400" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 -50) "/>
	<circle id="circle__2018820183411983646805" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 -50) "/>
	<circle id="circle__2018820183411983833484" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 -50) "/>
	<circle id="circle__2018820183411983574375" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 -50) "/>
	<circle id="circle__2018820183411983765118" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 -50) "/>
	<circle id="circle__2018820183411983715355" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 -50) "/>
	<circle id="circle__2018820183411983636357" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 50) "/>
	<circle id="circle__2018820183411983564431" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 50) "/>
	<circle id="circle__201882018341198319443" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 50) "/>
	<circle id="circle__2018820183411983677912" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 50) "/>
	<circle id="circle__2018820183411983690419" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 50) "/>
	<circle id="circle__2018820183411983136847" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 50) "/>
	<circle id="circle__2018820183411993792853" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 50) "/>
	<circle id="circle__2018820183411993803559" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 50) "/>
	<circle id="circle__2018820183411993877886" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 50) "/>
	<circle id="circle__2018820183411993438432" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 50) "/>
	<circle id="circle__2018820183411993800186" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 50) "/>
	<circle id="circle__2018820183411993900327" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 50) "/>
	<circle id="circle__2018820183411993672432" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 150) "/>
	<circle id="circle__2018820183411993409465" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 150) "/>
	<circle id="circle__2018820183412003376072" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 150) "/>
	<circle id="circle__2018820183412003941237" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 150) "/>
	<circle id="circle__2018820183412003896705" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 150) "/>
	<circle id="circle__2018820183412003898947" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 150) "/>
	<circle id="circle__2018820183412003976864" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 150) "/>
	<circle id="circle__2018820183412003870449" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 150) "/>
	<circle id="circle__2018820183412003388730" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 150) "/>
	<circle id="circle__2018820183412003300343" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 150) "/>
	<circle id="circle__2018820183412003896295" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 150) "/>
	<circle id="circle__2018820183412003825741" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 150) "/>
	<circle id="circle__2018820183412013165507" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 250) "/>
	<circle id="circle__201882018341201358563" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 250) "/>
	<circle id="circle__2018820183412013696320" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 250) "/>
	<circle id="circle__2018820183412013463294" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 250) "/>
	<circle id="circle__201882018341202373690" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 250) "/>
	<circle id="circle__2018820183412023511878" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 250) "/>
	<circle id="circle__2018820183412023183800" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 250) "/>
	<circle id="circle__2018820183412023688301" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 250) "/>
	<circle id="circle__2018820183412023485697" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 250) "/>
	<circle id="circle__2018820183412023961718" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 250) "/>
	<circle id="circle__2018820183412023862682" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 250) "/>
	<circle id="circle__2018820183412023227509" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 250) "/>
	<circle id="circle__2018820183412023813779" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 350) "/>
	<circle id="circle__2018820183412023594971" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 350) "/>
	<circle id="circle__2018820183412023906939" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 350) "/>
	<circle id="circle__2018820183412023521681" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 350) "/>
	<circle id="circle__2018820183412023903096" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 350) "/>
	<circle id="circle__2018820183412023348288" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 350) "/>
	<circle id="circle__2018820183412023296419" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 350) "/>
	<circle id="circle__2018820183412023950105" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 350) "/>
	<circle id="circle__2018820183412033716522" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 350) "/>
	<circle id="circle__2018820183412033534953" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 350) "/>
	<circle id="circle__2018820183412033685357" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 350) "/>
	<circle id="circle__2018820183412043672058" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 350) "/>
	<circle id="circle__2018820183412043399750" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 450) "/>
	<circle id="circle__2018820183412043258573" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 450) "/>
	<circle id="circle__201882018341204395614" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 450) "/>
	<circle id="circle__2018820183412043903105" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 450) "/>
	<circle id="circle__2018820183412043803963" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 450) "/>
	<circle id="circle__2018820183412043788038" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 450) "/>
	<circle id="circle__2018820183412043141048" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 450) "/>
	<circle id="circle__2018820183412043993241" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 450) "/>
	<circle id="circle__2018820183412043961599" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 450) "/>
	<circle id="circle__2018820183412043265136" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 450) "/>
	<circle id="circle__2018820183412043199764" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 450) "/>
	<circle id="circle__2018820183412043773143" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 450) "/>
	<circle id="circle__2018820183412043746739" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 550) "/>
	<circle id="circle__2018820183412053545483" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 550) "/>
	<circle id="circle__2018820183412053625578" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 550) "/>
	<circle id="circle__2018820183412053904671" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 550) "/>
	<circle id="circle__2018820183412053968099" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 550) "/>
	<circle id="circle__2018820183412053626267" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 550) "/>
	<circle id="circle__2018820183412063161692" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 550) "/>
	<circle id="circle__2018820183412073257707" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 550) "/>
	<circle id="circle__2018820183412073497282" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 550) "/>
	<circle id="circle__2018820183412073849113" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 550) "/>
	<circle id="circle__2018820183412073891034" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 550) "/>
	<circle id="circle__2018820183412073133817" cx="0" cy="0" r="19" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 550) "/>
</g>
<g id="circle-group__20188201834135413939714" transform="translate(650.14 824.8) scale(1 1)" style="">
	<circle id="circle__20188201834135064929326" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-550 -550) "/>
	<circle id="circle__20188201834135074870841" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-450 -550) "/>
	<circle id="circle__20188201834135074348783" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-350 -550) "/>
	<circle id="circle__20188201834135074659582" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-250 -550) "/>
	<circle id="circle__20188201834135074247184" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-150 -550) "/>
	<circle id="circle__2018820183413507468003" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-50 -550) "/>
	<circle id="circle__20188201834135074680900" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(50 -550) "/>
	<circle id="circle__20188201834135074691461" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(150 -550) "/>
	<circle id="circle__20188201834135074116853" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(250 -550) "/>
	<circle id="circle__20188201834135074428909" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(350 -550) "/>
	<circle id="circle__20188201834135084503303" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(450 -550) "/>
	<circle id="circle__20188201834135084148867" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(550 -550) "/>
	<circle id="circle__20188201834135084405915" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-550 -450) "/>
	<circle id="circle__20188201834135084115280" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-450 -450) "/>
	<circle id="circle__20188201834135084954891" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-350 -450) "/>
	<circle id="circle__20188201834135084555880" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-250 -450) "/>
	<circle id="circle__20188201834135084926424" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-150 -450) "/>
	<circle id="circle__20188201834135084331235" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-50 -450) "/>
	<circle id="circle__20188201834135094887235" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(50 -450) "/>
	<circle id="circle__20188201834135094423306" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(150 -450) "/>
	<circle id="circle__20188201834135094620048" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(250 -450) "/>
	<circle id="circle__20188201834135094936001" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(350 -450) "/>
	<circle id="circle__20188201834135094577329" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(450 -450) "/>
	<circle id="circle__20188201834135094303695" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(550 -450) "/>
	<circle id="circle__20188201834135094615329" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-550 -350) "/>
	<circle id="circle__20188201834135094130027" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-450 -350) "/>
	<circle id="circle__20188201834135094206456" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-350 -350) "/>
	<circle id="circle__20188201834135094929733" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-250 -350) "/>
	<circle id="circle__20188201834135094258550" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-150 -350) "/>
	<circle id="circle__2018820183413509432017" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-50 -350) "/>
	<circle id="circle__20188201834135104996649" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(50 -350) "/>
	<circle id="circle__20188201834135104778265" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(150 -350) "/>
	<circle id="circle__20188201834135104998208" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(250 -350) "/>
	<circle id="circle__2018820183413510443909" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(350 -350) "/>
	<circle id="circle__20188201834135104224670" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(450 -350) "/>
	<circle id="circle__20188201834135104235629" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(550 -350) "/>
	<circle id="circle__20188201834135104312629" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-550 -250) "/>
	<circle id="circle__20188201834135104468404" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-450 -250) "/>
	<circle id="circle__20188201834135104747839" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-350 -250) "/>
	<circle id="circle__20188201834135104217029" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-250 -250) "/>
	<circle id="circle__20188201834135104490399" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-150 -250) "/>
	<circle id="circle__20188201834135114392024" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-50 -250) "/>
	<circle id="circle__20188201834135114164034" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(50 -250) "/>
	<circle id="circle__20188201834135114878772" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(150 -250) "/>
	<circle id="circle__20188201834135114446519" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(250 -250) "/>
	<circle id="circle__20188201834135114523905" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(350 -250) "/>
	<circle id="circle__2018820183413511418602" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(450 -250) "/>
	<circle id="circle__2018820183413511428070" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(550 -250) "/>
	<circle id="circle__20188201834135114142594" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-550 -150) "/>
	<circle id="circle__20188201834135114705815" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-450 -150) "/>
	<circle id="circle__20188201834135114249093" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-350 -150) "/>
	<circle id="circle__20188201834135124624450" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-250 -150) "/>
	<circle id="circle__20188201834135124570294" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-150 -150) "/>
	<circle id="circle__20188201834135134118558" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-50 -150) "/>
	<circle id="circle__20188201834135134413270" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(50 -150) "/>
	<circle id="circle__20188201834135134851809" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(150 -150) "/>
	<circle id="circle__20188201834135134204173" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(250 -150) "/>
	<circle id="circle__2018820183413513451483" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(350 -150) "/>
	<circle id="circle__20188201834135134310169" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(450 -150) "/>
	<circle id="circle__20188201834135134676706" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(550 -150) "/>
	<circle id="circle__20188201834135134525958" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-550 -50) "/>
	<circle id="circle__2018820183413513462697" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-450 -50) "/>
	<circle id="circle__20188201834135134795879" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-350 -50) "/>
	<circle id="circle__20188201834135134257198" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-250 -50) "/>
	<circle id="circle__20188201834135144272429" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-150 -50) "/>
	<circle id="circle__20188201834135144404921" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-50 -50) "/>
	<circle id="circle__20188201834135144345862" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(50 -50) "/>
	<circle id="circle__20188201834135144335545" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(150 -50) "/>
	<circle id="circle__20188201834135144299944" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(250 -50) "/>
	<circle id="circle__20188201834135144165156" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(350 -50) "/>
	<circle id="circle__2018820183413514471682" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(450 -50) "/>
	<circle id="circle__2018820183413514443912" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(550 -50) "/>
	<circle id="circle__20188201834135144563703" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-550 50) "/>
	<circle id="circle__20188201834135144693610" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-450 50) "/>
	<circle id="circle__20188201834135144224952" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-350 50) "/>
	<circle id="circle__20188201834135144350378" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-250 50) "/>
	<circle id="circle__20188201834135144702931" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-150 50) "/>
	<circle id="circle__20188201834135154933194" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-50 50) "/>
	<circle id="circle__20188201834135154854341" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(50 50) "/>
	<circle id="circle__20188201834135154527201" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(150 50) "/>
	<circle id="circle__20188201834135154857221" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(250 50) "/>
	<circle id="circle__20188201834135154380092" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(350 50) "/>
	<circle id="circle__20188201834135164859488" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(450 50) "/>
	<circle id="circle__20188201834135164884401" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(550 50) "/>
	<circle id="circle__20188201834135164381824" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-550 150) "/>
	<circle id="circle__20188201834135164111451" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-450 150) "/>
	<circle id="circle__20188201834135184268908" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-350 150) "/>
	<circle id="circle__20188201834135194106567" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-250 150) "/>
	<circle id="circle__20188201834135194462294" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-150 150) "/>
	<circle id="circle__20188201834135194896632" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-50 150) "/>
	<circle id="circle__20188201834135194943406" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(50 150) "/>
	<circle id="circle__20188201834135194534271" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(150 150) "/>
	<circle id="circle__20188201834135194583701" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(250 150) "/>
	<circle id="circle__2018820183413519450951" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(350 150) "/>
	<circle id="circle__20188201834135204887382" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(450 150) "/>
	<circle id="circle__20188201834135204352913" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(550 150) "/>
	<circle id="circle__20188201834135204128497" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-550 250) "/>
	<circle id="circle__20188201834135204983570" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-450 250) "/>
	<circle id="circle__20188201834135214978386" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-350 250) "/>
	<circle id="circle__20188201834135214800982" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-250 250) "/>
	<circle id="circle__20188201834135214452580" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-150 250) "/>
	<circle id="circle__2018820183413521497132" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-50 250) "/>
	<circle id="circle__20188201834135214461796" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(50 250) "/>
	<circle id="circle__20188201834135214887722" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(150 250) "/>
	<circle id="circle__20188201834135214129217" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(250 250) "/>
	<circle id="circle__20188201834135214729049" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(350 250) "/>
	<circle id="circle__20188201834135214150609" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(450 250) "/>
	<circle id="circle__20188201834135214889183" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(550 250) "/>
	<circle id="circle__20188201834135214470852" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-550 350) "/>
	<circle id="circle__20188201834135214965804" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-450 350) "/>
	<circle id="circle__20188201834135214952825" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-350 350) "/>
	<circle id="circle__20188201834135224134024" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-250 350) "/>
	<circle id="circle__20188201834135224755570" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-150 350) "/>
	<circle id="circle__20188201834135224403396" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-50 350) "/>
	<circle id="circle__20188201834135224288690" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(50 350) "/>
	<circle id="circle__20188201834135224342373" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(150 350) "/>
	<circle id="circle__20188201834135224185384" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(250 350) "/>
	<circle id="circle__2018820183413522459517" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(350 350) "/>
	<circle id="circle__20188201834135224383326" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(450 350) "/>
	<circle id="circle__20188201834135224668135" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(550 350) "/>
	<circle id="circle__20188201834135224693410" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-550 450) "/>
	<circle id="circle__20188201834135224858009" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-450 450) "/>
	<circle id="circle__20188201834135234775736" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-350 450) "/>
	<circle id="circle__20188201834135234267018" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-250 450) "/>
	<circle id="circle__20188201834135234578111" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-150 450) "/>
	<circle id="circle__20188201834135234948237" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-50 450) "/>
	<circle id="circle__20188201834135234909235" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(50 450) "/>
	<circle id="circle__20188201834135244878933" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(150 450) "/>
	<circle id="circle__2018820183413524493162" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(250 450) "/>
	<circle id="circle__20188201834135244669376" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(350 450) "/>
	<circle id="circle__20188201834135244799255" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(450 450) "/>
	<circle id="circle__20188201834135244454969" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(550 450) "/>
	<circle id="circle__2018820183413524449026" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-550 550) "/>
	<circle id="circle__20188201834135244639543" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-450 550) "/>
	<circle id="circle__20188201834135244769615" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-350 550) "/>
	<circle id="circle__20188201834135244836746" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-250 550) "/>
	<circle id="circle__20188201834135244692049" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-150 550) "/>
	<circle id="circle__20188201834135244741704" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(-50 550) "/>
	<circle id="circle__20188201834135244321425" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(50 550) "/>
	<circle id="circle__20188201834135244584321" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(150 550) "/>
	<circle id="circle__20188201834135254658811" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(250 550) "/>
	<circle id="circle__20188201834135254959297" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(350 550) "/>
	<circle id="circle__20188201834135254731136" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(450 550) "/>
	<circle id="circle__20188201834135254264728" cx="0" cy="0" r="9" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.18;" transform="translate(550 550) "/>
</g>
<g id="circle-group__20188201834219444946407" transform="translate(670 792) scale(1 1)" style="">
	<circle id="circle__20188201834219105917280" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 -550) "/>
	<circle id="circle__2018820183421910563668" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 -550) "/>
	<circle id="circle__20188201834219105431897" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 -550) "/>
	<circle id="circle__20188201834219105588018" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 -550) "/>
	<circle id="circle__20188201834219105846634" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 -550) "/>
	<circle id="circle__20188201834219105745138" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 -550) "/>
	<circle id="circle__20188201834219105790655" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 -550) "/>
	<circle id="circle__20188201834219115363538" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 -550) "/>
	<circle id="circle__20188201834219115736010" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 -550) "/>
	<circle id="circle__20188201834219115696450" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 -550) "/>
	<circle id="circle__20188201834219115112062" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 -550) "/>
	<circle id="circle__20188201834219125761170" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 -550) "/>
	<circle id="circle__20188201834219125237494" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 -450) "/>
	<circle id="circle__20188201834219125751802" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 -450) "/>
	<circle id="circle__20188201834219125408510" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 -450) "/>
	<circle id="circle__20188201834219125752034" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 -450) "/>
	<circle id="circle__2018820183421912517285" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 -450) "/>
	<circle id="circle__20188201834219125481897" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 -450) "/>
	<circle id="circle__20188201834219125638639" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 -450) "/>
	<circle id="circle__20188201834219125658252" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 -450) "/>
	<circle id="circle__20188201834219125123552" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 -450) "/>
	<circle id="circle__20188201834219125742353" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 -450) "/>
	<circle id="circle__20188201834219125952457" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 -450) "/>
	<circle id="circle__20188201834219125361581" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 -450) "/>
	<circle id="circle__20188201834219135397781" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 -350) "/>
	<circle id="circle__20188201834219135850325" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 -350) "/>
	<circle id="circle__20188201834219135801511" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 -350) "/>
	<circle id="circle__2018820183421913543787" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 -350) "/>
	<circle id="circle__20188201834219135888400" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 -350) "/>
	<circle id="circle__20188201834219135378864" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 -350) "/>
	<circle id="circle__2018820183421913516039" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 -350) "/>
	<circle id="circle__20188201834219135532792" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 -350) "/>
	<circle id="circle__20188201834219145743786" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 -350) "/>
	<circle id="circle__20188201834219145118219" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 -350) "/>
	<circle id="circle__20188201834219145768100" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 -350) "/>
	<circle id="circle__20188201834219145457953" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 -350) "/>
	<circle id="circle__20188201834219145454782" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 -250) "/>
	<circle id="circle__20188201834219145688332" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 -250) "/>
	<circle id="circle__20188201834219155887576" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 -250) "/>
	<circle id="circle__20188201834219155531607" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 -250) "/>
	<circle id="circle__20188201834219155178191" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 -250) "/>
	<circle id="circle__20188201834219155718942" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 -250) "/>
	<circle id="circle__20188201834219155737894" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 -250) "/>
	<circle id="circle__20188201834219155775596" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 -250) "/>
	<circle id="circle__20188201834219155726305" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 -250) "/>
	<circle id="circle__20188201834219155360709" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 -250) "/>
	<circle id="circle__20188201834219155480170" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 -250) "/>
	<circle id="circle__20188201834219155681370" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 -250) "/>
	<circle id="circle__20188201834219155967708" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 -150) "/>
	<circle id="circle__20188201834219165828288" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 -150) "/>
	<circle id="circle__20188201834219165844738" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 -150) "/>
	<circle id="circle__20188201834219165886710" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 -150) "/>
	<circle id="circle__20188201834219165156909" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 -150) "/>
	<circle id="circle__20188201834219165487001" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 -150) "/>
	<circle id="circle__20188201834219165318000" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 -150) "/>
	<circle id="circle__20188201834219165310230" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 -150) "/>
	<circle id="circle__20188201834219165622172" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 -150) "/>
	<circle id="circle__2018820183421916566391" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 -150) "/>
	<circle id="circle__20188201834219165258858" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 -150) "/>
	<circle id="circle__20188201834219165423840" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 -150) "/>
	<circle id="circle__20188201834219165564060" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 -50) "/>
	<circle id="circle__20188201834219165448563" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 -50) "/>
	<circle id="circle__2018820183421916571371" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 -50) "/>
	<circle id="circle__2018820183421917567350" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 -50) "/>
	<circle id="circle__20188201834219175673356" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 -50) "/>
	<circle id="circle__20188201834219175730426" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 -50) "/>
	<circle id="circle__20188201834219175476680" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 -50) "/>
	<circle id="circle__20188201834219175187156" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 -50) "/>
	<circle id="circle__2018820183421917572216" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 -50) "/>
	<circle id="circle__20188201834219175349254" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 -50) "/>
	<circle id="circle__20188201834219175609104" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 -50) "/>
	<circle id="circle__20188201834219175681145" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 -50) "/>
	<circle id="circle__20188201834219175997649" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 50) "/>
	<circle id="circle__20188201834219185101565" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 50) "/>
	<circle id="circle__2018820183421918542664" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 50) "/>
	<circle id="circle__20188201834219185221278" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 50) "/>
	<circle id="circle__20188201834219185795627" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 50) "/>
	<circle id="circle__20188201834219185937805" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 50) "/>
	<circle id="circle__20188201834219185596700" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 50) "/>
	<circle id="circle__20188201834219195795930" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 50) "/>
	<circle id="circle__20188201834219195869569" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 50) "/>
	<circle id="circle__20188201834219195399808" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 50) "/>
	<circle id="circle__20188201834219195612627" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 50) "/>
	<circle id="circle__20188201834219195576728" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 50) "/>
	<circle id="circle__20188201834219195716148" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 150) "/>
	<circle id="circle__20188201834219195968084" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 150) "/>
	<circle id="circle__20188201834219195671798" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 150) "/>
	<circle id="circle__20188201834219195243636" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 150) "/>
	<circle id="circle__20188201834219195454813" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 150) "/>
	<circle id="circle__20188201834219195167396" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 150) "/>
	<circle id="circle__20188201834219195820721" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 150) "/>
	<circle id="circle__2018820183421919511471" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 150) "/>
	<circle id="circle__20188201834219205176448" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 150) "/>
	<circle id="circle__20188201834219205836407" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 150) "/>
	<circle id="circle__20188201834219205349405" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 150) "/>
	<circle id="circle__20188201834219205312574" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 150) "/>
	<circle id="circle__20188201834219205891236" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 250) "/>
	<circle id="circle__20188201834219205220229" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 250) "/>
	<circle id="circle__20188201834219205743361" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 250) "/>
	<circle id="circle__20188201834219205680999" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 250) "/>
	<circle id="circle__20188201834219205440306" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 250) "/>
	<circle id="circle__2018820183421921548252" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 250) "/>
	<circle id="circle__20188201834219215451499" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 250) "/>
	<circle id="circle__2018820183421921581341" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 250) "/>
	<circle id="circle__20188201834219215435565" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 250) "/>
	<circle id="circle__20188201834219215940990" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 250) "/>
	<circle id="circle__20188201834219215293466" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 250) "/>
	<circle id="circle__20188201834219215421124" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 250) "/>
	<circle id="circle__20188201834219225754435" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 350) "/>
	<circle id="circle__20188201834219225741811" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 350) "/>
	<circle id="circle__20188201834219225517888" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 350) "/>
	<circle id="circle__20188201834219225457464" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 350) "/>
	<circle id="circle__20188201834219225929716" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 350) "/>
	<circle id="circle__20188201834219225975682" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 350) "/>
	<circle id="circle__20188201834219225432862" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 350) "/>
	<circle id="circle__20188201834219235553536" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 350) "/>
	<circle id="circle__20188201834219235918341" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 350) "/>
	<circle id="circle__20188201834219235357080" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 350) "/>
	<circle id="circle__20188201834219235441126" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 350) "/>
	<circle id="circle__2018820183421923518233" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 350) "/>
	<circle id="circle__20188201834219235293037" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 450) "/>
	<circle id="circle__20188201834219235248749" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 450) "/>
	<circle id="circle__20188201834219235371681" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 450) "/>
	<circle id="circle__20188201834219235442804" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 450) "/>
	<circle id="circle__20188201834219235700686" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 450) "/>
	<circle id="circle__2018820183421923557211" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 450) "/>
	<circle id="circle__20188201834219235328570" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 450) "/>
	<circle id="circle__20188201834219235380194" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 450) "/>
	<circle id="circle__20188201834219235592915" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 450) "/>
	<circle id="circle__20188201834219235794059" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 450) "/>
	<circle id="circle__20188201834219245827487" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 450) "/>
	<circle id="circle__20188201834219245840414" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 450) "/>
	<circle id="circle__20188201834219245838047" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-550 550) "/>
	<circle id="circle__20188201834219245395361" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-450 550) "/>
	<circle id="circle__20188201834219245200483" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-350 550) "/>
	<circle id="circle__20188201834219245148957" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-250 550) "/>
	<circle id="circle__20188201834219245499397" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-150 550) "/>
	<circle id="circle__20188201834219245633339" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(-50 550) "/>
	<circle id="circle__2018820183421924569725" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(50 550) "/>
	<circle id="circle__20188201834219255563372" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(150 550) "/>
	<circle id="circle__20188201834219255745836" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(250 550) "/>
	<circle id="circle__20188201834219255456558" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(350 550) "/>
	<circle id="circle__20188201834219255534805" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(450 550) "/>
	<circle id="circle__2018820183421925588723" cx="0" cy="0" r="3.500113639592044" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 0.1;" transform="translate(550 550) "/>
</g>
<linearGradient id="SVGID_3" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="94.96707105719247" y2="114.93912122816303">
<stop offset="0%" style="stop-color:rgb(229,45,39);stop-opacity: 1"/>
<stop offset="100%" style="stop-color:rgb(179,18,23);stop-opacity: 1"/>
</linearGradient>
<path id="curve_all__201882112584117808842" d="M 10 0 L 84.96707105719247 0 Q 94.96707105719247 0 94.96707105719247 10 L 94.96707105719247 104.93912122816303 Q 94.96707105719247 114.93912122816303 84.96707105719247 114.93912122816303 L 10 114.93912122816303 Q 0 114.93912122816303 0 104.93912122816303 L 0 10 Q 0 0 10 0 Z" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: url(#SVGID_3); fill-rule: nonzero; opacity: 1;" transform="translate(871.54 210.19) scale(1.33 1.33) translate(-47.483535528596235, -57.469560614081516) " stroke-linecap="round" />
<path id="curve_lbrb__2018821125945508132187" d="M 0 0 L 83.97088388214911 0 L 83.97088388214911 68.95817893065114 Q 83.97088388214911 78.95817893065114 73.97088388214911 78.95817893065114 L 10 78.95817893065114 Q 0 78.95817893065114 0 68.95817893065114 L 0 0 Z" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 1;" transform="translate(871 227.6) scale(1.43 1.43) translate(-41.985441941074555, -39.47908946532557) " stroke-linecap="round" />
	<g id="itext__2018821130302919373168" transform="translate(870.89 154.04) scale(2.01 2.15)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-13.06" y="-6.78" width="26.11" height="13.56"></rect>
		<text xml:space="preserve" font-family="myriad pro" font-size="12" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-13.06" y="3.77" >DATE</tspan></text>
	</g>
	<g id="itext__20188211312156010543087" transform="translate(873.05 211.35) scale(6.37 6.37)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-6" y="-6.78" width="12" height="13.56"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="12" font-style="normal" font-weight="bold" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-6" y="3.77" >31</tspan></text>
	</g>
	<g id="itext__20188211322155111414363" transform="translate(872.24 262.45) scale(1.33 1.33)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-37.01" y="-6.78" width="74.02" height="13.56"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="12" font-style="normal" font-weight="bold" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(0,0,0); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-37.01" y="3.77" >SEPTEMBER</tspan></text>
	</g>
	<g id="boxtext__20188211229509366705226" transform="translate(357.97 56.52) scale(2.8 2.72)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-115.3" y="-9.04" width="230.6" height="18.08"></rect>
		<text xml:space="preserve" font-family="times new roman" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(7,8,99); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-115.3" y="5.03" style="font-weight: bold; white-space: pre; ">'.stripslashes($g_title).'</tspan></text>
	</g>
	<g id="itext__201882112335498630075" transform="translate(89.59 108.48) scale(1.33 1.33)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-36.79" y="-9.04" width="73.58" height="18.08"></rect>
		<text xml:space="preserve" font-family="georgia" font-size="16" font-style="normal" text-decoration="underline " style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-36.79" y="5.03" >'.$event_type_array[$g_e_type].($date_f_string?' | '.$date_f_string:'').'</tspan></text>
	</g>
	<g id="boxtext__2018821125118788444199" transform="translate(379.91 147.97) scale(1.15 1.15)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-296.87" y="-9.04" width="593.74" height="18.08"></rect>
		<text xml:space="preserve" font-family="arial" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-296.87" y="5.03" style="white-space: pre; ">'.stripslashes($g_e_description).'</tspan></text>
	</g>
	<g id="Copy__20188211343658812918474" transform="translate(481.18 356.19) scale(1.33 1.29)">
		<rect opacity="0" fill="rgb(0,0,0)" x="-325" y="-9.04" width="650" height="18.08"></rect>
		<text xml:space="preserve" font-family="fonts_36" font-size="16" font-style="normal" style="stroke: rgb(0,0,0); stroke-opacity: 0; stroke-width: 1; stroke-dasharray: 0 0; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: rgb(255,255,255); fill-rule: nonzero; opacity: 1; white-space: pre;" ><tspan x="-325" y="5.03" style="white-space: pre; ">SUB TASK DETAILS  : '.$subTaskDetails.'</tspan></text>
	</g>
</svg>

</li>'; 
 }
}

			break;



////////////////////////////////////////Video Gallery//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "14":

			$about_query="SELECT A.title, B.attachment, B.g_type, B.id, B.from_time, B.to_time  FROM  web_video_gallery AS A INNER JOIN web_photo AS B ON A.id=B.ref_id  where A.del = 1 AND B.del=1 AND A.from_date<='$academic_date_time' AND A.to_date>='$academic_date_time' AND B.g_type='video' ORDER BY A.from_date ASC, A.id ASC, B.photo_order ASC";
                        $about_result=mysqli_query($GLOBALS["__CIS_MYSQLI"],$about_query);
                        while(($rows= mysqli_fetch_array($about_result))!=false)
                        {
                            $p_title= $rows[0];
                            $p_image= $rows[1];
                            $g_type= $rows[2];
                            $g_id= $rows[3];
                            $g_ftime= $rows[4];
                            $g_ttime= $rows[5];
                            $dtStEnd='';
                            if($g_ftime && $g_ttime)
                            $dtStEnd='
                            data-videostartat="'.$g_ftime.'"  
                            data-videoendat="'.$g_ttime.'"';
 
                            
                            
                            $p_title=addslashes($p_title);
                             
                            if(trim($p_image))
                            {
                                 $output.=' <li  data-index="gslider-'.$widget_case.'-'.$g_id.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            
                                
                                <div class="tp-caption fullwidth  tp-resizeme tp-videolayer tv_con_'.$widget_case.'" 
			 id="slide-'.trim($p_image).'-layer-2"  
			data-type="video" 
			data-responsive_offset="on"  
			data-videowidth="[\'1366\',  \'960px\', \'640px\', \'360px\']"
data-videoheight="[\'768\',  \'540px\', \'360px\', \'240px\']" 
			data-frames=\'[{"from":"opacity:0;","speed":300,"to":"o:1;","delay":500,"ease":"Power2.easeInOut"},{"delay":"wait","speed":300,"to":"opacity:0;","ease":"nothing"}]\'
 data-ytid="'.trim($p_image).'" data-videoattributes="version=3&enablejsapi=1&html5=1&volume=100&hd=1&wmode=opaque&showinfo=0&rel=0;;origin=https://cis.apdch.edu.in;" data-videorate="1" data-videocontrols="controls" data-videoloop="none"		 
			data-autoplay="on" 
			data-nextslideatend="true" 
			data-volume="100" data-forcerewind="on"
			'.$dtStEnd.'
			style="z-index: 6;"> </div>
			 
                                </li>';
                                
                                 
                            } 



                        }

			break;



////////////////////////////////////////Web Events//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "25":

			$file_web = file_get_contents(ADMIN_PATH.'/tv/web_pages.php', true);
                      $file_config=(array) json_decode($file_web, true);
               
                     foreach($file_config['events'] as $event)
                     {
$g_id++;

$output.='
                            <li data-index="gslider-'.$widget_case.'-'.$g_id.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                            <div  class="tp-caption fullwidth"  data-x="0" 
                             data-y="0" data-frames=\'[{"delay": 500, "speed": 300, "from": "opacity: 0", "to": "opacity: 1"}, {"delay": "wait", "speed": 300, "to": "opacity: 0"}]\' >
                          <div class="widget_container tv_con_'.$widget_case.'">  
                            <div class="tv_title1"> '.stripslashes($event['title']).' </div>
                            <div class="tv_text2">'.stripslashes($event['start'].
                         ($event['type']?' | '.$event['type']:'').
                         ($event['venue']?' | Venue:'.$event['venue']:''))
                         .'</div>
                            <div class="tv_text1">'.stripslashes(str_replace('http://','https://',$event['content'])).'</div>
                             </div> 
                            </div> </li>'; 

 
                    }

			break;



////////////////////////////////////////Youtube Video 1//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "27":

			$g_id=1;
                        $sql_chapter=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT attachment FROM  tv_video_tb WHERE del=1 AND id="'.$g_id.'"')); 
                        $p_image= $sql_chapter[0];
                        
                        if(trim($p_image))
                            {
                                 $output.=' <li data-index="gslider-'.$widget_case.'-'.$g_id.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                                <div class="tp-caption fullwidth  tp-resizeme tp-videolayer  tv_con_'.$widget_case.'" 
                        			 id="slide-'.trim($p_image).'-layer-2"  
                        			data-type="video" 
                        			data-responsive_offset="on"  
                        			data-videowidth="[\'1366\',  \'960px\', \'640px\', \'360px\']"
                                    data-videoheight="[\'768\',  \'540px\', \'360px\', \'240px\']" 
                        			data-frames=\'[{"from":"opacity:0;","speed":300,"to":"o:1;","delay":500,"ease":"Power2.easeInOut"},{"delay":"wait","speed":300,"to":"opacity:0;","ease":"nothing"}]\'
                                     data-ytid="'.trim($p_image).'" data-videoattributes="version=3&enablejsapi=1&html5=1&volume=100&hd=1&wmode=opaque&showinfo=0&rel=0;;origin=https://cis.apdch.edu.in;" data-videorate="1" data-videocontrols="controls" data-videoloop="none"		 
                        			data-autoplay="on" 
                        			data-nextslideatend="true" 
                        			data-volume="100" data-forcerewind="on" 
                        			style="z-index: 6;"> </div>
                        	   </li>'; 
                                $li_counter++;
                            }

			break;



////////////////////////////////////////Youtube Video 2//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "28":

			$g_id=2;
                        $sql_chapter=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT attachment FROM  tv_video_tb WHERE del=1 AND id="'.$g_id.'"')); 
                        $p_image= $sql_chapter[0];
                        
                        if(trim($p_image))
                            {
                                 $output.=' <li data-index="gslider-'.$widget_case.'-'.$g_id.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                                <div class="tp-caption fullwidth  tp-resizeme tp-videolayer  tv_con_'.$widget_case.'" 
                        			 id="slide-'.trim($p_image).'-layer-2"  
                        			data-type="video" 
                        			data-responsive_offset="on"  
                        			data-videowidth="[\'1366\',  \'960px\', \'640px\', \'360px\']"
                                    data-videoheight="[\'768\',  \'540px\', \'360px\', \'240px\']" 
                        			data-frames=\'[{"from":"opacity:0;","speed":300,"to":"o:1;","delay":500,"ease":"Power2.easeInOut"},{"delay":"wait","speed":300,"to":"opacity:0;","ease":"nothing"}]\'
                                     data-ytid="'.trim($p_image).'" data-videoattributes="version=3&enablejsapi=1&html5=1&volume=100&hd=1&wmode=opaque&showinfo=0&rel=0;;origin=https://cis.apdch.edu.in;" data-videorate="1" data-videocontrols="controls" data-videoloop="none"		 
                        			data-autoplay="on" 
                        			data-nextslideatend="true" 
                        			data-volume="100" data-forcerewind="on" 
                        			style="z-index: 6;"> </div>
                        	   </li>'; 
                                $li_counter++;
                            }

			break;



////////////////////////////////////////Youtube Video 3//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "29":

			$g_id=3;
                        $sql_chapter=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT attachment FROM  tv_video_tb WHERE del=1 AND id="'.$g_id.'"')); 
                        $p_image= $sql_chapter[0];
                        
                        if(trim($p_image))
                            {
                                 $output.=' <li data-index="gslider-'.$widget_case.'-'.$g_id.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                                <div class="tp-caption fullwidth  tp-resizeme tp-videolayer  tv_con_'.$widget_case.'" 
                        			 id="slide-'.trim($p_image).'-layer-2"  
                        			data-type="video" 
                        			data-responsive_offset="on"  
                        			data-videowidth="[\'1366\',  \'960px\', \'640px\', \'360px\']"
                                    data-videoheight="[\'768\',  \'540px\', \'360px\', \'240px\']" 
                        			data-frames=\'[{"from":"opacity:0;","speed":300,"to":"o:1;","delay":500,"ease":"Power2.easeInOut"},{"delay":"wait","speed":300,"to":"opacity:0;","ease":"nothing"}]\'
                                     data-ytid="'.trim($p_image).'" data-videoattributes="version=3&enablejsapi=1&html5=1&volume=100&hd=1&wmode=opaque&showinfo=0&rel=0;;origin=https://cis.apdch.edu.in;" data-videorate="1" data-videocontrols="controls" data-videoloop="none"		 
                        			data-autoplay="on" 
                        			data-nextslideatend="true" 
                        			data-volume="100" data-forcerewind="on" 
                        			style="z-index: 6;"> </div>
                        	   </li>'; 
                                $li_counter++;
                            }

			break;



////////////////////////////////////////Youtube Video 4//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "30":

			$g_id=4;
                        $sql_chapter=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"],'SELECT attachment FROM  tv_video_tb WHERE del=1 AND id="'.$g_id.'"')); 
                        $p_image= $sql_chapter[0];
                        
                        if(trim($p_image))
                            {
                                 $output.=' <li data-index="gslider-'.$widget_case.'-'.$g_id.'" '.$other_input['effect'].$other_input['delay'].' >
                            '.$bg_image.'
                                <div class="tp-caption fullwidth  tp-resizeme tp-videolayer  tv_con_'.$widget_case.'" 
                        			 id="slide-'.trim($p_image).'-layer-2"  
                        			data-type="video" 
                        			data-responsive_offset="on"  
                        			data-videowidth="[\'1366\',  \'960px\', \'640px\', \'360px\']"
                                    data-videoheight="[\'768\',  \'540px\', \'360px\', \'240px\']" 
                        			data-frames=\'[{"from":"opacity:0;","speed":300,"to":"o:1;","delay":500,"ease":"Power2.easeInOut"},{"delay":"wait","speed":300,"to":"opacity:0;","ease":"nothing"}]\'
                                     data-ytid="'.trim($p_image).'" data-videoattributes="version=3&enablejsapi=1&html5=1&volume=100&hd=1&wmode=opaque&showinfo=0&rel=0;;origin=https://cis.apdch.edu.in;" data-videorate="1" data-videocontrols="controls" data-videoloop="none"		 
                        			data-autoplay="on" 
                        			data-nextslideatend="true" 
                        			data-volume="100" data-forcerewind="on" 
                        			style="z-index: 6;"> </div>
                        	   </li>'; 
                                $li_counter++;
                            }

			break;


}
return $output;
}