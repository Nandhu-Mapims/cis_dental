<?
session_start();
if(!$_SESSION['myusername_login']){
header("location:logout");
}
$a_username=$_SESSION['myusername_login'];
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);//////////////Log////////////
include_once('config.php');
include_once('log.php');
date_default_timezone_set(ADMIN_TIME_ZONE);
$a_user_ip=$_SERVER['REMOTE_ADDR'];
$a_user_dt=date("Y-m-d H:i:s");
$a_user_os=$_SERVER['HTTP_USER_AGENT'];
$url_ref=$_SERVER['REQUEST_URI'];
 $request_status=0;
 $final_attendance_status='<div class="alert alert-block alert-danger fade in">
<button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button>
Invalid Request ID...</div>';
 if($_SERVER['REQUEST_METHOD']=='POST'){ 
 $flag=$_REQUEST['flag'];
if($flag==1)
{
$st_id=$_SESSION['current_staffid'];
$session_id=$_SESSION['current_session'];
$task_id=$_REQUEST['task_id'];

$sql_search="SELECT A.staff_id, A.staff_name, A.staff_initial, A.staff_title, A.staff_gender, A.job_category, B.staff_image, B.created_dt, A.att_category, A.joined_date FROM staff_profile_tb AS A INNER JOIN att_access_tb AS B ON A.id = B.staff_id WHERE A.del=1 AND A.id='$st_id' AND (A.releaving_date>DATE(NOW()) OR A.releaving_date='0000-00-00') AND B.del=1 AND B.staff_id='$st_id' AND B.id='$session_id' ";
$result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_search);
if(mysqli_num_rows($result_search)>0)
{
$row_search=mysqli_fetch_array($result_search);
$staff_id=$row_search[0];
$staff_name=$row_search[1];
$staff_initial=$row_search[2];
$staff_title=$row_search[3];
$staff_gender=$row_search[4];
$job_category=$row_search[5];
$staff_image=$row_search[6];
$created_dt=$row_search[7];
$att_category=$row_search[8];
$joined_date=$row_search[9];
if($staff_title)$staff_title.='. ';
$staff_name=trim(addslashes($staff_title.' '.$staff_initial.' '.$staff_name));
$current_date=date("Y-m-d");
$row_cat=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT  B.name FROM staff_designation_tb AS A INNER JOIN  staff_desg_master AS B ON A.designation=B.id WHERE A.del=1 AND A.staff_id='$st_id'  AND A.from_date<='$current_date' AND (A.to_date>='$current_date' OR  A.to_date='0000-00-00') AND A.is_academic=1 AND B.del=1 ORDER BY A.id ASC"));
$job_designation=$row_cat[0];
if($job_designation=='')
{
$row_cat=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT category_name FROM  edu_setup_tb WHERE category="Category"  AND id="'.$job_category.'" ORDER BY category_order ASC'));                                                                   
$job_designation=$row_cat['category_name'];
}

$request_id=str_replace('PR', '', $task_id); 
if($request_id && is_numeric($request_id))
{

  $f_product_id=substr($f_product_id,0,-1);  

  $sql_fee=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id, A.request_id, A.staff_id, A.staff_img, A.created_dt, A.po_purpose, A.po_amount, A.po_type, A.comments, A.status, A.pro_amount, A.mes_amount, A.app_amount, A.bal_amount, A.req_reference FROM inventory_po AS A where A.del=1 AND A.request_id='$request_id' AND A.staff_id='$st_id' AND A.status=1 ");
  if(mysqli_num_rows($sql_fee)>0)
  {
    include_once("assets/barcode/barcode.inc.php");
    include_once("widget_config.php");  
    $getReceiptFromat=getReceiptFormat($job_category,'purchase_request');
    $row_cat_check=1; 
    $row_fee=mysqli_fetch_array($sql_fee);
    $r_id=$row_fee[0];
    $request_id=$row_fee[1];
    $stf_id=$row_fee[2];
    $staff_img=$row_fee[3];
    $created_dt=$row_fee[4];
    $po_purpose=$row_fee[5];
    $po_amount=$row_fee[6];
    $po_type=$row_fee[7]; 
    $l_comments=$row_fee[8];
    $l_status=$row_fee[9];  
    $l_pro_amount=$row_fee[10]+0; 
    $l_mes_amount=$row_fee[11]+0;
    $l_app_amount=$row_fee[12]+0;
    $l_bal_amount=$row_fee[13]+0;
    $l_req_reference=$row_fee[14];

    $f_total=$l_pro_amount+$l_mes_amount;
 
    $receipt_id='VR'.$row_fee[1]; 
    $p_receipt_id='PR'.$row_fee[1]; 
    $r_split=explode('/',$l_req_reference);
    $receipt_ref1=$receipt_id.'/'.$r_split[1]; 

    $b_data=$receipt_id;
    if($b_data){
    $bar= new BARCODE();
    if($bar==false)
    {
    die($bar->error());
    }
    $barnumber=$b_data;  // Data
    $encode='CODE128';
    $bar->setSymblogy($encode);
    $bar->setHeight(20);  // Height
    $bar->setScale(2);    // Scale
    $bar->setHexColor('#230000','#FFFFFF');  // Font Color && Bg Color
    $b_data=str_replace('/', '_', $b_data);
    $return = $bar->genBarCode($barnumber,'png',$b_data); //file_type, File Name
    $barcode_image="<img src='assets/barcode/img/$b_data.png' class='barcode' />";
    }

    $log_object=array('purchase_voucher','Print','Successful',$receipt_id,$a_user_dt,$a_user_ip,$a_user_os,$st_id);
    insert_log($log_object);


     $sql_leave=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM inventory_po_more WHERE del=1 AND request_id='$r_id' ");
     $leave_date_string='';
     $refc=0;
     while(($row_leave=mysqli_fetch_array($sql_leave))!=false)
     { 

      $ref_id=$row_leave['id'];
      $req_p_id=$row_leave['p_id'];
      $req_p_count=$row_leave['p_count']; 
      $req_p_unit=$row_leave['p_unit'];  
      $req_ap_id=$row_leave['ap_id']; 
      $req_ap_unit=$row_leave['ap_unit'];
      $req_a_quantity=$row_leave['a_quantity'];  
      $req_a_unitprice=$row_leave['a_unitprice']; 
      $req_a_amount=$row_leave['a_amount']; 
      $req_a_tax=$row_leave['a_tax']; 
      $req_a_total_amount=$row_leave['a_total_amount']; 
 
      if($req_p_unit)
      {
        $sql_unit=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM `inventory_unit` WHERE  id='$req_p_unit' "));
        $u_title=$sql_unit['title'];
      }
      $a_unit_str=$u_title;
      if($req_ap_unit)
      {
        $sql_unit=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM `inventory_unit` WHERE  id='$req_ap_unit' "));
        $a_unit_str=$sql_unit['title'];
      }
        
      $sql_select=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.title, B.title, C.title, A.p_code, B.p_code, C.c_code FROM inventory_master_subproduct AS A INNER JOIN inventory_master_product AS B ON A.p_id=B.id INNER JOIN inventory_category AS C ON A.c_id=C.id WHERE A.del=1  AND B.del=1  AND C.del=1  AND A.id='".$req_p_id."' "));  
      $pst_title=$sql_select[0];
      $pd_title=$sql_select[1];  
      $category_id=$sql_select[2]; 
      $pst_code=$sql_select[5].$sql_select[4].$sql_select[3];  
      $ct_title=stripslashes(substr(trim($category_id),0,3));
      $req_pro_details=$req_pro_details1=$pst_code.' - '.$ct_title.' / '.$pd_title.' / '.$pst_title;
      $req_pro_unit=$req_p_count.' '.$u_title;
      $req_pro_unit1=$req_a_quantity.' '.$a_unit_str;
      
      if($req_p_id!=$req_ap_id){
          $sql_select=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.title, B.title, C.title, A.p_code, B.p_code, C.c_code FROM inventory_master_subproduct AS A INNER JOIN inventory_master_product AS B ON A.p_id=B.id INNER JOIN inventory_category AS C ON A.c_id=C.id WHERE A.del=1  AND B.del=1  AND C.del=1  AND A.id='".$req_ap_id."' "));  
          $pst_title=$sql_select[0];
          $pd_title=$sql_select[1];  
          $category_id=$sql_select[2]; 
          $pst_code=$sql_select[5].$sql_select[4].$sql_select[3];  
          $ct_title=stripslashes(substr(trim($category_id),0,3));
          $req_pro_details1=$pst_code.' - '.$ct_title.' / '.$pd_title.' / '.$pst_title;
      }
      $check1=$req_pro_details.$req_pro_unit;
      $check2=$req_pro_details1.$req_pro_unit1;
      $altered_product='';
      if($check1!=$check2)
      $altered_product='Req.: '.$req_pro_details.' - '.$req_pro_unit.'<br>';

       $f_product_label.='<tr>
       <td align="left" width="95%" valign="top" style="border-bottom:solid 3px #333;"  > <p class="rid2">'.$req_pro_details1.' 
       <span class="p_count">'.$req_pro_unit1.'</span></p>
       <p class="rid3">'.$altered_product.$req_a_quantity.'x'.$req_a_unitprice.'='.$req_a_amount.' | Tax: '.($req_a_tax+0).'% | Total: '.$req_a_total_amount.'</p></td> 
       <td height="15" width="5%" align="right" valign="top"  style="border-bottom:solid 3px #333;" ><div class="task_counter">'.(++$pc).'</div></td></tr>';
    }

    $ref_receipt_details='';
    if($l_app_amount!=$f_total)
    {
      if($l_app_amount>$f_total)
      { 
        $f_paid_amt=$l_app_amount-$f_total;
        $ref_receipt_details='  <tr> <td  height="10" align="left" valign="top" class="d_border_bottom" >  <p class="vo_str">
          Already paid <strong>Rs.'.IND_money_format($l_app_amount).'</strong> Balance amount <strong>Rs.'.IND_money_format($f_paid_amt).'</strong> to be collected from <br>'.stripslashes($staff_name).' <strong>('.$staff_id.')</strong>.</p></td> </tr>  
            <tr><td height="30" align="left" valign="middle" ><p class="vo_str">Amount <strong>Rs.'.IND_money_format($f_paid_amt).'</strong> received from <br>'.stripslashes($staff_name).' <strong>('.$staff_id.')</strong>. </p> </td></tr>
            <tr><td height="20" align="left" valign="top"> 
      <table border="0" cellpadding="0" cellspacing="0" width="100%">
          <tbody> 
          <tr>
          <td align="left" width="50%" valign="bottom"  height="50"><p class="rid1"> </p></td>

          <td align="right" width="50%" valign="bottom" ><p class="rid1">Authorized Signature</p></td> 
          </tr>
          </tbody></table><br>
          </td>
          </tr> 
           ';
      }
      else if($l_app_amount<$f_total)
      { 
        $f_paid_amt=$f_total-$l_app_amount;
        $ref_receipt_details='  <tr> <td  height="10" align="left" valign="top" class="d_border_bottom">  <p class="vo_str">
          Already paid <strong>Rs.'.IND_money_format($l_app_amount).'</strong> Balance amount <strong>Rs.'.IND_money_format($f_paid_amt).'</strong> to be paid to <br>'.stripslashes($staff_name).' <strong>('.$staff_id.')</strong>.</p> </td> </tr> 
           
 
            <tr><td height="30" align="left" valign="middle" ><p class="vo_str">Amount <strong>Rs.'.IND_money_format($f_paid_amt).'</strong> paid to <br>'.stripslashes($staff_name).' <strong>('.$staff_id.')</strong>. </p> </td></tr>
            <tr><td height="20" align="left" valign="top"> 
      <table border="0" cellpadding="0" cellspacing="0" width="100%">
          <tbody> 
          <tr>
          <td align="left" width="50%" valign="bottom"  height="50"><p class="rid1">Receiver Signature</p></td>

          <td align="right" width="50%" valign="bottom" ><p class="rid1">Authorized Signature</p></td> 
          </tr>
          </tbody></table><br>
          </td>
          </tr> 
           ';
      }
    }
 
    $final_attendance_status='<div id="container" style="min-height:400px; height:auto;">
          <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%">
          <tbody><tr> <td  valign="top"><div id="top">
            <table border="0" cellpadding="0" cellspacing="0" width="100%">
          <tbody><tr><td height="92" valign="middle" align="center"><p class="company1" >'.ADMIN_TITLE1.'</p><p class="address"  >'.ADMIN_TITLE2.'</p> </td>
            </tr></tbody></table>
            </div></td>
          </tr> 
          <tr><td height="40"align="center" valign="middle" ><p class="receipt">Voucher</p>
            <p class="rid"  ><strong>'.$receipt_ref1.'</strong></p><br></td></tr> 
 
            <tr><td>  
          <table border="0" cellpadding="1" cellspacing="0" width="100%" style="border-top:solid 3px #333;">   
           '.$f_product_label.'
          </table>  
          </td>
          </tr>
          <tr> <td  height="10" align="left" valign="top"  ></td> </tr> 
          <tr> <td  height="10" align="left" valign="top"  > 
 <p class="vo_str">
          A sum of amount <strong>Rs.'.IND_money_format($f_total).'</strong> ('.convertNumberToWords($f_total).') paid towards <strong>'.$p_receipt_id.'</strong>. </td> </tr>
</p>
          <tr><td>  
          

  <table border="0" cellpadding="0" cellspacing="0" width="80%">    
       <tr>
       <td align="left" valign="bottom"  height="20" width="55%" nowrap class="vo_str">Bill Amount</td>
       <td align="left" valign="bottom" class="vo_str" width="5%" nowrap>: Rs.</td>
       <td align="right" valign="bottom" class="rid2" width="40%" nowrap>'.IND_money_format($l_pro_amount).'</td>
       </tr>
       '.($l_mes_amount!=0?'
       <tr>
       <td align="left" valign="bottom"  height="15" nowrap class="vo_str">Transport Charges</td>
       <td align="left" valign="bottom" class="vo_str" nowrap>: Rs.</td>
       <td align="right" valign="bottom" class="rid2" nowrap>'.IND_money_format($l_mes_amount).'</td>
       </tr>':'').' 
       <tr>
       <td align="left" valign="bottom"  height="15" nowrap class="vo_str">Total Amount</td>
       <td align="left" valign="bottom" class="vo_str" nowrap>: Rs.</td>
       <td align="right" valign="bottom" class="d_border_top d_border_bottom rid2" nowrap>'.IND_money_format($f_total).'</td>
       </tr> 
  </table>  
       </td></tr>
          <tr> <td  height="20" align="left" valign="top"  ></td> </tr>  
          <tr><td height="20" align="left" valign="top"> 
      <table border="0" cellpadding="0" cellspacing="0" width="100%">
          <tbody>
          <tr>
          <td align="left" width="100%" valign="bottom" colspan="2">
          <p class="rid3"><small>Submitted By<br>'.stripslashes($staff_name).'<strong>('.$staff_id.')</strong></small></p> 
           </p></td> 
          </tr>
          <tr>
          <td align="left" width="50%" valign="bottom"  height="30"><p class="rid1">Signature</p></td>

          <td align="right" width="50%" valign="bottom" ><p class="rid1">Authorized Signature</p></td> 
          </tr>
          </tbody></table><br>
 </td>
          </tr>
           
         
          <tr><td  align="left" valign="middle" ><p class="content3" style="padding:10px 0px;">Generated on '.date('d-m-Y h:i a, l',strtotime($a_user_dt)).'</p></td></tr> 
         
            <tr><td height="20" align="center" >'.$barcode_image.' </td>  </tr>
          '.($getReceiptFromat['message']?'<tr><td height="30" align="left" valign="bottom" style="bottom-border:dotted 1px #f4f4f4;">
<p class="fees_table name-small">'.$getReceiptFromat['message'].'</p> </td></tr>':'').'
           
          <tr><td height="30" align="left" valign="middle"><div style="border-bottom:dashed 1px #000; width:100%; height:5px;"> </div></td></tr>
          '.($ref_receipt_details?'
          <tr><td height="40"align="center" valign="middle" ><p class="receipt">Reference</p>
            <p class="rid"  ><strong>'.$receipt_ref1.'</strong></p></td></tr> 


            '.$ref_receipt_details:'').'
<tr><td height="30" align="left" valign="bottom" > - </td></tr>
          </tbody></table>
        </div>';
        $request_status=1;


 


  }
   
}  
} 

}

 echo $request_status.'^^^^^'.$final_attendance_status;
} 
?>