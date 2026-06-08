<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
 

if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_POST['Submit']=='Update')
{ 
  $p_date=$_POST['p_date'];
  $p_amount=$_POST['p_amount'];
  $sub_mid=$_POST['sub_mid'];
  $sub_fid=$_POST['sub_fid'];
  $sub_pid=$_POST['sub_pid'];
  $p_remarks=$_POST['p_remarks'];

  $sub_pid=addslashes($sub_pid);
  $sub_fid=addslashes($sub_fid);
  $sub_mid=addslashes($sub_mid);
  $p_amount=addslashes($p_amount);
  $p_remarks=addslashes($p_remarks);
  if($p_date)
    $p_date=date('Y-m-d',strtotime($p_date));


  if($sub_mid && $sub_fid && $sub_pid)
  {
    $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE inventory_subscribe SET 
    p_date= "'.$p_date.'", 
    t_amount= "'.$p_amount.'",
    p_remarks= "'.$p_remarks.'",   
    p_status= "1", 
    updated_by= "'.$a_username.'",
    updated_ip= "'.$a_user_ip.'",
    updated_dt = "'.$a_user_dt.'"
    where id ="'.$sub_mid.'" AND  sub_id ="'.$sub_fid.'" AND  p_id ="'.$sub_pid.'"');
    if($result)
    {
      $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE inventory_sub_master SET    
      s_status= "1", 
      updated_by= "'.$a_username.'",
      updated_ip= "'.$a_user_ip.'",
      updated_dt = "'.$a_user_dt.'"
      where id ="'.$sub_fid.'" AND  p_id ="'.$sub_pid.'"');

      include_once("inventory_info.php");
      productSubscription($sub_pid,$a_user_dt,$a_user_ip,$a_username);

      $report='<br><div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
      ///////////////Update Log////////////////
      $log_object=array($url_ref,'Update','Successful',$sub_mid,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
      insert_log($log_object); 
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
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker']; ?>
        <link href="js/video/mediaelementplayer.css" rel="stylesheet" />
<style>
a .gray{ color:#333; font-size:14px; } 
a .gray small{ color:#999; }
.panel-body.ps{min-height:150px; }
@media(max-width:768px) { .product_2{ clear:left; } .product_0{ clear:left; } }
.pro_id{ font-size:25px; font-weight:bold; color:#000; padding-top:10px; }
.pro_name{ font-size:14px; color:#999; }
.pro_model{ font-size:16px; color:#000; }
.pro_exp{ font-size:14px;  }
.btn-round.btn-success{ background:#DB1E00; border: solid 1px #DB1E00;}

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
          <section class=" wrapper ig_inventory">
		  <?PHP   echo $breadcrumb_details ?>
              <div class="row">
				<?PHP 
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
			  else
			  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
			   ?>
			   <!-- Popup message-->
         <div id="top_notification"><div class="top_notification_message"><?PHP echo $report; ?></div></div>
	  



                  <div class="col-lg-12">
            <?
                            $proid=$_REQUEST['pid'];
                            $c_date=date('Y-m-d');
                            $search_product=$_REQUEST['sdate'];
                            $search_type=$_REQUEST['stype'];
                            $c1=$c2=$c3=$c4='info';
                            $w1=$w2=$w3=$w4='info';
                            $search_type_txt='';
                            $search_date_txt='';

                            if($search_type=='subscribe')
                            {  
                                $w3='success';
                                $search_type_txt='subscribe';
                            }
                            else if($search_type=='warranty')
                            {  
                                $w2='success';
                                $search_type_txt='warranty';
                            }
                            else
                            {  
                                $w1='success';
                                $search_type_txt='all';
                            }


                            if($search_product=='last_month')
                            { 
                                $f_date=date('Y-m',strtotime($c_date.' -1 month')).'-01';
                                $t_date=date('Y-m-t',strtotime($f_date));
                                $c4='success';
                                $search_date_txt='last_month';
                            }
                            else if($search_product=='this_month')
                            { 
                                
                                $f_date=date('Y-m',strtotime($c_date)).'-01';
                                $t_date=date('Y-m-t',strtotime($f_date));
                                $c3='success';
                                $search_date_txt='this_month';
                                
                            }
                            else if($search_product=='this_week')
                            { 
                                if(date('D',strtotime($c_date))!='Mon')    
                                  $f_date = date('Y-m-d',strtotime('last Monday'));    
                                else
                                  $f_date = $c_date; 
                                  
                                $t_date=date('Y-m-d',strtotime($f_date.' +7 day'));
                                $c2='success';
                                $search_date_txt='this_week';
                            }
                            else
                            {
                                $f_date=$t_date=$c_date; 
                                $c1='success';
                                $search_date_txt='today';
                            }
                             
                             
            ?>
            <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >
              <input type="hidden" name="stype" value="<?PHP echo $search_type_txt ?>" />
              <input type="hidden" name="sdate" value="<?PHP echo $search_date_txt ?>" />
            <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
               <div class="modal-dialog" >
                   <div class="modal-content">
                       <div class="modal-header">
                           <button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="approve_content_data.innerHTML='';">&times;</button>
                           <h4 class="modal-title">Subscription</h4>
                       </div>
                       <div class="modal-body" id="approve_content_data">

                       </div>
                       <div class="modal-footer">
                           <button data-dismiss="modal" class="btn btn-default" type="button" onclick="approve_content_data.innerHTML='';">Close</button>
                           <button class="btn btn-danger" type="submit" value="Update" name="Submit" >Update</button>
                       </div>
                   </div>
               </div>
            </div>
            </form>

            <div class="row state-overview">
                   <div class="row">  
                    <section class="panel">
                        <div class="panel-body">
                            <a href="inventory_remainder.php?stype=all&sdate=<?PHP echo $search_date_txt ?>" class="btn btn-sm btn-round btn-<?PHP echo $w1 ?>" >All </a>  
                            <a href="inventory_remainder.php?stype=warranty&sdate=<?PHP echo $search_date_txt ?>" class="btn btn-sm btn-round btn-<?PHP echo $w2 ?>" >Warranty</a>
                            <a href="inventory_remainder.php?stype=subscribe&sdate=<?PHP echo $search_date_txt ?>" class="btn btn-sm btn-round btn-<?PHP echo $w3 ?>" >subscription</a> 
                     
                     <p></p>
                         
                            <a href="inventory_remainder.php?stype=<?PHP echo $search_type_txt ?>&sdate=today" class="btn btn-sm btn-round btn-<?PHP echo $c1 ?>" >Today</a>  
                            <a href="inventory_remainder.php?stype=<?PHP echo $search_type_txt ?>&sdate=this_week" class="btn btn-sm btn-round btn-<?PHP echo $c2 ?>" >This Week</a>
                            <a href="inventory_remainder.php?stype=<?PHP echo $search_type_txt ?>&sdate=this_month" class="btn btn-sm btn-round btn-<?PHP echo $c3 ?>" >This Month</a>
                            <a href="inventory_remainder.php?stype=<?PHP echo $search_type_txt ?>&sdate=last_month" class="btn btn-sm btn-round btn-<?PHP echo $c4 ?>" >Last Month</a>  
                       
                       </div> 
                     </section>
                      </div>   
                      	
                          <?PHP 
                                  
                         
 
                            $final_product_details='';
                            if($proid && is_numeric($proid))
                            {
                                include_once("inventory_info.php");
                            	$final_product_details.=getProductInfo($proid,'id');
                            	
                            	echo $final_product_details;
                            	 
                            }
                            else if($f_date && $t_date){
                                
                                $c_date=date('Y-m-d'); 
                                $c_date_str = strtotime($c_date);
 
 
                            	$search_product=addslashes($search_product);
                              if($search_type_txt=='warranty')
                              {
                                $sql_select="SELECT A.id, A.p_ref_no, A.product_name, A.p_sub_name, A.p_make, A.p_brand, A.p_model_no, A.p_warranty_dt, A.p_wg_type, 'warranty', '', '', '', '', ''   FROM inventory_tb AS A  WHERE  A.del=1 AND A.p_wg_type!='none' AND A.p_warranty_dt>= '$f_date' AND A.p_warranty_dt<='$t_date' ORDER BY A.p_warranty_dt ASC";
                              }
                              else if($search_type_txt=='subscribe')
                              {
                                $sql_select="SELECT A.id, A.p_ref_no, A.product_name, A.p_sub_name, A.p_make, A.p_brand, A.p_model_no, A.p_warranty_dt, A.p_wg_type, 'subscribe', B.d_date, B.d_amount, B.id, B.sub_id, B.p_currency   FROM inventory_tb AS A INNER JOIN inventory_subscribe AS B ON A.id=B.p_id WHERE  A.del=1 AND B.del=1 AND B.d_date>= '$f_date' AND B.d_date<='$t_date' AND p_status=0 ORDER BY B.d_date ASC";
                              }
                              else
                              {
                                $sql_select="(SELECT A.id, A.p_ref_no, A.product_name, A.p_sub_name, A.p_make, A.p_brand, A.p_model_no, A.p_warranty_dt, A.p_wg_type, 'subscribe', B.d_date, B.d_amount, B.id, B.sub_id, B.p_currency    FROM inventory_tb AS A INNER JOIN inventory_subscribe AS B ON A.id=B.p_id WHERE  A.del=1 AND B.del=1 AND B.d_date>= '$f_date' AND B.d_date<='$t_date' AND p_status=0 ORDER BY B.d_date ASC) UNION (SELECT A.id, A.p_ref_no, A.product_name, A.p_sub_name, A.p_make, A.p_brand, A.p_model_no, A.p_warranty_dt, A.p_wg_type, 'warranty', '', '', '', '', ''   FROM inventory_tb AS A  WHERE  A.del=1 AND A.p_wg_type!='none' AND A.p_warranty_dt>= '$f_date' AND A.p_warranty_dt<='$t_date' ORDER BY A.p_warranty_dt ASC)";
                              }
                            	
              								$result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
              								$counter=0;
                              $final_product_array=array();
                              $final_product_order=array();
                              $currency_array=array('inr' => '&#8377;', 'usd' => '&#36;', 'kwd' => 'KD');

              								while(($row_select=mysqli_fetch_array($result_select))!=false)
              								{
              									$p_id=$row_select[0];
              									$p_p_ref_no=stripslashes($row_select[1]);
              									$p_product_name=stripslashes($row_select[2]);
              									$p_sub_name=stripslashes($row_select[3]);
              									$p_make=stripslashes($row_select[4]);
              									$p_brand=stripslashes($row_select[5]);
              									$p_model_no=stripslashes($row_select[6]);
              									$p_warranty_dt=$row_select[7];
                                $p_wg_type=$row_select[8];
                                $p_group=$row_select[9];
                                $p_sub_date=$row_select[10];
                                $p_sub_amount=$row_select[11];
                                $p_sub_mid=$row_select[12];
                                $p_sub_fid=$row_select[13];
                                $p_currency=$row_select[14];
                                $p_currency=$currency_array[$p_currency].' ';


                                $sql_pro=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT title FROM inventory_master_product WHERE  del=1 AND id="'.$p_product_name.'"'));
                                $p_product_name=stripslashes($sql_pro[0]);

                                $sql_pro=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT title FROM inventory_master_subproduct WHERE  del=1 AND id="'.$p_sub_name.'"'));
                                $p_sub_name=stripslashes($sql_pro[0]);
                                


                                  $pfid=$p_id;
                                  if($p_group=='subscribe' && $final_product_array[$pfid]['subscribe']!='')
                                  $pfid=$p_sub_mid;

                                $final_product_array[$pfid]['ref']=$p_p_ref_no;
                                $final_product_array[$pfid]['name']='
                                <p class="pro_name">'.$p_product_name.($p_sub_name?' / '.$p_sub_name:'').'</p>
                                <p class="pro_model">'.$p_make.($p_brand?' / '.$p_brand:'').($p_model_no?' / '.$p_model_no:'').'</p>';


              									if($p_group=='warranty')
                                {
                                  $time2 = strtotime($p_warranty_dt); 
                                  $interval =floor( ($time2-$c_date_str) /(60*60*24));
                                  $final_product_array[$pfid]['warranty']='<p class="pro_exp">'.ucwords($p_wg_type).' '.
                                  ($interval>0?'expire in <strong style="color:#FF911B;">':'expired <strong style="color:#DB1E00;">').$interval.' day'.(($interval>1 || $interval<-1)?'s':'').'</strong></p>';
                                }
                                else
                                {
                                  $time2 = strtotime($p_sub_date); 
                                  $interval =floor( ($time2-$c_date_str) /(60*60*24));   
                                    $final_product_array[$pfid]['subscribe']='<p class="pro_exp">Subscription '.
                                  ($interval>0?'expire in <strong style="color:#FF911B;">':'expired <strong style="color:#DB1E00;">').$interval.' day'.(($interval>1 || $interval<-1)?'s':'').'</strong>, Date: '.date('d-m-Y',strtotime($p_sub_date)).',  Amount: <strong>'.$p_currency.$p_sub_amount.'</strong><br><button type="button" class="btn btn-xs btn-danger"  onClick="callApprove(\'approve_count_'.$p_id.'\')"> Change </button></p>';

                                   $approve_html='
                         <div class="form-group"><div class="col-sm-12"><table cellpadding="0" cellspacing="0" border="0" width="100%"  class="table table-bordered" >
                               <tr><td><p class="pro_id">'.$final_product_array[$pfid]['ref'].'</p>
                               '.$final_product_array[$pfid]['name'].'</td></tr>
                               <tr><td><p class="pro_exp">Subscription '.
                                  ($interval>0?'expire in <strong style="color:#FF911B;">':'expired <strong style="color:#DB1E00;">').$interval.' day'.(($interval>1 || $interval<-1)?'s':'').'</strong>, Date: '.date('d-m-Y',strtotime($p_sub_date)).',  Amount: <strong>'.$p_currency.$p_sub_amount.'</strong></p></td></tr> 
                               <tr><td>
                               P.Date<br>
                               <input type="text" name="p_date" id="p_date" onfocus="this.blur()" class="form-control calendar" readonly value="'.date('d-m-Y',strtotime($p_sub_date)).'" /></td></tr>
                               <tr><td>Amount<br>
                               <input type="text" name="p_amount" id="p_amount" class="form-control" value="'.$p_sub_amount.'" style="width:100px;"/>
                               <input type="hidden" name="sub_mid" value="'.$p_sub_mid.'" />
                               <input type="hidden" name="sub_fid" value="'.$p_sub_fid.'" />
                               <input type="hidden" name="sub_pid" value="'.$p_id.'" /> </td></tr>
                                <tr><td>Note <textarea name="p_remarks" class="form-control" ></textarea></td></tr>
                               </table>
                         </div>
                               </div> 
                         ';
                         
                         $approve_content_data.='
                         <textarea id="approve_count_'.$pfid.'" style="display:none;">'.htmlentities($approve_html, ENT_QUOTES).'</textarea>';    
                                 

                                }
              									

                                
                                $final_product_order[$pfid]=$interval;

              									 $counter++;
              								}

                              if($counter>0)
                              {
                                asort($final_product_order);

                                foreach($final_product_order as $p_id => $porder)
                                {
                                  $final_product_details.='
                                    <tr> <td width="20%" valign="top" bgcolor="#EEEEEE">
                                    <a href="inventory_remainder.php?pid='.$p_id.'"><p class="pro_id">'.
                                    $final_product_array[$p_id]['ref'].'</p></a>
                                    </td>
                                    <td width="80%" valign="top">
                                    <a href="inventory_remainder.php?pid='.$p_id.'">
                                      '.$final_product_array[$p_id]['name'].'
                                      '.$final_product_array[$p_id]['warranty'].'
                                     </a>
                                      '.$final_product_array[$p_id]['subscribe'].' 
                                    </td>
                                    </tr>'; 
                                }
                                

                              }
                              
                                            
                                  

								if($counter==0)
								{ 
									$final_product_details.='<tr><td>No data found....</td></tr>';
								}
								echo '<div class="row"><section class="panel"> 
				                      <div class="panel-body ps" > 
				                      
				                      <table cellpadding="5" cellspacing="0" class="table-bordered">'.$final_product_details.'
				                      </table> 
				                      
				                      </div>
				                      </section>
				                      </div>';
                            }
                             
						    
                          ?> 
                      </div> 
 
                  </div> 
				  </aside> 
							  
              </div>
			  
			  
            
          </section>
      </section>
      <!--main content end-->
  </section>
  <?PHP echo $approve_content_data ?>
  <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'] ?>

     <script src="js/video/mediaelement-and-player.min.js"></script>
     <script src="js/video/player.js"></script> 
      <script>
        function callApprove(appid)
        {
          $("#approve_content_data").html($("#"+appid).val());
          $("#myModal2").modal("show"); 
          $("#p_date").datepicker( "remove" );
          $("#p_date").datepicker({format: "dd-mm-yyyy",  weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0  });
        }
      </script>
  </body>
</html>
