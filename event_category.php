<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$edit_row_id='';
if($_SERVER['REQUEST_METHOD']=='POST')
{
    error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);
$host= 'localhost'; // Host name
$username_db= 'apdchedu_web'; // mysql username
$password_db='2yx0WOuwH+Z('; // mysql password
$db_name="apdchedu_web"; // Database name

$a_user_ip=$_SERVER['REMOTE_ADDR'];

//Connect to server and select database.
($GLOBALS["___mysqli_conn"] = mysqli_connect("$host",  "$username_db",  "$password_db"))or die("cannot connect to server");
mysqli_select_db($GLOBALS["___mysqli_conn"], $db_name)or die("cannot select DB");
if($_POST['delete1']=='Confirm')
{
$confirm=$_POST['confirm1'];
if($confirm)
{
$sql_query_del='UPDATE web_event_type SET 
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$confirm.'"';	
$result=mysqli_query($GLOBALS["___mysqli_conn"], $sql_query_del);
}
if($result)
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
$title=$_POST['title1']; 
foreach($title as $value)
{
$value=addslashes($value);
$value=trim($value);
if($value)
{
$sql_query="INSERT INTO web_event_type(title,   created_dt, created_ip, created_by) VALUES ( '$value', '$a_user_dt', '$a_user_ip', '$a_username') ";
$result=mysqli_query($GLOBALS["___mysqli_conn"], $sql_query);
}
}
if($result)
{
$report='<br><div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,$opt,'Successful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

}
else
{
$update=$_POST['update'];
$title=$_POST['title'];

for($p=0;$p<sizeof($title);$p++)
{
if($update[$p]!='')
{
$u_id=$update[$p];
$title[$p]=addslashes($title[$p]);

$sql_query='UPDATE web_event_type SET 
	title= "'.$title[$p].'",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$u_id.'"';	

$result=mysqli_query($GLOBALS["___mysqli_conn"], $sql_query);
if($result)
{
$report='<br><div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Successful',$u_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<br><div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$u_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}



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
	<?PHP  
	error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);
$host= 'localhost'; // Host name
$username_db= 'apdchedu_web'; // mysql username
$password_db='2yx0WOuwH+Z('; // mysql password
$db_name="apdchedu_web"; // Database name

$a_user_ip=$_SERVER['REMOTE_ADDR'];

//Connect to server and select database.
($GLOBALS["___mysqli_conn"] = mysqli_connect("$host",  "$username_db",  "$password_db"))or die("cannot connect to server");
mysqli_select_db($GLOBALS["___mysqli_conn"], $db_name)or die("cannot select DB");
	
	
	echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'].$basic_style_details_array['date_range'].$basic_style_details_array['drop_down']; ?>
    
  </head>

  <body>

  <section id="container" class="">
      <!--header start-->
      <?PHP  require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->      
         <?PHP  require('sidebar.php'); ?>      
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
		     <?PHP  echo $breadcrumb_details ;	?>			 
              <div class="row">
	  	 <?php			  
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.'<aside class="profile-info col-lg-9">';
			  else
			  echo '<aside class="profile-info col-lg-12">';
			   ?>
							  
                  <div class="col-lg-12">
				  <section class="panel">
                      <div class="panel-body"> 		 
					  
			
				   <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" action="#f_status">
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
											  <input type="hidden" id="confirm1" name="confirm1" value=""/> 							  
                                              <button class="btn btn-warning" type="submit" value="Confirm" name="delete1" >Confirm</button>
                                          </div>
                                      </div>
                                  </div>
                              </div>
							
                                       
									   
							 
							  <div class="form-group ">
							  <div class="col-sm-8">
							
									   <table class="table table-hover" id="sample_1">
                            <thead>
                              <tr>
                                
                                <th>No.</th>
                                <th>&nbsp;&nbsp;&nbsp;&nbsp;Category</th>
								<th>&nbsp;</th>
                              
                              </tr>
                            </thead>
                            <tbody>
							<?PHP  
	error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);
$host= 'localhost'; // Host name
$username_db= 'apdchedu_web'; // mysql username
$password_db='2yx0WOuwH+Z('; // mysql password
$db_name="apdchedu_web"; // Database name

$a_user_ip=$_SERVER['REMOTE_ADDR'];

//Connect to server and select database.
($GLOBALS["___mysqli_conn"] = mysqli_connect("$host",  "$username_db",  "$password_db"))or die("cannot connect to server");
mysqli_select_db($GLOBALS["___mysqli_conn"], $db_name)or die("cannot select DB");
	
	
	  $sql_chapter='SELECT id,title  FROM  web_event_type WHERE del=1 ORDER BY title ASC';
      $result_chapter=mysqli_query($GLOBALS["___mysqli_conn"], $sql_chapter);
	  $counter_chapter=0;
	  
	 
	  while(($row_chapter=mysqli_fetch_array($result_chapter)))
	   {			
			$u_id=$row_chapter['id'];
			$title=$row_chapter['title']; 
					
		echo '    <tr class="odd gradeX">                              
                                <td>'.($counter_chapter+1).'</td>
                                <td><div class="col-sm-8">
								<span class="data_label_'.$counter_chapter.'">'. htmlentities($title, ENT_QUOTES) .'</span>
								<input class="form-control " style="display:none;" id="title'.$counter_chapter.'" name="title[]" type="text"  value="'.htmlentities($title, ENT_QUOTES) .'" />
								<input class="form-control "  name="r_id[]" type="hidden"  value="'.htmlentities($u_id, ENT_QUOTES) .'" />
                                          </div></td> 
										   <td><a class="btn btn-sm btn-primary" id="inline_edit_'.$counter_chapter.'" onclick="call_edit('.$counter_chapter.')"><i class="icon-pencil"></i></a> &nbsp;<button class="btn btn-sm btn-primary" id="inline_save_'.$counter_chapter.'" name="update['.$counter_chapter.']"  value="'.$u_id.'" disabled="disabled" ><i class="icon-save"></i></button>
								
								<a class="btn btn-sm btn-danger padding_8"  id="inline_delete_'.$counter_chapter.' " data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm1\').value=\''.$u_id.'\'"><i class="icon-trash "></i></a></td>
                             
                                
                              </tr>';
							 
							   $counter_chapter++;
						}?>
							 
                            
							  </tbody>
							  <tfoot>
							  <tr id="button_add">
							  <th></th>
							  <th></th>
							  <th><input name="button" id="button_add1" type="button" class="btn btn-info" onClick="call_add_rows()" value="+" /></th></tr>
							  </tfoot>
							  </table>
							  
							  
							  </div>
							  </div>
							    
									
											
								    <div class="form-group">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Save">Save</button>
                                             
											  <input type="hidden" name="edit_row_id" value="<?PHP  echo $edit_row_id ?>" />
                                          </div>
                                      </div>
				
			 
                                  </form>
                              </div>
							   <?PHP  
							   
							   
							   
							   
							   
							   echo $report ?>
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

  <?PHP 
  error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);
$host= 'localhost'; // Host name
$username_db= 'apdchedu_web'; // mysql username
$password_db='2yx0WOuwH+Z('; // mysql password
$db_name="apdchedu_web"; // Database name

$a_user_ip=$_SERVER['REMOTE_ADDR'];

//Connect to server and select database.
($GLOBALS["___mysqli_conn"] = mysqli_connect("$host",  "$username_db",  "$password_db"))or die("cannot connect to server");
mysqli_select_db($GLOBALS["___mysqli_conn"], $db_name)or die("cannot select DB");
  
  
  
  echo $basic_js_details_array['basic'].$basic_js_details_array['advance'];?>

<script>
 

//////////////////////////Row Add//////////////////////////
function call_add_rows()
{
          var tbl = document.getElementById('sample_1');
          var lastRow = tbl.rows.length;
		  
		  
          var iteration = lastRow;
		  iteration = iteration
          var row = tbl.insertRow(lastRow);
		  row.className='odd gradeX';
		 
     	  var cellLeft = row.insertCell(0);
          var textNode = document.createTextNode((iteration-1));
		  cellLeft.appendChild(textNode);
		    
		
		  var cellTwo = row.insertCell(1);	
	      var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control';
          el.name = 'title1[]';
		  el.id = 'title1[]';
		  cellTwo.appendChild(el);
		  
		  
		  var cellTwo = row.insertCell(2);	
	      var el = document.createElement('span');
		  el.innerHTML = '<input name="button" id="button_'+(iteration)+'" type="button" class="btn btn-info" onClick="call_add_rows()" value="+" />';
		  cellTwo.appendChild(el);
		  
		  document.getElementById('button_add').style.display='none';
		  var btnid='button_'+(iteration-1);
		  document.getElementById(btnid).style.display='none';
		  
		  
		  
		  
		  
 }
/////////////////////Remove Row////////////////////////////
function call_remove_rows()
{
  // grab the element again!
  var tbl = document.getElementById('sample_1');
  // grab the length!
  var lastRow = tbl.rows.length;
  var lastRow_count=parseInt(lastRow-2);
	var r=confirm("Confirm to remove last row!");
	if (r==true)
	  {
		if (lastRow > 2) tbl.deleteRow(lastRow - 1);	 
	  }
}
	 
</script>	 
   



<script>
function call_edit(id)
{
if($("#inline_save_"+id).is(":disabled"))
{
$("#inline_save_"+id).prop("disabled",false);
$("#inline_save_"+id).removeClass("btn-primary");
$("#inline_save_"+id).addClass("btn-success");
$("#inline_edit_"+id+" i").removeClass("icon-pencil");
$("#inline_edit_"+id+" i").addClass("icon-reply");
$(".data_label_"+id).css("display","none");
$("#title"+id).css("display", "block");

}
else
{
$("#inline_save_"+id).prop("disabled",true);
$("#inline_save_"+id).removeClass("btn-success");
$("#inline_save_"+id).addClass("btn-primary");
$("#inline_edit_"+id+" i").removeClass("icon-reply");
$("#inline_edit_"+id+" i").addClass("icon-pencil");
$(".data_label_"+id).css("display","block");
$("#title"+id).css("display", "none");
}

}

</script>	

  </body>
</html>