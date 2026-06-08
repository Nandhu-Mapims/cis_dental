<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
  $form_reset=$_POST['form_reset'];
  if($_SESSION['check_form_submit']!=$form_reset)
  {
  $_SESSION['check_form_submit']=$form_reset;

  if($_POST['Submit']=='Update')
  {
    $salary=$_POST['salary'];
    $s_id=$_POST['s_id'];
    $pf_calculate=$_POST['pf_calculate'];

    for($i=0;$i<sizeof($s_id);$i++)
    {
    $salary[$i]=trim($salary[$i]);
    if($s_id[$i]!='')
    {
    $update_query="UPDATE staff_profile_tb SET
    salary='".$salary[$i]."',
    pf_calculate='".$pf_calculate[$i]."',
    updated_dt='".$a_user_dt."',
    updated_ip='".$a_user_ip."',
    updated_by='".$a_username."'
    WHERE id='".$s_id[$i]."'";
    $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $update_query);
    }
    }


  if($result)
  {
   ////////////Update Log///////////////
  $log_object=array($url_ref,'Update','Successful','',$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are Updated...</div>';
  }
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

                  <div class="col-lg-12"><section class="panel">
                       <div class="panel-body">

						  <div class="form">
                                  <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >

                                    <div class="form-group ">
                    							  <label for="search_category" class="control-label col-sm-2">Category<span class="text-danger" >*</span></label>
                                    <div class="col-sm-3">
                                      <select name="search_category" id="search_category" class="form-control" onchange="this.form.submit()">
                                      <option value="">--Select--</option> <?
                                      $search_category_ref=$_REQUEST['search_category'];
                                      $sql_c_academic="Select DISTINCT(B.id),B.category_name from staff_profile_tb AS A INNER JOIN edu_setup_tb AS B ON A.job_category = B.id where A.del=1  AND B.category='Category' ORDER BY A.job_category ASC ";
                                      $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
                                      while(($row_c_academic=mysqli_fetch_array($result_c_academic))!=false)
                                      {
                                        $ct_id=$row_c_academic[0];
                                        $category_name=$row_c_academic[1];
                                        if(($ct_id==$search_category_ref))
                                        echo '<option value="'.$ct_id.'"  selected>'.$category_name.'</option>';
                                        else
                                        echo '<option value="'.$ct_id.'"  >'.$category_name.'</option>';
                                      }
                                      ?>
                                       </select>

                                    </div>
                                  </div>

<?PHP if($search_category_ref)
{ ?>

    <div class="form-group ">
    <div class="col-sm-8">
<?

$news_link_details='search_category='.$search_category_ref.'&';
$query="SELECT id FROM staff_profile_tb WHERE del=1 AND (releaving_date > DATE(NOW()) OR releaving_date='0000-00-00')  AND job_category = '$search_category_ref' ORDER BY staff_id ASC";
$total_pages = mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], $query));
$limit=50;
$start=0;
$page=$_REQUEST['page'];
$pagenation_details=call_pagenation($total_pages,$url,$page,$news_link_details,$limit);
if($pagenation_details[1])
$start=$pagenation_details[1];

if(($start+$limit)>$total_pages)
$current_count=$total_pages;
else
$current_count=($start+$limit);
if($total_pages>0)
echo '<p class="text-danger">Showing '.($start+1).' to '.($current_count).' of '.$total_pages.' entries</p>';
else
echo '<p class="text-danger">Showing 0 to 0 of 0 entries</p>';



     echo '<table width="100%" border="0" cellspacing="0" cellpadding="5" class="table table-bordered" id="mySampleTable">
    	  <tr bgcolor="#CCCCCC">
		      <td width="10%" nowrap="nowrap" >Staff ID</td>
          <td width="30%" nowrap="nowrap" >Name </td>
          <td width="10%" nowrap="nowrap" >PF Calculate </td>
          <td width="10%" nowrap="nowrap" >Salary </td>
              </tr>';

              $counter=0;
              $sql_student="Select * from staff_profile_tb  where del=1 AND (releaving_date > DATE(NOW()) OR releaving_date='0000-00-00')  AND job_category = '$search_category_ref' ORDER BY staff_id+1 ASC LIMIT $start, $limit";
              $result_student=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_student);
              while(($rows_student=mysqli_fetch_array($result_student))!=false)
              {
              $s_id=$rows_student['id'];
              $staff_id=$rows_student['staff_id'];
              $s_name=$rows_student['staff_name'];
              $staff_initial=$rows_student['staff_initial'];
              $s_salary=$rows_student['salary'];
              $s_pf_calculate=$rows_student['pf_calculate'];
              $s_prof_tax=$rows_student['prof_tax'];
              if($s_prof_tax==0)
              $s_prof_tax='';


              $staff_name=stripslashes($s_name).' '.stripslashes($staff_initial);
              $staff_id=stripslashes($staff_id);

              if($s_pf_calculate==1)
              $s_pf_calculate_ref=' checked="checked" ';
              else
              $s_pf_calculate_ref='';

              if($counter%2==0)
              $bg_color='bgcolor="#F4F4F4"';
              else
              $bg_color='bgcolor="#FFFFFF"';

              echo '
              <tr  height="30" '.$bg_color.'>
              <td >'.$staff_id.'</td>
              <td >'.$staff_name.'</td>
              <td ><input type="checkbox" class="input" name="pf_calculate['.$counter.']" id="pf_calculate['.$counter.']"  value="1" '.$s_pf_calculate_ref.' ></td>
              <td ><input type="text" class="form-control" name="salary['.$counter.']" id="salary['.$counter.']" autocomplete="off"  value="'.$s_salary.'" size="10" ><input type="hidden" class="input" name="s_id['.$counter.']" id="s_id['.$counter.']"  value="'.$s_id.'"  size="10" ></td>
              </tr>';
              $counter++;


              }


  echo '</table>';

?>
 </div>
</div>
<div class="form-group ">
<div class="col-sm-8 text-center">

   <?PHP echo  $pagenation_details[0] ?>
 </div>
</div>

								   <div class="form-group"  id="f_status">
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Update">Save</button>
											  <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111);?>" />
                                          </div>
                                      </div>
<?PHP } ?>
                                  </form>
                              </div>
						  <?PHP   echo $report ?>
						   </div>
                      </section></div>    </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>



   <?PHP   echo $basic_js_details_array['basic']; ?>
<script>
//////////////////////////Row Add//////////////////////////
function subject_addRow()
     {
            var tbl = document.getElementById('mySampleTable');
          var lastRow = tbl.rows.length;

          var iteration = lastRow;
          var row = tbl.insertRow(lastRow);
		  row.style.verticalAlign ='top';
		  row.style.height ='30px';

     	  var i=iteration-1;
          var cellTwo =row.insertCell(0);
		  cellTwo.innerHTML=iteration;

		  var cellTwo = row.insertCell(1);
	      var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control';
          el.name = 'block_id[]';
		  el.id = 'block_id[]';
		  el.size = 15;
		  cellTwo.appendChild(el);

		  var cellTwo = row.insertCell(2);
	      var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control';
          el.name = 'block[]';
		  el.id = 'block[]';
		  el.size = 25;
		  cellTwo.appendChild(el);

     }

</script>
  </body>
</html>
