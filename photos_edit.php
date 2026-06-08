<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$edit_row_id='';
$file = file_get_contents('assets/json/uploadconfig.json', true);
$output_config=(array) json_decode($file, true);
$attachment_config=array();
$attachment_config=$output_config['attachment'];
$attachment_config_label = join($attachment_config,", ");

$images_config=array();
$images_config=$output_config['images'];
$images_config_label = join($images_config,", ");
if($_SERVER['REQUEST_METHOD']=='POST')
{
     error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);
          $host="localhost"; // Host name
          $username_db="apdchedu_webapp"; // mysqli username
          $password_db="Qw4)u[cdgTSE"; // mysqli password
          $db_name="apdchedu_webapp"; // Database name
          //Connect to server and select database.
          mysqli_connect("$host", "$username_db", "$password_db")or die("cannot connect to server");
          mysqli_select_db("$db_name")or die("cannot select DB");
          
if($_POST['delete']=='Confirm')
{
$confirm=$_POST['confirm'];


$sql_query='UPDATE web_photos_gallery SET
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$confirm.'"';
	//echo $sql_query;
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);

$sql_query_p='UPDATE web_photos SET
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where ref_id = "'.$confirm.'" AND photos_from = "Photos"';
//echo $sql_query_p;
$result_p=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_p);

if($result && $result_p)
{
$report='<br><div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are deleted...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Successful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Unsuccessful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}



}
else if($_POST['Submit']=='Save')
{
//echo "Save...".$_POST['Submit']; 
$news_title=$_POST['news_title'];
$news_date=$_POST['news_date'];
$description=$_POST['description'];
$edit_row_id=$_POST['edit_row_id'];
$web_view=$_POST['web_view'];




$news_title=addslashes($news_title);
$description=addslashes($description);
//$description=str_replace("../images/",$bs_site_url."/images/",$description);

if($news_date!='')
$news_date=date('Y-m-d',strtotime($news_date));


$upload_flag=1;

if($upload_flag==1)
{
$sql_query = 'UPDATE web_photos_gallery SET 
  n_date = "'.$news_date.'",
  title = "'.$news_title.'",
  description = "'.$description.'",
  web_view = "'.$web_view.'",
  updated_dt = "'.$a_user_dt.'",
  updated_ip = "'.$a_user_ip.'",
  updated_by= "'.$a_username.'"
  where
  id="'.$edit_row_id.'"     and del = 1 ' ;
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{
$news_id=$edit_row_id;
if($news_id!='')
{
$query_update = 'UPDATE web_photos SET
  p_date="'.$news_date.'",
  updated_dt = "'.$a_user_dt.'",
  updated_ip = "'.$a_user_ip.'",
  updated_by= "'.$a_username.'"
  where
 ref_id = "'.$news_id.'" and photos_from="Photos"';
   $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $query_update);
 $p_u_id=$_POST['p_u_id'];
$gcount=sizeof($p_u_id);
$gallery_array = sizeof($_FILES['gallery']['name']);
for($i=0;$i<$gallery_array;$i++)
{
$so_picture1= $_FILES['gallery']['name'][$i];
$path_info = pathinfo($_FILES['gallery']['name'][$i]);
if (in_array(strtolower($path_info['extension']),$images_config))
{
$fileName = $_FILES['gallery']['name'][$i];

//generate random number
$random_digit=date('dmyHis').rand('1000','9999').'.';
$new_file_name=$random_digit.strtolower($path_info['extension']);
$path= "/home/apdchedu/public_html/download/photos/".$new_file_name;
if(copy($_FILES['gallery']['tmp_name'][$i], $path))
{
	$attachment =$new_file_name;
	$compress_image="c_".$new_file_name;
	$src_file_name=$path;
	$dest_file_name="/home/apdchedu/public_html/download/photos/".$compress_image;
	compressImage($path, $path, 90);
	callImgResize($src_file_name,$dest_file_name);
	 $gcount++;

$sql_query="INSERT INTO web_photos(photos_from, ref_id, title, p_date,photo_order, attachment, c_attachment,  created_dt, created_ip, created_by) VALUES ('Photos', '$news_id', '$news_title', '$news_date','$gcount', '$attachment', '$compress_image',   '$a_user_dt', '$a_user_ip', '$a_username') ";
 // echo $sql_query;
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
}
}//If
}//for
}//If
$report='<br><div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Successful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
}
else
{
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}







}
else if($_POST['Submit']=='Update Gallery'){
//echo "Update Gallery...".$_POST['Submit'];
$news_title_select=$_POST['news_id'];
$edit_row_id=$_POST['edit_row_id'];
$p_u_id=$_POST['p_u_id'];
$p_title=$_POST['p_title'];
$photo_id=$_POST['photo_id'];
$p_order=$_POST['p_order'];

for($i=0;$i<sizeof($p_u_id);$i++)
{
$p_title[$i]=addslashes($p_title[$i]);
$p_order[$i]=addslashes($p_order[$i]);
//if($photo_id[$i] == true){
$query_update = 'UPDATE web_photos SET
	title = "'.$p_title[$i].'",
	photo_order = "'.$p_order[$i].'",
  updated_dt = "'.$a_user_dt.'",
  updated_ip = "'.$a_user_ip.'",
  updated_by= "'.$a_username.'"
  where
 id = "'.$p_u_id[$i].'"';
 //echo $query_update;
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $query_update);

 //}
}

  if($result)
  {
	$report='<br><div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
	///////////////Update Log////////////////
$log_object=array($url_ref,$opt,'Successful',$news_title_select,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);	///////////////Update Log////////////////
		$log_object=array($url_ref,'Update','Successful',$news_title_select,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
        insert_log($log_object);
  }else
{
$report='<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...Whether you check the selected items.</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,$opt,'Unsuccessful',$news_title_select,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

}
else if ($_POST['Submit']=='Delete Gallery'){

//echo "Delete Gallery...".$_POST['Submit'];
$news_title_select=$_POST['news_id'];
$edit_row_id=$_POST['edit_row_id'];
$p_u_id=$_POST['p_u_id'];
$p_title=$_POST['p_title'];
$photo_id=$_POST['photo_id'];


for($i=0;$i<sizeof($p_u_id);$i++)
{
if($photo_id[$i] == true){
$query_update = 'UPDATE web_photos SET
   	del = 0,
  updated_dt = "'.$a_user_dt.'",
  updated_ip = "'.$a_user_ip.'",
  updated_by= "'.$a_username.'"
  where
 id = "'.$photo_id[$i].'"';

 //echo $query_update;
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $query_update);
}

}

  if($result)
  {
	$report='<br><div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
	///////////////Update Log////////////////
$log_object=array($url_ref,$opt,'Successful',$news_title_select,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);	///////////////Update Log////////////////
		$log_object=array($url_ref,'Update','Successful',$news_title_select,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
        insert_log($log_object);
  }else
{
$report='<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...Whether you check the selected items.</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,$opt,'Unsuccessful',$news_title_select,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}



}
else  if(sizeof($_POST['update'])>0)
{
$update=$_POST['update'];
foreach($update as $edit_row_id)
break;
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$edit_row_id=$_POST['edit_row_id'];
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
	<?PHP 
	error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);
$host="localhost"; // Host name
$username_db="apdchedu_cisapp"; // mysqli username
$password_db="Qw4)u[cdgTSE"; // mysqli password
$db_name="apdchedu_cisapp"; // Database name
mysqli_connect($host, $username_db, $password_db)or die("cannot connect to server");
mysqli_select_db($db_name)or die("cannot select DB");
	
	echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'].$basic_style_details_array['date_range'].$basic_style_details_array['drop_down']; ?>
  </head>

  <body>

  <section id="container" class="">
      <!--header start-->
      <?PHP require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
		     <?PHP echo $breadcrumb_details ;

			 $file = file_get_contents('assets/json/activityconfig.json', true);
$output_config=(array) json_decode($file, true);	?>
              <div class="row">
	  	  <?PHP 
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
			  else
			  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
			  
			  error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);
          $host="localhost"; // Host name
          $username_db="apdchedu_webapp"; // mysqli username
          $password_db="Qw4)u[cdgTSE"; // mysqli password
          $db_name="apdchedu_webapp"; // Database name
          //Connect to server and select database.
          mysqli_connect("$host", "$username_db", "$password_db")or die("cannot connect to server");
          mysqli_select_db("$db_name")or die("cannot select DB");
			   ?>

                  <div class="col-lg-12">
				  <section class="panel">
                      <div class="panel-body">

					  <?PHP if($edit_row_id=='')
					  { ?>
					<form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >
					<div class="form-group ">
                       <div class="col-sm-6">
					    <div class="col-sm-6">
								<input class="form-control " id="search" name="search" type="text" autocomplete="off" value="<?PHP echo $_REQUEST['search']; ?>" onKeyUp="dodacheckalphanum(this)"  />
						 </div>
										   <div class="col-sm-2" style="padding-left:0px;">

										   <button class="btn btn-sm btn-info  icon-search"   title="Search" id="searchbtn" name="searchbtn"  value="Search" >
										   </button>

										   </div>

                                          </div>

										   <div  class="col-sm-6">
										   <ul class="pagination pagination-sm pull-right">
										   <?
										   

										if (ctype_alnum(str_replace(' ','',$_REQUEST['search'])) || ctype_alnum(str_replace(',','',$_REQUEST['search'])) || ctype_alnum(str_replace('-','',$_REQUEST['search'])) || ctype_alnum(str_replace('.','',$_REQUEST['search'])))
										{
 $search_string=" AND (id LIKE '%".addslashes($_REQUEST['search'])."%' OR n_date LIKE '%".addslashes(date('Y-m-d',strtotime($_REQUEST['search'])))."%'  OR title LIKE '%".addslashes($_REQUEST['search'])."%' ) ";

										   $news_link_details="search=".addslashes($_REQUEST['search'])."&";
										}
										
										
          

                                      //  $bs_region_search_str_src=str_replace('region','A.region',$bs_region_search_str);
								$sql_section_region='SELECT id FROM  web_photos_gallery WHERE del=1  '.$search_string.' ORDER BY id DESC';
										// $sql_section_region='SELECT A.id FROM  web_photos_gallery AS A INNER JOIN tournament AS B INNER JOIN team AS C   ON A.tournament_id = B.id  AND A.team_id=C.id WHERE A.del=1  AND B.del=1 AND C.del=1 '.$search_string.' ORDER BY A.id DESC';
									//echo	  $sql_section_region;

										   $total_pages=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_region));
										  $limit=10;
										  $start=0;
										  $page=$_REQUEST['page'];
										  $pagenation_details=call_pagenation($total_pages,$url,$page,$news_link_details,$limit);
										  if($pagenation_details[1])
										  $start=$pagenation_details[1];

										if(($start+$limit)>$total_pages)
										$current_count=$total_pages;
										else
										$current_count=($start+$limit);
										if($total_pages>0)
										echo 'Showing '.($start+1).' to '.($current_count).' of '.$total_pages.' entries';
										else
										echo 'Showing 0 to 0 of 0 entries';
	                                  ?>
									  </ul>
                                </div>




                               </div>
					<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                  <div class="modal-dialog">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                              <h4 class="modal-title">Confirm</h4>
                                          </div>
                                          <div class="modal-body">

                                              Are you sure to delete...

                                          </div>
                                          <div class="modal-footer">
                                              <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
											  <input type="hidden" id="confirm" name="confirm" value=""/>
                                              <button class="btn btn-warning" type="submit" value="Confirm" name="delete" >Confirm</button>
                                          </div>
                                      </div>
                                  </div>
                              </div>

                          <table class="table table-hover" id="sample_1">
                            <thead>
                              <tr>
								<th class="hidden-phone">Date </th>
                                <th>Title </th>
                                <th></th>

                              </tr>
                            </thead>
                            <tbody>

		<?PHP 
		 $sql_section='SELECT id,n_date,title FROM  web_photos_gallery  WHERE del=1   '.$search_string.' ORDER BY id DESC LIMIT '.$start.','.$limit;

      $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
	  $row_count= mysqli_num_rows($result_section);
	  $counter=0;
	   if($row_count>0){

	  while(($row_section=mysqli_fetch_array($result_section))!=false)
	   {
			$a_id=$row_section[0];
			$news_date=$row_section[1];
			$news_title=$row_section[2];
			$news_date = date("d-m-Y",strtotime($news_date));

                    echo '<tr class="odd gradeX">
								<td>'.$news_date.' </td>
								<td>'.stripslashes($news_title).'</td>
                                <td nowrap>
								<button class="btn btn-sm btn-primary" id="inline_save_'.$counter.'" name="update['.$counter.']"  value="'.$a_id.'" ><i class="icon-pencil"></i></button>

								<a class="btn btn-sm btn-danger padding_8"  id="inline_delete_'.$counter.'" data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$a_id.'\'"><i class="icon-trash "></i></a>
								</td>
                           </tr>';
						   $counter++;
			}
			}else{
			echo '<tr class="odd gradeX"><td colspan="3">No data available</td> </tr>';

			}
			?>



                            </tbody>
                          </table>
						  <div class="col-sm-12">
						   <div  class="text-center">
								<?PHP echo  $pagenation_details[0] ?>
                          </div>
						  </div>
						  </form>
				      <?PHP 
					  }
					  else
					  {
 error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);
          $host="localhost"; // Host name
          $username_db="apdchedu_webapp"; // mysqli username
          $password_db="Qw4)u[cdgTSE"; // mysqli password
          $db_name="apdchedu_webapp"; // Database name
          //Connect to server and select database.
          mysqli_connect("$host", "$username_db", "$password_db")or die("cannot connect to server");
          mysqli_select_db("$db_name")or die("cannot select DB");
					  if($edit_row_id!='')
					  {
					      
					  $file = file_get_contents('assets/json/activityconfig.json', true);
$output_config=(array) json_decode($file, true);

					   $sql_section='SELECT * FROM  web_photos_gallery WHERE del=1 AND id="'.$edit_row_id.'" ORDER BY id ASC';
                       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
	                   $row_section=mysqli_fetch_array($result_section);
					    $id=$row_section['id']; 
					    $news_title=$row_section['title'];
						$news_date=$row_section['n_date'];
						$description=$row_section['description'];
						$news_attachment=$row_section['attachment'];
						 $web_view=$row_section['web_view'];
						//echo $news_attachment;
						$priority=$row_section['priority'];

						$news_date = date("d-m-Y",strtotime($news_date));


					   $news_title=stripslashes($news_title);
					   $description=stripslashes($description);


					   $wc1='';
					   $wc2='';
					   if($web_view==0)
					   $wc2=' checked="checked" ';
					   else
					   $wc1=' checked="checked" ';


					  }


					  ?>

				   <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post"  enctype="multipart/form-data">
								    <div class="form-group ">
                                        <div class="col-sm-12" style="text-align:right;"><a href="<?PHP   echo $url.'?page='.$_REQUEST['page'].'&search='.$_REQUEST['search'] ?>" ><i class="icon-arrow-left"></i> Back</a></div>
                                  </div>
								    
								  <div class="form-group ">
                                          <label for="news_title" class="control-label col-sm-2">Title<span class="text-danger" >*</span></label><div class="col-sm-8"><input class="form-control" id="news_title" name="news_title" type="text" required value="<?PHP echo htmlentities($news_title, ENT_QUOTES) ?>"/>
                                          </div>
                                  </div>
								  <div class="form-group">
                                      <label class="control-label col-sm-2" for="news_date">Date<span class="text-danger" >*</span></label> <div class="col-sm-3"> <input id="news_date"  name="news_date" type="text" size="16"  maxlength="10" class="form-control   calendar " autocomplete="off" required value="<?PHP echo htmlentities($news_date, ENT_QUOTES) ?>">
                                      </div>
                                  </div>
								  <div class="form-group ">
                                          <label for="elm2" class="control-label col-sm-2">Description</label>
                                          <div class="col-sm-10">
                                               <textarea name="description" id="elm2" class="form-control" ><?PHP echo htmlentities($description, ENT_QUOTES) ?></textarea>
                                          </div>
                                      </div>


									   <div class="form-group">

                                      <label class="control-label col-sm-2" for="gallery">Gallery</label>
                                      <div class="col-sm-3">
                         <input class="form-control" id="gallery" name="gallery[]" multiple="true" type="file"  />

											  <span class="help-block">Support: <?PHP echo $images_config_label ?></span>

                                   </div>
                                  </div>



									<div class="form-group">

                                      <label class="control-label col-sm-2" for="inputSuccess">Web View</label>
                                      <div class="col-sm-8 radios">

						  <label class="label_radio" for="web_view1" style="float:left; padding-right:15px;">								  						    <input type="radio" name="web_view" id="web_view1"  class="col-sm-2"  value="1"  <?PHP echo $wc1 ?>>
						  Yes
						  </label>
						  <label class="label_radio" for="web_view2" style="float:left; padding-right:15px;">
							 <input type="radio" name="web_view" id="web_view2" class="col-sm-2" value="0" <?PHP echo $wc2 ?> >
							 No
						  </label>
						  </div></div>
								   <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Save">Save</button>
                                            	  <input type="hidden" name="edit_row_id" value="<?PHP echo $edit_row_id ?>" />
                                          </div>
                                      </div>
								<?PHP 
	if($edit_row_id!='')
	{



   $query_photo_check = "SELECT * FROM web_photos WHERE  del=1 AND ref_id =".$edit_row_id." AND photos_from = 'Photos' ORDER BY photo_order ASC"; 
	    $result_photo_check = mysqli_query($GLOBALS["__CIS_MYSQLI"], $query_photo_check);
		$count_photo = mysqli_num_rows($result_photo_check);
		if($count_photo > 0)
		{
 echo "    <h4>Gallery</h4>
	 <div class='form-group '>";


		$counter=1;
		 while(($row_photo = mysqli_fetch_array($result_photo_check)) != false)
		{
		$photo_id=$row_photo['id'];
		$compress_image=$row_photo['c_attachment'];
		$photo_title=$row_photo['title'];
		$photo_order=$row_photo['photo_order'];
		$photo_tags=stripslashes($photo_tags);
		$photo_title=stripslashes($photo_title);
		$photo_order=stripslashes($photo_order);

		echo '<div class="col-sm-3" style=" border: 1px solid #d5d8df;">
	  <div class=" col-sm-12">
	      <label  class="control-label col-sm-12"><input name="photo_id[]" class="pull-left" type="checkbox"  value="'.$photo_id.'"/>&nbsp;&nbsp;'.$photo_order.'</label>
	</div>
	  <div class=" col-sm-12"> <img src="https://www.apdch.edu.in/download/photos/'.$compress_image.'" style="margin-top:5px;" width="100%" height="80px"  border="0" /></div>
	  <div  class="control-label col-sm-12">
	  Order:
	  <input name="p_order[]" type="text" class="form-control  input-sm " value="'.$photo_order.'" />
	  Title:
	  <input name="p_title[]" id="p_title[]" value="'.$photo_title.'" class="form-control  input-sm" size="10">

	   <input name="p_u_id[]" type="hidden" value="'.$photo_id.'" />

	  </div>
	</div>';


$counter++;

  }


	echo " <div class='form-group'  id='f_status'>
                                          <div class='col-sm-offset-2 col-sm-10'>
                                              <button class='btn btn-info' name='Submit' type='submit' value='Update Gallery'>Update Gallery Title & Order</button>
											   <button class='btn btn-info' name='Submit' type='submit' value='Delete Gallery'>Delete Selected Gallery</button>
                                            	  <input type='hidden' name='edit_row_id' value='".$edit_row_id."' />
                                          </div>

</div>
";
	}
	}
	?>
	 <div class="form-group ">
                                        <div class="col-sm-12" style="text-align:right;"><a href="<?PHP   echo $url.'?page='.$_REQUEST['page'].'&search='.$_REQUEST['search'] ?>" ><i class="icon-arrow-left"></i> Back</a></div>
                                  </div>
                                  </form>

                              </div>
							   <?PHP } echo $report ?>
						</div>
                  </section>
                  </div>


					</aside>
              </div>



          </section>
      </section>
      <!--main content end-->
  </section>


     </section>

   <?PHP echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'].$basic_js_details_array['date_range'].$basic_js_details_array['advance'].$basic_js_details_array['text_editor'];
   
   
   
function compressImage($source, $destination, $quality=80) {

return $destination;
/*
$info = getimagesize($source);
$temp_file='temp/'.rand(10000,99999).date('dmyHis').substr($destination,strrpos($destination,'.',-1),strlen($destination));
$filecreated=0; 
if ($info['mime'] == 'image/jpeg') 
{
$image = imagecreatefromjpeg($source); 
imagejpeg($image, $temp_file, $quality); 
$filecreated=1;  
}
elseif ($info['mime'] == 'image/png'){
$image = imagecreatefrompng($source);  
imagealphablending($image , false);
imagesavealpha($image , true);
imagepng($image,$temp_file, ceil($quality/10));  
$filecreated=1;
} 
if($filecreated==1)
{
if(filesize($temp_file)<filesize($source))
copy($temp_file, $destination);
unlink($temp_file);
}
return $destination; */
}

function callImgResize($src_file_name,$dest_file_name)
{
	list($width, $height, $type) = getimagesize($src_file_name);
	$newwidth = 400;
	$newheight =300;
	// Load
	$thumb = imagecreatetruecolor($newwidth, $newheight);
	if($type==1)
	{
	$source = imagecreatefromgif($src_file_name);
	imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
	imagegif($thumb,$dest_file_name);
	}
	else if($type==2)
	{
	$source = imagecreatefromjpeg($src_file_name);
	imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
	imagejpeg($thumb,$dest_file_name);
	}
	else if($type==3)
	{
	$source = imagecreatefrompng($src_file_name);
	imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
	imagepng($thumb,$dest_file_name);
	}	
}

   
   
   ?>
<script>
 $('.calendar').datepicker({ format: "dd-mm-yyyy", autoclose: true });
 
</script>




  </body>
</html>
