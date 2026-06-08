<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include_once('widget.php'); 
if($_SERVER['REQUEST_METHOD']=="GET")
{
$flag=$_GET['flag'];
$p_id=$_GET['id'];
$p_id=addslashes($p_id);
if($flag==1)
{
echo getPoductInfo($p_id);

}
else if($flag==2)
{
 
$refc=$_GET['c'];
$refc=addslashes($refc);

 $tabref_string='<select class="form-control" name="product_name[]"  onchange="callSubProductList('.$refc.')"><option value="">--Select--</option>';
 if($p_id){
  $sql_select="SELECT * FROM `inventory_master_product` WHERE  del=1  AND c_id='".$p_id."' ORDER BY p_code ASC";
  $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
  while(($row_select=mysqli_fetch_array($result_select))!=false)
  {
  $c_id=$row_select['id'];
  $c_title=$row_select['title'];  
  $c_code=$row_select['p_code']; 
   $c_title=stripslashes($c_title);
  $tabref_string.='<option value="'.$c_id.'" class="soption">'.$c_code.' - '.$c_title.'</option>'; 
  } 
  }
  $tabref_string.='</select>';
  echo $tabref_string;

}
else if($flag==3)
{

$refc=$_GET['c'];
$refc=addslashes($refc);

 $tabref_string='<select class="form-control" name="p_sub_name[]"   onchange="callProductValidate('.$refc.')"><option value="">--Select--</option>';
 if($p_id){
  $sql_select="SELECT * FROM `inventory_master_subproduct` WHERE  del=1  AND p_id='".$p_id."' ORDER BY p_code ASC";
  $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
  while(($row_select=mysqli_fetch_array($result_select))!=false)
  {
  $c_id=$row_select['id'];
  $c_title=$row_select['title'];  
  $c_code=$row_select['p_code']; 
  $c_title=stripslashes($c_title);
  $tabref_string.='<option value="'.$c_id.'" class="soption">'.$c_code.' - '.$c_title.'</option>'; 
  } 
  }
  $tabref_string.='</select>';
  echo $tabref_string;

}
else if($flag==4)
{ 
  if($p_id){
  $sql_select="SELECT * FROM `inventory_master_subproduct` WHERE  del=1  AND id='".$p_id."' ";
  $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
  $row_select=mysqli_fetch_array($result_select);
  $r_p_tax=$row_select['p_tax'];
  } 
  echo $r_p_tax;  
} 
}


function getPoductInfo($r_id)
{

  $sql_fee="SELECT A.id, A.request_id, A.staff_id, A.staff_img, A.request_date, A.po_purpose, A.po_amount, A.po_type, A.comments, 
  A.status, B.staff_id, B.staff_name, B.staff_initial, B.staff_title, B.job_category, B.att_category, 
  A.pro_amount, A.mes_amount, A.app_amount, A.bal_amount, A.updated_dt, A.app_receive_name, A.app_comments FROM inventory_po AS A INNER JOIN staff_profile_tb AS B ON A.staff_id=B.id where A.del=1 AND B.del=1 AND A.id='$r_id' ";
  $result_fee=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_fee);
  $row_fee=mysqli_fetch_array($result_fee);

     $r_id=$row_fee[0];
  if($r_id){
     $request_id=$row_fee[1];
     $stf_id=$row_fee[2];
     $staff_img=$row_fee[3];
     $created_dt=$row_fee[4];
     $po_purpose=$row_fee[5];
     $po_amount=$row_fee[6];
     $po_type=$row_fee[7];
     
     $l_comments=$row_fee[8];
     $l_status=$row_fee[9];
     $staff_id=$row_fee[10];
     $staff_name=$row_fee[11];
     $staff_initial=$row_fee[12];
     $staff_title=$row_fee[13];
     $job_category=$row_fee[14];
     $att_category=$row_fee[15];
     
     $l_pro_amount=$row_fee[16]; 
     $l_mes_amount=$row_fee[17];
     $l_app_amount=$row_fee[18];
     $l_bal_amount=$row_fee[19];
     $updated_dt=$row_fee[20];
     
     $app_comments=$row_fee[21];
     $app_rname=$row_fee[22];
     
     
     
    
     if($updated_dt=='0000-00-00 00:00:00' && $l_app_amount=='')
     $l_app_amount=$po_amount;
 


     $l_comments=stripslashes($l_comments);
     $app_comments=stripslashes($app_comments);
     $app_rname=stripslashes($app_rname);
     $created_dt1='';
     $created_dt2=date('Y-m-d');
     if($created_dt!='0000-00-00' && $created_dt){
       $created_dt1=date('d-m-y | l',strtotime($created_dt));
       $created_dt2=date('Y-m-d',strtotime($created_dt));
       $created_dt=date('d-m-Y',strtotime($created_dt)); 
     }
     else
       $created_dt='';

     if($staff_title)$staff_title.='. ';
     $staff_name=trim(addslashes($staff_title.' '.$staff_initial.' '.$staff_name));
     $row_cat=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT  B.name FROM staff_designation_tb AS A INNER JOIN  staff_desg_master AS B ON A.designation=B.id WHERE A.del=1 AND A.staff_id='$stf_id'  AND A.from_date<='$created_dt2' AND (A.to_date>='$created_dt2' OR  A.to_date='0000-00-00') AND B.del=1 ORDER BY A.id ASC"));
     $job_designation=$row_cat[0];
     if($job_category_array[$job_category]=='' && $job_category)
     {
       $row_cat=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT category_name FROM  edu_setup_tb WHERE category="Category"  AND id="'.$job_category.'" ORDER BY category_order ASC'));          
       $job_category=$row_cat['category_name'];
       $job_category_array[$job_category]=$job_category;
     }
     $job_category=$job_category_array[$job_category];  


      $sql_select="SELECT * FROM `inventory_category` WHERE  del=1 ORDER BY c_code+0 ASC";
      $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
      $product_category_array=array();
      $product_category_ref_str='';
      while(($row_select=mysqli_fetch_array($result_select))!=false)
      {
      $c_id=$row_select['id'];
      $c_title=$row_select['title']; 
      $c_code=$row_select['c_code']; 
      $c_title=stripslashes($c_title);
      $product_category_array[$c_id]=$c_code.' - '.$c_title; 
      $product_category_ref_str.='<option value="'.$c_id.'">'.$c_code.' - '.$c_title.'</option>';
      } 

      $sql_select="SELECT * FROM `inventory_unit` WHERE  del=1 ORDER BY u_order ASC";
      $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
      $product_unit_array=array();
      while(($row_select=mysqli_fetch_array($result_select))!=false)
      {
      $c_id=$row_select['id'];
      $c_title=$row_select['title'];  
      $c_title=stripslashes($c_title);
      $product_unit_array[$c_id]=$c_title; 
      } 


       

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
       $req_a_pdate=$row_leave['p_date']; 
       $req_m_inventory=$row_leave['m_inventory'];
       if($req_a_pdate && $req_a_pdate!='0000-00-00')
        $req_a_pdate=date('d-m-Y',strtotime($req_a_pdate));
      else
        $req_a_pdate='';

       $r_m_att=strtolower($m_att); 
   
        

       
       
        $sql_rpro=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.title, B.title, C.title, A.p_code, B.p_code, C.c_code FROM inventory_master_subproduct AS A INNER JOIN inventory_master_product AS B ON A.p_id=B.id INNER JOIN inventory_category AS C ON A.c_id=C.id WHERE A.del=1  AND B.del=1  AND C.del=1  AND A.id='".$req_p_id."' "));  
        $pst_title=$sql_rpro[0];
        $pd_title=$sql_rpro[1];  
        $category_id=$sql_rpro[2]; 
        $pst_code=$sql_rpro[5].$sql_rpro[4].$sql_rpro[3];  
        $ct_title=stripslashes(substr(trim($category_id),0,3));
        $req_product_details=$pst_code.' - '.$ct_title.' / '.$pd_title.' / '.$pst_title.' - '.$req_p_count.' '.$product_unit_array[$req_p_unit];
 

         $readonly=' readonly ';
         $slectopt='';
         if($req_m_inventory!=1)
         {
          $readonly='';
          $slectopt='<option value="">--Select--</option>';
         }
        
      

       

       $sql_select=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.id, B.id, C.id FROM inventory_master_subproduct AS A INNER JOIN inventory_master_product AS B ON A.p_id=B.id INNER JOIN inventory_category AS C ON A.c_id=C.id WHERE A.del=1  AND B.del=1  AND C.del=1  AND A.id='".$req_ap_id."' "));  
      $subtype_id=$sql_select[0];
      $product_id=$sql_select[1];  
      $category_id=$sql_select[2]; 

      $cat_str='<select class="form-control" name="p_category[]"  '.($req_m_inventory!=1?'onchange="callProductList('.$refc.')"':'').' >'.$slectopt;
      foreach($product_category_array as $cat_id => $cat_label)
      {
       if($category_id==$cat_id)
       $cat_str.='<option value="'.$cat_id.'" selected>'.$cat_label.'</option>';
       else if($req_m_inventory!=1)
       $cat_str.='<option value="'.$cat_id.'">'.$cat_label.'</option>';
      }
      $cat_str.='</select>';


      $pro_str='<select class="form-control" name="product_name[]" '.($req_m_inventory!=1?'onchange="callSubProductList('.$refc.')"':'').' >'.$slectopt;
      if($category_id){
      $sql_select="SELECT * FROM `inventory_master_product` WHERE  del=1  AND c_id='".$category_id."' ORDER BY p_code ASC";
      $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
      while(($row_select=mysqli_fetch_array($result_select))!=false)
      {
      $c_id=$row_select['id'];
      $c_title=$row_select['title'];  
      $c_code=$row_select['p_code']; 
       $c_title=stripslashes($c_title);
      if($product_id==$c_id)
      $pro_str.='<option value="'.$c_id.'" selected>'.$c_code.' - '.$c_title.'</option>'; 
      else if($req_m_inventory!=1)
      $pro_str.='<option value="'.$c_id.'">'.$c_code.' - '.$c_title.'</option>'; 
      }
      }
      $pro_str.='</select>';

      $spro_str='<select class="form-control" name="p_sub_name[]" '.($req_m_inventory!=1?'onchange="callProductValidate('.$refc.')"':'').'>'.$slectopt;
      if($product_id){
      $sql_select="SELECT * FROM `inventory_master_subproduct` WHERE  del=1  AND p_id='".$product_id."' ORDER BY p_code ASC";
      $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
      while(($row_select=mysqli_fetch_array($result_select))!=false)
      {
      $c_id=$row_select['id'];
      $c_title=$row_select['title'];  
      $c_code=$row_select['p_code']; 
       $c_title=stripslashes($c_title);
      if($subtype_id==$c_id)
      $spro_str.='<option value="'.$c_id.'" selected>'.$c_code.' - '.$c_title.'</option>'; 
      else if($req_m_inventory!=1)
      $spro_str.='<option value="'.$c_id.'">'.$c_code.' - '.$c_title.'</option>'; 
      }
      }
      $spro_str.='</select>';


      $upro_str='<select class="form-control" name="p_aunit[]"  >'; 
      foreach($product_unit_array as $c_id => $c_title)
      { 
      if($req_ap_unit==$c_id)
      $upro_str.='<option value="'.$c_id.'" selected>'.$c_title.'</option>'; 
      else if($req_m_inventory!=1)
      $upro_str.='<option value="'.$c_id.'">'.$c_title.'</option>'; 
      } 
      $upro_str.='</select>';

      
        if($req_a_tax===''){
          $sql_select="SELECT * FROM `inventory_master_subproduct` WHERE  del=1  AND id='".$subtype_id."' ";
          $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
          $row_select=mysqli_fetch_array($result_select);
          $req_a_tax=$row_select['p_tax'];
        } 

       
  

  
       $leave_date_string.='
       <tr>
       <td rowspan="2">'.($refc+1).' <input type="hidden" name="p_id[]" value="'.$ref_id.'" /></td> 
       <td colspan="11"><small>'.$req_product_details.'</small></td>
       </tr>
       <tr>
       <td>'.$cat_str.'</td>
       <td id="procontainer_'.$refc.'">'.$pro_str.'</td>
       <td id="subprocontainer_'.$refc.'">'.$spro_str.'</td>
       <td>'.$upro_str.'</td> 
       

       <td><input type="text" class="form-control'.($req_m_inventory!=1?' calendar pdate':'').'" name="purchase_date[]" id="purchase_date[]"  readonly value="'.$req_a_pdate.'" /></td> 
        
       <td><input type="text" class="form-control camt" name="unit_quantity[]" id="unit_quantity[]"  onkeyup="validateamount(this); calcualtePAmount('.$refc.')" value="'.$req_a_quantity.'" '.$readonly.'/></td>   
       <td><input type="text" class="form-control camt" name="unit_amount[]" id="unit_amount[]"  onkeyup="validateamount(this); calcualtePAmount('.$refc.')" value="'.$req_a_unitprice.'" '.$readonly.'/></td> 
       <td><input type="text" class="form-control camt" name="unit_total[]" id="unit_total[]"  onkeyup="validateamount(this);" readonly value="'.$req_a_amount.'" /></td>    
       <td><input type="text" class="form-control camt" name="unit_tax[]" id="unit_tax[]"  onkeyup="validateamount(this); calcualtePAmount('.$refc.')" value="'.$req_a_tax.'" '.$readonly.'/></td> 
       <td><input type="text" class="form-control camt" name="unit_gtotal[]" id="unit_gtotal[]"  onkeyup="validateamount(this);" readonly value="'.$req_a_total_amount.'"/></td>  
       <td>'.($req_m_inventory!=1?'<input type="checkbox" value="1" name="m_inventory['.$refc.']" />':'<input type="hidden" value="0" name="m_inventory['.$refc.']" />').'
       </td>
       </tr>
       ';

 

       $refc++;
     }
     if($leave_date_string)
     $leave_date_string=' 
     <div class="col-sm-12"> 
     <table class="table table-bordered" style="margin:0px;" id="ex_myTaskTable">
     <tr bgcolor="#F4F4F4">
     <th width="5%"></th> 
     <th width="10%">Categroy</th> 
     <th width="10%">Product</th> 
     <th width="10%">Type</th> 

     <th width="12%">Units</th> 
     <th width="8%">Purchase Date</th> 
     <th width="8%">Quantity</th> 
     <th width="10%">Unit Price</th> 
     <th width="10%">Amount</th> 
     <th width="8%">Tax %</th> 
     <th width="10%">Total</th>  
     <th width="3%">Move to Inventory</th> 
     </tr>  
     '.$leave_date_string.' </table>
     </div>
     <div class="col-sm-8 text-right">
<input name="button3" type="button" class="btn btn-sm btn-info" onclick="task_addRow()" value="+" />  </div>
';


      $c1=$c2=$c3='';
      if($l_status=='2')
      $c3=' checked ';
      else if($l_status=='1')
      $c2=' checked ';
      else
      $c1=' checked ';



   $approve_html='<div class="form-group">
               <label class="control-label col-sm-2">Request ID </label>
               <div class="col-sm-3">PR'.$request_id.'</div></div>

               <div class="form-group">
               <label class="control-label col-sm-2">Staff </label>
               <div class="col-sm-8"><strong>'.$staff_name.'</strong><br>
               '.$staff_id.' | '.$job_designation.' | '.$job_category.'</div></div>

               <div class="form-group">
               <label class="control-label col-sm-2">Date</label>
               <div class="col-sm-8">'.$created_dt1.'</div></div>

               <div class="form-group">
               <label class="control-label col-sm-2">Purpose</label>
               <div class="col-sm-8">'.$po_purpose.'</div></div>

               <div class="form-group">
               <label class="control-label col-sm-2">Purchase Mode</label>
               <div class="col-sm-8">'.$po_type.'</div></div>

               <div class="form-group">
               <label class="control-label col-sm-2">Tentative Amount</label>
               <div class="col-sm-8">Rs.'.$po_amount.'</div></div>

               <div class="form-group"> 
               <div class="col-sm-12">'.$leave_date_string.'</div></div>

               <div class="form-group">
               <label class="control-label col-sm-2">Total Amount </label>
               <div class="col-sm-2">
               <input type="text" class="form-control camt" name="f_pro_amount" id="f_pro_amount"  onkeyup="validateamount(this); calcualteAAmount()"   value="'.$l_pro_amount.'" />
               </div></div>


               <div class="form-group">
               <label class="control-label col-sm-2">Transport Charges </label>
               <div class="col-sm-2">
               <input type="text" class="form-control camt" name="f_transport_amount" id="f_transport_amount"  onkeyup="validateamount(this); calcualteAAmount()" value="'.$l_mes_amount.'" />
               </div></div>


               <div class="form-group">
               <label class="control-label col-sm-2">Approved Amount </label>
               <div class="col-sm-2">
               <input type="text" class="form-control camt" name="f_approved_amount" id="f_approved_amount"  onkeyup="validateamount(this); calcualteAAmount()" readonly value="'.$l_app_amount.'" />
               </div></div>

               <div class="form-group">
               <label class="control-label col-sm-2">Receiver Name & Comments</label>
               <div class="col-sm-8"> <strong>'.$app_rname.'<strong><br>'.$app_comments.'</div></div>
                
               
               <div class="form-group">
               <label class="control-label col-sm-2">Remaining Amount </label>
               <div class="col-sm-2">
               <input type="text" class="form-control camt" name="f_remain_amount" id="f_remain_amount"  onkeyup="validateamount(this);"   value="'.$l_bal_amount.'" />
               </div></div>


               <div class="form-group">
               <label class="control-label col-sm-2">Status </label>
               <div class="col-sm-8">
               <label><input name="att_status" type="radio" id="att_status1" value="0" '.$c1.'/> Pending</label>
               <label><input name="att_status" type="radio" id="att_status2" value="1" '.$c2.'/> Approved</label>
               <label><input name="att_status" type="radio" id="att_status3" value="2" '.$c3.'/> Rejected</label></div></div>

               <div class="form-group">
               <label class="control-label col-sm-2">Comments</label>
               <div class="col-sm-3"><textarea name="l_comments" class="form-control" >'.$l_comments.'</textarea>
               <input type="hidden" name="rid" value="'.$r_id.'" />
               <input type="hidden" name="stid" value="'.$stf_id.'" /> </div></div>

               
                ';

 


               return  $approve_html;
     }          
}
?>