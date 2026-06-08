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
  $sql_query='UPDATE student_temp_tb SET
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
  $academic_year_ref=$_POST['ac_year'];
  $class_name_ref=$_POST['class_name_ref'];
  $cls_name=$_POST['cls_name'];
  $cls_sname=$_POST['cls_sname'];
  $cls_order=$_POST['cls_order'];
  $department_name=$_POST['department_name'];

  $id=$_POST['id'];
  $sec_name=$_POST['sec_name'];
  $sec_medium=$_POST['sec_medium'];
  $sec_order=$_POST['sec_order'];
  $cls_name=addslashes(trim($cls_name));
  $cls_sname=addslashes(trim($cls_sname));
  $department_name=addslashes(trim($department_name));
  $cls_order=addslashes(trim($cls_order));
  $class_name_ref=addslashes(trim($class_name_ref));
  $academic_year_ref=addslashes(trim($academic_year_ref));
  if($class_name_ref=='add_new')
  {
  $sql_query="INSERT INTO student_admission_master( name, s_name, department, academic_year, c_order ,  created_dt, created_ip, created_by) VALUES ('$cls_name', '$cls_sname', '$department_name', '$academic_year_ref', '$cls_order', '$a_user_dt', '$a_user_ip', '$a_username') ";
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
  if($result)
  {
  $sql_sel="SELECT id from student_admission_master WHERE name='$cls_name' AND academic_year='$academic_year_ref' AND created_dt='$a_user_dt' AND created_ip='$a_user_ip' AND created_by='$a_username' AND del=1 ORDER BY created_dt DESC";
  $result_sel=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sel);
  $row_sel=mysqli_fetch_array($result_sel);
  $class_name_ref=$row_sel[0];
  }
  }
  else if($class_name_ref && is_numeric($class_name_ref))
  {
  $sql_change="UPDATE student_admission_master SET
  name= '".$cls_name."',
  s_name= '".$cls_sname."',
  department= '".$department_name."',
  c_order= '".$cls_order."',
  updated_by= '".$a_username."',
  updated_ip= '".$a_user_ip."',
  updated_dt = '".$a_user_dt."'
   WHERE del =1 AND id= '".$class_name_ref."'";
  mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_change);

  $sql_change="UPDATE student_temp_tb SET
  del=0,
  updated_by= '".$a_username."',
  updated_ip= '".$a_user_ip."',
  updated_dt = '".$a_user_dt."'
   WHERE del =1 AND c_id= '".$class_name_ref."' ";
  mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_change);
  }

  $sec_name=$_POST['sec_name'];
  $sec_medium=$_POST['sec_medium'];
  $sec_order=$_POST['sec_order'];

  if($class_name_ref && is_numeric($class_name_ref))
  {
  for($i=0;$i<sizeof($sec_name);$i++)
  {
  $sec_name[$i]=addslashes(trim($sec_name[$i]));
  $sec_medium[$i]=addslashes($sec_medium[$i]);
  $sec_order[$i]=addslashes($sec_order[$i]);
  if($id[$i]=='')
  {
  $sql_query="INSERT INTO student_temp_tb(c_id , name, s_medium , c_order, created_dt, created_ip, created_by) VALUES ('$class_name_ref', '$sec_name[$i]', '$sec_medium[$i]', '$sec_order[$i]','$a_user_dt', '$a_user_ip', '$a_username') ";
  }
  else
  {
  $sql_query='UPDATE student_temp_tb SET
  name= "'.$sec_name[$i].'",
  s_medium= "'.$sec_medium[$i].'",
  c_order= "'.$sec_order[$i].'",
  del= "1",
  updated_by= "'.$a_username.'",
  updated_ip= "'.$a_user_ip.'",
  updated_dt = "'.$a_user_dt.'"
  where id ="'.$id[$i].'"';
  }
  $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
  }
  }
  if($result)
  {
  $log_object=array($url_ref,'Update','Successful',$cls_name,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
    $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are Updated...</div>';
  }
  }
}
if($class_name_ref==''){
$cls_name=$_POST['class_name_ref'];
$academic_year_ref=$_POST['ac_year'];
$cls_name=addslashes($cls_name);
$class_name_ref=$cls_name;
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
if($academic_year_ref=='')
{
     $sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
     $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
     $row_c_academic=mysqli_fetch_array($result_c_academic);
     $academic_year_ref=$row_c_academic['admission_aca_year'];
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
				<?php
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
                                      <div class="col-sm-12 student_container ">
            <div class="row ">
           <div class="col-sm-12">
        <div class="form">
        
<?PHP
$last_report='';
//created_dt, created_by,updated_dt,updated_by
$sql_last_created="SELECT created_dt, created_by FROM student_admission_master WHERE del=1 ORDER BY created_dt DESC LIMIT 0,1";
$result_last_created=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_last_created);
if(mysqli_num_rows($result_last_created)>0)
{
  $row_last_created=mysqli_fetch_array($result_last_created);
  $last_created_date=date("d-m-Y H:i",strtotime($row_last_created['created_dt']));
  $last_created_by=$row_last_created['created_by'];
  $last_report.= ' Last Added by <span style="color:#e44">'.ucfirst(strtolower($last_created_by)).'</span> on <span style="color:#e44">'.$last_created_date.'</span>';
}
    
$sql_last_update="SELECT updated_dt,updated_by FROM student_admission_master WHERE del=1 ORDER BY updated_dt DESC LIMIT 0,1";
$result_last_update=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_last_update);
if(mysqli_num_rows($result_last_update)>0)
{
  $row_last_update=mysqli_fetch_array($result_last_update);
  $last_updated_date=date("d-m-Y H:i",strtotime($row_last_update['updated_dt']));
   $last_updated_by=$row_last_update['updated_by'];
   $last_report.= ' Last Updated by <span style="color:#e44">'.ucfirst(strtolower($last_updated_by)).'</span> on <span style="color:#e44">'.$last_updated_date.'</span>';

}
 ?>
  <div class="form-group " style=" text-align:right;padding-right:20px;">
     <?PHP echo $last_report ?>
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
               <label for="ac_year" class="control-label col-sm-2">Counselling Year <span class="text-danger" >*</span></label>
               <div class="col-sm-2"><input name="ac_year" type="text" class="form-control" id="ac_year" size="5" value="<?PHP echo $academic_year_ref ?>" readonly/> </div>
            </div>

          <div class="form-group ">
              <label for="course_name" class="control-label col-sm-2">Class <span class="text-danger" >*</span></label>
              <div class="col-sm-3">
                  <select name="class_name_ref" type="text" class="form-control" id="class_name_ref"    onchange="this.form.submit()" >
                      <option value="">--Select Class--</option>
                      <?PHP 
            		$rcname=array();
                    $r_cls_id='';
             	   if($class_name_ref=="add_new")
             	   {
             		echo '<option value="add_new" selected="selected" >Add New</option>';
             		}
             		else
             		echo '<option value="add_new" >Add New</option>';

               $sql_section='SELECT * FROM student_admission_master WHERE  del=1 AND academic_year="'.$academic_year_ref.'"  ORDER BY id ASC';
               $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
               while(($row_section=mysqli_fetch_array($result_section))!=false)
            	   {
            	 	 	$cls_id=$row_section['id'];
            			$cls_name=$row_section['name'];

            			$cls_name=stripslashes($cls_name);

            		if(stripslashes($class_name_ref)==$cls_id)
            		{
                    $r_cls_id=$cls_id;
                    $rcname['name']=$row_section['name'];
                    $rcname['s_name']=$row_section['s_name'];
                    $rcname['department']=$row_section['department'];
                    $rcname['c_order']=$row_section['c_order'];
            		echo '<option value="'.$cls_id.'" selected="selected" >'.$cls_name.'</option>';
            		}
            		else
            		echo '<option value="'.$cls_id.'" >'.$cls_name.'</option>';
            	   }

            ?>
                  </select>
                  
              
              </div>
              
              <?PHP 

          if($r_cls_id || $class_name_ref=="add_new")
          {

          ?>
              <div class="col-sm-2"><input name="cls_name" placeholder="Quota Category" type="text" class="form-control" id="cls_name" size="70" value="<?PHP echo $rcname['name'] ?>" required/></div>
              <div class="col-sm-2"><input name="cls_sname" type="text" placeholder="Short Name" class="form-control" id="cls_sname" size="25" value="<?PHP echo $rcname['s_name'] ?>" /> </div>
          </div>

          
          
          <div class="form-group ">
          <label for="department_name_ref" class="control-label col-sm-2"> Speciality   </label>
          <div class="col-sm-3"> <select name="department_name" id="department_name" class="form-control">
          <option value="">--Select--</option>
          <?PHP 

          $sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  basic_setup_course_tb WHERE del!=0 ORDER BY c_order ASC');
          while(($row_section=mysqli_fetch_array($sql_section))!=false)
          {
          $s_id=$row_section['id'];
          $category_name=$row_section['degree_name'];
          $category_sname=$row_section['department_name'];
          if($s_id==$rcname['department'])
          echo "<option value='$s_id' selected>".stripslashes($category_name.'-'.$category_sname)."</option>";
          else
          echo "<option value='$s_id'>".stripslashes($category_name.'-'.$category_sname)."</option>";
          }

          $medium_str='';
          $medium_array=array();
          $sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  master_setup WHERE category="Medium"  AND del!=0 ORDER BY category_order ASC');
          while(($row_section=mysqli_fetch_array($sql_section))!=false)
          {
          $s_id=$row_section['id'];
          $category_name=$row_section['category_name']; 
          $medium_str.='<label><input name="sec_medium[0]" type="radio" value="'.$s_id.'" '.($medium_str==''?'checked':'').' /> '.stripslashes($category_name).' </label>';
          $medium_array[$s_id]= stripslashes($category_name);
          }


          ?>
          </select> </div>
          </div>

          <div class="form-group ">
              <label for="course_name" class="control-label col-sm-2"> Quota Seats <span class="text-danger" >*</span></label>
              <div class="col-sm-2"><input name="cls_order" type="text" class="form-control" id="cls_order" size="5" value="<?PHP echo $rcname['c_order'] ?>" /> </div>
          </div>


    <div class="form-group ">
    <div class="col-sm-8">
<?PHP 

     $subject_details='<table width="100%" border="0" cellspacing="0" cellpadding="5" class="table table-bordered" id="mySampleTable">
    	  <tr bgcolor="#CCCCCC">
          <td width="10%" bgcolor="#CCCCCC" >S. No.</td>
          <td width="30%" height="30" bgcolor="#CCCCCC" >Section</td>
          <td width="30%" height="30" bgcolor="#CCCCCC" >Medium</td>
          <td width="15%" height="30" bgcolor="#CCCCCC" > Order</td>
          <td width="15%" height="30" bgcolor="#CCCCCC" >Del</td>
              </tr>';
    	  $sql_section="SELECT * FROM  student_temp_tb WHERE  del=1 AND c_id='$r_cls_id' ORDER BY c_order ASC";
       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
       if((mysqli_num_rows($result_section))==0)
       { 
          $subject_details.='<tr>
            <td >1</td>
            <td height="30"><input name="sec_name[]" type="text" class="form-control" id="sec_name[]" size="25"  /></td>
            <td > '.$medium_str.' </td>
            <td ><input name="sec_order[]" type="text" class="form-control" id="sec_order[]" size="5" /></td>
            <td>&nbsp;</td>
            </tr>';
       }
       else
       {
           $count=0;
    	   while(($row_section=mysqli_fetch_array($result_section))!=false)
    	   { 
                $r_sec_name=$row_section['name'];
                $r_sec_order=$row_section['c_order'];
                $r_sec_medium=$row_section['s_medium '];
                $r_id=$row_section['id'];
                $r_sec_name=stripslashes($r_sec_name); 
                $medium_str1='';
                foreach($medium_array as $mid => $mname){
                    if($r_sec_medium=='')$r_sec_medium=$mid; 
                        $medium_str1.='<label><input name="sec_medium['.$count.']" type="radio" value="'.$mid.'" '.($mid==$r_sec_medium?'checked':'').' /> '.$mname.' </label>';
                } 
                $subject_details.='<tr>
                        <td >'.($count+1).' <input name="id[]" type="hidden"  id="id[]" value="'.$r_id.'" /> </td>
                        <td height="30"><input name="sec_name[]" type="text" class="form-control" id="sec_name[]" size="25" value="'.$r_sec_name.'"  /></td>
                        <td >'.$medium_str1.'</td> 
                        <td ><input name="sec_order[]" type="text" class="form-control" id="sec_order[]" size="5" value="'.$r_sec_order.'" />
                        <td><a class="btn btn-sm btn-danger padding_8" title="Trash"  data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$r_id.'\'"><i class="icon-trash " ></i></a> </td>
                    </tr>'; 
                $count++;
    	   }
    	}
     $subject_details.='</table>';

    echo $subject_details;
?>

                                          </div>
          <div class="col-sm-8 text-right">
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
  </section>
<span id="update_script">  </span>
<?PHP   echo $basic_js_details_array['basic']; ?>
<textarea id="medium_str_ref" style="display:none;"><?PHP echo str_replace("sec_medium[0]","sec_medium_0_",$medium_str); ?></textarea>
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
    var i=iteration-1;

    var cellLeft = row.insertCell(0);
    var textNode = document.createTextNode(iteration);
    cellLeft.appendChild(textNode);

    var cellTwo = row.insertCell(1);
    var el = document.createElement('input');
    el.type = 'text';
    el.className = 'form-control';
    el.name = 'sec_name[]';
    el.id = 'sec_name[]';
    el.size = 25;
    cellTwo.appendChild(el);

    var cellThree = row.insertCell(2);
    var medium_str=$("#medium_str_ref").val();
    medium_str=medium_str.replace(/sec_medium_0_/gi, "sec_medium["+i+"]"); 
    cellThree.innerHTML=medium_str;

    var cellThree = row.insertCell(3);
    var el = document.createElement('input');
    el.type = 'text';
    el.className = 'form-control';
    el.name = 'sec_order[]';
    el.id = 'sec_order[]';
    el.size = 5;
    cellThree.appendChild(el);

    var cellThree = row.insertCell(4);
} 
</script>
  </body>
</html>