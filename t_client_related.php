<?PHP 
include('config.php');

  $short_name = $_GET[short_name];

/**********************************************************************************************/



   // Retrieve data from table where row that match this name and email
$sql1="SELECT * FROM t_client_master WHERE client_id ='$short_name' and del = 1";

$result1=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql1);

// If successfully queried
if($result1){

// Count how many row has this name and email
$count=mysqli_num_rows($result1);

// if  not found this name and email in our database, then it will insert
if($count == 0){
 $report = "<span  style='color:#009900' >That Client Id is available</span>";

}else
{
   $report = "<span style='color:#FF0000'>That Client Id is not available</span>";
}
}
   /**************************************************************************************************/

$what = $report;

echo "$what";

?>
