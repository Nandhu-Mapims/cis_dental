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
        
    $f_c_from= $rows['c_from'];
    $f_c_venue= $rows['c_venue'];
    $f_to_dept= explode(',',$rows['to_dept']);
    $f_to_board= explode(',',$rows['to_board']);
     
    $c_signature_list=explode(',',$c_signature);
	
	$f_circular_title=stripslashes($f_circular_title);
	$f_circular_s_title=stripslashes($f_circular_s_title);
	$f_circular_a_for=stripslashes($f_circular_a_for);
	$f_circular_c_format=stripslashes($f_circular_c_format);
	$f_circular_dear_include=stripslashes($f_circular_dear_include);
	$f_circular_address_type=stripslashes($f_circular_address_type);
	$f_circular_description=stripslashes($f_circular_description);
	$f_c_venue=stripslashes($f_c_venue);
	if($f_circular_to_date && $f_circular_to_date!='0000-00-00')$f_circular_to_date=date('d M Y',strtotime($f_circular_to_date));
        
    $scount=sizeof($c_signature_list);
    $talign='center';
    $row_width=100;
    $signature_row='';
    if($scount>0){ 
    $row_width=floor(100/$scount);
    if($scount==1)$talign='right';
    foreach($c_signature_list as $sign_id){
        $sql_sign=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT name, attach FROM  circular_setup WHERE del=1 AND id="'.$sign_id.'"')); 
        $copyto=$sql_sign['name']; 
        $attach=$sql_sign['attach']; 
        $signature_row.='<td align="'.$talign.'" width="'.$row_width.'">
        '.($attach?'<img src="files/certificate/sign/'.$attach.'" class="asignimg" />':'').'
        <p class="asign">'.$copyto.'</p>
        </td>';

    }
    }
    if($signature_row){
        $signature_row='<table cellpadding="0" cellspacing="0" border="0" width="100%" ><tr>'.$signature_row.'</tr></table>';
    }
        
    $f_replace=array( 
    "_insert_student_staff_name_" => "Student/Staff", 
    "_insert_parent_name_" => "All", 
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
       $f_circular_description=str_replace($find_str,$replace_str,$f_circular_description);
    }
        
	
	  
    if($f_circular_c_format=='format3')
    $container_style='background: url(files/certificate/letterhead_color_circular.jpg);  background-size:  100%; ';
    else if($f_circular_c_format=='format2')
    $container_style='background: url(files/certificate/letterhead_bw_circular_bottom.jpg);  background-size:  100%; ';
    else
    $container_style='background: url(files/certificate/letterhead_bw_circular.jpg);  background-size:  100%; ';
	  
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
    $sql_section='SELECT * FROM  circular_setup WHERE del=1 AND c_type="copyto" ORDER BY c_order ASC';
    $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
    while(($row_section=mysqli_fetch_array($result_section))!=false)
    {
    $c_id=$row_section['id'];
    $category_name=$row_section['name'];
    $category_name=stripslashes($category_name); 
    $noticeboard_array[$c_id]=$category_name;
 
    } 
        
 
    $final_student_circular='';
    $total_student_count=0;  
    $total_student_count++;
          
 	$dear_str='';
		if($f_circular_dear_include=='student_name')
			$dear_str='<p><strong> Dear,</strong></p>';
		else if($f_circular_dear_include=='father_name')
			$dear_str='<p><strong> Dear ,</strong></p>';
        
    $csfrom=substr(0,5,$department_array[$f_c_from]);   
        
$copy_to_str='';
$cpcount=0;
if($f_circular_a_for=='staff')
$copy_to_str=(++$cpcount).'.Staff<br>';
if($f_circular_a_for=='student')
$copy_to_str.=(++$cpcount).'.Student<br>';
foreach($f_to_board as $bid){
if($noticeboard_array[$bid])
$copy_to_str.=(++$cpcount).'.'.$noticeboard_array[$bid].'<br>'; 
}
foreach($f_to_dept as $bid){
if($department_array[$bid])
$copy_to_str.=(++$cpcount).'.'.$department_array[$bid].',  '; 
}
if($copy_to_str=='')
$copy_to_str=(++$cpcount).'.Staff<br>'.(++$cpcount).'.Student<br>';

 			
$final_student_circular='<div class="container" style="'.$container_style.'">
<div class="pheader" style="height:auto;"> 
<p class="top_content1" style="text-align:center;">Circular</p> 
<table width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
<tbody> 
<td width="45%" valign="top" align="left" class="top_content1">Ref: CIR/APDCH/'.($csfrom?$csfrom.'/':'').str_pad($f_circular_id,5,'0',STR_PAD_LEFT).'</td>
<td width="45%" valign="top" align="right" class="top_content1">'.date('d.m.Y',strtotime($f_circular_c_date)).'</td>
</tr>
</table>

<p class="top_heading" style="text-align:center; text-decoration:underline;">'.$f_circular_title.'</p>
<p class="top_content" style="text-align:center;">'.$f_circular_s_title.'</p> 
</div>
<div class="pbody" style="height:auto; min-height:500px;"> 
'.($csfrom?'<p>From: '.$department_array[$f_c_from].'</p><br>':'').'
 '.$dear_str.'
 '.$f_circular_description.'
  
'.($f_c_venue?'<p>Venue: '.$f_c_venue.'</p><br>':'').$signature_row.'
</div>
 <p class="top_content1">Copy To:<br>
 '.$copy_to_str.'</p>
 </div>
  ';
	

 
 

    	 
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


$sql_desig=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT A.dept_id FROM dept_authentication AS A INNER JOIN web_account_setup AS B ON A.user_id=B.id WHERE A.del=1 AND B.del=1 AND B.member_id="'.$a_username.'" '));
$u_dept=$sql_desig[0];
if($u_dept)
$final_dept_string=' AND (to_dept="'.$u_dept.'" OR to_dept LIKE "'.$u_dept.',%" OR to_dept LIKE "%,'.$u_dept.'" OR to_dept LIKE "%,'.$u_dept.',%" )';

 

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
			$sql='SELECT * FROM  circular_tb WHERE del=1  AND c_status=1 AND to_date >=DATE(NOW()) '.$final_dept_string.' ORDER BY c_date DESC';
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
      <div class="form-group "> 
      <div class="col-sm-12">
      <button class="btn btn-lg btn-danger pull-right" name="Submit" type="submit" value="Go">Go</button>
      </div>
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
           <div class="col-sm-8"> 
           '.($final_student_circular?' <p>
             Circular generated successfully. Press "Print" button for preview or print.
             </p>':"").'
           </div>
            <div class="col-sm-4">
             '.($final_student_circular?'<input name="Submit2" type="button" class="btn btn-info" id="Submit" onclick="callPrintContent(\'idcard_details_span\',\'0\',\'idcard_style_id\')" value="Print" />':"").'
            </div>
        </div>
        </div>
        </section>
        </div></div>';
        if($final_student_circular)
        echo '<div class="col-sm-12" id="idcard_details_span" style="display:none;">'.$final_student_circular.'</div>';

  }   ?>
      </div>
    </form>
    <textarea id="idcard_style_id" style="display:none;"><?PHP $style_txt="<link href='css/circular.css?v=2' rel='stylesheet' type='text/css' />"; echo htmlentities($style_txt, ENT_QUOTES); ?></textarea>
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
