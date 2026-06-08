<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
  $form_reset=$_POST['form_reset'];
  if($_SESSION['check_form_submit']!=$form_reset)
  {
  $_SESSION['check_form_submit']=$form_reset;
  if($_POST['Submit']=='Update')
  {
      $tv_widget_ref=$_POST['tv_widget'];
      if($tv_widget_ref && is_numeric($tv_widget_ref)){ 
          
        $widget_name=$_POST['widget_name'];
        $widget_enable=$_POST['widget_enable'];
        $widget_content=$_POST['widget_content'];  
        
        $tv_widget_ref=addslashes($tv_widget_ref);
        $widget_name=addslashes($widget_name);
        $widget_enable=addslashes($widget_enable);
        $widget_content=addslashes($widget_content);
        
        
        $sql_query='UPDATE tv_setup_tb SET
          widget_name= "'.$widget_name.'",
          widget_content= "'.$widget_content.'", 
          del= "'.$widget_enable.'",
          updated_by= "'.$a_username.'",
          updated_ip= "'.$a_user_ip.'",
          updated_dt = "'.$a_user_dt.'"
          where id ="'.$tv_widget_ref.'"';
          $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
           
      
      }
      if($result)
      {
       ////////////Update Log///////////////
      $log_object=array($url_ref,'Update','Successful','',$a_user_dt,$a_user_ip,$a_user_os,$a_username);
      insert_log($log_object);
      $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are Updated...</div>';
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
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic']; ?>
  <style>.color{ width:80px }</style>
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

                  <div class="col-lg-12"><section class="panel">
                       <div class="panel-body">

						  <div class="form">
          <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" > 
         <div class="form-group ">
              <label for="tv_widget" class="control-label col-sm-1">Widget <span class="text-danger" >*</span></label>
              <div class="col-sm-3">
                <select name="tv_widget"  id="tv_widget" class="form-control" onchange="this.form.submit()">
                <option value="">--Select Widget--</option>
                <?PHP 
                if($tv_widget_ref=='')$tv_widget_ref=$_POST['tv_widget']; 
                $widget_name_ref='';
                $widget_active_ref='';
                $widget_content_ref='';
$final_page_contents_details="<?PHP 
function inner_widget(\$widget_case,\$course_name_list,\$academic_year_ref,\$bg_image,\$other_input)
{
\$output='';
\$cdate=date('Y-m-d'); 
switch(\$widget_case)
{";

              	  $sql_academic='SELECT * FROM tv_setup_tb ORDER BY widget_name ASC';
              	  $result_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_academic);
              	  while(($row_academic=mysqli_fetch_array($result_academic))!=false)
              	  {
              	    $a_id=$row_academic['id'];
              	    $a_widget_name=$row_academic['widget_name']; 
              	    $a_del=$row_academic['del']; 
              	    $a_widget_content=$row_academic['widget_content']; 
               	    
               	    $c_bgcolor=" style='background-color:#ffbfbf;' ";
               	    if($a_del==1) {
                    $c_bgcolor=" style='background-color:#B6F9B3;' ";
				 
$final_page_contents_details.='

////////////////////////////////////////'.stripslashes($a_widget_name).'//////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////

			case "'.$a_id.'":

			'.($a_widget_content).'

			break;

';		
				
               	    }						
                   if($a_id==$tv_widget_ref){
                       $widget_name_ref=$a_widget_name;
                       $widget_active_ref=$a_del;
                       $widget_content_ref=$a_widget_content;
              	       echo  '<option value="'.$a_id.'" selected '.$c_bgcolor.' >'.$a_widget_name.'</option>';
                   }
                  else
                       echo  '<option value="'.$a_id.'" '.$c_bgcolor.' >'.$a_widget_name.'</option>';
              	  }
if($_POST['update_page']==1)
{
$final_page_contents_details.="
}
return \$output;
}"; 
file_put_contents('tv/tv_wconfig.php', utf8_encode($final_page_contents_details)); 
}
              	?>
              </select>
              </div>
              <div class="col-sm-3"><input name="widget_name" type="text" class="form-control" id="widget_name" value="<?PHP echo $widget_name_ref ?>"/></div>
          </div>
     <?PHP if($tv_widget_ref){ ?>
     
     
    <div class="form-group " >
      <label for="widget_enable" class="control-label col-sm-1">Enable</label>
      <div class="col-sm-8">
           <input type="checkbox" name="widget_enable"  id="widget_enable" value="1" <?PHP echo ($widget_active_ref==1?'checked':''); ?>> Yes  </div>
     </div>
     
    <div class="form-group ">
              <label for="widget_content" class="control-label col-sm-8">Widget Content </label>
    <div class="col-sm-8">
        <span>
function inner_widget($widget_case,$course_name_list,$academic_year_ref,$bg_image,$other_input){ $output=''; $cdate=date('Y-m-d'); <br>switch($widget_case)<br>
{<br>
case XXXXX:<br>
</span>
      <textarea name="widget_content" class="form-control" style="height:300px"><?PHP echo $widget_content_ref ?></textarea>
 <span> break; } return $output; }</span>
    </div>
    </div>
    <div class="form-group " >
      <label  class="control-label col-sm-1">Update Page</label>
      <div class="col-sm-8">
           <input type="checkbox" name="update_page"  id="update_page" value="1"> Yes  </div>
     </div>
                                      
    <div class="form-group"  id="f_status">
          <div class="col-sm-offset-2 col-sm-10">
              <button class="btn btn-danger" name="Submit" type="submit" value="Update">Save</button>
			  <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111);?>" />
          </div>
     </div>
 <?PHP } ?>
 
  
 <div class="col-sm-8">
 <div class="panel"> 
  <div class="control-label">Note</div>
  <div class="panel-body no-padding"> 
 <?PHP 
$note_content='<li class="list-group-item list-group-item-light"><strong>For Multiline Text</strong>'.nl2br(htmlspecialchars(' 
<tspan x="-296.87" y="5.03" style="white-space: pre; ">Multiple line Text</tspan>
Change above line as follow

<tspan x="-296.87"  dy="22px" >\'.splitword( $g_e_description,\'</tspan><tspan x="-296.87"  dy="22px"  >\',90).\'</tspan>')).'</li>';

echo '<ul class="list-group">'.$note_content.'</ul>' ;
?></div></div> 
</div>
                                  </form>
                              </div>
						  <?PHP   echo $report ?>
						   </div>
                      </section></div>    </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>


 
    
   <?PHP   echo $basic_js_details_array['basic']; ?>
    
<script>
 
    
</script>
 
  </body>
</html>
