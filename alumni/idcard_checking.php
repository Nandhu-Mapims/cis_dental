<?PHP
include_once('config.php');
include('/home/apdchedu/public_html/cis/files/qr/qrlib.php');
//////////////Set Time Zone/////////////////
$query_time_zone="SELECT * FROM basic_setup_tb Where del = 1" ;
$result_time_zone=mysqli_query($GLOBALS["__CIS_MYSQLI"],$query_time_zone);
if($result_time_zone)
	{
	$rows_time_zone = mysqli_fetch_array($result_time_zone);
	$time_zone = $rows_time_zone['time_zone'];
	$logo_company_name = $rows_time_zone['logo_company_name'];
	$logo_company_slogan = $rows_time_zone['logo_company_slogan'];
	$bs_site_url = $rows_time_zone['site_url'];
	$logo_company_name=strtoupper(stripslashes($logo_company_name));
	$logo_company_slogan=strtoupper(stripslashes($logo_company_slogan));
	}
date_default_timezone_set($time_zone); 
$a_user_dt=date("Y-m-d H:i:s"); 
$a_user_ip=$_SERVER['REMOTE_ADDR']; 






$html='<!DOCTYPE html>
<html>
<head>
    
 <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    
 
<title>PDF Content</title>




<style>
#id_container {
	position:relative;
	left:0px;
	top:0px;
	width:685px;
	height:685px;
	z-index:1;
	float: left;
	margin: 10px;
}
body {
	margin: 0px;
	padding: 0px;
}

#id_container .id_student_name{
	font-family: Arial, Helvetica, sans-serif;
	color: #000000;
	margin: 0px;
	font-size: 45px;
	padding: 0px;
	line-height: 30px;
	text-transform: uppercase;
	}
#id_container .id_student_class{
	font-family: Arial, Helvetica, sans-serif;
	font-size: 32px;
	color: #000000;
	margin: 0px;
	font-weight: bold;
	position: relative;
	z-index: 5;
	padding: 0px;
	text-transform: uppercase;
	line-height: 45px;
	}
#id_container .id_student_name .n_title{ font-size:30px; text-transform: none;}
#id_container .principal {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 21px;
	color: #000000;
	margin: 0px;
	position: relative;
	z-index: 5;
	text-transform: uppercase;
	line-height: 45px;
	padding-top: 0px;
	padding-right: 0px;
	padding-bottom: 0px;
	padding-left: 0px;
}
#id_container .emp_id {
	font-family: Arial,Helvetica,sans-serif;
	font-size: 26px;
	font-weight: bold;
	color: #000;
	margin: 0px;
	position: relative;
	z-index: 5;
	line-height: 30px;
	padding: 12px 0px 0px;
	text-transform: uppercase;
}

#id_container .emp_dept {
	font-family: Arial,Helvetica,sans-serif;
	font-size: 22px;
	font-weight: bold;
	color: #000;
	margin: 0px;
	position: relative;
	z-index: 5;
	line-height: 25px;
	padding: 5px 0px;
}
#id_container .valid {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 19px;
	color: #333;
	margin: 0px;
	position: relative;
	z-index: 5;
	padding: 0px;
	font-weight: normal;
}
#id_container #name {
	position: absolute;
left: 315px;
top: 352px;
	width: 650px;
	height: 110px;
	z-index: 2;
}
#id_container div {
	border-top-style: none;
	border-right-style: none;
	border-bottom-style: none;
	border-left-style: none;
	outline:none;
}
#id_container #principal_box {
	position:absolute;
	left:39px;
	top:774px;
	width:290px;
	height:44px;
	z-index:3;
}
#id_container #sign1 {
	position:absolute;
	left:60px;
	top:720px;
	width:121px;
	height:44px;
	z-index:4;
	text-align: left;
}
#id_container #sign2 {
	position: absolute;
	left: 852px;
	width: 143px;
	height: 44px;
	z-index: 5;
	text-align: left;
	top: 520px;
}
#id_container .trust_name {
	font-family: Arial,Helvetica,sans-serif;
	font-size: 14px;
	font-weight: 800;
	color: #000;
	margin: 0px;
	position: relative;
	z-index: 5;
	/*! line-height: 30px; 
	padding: 0px 40px 0px;*/
	/*! text-transform: uppercase; */
	text-align: left;
}
#id_container .accred_name {
	font-family: Arial,Helvetica,sans-serif;
	font-size: 12;
	font-weight: bold;
	color: #000;
	margin: 0px;
	position: relative;
	z-index: 5;
	/*! line-height: 30px; */
	padding: 70px 50px 0px;
	/*! text-transform: uppercase; */
	text-align: left;
}
#id_container #sign_text_1 {
	position:absolute;
	left:113px;
	top:755px;
	width:91px;
	height:44px;
	z-index:15;
	text-align: left;
}
#id_container #sign_text_2 {
	position: absolute;
	left: 113px;
	top: 764px;
	width: 91px;
	height: 44px;
	z-index: 15;
	text-align: left;
}
#id_container #barcode {
position: absolute;
right: 200px;
top: 820px;
height: 105px;
z-index: 6;
width: 475px;
text-align: center;

}
#id_container #barcode1 {
	position:absolute;
	left:3px;
	top:847px;
	width:682px;
	height:155px;
	z-index:6;
}
#id_container #photo_div {
	position: absolute;
	left: 62px;
	top: 321px;
	width: 246px;
	height: 286px;
	z-index: 1;
	overflow: hidden;
	transform: translate(50%, -150%);
}
#id_container #photo_div1 {
	position:absolute;
	bottom:200px;
	width:433px;
	height:480px;
	z-index:1;
	overflow: hidden;
	right: 0px;
}
#id_container #back_content {
    position: absolute;
    left: 94px;
    top: 0px;
    width: 500px;
    height: 500px;
    z-index: 2;
    padding-top: 300px;
}

#id_container #line_layer {
	position: absolute;
	z-index: 5;
	right: 0;
	overflow: hidden;
	top: 638px;
	width: 227px;
	height: 205px;
}
#id_container #line_layer img {
	margin-left: 20px;
}
#id_container #line_layer_text {
	position:absolute;
	top: 820px;
	width:156px;
	height:37px;
	z-index:5;
	right: 50px;
	font-family: Arial, Helvetica, sans-serif;
	font-size: 32px;
	color: #000000;
	font-weight: bold;
	opacity: 0.5;
}

.anti_ragging {
	font-family: Arial,Helvetica,sans-serif;
	font-size: 27px;
	color: #000;
	font-weight: normal;
	margin: 0px;
	padding: 80px 20px 4px 0px;
}
#id_container #bphoto_div {
position: absolute;
right: 0;
width: 339px;
z-index: 2;
overflow: hidden;
bottom: 0px;
}
#id_container #bphoto_div img{
  filter: gray;
  filter: grayscale(1) opacity(60%);
  -webkit-filter: grayscale(1) opacity(60%);


}


#id_container #bline_layer{
position: absolute;
right: 0;
width: 265px;
height: 168px;
z-index: 3;
overflow: hidden;
bottom: 0px;
}

.address_content {
	font-family: Arial,Helvetica,sans-serif;
	font-size: 27px;
	color: #fff;
	font-weight: normal;
	margin: 0px;
	padding: 4px 20px 10px 0px;
}



#id_container #Layer1 {
	position:absolute;
	left:60px;
	top:582px;
	width:134px;
	height:60px;
	z-index:2;
}
.web {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 30px;
	color: #000000;
	font-weight: normal;
	margin: 0px;
	padding-top: 0px;
	padding-right: 0px;
	padding-bottom: 0px;
	padding-left: 0px;
	text-align: center;
}

#id_container #if_bottom_content {
position: absolute;
left: 75px;
top: 910px;
width: 549px;
height: 149px;
z-index: 4;
}
#id_container #if_bottom_con {
position: absolute;
font-family: Arial, Helvetica, sans-serif;
top: 936px;
height: 70;
z-index: 4;
font-size: 17px;
font-weight: bold;
}
.if_found {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 22px;
	margin: 0px;
	font-weight: normal;
	padding: 0px; color:#000; font-style: italic;
}
.addr_title {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 22px;
	text-transform: uppercase;
	padding: 4px 0px 0px;
	font-weight: bold;
	margin: 0px; color:#000;
}
.addr_text {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 22px;
	padding: 0px;
	font-weight: normal;
	margin: 0px; color:#000;
}




</style>






</head>
<body>';
 $sql_sub="SELECT * FROM alumni_tb WHERE del=1   AND alumni_regno='1920021' ORDER BY alumni_regno";

    if($sql_sub)
    {
        $a_principal_signature_image='<img src="../files/certificate/apdch_issuing_authority_sign.png" width="100" />';
       
        $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
        $counter=1;
        $t_count=mysqli_num_rows($result_sub);
        while(($row_section=mysqli_fetch_array($result_sub))!=false)
        {
              $s_id=$row_section['id'];
        
        
        $register_no=$row_section['alumni_regno'];
        $student_name=$row_section['alumni_name'];
        $mobile_no=$row_section['alumni_mobile'];
        $address=$row_section['alumni_address'];
        $staff_dob=$row_section['alumni_dob'];
        $course_id=$row_section['alumni_dept'];
        $academic_year=$row_section['alumni_yop'];
        
        $address=trim(stripslashes($address));
        $a_image=$row_section['alumni_file'];
    
              $student_name=stripslashes($student_name);
              $student_name1=$student_name;
           
    
    
            $a_file =str_replace("%20"," ",$a_image);
              
              if(trim($mobile_no)=='-')
              $mobile_no='';
    
              $s_photo_link='';
              $s_photo_link1='';
              $file_name='';
              $file_name3="alumni_photos/".$a_file;
              $file_name1="../files/student_idcard/".strtoupper(strtolower($register_no)).".png";
              $file_name2="../files/student_idcard/".strtoupper(strtolower($register_no)).".JPG";
              if(file_exists($file_name3) && $a_file)
              $file_name=$file_name3;
              else if(file_exists($file_name1))
              $file_name=$file_name1;
              else if(file_exists($file_name2))
              $file_name=$file_name2;
              if(file_exists($file_name))
              {
                  $address_details='';
                  
                  if($address)
                  {
                    $address_details= $address; 
                  }
                  
                  
                  $staff_dob_details='';
                  if($staff_dob!='0000-00-00')
                  $staff_dob_details= date('d-m-Y',strtotime($staff_dob));
    
                  $staff_mobile_details='';
                  if($mobile_no)
                  $staff_mobile_details= $mobile_no;
                //   if($mobile_1 && $mobile_no!=$mobile_1)
                //   $staff_mobile_details.='<h5 class="address_content"><strong>Father\'s Mobile:</strong> '.$mobile_1.'</h5>';
    
    
                //   $staff_address_details='';
                //   if($address_details!='')
                //   $address_details='<h5 class="address_content"><strong>Address:</strong><br />
                //   '.$address_details.'.</h5>';
    
                //   $sql_section_bg='SELECT * FROM  master_setup WHERE category="BloodGroup"  AND del!=0 AND id="'.$staff_bg.'" ';
                //   $result_section_bg=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_bg);
                //   $row_section_bg=mysqli_fetch_array($result_section_bg);
                //   $staff_bg=$row_section_bg['category_name'];
                //   $staff_bg_details='';
                //   if($staff_bg)
                //   $staff_bg_details='<h5 class="address_content"><strong>Blood Group:</strong> '.$staff_bg.'</h5>';
    
    
                  $sql_section='SELECT id, course_name, degree_name, department_name, course_duration, full_part_time, total_semester, semester_per_year, course_duration, course_department FROM basic_setup_course_tb WHERE id="'.$course_id.'"   AND del=1';
                  $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
                  $row_section=mysqli_fetch_array($result_section);
                  $c_id=$row_section['id'];
                  $course_name=$row_section['course_name'];
                  $degree_name=$row_section['degree_name'];
                  $department_name=$row_section['department_name'];
                  $course_duration=$row_section['course_duration'];
                  $full_part_time=$row_section['full_part_time'];
                  $total_semester=$row_section['total_semester'];
                  $semester_per_year=$row_section['semester_per_year'];
                  $course_duration=$row_section['course_duration'];
                  $course_department=$row_section['course_department'];
    
                  $course_name=stripslashes($course_name);
                  $degree_name=stripslashes($degree_name);
                  $department_name=stripslashes($department_name);
                  $course_duration=stripslashes($course_duration);
                  $full_part_time=stripslashes($full_part_time);
                  $total_semester=stripslashes($total_semester);
                  if($department_name)
                  $department_name=' - ' .$department_name;
                  $degree_name=$degree_name;//.''.$department_name;
                  $name_title='';
                  if($course_name=='P.G')
                  { 
                  $degree_name.="<span style='font-size:21px;'>".$department_name."</span>";
                  $name_title="<span style='font-size: 30px; text-transform: none;'>Dr. </span>";
                  }
                  $academic_year_temp=explode('-',$academic_year);
                  $validity=$academic_year_temp[0]+$course_duration;
    
                  $b_data='APS'.$register_no;
                  
        $accre_image="<img src='../files/certificate/accre_logo.png' width=300 height=90 />";
                  $s_photo_link =  "<img src='".$file_name."' width='218'   />";
                  $s_photo_link1 =  "<img src='".$file_name."'  width='218'/>";
    
    
                  $student_name=ucwords(strtolower($student_name));
                  $s_name_length=strlen($student_name);
                  if($s_name_length<14)
                  $student_name_final="<span style='font-size:43px'>".ucwords(strtolower($student_name))."</span>";
                  else if($s_name_length<20)
                  $student_name_final="<span style='font-size:40px'>".ucwords(strtolower($student_name))."</span>";
                  else if($s_name_length<24)
                  $student_name_final="<span style='font-size:35px'>".ucwords(strtolower($student_name))."</span>";
                  else
                  $student_name_final="<span style='font-size:30px'>".ucwords(strtolower($student_name))."</span>";
    
                  if($course_name=='U.G')
                  {
                //   $front_bg='files/certificate/ug_idcard_front.jpg';
                $front_bg='../files/certificate/AASSET_Card_Front_2.jpg';
                //   $back_bg='files/certificate/idcard_back.jpg';
                $back_bg='../files/certificate/AASSET_Card_Back_copy.jpg';
                  $front_line='../files/certificate/idcard_front_line.png';
                  $back_line='../files/certificate/idcard_back_line.png';
                  }
                  else
                  {
                //   $front_bg='files/certificate/pg_idcard_front.jpg';
                $front_bg='../files/certificate/AASSET_Card_Front_2.jpg';
                //   $back_bg='files/certificate/idcard_back_pg.jpg';
                $back_bg='../files/certificate/AASSET_Card_Back_copy.jpg';
                  $front_line='../files/certificate/idcard_front_line.png';
                  $back_line='../files/certificate/idcard_back_line.png';
                  }
    
                 //<img src="'.$front_bg.'" height="685" width="1063" />
    
                    $id_cards_details.='
                    <div id="idcard">
                     <div id="id_container"><img src="'.$front_bg.'" height="685" width="1063" />
                    
                    <div id="name">
                      <h2 class="id_student_name">NAME: '.$name_title.$student_name_final.'</h2>
                      <h4 class="emp_id">Membership No: '.$register_no.'</h4>
                      
                      <h4 class="emp_id">Year: '.substr($academic_year,0,5).substr($academic_year,-4).'</h4>
                      <h4 class="emp_id">Degree: '.($degree_name?$degree_name:'').'</h4>
                      <h4 class="emp_id">Date of Birth: '.$staff_dob_details.' </h4>
                      <h4 class="emp_id">Mobile: '.$staff_mobile_details.'</h4>
                    </div>
        <div id="sign2"><table width="100%" height="100%" border="0" cellspacing="0" cellpadding="0"> <tr><td valign="bottom">'.$a_principal_signature_image.'</td> </tr></table></div>
       
          
                    <div  style="	position: absolute;
	left: 78px;top: 363px;width: 210px;height: 260px;z-index: 1;overflow: hidden;">'.$s_photo_link.'</div>
        
       
        </div></div>';
    
                  
                  
                      
                      $qrcode_image='';
                       
                        $QRcode_data="Membership.No.: $register_no \n Name: $student_name1 \n Year: ".substr($academic_year,0,5).substr($academic_year,-4)." ";
                        $filename = '../files/qr/alumni_qr_img/'.$register_no.'.png';
                        QRcode::png($QRcode_data, $filename, "M", "10", 2);
                        $qrcode_image="<img src='$filename' width='320px' height='310px' >";
                        
                      
    
                    $id_cards_details.='
                    <div id="idcard">
                    <div id="id_container"><img src="'.$back_bg.'"  height="685" width="1063" style="position:absolute;" /><div id="back_content" style="display:none">
                      <table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
                        <tr>
                          <td valign="top">'.$staff_dob_details.$staff_bg_details.$staff_mobile_details.$address_details.'</td>
                        </tr>
                      </table>
                    </div>
                    
                    <div style="float: right;padding-left: 612px;
  padding-top: 190px;position: absolute;top: 0px;left: 0px;">  '.$qrcode_image.' </div>
                    
                    <div id="if_bottom_content" style="display:none">
              <p class="if_found">if found, please return this card to</p>
              <p class="addr_title">
              ADmin Office, <br>
              Adhiparasakthi Dental College & Hospital</p>
              <p class="addr_text">
              Melmaruvathur, Tamilnadu - 603 319</p>
                    </div>
                    <div id="bphoto_div" style="display:none">'.$s_photo_link1.'</div>
                    <div id="bline_layer" style="display:none"><img src="'.$back_line.'" ></div>
                    
                    </div></div>';
    
                  
               
                  if($row_found_count % 4 == 0){
                    $id_cards_details.='<div style="page-break-before:always">&nbsp;</div> ';
                   }  
                
                  $result_found_count++;
                  $row_found_count++;
              }
             
        			$counter++;
          }

    }
        $html.=$id_cards_details;
    
    $html.='</body>
</html>';


// Create a GD image resource
$image = imagecreatetruecolor(400, 200);

// Set background color (white)
$white = imagecolorallocate($image, 255, 255, 255);
imagefill($image, 0, 0, $white);
$font_path='../fonts/glyphicons-halflings-regular.ttf';
// Render HTML content onto the image
$black = imagecolorallocate($image, 0, 0, 0);
imagettftext($image, 12, 0, 10, 30, $black,$font_path, $html);

// Save the image as PNG file
imagepng($image, 'output.png');


// include_once  '/home/apdchedu/public_html/cis/assets/mpdf/vendor/autoload.php';  
// // Create new MPDF instance
// $mpdf = new \Mpdf\Mpdf([
//     'mode' => 'utf-8', // Set encoding mode
//     'format' => 'A4',
//     'margin_left' => 0,
//     'margin_right' => 0,
//     'margin_top' => 0,
//     'margin_bottom' => 0,
//     'margin_header' => 0,
//     'margin_footer' => 0
// ]);

// $mpdf->WriteHTML($html);
// $mpdf->Output($filename, 'I');
// Output PDF content

// $mpdf->Output('/home/apdchedu/public_html/cis/'.$filename, 'F');
?>