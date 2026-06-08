<?
include_once('config.php');
 $flag=$_REQUEST['flag'];
 if($flag==1)
{
    
	 $payroll_id=explode(',',$_REQUEST['pyrl']);
	 
	 
	 
	 $output='<select name="payroll_type[]" id="payroll_type" class="form-control mcheck" multiple required >';
	 
	 $sql_cat="SELECT DISTINCT(B.att_category), A.id, A.payroll_type FROM basic_setup_payroll_tb AS A LEFT JOIN staff_profile_tb AS B ON A.id=B.att_category WHERE A.del=1 AND B.del=1 AND (B.releaving_date ='0000-00-00' OR B.releaving_date>DATE(NOW())) order by A.payroll_type ASC";
              		$result_cat = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_cat);
              		while(($rows_cat = mysqli_fetch_array($result_cat)) != false)
              		{
              			$id_1=$rows_cat['id'];
              			$payroll_type_1=$rows_cat['payroll_type'];
              			$payroll_type_1=stripslashes($payroll_type_1);
              			$payroll_array[$id_1]=$payroll_type_1;
              			
              			if(in_array($id_1,$payroll_id)==true)
              			$output.="<option value='$id_1' selected>$payroll_type_1</option>";
              			else
              			$output.="<option value='$id_1'>$payroll_type_1</option>";
              		}
	 
	 $output.='</select>';

echo $output;
  
  }
?>
