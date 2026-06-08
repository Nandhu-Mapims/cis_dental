<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$edit_row_id='';

if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_POST['delete']=='Confirm')
{
$confirm=$_POST['confirm'];
$sql_query='UPDATE basic_setup_course_tb SET
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$confirm.'"';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{
$report='<div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are deleted...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Successful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Unsuccessful',$confirm,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
}
else if($_POST['Submit']=='Save')
{
$edit_row_id=$_POST['edit_row_id'];
$course_time=$_POST['course_time'];
$course_name=$_POST['course_name'];
$degree_name=$_POST['degree_name'];
$degree_short_name=$_POST['degree_short_name'];
$department_name=$_POST['department_name'];
$department_short_name=$_POST['department_short_name'];
$department_name_ref=$_POST['department_name_ref'];
$year_of_start=$_POST['year_of_start'];
$course_duration=$_POST['course_duration'];
$total_semester=$_POST['total_semester'];
$semester_per_year=$_POST['semester_per_year'];
$language_paper=$_POST['language_paper'];
$c_order=$_POST['c_order'];

$course_time=addslashes($course_time);
$course_name =addslashes($course_name);
$degree_name=addslashes($degree_name);
$degree_short_name=addslashes($degree_short_name);
$department_name=addslashes($department_name);
$department_name_ref=addslashes($department_name_ref);

$department_short_name=addslashes($department_short_name);
$year_of_start =addslashes($year_of_start);
$course_duration=addslashes($course_duration);
$total_semester=addslashes($total_semester);
$semester_per_year=addslashes($semester_per_year);
$c_order=addslashes($c_order);


$sql_query='UPDATE basic_setup_course_tb SET
	full_part_time= "'.$course_time.'",
	course_name="'.$course_name.'",
	degree_name="'.$degree_name.'",
	degree_short_name="'.$degree_short_name.'",
	course_department="'.$department_name_ref.'",
	department_name="'.$department_name.'",
	department_short_name="'.$department_short_name.'",
	year_of_start="'.$year_of_start.'",
	course_duration="'.$course_duration.'",
	total_semester="'.$total_semester.'",
	semester_per_year="'.$semester_per_year.'",
	c_order="'.$c_order.'",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where id = "'.$edit_row_id.'"';
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
if($result)
{
$report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Successful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Update','Unsuccessful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
}
else if(sizeof($_POST['update'])>0)
{
$update=$_POST['update'];
foreach($update as $edit_row_id)
break;

///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$edit_row_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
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

	<script>


	</script>
  </head>

  <body>

  <section id="container" class="">
      <!--header start-->
      <?PHP   require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP   require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
		     <?PHP   echo $breadcrumb_details ;	?>
              <div class="row">
				<?PHP 
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
			  else
			  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
			   ?>
         <div id="top_notification"><div class="top_notification_message"><?PHP echo $report; ?></div></div>
                  <div class="col-lg-12">
				  <section class="panel">
                      <div class="panel-body">

					  <?PHP   if($edit_row_id=='')
					  { ?>
					<form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >


							 <div class="form-group ">

                                          <div class="col-sm-6">

										  <div class="col-sm-6">

										   <input class="form-control " id="search" name="search" type="text" autocomplete="off" value="<?PHP echo $_REQUEST['search']; ?>" onKeyUp="dodacheckalphanum(this)"  />
										   </div>
										   <div class="col-sm-2" style="padding-left:0px;">

										   <button class="btn btn-sm btn-info icon-search"   title="Search" id="searchbtn" name="searchbtn"  value="Search" >
										 </button>
										   </div>
                                          </div>

										   <div  class="col-sm-6">
										   <ul class="pagination pagination-sm pull-right">
										   <?

										if (ctype_alnum(str_replace(' ','',$_REQUEST['search'])) || ctype_alnum(str_replace(',','',$_REQUEST['search'])) || ctype_alnum(str_replace('-','',$_REQUEST['search'])) || ctype_alnum(str_replace('.','',$_REQUEST['search'])))
										{
										  $search_string=" AND ( course_name LIKE '%".addslashes($_REQUEST['search'])."%' OR degree_name LIKE '%".addslashes($_REQUEST['search'])."%' ) ";
 $news_link_details="search=".addslashes($_REQUEST['search'])."&";
										}

										 $sql_section_region='SELECT id FROM  basic_setup_course_tb WHERE del=1   '.$search_string.' ';
										  $total_pages=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_region));
										  $limit=20;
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
										echo 'Showing '.($start+1).' to '.($current_count).' of '.$total_pages.' entries';
										else
										echo 'Showing 0 to 0 of 0 entries';
	                                  ?>
									  </ul>
                                </div>




                               </div>
							 <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                  <div class="modal-dialog">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                              <h4 class="modal-title">Confirm</h4>
                                          </div>
                                          <div class="modal-body">

                                              Are you sure to delete...

                                          </div>
                                          <div class="modal-footer">
                                              <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
											  <input type="hidden" id="confirm" name="confirm" value=""/>
                                              <button class="btn btn-warning" type="submit" value="Confirm" name="delete" >Confirm</button>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          <table class="table table-hover" id="sample_1">
                            <thead>
                              <tr>

                                <th>Courses </th>
                                <th></th>

                              </tr>
                            </thead>
                            <tbody>
		<?PHP 
		$sql_section_region='SELECT * FROM  basic_setup_course_tb WHERE del=1 '.$search_string.' ORDER BY course_name ASC, c_order ASC LIMIT '.$start.','.$limit;
		$result_section_region=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_region);
 $row_count= mysqli_num_rows($result_section_region);
 if($row_count>0){
		while(($row_section_region=mysqli_fetch_array($result_section_region))!=false)
	   {
			 $p_id = $row_section_region['id'];
			 $full_part_time= $row_section_region['full_part_time'];
			 $course_name= $row_section_region['course_name'];
			 $degree_name= $row_section_region['degree_name'];
			 $department_name= $row_section_region['department_name'];
			 $course_duration= $row_section_region['course_duration'];


			 $course_name=stripslashes($course_name);
			 $degree_name=stripslashes($degree_name);
			 $department_name=stripslashes($department_name);
			 $full_part_time=stripslashes($full_part_time);
			 $course_duration=stripslashes($course_duration);

			$degree_detalis =$course_name.' | '. $degree_name.' - '.$department_name.' | '.$full_part_time.' ('.$course_duration.' Years)';


$position_name=substr($position_name,0,-2);
                    echo '<tr class="odd gradeX" >
                                <td >'.$degree_detalis.'</td>
                                <td nowrap>

								<button class="btn btn-sm btn-primary"   title="Edit" id="inline_save_'.$counter.'" name="update['.$counter.']"  value="'.$p_id.'" ><i class="icon-pencil"></i></button>

								<a class="btn btn-sm btn-danger padding_8" title="Trash" id="inline_delete_'.$counter.'" data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$p_id.'\'"><i class="icon-trash " ></i></a>
								</td>
                           </tr>';
						   $counter++;
			}

			}else{
			echo '<tr class="odd gradeX"><td colspan="3">No data available</td> </tr>';

			}



			?>



                            </tbody>
                          </table>

						   <div class="col-sm-12">
						   <div  class="text-center">
								<?PHP echo  $pagenation_details[0] ?>
                          </div>
						  </div>
						  </form>
				      <?PHP 
					  }
					  else
					  {

					  if($edit_row_id!='')
					  {


					$sql='SELECT * FROM  basic_setup_course_tb WHERE del=1 and id="'.$edit_row_id.'" ';
					$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
					$rows=mysqli_fetch_array($result);

					$r_id = $rows['id'];
					$r_full_part_time= $rows['full_part_time'];
					$r_course_name= $rows['course_name'];
					$r_degree_name= $rows['degree_name'];
					$r_degree_short_name= $rows['degree_short_name'];
					$r_department_name= $rows['department_name'];
					$r_department_short_name= $rows['department_short_name'];
					$r_year_of_start= $rows['year_of_start'];
					$r_course_duration= $rows['course_duration'];
					$r_total_semester= $rows['total_semester'];
					$r_semester_per_year= $rows['semester_per_year'];
					$r_course_department= $rows['course_department'];
					$r_c_order= $rows['c_order'];

					$r_full_part_time=stripslashes($r_full_part_time);
					$r_course_name=stripslashes($r_course_name);
					$r_degree_name=stripslashes($r_degree_name);
					$r_degree_short_name=stripslashes($r_degree_short_name);
					$r_department_name=stripslashes($r_department_name);
					$r_department_short_name=stripslashes($r_department_short_name);

					$r_year_of_start=stripslashes($r_year_of_start);
					$r_course_duration=stripslashes($r_course_duration);
					$r_total_semester=stripslashes($r_total_semester);
					$r_semester_per_year=stripslashes($r_semester_per_year);
					$r_course_department=stripslashes($r_course_department);
					$r_c_order=stripslashes($r_c_order);

					}


					  ?>

				   <div class="form">

								 <div class="form-group ">
                                        <div class="col-sm-12" style="text-align:right;"><a href="<?PHP   echo $url.'?page='.$_REQUEST['page'].'&search='.$_REQUEST['search'] ?>" ><i class="icon-arrow-left"></i> Back</a></div>
                                  </div>


                      <div class="row">
                      <section class="panel">

                          <div class="panel-body bio-graph-info">

						  <div class="form" id="f_status0">
              <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="fm_validation" method="post"  >
									<div class="form-group ">
									<label for="course_name" class="control-label col-sm-2">Course <span class="text-danger" >*</span></label>
									<div class="col-sm-3">
									<select name="course_name" id="course_name" class="form-control"  >
									<option value="U.G" <?PHP if($r_course_name=='U.G') echo "selected" ?>>U.G</option>
									<option value="P.G" <?PHP if($r_course_name=='P.G') echo "selected" ?>>P.G</option>
									<option value="Ph.D" <?PHP if($r_course_name=='Ph.D') echo "selected" ?>>Ph.D</option>
									</select>
									</div>
									</div>

									<div class="form-group ">
									<label for="member_name" class="control-label col-sm-2">Full Time/Part Time<span class="text-danger" >*</span></label>
									<div class="col-sm-3">
									<input name="course_time" type="radio" value="Full Time" <?PHP if($r_full_part_time!='Part Time') echo "checked" ?>  />
									Full Time
									<input name="course_time" type="radio" value="Part Time" <?PHP if($r_full_part_time=='Part Time') echo "checked" ?>/>
									Part Time

									</div>
									</div>

									<div class="form-group "> <label for="degree_name" class="control-label col-sm-2">Degree <span class="text-danger">*</span> </label> <div class="col-sm-3"> <input name="degree_name" type="text" class="form-control" id="degree_name" required maxlength="255" value="<?PHP    echo htmlentities($r_degree_name, ENT_QUOTES) ?>"/></div> </div>


									<div class="form-group "> <label for="degree_short_name" class="control-label col-sm-2">Degree Short Name </label> <div class="col-sm-3"><input name="degree_short_name" type="text" class="form-control" id="degree_short_name"  maxlength="70" value="<?PHP    echo htmlentities($r_degree_short_name, ENT_QUOTES) ?>"/> </div></div>

									<div class="form-group ">
									<label for="department_name" class="control-label col-sm-2"> Major <span class="text-danger">*</span></label>
									<div class="col-sm-3"> <input name="department_name" type="text" class="form-control" id="department_name"   maxlength="155"  required value="<?PHP    echo htmlentities($r_department_name, ENT_QUOTES) ?>"/>
									</div>
									</div>

									<div class="form-group ">
									<label for="department_short_name" class="control-label col-sm-2"> Major Short Name <span class="text-danger">*</span></label>
									<div class="col-sm-3"><input name="department_short_name" type="text" class="form-control" id="department_short_name" required maxlength="70" value="<?PHP    echo htmlentities($r_department_short_name, ENT_QUOTES) ?>"/>
									</div>
									</div>
									<div class="form-group ">
									<label for="department_name_ref" class="control-label col-sm-2"> Department Name  </label>
									<div class="col-sm-3"> <select name="department_name_ref" id="department_name_ref" class="form-control">
									<option value="">--Select--</option>
									<?

									$sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  master_setup WHERE category="Department"  AND del!=0 ORDER BY category_order ASC');
									while(($row_section=mysqli_fetch_array($sql_section))!=false)
									{
									$s_id=$row_section['id'];
									$category_name=$row_section['category_name'];
									$category_sname=$row_section['category_sname'];
									if($s_id==$r_course_department)
									echo "<option value='$s_id' selected>".stripslashes($category_name)."</option>";
									else
									echo "<option value='$s_id'>".stripslashes($category_name)."</option>";
									}

									?>
								</select> </div>
									</div>

									<div class="form-group ">
									<label for="year_of_start" class="control-label col-sm-2">Year of Start  <span class="text-danger">*</span>  </label>
									<div class="col-sm-3"> <input name="year_of_start" type="text" class="form-control" id="year_of_start" required maxlength="5" onkeyup="validatenumber(this)" value="<?PHP    echo htmlentities($r_year_of_start, ENT_QUOTES) ?>"/>
									</div>
									</div>

									<div class="form-group ">
									<label for="course_duration" class="control-label col-sm-2"> Course Duration  (in years)  <span class="text-danger">*</span></label>
									<div class="col-sm-3"> <input name="course_duration" type="text" class="form-control" id="course_duration" required maxlength="5" onkeyup="validatenumber(this)" value="<?PHP    echo htmlentities($r_course_duration, ENT_QUOTES) ?>"/>
									</div>
									</div>
									<div class="form-group ">
									<label for="total_semester" class="control-label col-sm-2">Total Semester  <span class="text-danger">*</span></label>
									<div class="col-sm-3"> <input name="total_semester" type="text" class="form-control" id="total_semester" required maxlength="5" onkeyup="validatenumber(this)" value="<?PHP    echo htmlentities($r_total_semester, ENT_QUOTES) ?>"/>
									</div>
									</div>

									<div class="form-group ">
									<label for="semester_per_year" class="control-label col-sm-2">Semester Per Year  <span class="text-danger">*</span></label>
									<div class="col-sm-3"> <input name="semester_per_year" type="text" class="form-control" id="semester_per_year" required maxlength="5" onkeyup="validatenumber(this)" value="<?PHP    echo htmlentities($r_semester_per_year, ENT_QUOTES) ?>"/>
									</div>
									</div>

									<div class="form-group ">
									<label for="c_order" class="control-label col-sm-2">Display Order  <span class="text-danger">*</span></label>
									<div class="col-sm-3"><input name="c_order" type="text" class="form-control" id="c_order" required maxlength="5" onkeyup="validatenumber(this)" value="<?PHP    echo htmlentities($r_c_order, ENT_QUOTES) ?>"/>
									</div>
									</div>






                                    <div class="form-group">
                                          <div class="col-sm-offset-2 col-sm-10">
										  <input type="hidden" name="edit_row_id" value="<?PHP   echo $edit_row_id ?>" />
                                              <button class="btn btn-danger" name="Submit" type="submit" value="Save">Save</button>
                                              <button class="btn btn-default" type="reset">Reset</button>
                                          </div>
                                      </div>

							</form></div>
                          </div>
                      </section>
					  </div>





									  <div class="form-group ">
                                        <div class="col-sm-12" style="text-align:right;"><a href="<?PHP   echo $url.'?page='.$_REQUEST['page'].'&search='.$_REQUEST['search'] ?>" ><i class="icon-arrow-left"></i> Back</a></div>
                                  </div>


                              </div>
							   <?PHP   } echo $report ?>
						</div>
                  </section>
                  </div>
                </aside>


              </div>



          </section>
      </section>
      <!--main content end-->
  </section>


     </section>
<span id="update_script">  </span>
  <?PHP     echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'].$basic_js_details_array['date_range'].$basic_js_details_array['text_editor'].$basic_js_details_array['advance'].$basic_js_details_array['drop_down']; ?>


<script>$(document).ready(function() {<?PHP  echo $region_js ?>});</script>

<script>
$(document).ready(function() {
$('.join_datepicker').datepicker({startDate: "01-01-1980", endDate: "<?PHP    echo date('d-m-Y') ?>", format: "dd-mm-yyyy", autoclose: true });
$('.join_datepicker1').datepicker({startDate: "<?PHP echo  $do_initiation? date('d-m-Y',strtotime($do_initiation)): "01-01-1980"; ?>", endDate: "<?PHP    echo date('d-m-Y') ?>", format: "dd-mm-yyyy", autoclose: true });
$('.dob_datepicker').datepicker({startDate: "01-01-1940", endDate: "<?PHP    echo date('d-m-Y',strtotime("-15 year")) ?>", format: "dd-mm-yyyy", autoclose: true });
$('.member_datepicker').datepicker({startDate: "01-01-1940", endDate: "<?PHP    echo date('d-m-Y')  ?>", format: "dd-mm-yyyy", autoclose: true });
$('.dateofmarried').datepicker({startDate: "01-01-1940", endDate: "<?PHP    echo date('d-m-Y') ?>", format: "dd-mm-yyyy", autoclose: true });

<?PHP echo $date_reference_details; ?>
});
function call_do_initiation(dt)
{
if(!dt)
dt="01-01-1980";
$('.join_datepicker1').datepicker('remove');
$('.join_datepicker1').datepicker({startDate: "'"+dt+"'", endDate: "<?PHP echo date('d-m-Y') ?>", format: "dd-mm-yyyy", autoclose: true });

};




function generatepass(plength){
var keylist="ABCDEFGHIJKLMOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz123456789!@#%*+";
var temp='';
for (i=0;i<plength;i++)
temp+=keylist.charAt(Math.floor(Math.random()*keylist.length))
document.getElementById("password").value=temp;
document.getElementById("confirm_password").value=temp;
document.getElementById("show_id").value="Hide"
document.getElementById("password").type="text";
document.getElementById("confirm_password").type="text";
}

function populateform()
{
if(document.getElementById("show_id").value=="Hide")
{
document.getElementById("show_id").value="Show"
document.getElementById("password").type="password";
document.getElementById("confirm_password").type="password";
}
else
{
document.getElementById("show_id").value="Hide"
document.getElementById("password").type="text";
document.getElementById("confirm_password").type="text";
}

}
//////////////////////////Row Add//////////////////////////
function call_add_rows()
{
          var tbl = document.getElementById('sample_1');
          var lastRow = tbl.rows.length;
		  if(lastRow<=13)
		  {
		  var blood_group='<?PHP   echo $blood_group_option; ?>';


          var iteration = lastRow;
		  var it = parseInt(iteration)-3
          var row = tbl.insertRow(lastRow);
		  row.className='odd gradeX';
	     var cellTwo = row.insertCell(0);
		 cellTwo.className='col-lg-1';
	       cellTwo.innerHTML ='-';

		  var cellTwo = row.insertCell(1);
		  cellTwo.className='col-lg-2';
	      var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control input-sm';
          el.name = 'fmember_name[]';
		  el.id = 'fmember_name[]';
		  el.maxLength = 155;
		  cellTwo.appendChild(el);


		  var cellTwo = row.insertCell(2);
		  cellTwo.className='col-lg-2';
	      var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control input-sm member_datepicker';
          el.name = 'fmember_dob[]';
		  el.id = 'fmember_dob[]';
		  el.maxLength = 10;
		  cellTwo.appendChild(el);



		  var cellTwo = row.insertCell(3);
		  cellTwo.className='col-lg-2';
	      var el = document.createElement('div');
		  el.className = 'radios';
          el.innerHTML = '<label class="label_radio r_on" for="fmember_gender_'+it+'1" id="0label_fmember_gender_'+it+'" style="float:left; padding-right:5px;"> <input type="radio" name="fmember_gender_'+it+'" id="fmember_gender_'+it+'1"  value="Male" checked="checked" onclick="call_check_box(\'fmember_gender_'+it+'\')"  >M</label> <label class="label_radio r_off" id="1label_fmember_gender_'+it+'" for="fmember_gender_'+it+'2" style="float:left; padding-right:5px;">  <input type="radio" name="fmember_gender_'+it+'" id="fmember_gender_'+it+'2"   value="Female"  onclick="call_check_box(\'fmember_gender_'+it+'\')" >F</label>';
		  cellTwo.appendChild(el);


		   var cellTwo = row.insertCell(4);
		  cellTwo.className='col-lg-2';
	       cellTwo.innerHTML =blood_group;




		  var cellTwo = row.insertCell(5);
		  cellTwo.className='col-lg-2';
	      var el = document.createElement('div');
		  el.className = 'radios';
          el.innerHTML = '<label class="label_radio r_on" for="fmember_stay_'+it+'1" id="0label_fmember_stay_'+it+'" style="float:left; padding-right:5px;"> <input type="radio" name="fmember_stay_'+it+'" id="fmember_stay_'+it+'1"  value="1" checked="checked" onclick="call_check_box(\'fmember_stay_'+it+'\')">Y</label> <label class="label_radio r_off" for="fmember_stay_'+it+'2"  id="1label_fmember_stay_'+it+'"style="float:left; padding-right:5px;"> <input type="radio" name="fmember_stay_'+it+'" id="fmember_stay_'+it+'2" onclick="call_check_box(\'fmember_stay_'+it+'\')"  value="0" >N</label>';
		  cellTwo.appendChild(el);




		  $('.fbutton_add').remove();
		  cellTwo.className='col-lg-1';
		  var cellTwo = row.insertCell(6);
	      var el = document.createElement('span');
		  el.innerHTML = '<input name="button" id="button_'+(iteration)+'" type="button" class="btn btn-info fbutton_add" onClick="call_add_rows()" value="+" />';
		  cellTwo.appendChild(el);



$('.member_datepicker').datepicker({startDate: "01-01-1940", endDate: "<?PHP     echo date('d-m-Y')  ?>", format: "dd-mm-yyyy", autoclose: true });


		  }

 }


function call_check_box(cid)
{

$( "#1label_"+cid ).removeClass();

if(document.getElementById(cid+'1').checked==true)
{
$( "#1label_"+cid ).removeClass('label_radio r_on');
$( "#0label_"+cid ).addClass( 'label_radio r_on');
$( "#1label_"+cid ).addClass('label_radio r_off');
}
else
{
$( "#0label_"+cid ).removeClass('label_radio r_on');
$( "#0label_"+cid ).addClass( 'label_radio r_off');
$( "#1label_"+cid ).addClass('label_radio r_on');
}

}

function call_marrage_status()
{
if(document.getElementById('marital_status_1').checked==true)
{
  document.getElementById('ms1').style.display="none";
  document.getElementById('ms2').style.display="none";
}
else
{
  document.getElementById('ms1').style.display="block";
  document.getElementById('ms2').style.display="block";
}

}


//////////////////////////Row Add//////////////////////////
function call_add_position()
{
          var tbl = document.getElementById('sample_2');
          var lastRow = tbl.rows.length;
		  var position_option='<?PHP  echo addslashes($position_option); ?>';
		  var region_option='<?PHP   echo addslashes($region_option); ?>';
		  var levels_option='<?PHP   echo addslashes($levels_option); ?>';


          var iteration = lastRow;
		  var it = parseInt(iteration)-1
          var row = tbl.insertRow(lastRow);
		  row.className='odd gradeX';

		var cellTwo = row.insertCell(0);
	       cellTwo.innerHTML ='<select class="form-control  input-sm" name="region_'+it+'[]" multiple="multiple" id="region'+it+'" required >'+region_option;

		   var cellTwo = row.insertCell(1);
	       cellTwo.innerHTML ='<select class="form-control  input-sm" name="position[]" id="position[]" required onChange="call_department(this.value,'+it+')" ><option value="">--Select--</option>'+position_option;

		   var cellTwo = row.insertCell(2);
		   cellTwo.id='depart_'+it;
	       cellTwo.innerHTML ='<select class="form-control  input-sm" name="department_'+it+'[]" multiple="multiple" id="department'+it+'" required ></select>';

		   var cellTwo = row.insertCell(3);
	       cellTwo.innerHTML ='  <select class="form-control  input-sm" name="member_level[]" id="member_level'+it+'" required ><option value="">--Select--</option>'+levels_option;

		 var cellTwo = row.insertCell(4);
	       cellTwo.innerHTML ='<input id="from_date_'+it+'"  name="from_date[]" type="text" size="50"  maxlength="10" class="form-control mdatepicker  input-sm"  >';

		   var cellTwo = row.insertCell(5);
	       cellTwo.innerHTML ='<input id="to_date_'+it+'"  name="to_date[]" type="text" size="50"  maxlength="10" class="form-control mdatepicker  input-sm"  >';



		  $('.psbutton_add').remove();

		  var cellTwo = row.insertCell(6);
		  cellTwo.className='col-sm-2';
	      var el = document.createElement('span');
		  el.innerHTML = '<input name="button" id="button_'+(iteration)+'" type="button" class="btn btn-info psbutton_add" onClick="call_add_position()" value="+" />';
		  cellTwo.appendChild(el);





	$( "#update_script" ).append(unescape('%3Cscript%3E')+'$(document).ready(function() {  $("#from_date_'+it+'").datepicker({format: "dd-mm-yyyy", autoclose: true, todayHighlight: true }); $("#to_date_'+it+'").datepicker({format: "dd-mm-yyyy", autoclose: true, todayHighlight: true }); $("#from_date_'+it+'").change(function() {var fdt=$("#from_date_'+it+'").val();if(fdt){$("#to_date_'+it+'").datepicker("remove");$("#to_date_'+it+'").datepicker({format: "dd-mm-yyyy", startDate: fdt, autoclose: true, todayHighlight: true });}}); $("#to_date_'+it+'").change(function() {var fdt=$("#to_date_'+it+'").val();if(fdt){$("#from_date_'+it+'").datepicker("remove");$("#from_date_'+it+'").datepicker({format: "dd-mm-yyyy", endDate: fdt, autoclose: true, todayHighlight: true });}}); });'+unescape('%3C/script%3E'));
	$("#region"+it).dropdownchecklist({firstItemChecksAll: true});
$("#department"+it).dropdownchecklist({firstItemChecksAll: true});
 }


 function call_department(position,id)
{
$('#depart_'+id).html('<div class="col-sm-10"> <select class="form-control  input-sm" name="department_'+id+'[]" multiple="multiple" id="department'+id+'" required > </select></div>');

if(position!='')
{
$.ajax({
		type:"GET",
		url:"account_add_more.php?position="+position+"&flag=1",
		cache:false,
		async: false,
		success:function(rsponse)
		{
			var array_return = rsponse.split( "^" );
			document.getElementById('depart_'+id).innerHTML='<select class="form-control  input-sm" name="department_'+id+'[]" multiple="multiple" id="department'+id+'" required ><option value="">All</option>'+array_return+'</select>';
			$('#ddcl-department'+id).remove();
            $('#ddcl-department'+id+'-ddw').remove();
		    $("#department"+id).dropdownchecklist({firstItemChecksAll: true});
		}
	});
}

}


</script>




  </body>
</html>
