<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$file = file_get_contents('assets/json/uploadconfig.json', true);
$output_config=(array) json_decode($file, true);
$images_config=array();
$images_config=$output_config['images'];
$images_config_label = join($images_config,", ");

if($_SERVER['REQUEST_METHOD']=='POST')
{
/*** F5 ****/
  $form_reset=$_POST['form_reset'];
  if($_SESSION['check_form_submit']!=$form_reset)
  {
  $_SESSION['check_form_submit']=$form_reset;
/*** F5 ****/
  if($_POST['Submit']=='Delete')
  {
      
$u_pid=$_POST['pid'];
      if($u_pid && is_numeric($u_pid))
      {
          $sql_query='UPDATE web_photo_gallery SET
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$u_pid.'"'; 
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{
    $sql_query=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE web_photo SET
    del = "0",
    updated_dt= "'.$a_user_dt.'",
    updated_ip= "'.$a_user_ip.'",
    updated_by= "'.$a_username.'"
    where ref_id ="'.$u_pid.'" AND del=1 AND g_type="photo" ');

$report='<div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are deleted...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Successful',$u_pid,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Unsuccessful',$u_pid,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
      }
  }
  else if($_POST['Submit']=='Submit')
  {
$u_page_title=$_POST['page_title'];
$u_from_date=$_POST['from_date'];
$u_to_date=$_POST['to_date'];
$u_pid=$_POST['pid'];
$u_page_title=addslashes($u_page_title);
$u_pid=addslashes($u_pid);
if($u_from_date)
$u_from_date=date('Y-m-d H:i:s',strtotime($u_from_date));
if($u_to_date)
$u_to_date=date('Y-m-d H:i:s',strtotime($u_to_date));
$gallery_array = sizeof($_FILES['page_image']['name']);
$order_from=0;
if($u_pid=='' && $gallery_array>0)
{
$sql_query=mysqli_query($GLOBALS["__CIS_MYSQLI"], "INSERT INTO web_photo_gallery(title, from_date, to_date, created_dt, created_ip, created_by ) VALUES ('$u_page_title', '$u_from_date', '$u_to_date', '$a_user_dt', '$a_user_ip', '$a_username' )");
if($sql_query)
{
  $sql_select_id="select id from web_photo_gallery where title='$u_page_title' AND created_dt='$a_user_dt' AND created_by='$a_username' AND del=1";
  $result_select_id=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select_id);
  $row_select_id=mysqli_fetch_array($result_select_id);
  $u_pid=$row_select_id['id'];
}
}
else if($u_pid)
{
  $sql_query=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE web_photo_gallery SET
  title = "'.$u_page_title.'",
  from_date = "'.$u_from_date.'",
  to_date = "'.$u_to_date.'",
  updated_dt= "'.$a_user_dt.'",
  updated_ip= "'.$a_user_ip.'",
  updated_by= "'.$a_username.'"
  where id ="'.$u_pid.'"');

  if($sql_query)
  { 
    /*$video_id=$_POST['video_id'];
    $video_api=$_POST['video_api'];
    $video_id=addslashes($video_id);
    $video_api=addslashes($video_api);
       
    if($video_id=='' && $video_api) {
        
    $sql_query="INSERT INTO web_photo( ref_id, title, g_type, photo_order, attachment,  created_dt, created_ip, created_by) VALUES 
    ('$u_pid', '$u_page_title', 'video', '0', '$video_api', '$a_user_dt', '$a_user_ip', '$a_username') ";
    $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
    
    }
    else if($video_id)
    { 
      $sql_query=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE web_photo SET
      del = "1",
      title= "'.$u_page_title.'",
      attachment= "'.$video_api.'",
      updated_dt= "'.$a_user_dt.'",
      updated_ip= "'.$a_user_ip.'",
      updated_by= "'.$a_username.'"
      where ref_id ="'.$u_pid.'" AND id="'.$video_id.'"');
    }
    */
      
      
    $sql_query=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE web_photo SET
    del = "0",
    updated_dt= "'.$a_user_dt.'",
    updated_ip= "'.$a_user_ip.'",
    updated_by= "'.$a_username.'"
    where ref_id ="'.$u_pid.'" AND del=1 AND g_type="photo" ');
    $img_id=$_POST['img_id'];
    $img_order=$_POST['img_order'];
    for($i=0;$i<sizeof($img_order);$i++)
    {
      $img_order[$i]=addslashes($img_order[$i]);
      $img_id[$i]=addslashes($img_id[$i]);
      if($img_id[$i] && is_numeric($img_id[$i])){
      if($order_from<$img_order[$i])
      $order_from=$img_order[$i];
      $sql_query=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE web_photo SET
      del = "1",
      title= "'.$u_page_title.'",
      photo_order= "'.$img_order[$i].'",
      updated_dt= "'.$a_user_dt.'",
      updated_ip= "'.$a_user_ip.'",
      updated_by= "'.$a_username.'"
      where ref_id ="'.$u_pid.'" AND id="'.$img_id[$i].'"');
      }
    }
  }

}

if($sql_query && $u_pid)
{

  for($i=0;$i<$gallery_array;$i++)
  {
  $so_picture1= $_FILES['page_image']['name'][$i];
  $path_info = pathinfo($_FILES['page_image']['name'][$i]);
  if (in_array(strtolower($path_info['extension']),$images_config))
  {
  //generate random number
  $random_digit=date('dmyHis').rand('1000','9999').'.';
  $new_file_name=$random_digit.strtolower($path_info['extension']);
  $path= "img/gallery/".$new_file_name;
  if(copy($_FILES['page_image']['tmp_name'][$i], $path))
  {
    $attachment =$new_file_name;

    $sql_query="INSERT INTO web_photo( ref_id, title, g_type, photo_order, attachment,  created_dt, created_ip, created_by) VALUES ('$u_pid', '$u_page_title', 'photo', '".(++$order_from)."', '$attachment', '$a_user_dt', '$a_user_ip', '$a_username') ";
    $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
  }
  }//If
  }//for


  ////////////Update Log///////////////
  $log_object=array($url_ref,'Update','Successful',1,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are added...</div>';

}
}

}//f5
}
else
{
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

$hidden_to_date=date('d-m-Y');

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic']; ?>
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
			   <!-- Popup message-->
         <div id="top_notification"><div class="top_notification_message"><?PHP echo $report; ?></div></div>



						  <div class="form">

<?PHP   echo $report ?>
                     <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >

                       <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                          <div class="modal-dialog">
                                              <div class="modal-content">
                                                  <div class="modal-header">
                                                      <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                                      <h4 class="modal-title">Others</h4>
                                                  </div>
                                                  <div class="modal-body">
                                                    <div class="form-group ">
                                                   		 <label for="page_title" class="control-label col-sm-2">Title  <span class="text-danger">*</span></label>
                                                   		 <div class="col-sm-8"> <input name="page_title" id="page_title" type="text" class="form-control" maxlength="255" required/>
                                                   		 </div>
                                                    </div>
                                                     <div class="form-group ">
                                                     		<label for="i_date" class="control-label col-sm-2">From Date<span class="text-danger" >*</span></label>
                                                     		<div class="col-sm-3">
                                                     		 <input name="from_date" type="text"  class="form-control dtcalendar"  id="from_date"  required value="<?PHP echo date('d-m-Y H:i'); ?>"  maxlength="16" />
                                                       		</div>
                                							 <label for="i_category" class="control-label col-sm-2">To Date<span class="text-danger" >*</span></label>
                                                             <div class="col-sm-3">
                                							 <input name="to_date" type="text"  class="form-control dtcalendar"  id="to_date"  required value="<?PHP echo date('d-m-Y H:i',strtotime("+1 day")); ?>"  maxlength="16" />
                                                                         </div>
                                                       </div>
                                                 <?PHP /*      <div class="form-group "> 
                                                     		<label for="video_api" class="control-label col-sm-2">Video<span class="text-danger" >*</span></label>
                                                     		<div class="col-sm-8"> &lt;iframe width="1280" height="720" src="https://www.youtube.com/embed/
                                                     		<input name="video_api" id="video_api" class="form-control" >" &gt; &lt;iframe&gt;
                                                     	 <input name="video_id" type="hidden"   id="video_id"   />
                                                   		 </div>
                                                       </div> */ ?>

                                                         <div class="form-group photocon">
                                                        		 <label for="page_image" class="control-label col-sm-2">Photos  <span class="text-danger">*</span></label>
                                                        		 <div class="col-sm-6"> <input name="page_image[]" id="page_image" type="file" multiple="true" class="form-control" />


                                      											  <span class="help-block">Support: <?PHP echo $images_config_label ?></span></div>
                                                         </div>

                                                           <div class="form-group photocon">
                                                          		 	 <div class="col-sm-12" id="img_container">
                                                          		 </div>
                                                           </div>

                                                  </div>
                                                  <div class="modal-footer">
                                                    <button class="btn btn-warning pull-left" type="submit" value="Delete" name="Submit" >Delete </button> 
                                                    <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                                                      <input type="hidden" id="pid" name="pid" value=""/>
                                                      <button class="btn btn-danger" type="submit" value="Submit" name="Submit" >Submit</button>  <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111);?>" />

                                                  </div>
                                              </div>
                                          </div>
                                      </div>

                      <div class="row">

                       <div class="col-lg-3"><section class="panel">
                        <div class="panel-body" style="height:300px; padding-top:120px; text-align:center;">
                          <button class="btn btn-lg btn-info" type="button" onclick="callGallery('add_new')"> Add New </button>
                        </div> </section></div>

                        <?
                        $limits=6;
                    	  $start=0;
                        $about_query="SELECT * FROM  web_photo_gallery where del = 1 ORDER BY from_date DESC  LIMIT $start, $limits";
                        $about_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $about_query);
                        $counter=0;
                        while(($rows= mysqli_fetch_array($about_result))!=false)
                        {
                            $p_id = $rows['id'];
                            $p_title= $rows['title'];
                            $p_description= $rows['description'];
                            $p_from_date= $rows['from_date'];
                            $p_to_date= $rows['to_date'];

                            $p_title=stripslashes($p_title);
                            $p_description=stripslashes($p_description);
                            if($p_from_date!='0000-00-00 00:00:00' && $p_from_date)
                            $p_from_date=date('d-m-y h:i a',strtotime($p_from_date));
                            else
                            $p_from_date='';
                            if($p_to_date!='0000-00-00 00:00:00' && $p_to_date)
                            $p_to_date=date('d-m-y h:i a',strtotime($p_to_date));
                            else
                            $p_to_date='';

                        $query_1="SELECT * FROM web_photo WHERE del =1 AND ref_id='$p_id' AND g_type='photo' ORDER BY photo_order ASC" ;
                        $result_1=mysqli_query($GLOBALS["__CIS_MYSQLI"], $query_1);
                        $result_count = mysqli_num_rows($result_1);
                        $rows_1 = mysqli_fetch_array($result_1);
                        $gallery_photo = $rows_1["attachment"];
                        if($gallery_photo=='' || !file_exists('img/gallery/'.$gallery_photo))
                        $gallery_photo='empty_image.gif';


                      echo  '
                      <div class="grid-list col-lg-3" id="'.$counter.'"><section class="panel">
                       <div class="panel-body" style="height:300px; overflow:hidden; cursor:pointer;" onclick="callGallery(\''.$p_id.'\')">
                          <img src="img/gallery/'.$gallery_photo.'"  width="100%" height="200px" />
                          <p><small>'.$p_from_date.' to '.$p_to_date.' (I#'.$result_count.')</small><br>'.$p_title.'</p>
                       </div> </section></div>';

                      $counter++;


                        }

                        ?>
<div style="clear:both;" id="loader"> </div>

                       </div>
                                  </form>
                              </div>
						      </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>



   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['date_time_picker_1'];?>
<script>
  var scrollLoadingID=0;
$(document).ready(function() {
setDatepicker("#from_date","#to_date");



  function last_msg_funtion()
  {
  var ID=$(".grid-list:last").attr("id");
  if(ID && scrollLoadingID!=ID)
  {
  scrollLoadingID=ID;
  if(ID%<?PHP echo ($limits-1) ?>==0)
  $('#loader').html('<img src="img/loading.gif" width="25">');
  $.ajax({
  type:"GET",
  url:"tv_photo_gallery_more?id="+ID+"&limit=<?PHP echo $limits ?>&flag=1",
  cache:false,
  async: false,
  success:function(rsponse)
    {
     $(".grid-list:last").after(rsponse);
     $('#loader').empty();
    }
  });
  }
  };



if(window.addEventListener){
  window.addEventListener('scroll',scroll)
}else if(window.attachEvent){
  window.attachEvent('onscroll',scroll);
}

function scroll(ev){
  var st = Math.max(document.documentElement.scrollTop,document.body.scrollTop);
  if((!st) || ((st+document.documentElement.clientHeight)>=document.documentElement.scrollHeight ))
  return true;
  else
last_msg_funtion();
}



});

function callGallery(optn)
{
  if(optn=='add_new')
  {
      $('#from_date').val('<?PHP echo date('d-m-Y H:i') ?>');
      $('#to_date').val('<?PHP echo date('d-m-Y H:i',strtotime("+1 day")) ?>');
      $('#page_title').val('');
      $('#page_image').val('');
      $('#pid').val('');
     // $("#video_id").val(''); 
     // $("#video_api").val('');
      $('#img_container').html('');
      $("#myModal2").modal("show");
  }
  else if(optn)
  {
      $('#from_date').val('<?PHP echo date('d-m-Y') ?>');
      $('#to_date').val('<?PHP echo date('d-m-Y') ?>');
      $('#page_title').val('');
      $('#page_image').val('');
      $('#pid').val('');
     // $("#video_id").val(''); 
     // $("#video_api").val('');
      $('#img_container').html('');

     $.ajax({
       type: "GET",
       url: "tv_photo_gallery_more.php?id="+optn+"&flag=2",
       cache:false,
       async: false,
       success:function(responseText)
       {
       var obj = JSON.parse(responseText);
       if(obj[0]==1)
       {
           $('#pid').val(obj[1]);
           $('#page_title').val(obj[2]);
           $('#from_date').val(obj[3]);
           $('#to_date').val(obj[4]);
           $('#page_image').val('');
           $('#img_container').html(obj[5]);
          // $("#video_id").val(obj[6]); 
          // $("#video_api").val(obj[7]);
           $("#myModal2").modal("show");
       }
       }
     });
  }
setDatepicker("#from_date","#to_date");
}
function callPRemove(pid)
{
  $("#photo_list_"+pid).remove();
}



function setDatepicker(frange,trange)
{

$( frange ).datetimepicker( "remove" );
$( trange ).datetimepicker( "remove" );

var frval=$(frange).val();
var trval=$(trange).val();
if(trval)
{
$(frange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, startView: 2, endDate: "'"+trval+"'", forceParse: 0 });
}
else{
$(frange ).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 2, forceParse: 0  });
}
if(frval)
{
$(trange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, startView: 2, startDate: "'"+frval+"'", forceParse: 0  });
}
else {
$( trange ).datetimepicker({ format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 2, forceParse: 0   });
}


$(frange+", "+trange).change(function(){
var frval=$(frange).val();
var trval=$(trange).val();
if(trval)
{
$( frange ).datetimepicker( "remove" );
$(frange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, startView: 2, forceParse: 0, endDate: "'"+trval+"'" });
}
if(frval)
{
$( trange ).datetimepicker( "remove" );
$(trange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, startView: 2, forceParse: 0, startDate: "'"+frval+"'"  });
}
});
}



</script>
  </body>
</html>
