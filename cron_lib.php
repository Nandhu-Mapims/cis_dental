<?
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);
include('config.php'); 
$data = json_decode(file_get_contents('php://input'), true);
$fresult=0;
$addflag=0;
foreach($data as $row_key => $row_data)
{ 
$ptid = addslashes($row_data['Value'][0]['Value']);
$t_machine = addslashes($row_data['Value'][1]['Value']); 
$enroll_no = addslashes($row_data['Value'][2]['Value']);  
$e_machine = addslashes($row_data['Value'][3]['Value']);
$v_mode = addslashes($row_data['Value'][4]['Value']);
$punch_dt = addslashes($row_data['Value'][5]['Value']);	
$device_id = addslashes($row_data['Value'][6]['Value']);	
$sql_string=mysqli_query($GLOBALS["__CIS_MYSQLI"], "INSERT INTO library_attendance(flag, ptid, hhmm, tktno, in_out, sno, p_date ) VALUES ('$device_id', '$ptid', '$t_machine', '$enroll_no', '$e_machine', '$v_mode', '$punch_dt' )");
if($sql_string && $fresult!=2)
$fresult=1; 
else
$fresult=2; 
$addflag=1;
}

if($addflag==1 && $fresult==1)
{
date_default_timezone_set(ADMIN_TIME_ZONE);
$a_user_dt=date("Y-m-d H:i:s");
$a_user_ip=$_SERVER['REMOTE_ADDR'];
mysqli_query($GLOBALS["__CIS_MYSQLI"], "INSERT INTO log_tb(log_page, log_operation, log_status, log_description, log_timestamp, log_ipaddress) VALUES ('cron_library', 'Sync', 'Scuccess', '$fresult', '$a_user_dt', '$a_user_ip')");
}

if($fresult==1)
echo 'completed';
else
echo 'error';

?>
