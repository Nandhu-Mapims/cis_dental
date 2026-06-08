<?
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
date_default_timezone_set('Asia/Kolkata');
if($_SERVER['REQUEST_METHOD']=='GET')
{
$academic_year_ref=$_GET['academic_year'];
$course_name_ref=$_GET['course_name'];
$list_text=$_GET['list_text'];
$flag=$_GET['flag'];
$report_title=$_GET['report_title'];
$s_no=$_GET['s_no'];
$header=$_GET['header'];
$search_by=$_GET['search_by'];
$current_date=date('Y-m-d');

//echo $academic_year_ref.'-'.$course_name_ref.'-'.$list_text.'-'.$flag;
if($flag==1)
{
$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
$academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
$academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year'];

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

/** Include PHPExcel */
require_once 'assets/excel/PHPExcel.php';


$objPHPExcel = new PHPExcel();

$objPHPExcel->getProperties()->setCreator($a_username)
							 ->setLastModifiedBy($a_username)
							 ->setTitle("Student Details")
							 ->setSubject("Student Details")
							 ->setDescription("Student Details.")
							 ->setKeywords("Student Details")
							 ->setCategory("Student Details");



$course_name_ref_temp=explode("---",$course_name_ref);
$bcid='';
if($course_name_ref_temp[0]!="All" && $course_name_ref_temp[1]=="All")
{
 $sql_section="SELECT * FROM basic_setup_course_tb WHERE  del=1 AND course_name='".$course_name_ref_temp[0]."' ORDER BY c_order ASC";
 $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
 $c_id_ref='';
 while(($row_section=mysqli_fetch_array($result_section))!=false)
 {
    $c_id=$row_section['id'];
	 $c_id_ref.=" A.course_id='$c_id' OR";

 }
 if($c_id_ref)
 {
  $c_id_ref=substr($c_id_ref,0,-2);
  $academic_year_search.=" AND ($c_id_ref ) ";

 }
}
else if($course_name_ref_temp[1]!="All")
{
$search_label_1.=$course_name_ref_temp[1]." - ";
$academic_year_search.=" AND A.course_id='".$course_name_ref_temp[1]."' ";
$bcid=$course_name_ref_temp[1];
}

if($search_by=='year')
{
     if($academic_year_ref!='All___')
     {
        if($academic_year_ref=='All___regular'){
            $academic_year_search.=" AND B.academic_batch='regular' ";
            $academic_year_label="All year (Regular)";
        } 
        else if($academic_year_ref=='All___additional'){
            $academic_year_search.=" AND B.academic_batch='additional' "; 
            $academic_year_label="All year (Additional)";
        }  
        else{
            
            $academic_year_split=explode('___',$academic_year_ref);
            $academic_year_search.=" AND B.current_year='$academic_year_split[0]' AND  B.academic_batch='$academic_year_split[1]' ";
            $academic_year_label=$academic_year_split[0]." Year (".ucwords($academic_year_split[1]).")";
        }
        
     }
     else
     {
     $academic_year_label="";
     }
}
else
{
     if($academic_year_ref!='All')
     {
          $academic_year_search.=" AND A.academic_year ='$academic_year_ref' ";
          $academic_year_label=$academic_year_ref;
     }
     else
     {
          $academic_year_label="";
     }
}


if($course_name_ref_temp[0]=="All" && $course_name_ref_temp[1]=="All")
{
$academic_course_name_label="All Courses";
}
if($course_name_ref_temp[0]!="All" && $course_name_ref_temp[1]=="All")
{
$academic_course_name_label="ALL ".$course_name_ref_temp[0];
}
else if($course_name_ref_temp[0]=="All" && $course_name_ref_temp[1]!="All")
{
$sql_course='SELECT degree_name, department_name FROM basic_setup_course_tb WHERE id="'.$course_name_ref_temp[1].'" ';
$result_course=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_course);
$row_course=mysqli_fetch_array($result_course);
$bs_degree_name=$row_course['degree_name'];
$bs_department_name=$row_course['department_name'];
$academic_course_name_label=$bs_degree_name." ".$bs_department_name;
}

else if($course_name_ref_temp[0]!="All" && $course_name_ref_temp[1]!="All")
{
$sql_course='SELECT degree_name, department_name FROM basic_setup_course_tb WHERE id="'.$course_name_ref_temp[1].'" ';
$result_course=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_course);
$row_course=mysqli_fetch_array($result_course);
$bs_degree_name=$row_course['degree_name'];
$bs_department_name=$row_course['department_name'];
$academic_course_name_label=$bs_degree_name.(trim($bs_department_name)?" - ".stripslashes($bs_department_name):"");
}



$list_text_temp=explode(',',$list_text);
$rowno=1;
$colno='A';
if($s_no==1)
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell, 'S.No.');
$colno++;
}
$marksheet_flag=0;
for($l=0;$l<sizeof($list_text_temp);$l++)
{
if($list_text_temp[$l]=="Personal Identification")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell, 'Personal Identification1');
$colno++;
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell, 'Personal Identification2');
$colno++;
}
else if($list_text_temp[$l]=="Releaving Info")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell, 'Releaving Info');
$colno++;
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell, 'R.Year');
$colno++;
}
else if (strpos($list_text_temp[$l], 'CR_') != false)
{
$classes=explode("_",$list_text_temp[$l]);
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell, $classes[2]);
$colno++;

}
else if($list_text_temp[$l]=="Mark Sheet")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell, 'Class/Program');
$colno++;
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell, 'Board/Univ.');
$colno++;
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell, 'Regsiter No');
$colno++;
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell, 'Passed Out');
$colno++;
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell, 'Serial No');
$colno++;
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell, 'Issued Date');
$colno++;
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell, 'Marks %');
$colno++;

$marksheet_flag=1;
}
else if(trim($list_text_temp[$l])!="")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,$list_text_temp[$l]);
$colno++;
}
}
$order_by_label='';
$course_name_array=array();
$course_academic_string='';
$sql_order="SELECT * FROM basic_setup_course_tb WHERE  del=1  ORDER BY c_order ASC";
 $result_order=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_order);
 while(($row_order=mysqli_fetch_array($result_order))!=false)
 {
    $c_id=$row_order['id'];
    $c_name=$row_order['course_name'];
    $order_by_label.=" '$c_id',";
    $course_name_array[$c_id]=$c_name;
     if($academic_year_array[$c_name]['additional'])
    $course_academic_string.=" (A.course_id='$c_id' AND ((B.academic_year='".$academic_year_array[$c_name]['regular']."'AND B.academic_batch='regular') OR (B.academic_year='".$academic_year_array[$c_name]['additional']."'AND B.academic_batch='additional'))) OR";
     else
    $course_academic_string.=" (A.course_id='$c_id' AND B.academic_year='".$academic_year_array[$c_name]['regular']."' AND B.academic_batch='regular') OR";
 }
 if($order_by_label)
 {
  $order_by_label=substr($order_by_label,0,-1);
  $order_by_label=" Field(A.course_id,$order_by_label ) ";
  $course_academic_string=" AND (".substr($course_academic_string,0,-2).") ";
 }
//if($search_by=='year' && $academic_year_ref!='All' && $academic_year_label )
//$academic_year_label=convertNYear($academic_year_ref,$academic_year_array[$course_name_array[$bcid]]);


if($order_by_label=='')
$order_by_label.=' A.academic_year DESC, A.register_no ASC';
else
$order_by_label.=', A.academic_year DESC, A.register_no ASC';

$sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  master_setup WHERE del!=0 ORDER BY category_order ASC');
$category_list=array();
while(($row_section=mysqli_fetch_array($sql_section))!=false)
{
$s_id=$row_section['id'];
$category_name=$row_section['category_name'];
$category_sname=$row_section['category_sname'];
$category_list[$s_id]=stripslashes($category_name);
}

$discontinued=$_GET['discontinued'];
$discontinued_text='';
if($discontinued=='Regular')
$discontinued_text=" AND (A.releaving_date='0000-00-00' OR A.releaving_date>=DATE(NOW())) ";
if($discontinued=='Discontinue')
$discontinued_text=" AND (A.releaving_date!='0000-00-00' AND A.releaving_date<DATE(NOW())) ";


if($search_by=='year')
{
     $sql_stu="SELECT A.id, A.admission_no, A.admission_date, A.academic_year, A.admission_source, A.course_id, A.uregister_no, A.bregister_no, A.register_no, A.student_name, A.student_initial, A.father_name, A.father_occupation, A.father_income, A.mother_name, A.mother_occupation, A.mother_income, A.student_gender, A.student_dob, A.student_bg, A.student_religion, A.student_caste, A.student_community, A.student_nationality, A.door_no, A.street, A.post, A.taluk, A.district, A.state, A.pincode, A.mobile_no, A.contact_no, A.father_mobile_1, A.institution_email, A.personal_email, A.comm_address, A.guardian_name, A.guardian_no, A.guardian_email, A.guardian_address, A.guardian_city, A.first_graduate, A.student_photo, A.scholar_ship, A.caste_scholar_ship, A.application_no, A.father_title, A.mother_title, A.donate_blood, A.staying_with, A.guardian_relation, A.guardian_pincode, A.mother_mobile, A.father_email, A.c_door_no, A.c_street, A.c_post, A.c_taluk, A.c_district, A.c_state, A.c_pincode, A.releaving_date, A.releaving_info, A.releaving_year, A.persional_identification, A.persional_identification_1, A.tc_apply_date, A.tc_issue_date, A.tc_number, A.tf_receipt_date, A.tf_receipt_no, A.tf_amount, A.ar_number, A.ar_rank,A.sms_mobile,A.emis_no,A.umis_no,A.aadhar_no  FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id AND A.course_id=B.course_id AND A.register_no=B.register_no WHERE A.del=1 AND B.del=1 $academic_year_search $discontinued_text $course_academic_string ORDER BY $order_by_label";
}
else {
     $sql_stu="SELECT A.id, A.admission_no, A.admission_date, A.academic_year, A.admission_source, A.course_id, A.uregister_no, A.bregister_no, A.register_no, A.student_name, A.student_initial, A.father_name, A.father_occupation, A.father_income, A.mother_name, A.mother_occupation, A.mother_income, A.student_gender, A.student_dob, A.student_bg, A.student_religion, A.student_caste, A.student_community, A.student_nationality, A.door_no, A.street, A.post, A.taluk, A.district, A.state, A.pincode, A.mobile_no, A.contact_no, A.father_mobile_1, A.institution_email, A.personal_email, A.comm_address, A.guardian_name, A.guardian_no, A.guardian_email, A.guardian_address, A.guardian_city, A.first_graduate, A.student_photo, A.scholar_ship, A.caste_scholar_ship, A.application_no, A.father_title, A.mother_title, A.donate_blood, A.staying_with, A.guardian_relation, A.guardian_pincode, A.mother_mobile, A.father_email, A.c_door_no, A.c_street, A.c_post, A.c_taluk, A.c_district, A.c_state, A.c_pincode, A.releaving_date, A.releaving_info, A.releaving_year, A.persional_identification, A.persional_identification_1, A.tc_apply_date, A.tc_issue_date, A.tc_number, A.tf_receipt_date, A.tf_receipt_no, A.tf_amount, A.ar_number, A.ar_rank,A.sms_mobile,A.emis_no,A.umis_no,A.aadhar_no   FROM student_profile_tb AS A WHERE A.del=1 $academic_year_search $discontinued_text ORDER BY $order_by_label";
}


//echo $sql_stu;
//exit;
$result_stu=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_stu);
$counter=1;
while(($row_stu=mysqli_fetch_array($result_stu))!=false)
{
	 $u_sid=$row_stu['id'];
  $u_admission_no=$row_stu['admission_no'];
  $u_admission_date=$row_stu['admission_date'];
  $u_academic_year=$row_stu['academic_year'];
  $u_admission_source=$row_stu['admission_source'];
  $u_course_id=$row_stu['course_id'];
  $u_uregister_no=$row_stu['uregister_no'];
  $u_bregister_no=$row_stu['bregister_no'];
  $u_register_no=$row_stu['register_no'];
  $u_student_name=$row_stu['student_name'];
  $u_student_initial=$row_stu['student_initial'];
  $u_father_name=$row_stu['father_name'];
  $u_father_occupation=$row_stu['father_occupation'];
  $u_father_income=$row_stu['father_income'];
  $u_mother_name=$row_stu['mother_name'];
  $u_mother_occupation=$row_stu['mother_occupation'];
  $u_mother_income=$row_stu['mother_income'];
  $u_student_gender=$row_stu['student_gender'];
  $u_student_dob=$row_stu['student_dob'];
  $u_student_bg=$row_stu['student_bg'];
  $u_student_religion=$row_stu['student_religion'];
  $u_student_caste=$row_stu['student_caste'];
  $u_student_community=$row_stu['student_community'];
  $u_student_nationality=$row_stu['student_nationality'];
  $u_door_no=$row_stu['door_no'];
  $u_street=$row_stu['street'];
  $u_post=$row_stu['post'];
  $u_taluk=$row_stu['taluk'];
  $u_district=$row_stu['district'];
  $u_state=$row_stu['state'];
  $u_pincode=$row_stu['pincode'];
  $u_mobile_no=$row_stu['mobile_no'];
  $u_contact_no=$row_stu['contact_no'];
  $u_father_mobile_1=$row_stu['father_mobile_1'];
  $u_institution_email=$row_stu['institution_email'];
  $u_personal_email=$row_stu['personal_email'];
  $u_comm_address=$row_stu['comm_address'];
  $u_guardian_name=$row_stu['guardian_name'];
  $u_guardian_no=$row_stu['guardian_no'];
  $u_guardian_email=$row_stu['guardian_email'];
  $u_guardian_address=$row_stu['guardian_address'];
  $u_guardian_city=$row_stu['guardian_city'];
  $u_first_graduate=$row_stu['first_graduate'];
  $u_student_photo =$row_stu['student_photo'];

 $u_scholar_ship=$row_stu['scholar_ship'];
 $u_caste_scholar_ship=$row_stu['caste_scholar_ship'];
 $aadhar_no=$row_stu['aadhar_no'];
 

  $u_application_no=$row_stu['application_no'];
  $u_father_title=$row_stu['father_title'];
  $u_mother_title=$row_stu['mother_title'];
  $u_donate_blood=$row_stu['donate_blood'];
  $u_staying_with=$row_stu['staying_with'];
  $u_guardian_relation=$row_stu['guardian_relation'];
  $u_guardian_pincode=$row_stu['guardian_pincode'];
  $u_mother_mobile=$row_stu['mother_mobile'];
  $u_father_email=$row_stu['father_email'];
  $u_sms_mobile=$row_stu['sms_mobile'];

  $u_c_door_no=$row_stu['c_door_no'];
  $u_c_street=$row_stu['c_street'];
  $u_c_post=$row_stu['c_post'];
  $u_c_taluk=$row_stu['c_taluk'];
  $u_c_district=$row_stu['c_district'];
  $u_c_state=$row_stu['c_state'];
  $u_c_pincode=$row_stu['c_pincode'];


  $releaving_date=$row_stu['releaving_date'];
  $releaving_info=$row_stu['releaving_info'];
  $releaving_year=$row_stu['releaving_year'];
  $persional_identification=$row_stu['persional_identification'];
  $persional_identification_1=$row_stu['persional_identification_1'];
  $student_character=$row_stu['student_character'];
  $tc_apply_date=$row_stu['tc_apply_date'];
  $tc_issue_date=$row_stu['tc_issue_date'];
  $tc_number=$row_stu['tc_number'];  
  $tf_receipt_date=$row_stu['tf_receipt_date'];
  $tf_receipt_no=$row_stu['tf_receipt_no'];
  $tf_amount=$row_stu['tf_amount']; 
  $ar_number=$row_stu['ar_number'];
  $ar_rank=$row_stu['ar_rank'];
  
 if($u_student_dob  && $u_student_dob!='0000-00-00')
  $u_student_dob=date('d-m-Y',strtotime($u_student_dob));
  else
  $u_student_dob='';

  if($u_admission_date  && $u_admission_date!='0000-00-00')
  $u_admission_date=date('d-m-Y',strtotime($u_admission_date));
  else
  $u_admission_date='';

  if($tf_receipt_date  && $tf_receipt_date!='0000-00-00')
  $tf_receipt_date=date('d-m-Y',strtotime($tf_receipt_date));
  else
  $tf_receipt_date='';

 $u_sid=stripslashes($u_sid);
  $u_admission_no=stripslashes($u_admission_no);
  $u_academic_year=stripslashes($u_academic_year);
  $u_admission_source=stripslashes($u_admission_source);
  $u_course_id=stripslashes($u_course_id);
  $u_uregister_no=stripslashes($u_uregister_no);
  $u_bregister_no=stripslashes($u_bregister_no);
  $u_register_no=stripslashes($u_register_no);
  $u_student_title=stripslashes($u_student_title);
  $u_student_name=stripslashes($u_student_name);
  $u_student_initial=stripslashes($u_student_initial);
  $u_father_name=stripslashes($u_father_name);
  $u_father_occupation=stripslashes($u_father_occupation);
  $u_father_income=stripslashes($u_father_income);
  $u_mother_name=stripslashes($u_mother_name);
  $u_mother_occupation=stripslashes($u_mother_occupation);
  $u_mother_income=stripslashes($u_mother_income);
  $u_student_gender=stripslashes($u_student_gender);
  $u_student_bg=stripslashes($u_student_bg);
  $u_student_religion=stripslashes($u_student_religion);
  $u_student_caste=stripslashes($u_student_caste);
  $u_student_community=stripslashes($u_student_community);
  $u_student_nationality=stripslashes($u_student_nationality);
  $u_door_no=stripslashes($u_door_no);
  $u_street=stripslashes($u_street);
  $u_post=stripslashes($u_post);
  $u_taluk=stripslashes($u_taluk);
  $u_district=stripslashes($u_district);
  $u_state=stripslashes($u_state);
  $u_pincode=stripslashes($u_pincode);
  $u_mobile_no=stripslashes($u_mobile_no);
  $u_contact_no=stripslashes($u_contact_no);
  $u_father_mobile_1=stripslashes($u_father_mobile_1);
  $u_institution_email=stripslashes($u_institution_email);
  $u_personal_email=stripslashes($u_personal_email);
  $u_guardian_name=stripslashes($u_guardian_name);
  $u_guardian_no=stripslashes($u_guardian_no);
  $u_guardian_email=stripslashes($u_guardian_email);
  $u_guardian_address=stripslashes($u_guardian_address);
  $u_guardian_city=stripslashes($u_guardian_city);
  $u_first_graduate=stripslashes($u_first_graduate);
  $u_student_photo=stripslashes($u_student_photo);
  $u_scholar_ship=stripslashes($u_scholar_ship);


  $u_c_door_no=stripslashes($u_c_door_no);
  $u_c_street=stripslashes($u_c_street);
  $u_c_post=stripslashes($u_c_post);
  $u_c_taluk=stripslashes($u_c_taluk);
  $u_c_district=stripslashes($u_c_district);
  $u_c_state=stripslashes($u_c_state);
  $u_c_pincode=stripslashes($u_c_pincode);

  $u_application_no=stripslashes($u_application_no);
  $u_father_title=stripslashes($u_father_title);
  $u_mother_title=stripslashes($u_mother_title);
  $u_donate_blood=stripslashes($u_donate_blood);
  $u_staying_with=stripslashes($u_staying_with);
  $u_guardian_relation=stripslashes($u_guardian_relation);
  $u_guardian_pincode=stripslashes($u_guardian_pincode);
  $u_mother_mobile=stripslashes($u_mother_mobile);
  $u_father_email=stripslashes($u_father_email);
   $u_sms_mobile=stripslashes($u_sms_mobile);
 $persional_identification=stripslashes($persional_identification);
  $persional_identification_1=stripslashes($persional_identification_1);
  $tf_receipt_no=stripslashes($tf_receipt_no);
  $tf_amount=stripslashes($tf_amount);
  $ar_number=stripslashes($ar_number);
  $ar_rank=stripslashes($ar_rank);
  
  $u_emis_no=$row_stu['emis_no'];
  $u_umis_no=$row_stu['umis_no'];

  $u_current_year=$u_academic_type='';
  $u_course_name=$course_name_array[$u_course_id];
  if($u_sid)
  {
  $acyear=$academic_year_array[$u_course_name];
      
  if($acyear['regular'] && $acyear['additional']) 
  {
    $a_search_str=" AND  ((academic_year='".$acyear['regular']."' AND  academic_batch='regular') OR (academic_year='".$acyear['additional']."' AND  academic_batch='additional'))"; 
  } 
  else
  {
    $a_search_str=" AND academic_year='".$acyear['regular']."' AND  academic_batch='regular' "; 
  }
      
      
  

  $sql_section='SELECT * FROM student_academic_tb WHERE s_id="'.$u_sid.'" '.$a_search_str.' ORDER BY academic_year DESC, academic_batch DESC';
  $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
  $row_section=mysqli_fetch_array($result_section);
  $u_current_year=$row_section['current_year'];
  $u_academic_type=$row_section['academic_type'];
  $u_student_boarding=$row_section['student_boarding']; 
  $u_student_transport=$row_section['student_transport'];
  $u_student_activity_temp =$row_section['student_activity'];
  $u_cacademic_year=$row_section['academic_year'];
  $u_academic_batch=$row_section['academic_batch'];

  $u_student_boarding=stripslashes($u_student_boarding); 
  $u_student_transport=stripslashes($u_student_transport);
  $u_student_activity=explode(',', $u_student_activity_temp);
  }

$row_span='';
if($marksheet_flag==1)
{
  $sql_hse='SELECT * FROM student_certificate WHERE s_id="'.$u_sid.'"  AND  del=1 ORDER BY FIELD(course_name , "X","XII","U.G","P.G","Other"), id ASC';
  $result_hse=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_hse);
  if(mysqli_num_rows($result_hse)>1)
  $row_span=' rowspan="'.mysqli_num_rows($result_hse).'" ';
}

$rowno++;
$colno='A';

if($s_no==1)
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,$counter);
$colno++;
}


$list_text_temp=explode(',',$list_text);
for($l=0;$l<sizeof($list_text_temp);$l++)
{
if($l>0)
$border_left_class='';

if($list_text_temp[$l]=="Application No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_application_no));
$colno++;
}
else if($list_text_temp[$l]=="Admission No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_admission_no));
$colno++;
}

else if($list_text_temp[$l]=="Admission Date")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_admission_date));
$colno++;
}
else if($list_text_temp[$l]=="Source")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,$category_list[$u_admission_source]);
$colno++;
}
else if($list_text_temp[$l]=="Batch")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_academic_year));
$colno++;
}
else if($list_text_temp[$l]=="TF Receipt Date")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($tf_receipt_date));
$colno++;
}
else if($list_text_temp[$l]=="TF Recipt No.")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($tf_receipt_no));
$colno++;
}
else if($list_text_temp[$l]=="TF Amount")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($tf_amount));
$colno++;
}
else if($list_text_temp[$l]=="AR Number")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($ar_number));
$colno++;
}
else if($list_text_temp[$l]=="Rank")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($ar_rank));
$colno++;
}
else if($list_text_temp[$l]=="Academic Year")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_cacademic_year).($u_academic_batch=="additional"?" (Additional)":""));
$colno++;
}
else if($list_text_temp[$l]=="Year")
{
$sql_course='SELECT degree_name, department_name FROM basic_setup_course_tb WHERE id="'.$u_course_id.'" ';
$result_course=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_course);
$row_course=mysqli_fetch_array($result_course);
$bs_degree_name=$row_course['degree_name'];
$bs_department_name=$row_course['department_name'];

if($u_current_year)
$u_current_year=convertNYear($u_current_year,$u_course_name).' - '.$bs_degree_name.($u_academic_type?' ('.$u_academic_type.')':'');

$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_current_year));
$colno++;

}
else if($list_text_temp[$l]=="Course")
{
$sql_course='SELECT degree_name, department_name FROM basic_setup_course_tb WHERE id="'.$u_course_id.'" ';
$result_course=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_course);
$row_course=mysqli_fetch_array($result_course);
$bs_degree_name=$row_course['degree_name'];
$bs_department_name=$row_course['department_name'];
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($bs_degree_name).(trim($bs_department_name)?" - ".stripslashes($bs_department_name):""));
$colno++;
}
else if($list_text_temp[$l]=="Hostel")
{
$room_query="SELECT A.room_id, C.block_id FROM hostel_rooms_tb AS A INNER JOIN  student_hostel_tb AS B ON A.id=B.room_no INNER JOIN hostel_blocks_tb AS C ON B.block_no=C.id 
where  A.del =1 AND B.del =1 AND C.del =1 AND B.s_id='$u_sid'  AND (B.to_month>='$current_date' OR B.to_month='0000-00-00') " ;
$room_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $room_query);
$room_rows = mysqli_fetch_array($room_result);
$room_id = $room_rows[0];
$block_id = $room_rows[1];

$hostel_str='';
if($room_id)
$hostel_str='Yes (Block: '.$block_id.', Room: '.$room_id.')';

$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($hostel_str));
$colno++;
}else if (strpos($list_text_temp[$l], 'CR_') != false)
{
$classes=explode("_",$list_text_temp[$l]);
$room_query="SELECT * FROM  student_attachment_tb WHERE del=1 AND attach_id='$classes[1]'  AND  s_id='$u_sid'" ;
$room_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $room_query);
$room_rows = mysqli_fetch_array($room_result);
$attach_no=$room_rows['attach_no'];

$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($attach_no));
$colno++;
}
else if($list_text_temp[$l]=="Roll No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_register_no));
$colno++;
}
else if($list_text_temp[$l]=="Register No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_uregister_no));
$colno++;
}
else if($list_text_temp[$l]=="Biometric R.No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_bregister_no));
$colno++;
}
else if($list_text_temp[$l]=="Scholarship")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,($u_scholar_ship==1?"Yes".($u_caste_scholar_ship?" (".strtoupper($u_caste_scholar_ship).")":""):""));
$colno++;
}
else if($list_text_temp[$l]=="First Graduate")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,($u_first_graduate==1?"Yes":""));
$colno++;
}
else if($list_text_temp[$l]=="Student Full Name")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_student_title)." ".stripslashes($u_student_name)." ".stripslashes($u_student_initial));
$colno++;
}
else if($list_text_temp[$l]=="Student Title")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_student_title));
$colno++;
}
else if($list_text_temp[$l]=="Student Initial")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_student_initial));
$colno++;
}
else if($list_text_temp[$l]=="Student Name")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_student_name));
$colno++;
}
else if($list_text_temp[$l]=="Father Name")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_father_title)." ".stripslashes($u_father_name));
$colno++;
}
else if($list_text_temp[$l]=="Mother Name")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_mother_title)." ".stripslashes($u_mother_name));
$colno++;
}
else if($list_text_temp[$l]=="Gender")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_student_gender));
$colno++;
}
else if($list_text_temp[$l]=="DOB")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,$u_student_dob);
$colno++;
}
else if($list_text_temp[$l]=="Blood Group")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($category_list[$u_student_bg]));
$colno++;
}
else if($list_text_temp[$l]=="Willingness to donate Blood")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,($u_donate_blood==1?"Yes":""));
$colno++;
}
else if($list_text_temp[$l]=="Aadhar No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,$aadhar_no);
$colno++;
}
else if($list_text_temp[$l]=="EMIS No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,$u_emis_no);
$colno++;
}
else if($list_text_temp[$l]=="UMIS No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,$u_umis_no);
$colno++;
}
else if($list_text_temp[$l]=="Religion")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($category_list[$u_student_religion]));
$colno++;
}
else if($list_text_temp[$l]=="Community")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($category_list[$u_student_community]));
$colno++;
}
else if($list_text_temp[$l]=="Caste")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_student_caste));
$colno++;
}
else if($list_text_temp[$l]=="Nationality")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_student_nationality));
$colno++;
}
else if($list_text_temp[$l]=="Father Occupation")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_father_occupation));
$colno++;
}
else if($list_text_temp[$l]=="Father M.Income")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_father_income));
$colno++;
}
else if($list_text_temp[$l]=="Mother Occupation")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_mother_occupation));
$colno++;
}
else if($list_text_temp[$l]=="Mother M.Income")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_mother_income));
$colno++;
}
else if($list_text_temp[$l]=="Staying With Guardian")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,($u_staying_with==1?"Yes":""));
$colno++;
}
else if($list_text_temp[$l]=="Relationship")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_guardian_relation));
$colno++;
}
else if($list_text_temp[$l]=="Guardian Name")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_guardian_name));
$colno++;
}
else if($list_text_temp[$l]=="Guardian Mobile No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_guardian_no));
$colno++;
}
else if($list_text_temp[$l]=="Guardian Email")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_guardian_email));
$colno++;
}
else if($list_text_temp[$l]=="Guardian Address")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_guardian_address));
$colno++;
}
else if($list_text_temp[$l]=="Guardian City")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_guardian_city));
$colno++;
}
else if($list_text_temp[$l]=="Guardian Pincode")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_guardian_pincode));
$colno++;
}
else if($list_text_temp[$l]=="Student Mobile No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_mobile_no));
$colno++;
}
else if($list_text_temp[$l]=="Father Mobile No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_father_mobile_1));
$colno++;
}
else if($list_text_temp[$l]=="Mother Mobile No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_mother_mobile));
$colno++;
}
else if($list_text_temp[$l]=="Telephone No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_contact_no));
$colno++;
}
else if($list_text_temp[$l]=="Student Email")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_personal_email));
$colno++;
}
else if($list_text_temp[$l]=="Father Email")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_father_email));
$colno++;
}
else if($list_text_temp[$l]=="SMS Mobile No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_sms_mobile));
$colno++;
}
else if($list_text_temp[$l]=="Permanet Address Fully")
{
$address_ref='';
if($u_door_no)
$address_ref=$u_door_no;
if($u_street)
$address_ref.=' '.$u_street;
if($u_post)
$address_ref.=', '.$u_post;
if($u_taluk)
$address_ref.=', '.$u_taluk;
if($u_district)
$address_ref.=', '.$u_district;
if($u_state)
$address_ref.=', '.$u_state;
if($u_pincode)
$address_ref.=' - '.$u_pincode;
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($address_ref));
$colno++;
}
else if($list_text_temp[$l]=="P.Door No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_door_no));
$colno++;
}
else if($list_text_temp[$l]=="P.Street")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_street));
$colno++;
}
else if($list_text_temp[$l]=="P.Post")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_post));
$colno++;
}
else if($list_text_temp[$l]=="P.Taluk")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_taluk));
$colno++;
}
else if($list_text_temp[$l]=="P.District")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_district));
$colno++;
}
else if($list_text_temp[$l]=="P.State")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_state));
$colno++;
}
else if($list_text_temp[$l]=="P.Pincode")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_pincode));
$colno++;
}
else if($list_text_temp[$l]=="Communication Address Fully")
{
$c_address_ref='';
if($u_c_door_no)
$address_ref=$u_c_door_no;
if($u_c_street)
$address_ref.=' '.$u_c_street;
if($u_c_post)
$address_ref.=', '.$u_c_post;
if($u_c_taluk)
$address_ref.=', '.$u_c_taluk;
if($u_c_district)
$address_ref.=', '.$u_c_district;
if($u_c_state)
$address_ref.=', '.$u_c_state;
if($u_c_pincode)
$address_ref.=' - '.$u_c_pincode;
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($c_address_ref));
$colno++;
}
else if($list_text_temp[$l]=="C.Door No")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_c_door_no));
$colno++;
}
else if($list_text_temp[$l]=="C.Street")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_c_street));
$colno++;
}
else if($list_text_temp[$l]=="C.Post")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_c_post));
$colno++;
}
else if($list_text_temp[$l]=="C.Taluk")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_c_taluk));
$colno++;
}
else if($list_text_temp[$l]=="C.District")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_c_district));
$colno++;
}
else if($list_text_temp[$l]=="C.State")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_c_state));
$colno++;
}
else if($list_text_temp[$l]=="C.Pincode")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($u_c_pincode));
$colno++;
}

else if($list_text_temp[$l]=="Personal Identification")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($persional_identification));
$colno++;
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($persional_identification_1));
$colno++;
}
else if($list_text_temp[$l]=="Mark Sheet")
{

$hse_count=0;
$hse_col1=$colno++;
$hse_col2=$colno++;
$hse_col3=$colno++;
$hse_col4=$colno++;
$hse_col5=$colno++;
$hse_col6=$colno++;
$hse_col7=$colno++;
while(($row_hse=mysqli_fetch_array($result_hse))!=false)
{
  $m_reg_no=$row_hse['cregister_no'];
  $m_cname=$row_hse['course_name'];
  $m_board=$row_hse['board'];
  $m_yop=$row_hse['year_of_passing'];
  $m_serial=$row_hse['tmr_code'];
  $m_date=$row_hse['tmr_date'];
  $m_marks=$row_hse['total_marks'];
  if($m_date!='0000-00-00' && $m_date)
  $m_date=date('d-m-Y',strtotime($m_date));
if($hse_count>0)
$rowno++;
$cell=$hse_col1.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($m_cname));
$cell=$hse_col2.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
          ->setCellValue($cell,stripslashes($m_board));
$cell=$hse_col3.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($m_reg_no));
$cell=$hse_col4.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
	          ->setCellValue($cell,stripslashes($m_yop));
$cell=$hse_col5.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
	          ->setCellValue($cell,stripslashes($m_serial));
$cell=$hse_col6.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
	          ->setCellValue($cell,stripslashes($m_date));
$cell=$hse_col7.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
	          ->setCellValue($cell,stripslashes($m_marks));
$hse_count++;
}
if($hse_count==0)
{
	$hse_col1=$colno++;
	$hse_col2=$colno++;
	$hse_col3=$colno++;
	$hse_col4=$colno++;
	$hse_col5=$colno++;
	$hse_col6=$colno++;
	$hse_col7=$colno++;
}
}

else if($list_text_temp[$l]=="Hosteller")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,($u_student_boarding==1?"Yes":""));
$colno++;
}
else if($list_text_temp[$l]=="Transport")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,($u_student_transport==1?"Yes":""));
$colno++;
}
else if($list_text_temp[$l]=="Activities")
{
  $act_list='';
  foreach($u_student_activity as $act_id)
  $act_list.=$category_list[$act_id].', ';

$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes(substr($act_list,0,-2)));
$colno++;
}
else if($list_text_temp[$l]=="Releaving Date")
{
if($releaving_date=='' || $releaving_date=='0000-00-00')
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,'');
$colno++;
}
else
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,date('d-m-Y',strtotime($releaving_date)));
$colno++;
}
}
else if($list_text_temp[$l]=="Releaving Info")
{
if(strtolower($releaving_info)!="discontinued")
{

$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,'Completed');
$colno++;
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,'');
$colno++;

}
else
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,'Discontinued');
$colno++;
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,$releaving_year);
$colno++;
}
}
else if($list_text_temp[$l]=="Character")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($student_character));
$colno++;
}
else if($list_text_temp[$l]=="TC Apply Date")
{
if($tc_apply_date=='' || $tc_apply_date=='0000-00-00')
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,'');
$colno++;
}
else
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,date('d-m-Y',strtotime($tc_apply_date)));
$colno++;
}
}
else if($list_text_temp[$l]=="TC Issue Date")
{
if($tc_issue_date=='' || $tc_issue_date=='0000-00-00')
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,'');
$colno++;
}
else
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,date('d-m-Y',strtotime($tc_issue_date)));
$colno++;
}
}
else if($list_text_temp[$l]=="TC No.")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,stripslashes($tc_number));
$colno++;
}
else if(trim($list_text_temp[$l])!="")
{
$cell=$colno.$rowno;
$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($cell,'');
$colno++;
}
}
$counter++;
}

$objPHPExcel->getActiveSheet()->setTitle('Simple');


// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);


$current_datetime=date('YmdHis');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('files/excel/student_profile_report_'.$current_datetime.'.xlsx');


header("location:files/excel/student_profile_report_".$current_datetime.".xlsx");

}
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Student Report</title>
<script>
window.close();
</script>
<style>
@media print {
thead { display: table-header-group;}
tfoot { display: table-footer-group; }
body {counter-reset:section;}
#print_page_no {	font-family: Arial, Helvetica, sans-serif;	font-size: 14px;	color: #333333;	margin: 0px;	padding: 0px;}
#print_page_no:after{counter-increment:section;content: "Page: " counter(section);}
}
</style>
</head>
<body style="padding-left:50px;">
<div style="width:850px; margin:20px 10px 20px 30px;">
    <?PHP $current_datetime=date('YmdHis'); ?>
<a href="files/excel/student_profile_report_<?PHP echo $current_datetime ?>.xlsx">Click to download</a>
</div>
</body>
</html>
