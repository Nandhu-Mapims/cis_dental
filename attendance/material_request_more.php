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
Invalid Staff ID: <strong>'.$staff_id.'</strong> </div>';
 if($_SERVER['REQUEST_METHOD']=='POST'){ 
 $flag=$_REQUEST['flag'];
if($flag==1)
{
$st_id=$_SESSION['current_staffid'];
$session_id=$_SESSION['current_session'];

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
 
$po_purpose=$_POST['po_purpose']; 
$po_product_list=$_POST['po_product'];
$po_quantity_list=$_POST['po_quantity'];
$po_unit_list=$_POST['po_unit']; 
$po_brand_list=$_POST['po_brand'];
$po_usage_list=$_POST['po_usage'];
 
$po_purpose=addslashes($po_purpose); 

 

$final_error_msg=''; 
$f_product_id='';
$f_product_label='';
$product_array=array();
$product_cat_array=array();
$product_label_array=array();
$product_cat_count=array();
if(sizeof($po_product_list)==0  || $po_purpose=='' || sizeof($po_quantity_list)==0  )
{
$final_error_msg='<div class="alert alert-block alert-danger fade in">
<button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button>
Please fill all fields...  </div>';
}
else
{
for($p=0;$p<sizeof($po_product_list);$p++)
{
    $pid=trim($po_product_list[$p]);
    if($pid){
    $sql_select=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id, A.title, A.p_code, B.p_code, C.c_code, B.title, C.title FROM inventory_master_subproduct AS A INNER JOIN inventory_master_product AS B ON A.p_id=B.id INNER JOIN inventory_category AS C ON A.c_id=C.id WHERE A.del=1  AND B.del=1  AND C.del=1  AND A.id='".$pid."' ")); 
    $pst_id=$sql_select[0];
    $pst_title=$sql_select[1];  
    $pst_code=$sql_select[4].$sql_select[3].$sql_select[2];  
    $pd_title=$sql_select[5];  
    $ct_title=$sql_select[6]; 
    $ct_title=stripslashes(substr(trim($ct_title),0,3));
    $pd_title=stripslashes(trim($pd_title));  
    $pst_title=stripslashes(trim($pst_title)); 


    $pbrand=addslashes($po_brand_list[$p]);
    $sql_brand=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT p_make, p_brand, p_ref_no, id, p_quan, p_serial_no FROM `inventory_tb` WHERE  del=1  AND id='".$pbrand."'"));  
    $c_p_make=$sql_brand['p_make']; 
    $c_p_brand=$sql_brand['p_brand'];  
    $c_code=$sql_brand['p_ref_no']; 
    $p_brand_id=$sql_brand['id']; 
    $p_p_quan=$sql_brand['p_quan']; 
    $p_serial_no=$sql_brand['p_serial_no'];
    $c_title=stripslashes(trim($c_p_make.' '.$c_p_brand));
    if($p_brand_id==''){
        $p_brand_id='na-'.$p;
        $c_title='New'; 
    }
    if($p_brand_id!='')
    {
      $pcount=addslashes($po_quantity_list[$p]);
      $punit=addslashes($po_unit_list[$p]);
      $pusage=addslashes($po_usage_list[$p]);
      
      $st_code1=$c_code;
      if($st_code1=='')
        $st_code1=$p_brand_id;
      $product_array[$p_brand_id]['q']=$pcount;
      $product_array[$p_brand_id]['u']=$punit;
      $product_array[$p_brand_id]['b']=$pbrand;
      $product_array[$p_brand_id]['r']=$pusage;
      $product_array[$p_brand_id]['p']=$pst_id;
      $f_product_id.=$p_brand_id.',';
      $product_cat_array[$p_brand_id]=$st_code1;
      $product_cat_count[$pusage]++;

     


      $sql_unit=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM `inventory_unit` WHERE  id='$punit' "));
      $u_title=$sql_unit['title'];


      $product_label_array[$st_code1]='<td align="left" width="95%" valign="top" style="border-bottom:solid 3px #333;"  > 
      <p class="rid2">'.$c_code.($c_title?' - '.$c_title:'').' <span class="p_count">'.$pcount.' '.$u_title.'</span></p>
      <p class="rid1">'.$ct_title.($pd_title?' / '.$pd_title:'').($pst_title?' / '.$pst_title:'').($p_serial_no && $p_p_quan>0?' / '.$p_serial_no:'').'</p>

      <table border="0" cellpadding="2" cellspacing="0" width="100%" >
          <tbody>

          <tr> 
          <td align="left" width="50%" valign="middle" class="rid3"> Available <span class="p_count">'.($p_p_quan+0).' '.$u_title.'</span> </td>   
          <td align="center" width="5%" valign="middle" ><div style="width:10px; height:10px; border:solid 1px #333;line-height: 6px;" >&#10004;</div></td>
          <td align="left" width="45%" valign="middle" class="rid3" > '.$pusage.' </td>  
          </tr> 

          </tbody></table> 


          </td>  ';
    }
    }
}

}

if($final_error_msg=='' && $f_product_id  && $po_purpose  )
{
  $f_product_id=substr($f_product_id,0,-1);  
  ksort($product_label_array);
  asort($product_cat_array);
  ksort($product_cat_count);
  $pc=0;
  foreach($product_label_array as $pro_data)
  $f_product_label.='<td height="15" width="5%" align="right" valign="top"  style="border-bottom:solid 3px #333; border-right:solid 1px #333;" ><div class="task_counter">'.(++$pc).'</div></td>'.$pro_data.'</tr>';

  include_once("assets/barcode/barcode.inc.php");
  include_once("widget_config.php");  
  $getReceiptFromat=getReceiptFormat($job_category,'material_request');
  $row_cat_check=1;


  $sql_rel1="INSERT INTO inventory_mr(request_id, staff_id, staff_img, po_purpose,  created_dt, created_ip, created_by) SELECT (request_id+1),  '$st_id', '$staff_image','$po_purpose', '$a_user_dt', '$a_user_ip', '$a_username' FROM inventory_mr WHERE del=1  ORDER BY request_id+0 DESC LIMIT 0,1";
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_rel1);
  if($result)
  {
$row_request= mysqli_fetch_array( mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id, request_id FROM inventory_mr WHERE del=1 AND staff_id='".$st_id."' AND staff_img='".$staff_image."'  AND created_dt='".$a_user_dt."' AND created_ip='".$a_user_ip."' AND created_by='".$a_username."' "));
$ref_id=$row_request[0];
$receipt_id='MR'.$row_request[1]; 

$ac_month=date('m',strtotime($a_user_dt));
$ac_year=date('Y',strtotime($a_user_dt)); 
$row_request= mysqli_fetch_array( mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(id) FROM inventory_mr WHERE del=1 AND id<='".$ref_id."' AND MONTH(created_dt)='".$ac_month."' AND YEAR(created_dt)='".$ac_year."' "));
$receipt_ref=$receipt_id.'/'.$row_request[0]; 
$receipt_ref1=$receipt_id.'<span class="receipt_box">'.$row_request[0].'</span>';  
$sql_query=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE inventory_mr SET req_reference = "'.$receipt_ref.'" where id = "'.$ref_id.'"');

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
$bar->setHeight(25);  // Height
$bar->setScale(1.5);    // Scale
$bar->setHexColor('#230000','#FFFFFF');  // Font Color && Bg Color
$b_data=str_replace('/', '_', $b_data);
$return = $bar->genBarCode($barnumber,'png',$b_data); //file_type, File Name
$barcode_image="<img src='assets/barcode/img/$b_data.png' class='barcode' />";
}

foreach($product_cat_array as $pid => $ptid)
{
  $pcount=$product_array[$pid]['q'];
  $punit=$product_array[$pid]['u'];
  $pbrand=$product_array[$pid]['b'];
  $pusage=$product_array[$pid]['r'];
  $pcat=$product_array[$pid]['p'];

  $sql_query=mysqli_query($GLOBALS["__CIS_MYSQLI"], "INSERT INTO inventory_mr_more(request_id, staff_id, p_cat, sp_id, p_id, p_usage, p_count, p_unit, created_dt, created_ip, created_by) 
  VALUES ('$ref_id', '$st_id', '$pcat', '$pid', '$pbrand', '$pusage', '$pcount', '$punit', '$a_user_dt', '$a_user_ip', '$a_username')");

   

}

//$inWords=convertNumberToWords($po_amount);

$log_object=array('material_request','Add','Successful',$receipt_id,$a_user_dt,$a_user_ip,$a_user_os,$st_id);
insert_log($log_object);
$in_dt=array($a_user_dt, $a_user_ip, $a_username);
/*$product_cat_str='';
foreach($product_cat_count as $catStr => $ccount)
  $product_cat_str.=$catStr.': '.$ccount.', ';
$product_cat_str=substr($product_cat_str,0,-2); */

 $final_attendance_status='<div id="container" style="min-height:400px; height:auto;">
          <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%">
          <tbody><tr> <td  valign="top"><div id="top" style="height:35px;">
            <table border="0" cellpadding="0" cellspacing="0" width="100%">
          <tbody><tr><td height="35" valign="middle" align="center"><p class="company1" >'.ADMIN_TITLE1.'</p><p class="address" >'.ADMIN_TITLE2.'</p></td>
            </tr></tbody></table>
            </div></td>
          </tr> 
          <tr><td height="40"align="center" valign="middle" ><p class="receipt">MST Request</p></td></tr> 
          <tr> <td  > 
        <table border="0" cellpadding="0" cellspacing="0" width="100%" >
          <tbody>
          <tr>
            <td width="50%" height="15" align="left" valign="middle" nowrap> <p class="date_str">No: <strong  >'.$receipt_ref.'</strong></p>		 </td>
            <td  width="50%" align="center" valign="middle" nowrap> <p class="date_str">Date: <strong >'.date('d-m-Y',strtotime($a_user_dt)).'</strong></p></td>
          </tr>
          
          <tr><td  width="100%" colspan="2"> 
          <p class="rid2"><span style="font-weight:normal">Requester:</span> <strong>'.stripslashes($staff_name).'</strong><br><span style="font-weight:normal">'.$staff_id.' | '.stripslashes($job_designation).'</span></p>
          <p class="rid2"><span style="font-weight:normal">Purpose:</span> '.$po_purpose.'</p>
           </td>
            
          </tr>
  

          </tbody></table>
          
           </td>
          </tr>

 
          <tr> <td  height="10" align="left" valign="top"  >  </td> </tr>
            <tr><td>  
          <table border="0" cellpadding="2" cellspacing="0" width="100%" style="border-top:solid 3px #333;">   
           '.$f_product_label.'
          </table>  
          </td>
          </tr>
             
            
           <tr><td height="10" align="left" valign="top"> </td></tr>
          <tr><td>  
          <table border="0" cellpadding="0" cellspacing="0" width="100%">    
       <tr><td align="left" valign="bottom"  height="15" width="20%"><p class="rid3">Purpose</p></td>
       <td align="center" valign="bottom" class="border_bottom" width="80%"></td></tr>
       <tr><td align="center" colspan="2" valign="bottom" class="border_bottom" height="30" ></td></tr> 
  </table> 
       </td></tr>
            
          <tr><td height="20" align="left" valign="top"> 
      <table border="0" cellpadding="0" cellspacing="0" width="100%" height="50">
          <tbody>
          <tr>
          <td align="left" width="50%" valign="bottom" > </td>

          <td align="right" width="50%" valign="bottom" ><p class="rid1">Requester Signature</p></td> 
          </tr>
          </tbody></table><br>
 </td>
          </tr>
          
          
<tr><td height="30" align="center" valign="bottom"  style="border-top:dashed 1px #000; "> <p class="receipt">Approval</p> </td></tr>
        <tr> <td >  
           
          <table border="0" cellpadding="0" cellspacing="0"  >
          <tbody>
          <tr>
          <td align="center" width="10%" valign="middle" height="20"><div style="width:15px; height:15px; border:solid 1px #333;" > </div> </td>
          <td align="left" width="20%" valign="middle" class="rid2"> Accept </td>
          <td align="center" width="10%" valign="middle" ><div style="width:15px; height:15px; border:solid 1px #333;" > </div> </td>
          <td align="left" width="20%" valign="middle" class="rid2"> Reject </td>
          <td align="center" width="10%" valign="middle" ><div style="width:15px; height:15px; border:solid 1px #333;" > </div> </td>
          <td align="left" width="20%" valign="middle" class="rid2"> Hold </td>
          </tr> 
          </tbody></table>
          
           </td>
          </tr>
          
          
        <tr> <td >  
          <table border="0" cellpadding="0" cellspacing="0" width="100%">
          <tbody> 
          <tr><td align="center"  valign="bottom" class="border_bottom" height="30" colspan="2" ></td></tr>
          <tr><td align="center"  valign="bottom" class="border_bottom" height="30" colspan="2" ></td></tr> 
          </tbody></table> 
        </td>
          </tr> 
          '.$this_month_leave[8].'
        <tr> <td >  
            
            '.$getReceiptFromat['sign'].'
 </td>
          </tr> 
          <tr><td  align="left" valign="middle" ><p class="content3" style="padding:10px 0px;">Generated on '.date('d-m-Y h:i a, l',strtotime($a_user_dt)).'</p></td></tr> 
         
            <tr><td height="20" align="center" >'.$barcode_image.' </td>  </tr>

<tr><td height="30" align="center" valign="bottom"  style="border-top:dashed 1px #000; "> <p class="receipt">Status</p> </td></tr>  
<tr> <td > 

           
          <table border="0" cellpadding="0" cellspacing="0"  >
          <tbody>
          <tr>
          <td align="center" width="10%" valign="middle" height="20"><div style="width:15px; height:15px; border:solid 1px #333;" > </div> </td>
          <td align="left" width="30%" valign="middle" class="rid2"> Available </td>
          <td align="center" width="10%" valign="middle" ><div style="width:15px; height:15px; border:solid 1px #333;" > </div> </td>
          <td align="left" width="30%" valign="middle" class="rid2"> Not Available </td> 
          </tr> 
          </tbody></table>
          
           </td>
          </tr>
    <tr><td>  
          <table border="0" cellpadding="0" cellspacing="0" width="100%">    
       <tr><td align="left" valign="bottom"  height="15" width="30%" nowrap><p class="rid3">Collect from</p></td>
       <td align="center" valign="bottom" class="border_bottom" width="70%"></td></tr> 
       <tr><td align="left" valign="bottom"  height="35" width="30%" nowrap><p class="rid3">Date & Time</p></td>
       <td align="center" valign="bottom" class="border_bottom" width="70%"></td></tr> 
  </table> 
       </td></tr> 
       
       <tr><td height="20" align="left" valign="top"> 
      <table border="0" cellpadding="0" cellspacing="0" width="100%" height="50">
          <tbody>
          <tr>
          <td align="left" width="50%" valign="bottom" > </td>

          <td align="right" width="50%" valign="bottom" ><p class="rid1">Purchase Officer</p></td> 
          </tr>
          </tbody></table><br>
 </td>
          </tr>
          
            
<tr><td height="30" align="center" valign="bottom"  style="border-top:dashed 1px #000; "> <p class="receipt">Issue Register</p> </td></tr>

<tr><td>  
       <table border="0" cellpadding="0" cellspacing="0" width="100%">    
       <tr><td align="left" valign="bottom"  width="10%" nowrap><p class="rid3">Date</p></td>
       <td align="center" valign="bottom" class="border_bottom" width="40%"></td>
       <td align="left" valign="bottom"  height="35" width="10%" nowrap><p class="rid3">Time</p></td>
       <td align="center" valign="bottom" class="border_bottom" width="40%"></td></tr> 
       <tr>
       <td align="left" valign="bottom"  height="35" nowrap><p class="rid3">Details</p></td>
       <td align="center" valign="bottom" class="border_bottom" colspan="3"></td>
       </tr>
  </table> 
       </td></tr> 
<tr><td height="20" align="left" valign="top"> 
      <table border="0" cellpadding="0" cellspacing="0" width="100%" height="50">
          <tbody>
          <tr>
          <td align="left" width="50%" valign="bottom" ><p class="rid1"><br><br>Issuer<br>Sign</p></td>

          <td align="right" width="50%" valign="bottom" ><p class="rid1"><br><br>Requester/<br>Receiver Sign</p></td> 
          </tr>
          </tbody></table><br>
 </td>
          </tr>
           <tr><td  align="left" valign="middle" ><p class="content3" style="padding:10px 0px;">Generated on '.date('d-m-Y h:i a, l',strtotime($a_user_dt)).'</p></td></tr> 
         
            <tr><td height="20" align="center" >'.$barcode_image.' </td>  </tr>
            
          '.($getReceiptFromat['message']?'<tr><td height="30" align="left" valign="bottom" style="bottom-border:dotted 1px #f4f4f4;">
<p class="fees_table name-small">'.$getReceiptFromat['message'].'</p> </td></tr>':'').'
           
          
            
<tr><td height="30" align="left" valign="bottom" > - </td></tr>
          </tbody></table>
        </div>';
        $request_status=1;


}



}
else{
  if($final_error_msg=='')
$final_error_msg='<div class="alert alert-block alert-danger fade in">
<button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button>
Please fill all fields...  </div>';
$final_attendance_status=$final_error_msg;
  $request_status=2;
}




} 

}

 echo $request_status.'^^^^^'.$final_attendance_status;
 }
 else{
  $p_flag=$_REQUEST['flag']; 
  $p_id=$_REQUEST['id'];
  $p_id=addslashes($p_id);

  if($p_flag==1)
  {

   $tabref_string='<select class="form-control  input-id" name="product_name"  id="product_name"   onchange="callSubProductList(this.value)"><option value="">--Select--</option>';
   if($p_id){
    $sql_select="SELECT A.id, A.title, A.p_code, COUNT(B.id) FROM `inventory_master_product` AS A LEFT JOIN inventory_tb AS B ON A.id=B.product_name WHERE A.del=1 AND A.c_id='".$p_id."' GROUP BY A.id ORDER BY A.p_code ASC";
    $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
    while(($row_select=mysqli_fetch_array($result_select))!=false)
    {
    $c_id=$row_select[0];
    $c_title=$row_select[1];  
    $c_code=$row_select[2]; 
    $c_flag=$row_select[3]; 
    $c_flag=($c_flag>0?' *':'');
     $c_title=stripslashes($c_title);
    $tabref_string.='<option value="'.$c_id.'" class="soption">'.$c_code.' - '.$c_title.$c_flag.'</option>'; 
    } 
    }
    $tabref_string.='</select>';
    echo $tabref_string;

  }
  else if($p_flag==2)
  {

   $tabref_string='<select class="form-control  input-id" name="p_sub_name"  id="p_sub_name"  onchange="callProductBrand(this.value)"><option value="">--Select--</option>';
   if($p_id){
    $sql_select="SELECT A.id, A.title, A.p_code, A.p_consume, A.p_return, A.p_preturn, COUNT(B.id), A.p_service, A.p_install FROM `inventory_master_subproduct` AS A LEFT JOIN inventory_tb AS B ON A.id=B.p_sub_name WHERE A.del=1  AND A.p_id='".$p_id."' GROUP BY A.id ORDER BY A.p_code ASC";
	
    $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
    while(($row_select=mysqli_fetch_array($result_select))!=false)
    {
    $c_id=$row_select[0];
    $c_title=$row_select[1];  
    $c_code=$row_select[2]; 
    $c_p_consume=$row_select[3]; 
    $c_p_return=$row_select[4]; 
    $c_p_preturn=$row_select[5]; 
    $c_flag=$row_select[6]; 
	$c_p_service=$row_select[7]; 
    $c_p_install=$row_select[8];
    $c_flag=($c_flag>0?' *':'');
    $c_title=stripslashes($c_title);
    $tabref_string.='<option value="'.$c_id.'" data-u-type="'.$c_p_consume.':'.$c_p_return.':'.$c_p_preturn.':'.$c_p_service.':'.$c_p_install.'" class="soption">'.$c_code.' - '.$c_title.$c_flag.'</option>'; 
    } 
    }
    $tabref_string.='</select>';
    echo $tabref_string;

  } 
  else if($p_flag==3)
  {

   $tabref_string='<select class="form-control  input-id" name="p_brand_name"  id="p_brand_name"  onchange="callProductValidate()"><option value="">--Select--</option>';
   if($p_id){
    $sql_select="SELECT * FROM `inventory_tb` WHERE  del=1  AND p_sub_name='".$p_id."' ORDER BY p_code ASC";
    $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
    while(($row_select=mysqli_fetch_array($result_select))!=false)
    {
    $c_id=$row_select['id'];
    $c_p_make=$row_select['p_make']; 
    $c_p_brand=$row_select['p_brand'];  
    $c_code=$row_select['p_ref_no']; 
    $c_p_unit=$row_select['p_unit']; 
    $c_title=stripslashes(trim($c_p_make.' '.$c_p_brand));
    $tabref_string.='<option value="'.$c_id.'" data-u-unit="'.$c_p_unit.'" class="soption">'.$c_code.' - '.$c_title.'</option>'; 
    } 
    }
    $tabref_string.='</select>';
    echo $tabref_string;

  } 
  else if($p_flag==4)
  {

  $c_id=$_REQUEST['cid'];
  $p_id=$_REQUEST['pid'];
  $s_id=$_REQUEST['sid'];
  $p_count=$_REQUEST['pcount'];
  $p_unit=$_REQUEST['p_unit'];

  $p_brand=$_REQUEST['p_brand'];
  $p_usage=$_REQUEST['p_usage'];

  $c_id=addslashes($c_id);
  $p_id=addslashes($p_id);
  $s_id=addslashes($s_id);
  $p_count=addslashes($p_count);
  $p_unit=addslashes($p_unit);
  $p_brand=addslashes($p_brand);
  $p_usage=addslashes($p_usage);
 

   if($c_id && $p_id && $s_id){
    $sql_select=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id, A.title, A.p_code, B.p_code, C.c_code, B.title FROM inventory_master_subproduct AS A INNER JOIN inventory_master_product AS B ON A.p_id=B.id INNER JOIN inventory_category AS C ON A.c_id=C.id WHERE A.del=1  AND B.del=1  AND C.del=1  AND A.id='".$s_id."' AND B.id='".$p_id."' AND C.id='".$c_id."' "));
   
    $st_id=$sql_select[0];
    $st_title=$sql_select[1];  
    $st_code=$sql_select[4].$sql_select[3].$sql_select[2];   
    $pd_title=$sql_select[5];  
    $st_title=stripslashes(trim($pd_title.' '.$st_title)); 

    $sql_unit=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT title FROM `inventory_unit` WHERE  id='$p_unit' "));
    $u_title=$sql_unit['title'];
 
    $sql_brand=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT p_make, p_brand, p_ref_no FROM `inventory_tb` WHERE  del=1  AND id='".$p_brand."'"));  
    $c_p_make=$sql_brand['p_make']; 
    $c_p_brand=$sql_brand['p_brand'];  
    $c_code=$sql_brand['p_ref_no']; 
    $c_title=stripslashes(trim($c_p_make.' '.$c_p_brand));


    if($st_id)
    {
      $tabref_string.='<label class="btn btn-primary btn-lg tagmargin" id="pOpt_'.$st_id.'">'.$st_title.' - '.$c_title.' - '.$p_count.' '.stripslashes($u_title).' ('.substr($p_usage,0,1).')
      <input type="hidden" name="po_product[]" value="'.$st_id.'" />
      <input type="hidden" name="po_quantity[]" value="'.$p_count.'" />
      <input type="hidden" name="po_unit[]" value="'.$p_unit.'" /> 
      <input type="hidden" name="po_brand[]" value="'.$p_brand.'" /> 
      <input type="hidden" name="po_usage[]" value="'.$p_usage.'" /> 
      <i class="icon-remove" onclick="callRemoveProduct('.$st_id.')"></i></label>'; 
    }
    
  
    } 
    echo $tabref_string;

  }
 } 
?>