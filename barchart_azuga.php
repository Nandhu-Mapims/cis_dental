<?
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);


function draw_barchart($garph_title,$examname,$yaxis,$xaxis,$epoints,$mpoints,$points_label,$xline=1,$path)
{
$margin_top=60;
$ylength=220;
$total_column=sizeof($xaxis)+1;
$xmargin=50;
$ymargin=40;
$barwidth=45;
$barspace=30;
$label_font_size=12;
$font = '../style/fonts/lato-bold.ttf';
//$font = 'ubuntu-light.ttf';
$color_array=array('FF0000','3366FF','339933','FF00FF','FF6600');
$points_count=sizeof($epoints);
$xaxis_label_count=sizeof($xaxis); 
for($x=0;$x<$xaxis_label_count;$x++)
{ 
$xlabel=$xaxis[$x]; 
$bbox = imagettfbbox($label_font_size,45, $font, $xlabel); 
$bw=$bbox[0]+$bbox[2];
$bh=$bbox[4]-$bbox[7];
if($ymargin<($bh+20))
$ymargin=$bh+20;
}
$height=$ylength+$ymargin+$margin_top; 
$width=$xmargin+($total_column*$barspace)+(($total_column-1)*$points_count*$barwidth);
$im = @imagecreate($width ,$height) or die("Cannot Initialize new GD image stream");
///////////////////////// Set Color Values ////////////////////
$background_color = imagecolorallocate($im, 255, 255, 255);
$black = imagecolorallocate($im, 0, 0, 0);
$yaxis_label = imagecolorallocate($im, 51, 51, 51);
$xaxis_label = imagecolorallocate($im, 51, 51, 51);
$color_label = imagecolorallocate($im, 102, 102, 102);
$hor_line = imagecolorallocate($im, 220, 220, 220);
$bcolor = imagecolorallocate($im, 0, 50, 200);
$counter=0;
$bstart=10;
if($garph_title)
imagettftext ($im , 20, 0, 30, 40, $black, $font, $garph_title);
foreach($examname as $blabel)
{  
$bcolor1=barhex2rgb($color_array[$counter]);  
$barcolor[$counter]['color'] = imagecolorallocate($im,$bcolor1[0],$bcolor1[1],$bcolor1[2]);
$barcolor[$counter]['label'] = $blabel;

$bbox = imagettfbbox($label_font_size, 0, $font, $blabel);
$bw=$bbox[0]+$bbox[2];
$bh=$bbox[1]-$bbox[7];
$x1=$width-($bw+60);
$y1=$bstart+15;
if($blabel)
imagettftext ($im , $label_font_size, 0, $x1, $y1, $color_label, $font, $blabel);
$xval1=$width-50;
$yval1=$bstart;
$xval2=$width-35;
$yval2=$bstart+15;
if($blabel)
imagefilledrectangle($im, $xval1, $yval1, $xval2,$yval2, $barcolor[$counter]['color']);
$bstart+=25;
$counter++;
}
///////////////////////// Set X & Y Axis ////////////////////
imagesetthickness($im, 2);
imagerectangle($im, 1, 1, $width-1,$height-1, $black);
imageline($im, $xmargin, $margin_top, $xmargin, $ylength+$margin_top+30, $black);
imageline($im, 30, $height-$ymargin, $width, $height-$ymargin, $black);
imagesetthickness($im, 0);

///////////////////////Y axis Left Label/////////////////////////////
$yaxis_label_count=sizeof($yaxis);
$yaxis_label_space=floor($ylength/($yaxis_label_count-1));
$yaxis_label_start=$ylength+$margin_top; 
for($y=0;$y<$yaxis_label_count;$y++)
{
$ylabel=$yaxis[$y];
$bbox = imagettfbbox($label_font_size, 0, $font, $ylabel);
$bw=$bbox[0]+$bbox[2];
$bh=$bbox[1]-$bbox[7];
$x_value=$xmargin-($bw+10);
$y_value=$yaxis_label_start+($label_font_size*1.5); 
imagettftext ($im , $label_font_size, 0, $x_value, $y_value, $yaxis_label, $font, $ylabel);
$yaxis_label_start-=$yaxis_label_space;
}
/////////////////////Horizontal Line////////////////////////////////
$yaxis_label_space=floor($ylength/($xline)); 
$yaxis_label_start=$ylength+$margin_top; 
for($y=0;$y<$xline;$y++)
{
$yaxis_label_start-=$yaxis_label_space;
imageline($im, ($xmargin+1), $yaxis_label_start, ($width-3), $yaxis_label_start, $hor_line);

}
/////////////////X Axis Label//////////////////////////
$xaxis_label_count=sizeof($xaxis);
$xaxis_label_start=$xmargin;
$xaxis_label_space=$barspace+($barwidth*$points_count);
$bar_start=$xmargin+floor($barspace/2);
for($x=0;$x<$xaxis_label_count;$x++)
{ 
///////////////////////Draw X Axis Label///////////////////////
$xlabel=$xaxis[$x];
$xend=$xaxis_label_start+$xaxis_label_space;
$bbox = imagettfbbox($label_font_size,45, $font, $xlabel); 
$bw=$bbox[0]+$bbox[2];
$bh=$bbox[4]-$bbox[7]; 
if($bw>$xaxis_label_space)
$x_value=$xaxis_label_start-($bw-$xaxis_label_space);
else
$x_value=$xaxis_label_start;
$y_value=$ylength+$margin_top+$bh+$label_font_size;
imagettftext ($im , $label_font_size, 45, $x_value , $y_value, $xaxis_label, $font, $xlabel);
imageline($im, $xend, $ylength+$margin_top+1, $xend, $ylength+$margin_top+10, $hor_line); 

///////////////////////Draw Bar///////////////////////
for($p=0;$p<$points_count;$p++)
{ 
$eval=$epoints[$p][$x];
$lval=$points_label[$p][$x];
$mval=$mpoints[$x];
$epre=round(($eval/$mval)*100);
$bpre_1=ceil(($epre*($ylength-$margin_top))/100);
$xval=$bar_start;
$yval=($ylength+$margin_top)-($bpre_1+2);
$xval1=$bar_start+$barwidth;
$yval1=($ylength+$margin_top)-2;
if($barcolor[$p]['color'])
$bclr=$barcolor[$p]['color'];
else
$bclr=$bcolor;
imagefilledrectangle($im, $xval, $yval, $xval1,$yval1, $bclr); 
if($epre>80)
imagettftext ($im , $label_font_size, 90, $xval+($label_font_size/2)+($barwidth/2) , $yval+($barwidth), $xaxis_label, $font, $lval);
else
imagettftext ($im , $label_font_size, 90, $xval+($label_font_size/2)+($barwidth/2) , $yval-($barwidth/4), $xaxis_label, $font, $lval);

$bar_start+=$barwidth;
}
$bar_start+=$barspace;
$xaxis_label_start+=$xaxis_label_space;
}


$file_name=$path;
imagejpeg($im,$file_name,100);
imagedestroy($im);
return $file_name;
} 
 
function barhex2rgb($color)
{
    list($r, $g, $b) = array($color[0].$color[1], $color[2].$color[3], $color[4].$color[5]);
    $r = hexdec($r); $g = hexdec($g); $b = hexdec($b);
    return array($r, $g, $b);
}
 
/* 
$yaxis=array(0,50,100);
$xaxis=array('English I', 'English II ','Mathematics', 'II Language','Physics','Chemistry', 'Biology', 'History & Civics ', 'Geography ', 'Computer Applications');
$points_count=2;
$points[0]=array('180','80','40','50','80','40','50','80','40','50');
$points[1]=array('90','70','80','90','60','50','70','80','60','70');

$points_label[0]=array('180','80','40','50','80','40','50','80','40','50');
$points_label[1]=array('90','70','80','90','60','50','70','80','60','70');

$points1=array('200','200','200','100','100','100','100','100','100','100'); 
$examname=array('Half','Half');
$garph_title='Comparision Analysis';
echo '<img src="'.draw_barchart($garph_title,$examname,$yaxis,$xaxis,$points,$points1,$points_label,10,"img1.jpg").'" />'; */
 

?>