<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
  if($_POST['Submit']=='Go')
  {
    $search_by=$_POST['search_by'];
    $search_input=$_POST['search_input'];
    $search_category=$_POST['search_category'];
    $current_date=date('Y-m-d');
    $student_subject_details='';
    $result_found_count=0;
    $sql_sub='';
    if($search_by=='roll_no')
    {
    $search_input_temp=explode(',',$search_input);
    for($i=0;$i<sizeof($search_input_temp);$i++)
    {
    $search_input_temp[$i]=trim($search_input_temp[$i]);
    if($search_input_temp[$i]!='')
    {
    $search_input_list.= ' register_no="'.$search_input_temp[$i].'" OR';
    }
    }
    if($search_input_list)
    {
    $search_input_list=substr($search_input_list,0,-2);
    $search_input_list=" AND ( $search_input_list ) ";

    $sql_sub="SELECT id,a_pin FROM student_profile_tb WHERE del=1 AND (releaving_date ='0000-00-00' OR releaving_date>DATE(NOW())) $search_input_list ORDER BY register_no";
    }
    }
    else if($search_by=='category')
    {
    if($search_category=='All')
    $sql_sub="SELECT id, a_pin FROM student_profile_tb WHERE del=1  AND (releaving_date ='0000-00-00' OR releaving_date>DATE(NOW())) ORDER BY register_no";
    else if($search_category)
    $sql_sub="SELECT id, a_pin FROM student_profile_tb WHERE del=1 AND job_category='$search_category' AND (releaving_date ='0000-00-00' OR releaving_date>DATE(NOW())) ORDER BY register_no";
    }
    if($sql_sub)
    {
  				$result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
  				$counter=0;
  				$t_count=mysqli_num_rows($result_sub);
  				if($t_count>0)
  				{
  					while(($row_admin=mysqli_fetch_array($result_sub))!=false)
  					{
  					$sid=$row_admin['id'];
  					$a_pin=$row_admin['a_pin'];

  					$temp_password=generate_password(4);

  					$sql_insert="UPDATE student_profile_tb SET
  					a_pin='$temp_password',
  					updated_dt='$a_user_dt',
  					updated_ip='$a_user_ip',
  					updated_by='$a_username'
  					WHERE id='".$sid."'";
  					$result = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_insert);
  					}
  				}
        }
        if($result){
        ///////////////Update Log////////////////
        $bs_post_data=addslashes($search_by.', '.$search_input.', '.$search_category);
        $log_object=array($url_ref,'Reset','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
        insert_log($log_object);
        $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
        }
        else{
        ///////////////Update Log////////////////
        $bs_post_data=addslashes($search_by.', '.$search_input.', '.$search_category);
        $log_object=array($url_ref,'Reset','Unsuccessful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
        insert_log($log_object);
        $report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong> Please try again...</div>';
        }
   }
}
else
{
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
function generate_password( $length = 6 ) {
$chars = "0123456789";
$password = substr( str_shuffle( $chars ), 0, $length );
if(strlen($password)==$length)
return $password;
else
generate_password( $length );
}
$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']=$row_c_academic['ug_academic_year'];
$academic_year_array['P.G']=$row_c_academic['pg_academic_year'];
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP   echo $basic_style_details_array['basic']; ?>
  </head>
  <body>
  <section id="container" >
  <!--header start-->
  <?PHP   require('header.php'); ?>
  <!--header end-->
  <!--sidebar start-->
     <?PHP   require('sidebar.php'); ?>
  <!--sidebar end-->
  <!--main content start-->
  <section id="main-content">
      <section class=" wrapper">
  <?PHP   echo $breadcrumb_details ?>
          <div class="row">
		<?PHP 
	  if($bs_sidebar_details !='')
	  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
	  else
	  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
	   ?>
     <div id="top_notification"><div class="top_notification_message"><?PHP echo $report; ?></div></div>
    <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >

      <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                         <div class="modal-dialog">
                             <div class="modal-content">
                                 <div class="modal-header">
                                     <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                     <h4 class="modal-title">Confirm</h4>
                                 </div>
                                 <div class="modal-body">

                                     Are you confirm to regenerate the pin...

                                 </div>
                                 <div class="modal-footer">
                                     <button data-dismiss="modal" class="btn btn-default" type="button">No</button>
               <input type="hidden" id="confirm" name="confirm" value=""/>
                                     <button class="btn btn-danger" type="submit" value="Go" name="Submit" >Yes</button>
                                 </div>
                             </div>
                         </div>
                     </div>

    <div class="col-sm-3">
      <?
        $search_by_ref=$_POST['search_by'];
        $c1=$c2='';
        if($search_by_ref=='category')
        $c2='checked';
        else
        $c1='checked';

 		   if($_SERVER['REQUEST_METHOD']=='POST')
 		   {
 		   if($_POST['front_enable']==1)
 		   $check_11='checked="checked"';
 		   else
 		   $check_11='';
 		   if($_POST['back_enable']==1)
 		   $check_12='checked="checked"';
 		   else
 		   $check_12='';
 		   }
 		   else
 		   {
 		   $check_11='checked="checked"';
 		   $check_12='checked="checked"';
 		   }
      ?>
      <section class="panel">
      <header class="panel-heading">
      Filter
      </header>
      <div class="col-sm-12">
      <div class="form">


      <div class="form-group ">
      <label  class="control-label col-sm-12">
      Search By
      </label>
      <div class="col-sm-12">
        <label>    <input name="search_by" type="radio" value="roll_no" <?PHP echo $c1 ?> onclick="callSearchOption()"/>
           Student ID</label>
        <label>  <input name="search_by" type="radio" value="category" <?PHP echo $c2 ?> onclick="callSearchOption()"/>
            Batch </label>
      </div>
      </div>
      <div class="form-group ">
      <?
      $hide_1=$hide_2=' style="display:none;" ';
      if($search_by_ref=='category')
      $hide_2='';
      else
      $hide_1='';

          $final_result_details='<div  id="rollno_search" '.$hide_1.'> <div class="col-xs-12"><input name="search_input" type="text" class="form-control" id="search_input" placeholder="staff ID seperated by ," value="'.$_POST['search_input'].'"/></div>   </div>';

          $final_result_details.='<div class="col-sm-12" id="batch_search" '.$hide_2.'> <select name="search_category" id="search_category" class="form-control" >
          <option value="">--Select--</option>';

          $sql_section='SELECT * FROM basic_setup_course_tb WHERE  del=1  ORDER BY c_order ASC';
          $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
          while(($row_section=mysqli_fetch_array($result_section))!=false)
          {
          $c_id=$row_section['id'];
          $ref_course_name=$row_section['course_name'];
          $full_part_time=$row_section['full_part_time'];
          $degree_name=$row_section['degree_name'];
          $degree_short_name=$row_section['degree_short_name'];
          $department_name=$row_section['department_name'];
          $department_short_name=$row_section['department_short_name'];
          $year_of_start=$row_section['year_of_start'];
          $course_duration=$row_section['course_duration'];
          if($full_part_time=='Full Time')
          $full_part_time='FT';
          else
          $full_part_time='PT';
          $degree_name=stripslashes($degree_name);
          $course_duration=stripslashes($course_duration);
          $department_name=stripslashes($department_name);
          $full_part_time=stripslashes($full_part_time);
          if(trim($department_name)!='' && trim($department_name)!='-')
          $department_name=' - '.$department_name;
          else
          $department_name='';
          $a_year_temp1=explode('-',$academic_year_array[$ref_course_name]);
          $a_year_1=$a_year_temp1[0];
          $final_result_details.='<optgroup label="'.$ref_course_name.' | '.$degree_name.$r_section_name.$department_name.' | '.$full_part_time.'">';
          for($i=$a_year_1;$i>=$year_of_start;$i--)
          {
          $ac_year=$i.'-'.($i+1);
          if($_POST['search_category']==$c_id.'___'.$ac_year)
          $final_result_details.='<option value="'.$c_id.'___'.$ac_year.'" selected>'.$degree_name.$department_name.' |  '.$ac_year.' </option>';
          else
          $final_result_details.='<option value="'.$c_id.'___'.$ac_year.'">'.$degree_name.$department_name.' |  '.$ac_year.' </option>';
          }
          $final_result_details.='</optgroup>';
          }


          $final_result_details.='</select></div></div>
             <div class="form-group "><div class="col-xs-12">
             	<a class="btn btn-sm btn-danger padding_8" data-toggle="modal" href="#myModal2"  >Regenerate</a>
              </div>';

          echo $final_result_details;
      ?>
      </div>
      <div class="form-group" id="sResult_pane">

      </div>

      </div>
      </div>
      </section>
    </div>
      <div class="col-sm-9" id="form_details_pane">

   <div class="row"><div class="col-sm-12  padding-tb15">
      <section class="panel">
        <div class="row col-sm-12  padding-tb15">
        <div class="form">
           <div class="col-sm-8">
             <?PHP echo $report ?>
           </div>
        </div>
        </div>
        </section>
        </div></div>
      </div>
    </form>
  </aside>
  </div>
  </section>
  </section>
  <!--main content end-->
  </section>
  <span id="update_script">  </span>
   <?PHP   echo $basic_js_details_array['basic']; ?>
   <script type="text/javascript">

   function callSearchOption()
   {
     var sopt=document.getElementsByName('search_by');
     if(sopt[0].checked==true){
       document.getElementById('rollno_search').style.display='block';
       document.getElementById('batch_search').style.display='none';
     }
     else{
       document.getElementById('rollno_search').style.display='none';
       document.getElementById('batch_search').style.display='block';
     }
   }


   </script>
  </body>
</html>
