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
  $sql_query='UPDATE tv_access_tb SET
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
      $t_id=$_POST['t_id'];
      $t_order=$_POST['t_order'];
      $t_name=$_POST['t_name'];
      $t_ftime=$_POST['t_ftime'];
      $t_ttime=$_POST['t_ttime'];
      $t_active=$_POST['t_active'];
      $a_id=$_POST['a_id']; 
      $a_id=addslashes($a_id);
      if($a_id && is_numeric($a_id)){ 
          for($i=0;$i<sizeof($t_name);$i++)
          {
              $tv_id=addslashes($t_id[$i]);
              $tv_order=addslashes($t_order[$i]);
              $tv_name=addslashes($t_name[$i]);
              $tv_ftime=addslashes($t_ftime[$i]);
              $tv_ttime=addslashes($t_ttime[$i]);
              $tv_active=addslashes($t_active[$i]); 
              if($tv_id && is_numeric($tv_id))
              {  
                  $sql_query='UPDATE tv_access_tb SET
                  user_id= "'.$a_id.'",
                  widget_name= "'.$tv_name.'",
                  from_time= "'.$tv_ftime.'",
                  to_time= "'.$tv_ttime.'",
                  widget_order= "'.$tv_order.'", 
                  status= "'.$tv_active.'", 
                  del= "1",
                  updated_by= "'.$a_username.'",
                  updated_ip= "'.$a_user_ip.'",
                  updated_dt = "'.$a_user_dt.'"
                  where id ="'.$tv_id.'"';
                  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
              }
              else if($tv_name)
              { 
                  $sql_query="INSERT INTO tv_access_tb( user_id, widget_name, from_time, to_time, widget_order, status,  created_dt, created_ip, created_by) VALUES ('$a_id', '$tv_name', '$tv_ftime', '$tv_ttime', '$tv_order', '$tv_active', '$a_user_dt', '$a_user_ip', '$a_username') ";
                  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
              }
          }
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
              <label for="a_id" class="control-label col-sm-3">Select User <span class="text-danger" >*</span></label>
              <div class="col-sm-3">
                <select name="a_id"  id="a_id" class="form-control" onchange="this.form.submit()">
                <option value="">--Select One--</option>
                <?PHP 
                $sql_check='SELECT access_type FROM  web_account_setup WHERE member_id="'.$a_username.'"  AND del=1';
                $result_check=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_check);
                $row_check=mysqli_fetch_array($result_check);
                $hd_account=$row_check['access_type'];
                
                $user_id=$_POST['a_id']; 
                    
                if(strtolower($hd_account)=='global')
                $sql_academic='SELECT * FROM web_account_setup WHERE del=1  ORDER BY member_id ASC';
                else
              	  $sql_academic='SELECT * FROM web_account_setup WHERE del=1 AND access_type!="global"  ORDER BY member_id ASC';
              	  $result_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_academic);
              	  while(($row_academic=mysqli_fetch_array($result_academic))!=false)
              	  {
              	    $a_id=$row_academic['id'];
              	    $a_user_id=$row_academic['member_id'];
               	    $a_user=$row_academic['member_name'];
               	     
                            
                   if($a_id==$user_id)
              	  echo  '<option value="'.$a_id.'" selected>'.$a_user_id.' - '.$a_user.'</option>';
                  else
                 echo  '<option value="'.$a_id.'">'.$a_user_id.' - '.$a_user.'</option>';
              	  }
              	?>
              </select>
              </div>
          </div> 
         
    <?PHP 
    if($user_id)
    {
    ?>
    <div class="form-group ">
    <div class="col-sm-10">
    <?
        $dashboard_list=array(
				"staff_attendance" =>"Staff Attendance" ,
				"staff_details" => "Staff Details" ,
				"staff_current" => "Staff Current",
				"student_attendance" => "Student Attendance" ,
				"internship_attendance" => "Internship Attendance" ,
				"student_details" => "Student Details" , 
				"gents_hostel_attendance" => "Gents Hostel Attendance" ,
				"ladies_hostel_attendance" => "Ladies Hostel Attendance" ,
				"staff_birthday" => "Staff Birthday",
				"student_birthday" => "student Birthday",
				"announcement" => "Announcements",
				"fee_collection" => "Fee Collection",
				"log_details" => "Activty Report",
				"image_gallery" => "Image Gallery",
				"video_gallery" => "Video Gallery",
				"circulars" => "Circulars",
				"kiosk_activity" => "KIOSK Activity",
				"staff_prerequest" => "Staff Leave",
				"staff_prepermission" => "Staff Permission",
				"staff_defaulter" => "Staff Defaulter",
				"student_prerequest" => "Student Leave",
				"student_prepermission" => "Student Permission",
				"student_defaulter" => "Student Defulter",
				"student_certificate" => "Student Certificate",  
                "events" => "Events"
                );
        $daccess_str='';
        foreach($dashboard_list  as $did => $dlabel)
            $daccess_str.='<option value="'.$did.'">'.$dlabel.'</option>';
        
     $subject_details='<table width="100%" border="0" cellspacing="0" cellpadding="5" class="table table-bordered" id="mySampleTable">
      <tr bgcolor="#CCCCCC">
      <td width="15%" >Order</td>
      <td width="35%" > Widget </td>
      <td width="15%" > From Time</td>
      <td width="15%"  > To Time</td>  
      <td  width="10%" >Active</td>
      <td  width="10%" ></td>
      </tr>';
     $sql_section='SELECT * FROM  tv_access_tb WHERE user_id="'.$user_id.'"  AND del!=0 ORDER BY widget_order ASC';
       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
       if((mysqli_num_rows($result_section))==0)
       {
       $subject_details.='<tr>
        <td><input name="t_order[]" type="text" class="form-control" id="t_order[]" maxlength="6" value="1" /></td>
        <td><select name="t_name[]" class="form-control" id="t_name[]"><option value="">--Select--</option>'.$daccess_str.'</select></td>
        <td><input name="t_ftime[]" type="text" class="form-control" id="t_ftime[]" placeholder="HH:MM" value="00:00" maxlength="5" /></td>
        <td><input name="t_ttime[]" type="text" class="form-control" id="t_ttime[]" placeholder="HH:MM" value="23:59" maxlength="5" /></td>
        <td><input name="t_active[0]" type="checkbox" id="t_active[]" value="1" checked /></td>
        <td></td>
        </tr>';
       }
       else
       {
       $count=0;
    	   while(($row_section=mysqli_fetch_array($result_section))!=false)
    	   {
    		    $s_id=$row_section['id']; 
    			$widget_name=$row_section['widget_name'];
    			$from_time=$row_section['from_time'];
    			$to_time =$row_section['to_time'];
    			$widget_order =$row_section['widget_order'];
    			$status =$row_section['status']; 
     
    			$widget_name=stripslashes($widget_name);
    			$widget_order=stripslashes($widget_order);
    			$from_time=substr($from_time,0,-3);
    			$to_time=substr($to_time,0,-3);
    			$del_check='';
    			if($status==1)
    			$del_check=' checked="checked"';
               
               
                $daccess_str1='';
                foreach($dashboard_list  as $did => $dlabel){
                    
                    if($widget_name==$did)
                    $daccess_str1.='<option value="'.$did.'" selected>'.$dlabel.'</option>';
                    else
                    $daccess_str1.='<option value="'.$did.'">'.$dlabel.'</option>';
                }
                     
                $subject_details.='
                <tr>
                <td><input name="t_id[]" type="hidden"  value="'.$s_id.'" /><input name="t_order[]" type="text" class="form-control" id="t_order[]" maxlength="6" value="'.$widget_order.'" /></td>
                <td><select name="t_name[]" class="form-control" id="t_name[]"><option value="">--Select--</option>'.$daccess_str1.'</select></td>
                <td><input name="t_ftime[]" type="text" class="form-control" id="t_ftime[]" placeholder="HH:MM" maxlength="5" value="'.$from_time.'"/></td>
                <td><input name="t_ttime[]" type="text" class="form-control" id="t_ttime[]" placeholder="HH:MM" maxlength="5" value="'.$to_time.'"/></td>
                <td><input name="t_active['.$count.']" type="checkbox" id="t_active[]" value="1" '.$del_check.' /></td> 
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
											  <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111);?>" />
                                          </div>
                                      </div>
<?PHP } ?>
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



<textarea id="daccess_str" style="display:none; width:10px; height:10x" cols="1" rows="1"><?PHP echo htmlentities($daccess_str,ENT_QUOTES); ?></textarea> 
    
   <?PHP   echo $basic_js_details_array['basic']; ?>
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
		  cellTwo.innerHTML='<input name="t_order[]" type="text" class="form-control" id="t_order[]" maxlength="6" value="'+iteration+'" />';
         
          var daccess_str=$("#daccess_str").val();
		  var cellTwo = row.insertCell(1); 
		  cellTwo.innerHTML='<select name="t_name[]" class="form-control" id="t_name[]"><option value="">--Select--</option>'+daccess_str+'</select>';
          
		  var cellTwo = row.insertCell(2); 
		  cellTwo.innerHTML='<input name="t_ftime[]" type="text" class="form-control" id="t_ftime[]" placeholder="HH:MM" maxlength="5" value="00:00"  />';
          
		  var cellTwo = row.insertCell(3); 
		  cellTwo.innerHTML='<input name="t_ttime[]" type="text" class="form-control" id="t_ttime[]" placeholder="HH:MM" maxlength="5" value="23:59"  />';
          
		  var cellTwo = row.insertCell(4); 
		  cellTwo.innerHTML='<input name="t_active['+i+']" type="checkbox" id="t_active[]" value="1" checked />';
          
          var cellTwo = row.insertCell(5);

 }

</script>
  </body>
</html>
