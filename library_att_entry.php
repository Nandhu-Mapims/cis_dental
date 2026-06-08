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
$reg_no=$_POST['reg_no'];
$intime=$_POST['intime'];
$iid=$_POST['iid'];
$outtime=$_POST['outtime'];
$oid=$_POST['oid'];
$att_date=$_POST['att_date'];

 $att_date=date('Y-m-d',strtotime( $att_date));

$sql_change="UPDATE library_image_att_tb SET
del=0,
updated_by= '".$a_username."',
updated_ip= '".$a_user_ip."',
updated_dt = '".$a_user_dt."'
 WHERE del =1 AND DATE(entry_date_time)='$att_date' AND  AND manual_entry='1'";
mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_change);


for($i=0;$i<sizeof($intime);$i++)
{
if($intime[$i]!='')
{
$intime[$i]=$att_date.' '.$intime[$i].':00';
}
if($outtime[$i]!='')
{
$outtime[$i]=$att_date.' '.$outtime[$i].':00';
}
if($intime[$i]!='')
{
if($iid[$i]=='')
{
$sql_query="INSERT INTO library_image_att_tb(s_id , entry_date_time, entry_in_out, manual_entry, created_dt, created_ip, created_by) VALUES ('$reg_no[$i]','$intime[$i]','In','1', '$a_user_dt', '$a_user_ip', '$a_username') ";

}
else
{
$sql_query='UPDATE library_image_att_tb SET
s_id= "'.$reg_no[$i].'",
entry_date_time= "'.$intime[$i].'",
del= "1",
updated_by= "'.$a_username.'",
updated_ip= "'.$a_user_ip.'",
updated_dt = "'.$a_user_dt.'"
where id ="'.$iid[$i].'"';

}

$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
}

if($outtime[$i]!='')
{
if($oid[$i]=='')
{
$sql_query="INSERT INTO library_image_att_tb(s_id , entry_date_time, entry_in_out, manual_entry, created_dt, created_ip, created_by) VALUES ('$reg_no[$i]','$outtime[$i]','Out','1', '$a_user_dt', '$a_user_ip', '$a_username') ";
}
else
{
$sql_query='UPDATE library_image_att_tb SET
s_id= "'.$reg_no[$i].'",
entry_date_time= "'.$outtime[$i].'",
del= "1",
updated_by= "'.$a_username.'",
updated_ip= "'.$a_user_ip.'",
updated_dt = "'.$a_user_dt.'"
where id ="'.$oid[$i].'"';

}
 
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
}



}
if($result)
{
  $report='<div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
  ///////////////Update Log////////////////
  $log_object=array($url_ref,'Update','Successful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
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

 $att_date=$_POST['att_date'];
 if($att_date)
 $att_date=date('d-m-Y',strtotime($att_date));
 else
 $att_date=date('d-m-Y');

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	
<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker']; ?>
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
            
 <label for="s_date" class="control-label col-sm-1">Date<span class="text-danger" >*</span></label>
    <div class="col-sm-2"><input name="att_date" type="text" class="form-control calendar" id="att_date" size="15" value="<?PHP echo $att_date ?>" maxlength="10"  onchange="this.form.submit()"/></div>
</div>
    <div class="form-group ">
    <div class="col-sm-8">
<?
 $att_date=date('Y-m-d',strtotime( $att_date));

     $subject_details='<table width="100%" border="0" cellspacing="0" cellpadding="5" class="table table-bordered" id="mySampleTable">
    	  <tr bgcolor="#CCCCCC">
		  <td width="10%" nowrap="nowrap" >SNo.</td>
          <td width="20%" nowrap="nowrap" >Reg No. / Emp ID </td>
          <td width="30%" nowrap="nowrap" >In Time(24:00 Hrs)</td>
          <td width="30%" nowrap="nowrap" >Out Time(24:00 Hrs)</td>
           
              </tr>';
   $sql_select="SELECT * FROM library_image_att_tb  where  del =1 AND DATE(entry_date_time)='$att_date'  AND entry_in_out='In' AND manual_entry='1' ORDER BY entry_date_time ASC";

$result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
if(mysqli_num_rows($result_select)==0)
{
$count=1;
      

          $subject_details.='<tr>
          <td >1</td>
		  <td height="30"><input name="reg_no[]" type="text" class="form-control" id="reg_no[]"   maxlength="10" /></td>
		  <td height="30"><input name="intime[]" type="text" class="dtime form-control" id="intime[]" placeholder="HH:MM"  onchange="validateInTime(0)"  maxlength="5" /></td>
		  <td height="30"><input name="outtime[]" type="text" class="dtime form-control" id="outtime[]"  placeholder="HH:MM"  onchange="validateOutTime(0)"  maxlength="5"  /></td>
          </tr>';
       }
       else
       {
       $count=0;
    	   while(($row_select=mysqli_fetch_array($result_select))!=false)
    	   {
$ref_i_id=$row_select['id'];
$ref_reg_no=$row_select['s_id'];
$ref_in_date_time=$row_select['entry_date_time'];
$ref_entry_in=$row_select['entry_in_out'];

$sql_select1="SELECT * FROM library_image_att_tb  where  del =1 AND DATE(entry_date_time)='$att_date'  AND entry_date_time>='$ref_in_date_time' AND id!='$ref_i_id' AND entry_in_out='Out' AND s_id ='$ref_reg_no' AND manual_entry='1' ORDER BY entry_date_time ASC";
  
$result_select1=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select1);
$row_select1=mysqli_fetch_array($result_select1);
$ref_o_id=$row_select1['id'];
$ref_out_date_time=$row_select1['entry_date_time'];

if($ref_in_date_time!='' && $ref_in_date_time!='0000-00-00 00:00:00')
$ref_in_date_time=date('H:i',strtotime($ref_in_date_time));
else
$ref_in_date_time='';

if($ref_out_date_time!='' && $ref_out_date_time!='0000-00-00 00:00:00')
$ref_out_date_time=date('H:i',strtotime($ref_out_date_time));
else
$ref_out_date_time='';

		$subject_details.=' <tr>
		   <td >'.($count+1).'</td>
		   <td height="30"><input name="reg_no[]" type="text" class="form-control" id="reg_no[]" value="'.stripslashes($ref_reg_no).'" /></td>
            <td height="30"><input name="intime[]" type="text" class="dtime form-control" id="intime[]"  placeholder="HH:MM"  onchange="validateInTime('.($count-1).')"  value="'.stripslashes($ref_in_date_time).'"  maxlength="5" />
		  <input name="iid[]" type="hidden" class="input" id="iid[]" value="'.stripslashes($ref_i_id).'" /></td>
			 <td><input name="outtime[]" type="text" class="dtime form-control" id="outtime[]"  maxlength="5"  placeholder="HH:MM"  onchange="validateOutTime('.($count-1).')"   value="'.stripslashes($ref_out_date_time).'"  />
		  <input name="oid[]" type="hidden" class="input" id="oid[]" value="'.stripslashes($ref_o_id).'" /> </td>
          </tr>';
    
    		$count++;
    	   }
    	   }
     $subject_details.='</table>';

    echo $subject_details;
?>

                                          </div>
                                     
                                                             <div class="col-sm-8 text-right">
   <input name="button3" type="button" class="btn btn-sm btn-info" onclick="addRow()" value="+" />
        <input name="button32" type="button" class="btn btn-sm btn-info" onclick="removeRow()" value="-" /></div>
</div>
								   <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Update">Save</button>
											  <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111);?>" />
                                          </div>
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



   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['date_picker']; ?>
   <script>call_date()</script>
<script>
$(document).ready(function() {
 $('#att_date').datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 1, startView: 0   });
});
$(function() {
		$( "#att_date" ).datepicker({
			yearRange: "c-3:c+3",
			changeMonth: true,
			changeYear: true,
			numberOfMonths: 1
		});

	});


function call_date()
{
$('.picktime').timepicker(
			{
			'step': '1',
			'minTime': '01:00',
			'maxTime': '12:00',
			'timeFormat': 'H:i',
			}
		);

		$('.picktime').on('changeTime', function() {
			$('#mySpan').text($(this).val());
		});
}
//////////////////////////Row Add//////////////////////////
function addRow()
     {


	      var tbl = document.getElementById('mySampleTable');
          var lastRow = tbl.rows.length;


          var iteration = lastRow;
          var row = tbl.insertRow(lastRow);
		  if(iteration%2==0)
		  row.style.backgroundColor ='#F0F0F0';
		  else
		  row.style.backgroundColor ='#FFFFFF';

		  row.style.verticalAlign ='middle';
		   row.style.height ='30px';

       	  var cellLeft = row.insertCell(0);
		  var textNode = document.createTextNode(iteration);
		  cellLeft.appendChild(textNode);

		  var cellTwo = row.insertCell(1);
          var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control';
          el.name = 'reg_no[]';
		  el.id = 'reg_no[]';
		   el.maxLength=10;
		  el.size = 15;

          cellTwo.appendChild(el);

		   var cellTwo = row.insertCell(2);
          var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'dtime form-control';
          el.name = 'intime[]';
		  el.id = 'intime[]';
		  el.placeholder="HH:MM";
		  el.maxLength=5;
		  el.onchange =  function () {validateInTime((iteration-1));};
		  el.size = 10;

          cellTwo.appendChild(el);

		  var cellTwo = row.insertCell(3);
          var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'dtime form-control';
          el.name = 'outtime[]';
		  el.id = 'outtime[]';
		  el.placeholder="HH:MM";
		  el.maxLength=5;
		  el.onchange =  function () {validateOutTime((iteration-1));};
		  el.size = 10;

          cellTwo.appendChild(el);
		   call_date();
     }

     function removeRow()
     {

          // grab the element again!
          var tbl = document.getElementById('mySampleTable');
          // grab the length!
          var lastRow = tbl.rows.length;
          // delete the last row if there is more than one row!
          if (lastRow > 2) tbl.deleteRow(lastRow - 1);
     }
</script>

  </body>
</html>
