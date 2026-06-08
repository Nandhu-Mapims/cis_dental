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

  if($_POST['delete']=='Confirm')
  {
  $confirm=$_POST['confirm'];
  $sql_query='UPDATE staff_required_master SET
  	del= "0",
  	updated_dt= "'.$a_user_dt.'",
  	updated_ip= "'.$a_user_ip.'",
  	updated_by= "'.$a_username.'"
  	where id = "'.$confirm.'"';
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
  if($result)
  {
  $report='<div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are deleted...</div>';
  ///////////////Update Log////////////////
  $log_object=array($url_ref,'Delete','Successful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  }
  else
  {
  $report='<div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
  ///////////////Update Log////////////////
  $log_object=array($url_ref,'Delete','Unsuccessful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  }
  }
  else if($_POST['Submit']=='Update')
  {
  $id=$_POST['id'];
  $desg_name=$_POST['desg_name'];
  $required_nos=$_POST['required_nos'];
  $dept_name_ref=$_POST['dept_name_ref'];
 $req_id=$_POST['req_id'];

  if($dept_name_ref && is_numeric($dept_name_ref))
  {
 
  $sql_change="UPDATE staff_required_master SET
  del=0,
  updated_by= '".$a_username."',
  updated_ip= '".$a_user_ip."',
  updated_dt = '".$a_user_dt."'
   WHERE del =1 AND d_id= '".$dept_name_ref."'";
  mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_change);
  }

  if($dept_name_ref && is_numeric($dept_name_ref))
  {
  for($i=0;$i<sizeof($desg_name);$i++)
  {
  $desg_name[$i]=addslashes(trim($desg_name[$i]));
  $required_nos[$i]=addslashes($required_nos[$i]);
  if($req_id[$i]=='')
  {
  $sql_query="INSERT INTO staff_required_master(d_id , design_id, required_nos, created_dt, created_ip, created_by) VALUES ('$dept_name_ref', '$desg_name[$i]', '$required_nos[$i]','$a_user_dt', '$a_user_ip', '$a_username') ";
  $url_update_add="Add";
  }
  else
  {
  $sql_query='UPDATE staff_required_master SET
  required_nos= "'.$required_nos[$i].'",
  del= "1",
  updated_by= "'.$a_username.'",
  updated_ip= "'.$a_user_ip.'",
  updated_dt = "'.$a_user_dt.'"
  where id ="'.$req_id[$i].'"';
  }
 // echo $sql_query;
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
  $url_update_add="Update";
  }
  }
  if($result)
  {
  $log_object=array($url_ref,$url_update_add,'Successful',$dept_name,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
    $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are Updated...</div>';
  }



  }
}
if($dept_name_ref==''){
$dept_name=$_POST['dept_name_ref'];
$dept_name=addslashes($dept_name);
$dept_name_ref=$dept_name;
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
	<?PHP    echo $basic_style_details_array['basic']; ?>

  </head>

  <body>

  <section id="container" >

      <!--header start-->
      <?PHP    require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP    require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
		  <?PHP    echo $breadcrumb_details ?>
              <div class="row">
				<?PHP 
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
			  else
			  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
			   ?>
         <div id="top_notification"><div class="top_notification_message"><?PHP  echo $report; ?></div></div>

                  <div class="col-lg-12"><section class="panel">
                       <div class="panel-body">

						  <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >
<div class="col-sm-12 student_container ">
<div class="row ">
 <div class="col-sm-12">
  <div class="form">       
       <?PHP
$last_sreport='';
$url_1=explode('?',$url_ref);
$url_2=explode('/',$url_1[0]);
$url_3=$url_2[sizeof($url_2)-1];
$sql_last_add="SELECT log_timestamp, log_username FROM log_tb WHERE del=1 AND log_page='".$url_3."' AND log_operation='Add'  ORDER BY log_timestamp DESC LIMIT 0,1";
$result_last_add=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_last_add);
if(mysqli_num_rows($result_last_add)>0)
{
 $row_last_add=mysqli_fetch_array($result_last_add);
 $last_add_date=date("d-m-Y H:i",strtotime($row_last_add[0]));
 $last_add_by=$row_last_add[1];
 $last_sreport.= ' Last Added by <span style="color:#e44">'.ucfirst(strtolower($last_add_by)).'</span> on <span style="color:#e44">'.$last_add_date.'</span>';
}
$sql_last_search="SELECT log_timestamp, log_username FROM log_tb WHERE del=1 AND log_page='".$url_3."' AND log_operation='Update'  ORDER BY log_timestamp DESC LIMIT 0,1";

$result_last_search=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_last_search);
if(mysqli_num_rows($result_last_search)>0)
{
 $row_last_search=mysqli_fetch_array($result_last_search);
 $last_search_date=date("d-m-Y H:i",strtotime($row_last_search[0]));
 $last_search_by=$row_last_search[1];
 $last_sreport.= ' Last Updated by <span style="color:#e44">'.ucfirst(strtolower($last_search_by)).'</span> on <span style="color:#e44">'.$last_search_date.'</span>';
}
?>
 <div class="form-group " style=" text-align:right;padding-right:20px;">
    <?PHP echo $last_sreport ?>
     </div> 
       </div></div>                
           </div></div>  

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

       
    <div class="form-group ">
    <div class="col-sm-6">
<?PHP 

     $subject_details='<table width="100%" border="0" cellspacing="0" cellpadding="5" class="table table-bordered" id="mySampleTable">
    	  <tr bgcolor="#CCCCCC">
          <td width="10%" bgcolor="#CCCCCC" >S.No.</td>
          <td width="50%" height="30" bgcolor="#CCCCCC" >Source</td>
          <td width="20%" height="30" bgcolor="#CCCCCC" >Seats</td>
           </tr>';
    	   
    	  
    	  $sql_section="SELECT category_name,id FROM  master_setup  WHERE category=Quota  AND  del=1  ORDER BY d_order ASC";
       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
       if($result_section)
       {
       $count=0;
    	   while(($row_section=mysqli_fetch_array($result_section)))
    	   {

           $r_desg_name=$row_section[0];
           $r_id=$row_section[1];
           $r_desg_name=stripslashes($r_desg_name);

/*
      $sql_req="SELECT required_nos,id FROM  student_quota_required_master WHERE  del=1 AND d_id='$r_dept_id' AND design_id='$r_id' ";
    	  
       $result_req=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_req);
       $row_req=mysqli_fetch_array($result_req);
       $r_required_nos=$row_req[0];
        $r_req_id=$row_req[1];
*/

    		$subject_details.='<tr>
                  <td >'.($count+1).'</td>

        		  <td height="30"><input name="desg_name[]" type="hidden" class="form-control" id="desg_name[]" size="25" value="'.$r_id.'" />'.$r_desg_name.'
        		  <input name="req_id[]" type="hidden"  id="req_id[]" value="'.$r_req_id.'" />
        		  </td>
        <td height="30"><input name="required_nos[]" type="text" class="form-control" id="required_nos[]" size="5" placeholder="Enter No.of Vacancy" value="'.$r_required_nos.'" />
        		 </td>
        		   </tr>';

    		$count++;
    	   }
    	   }
     $subject_details.='</table>';

    echo $subject_details;
?>

                                          </div> 
             
</div>
								   <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Update">Save</button>
											  <input type="hidden" name="form_reset" value="<?PHP  echo date('His').rand(0000,1111);?>" />
                                          </div>
                                      </div>
<?PHP   ?>
                                  </form>
                              </div>
						  <?PHP    echo $report ?>
						   </div>
                      </section></div>    </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>
<?PHP    echo $basic_js_details_array['basic']; ?>
<script>
//////////////////////////Row Add//////////////////////////
function subject_addRow()
{
    var tbl = document.getElementById('mySampleTable');
    var lastRow = tbl.rows.length;

    var iteration = lastRow;
    var row = tbl.insertRow(lastRow);
    row.style.verticalAlign ='middle';
    row.style.height ='30px';

    var cellLeft = row.insertCell(0);
    var textNode = document.createTextNode(iteration);
    cellLeft.appendChild(textNode);

    var cellTwo = row.insertCell(1);
    var el = document.createElement('input');
    el.type = 'text';
    el.className = 'form-control';
    el.name = 'desg_name[]';
    el.id = 'desg_name[]';
    el.size = 25;
    cellTwo.appendChild(el);

    var cellThree = row.insertCell(2);
    var el = document.createElement('input');
    el.type = 'text';
    el.className = 'form-control';
    el.name = 'required_nos[]';
    el.id = 'required_nos[]';
    el.size = 5;
    cellThree.appendChild(el);
}

</script>
  </body>
</html>
