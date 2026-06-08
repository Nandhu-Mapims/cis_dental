<?
function sendSMS($sms_mobile_no,$sms_message1,$template_id1,$sms_send=0)
{
  //$url = 'https://sms.mudunuru.com/sendsms?';
  
//$url ='https://sms.mudunuru.com:443/SendSMS.aspx?';
 //$url = 'https://sms.infronics.com:443/SendSMS.aspx?';
 
$url = 'https://sms.mudunuru.com:4999/sendsms?';
$userid = 'apdch';
$password = 'Apdch@12345';
$mobileno = $sms_mobile_no;

$message = $sms_message1;
$sendernumber = "0000";
$sendername = "APDCHM";
$category = '2';
$subject = "TestSMS";
$templateid= $template_id1;
$peid='1201159194745994808';

$postfields = 'userid=' . $userid . '&password=' . $password . '&mobileno=' . $mobileno . '&message=' . $message . '&sendernumber=' . $sendernumber . '&sendername=' . $sendername . '&category=' . $category . '&subject=' . $subject . '&templateid=' . $templateid . '&peid=' . $peid . '&source=0';
//echo "sms".$postfields;
$ch = curl_init( $url );

curl_setopt( $ch, CURLOPT_POST, 1);
curl_setopt( $ch, CURLOPT_POSTFIELDS, $postfields);
curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, 1);
curl_setopt( $ch, CURLOPT_HEADER, 0);
curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt( $ch, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, false);

$content = curl_exec( $ch );

if (curl_errno($ch)) {
    $error_msg = curl_error($ch);
   // echo "cURL Error: $error_msg\n";
    curl_close($ch);
    return "cURL Error: $error_msg";
} else {
    curl_close($ch);
   // echo "SRes: $content\n";
    return $content;
}
//echo $content;
// curl_close($ch);
//  if ($err) {
//          echo $err;
//         return "cURL Error #:" . $err;
//       } 
//       else {
//   echo "SRes".$content.'zz';

//         return $content;
        
//       }
 //return $content;

//var_dump($content);
//echo "</br>";  

}
function utftotsciihex($txt)
{
$utf8 ='';
$max = strlen($txt);
for ($i = 0; $i < $max; $i) {
if ($txt[$i] == "&" && $txt[($i+1)] == "#"){
$neu = str_pad(dechex(substr($txt,($i+2),4)),4,'0',STR_PAD_LEFT);
$i+=7;
}
else {
$neu=str_pad(bin2hex(mb_convert_encoding($txt[$i], 'UCS-2', 'auto')),4,'0',STR_PAD_LEFT);
$i++;
}
$utf8 .= $neu;
}
return $utf8;
}
?>
