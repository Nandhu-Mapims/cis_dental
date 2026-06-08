<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$all_region_list='';
if($_SERVER['REQUEST_METHOD']=='POST')
{
 if($_POST['Submit']=='Save' || sizeof($_POST['PositionDelete'])>0)
{
$form_reset=$_POST['form_reset'];
if($_SESSION['check_form_submit']!=$form_reset)
{
$_SESSION['check_form_submit']=$form_reset;
  if($_POST['Submit']=='Save')
{ 
$member_id=$_POST['candidate_id']; 

$sql_section='SELECT A.id, A.title, A.first_name, A.last_name, A.mobile, A.email_id, B.join_date, A.current_location, A.current_place, A.dob  FROM  resumes_tb AS A INNER JOIN telephonic_interview_tb AS B ON A.id=B.candidate_id  WHERE (A.del=1 OR A.del=2) AND A.id="'.$member_id.'" AND A.w_select=1 AND B.del=1 AND B.join_date!="0000-00-00"';	
 
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
if(mysqli_num_rows($result_section)>0)
{
$rows_section = mysqli_fetch_array($result_section);
$cid=$rows_section[0];
$name_title=$rows_section[1];
$first_name=$rows_section[2];
$last_name=$rows_section[3];
$mobile=$rows_section[4];
$email_id=$rows_section[5];
$join_date=$rows_section[6];
$current_location=$rows_section[7];
$current_place=$rows_section[8];
$dob=$rows_section[9]; 
if($name_title=='Mrs.' || $name_title=='Miss.')
$gender='Female';
else
$gender='Male';

$member_name=stripslashes($first_name." ".$last_name);
$mobile=stripslashes($mobile);
$email_id=stripslashes($email_id);
$current_location=stripslashes($current_location);
$current_place=stripslashes($current_place); 
$query_aid="SELECT logo_company_slogan_1,company_fontsize_3 FROM basic_setup_tb Where del = 1" ;
$result_aid=mysqli_query($GLOBALS["__CIS_MYSQLI"], $query_aid);
if($result_aid)
{
$rows_aid = mysqli_fetch_array($result_aid);
$account_id = $rows_aid['logo_company_slogan_1']; 
$account_no_length= $rows_aid['company_fontsize_3'];
$account_id_len=strlen($account_id)+1;
}
$c_password=generate_password( 6 );
$password=trim(encrypt($c_password));

$sql_query="INSERT INTO web_account_setup(member_id, member_name, gender, dob, doj, address_mobile, address_email, cur_address, password,  created_dt, created_ip, created_by) SELECT CONCAT('$account_id',LPAD((substr(member_id,$account_id_len)+1),$account_no_length,'0')) ,  '$member_name', '$gender', '$dob', '$join_date',   '$mobile', '$email_id', '$current_place $current_location', '$password', '$a_user_dt', '$a_user_ip', '$a_username' FROM web_account_setup WHERE del=1 ORDER BY substr(member_id,$account_id_len)+0 DESC LIMIT 0,1";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{
mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE telephonic_interview_tb SET 
	profile_created= "1",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where candidate_id = "'.$cid.'" AND del=1');
	
$sql='SELECT member_id FROM web_account_setup WHERE del=1 AND member_name="'.$member_name.'" AND created_dt="'.$a_user_dt.'" AND created_ip="'.$a_user_ip.'" AND created_by="'.$a_username.'"  ORDER BY id DESC';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
$row=mysqli_fetch_array($result);
$mid=$row[0];
mysqli_query($GLOBALS["__CIS_MYSQLI"], "INSERT INTO web_account_postion(member_id, position, department, region, member_level, from_date, to_date, created_dt, created_ip, created_by) SELECT '$mid', position, department, region, member_level, from_date, to_date, '$a_user_dt', '$a_user_ip', '$a_username' FROM interview_postion WHERE member_id='$cid'");
}
}
if($result)
{
$report='<br><div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,$opt,'Successful',$member_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,$opt,'Unsuccessful',$member_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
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
}
else
{
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}


function generate_password( $length = 6 ) {
$chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()-=+;:?";
$password = substr( str_shuffle( $chars ), 0, $length );
return $password;
}
function encrypt($data_input){ 
    $key = "igrapixkey1";
    $td = mcrypt_module_open('cast-256', '', 'ecb', '');
    $iv = mcrypt_create_iv (mcrypt_enc_get_iv_size($td), MCRYPT_RAND);
    mcrypt_generic_init($td, $key, $iv);
    $encrypted_data = mcrypt_generic($td, $data_input);
    mcrypt_generic_deinit($td);
    mcrypt_module_close($td);
    $encoded_64=base64_encode($encrypted_data);
    return $encoded_64;
} 
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'].$basic_style_details_array['date_range'].$basic_style_details_array['drop_down']; ?>
    <!-- HTML5 shim and Respond.js IE8 support of HTML5 tooltipss and media queries -->
    <!--[if lt IE 9]>
      <script src="js/html5shiv.js"></script>
      <script src="js/respond.min.js"></script>
    <![endif]-->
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
		     <?PHP  echo $breadcrumb_details ;	?>			 
              <div class="row">
			  
			  <?PHP 			  
			  if($bs_sidebar_details !='')
	  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
	  else
	  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
	   ?>
     <div id="top_notification"><div class="top_notification_message"><?PHP echo $report; ?></div></div>
	  
                  <div class="col-lg-12">
				  <section class="panel">
							 
                          <div class="panel-body"> 					  
							  
						  <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" enctype="multipart/form-data">
								  <div class="form-group ">
                                          <label for="news_title" class="control-label col-sm-2">Select Job<span class="text-danger" >*</span></label>
										  <div class="col-sm-3"> 
										  <select class="form-control  input-sm" name="job_ref_no" id="job_ref_no" onChange="<?PHP if($_POST['candidate_id']) echo "candidate_id.value='';" ?> this.form.submit()" >
                                              <option value="">--Select--</option>
											   <?PHP 
$final_job_details=array();
   $sql_sel = "SELECT DISTINCT A.job_ref_no, A.job_title FROM job_post_tb AS A INNER JOIN resumes_tb AS B ON A.job_ref_no=B.job_ref_no INNER JOIN  telephonic_interview_tb AS C ON B.id=C.candidate_id  WHERE A.del = 1 AND A.job_ref_no!='' AND A.job_enable=1 AND (B.del=1 OR B.del=2) AND B.w_select=1 AND C.del=1  AND C.telephonic_sel=1 AND C.technical_schedule!='0000-00-00 00:00:00' AND C.technical_sel=1 AND C.general_sel=1 AND C.send_offer=1 AND C.join_date!='0000-00-00' AND C.profile_created=0 ORDER BY A.id DESC"; 
	$result_sel = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sel); 
	while (($rows_sel=mysqli_fetch_array($result_sel))!=false)
	{ 
	 $job_ref_no =$rows_sel['job_ref_no'];
	 $job_title =$rows_sel['job_title'];
	 $job_title=stripslashes($job_title);
 
	if($_REQUEST['job_ref_no']==$job_ref_no)
	{
	$final_job_details['job_id']=$job_ref_no;
	$final_job_details['job_title']=$job_title;
	 echo"<option value='$job_ref_no' selected>$job_ref_no - $job_title</option>"; 
	 }
	else
	 echo"<option value='$job_ref_no'>$job_ref_no - $job_title</option>";
 	
		}
											  ?>
                                            </select>
                                          </div>
                                  </div>	
								  
								  
						<?PHP if($_REQUEST['job_ref_no'] && $final_job_details['job_id']) { ?>		  
								  
								  <div class="form-group ">
                                          <label for="news_title" class="control-label col-sm-2">Select Candidate<span class="text-danger" >*</span></label>
										  <div class="col-sm-3"> 
										  <select class="form-control  input-sm" name="candidate_id" id="candidate_id" onChange="this.form.submit()" >
                                              <option value="">--Select--</option>
											   <?PHP 
											   
	  $job_id_ref=$_REQUEST['job_ref_no'];									
      $sql_section='SELECT A.id,  A.title, A.first_name, A.last_name, A.mobile, A.email_id, B.join_date, B.profile_created  FROM  resumes_tb AS A INNER JOIN telephonic_interview_tb AS B ON A.id=B.candidate_id  WHERE (A.del=1 OR A.del=2) AND A.job_ref_no="'.$job_id_ref.'" AND A.w_select=1 AND B.del=1  AND B.telephonic_sel=1 AND B.technical_schedule!="0000-00-00 00:00:00" AND B.technical_sel=1 AND B.general_sel=1 AND B.send_offer=1 AND B.join_date!="0000-00-00" AND B.profile_created=0  ORDER BY B.profile_created ASC, A.first_name ASC, A.last_name ASC';	
      $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section); 
	  while(($row_section=mysqli_fetch_array($result_section))!=false)
	   {			
			$c_id=$row_section[0];
			$title=$row_section[1];
			$first_name=$row_section[2];
			$last_name=$row_section[3];
			$mobile=$row_section[4];
			$email_id=$row_section[5];
			$join_date=$row_section[6];
			$profile_created=$row_section[7];
			$name=$title." ".$first_name." ".$last_name; 
			 
			if($c_id==$_POST['candidate_id'])
			{
			if($join_date!='0000-00-00' && $join_date)
			$join_date=date('d-m-Y');
			else
			$join_date='';
			$final_job_details['cid']='C'.str_pad($c_id,4,'0',STR_PAD_LEFT);
			$final_job_details['name']=stripslashes($name);
			$final_job_details['mobile']=stripslashes($mobile);
			$final_job_details['email']=stripslashes($email_id); 
			$final_job_details['profile_created']=stripslashes($profile_created);
			$final_job_details['join_date']=$join_date;
			
			echo '<option value="'.$c_id.'" selected title="'.stripslashes($email_id).'" >C'.str_pad($c_id,4,'0',STR_PAD_LEFT).' - '.stripslashes($name).'</option>';
			}
			else
			echo '<option value="'.$c_id.'" title="'.stripslashes($email_id).'" >C'.str_pad($c_id,4,'0',STR_PAD_LEFT).' - '.stripslashes($name).'</option>';
			
     } 
											  ?>
                                            </select>
                                          </div>
                                  </div>				    
							
<?PHP 	 
$member_id_ref=$_POST['candidate_id'];
if($member_id_ref )	
{
				echo '<div class="form-group">
				<label class="col-sm-2">Job
				</label><div class="col-sm-8">'.$final_job_details['job_id'].' | '.$final_job_details['job_title'].'</div>
				</div>
				<div class="form-group">
				<label class="col-sm-2">Candidate
				</label>
				<div class="col-sm-8">'.$final_job_details['cid'].' | '.$final_job_details['name'].'</div>
				</div>
				<div class="form-group">
				<label class="col-sm-2">Mobile
				</label>
				<div class="col-sm-8">'.$final_job_details['mobile'].'</div>
				</div>
				<div class="form-group">
				<label class="col-sm-2">Email
				</label>				
				<div class="col-sm-8">'.$final_job_details['email'].'</div>
				</div>';



$sqlp='SELECT * FROM  interview_postion WHERE del=1 and member_id="'.$member_id_ref.'" ORDER BY id ASC ';
$resultp=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sqlp);
$total_counterp=mysqli_num_rows($resultp);
if($total_counterp>0)
{

echo '<div class="row">
<div class="col-sm-12">
<table class="table table-hover" id="sample_2">
<thead>
<tr>                               
<th class="col-sm-2">Region</th>
<th class="col-sm-2">Department</th>
<th class="col-sm-2">Position</th>
<th class="col-sm-2">Level</th>
<th class="col-sm-2">From</th>
<th class="col-sm-2">To</th> 
</tr>
</thead>
<tbody>';

$counter=0;
while(($rowp=mysqli_fetch_array($resultp))!=false)
{
$mposition=$rowp['position'];
$mregion=$rowp['region'];
$department=$rowp['department'];

$amember_level=$rowp['member_level'];
$afrom_date=$rowp['from_date'];
$ato_date=$rowp['to_date'];

if($afrom_date && $afrom_date!='0000-00-00')
$afrom_date=date('d-m-Y',strtotime($afrom_date));
else
$afrom_date='';

if($ato_date && $ato_date!='0000-00-00')
$ato_date=date('d-m-Y',strtotime($ato_date));
else
$ato_date='';


$sql_position='SELECT position FROM  web_positions_setup WHERE del=1 and id = "'.$mposition.'"';
$result_position=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_position);
$row_position=mysqli_fetch_array($result_position);		
$position_name=$row_position['position'];

$sql_level='SELECT level_title FROM web_member_level_setup WHERE del=1 and id = "'.$amember_level.'"';
$result_level=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_level);
$row_level=mysqli_fetch_array($result_level); 
$amember_level=$row_level['level_title']; 


$region_list=explode(',',$mregion);
$region_list_details='';
foreach($region_list as $val)
{
if($val!='')
{
$sql_region='SELECT region  FROM web_region_setup WHERE del=1 AND region_id="'.$val.'"';
$result_region=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_region);
$row_region=mysqli_fetch_array($result_region);
$reg=$row_region['region'];	
$region_list_details.=$reg.', ';
}
}
$region_list_details=substr($region_list_details,0,-2);

$department_list=array();
$department_list=explode(',',$department);
$department_list_details='';
foreach($department_list as $val)
{
if($val!='')
{
$sql_region='SELECT department  FROM web_positions_dept WHERE del=1 AND id="'.$val.'"';
$result_region=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_region);
$row_region=mysqli_fetch_array($result_region);
$reg=$row_region['department'];	
$department_list_details.=$reg.', ';
}
}
$department_list_details=substr($department_list_details,0,-2);

echo ' 							 
<tr class="odd gradeX">                              
<td>'.$region_list_details.'</td>
	<td>'.$position_name.'</td>
<td>'.$department_list_details.'</td> 

<td>'.$amember_level.'</td>
<td>'.$afrom_date.'</td>
<td>'.$ato_date.'</td>								
</tr> ';
}			

echo '</tbody></table></div></div>';

}
							
						
 			 
echo ' 
   <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Save" >Approve</button>  <input type="hidden" name="form_reset" value="'.date('His').rand(0000,1111).'" />
                                          </div>
                                      </div>
									  ';	
}
}
?>
                                  </form>
                              </div>
						  <?PHP  echo $report ?>
						   </div>
                      </section></div>
                
				  </aside> 
							  
              </div>
          </section>
      </section>
      <!--main content end-->
  </section>
  <span id="update_script">  </span>
  <?PHP     echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'].$basic_js_details_array['date_range'].$basic_js_details_array['advance'].$basic_js_details_array['drop_down']; ?>
<script>$(document).ready(function() {
$('.join_datepicker').datepicker({startDate: "<?PHP    echo date('d-m-Y') ?>", format: "dd-mm-yyyy", autoclose: true });
<?PHP  echo $region_js ?>   <?PHP echo $date_reference_details; ?>});

//////////////////////////Row Add//////////////////////////
function call_add_position()
{
          var tbl = document.getElementById('sample_2');
          var lastRow = tbl.rows.length;
		  var position_option='<?PHP  echo addslashes($position_option); ?>';
		  var region_option='<?PHP   echo addslashes($region_option); ?>';
		  var levels_option='<?PHP   echo addslashes($levels_option); ?>';
		  
		  
          var iteration = lastRow;
		  var it = parseInt(iteration)-1
          var row = tbl.insertRow(lastRow);
		  row.className='odd gradeX';
	    
		var cellTwo = row.insertCell(0);	 
	       cellTwo.innerHTML ='<select class="form-control  input-sm" name="region_'+it+'[]" multiple="multiple" id="region'+it+'" required >'+region_option; 
		  
		   var cellTwo = row.insertCell(1); 
	       cellTwo.innerHTML ='<select class="form-control  input-sm" name="position[]" id="position[]" required onChange="call_department(this.value,'+it+')" ><option value="">--Select--</option>'+position_option;
		   
		   var cellTwo = row.insertCell(2);	 
		   cellTwo.id='depart_'+it;	 	
	       cellTwo.innerHTML ='<select class="form-control  input-sm" name="department_'+it+'[]" multiple="multiple" id="department'+it+'" required ></select>'; 	  
		  
		   var cellTwo = row.insertCell(3);	 
	       cellTwo.innerHTML ='  <select class="form-control  input-sm" name="member_level[]" id="member_level'+it+'" required ><option value="">--Select--</option>'+levels_option; 
		  
		 var cellTwo = row.insertCell(4);	 
	       cellTwo.innerHTML ='<input id="from_date_'+it+'"  name="from_date[]" type="text" size="50"  maxlength="10" class="form-control mdatepicker  input-sm"  >'; 
		   
		   var cellTwo = row.insertCell(5);	 
	       cellTwo.innerHTML ='<input id="to_date_'+it+'"  name="to_date[]" type="text" size="50"  maxlength="10" class="form-control mdatepicker  input-sm"  >';  
		  
		  
		  
		  $('.fbutton_add').remove();
		  
		  var cellTwo = row.insertCell(6);	
		  cellTwo.className='col-sm-2';	
	      var el = document.createElement('span');
		  el.innerHTML = '<input name="button" id="button_'+(iteration)+'" type="button" class="btn btn-info fbutton_add" onClick="call_add_position()" value="+" />';
		  cellTwo.appendChild(el);
		  
		  

        $("#region"+it).dropdownchecklist({firstItemChecksAll: true});
	$("#department"+it).dropdownchecklist({firstItemChecksAll: true});
	$( "#update_script" ).append(unescape('%3Cscript%3E')+'$(document).ready(function() {  $("#from_date_'+it+'").datepicker({format: "dd-mm-yyyy", autoclose: true, todayHighlight: true }); $("#to_date_'+it+'").datepicker({format: "dd-mm-yyyy", autoclose: true, todayHighlight: true }); $("#from_date_'+it+'").change(function() {var fdt=$("#from_date_'+it+'").val();if(fdt){$("#to_date_'+it+'").datepicker("remove");$("#to_date_'+it+'").datepicker({format: "dd-mm-yyyy", startDate: fdt, autoclose: true, todayHighlight: true });}}); $("#to_date_'+it+'").change(function() {var fdt=$("#to_date_'+it+'").val();if(fdt){$("#from_date_'+it+'").datepicker("remove");$("#from_date_'+it+'").datepicker({format: "dd-mm-yyyy", endDate: fdt, autoclose: true, todayHighlight: true });}}); });'+unescape('%3C/script%3E')); 
		   
 }
 
 
 function call_department(position,id)
{
$('#depart_'+id).html('<div class="col-sm-10"> <select class="form-control  input-sm" name="department_'+id+'[]" multiple="multiple" id="department'+id+'" required > </select></div>');

if(position!='')
{	
$.ajax({
		type:"GET",
		url:"account_add_more.php?position="+position+"&flag=1",
		cache:false,
		async: false,
		success:function(rsponse)
		{
			var array_return = rsponse.split( "^" );	
			document.getElementById('depart_'+id).innerHTML='<select class="form-control  input-sm" name="department_'+id+'[]" multiple="multiple" id="department'+id+'" required ><option value="">All</option>'+array_return+'</select>';	
			$('#ddcl-department'+id).remove();
            $('#ddcl-department'+id+'-ddw').remove();
		    $("#department"+id).dropdownchecklist({firstItemChecksAll: true});	
		}
	});	
}

}

</script>
  </body>
</html>