<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND id=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
$academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
$academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year']; 
$application_format_array=array();
$update_slip_flag=0;
$final_fee_name_details=array(); 
$sql="SELECT * FROM  fee_label_master WHERE  del=1 ORDER BY fee_order ASC";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
while(($rows=mysqli_fetch_array($result))!=false)
{
$id=$rows['id'];
$category_name=$rows['fee_name'];
$final_fee_name_details[$id]=stripslashes($category_name); 
}
$fee_bank_details=array();
$sql="SELECT * from fee_bank_master WHERE del=1  ORDER BY bank_id ASC";
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
while(($rows=mysqli_fetch_array($result))!=false)
{
$id=$rows['id'];
$bank_id=$rows['bank_id'];
$bank_name=$rows['bank_name']; 
$bank_ptxt=$rows['bank_ptext']; 
$acc_no=$rows['cbi_acc_no'];  
$fee_bank_details[$id]['name']=stripslashes($bank_name); 
$fee_bank_details[$id]['ptxt']=stripslashes($bank_ptxt); 
$fee_bank_details[$id]['acc_no']=stripslashes($acc_no); 
$kval=$bank_ptxt;
$fee_bank_details['key'][$kval]=$id; 
}


if($_SERVER['REQUEST_METHOD']=='POST')
{
	$application_format_array=array();

if($_POST['delete']=='Confirm'){
    
$group_id=$_POST['confirm'];


$sql_query='UPDATE fee_slip_tb SET
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where group_id = "'.$group_id.'" AND del=1 '; 
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
    
    
if($result)
{ 
    
$sql_query='UPDATE student_fee SET
	del= "0",
	updated_dt= "'.$a_user_dt.'",
	updated_ip= "'.$a_user_ip.'",
	updated_by= "'.$a_username.'"
	where slip_id = "'.$group_id.'" AND del=1 '; 
$result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
    

$report='<div class="alert alert-success fade in" id="f_status"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are deleted...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Successful',$group_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
else
{
$report='<div class="alert alert-block alert-danger fade in" id="f_status"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
///////////////Update Log////////////////
$log_object=array($url_ref,'Delete','Unsuccessful',$group_id,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}

    
}

$slip_group=$_POST['slip_group'];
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
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker']; ?>
  <style>
    .form-control[readonly] {
        cursor: not-allowed;
        background: transparent;
        border: none;
    } 
    .fee-summary{ position:relative; margin-top:-145px; }
	.label-fill{ font-weight:normal;  display: block; cursor:pointer;}
	.pagination{ margin:0px; }
  </style>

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
         
   
					<form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >
					    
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
                              
                              
<section class="panel">
       <div class="panel-body">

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
										  $search_string=" AND register_no LIKE '".addslashes($_REQUEST['search'])."'   ";
 $news_link_details="search=".addslashes($_REQUEST['search'])."&";
										}

										 $sql_section_region='SELECT group_id FROM  fee_slip_tb WHERE del=1 AND  id>540   AND f_status=1 AND group_id!="" '.$search_string.' GROUP BY group_id ORDER BY created_dt DESC';
									 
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
					 
                          

						   <div class="col-sm-12">
						   <div  class="text-center">
								<?PHP echo  $pagenation_details[0] ?>
                          </div>
						  </div>
		</div>
		</section>
		
		 <div class="row">
		     
 
		<?PHP 
		$sql_section_region="SELECT group_id, GROUP_CONCAT(CONCAT(bank_id,'__',receipt_no) SEPARATOR ','), register_no, paid_date, ref_id, pay_bank  FROM  fee_slip_tb WHERE del=1 AND f_status=1 AND group_id!='' AND  id>540  $search_string  GROUP BY group_id ORDER BY created_dt DESC LIMIT $start, $limit";
		
 
	 $counter=0;
		$result_section_region=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section_region);
 $row_count= mysqli_num_rows($result_section_region);
 if($row_count>0){
     $f_student_name_array=array();
		while(($row_section_region=mysqli_fetch_array($result_section_region))!=false)
	   { 
			$group_id=$row_section_region[0];
			$bank_receipt_id=$row_section_region[1];
			$register_no=$row_section_region[2];
			$paid_date=$row_section_region[3];
			$total_amount=$row_section_region[4];
			$pay_bank=$row_section_region[5];
			
			
			 $sql_section='SELECT id, course_name, degree_name, department_name, course_duration, full_part_time, total_semester, semester_per_year,
			 course_duration, course_department FROM basic_setup_course_tb WHERE id="'.$course_id.'"   AND del=1';
              $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
              $row_section=mysqli_fetch_array($result_section);
              $c_id=$row_section['id'];
              $course_name=$row_section['course_name'];
              $degree_name=$row_section['degree_name'];
              
             if($f_student_name_array[$register_no]=='')
             {
                $row_stu=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT A.student_name, A.student_initial, B.degree_name FROM student_profile_tb AS A INNER JOIN basic_setup_course_tb AS B ON
                A.course_id=B.id WHERE A.del=1 AND B.del=1 AND A.register_no='$register_no' "));  
                $f_student_name_array[$register_no]=trim(stripslashes($row_stu[0].' '.$row_stu[1].' | '.$row_stu[2])); 
             }
            
            $sql_pdt=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT created_dt,  created_by FROM student_fee  where  del =1 AND slip_id='$group_id'  "));
            $approved_details=$sql_pdt[1].' @ '.date('d-m-Y h:i a',strtotime($sql_pdt[0]));
 
            
             
             $bank_receipt_list=explode(',',$bank_receipt_id);
             $f_receipt_list='';
             foreach($bank_receipt_list as $br_list)
             {
                 $br_tmp=explode('__',$br_list);
                 $f_receipt_list.=$fee_bank_details[$br_tmp[0]]['ptxt'].str_pad($br_tmp[1], 4,"0",STR_PAD_LEFT).', ';
             }

             

echo '<div class="col-sm-3">
              <section class="panel">
                        <div class="panel-body">
                            <div>
                                <h4><a href="#">'.$register_no.'</a></h4>
                                <p>'.$f_student_name_array[$register_no].'</p>
                            </div>
                        </div>
                        <table class="table table-hover personal-task">
                            <tbody>
                            
                              <tr>
                                  <td>
                                      <i class="icon-inr"></i>
                                  </td>
                                  <td><h4 style="padding:0px; margin:0px;">'.$total_amount.'</h4></td>
                                  <td>  </td>
                              </tr> 
                              <tr>
                                  <td>
                                      <i class="icon-calendar"></i>
                                  </td>
                                  <td>'.date('d-m-Y',strtotime($paid_date)).'</td>
                                  <td>  </td>
                              </tr>
                              <tr>
                                  <td>
                                      <i class="icon-building"></i>
                                  </td>
                                  <td>'.strtoupper($pay_bank).'</td>
                                  <td>  </td>
                              </tr>
                              <tr>
                                  <td>
                                      <i class="icon-file-text-alt"></i>
                                  </td>
                                  <td>'.substr($f_receipt_list,0,-2).'</td>
                                  <td>  </td>
                              </tr>
                              <tr>
                                  <td>
                                      <i class="icon-user"></i>
                                  </td>
                                  <td>'.$approved_details.'</td>
                                  <td>  </td>
                              </tr>
                              <tr>
                                  <td> 
                                  </td>
                                  <td>
                                  
                                  
                                  
                                  <a class="btn btn-lg btn-danger padding_8" title="Trash"   data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$group_id.'\'"><i class="icon-trash " ></i> Delete</a>
                                  
                                   
                                  </td>
                                  <td>  </td>
                              </tr>
                                </tbody>
                            </table>

                    </section>
                    </div>';
              $counter++;
              if($counter%4==0)
              echo '</div><div class="row">';
              
			}

			}else{
			echo '<tr class="odd gradeX"><td colspan="3">No data available</td> </tr>';

			}


 
			?>


 
            
            
            </div>              
						  </form>
				  
  </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>
   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['color_picker'].$basic_js_details_array['date_picker'].$basic_js_details_array['printelement']; ?>
      <script src="student_fee_add.js?v=2" type="text/javascript"></script>
       
  </body>
</html>
