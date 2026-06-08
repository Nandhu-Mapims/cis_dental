<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
include_once('widget.php');
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
if($_SERVER['REQUEST_METHOD']=='GET')
{
$search_str=$_GET['search_str'];
$flag=$_GET['flag'];

if($flag==1)
{
echo searchByRollNo($search_str, 1,  $student_id);
}
else if($flag==2)
{
echo searchByRollNo($search_str, 2,  $student_id);
}
else if($flag==3)
{
echo searchByRollNo($search_str, 3,  $student_id);
}
else if($flag==4)
{
$s_id=$_GET['sid'];
$sql_sub="SELECT A.id,  B.course_name FROM student_profile_tb AS A INNER JOIN basic_setup_course_tb AS B ON A.course_id=B.id WHERE A.del=1  AND A.id='$s_id' AND B.id";
$result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
while(($row_section=mysqli_fetch_array($result_sub))!=false)
{
$s_id=$row_section[0];
$course_name=$row_section[1];
$sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
$result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
$row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
$academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
$academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year'];
$student_subject_details=call_student_details($s_id,$academic_year_array[$course_name]);
}
if($student_subject_details=='')
$student_subject_details="<p class='wrong'>No details found...</p>";
echo $student_subject_details;
}

}

function searchByRollNo($search_input, $soption, $student_id)
{
  $sql_c_academic='SELECT * FROM basic_setup_tb WHERE del=1 AND del=1';
  $result_c_academic=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_c_academic);
  $row_c_academic=mysqli_fetch_array($result_c_academic);
$academic_year_array['U.G']['regular']=$row_c_academic['ug_academic_year'];
$academic_year_array['U.G']['additional']=$row_c_academic['uga_academic_year'];
$academic_year_array['P.G']['regular']=$row_c_academic['pg_academic_year'];
  $course_name_array=array();
  $sql_course='SELECT id, course_name FROM basic_setup_course_tb WHERE  del=1   ORDER BY c_order ASC';
  $result_course=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_course);
  while(($row_course=mysqli_fetch_array($result_course))!=false)
  {
  $course_ref_id=$row_course['id'];
  $course_name_ref=$row_course['course_name'];
  $course_name_array[$course_ref_id]=$academic_year_array[$course_name_ref];
  }

  $sql_sub='';
  if($soption==1 && $search_input)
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
  $sql_sub="SELECT id, academic_year, register_no, student_name, student_initial, course_id FROM student_profile_tb WHERE del=1  $search_input_list ORDER BY student_name ASC, student_initial ASC";
  }
  }
  else if($soption==2 && $search_input)
  {
    $ref_search_course_temp=explode('___',$search_input);
    $search_course=$ref_search_course_temp[0];
    $s_admission_year=$ref_search_course_temp[1];
    $s_admission_batch=$ref_search_course_temp[2]; 
    $academic_year_ref=$course_name_array[$search_course][$s_admission_batch];
    if($search_course && $s_admission_year && $s_admission_batch)
    {

      $sql_sub="SELECT A.id, A.academic_year, A.register_no, A.student_name, A.student_initial, A.course_id FROM student_profile_tb AS A INNER JOIN student_academic_tb AS B ON A.id=B.s_id WHERE A.del=1 AND B.del=1 AND A.course_id='$search_course' AND B.course_id='$search_course' AND B.academic_year='$academic_year_ref' AND B.academic_batch='$s_admission_batch' AND B.current_year='$s_admission_year' ORDER BY   A.student_name ASC, A.student_initial ASC";

    }
  }
  else if($soption==3 && $search_input)
  {
    $ref_search_course_temp=explode('___',$search_input);
    $search_course=$ref_search_course_temp[0];
    $s_admission_year=$ref_search_course_temp[1];
    if($search_course && $s_admission_year)
    {
      $sql_sub="SELECT id, academic_year, register_no, student_name, student_initial, course_id FROM student_profile_tb WHERE del=1 AND course_id='$search_course' AND academic_year='$s_admission_year' ORDER BY   student_name ASC, student_initial ASC";
    }
  }

  $student_subject_details='';
  if($sql_sub)
  {
  $result_sub=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_sub);
  $counter=0;
  while(($row_section=mysqli_fetch_array($result_sub))!=false)
    {
        $s_id=$row_section[0];
  			$academic_year=$row_section[1];
  			$register_no=$row_section[2];
  			$student_name=$row_section[3];
  			$student_initial=$row_section[4];
  			$course_id=$row_section[5];
  			$student_name=stripslashes($student_name);
  			$student_initial=stripslashes($student_initial);
        $st_color=$bclass='';
      //  $pcheck=checkstudentacademic($s_id,$course_name_array[$course_id]);
if( $pcheck==1 ) $bclass=' filled';
        /*if( $pcheck==1 )
        {*/
  			if(($counter==0 && $student_id=='') || ($student_id==$s_id))
  			{
  			$student_subject_details=call_student_details($s_id,$course_name_array[$course_id]);
        $st_color=' style="color:#7AB12C;"';
  			}
  			$subject_details.='<button type="button" onclick="getStudent(\''.$s_id.'\')" id="st_'.$s_id.'" class="btn_result'.$bclass.'" '.$st_color.'>'.$register_no.' - '.trim($student_name.' '.$student_initial).'</button>';
  			$counter++;
      //}
    }
  }

  if($student_subject_details=='')
  $student_subject_details="<p class='text-danger'>No details found...</p>";
  return $subject_details."^^^^^".$student_subject_details;
}


function call_student_details($s_id,$academic_year_ref)
{
$sql_stu="SELECT * FROM student_profile_tb WHERE del=1 and id='$s_id' ";
$result_stu=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_stu);

if(mysqli_num_rows($result_stu)>0)
{
  $row_stu=mysqli_fetch_array($result_stu);
  $u_sid=$row_stu['id'];
  $u_admission_no=$row_stu['admission_no'];
  $u_admission_date=$row_stu['admission_date'];
  $u_academic_year=$row_stu['academic_year'];
  $u_admission_source=$row_stu['admission_source'];
  $u_course_id=$row_stu['course_id'];
  $u_uregister_no=$row_stu['uregister_no'];
  $u_register_no=$row_stu['register_no'];
  $u_student_photo =$row_stu['student_photo'];
  $u_student_name=$row_stu['student_name'];
  $u_student_initial=$row_stu['student_initial'];
  $att_category=$row_stu['att_category'];
  $u_sms_mobile=$row_stu['sms_mobile'];
  $bk_ac_no=$row_stu['bk_ac_no'];
  $bk_ac_name =$row_stu['bk_ac_name'];
  $bk_name =$row_stu['bk_name'];
  $bk_branch=$row_stu['bk_branch'];
  $bk_ifsc=$row_stu['bk_ifsc'];
  
  $bk_ac_no=stripslashes($bk_ac_no);
  $bk_ac_name=stripslashes($bk_ac_name);
  $bk_name=stripslashes($bk_name);
  $bk_branch=stripslashes($bk_branch);
  $bk_ifsc=stripslashes($bk_ifsc);




  $sql_course=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT degree_name, department_name, course_duration FROM basic_setup_course_tb WHERE  del=1 AND id="'.$u_course_id.'"');
  $row_course=mysqli_fetch_array($sql_course);
  $degree_name=$row_course['degree_name'];
  $department_name=$row_course['department_name'];
  $course_duration=$row_course['course_duration'];
  $course_name_ref=$row_course['course_name'];
  $degree_name=stripslashes($degree_name);
  $department_name=stripslashes($department_name);
  if(trim($department_name)!='' && trim($department_name)!='-')
  $department_name=' - '.$department_name;
  else
  $department_name='';
  $u_course_name=$degree_name.$department_name;
  $path1="files/student_idcard/".$u_register_no.".png";
  if(file_exists($path1))
  $student_photo_link="<img src='$path1' width=80 height=100 />";




  ////////////////////////////////Admission //////////////////////////////
  $final_student_profile='
  <input type="hidden" name="student_id"  class="input" value="'.$u_sid.'"/>
  <div class="row"><div class="col-sm-12 student_container2">
'.$hd_input_value.'
<section class="panel">
  <header class="panel-heading">
  Student
  </header>
  <div class="row col-sm-12">
  <div class="form">
     <div class="col-sm-6">
     <div class="form-group ">
    <label class="control-label col-sm-4">
      Name
    </label>
    <div class="col-sm-7">
       '.$u_student_name.' '.$u_student_initial.'
    </div>
    </div>

    <div class="form-group ">
    <label class="control-label col-sm-4">
      Roll No
    </label>
    <div class="col-sm-7">
      '.$u_register_no.'
    </div>
    </div>

    <div class="form-group ">
    <label  class="control-label col-sm-4">
      Course <br><br>
    </label>
    <div class="col-sm-8">'.$u_academic_year.' | '.$u_course_name.' </div>
    </div>
    </div>



    <div class="col-sm-6 text-center">
      '.$student_photo_link.'

    </div>
        </div>

  </div>
  </section>
  </div></div>';

   ////////////////////////////////Bank Details////////////////////////////
  $final_student_profile.='<div class="row"><div class="col-sm-12">
  <section class="panel">
  <header class="panel-heading">
  Bank Details
  </header>
  <div class="panel-body">
  <div class="form">
     <div class="col-sm-12">
    <div class="form-group">
    <div class="col-sm-12">
              <table border="0" cellpadding="0" cellspacing="0"  align="left" width="100%">
                  <tr align="center">
                      <th halign="middle" style="padding-left: 10px;">A/c Name</th>
                      <th halign="middle" style="padding-left: 10px;">Bank Name</th>
                      <th align="center" style="padding-left: 10px;">Bank A/c No.</th>
                      <th align="center" style="padding-left: 10px;">Branch</th>
                      <th align="center" style="padding-left: 10px;">IFSC Code</th>
                </tr>
                <tr>
                    <td style="width:1%;padding-left: 10px;"><input name="bk_ac_name" type="text" class="form-control" id="bk_ac_name" maxlength="70" value="'.$bk_ac_name.'" /></td>
                    <td style="width:1%;padding-left: 10px;"><select name="bk_name" id="bk_name"  class="form-control"  ><option value=""  >--Select--</option>';

       $sql_b=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  edu_setup_tb WHERE category="Bank"  AND del=1 ORDER BY category_order ASC');
       while(($row_b=mysqli_fetch_array($sql_b))!=false)
       {
                 $b_id=$row_b['id'];
                 $b_category_name=$row_b['category_name'];
                 $b_category_sname=$row_b['category_sname'];
                 $b_sub_category=$row_b['sub_category'];
                 $b_category_name=stripslashes($b_category_name);
                 $b_category_sname=stripslashes($b_category_sname);
                 $b_sub_category=stripslashes($b_sub_category);

            if($bk_name==$b_id)
            $final_student_profile.="<option value='$b_id'  selected>".htmlentities($b_category_name,ENT_QUOTES)."</option>";
            else
            $final_student_profile.="<option value='$b_id' >".htmlentities($b_category_name,ENT_QUOTES)."</option>";
       }

       $final_student_profile.=' </select></td>
                    </td>
                     <td style="width:1%;padding-left: 10px;"><input name="bk_ac_no" type="text"  class="form-control" id="bk_ac_no"  maxlength="255"  value="'.$bk_ac_no.'" /></td>
                    </td>
                     <td style="width:1%;padding-left: 10px;"><input name="bk_branch" type="text" class="form-control" id="bk_branch" value="'.$bk_branch.'"  maxlength="70" /></td>
                    </td>
                     <td style="width:1%;padding-left: 10px;"><input name="bk_ifsc" type="text" class="form-control" id="bk_ifsc" value="'.$bk_ifsc.'"  maxlength="70"/></td>
                    
                    
                </tr></table></div><br>
    </div>

    </div>
        </div>

  </div>
  </section>
  </div></div>';

 ////////////////////////////////Register //////////////////////////////
 $final_student_profile.='<div class="row"><div class="col-sm-12">
 <section class="panel">
 <header class="panel-heading">
 Salary
 </header>
 <div class="panel-body">
 <div class="form">
  <div class="form-group ">
    <div class="col-sm-12">
    <table cellpadding="3" cellspacing="0" id="ex_mySampleTable" class="table-bordered">
<tr bgcolor="#DDDDDD">
<td width="5%" align="center" height="35">S.No.</td>
<td width="10%" align="center">From</td>
<td width="10%" align="center">To</td>

<td width="10%" align="center">Basic</td>
<td width="10%" align="center">Margin</td>

<td width="10%" align="center">Total</td>
<td width="10%"> </td>
</tr>';

 $sql_group="SELECT * FROM pg_stipend_salary_tb  WHERE del=1 AND s_id='$u_sid' ORDER BY from_date ASC";
 $result_group=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_group);
 if(mysqli_num_rows($result_group)>0)
 {
 $ecounter=0;
 while(($row_group=mysqli_fetch_array($result_group))!=false)
 {
 $g_id=$row_group['id'];
 $g_from_date=$row_group['from_date'];
 $g_to_date=$row_group['to_date'];

 $g_basic_pay=$row_group['basic_pay'];
 $g_basic_margin=$row_group['basic_margin'];
 $g_total_amount=$row_group['total_amount'];

 if($g_from_date && $g_from_date!='0000-00-00')
 $g_from_date=date('m-Y',strtotime($g_from_date));
 else
 $g_from_date='';

 if($g_to_date && $g_to_date!='0000-00-00')
 $g_to_date=date('m-Y',strtotime($g_to_date));
 else
 $g_to_date='';


 $final_student_profile.='<tr>
 	  <td height="30" valign="middle" nowrap="nowrap">'.($ecounter+1).'</td>
 	   <td valign="middle"> <input name="g_id[]" id="g_id[]" type="hidden" value="'.$g_id.'" />
        <input name="from_date[]" id="from_date_'.$ecounter.'" class="form-control calendar" type="text" maxlength="10" placeholder="mm-yyyy"  value="'.$g_from_date.'"  readonly/></td>

 	   <td align="center"><input name="to_date[]" id="to_date_'.$ecounter.'" class="form-control calendar" type="text" maxlength="10" placeholder="mm-yyyy"  value="'.$g_to_date.'"  readonly/></td>

    

        <td align="center"> <input name="basic_pay[]" class="form-control dtime" id="basic_pay_'.$ecounter.'" maxlength="10" value="'.$g_basic_pay.'" onkeyup="validateamount(this); callTotal('.$ecounter.');" autocomplete="off" /> </td>

        <td align="center"> <input name="basic_margin[]" class="form-control dtime" id="basic_margin_'.$ecounter.'" maxlength="10" value="'.$g_basic_margin.'" onkeyup="validateamount(this); callTotal('.$ecounter.');" autocomplete="off" /> </td>

 

 	   <td align="center"> <input name="total_amount[]" class="form-control dtime" type="text" maxlength="10" value="'.$g_total_amount.'" readonly /> </td>

        <td> <a class="btn btn-sm btn-danger padding_8" title="Trash"  data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$g_id.'\'"><i class="icon-trash " ></i></a> </td>
       </tr>';
 $ecounter++;
 }
 }
 else
 {
   $temp_day_str='';
  foreach($days as  $d_label)
  {
  $temp_day_str.='<option value="'.$d_label.'" >'.ucwords($d_label).'</option>';
  }

 $final_student_profile.='<tr>
 	  <td height="30" valign="middle" nowrap="nowrap">1</td>

     <td valign="middle" nowrap="nowrap">
     <input name="from_date[]" id="from_date_0" class="form-control calendar" type="text" maxlength="10" placeholder="mm-yyyy" readonly /></td>

     <td align="center" nowrap="nowrap"><input name="to_date[]" id="to_date_0" class="form-control calendar" type="text" maxlength="10" placeholder="mm-yyyy" readonly /></td>




     <td align="center"> <input name="basic_pay[]" class="form-control dtime" id="basic_pay_0" maxlength="10"  onkeyup="validateamount(this); callTotal(0);" autocomplete="off" /> </td>

     <td align="center"> <input name="basic_margin[]" class="form-control dtime" id="basic_margin_0" maxlength="10" onkeyup="validateamount(this); callTotal(0);" autocomplete="off" /> </td>

   

     <td align="center"> <input name="total_amount[]" class="form-control dtime" type="text" maxlength="10"  readonly /> </td>
     <td></td>
     </tr>';
 }
 $final_student_profile.='
 </table>
 </div>
<br>
  <div class="col-sm-12 text-right">
  <input name="button3" class="btn btn-sm btn-info" onclick="ex_subject_addRow()" title="Add Row" value="+" type="button">
  </div>
  </div>
 </div>
 </div>
 </section>
 </div>


 </div>

  <div class="row">

    <div class="col-sm-12">
    <section class="panel">  <div class="form">
      <div class="form-group ">
    <div class="col-sm-offset-2 col-sm-10 padding-tb15">
          <button class="btn btn-lg btn-danger" name="Submit" type="submit" value="Update">Save</button>
          <input type="hidden" name="form_reset" value="'.date('His').rand(0000,1111).'" />
    </div>  </div>  </div>
    </section>
    </div>
  </div>';





/*   ////////////////////////////////Register //////////////////////////////
  $final_student_profile.='<div class="row"><div class="col-sm-12">
  <section class="panel">
  <header class="panel-heading">
  Hostel
  </header>
    <div class="panel-body">
  <div class="form">
  <div class="form-group "><div class="col-sm-12">
  <table  id="transportTable" class="table table-bordered">
    <tr bgcolor="#CCCCCC">
        <td width="10%" height="30" nowrap >Join</td>
        <td width="15%" nowrap >Block No </td>
        <td width="15%" nowrap >Room No</td>
        <td width="15%" nowrap >From  </td>
        <td width="15%" nowrap >To  </td>
        <td width="5%" nowrap >Discon. </td>
        <td width="20%" nowrap >Reason </td>
        <td width="5%" nowrap >Del </td>
    </tr>
      ';
  $t_sql="select * from hostel_blocks_tb where del=1 ORDER BY block_name ASC";
  $t_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $t_sql);
  $block_name_array=array();
  while(($t_row=mysqli_fetch_array($t_result)))
  {
  $t_bid=$t_row['id'];
  $t_b_id=$t_row['block_id'];
  $t_b_name=$t_row['block_name'];
  $block_name_array[0][]=$t_bid;
  $block_name_array[1][]=trim(($t_b_id?$t_b_id.":":"").' '.$t_b_name);
  }
  $discontinue_reason_array=array('Shifting','Rejoin');
  $to_month_limit='';
  $transport_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], "SELECT * FROM student_hostel_tb WHERE s_id='$u_sid' AND del=1 ORDER BY from_month ASC");
  $tot_count=mysqli_num_rows($transport_result);
  if($tot_count>0)
  {
    $bno=0;
    $rcounter=1;

    while(($transport_rows=mysqli_fetch_array($transport_result))!=false)
    {
      $t_id=$transport_rows['id'];
      $t_block_no=$transport_rows['block_no'];
      $t_room_no=$transport_rows['room_no'];
      $t_from_month=$transport_rows['from_month'];
      $t_to_month=$transport_rows['to_month'];
      $t_hostel_discontinue=$transport_rows['hostel_discontinue'];
      $t_discontinue_reason=$transport_rows['discontinue_reason'];
      $join_reason=$transport_rows['join_reason'];

      $label_name_array=array();
      $label_name_array=array($join_reason, $t_block_no, $t_room_no, date('d-m-Y',strtotime($t_from_month)), date('d-m-Y',strtotime($t_to_month)), $t_hostel_discontinue, $t_discontinue_reason,);
      if($t_hostel_discontinue==1)
      $label_name_array[5]='Yes';
      else
      $label_name_array[5]='-';
      if($t_hostel_discontinue==1 || $tot_count!=($bno+1))
      {
      $disable_option='display:none;';
      }
      else
      {
      $disable_option='';
      $label_name_array[5]='';
      $label_name_array[6]='';
      }
$fee_paid_month=$fee_month_details_array[$t_from_month];

if($disable_option!='' || $tot_count!=$rcounter)
$hide_option=' display:none;';
else {
  $hide_option='';
  $label_name_array[0]='';
  $label_name_array[1]='';
  $label_name_array[2]='';
}


////////////////////Bus Details////////////////////////////
$block_name_details='<select name="block_no[]" id="block_no[]" class="form-control"  style="width:100px;'.$hide_option.'" onchange="CallHostelDetail(this.value , '.$bno.')" >
<option value="">---Select---</option>';
for($b=0;$b<sizeof($block_name_array[0]);$b++)
{
if(trim(strtolower($block_name_array[0][$b]))==trim(strtolower($t_block_no)))
{
  if($label_name_array[1])
  $label_name_array[1]=$block_name_array[1][$b];
  $block_name_details.='<option value="'.$block_name_array[0][$b].'" selected="selected">'.$block_name_array[1][$b].'</option>';
}
else
$block_name_details.='<option value="'.$block_name_array[0][$b].'">'.$block_name_array[1][$b].'</option>';
}
$block_name_details.='</select>';
//////////////////Stopping Details///////////////////////////
$stop_sql="select stoping_details, trip_count from transport_tb where del=1 AND transport_number='$t_block_no'";
$stop_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $stop_sql);
$t_row=mysqli_fetch_array($stop_result);
$t_s_name=$t_row['stoping_details'];
$t_s_count=$t_row['trip_count'];
$room_name_details='<select name="room_no[]" id="room_no[]" class="form-control"  style="width:100px;'.$hide_option.'">
<option value="">---Select---</option>';
$room_query="SELECT * FROM hostel_rooms_tb  where  del =1 AND block_id='$t_block_no' ORDER BY room_id ASC" ;
$room_result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $room_query);
while(($room_rows = mysqli_fetch_array($room_result)) != false)
  {
  $rmid = $room_rows['id'];
  $room_id = $room_rows['room_id'];
  $room_name = $room_rows['room_name'];
  if($t_room_no==$rmid)
  {
    if($label_name_array[2])
    $label_name_array[2]=trim(($room_id?$room_id.":":"").' '.$room_name);
  $room_name_details.='<option value="'.$rmid.'" selected="selected">'.trim(($room_id?$room_id.":":"").' '.$room_name).'</option>';
}
  else
  $room_name_details.='<option value="'.$rmid.'">'.trim(($room_id?$room_id.":":"").' '.$room_name).'</option>';
}

$room_name_details.='</select>';
////////////////Up AND Down/////////////////////////////
$t_hostel_discontinue_details='';
if($t_hostel_discontinue==1)
$t_hostel_discontinue_details=' checked="checked" ';

////////////////////From and To Month////////////////////////////////////////////
$from_month_details='';
$to_month_details='';
if($t_from_month!='0000-00-00' && $t_from_month)
$t_from_month=date('d-m-Y',strtotime($t_from_month));
else
$t_from_month='';
if($t_to_month!='0000-00-00' && $t_to_month)
{
  $to_month_limit=date('d-m-Y',strtotime($t_to_month));
  $t_to_month=date('d-m-Y',strtotime($t_to_month));
}
else
$t_to_month='';

$from_month_details='<input name="from_month[]" id="from_month_'.($rcounter-1).'" class="form-control calendar" size="10" value="'.$t_from_month.'" >';
$to_month_details='<input name="to_month[]" id="to_month_'.($rcounter-1).'" class="form-control calendar" size="10" value="'.$t_to_month.'" >';


if($bno==0)
$join_reason_details='<input type="hidden" name="join_reason[]" id="join_reason[]"/>';
else
{
    $join_reason_details='<select name="join_reason[]" id="join_reason[]" class="form-control" style="width:50px; '.$hide_option.'">';
    if($t_hostel_discontinue_ref==1)
    {
    if($join_reason=='Rejoin')
    $join_reason_details.='<option value="Rejoin" selected="selected">Rejoin</option>';
    else
    $join_reason_details.='<option value="Rejoin">Rejoin</option>';
    }
    else
    {
    if($join_reason=='Shifting')
    $join_reason_details.='<option value="Shifting" selected="selected">Shifting</option>';
    else
    $join_reason_details.='<option value="Shifting">Shifting</option>';
    }
    $join_reason_details.='</select>';
}
$t_hostel_discontinue_ref=$t_hostel_discontinue;
$discontinue_reason_details='';
$style_option='';

if($t_hostel_discontinue==0)
$style_option=' style="visibility:hidden;"';




if($bno%2==1)
$bgcolors=' bgcolor="#F4F4F4" ';
else
$bgcolors='';





//  $sql_feepay="SELECT id FROM   student_fee_academic_tb WHERE del=1 AND academic_year='$a_year' AND admission_no='$s_admin_no' AND fee_id LIKE 't_%' AND fee_type='$fee_paid_month' ORDER BY id DESC ";
//  $row_feepay=mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_feepay));
//  if($row_feepay==0)
//  {
if($rcounter==$tot_count)
$row_feepay_delete='	<a class="btn btn-sm btn-danger padding_8" title="Trash"  data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$t_id.'\'"><i class="icon-trash " ></i></a> ';
//}
//  else
//  {
//  $row_feepay_delete='';
//  }



$rcounter++;
$final_student_profile.='<tr '.$bgcolors.'>
 <td height="40"  id="join_reason_span_'.$bno.'"  nowrap>'.$join_reason_details.$label_name_array[0].'</td>
          <td height="30"  nowrap>
      <input name="t_id[]" type="hidden" class="form-control" id="t_id[]" value="'.$t_id.'"/>
      '.$block_name_details.$label_name_array[1].'</td>
          <td id="room_no_span_'.$bno.'"  nowrap>'.$room_name_details.$label_name_array[2].'</td>
          <td nowrap>'.$from_month_details.'</td>
          <td nowrap>'.$to_month_details.'</td>
          <td nowrap align="center"><input  name="hostel_discontinue['.$bno.']"  id="hostel_discontinue['.$bno.']" type="checkbox" value="1" '.$t_hostel_discontinue_details.' onclick="call_discon('.$bno.')"  style="'.$disable_option.'"/> '.$label_name_array[5].'</td>
          <td id="discontinu_span_'.$bno.'" '.$style_option.' nowrap><input type="text" name="discontinue_reason[]" id="discontinue_reason[]" class="form-control" value="'.$t_discontinue_reason.'" size="20"  style="'.$disable_option.'"/>'.$label_name_array[6].'</td>
      <td>'.$row_feepay_delete.'</td>
        </tr>';
    $bno++;
  }

   }
   else
   {
////////////////////Bus Details////////////////////////////
$block_name_details='<select name="block_no[]" id="block_no[]" class="form-control"   onchange="CallHostelDetail(this.value , 0)"><option value="">---Select---</option>';
for($b=0;$b<sizeof($block_name_array[0]);$b++)
$block_name_details.='<option value="'.$block_name_array[0][$b].'">'.$block_name_array[1][$b].'</option>';
$block_name_details.='</select>';
//////////////////Stopping Details///////////////////////////
$room_name_details='<select name="room_no[]" id="room_no[]" class="form-control"  ><option value="">---Select---</option> </select>';
////////////////////From and To Month////////////////////////////////////////////
$from_month_details='';
$to_month_details='';

$from_month_details='<input name="from_month[]" id="from_month_0" class="form-control calendar" size="10" >';
$to_month_details='<input name="to_month[]" id="to_month_0" class="form-control calendar" size="10" >';





$final_student_profile.='<tr>
          <td height="40" id="join_reason_span_0"><input type="hidden" name="join_reason[]" id="join_reason[]"/></td>
          <td height="30">'.$block_name_details.'</td>
          <td id="room_no_span_0">'.$room_name_details.'</td>
          <td>'.$from_month_details.'</td>
          <td>'.$to_month_details.'</td>
      <td><input  name="hostel_discontinue[0]" id="hostel_discontinue[0]" type="checkbox" value="1"  onclick="call_discon(0)" /></td>
     <td id="discontinu_span_0"  style="visibility:hidden;" nowrap>
     <input type="text" name="discontinue_reason[]" id="discontinue_reason[]" class="form-control" size="20" /></td>
     <td></td>
        </tr>';

   }



////////////////////Bus Details////////////////////////////
$transport_name_temp='<option value="">---Select---</option>';
for($b=0;$b<sizeof($block_name_array[0]);$b++)
$transport_name_temp.='<option value="'.$block_name_array[0][$b].'">'.$block_name_array[1][$b].'</option>';
$transport_name_temp.='</select>';



  $final_student_profile.='
</table>
  <textarea name="blockname_details" id="blockname_details" style="width:10px; height:10px; display:none;">'.htmlentities($transport_name_temp).'</textarea>
  <textarea name="monthname_details" id="monthname_details" style="width:10px; height:10px; display:none;">'.htmlentities($month_details_temp).'</textarea>

    <div class="col-sm-12 text-right">
    ';
if($to_month_limit!='')
$final_student_profile.='<input name="button" type="button" class="btn btn-sm btn-info" onclick="addRow()" value="+" />';
    $final_student_profile.='
  </div>
  </div>
  </div>
  </div>
  </div>
  </section>
  </div>
  </div>

  <div class="row">

    <div class="col-sm-12">
    <section class="panel">  <div class="form">
      <div class="form-group ">
    <div class="col-sm-offset-2 col-sm-10 padding-tb15">
          <button class="btn btn-lg btn-danger" name="Submit" type="submit" value="Update">Save</button>
          <input type="hidden" name="form_reset" value="'.date('His').rand(0000,1111).'" />
    </div>  </div>  </div>
    </section>
    </div>
  </div>

  ';*/


return  $final_student_profile;



}



return  '';
}








?>
