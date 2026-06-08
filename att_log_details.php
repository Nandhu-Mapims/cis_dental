<?
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

$file = file_get_contents('assets/json/uploadconfig.json', true);
$output_config=(array) json_decode($file, true);
$attachment_config=array();
$attachment_config=$output_config['books_attachment'];
$attachment_config_label = join($attachment_config,", ");

$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?PHP  echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'].$basic_style_details_array['date_range']; ?>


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
				<?PHP 
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
			  else
			  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
			   ?>


                  <div class="col-lg-12">
				  <section class="panel">

                          <div class="panel-body">
						  <form method="post" enctype="multipart/form-data"  >
  <table width="100%" height="427" border="0" cellpadding="0" cellspacing="0" class="table">
  <tr  class="odd gradeX">
    <td width="21%" rowspan="2" valign="top" bgcolor="#F4F4F4"><table  class="table table-hover" width="200" border="0" cellspacing="0" cellpadding="4">
<tr >
    </tr>
      <tr  >
        <td nowrap>Search By</td>
        <td colspan="2">
          <?
          $r1=$r2='';
          if($_POST['report_type']=='Student')
          $r2=' checked ';
          else
          $r1=' checked ';
          ?>
        <input type="radio" name="report_type" value='Staff' <?PHP echo $r1 ?>> staff
        <input type="radio" name="report_type" value='Student' <?PHP echo $r2 ?>> student
      </td>
        </tr>
      <tr  >
        <td width="50">Page</td>
        <td width="150"><select name="page_name" class="form-control  input-sm" id="page_name">
          <option value="">--Select--</option>
          <?
	   $query_page= "SELECT DISTINCT(log_page) FROM  att_log_tb WHERE  del=1 ORDER BY log_page ASC";
	    $result_page = mysqli_query($GLOBALS["__CIS_MYSQLI"], $query_page);
		 while(($row_page = mysqli_fetch_array($result_page)) != false)
		{
		   $select_l_name=$row_page['log_page'];
		   $select_l_name=stripslashes($select_l_name);
		  if($select_l_name==$_POST['page_name'])
		   echo '<option value="'.$select_l_name.'" selected>'.call_page_title($select_l_name).'</option>';
		  else
		   echo '<option value="'.$select_l_name.'">'.call_page_title($select_l_name).'</option>';



		}
		?>
          </select>        </td>
        </tr>
      <tr >
        <td >User </td>
        <td>
<input name="user_name" type="text" class="form-control  input-sm" id="user_name" size="10" value="<?PHP if($_POST['user_name']) echo $_POST['user_name']; ?>" autocomplete="off" />
        </td>
        </tr>
      <tr >
        <td  >Date</td>
        <td  ><input name="from_date" type="text" class="form-control  input-sm daterange_picker" id="from_date" size="10" value="<?PHP if($_POST['from_date']) echo $_POST['from_date']; else echo date('d-m-Y').' to '.date('d-m-Y'); ?>" autocomplete="off" /> </td>
        </tr>
      <tr style="display:none;" >
        <td>OS</td>
        <td><input name="os_name" type="text" class="form-control  input-sm" id="os_name" value="<?PHP echo $_POST['os_name']; ?>" /></td>
        </tr>
      <tr>
        <td>Operation</td>
        <td><input name="operation" type="text" class="form-control  input-sm" id="operation" value="<?PHP echo $_POST['operation']; ?>" /></td>
        </tr>
      <tr>
        <td>Status</td>
        <td><input name="l_status" type="text" class="form-control  input-sm" id="l_status" value="<?PHP echo $_POST['l_status']; ?>" /></td>
        </tr>
      <tr>
        <td>Remarks</td>
        <td><input name="l_Remarks" type="text" class="form-control  input-sm" id="l_Remarks" value="<?PHP echo $_POST['l_Remarks']; ?>" /></td>
        </tr>
      <tr  class="odd gradeX">
        <td>IP</td>
        <td><input name="ip_address" type="text" class="form-control  input-sm" id="ip_address" value="<?PHP echo $_POST['ip_address']; ?>" /></td>
        </tr>
      <tr>
        <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
      <tr>
        <td>&nbsp;</td>
        <td align="right"><input name="Submit" type="submit" class="btn btn-info fbutton_add"  value="Search" /></td>
        </tr>
    </table></td>
    <td height="30" align="right" valign="top" style="padding-right:100px;"><span class="td_bg2">
    <input name="Submit2" type="button" class="btn btn-info fbutton_add"  id="Submit" onClick="callPrintContent('result_span_details','1','')" value="Print" />
    </span>
<?
        $att_header=array();
        $att_header[0]='Att. Log';
        callPrintHeader($att_header,'1');
 ?></td>
  </tr>
  <tr>
    <td width="79%" valign="top"><span id="result_span_details">
	<?
if($_SERVER['REQUEST_METHOD']=='POST' && $_POST['Submit']=='Search')
{
$page_name=$_POST['page_name'];
$user_name=$_POST['user_name'];
$from_date=$_POST['from_date'];
$os_name=$_POST['os_name'];
$ip_address=$_POST['ip_address'];
$operation=$_POST['operation'];
$l_status=$_POST['l_status'];
$l_Remarks=$_POST['l_Remarks'];



$user_id_list=array();
$user_id_list1=array();
$fby='';
$fby_str='';
if($_POST['report_type']=='Student')
{
$result_row=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id,register_no from student_profile_tb ORDER BY id DESC");
while(($sql_row=mysqli_fetch_array($result_row))!=false){
$user_id_list[$sql_row[1]]=$sql_row[0];
$user_id_list1[$sql_row[0]]=$sql_row[1];
$fby='Student';
$fby_str="AND (log_type = 'student') ";
}}
else{
$result_row=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT id,staff_id from staff_profile_tb ORDER BY id DESC");
while(($sql_row=mysqli_fetch_array($result_row))!=false){
$user_id_list[$sql_row[1]]=$sql_row[0];
$user_id_list1[$sql_row[0]]=$sql_row[1];
$fby='Staff';
$fby_str="AND (log_type = 'staff' OR log_type = '') ";
}}


$date_temp=explode(' to ',$from_date);
$from_date=$date_temp[0];
$to_date=$date_temp[1];

$search_label_details='<tr>
    <td  height="30" nowrap><strong>Filter By: </strong></td>
    <td   nowrap>'.$fby.'</td>
  ';


$user_name_details='';
if($user_name!='')
{
$user_name_list=explode(',',$user_name);
foreach($user_name_list as $uid)
{
  $uid=trim($uid);
  if($uid){
$user_name_details.="  log_username='".$user_id_list[$uid]."' OR";
}
}
if($user_name_details)
$user_name_details="AND ".substr($user_name_details,0,-2)." ";
$search_label_details.='
    <td  height="30" nowrap><strong>User: </strong></td>
    <td   nowrap>'.$user_name.'</td>';
}
else
$search_label_details.='
    <td  height="30" nowrap><strong>User: </strong></td>
    <td   nowrap>All Users</td>
  ';

$os_name_details='';
if($os_name!='')
{
$os_name_details="AND log_os LIKE '%".$os_name."%'";
$search_label_details.='
    <td  height="30" nowrap><strong>OS: </strong></td>
    <td  nowrap>'.$os_name.'</td>
  ';
}
$ip_address_details='';
if($ip_address!='')
{
$ip_address_details="AND log_ipaddress='".$ip_address."'";
$search_label_details.='
    <td height="30" nowrap><strong>IP Address: </strong></td>
    <td nowrap>'.$ip_address.'</td>
';
}
$operation_details='';
if($operation!='')
{
$operation_details="AND log_operation LIKE '%".$operation."%'";
$search_label_details.='
    <td height="30" nowrap><strong>Operation: </strong></td>
    <td  nowrap>'.$operation.'</td>
 ';
}
if($l_status!='')
{
$operation_details.="AND log_status LIKE '%".$l_status."%'";
$search_label_details.='
    <td height="30" nowrap><strong>Status: </strong></td>
    <td  nowrap>'.$l_status.'</td>
 ';
}
if($l_Remarks!='')
{
$operation_details.="AND log_description LIKE '%".$l_Remarks."%'";
$search_label_details.='
    <td height="30" nowrap><strong>Remarks: </strong></td>
    <td  nowrap>'.$l_Remarks.'</td>
 ';
}
if($page_name!='')
{
$page_name1=call_page_title($page_name);
$operation_details.="AND log_page LIKE '%".$page_name1."%'";
$search_label_details.='
    <td height="30" nowrap><strong>Page: </strong></td>
    <td  nowrap>'.$page_name1.'</td>
 ';
}


$date_details='';
if($from_date!='' && $to_date!='')
{
$search_label_details.='
    <td height="30" nowrap><strong>Date: </strong></td>
    <td nowrap>'.$from_date.' to '.$to_date.'</td>
  ';
$from_date=date('Y-m-d',strtotime($from_date));
$to_date=date('Y-m-d',strtotime($to_date));

$date_details="AND DATE(log_timestamp) >='".$from_date."' AND DATE(log_timestamp) <='".$to_date."'";
$to_date_details="AND DATE(log_timestamp) <='".$to_date."'";
}
else if($from_date!='' && $to_date=='')
{
$search_label_details.='
    <td height="30" nowrap><strong>Date: </strong></td>
    <td nowrap>'.$from_date.' till now</td>
  ';

$from_date=date('Y-m-d',strtotime($from_date));

$date_details="AND DATE(log_timestamp) >='".$from_date."'";
}
else if($to_date!='' && $from_date=='')
{
$search_label_details.='
    <td height="30" nowrap><strong>Date: </strong></td>
    <td nowrap> Up to'.$to_date.'</td>
';

$from_date=date('Y-m-d',strtotime($from_date));
$to_date=date('Y-m-d',strtotime($to_date));
$date_details="AND DATE(log_timestamp) <='".$to_date."'";
$to_date_details="AND DATE(log_timestamp) <='".$to_date."'";
}





$sql_select="SELECT * FROM  att_log_tb WHERE del=1   $user_name_details $os_name_details $ip_address_details $date_details $operation_details $fby_str AND log_username!='igrapix' ORDER BY log_timestamp ASC";

$counter=0;
$result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);


$overall_result='
<p class="text-danger hidden-print">'.(mysqli_num_rows($result_select)+0).' log found(s)...</p>
<table width="200" border="0" cellspacing="0" cellpadding="4" class="table" >
'.$search_label_details.'</tr>
</table>
<table width="750" border="0" cellspacing="0" cellpadding="4"  class="table">
  <tr>
    <td bgcolor="#EEEEEE" height="30" ><strong>Date & Time</strong></td>
    <td bgcolor="#EEEEEE" ><strong>User</strong></td>
    <td bgcolor="#EEEEEE" ><strong>Page</strong></td>
    <td bgcolor="#EEEEEE" ><strong>Operation</strong></td>
    <td bgcolor="#EEEEEE" ><strong>Satus</strong></td>
    <td bgcolor="#EEEEEE" ><strong>Remarks</strong></td>
    <td bgcolor="#EEEEEE" ><strong>IP</strong></td>
  </tr>';

while(($row_select=mysqli_fetch_array($result_select))!=false)
{
$log_id_ref=$row_select['id'];
$log_timestamp_ref=$row_select['log_timestamp'];
$log_username_ref=$row_select['log_username'];
$log_page_ref=$row_select['log_page'];
$log_operation_ref =$row_select['log_operation'];
$log_status_ref=$row_select['log_status'];
$log_description_ref=$row_select['log_description'];
$log_ipaddress_ref=$row_select['log_ipaddress'];
$log_os_ref=$row_select['log_os'];
$log_session_ref=$row_select['log_session'];

$process_device=GetBetween($log_os_ref,'(',')');
if($counter%2==1)
$bg_color=' bgcolor="#f4f4f4" ';
else
$bg_color=' bgcolor="#ffffff" ';

if(substr($log_description_ref,0,5)=='Array')
$log_description_ref="";


	$overall_result.='<tr '.$bg_color.'>
    <td valign="top">'.date('d-m-y h:i a',strtotime($log_timestamp_ref)).'</td>
    <td valign="top" nowrap>'.($user_id_list1[$log_username_ref]?$user_id_list1[$log_username_ref]:$log_username_ref).'</td>
    <td valign="top">'.call_page_title($log_page_ref).'</td>
    <td valign="top">'.stripslashes($log_operation_ref).'</td>
    <td valign="top">'.stripslashes($log_status_ref).'</td>
    <td valign="top" nowrap>'.$log_description_ref.'</td>
    <td valign="top">'.$log_ipaddress_ref.'</td>
  </tr>';
  $counter++;

}



$overall_result.='</table>';

echo $overall_result;

}



function GetBetween($content,$start,$end){
    $r = explode($start, $content);
    if (isset($r[1])){
        $r = explode($end, $r[1]);

        return $r[0];
    }
	else
    return $content;
}


function call_page_title($log_page)
{

$sql="SELECT * FROM basic_admin_menu_tb WHERE sub_menu_link='$log_page'  AND del=1";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
$rows=mysqli_fetch_array($result);
$main_menu_name=$rows['main_menu_name'];
$sub_menu_name=$rows['sub_menu_name'];
if(trim($main_menu_name) || trim($sub_menu_name))
$results=stripslashes($main_menu_name). ' - '.stripslashes($sub_menu_name);
else
$results=str_replace('.php','',$log_page);

return $results;
}

	?>
    </span></td>
  </tr>
</table>
</form>
						   </div>
                      </section></div>

				  </aside>

              </div>



          </section>
      </section>
      <!--main content end-->
  </section>

   <?PHP  echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'].$basic_js_details_array['date_range'].$basic_js_details_array['advance']; ?>
<script>
$('#from_date').daterangepicker(/*{
 format: 'MM-dd-yyyy',
  startDate: '<?PHP echo date('m-d-Y') ?>',
 endDate: '<?PHP echo date('m-d-Y') ?>',
 maxDate: '<?PHP echo date('m-d-Y') ?>'
 }*/);
function call_log_details()
{
var page_name=$('#page_name').val();
var user_name=$('#user_name').val();
var from_date=$('#from_date').val();
var to_date=$('#to_date').val();
var os_name=$('#os_name').val();
var ip_address=$('#ip_address').val();
var operation=$('#operation').val();
var url = "log_details_more.php?page_name="+escape(page_name)+"&user_name="+escape(user_name)+"&from_date="+from_date+"&to_date="+to_date+"&os_name="+escape(os_name)+"&ip_address="+escape(ip_address)+"&operation="+escape(operation)+"&flag=1";

$.ajax({
		type:"GET",
		url:url,
		cache:false,
		async: false,
		success:function(rsponse)
		{
			$('#result_span_details').html(rsponse);
		}
	});

}

function print_log_details()
{
var content=document.getElementById('result_span_details').innerHTML;
var pwin=window.open('','print_content',"scrollbars=yes");
      pwin.document.open();
      pwin.document.write('<html><link href="css/bootstrap.min.css" rel="stylesheet"><body onload="window.print()">'+content+'</body></html>');
 pwin.document.close();

setTimeout(function(){},10000);

 }

 </script>

  </body>
</html>
