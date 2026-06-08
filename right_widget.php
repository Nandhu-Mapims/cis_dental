<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING); ?> 

				
<?
$sql_translate=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id FROM widget_enable_tb WHERE menu_id='$gallery_bar_id' AND category='Gallery' AND w_enable=1 AND del=1"); 

if(mysqli_num_rows($sql_translate)>0)
{
?> 
<div   style="position:fixed; margin:0px; right:0px; top:30%; z-index:1000;  width:30px;" onclick="call_gallery_expand()" id="rightGallery">
<p style=" background: none repeat scroll 0% 0% #FF6C60; border-radius: 4px 0px 0px 4px;  padding:5px; color:#FFFFFF; cursor:pointer;"><span id="right_gallery_check" class="icon-chevron-left"></span><img src="img/gallery.png" width="20" /></p> <input type="checkbox" value="1" id="right_gallery_check" style="display:none;" /></div>	
<div  id="rightGalleryDiv" style="display:none; position:fixed; right:0px; top:30%; z-index:1000;  width:185px; margin:29px 0px; background-color:#797979; border-radius: 4px 0px 0px 4px; padding:5px;">
<table width="175"> <tr><td>
<a class="btn btn-info btn-small"  onclick='javascript:CalImageUpload()'>Insert </a> <a class="btn btn-danger btn-small"  onclick='javascript:callRemoveAll()'>Clear All</a></p>
<div style="overflow:scroll; width:180px; height:200px; background-color:#FFFFFF;  overflow-x: hidden;">
<span id="page_refresh">
<span id="span_events_image_link" name="span_events_image_link"></span>
<?PHP  
$query_image = "SELECT image_filename,id from upload_image_tb where del = 1 Order By ABS(id) DESC";
$result_image = mysqli_query($GLOBALS["__CIS_MYSQLI"], $query_image);
$counter_image = 0;
while(($row_view_image = mysqli_fetch_array($result_image)) != false)
{
$select_image=$row_view_image[0];
$select_image_id=$row_view_image[1];
$image_upload ="<img src='$bs_site_url/images/page_gallery/$select_image' width='55' height='55' style='text-decoration:none;'/>";

echo "<div style='float:left; height:70px;	width:70px;	margin: 5px; padding: 5px; border:1px solid #CCCCCC;'>

$image_upload 
<a  onclick='javascript:callRemove($select_image_id)' style='position:relative; float:right;  z-index:10; margin-top:-67px; margin-right:-8px; cursor:pointer;'><i class='icon-remove-sign'></i></a>
</div>";
++$counter_image;
} 

?></span></div></td></tr></table></div>			
<?PHP } ?>
				
			 