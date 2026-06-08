<?
/*session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
} 
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);*/
function sendSMS($receipientno,$sms_message,$url_added_string)
{
$ch = curl_init();
$user="aoapdch@gmail.com:K9K9Y9";
$senderID="APDCHM";
$msgtxt=urlencode($sms_message);
curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "user=aoapdch@gmail.com:K9K9Y9&senderID=$senderID&receipientno=$receipientno".$url_added_string."&msgtxt=$msgtxt&state=4&template_id=1207161702001442624");
$buffer = curl_exec($ch);
echo $buffer;exit;
curl_close($ch); 
return $buffer;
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
