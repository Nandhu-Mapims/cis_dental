<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_POST['Submit']=='Save')
{ 
  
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
<?PHP  echo $basic_style_details_array['basic']; ?>  
<link href="js/video/mediaelementplayer.css" rel="stylesheet" />
<style>
a .gray{ color:#333; font-size:14px; } 
a .gray small{ color:#999; }
.panel-body.ps{min-height:200px; }
@media(max-width:768px) { .product_2{ clear:left; } .product_0{ clear:left; } }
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

                  	<div class="row">
                          	<div class="col-lg-4 pull-right ">
                          <form class="position" >
                              <div  class="input-group m-bot15" >
                                  <input placeholder="Search Product" class="form-control input-lg"  type="text" name="search_product" value="<?PHP echo $_REQUEST['search_product'] ?>" autocomplete="off">

                                           <span class="input-group-btn"><button type="submit" class="form-control btn input-lg btn-primary" ><i class="icon-search"></i></button></span> 
                              </div>
                          </form>
                            </div>
                      </div>  
                      <h3></h3>
                      	<div class="row state-overview">
                          <?PHP 
                                 
                            $catid=$_REQUEST['catid'];
                            $proid=$_REQUEST['pid'];
                            $search_product=$_REQUEST['search_product'];
 
                            $final_product_details='';
                            if($search_product && trim($search_product)){
                            	$search_product=addslashes($search_product);
                            	$sql_select="SELECT A.id, A.p_ref_no, B.title, C.title, A.p_make, A.p_brand, A.p_model_no  FROM inventory_tb AS A INNER JOIN inventory_master_product AS B ON A.product_name=B.id INNER JOIN inventory_master_subproduct AS C ON A.p_sub_name=C.id WHERE  A.del=1 AND (B.title LIKE '%".$search_product."%' OR C.title LIKE '%".$search_product."%' OR A.p_ref_no LIKE '%".$search_product."%' OR A.p_make LIKE '%".$search_product."%' OR A.p_brand LIKE '%".$search_product."%' OR A.p_model_no LIKE '%".$search_product."%') ORDER BY A.p_ref_no ASC";
                            	 
								$result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
								$counter=0;
								while(($row_select=mysqli_fetch_array($result_select))!=false)
								{
									$p_id=$row_select[0];
									$p_p_ref_no=stripslashes($row_select[1]);
									$p_product_name=stripslashes($row_select[2]);
									$p_sub_name=stripslashes($row_select[3]);
									$p_make=stripslashes($row_select[4]);
									$p_brand=stripslashes($row_select[5]);
									$p_model_no=stripslashes($row_select[6]);

									$row_att=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT attachment FROM  inventory_attach WHERE del=1 AND p_id="'.$p_id.'" AND (attachment LIKE "%.jpg" OR attachment LIKE "%.jpeg" OR attachment LIKE "%.png" OR attachment LIKE "%.gif") ORDER BY a_order ASC')); 
						            $afile=trim($row_att['attachment']); 
						            $afile_path='files/inventory/'.$afile;
						            if($afile && file_exists($afile_path))
						            {
						            	$afile_path='thumb.php?src='.$afile_path.'&size=150x100';
						            }
						            else
						            {
						            	$afile_path='thumb.php?src=img/empty.png&size=150x100';
						            }
 
									$final_product_details.='<div class="col-sm-3 product_'.($counter%4).'"><section class="panel"> 
				                      <div class="panel-body ps" > 
				                      <a href="inventory_report.php?pid='.$p_id.'">
				                        <h3><img src="'.$afile_path.'" width="100%"  /></h3>
				                        <p class="text-center gray">'.$p_p_ref_no.' / '.$p_product_name.' / '.$p_sub_name.'<br><small>'.$p_make.' / '.$p_brand.' / '.$p_model_no.'</small></p> 
				                      </a>
				                      </div>
				                      </section>
				                      </div>';

								$counter++;
								if($counter%4==0)
								$final_product_details.='</div><div class="row state-overview">'; 
								} 
								if($counter==0)
								{

									$final_product_details.='<div class="col-sm-12"><section class="panel"> 
				                      <div class="panel-body">  
				                        <p>No data found....</p>  
				                      </div>
				                      </section>
				                      </div>';
								}
                            }
                            else if($catid && is_numeric($catid))
                            {
                            	$sql_select="SELECT * FROM inventory_tb WHERE  del=1 AND p_category='$catid' ORDER BY p_ref_no ASC";
								$result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
								$counter=0;
								while(($row_select=mysqli_fetch_array($result_select))!=false)
								{
									$p_id=$row_select['id'];
									$p_p_ref_no=stripslashes($row_select['p_ref_no']);
									$p_product_name=stripslashes($row_select['product_name']);
									$p_sub_name=stripslashes($row_select['p_sub_name']);
									$p_make=stripslashes($row_select['p_make']);
									$p_brand=stripslashes($row_select['p_brand']);
									$p_model_no=stripslashes($row_select['p_model_no']);


									$sql_pro=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT title FROM inventory_master_product WHERE  del=1 AND id="'.$p_product_name.'"'));
									$p_product_name=stripslashes($sql_pro[0]);

									$sql_pro=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT title FROM inventory_master_subproduct WHERE  del=1 AND id="'.$p_sub_name.'"'));
									$p_sub_name=stripslashes($sql_pro[0]);
 

									$row_att=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  inventory_attach WHERE del=1 AND p_id="'.$p_id.'" AND (attachment LIKE "%.jpg" OR attachment LIKE "%.jpeg" OR attachment LIKE "%.png" OR attachment LIKE "%.gif") ORDER BY a_order ASC')); 
						            $afile=trim($row_att['attachment']); 
						            $afile_path='files/inventory/'.$afile;
						            if($afile && file_exists($afile_path))
						            {
						            	$afile_path='thumb.php?src='.$afile_path.'&size=150x100';
						            }
						            else
						            {
						            	$afile_path='thumb.php?src=img/empty.png&size=150x100';
						            }
 
									$final_product_details.='<div class="col-sm-3 product_'.($counter%4).'"><section class="panel"> 
				                      <div class="panel-body ps" > 
				                      <a href="inventory_report.php?pid='.$p_id.'">
				                        <h3><img src="'.$afile_path.'" width="100%"   /></h3> 
				                        <p class="text-center gray">'.$p_p_ref_no.' / '.$p_product_name.' / '.$p_sub_name.'<br><small>'.$p_make.' / '.$p_brand.' / '.$p_model_no.'</small></p> 
				                      </a>
				                      </div>
				                      </section>
				                      </div>';

								$counter++;
								if($counter%4==0)
								$final_product_details.='</div><div class="row state-overview">'; 
								} 
								if($counter==0)
								{

									$final_product_details.='<div class="col-sm-12"><section class="panel"> 
				                      <div class="panel-body">  
				                        <p>No data found....</p>  
				                      </div>
				                      </section>
				                      </div>';
								} 
                            }
                            else if($proid && is_numeric($proid))
                            {
                                include_once("inventory_info.php");
                            	$final_product_details.=getProductInfo($proid,'id');
                            	 
                            }
                            else
                            {
                            $sql_select="SELECT * FROM `inventory_category` WHERE  del=1 ORDER BY title ASC";
							$result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
							$counter=0;
							while(($row_select=mysqli_fetch_array($result_select))!=false)
							{
								$c_id=$row_select['id'];
								$c_title=$row_select['title']; 
									$c_icon=$row_select['c_icon']; 
							 $afile=$c_icon;
								$sql_icount=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT count(id) FROM inventory_tb WHERE  del=1 AND p_category='$c_id'"));
								
								
								$row_att=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT A.attachment FROM  inventory_attach AS A 
								INNER JOIN inventory_tb AS B ON A.p_id=B.id WHERE A.del=1 AND (A.attachment LIKE "%.jpg" OR A.attachment LIKE "%.jpeg" OR A.attachment LIKE "%.png" OR A.attachment LIKE "%.gif") AND B.del=1 AND B.p_category="'.$c_id.'" ORDER BY B.p_ref_no ASC, A.a_order ASC')); 
					          // $afile=trim($row_att['attachment']); 
					         // $afile_path='files/inventory/'.$afile; 
					          $afile_path='files/inventory/'.$c_icon; 
					            if($afile && file_exists($afile_path)) 
					            	$afile_path='<img src="thumb.php?src='.$afile_path.'&size=100x80" width="100%"   />'; 
					            else 
					            	$afile_path='<img src="thumb.php?src=img/empty.png&size=100x80" width="100%"   />'; 
						            

								$final_product_details.='<div class="col-xs-6 col-sm-3  product_'.($counter%4).'"><section class="panel"> 
				                      <div class="panel-body"> 
				                      <a href="inventory_report.php?catid='.$c_id.'">
				                              <h2 class="text-center">'.$afile_path.'</h2>
				                              <p class="text-center gray">'.$c_title.'<br><small>('.$sql_icount[0].')</small></p> 
				                      </a>
				                      </div>
				                      </section>
				                          </div>';

								$counter++;
								if($counter%4==0)
								$final_product_details.='</div><div class="row state-overview">';
							} 
						    }
						    echo $final_product_details;
                          ?> 
                      </div> 
 
                  </div> 
				  </aside> 
							  
              </div>
			  
			  
            
          </section>
      </section>
      <!--main content end-->
  </section>

  <?PHP  echo $basic_js_details_array['basic'];  ?>

     <script src="js/video/mediaelement-and-player.min.js"></script>
     <script src="js/video/player.js"></script> 
  
  </body>
</html>
