<?PHP 
session_start();
if(!$_SESSION['myusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);//////////////Log////////////
include_once('config.php');
include_once('log.php');
date_default_timezone_set(ADMIN_TIME_ZONE);
include('task_config.php'); 
$a_username=$_SESSION['myusername_login']; 
$a_user_ip=$_SERVER['REMOTE_ADDR'];
$a_user_dt=date("Y-m-d H:i:s");
$a_user_os=$_SERVER['HTTP_USER_AGENT'];
$url_ref=$_SERVER['REQUEST_URI'];
 $request_status=0;
 $final_attendance_status='<div class="alert alert-block alert-danger fade in">
<button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button>
Invalid Staff ID: <strong>'.$staff_id.'</strong> </div>';
 if($_SERVER['REQUEST_METHOD']=='POST')
 {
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
$staff_name=trim(addslashes($staff_initial.' '.$staff_name));

$sign_details1=$staff_name;

 

$current_date=date("Y-m-d");

 
$rtype=$_POST['rtype'];

$final_error_msg=$fdate=$tdate='';
if(!$rtype)
{
$final_error_msg='<div class="alert alert-block alert-danger fade in">
<button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button>
Please fill all fields...  </div>';
}
else
{ 
$rtype=addslashes($rtype);
}

if($rtype && $final_error_msg=='')
{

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

  
    $report_title='Material Audit';

if($rtype=='Audit'){
 
            $sql_select="SELECT * FROM inventory_tb WHERE  del=1 AND p_quan>0 ORDER BY RAND() LIMIT 5";
            $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
            $counter=0;
             $final_task_data_comments='
              <table class="table table-bordered"  width="100%" cellpadding="2" >
              <thead>
              <tr>
              <th width="5%" class="border_right border_bottom border_left border_top"><p class="rid1">#</p></th>   
              <th width="85%" class="border_right border_bottom border_top"><p class="rid1">Product</p></th>
              <th width="5%" class="border_right border_bottom border_top"><p class="rid1">#Q</p></th>
              <th width="5%" class="border_right border_bottom border_top"><p class="rid1">#PQ</p></th> 
              </tr>
              </thead>
              <tbody> 
            ';

            while(($row_select=mysqli_fetch_array($result_select))!=false)
            {
              $p_id=$row_select['id'];
              $p_p_ref_no=stripslashes($row_select['p_ref_no']);
              $p_product_name=stripslashes($row_select['product_name']);
              $p_sub_name=stripslashes($row_select['p_sub_name']);
              $p_make=stripslashes($row_select['p_make']);
              $p_brand=stripslashes($row_select['p_brand']);
              $p_model_no=stripslashes($row_select['p_model_no']);
              $p_quan=stripslashes($row_select['p_quan']);
              $p_unit=stripslashes($row_select['p_unit']);

              $p_unit=$product_unit_array[$p_unit];
                  $p_make=trim($p_make.' '.$p_brand);

              if($pro_cat[$p_sub_name]=='')
                  {
                  $sql_rpro=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.title, B.title, C.title  FROM inventory_master_subproduct AS A INNER JOIN inventory_master_product AS B ON A.p_id=B.id INNER JOIN inventory_category AS C ON A.c_id=C.id WHERE A.del=1  AND B.del=1  AND C.del=1  AND A.id='".$p_sub_name."' "));  
                  $pst_title=$sql_rpro[0];
                  $pd_title=$sql_rpro[1];  
                  $category_id=$sql_rpro[2];    
                  $ct_title=stripslashes(trim($category_id));
                  $pro_cat[$p_sub_name]=$ct_title.' / '.$pd_title.' / '.$pst_title;

                  }

                  $f_prod_cat=$pro_cat[$p_sub_name].($p_make?' / '.$p_make:'');

                  $final_task_data_comments.=' 
                  <tr><td align="right" valign="top" class="border_right border_bottom border_left" ><p class="rid3">'.($counter+1).'</p>
                    </td>   
                    <td align="left" valign="top" class="border_right border_bottom"><p class="rid3">'.$p_p_ref_no.'<br><small>'.$f_prod_cat.'</small></p></td>
                    <td align="center" valign="top" class="border_right border_bottom"><p class="rid3">'.($p_quan+0).'<small><br>'.$p_unit.'</small></p></td>
                    <td align="left" valign="top" class="border_right border_bottom"><p class="rid3"> </p></td> 
                    </tr> ';
                   $counter++;  
            }
              
              $final_task_data_comments.='</table>'; 



    
} 
 
if($final_task_data_comments=='')
{
  $request_status=2;
 
  $final_attendance_status='<div class="alert alert-block alert-danger fade in">
<button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button>
No data found...</div>';
}
else
{


   



$final_attendance_status='<div id="container" style="min-height:400px; height:auto;">
          <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%">
          <tbody><tr> <td  valign="top"><div id="top">
            <table border="0" cellpadding="0" cellspacing="0" width="100%">
          <tbody><tr><td height="92" valign="middle" align="center"><p class="company1" >'.ADMIN_TITLE1.'</p><p class="address" >'.ADMIN_TITLE2.'</p> </td>
            </tr></tbody></table>
            </div></td>
          </tr>
          
          <tr> <td>  

          <p class="receipt">'.$report_title.'</p>
          <p class="rid2"><strong>'.$search_label_str.'</strong></p>
         
          </td>
          </tr>
          <tr> <td>  
           
           </td>
          </tr> 
           <tr> <td height="20">   
          '.$final_task_data_comments.'
           </td>
          </tr> 
          <tr><td  align="left" valign="middle" ><p class="content3" style="padding:10px 0px;">Generated on '.date('d-m-Y h:i a, l',strtotime($a_user_dt)).'<br>by '.$sign_details1.'</p></td></tr>
          <tr><td height="30" align="left" valign="bottom" > - </td></tr>
          </tbody></table>
        </div>';
       
        $request_status=1;
}
 


}
else {
  $final_attendance_status=$final_error_msg;
  $request_status=2;
}




}


}

 echo $request_status.'^^^^^'.$final_attendance_status;

}


 
 
function parsetaskString($str)
{
$output="";
$m_menu_name_link=strtolower(trim($str));
$m_menu_name_link=preg_replace('/\s/', '_', $m_menu_name_link);
$m_menu_name_link=mb_convert_encoding($m_menu_name_link, 'HTML-ENTITIES', 'UTF-8');
$h_link= preg_replace('/[^A-Z\_a-z\_0-9]/', '', $m_menu_name_link);
$output=str_replace('__','_',$h_link);
if(strlen($output)>100)
$output=substr($output,0,100);
return $output;
} 
 