<?
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);
include('config.php');
$att_id=$_REQUEST['id'];
$attendance=$_REQUEST['patient'];
$fresult=0;
if($att_id==md5(APDCHINITIAL_SERVERHANDSHAKE))
{ 
foreach($attendance as $rowid => $row )
{
$patient_row=$row['patient'];
$register_row=$row['register'];
$t_Patient_ID=addslashes($patient_row["Patient_ID"]);
$t_Patient_Name=addslashes($patient_row["Patient_Name"]);
$t_Patient_Sex=addslashes($patient_row["Patient_Sex"]);
$t_Patient_DOB=addslashes($patient_row["Patient_DOB"]);
$t_Patient_DOR=addslashes($patient_row["Patient_DOR"]);
$t_Patient_Occu=addslashes($patient_row["Patient_Occu"]);
$t_Patient_Door_No=addslashes($patient_row["Patient_Door_No"]);
$t_Patient_Street=addslashes($patient_row["Patient_Street"]);
$t_Patient_Area=addslashes($patient_row["Patient_Area"]);
$t_Patient_Town=addslashes($patient_row["Patient_Town"]);
$t_Patient_District=addslashes($patient_row["Patient_District"]);
$t_Patient_State=addslashes($patient_row["Patient_State"]);
$t_Patient_Country=addslashes($patient_row["Patient_Country"]);
$t_Patient_Pin=addslashes($patient_row["Patient_Pin"]);
$t_Patient_Phone=addslashes($patient_row["Patient_Phone"]);
$t_Patient_Blood_Group=addslashes($patient_row["Patient_Blood_Group"]);
$t_Patient_Allergy=addslashes($patient_row["Patient_Allergy"]);
$t_Patient_Desc=addslashes($patient_row["Patient_Desc"]);
$t_Patient_ward=addslashes($patient_row["Patient_ward"]);
$t_Patient_Guard_Name=addslashes($patient_row["Patient_Guard_Name"]);
$t_old_patient_id=addslashes($patient_row["old_patient_id"]);
$t_Patient_Group=addslashes($patient_row["Patient_Group"]);
$t_user_name=addslashes($patient_row["user_name"]);
$t_BreaksIndia=addslashes($patient_row["BreaksIndia"]);

if(mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT Patient_ID FROM patient_master WHERE Patient_ID='$t_Patient_ID'"))==0)
{
mysqli_query($GLOBALS["__CIS_MYSQLI"], "INSERT INTO patient_master(Patient_ID, Patient_Name, Patient_Sex, Patient_DOB, Patient_DOR, Patient_Occu, Patient_Door_No, Patient_Street, Patient_Area, Patient_Town, Patient_District, Patient_State, Patient_Country, Patient_Pin, Patient_Phone, Patient_Blood_Group, Patient_Allergy, Patient_Desc, Patient_ward, Patient_Guard_Name, old_patient_id, Patient_Group, user_name, BreaksIndia) VALUES ('$t_Patient_ID', '$t_Patient_Name', '$t_Patient_Sex', '$t_Patient_DOB', '$t_Patient_DOR', '$t_Patient_Occu', '$t_Patient_Door_No', '$t_Patient_Street', '$t_Patient_Area', '$t_Patient_Town', '$t_Patient_District', '$t_Patient_State', '$t_Patient_Country', '$t_Patient_Pin', '$t_Patient_Phone', '$t_Patient_Blood_Group', '$t_Patient_Allergy', '$t_Patient_Desc', '$t_Patient_ward', '$t_Patient_Guard_Name', '$t_old_patient_id', '$t_Patient_Group', '$t_user_name', '$t_BreaksIndia' )");
}


$r_registration_ID=addslashes($register_row["registration_ID"]);
$r_reg_no=addslashes($register_row["reg_no"]);
$r_patient_ID=addslashes($register_row["patient_ID"]);
$r_Date_Time=addslashes($register_row["Date_Time"]);
$r_pat_type=addslashes($register_row["pat_type"]);
$r_ward_id=addslashes($register_row["ward_id"]);
$r_reg_stat=addslashes($register_row["reg_stat"]);
$r_u_id=addslashes($register_row["u_id"]);

if(mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT registration_ID FROM patient_registration WHERE registration_ID='$r_registration_ID'"))==0)
{
$sql_string="INSERT INTO patient_registration(registration_ID, reg_no, patient_ID, Date_Time, pat_type, ward_id, reg_stat, u_id) VALUES ('$r_registration_ID', '$r_reg_no', '$r_patient_ID', '$r_Date_Time', '$r_pat_type', '$r_ward_id', '$r_reg_stat', '$r_u_id')";
if(mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_string) && $fresult!=2)
$fresult=1;
else
$fresult=2;
}
else if($fresult!=2)
$fresult=1;

 
}
}
if($fresult==1){
date_default_timezone_set(ADMIN_TIME_ZONE);
$a_user_dt=date("Y-m-d H:i:s");
$a_user_ip=$_SERVER['REMOTE_ADDR'];
mysqli_query($GLOBALS["__CIS_MYSQLI"], "INSERT INTO log_tb(log_page, log_operation, log_status, log_description, log_timestamp, log_ipaddress) VALUES ('cron patient', 'Sync', 'Scuccess', '$fresult', '$a_user_dt', '$a_user_ip')");
}
echo $fresult;

?>
