<?
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
include('config.php');
$receipt_no=$_GET['receipt_no'];
$flag=$_GET['flag'];
if($flag==1)
{
$s_count=0;
$sql_2="SELECT * FROM student_fee WHERE del =1 AND receipt_no='$receipt_no' ORDER BY id ASC";
$result_2=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_2);
if(mysqli_num_rows($result_2)>0)
{
$a_counter=0;
$final_fee_type='';
$final_fee_amount_temp=0;
$final_discount_amount=0;
$final_paid_date='';
$final_fee_name_details=array(); 
$sql="SELECT * FROM  fee_label_master WHERE  del=1 ORDER BY fee_order ASC";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
while(($rows=mysqli_fetch_array($result))!=false)
{
$id=$rows['id'];
$category_name=$rows['fee_name'];
$final_fee_name_details[$id]=stripslashes($category_name); 
}
		
while(($row_2=mysqli_fetch_array($result_2))!=false)
{
    $f_id=$row_2['id'];
    $fee_id=$row_2['fee_id'];
    $fee_name=$row_2['fee_name'];
    $admission_no=$row_2['register_no'];
    $ref_receipt_no =$row_2['receipt_no'];
    $ref_paid_date=$row_2['paid_date'];
    $ref_fee_amount=$row_2['amount'];
    $ref_fine_amount=$row_2['fine_amount'];
    $ref_discount_amount=$row_2['discount_amount'];
    $ref_total_amount=$row_2['total_amount'];
    if($a_counter==0)
    {
        $sql_academic_details="select  	A.register_no, A.student_name, A.student_initial, A.academic_year, B.degree_name, B.department_name from student_profile_tb as A inner join basic_setup_course_tb as B on A.course_id=B.id  where A.del=1 AND B.del=1 AND A.register_no='$admission_no'  ";
        $result_academic_details=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_academic_details);
        $row_academic_details=mysqli_fetch_array($result_academic_details);
        $admission_no=$row_academic_details[0];
        $student_name=$row_academic_details[1];
        $student_initial=$row_academic_details[2];
        $academic_year=$row_academic_details[3];
        $degree_name=$row_academic_details[4];
        $department_name=$row_academic_details[5];
        $final_discount_amount=$ref_discount_amount;
        $final_paid_date=date('d-m-Y', strtotime($ref_paid_date));
        $a_counter++;
    }
    $final_fee_type.=$final_fee_name_details[$fee_name].'</br>';
    $final_fee_amount_temp+=$ref_fee_amount;
}

$temp_academic_year1=explode('-',$academic_year);

$student_name=trim(ucwords($student_name).' '.strtoupper($student_initial));
$degree_name=trim(ucwords($degree_name).' '.strtoupper($department_name)).' '.$academic_year;


//$final_fee_amount_temp+=$ref_fine_amount;
//$final_fee_amount_temp-=$final_discount_amount;


echo '
 <table width="400" height="100%" border="0" cellpadding="0" cellspacing="0" class="table table-bordered">
 <tr>
 <td width="100" height="30" valign="top"><strong>Receipt</strong></td>
 <td width="300" valign="top">'.$ref_receipt_no.'</td>
 </tr>
 <tr>
 <td height="30" valign="top"><strong>Date</strong></td>
 <td valign="top">'.$final_paid_date.'</td>
 </tr>
 <tr>
 <td height="30" valign="top"><strong>Roll No.</strong></td>
 <td valign="top">'.$admission_no.'</td>
 </tr>
 <tr>
 <td height="30" valign="top"><strong>Name</strong></td>
 <td valign="top">'.$student_name.'</td>
 </tr>
 <tr>
 <td height="30" valign="top"><strong>Course</strong></td>
 <td valign="top">'.$degree_name.'</td>
 </tr>
 <tr>
 <td height="30" valign="top"><strong>Fee Details</strong></td>
 <td valign="top">'.$final_fee_type.'</td>
 </tr>
  <tr>
 <td height="30" valign="top"><strong>Fee Amount</strong></td>
 <td valign="top">'.$final_fee_amount_temp.'</td>
 </tr>
</table>^^^^^allow';

 }
 else
 {
 echo '<p class="text-danger">Requested receipt no can\'t be found...</p>^^^^^deny';
 }


}

?>
