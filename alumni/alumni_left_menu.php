<?
function  alumni_left_menu($page_name, $page_color) 
{

$menu_label_array=array('Dashboard','Profile','Current Details','Logout');
$menu_link_array=array('alumni_dashboard','alumni_profile','alumni_current','alumni_login');


$lefu_menu_details='<ul class="left_menu_ul">';
for($i=0;$i<sizeof($menu_label_array);$i++)
{


	 if($menu_link_array[$i]==$page_name){
		$lefu_menu_details.='<a href="http://www.mucollege.ac.in/'.$menu_link_array[$i].'"> <li class="left_side_menu_h" style="color: #'.$page_color.';">'.$menu_label_array[$i].'</li></a>';
		}else{
		$lefu_menu_details.='<a href="http://www.mucollege.ac.in/'.$menu_link_array[$i].'"> <li class="left_side_menu">'.$menu_label_array[$i].'</li></a>';
	 }


}
$lefu_menu_details.='</ul>	';	

return $lefu_menu_details;
}		
?>
