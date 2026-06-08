<?
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
$a_username=$_SESSION['empusername_login'];
ini_set('memory_limit', '-1');
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

$d_flag=$_GET['flag'];
if($d_flag==1)
{
  $cat=$_REQUEST['cat'];
  $cdate=$_REQUEST['cdate'];
  $atype=$_REQUEST['ctype'];
  $carea=$_REQUEST['carea'];
  $atype=addslashes($atype);
  $carea=trim(addslashes($carea));
  $gender_array=array("M" => "Male", "F" => "Female") ;
  $ptype_array=array('N'=>'New','O' => 'Old');
  $f_search_string='';
  $f_report_title='<br><p>Date: <strong>'.date('d-m-Y',strtotime($cdate)).'</strong></p>';
  if($ptype_array[$cat])
  {
     $f_search_string.=" AND A.pat_type='$cat' ";
     $f_report_title.='<br><p>Type: <strong>'.$ptype_array[$cat].'</strong></p>';
  }
  if($gender_array[$atype])
  {
     $f_search_string.=" AND B.Patient_Sex='$atype' ";
     $f_report_title.='<br><p>Gender: <strong>'.$gender_array[$atype].'</strong></p>';
  }
  if($carea)
  {
     $f_search_string.=" AND B.Patient_Area='$carea' ";
     $f_report_title.='<br><p>Area: <strong>'.$carea.'</strong></p>';
  }


  if($cdate)
  {
    $cat_str='';



    $field_name_list_label="<br>
    <table cellpadding='3' cellspacing='0' class='table table-bordered'>
    <thead>
    <tr bgcolor='#CCCCCC'>
    <th width='50' nowrap height='30' align='left'>S.No.</th>
    <th width='50' nowrap height='30' align='left'>Patient ID</th>
    <th width='250' nowrap height='30' align='left'>Name</th>
    <th width='150' nowrap height='30' align='left'>Type</th>
    <th width='150' nowrap height='30' align='left'>Gender</th>
    <th width='150' nowrap height='30' align='left'>Age</th>
    <th width='150' nowrap height='30' align='left'>Time</th>
    <th width='150' nowrap height='30' align='left'>Area</th>
    </tr></thead><tbody>";

mysqli_query($GLOBALS["__CIS_MYSQLI"], "SET SQL_BIG_SELECTS=1");
   $sql_l=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.patient_ID, A.Date_Time, A.pat_type, B.Patient_Name, B.Patient_Sex, B.Patient_DOB, B.Patient_Area FROM patient_registration AS A INNER JOIN patient_master AS B ON A.Patient_ID=B.Patient_ID WHERE   DATE(A.Date_Time)='$cdate'  AND B.user_name!='99' $f_search_string ORDER BY A.Date_Time ASC");
    $counter=0;
if(mysqli_num_rows($sql_l)>0)
{
      while(($row_staff=mysqli_fetch_array($sql_l))!=false)
      {

            $patient_id=$row_staff[0];
            $register_date=$row_staff[1];
            $patient_type=$row_staff[2];
            $patient_name=$row_staff[3];
            $patient_gender=$row_staff[4];
            $patient_dob=$row_staff[5];
            $patient_area=$row_staff[6];

            $dob = date("Y-m-d",strtotime($patient_dob));
            $dobObject = new DateTime($dob);
            $nowObject = new DateTime($cdate);
            $diff = $dobObject->diff($nowObject);
            $a_year=$diff->y;


      $field_name_list_label.="<tr>
      <td nowrap valign='top'>".(++$counter)."</td>
      <td nowrap valign='top' >".stripslashes($patient_id)."&nbsp;</td>
      <td nowrap valign='top' >".stripslashes($patient_name)."&nbsp;</td>
      <td nowrap valign='top' >".stripslashes($ptype_array[$patient_type])."&nbsp;</td>
      <td nowrap valign='top' >".stripslashes($gender_array[$patient_gender])."&nbsp;</td>
      <td nowrap valign='top' >".stripslashes($a_year)."&nbsp;</td>
      <td nowrap valign='top' nowrap>".date('d-m-Y h:i a',strtotime($register_date))."&nbsp;</td>
      <td nowrap valign='top' >".stripslashes($patient_area)."&nbsp;</td>
      </tr>";
    }
}
    $field_name_list_label.="</tbody></table>";

  }
}




?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Patient Report</title>
<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
<link href="assets/simple-line-icons/css/simple-line-icons.css" rel="stylesheet" />
<link href="css/style.css" rel="stylesheet">
<link href="css/print_style.css" rel="stylesheet">
<style>
@media print {
thead { display: table-header-group;}
tfoot { display: table-footer-group; }
body {counter-reset:section;}
#print_page_no {	font-family: Arial, Helvetica, sans-serif;	font-size: 14px;	color: #333333;	margin: 0px;	padding: 0px;}
#print_page_no:after{counter-increment:section;content: "Page: " counter(section);}
}
</style>
</head>
<body   style="padding-left:50px;">
<div style="width:850px; margin:20px 10px 20px 30px;">
<?
echo '<h3>Patient Report</h3>';
 echo stripslashes($f_report_title) ?>
  <?

 echo $field_name_list_label; ?>
</div>
</body>
</html>
