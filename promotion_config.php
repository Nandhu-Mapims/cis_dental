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
  $sql_query='UPDATE cia_promotion_config SET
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

  $subject_count=$_POST['subject_count'];
  $exam_name=$_POST['exam_name'];
  $s_constrain=$_POST['s_constrain'];
  $move_to=$_POST['move_to'];
  $act_id=$_POST['c_id'];
  $exam_name=addslashes($exam_name);


  for($i=0;$i<sizeof($subject_count);$i++)
  {
  $subject_count[$i]=addslashes($subject_count[$i]);
  $move_to[$i]=addslashes($move_to[$i]);
  $act_id[$i]=addslashes($act_id[$i]);
  $s_constrain[$i]=addslashes($s_constrain[$i]);
  if($act_id[$i]=='')
  {

  $sql_query="INSERT INTO cia_promotion_config( exam_id, s_constrain, subject_count, move_to, created_dt, created_ip, created_by) VALUES ('$exam_name', '$s_constrain[$i]', '$subject_count[$i]', '$move_to[$i]',  '$a_user_dt', '$a_user_ip', '$a_username') ";
  }
  else
  {
  $sql_query='UPDATE cia_promotion_config SET
  exam_id= "'.$exam_name.'",
  s_constrain= "'.$s_constrain[$i].'",
  subject_count= "'.$subject_count[$i].'",
  move_to= "'.$move_to[$i].'",
  del= "1",
  updated_by= "'.$a_username.'",
  updated_ip= "'.$a_user_ip.'",
  updated_dt = "'.$a_user_dt.'"
  where id ="'.$act_id[$i].'"';
  }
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
          <label for="course_name" class="control-label col-sm-1">Exam <span class="text-danger" >*</span></label>
          <div class="col-sm-3">
          <select name="exam_name" id="exam_name" class="form-control" onchange="this.form.submit()" >
          <option value="">--Select--</option>
          <?

         $sql_dept="SELECT * FROM  cia_exam_name WHERE del=1  ORDER BY exam_order ASC";
         $result_dept=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_dept);
         while(($row_dept=mysqli_fetch_array($result_dept))!=false)
         {
         $r_e_name=$row_dept['exam_name'];
         $r_exam_month=$row_dept['exam_month'];
         $r_id=$row_dept['id'];
         $r_e_name=stripslashes($r_e_name).($r_exam_month?" ($r_exam_month)":'');
         if($_POST['exam_name']==$r_id)
         echo '<option value="'.$r_id.'" selected>'.$r_e_name.'</option>';
         else
         echo '<option value="'.$r_id.'">'.$r_e_name.'</option>';
         }

         ?>
          </select>
          </div>
          </div>
    <?
    $exam_name=$_POST['exam_name'];
    if($exam_name)
    {
    ?>
    <div class="form-group ">
    <div class="col-sm-8">
    <?
     $move_to_list=array(
          'pormote_next_year' => "Move to Next Year Regular/Break",
          'break_current_year' => "Move to Current Year Break",
          'additional_current_year' => "Move to Current Year Additional"
     );
     $move_to_list_details='';
     foreach($move_to_list as $mid => $mstr)
     {
     $move_to_list_details.='<option value="'.$mid.'">'.$mstr.'</option>';
     }
     $subject_details='<table width="100%" border="0" cellspacing="0" cellpadding="5" class="table table-bordered" id="mySampleTable">
      <tr bgcolor="#CCCCCC">
      <td width="5%" >#</td>
      <td width="40%" >Constrain</td>
      <td width="10%" > #Fail Subject</td>
      <td width="40%" > Move to</td>
      <td width="5%" > </td>
      </tr>';
     $sql_section='SELECT * FROM  cia_promotion_config WHERE exam_id="'.$exam_name.'"  AND del=1 ORDER BY subject_count ASC';
       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
       if((mysqli_num_rows($result_section))==0)
       {
       $subject_details.='<tr>
        <td>1</td>
        <td>
        <label><input type="radio" name="s_constrain[0]" value="less_than_equal" checked /> Less than equal  </label>
        <label> <input type="radio" name="s_constrain[0]" value="greater_than_equal" /> More than equal  </label>
        </td>
        <td><input name="subject_count[]" type="text" class="form-control" id="subject_count[]" maxlength="3" /></td>
        <td><select name="move_to[]" class="form-control" id="move_to[]">'.$move_to_list_details.'</select></td>
        <td></td>
        </tr>';
       }
       else
       {
       $count=0;
    	   while(($row_section=mysqli_fetch_array($result_section))!=false)
    	   {
    		     $s_id=$row_section['id'];
    			$subject_count=$row_section['subject_count'];
    			$move_to=$row_section['move_to'];
               $sconstrain=$row_section['s_constrain'];

    			$subject_count=stripslashes($subject_count);
    			$move_to=stripslashes($move_to);
               $move_to_str='';
               foreach($move_to_list as $mid => $mstr)
               {
               if($mid==$move_to)
               $move_to_str.='<option value="'.$mid.'" selected>'.$mstr.'</option>';
               else
               $move_to_str.='<option value="'.$mid.'">'.$mstr.'</option>';
               }
               $c1=$c2='';
               if($sconstrain=='greater_than_equal')
               $c2=' checked ';
               else
               $c1=' checked ';


    		$subject_details.='<tr>
           <td>'.($count+1).'</td>
           <td>
           <label><input type="radio" name="s_constrain['.$count.']" value="less_than_equal" '.$c1.' /> Less than equal  </label>
           <label> <input type="radio" name="s_constrain['.$count.']" value="greater_than_equal" '.$c2.' /> More than equal  </label>
           </td>
              <td  ><input name="subject_count[]" type="text" class="form-control" id="subject_count[]" maxlength="5"  value="'.$subject_count.'" />
    		  <input name="c_id[]" type="hidden" class="form-control" id="c_id[]"  value="'.$s_id.'" /> </td>
    		  <td  ><select name="move_to[]" class="form-control" id="move_to[]">'.$move_to_str.'</select></td>
         	  <td><a class="btn btn-sm btn-danger padding_8" title="Trash"  data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$s_id.'\'"><i class="icon-trash " ></i></a> </td>
    		  </tr>';
    		$count++;
    	   }
    	   }
     $subject_details.='</table>';

    echo $subject_details;
?>

                                          </div>

                                          </div>
                                                <div class="form-group" >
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
      <!--main content end-->
  </section>
<span id="update_script">  </span>


<textarea id="ename_text" style="display:none; width:10px; height:10x" cols="1" rows="1"><?PHP echo htmlentities($move_to_list_details,ENT_QUOTES); ?></textarea>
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
            cellTwo.innerHTML=iteration;


		  var cellTwo = row.insertCell(1);
            cellTwo.innerHTML='<label><input type="radio" name="s_constrain['+i+']" value="less_than_equal" checked /> Less than equal  </label> <label> <input type="radio" name="s_constrain['+i+']" value="greater_than_equal" /> More than equal  </label>';




		  var cellTwo = row.insertCell(2);
	    var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control';
            el.name = 'subject_count[]';
		  el.id = 'subject_count[]';
		  cellTwo.appendChild(el);

		  var cellTwo = row.insertCell(3);
            cellTwo.innerHTML='<select name="move_to[]" class="form-control" id="move_to[]">'+document.getElementById('ename_text').value+'</select>';

		  var cellTwo = row.insertCell(4);

 }

</script>
  </body>
</html>
