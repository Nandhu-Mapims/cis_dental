<?
function sendSMS($sms_mobile_no)
{
    echo "inside";
  $url = 'https://sms.mudunuru.com:443/SendSMS.aspx?';
$userid = 'hakeem';
$password = 'hcCOE@12345';
$mobileno = '918220200468';

$message = 'Dear Parent, Your son is absent today {26-06-2024}. Principal CAHMVS';;
$sendernumber = "0000";
$sendername = "CAHMVS";
$category = '2';
$subject = "FullDay Absent";
$templateid= '1207171903435566624';
$peid='1201159229250003634';

$postfields = 'userid=' . $userid . '&password=' . $password . '&mobileno=' . $mobileno . '&message=' . $message . '&sendernumber=' . $sendernumber . '&sendername=' . $sendername . '&category=' . $category . '&subject=' . $subject . '&templateid=' . $templateid . '&peid=' . $peid . '&source=0';
echo "sms".$postfields;
$ch = curl_init( $url );
curl_setopt( $ch, CURLOPT_POST, 1);
curl_setopt( $ch, CURLOPT_POSTFIELDS, $postfields);
curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, 1);
curl_setopt( $ch, CURLOPT_HEADER, 0);
curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt( $ch, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, false);

$content = curl_exec( $ch );

curl_close($ch);
 return $content;
//echo "SRes".$content;
var_dump($content);
echo "</br>";  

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






