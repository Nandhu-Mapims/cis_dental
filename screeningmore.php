<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php'); 
$edit_row_id=$_REQUEST['id']; 
$flag=$_REQUEST['flag'];
$bs_to_url=ADMIN_PATH;

$str1=$bs_site_url.'/resume_screening.php';
$str2=$_SERVER["HTTP_REFERER"];
$str1=str_replace('https://www.','',$str1);
$str1=str_replace('https://','',$str1);
$str2=str_replace('https://www.','',$str2);
$str2=str_replace('https://','',$str2);

if(is_numeric($edit_row_id) && $edit_row_id && $str1==$str2)
{ 
$sql_section='SELECT * FROM  resumes_tb WHERE (del=1 OR del=2) AND id="'.$edit_row_id.'" ';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
if(mysqli_num_rows($result_section)>0)
{
 
$rows=mysqli_fetch_array($result_section); 
$job_ref_no = $rows['job_ref_no']; 
$title= $rows['title'];
$first_name= $rows['first_name'];
$last_name= $rows['last_name'];
$email_id= $rows['email_id'];
$c_username= $rows['username'];
$c_password= $rows['password'];
$name=$title." ".$first_name." ".$last_name;
  


$bs_to_title=stripslashes($bs_to_title); 

if($c_username=='' || $c_password=='')
{
$sql_user='SELECT username FROM  resumes_tb WHERE username!="" ORDER BY username DESC';
$result_user=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_user);
$row_user=mysqli_fetch_array($result_user);
$username=$row_user[0];
if($username=='')
$username='1876285';
else
{
$username++;
}
$c_username=$username;
$c_password=generate_password( 6 );
$password=trim(encrypt($c_password));

mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE resumes_tb SET 
	username= "'.$c_username.'",
	password= "'.$password.'",
	w_select= "1", 	
	dtupdated= "'.$a_user_dt.'" 
	where id = "'.$edit_row_id.'"');		
}
else
{
$c_password=trim(decrypt($c_password));
} 
$url='https://www.apdch.edu.in/written/';
//$email_temp=explode('@',$email_id);
//if (checkdnsrr($email_temp[1],"MX"))
if ($email_id!="")

{

$bs_to_title =ADMIN_TITLE;
$bs_to_email =ADMIN_EMAIL; 

$to = $email_id; 
$subject=$bs_to_title." | ".$job_ref_no." | Online written test";  
$subject = html_entity_decode($subject, ENT_NOQUOTES, 'UTF-8');
$from=$bs_to_title." <".$bs_to_email.">";
$message ="<html>
<head>
<style>
.company_ref {
	color:#000;
	font-family:Verdana, Arial, Helvetica, sans-serif;
	font-size: 11px;
	background-color: #fff;	
	padding-right: 8px;
	padding-left: 15px;
	padding-top: 5px;
	padding-bottom: 5px;
}

</style>
</head>
<body><table width='550' border='0'  >
  <tr>
    <td height='242' class='company_ref'>Hi ".$name." , <br> 
	<blockquote>
     		You are selected for the written test (".$job_ref_no."). Your login details are as follow
<br><br>
Username: ".$username."<br>
Password: ".$c_password."<br>
Please visit below url for written test:<br>
<a href='".$url."' >".$url."</a> <br><br>

 <strong>If the above link doesn't work, try the following:</strong><p>
	>> Mozilla Users- Right click on the link. Select 'Copy link location' & paste the URL in the address bar.</p><p>
	</p> </blockquote>
<br>
<br> 
	 
    </td>
  </tr>
</table></body></html>";

$mime_boundary="==Multipart_Boundary_x".md5(date('r', time()))."x";
$headers  = 'MIME-Version: 1.0' . "\r\n"; 
$headers .= "Content-Type: multipart/relative; boundary=\"{$mime_boundary}\"\r\n"; 
$headers .= 'From: ' .$from. "\r\n";
$headers .= 'Sensitivity: Personal'. "\r\n"; 
$headers .= 'Date: ' . date('r', $_SERVER['REQUEST_TIME']) . "\r\n";
$headers .= 'Message-ID: <' . $_SERVER['REQUEST_TIME'] . md5($_SERVER['REQUEST_TIME']) . '@' . $_SERVER['SERVER_NAME'] . '>' . "\r\n";
$headers .= 'X-Originating-IP: ' . $_SERVER['SERVER_ADDR']. "\r\n";
$emailMessage = "--{$mime_boundary}\r\n" ;
$emailMessage.= 'Content-type: text/html; charset=utf-8' . "\r\n";
$emailMessage.= 'Content-Transfer-Encoding: 7bit' . "\r\n";
$emailMessage.= 'Content-Disposition: inline' . "\r\n" . $message . "\r\n--{$mime_boundary}\r\n" ;
$mailSent =  mail($to, $subject, $emailMessage, $headers, "-f".$bs_to_email); 

}
echo 1;
}
else
echo 0;
}
else
echo 0;

function generate_password( $length = 6 ) {
$chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()-=+;:?";
$password = substr( str_shuffle( $chars ), 0, $length );
return $password;
}
function encrypt($data_input){ 
    $key = "igrapixkey1";
    $td = mcrypt_module_open('cast-256', '', 'ecb', '');
    $iv = mcrypt_create_iv (mcrypt_enc_get_iv_size($td), MCRYPT_RAND);
    mcrypt_generic_init($td, $key, $iv);
    $encrypted_data = mcrypt_generic($td, $data_input);
    mcrypt_generic_deinit($td);
    mcrypt_module_close($td);
    $encoded_64=base64_encode($encrypted_data);
    return $encoded_64;
} 
function decrypt($encoded_64){
    $decoded_64=base64_decode($encoded_64);
    $key = "igrapixkey1";// same as you used to encrypt
    $td = mcrypt_module_open('cast-256', '', 'ecb', '');
    $iv = mcrypt_create_iv (mcrypt_enc_get_iv_size($td), MCRYPT_RAND);
    mcrypt_generic_init($td, $key, $iv);
    $decrypted_data = mdecrypt_generic($td, $decoded_64);
    mcrypt_generic_deinit($td);
    mcrypt_module_close($td);
    return $decrypted_data;
}
?>