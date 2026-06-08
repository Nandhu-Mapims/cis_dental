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
  $sql_query='UPDATE att_receipt_sign SET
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

    $staff_category_ref=$_POST['staff_category']; 
    $receipt_name_ref=$_POST['receipt_name']; 

     $r_receipt_id=$_POST['receipt_id'];
     $r_task_assign=$_POST['task_assign'];
     $r_receipt_message=$_POST['receipt_message']; 
     $r_task_row=$_POST['task_row'];
     $r_task_row_height=$_POST['task_row_height'];
 
     $p_sig_order=$_POST['sig_order'];
     $p_sig_name=$_POST['sig_name'];
     $p_sig_desig=$_POST['sig_desig'];
     $p_sig_row=$_POST['sig_row'];
     $p_sig_id=$_POST['sig_id'];


     $staff_category_ref=addslashes($staff_category_ref);
     $receipt_name_ref=addslashes($receipt_name_ref);
     $r_receipt_id=addslashes($r_receipt_id);
     $r_task_assign=addslashes($r_task_assign);
     $r_receipt_message=addslashes($r_receipt_message);
     $r_task_row=addslashes($r_task_row);
     $r_task_row_height=addslashes($r_task_row_height);
    

  if($staff_category_ref && $receipt_name_ref)
  {
  if($r_receipt_id && is_numeric($r_receipt_id))
  { 
      $sql_change="UPDATE att_receipt_setup SET
  job_category= '".$staff_category_ref."',
  receipt_type= '".$receipt_name_ref."',
  task_assign= '".$r_task_assign."',
  task_row= '".$r_task_row."',
  task_rheight= '".$r_task_row_height."',
  receipt_message= '".$r_receipt_message."',
  updated_by= '".$a_username."',
  updated_ip= '".$a_user_ip."',
  updated_dt = '".$a_user_dt."'
   WHERE del =1 AND id= '".$r_receipt_id."'";
  mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_change);

  $sql_change="UPDATE att_receipt_sign SET
  del=0, 
  updated_by= '".$a_username."',
  updated_ip= '".$a_user_ip."',
  updated_dt = '".$a_user_dt."'
   WHERE del =1 AND receipt_id= '".$r_receipt_id."'";
  mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_change);

  }
  else
  {
  $sql_query="INSERT INTO att_receipt_setup(job_category, receipt_type, task_assign, task_row, task_rheight, receipt_message, created_dt, created_ip, created_by) VALUES ('$staff_category_ref', '$receipt_name_ref', '$r_task_assign', '$r_task_row', '$r_task_row_height', '$r_receipt_message', '$a_user_dt', '$a_user_ip', '$a_username') ";
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
  if($result)
  {
  $sql_sel="SELECT id from att_receipt_setup WHERE job_category='$staff_category_ref' AND receipt_type='$receipt_name_ref' AND created_dt='$a_user_dt' AND created_ip='$a_user_ip' AND created_by='$a_username' AND del=1 ORDER BY created_dt DESC";
  $result_sel=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sel);
  $row_sel=mysqli_fetch_array($result_sel);
  $r_receipt_id=$row_sel[0];
  }

  }
 
  if($r_receipt_id && is_numeric($r_receipt_id))
  { 
    for($i=0;$i<sizeof($p_sig_name);$i++)
    {
      $p_sig_name[$i]=addslashes(trim($p_sig_name[$i]));
      $p_sig_desig[$i]=addslashes($p_sig_desig[$i]);
      $p_sig_order[$i]=addslashes($p_sig_order[$i]);
      $p_sig_id[$i]=addslashes($p_sig_id[$i]);
      $p_sig_row[$i]=addslashes($p_sig_row[$i]);

      if($p_sig_id[$i]=='' && ($p_sig_name[$i] || $p_sig_desig[$i]))
      {
        $sql_query="INSERT INTO att_receipt_sign(receipt_id, staff_name, staff_designation, staff_order, staff_row, created_dt, created_ip, created_by) VALUES ('$r_receipt_id', '$p_sig_name[$i]', '$p_sig_desig[$i]', '$p_sig_order[$i]', '$p_sig_row[$i]', '$a_user_dt', '$a_user_ip', '$a_username') ";
        $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
      }
      else if($p_sig_id[$i])
      {
        $sql_query='UPDATE att_receipt_sign SET
        staff_name= "'.$p_sig_name[$i].'",
        staff_designation= "'.$p_sig_desig[$i].'",
        staff_order= "'.$p_sig_order[$i].'",
        staff_row= "'.$p_sig_row[$i].'",
        del= "1",
        updated_by= "'.$a_username.'",
        updated_ip= "'.$a_user_ip.'",
        updated_dt = "'.$a_user_dt.'"
        where id ="'.$p_sig_id[$i].'"';
        $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
      }
    }
  }
  if($result)
  {
    $log_object=array($url_ref,'Update','Successful',$staff_category_ref,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
    insert_log($log_object);
    $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are Updated...</div>';
  }
  } 
  }
}
 
$staff_category_ref=$_POST['staff_category']; 
$receipt_name_ref=$_POST['receipt_name']; 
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
	<?PHP    echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down']; ?>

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
            <label for="search_category" class="control-label col-sm-2">Category<span class="text-danger" >*</span></label>
            <div class="col-sm-3">
              <select name="staff_category" id="staff_category" class="form-control" onchange="this.form.submit()">
              <option value="">--Select--</option> <?PHP 

              if(($staff_category_ref=='all'))
                echo '<option value="all" selected>All</option>';
              else
                echo '<option value="all">All</option>';

              $sql_c_academic="Select DISTINCT(B.id),B.category_name from staff_profile_tb AS A INNER JOIN edu_setup_tb AS B ON A.job_category = B.id where A.del=1  AND B.category='Category' ORDER BY A.job_category ASC ";
              $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
              while(($row_c_academic=mysqli_fetch_array($result_c_academic))!=false)
              {
                $ct_id=$row_c_academic[0];
                $category_name=$row_c_academic[1];
                if(($ct_id==$staff_category_ref))
                  echo '<option value="'.$ct_id.'"  selected>'.$category_name.'</option>';
                else
                  echo '<option value="'.$ct_id.'"  >'.$category_name.'</option>';
              }
              ?>
               </select>

            </div>
            </div>
			
			<div class="form-group ">
              <label for="receipt_name" class="control-label col-sm-2">Title<span class="text-danger" >*</span></label>
              <div class="col-sm-3">
                  <select name="receipt_name" type="text" class="form-control" id="receipt_name"    onchange="this.form.submit()" >
                      <option value="">--Select One--</option>
                      <?PHP 
 
             	      $receipt_array=array("attendance_statement" => "Attendance Statement", "leave_request" => "Pre Leave Request", "permission_request" => "Permission Request", "defaulter_request" => "Post Leave Request", "purchase_request" => "Purchase Request", "task_request" => "Task Request", "material_request" => "Material Request");
             	      
 
             	      $receipt_array=array( "material_request" => "Material Request");
             	      
                    foreach($receipt_array as $receipt_id => $receipt_label)
                    {
                      if(stripslashes($receipt_name_ref)==$receipt_id)
                      echo '<option value="'.$receipt_id.'" selected="selected" >'.$receipt_label.'</option>';
                      else
                      echo '<option value="'.$receipt_id.'" >'.$receipt_label.'</option>';

                    }
                   
					 

            ?>
                  </select>
              </div>
              
          </div>
		  

<?PHP  if($staff_category_ref || $receipt_name_ref){ 

  $sql_receipt=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM att_receipt_setup WHERE del=1  AND job_category ='$staff_category_ref'  AND receipt_type ='$receipt_name_ref' "));
  $r_id_ref=$sql_receipt['id'];
  $r_task_assign=$sql_receipt['task_assign'];
  $r_receipt_message=$sql_receipt['receipt_message'];
  $r_task_row=$sql_receipt['task_row'];
  $r_task_row_height=$sql_receipt['task_rheight'];
  
	
 
?>
<div class="form-group " >
  <label for="task_assign" class="control-label col-sm-2">Task</label>
  <div class="col-sm-1"><label><input name="task_assign" type="checkbox" id="task_assign" value="1" <?PHP echo ($r_task_assign==1?'checked':''); ?> /> Yes</label> 
   <input name="receipt_id" type="hidden" id="receipt_id"  value="<?PHP echo $r_id_ref ?>" /> 
 </div>
</div>

<div class="form-group " >
  <label for="task_row" class="control-label col-sm-2">No. Task per day</label>
  <div class="col-sm-1"><input name="task_row" type="text" class="form-control"  id="task_row" value="<?PHP echo ($r_task_row); ?>" />  
 </div>
</div>

<div class="form-group " >
  <label for="task_row_height" class="control-label col-sm-2">Task row height</label>
  <div class="col-sm-1"><input name="task_row_height" type="text" class="form-control"  id="task_row_height" value="<?PHP echo ($r_task_row_height); ?>" />  
 </div>
</div>

<div class="form-group ">
  <label for="receipt_message" class="control-label col-sm-2">Note Message</label>
  <div class="col-sm-5"><textarea name="receipt_message" class="form-control" id="receipt_message"><?PHP  echo stripslashes($r_receipt_message) ?></textarea> </div>
</div>


<div class="form-group ">
    <div class="col-sm-10">
     <?PHP 

     $subject_details='<table width="100%" border="0" cellspacing="0" cellpadding="5" class="table table-bordered" id="mySampleTable">
     <tr bgcolor="#CCCCCC">
     <td width="10%">Order</td>
     <td width="40%"> Name</td>
     <td width="40%"> Designation</td>
     <td width="10%"> Row</td>
     <td width="10%"></td>
     </tr>';
     $sql_section='SELECT * FROM  att_receipt_sign WHERE receipt_id="'.$r_id_ref.'" AND del=1 ORDER BY staff_order ASC';
      $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
      if((mysqli_num_rows($result_section))==0)
      {
      $subject_details.='<tr>
        <td><input name="sig_order[]" type="text" class="form-control" id="sig_order[]" maxlength="6" value="1" /></td>
        <td><input name="sig_name[]" type="text" class="form-control" id="sig_name[]" maxlength="155" /></td>
        <td><input name="sig_desig[]" type="text" class="form-control" id="sig_desig[]" maxlength="70" /></td>
        <td><select name="sig_row[]" class="form-control" id="sig_row[]"><option value="1">1st row</option><option value="2">2nd row</option><option value="3">3rd row</option></select></td>
        <td></td>
        </tr>';
      }
      else
      {
      $count=0;
      $format_array=array("1"=>"1st row", "2"=>"2nd row", "3"=>"3rd row");
        while(($row_section=mysqli_fetch_array($result_section))!=false)
        {
               $s_id=$row_section['id'];
               $staff_name=$row_section['staff_name'];
               $staff_designation=$row_section['staff_designation'];
               $staff_order=$row_section['staff_order'];
               $staff_row=$row_section['staff_row'];
               $staff_name=stripslashes($staff_name);
               $staff_designation=stripslashes($staff_designation);
               $sub_category=stripslashes($sub_category);

               $print_format_select='<select name="sig_row[]" class="form-control" id="sig_row[]">';
               foreach($format_array as $format_name => $format_label)
               {
                    if($staff_row==$format_name)
                    $print_format_select.='<option value="'.$format_name.'" selected >'.$format_label.'</option>';
                    else
                    $print_format_select.='<option value="'.$format_name.'" >'.$format_label.'</option>';
               }
               $print_format_select.='</select>';

          $subject_details.='<tr >
          <td  ><input name="sig_order[]" type="text" class="form-control" id="sig_order[]" size="10" maxlength="6" value="'.$staff_order.'" /></td>
              <td  ><input name="sig_name[]" type="text" class="form-control" id="sig_name[]" size="30" maxlength="155"  value="'.$staff_name.'" />
            <input name="sig_id[]" type="hidden" class="form-control" id="sig_id[]"  value="'.$s_id.'" /> </td>
            <td  ><input name="sig_desig[]" type="text" class="form-control" id="sig_desig[]" size="20" maxlength="70"  value="'.$staff_designation.'" />  </td>
            <td>'.$print_format_select.'</td>
                 <td><a class="btn btn-sm btn-danger padding_8" title="Trash" data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$s_id.'\'"><i class="icon-trash " ></i></a> </td>
            </tr>';
          $count++;
        }
        }
     $subject_details.='</table>';

     echo $subject_details;
     ?>

        </div>
                           <div class="col-sm-10 text-right">
           <input name="button3" type="button" class="btn btn-sm btn-info" onclick="subject_addRow()" value="+" />  </div>
           </div>

		  




								   <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Update">Save</button>
											  <input type="hidden" name="form_reset" value="<?PHP  echo date('His').rand(0000,1111);?>" />
                                          </div>
                                      </div>
<?PHP  } ?>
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
     var i=iteration-1;

     var cellTwo = row.insertCell(0);
     var el = document.createElement('input');
     el.type = 'text';
     el.className = 'form-control';
     el.name = 'sig_order[]';
     el.id = 'sig_order[]';
     el.value =iteration;
     cellTwo.appendChild(el);

     var cellTwo = row.insertCell(1);
     var el = document.createElement('input');
     el.type = 'text';
     el.className = 'form-control';
     el.name = 'sig_name[]';
     el.id = 'sig_name[]';
     cellTwo.appendChild(el);

     var cellTwo = row.insertCell(2);
     var el = document.createElement('input');
     el.type = 'text';
     el.className = 'form-control';
     el.name = 'sig_desig[]';
     el.id = 'sig_desig[]';
     cellTwo.appendChild(el);

     var cellTwo = row.insertCell(3);
     cellTwo.innerHTML='<select name="sig_row[]" class="form-control" id="sig_row[]"><option value="1">1st row</option><option value="2">2nd row</option><option value="3">3rd row</option></select>';

     var cellTwo = row.insertCell(4);
}
</script>
  </body>
</html>
