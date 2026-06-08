<?PHP 
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
include_once('widget.php');

include("files/certificate/barcode.inc.php");
include('files/qr/qrlib.php');
$day_ones = array( "", " first", " second", " third", " fourth", " fifth", " sixth", " seventh", " eighth", " ninth", " tenth", " eleventh", " twelfth", " thirteenth", " fourteenth", " fifteenth", " sixteenth", " seventeenth", " eighteenth", " nineteenth" );
$day_tens = array( "", "", " twenty", " thirty", " forty", " fifty", " sixty", " seventy", " eighty", " ninety" );
$day_triplets = array( "", " thousand", " million", " billion", " trillion", " quadrillion", " quintillion", " sextillion", " septillion", " octillion", " nonillion" );
$ones = array( "", " one", " two", " three", " four", " five", " six", " seven", " eight", " nine", " ten", " eleven", " twelve", " thirteen", " fourteen", " fifteen", " sixteen", " seventeen", " eighteen", " nineteen" );
$tens = array( "", "", " twenty", " thirty", " forty", " fifty", " sixty", " seventy", " eighty", " ninety" );
$triplets = array( "", " thousand", " million", " billion", " trillion", " quadrillion", " quintillion", " sextillion", " septillion", " octillion", " nonillion" );

if($_SERVER['REQUEST_METHOD']=='GET')
{
$search_str=$_GET['search_str'];
$flag=$_GET['flag'];
$issue_date=$_GET['issue_date'];
$remove_discontinued=$_GET['remove_discontinued'];

if($remove_discontinued==1)
$remove_discontinued_str="AND releaving_info!='discontinued'";
if($issue_date)
$issue_date=date('Y-m-d',strtotime($issue_date));

$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']=$row_c_academic['ug_academic_year'];
$academic_year_array['P.G']=$row_c_academic['pg_academic_year'];
if($flag==1)
{
echo searchByRollNo($search_str, 1,  $student_id, $remove_discontinued_str, $issue_date);
}
else if($flag==2)
{
echo searchByRollNo($search_str, 2,  $student_id, $remove_discontinued_str, $issue_date);
}
else if($flag==3)
{
$s_id=$_GET['sid'];
$student_subject_details=call_exam_subject_details($s_id, $issue_date,'');
if($student_subject_details=='')
$student_subject_details="<p class='wrong'>No details found...</p>";
echo $student_subject_details;
}
}

function searchByRollNo($search_input, $soption, $student_id)
{
  $sql_sub='';
  if($soption==1 && $search_input)
  {
  $search_input_temp=explode(',',$search_input);
  for($i=0;$i<sizeof($search_input_temp);$i++)
  {
  $search_input_temp[$i]=trim($search_input_temp[$i]);
  if($search_input_temp[$i]!='')
  {
  $search_input_list.= ' register_no="'.$search_input_temp[$i].'" OR';
  }
  }
  if($search_input_list)
  {
  $search_input_list=substr($search_input_list,0,-2);
  $search_input_list=" AND ( $search_input_list ) ";
  $sql_sub="SELECT * FROM student_profile_tb WHERE del=1  $search_input_list $remove_discontinued_str AND releaving_date!='0000-00-00' ORDER BY student_name ASC, student_initial ASC";
  }
  }
  else if($soption==2 && $search_input)
  {
    $ref_search_course_temp=explode('___',$search_input);
    $search_course=$ref_search_course_temp[0];
    $s_admission_year=$ref_search_course_temp[1];
    if($search_course && $search_course)
    {
      $sql_sub="SELECT * FROM student_profile_tb WHERE del=1 AND course_id='$search_course' AND academic_year='$s_admission_year' $remove_discontinued_str AND releaving_date!='0000-00-00' ORDER BY   student_name ASC, student_initial ASC";
    }
  }
  $student_subject_details='';
  if($sql_sub)
  {
  $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
  $total_tow=mysqli_num_rows($result_sub);
  $counter=0;
  while(($row_section=mysqli_fetch_array($result_sub))!=false)
    {
        $s_id=$row_section['id'];
  			$admission_no=$row_section['admission_no'];
  			$academic_year=$row_section['academic_year'];
  			$register_no=$row_section['register_no'];
  			$student_name=$row_section['student_name'];
  			$student_initial=$row_section['student_initial'];
  			$student_name=stripslashes($student_name);
  			$student_initial=stripslashes($student_initial);
        if((mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM tc_approve_tb  where  del=1 AND approve_date='".date('Y-m-d')."' AND (register_no='$register_no' OR register_no LIKE '$register_no,%' OR register_no LIKE '%,$register_no' OR register_no LIKE '%,$register_no,%')"))>0) || (mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM approval_tb WHERE del=1 AND id='1' AND approval_enable=0"))>0))
        {

        $st_color='';
  			if( $student_id=='' || ($student_id==$s_id))
  			{
        $page_break='';
        if($total_tow!=($counter+1))
        $page_break=' style="page-break-after:always; "';
  			$student_subject_details.=call_exam_subject_details($s_id,$issue_date,$page_break);
        $st_color=' style="color:#7AB12C;"';
  			}
  			$subject_details.='<button type="button" onclick="getStudent(\''.$s_id.'\')" id="st_'.$s_id.'" class="btn_result" '.$st_color.'>'.$register_no.' - '.$student_name.' '.$student_initial.'</button>';
  			$counter++;
      }
    }
  }

  if($student_subject_details=='')
  $student_subject_details="<p class='text-danger'>No details found...</p>";
  return $subject_details."^^^^^".$student_subject_details;
}


function call_exam_subject_details($s_id,$issue_date,$page_break)
{
//AND releaving_date<='$issue_date'
$sql_stu="SELECT * FROM student_profile_tb WHERE del=1 and id='$s_id'  AND releaving_date!='0000-00-00' ";
$result_stu=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_stu);

if(mysqli_num_rows($result_stu)>0)
{
$row_stu=mysqli_fetch_array($result_stu);
$s_id =$row_stu['id'];
$admission_no =$row_stu['admission_no'];
$admission_date =$row_stu['admission_date'];
$student_name =$row_stu['student_name'];
$student_initial =$row_stu['student_initial'];
$t_student_name =$row_stu['t_student_name'];
$t_student_initial =$row_stu['t_student_initial'];
$father_initial =$row_stu['father_initial'];
$father_name =$row_stu['father_name'];
$mother_name =$row_stu['mother_name'];
$student_gender =$row_stu['student_gender'];
$student_dob =$row_stu['student_dob'];
$student_photo =$row_stu['student_photo'];
$academic_year =$row_stu['academic_year'];
$course_id =$row_stu['course_id'];
$register_no =$row_stu['register_no'];
$uregister_no =$row_stu['uregister_no'];
$nss_member =$row_stu['nss_member'];
$sports_member =$row_stu['sports_member'];
$student_bg =$row_stu['student_bg'];
$student_religion =$row_stu['student_religion'];
$student_community =$row_stu['student_community'];
$student_caste =$row_stu['student_caste'];
$student_nationality=$row_stu['student_nationality'];
$scholar_ship =$row_stu['scholar_ship'];
$releaving_date=$row_stu['releaving_date'];
$releaving_info=$row_stu['releaving_info'];
$releaving_year=$row_stu['releaving_year'];
$persional_identification=$row_stu['persional_identification'];
$persional_identification_1=$row_stu['persional_identification_1'];
$tc_apply_date=$row_stu['tc_apply_date'];
$tc_issue_date=$row_stu['tc_issue_date'];
$tc_number=$row_stu['tc_number'];
$caste_scholar_ship=$row_stu['caste_scholar_ship'];
$u_first_graduate=$row_stu['first_graduate'];
$u_cri_status=$row_stu['cri_status'];
$u_umisno=$row_stu['umis_no'];

$sql_subc=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM  student_academic_tb WHERE  del=1 AND s_id='$s_id' AND course_id='$course_id'  ORDER BY academic_year DESC"));
$r_academic_year=$sql_subc['academic_year'];
    
    
if(strtolower($student_gender)=='male')
$stu_gen='he';
else if(strtolower($student_gender)=='female')
$stu_gen='she';
else
$stu_gen=''.$stu_gen.'';

if($tc_number==0)
{
$sql_tc="SELECT tc_number FROM student_profile_tb WHERE del=1 ORDER BY tc_number+1 DESC LIMIT 0,1";
$result_tc=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_tc);
$row_tc=mysqli_fetch_array($result_tc);
$tc_number=$row_tc['tc_number'];
if($tc_number==0)
$tc_number=16000;
$tc_number++;

$sql_tc="UPDATE student_profile_tb SET
 tc_number='$tc_number'
 WHERE id='$s_id '";
$result_tc=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_tc);

}



if($caste_scholar_ship=='scst')
$caste_scholar_ship='SC/ST';

$sc_details='';
if($caste_scholar_ship)
$sc_details=strtoupper($caste_scholar_ship).' & ';
if($u_first_graduate=='')
$sc_details='First Graduate & ';

$caste_scholar_ship=$row_stu['caste_scholar_ship'];
$u_first_graduate=$row_stu['first_graduate'];

$scholar_ship_details='---';
if($scholar_ship==1)
$scholar_ship_details='Yes'.($caste_scholar_ship?' ('.substr($sc_details,0,-3).')':'');

$course_year_array=array('','I','II','III','IV','V','VI','VII','VIII');
$course_yearname_array=array('','I Year','II Year','III Year','IV Year','V Year');

$subject_selection='';

if($admission_date=='' || $admission_date=='0000-00-00')
$admission_date='';
else
$admission_date=date('d-m-Y',strtotime($admission_date));
$dob_words='';
if($student_dob=='' || $student_dob=='0000-00-00')
$student_dob='';
else
{
$student_dob=date('d-m-Y',strtotime($student_dob));
if(date('Y',strtotime($student_dob))>=2000)
{
$dob_words=ucwords(day_convertNum(date('d',strtotime($student_dob)))).' '.date('F',strtotime($student_dob)).' '.ucwords(convertNum(date('Y',strtotime($student_dob))));
}
else
{
$year_temp=date('Y',strtotime($student_dob));
$y1=substr($year_temp,0,2);
$y2=substr($year_temp,2,2);
$dob_words=ucwords(day_convertNum(date('d',strtotime($student_dob)))).' '.date('F',strtotime($student_dob)).' '.ucwords(convertNum($y1)).' '.ucwords(convertNum($y2));
}
$dob_words='<br>('.trim(strtoupper(strtolower($dob_words))).')';
}

if($releaving_date=='' || $releaving_date=='0000-00-00')
$releaving_date='10-04-2015';
else
$releaving_date=date('d-m-Y',strtotime($releaving_date));

if($tc_apply_date=='' || $tc_apply_date=='0000-00-00')
$tc_apply_date='';
else
$tc_apply_date=date('d-m-Y',strtotime($tc_apply_date));

if($tc_issue_date=='' || $tc_issue_date=='0000-00-00')
$tc_issue_date='';
else
$tc_issue_date=date('d-m-Y',strtotime($tc_issue_date));

$releaving_info=stripslashes($releaving_info);
$student_character=stripslashes($student_character);
$student_nationality=stripslashes($student_nationality);
$student_religion=stripslashes($student_religion);

$student_name=stripslashes($student_name);
$student_initial=stripslashes($student_initial);
$father_name=stripslashes($father_name);
$student_gender=stripslashes($student_gender);
$student_photo=stripslashes($student_photo);
$father_initial=stripslashes($father_initial);
$student_community=stripslashes($student_community);
$student_caste=stripslashes($student_caste);

$file_path_1="files/student_idcard/".strtoupper(strtolower($register_no)).".png";
if(file_exists($file_path_1))
{
$student_photo_1_link='<img src="'.$file_path_1.'" width="125">';
}
$student_photo_1_link='';


 $sql_section='SELECT * FROM basic_setup_course_tb WHERE id="'.$course_id.'" ';
 //echo $sql_section;
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
$row_section=mysqli_fetch_array($result_section);
$bs_full_part_time=$row_section['full_part_time'];
$bs_course_name=$row_section['course_name'];
$bs_degree_name=$row_section['degree_name'];
$bs_degree_short_name=$row_section['degree_short_name'];
$bs_department_name=$row_section['department_name'];
$bs_department_short_name=$row_section['department_short_name'];
$bs_year_of_start=$row_section['year_of_start'];
$bs_course_duration=$row_section['course_duration'];


$bs_degree_name=stripslashes($bs_degree_name);
$bs_department_name=stripslashes($bs_department_name);



if(trim($bs_department_name))
$bs_department_name=' &nbsp;&nbsp;'.$bs_department_name;

if(strtolower($bs_full_part_time)=='part time')
$bs_department_name.=' (Part Time)';


$discontinued_label='';
$lateral_entry_label='';


if(strtolower($releaving_info)!="discontinued")
{
$releaving_info="Completed";
$course_year_label='('.(substr($academic_year,0,4)).'-'.(substr($academic_year,2,2)+$bs_course_duration).')';

//$course_year_label=$course_year_array[$bs_course_duration].'&nbsp;&nbsp;';
}
else
{
$course_year_label='('.(substr($academic_year,0,4)).'-'.substr($releaving_year,-2).')';
//$course_year_label=$course_year_array[$releaving_year].'&nbsp;&nbsp;';
}

//$course_year_label='('.substr($academic_year,0,4).'-'.substr($r_academic_year,7,2).')';
$course_year_label='('.substr($academic_year,0,4).'-'.substr($releaving_date,8,2).')';



/*
$sql_sign='SELECT * FROM signature_tb WHERE id=1';
	$result_sign=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sign);
	$row_sign=mysqli_fetch_array($result_sign);
	$a_signature_name= $row_sign['signature_name'];
	$a_signature_image= $row_sign['signature_image'];
	$a_signature_name=stripslashes($a_signature_name);
	if($a_signature_image!='')
	    $a_signature_image_link="<img src='certificate/$a_signature_image'  class='sign' width='152' height='54'>";
*/


$b_data=$tc_number;
$b_data = str_replace(' ', '', $b_data); // Replaces all spaces with hyphens.
$b_data=preg_replace('/[^A-Za-z0-9]/', '', $b_data);
$tc_number='APDC&H/'.date('Y',strtotime($releaving_date)).'/TC'.$tc_number;

$bar= new BARCODE();
	if($bar==false)
	{
		die($bar->error());
	}
	$barnumber="TC".$b_data;  // Data
	$encode='CODE128';
	$bar->setSymblogy($encode);
	$bar->setHeight(30);  // Height
	$bar->setScale(1.5);    // Scale
	$bar->setHexColor('#230000','#FFFFFF');  // Font Color && Bg Color
	$return = $bar->genBarCode($barnumber,'png',$b_data); //file_type, File Name

$barcode_image="<img src='files/certificate/images/$b_data.png' alt='Barcode'  />";
$qrcode_image='';
if($b_data!='')
{
//$QRcode_data="http://www.igrapix.org/apdch/web/contact/";
$QRcode_data="T.C.No.: $tc_number \n Reg.No.: $uregister_no \n Name: $student_name $student_initial \n DOB: $student_dob \n Course: $bs_degree_name \n Date of Leaving the College: $releaving_date \n Reason for Leaving:$releaving_info";
$filename = 'files/qr/img/'.$b_data.'.png';
QRcode::png($QRcode_data, $filename, "M", "10", 2);
$qrcode_image="<img src='$filename' width='80' height='80' >";
}

$student_nr_list=$student_nationality.', ';
if($student_religion)
{
  $row_reg=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT category_name FROM master_setup WHERE id="'.$student_religion.'" '));
  if($row_reg[0])
  $student_nr_list.=$row_reg[0].', ';
}
/*if($student_community)
{
  $row_reg=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT category_name FROM master_setup WHERE id="'.$student_community.'" '));
  if($row_reg[0])
  $student_nr_list.=$row_reg[0].', ';
}*/
if($student_caste)
$student_nr_list.=$student_caste.', ';



$final_result='<div id="mark_container" '.$page_break.'>
  <div id="mark_content" style="padding:0px 30px 0px 80px; ">
<div style="padding:180px 30px 30px 0px; text-align:center;"><p class="course"><strong>TRANSFER CERTIFICATE</strong></p>
</div>

        <table  border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
        <td valign="top" nowrap  width="19%"><p class="mark_content">Admission  No.</p></td>
        <td  width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top"  width="30%" ><p class="mark_content"> <strong>'.$admission_no .'</strong></p></td>
        
         <td  valign="top" nowrap   width="10%" ><p class="mark_content">T.C.  No.  </p></td>
        <td  width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top" nowrap   width="30%"> <p class="mark_content"> <strong>'.$tc_number.'</strong> </p></td>

        
        </tr>
        <tr>
        <td valign="top" nowrap>
        <p class="mark_content" >University Register No.</p></td>
        <td  valign="top"><p class="mark_content">:</p></td>
        <td valign="top" width="30%"> <p class="mark_content"> <strong>'.$uregister_no.'</strong> </p></td>

       
        
        <td  valign="top" nowrap   width="10%" ><p class="mark_content">UMIS No.  </p></td>
        <td  width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top" nowrap   width="30%"><p class="mark_content"> <strong> '.$u_umisno.' </strong> </p></td>
        
        </tr>
        </table>
        <div style="margin:20px 0px 10px; border-top:solid 1px #333; width:100%; height:10px; "></div>
      <div id="tc_body"  >
      <table border="0" cellpadding="4" cellspacing="0" width="100%">
            <tbody>
      <tr>
        <td height="25" width="46%" valign="top"><p class="mark_content">01. Name of the Student</p></td>
        <td width="1%" valign="top"><p class="mark_content">:</p></td>
        <td width="50%" valign="top"><p class="mark_content_caps">'.$student_name.' '.$student_initial.'</p></td>
      </tr>
      <tr>
        <td height="25" valign="top"><p class="mark_content">02. Father\'s Name</p></td>
        <td width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top"><p class="mark_content_caps">'.$father_name.' '.$father_initial.'</p></td>
      </tr>
      <tr>
        <td height="25" valign="top" nowrap><p class="mark_content">03. Date of birth as entered in H.S.C. Mark Sheet </p></td>
        <td width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top"><p class="mark_content_caps">'.$student_dob.'<span style="font-size:14px">'.$dob_words.'</span></p></td>
      </tr>
      <tr>
        <td height="25" valign="top"><p class="mark_content">04. Nationality, Religion, Caste </p></td>
        <td width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top"><p class="mark_content_caps">'.substr($student_nr_list,0,-2).'</p></td>
      </tr>
      <tr>
        <td height="25" valign="top"><p class="mark_content">05. Date of Joining the College</p></td>
        <td width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top"><p class="mark_content_caps">'.$admission_date.'</p></td>
      </tr>
      <tr>
        <td height="25" valign="top"><p class="mark_content">06. Course of Study</p></td>
        <td width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top"><p class="mark_content_caps">'.$bs_degree_name.'.'.$bs_department_name.'&nbsp;'.$course_year_label.'</p></td>
      </tr>';
if($bs_course_name!="P.G")
{
     $final_result.='<tr>
        <td height="25" valign="top" nowrap><p class="mark_content">07. Whether '.$stu_gen.' has completed<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Internship Training (CRI)</p></td>
<td width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top"><p class="mark_content_caps">'.($u_cri_status==1?'YES':'NO').'</p></td>
      </tr>
      <tr>
        <td height="25" valign="top"><p class="mark_content">08. Date of leaving the college		</p></td>
        <td width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top"><p class="mark_content_caps">'.$releaving_date.'</p></td>
      </tr>
      <tr>
        <td height="25" valign="top"><p class="mark_content">09. Reason for leaving	</p></td>
        <td width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top"><p class="mark_content_caps">'.$releaving_info.'</p></td>
      </tr>


      <tr>
        <td height="25" valign="top"><p class="mark_content">10. Conduct and Character</p></td>
        <td width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top"><p class="mark_content_caps">Good </p></td>
      </tr>';
}else{
    
     $final_result.='
      <tr>
        <td height="25" valign="top"><p class="mark_content">07. Date of leaving the college		</p></td>
        <td width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top"><p class="mark_content_caps">'.$releaving_date.'</p></td>
      </tr>
      <tr>
        <td height="25" valign="top"><p class="mark_content">08. Reason for leaving	</p></td>
        <td width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top"><p class="mark_content_caps">'.$releaving_info.'</p></td>
      </tr>
      <tr>
        <td height="25" valign="top"><p class="mark_content">09. Conduct and Character</p></td>
        <td width="1%" valign="top"><p class="mark_content">:</p></td>
        <td valign="top"><p class="mark_content_caps">Good </p></td>
      </tr>';
}
$final_result.='</tbody></table>
<table width="100%" cellpadding="0" cellspacing="0" style="margin-top:40px;" >
      <tr>
     <td   height="20" valign="bottom"><p class="mark_content" style="padding: 2px 6px;">Place :  <strong>Melmaruvathur</strong></p></td>
      <td rowspan="2" align="right" valign="bottom"  style="padding-bottom:10px;padding-right:40px;padding-top:10px;" valign="bottom">

          <p class="principal">Principal</p> </td>
      </tr>
      <tr>
<td height="20" valign="top"><p class="mark_content" style="padding: 2px 6px;"> Date &nbsp;: <strong> </strong></p></td>
      </tr>

    </table>
    </div>
  <div style="float:left; width:auto; height:80px; padding-top:23px;">  '.$barcode_image.' </div> 
  <div style="float:left; width:auto; height:80px; margin-left: 160px;">  '.$qrcode_image.' </div>




  </div>
</div>

';


}



return  $final_result;
}







 function convertTri($num, $tri) {
 global $ones, $tens, $triplets;
 $r = (int) ($num / 1000);
 $x = ($num / 100) % 10;
 $y = $num % 100;
 $str = "";
 if ($x > 0) $str = $ones[$x] . " hundred";
 if ($y < 20) $str .= $ones[$y];
 else $str .= $tens[(int) ($y / 10)] . $ones[$y % 10];
 if ($str !="") $str .= $triplets[$tri];
 if ($r > 0) return convertTri($r, $tri+1).$str;
  else return $str;
}

function convertNum($num) {
 $num = (int) $num;
 if ($num < 0)
 return "negative".convertTri(-$num, 0);
  if ($num == 0)
  return "zero";
  return convertTri($num, 0);
}



function day_convertTri($num, $tri) {
 global $day_ones, $day_tens, $day_triplets;
 $r = (int) ($num / 1000);
 $x = ($num / 100) % 10;
 $y = $num % 100;
 $str = "";
 if ($x > 0) $str = $day_ones[$x] . " hundred";
 if ($y < 20) $str .= $day_ones[$y];
 else $str .= $day_tens[(int) ($y / 10)] . $day_ones[$y % 10];
 if ($str !="") $str .= $day_triplets[$tri];
 if ($r > 0) return day_convertTri($r, $tri+1).$str;
  else return $str;
}

function day_convertNum($num) {
 $num = (int) $num;
 if ($num < 0)
 return "negative".day_convertTri(-$num, 0);
  if ($num == 0)
  return "zero";
  return day_convertTri($num, 0);
}

/* <div id="personal"  style=" min-height:225px; height:auto; width:auto; float:left;">
    <div id="profile_heading">
      <p class="stu_profile_heading">Admission</p>
    </div>
    <div id="profile_content"  style=" height:auto; width:auto; float:left;">
      <table width="314" cellpadding="0" cellspacing="0">
        <tr class="inner_content_bg2" >
          <td width="107" height="30" valign="middle" nowrap="nowrap"><p class="label">Academic Year<span class="mendatory">*</span> </p></td>
          <td width="201" valign="middle"><select name="a_year" id="a_year" onchange="call_course_name()" class="input">
		   <option value="">--Select one--</option>';

	 $sql_academic='SELECT * FROM basic_setup_course_tb ORDER BY year_of_start ASC';
	  $result_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_academic);
	  $row_academic=mysqli_fetch_array($result_academic);
	  $e_year=$row_academic['year_of_start'];
	  for($i=date('Y');$i>=$e_year;$i--)
	  {
	  $a_year=$i.'-'.($i+1);
	  if($academic_year==$a_year)
	$final_result.='<option value="'.$a_year.'" selected="selected" >'.$a_year.'</option>';
	  else
	$final_result.='<option value="'.$a_year.'">'.$a_year.'</option>';


	  }


	$final_result.='
          </select></td>
        </tr><tr class="inner_content_bg" style="display:none;" >
          <td height="30" valign="middle"><p class="label">/ <br />
            Self Financing <span class="mendatory">*</span></p></td>
          <td valign="middle"><span class="r_content">
            <input name="course_type" id="course_type" type="radio" value="Autonomous" checked="checked" onclick="call_course_name()" '.$autonomous_label.' />
Autonomous
<input name="course_type" type="radio" value="Self Financing" '.$sef_finance_label.' onclick="call_course_name()"/>
Self Financing </span></td>
        </tr><tr class="inner_content_bg" >
          <td height="30" valign="middle"><p class="label">Course<span class="mendatory">*</span></td>
          <td valign="middle"><select name="course_name" id="course_name" class="input" onchange="call_course_name()">
            <option value="">--Select one--</option>';
	 $sql_academic='SELECT DISTINCT(course_name) FROM basic_setup_course_tb ORDER BY id ASC';
	  $result_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_academic);
	  while(($row_academic=mysqli_fetch_array($result_academic))!=false)
	  {
	   $course_name=$row_academic['course_name'];
	   if($bs_course_name==$course_name)
	    $final_result.='<option value="'.$course_name.'" selected="selected" >'.$course_name.'</option>';
	   else
	    $final_result.='<option value="'.$course_name.'">'.$course_name.'</option>';
	  }
         $final_result.=' </select></td>
        </tr>
        <tr  class="inner_content_bg2">
          <td height="30" valign="middle"><p class="label">Degree <span class="mendatory">*</span></p></td>
          <td><span id="degree_span">
            '.$section_details.'
          </span></td>
        </tr>
        <tr  class="inner_content_bg">
          <td height="30" valign="middle"><p class="label">Register No.<span class="mendatory">*</span> </p></td>
          <td valign="middle"><input name="register_no" type="text" class="input" id="register_no" size="20" maxlength="70"   value="'.$register_no.'" /></td>
        </tr> </table>
		<span id="subject_details_span">'.$subject_selection.'</span>
    </div>
  </div> */
?>
