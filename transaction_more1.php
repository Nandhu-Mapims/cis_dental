<?
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
if($_SERVER['REQUEST_METHOD']=='GET')
{
$flag=$_GET['flag'];
$a_year=$_GET['a_year'];
$current_date=date('d-m-Y');

$sql_c_academic='SELECT * FROM library_setup_tb WHERE id=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$ref_ug_limit=$row_c_academic['ug_limit'];
$ref_ug_duration=$row_c_academic['ug_duration'];
$ref_pg_limit=$row_c_academic['pg_limit'];
$ref_pg_duration=$row_c_academic['pg_duration'];
$ref_staff_limit=$row_c_academic['staff_limit'];
$ref_staff_duration=$row_c_academic['staff_duration'];


if($flag==1)
{
$student_id=$_GET['student_id'];
$ref_student_name='';
$ref_student_designation='';
$ref_student_booklist='';
$ref_student_photo="<img src='img/empty_image.jpg' width='70' height='80' align='middle' />";
$ref_student_issued='';
$books_details_flag=0;
$profile_found=1;

$student_id_src=$student_id;
if(STU_IDCARD_YEAR!='')
{
if(substr($student_id_src,0,STU_IDCARD_LEN)==STU_IDCARD_YEAR)
$student_id_src=substr($student_id_src,STU_IDCARD_LEN);
}

 $sql_student="Select A.register_no, A.student_name, A.student_initial, A.student_photo, A.academic_year, B.degree_name, B.department_name,   B.course_name from student_profile_tb as A inner join basic_setup_course_tb as B on A.course_id=B.id where A.register_no='$student_id_src' AND (A.releaving_date='0000-00-00' OR A.releaving_date>DATE(NOW()))  AND B.del=1 AND A.del=1";
$result_student=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_student);
if(mysqli_num_rows($result_student)==1)
{
$rows_student=mysqli_fetch_array($result_student);
$register_no=$rows_student[0];
$student_name=$rows_student[1];
$student_initial=$rows_student[2];
$student_photo=$rows_student[3];
$academic_year=$rows_student[4];
$degree_name=$rows_student[5];
$department_name=$rows_student[6];
$course_name=$rows_student[7];
if(trim($department_name))
$degree_name.=' - '.$department_name;
$ref_student_name=trim(ucwords(stripslashes($student_name)).' '.strtoupper(stripslashes($student_initial)));
$ref_student_designation=stripslashes($degree_name);

if($register_no!='' && file_exists("files/student_idcard/$register_no.png"))
$ref_student_photo="<img src='files/student_idcard/$register_no.png' width='70' height='80' />";

if(strtolower($course_name)=='u.g')
$ref_student_limit=$ref_ug_limit;
else
$ref_student_limit=$ref_pg_limit;

$sql_lib="SELECT * FROM  library_transaction_tb WHERE 	register_no='$student_id'   AND (check_in_date='0000-00-00' OR check_in_date='') AND del=1";
$result_lib=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_lib);
$ref_student_issued=mysqli_num_rows($result_lib);
if($ref_student_issued>0)
{
while(($row_issue=mysqli_fetch_array($result_lib))!=false)
{
$ibook_id=$row_issue['book_id'];

$result_ibook=mysqli_query($GLOBALS["__CIS_MYSQLI"], "Select * from book_tb where accession_no='$ibook_id' AND del=1");
$rows_ibook=mysqli_fetch_array($result_ibook);
$iresource_name=$rows_ibook['resource_name'];
$iauthor_name=$rows_ibook['author_name'];
$iaccession_no=$rows_ibook['accession_no'];
$iresource_name=stripslashes($iresource_name);
if($iaccession_no=='')$iaccession_no='-';
if($iresource_name=='')$iresource_name='-';
$ref_student_booklist.="<tr> <td height='20' valign='top'>$iaccession_no : $iresource_name</td> </tr> ";


}
}

if($ref_student_limit>$ref_student_issued)
{
$ref_student_name.='<input type="hidden" name="student_id" value="'.$register_no.'" />
<input type="hidden" name="member_type" id="member_type" value="student" />';
$books_details_flag=1;
}
else
$issue_return_details='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong> Issue Limit Exceed....</div>';
$ref_student_issued="Issued: <strong>".($ref_student_issued+0)."</strong>";
}
else
{
$student_id_src=$student_id;
if(IDCARD_YEAR!='')
{
if(substr($student_id_src,0,IDCARD_LEN)==IDCARD_YEAR)
$student_id_src=substr($student_id_src,IDCARD_LEN);
}
$sql_student="Select staff_id, staff_name, staff_initial, staff_photo, job_category from staff_profile_tb where staff_id='$student_id_src'  AND (releaving_date='0000-00-00' OR  releaving_date >DATE(NOW())) 	AND del=1";

$result_student=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_student);
if(mysqli_num_rows($result_student)==1)
{
$rows_student=mysqli_fetch_array($result_student);
$staff_id=$rows_student[0];
$staff_name=$rows_student[1];
$staff_initial=$rows_student[2];
$staff_photo=$rows_student[3];
$designation=$rows_student[4];

$row_cat=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT category_name FROM  edu_setup_tb WHERE category="Category"  AND id="'.$designation.'" ORDER BY category_order ASC'));
$designation=$row_cat['category_name'];

$register_no=$staff_id;

$ref_student_name=trim(stripslashes($staff_name).' '.stripslashes($staff_initial));
$ref_student_designation=stripslashes($designation);

if($staff_id!='' && file_exists("files/staff_idcard/$staff_id.png"))
$ref_student_photo="<img src='files/staff_idcard/$staff_id.png' width='70' height='80' />";

$sql_lib="SELECT * FROM  library_transaction_tb WHERE 	register_no='$student_id'  AND (check_in_date='0000-00-00' OR check_in_date='') AND del=1";
$result_lib=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_lib);
$ref_student_issued=mysqli_num_rows($result_lib);
if($ref_student_issued>0)
{
while(($row_issue=mysqli_fetch_array($result_lib))!=false)
{
$ibook_id=$row_issue['book_id'];

$result_ibook=mysqli_query($GLOBALS["__CIS_MYSQLI"], "Select * from book_tb where accession_no='$ibook_id' AND del=1");
$rows_ibook=mysqli_fetch_array($result_ibook);
$iresource_name=$rows_ibook['resource_name'];
$iauthor_name=$rows_ibook['author_name'];
$iaccession_no=$rows_ibook['accession_no'];
$iresource_name=stripslashes($iresource_name);
if($iaccession_no=='')$iaccession_no='-';
if($iresource_name=='')$iresource_name='-';
$ref_student_booklist.="<tr> <td height='20' valign='top'>$iaccession_no : $iresource_name</td> </tr> ";

}
}

if($ref_staff_limit>$ref_student_issued)
{
$ref_student_name.='<input type="hidden" name="student_id" value="'.$register_no.'" />
<input type="hidden" name="member_type" id="member_type" value="staff" />';
$books_details_flag=1;
}
else
$issue_return_details='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong> Issue Limit Exceed....</div>';
$ref_student_issued="Issued: <strong>".($ref_student_issued+0)."</strong>";
}
else
{
$ref_student_name='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong> Invalid Student/Staff ID....</div>';
$profile_found=0;
}
}

if($books_details_flag==1)
{
$books_details_form='
  <div class="form-group"> <label for="book_id" class="control-label col-sm-3">Accession No<span class="text-danger">*</span></label>
  <div class="col-sm-5"><input name="book_id" type="text" class="form-control input1 startext" id="book_id" size="20" maxlength="155" required  autocomplete="off" onkeypress="BookBarcheck(event,this.id);" /></div>
  <div class="col-sm-2">
    <button name="searchbtn" type="button" class="btn btn-primary" onclick="call_book_details()"> Go </button>
  </div></div>  <div class="form-group"></div>';
}
else
{
$books_details_form='';
}

if($ref_student_booklist)
$ref_student_booklist='<div class="form-group"><div class="col-sm-12"><table class="table table-bordered" cellpadding="0" cellspacing="0"><tr><td height="30"><strong>Issued Details</strong></td></tr>'.$ref_student_booklist.'</table></div></div>';

if($ref_student_booklist)
$issue_return_details='<div class="form-group"><div class="col-sm-12"> '.$issue_return_details.' </div></div>';
if($profile_found==1)
{
  $student_details='<div class="form-group"><div class="col-sm-12">
          <table class="table table-bordered" cellpadding="0" cellspacing="0">
          <tr >
          <td height="30" width="70%"><strong>'.$ref_student_name.'</strong></td>
          <td width="30%" align="center" rowspan="3">'.$ref_student_photo.'</td>
          </tr>
          <tr >
          <td height="30"><strong>'.$ref_student_designation.'</strong></td>
          </tr>
          <tr >
          <td height="30">'.$ref_student_issued.'</td>
          </tr>
          </table>
            </div>
            </div>'.$ref_student_booklist.$issue_return_details;
}
else {
  $student_details='<div class="form-group"><div class="col-sm-12">
         '.$ref_student_name.'
            </div>
            </div>'.$ref_student_booklist.$issue_return_details;
}



echo $student_details."^^^^^".$books_details_form;
}
else if($flag==2)
{
$book_id=$_GET['book_id'];
$member_type=$_GET['member_type'];
$student_id=$_GET['student_id'];
 $student_details="";
 $ref_transaction_type='';
 $ref_resource_found=1;
$sql_book="Select * from book_tb where accession_no='$book_id' AND del=1";
$result_book=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_book);
if(mysqli_num_rows($result_book)==1)
{
$rows_book=mysqli_fetch_array($result_book);
$resource_type=$rows_book['resource_type'];
$resource_name=$rows_book['resource_name'];
$author_name=$rows_book['author_name'];
$accession_no=$rows_book['accession_no'];
$is_damage=$rows_book['is_damage'];
$source=$rows_book['source'];
$reference_copy=$rows_book['reference_copy'];

$resource_name=stripslashes($resource_name);
$author_name=stripslashes($author_name);

$sql_section='SELECT category_name FROM  book_category_tb WHERE id="'.$resource_type.'"';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
$row_section=mysqli_fetch_array($result_section);
$book_genre=$row_section['category_name'];
$resource_type=stripslashes($book_genre);

$sql_dtransfer="SELECT * FROM  book_transfer WHERE accession_no='$accession_no' AND (receive_date='0000-00-00' OR receive_date='') AND del=1";
$result_dtransfer=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_dtransfer);
if(mysqli_num_rows($result_dtransfer)==0)
{

$sql_clib=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT register_no FROM  library_transaction_tb WHERE book_id='$book_id' AND register_no!='$student_id' AND (check_in_date='0000-00-00' OR check_in_date='') AND del=1");
$other_student_check=mysqli_num_rows($sql_clib);
if($other_student_check==0)
{

$high_due_date=$ref_ug_duration;
if($high_due_date<$ref_pg_duration)
$high_due_date=$ref_pg_duration;
if($high_due_date<$ref_staff_duration)
$high_due_date=$ref_staff_duration;
$ug_due_date=date('d-m-Y', strtotime($ref_ug_duration.' days', strtotime($current_date)));
$pg_due_date=date('d-m-Y', strtotime($ref_pg_duration.' days', strtotime($current_date)));
$staff_due_date=date('d-m-Y', strtotime($ref_staff_duration.' days', strtotime($current_date)));
$final_due_date=date('d-m-Y', strtotime($high_due_date.' days', strtotime($current_date)));

 $sql_lib="SELECT * FROM  library_transaction_tb WHERE book_id='$book_id' AND register_no='$student_id' AND (check_in_date='0000-00-00' OR check_in_date='') AND del=1";
 $result_lib=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_lib);
 $number_of_books=mysqli_num_rows($result_lib);
 if($number_of_books==0)
{
$student_id_src=$student_id;
if(STU_IDCARD_YEAR!='')
{
if(substr($student_id_src,0,STU_IDCARD_LEN)==STU_IDCARD_YEAR)
$student_id_src=substr($student_id_src,STU_IDCARD_LEN);
}
$sql_student="Select  B.course_name from student_profile_tb as A inner join basic_setup_course_tb as B on A.course_id=B.id where A.register_no='$student_id_src' AND (A.releaving_date='0000-00-00' OR A.releaving_date>DATE(NOW()))  AND B.del=1 AND A.del=1";
$result_student=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_student);
if(mysqli_num_rows($result_student)>0)
{
$rows_student=mysqli_fetch_array($result_student);
$course_name=$rows_student['course_name'];
if(strtolower($course_name)=='u.g')
$due_date=$ug_due_date;
else
$due_date=$pg_due_date;
}
else
{
$student_id_src=$student_id;
if(IDCARD_YEAR!='')
{
if(substr($student_id_src,0,IDCARD_LEN)==IDCARD_YEAR)
$student_id_src=substr($student_id_src,IDCARD_LEN);
}
$sql_staff=mysqli_query($GLOBALS["__CIS_MYSQLI"], "Select staff_id from staff_profile_tb where staff_id='$student_id_src' AND del=1");
if(mysqli_num_rows($result_student)>0)
{
$due_date=$staff_due_date;
}
else
$due_date=$final_due_date;
}

 $student_details="
 <div class='form-group '>
 <label for='check_out_date' class='control-label col-sm-3'>Check out<span class='text-danger'>*</span></label>
 <div class='col-sm-8'><input name='check_out_date' type='text' class='form-control calendar' id='check_out_date' size='10' maxlength='10' value='$current_date' /></div>
 </div>

 <div class='form-group '>
 <label for='due_date' class='control-label col-sm-3'>Due Date<span class='text-danger'>*</span></label>
 <div class='col-sm-8'><input name='due_date' type='text' class='form-control calendar' id='due_date' size='10' maxlength='10' value='$due_date' /></div>
 </div> ";

$issue_return_details="<div class='form-group '>
<div class='col-sm-6 col-sm-offset-2'>
   <input type='submit' name='Submit' value='Issue' class='btn btn-lg btn-danger' onclick='b_trans.value=1' /></div>
    </div>";
 $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button> Available...</div>';
 if($reference_copy==1)
 {
     $report.='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button>  This is Reference Copy. it should be return today('.date("d-m-Y").') itself.</div>';
 }
 
 $ref_transaction_type='Issue';
 }
 else  if($number_of_books==1)
 {

  $rows_lib=mysqli_fetch_array($result_lib);
 $book_transaction_id=$rows_lib['id'];
 $student_id=$rows_lib['register_no'];
 $check_out_date=$rows_lib['check_out_date'];
 $due_date=$rows_lib['due_date'];

 $check_out_date=date('d-m-Y', strtotime($check_out_date));
 $due_date=date('d-m-Y', strtotime($due_date));

 $student_id_src=$student_id;
 if(STU_IDCARD_YEAR!='')
 {
 if(substr($student_id_src,0,STU_IDCARD_LEN)==STU_IDCARD_YEAR)
 $student_id_src=substr($student_id_src,STU_IDCARD_LEN);
 }
$sql_student="Select A.register_no, A.student_name, A.student_initial, A.student_photo, A.academic_year, B.degree_name, B.department_name  from student_profile_tb as A inner join basic_setup_course_tb as B on A.course_id=B.id where A.register_no='$student_id_src' AND B.del=1 AND A.del=1";
$result_student=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_student);
if(mysqli_num_rows($result_student)==1)
{
$rows_student=mysqli_fetch_array($result_student);

$register_no=$rows_student[0];
$student_name=$rows_student[1];
$student_initial=$rows_student[2];
$student_photo=$rows_student[3];
$academic_year=$rows_student[4];
$degree_name=$rows_student[5];
$department_name=$rows_student[6];
$section_name=$rows_student[7];
if(trim($department_name))
$degree_name.=' - '.$department_name;

$student_name=trim(ucwords(stripslashes($student_name)).' '.strtoupper(stripslashes($student_initial)));
$designation=stripslashes($degree_name);
if($register_no!='' && file_exists("files/student_idcard/$register_no.png"))
$student_photo_link="<img src='files/student_idcard/$register_no.png' width='70' height='80' />";

}
else
{
$student_id_src=$student_id;
if(IDCARD_YEAR!='')
{
if(substr($student_id_src,0,IDCARD_LEN)==IDCARD_YEAR)
$student_id_src=substr($student_id_src,IDCARD_LEN);
}
$sql_student="Select staff_id, staff_name, staff_initial, staff_photo,  job_category  from staff_profile_tb where staff_id='$student_id_src' AND del=1";
$result_student=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_student);
if(mysqli_num_rows($result_student)==1)
{
$rows_student=mysqli_fetch_array($result_student);
$staff_id=$rows_student[0];
$staff_name=$rows_student[1];
$staff_initial=$rows_student[2];
$staff_photo=$rows_student[3];
$designation=$rows_student[4];

$row_cat=mysqli_fetch_array(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT category_name FROM  edu_setup_tb WHERE category="Category"  AND id="'.$designation.'" ORDER BY category_order ASC'));
$designation=$row_cat['category_name'];

$student_name=trim(stripslashes($staff_name).' '.stripslashes($staff_initial));
$designation=stripslashes($designation);
if($staff_id!='' && file_exists("files/staff_idcard/$staff_id.png"))
$student_photo_link="<img src='files/staff_idcard/$staff_id.png' width='70' height='80' />";

}
}
if($student_photo_link=='')
$student_photo_link="<img src='img/empty_image.jpg' width='70' height='80' align='middle' />";

 $student_details="
 <div class='form-group '>
 <label class='control-label col-sm-3'>Check out</label>
 <div class='col-sm-8'>".$check_out_date."</div>
 </div>
 <div class='form-group '>
 <label class='control-label col-sm-3'>Due Date</label>
 <div class='col-sm-8'>".$due_date."</div>
 </div>
 <div class='form-group '>
 <label for='return_date' class='control-label col-sm-3'>Return Date<span class='text-danger'>*</span></label>
 <div class='col-sm-8'><input name='return_date' type='text' class='form-control calendar' id='return_date' size='10' maxlength='10' value='$current_date' /> </div>
 </div>
  <div class='form-group '>
 <label for='return_damage' class='control-label col-sm-3'>Damaged</label>
 <div class='col-sm-8'><label> <input name='return_damage' type='checkbox'  id='return_damage'  value='1' /> Yes</label> </div>
 </div>
 ";

 $issue_return_details="<div class='form-group '>
 <div class='col-sm-6 col-sm-offset-3'>
    <input type='submit' name='Submit' value='Return' class='btn btn-lg btn-danger' onclick='b_trans.value=1' />
  	<input type='hidden' name='trans_id' value='".$book_transaction_id."' /></div>
     </div>";
  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button> Issued...</div>';
  $ref_transaction_type='Return';

 }
}
else
{
$rows_clid=mysqli_fetch_array($sql_clib);
$resource_id=$rows_clid[0];

$report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong> Issued to  '.$resource_id.'.....</div>';
$student_details="";
}
}
else
{
$row_dtransfer=mysqli_fetch_array($result_dtransfer);
$transfer_to=$row_dtransfer['transfer_to'];

$sql_section='SELECT * FROM  book_category_tb WHERE id="'.$transfer_to.'" ';
$result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
$row_section=mysqli_fetch_array($result_section);
$transfer_to=$row_section['category_name'];
$transfer_to=stripslashes($transfer_to);

$report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong> Resource trasfer to '.$transfer_to.'.....</div>';
$student_details="";
}
}
else
{
$report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Oops!</strong> Invalid Resource....</div>';
$student_details="";
$ref_resource_found=0;
}
if($ref_resource_found==1)
{
$book_details='

<div class="form-group ">
<label class="control-label col-sm-3">Title</label>
<div class="col-sm-8">'.$resource_name.'</div>
</div>

<div class="form-group ">
<label class="control-label col-sm-3">Resource</label>
<div class="col-sm-8">'.$resource_type.'</div>
</div>

<div class="form-group ">
<label class="control-label col-sm-3">Author</label>
<div class="col-sm-8">'.substr($author_name.', '.$author_name_2.',',0,-2).'</div>
</div>
  '.($is_damage==1?'<div class="form-group ">
  <label class="control-label col-sm-3">Damaged</label>
  <div class="col-sm-8">Yes</div>
  </div>':'').'
		'. $student_details.$issue_return_details.'
	  <input type="hidden" name="accession_no" value="'.$accession_no.'" />
    <div class="form-group ">
    <div class="col-sm-12">'.$report.'</div>
    </div>
    ^^^^^'.$ref_transaction_type;
}
else {
$book_details= '
<input type="hidden" name="accession_no" value="'.$accession_no.'" />
<div class="form-group ">
<div class="col-sm-12">'.$report.'</div>
</div>
^^^^^'.$ref_transaction_type;
}

		echo $book_details;
}


}
?>
