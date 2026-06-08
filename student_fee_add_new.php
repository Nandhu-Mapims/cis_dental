<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND id=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
$academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
$academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year']; 
$application_format_array=array();
$update_slip_flag=0;
$final_fee_name_details=array(); 
$fee_scholar_array=array();
$sql="SELECT * FROM  fee_label_master WHERE  del=1 ORDER BY fee_order ASC";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
while(($rows=mysqli_fetch_array($result))!=false)
{
$id=$rows['id'];
$category_name=$rows['fee_name'];
$is_scholar=$rows['is_scholar']; 
if($is_scholar==1){  $fee_scholar_array[]=$id; } 
$final_fee_name_details[$id]=stripslashes($category_name); 
}
$fee_bank_details=array();
$sql="SELECT * from fee_bank_master WHERE del=1  ORDER BY bank_id ASC";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
while(($rows=mysqli_fetch_array($result))!=false)
{
$id=$rows['id'];
$bank_id=$rows['bank_id'];
$bank_name=$rows['bank_name']; 
$bank_ptxt=$rows['bank_ptext']; 
$acc_no=$rows['cbi_acc_no'];  
$fee_bank_details[$id]['name']=stripslashes($bank_name); 
$fee_bank_details[$id]['ptxt']=stripslashes($bank_ptxt); 
$fee_bank_details[$id]['acc_no']=stripslashes($acc_no); 
$kval=$bank_ptxt;
$fee_bank_details['key'][$kval]=$id; 
}


if($_SERVER['REQUEST_METHOD']=='POST')
{
	$application_format_array=array();

if($_POST['delete']=='Confirm'){
    
$group_id=$_POST['confirm'];


$sql_query='UPDATE fee_slip_tb SET
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where group_id = "'.$group_id.'" AND del=1 ';

$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{ 

$report='<div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are deleted...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Successful',$group_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Unsuccessful',$group_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

    
}
else{
	$sql_c_academic='SELECT * FROM basic_banner_tb WHERE del=1 AND id=1';
	$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
	$row_c_academic=mysqli_fetch_array($result_c_academic);
	$banner_image=$row_c_academic['banner_image'];
	if($banner_image)
	{
	$application_format_array['header_format']="<img src='img/global_images/$banner_image'  width='350'   />";
	}
	include_once("files/certificate/barcode.inc.php");

	$flag_value=$_POST['flag_value'];
if(($_POST['Submit']=='Submit' || $_POST['Submit']=='Submit_Print'))
{
$form_reset=$_POST['form_reset'];
if($_SESSION['check_form_submit']!=$form_reset)
{

$_SESSION['check_form_submit']=$form_reset;

$paid_date=$_POST['paid_date'];
$a_no=$_POST['a_no'];
$course_id=$_POST['course_id'];
$fee_counter=$_POST['fee_counter'];
$admission_year=$_POST['admission_year'];
$paid_date=date('Y-m-d',strtotime($paid_date));

$fee_paid=$_POST['fee_paid'];
$fee_id=$_POST['fee_id'];
$fee_class_year=$_POST['fee_class_year'];
$fee_academic_year=$_POST['fee_academic_year'];
$fee_academic_batch=$_POST['fee_academic_batch'];
$fee_type=$_POST['fee_type'];
$payment_no=$_POST['payment_no'];
$fee_name=$_POST['fee_name'];
$tfee_amount=$_POST['tfee_amount'];
$balance_amount=$_POST['balance_amount'];
$fee_amount=$_POST['fee_amount'];
$fee_fine=$_POST['fee_fine'];

$amount_type=$_POST['amount_type'];

$otherte=$_POST['otherte'];
$fivete=$_POST['fivete'];
$onehu=$_POST['onehu'];
$fivehu=$_POST['fivehu'];
$oneth=$_POST['oneth'];

$cheque_no=$_POST['cheque_no'];
$cheque_date=$_POST['cheqcheque_dateue_date'];
$cheque_bank_name=$_POST['cheque_bank_name'];
$cheque_amount=$_POST['amount'];
$fee_odd_even=$_POST['fee_odd_even'];

$bank_ref_no=$_POST['bank_ref_no'];
$bank_date=$_POST['bank_date'];
$bank_amount=$_POST['bank_amount'];
$slip_id=$_POST['slip_id'];

 
if($amount_type=='Bank' || $amount_type=='RTGS/NEFT')
$amount_details=$bank_ref_no.'^^^'.$bank_date.'^^^'.$bank_amount;
else if($amount_type=='Cash')
$amount_details=$otherte.'^^^'.$fivete.'^^^'.$onehu.'^^^'.$fivehu.'^^^'.$oneth;
else
$amount_details=$cheque_no.'^^^'.$cheque_date.'^^^'.$cheque_amount.'^^^'.$cheque_bank_name;

$payment_type_label='';
if($amount_type=='Bank' || $amount_type=='RTGS/NEFT')
{
if($bank_ref_no)
$payment_type_label='<br>T.No: '.$bank_ref_no;
if($bank_date )
$payment_type_label.='<br>Date: '.$bank_date; 
if($bank_amount)
$payment_type_label.='<br>Amount: '.$bank_amount; 
}
else if($amount_type=='Cheque' || $amount_type=='D.D'){
if($amount_type=='Cheque' && $cheque_no)
$payment_type_label='<br>Cheque No: '.$cheque_no;
if($amount_type=='D.D' && $cheque_no)
$payment_type_label='<br>D.D No: '.$cheque_no;
if($cheque_date )
$payment_type_label.='<br>Date: '.$cheque_date;
if($cheque_bank_name)
$payment_type_label.='<br>Bank: '.$cheque_bank_name;
if($cheque_amount)
$payment_type_label.='<br>Amount: '.$cheque_amount;	
}



$fee_type_details=array();
$fee_id_array_details=array();
$fee_paid_details=array();
for($x=0;$x<sizeof($fee_amount);$x++)
{
if($fee_paid[$x]==1 && $fee_type[$x] && $fee_id[$x])
{
$fine_amt='fine_amount_'.$fee_type[$x];
$tot_amt='total_fee_amount_'.$fee_type[$x];
$final_tot_amt='total_amount_'.$fee_type[$x];
$dis_amt='discount_amount_'.$fee_type[$x];
$dis_details='discount_details_'.$fee_type[$x];

$fine_amt=$_POST[$fine_amt];
$tot_amt=$_POST[$tot_amt];
$final_tot_amt=$_POST[$final_tot_amt];
$dis_amt=$_POST[$dis_amt];
$dis_details=$_POST[$dis_details];

$ftype=$fee_type[$x];
$fee_type_details[$ftype]='Yes';
$fee_id_array_details[$ftype][]=$fee_id[$x];
$fee_paid_details[$ftype][$fee_id[$x]]['cyear']=$fee_class_year[$x];
$fee_paid_details[$ftype][$fee_id[$x]]['acyear']=$fee_academic_year[$x];
$fee_paid_details[$ftype][$fee_id[$x]]['abatch']=$fee_academic_batch[$x];
$fee_paid_details[$ftype][$fee_id[$x]]['payment']=$payment_no[$x];
$fee_paid_details[$ftype][$fee_id[$x]]['name']=$fee_name[$x];
$fee_paid_details[$ftype][$fee_id[$x]]['slip_id']=$slip_id[$x];
$fee_paid_details[$ftype][$fee_id[$x]]['fee']=$tfee_amount[$x];
$fee_paid_details[$ftype][$fee_id[$x]]['balance']=$balance_amount[$x];
$fee_paid_details[$ftype][$fee_id[$x]]['paid']=$fee_amount[$x];
$fee_paid_details[$ftype][$fee_id[$x]]['fee_fine']=$fee_fine[$x];

$fee_paid_details[$ftype][$fee_id[$x]]['total']=$tot_amt;
$fee_paid_details[$ftype][$fee_id[$x]]['fine']=$fine_amt;
$fee_paid_details[$ftype][$fee_id[$x]]['ftotal']=$final_tot_amt;

$fee_paid_details[$ftype][$fee_id[$x]]['dis']=$dis_amt;
$fee_paid_details[$ftype][$fee_id[$x]]['dis_det']=$dis_details;

}
}
if($a_no && $course_id && $admission_year)
{
foreach($fee_type_details as $ftype=>$fval)
{
if(sizeof($fee_id_array_details[$ftype])>0)
{
$fee_type_list_array=array();
$fee_type_name_arr=array();
$f_count=0;
$sqlt="SELECT * from fee_type_master WHERE del=1 AND id='$ftype'";
$resultt=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sqlt);
$rowst=mysqli_fetch_array($resultt);
$rfee_id=$rowst['fee_id'];
$rfee_type=$rowst['fee_type'];
$siz=strlen($rfee_id)+1;

$rowstm=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT ( substr(receipt_no,$siz)+1 ) FROM student_fee WHERE receipt_no LIKE '$rfee_id%' AND del=1 ORDER BY substr(receipt_no,$siz)+0 DESC LIMIT 0,1"));
$pad_len=strlen($rowstm[0])+0;
if($pad_len<3)
$pad_len=3;


$query_last= "SELECT CONCAT('$rfee_id',LPAD((substr(receipt_no,$siz)+1),$pad_len,'0'))  FROM student_fee WHERE receipt_no LIKE '$rfee_id%' AND del=1 ORDER BY substr(receipt_no,$siz)+0 DESC LIMIT 0,1";
$result_last = mysqli_query($GLOBALS["__CIS_MYSQLI"], $query_last);
$row_last = mysqli_fetch_array($result_last);
$ref_receipt_no =$row_last[0];
if($ref_receipt_no=='')
$ref_receipt_no=$rfee_id.'001';
$total_fine_amount=0;
$total_discount_amount=0;
foreach($fee_id_array_details[$ftype] as $feeid)
{
$sql="INSERT INTO  student_fee( receipt_no, paid_date, register_no, course_id, admission_year, academic_year, academic_batch, class_year, fee_id, fee_name, payment_no, fee_amount,  fee_fine, amount, fine_amount, total_amount, amount_type, amount_details,  discount_amount, discount_details, slip_id, created_dt, created_ip, created_by) VALUES('$ref_receipt_no', '$paid_date', '$a_no', '$course_id', '$admission_year', '".$fee_paid_details[$ftype][$feeid]['acyear']."',   '".$fee_paid_details[$ftype][$feeid]['abatch']."',  '".$fee_paid_details[$ftype][$feeid]['cyear']."', '".$feeid."', '".addslashes($fee_paid_details[$ftype][$feeid]['name'])."', '".$fee_paid_details[$ftype][$feeid]['payment']."', '".$fee_paid_details[$ftype][$feeid]['paid']."', '".$fee_paid_details[$ftype][$feeid]['fee_fine']."',  '".$fee_paid_details[$ftype][$feeid]['total']."', '".$fee_paid_details[$ftype][$feeid]['fine']."', '".$fee_paid_details[$ftype][$feeid]['ftotal']."', '$amount_type', '$amount_details', '".$fee_paid_details[$ftype][$feeid]['dis']."', '".$fee_paid_details[$ftype][$feeid]['dis_det']."', '".addslashes($fee_paid_details[$ftype][$feeid]['slip_id'])."', '$a_user_dt', '$a_user_ip', '$a_username' )";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);


if($fee_paid_details[$ftype][$feeid]['payment']==1 && $fee_paid_details[$ftype][$feeid]['fee']<=$fee_paid_details[$ftype][$feeid]['paid'])
$fee_type_name_arr[]=$final_fee_name_details[$fee_paid_details[$ftype][$feeid]['name']];
else if($fee_paid_details[$ftype][$feeid]['payment']==1 && $fee_paid_details[$ftype][$feeid]['fee']>$fee_paid_details[$ftype][$feeid]['paid'])
$fee_type_name_arr[]=$final_fee_name_details[$fee_paid_details[$ftype][$feeid]['name']].' - Part Payment';
else if($fee_paid_details[$ftype][$feeid]['payment']>1)
$fee_type_name_arr[]=$final_fee_name_details[$fee_paid_details[$ftype][$feeid]['name']].' - Balance Amount';

$total_fine_amount=$fee_paid_details[$ftype][$feeid]['fine'];
$total_discount_amount=$fee_paid_details[$ftype][$feeid]['dis'];
$fee_type_list_array[$f_count][0]=$final_fee_name_details[$fee_paid_details[$ftype][$feeid]['name']];
$fee_type_list_array[$f_count][1]=$fee_paid_details[$ftype][$feeid]['paid'];
$f_count++;

}

if($_POST['Submit']=='Submit_Print')
{

if($total_fine_amount>0)
{
$fee_type_name_arr[]='Fine';
$fee_type_list_array[$f_count][0]='Fine';
$fee_type_list_array[$f_count][1]=$total_fine_amount;
$f_count++;
}
if($total_discount_amount>0)
{
$fee_type_name_arr[]='Concession';
$fee_type_list_array[$f_count][0]='Concession';
$fee_type_list_array[$f_count][1]=-$total_discount_amount;
$f_count++;
}



$sql_search="SELECT * FROM student_profile_tb WHERE del=1 AND register_no='$a_no'";
$result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_search);
$row_search=mysqli_fetch_array($result_search);
$student_name=$row_search['student_name'];
$student_initial=$row_search['student_initial'];
$father_name=$row_search['father_name'];
$father_initial=$row_search['father_initial'];
$course_id=$row_search['course_id'];
$admission_year=$row_search['academic_year'];




$sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1 AND id="'.$course_id.'"';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
$row_section=mysqli_fetch_array($result_section);
$ref_course_name=$row_section['course_name'];
$full_part_time=$row_section['full_part_time'];
$degree_name=$row_section['degree_name'];
$department_name=$row_section['department_name'];
$course_duration=$row_section['course_duration'];




$student_name=ucwords($student_name).' '.strtoupper($student_initial);
$degree_name=ucwords($degree_name).' '.strtoupper($department_name).$section_name.' '.$admission_year;



$bar= new BARCODE();
	if($bar==false)
	{
		die($bar->error());
	}
	$barnumber=$ref_receipt_no;  // Data
	$encode='CODE128';
	$bar->setSymblogy($encode);
	$bar->setHeight(30);  // Height
	$bar->setScale(1);    // Scale
	$bar->setHexColor('#230000','#FFFFFF');  // Font Color && Bg Color
	$return = $bar->genBarCode($barnumber,'png',$b_data); //file_type, File Name

$barcode_image="<img src='files/certificate/images/$b_data.png' />";
$ref_total_fee_amount=0;
for($f=0;$f<sizeof($fee_type_list_array);$f++)
{
$ref_total_fee_amount+=$fee_type_list_array[$f][1];
}


$fee_name_str_label='FEE RECEIPT';
$print_content_temp='';
if($ref_total_fee_amount>0)
{
$feename_string=' For  '.implode(' & ',$fee_type_name_arr).'<br>';


$print_content_temp.='<div id="container" style="min-height:512px;width:100%; height:auto;">
  <table align="center" border="0" cellpadding="2" cellspacing="2" width="100%">
	<tbody>
	<tr>
	  <td colspan="2" valign="top">
	  <div id="top">
	  <table border="0" cellpadding="2" cellspacing="2" width="100%" >
  <tbody><tr>
	  <td height="92" valign="middle"  ><h2>'.$application_format_array['header_format'].'</h2></td>
	  <td colspan="3"  align="center"  valign="middle" ><p class="receipt"   style="font-size:16px;"><strong>'.$fee_name_str_label.'</strong></p></td>
	  </tr>
</tbody></table>
	  </div></td>
	</tr>
	<tr>
	  <td colspan="2" height="81"><table border="0" cellpadding="2" cellspacing="2" width="85%"  align="center" >
		<tbody>
		  <tr>
			<td valign="top"><table align="right" border="0" cellpadding="2" cellspacing="2" width="100%">
			  <tbody>
			  
			
			<tr>
				  <td align="left" valign="middle" width="40%" ><p class="content3"  ><strong>Receipt No:</strong> '.str_replace($receipt_replace,$receipt_replace.'',$ref_receipt_no).'</p></td>
				  
				  <td align="left" valign="middle"  ><p class="content3"  ><strong>-</strong>'.$challan_no.'</p></td>
				  <td align="left" valign="middle" width="30%" ><p class="content3"  ><strong>Date:</strong> '.date('d-m-Y', strtotime($paid_date)).'</p></td>
				</tr>
					<tr>
				  <td align="left" valign="middle" colspan="3" ><p class="content3"  ><strong>Student Name:</strong> '.$student_name.'</p></td>
				</tr>
					<tr>
				  <td align="left" valign="middle" colspan="3" ><p class="content3"  ><strong></strong> '.$a_username.' | '.$degree_name.'</p></td>
				</tr>
			  </tbody>
			</table></td>
		  </tr>
	  </tbody></table></td>
	</tr>
	<tr>
	  <td colspan="2"><table class="fees_table" align="right" border="0" cellpadding="0" cellspacing="0"  width="85%"  align="center" >
		<tbody>
		 <tr>
			<td class="fees_table_td" align="center" bgcolor="#F0F0F0"   valign="middle" width="37%" style="border-bottom:thin solid #d4d4d4;border-right:thin solid #d4d4d4;"><p class="name"> Particulars
			</p></td>
			<td class="fees_table_td" align="center" bgcolor="#F0F0F0" valign="middle" width="21%" style="border-bottom:thin solid #d4d4d4"><p class="name">Amount (Rs.)</p>
			  </td>
		  </tr>
		  <tr>
			<td class="fees_table_td" align="left" padding-left="15px" bgcolor="#FFFFFF" valign="middle"  width="37%"  style="padding-top:15px;padding-bottom:15px;border-bottom:thin solid #d4d4d4;border-right:thin solid #d4d4d4"><p class="name">
			 '.$feename_string.'</p></td>
			<td class="fees_table_td" align="center" bgcolor="#FFFFFF" valign="middle" width="21%" style="border-bottom:thin solid #d4d4d4;" ><p class="name"><strong>'.IND_money_format($ref_total_fee_amount).'</strong></p>
			  </td>

		  </tr>
		  <tr>
		  <td colspan="2" class="fees_table_td" align="left" bgcolor="#FFFFFF" valign="middle" height="50">	<p class="name">In words: ' . ucwords(convertNumberToWords($ref_total_fee_amount)) . ' Rupees only. </p></td></tr>
		  </tbody>
	  </table></td>
	</tr>
	
	<tr>
	  <td height="115">
	  <table border="0" cellpadding="0" cellspacing="0" width="85%"  align="center">
		<tbody>
		 <tr height="45" width="100%">
		<td class="fees_table_td" align="left" bgcolor="#FFFFFF" valign="middle" height="50"><p class="name"><strong>Received by: </strong>'.(($amount_type=='Online' && $slip_id!='')?'Online':$amount_type).'<br> '.$payment_type_label.'<br>'.(($amount_type=='Online')?'Transaction No: ':$amount_type).' '.$transaction_slip_no.'</p></td>
		<td align="center" width="37%"><img src="img/seal.png" class="seal" style="margin-left:160px;"></td>
			
		  </tr>
		

	
		<tr>
		  <td height="67" align="left" colspan="2" style="padding-left:5px;font-size:11px;display:none;"> Note: Parents are requested to preserve this receipt for future clarifications in respect of fee paid by you.  Fee once paid will not be refunded or transferred.  Cheque subject to realization.Its a computer generated receipt.</td>
		  
		  </tr>
	  </tbody></table></td>
	</tr>
	<tr><td style="border-bottom:thin solid #d4d4d4;" width=100%></td></tr>
  </tbody></table>
</div>

';


$final_receipt_content.='<div id="container">'.$print_content_temp.'</div>';

}

if($update_slip_flag==0)
{
    $update_slip_flag=1;
 $slip_group=$_POST['slip_group'];
mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE fee_slip_tb SET
	f_status= "1", 
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where group_id = "'.$slip_group.'" AND f_status=0');
	

}
	
										 
 ////////////Update Log///////////////
$log_object=array($url_ref,'Add & Print','Successful',$ref_receipt_no,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);

}
else if($result && $_POST['Submit']=='Submit')
{

if($update_slip_flag==0)
{
    
    $update_slip_flag=1;
 $slip_group=$_POST['slip_group'];
mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE fee_slip_tb SET
	f_status= "1", 
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where group_id = "'.$slip_group.'" AND f_status=0');
}
 ////////////Update Log///////////////
$log_object=array($url_ref,'Add','Successful',$ref_receipt_no,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);

$report = "<div id='bottom_error_message'><p class='correct'>Added Successfully...</p></div>";
	$report_top = "<p class='top_correct'>Added Successfully...</p>";



}


}
}
}







}

}

}

$slip_group=$_POST['slip_group'];
}
else
{
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}





$slip_group=$_POST['slip_group'];

$admission_no='';
$admn_pdate_details='';
$final_rfee_total=0; 
$final_rfee_flag=1;

$final_slip_paid=array();
if($slip_group)
{
$slip_group=addslashes($slip_group); 
$sql_subc=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT register_no, group_id, slip_details, paid_date FROM  fee_slip_tb WHERE  del=1 AND group_id='$slip_group'   "));

$admission_no=$sql_subc[0]; 
$admission_gid=$sql_subc[1]; 
$admn_slip_details=$sql_subc[2]; 
$admn_pdate_details=$sql_subc[3];  
$final_slip_paid=json_decode($admn_slip_details, true);  
}
     
    
if($admission_no && $admn_pdate_details)
{	
$paid_date_ref=$admn_pdate_details;
if($paid_date_ref)
$paid_date_ref=strtotime($paid_date_ref);
else
$paid_date_ref=strtotime(date('Y-m-d'));

$sql_search="SELECT * FROM student_profile_tb WHERE del=1 AND register_no='$admission_no' ORDER BY created_dt DESC";
//echo $sql_search;
$result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_search);
$row_search=mysqli_fetch_array($result_search);
$report='';
if(mysqli_num_rows($result_search)>0)
{
$course_id=$row_search['course_id'];
$st_id=$row_search['id'];
$register_no=$row_search['register_no'];
$student_name=$row_search['student_name'];
$student_initial=$row_search['student_initial'];
$admission_date=$row_search['admission_date'];
$admission_year=$row_search['academic_year'];
$admission_source=$row_search['admission_source'];
$scholar_ship=$row_search['scholar_ship'];
$stu_tf_amount=$row_search['tf_amount'];
$stu_acmec_amount=$row_search['acmec_amount'];
    
$caste_scholar_ship=($row_search['first_graduate']==1?'firstgraduate':$row_search['caste_scholar_ship']);

$generated_date=date('Y-m-d',$paid_date_ref);
$room_query="SELECT A.room_id, C.block_id FROM hostel_rooms_tb AS A INNER JOIN  student_hostel_tb AS B ON A.id=B.room_no INNER JOIN hostel_blocks_tb AS C ON B.block_no=C.id
where  A.del =1 AND B.del =1 AND C.del =1 AND B.s_id='$st_id'  AND (B.to_month>='$generated_date' OR B.to_month='0000-00-00') " ;
$room_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $room_query);
$room_rows = mysqli_fetch_array($room_result);
$room_id = $room_rows[0];
$block_id = $room_rows[1];

$student_name=trim(stripslashes($student_name).' '.stripslashes($student_initial));
$sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1 AND id="'.$course_id.'"';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
$row_section=mysqli_fetch_array($result_section);
$ref_course_name=$row_section['course_name'];
$full_part_time=$row_section['full_part_time'];
$degree_name=$row_section['degree_name'];
$department_name=$row_section['department_name'];
$course_duration=$row_section['course_duration'];

        
    
$ac_year=$academic_year_array[$ref_course_name]['regular'];
///Temp 2023-2024/////////////////
$ac_year_string=" AND academic_year='$ac_year' AND academic_batch='regular' ";
if($ref_course_name=='U.G' && $admission_year!='2024-2025' && $admission_year!='2023-2024'){
    
$ac_year_string=" AND ((academic_year='$ac_year' AND academic_batch='regular') OR (academic_year='".$academic_year_array[$ref_course_name]['additional']."' AND academic_batch='additional'))";  
} 
elseif($ref_course_name=='U.G' && $admission_year=='2024-2025'){
     
$ac_year_string=" AND ((academic_year='2024-2025' AND academic_batch='regular') OR (academic_year='".$academic_year_array[$ref_course_name]['additional']."' AND academic_batch='additional'))";  
}
elseif($ref_course_name=='U.G' && $admission_year=='2023-2024' ){
     
$ac_year_string=" AND ((academic_year='2024-2025' AND academic_batch='regular') OR (academic_year='".$academic_year_array[$ref_course_name]['additional']."' AND academic_batch='additional'))";  
}


///////////////Temp 2023-2024 Ends///////////
$sql_ac=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM student_academic_tb WHERE del=1 AND  s_id='$st_id' $ac_year_string AND course_id='$course_id' ORDER BY academic_year DESC, academic_batch DESC"); 
$row_ac=mysqli_fetch_array($sql_ac); 
$academic_year_ref=$row_ac['academic_year'];
    
$sql_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM student_academic_tb WHERE  del=1 AND s_id="'.$st_id.'" AND course_id="'.$course_id.'" ORDER BY academic_year ASC, academic_batch ASC');
$academic_search_string='';
$academic_search_string1='';
$class_array_string=array();
$sc_fee_amount=array();
while(($row_academic=mysqli_fetch_array($sql_academic))!=false)
{
	$stu_academic_year=$row_academic['academic_year'];
	$stu_class=$row_academic['current_year'];
	$stu_ac_type=$row_academic['academic_type'];
	$stu_ac_batch=$row_academic['academic_batch'];
	
	$sql_tsub=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT s_amount FROM student_fee_scholarship WHERE del=1 AND course_id='$course_id' AND academic_year='$stu_academic_year' AND academic_batch='$stu_ac_batch' AND current_year='$stu_class' AND s_id='$st_id' ")); 
 	$sc_fee_amount[$stu_academic_year][$stu_class][$stu_ac_batch]['amt']+=$sql_tsub[0];
 	$sc_fee_amount[$stu_academic_year][$stu_class][$stu_ac_batch]['amt1']+=$sql_tsub[0];
	
	$sql_tsub=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT s_amount FROM student_fee_dme WHERE del=1 AND course_id='$course_id' AND academic_year='$stu_academic_year' AND academic_batch='$stu_ac_batch' AND current_year='$stu_class' AND s_id='$st_id' "));  
    if($sql_tsub[0]==0 && $stu_tf_amount>0 && $stu_class==1 && $stu_ac_batch=='regular' && strtolower($stu_ac_type)=='regular') 
    $sc_fee_amount[$admission_year][1]['regular']['amt']+=$stu_tf_amount;    
    else
 	$sc_fee_amount[$stu_academic_year][$stu_class][$stu_ac_batch]['amt']+=$sql_tsub[0];
 	
 	$sql_tsub=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT s_amount FROM student_fee_acmec WHERE del=1 AND course_id='$course_id' AND academic_year='$stu_academic_year' AND academic_batch='$stu_ac_batch' AND current_year='$stu_class' AND s_id='$st_id' "));  
       $sc_fee_amount[$admission_year][$stu_class]['regular']['amt']+=$stu_acmec_amount;    
 
 	
	if(substr($academic_year_ref,0,4)>=substr($stu_academic_year,0,4))
	{
	/*if(sizeof($class_array_string[$stu_class])==0){
	$class_array_string[$stu_class][$stu_academic_year]='Regular'; 
	$academic_search_string1.=" (A.admission_year='$admission_year' AND A.class_year='$stu_class' AND ( A.academic_type='Regular' OR  A.academic_type LIKE 'Regular,%' OR  A.academic_type LIKE '%,Regular' OR A.academic_type LIKE '%,Regular,%' )) OR";
	}
	else
	{*/
	$class_array_string[$stu_class][$stu_ac_batch][$stu_academic_year]=$stu_ac_type;
	$academic_search_string1.=" (A.admission_year='$admission_year' AND A.class_year='$stu_class' AND ( A.academic_type='".$stu_ac_type."' OR  A.academic_type LIKE '".$stu_ac_type.",%' OR  A.academic_type LIKE '%,".$stu_ac_type."' OR A.academic_type LIKE '%,".$stu_ac_type.",%' )) OR";
	//} 
	}
} 
if($academic_search_string1)
{ 
$academic_search_string1=" AND (".substr($academic_search_string1,0,-2).") ";
$academic_search_string.=" AND (fee_for='$admission_source' OR fee_for='') ";
$academic_search_string1.=" AND (A.fee_for='$admission_source' OR A.fee_for='') ";
if($scholar_ship==1 && $caste_scholar_ship)
{
	$academic_search_string.=" AND (fee_caste='' OR 
	(fee_include!='except' AND ( fee_caste='".$caste_scholar_ship."' OR  fee_caste LIKE '".$caste_scholar_ship.",%' OR  fee_caste LIKE '%,".$caste_scholar_ship."' OR fee_caste LIKE '%,".$caste_scholar_ship.",%' ) )  OR 
	(fee_include='except' AND  fee_caste!='".$caste_scholar_ship."' AND  fee_caste NOT LIKE '".$caste_scholar_ship.",%' AND  fee_caste NOT LIKE '%,".$caste_scholar_ship."' AND fee_caste NOT LIKE '%,".$caste_scholar_ship.",%'   ) 
	)";

	$academic_search_string1.=" AND (A.fee_caste='' OR 
	(A.fee_include!='except' AND ( A.fee_caste='".$caste_scholar_ship."' OR  A.fee_caste LIKE '".$caste_scholar_ship.",%' OR  A.fee_caste LIKE '%,".$caste_scholar_ship."' OR A.fee_caste LIKE '%,".$caste_scholar_ship.",%' ) )  OR 
	(A.fee_include='except' AND  A.fee_caste!='".$caste_scholar_ship."' AND  A.fee_caste NOT LIKE '".$caste_scholar_ship.",%' AND  A.fee_caste NOT LIKE '%,".$caste_scholar_ship."' AND A.fee_caste NOT LIKE '%,".$caste_scholar_ship.",%'   ) 
	)";
}
else
{
	$academic_search_string.=" AND (fee_caste='' OR (fee_include='except' AND fee_caste!='' ) )";
	$academic_search_string1.=" AND (A.fee_caste='' OR (A.fee_include='except' AND A.fee_caste!='' ) )";
} 


$fee_counter=0;

$ref_fee_header_details='';

$ref_fee_details='
<input type="hidden" name="a_no" id="a_no" value="'.$register_no.'" />
<input type="hidden" name="course_id" id="course_id" value="'.$course_id.'" />
<input type="hidden" name="admission_year" id="course_id" value="'.$admission_year.'" />';

$sql_t="SELECT DISTINCT(A.fee_type), B.fee_id, B.fee_type from fee_name_master AS A INNER JOIN fee_type_master AS B ON A.fee_type=B.id WHERE A.del=1 AND A.course_id='$course_id' $academic_search_string1  ORDER BY  B.fee_order ASC,  A.fee_order ASC";
$result_t=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_t);
while(($rows_t=mysqli_fetch_array($result_t))!=false)
{
$ref_fee_type=$rows_t[0];
$rfee_id=$rows_t[1];
$rfee_type=$rows_t[2];
$fee_type_str=stripslashes($rfee_type);
$form_data='';

$previous_class_year=''; 
$row_conter=0;

$ftype_total_amount=0;
$ftype_gtotal_amount=0;
$ftype_fine_amount=0;
$ftype_concession_amount=0;
$ftype_concession_details='';

 


$final_fee_data=''; 
foreach($class_array_string as $stu_class => $stu_acbatch_details)
{   
foreach($stu_acbatch_details as $stu_batch => $stu_actype_details)
{ 
foreach($stu_actype_details as $stu_academic_year  => $stu_ac_type)
{
$ref_total_fee_fine=0; 
$sql_fine=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * from fee_fine_master WHERE del=1 AND course_name='$ref_course_name'  AND academic_year='$stu_academic_year' AND academic_batch='$stu_batch' AND academic_type ='$stu_ac_type' AND class_year='$stu_class' AND fee_type='$ref_fee_type' "));
$fee_due_date=$sql_fine['fee_due_date'];
$fee_fine_amount=$sql_fine['fee_fine_amount'];
$fee_fine_type=$sql_fine['fee_fine_type']; 
if($fee_due_date  && $fee_due_date!='0000-00-00' && $fee_fine_amount && $paid_date_ref>strtotime($fee_due_date))
{
if($fee_fine_type=='one_time')
$ref_total_fee_fine=$fee_fine_amount;
else
{ 
$start = strtotime($fee_due_date);
$end = $paid_date_ref;
$total_fine_days = ceil(abs($end - $start) / 86400);
$ref_total_fee_fine=$fee_fine_amount*$total_fine_days;
}
}	   


$academic_filter_str=" AND (admission_year='$admission_year' AND class_year='$stu_class' AND (academic_type='".$stu_ac_type."' OR  academic_type LIKE '".$stu_ac_type.",%' OR  academic_type LIKE '%,".$stu_ac_type."' OR academic_type LIKE '%,".$stu_ac_type.",%' ))";	
$sql="SELECT * from fee_name_master WHERE del=1  AND course_id='$course_id' AND fee_type='$ref_fee_type' $academic_search_string $academic_filter_str ORDER BY class_year ASC, fee_order ASC";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
while(($rows=mysqli_fetch_array($result))!=false)
{
$fee_id=$rows['id'];
$fee_name=$rows['fee_name'];
$fee_amount=$rows['fee_amount'];
$fee_for=$rows['fee_for'];
$f_class_year=$rows['class_year'];

$fee_due_date=$rows['fee_due_date'];
$fee_fine_amount=$rows['fee_fine_amount'];
$fee_fine_type=$rows['fee_fine_type'];
$fee_fee_scholarship=$rows['fee_scholarship'];
$fee_amount1=$fee_amount;
if(in_array($fee_name,$fee_scholar_array)==true )
{
if($sc_fee_amount[$stu_academic_year][$f_class_year][$stu_batch]['amt1']=='' && $fee_fee_scholarship>0)
$sc_fee_amount[$stu_academic_year][$f_class_year][$stu_batch]['amt']+=$fee_fee_scholarship;
if($sc_fee_amount[$stu_academic_year][$f_class_year][$stu_batch]['amt']>0){  
$fee_amount=$fee_amount-$sc_fee_amount[$stu_academic_year][$f_class_year][$stu_batch]['amt']; 
$sc_fee_amount[$stu_academic_year][$f_class_year][$stu_batch]['amt']-=$fee_amount;
if($fee_amount<0)$fee_amount=0;
}
}
 


if($final_slip_paid[$ref_fee_type][$fee_id]['paid']>0){
if(($room_id!='' && strstr(strtolower($final_fee_name_details[$fee_name]),'hostel')==true) || ($room_id=='' && strstr(strtolower($final_fee_name_details[$fee_name]),'hostel')==false) ||  strstr(strtolower($final_fee_name_details[$fee_name]),'hostel')==false )
{
    
$total_fee_fine=$ref_total_fee_fine;
$fee_name=stripslashes($fee_name);

$row_conter++;
if($row_conter%2==0)
$row_color=" bgcolor='#F4F4F4' ";
else
$row_color=" bgcolor='#FFFFFF' ";

$sql_student_fee="SELECT * FROM student_fee  where  del =1 AND fee_id='$fee_id' AND academic_year='$stu_academic_year' AND academic_batch='$stu_batch' AND register_no='$register_no'  ORDER BY paid_date ASC";
 
$paid_amount=0;
$payment_no=1;
$result_student_fee=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_student_fee);
while(($row_student_fee=mysqli_fetch_array($result_student_fee))!=false)
{
$paid_date_1=$row_student_fee['paid_date'];
$paid_amt_1=$row_student_fee['fee_amount'];
$paid_amount+=$paid_amt_1;
$payment_no++;
}  
if($paid_amount<$fee_amount)
{

    $total_amt=$fee_amount-$paid_amount;
    
    if($total_amt!=$final_slip_paid[$ref_fee_type][$fee_id]['balance'])
    $final_rfee_flag=0;
    
    $payment_no=$final_slip_paid[$ref_fee_type][$fee_id]['payment'];
    $fee_amount=$final_slip_paid[$ref_fee_type][$fee_id]['fee'];
    $total_amt=$final_slip_paid[$ref_fee_type][$fee_id]['balance'];
    $total_fee_fine=$final_slip_paid[$ref_fee_type][$fee_id]['fee_fine'];
    $fee_paid=$final_slip_paid[$ref_fee_type][$fee_id]['paid'];
    
    $ftype_total_amount=$final_slip_paid[$ref_fee_type][$fee_id]['total'];
    $ftype_gtotal_amount=$final_slip_paid[$ref_fee_type][$fee_id]['ftotal'];
    $ftype_fine_amount=$final_slip_paid[$ref_fee_type][$fee_id]['fine'];
    $ftype_concession_amount=$final_slip_paid[$ref_fee_type][$fee_id]['dis'];
    $ftype_concession_details=$final_slip_paid[$ref_fee_type][$fee_id]['dis_det'];
     

	$final_fee_data.=' <tr '.$row_color.' height="30" '.$hidden_row.'>
		 <td height="25" class="academic_fee_type"> 
		 
		 <input type="checkbox" name="fee_paid['.$fee_counter.']" id="fee_paid['.$fee_counter.']" value="1" onclick="call_fee_total('.$ref_fee_type.')" checked style="display:none;"/> 
		 <input type="hidden" name="fee_class_year['.$fee_counter.']" id="fee_class_year['.$fee_counter.']" value="'.$f_class_year.'" />
		 <input type="hidden" name="fee_academic_year['.$fee_counter.']" id="fee_academic_year['.$fee_counter.']" value="'.$stu_academic_year.'" />
		 <input type="hidden" name="fee_academic_batch['.$fee_counter.']" id="fee_academic_batch['.$fee_counter.']" value="'.$stu_batch.'" />
		 <input type="hidden" name="fee_id['.$fee_counter.']" id="fee_id['.$fee_counter.']" value="'.$fee_id.'" />
		 <input type="hidden" name="fee_type['.$fee_counter.']" id="fee_type['.$fee_counter.']" value="'.$ref_fee_type.'" />
		 <input type="hidden" name="payment_no['.$fee_counter.']" id="payment_no['.$fee_counter.']" value="'.($payment_no).'" />
		 <input type="hidden" name="fee_name['.$fee_counter.']" id="fee_name['.$fee_counter.']" value="'.$fee_name.'" />
		 <input type="hidden" name="slip_id['.$fee_counter.']" id="slip_id['.$fee_counter.']" value="'.$slip_group.'" />
		 
		 <label for="fee_paid['.$fee_counter.']" class="label-fill">'.$final_fee_name_details[$fee_name].' <small> - <strong>'.convertNYear($stu_class,$ref_course_name).'</strong> | '.$stu_academic_year.' | '.ucwords($stu_batch).'</small> </label></td>
		 <td class="academic_fee_type"><label for="fee_paid['.$fee_counter.']" class="label-fill">'.$fee_amount1.($fee_amount!=$fee_amount1?'<small style="color:#ccc;"> (<del>'.($fee_amount1-$fee_amount).'</del>)</small>':'').' 
		 <input type="hidden" name="tfee_amount['.$fee_counter.']" id="tfee_amount['.$fee_counter.']" value="'.$fee_amount.'" /></td>
		  <td class="academic_fee_amount" align="right"><label for="fee_paid['.$fee_counter.']" class="label-fill">'.$total_amt.'</label>
		 <input type="hidden" name="balance_amount['.$fee_counter.']" id="balance_amount['.$fee_counter.']" value="'.$total_amt.'" />
		 <input type="hidden" name="fee_fine['.$fee_counter.']" id="fee_fine['.$fee_counter.']" value="'.$total_fee_fine.'" />
		 <td class="academic_fee_amount" align="right"> 
		 <input type="hidden" class="form-control" name="fee_amount['.$fee_counter.']" id="fee_amount['.$fee_counter.']" value="'.$fee_paid.'" onkeyup="validatephone(this); call_fee_total('.$ref_fee_type.');" size="15" /> 
		 '.$fee_paid.'
		</td> </tr>';
 
	   $fee_counter++; 

}
else if($academic_year_ref==$stu_academic_year)
{
	 
$final_fee_data.=' <tr '.$row_color.' title="'.$paid_date_1.'" height="30" '.$hidden_row.'> 
             <td class="academic_fee_type" style="text-decoration:line-through; color:#009933;">
             <input type="checkbox"  value="1"  disabled="disabled" checked="checked" />
             '.$final_fee_name_details[$fee_name].' </td>
             <td class="academic_fee_amount"  align="right" style="text-decoration:line-through;">'.$fee_amount1.($fee_amount!=$fee_amount1?'<small style="color:#ccc;"> (<del>'.($fee_amount1-$fee_amount).'</del>)</small>':'').'</td>
			  <td class="academic_fee_amount"  align="right" style="text-decoration:line-through;">0</td>
             <td class="academic_fee_amount"  align="right" style="text-decoration:line-through;">-</td>
           </tr>'; 
}
}
}
}
}
}
} 
if($final_fee_data)
{
$final_rfee_total+=$ftype_gtotal_amount;
$siz=strlen($rfee_id)+1;
$rowstm=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT ( substr(receipt_no,$siz)+1 ) FROM student_fee WHERE receipt_no LIKE '$rfee_id%' AND del=1 ORDER BY substr(receipt_no,$siz)+0 DESC LIMIT 0,1"));
$pad_len=strlen($rowstm[0])+0;
if($pad_len<3)
$pad_len=3;

$query_last= "SELECT CONCAT('$rfee_id',LPAD((substr(receipt_no,$siz)+1),$pad_len,'0'))  FROM student_fee WHERE receipt_no LIKE '$rfee_id%' AND del=1 ORDER BY substr(receipt_no,$siz)+0 DESC LIMIT 0,1";
$result_last = mysqli_query($GLOBALS["__CIS_MYSQLI"], $query_last);
$row_last = mysqli_fetch_array($result_last);
$ref_receipt_no =$row_last[0];
if($ref_receipt_no=='')
$ref_receipt_no=$rfee_id.'001'; 
 

 
$ref_fee_details.='
<tr> <td colspan="4"  valign="middle" height="30" style="padding:0px;" bgcolor="#DDD"> <h4 style="padding:0px; margin:5px 5px 0px"><strong>'.$ref_receipt_no.'</strong> - '.$fee_type_str.'</h4>

<input name="receipt_no" type="hidden" class="form-control" id="receipt_no"    size="7" maxlength="30"   value="'.$ref_receipt_no.'" readonly="true" />
<input type="hidden" name="total_amount_'.$ref_fee_type.'" id="total_amount_'.$ref_fee_type.'"   onkeyup="validateamount(this)"  value="'.$ftype_gtotal_amount.'" /> 

<input type="hidden" name="total_fee_amount_'.$ref_fee_type.'" id="total_fee_amount_'.$ref_fee_type.'" onkeyup="validateamount(this)"  value="'.$ftype_total_amount.'"/>

<input type="hidden" name="fine_amount_'.$ref_fee_type.'" id="fine_amount_'.$ref_fee_type.'"  onkeyup="validateamount(this);  call_fee_total('.$ref_fee_type.');"  value="'.$ftype_fine_amount.'"/>

<input type="hidden" name="discount_amount_'.$ref_fee_type.'"  id="discount_amount_'.$ref_fee_type.'"  onkeyup="validateamount(this); call_fee_total('.$ref_fee_type.')"  value="'.$ftype_concession_amount.'"/>

<span class="event_title" id="discount_flag_'.$ref_fee_type.'" style="display:none;" ></span>
              
<span id="discount_flag_1_'.$ref_fee_type.'" style="display:none;" ><textarea name="discount_details_'.$ref_fee_type.'" id="discount_details_'.$ref_fee_type.'">'.$ftype_concession_details.'</textarea></span>
 
 </td></tr>
 '.$final_fee_data.'
 

'.($ftype_gtotal_amount!=$ftype_total_amount?'
 <tr> <td colspan="3"  valign="top"  bgcolor="#F4F4F4" class="text-right">Total </td><td class="text-right" bgcolor="#F4F4F4"><strong>'.$ftype_total_amount.'</strong></td></tr>':'').'
 
 
'.($ftype_fine_amount>0?'
 <tr> <td colspan="3"  valign="top"  bgcolor="#F4F4F4" class="text-right">Fine </td><td class="text-right" bgcolor="#F4F4F4"><strong>'.$ftype_fine_amount.'</strong></td></tr>':'').'
 
 
'.($ftype_concession_amount>0?'
 <tr> <td colspan="3"  valign="top"  bgcolor="#F4F4F4" class="text-right">Concession'.($ftype_concession_details?'
<br><small>('.$ftype_concession_details.')</small>':'').' </td><td class="text-right"  bgcolor="#F4F4F4"><strong>-'.$ftype_concession_amount.'</strong></td></tr>':'').'
 
 
 <tr> <td colspan="3"  valign="top"  bgcolor="#F4F4F4" class="text-right">Sub Total </td><td class="text-right" bgcolor="#F4F4F4"><strong>'.$ftype_gtotal_amount.'</strong></td></tr>

   ';
}

}

$ref_fee_details.=' <input type="hidden" name="fee_counter" id="fee_counter" value="'.$fee_counter.'"/>';
//$prevous_academic_fee=call_previous_receipt($register_no, $academic_year_ref, $application_format_array,$final_fee_name_details);
}
else
{
$roll_report="<span class='search_report'>Invalid Roll Number</span>";
$ref_fee_details='';
}

}
else
{
$roll_report="<span class='search_report'>Invalid Roll Number</span>";
$ref_fee_details='';
}
}


function call_previous_receipt($admission_no, $a_year, $application_format_array,$final_fee_name_details)
{
	$final_print_content=array('','');
	$receipt_counter=0;
$sql_receipt="SELECT DISTINCT(receipt_no) FROM student_fee WHERE register_no='$admission_no' AND del=1   ORDER BY id DESC";
$result_receipt=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_receipt);
if(mysqli_num_rows($result_receipt)>0)
{


$sql_search="SELECT * FROM student_profile_tb WHERE del=1 AND register_no='$admission_no'";
$result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_search);
$row_search=mysqli_fetch_array($result_search);
$student_name=$row_search['student_name'];
$student_initial=$row_search['student_initial'];
$father_name=$row_search['father_name'];
$father_initial=$row_search['father_initial'];
$course_id=$row_search['course_id'];
$admission_year=$row_search['academic_year'];

$sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1 AND id="'.$course_id.'"';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
$row_section=mysqli_fetch_array($result_section);
$ref_course_name=$row_section['course_name'];
$full_part_time=$row_section['full_part_time'];
$degree_name=$row_section['degree_name'];
$department_name=$row_section['department_name'];
$course_duration=$row_section['course_duration'];


$student_name=ucwords($student_name).' '.strtoupper($student_initial);
$degree_name=ucwords($degree_name).' '.strtoupper($department_name).' '.$admission_year;






$fees_color_array=array('FFFFFF','F0F0F0','E0E0E0','D8D8D8','CCCCCC','C0C0C0','C0C0C0','C0C0C0','C0C0C0','C0C0C0','C0C0C0','C0C0C0','C0C0C0','C0C0C0','C0C0C0','C0C0C0');
while(($row_receipt=mysqli_fetch_array($result_receipt))!=false)
{
$ref_receipt_no=$row_receipt['receipt_no'];

$bar= new BARCODE();
	if($bar==false)
	{
		die($bar->error());
	}
	$barnumber=$ref_receipt_no;  // Data
	$encode='CODE128';
	$bar->setSymblogy($encode);
	$bar->setHeight(30);  // Height
	$bar->setScale(1);    // Scale
	$bar->setHexColor('#230000','#FFFFFF');  // Font Color && Bg Color
	$return = $bar->genBarCode($barnumber,'png',$barnumber); //file_type, File Name
	$barcode_image="<img src='files/certificate/images/$barnumber.png' />";

$sql_dreceipt="SELECT * FROM student_fee WHERE receipt_no='$ref_receipt_no' AND del=1";
$result_dreceipt=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_dreceipt);
$f=0;
$ref_total_discount_amount=0;
$ref_total_fee_amount=0;
$fees_list_details='';
$note_book_fee_name='';
$note_book_fee_amount='';
$abacus_fee_name='';
$abacus_fee_amount='';
$special_fee_amount=0;
$fee_type_name_arr=array();
$final_payment_label=array();
$receipt_replace='';
$payment_type_label='';
while(($row_dreceipt=mysqli_fetch_array($result_dreceipt))!=false)
{
$paid_date=$row_dreceipt['paid_date'];
$fee_id=$row_dreceipt['fee_id'];
$fee_type=$row_dreceipt['fee_name'];
$fee_amount=$row_dreceipt['fee_amount'];
$fine_amount=$row_dreceipt['fine_amount'];
$discount_amount=$row_dreceipt['discount_amount'];
$payment_no=$row_dreceipt['payment_no'];
$fee_odd_even=$row_dreceipt['odd_even_sem'];
$amount_type=$row_dreceipt['amount_type'];
$amount_details=$row_dreceipt['amount_details'];

if($receipt_replace=='')
{
$sqlft=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.fee_id, A.fee_type FROM fee_type_master AS A INNER JOIN fee_name_master AS B ON A.id=B.fee_type WHERE A.del=1 AND B.del=1 AND B.id='$fee_id'");
$rowft=mysqli_fetch_array($sqlft);
$receipt_replace=$rowft[0];
$receipt_fee_type=$rowft[1];
}

if($payment_type_label=='')
{
$amount_details_temp=explode('^^^',$amount_details);
$cheque_no=$amount_details_temp[0];
$cheque_date=$amount_details_temp[1];
$cheque_amount=$amount_details_temp[2];
$cheque_bank_name=$amount_details_temp[3];
 
$payment_type_label=' '; 
if($cheque_no && ($amount_type=='Bank' || $amount_type=='RTGS/NEFT'))
$payment_type_label='<br>T.No: '.$cheque_no; 
if($amount_type=='Cheque' && $cheque_no)
$payment_type_label='<br>Cheque No: '.$cheque_no;
if($amount_type=='D.D' && $cheque_no)
$payment_type_label='<br>D.D No: '.$cheque_no;

if($cheque_date )
$payment_type_label.='<br>Date: '.$cheque_date;
if($cheque_bank_name)
$payment_type_label.='<br>Bank: '.$cheque_bank_name;
if($cheque_amount)
$payment_type_label.='<br>Amount: '.$cheque_amount;	
 
}
$fee_type_name=stripslashes($final_fee_name_details[$fee_type]);
$sql_tfee="SELECT * FROM fee_name_master  where  del =1 AND 	id='$fee_id'";
$result_tfee=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_tfee);
$row_tfee=mysqli_fetch_array($result_tfee);
$tfee_amount=$row_tfee['fee_amount'];
$ref_total_fee_amount+=$fee_amount;
if($payment_no==1 && $tfee_amount<=$fee_amount && $final_fee_label[$fee_odd_even]=='')
$fee_type_name_arr[]=$fee_type_name;
else if($payment_no==1 && $tfee_amount>$fee_amount && $final_payment_label[$fee_odd_even]!=' Balance Payment')
$fee_type_name_arr[]=$fee_type_name.' - Part Payment';
else if($payment_no>1)
$fee_type_name_arr[]=$fee_type_name.' - Balance Amount';

$f++;


}
if($fine_amount>0)
{
$ref_total_fee_amount+=$fine_amount;
$fee_type_name_arr[]='Fine';
$f++;
}
if($discount_amount>0)
{
$ref_total_fee_amount-=$discount_amount;
$fee_type_name_arr[]='Concession';
$f++;
}





$fee_name_str_label='Fee<br>Receipt';

$print_content='';
if($ref_total_fee_amount>0)
{
$feename_string=' For  '.implode(' & ',$fee_type_name_arr).'<br>';
for($c=0;$c<2;$c++)
{
$print_content.='<div id="container" style="min-height:400px; height:auto;">


  <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%">

	<tbody><tr>
	  <td colspan="2" valign="top"><div id="top">
	  <table border="0" cellpadding="0" cellspacing="0" width="100%">
  <tbody><tr>
	  <td height="92" valign="middle" width="552">'.$application_format_array['header_format'].'</td>
	  </tr>
</tbody></table>
	  </div></td>
	</tr>
	<tr>
	  <td colspan="2" height="81"><table border="0" cellpadding="0" cellspacing="0" width="95%">
		<tbody>
		  <tr>
			<td valign="top"><table align="right" border="0" cellpadding="0" cellspacing="0" width="100%">
			  <tbody>
				<tr>
				  <td rowspan="2" style="border-right:solid 1px #999999;" align="left" valign="middle" width="45%"><p class="receipt">'.$fee_name_str_label.'</p></td>
				  <td align="center" valign="middle" width="55%" colspan="2" ><p class="receipt"  ><strong>'.str_replace($receipt_replace,$receipt_replace.' ',$ref_receipt_no).'</strong></p></td>
				</tr>
				<tr>
				  <td align="center" valign="middle"  colspan="2"><p class="content3"  ><strong>Date :</strong> '.date('d-m-Y', strtotime($paid_date)).'</p></td>
				</tr>
				<tr>
				  <td colspan="3" height="10" align="left" valign="bottom"> </td>
				  </tr>
			  </tbody>
			</table></td>
		  </tr>
	  </tbody></table></td>
	</tr>
	<tr>
	  <td colspan="2"><table class="fees_table" align="right" border="0" cellpadding="0" cellspacing="0" width="98%">
		<tbody>
		  <tr>
			<td class="fees_table_td" align="left" bgcolor="#FFFFFF" valign="middle" width="37%"><p class="name"><strong>'.$student_name.'</strong><br>'.$admission_no.'<br>'.$degree_name.'<br>
			   '.$feename_string.'( Rupees '.convertNumberToWords( $ref_total_fee_amount).' )'.$payment_type_label.'
			</p></td>
			<td class="fees_table_td" align="center" bgcolor="#F0F0F0" valign="middle" width="21%"><p class="amount"><img src="receipt/indian_rupees.png" alt="Rs." class="rs2">'.$ref_total_fee_amount.'</p>
			  </td>

		  </tr>
		</tbody>
	  </table></td>
	</tr>
	<tr>
	  <td colspan="2" height="65"><table border="0" cellpadding="0" cellspacing="0" width="95%">
		<tbody><tr>
		  <td height="17" align="center" >&nbsp; '.$barcode_image.' </td>
		  <td align="center" width="37%"><img src="img/seal.png" alt="Seal" class="seal" style="margin-left:160px;"></td>
		  </tr>

		<tr>
		  <td> </td>
		  <td height="23" align="center"><p class="content">Clerk</p></td>
		</tr>
	  </tbody></table></td>
	</tr>
  </tbody></table>
</div>';
}
$print_content='<div id="receipt_container">'.$print_content.'</div>';
}
if($print_content)
{
$ss='';
if($receipt_counter==0)
{
$final_print_content[0].='<li class="active"><a data-toggle="tab" href="#receipt-tab-'.$receipt_counter.'" onclick="callReceiptPrint('.$receipt_counter.')" >Print: '.$ref_receipt_no.' </a></li>';
$ss=' active';
}
else
$final_print_content[0].='<li><a data-toggle="tab" href="#receipt-tab-'.$receipt_counter.'" onclick="callReceiptPrint('.$receipt_counter.')">Print: '.$ref_receipt_no.'</a></li>';

$final_print_content[1].='<div id="receipt-tab-'.$receipt_counter.'" class="tab-pane'.$ss.'" >'.$print_content.'</div>';


$receipt_counter++;

}
}
}

if($final_print_content[0])
{
$r[0]='<a class="btn btn-lg btn-primary padding_8" title="Trash"  data-toggle="modal" href="#myModal3"> Previous Receipt</a> ';
$r[1]='<section class="panel">
	 <header class="panel-heading tabs-bg">
			 <ul class="nav nav-tabs">  '.$final_print_content[0].'</ul>
	 </header>
	 <div class="panel-body tabs-bg">
			 <div class="tab-content"> '.$final_print_content[1].'</div>
	 </div>
</section>';
}
else
{
$r[0]='';
$r[1]='';
}
return $r;
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker']; ?>
  <style>
    .form-control[readonly] {
        cursor: not-allowed;
        background: transparent;
        border: none;
    } 
    .fee-summary{ position:relative; margin-top:-145px; }
	.label-fill{ font-weight:normal;  display: block; cursor:pointer;}
	.pagination{ margin:0px; }
  </style>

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
         
         
         <?PHP   if($slip_group=='')
					  { ?>
					<form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >
					    
					    <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                  <div class="modal-dialog">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                              <h4 class="modal-title">Confirm</h4>
                                          </div>
                                          <div class="modal-body">

                                              Are you sure to delete...

                                          </div>
                                          <div class="modal-footer">
                                              <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
											  <input type="hidden" id="confirm" name="confirm" value=""/>
                                              <button class="btn btn-warning" type="submit" value="Confirm" name="delete" >Confirm</button>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                              
                              
<section class="panel">
       <div class="panel-body">

							 <div class="form-group ">

                                          <div class="col-sm-6">

										  <div class="col-sm-6">

										   <input class="form-control " id="search" name="search" type="text" autocomplete="off" value="<?PHP echo $_REQUEST['search']; ?>" onKeyUp="dodacheckalphanum(this)"  />
										   </div>
										   <div class="col-sm-2" style="padding-left:0px;">

										   <button class="btn btn-sm btn-info icon-search"   title="Search" id="searchbtn" name="searchbtn"  value="Search" >
										 </button>
										   </div>
                                          </div>

										   <div  class="col-sm-6">
										   <ul class="pagination pagination-sm pull-right">
										   <?

										if (ctype_alnum(str_replace(' ','',$_REQUEST['search'])) || ctype_alnum(str_replace(',','',$_REQUEST['search'])) || ctype_alnum(str_replace('-','',$_REQUEST['search'])) || ctype_alnum(str_replace('.','',$_REQUEST['search'])))
										{
										  $search_string=" AND register_no LIKE '".addslashes($_REQUEST['search'])."'   ";
 $news_link_details="search=".addslashes($_REQUEST['search'])."&";
										}

										 $sql_section_region='SELECT group_id FROM  fee_slip_tb WHERE del=1 AND  id>306   AND f_status=0 AND group_id!="" '.$search_string.' GROUP BY group_id ORDER BY created_dt ASC';
										  $total_pages=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_region));
										  $limit=20;
										  $start=0;
										  $page=$_REQUEST['page'];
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
					 
                          

						   <div class="col-sm-12">
						   <div  class="text-center">
								<?PHP echo  $pagenation_details[0] ?>
                          </div>
						  </div>
		</div>
		</section>
		
		 <div class="row">
		     
 
		<?PHP 
		$sql_section_region="SELECT group_id, GROUP_CONCAT(CONCAT(bank_id,'__',receipt_no) SEPARATOR ','), register_no, paid_date, ref_id, pay_bank  FROM  fee_slip_tb WHERE del=1 AND f_status=0 AND group_id!='' AND  id>306  $search_string  GROUP BY group_id ORDER BY created_dt ASC LIMIT $start, $limit";
		
 
	 $counter=0;
		$result_section_region=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_region);
 $row_count= mysqli_num_rows($result_section_region);
 if($row_count>0){
     $f_student_name_array=array();
		while(($row_section_region=mysqli_fetch_array($result_section_region))!=false)
	   { 
			$group_id=$row_section_region[0];
			$bank_receipt_id=$row_section_region[1];
			$register_no=$row_section_region[2];
			$paid_date=$row_section_region[3];
			$total_amount=$row_section_region[4];
			$pay_bank=$row_section_region[5];
			
			
			 $sql_section='SELECT id, course_name, degree_name, department_name, course_duration, full_part_time, total_semester, semester_per_year,
			 course_duration, course_department FROM basic_setup_course_tb WHERE id="'.$course_id.'"   AND del=1';
              $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
              $row_section=mysqli_fetch_array($result_section);
              $c_id=$row_section['id'];
              $course_name=$row_section['course_name'];
              $degree_name=$row_section['degree_name'];
              
             if($f_student_name_array[$register_no]=='')
             {
                $row_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.student_name, A.student_initial, B.degree_name FROM student_profile_tb AS A INNER JOIN basic_setup_course_tb AS B ON
                A.course_id=B.id WHERE A.del=1 AND B.del=1 AND A.register_no='$register_no' "));  
                $f_student_name_array[$register_no]=trim(stripslashes($row_stu[0].' '.$row_stu[1].' | '.$row_stu[2])); 
             }
             
             $bank_receipt_list=explode(',',$bank_receipt_id);
             $f_receipt_list='';
             foreach($bank_receipt_list as $br_list)
             {
                 $br_tmp=explode('__',$br_list);
                 $f_receipt_list.=$fee_bank_details[$br_tmp[0]]['ptxt'].str_pad($br_tmp[1], 4,"0",STR_PAD_LEFT).', ';
             }

             

echo '<div class="col-sm-3">
              <section class="panel">
                        <div class="panel-body">
                            <div>
                                <h4><a href="#">'.$register_no.'</a></h4>
                                <p>'.$f_student_name_array[$register_no].'</p>
                            </div>
                        </div>
                        <table class="table table-hover personal-task">
                            <tbody>
                            
                              <tr>
                                  <td>
                                      <i class="icon-inr"></i>
                                  </td>
                                  <td><h4 style="padding:0px; margin:0px;">'.$total_amount.'</h4></td>
                                  <td>  </td>
                              </tr> 
                              <tr>
                                  <td>
                                      <i class="icon-calendar"></i>
                                  </td>
                                  <td>'.date('d-m-Y',strtotime($paid_date)).'</td>
                                  <td>  </td>
                              </tr>
                              <tr>
                                  <td>
                                      <i class="icon-building"></i>
                                  </td>
                                  <td>'.strtoupper($pay_bank).'</td>
                                  <td>  </td>
                              </tr>
                              <tr>
                                  <td>
                                      <i class="icon-file-text-alt"></i>
                                  </td>
                                  <td>'.substr($f_receipt_list,0,-2).'</td>
                                  <td>  </td>
                              </tr>
                              <tr>
                                  <td> 
                                  </td>
                                  <td>
                                  <button name="slip_group" class="btn btn-lg btn-success" value="'.$group_id.'">Approve</button>
                                  
                                  
                                  <a class="btn btn-lg btn-danger padding_8" title="Trash"   data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$group_id.'\'"><i class="icon-trash " ></i></a>
                                  
                                   
                                  </td>
                                  <td>  </td>
                              </tr>
                                </tbody>
                            </table>

                    </section>
                    </div>';
              $counter++;
              if($counter%4==0)
              echo '</div><div class="row">';
              
			}

			}else{
			echo '<tr class="odd gradeX"><td colspan="3">No data available</td> </tr>';

			}


 
			?>


 
            
            
            </div>              
						  </form>
				      <?PHP 
					  }
					  else if($slip_group)
					  {
					      ?>
<form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" onSubmit="return validate_form(this)">
  <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                     <div class="modal-dialog">
                         <div class="modal-content">
                             <div class="modal-header">
                                 <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                 <h4 class="modal-title">Print</h4>
                             </div>
                             <div class="modal-body" style="height:200px; overflow-y:auto;">
                               <div  id="final_print_content" >
                                <?PHP echo $final_receipt_content ?>
                              </div>
                             </div>
                             <div class="modal-footer">
                                 <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
           <input type="hidden" id="confirm" name="confirm" value=""/>
                                 <button class="btn btn-warning" type="button" value="Confirm" name="delete" onclick="printReceipt()" >Print</button>
                             </div>
                         </div>
                     </div>
                 </div>
								 <div class="modal fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
							                      <div class="modal-dialog">
							                          <div class="modal-content">
							                              <div class="modal-header">
							                                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							                                  <h4 class="modal-title">Print</h4>
							                              </div>
							                              <div class="modal-body" style="height:200px; overflow-y:auto;">
							                                 <?PHP echo $prevous_academic_fee[1] ?>
							                              </div>
							                              <div class="modal-footer">
							                                  <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>

							                              </div>
							                          </div>
							                      </div>
							                  </div>

    <div class="row">

	 	<div class="col-sm-8">
		    <div class="row">

		<div class="col-sm-12 student_container2">
		<section class="panel">
		
		<div class="panel-body">
  <div class="form">
      <div class="form-group ">
            <div class="col-sm-12" style="text-align:right;"><a href="<?PHP   echo $url.'?page='.$_REQUEST['page'].'&search='.$_REQUEST['search'] ?>" ><i class="icon-arrow-left"></i> Back</a></div>
      </div>
      
      <input name="slip_group" type="hidden" id="slip_group" value="<?PHP echo $slip_group; ?>"  />
      <input name="search" type="hidden" value="<?PHP echo $_REQUEST['search']; ?>"  />
      <input name="page" type="hidden" value="<?PHP echo $_REQUEST['page']; ?>"  />
		<div class="form-group "> 
	  
		<div class="col-sm-12">
		 <?PHP 
		if($student_name)
		 echo '<h3 class="student_name">'.$student_name.'</h3> <p> '.$register_no .' | '.$degree_name.' '.$department_name.$section_name;
		if($register_no && file_exists('files/student_idcard/'.$register_no.'.png'))
		 echo '<img src="thumb.php?src=files/student_idcard/'.$register_no.'.png&size=100X120" style="margin-top: -40px; background:#FFF; float:right; margin-right: 40px; position: relative;" />';  
		?>
		</div> 
		</div>
 <?PHP echo ($roll_report?'<p class="text-danger">'.$roll_report.'</p>':'') ?>
 

<?
     
		if($ref_fee_details && $final_rfee_flag==1)
		{
echo '  <div class="form-group"  >
	<div class="col-sm-12">
	<section class="panel"> 
		<div class="panel-body tabs-bg">
         <div class="form-group">
					
<table width="100%" border="0" cellpadding="4" cellspacing="0" class="table table-bordered">
					<tr>
		<td height="30" width="65%" bgcolor="CCCCCC"> Type </td>
		<td width="10%" bgcolor="CCCCCC"> Fee </td>
		<td width="10%" bgcolor="CCCCCC"> Balance </td>
		<td width="10%" bgcolor="CCCCCC"> Paid </td>
</tr>
                      '.$ref_fee_details.'</table>
		</div>
		<div class="form-group">
		<div class="col-sm-offset-1 col-sm-11 text-right">
		<a href="'.$url.'?page='.$_REQUEST['page'].'&search='.$_REQUEST['search'].'" class="btn btn-lg btn-primary">Back</a> &nbsp; &nbsp; 
		
		<button class="btn btn-danger btn-lg" name="Submit" type="submit" value="Submit">Save</button> &nbsp; &nbsp;
		<button class="btn btn-danger btn-lg" name="Submit" type="submit" value="Submit_Print">Save &amp; Print</button> &nbsp; &nbsp;
		<input type="hidden" name="form_reset" value="'.date('His').rand(0000,1111).'" />
		'.$prevous_academic_fee[0].'
		</div>
		</div>
	</section>
	</div>
</div>';
		}
		else
		{
		    if($final_rfee_flag==0)
		    { 
		        if($update_slip_flag==1){
		        echo '  <div class="form-group"  >
                	<div class="col-sm-12">
                	<section class="panel"> 
                		<div class="form-group">
                		<div class="col-sm-offset-1 col-sm-8 text-right">
                	 
                		<input type="hidden" name="form_reset" value="'.date('His').rand(0000,1111).'" />
                		'.$prevous_academic_fee[0].'
                		</div>
                		</div>
                		<div class="alert alert-block alert-success fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Success!</strong> Added...</div> 
                	</section>
                	</div>
                </div>';
		            
		        }
		        else{
		        echo '  <div class="form-group"  >
                	<div class="col-sm-12">
                	<section class="panel"> 
                		<div class="form-group">
                		<div class="col-sm-offset-1 col-sm-8 text-right">
                	 
                		<input type="hidden" name="form_reset" value="'.date('His').rand(0000,1111).'" />
                		'.$prevous_academic_fee[0].'
                		</div>
                		</div>
                		<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Paid amount not mached...</div> 
                	</section>
                	</div>
                </div>';
		            
		        }

		    }
		    else if($_REQUEST['slip_no'])
		    {
		        echo '  <div class="form-group"  >
                	<div class="col-sm-12">
                	<section class="panel"> 
                		<div class="form-group">
                		<div class="col-sm-offset-1 col-sm-10"> 
                		<input type="hidden" name="form_reset" value="'.date('His').rand(0000,1111).'" /> 
                		</div>
                		</div>
                		<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Ooops!</strong> Invalid receipt ID...</div>
                	</section>
                	</div>
                </div>'; 
		    }
		}


		?>
		</div>
		</div>
		</section>
		</div>


		</div>
		</div>

		<div class="col-sm-3 student_container3" >
		<section class="panel" >
			<header class="panel-heading">
Total Amount
	</header>
		<div class="col-sm-12">

<div class="form">
			<div class="form-group ">
			<div class="col-sm-12" style="background-color:#666;">
				<input type="text" name="total_amounts" id="total_amounts" class="form-control fee_total_amount" size="5" autocomplete="off"   onkeyup="validateamount(this)"  readonly="true" value="<?PHP echo $final_rfee_total ?>"/>
				</div>
				</div>
				<div class="form-group ">
				<label  for="paid_date" class="control-label col-sm-2">Date
				</label>
				<div class="col-sm-6"><input name="paid_date" type="text" class="form-control" required readonly id="paid_date"  maxlength="10" value="<?PHP echo ($admn_pdate_details?date('d-m-Y',strtotime($admn_pdate_details)):date('d-m-Y')); ?>"/>
				</div>
				</div>
				<div class="form-group ">
				<label  for="paid_date" class="control-label col-sm-2">Mode
				</label>
				<div class="col-sm-6">
					<select name="amount_type" class="form-control" onchange="call_mode(this.value)">
							 <option value="Bank" selected="selected">Bank</option>
							 <option value="RTGS/NEFT">RTGS/NEFT</option>
							 <option value="Cash">Cash</option>
							 <option value="Cheque">Cheque</option>
							 <option value="D.D">D.D</option>
						 </select>
				</div>
				</div>
				<div class="form-group ">
				<div class="col-sm-12">
<span id="bank_mode"   >
<table  class="table"  border="0" cellpadding="0" cellspacing="0" width="100%" >
		  <tbody>
			<tr bgcolor="#EFEFEF">
			  <td height="30" width="15%">T.No.</td>
			  <td align="left" valign="middle" width="85%"><input name="bank_ref_no" id="bank_ref_no" class="form-control input-sm" size="15" maxlength="100" type="text" /></td>
			</tr>
			<tr>
			  <td height="30">Date</td>
			  <td align="left" valign="middle"><input name="bank_date" id="bank_date" class="form-control calendar" size="10" maxlength="10" type="text" /> </td>
			</tr> 
			<tr>
			  <td height="30">Amount </td>
			  <td align="left" valign="middle"><input name="bank_amount" id="bank_amount" class="form-control" size="10" maxlength="10" type="text" /></td>
	</tr>
  </tbody>
</table>
</span>
<span id="cash_mode" style="display:none; " >
		<table  border="0" cellpadding="0" cellspacing="0" width="100%"  class="table" >
		            <tbody>
		              <tr bgcolor="#EFEFEF">
		                <td height="20" colspan="3" align="left" nowrap="nowrap" ><strong>Cash Details </strong></td>
		                </tr>
		              <tr bgcolor="#EFEFEF">
		                <td width="30%" height="20" align="right" nowrap="nowrap" bgcolor="#FFFFFF">2000 X </td>
		                <td width="35%" align="center" valign="middle" bgcolor="#FFFFFF"><input name="oneth" class="form-control input-sm" id="oneth" size="3" style="text-align:right" maxlength="3" onkeyup="call_cash_total()" type="text" /></td>
		                <td width="35%" align="right" nowrap="nowrap" bgcolor="#FFFFFF" class="academic_fee_label" id="t_oneth" style="padding-right:10px;">&nbsp;</td>
		                </tr>
		              <tr bgcolor="#EFEFEF">
		                <td height="20" align="right" nowrap="nowrap">500 X </td>
		                <td align="center" valign="middle"><input name="fivehu" class="form-control input-sm" id="fivehu" size="3" style="text-align:right" maxlength="3" onkeyup="call_cash_total()" type="text" /></td>
		                <td align="right" nowrap="nowrap" class="academic_fee_label" id="t_fivehu" style="padding-right:10px;">&nbsp;</td>
		               </tr>
		              <tr bgcolor="#EFEFEF">
		                <td height="20" align="right" nowrap="nowrap" bgcolor="#FFFFFF">100 X </td>
		                <td align="center" valign="middle" bgcolor="#FFFFFF"><input name="onehu" class="form-control input-sm" id="onehu" size="3" style="text-align:right" maxlength="3" onkeyup="call_cash_total()" type="text" /></td>
		                <td align="right" nowrap="nowrap" bgcolor="#FFFFFF" class="academic_fee_label" id="t_onehu" style="padding-right:10px;">&nbsp;</td>
		              </tr>
		              <tr bgcolor="#EFEFEF">
		                <td height="20" align="right" nowrap="nowrap">50 X </td>
		                <td align="center" valign="middle"><input name="fivete" class="form-control input-sm" id="fivete" size="3" style="text-align:right" maxlength="3" onkeyup="call_cash_total()" type="text" /></td>
		                <td align="right" nowrap="nowrap" class="academic_fee_label" id="t_fivete" style="padding-right:10px;">&nbsp;</td>
		               </tr>
		              <tr bgcolor="#EFEFEF">
		                <td height="20" align="right" nowrap="nowrap" bgcolor="#FFFFFF">Other </td>
		                <td align="center" valign="middle" bgcolor="#FFFFFF"><input name="otherte" class="form-control input-sm" id="otherte" size="3" style="text-align:right" maxlength="5" onkeyup="call_cash_total()" type="text" /></td>
		                <td align="right" nowrap="nowrap" bgcolor="#FFFFFF" class="academic_fee_label" id="t_otherte" style="padding-right:10px;">&nbsp;</td>
		                </tr>
					  <tr bgcolor="#EFEFEF">
		    <td height="20" colspan="2">Total </td>
		    <td  align="right" id="t_total" style="padding-right:10px; font-weight:bold;">&nbsp;</td>
		  </tr>
		  <tr>
		    <td height="20" colspan="2" bgcolor="#FFFFFF" >Balance Amount </td>
		    <td  align="right" bgcolor="#FFFFFF" id="t_total_balance" style="padding-right:10px; font-weight:bold;">&nbsp;</td>
		  </tr>
		            </tbody>
		        </table>
</span>
<span id="cheque_mode" style="display:none; ">
				<table  class="table"  border="0" cellpadding="0" cellspacing="0" width="100%" >
		              <tbody>
		                <tr bgcolor="#EFEFEF">
		                  <td height="30" width="15%">No.</td>
		                  <td align="left" valign="middle" width="85%"><input name="cheque_no" id="cheque_no" class="form-control input-sm" size="15" maxlength="100" type="text" /></td>
		                </tr>
		                <tr>
		                  <td height="30">Date</td>
		                  <td align="left" valign="middle"><input name="cheque_date" id="cheque_date" class="form-control calendar" size="10" maxlength="10" type="text" /> </td>
		                </tr>
		                <tr bgcolor="#EFEFEF">
		                  <td height="30">Bank </td>
		                  <td align="left" valign="middle"><input name="cheque_bank_name" id="cheque_bank_name" class="form-control" size="25" maxlength="255" type="text" /></td>
		                </tr>
		                <tr>
		                  <td height="30">Amount </td>
		                  <td align="left" valign="middle"><input name="cheque_amount" id="cheque_amount" class="form-control" size="10" maxlength="10" type="text" /></td>
		                </tr>
		              </tbody>
		            </table>
							</span>
							<br /><br />
							</div>
							</div>
		</div>
		</div>
		</section>
		</div>

</div>
 </form>
 
 <?PHP } ?>
  </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>
   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'].$basic_js_details_array['printelement']; ?>
      <script src="student_fee_add.js?v=2" type="text/javascript"></script>
      <script>
      <?
      if($final_receipt_content){ echo "$(document).ready(function() {printReceipt() });"; } ?>
      </script>
  </body>
</html>
