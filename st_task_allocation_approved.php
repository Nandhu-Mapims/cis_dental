<?PHP 
session_start();
if (!$_SESSION['empusername_login']) {
    header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
ini_set('max_execution_time', '20'); 
include('widget.php');
include('task_config.php');
$a_username = $_SESSION['empusername_login'];
//Sub task Hide ///$email_postion_search_str = getMemberCurrent($a_username); 
$email_postion_search_str = getMemberCurrent($a_username);
$file = file_get_contents('assets/json/uploadconfig.json', true);
$output_config = (array) json_decode($file, true);
$images_config = array();
$images_config = $output_config['images'];
//$images_config_label = join($images_config, ", ");
$images_config_label = implode(" ", $images_config);
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data = addslashes($bs_post_data);
$a_user_ip = "";
$a_user_os = "";
$show_manage_task = 1;
$url_ref = "st_task_allocation_approved.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['Submit'] == 'Save' || $_POST['Submit'] == 'SaveandEmail') {
        $show_manage_task = 0;
        $form_reset = $_POST['form_reset'];
        if ($_SESSION['check_form_submit'] !=$form_reset) {
            $_SESSION['check_form_submit'] = $form_reset;
            $task_id = $_POST['task_id'];
            $task_sid = $_POST['task_sid'];
            $task_id_ref = $_POST['task_id_ref'];
            $task_name = $_POST['task_name'];
            $client_name = $_POST['client_name'];
            $start_date = $_POST['start_date'];
            $target_date = $_POST['target_date'];
            $priority = $_POST['priority'];
            $staff_id = $_POST['staff_id'];
            $sub_task = $_POST['sub_task'];
            $sub_taskid = $_POST['sub_taskid'];
            $from_date = $_POST['from_date'];
            $to_date = $_POST['to_date'];
            $sub_task_id = $_POST['sub_task_id'];
            $sub_task = $_POST['sub_task'];
            $stask_type = $_POST['stask_type'];
            $stask_report = $_POST['stask_report'];
            $sms = $_POST['sms'];
            $sub_taskid = $_POST['sub_taskid'];
            $subtask_description = $_POST['subtask_description'];
            $agenda_id = $_POST['agenda_id'];
            $agenda_date = $_POST['agenda_date'];
            $agenda_duration = $_POST['agenda_duration'];
            $agenda_title = $_POST['agenda_title'];
            $agenda_whom = $_POST['agenda_whom'];
            $part_id = $_POST['part_id'];
            $part_participator = $_POST['part_participator'];
            $part_member = $_POST['part_member'];
            $part_member_count = $_POST['part_member_count'];
            $part_register = $_POST['part_register'];
            $part_amount = $_POST['part_amount'];
            $part_member_acount = $_POST['part_member_acount'];
            $part_aregister = $_POST['part_aregister'];
            $part_aamount = $_POST['part_aamount'];
            $circular_notes = $_POST['circular_notes'];
            $circular_copyto = $_POST['copyto_dept'];
            $minutes_meeting = $_POST['minutes_meeting'];
            $web_content = $_POST['web_content'];
            //$web_gallery=$_POST['web_gallery'];
            $hd_web_gallery = $_POST['wg_hd_img'];
            $web_facebook = $_POST['web_facebook'];
            $web_twitter = $_POST['web_twitter'];
            $web_instagram = $_POST['web_instagram'];
            $web_youtube = $_POST['web_youtube'];
            $organ_id = $_POST['organ_id'];
            $organ_organization = $_POST['organ_organization'];
            $organ_name = $_POST['organ_name'];
            $organ_amount = $_POST['organ_amount'];
            $organ_aamount = $_POST['organ_aamount'];
            $hd_organ_logo = $_POST['organ_hd_img'];
            $photo_id = $_POST['photo_id'];
            $photo_title = $_POST['photo_title'];
            
            $cg_name = $_POST['cg_name'];
            $cg_designation = $_POST['cg_designation'];
            $cg_organisation = $_POST['cg_organisation'];
            $cg_mobile = $_POST['cg_mobile'];
            $cg_email = $_POST['cg_email'];
            $cg_subject = $_POST['cg_subject'];
            $cg_about = $_POST['cg_about']; 
            $cg_id = $_POST['cg_id']; 
            
            
            $mm_agenda_id = $_POST['mm_agenda_id']; 
            $mm_agenda_title = $_POST['mm_agenda_title'];
             

             
            $letter_id = $_POST['letter_id'];
            $letter_title = $_POST['letter_title'];
            $letter_title_ref = $_POST['letter_title_ref'];
            $letter_responsibility = $_POST['letter_responsibility'];
            $letter_description = $_POST['letter_description'];
            
            $closed_status = $_POST['closed_status'];
            $completed_date = $_POST['completed_date'];
            $task_remarks = $_POST['task_remarks'];
            $task_email=$_POST['task_email'];
            
            $t_committee = implode(',',$_POST['att_committee']);
            $t_attendees = implode(',',$_POST['att_staff']);

            
            $event_logo =addslashes($_POST['hd_event_logo']);
            $event_invitation =addslashes($_POST['hd_event_invitation']);       
            $event_moto =addslashes($_POST['event_moto']);
            $circular_agenda = $_POST['circular_agenda'];
            $mm_attachment= implode(',',$_POST['hd_mattach']); 
             if(isset($circular_agenda))
            $circular_agenda=1;
            else
            $circular_agenda=0;
             
            if($completed_date)
            $completed_date=date('Y-m-d',strtotime($completed_date)); 
            $closed_status=addslashes($closed_status);
            $task_remarks=addslashes($task_remarks);
            $task_email=addslashes($task_email);
            if($closed_status=='Open')
            {
                $completed_date='0000-00-00';
                $task_remarks='';
            }



            /****Gallaery **
$gallery_array = sizeof($_FILES['web_gallery']['name']);
$web_gallery_att='';
for($i=0;$i<$gallery_array;$i++)
{
$so_picture1= $_FILES['web_gallery']['name'][$i];
$path_info = pathinfo($_FILES['web_gallery']['name'][$i]);
if (in_array(strtolower($path_info['extension']),$images_config))
{
$fileName = $_FILES['web_gallery']['name'][$i];
//generate random number
$random_digit=date('dmyHis').rand('1000','9999').'.';
$new_file_name=$random_digit.strtolower($path_info['extension']);
$path= "/home/apdchedu/public_html/download/task/".$new_file_name;
if(copy($_FILES['web_gallery']['tmp_name'][$i], $path))
{
  $attachment =$new_file_name; 
$hd_web_gallery[]=$attachment;
}
}//If
}//for
$web_gallery_list=implode(',',$hd_web_gallery); */
            if ($start_date)
                $start_date = date('Y-m-d H:i:s', strtotime($start_date));
            if ($target_date)
                $target_date = date('Y-m-d H:i:s', strtotime($target_date));
            $task_name = addslashes($task_name);
            $task_name = strtoupper($task_name);
            $task_id = addslashes($task_id);
            $client_name = addslashes($client_name);
            $priority = addslashes($priority);
            $circular_notes = addslashes($circular_notes);
            $circular_copy_list = implode(',', $circular_copyto);
            $minutes_meeting = addslashes($minutes_meeting);
            $mm_attachment = addslashes($mm_attachment);
            $web_content = addslashes($web_content);
            $minutes_meeting = str_replace("../images/", $bs_site_url . "/images/", $minutes_meeting);
            $web_content = str_replace("../images/", $bs_site_url . "/images/", $web_content);
            $employee_list = implode(',', $staff_id);
            $final_task_id_ref='';
            if ($task_id_ref == 'Add_New_Task' || substr($task_id_ref, 0, 2) == 'a_') {
                $ref_id = substr($task_id_ref, 2);
                $opt = 'Add';
                $task_id_replace = '';
                $task_id_find = $task_id;
                $sql_query = "SELECT task_id  FROM t_task_allocation WHERE del=1 ORDER BY substr(task_id,3)+0 DESC LIMIT 0,1";
                $results = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
                $rows = mysqli_fetch_array($results);
                $task_id = $rows[0];
                $task_id = substr($task_id, 2);
                $task_id++;
                if ($task_id == 0) $task_id = 1;
                $task_id = JOB_ID . str_pad($task_id, 2, '0', STR_PAD_LEFT);
                $task_id_replace = $task_id;
                if ($circular_notes) $circular_created = date("Y-m-d");
                if ($minutes_meeting) $minutes_created = date("Y-m-d");
                if ($event_logo) $event_logo_created = date("Y-m-d");
                if ($event_invitation) $event_invitation_created = date("Y-m-d");
                 
                $sql = "INSERT INTO t_task_allocation(staff_id, task_id, task_name, client_id, start_date, target_date, priority, ref_id,  circular_notes, circular_copyto,
                circular_created, minutes_meeting, minutes_created, minutes_attach, event_logo, event_moto, event_logo_created, event_invitation, event_invitation_created, circular_agenda, t_committee, t_attendees, 
                status, closed_date, remarks, t_email, created_dt, created_ip, created_by) VALUES 
                ( '$employee_list',  '$task_id', '$task_name', '$client_name', '$start_date', '$target_date', '$priority', '$ref_id',  '$circular_notes', 
                '$circular_copy_list', '$circular_created', '$minutes_meeting','$minutes_created', '$mm_attachment', '$event_logo',
                '$event_moto','$event_logo_created', '$event_invitation','$event_invitation_created', '$circular_agenda', '$t_committee', '$t_attendees', '$closed_status', '$completed_date', '$task_remarks', '$task_email', '$a_user_dt', '$a_user_ip', '$a_username')";
                $result = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
                if ($result) {
                    $sql = 'SELECT id FROM t_task_allocation WHERE del=1 AND task_id="' . $task_id . '"  AND client_id="' . $client_name . '"  AND created_dt="' . $a_user_dt . '" AND created_ip="' . $a_user_ip . '" AND created_by="' . $a_username . '"  ORDER BY id DESC';
                    $result = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
                    $row = mysqli_fetch_array($result);
                    $task_id_ref = $row[0];
                    $final_task_id_ref=$task_id_ref;
                    mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE tv_academic_event  SET  ref_id= "' . $task_id_ref . '"  where id = "' . $ref_id . '"');
                    /*Media Content*/
                    $sql_query_media = "INSERT INTO t_task_allocation_media(t_task_allocation_id,  web_content, web_gallery, web_facebook, web_twitter, web_instagram, web_youtube,  created_dt, created_ip, created_by) VALUES ( '$task_id_ref',  '$web_content', '$web_gallery_list', '$web_facebook', '$web_twitter', '$web_instagram', '$web_youtube', '$a_user_dt', '$a_user_ip', '$a_username')";
                    $result_media = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_media);
                    /*Agenda*/
                    for ($d = 0; $d < sizeof($agenda_date); $d++) {
                        if ($agenda_date[$d] !='')
                            $agenda_date[$d] = date('Y-m-d H:i:s', strtotime($agenda_date[$d]));
                        $agenda_duration[$d] = addslashes($agenda_duration[$d]);
                        $agenda_title[$d] = addslashes($agenda_title[$d]);
                        $agenda_whom[$d] = addslashes($agenda_whom[$d]);
                        if($agenda_title[$d] !=""){
                        if ($agenda_id[$d] !="")
                            $sql_query_agenda = 'UPDATE t_task_allocation_agenda  SET agenda_date= "' . $agenda_date[$d] . '",agenda_duration= "' . $agenda_duration[$d] . '",agenda_title= "' . $agenda_title[$d] . '",agenda_whom= "' . $agenda_whom[$d] . '"  where id = "' . $agenda_id[$d] . '"';
                        else
                            $sql_query_agenda = "INSERT INTO t_task_allocation_agenda(t_task_allocation_id,  agenda_date, agenda_duration, agenda_title, agenda_whom,  created_dt, created_ip, created_by) VALUES ( '$task_id_ref',  '$agenda_date[$d]', '$agenda_duration[$d]', '$agenda_title[$d]', '$agenda_whom[$d]', '$a_user_dt', '$a_user_ip', '$a_username')";
                        $result_agenda = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_agenda);
                        }
                    }
                     /*MM Agenda*/
                     
    
                    for ($d = 0; $d < sizeof($mm_agenda_title); $d++) {
                       
                        $mm_agenda_title[$d] = addslashes($mm_agenda_title[$d]);
                        $mm_agenda_id[$d] = addslashes($mm_agenda_id[$d]);
                        if($mm_agenda_title[$d] !=""){
                        if ($mm_agenda_id[$d] !="")
                            $sql_query_agenda = 'UPDATE t_task_allocation_mmagenda  SET  agenda_title= "' . $mm_agenda_title[$d] . '",  where id = "' . $mm_agenda_id[$d] . '"';
                        else
                            $sql_query_agenda = "INSERT INTO t_task_allocation_mmagenda(t_task_allocation_id, agenda_title,  created_dt, created_ip, created_by) VALUES 
                            ( '$task_id_ref',   '$mm_agenda_title[$d]',   '$a_user_dt', '$a_user_ip', '$a_username')";
                        $result_agenda = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_agenda);
                        }
                    }
                    /*Participator*/
                    for ($p = 0; $p < sizeof($part_participator); $p++) {
                        $part_participator[$p] = addslashes($part_participator[$p]);
                        $part_member[$p] = addslashes($part_member[$p]);
                        $part_member_count[$p] = addslashes($part_member_count[$p]);
                        $part_member_acount[$p] = addslashes($part_member_acount[$p]);
                        if (isset($part_register[$p])) {
                            $part_register[$p] = 1;
                            $part_amount[$p] = $part_amount[$p];
                        } else {
                            $part_register[$p] = 0;
                            $part_amount[$p] = 0;
                        }
                        if (isset($part_aregister[$p])) {
                            $part_aregister[$p] = 1;
                            $part_aamount[$p] = $part_aamount[$p];
                        } else {
                            $part_aregister[$p] = 0;
                            $part_aamount[$p] = 0;
                        }
                         if($part_member[$p] !=""){
                        if ($part_id[$p] !="")
                            $sql_query_part = 'UPDATE t_task_allocation_participator  SET participator_id = "' . $part_participator[$p] . '",participator_member= "' . $part_member[$p] . '",participator_count= "' . $part_member_count[$p] . '",participator_registration= "' . $part_register[$p] . '",participator_amount = "' . $part_amount[$p] . '",participator_acount= "' . $part_member_acount[$p] . '",participator_aregistration= "' . $part_aregister[$p] . '",participator_aamount = "' . $part_aamount[$p] . '"  where id = "' . $part_id[$p] . '"';
                        else
                            $sql_query_part = "INSERT INTO t_task_allocation_participator(t_task_allocation_id,  participator_id ,participator_member , participator_count,participator_registration, participator_amount, participator_acount,participator_aregistration,participator_aamount,  created_dt, created_ip, created_by) VALUES ( '$task_id_ref',  '$part_participator[$p]', '$part_member[$p]', '$part_member_count[$p]', '$part_register[$p]', '$part_amount[$p]','$part_member_acount[$p]', '$part_aregister[$p]','$part_aamount[$p]', '$a_user_dt', '$a_user_ip', '$a_username')";
                        $result_part = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_part);
                         }
                    }
                    /*Organization*/
                    for ($o = 0; $o < sizeof($organ_organization); $o++) {
                        $organ_organization[$o] = addslashes($organ_organization[$o]);
                        $organ_name[$o] = addslashes($organ_name[$o]);
                        $organ_amount[$o] = addslashes($organ_amount[$o]);
                        $organ_aamount[$o] = addslashes($organ_aamount[$o]); 
                        $organ_logo =addslashes($_POST['hd_organ_logo_'.$o]);
                        if($organ_name[$o] !=""){
                        if ($organ_id[$o] !="")
                            $sql_query_organ = 'UPDATE t_task_allocation_organization  SET organization_id = "' . $organ_organization[$o] . '",organ_name= "' . $organ_name[$o] . '",organ_logo= "' . $organ_logo . '",organ_amount= "' . $organ_amount[$o] . '",organ_aamount= "' . $organ_aamount[$o] . '"  where id = "' . $organ_id[$o] . '"';
                        else
                            $sql_query_organ = "INSERT INTO t_task_allocation_organization(t_task_allocation_id,  organization_id ,organ_name , organ_logo, organ_amount,organ_aamount, created_dt, created_ip, created_by) VALUES ( '$task_id_ref',  '$organ_organization[$o]', '$organ_name[$o]', '$organ_logo', '$organ_amount[$o]', '$organ_aamount[$o]', '$a_user_dt', '$a_user_ip', '$a_username')";
                            $result_organ = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_organ);
                         }
                    }
                    /*Photo Gallery*/
                    for ($g = 0; $g < sizeof($photo_title); $g++) {
                        $photo_title[$g] = addslashes($photo_title[$g]); 
                        $hd_photo_pictures=$_POST['hd_photo_pictures_' . $g];
                        $photo_pictures_list = implode(',', $hd_photo_pictures);
                         if($photo_title[$g] !=""){
                        if ($photo_id[$g] !="")
                            $sql_query_photo = 'UPDATE t_task_allocation_photo  SET photo_title= "' . $photo_title[$g] . '",photo_pictures= "' . $photo_pictures_list . '",del=1  where id = "' . $photo_id[$g] . '"';
                        else
                            $sql_query_photo = "INSERT INTO t_task_allocation_photo(t_task_allocation_id,  photo_title , photo_pictures,  created_dt, created_ip, created_by) VALUES ( '$task_id_ref',   '$photo_title[$g]', '$photo_pictures_list', '$a_user_dt', '$a_user_ip', '$a_username')";
                        $result_photo = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_photo);
                         }
                    }
                    /*SubTask*/
                    for ($i = 0; $i < sizeof($sub_task_id); $i++) {
                        if ($from_date[$i] !='')
                            $from_date[$i] = date('Y-m-d H:i:s', strtotime($from_date[$i]));
                        if ($to_date[$i] !='')
                            $to_date[$i] = date('Y-m-d H:i:s', strtotime($to_date[$i]));
                        $sub_task[$i] = addslashes($sub_task[$i]);
                        $assign_emp = 'emp_assign_' . $i;
                        $assign_emp_temp = array();
                        $assign_emp_temp = $_POST[$assign_emp];
                        $assign_emp = implode(',', $assign_emp_temp);
                        $part_emp = 'emp_part_' . $i;
                        $part_emp_temp = array();
                        $part_emp_temp = $_POST[$part_emp];
                        $part_emp = implode(',', $part_emp_temp);
                        $sms[$i] = $sms[$i];
                        $subtask_description[$i] = addslashes($subtask_description[$i]);
                        $stask_type[$i] = addslashes($stask_type[$i]);
                        $stask_report[$i] = addslashes($stask_report[$i]);
                        if ($sub_task_id[$i]) {
                            $sql_ttype = mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT title  FROM  t_task_type WHERE del=1 AND  t_type="worktype" AND id="' . $stask_type[$i] . '"');
                            $row_ttype = mysqli_fetch_array($sql_ttype);
                            $ttype_name = $row_ttype['title'];
                            $date_str = '';
                            $c_from_date[$i] = date('d-m-y', strtotime($from_date[$i]));
                            $c_to_date[$i] = date('d-m-y', strtotime($to_date[$i]));
                            if ($c_from_date[$i] !=$c_to_date[$i]) {
                                if ($from_date[$i] !='0000-00-00 00:00:00' && $from_date[$i])
                                    $date_str = date('d-m-Y h:i a', strtotime($from_date[$i]));
                                if ($to_date[$i] !='0000-00-00 00:00:00' && $to_date[$i])
                                    $date_str .= ($date_str ? ' - ' : '') . date('d-m-y h:i a', strtotime($to_date[$i]));
                            } else {
                                if ($from_date[$i] !='0000-00-00 00:00:00' && $from_date[$i])
                                    $date_str = date('d-m-Y h:i a', strtotime($from_date[$i]));
                                if ($to_date[$i] !='0000-00-00 00:00:00' && $to_date[$i])
                                    $date_str .= ($date_str ? ' - ' : '') . date('h:i a', strtotime($to_date[$i]));
                            }
                            $f_event_date = $date_str;
                            if ($task_id_replace)
                                $sub_task_id[$i] = str_replace($task_id_find, $task_id_replace, $sub_task_id[$i]);
                            $sql_query = "INSERT INTO t_task_sub_allocation(task_id, sub_task_id, sub_task_name, task_type, report_type, sub_task_details, start_date, target_date, staff_id, staff_participant,  created_dt, created_ip, created_by) VALUES ('$task_id_ref',  '$sub_task_id[$i]', '$sub_task[$i]', '$stask_type[$i]', '$stask_report[$i]', '$subtask_description[$i]',  '$from_date[$i]', '$to_date[$i]', '$assign_emp', '$part_emp', '$a_user_dt', '$a_user_ip', '$a_username') ";
                            //echo $sql_query;
                            $result_sub = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
                        }
                        ////////////////SMS Part///////////////
                        if ($sms[$i] == 1) {
                           // echo "inside";
                            $sms_title_allow = array(1 => 'Staff Manage Task');
                            $sms_allow = mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM sms_config_tb WHERE del=1 AND c_status=1 AND c_title="' . $sms_title_allow[1] . '"')) + 0;
                            if ($sms_allow > 0) {
                                //include_once('sms_sender.php');
                                include_once('whatsapp_api.php');
                                //$template_id='committee002';
                                $sms_mobile_no_list = '';
                                for ($s = 0; $s < sizeof($assign_emp_temp); $s++) {
                                    $sql_section = mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT mobile_1,staff_id FROM  staff_profile_tb WHERE del=1 AND staff_id="' . $assign_emp_temp[$s] . '"');
                                    $row_section = mysqli_fetch_array($sql_section);
                                    //$sms_mobile_no = $row_section['mobile_1'];
                                    $sms_staff_id = $row_section['staff_id'];
                                    //$sms_message = "Dear Staff, Sub task alloted for $task_name |  $ttype_name on  $f_event_date -Principal";
                                    //sendSMS($sms_mobile_no, $sms_message, '');
                                    $template_id='committee002';
                                   	$sms_mobile_no='8220200468';
                               $sms_message=array($task_name,$ttype_name,$f_event_date);  	
			     /*sendSMS($sms_mobile_no,$sms_message,'');    */
			    $obj->sendWhatsappFile($sms_mobile_no,$sms_message,$template_id,'');
                                    $sql = "INSERT INTO sms_message_tb (register_no, mobile_no, message_type, sample_message, created_dt,created_ip, created_by) VALUES ('$sms_staff_id', '$sms_mobile_no', 'Approve Event', '$sms_message', '$a_user_dt', '$a_user_ip', '$a_username')";
                                    $result = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
                                }
                            }
                        }
                        //////////////////////////////////
                    }
                    /////////////////////Letter////////////////
                    for ($d = 0; $d < sizeof($letter_title); $d++) {
                        //if($letter_title[$d]=='Other')
                        //$letter_title[$d]=$letter_title_ref[$d];
                        
                        $letter_id[$d] = trim(addslashes($letter_id[$d]));
                        $letter_title[$d] = trim(addslashes($letter_title[$d])); 
                        $letter_responsibility[$d] = trim(addslashes($letter_responsibility[$d])); 
                        $letter_description[$d] = addslashes($letter_description[$d]);
                        if($letter_description[$d] || $letter_responsibility[$d]){
                            if ($letter_id[$d] !=""){
                                $result_agenda = mysqli_query($GLOBALS["__CIS_MYSQLI"],  'UPDATE t_task_allocation_letter  SET 
                                letter_title= "' . $letter_title[$d] . '",
                                letter_incharge= "' . $letter_responsibility[$d] . '",
                                letter_description= "' . $letter_description[$d] . '", 
                                updated_by= "' . $a_username . '",
                                updated_ip= "' . $a_user_ip . '", 
                                updated_dt = "' . $a_user_dt . '" 
                                where id = "' . $letter_id[$d] . '" AND t_task_allocation_id= "'.$task_id_ref.'" ');
                            }
                            else{
                               $result_agenda = mysqli_query($GLOBALS["__CIS_MYSQLI"],  "INSERT INTO t_task_allocation_letter
                                (t_task_allocation_id,  letter_title, letter_incharge, letter_description,  created_dt, created_ip, created_by) VALUES 
                                ( '$task_id_ref',  '$letter_title[$d]', '$letter_responsibility[$d]', '$letter_description[$d]', '$a_user_dt', '$a_user_ip', '$a_username')");
                            }
                        }
                    }
                    
                    /////////////////////Chief Guest////////////////
                    for ($d = 0; $d < sizeof($cg_name); $d++) {
                        //if($letter_title[$d]=='Other')
                        //$letter_title[$d]=$letter_title_ref[$d];
                        
                        $f_cg_name = trim(addslashes($cg_name[$d]));
                        $f_cg_designation = trim(addslashes($cg_designation[$d])); 
                        $f_cg_organisation = trim(addslashes($cg_organisation[$d])); 
                        $f_cg_mobile = addslashes($cg_mobile[$d]);
                        $f_cg_email = addslashes($cg_email[$d]);
                        
                        $f_cg_subject = addslashes($cg_subject[$d]);
                        $f_cg_about = addslashes($cg_about[$d]); 
                        $f_cg_id = addslashes($cg_id[$d]);
                        $f_cg_photo=addslashes($_POST['hd_cg_photo_'.$d]);
                          
                        if($f_cg_name){
                            if ($f_cg_id !=""){
                                $result_agenda = mysqli_query($GLOBALS["__CIS_MYSQLI"],  'UPDATE t_task_allocation_cguest  SET 
                                name= "' . $f_cg_name. '",
                                designation= "' . $f_cg_designation. '",
                                organisation= "' . $f_cg_organisation. '",
                                mobile= "' . $f_cg_mobile. '",
                                email= "' . $f_cg_email. '",
                                title= "' . $f_cg_subject. '",
                                about= "' . $f_cg_about. '",
                                photo= "' . $f_cg_photo. '", 
                                updated_by= "' . $a_username . '",
                                updated_ip= "' . $a_user_ip . '", 
                                updated_dt = "' . $a_user_dt . '" 
                                where id = "' . $f_cg_id . '" AND t_task_allocation_id= "'.$task_id_ref.'" ');
                            }
                            else{
                               $result_agenda = mysqli_query($GLOBALS["__CIS_MYSQLI"],  "INSERT INTO t_task_allocation_cguest
                                (t_task_allocation_id, name, designation, organisation, mobile, email, title, about, photo, created_dt, created_ip, created_by) VALUES 
                                ( '$task_id_ref',  '$f_cg_name', '$f_cg_designation', '$f_cg_organisation', '$f_cg_mobile', '$f_cg_email', '$f_cg_subject', '$f_cg_about', '$f_cg_photo',  '$a_user_dt', '$a_user_ip', '$a_username')");
                            }
                        }
                    }
                    
                     
            
                    
                    
            
                }
            } else if ($task_id_ref && is_numeric($task_id_ref)) {
                
                $final_task_id_ref=$task_id_ref;
                $opt = 'Update';
                $res_min = mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT minutes_created,circular_created,event_logo_created,event_invitation_created FROM t_task_allocation WHERE del=1 AND id ="' . $task_id_ref . '" ');
                $row_min = mysqli_fetch_array($res_min);
                $min_date = $row_min[0];
                $cir_date = $row_min[1];
                 $elogo_date = $row_min[2];
                 $einvitation_date = $row[3];
                if ($min_date == '0000-00-00')
                    if ($minutes_meeting) {
                        $minutes_created = date("Y-m-d");
                        $min_created = 'minutes_created="' . $minutes_created . '",';
                    } else {
                        $min_created = '';
                    }
                if ($cir_date == '0000-00-00')
                    if ($circular_notes) {
                        $circular_created = date("Y-m-d");
                        $cir_created = 'circular_created="' . $circular_created . '",';
                    } else {
                        $cir_created = '';
                    }
                   if ($elogo_date == '0000-00-00')
                    if ($event_logo) {
                        $event_logo_created = date("Y-m-d");
                        $elogo_created = 'event_logo_created="' . $event_logo_created . '",';
                    } else {
                        $elogo_created = '';
                    }  
                   if ($einvitation_date == '0000-00-00')
                    if ($event_invitation) {
                        $event_invitation_created = date("Y-m-d");
                        $einvitation_created = 'event_invitation_created="' . $event_invitation_created . '",';
                    } else {
                        $einvitation_created = '';
                    } 

            
                $sql = 'UPDATE t_task_allocation SET
                task_name= "' . $task_name . '", 
                start_date= "' . $start_date . '",  
                target_date= "' . $target_date . '", 
                priority= "' . $priority . '",
                staff_id= "' . $employee_list . '",
                circular_notes= "' . $circular_notes . '",
                circular_agenda= "' . $circular_agenda . '",
                circular_copyto= "' . $circular_copy_list . '",
                minutes_meeting= "' . $minutes_meeting . '",
                minutes_attach= "' . $mm_attachment . '",
                event_logo= "' . $event_logo . '",
                event_invitation= "' . $event_invitation . '",
                event_moto= "' . $event_moto . '", 
                ' . $min_created . '
                ' . $cir_created . '
                ' . $elogo_created . '
                ' . $einvitation_created . '
                status= "' . $closed_status . '",
                closed_date= "' . $completed_date . '",
                remarks= "' . $task_remarks . '",
                t_email= "' . $task_email . '", 
                t_committee="' .$t_committee. '", 
                t_attendees="' .$t_attendees. '",
                updated_by= "' . $a_username . '",
                updated_ip= "' . $a_user_ip . '", 
                updated_dt = "' . $a_user_dt . '" 
                where id ="' . $task_id_ref . '"'; 
                $result = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
                /*** Media ***/
                $res_med = mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id FROM t_task_allocation_media WHERE del=1 AND t_task_allocation_id="' . $task_id_ref . '" ');
                $row_med = mysqli_num_rows($res_med);
                if ($web_content[$d] !=''){
                if ($row_med > 0)
                    $sql_query_media = 'UPDATE t_task_allocation_media  SET web_content= "' . $web_content . '",web_gallery= "' . $web_gallery_list . '",web_facebook= "' . $web_facebook . '",web_twitter= "' . $web_twitter . '",web_instagram= "' . $web_instagram . '",web_youtube= "' . $web_youtube . '"  where t_task_allocation_id = "' . $task_id_ref . '"';
                else
                    $sql_query_media = "INSERT INTO t_task_allocation_media(t_task_allocation_id,  web_content, web_gallery, web_facebook, web_twitter, web_instagram, web_youtube,  created_dt, created_ip, created_by) VALUES ( '$task_id_ref',  '$web_content', '$web_gallery_list', '$web_facebook', '$web_twitter', '$web_instagram', '$web_youtube', '$a_user_dt', '$a_user_ip', '$a_username')";
                $result_media = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_media);
               }
                /*Agenda*/
                mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE t_task_allocation_agenda SET del= "0",  updated_by= "' . $a_username . '", updated_ip= "' . $a_user_ip . '", updated_dt = "' . $a_user_dt . '" where t_task_allocation_id ="' . $task_id_ref . '" AND del=1');
                for ($d = 0; $d < sizeof($agenda_date); $d++) {
                    if ($agenda_date[$d] !='')
                        $agenda_date[$d] = date('Y-m-d H:i:s', strtotime($agenda_date[$d]));
                    $agenda_duration[$d] = addslashes($agenda_duration[$d]);
                    $agenda_title[$d] = addslashes($agenda_title[$d]);
                    $agenda_whom[$d] = addslashes($agenda_whom[$d]);
                    if($agenda_title[$d]!=""){
                    if ($agenda_id[$d] !="")
                        $sql_query_agenda = 'UPDATE t_task_allocation_agenda  SET agenda_date= "' . $agenda_date[$d] . '",agenda_duration= "' . $agenda_duration[$d] . '",agenda_title= "' . $agenda_title[$d] . '",agenda_whom= "' . $agenda_whom[$d] . '",del=1  where id = "' . $agenda_id[$d] . '"';
                    else
                        $sql_query_agenda = "INSERT INTO t_task_allocation_agenda(t_task_allocation_id,  agenda_date, agenda_duration, agenda_title, agenda_whom,  created_dt, created_ip, created_by) VALUES ( '$task_id_ref',  '$agenda_date[$d]', '$agenda_duration[$d]', '$agenda_title[$d]', '$agenda_whom[$d]', '$a_user_dt', '$a_user_ip', '$a_username')";
                    $result_agenda = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_agenda);
                    }
                } 
                 /*MM Agenda*/
                mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE t_task_allocation_mmagenda SET del= "0",  updated_by= "' . $a_username . '", updated_ip= "' . $a_user_ip . '", updated_dt = "' . $a_user_dt . '" where t_task_allocation_id ="' . $task_id_ref . '" AND del=1');
                for ($d = 0; $d < sizeof($mm_agenda_title); $d++) { 
                    $mm_agenda_title[$d] = addslashes($mm_agenda_title[$d]);
                    $mm_agenda_id[$d] = addslashes($mm_agenda_id[$d]);
                    if($mm_agenda_title[$d]!=""){
                    if ($mm_agenda_id[$d] !="")
                        $sql_query_agenda = 'UPDATE t_task_allocation_mmagenda  SET  agenda_title= "' . $mm_agenda_title[$d] . '", del=1  where id = "' . $mm_agenda_id[$d] . '"';
                    else
                        $sql_query_agenda = "INSERT INTO t_task_allocation_mmagenda(t_task_allocation_id,   agenda_title,   created_dt, created_ip, created_by) VALUES 
                        ( '$task_id_ref',   '$mm_agenda_title[$d]',  '$a_user_dt', '$a_user_ip', '$a_username')";
                    $result_agenda = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_agenda);
                  
                    }
                }
            
                /*Participator*/
                mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE t_task_allocation_participator SET del= "0",  updated_by= "' . $a_username . '", updated_ip= "' . $a_user_ip . '", updated_dt = "' . $a_user_dt . '" where t_task_allocation_id ="' . $task_id_ref . '" AND del=1');
                for ($p = 0; $p < sizeof($part_participator); $p++) {
                    $part_participator[$p] = addslashes($part_participator[$p]);
                    $part_member[$p] = addslashes($part_member[$p]);
                    $part_member_count[$p] = addslashes($part_member_count[$p]);
                    $part_member_acount[$p] = addslashes($part_member_acount[$p]);
                    if (isset($part_register[$p])) {
                        $part_register[$p] = 1;
                        $part_amount[$p] = $part_amount[$p];
                    } else {
                        $part_register[$p] = 0;
                        $part_amount[$p] = 0;
                    }
                    if (isset($part_aregister[$p])) {
                        $part_aregister[$p] = 1;
                        $part_aamount[$p] = $part_aamount[$p];
                    } else {
                        $part_aregister[$p] = 0;
                        $part_aamount[$p] = 0;
                    }
                    if ($part_id[$p] !="")
                        $sql_query_part = 'UPDATE t_task_allocation_participator  SET participator_id = "' . $part_participator[$p] . '",participator_member= "' . $part_member[$p] . '",participator_count= "' . $part_member_count[$p] . '",participator_registration= "' . $part_register[$p] . '",participator_amount = "' . $part_amount[$p] . '",participator_acount= "' . $part_member_acount[$p] . '",participator_aregistration= "' . $part_aregister[$p] . '",participator_aamount = "' . $part_aamount[$p] . '",del=1  where id = "' . $part_id[$p] . '"';
                    else
                        $sql_query_part = "INSERT INTO t_task_allocation_participator(t_task_allocation_id,  participator_id ,participator_member , participator_count,participator_registration, participator_amount,participator_acount,participator_aregistration,participator_aamount,  created_dt, created_ip, created_by) VALUES ( '$task_id_ref',  '$part_participator[$p]', '$part_member[$p]', '$part_member_count[$p]', '$part_register[$p]', '$part_amount[$p]','$part_member_acount[$p]', '$part_aregister[$p]','$part_aamount[$p]', '$a_user_dt', '$a_user_ip', '$a_username')";
                    $result_part = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_part);
                }
                /*Organization*/
                mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE t_task_allocation_organization SET del= "0",  updated_by= "' . $a_username . '", updated_ip= "' . $a_user_ip . '", updated_dt = "' . $a_user_dt . '" where t_task_allocation_id ="' . $task_id_ref . '" AND del=1');
                for ($o = 0; $o < sizeof($organ_organization); $o++) {
                    $organ_organization[$o] = addslashes($organ_organization[$o]);
                    $organ_name[$o] = addslashes($organ_name[$o]);
                    $organ_amount[$o] = addslashes($organ_amount[$o]);
                    $organ_aamount[$o] = addslashes($organ_aamount[$o]); 
                    $organ_logo[$o]=addslashes($_POST['hd_organ_logo_'.$o]);
                    
                    if ($organ_name[$o] !=""){
                    if ($organ_id[$o] !="")
                        $sql_query_organ = 'UPDATE t_task_allocation_organization  SET organization_id = "' . $organ_organization[$o] . '",organ_name= "' . $organ_name[$o] . '",organ_logo= "' . $organ_logo[$o] . '",organ_amount= "' . $organ_amount[$o] . '",organ_aamount= "' . $organ_aamount[$o] . '",del=1  where id = "' . $organ_id[$o] . '"';
                    else
                      $sql_query_organ = "INSERT INTO t_task_allocation_organization(t_task_allocation_id,  organization_id ,organ_name , organ_logo, organ_amount, organ_aamount,  created_dt, created_ip, created_by) VALUES ( '$task_id_ref',  '$organ_organization[$o]', '$organ_name[$o]', '$organ_logo[$o]', '$organ_amount[$o]', '$organ_aamount[$o]',  '$a_user_dt', '$a_user_ip', '$a_username')";
                   
                      $result_organ = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_organ);
                    }
                }
                /*Photo Gallery*/
                mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE t_task_allocation_photo SET del= "0",  updated_by= "' . $a_username . '", updated_ip= "' . $a_user_ip . '", updated_dt = "' . $a_user_dt . '" where t_task_allocation_id ="' . $task_id_ref . '" AND del=1');
                for ($g = 0; $g < sizeof($photo_title); $g++) {
                    $photo_title[$g] = addslashes($photo_title[$g]); 
                    $hd_photo_pictures=$_POST['hd_photo_pictures_' . $g];
                    $photo_pictures_list = implode(',', $hd_photo_pictures); 
                    if ($photo_pictures_list !=""){
                    if ($photo_id[$g] !="")
                        $sql_query_photo = 'UPDATE t_task_allocation_photo  SET photo_title= "' . $photo_title[$g] . '",photo_pictures= "' . $photo_pictures_list . '",del=1  where id = "' . $photo_id[$g] . '"';
                    else
                        $sql_query_photo = "INSERT INTO t_task_allocation_photo(t_task_allocation_id,  photo_title , photo_pictures,  created_dt, created_ip, created_by) VALUES ( '$task_id_ref',   '$photo_title[$g]', '$photo_pictures_list', '$a_user_dt', '$a_user_ip', '$a_username')";
                    $result_photo = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query_photo);
                    }
                }
                /*Subtask*/
                mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE t_task_sub_allocation SET del= "0",  updated_by= "' . $a_username . '", updated_ip= "' . $a_user_ip . '", updated_dt = "' . $a_user_dt . '" where task_id ="' . $task_id_ref . '" AND del=1');
                for ($i = 0; $i < sizeof($sub_task_id); $i++) {
                    if ($from_date[$i] !='')
                        $from_date[$i] = date('Y-m-d H:i:s', strtotime($from_date[$i]));
                    if ($to_date[$i] !='')
                        $to_date[$i] = date('Y-m-d H:i:s', strtotime($to_date[$i]));
                    $assign_emp = 'emp_assign_' . $i;
                    $assign_emp_temp = array();
                    $assign_emp_temp = $_POST[$assign_emp];
                    $assign_emp = implode(',', $assign_emp_temp);
                    $part_emp = 'emp_part_' . $i;
                    $part_emp_temp = array();
                    $part_emp_temp = $_POST[$part_emp];
                    $part_emp = implode(',', $part_emp_temp);
                    $subtask_description[$i] = addslashes($subtask_description[$i]);
                    $stask_type[$i] = addslashes($stask_type[$i]);
                    $stask_report[$i] = addslashes($stask_report[$i]);
                    $sms[$i] = $sms[$i];
                    //echo "TAsk Id".$sub_task_id[$i];
                    if ($sub_taskid[$i] == "") {
                        $sql_query = "INSERT INTO t_task_sub_allocation(task_id, sub_task_id, sub_task_name, task_type, report_type, sub_task_details, start_date, target_date, staff_id, staff_participant,  created_dt, created_ip, created_by) VALUES ('$task_id_ref',  '$sub_task_id[$i]', '$sub_task[$i]', '$stask_type[$i]', '$stask_report[$i]', '$subtask_description[$i]', '$from_date[$i]', '$to_date[$i]',  '$assign_emp',  '$part_emp', '$a_user_dt', '$a_user_ip', '$a_username') ";
                        $result_sub = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
                    } else {
                        $st_update = 0;
                        if (mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id FROM t_task_sub_allocation WHERE sub_task_name="' . $sub_task[$i] . '"  AND sub_task_details="' . $subtask_description[$i] . '"  AND start_date="' . $from_date[$i] . '" AND target_date="' . $to_date[$i] . '" AND staff_id="' . $assign_emp . '"  AND staff_participant="' . $part_emp . '" AND id="' . $sub_taskid[$i] . '"')) == 0)
                            $st_update = 1;
                        $sql_query = 'UPDATE t_task_sub_allocation SET
sub_task_name= "' . $sub_task[$i] . '", 
task_type= "' . $stask_type[$i] . '", 
report_type= "' . $stask_report[$i] . '", 
sub_task_details= "' . $subtask_description[$i] . '", 
start_date= "' . $from_date[$i] . '",  
target_date= "' . $to_date[$i] . '", 
staff_id= "' . $assign_emp . '", 
staff_participant= "' . $part_emp . '", 
del=1,
updated_by= "' . $a_username . '",
updated_ip= "' . $a_user_ip . '", 
updated_dt = "' . $a_user_dt . '" 
where id ="' . $sub_taskid[$i] . '"';
                        $result_sub = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
                        if ($st_update == 1 && $result_sub) {
                            $log_object = array($url_ref, 'ST Update', 'Successful', $sub_taskid[$i], $a_user_dt, $a_user_ip, $a_user_os, $a_username);
                            insert_log($log_object);
                        }
                    }
                    $sql_ttype = mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT title  FROM  t_task_type WHERE del=1 AND  t_type="worktype" AND id="' . $stask_type[$i] . '"');
                    $row_ttype = mysqli_fetch_array($sql_ttype);
                    $ttype_name = $row_ttype['title'];
                    $date_str = '';
                    $c_from_date[$i] = date('d-m-y', strtotime($from_date[$i]));
                    $c_to_date[$i] = date('d-m-y', strtotime($to_date[$i]));
                    if ($c_from_date[$i] !=$c_to_date[$i]) {
                        if ($from_date[$i] !='0000-00-00 00:00:00' && $from_date[$i])
                            $date_str = date('d-m-Y h:i a', strtotime($from_date[$i]));
                        if ($to_date[$i] !='0000-00-00 00:00:00' && $to_date[$i])
                            $date_str .= ($date_str ? ' - ' : '') . date('d-m-y h:i a', strtotime($to_date[$i]));
                    } else {
                        if ($from_date[$i] !='0000-00-00 00:00:00' && $from_date[$i])
                            $date_str = date('d-m-Y h:i a', strtotime($from_date[$i]));
                        if ($to_date[$i] !='0000-00-00 00:00:00' && $to_date[$i])
                            $date_str .= ($date_str ? ' - ' : '') . date('h:i a', strtotime($to_date[$i]));
                    }
                    $f_event_date = $date_str;
                    ////////////////SMS Part///////////////
                    if ($sms[$i] == 1) {
                      //  echo "inside2";
                        $sms_title_allow = array(1 => 'Staff Manage Task');
                        $sms_allow = mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM sms_config_tb WHERE del=1 AND c_status=1 AND c_title="' . $sms_title_allow[1] . '"')) + 0;
                        if ($sms_allow > 0) {
                            //include_once('sms_sender.php');
                             include_once('whatsapp_api.php');
                            $sms_mobile_no_list = '';
                            for ($s = 0; $s < sizeof($assign_emp_temp); $s++) {
                                $sql_section = mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT mobile_1,staff_id FROM  staff_profile_tb WHERE del=1 AND staff_id="' . $assign_emp_temp[$s] . '"');
                                $row_section = mysqli_fetch_array($sql_section);
                                //$sms_mobile_no = $row_section['mobile_1'];
                                $sms_mobile_no='8220200468';
                                $sms_staff_id = $row_section['staff_id'];
                                //$sms_message = "Dear Staff, Sub task alloted for $task_name |  $ttype_name on  $f_event_date -Principal";
                                //sendSMS($sms_mobile_no, $sms_message, '');
                                $template_id='committee002';
                               $sms_message=array($task_name,$ttype_name,$f_event_date);  	
			     /*sendSMS($sms_mobile_no,$sms_message,'');    */
			    $obj->sendWhatsappFile($sms_mobile_no,$sms_message,$template_id,'');
                                $sql = "INSERT INTO sms_message_tb (register_no, mobile_no, message_type, sample_message, created_dt,created_ip, created_by) VALUES ('$sms_staff_id', '$sms_mobile_no', 'Approve Event', '$sms_message', '$a_user_dt', '$a_user_ip', '$a_username')";
                                $result = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
                            }
                        }
                    }
                    //////////////////////////////////
                } //for 
                
                /*Letter*/
                mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE t_task_allocation_letter SET del= "0",  updated_by= "' . $a_username . '", updated_ip= "' . $a_user_ip . '", updated_dt = "' . $a_user_dt . '" where t_task_allocation_id ="' . $task_id_ref . '" AND del=1');
                for ($d = 0; $d < sizeof($letter_title); $d++) {
                    //if($letter_title[$d]=='Other')
                    //$letter_title[$d]=$letter_title_ref[$d];
                    
                    $letter_id[$d] = trim(addslashes($letter_id[$d]));
                    $letter_title[$d] = trim(addslashes($letter_title[$d])); 
                    $letter_responsibility[$d] = trim(addslashes($letter_responsibility[$d])); 
                    $letter_description[$d] = addslashes($letter_description[$d]);
                    if($letter_description[$d] || $letter_responsibility[$d]){
                        if ($letter_id[$d] !=""){
                            $result_agenda = mysqli_query($GLOBALS["__CIS_MYSQLI"],  'UPDATE t_task_allocation_letter  SET 
                            letter_title= "' . $letter_title[$d] . '",
                            letter_incharge= "' . $letter_responsibility[$d] . '",
                            letter_description= "' . $letter_description[$d] . '", 
                            del= "1",
                            updated_by= "' . $a_username . '",
                            updated_ip= "' . $a_user_ip . '", 
                            updated_dt = "' . $a_user_dt . '" 
                            where id = "' . $letter_id[$d] . '" AND t_task_allocation_id= "'.$task_id_ref.'" ');
                        }
                        else{
                           $result_agenda = mysqli_query($GLOBALS["__CIS_MYSQLI"],  "INSERT INTO t_task_allocation_letter
                            (t_task_allocation_id,  letter_title, letter_incharge, letter_description,  created_dt, created_ip, created_by) VALUES 
                            ( '$task_id_ref',  '$letter_title[$d]', '$letter_responsibility[$d]', '$letter_description[$d]', '$a_user_dt', '$a_user_ip', '$a_username')");
                        }
                    }
                }
                
                
                
                    /////////////////////Chief Guest////////////////
                    mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE t_task_allocation_cguest SET del= "0",  updated_by= "' . $a_username . '", updated_ip= "' . $a_user_ip . '", updated_dt = "' . $a_user_dt . '" where t_task_allocation_id ="' . $task_id_ref . '" AND del=1');
                    for ($d = 0; $d < sizeof($cg_name); $d++) {
                        //if($letter_title[$d]=='Other')
                        //$letter_title[$d]=$letter_title_ref[$d];
                        
                        $f_cg_name = trim(addslashes($cg_name[$d]));
                        $f_cg_designation = trim(addslashes($cg_designation[$d])); 
                        $f_cg_organisation = trim(addslashes($cg_organisation[$d])); 
                        $f_cg_mobile = addslashes($cg_mobile[$d]);
                        $f_cg_email = addslashes($cg_email[$d]);
                        
                        $f_cg_subject = addslashes($cg_subject[$d]);
                        $f_cg_about = addslashes($cg_about[$d]); 
                        $f_cg_id = addslashes($cg_id[$d]); 
                        $f_cg_photo=addslashes($_POST['hd_cg_photo_'.$d]);
                          
                        if($f_cg_name){
                            if ($f_cg_id !=""){
                                $result_agenda = mysqli_query($GLOBALS["__CIS_MYSQLI"],  'UPDATE t_task_allocation_cguest  SET 
                                name= "' . $f_cg_name. '",
                                designation= "' . $f_cg_designation. '",
                                organisation= "' . $f_cg_organisation. '",
                                mobile= "' . $f_cg_mobile. '",
                                email= "' . $f_cg_email. '",
                                title= "' . $f_cg_subject. '",
                                about= "' . $f_cg_about. '",
                                photo= "' . $f_cg_photo. '", 
                                del= "1", 
                                updated_by= "' . $a_username . '",
                                updated_ip= "' . $a_user_ip . '", 
                                updated_dt = "' . $a_user_dt . '" 
                                where id = "' . $f_cg_id . '" AND t_task_allocation_id= "'.$task_id_ref.'" ');
                            }
                            else{
                               $result_agenda = mysqli_query($GLOBALS["__CIS_MYSQLI"],  "INSERT INTO t_task_allocation_cguest
                                (t_task_allocation_id, name, designation, organisation, mobile, email, title, about, photo, created_dt, created_ip, created_by) VALUES 
                                ( '$task_id_ref',  '$f_cg_name', '$f_cg_designation', '$f_cg_organisation', '$f_cg_mobile', '$f_cg_email', '$f_cg_subject', '$f_cg_about', '$f_cg_photo',  '$a_user_dt', '$a_user_ip', '$a_username')");
                            }
                        }
                    }
                    
                    
            }
            if ($result) {
                
                $report = '<br><div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are updated...</div>';
                ///////////////Update Log////////////////
                $log_object = array($url_ref, $opt, 'Successful', $task_id_ref, $a_user_dt, $a_user_ip, $a_user_os, $a_username);
                insert_log($log_object);
            } else {
                $report = '<br><div class="alert alert-block alert-danger fade in"> <button data-dismiss="alert" class="close close-sm" type="button"> <i class="icon-remove"></i> </button> <strong>Wrong!</strong> Please try again...</div>';
                ///////////////Update Log////////////////
                $log_object = array($url_ref, $opt, 'Unsuccessful', $task_id_ref, $a_user_dt, $a_user_ip, $a_user_os, $a_username);
                insert_log($log_object);
            }
            
               if($final_task_id_ref && $_POST['Submit'] == 'SaveandEmail'){
                    $ref_client_name = $_REQUEST['c'];
                    header("location:task_manage_pdf_report.php?id=$final_task_id_ref&t=email&c=".$ref_client_name); 
              }
            
           
        }
    } else {
        $bs_post_data = print_r($_REQUEST, true);
        $bs_post_data = addslashes($bs_post_data);
        ///////////////Update Log////////////////
        $log_object = array($url_ref, 'View', 'Successful', $bs_post_data, $a_user_dt, $a_user_ip, $a_user_os, $a_username);
        insert_log($log_object);
    }
    $ref_task_id = ($task_id_ref?$task_id_ref:$_REQUEST['id']);
    $ref_client_name = $_REQUEST['c'];
    if ($ref_task_id && $ref_client_name)
        $show_manage_task = 0;
} else {
    $ref_task_id = $_REQUEST['id'];
    $ref_client_name = $_REQUEST['c'];
///    $search_from_date_ref=date('d-m-Y', strtotime('-1 month +1 day'));
////$search_to_date_ref=date('d-m-Y');
    if ($ref_task_id && $ref_client_name)
        $show_manage_task = 0;
    $bs_post_data = print_r($_REQUEST, true);
    $bs_post_data = addslashes($bs_post_data);
    ///////////////Update Log////////////////
    $log_object = array($url_ref, 'View', 'Successful', $bs_post_data, $a_user_dt, $a_user_ip, $a_user_os, $a_username);
    insert_log($log_object);
    
    if($_REQUEST['s']==1)
     $report = '<br><div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong>   email send...</div>';
     
}
//Sub task Hide ///$memresult = memberString($email_postion_search_str, $a_username, date('Y-m-d'));
//Sub task Hide ///$member_name_filter_str = $memresult[0];
$memresult = memberString($email_postion_search_str, $a_username, date('Y-m-d'));
$member_name_filter_str = $memresult[0];
$memresult = memberString($email_postion_search_str, $a_username, date('Y-m-d'));
$member_name_filter_str = $memresult[0];
$task_type_str = '';
$task_rtype_str = '';
$sql_tt = mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, title, t_type  FROM  t_task_type WHERE del=1 ORDER BY t_order ASC');
while (($row_tt = mysqli_fetch_array($sql_tt)) != false) {
    $tt_id = $row_tt['id'];
    $tt_title = $row_tt['title'];
    $tt_type = $row_tt['t_type'];
    if ($tt_type == 'worktype')
        $task_type_str .= '<option value="' . $tt_id . '">' . $tt_title . '</option>';
    else if ($tt_type == 'report')
        $task_rtype_str .= '<option value="' . $tt_id . '">' . $tt_title . '</option>';
}
$participator_str = '';
$sql_pp = mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, title  FROM  t_participator_setup WHERE del=1 ORDER BY t_order ASC');
while (($row_pp = mysqli_fetch_array($sql_pp)) != false) {
    $pp_id = $row_pp['id'];
    $pp_title = $row_pp['title'];
    $participator_str .= '<option value="' . $pp_id . '">' . $pp_title . '</option>';
}
$organization_str = '';
$sql_pp = mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, title  FROM  t_organization_setup WHERE del=1 ORDER BY t_order ASC');
while (($row_pp = mysqli_fetch_array($sql_pp)) != false) {
    $oo_id = $row_pp['id'];
    $oo_title = $row_pp['title'];
    $organization_str .= '<option value="' . $oo_id . '">' . $oo_title . '</option>';
}
$department_str = '';
$sql_section = 'SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
$result_section = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
while (($row_section = mysqli_fetch_array($result_section)) != false) {
    $c_id = $row_section['id'];
    $category_name = $row_section['name'];
    $category_name = stripslashes($category_name);
    $dept_type_list[$c_id] = stripslashes($category_name);
    $department_str .= '<option value="' . $c_id . '">' . htmlentities($category_name, ENT_QUOTES) . '</option>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?PHP echo $basic_style_details_array['basic'] . $basic_style_details_array['drop_down'].$basic_style_details_array['date_picker'];; ?>
    <style>
        #employee_list_id #ddcl-staff_id {
            width: 100%;
        }
        #employee_list_id #ddcl-staff_id span {
            width: 100% !important;
            padding-right: 20px
        }
        #selected_employee_list_id {
            padding: 5px 0px 0px 15px;
        }
        .table tbody>tr>td {
            vertical-align: top;
        }
        .modal-dialog {
            width: 750px;
            /*width: auto*/
        }
        .uctext {
            text-transform: uppercase;
        }
        .ms-parent,
        .ms-drop {
            min-width: 160px;
        }
        /************ Tab **********/
        #manage_task .nav>li {
            padding: 5px;
            font-size: 13px;
        }
        #manage_task .nav>li>a {
            padding: 7px;
            color: #000;
            background-color: #eee;
        }
        #manage_task .nav>li>a:hover,
        .nav>li>a:focus {
            text-decoration: none;
            background-color: #c5b9bd;
        }
        #manage_task .nav-tabs>li.active>a,
        .nav-tabs>li.active>a:hover,
        .nav-tabs>li.active>a:focus {
            color: #fff;
            background-color: #ce2626;
        }
        #div_letter iframe { 
            height: 150px!important;
        }
        .table#task_letter tbody > tr > td {
            vertical-align: top;
        }
        
   
        .attach_img{ position:relative; float:left;width:80px; height:80px; border:solid 1px #ccc; margin:3px; padding:10px; }
        .attach_img .a_remove { position: absolute; top:1px; right:1px; color:#fff; background:#4d4d4d; padding:0 5px; font-size:10px; cursor:pointer; }
        .attach_img img{ width:60px; height:60px; }    
        li.taskstype{ display:none; }

    </style>
</head>
<body>
    <section id="container" class="">
        <?PHP require('header.php'); ?>
        <?PHP require('sidebar.php'); ?>
        <section id="main-content">
            <section class=" wrapper">
                <?PHP echo $breadcrumb_details;    ?>
                <div class="row">
                    <?PHP 
                    if ($bs_sidebar_details !='')
                        echo $bs_sidebar_details . '<aside class="profile-info col-lg-9 no-padding">';
                    else
                        echo '<aside class="profile-info container col-lg-12 no-padding">';
                    ?>
                        <?PHP if ($show_manage_task == 1) { ?>
                        
                    <aside class="profile-info container col-lg-12 ">
<div class="form">
    <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post">
        
        <div class="row">
            <section class="panel">  
                    <div class="panel-body">
                        <?PHP 
                            $tt_type=$_REQUEST['task_type'];
                             $search_from_date_ref=$_REQUEST['search_from_date'];
                            $search_to_date_ref=$_REQUEST['search_to_date'];
                             $search_title_ref=$_REQUEST['search_title'];
                            $search_category_status=$_POST['search_category_status'];
                        
                         $search_category=$_POST['search_category'];
                          
                            
           $search_to_date_ref1=date('Y-m-d',strtotime($search_to_date_ref));
          
    $search_from_date_ref1=date('Y-m-d',strtotime($search_from_date_ref));
 //   $search_from_date_ref1=date('Y-m-d',strtotime('-1 month +1 day'));
            $search_search_date='';
            
                            $ck1=$ck2='btn btn-default';
                            $task_type_str='';
                            if($tt_type=='Completed'){
                                $ck2='btn btn-info';
                                $task_type_str='Completed';
                        
                
                          }
                            else {
                                $ck1='btn btn-info';
                                $task_type_str='Open';
             
            }
            
             if($search_from_date_ref && $search_to_date_ref)
            {
              $search_search_date=' AND ((from_date>="'.$search_from_date_ref1.'") AND (from_date<="'.$search_to_date_ref1.'"))';  
            }else if($search_from_date_ref)
            {
             $search_search_date=' AND from_date>="'.$search_from_date_ref1.'" ';
            }
            $search_title_str=$Tsearch_title_str=$Csearch_title_str='';
            if($search_title_ref)
            {
              $search_title_str=' AND  title LIKE "%'.$search_title_ref.'%"'; 
              $Tsearch_title_str=' AND  A.task_name LIKE "%'.$search_title_ref.'%"'; 
              $Csearch_title_str=' AND  task_name LIKE "%'.$search_title_ref.'%"'; 
            } 
            
                    $limit_Completed='';    
                    if($search_from_date_ref && $search_to_date_ref)
                     {
                        $search_csearch_date=' AND ((start_date>="'.$search_from_date_ref1.'") AND (start_date<="'.$search_to_date_ref1.'"))';  
                          }else if($search_from_date_ref)
                      {
                         $search_csearch_date=' AND start_date>="'.$search_from_date_ref1.'" ';
                                 }else{
                            $limit_Completed='Limit 0,12';
                                 }          
                            
            $limit_TCompleted='';    
                    if($search_from_date_ref && $search_to_date_ref)
                     {
                        $search_tsearch_date=' AND ((A.start_date>="'.$search_from_date_ref1.'") AND (A.start_date<="'.$search_to_date_ref1.'"))';  
                          }else if($search_from_date_ref)
                      {
                         $search_tsearch_date=' AND A.start_date>="'.$search_from_date_ref1.'" ';
                                 }else{
                            $limit_TCompleted='Limit 0,12';
                                 }          
                   
                        
                        ?>
                        <div class="col-sm-3">
                       Task Status:   <a class="<?PHP echo $ck1 ?>" href="st_task_allocation_approved.php?task_type=Open"> Open</a>      <a class="<?PHP echo $ck2 ?>" href="st_task_allocation_approved.php?task_type=Completed"> Completed</a>
                       </div>
                       
                      <div class="col-sm-3">
       <label  class="control-label col-sm-4">   From Date</label> <input name="search_from_date" type="text" class="form-control calendar" id="search_from_date"  value="<?PHP echo $search_from_date_ref ?>" /></div>
        <div class="col-sm-6">
      <label  class="control-label col-sm-4">   To Date</label> <input name="search_to_date" type="text" class="form-control calendar" id="search_to_date"  value="<?PHP echo $search_to_date_ref ?>" />  </div>  
     </br></br><br>
      
             <div  class="control-label col-sm-1"> Department    </div>
           <div class="col-sm-3">
          <select name="search_category[]" id="search_category" multiple class="form-control"  required>
          <?
          $sql_student="SELECT id,name FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC";
          $result_student=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_student);
          while(($rows_student=mysqli_fetch_array($result_student))!=false)
          {
          $class_course_id=$rows_student['id'];
          $class_course_ref=$rows_student['name'];
          if(in_array($class_course_id,$search_category)==true)
          echo "<option value='".$class_course_id."' selected>".$class_course_ref."</option>";
          else
          echo "<option value='".$class_course_id."' >".$class_course_ref."</option>";
          }   
 
  	   ?>
  	   </select>

        </div>
          <div  class="control-label col-sm-1"> Title    </div>
<div class="col-sm-2">
          <input name="search_title" id="search_title" placeholder="Search By Title"  value="<?PHP echo $search_title_ref ?>" type="text" class="form-control"/>

        </div>
           <div class="col-sm-1">Event Type</div>
                       <div class="col-sm-2"><select class="form-control" name="search_category_status">
                           <option value="0"  <?PHP ($_POST["search_category_status"]==0?'selected':'') ?>>All</option>
                <?PHP 
                $sql_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT * FROM  master_setup WHERE category="Event Type"  AND del!=0 ORDER BY category_order ASC');
                $event_type_list=array();
                while(($row_section=mysqli_fetch_array($sql_section))!=false)
                {
                $s_id=$row_section['id'];
                $category_name=$row_section['category_name']; 
                $event_type_list[$s_id]=stripslashes($category_name);
                if($s_id==$search_category_status){
                 echo  '<option value="'.$s_id.'" selected>'.$event_type_list[$s_id].'</option>';
               
                }
                else 
                {
                 echo  '<option value="'.$s_id.'" >'.$event_type_list[$s_id].'</option>';
               
                }
                } ?>
                </select></div> 
          
          
          
          
          
          
          
          
          
          
               
          <div class="col-sm-2"><button type="submit" class="btn btn-primary" >Go</button></div>     
                       
                    </div> 
                    
                     
            </section>
        </div>
        
        
        
        
        <div class="row">
            <?
            
             if($_POST["search_category_status"]!=0){
	      $search_string='AND e_type="'.$_POST["search_category_status"].'"';
          $Tsearch_string='AND B.e_type="'.$_POST["search_category_status"].'"';
             }
	      else{$search_string='';$Tsearch_string='';}
	      
	      $search_input_list=$Tsearch_input_list='';
          for($i=0;$i<sizeof($search_category);$i++)
          {
          $search_category[$i]=trim($search_category[$i]);
          if($search_category[$i]!='')
          $search_input_list.= ' (e_department="'.$search_category[$i].'" OR e_department="%,'.$search_category[$i].',%" OR e_department="%,'.$search_category[$i].'" OR e_department="'.$search_category[$i].',%") OR';
           $Tsearch_input_list.= ' (B.e_department="'.$search_category[$i].'" OR B.e_department="%,'.$search_category[$i].',%" OR B.e_department="%,'.$search_category[$i].'" OR B.e_department="'.$search_category[$i].',%") OR';
         
          }
          if($search_input_list){
          $search_input_list=substr($search_input_list,0,-2);
          $search_input_list=" AND ( $search_input_list ) ";
          $Tsearch_input_list=" AND ( $Tsearch_input_list ) ";
          }   
	 
                $dept_auth_str=committeeAuthentication('e_department',  'c_');
                $sql_section = 'SELECT * FROM  t_client_master WHERE del=1  ORDER BY client_name ASC';
                $result_section = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
                $row_count = mysqli_num_rows($result_section);
                $client_details = array();
                while (($row_section = mysqli_fetch_array($result_section)) != false) {
                    $c_id = $row_section['id'];
                    $client_id = $row_section['client_id'];
                    $client_name = $row_section['client_name'];
                    $client_details[$c_id] = $client_name;
                }
                $counter = 0;
                $areschedule_str = '';
                
                
               if($search_search_date==""){
                $current_date=date("Y-m-d");
                $to_mon=date("Y-m-d", strtotime(" +1 months"));
             $search_search_date=' AND from_date>="'.$current_date.'" AND to_date<="'.$to_mon.'"';
            }
         
                if($task_type_str=='Open'){
                $sql_section = 'SELECT id, title, event_date, approved_date, e_category,from_date,to_date,reschedule_date FROM  tv_academic_event WHERE del=1 AND e_status="1" AND e_task="1" AND ref_id=0  '.$dept_auth_str.' '.$search_search_date.' '.$search_input_list.''.$search_string.''.$search_title_str .' ORDER BY event_date ASC ';
    
       //echo $sql_section;
                $result_section = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
                $row_count = mysqli_num_rows($result_section);
                if ($row_count > 0) {
                    while (($row_section = mysqli_fetch_array($result_section)) != false) {
                        $aid = $row_section['id'];
                        $atitle = $row_section['title'];
                        $aevent_date = $row_section['event_date'];
                        $aapproved_date = $row_section['approved_date'];
                        $ae_category = $row_section['e_category'];
                        $afrom_date = $row_section['from_date'];
                        $ato_date = $row_section['to_date'];
                        $areschedule_date = $row_section['reschedule_date'];
                        if ($areschedule_date !='0000-00-00') {
                            $sql_reschedule = 'SELECT IF(A.from_date >=B.from_date, "Post","Pre") as Result FROM tv_academic_event AS A 
                            INNER JOIN tv_academic_event_log AS B ON A.id=B.tv_academic_event_id  WHERE A.del=1 AND  A.id=' . $task_sid . ' ';
                            $result_reschedule = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_reschedule);
                            $row_reschedule = mysqli_fetch_array($result_reschedule);
                            $areschedule_prepost = $row_reschedule[0];
                            $areschedule_str = '<span class="ft-close-modal" style="background-color:red;color:white;">' . $areschedule_prepost . '-Reschedule</span>';
                        }
                        $date_str = '';
                        $c_from_date = date('d-m-y', strtotime($afrom_date));
                        $c_to_date = date('d-m-y', strtotime($ato_date));
                                        if ($c_from_date !=$c_to_date) {
                            if ($afrom_date !='0000-00-00 00:00:00' && $afrom_date)
                                $date_str = date('d-m-Y h:i a', strtotime($afrom_date));
                            if ($ato_date !='0000-00-00 00:00:00' && $ato_date)
                                $date_str .= ($date_str ? ' - ' : '') . date('d-m-y h:i a', strtotime($ato_date));
                        } else {
                            if ($afrom_date !='0000-00-00 00:00:00' && $afrom_date)
                                $date_str = date('d-m-Y h:i a', strtotime($afrom_date));
                            if ($ato_date !='0000-00-00 00:00:00' && $ato_date)
                                $date_str .= ($date_str ? ' - ' : '') . date('h:i a', strtotime($ato_date));
                        }
                        $f_event_date = $date_str;
                      //  echo $date_str;
                        echo '<div class="col-sm-3"> 
                        <div class="ft-mtask">
                        '.$areschedule_str.'
                    <div class="ft-mtask-content"> 
                    <div class="row-wrapper">
                    <p class="mtask-categroy">' . $client_details[$ae_category] . '</p>
                    <h2 class="mtask-title">' . $atitle . '</h2>
                    </div>
                    <ul class="mtask-details">
                    <li class="mtask-details-item"><span class="title">Program Date</span><span class="value">' . $f_event_date . '</span></li>
                    <li class="mtask-details-item"><span class="title">Approved On</span><span class="value">' . date('d-m-Y h:i a', strtotime($aapproved_date)) . '</span></li> 
                    </ul> 
                    
                    <a  href="st_task_allocation_approved.php?id=a_' . $aid . '&c=' . $ae_category . '" class="btn btn-block btn-primary ft-submit-btn">Manage Task</a>
                    </div>
                    </div> 
                    </div>';
                        $counter++;
                        if ($counter % 4 == 0) echo '</div><div class="row">';
                    }
                }
                }
                
                if($Tsearch_string!='' || $Tsearch_input_list!=''){
                $sql_section = 'SELECT A.id, A.task_id, A.task_name, A.client_id, A.start_date, A.status FROM  t_task_allocation AS A INNER JOIN tv_academic_event AS B ON A.id=B.ref_id  WHERE A.del=1 AND A.status="'.$task_type_str.'" '.$search_tsearch_date.' ' . $member_name_filter_str . ' '.$Tsearch_string.' '.$search_input_list.' '.$Tsearch_title_str .' ORDER BY A.start_date ASC '.$limit_TCompleted.'';     
                    
                    
}else{
                $sql_section = 'SELECT id, task_id, task_name, client_id, start_date, status FROM  t_task_allocation WHERE del=1 AND status="'.$task_type_str.'" '.$search_csearch_date.' ' . $member_name_filter_str . ' '.$Csearch_title_str .' ORDER BY start_date ASC '.$limit_Completed.'';
                }
             // echo $sql_section;
                $result_section = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
                $row_count = mysqli_num_rows($result_section);
                if ($row_count > 0) {
                    while (($row_section = mysqli_fetch_array($result_section)) != false) {
                        $task_sid = $row_section['id'];
                        $task_title = $row_section['task_name'];
                        $task_id = $row_section['task_id'];
                        $client_id = $row_section['client_id'];
                        $start_date = $row_section['start_date'];
                        $sql_reschedule2 = 'SELECT id, reschedule_date FROM tv_academic_event WHERE del=1 AND ref_id=' . $task_sid . ' '.$dept_auth_str;
                        $result_reschedule2 = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_reschedule2);
                        $row_reschedule2 = mysqli_fetch_array($result_reschedule2);
                        if($row_reschedule2['id']){
                        $areschedule_date2 = $row_reschedule2['reschedule_date'];
                        $areschedule_str = '';
                        if ($areschedule_date2 !='0000-00-00') {
                            $sql_reschedule = 'SELECT IF(A.from_date >=B.from_date, "Post","Pre") as Result FROM tv_academic_event AS A 
                            INNER JOIN tv_academic_event_log AS B ON A.id=B.tv_academic_event_id WHERE A.del=1 AND  A.ref_id=' . $task_sid . ' ';
                            $result_reschedule = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_reschedule);
                            $row_reschedule = mysqli_fetch_array($result_reschedule);
                            $areschedule_prepost = $row_reschedule[0];
                            $areschedule_str = '<span class="ft-close-modal" style="background-color:red;color:white;">' . $areschedule_prepost . '-Reschedule</span>';
                        }
                        
                        echo '
                        <div class="col-sm-3">  
                        <div class="ft-mtask">
                        '.$areschedule_str.'
                    <div class="ft-mtask-content"> 
                    <div class="row-wrapper">
                    <p class="mtask-categroy">' . $client_details[$client_id] . '</p>
                    <h2 class="mtask-title">' . $task_sid . ': ' . $task_title . '</h2>
                    </div>
                    <ul class="mtask-details">
                    <li class="mtask-details-item"><span class="title">Program Date</span><span class="value">' . date('d-m-Y H:i a', strtotime($start_date)) . '</span></li>
                    <li class="mtask-details-item"><span class="title"> &nbsp; </span><span class="value"> &nbsp; </span></li> 
                    </ul> 
                    
                <a  href="st_task_allocation_approved.php?id=' . $task_sid . '&c=' . $client_id . '" class="btn btn-block btn-primary ft-submit-btn">Manage Task</a>
                    </div>
                    </div> 
                    </div>';
                    
                       
                        $counter++;
                        if ($counter % 4 == 0) echo '</div><div class="row">';
                        }
                    }
                }
                ?>
        </div>
    </form>
</div>
</aside>
<?PHP } else { ?>

                    <aside class="profile-info container col-lg-10 ">
<section class="panel">
    <div class="panel-body">
        <div align="right"><a href="st_task_allocation_approved.php" class="btn btn-sm btn-default"><i class="icon-arrow-left"></i> Back</a></div>
<div class="form">
<form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" action="#f_status" enctype="multipart/form-data">
    <div class="form-group ">
        <label for="client_name" class="control-label col-sm-2">Category</label>
        <div class="col-sm-3">
    <?PHP 
        if ($ref_client_name == '')
            $ref_client_name = $_POST['client_name'];
        $ref_clid = '';
        $sql_section = 'SELECT * FROM  t_client_master WHERE del=1  ORDER BY client_name ASC';
        $result_section = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
        $row_count = mysqli_num_rows($result_section);
        $counter = 0;
        while (($row_section = mysqli_fetch_array($result_section)) != false) {
            $c_id = $row_section['id'];
            $client_id = $row_section['client_id'];
            $client_name = $row_section['client_name'];
            $open_task_count = mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id FROM t_task_allocation WHERE del=1 AND client_id="' . $c_id . '"   ' . $member_name_filter_str));
            $open_approve_count = mysqli_num_rows(mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id FROM tv_academic_event WHERE del=1 AND e_category="' . $c_id . '" AND e_status="1" AND e_task="1" AND ref_id=0 '));
            if ($open_task_count > 0 || $open_approve_count > 0) {
                $open_task_count = ($open_task_count > 0 ? " (O:$open_task_count)" : "") . ($open_approve_count > 0 ? " (A:$open_approve_count)" : "");
                $bgcolor = "style='background-color:#BDFDC2;'";
            } else {
                $open_task_count = "";
                $bgcolor = "style='background-color:#FFFFFF;'";
            }
            if ($ref_client_name == $c_id) {
                $ref_clid = $c_id;
                echo " <input type='hidden'  name='client_name' id='client_name' $bgcolor value='$c_id'/>$client_name$open_task_count";
            }
            //	else
            //	echo " <option $bgcolor value='$c_id' title='$client_id'>$client_name$open_task_count</option>";
        }
        ?>
        </div>
    </div>
    <div id="client_details" <?PHP echo ($ref_task_id == '' ? 'style="display:none;"' : '') ?>>
        <div class="form-group ">
            <label for="select_task" class="control-label col-sm-2">Task Title</label>
            <div class="col-sm-5"><span id="span_task">
        <?
            $c_a_year = '';
            $ref_tsid = '';
            if ($ref_clid && is_numeric($ref_clid)) {
                $counter = 0;
                $sql_section = 'SELECT id,title,reschedule_date FROM  tv_academic_event WHERE del=1 AND e_category="' . $ref_clid . '" 
                AND e_status="1" AND e_task="1" AND ref_id=0 ORDER BY event_date ASC '; 
                $result_section = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
                $row_count = mysqli_num_rows($result_section);
                if ($row_count > 0) {
                    //$task.='<optgroup label="Approved Task">';   
                    while (($row_section = mysqli_fetch_array($result_section)) != false) {
                        $task_sid = $row_section['id'];
                        $task_title = $row_section['title'];
                        $areschedule_date = $row_section['reschedule_date'];
                        if ($areschedule_date !='0000-00-00') {
                            $sql_reschedule = 'SELECT IF(A.from_date >=B.from_date, "Post","Pre") as Result FROM tv_academic_event AS A INNER JOIN tv_academic_event_log AS B ON A.id=B.tv_academic_event_id WHERE A.del=1 AND  A.id=' . $task_sid . ' ';
                            $result_reschedule = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_reschedule);
                            $row_reschedule = mysqli_fetch_array($result_reschedule);
                            $areschedule_prepost = $row_reschedule[0];
                            $areschedule_str = '<span style="background-color:red;color:white;padding:2px;margin-left:20px;">' . $areschedule_prepost . '-Reschedule</span>';
                        }
                        if ($ref_task_id == 'a_' . $task_sid) {
                            $ref_tsid = 'a_' . $task_sid;
                            echo '<input type="hidden" id="task_id_ref"  name="task_id_ref"    value="a_' . $task_sid . '" />' . $task_title . ' ' . $areschedule_str;
                        }
                    }
                    //$task.='</optgroup>';     
                }
                $sql_section = 'SELECT id,task_name,status FROM  t_task_allocation WHERE del=1 AND client_id="' . $ref_client_name . '"  ' . $member_name_filter_str . ' ORDER BY start_date ASC ';
                $result_section = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
                $row_count = mysqli_num_rows($result_section);
                if ($row_count > 0) {
                    while (($row_section = mysqli_fetch_array($result_section)) != false) {
                        $task_sid = $row_section['id'];
                        $task_title = $row_section['task_name'];
                        $task_status = $row_section['status'];
                        if ($task_status == 'Open')
                            $bgcolor = "style='background-color:#BDFDC2;'";
                        else
                            $bgcolor = "style='background-color:#FFFFFF;'";
                        $sql_reschedule2 = 'SELECT reschedule_date FROM tv_academic_event WHERE del=1 AND  ref_id=' . $task_sid . ' ';
                        $result_reschedule2 = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_reschedule2);
                        $row_reschedule2 = mysqli_fetch_array($result_reschedule2);
                        $areschedule_date2 = $row_reschedule2['reschedule_date'];
                        $areschedule_str = '';
                        if ($areschedule_date2 !='0000-00-00') {
                            $sql_reschedule = 'SELECT IF(A.from_date >=B.from_date, "Post","Pre") as Result FROM tv_academic_event AS A INNER JOIN tv_academic_event_log AS B ON A.id=B.tv_academic_event_id WHERE A.del=1 AND  A.ref_id=' . $task_sid . '';
                            $result_reschedule = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_reschedule);
                            $row_reschedule = mysqli_fetch_array($result_reschedule);
                            $areschedule_prepost = $row_reschedule[0];
                            $areschedule_str = '<span style="background-color:red;color:white;padding:2px;margin-left:20px;">' . $areschedule_prepost . '-Reschedule</span>';
                        }
                        if ($ref_task_id == $task_sid) {
                            $ref_tsid = $task_sid;
                            echo '<input type="hidden" id="task_id_ref"  name="task_id_ref"  ' . $bgcolor . ' value="' . $task_sid . '"  />' . $task_title . ' ' . $areschedule_str;
                        }
                        $counter++;
                    }
                }
            }
            if ($ref_tsid && $ref_clid) {
                include_once("st_task_allocation_amore.php");
                $ftask_info = getTaskDetails($ref_clid, $ref_tsid, $member_name_filter_str, $member_name_filter_str1);
            }
             
            ?>
                </span>
                
            </div>
        </div>
        <div class="task_details">
            <div class="form-group">
                <label for="select_task" class="control-label col-sm-2">Add / Edit Title</label>
                <div class="col-sm-3">
                    <input class="form-control uctext" name="task_name" id="task_name" type="text" required maxlength="255" value="<?PHP echo $ftask_info[0]; ?>">
                </div>
            </div>
            <div class="form-group ">
                <label for="project_id" class="control-label col-sm-2">Task Id</label>
                <div class="col-sm-3">
                    <input class="form-control" name="task_id" id="task_id" type="text" size="10" maxlength="20" readonly="true" value="<?PHP echo $ftask_info[1]; ?>">
                </div>
            </div>
            <div class="form-group">
                <label for="process_owner" class="control-label col-sm-2">Process Owner </label>
                <div class="col-sm-4" id="process_owner">
                    <?PHP echo $ftask_info[17]; ?>
                </div>
            </div>
            <div class="form-group">
                <label for="venue" class="control-label col-sm-2">Venue</label>
                <div class="col-sm-4" id="venue">
                    <?PHP echo $ftask_info[18]; ?>
                </div>
            </div>
            <div class="form-group">
                <label for="program_date" class="control-label col-sm-2">Program Date </label>
                <div class="col-sm-4" id="program_date">
                    <?PHP echo $ftask_info[9]; ?>
                </div>
            </div>
            <div class="form-group ">
                <div id="display_date2">
                    <label for="start_date" class="control-label col-sm-2">Process - Start Date <span class="text-danger">*</span></label>
                    <div class="col-sm-2">
                        <input name="start_date" id="start_date" type="text" class="form-control dtcalendar" value="<?PHP echo ($ftask_info[10] ? $ftask_info[10] : $from_date) ?>" required autocomplete="off" readonly>
                    </div>
                </div>
                <label for="target_date" class="control-label col-sm-2">Process - End Date <span class="text-danger"> *</span></label>
                <div class="col-sm-2">
                    <input name="target_date" id="target_date" type="text" class="form-control dtcalendar" required autocomplete="off" readonly value="<?PHP echo $ftask_info[3]; ?>"> </div>
            </div>
            <div class="form-group">
                <label class="control-label col-sm-2" for="inputSuccess">Priority</label>
                <div class="col-sm-12 radios">
                    <label class="label_radio" for="priority1" style="float:left; padding-left: 15px;">
                        <input type="radio" name="priority" id="priority1" <?PHP echo ($ftask_info[4] == "High" ? 'checked' : '') ?> value="High"> High </label>
                    <label class="label_radio" for="priority2" style="float:left; padding-left: 15px;">
                        <input type="radio" name="priority" id="priority2" <?PHP echo ($ftask_info[4] == "Medium" ? 'checked' : '') ?> value="Medium"> Medium </label>
                    <label class="label_radio" for="priority3" style="float:left; padding-left: 15px;">
                        <input type="radio" name="priority" id="priority3" <?PHP echo ($ftask_info[4] == "Low" ? 'checked' : '') ?> value="Low"> Low </label>
                </div>
            </div>
            <div class="form-group " style="display:none;">
                <label for="client_name" class="control-label col-sm-2">Choose Employees</label>
                <div class="col-sm-3" id="employee_list_id">
                    <?PHP echo ($ftask_info[5] ? $ftask_info[5] : '<select name="staff_id[]" id="staff_id" class="form-control" required ></select>') ?>
                </div>
                <div class="col-sm-7" id="selected_employee_list_id"></div>
            </div>
            <div class="form-group ">
                <div class="col-sm-12" id="manage_task">
                    <ul class="nav nav-tabs" role="tablist" style="font-size: 14px;font-weight: bold;">
                        <li role="presentation" class="active taskstype" id="participants_div_head" ><a href="#myModal4" role="tab" data-toggle="tab">Participants</a></li>
                        <li role="presentation" class="taskstype" id="sponsors_div_head"><a href="#myModal8" role="tab" data-toggle="tab">Sponsors</a></li>
                        <li role="presentation" class="taskstype" id="budget_div_head"><a href="task_budget_sheet.php?id=<?PHP echo $ref_tsid ?>" target="_parent">Budget</a></li>
                        <li role="presentation" class="taskstype" id="to-do_list_div_head"><a href="#myModal1" role="tab" data-toggle="tab">To-Do List</a></li>
                        <li role="presentation" class="taskstype" id="agenda_div_head"><a href="#myModal3" role="tab" data-toggle="tab">Agenda</a></li>
                        <li role="presentation" class="taskstype" id="meeting_agenda_div_head"><a href="#myModal15" role="tab" data-toggle="tab">Meeting Agenda</a></li>
                        <li role="presentation" class="taskstype" id="chief_guest_div_head"><a href="#myModal12" role="tab" data-toggle="tab">Chief Guest</a></li>
                        <li role="presentation" class="taskstype" id="circular_div_head"> <a href="#myModal5" role="tab" data-toggle="tab">Circular</a></li>
                        <li role="presentation" class="taskstype" id="attendance_div_head"><a href="#myModal14" role="tab" data-toggle="tab">Attendance </a></li>
                        <li role="presentation" class="taskstype" id="minutes_of_meeting_div_head"> <a href="#myModal6" role="tab" data-toggle="tab">Minutes of Meeting</a></li>
                        <li role="presentation" class="taskstype" id="media_content_div_head"> <a href="#myModal7" role="tab" data-toggle="tab">Media Content</a></li>
                        <li role="presentation" class="taskstype" id="gallery_div_head"><a href="#myModal9" role="tab" data-toggle="tab">Gallery </a></li>
                        <li role="presentation" class="taskstype" id="event_logo_div_head"><a href="#myModal13" role="tab" data-toggle="tab">Invitation & Logo </a></li>
                        <li role="presentation" class="taskstype" id="resources_div_head"><a href="#myModal10" role="tab" data-toggle="tab">Resources </a></li>
                        <li role="presentation" class="taskstype" id="certificate_div_head"><a href="#myModal20" role="tab" data-toggle="tab">Certificates </a></li>
                        <li role="presentation" class="taskstype" id="status_div_head"><a href="#myModal11" role="tab" data-toggle="tab">Status </a></li>
                    </ul>
                </div>
            </div>
            
            	
							
							
            <div class="modal fade" id="myModalSms" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title">Confirm</h4>
                      </div>
                      <div class="modal-body"> 
                          Are you sure to send SMS...<br>
                         <div id="send_sms_con" class="text-danger"></div>
                      </div>
                      <div class="modal-footer">
                          <button data-dismiss="modal" class="btn btn-default" type="button">Close</button> 
                          <button class="btn btn-warning" type="button" value="Confirm" name="send" onclick="callSendSMS()" >Send</button>
                      </div>
                  </div>
              </div>
            </div>
                              
            <div class="tab-content">
                <div role="tabpanel" class="tab-pane" id="myModal1" >
                    <div class="col-sm-12" id="div_sub_task">
                        <?PHP if ($ftask_info[6]) echo $ftask_info[6];
                            else { ?>
                        <table class="table table-hover" id="sample_1">
                            <thead>
                                <tr>
                                    <th style="background-color:#CCC;">#</th>
                                    <th style="background-color:#DDD;">Type</th>
                                    <th style="background-color:#CCC;" style="display:none">Sub Task & Description</th>
                                    <th style="background-color:#CCC;">&nbsp;</th>
                                    <th style="background-color:#DDD;">Start Date</th>
                                    <th style="background-color:#EEE;">Target Date</th>
                                    <th style="background-color:#DDD;">Report</th>
                                    <th style="background-color:#DDD;">Assign To</th>
                                    <th style="background-color:#DDD;">Send SMS</th>
                                    <th style="background-color:#DDD;">Participant</th>
                                    <th style="background-color:#DDD;">&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="odd gradeX">
                                    <td></td>
                                    <td> <input class="form-control" name="sub_task[]" id="sub_task_0" type="text" size="50" maxlength="100" required></td>
                                    <td><a data-toggle="modal" href="#myModal2" style="color:#0000CC; text-decoration:underline;" onClick="call_subtaskdetails(0)">Details</a></td>
                                    <td><input name="from_date[]" id="from_date_0" type="text" class="form-control" onChange="changedaterange('0','from')" required autocomplete="off"></td>
                                    <td><input name="to_date[]" id="to_date_0" type="text" class="form-control" onChange="changedaterange('0','to')" required autocomplete="off"></td>
                                    <td><select class="form-control " id="stask_type_0" name="stask_type[]" style="width:80px;"><?PHP echo $task_type_str ?></select></td>
                                    <td><select class="form-control " id="stask_report_0" name="stask_report[]" style="width:80px;"><?PHP echo $task_rtype_str ?></select></td>
                                    <td id="assign_0"><select name="emp_assign_0[]" id="emp_assign_0" multiple="multiple" class="form-control"></select></td>
                                    <td><input class="form-control" name="sms[]" id="sms_0" type="checkbox" value="1"></td>
                                    <td id="part_0"><select name="emp_part_0[]" id="emp_part_0" multiple="multiple" class="form-control"></select></td>
                                    <td><input name="button" id="button_1" type="button" class="btn btn-info" onClick="call_add_rows()" value="+" /></td>
                                </tr>
                            </tbody>
                        </table>
                        <?PHP } ?>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane active" id="myModal4">
                    <div class="form-group ">
                        <div class="col-sm-12" id="div_part">
                            <?PHP if ($ftask_info[12]) echo $ftask_info[12];
                                else { ?>
                            <table class="table table-hover" id="sample_participate">
                                <thead>
                                    <tr>
                                        <th rowspan="2" style="background-color:#CCC;">#</th>
                                        <th rowspan="2" style="background-color:#DDD;">Participators</th>
                                        <th rowspan="2" style="background-color:#CCC;">Member</th>
                                        <th colspan="3" style="background-color:#DDD;text-align:center;">Planned</th>
                                        <th colspan="3" style="background-color:#CCC;text-align:center;">Actual</th>
                                        <th rowspan="2" style="background-color:#DDD;">&nbsp;</th>
                                    </tr>
                                    <tr>
                                        <th style="background-color:#DDD;"> Nos.</th>
                                        <th style="background-color:#EEE;"> Registration</th>
                                        <th style="background-color:#EEE;">Amount</th>
                                        <th style="background-color:#DDD;"> Nos.</th>
                                        <th style="background-color:#EEE;">Registration</th>
                                        <th style="background-color:#EEE;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd gradeX">
                                        <td><input class="form-control" name="part_id[]" id="part_id_0" type="hidden">1</td>
                                        <td><select class="form-control" id="part_participator_0" name="part_participator[]"><?PHP echo $participator_str ?></select></td>
                                        <td><input class="form-control" name="part_member[]" id="part_member_0" type="text"></td>
                                        <td><input class="form-control" name="part_member_count[]" id="part_member_count_0" type="text" style="width:80px;"></td>
                                        <td><input class="form-control" name="part_register[0]" id="part_register_0" type="checkbox" value="1" onclick="CalPartAmount(0)"></td>
                                        <td><input class="form-control" name="part_amount[0]" id="part_amount_0" type="text" style="width:80px;" disabled></td>
                                        <td><input class="form-control" name="part_member_acount[]" id="part_member_acount_0" type="text" style="width:80px;"></td>
                                        <td><input class="form-control" name="part_aregister[0]" id="part_aregister_0" type="checkbox" value="1" onclick="CalPartAAmount(0)"></td>
                                        <td><input class="form-control" name="part_aamount[0]" id="part_aamount_0" type="text" style="width:80px;" disabled></td>
                                        <td><input name="button" id="part_button_1" type="button" class="btn btn-info" onClick="call_part_add_rows(0)" value="+" /></td>
                                    </tr>
                                </tbody>
                            </table>
                            <?PHP } ?>
                        </div>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane" id="myModal12">
                    <div class="form-group ">
                        <div class="col-sm-12" id="div_cheifguest">
                            <?PHP if ($ftask_info[29]) echo $ftask_info[29];
                                else { ?>
                            <table class="table table-hover" id="sample_cheif_guest">
                                <thead>
                                    <tr>
                                        <th style="background-color:#CCC;">#</th>
                                        <th style="background-color:#DDD;">Name</th>
                                        <th style="background-color:#CCC;">Designation</th>
                                        <th style="background-color:#DDD;">Organisation</th>
                                        <th style="background-color:#EEE;">Mobile</th>
                                        <th style="background-color:#EEE;">Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd gradeX">
                        <td rowspan="2">1</td>
                        <td><input name="cg_name[]" id="cg_name_0" type="text" class="form-control" placeholder="Name"></td>
                        <td><input class="form-control" name="cg_designation[]" id="cg_designation_0" type="text" placeholder="Designation"></td>
                        <td><input class="form-control" name="cg_organisation[]" id="cg_organisation_0" type="text" placeholder="Organisation"></td>
                        <td><input class="form-control" name="cg_mobile[]" id="cg_mobile_0" type="text" placeholder="Mobile"></td>
                        <td><input class="form-control" name="cg_email[]" id="cg_email_0" type="text" placeholder="Email"></td>
                                    </tr>
                                    <tr>
                                         <td colspan="2"><input class="form-control" name="cg_subject[]" id="cg_subject_0" type="text" placeholder="Subject/Title"></td>
                                         <td colspan="2"><textarea name="cg_about[]" id="cg_about_0" style="height:80px;" class="form-control" placeholder="About Chief Guest"></textarea></td>
                                         <td ><input class="form-control single_upload" name="tattach" id="cg_photo_0" type="file">
                                         <span id="progress_cg_photo_0"></span> 
                                         <span id="panel_cg_photo_0"> </span></td>
                                    </tr>
                                    
                                </tbody>
                            </table>
                            <input name="button"  type="button" class="btn btn-info pull-right" onClick="call_cg_add_rows()" value="+" />
                            
                            <?PHP } ?>
                        </div>
                    </div>
                    <!-- id="elm3" --> <input type="hidden" id="task_agenda" name="task_agenda" class="form-control" value="<?PHP echo $ftask_info[8]; ?>" />
                </div>
                <div role="tabpanel" class="tab-pane" id="myModal20">
                    
                    
                        <div class="col-sm-12" id="div_certificate">
                             <table class="table table-hover">
                                    <tr><th>Chief Guest Certificate</th>
                                        <th>Download</th>
                                    </tr>
                            <?PHP if ($ftask_info[44]) echo $ftask_info[44];
                                else { 
                                                echo $task_id_ref;
                                                ?>
                                        
                                
                            </table>  
                            
                            
                            <?PHP } ?>
                       
                    </div>
                    <!-- id="elm3" --> <input type="hidden" id="task_agenda" name="task_agenda" class="form-control" value="<?PHP echo $ftask_info[8]; ?>" />
                </div>
                <div role="tabpanel" class="tab-pane" id="myModal3">
                    <div class="form-group ">
                        <div class="col-sm-12" id="div_agenda">
                            <?PHP if ($ftask_info[11]) echo $ftask_info[11];
                                else { ?>
                            <table class="table table-hover" id="sample_agenda">
                                <thead>
                                    <tr>
                                        <th style="background-color:#CCC;">#</th>
                                        <th style="background-color:#DDD;">Date</th>
                                        <th style="background-color:#CCC;display:none;">Duration</th>
                                        <th style="background-color:#DDD;">Title</th>
                                        <th style="background-color:#EEE;">Whom</th>
                                        <th style="background-color:#DDD;">&nbsp;</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd gradeX">
                                        <td><input class="form-control" name="agenda_id[]" id="agenda_id_0" type="hidden">1</td>
                                        <td><input name="agenda_date[]" id="agenda_date_0" type="text" class="form-control dtcalendar agenda_date" style="width:170px;" autocomplete="off"></td>
                                        <td style="display:none;"><input class="form-control" name="agenda_duration[]" id="agenda_duration_0" type="text" style="width:80px;"></td>
                                        <td><input class="form-control" name="agenda_title[]" id="agenda_title_0" type="text"></td>
                                        <td><input class="form-control" name="agenda_whom[]" id="agenda_whom_0" type="text"></td>
                                        <td><input name="button" id="agenda_button_1" type="button" class="btn btn-info" onClick="call_agenda_add_rows()" value="+" /></td>
                                    </tr>
                                </tbody>
                            </table>
                            <?PHP } ?>
                        </div>
                    </div>
                    <!-- id="elm3" --> 
                </div>
                
                
                <div role="tabpanel" class="tab-pane" id="myModal15">
                    <div class="form-group ">
                        <div class="col-sm-12" id="div_mm_agenda">
                            <?PHP if ($ftask_info[42]) echo $ftask_info[42];
                                else { ?>
                            <table class="table table-hover" id="sample_mm_agenda">
                                <thead>
                                    <tr>  
                                        <th style="background-color:#DDD;">Title</th> 
                                        <th style="background-color:#DDD;">&nbsp;</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd gradeX">
                                        <td><input class="form-control" name="mm_agenda_id[]" id="mm_agenda_id_0" type="hidden">1</td>
                                         <td><input class="form-control" name="mm_agenda_title[]" id="mm_agenda_title_0" type="text"></td> 
                                        <td><input name="button" id="mm_agenda_button_1" type="button" class="btn btn-info" onClick="call_mm_agenda_add_rows()" value="+" /></td>
                                    </tr>
                                </tbody>
                            </table>
                            <?PHP } ?>
                        </div>
                    </div> 
                    <input type="hidden" id="task_agenda" name="task_agenda" class="form-control" value="<?PHP echo $ftask_info[8]; ?>" />
                </div>
                
                <div role="tabpanel" class="tab-pane" id="myModal5">
                     
                    <div class="form-group ">
                        <div class="col-sm-12">
                            <div class="form-group " id="div_circular" style="padding-left:20px;padding-right:20px;"><?PHP echo $ftask_info[13]; ?></div>
                            <div class="form-group">
                                <label for="circular_notes" class="control-label col-sm-2">Notes</label>
                                <div class="col-sm-5"> <textarea id="circular_notes" name="circular_notes" class="form-control"><?PHP echo $ftask_info[14]; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group ">
                                <label for="c_for" class="control-label col-sm-2">Copy to </label>
                                <div class="col-sm-5" id="div_circular_copyto">
                                    <?PHP if ($ftask_info[15]) echo $ftask_info[15];
                                        else { ?>
                                    <select name="copyto_dept[]" id="copyto_dept" class="form-control multiple" multiple>
                                        <?
                                                echo $department_str;
                                                ?>
                                        <?PHP } ?>
                                    </select>
                                </div>
                            </div>
                            <?PHP 
                           $cac='checked="checked"';
                            if($ftask_info[35]==0) $cac='';  else $cac='checked="checked"'; ?>
                            <div class="form-group ">
                                <label for="circular_agenda" class="control-label col-sm-2">Print Agenda</label>
                                <div class="col-sm-1" >
                                    <input class="form-control" name="circular_agenda" id="circular_agenda" type="checkbox"  <?PHP echo $cac ?> >
                                    </div>
                    </div>
                            <div class="col-sm-12" id="div_circular_print" style="display:none;"><?PHP echo $ftask_info[16]; ?></div>
                            <textarea id="idcard_style_id" style="display:none;"><?PHP $style_txt = "<link href='css/circular.css?v=2' rel='stylesheet' type='text/css' />";
                                                                                        echo htmlentities($style_txt, ENT_QUOTES); ?></textarea>
                        </div>
                        <div class="modal-footer"> <?PHP if($ftask_info[16]){ ?>
                            <button class="btn btn-danger btn-sm" name="Submit2" id="Submit" type="button" value="Print" onclick="callPrintContent('div_circular_print','0','idcard_style_id')"> Print Circular</button>
                             &nbsp;  <a class="btn btn-sm btn-danger padding_8" data-toggle="modal" href="#myModalSms" > Send Message</a> 
                             <?PHP } ?>
                        </div>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane" id="myModal6">
                    
                    <div class="form-group ">
                        <div class="col-sm-12" id="agenda_print_content"><?PHP echo $ftask_info[39]; ?></div> 
                    </div>
                    <div class="form-group ">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="minutes_meeting" class="control-label col-sm-8">Minutes of Meeting  </label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group ">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <div class="col-sm-10"> <textarea id="elm3" name="minutes_meeting" class="form-control"><?PHP echo $ftask_info[19]; ?></textarea></div>
                            </div>
                        </div>
                    </div>
                     <div class="form-group ">
                      <label for="tattach" class="control-label col-sm-2">Select Document</label>
                      <div class="col-sm-4">
                            <input type="file" name="mattach" id="mattach" multiple class="form-control" />
                            <span>Support: jpg, jpeg, png, gif, pdf, doc, docx, xls, xlsx ppt, pptx, zip </span>
                      </div> 
                      <div class="col-sm-3"><span id="progress_mattach" ></span><span id="error_mattach" ></span></div>
                    </div>
                    <div class="form-group "> 
                        <label class="control-label col-sm-2"> </label>
                        <div class="col-sm-4" id="panel_mattach"><?PHP echo $ftask_info[43] ?></div>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane" id="myModal7">
                    <div class="form-group ">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="web_content" class="control-label col-sm-2">Media Content</label>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-10"> <textarea id="elm4" name="web_content" class="form-control"><?PHP echo $ftask_info[20]; ?></textarea></div>
                            </div>
                            <div class="form-group">
                                <label for="web_facebook" class="control-label col-sm-2">Facebook</label>
                                <div class="col-sm-5"> <input type="text" id="web_facebook" name="web_facebook" class="form-control" value="<?PHP echo $ftask_info[22]; ?>" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="web_twitter" class="control-label col-sm-2">Twitter</label>
                                <div class="col-sm-5"> <input type="text" id="web_twitter" name="web_twitter" class="form-control" value="<?PHP echo $ftask_info[23]; ?>" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="web_instagram" class="control-label col-sm-2">Instagram</label>
                                <div class="col-sm-5"> <input type="text" id="web_instagram" name="web_instagram" class="form-control" value="<?PHP echo $ftask_info[24]; ?>" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="web_youtube" class="control-label col-sm-2">YouTube</label>
                                <div class="col-sm-5"> <input type="text" id="web_youtube" name="web_youtube" class="form-control" value="<?PHP echo $ftask_info[25]; ?>" />
                                </div>
                            </div>
                            <div class="form-group" style="display:none">
                                <label for="web_gallery" class="control-label col-sm-2">Photo Gallery</label>
                                <div class="col-sm-5"> <input type="file" id="web_gallery" name="web_gallery[]" multiple="true" class="form-control" />
                                    <span class="help-block">Support: <?PHP echo $images_config_label ?></span>
                                </div>
                            </div>
                            <div class="form-group" style="display:none">
                                <label for="web_gallery_list" class="control-label col-sm-2">Gallery</label>
                                <div class="col-sm-10" id="web_gallery_list"><?PHP echo $ftask_info[21]; ?></div>
                            </div>
                        </div>
                    </div>
                    <!-- end of tab -->
                </div>
                <div role="tabpanel" class="tab-pane" id="myModal8">
                    <div class="form-group ">
                        <div class="col-sm-12" id="div_organ">
                            <?PHP if ($ftask_info[26]) echo $ftask_info[26];
                                else { ?>
                            <table class="table table-hover" id="sample_organization">
                                <thead>
                                    <tr>
                                        <th rowspan="2" style="background-color:#CCC;">#</th>
                                        <th rowspan="2" style="background-color:#DDD;">Partners/Sponsors</th>
                                        <th rowspan="2" style="background-color:#CCC;">Name</th>
                                        <th rowspan="2" style="background-color:#DDD;">Logo</th>
                                        <th rowspan="2" style="background-color:#DDD;">&nbsp;</th>
                                        <th colspan="2" style="background-color:#CCC;text-align:center;">Sponsored </th>
                                        <th rowspan="2" style="background-color:#DDD;">&nbsp;</th>
                                    </tr>
                                    <tr>
                                        <th style="background-color:#CCC;">Planned</th>
                                        <th style="background-color:#DDD;">Actual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd gradeX">
                                        <td><input class="form-control" name="organ_id[]" id="organ_id_0" type="hidden">1</td>
                                        <td><select class="form-control" id="organ_organization_0" name="organ_organization[]"><?PHP echo $organization_str ?></select></td>
                                        <td><input class="form-control" name="organ_name[]" id="organ_name_0" type="text"></td>
                                        <td><input class="form-control single_upload" name="tattach" id="organ_logo_count_0" type="file">
                                         <span id="progress_organ_logo_count_0"></span>  </td>
                                        <td id="panel_organ_logo_count_0"></td>
                                        <td><input class="form-control" name="organ_amount[]" id="organ_amount_0" type="text" style="width:80px;"></td>
                                        <td><input class="form-control" name="organ_aamount[]" id="organ_aamount_0" type="text" style="width:80px;"></td>
                                        <td><input name="button" id="organ_button_1" type="button" class="btn btn-info" onClick="call_organ_add_rows(0)" value="+" /></td>
                                    </tr>
                                </tbody>
                            </table>
                            <?PHP } ?>
                        </div>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane" id="myModal9">
                    <div class="form-group ">
                        <div class="col-sm-12" id="div_photo">
                            <?PHP if ($ftask_info[27]) echo $ftask_info[27];
                                else { ?>
                            <table class="table table-hover" id="sample_photo">
                                <thead>
                                    <tr>
                                        <th style="background-color:#CCC;">#</th>
                                        <th style="background-color:#CCC;">Title</th>
                                        <th style="background-color:#DDD;">Pictures</th>
                                        <th style="background-color:#DDD;">&nbsp;</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd gradeX">
                                        <td><input class="form-control" name="photo_id[]" id="photo_id_0" type="hidden">1</td>
                                        <td><input class="form-control" name="photo_title[]" id="photo_title_0" type="text"></td>
                                        <td><input class="form-control multi_upload" name="tattach" id="photo_pictures_0" type="file" multiple="true">
                                         <span id="progress_photo_pictures_0"></span>  </td>
                                        <td id="panel_photo_pictures_0"></td>
                                        <td><input name="button" id="photo_button_1" type="button" class="btn btn-info" onClick="call_photo_add_rows()" value="+" /></td>
                                    </tr>
                                </tbody>
                            </table>
                            <?PHP } ?>
                        </div>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane" id="myModal10">
                    <div class="form-group ">
                        <div class="col-sm-12" id="div_letter">
                            <?PHP if ($ftask_info[28]) echo $ftask_info[28];
                                else { ?>
                                
                                
                            <table class="table table-hover" id="task_letter">
                                <thead>
                                    <tr>
                                        <th style="background-color:#CCC;">#</th>
                                        <th style="background-color:#CCC;">Title</th>
                                        <th style="background-color:#DDD;">Responsibilty</th> 
                                    </tr>
                                </thead>
                                <tbody>
                                    <?PHP 
                                    $sel_opt=array("Pooja & Decoration", "Seating Arrangement", "Food & Snacks", "Transport", "Information Technology", "Electrician");
                                    $lcounter=0;
                                    foreach($sel_opt as $sel_label){
                                    echo '<tr class="odd gradeX">
                                        <td rowspan="2" valign="top">'.($lcounter+1).'</td>
                                        <td> 
                                            <input class="form-control" name="letter_title[]" id="letter_title_'.$lcounter.'" type="text" readonly value="'.$sel_label.'"  >
                                        </td> 
                                        <td><input class="form-control" name="letter_responsibility[]" id="letter_responsibility_'.$lcounter.'" type="text" ></td>  
                                    </tr>
                                    <tr>
                                         <td colspan="2"><textarea name="letter_description[]" id="letter_description_'.$lcounter.'" style="height:100px;" class="form-control " ></textarea></td>
                                    </tr>'; 
                                    $lcounter++;
                                    }
                                    ?>
                                </tbody>
                            </table><input name="button"  type="button" class="btn btn-info pull-right" onClick="call_letter_add_rows()" value="+" />
                            <?PHP } ?>
                            
                        </div>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane" id="myModal11">
                    <div class="form-group">
                      <label class="control-label col-sm-2" for="inputSuccess">Status</label>
                      <div class="col-sm-8"> 
					  <?PHP $ck1=$ck2=$ck3=$ck4=$ckdisp=''; 
					  if($ftask_info[30]=='Cancelled') $ck4='checked'; 
					  else if($ftask_info[30]=='Onhold') $ck3='checked'; 
					  else if($ftask_info[30]=='Completed') $ck2='checked'; 
					  else{ $ck1='checked'; $ckdisp='style="display:none;"'; } ?>
					  
					  <label title="Open"> <input type="radio" name="closed_status" id="closed_status0" value="Open" <?PHP echo $ck1; ?> onclick="call_pstatus()"> Open</label> 
					  <label title="Completed"> <input type="radio" name="closed_status" id="closed_status1" value="Completed" <?PHP echo $ck2; ?> onclick="call_pstatus()"> Completed</label>
                      
                      
                       <label title="Onhold" style="display:none;"> <input type="radio" name="closed_status" id="closed_status2"  value="Onhold"  <?PHP echo $ck3; ?> onclick="call_pstatus()"> Onhold</label>
					   <label title="Cancelled" style="display:none;"> <input type="radio" name="closed_status" id="closed_status3"  value="Cancelled" <?PHP echo $ck4; ?> onclick="call_pstatus()"> Cancelled</label>
                                      
                                      </div>
                  </div>

					  <div class="form-group project-status" <?PHP echo $ckdisp ?> >
                          <label class="control-label col-sm-2" for="completed_date">Date </label>
                      <div class="col-sm-2">                         
                             <input name="completed_date" id="completed_date" type="text" class="form-control calendar close_datepicker" value="<?PHP echo ($ftask_info[31]?$ftask_info[31]:date('d-m-Y')); ?>"  required autocomplete="off">
                          </div>
                      </div>
					   
			        <div class="form-group project-status" <?PHP echo $ckdisp ?> >
                          <label class="control-label col-sm-2" for="task_remarks">Remarks </label>
                      <div class="col-sm-5">                         
                              <textarea name="task_remarks"   id="task_remarks" class="form-control" ><?PHP echo htmlentities($ftask_info[32], ENT_QUOTES) ?></textarea>
                          </div>
                      </div>
                       
			        <div class="form-group project-status" <?PHP echo $ckdisp ?> >
                          <label class="control-label col-sm-2" for="task_email">Emails </label>
                      <div class="col-sm-5">                         
                              <textarea name="task_email"   id="task_email" class="form-control" ><?PHP echo ($ftask_info[40]?htmlentities($ftask_info[40], ENT_QUOTES):'principal@apdch.edu.in,md@mapims.org') ?></textarea>
                          </div>
                      </div>
                      
                       <div class="form-group project-status" <?PHP echo $ckdisp ?> >
                        <div class="col-sm-offset-2 col-sm-3">
                            <button class="btn btn-danger btn-md" name="Submit" id="submit_button" type="submit" value="SaveandEmail"> Save & Send Email</button> 
                        </div>
                    </div>
            
                      
                </div>
                <div role="tabpanel" class="tab-pane" id="myModal13">
                    <div class="form-group ">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="event_logo" class="control-label col-sm-2">Event Logo</label>
                                 <div class="col-sm-5">                         
                             <input class="form-control single_upload" name="tattach" id="event_logo" type="file">
                                         <span id="progress_event_logo"></span><span id="panel_event_logo"><?PHP echo $ftask_info[33] ?></span>
                          </div>
                            </div>
                        </div>
                    </div>
                       <div class="form-group " style="display:none">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="event_moto" class="control-label col-sm-2">Event Moto</label>
                                 <div class="col-sm-5">                         
                             <input class="form-controld" name="event_moto" id="event_moto" type="text" size="50" value="<?PHP echo $ftask_info[34] ?>" >
                                      
                          </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group ">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="event_invitation" class="control-label col-sm-2">Invitation</label>
                                 <div class="col-sm-5">                         
                             <input class="form-control single_upload" name="tattach" id="event_invitation" type="file">
                                         <span id="progress_event_invitation"></span><span id="panel_event_invitation"><?PHP echo $ftask_info[45] ?></span>
                                      
                          </div>
                            </div>
                        </div>
                    </div>
                    
                </div> 
                <div role="tabpanel" class="tab-pane" id="myModal14"> 
                    <div class="form-group">
                        <label for="att_committee" class="control-label col-sm-2">Select Staff</label>
                        <div class="col-sm-5">                         
                            <select class="form-control multiple" name="att_committee[]" id="att_committee" multiple onchange="callCommitteeList()">
                                <?PHP 
                                    $committee_list=explode(',',$ftask_info[36]);
                                    $st_to_date=($ftask_info[3]?date('Y-m-d',strtotime($ftask_info[3])):date('Y-m-d'));
                                    
                                    $result_staff = mysqli_query($GLOBALS["__CIS_MYSQLI"], 'SELECT id, staff_id, staff_title, staff_name, staff_initial FROM  staff_profile_tb WHERE del=1 AND (releaving_date > DATE(NOW()) OR releaving_date="0000-00-00")  ' . $staff_id_search . '  ORDER BY staff_id ASC');
                                    while (($row_staff = mysqli_fetch_array($result_staff)) != false) {
                                        $st_id = $row_staff[0];
                                        $st_name = $row_staff[1] . ' - ' . stripslashes(trim($row_staff[2] . ' ' . $row_staff[3] . ' ' . $row_staff[4]));
                                        echo "<option value='$st_id' ".(in_array($st_id,$committee_list)==true?'selected':'')." >$st_name</option>"; 
                                    } 
                                ?>
                            </select>
                        </div>
                    </div> 
                    <div class="form-group">
                        <label class="control-label col-sm-12">Attended</label>
                        <div class="col-sm-12" >      <?PHP 
                                    echo $ftask_info[37];
                                    
                                ?>
                            
                        </div>
                        <div class="col-sm-12" id="committee_attendance_con">      <?PHP 
                                    echo $ftask_info[38];
                                    
                                ?>
                            
                        </div>
                    </div>
                </div>  
            </div>
            <div style="height: 50px;"></div>
            <div class="form-group" id="f_status">
                <div class="col-sm-offset-1 col-sm-3">
                    <button class="btn btn-danger btn-lg btn-block" name="Submit" id="submit_button" type="submit" value="Save"> Save </button>
                    <input type="hidden" name="form_reset" value="<?PHP echo date('His') . rand(0000, 1111); ?>" />
                    <input type="hidden" id="fresult" />
                </div>
            </div>
        </div>
        <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title">Sub Task Description</h4>
                    </div>
                    <div class="modal-body">
                        <p id="subtask_title_id"></p>
                        <textarea id="elm2" name="elm2" class="form-control" style="height:200px;"></textarea>
                        <input type="hidden" id="subtask_description_id" name="subtask_description_id" />
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger btn-lg btn-block" type="button" value="Update" name="Update" onClick="call_subtask_update()">Update</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group" id="f_status">
            <div class="col-sm-offset-2 col-sm-10">
                <span id="hvalidate">&nbsp;</span>
            </div>
        </div>
</form>
</div>
        <?PHP echo $report ?>
        <input type="hidden" id="hdtaskid" value="<?PHP echo $task_id_ref ?>" />
    </div>
</section>
</aside>
<aside class="profile-info container col-lg-2">
<section class="panel">
    <header class="panel-heading">
        Last Task
    </header>
    <div class="list-group">
        <div class="col-sm-12">
            <?
            $sql = 'SELECT  A.task_id, A.task_name, B.client_name  FROM t_task_allocation AS A INNER JOIN t_client_master AS B ON A.client_id=B.id WHERE A.del=1  AND A.status="Open"  ' . str_replace('created_by=', 'A.created_by=', $member_name_filter_str) . ' ORDER BY  substr(A.task_id,3)+0 DESC LIMIT 0,1';
            $result = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql);
            $row = mysqli_fetch_array($result);
            $task_id = $row[0];
            $task_name = $row[1];
            $client_name = $row[2];
            echo '<h4>' . $task_id . ' - ' . stripslashes($task_name) . '<br><span style="font-size:11px;">' . stripslashes($client_name) . '</span></h4>';
            ?>
            <h3>&nbsp;</h3>
        </div>
    </div>
</section>
<section class="panel" id="availability_status" style="display:none;">
</section>
<section class="panel" id="task_updated_status" style="display:none;">
    <?PHP echo $ftask_info[7]; ?>
</section>
</aside>
<?PHP } ?>
</aside>
</div>
            </section>
        </section>
        <!--main content end-->
    </section>
    <?
    if ($id_cards_details) echo "$(document).ready(function() { callPrintContent('div_circular_print','0','idcard_style_id') });";
    ?>
    <textarea id="sttype_str_ref" style="display:none;"><?PHP echo htmlentities($task_type_str, ENT_QUOTES); ?></textarea>
    <textarea id="streport_str_ref" style="display:none;"><?PHP echo htmlentities($task_rtype_str, ENT_QUOTES); ?></textarea>
    <textarea id="participator_str_ref" style="display:none;"><?PHP echo htmlentities($participator_str, ENT_QUOTES); ?></textarea>
    <textarea id="organization_str_ref" style="display:none;"><?PHP echo htmlentities($organization_str, ENT_QUOTES); ?></textarea>
    <?PHP echo $basic_js_details_array['basic'] . $basic_js_details_array['date_time_picker_1'] . $basic_js_details_array['drop_down'] . $basic_js_details_array['text_editor'].
    $basic_js_details_array['date_picker'];  ?>
    <script type="text/javascript" src="assets/texteditor/texteditor3.js"></script>
    <script type="text/javascript" src="assets/texteditor/texteditor4.js"></script>
    <script src="js/fileUploader.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $(document).unbind('keypress', 'ctrl+s', function(evt) {
                return false;
            });
            $(document).bind('keydown', function(event) {
                if (event.ctrlKey || event.metaKey) {
                    switch (String.fromCharCode(event.which).toLowerCase()) {
                        case 's':
                            $('#submit_button').click();
                            return false;
                            break;
                    }
                }
            });
        });
        
        /************ Search Date***********/
    $(function(){
      setOnlyDatepicker("#search_from_date","#search_to_date");
       $('#search_category').change(function(){}).multipleSelect({ });
   });
   /**************/
        function callSendSMS(){
            var task_id_ref = document.getElementById('task_id_ref').value; 
            $("#send_sms_con").html('');
            console.log(task_id_ref);
            if (task_id_ref !='') {
                $("#send_sms_con").html('Sending...');
                $.ajax({
                    type: "GET",
                    url: "st_task_allocation_amore.php?task_id=" + task_id_ref + "&flag=5",
                    cache: false,
                    async: false,
                    success: function(rsponse) { 
                        $("#send_sms_con").html(rsponse); 
                        setTimeout(function() { $("#send_sms_con").html(""); $("#myModalSms").modal("hide"); }, 5000);
                    }
                });
            }
        }
        ///////////////////task title call/////////////////////////
        function CallClientTask() {
            var client_name = document.getElementById('client_name').value;
            $("#client_details").css("display", "none");
            $(".task_details").css("display", "none");
            $("#client_name").attr('style', $("#client_name").find('option:selected').attr('style'));
            if (client_name !='') {
                $.ajax({
                    type: "GET",
                    url: "st_task_allocation_amore.php?client_id=" + client_name + "&flag=1",
                    cache: false,
                    async: false,
                    success: function(rsponse) {
                        var array_return = rsponse.split("^^^^^");
                        //alert(array_return[1]);
                        document.getElementById('span_task').innerHTML = array_return[1];
                        $("#client_details").css("display", "block");
                        if (document.getElementById('hdtaskid').value) {
                            document.getElementById('task_id_ref').value = document.getElementById('hdtaskid').value;
                            document.getElementById('hdtaskid').value = '';
                        }
                        CallTaskDetails();
                    }
                });
            }
        }
        function callCommitteeList(){
            var clist=$("#att_committee").val(); 
            var catt = [];
            $("input[name='att_staff[]']:checked").each(function() {
                catt.push($(this).val());
            });

            var cdate=$("#target_date").val();
            
            if (clist !='') {
                $.ajax({
                    type: "GET",
                    url: "st_task_allocation_amore.php?clist=" + clist + "&catt=" + catt + "&cdate=" + cdate + "&flag=4",
                    cache: false,
                    async: false,
                    success: function(rsponse) { 
                       $("#committee_attendance_con").html(rsponse); 
                    }
                });
            }  
        }
        ///////////////////clear details /////////////////////////
        function clear_input() {
            document.getElementById('task_name').value = '';
            document.getElementById('task_id').value = '';
            document.getElementById('program_date').innerHTML = '';
            document.getElementById('start_date').value = '';
            document.getElementById('target_date').value = '';
            document.getElementById('priority1').checked = true;
            document.getElementById('elm2').value = '';
            document.getElementById('selected_employee_list_id').innerHTML = '';
            document.getElementById('employee_list_id').innerHTML = '<select name="staff_id[]" id="staff_id" class="form-control" required ></select>';
            document.getElementById('div_sub_task').innerHTML = '<table class="table table-hover" id="sample_1"> <thead> <tr>  <th style="display:none">Sub Task Name</th> <th>Start Date</th> <th>Target Date</th> <th>Assign</th> <th>Send SMS</th><th>Participant</th>  <th>&nbsp;</th>   </tr> </thead>  <tbody> <tr class="odd gradeX">  <td style="display:none"> <input class="form-control" name="sub_task[]" id="sub_task_0" type="text" size="50" maxlength="100"  ></td>  <td><input name="from_date[]" id="from_date_0" type="text" class="form-control" autocomplete="off"></td> <td><input name="to_date[]" id="to_date_0" type="text" class="form-control" autocomplete="off" ></td> <td id="assign_0"><select name="emp_assign_0[]" id="emp_assign_0" multiple="multiple" class="form-control" required ></select></td> <td ><input type="checkbox" name="sms[]" id="sms_0"  value="1"/></td> <td id="part_0"><select name="emp_part_0[]" id="emp_part_0" multiple="multiple" class="form-control" required ></select></td><td><input name="button" id="button_1" type="button" class="btn btn-info" onClick="call_add_rows()" value="+" /></td>  </tr> </tbody> </table>';
            document.getElementById('div_agenda').innerHTML = '<table class="table table-hover" id="sample_agenda"> <thead> <tr><th> #</th> <th> Date</th> <th style="display:none;">Duration</th> <th>Title</th> <th>Whom</th> <th>&nbsp;</th>   </tr> </thead>  <tbody> <tr class="odd gradeX"> <td>1</td> <td > <input class="form-control" name="agenda_date[]" id="agenda_date_0" type="text" size="50" maxlength="100"  ></td>  <td style="display:none;"><input name="agenda_duration[]" id="agenda_duration_0" type="text" class="form-control" autocomplete="off"></td> <td><input name="agenda_title[]" id="agenda_title_0" type="text" class="form-control" autocomplete="off" ></td> <td ><input name="agenda_whom[]" id="agenda_whom_0" type="text" class="form-control" autocomplete="off" ></td> <td><input name="button" id="agenda_button_1" type="button" class="btn btn-info" onClick="call_agenda_add_rows()" value="+" /></td>  </tr> </tbody> </table>';
            document.getElementById('div_part').innerHTML = '<table class="table table-hover" id="sample_participate"> <thead> <tr><th> #</th> <th> Participators</th> <th>Member</th> <th>Planned Nos.</th> <th>Planned Registration</th><th>Amount</th><th>Actual Nos.</th><th>Actual Registration.</th> <th>&nbsp;</th>   </tr> </thead>  <tbody> <tr class="odd gradeX"><td><input class="form-control" name="part_id[]" id="part_id_0" type="hidden" >1</td>  <td > <select class="form-control " id="part_participator_0" name="part_participator[]" ></select> </td><td><input class="form-control" name="part_member[]" id="part_member_0" type="text" ></td> <td><input class="form-control" name="part_member_count[]" id="part_member_count_0" type="text"  style="width:80px;" ></td> <td ><input class="form-control" name="part_register[0]" id="part_register_0" type="checkbox" value="1"    onclick="CalPartAmount(0)"></td> <td><input class="form-control" name="part_amount[0]" id="part_amount_0" type="text" disabled style="width:80px;"></td><td><input class="form-control" name="part_member_acount[]" id="part_member_acount_0" type="text"  style="width:80px;" ></td> <td ><input class="form-control" name="part_aregister[0]" id="part_aregister_0" type="checkbox" value="1"    onclick="CalPartAAmount(0)"></td> <td><input class="form-control" name="part_aamount[0]" id="part_aamount_0" type="text" disabled style="width:80px;"></td><td><input name="button" id="part_button_1" type="button" class="btn btn-info" onClick="call_part_add_rows(0)" value="+" /></td>  </tr> </tbody> </table>';
            document.getElementById('div_organ').innerHTML = '<table class="table table-hover" id="sample_organization"> <thead> <tr><th> #</th> <th> Partners/Sponsors</th> <th>Name</th>  <th>Logo</th> <th>&nbsp;</th> <th>Planned Sponsored</th> <th>Actual Sponsored</th> <th>&nbsp;</th> </tr> </thead>  <tbody> <tr class="odd gradeX"><td><input class="form-control" name="organ_id[]" id="organ_id_0" type="hidden" >1</td>  <td > <select class="form-control " id="organ_organization_0" name="organ_organization[]" ></select> </td><td><input class="form-control" name="organ_name[]" id="organ_name_0" type="text" ></td> <td><input class="form-control single_upload" name="tattach" id="organ_logo_0" id="organ_logo_0" type="file"   ><span id="progress_organ_logo_0"></span></td> <td id="panel_organ_logo_0"></td><td><input class="form-control" name="organ_amount[]" id="organ_amount_0" type="text" style="width:80px;" ></td><td><input class="form-control" name="organ_aamount[]" id="organ_aamount_0" type="text" style="width:80px;"></td><td><input name="button" id="organ_button_1" type="button" class="btn btn-info" onClick="call_organ_add_rows(0)" value="+" /></td>  </tr> </tbody> </table>';
            document.getElementById('div_photo').innerHTML = '<table class="table table-hover" id="sample_photo"> <thead> <tr><th> #</th> <th>Title</th> <th>Pictures</th> <th>&nbsp;</th> <th>&nbsp;</th>   </tr> </thead>  <tbody> <tr class="odd gradeX"><td><input class="form-control" name="photo_id[]" id="photo_id_0" type="hidden" >1</td>  <td><input class="form-control" name="photo_title[]" id="photo_title_0" type="text" ></td> <td><input class="form-control multi_upload" name="tattach" id="photo_pictures_0" type="file" multiple="true"  ><span id="progress_photo_pictures_0"></span></td> <td id="panel_photo_pictures_0"></td><td><input name="button" id="photo_button_1" type="button" class="btn btn-info" onClick="call_photo_add_rows()" value="+" /></td>  </tr> </tbody> </table>';
            document.getElementById('elm3').value = '';
            document.getElementById('elm4').value = '';
        }
        ///////////////////task details call/////////////////////////
        function CallTaskDetails1() {
            $(".task_details").css("display", "block");
            $('#staff_id').multipleSelect({
                filter: true
            });
            setDatepicker('#start_date', '#target_date');
            $(".agenda_date").datetimepicker({
                format: "dd-mm-yyyy hh:ii",
                weekStart: 1,
                autoclose: 0,
                startView: 2,
                forceParse: 0
            });
            $("#completed_date").datetimepicker({
                format: "dd-mm-yyyy",
                weekStart: 1,
                autoclose: 0,
                startView: 2,
                forceParse: 0,
                            minView: 2
            });
            
            setdaterange(1);
            call_assign_employee('');
            callFileUploaderInit()
        }
        function CallTaskDetails() {
            var client_name = document.getElementById('client_name').value;
            var task_id_ref = document.getElementById('task_id_ref').value;
            clear_input();
            $(".task_details").css("display", "none");
            $("#task_id_ref").attr('style', $("#task_id_ref").find('option:selected').attr('style'));
            if (task_id_ref) {
                $.ajax({
                    type: "GET",
                    url: "st_task_allocation_amore.php?client_id=" + client_name + "&task_id=" + task_id_ref + "&flag=2",
                    cache: false,
                    async: false,
                    success: function(rsponse) {
                        $(".task_details").css("display", "block");
                        var array_return = JSON.parse(rsponse);
                        document.getElementById('task_name').value = array_return[0];
                        document.getElementById('task_id').value = array_return[1];
                        document.getElementById('start_date').value = array_return[10];
                        document.getElementById('target_date').value = array_return[3];
                        if (array_return[4] == "High")
                            document.getElementById('priority1').checked = true;
                        else if (array_return[4] == "Medium")
                            document.getElementById('priority2').checked = true;
                        else if (array_return[4] == "Low")
                            document.getElementById('priority3').checked = true;
                        document.getElementById('employee_list_id').innerHTML = array_return[5];
                        document.getElementById('div_sub_task').innerHTML = array_return[6];
                        document.getElementById('task_updated_status').innerHTML = array_return[7];
                        document.getElementById('task_agenda').value = array_return[8];
                        document.getElementById('program_date').innerHTML = array_return[9];
                        document.getElementById('div_agenda').innerHTML = array_return[11];
                        document.getElementById('div_part').innerHTML = array_return[12];
                        document.getElementById('div_circular').innerHTML = array_return[13];
                        document.getElementById('circular_notes').value = array_return[14];
                        document.getElementById('div_circular_copyto').innerHTML = array_return[15];
                        document.getElementById('div_circular_print').innerHTML = array_return[16];
                        document.getElementById('process_owner').innerHTML = array_return[17];
                        document.getElementById('venue').innerHTML = array_return[18];
                        document.getElementById('elm3').value = array_return[19];
                        document.getElementById('elm4').value = array_return[20];
                        document.getElementById('web_gallery_list').innerHTML = array_return[21];
                        document.getElementById('web_facebook').value = array_return[22];
                        document.getElementById('web_twitter').value = array_return[23];
                        document.getElementById('web_instagram').value = array_return[24];
                        document.getElementById('web_youtube').value = array_return[25];
                        document.getElementById('div_organ').innerHTML = array_return[26];
                        document.getElementById('div_photo').innerHTML = array_return[27];
                        document.getElementById('div_letter').innerHTML = array_return[28];
                        document.getElementById('div_cheifguest').innerHTML = array_return[29];
                        document.getElementById('div_certificate').innerHTML = array_return[44];
                        
                         document.getElementById('panel_event_logo').innerHTML = array_return[33];
                         document.getElementById('panel_event_invitation').innerHTML = array_return[45];
                          document.getElementById('event_moto').innerHTML = array_return[34];
                            if(array_return[35]==0)
                            document.getElementById('circular_agenda').checked = false;
                            else
                            document.getElementById('circular_agenda').checked = true;
                        
                        
                        if(array_return[30]=='Cancelled') $("#closed_status3").trigger("click");
                        else if(array_return[30]=='Onhold') $("#closed_status2").trigger("click");
                        else if(array_return[30]=='Completed') $("#closed_status1").trigger("click");
                        else  $("#closed_status0").trigger("click");
                         
                            
                        document.getElementById('completed_date').value = array_return[31];
                        document.getElementById('task_remarks').value = array_return[32];
                        document.getElementById('budget_div_head').innerHTML = '<a href="task_budget_sheet.php?id=' + task_id_ref + '" target="_parent" >Budget</a>';
                        if (array_return[16] !='') document.getElementById('Submit').disabled = false;
                        else document.getElementById('Submit').disabled = true;
                        document.getElementById('agenda_print_content').innerHTML = array_return[39]; 
                        document.getElementById('task_email').innerHTML = array_return[40];  
                        callSubTaskList(array_return[41]);
                        document.getElementById('div_mm_agenda').innerHTML = array_return[42];  
                        document.getElementById('panel_mattach').innerHTML = array_return[43];  
                        
                        
                        $('#staff_id').multipleSelect({
                            filter: true
                        });
                        setDatepicker('#start_date', '#target_date');
                        $(".agenda_date").datetimepicker({
                            format: "dd-mm-yyyy hh:ii",
                            weekStart: 1,
                            autoclose: 0,
                            startView: 2,
                            forceParse: 0
                        });
                        $("#completed_date").datetimepicker({
                            format: "dd-mm-yyyy",
                            weekStart: 1,
                            autoclose: 0,
                            startView: 2,
                            forceParse: 0,
                            minView: 2
                        });
                        setdaterange(1);
                        call_assign_employee('');
                        callFileUploaderInit()
                    }
                });
            }
        }
        function callSubTaskList(tstr){ 
            $(".taskstype").css("display","none");
            $(".taskstype").removeClass("view");
            if(tstr!=""){
                tlist=tstr.split(','); 
                for(var i=0;i<tlist.length;i++){ 
                    $("#"+tlist[i]+"_div_head").css("display","inline-block");
                    $("#"+tlist[i]+"_div_head").addClass("view");
                }
            }
            else{
               $(".taskstype").addClass("view");
               $(".taskstype").css("display","inline-block");  
            }
            var current_tab='';
            $(".taskstype.view").each(function() {
                var id=$(this).attr("id");
                if(id!="budget_div_head" && current_tab==''){
                    current_tab=id;
                } 
            });
            if(current_tab)$("#"+current_tab+" a").trigger("click");

        }
        ///////////////////task date update///////////////////////// 
        $(document).ready(function() {
            setDatepicker('#start_date', '#target_date');
            callSubTaskList("<?PHP echo $ftask_info[41] ?>");
            $('.multiple').multipleSelect({
                filter: true
            });
           // setTexteditor(".d_textarea");
        });
        function setDatepicker(frange, trange) {
            $(frange).datetimepicker("remove");
            $(trange).datetimepicker("remove");
            var frval = $(frange).val();
            var trval = $(trange).val();
            if (trval) {
                $(frange).datetimepicker({
                    format: "dd-mm-yyyy hh:ii",
                    weekStart: 1,
                    autoclose: 0,
                    startView: 2,
                    forceParse: 0
                });
                //, endDate: "'"+trval+"'"
            } else {
                $(frange).datetimepicker({
                    format: "dd-mm-yyyy hh:ii",
                    weekStart: 1,
                    autoclose: 0,
                    startView: 2,
                    forceParse: 0
                });
            }
            if (frval) {
                $(trange).datetimepicker({
                    format: "dd-mm-yyyy hh:ii",
                    weekStart: 1,
                    autoclose: 0,
                    startView: 2,
                    forceParse: 0
                });
                //startDate: "'"+frval+"'",
            } else {
                $(trange).datetimepicker({
                    format: "dd-mm-yyyy hh:ii",
                    weekStart: 1,
                    autoclose: 0,
                    startView: 2,
                    forceParse: 0
                });
            }
            $(frange + ", " + trange).change(function() {
                var frval = $(frange).val();
                var trval = $(trange).val();
                if (trval) {
                    $(frange).datetimepicker("remove");
                    $(frange).datetimepicker({
                        format: "dd-mm-yyyy hh:ii",
                        weekStart: 1,
                        autoclose: 0,
                        startView: 2,
                        forceParse: 0
                    });
                    //, endDate: "'"+trval+"'" 
                    setdaterange(0);
                }
                if (frval) {
                    $(trange).datetimepicker("remove");
                    $(trange).datetimepicker({
                        format: "dd-mm-yyyy hh:ii",
                        weekStart: 1,
                        autoclose: 0,
                        startView: 2,
                        forceParse: 0
                    });
                    //, startDate: "'"+frval+"'" 
                    setdaterange(0);
                }
            });
        }
        function setDateTimepicker(frange, trange, rf, rt) {
            $(frange).datetimepicker("remove");
            $(trange).datetimepicker("remove");
            var frval = $(frange).val();
            var trval = $(trange).val();
            var fdt = $(rf).val();
            var tdt = $(rt).val();
            if (trval) {
                $(frange).datetimepicker({
                    format: "dd-mm-yyyy hh:ii",
                    weekStart: 1,
                    autoclose: 0,
                    startView: 2,
                    startDate: "'" + fdt + "'",
                    endDate: "'" + trval + "'",
                    forceParse: 0
                });
            } else {
                $(frange).datetimepicker({
                    format: "dd-mm-yyyy hh:ii",
                    weekStart: 1,
                    autoclose: 0,
                    startView: 2,
                    forceParse: 0,
                    startDate: "'" + fdt + "'",
                    endDate: "'" + tdt + "'"
                });
            }
            if (frval) {
                $(trange).datetimepicker({
                    format: "dd-mm-yyyy hh:ii",
                    weekStart: 1,
                    autoclose: 0,
                    startView: 2,
                    startDate: "'" + frval + "'",
                    endDate: "'" + tdt + "'",
                    forceParse: 0
                });
            } else {
                $(trange).datetimepicker({
                    format: "dd-mm-yyyy hh:ii",
                    weekStart: 1,
                    autoclose: 0,
                    startView: 2,
                    forceParse: 0,
                    startDate: "'" + fdt + "'",
                    endDate: "'" + tdt + "'"
                });
            }
            $(frange + ", " + trange).change(function() {
                var frval = $(frange).val();
                var trval = $(trange).val();
                var fdt = $('#start_date').val();
                var tdt = $('#target_date').val();
                if (trval) {
                    $(frange).datetimepicker("remove");
                    $(frange).datetimepicker({
                        format: "dd-mm-yyyy hh:ii",
                        weekStart: 1,
                        autoclose: 0,
                        startView: 2,
                        forceParse: 0,
                        startDate: "'" + fdt + "'",
                        endDate: "'" + trval + "'"
                    });
                }
                if (frval) {
                    $(trange).datetimepicker("remove");
                    $(trange).datetimepicker({
                        format: "dd-mm-yyyy hh:ii",
                        weekStart: 1,
                        autoclose: 0,
                        startView: 2,
                        forceParse: 0,
                        startDate: "'" + frval + "'",
                        endDate: "'" + tdt + "'"
                    });
                }
            });
        }
        
        
        function setOnlyDatepicker(frange,trange)
{

$( frange ).datepicker( "remove" );
$( trange ).datepicker( "remove" );

var frval=$(frange).val();
var trval=$(trange).val();
if(trval)
{
$(frange).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, startView: 0,
endDate: "'"+trval+"'" });
}
else{
  $(frange ).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0  });
}
if(frval)
{
$(trange).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, startView: 0,
startDate: "'"+frval+"'"  , endDate: "'"+trval+"'" });
}
else {
  $( trange ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0 , endDate: "'"+trval+"'"    });
}


$(frange+", "+trange).change(function(){
var frval=$(frange).val();
var trval=$(trange).val();
if(trval)
{
$( frange ).datepicker( "remove" );
$(frange).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, startView: 0,
endDate: "'"+trval+"'" });
}
if(frval)
{
$( trange ).datepicker( "remove" );
$(trange).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, startView: 0,
startDate: "'"+frval+"'"   });//, endDate: "'"+trval+"'" 
}
});

}
        ///////////////////Subtask details update/////////////////////////
        function call_assign_employee(rowid) {
            //var empcolor=new Array("#62071f", "#1fb496", "#9f79ee", "#62183f", "#5d478b", "#12034e", "#0c83a9", "#074c62", "#07624a", "#62071f", "#ac0d36", "#de1146", "#38034e", "#4a0d65", "#12034e", "#46c27d", "#e0bc63", "#ee6aaf", "#62183f", "#ff82ab", "#821471", "#9b30ff", "#5d478b", "#DDA0DD", "#A9A9A9", "#FF69B4", "#E9967A");
            var empcolor = new Array("#62071f", "#fe0002", "#008102", "#0000fe", "#ff7e02", "#840185", "#12034e", "#0c83a9", "#074c62", "#07624a", "#62071f", "#ac0d36", "#de1146", "#38034e", "#4a0d65", "#12034e", "#46c27d", "#e0bc63", "#ee6aaf", "#62183f", "#ff82ab", "#821471", "#9b30ff", "#5d478b", "#DDA0DD", "#A9A9A9", "#FF69B4", "#E9967A");
            var staff_id = document.getElementById('staff_id');
            var empassign_list = '',
                emppart_list = '',
                colors = 0;
            var selected_empassign_list = '';
            var hd_employee = document.getElementById('hd_employee_list').value;
            var hd_employee_list = new Array();
            if (hd_employee) hd_employee_list = hd_employee.split(",");
            for (var e = 0; e < staff_id.options.length; e++) {
                if ((staff_id.options[e].selected || hd_employee_list.indexOf(staff_id.options[e].value) >= 0) && staff_id.options[e].value) {
                    staff_id.options[e].selected = true;
                    empassign_list += '<option value="' + staff_id.options[e].value + '">' + staff_id.options[e].text + '</option>';
                    emppart_list += '<option value="' + staff_id.options[e].value + '">' + staff_id.options[e].text + '</option>';
                    colors = (e % empcolor.length) + 0;
                    selected_empassign_list += ', <span style="color:' + empcolor[colors] + ';">' + staff_id.options[e].text + '</span>';
                }
            }
            if (rowid !='') {
                $('#staff_id').multipleSelect({
                    filter: true
                });
                var s = rowid;
                document.getElementById('assign_' + s).innerHTML = '<select name="emp_assign_' + s + '[]" id="emp_assign_' + s + '"   multiple="multiple" class="form-control" >' + empassign_list + '</select>';
                $("#emp_assign_" + s).multipleSelect({
                    filter: true
                });
                document.getElementById('part_' + s).innerHTML = '<select name="emp_part_' + s + '[]" id="emp_part_' + s + '"   multiple="multiple" class="form-control" >' + emppart_list + '</select>';
                $("#emp_part_" + s).multipleSelect({
                    filter: true
                });
            } else {
                var sub_task = document.getElementsByName('sub_task[]');
                document.getElementById('selected_employee_list_id').innerHTML = selected_empassign_list.substr(2);
                for (var s = 0; s < sub_task.length; s++) {
                    var semp_assign = document.getElementById('emp_assign_' + s);
                    var semp_assign_list = new Array();
                    for (var e = 0; e < semp_assign.options.length; e++) {
                        if (semp_assign.options[e].selected)
                            semp_assign_list.push(semp_assign.options[e].value);
                    }
                    document.getElementById('assign_' + s).innerHTML = '<select name="emp_assign_' + s + '[]" id="emp_assign_' + s + '"   multiple="multiple" class="form-control" onchange="call_assign_check(' + s + ')">' + empassign_list + '</select>';
                    $('#emp_assign_' + s).val(semp_assign_list);
                    $('#emp_assign_' + s).multipleSelect({
                        filter: true
                    });
                    var semp_part = document.getElementById('emp_part_' + s);
                    var semp_part_list = new Array();
                    for (var e = 0; e < semp_part.options.length; e++) {
                        if (semp_part.options[e].selected)
                            semp_part_list.push(semp_part.options[e].value);
                    }
                    document.getElementById('part_' + s).innerHTML = '<select name="emp_part_' + s + '[]" id="emp_part_' + s + '"   multiple="multiple" class="form-control" onchange="call_part_check(' + s + ')">' + emppart_list + '</select>';
                    $('#emp_part_' + s).val(semp_part_list);
                    $('#emp_part_' + s).multipleSelect({
                        filter: true
                    });
                }
                call_availability();
            }
        }
        ///////////////////Subtask assign validation/////////////////////////
        function call_assign_check(i) {
            var hd_emp_assign = document.getElementById('hd_emp_assign_' + i).value;
            if (hd_emp_assign.length > 0) {
                var hd_emp_assign_list = new Array();
                if (hd_emp_assign)
                    hd_emp_assign_list = hd_emp_assign.split(",");
                var emp_assign = document.getElementById('emp_assign_' + i);
                for (var e = 0; e < emp_assign.options.length; e++) {
                    if (emp_assign.options[e].selected)
                        hd_emp_assign_list.push(emp_assign.options[e].value);
                }
                $('#emp_assign_' + i).val(hd_emp_assign_list);
                $('#emp_assign_' + i).multipleSelect({
                    filter: true
                });
            }
        }
        function call_part_check(i) {
            var hd_emp_part = document.getElementById('hd_emp_part_' + i).value;
            if (hd_emp_part.length > 0) {
                var hd_emp_part_list = new Array();
                if (hd_emp_part)
                    hd_emp_part_list = hd_emp_part.split(",");
                var emp_part = document.getElementById('emp_part_' + i);
                for (var e = 0; e < emp_part.options.length; e++) {
                    if (emp_part.options[e].selected)
                        hd_emp_part_list.push(emp_part.options[e].value);
                }
                $('#emp_part_' + i).val(hd_emp_part_list);
                $('#emp_part_' + i).multipleSelect({
                    filter: true
                });
            }
        }
        ///////////////////Subtask details update/////////////////////////
        function setdaterange(id) {
            var from_date = document.getElementsByName('from_date[]');
            var to_date = document.getElementsByName('to_date[]');
            for (var s = 0; s < from_date.length; s++) {
                setDateTimepicker('#from_date_' + s, '#to_date_' + s, '#start_date', '#target_date');
            }
            if (id == 1)
                call_availability();
        }
        ///////////////////Subtask date update/////////////////////////
        function changedaterange(i, label) {
            /*
            if(label=='from')
            {
            var fdt=document.getElementById('from_date_'+i).value;
            var tdt=document.getElementById('target_date').value;
            $('#to_date_'+i).datepicker('remove');
            $('#to_date_'+i).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0, startDate: fdt, endDate: tdt});
            }
            else if(label=='to')
            {
            var fdt=document.getElementById('start_date').value;
            var tdt=document.getElementById('to_date_'+i).value;
            $('#from_date_'+i).datepicker('remove');
            $('#from_date_'+i).datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0, startDate: fdt, endDate: tdt});
            }*/
        }
        ///////////////////Subtask details call/////////////////////////
        function call_subtaskdetails(i) {
            var tid = document.getElementsByName('sub_task_id[]');
            //var tname=document.getElementById('sub_task_'+i).value;
            //var tname=document.getElementById('sub_task_id_'+i).value;
            var tdetails = document.getElementById('subtask_description_' + i).value;
            //var titledetails=tid[i].value+' - '+tname;  
            var titledetails = tid[i].value;
            document.getElementById('subtask_description_id').value = i;
            document.getElementById('subtask_title_id').innerHTML = titledetails;
            tinyMCE.get('elm2').setContent(tdetails);
        }
        ///////////////////Subtask details update/////////////////////////
        function call_subtask_update() {
            var ti = document.getElementById('subtask_description_id').value;
            var term = tinyMCE.get('elm2').getContent();
            document.getElementById('subtask_description_' + ti).value = term;
            $('#myModal2').modal('hide');
            tinyMCE.get('elm2').setContent('');
            document.getElementById('subtask_description_id').value = '';
        }
        /////////////////////Call Availability/////////////////////////////
        function call_availability() {
            return '';
            var staff_id = document.getElementById('staff_id');
            var emplist = '';
            for (var e = 0; e < staff_id.options.length; e++) {
                if (staff_id.options[e].selected && staff_id.options[e].value)
                    emplist += staff_id.options[e].value + ",";
            }
            var sdt = document.getElementById('start_date').value;
            var tdt = document.getElementById('target_date').value;
            $.ajax({
                type: "GET",
                url: "st_task_allocation_amore.php?emplist=" + emplist + "&sdt=" + sdt + "&tdt=" + tdt + "&flag=3",
                cache: false,
                async: false,
                success: function(rsponse) {
                    document.getElementById('availability_status').innerHTML = rsponse;
                }
            });
        }
        ///////////////////Create Sub Task details/////////////////////////	
        function call_add_rows() {
            var tbl = document.getElementById('sample_1');
            var lastRow = tbl.rows.length;
            var iteration = lastRow;
            var apha = toLetters(lastRow);
            var row = tbl.insertRow(lastRow);
            row.className = 'odd gradeX';
            var i = iteration - 1;
            var cellTwo = row.insertCell(0);
            var task_id = document.getElementById('task_id').value;
            cellTwo.innerHTML = '<input class="form-control" name="sub_task_id[]" id="sub_task_id[]" type="hidden" value="' + task_id + '' + apha + '" ><span id="sub_task_id_' + i + '">' + task_id + '' + apha + '</span>';
            var cellTwo = row.insertCell(1);
            cellTwo.innerHTML = '<select class="form-control " id="stask_type_' + i + '" name="stask_type[]" style="width:80px;"> ' + document.getElementById('sttype_str_ref').value + '</select><input name="sub_taskid[]" id="sub_taskid_' + i + '" class="form-control"  type="hidden" size="50" maxlength="100"  >';
            /*  var cellTwo = row.insertCell(2);
		  cellTwo.innerHTML='<input name="sub_task[]" id="sub_task_'+i+'" class="form-control"  type="hidden" size="50" maxlength="100"  >'; */
            var cellTwo = row.insertCell(2);
            cellTwo.innerHTML = '<a data-toggle="modal" href="#myModal2"  style="color:#0000CC; text-decoration:underline;" onclick="call_subtaskdetails(' + i + ')">Details</a><textarea   id="subtask_description_' + i + '" name="subtask_description[]" style="display:none;" ></textarea>';
            var cellTwo = row.insertCell(3);
            cellTwo.innerHTML = '<input name="from_date[]" id="from_date_' + i + '" type="text" class="form-control dtcalendar" onChange="changedaterange(\'' + i + '\',\'from\')"   autocomplete="off">';
            var cellTwo = row.insertCell(4);
            cellTwo.innerHTML = '<input name="to_date[]" id="to_date_' + i + '" type="text" class="form-control dtcalendar" onChange="changedaterange(\'' + i + '\',\'to\')"  autocomplete="off" >';
            var cellTwo = row.insertCell(5);
            cellTwo.innerHTML = '<select class="form-control " id="stask_report_' + i + '" name="stask_report[]" style="width:80px;"> ' + document.getElementById('streport_str_ref').value + '</select>';
            var cellTwo = row.insertCell(6);
            cellTwo.id = 'assign_' + i;
            cellTwo.innerHTML = '<select name="emp_assign_' + i + '[]" id="emp_assign_' + i + '"    class="form-control"></select>';
            var cellTwo = row.insertCell(7);
            cellTwo.id = 'sms_' + i;
            cellTwo.innerHTML = '<input type="checkbox" value="1" name="sms[]" id="sms_' + i + '" class="form-control"/>';
            var cellTwo = row.insertCell(8);
            cellTwo.id = 'part_' + i;
            cellTwo.innerHTML = '<select name="emp_part_' + i + '[]" id="emp_part_' + i + '"    class="form-control"></select>';
            var cellTwo = row.insertCell(9);
            var el = document.createElement('span');
            el.innerHTML = '<input name="button" id="button_' + iteration + '" type="button" class="btn btn-info" onClick="call_add_rows()" value="+" />';
            cellTwo.appendChild(el);
            var btnid = 'button_' + (iteration - 1);
            document.getElementById(btnid).style.display = 'none';
            setDateTimepicker('#from_date_' + i, '#to_date_' + i, '#start_date', '#target_date');
            call_assign_employee(i);
        }
        ///////////////////Create Agenda/////////////////////////	
        function call_agenda_add_rows() {
            var tbl = document.getElementById('sample_agenda');
            var lastRow = tbl.rows.length;
            var iteration = lastRow;
            var apha = toLetters(lastRow);
            var row = tbl.insertRow(lastRow);
            row.className = 'odd gradeX';
            var i = iteration - 1;
            var cellTwo = row.insertCell(0);
            // var agenda_id=document.getElementById('agenda_id').value;
            cellTwo.innerHTML = '<input class="form-control" name="agenda_id[]" id="agenda_id_' + i + '" type="hidden" >' + iteration;
            var cellTwo = row.insertCell(1);
            cellTwo.innerHTML = '<input name="agenda_date[]" id="agenda_date_' + i + '" type="text" class="form-control dtcalendar"  style="width:170px;"  autocomplete="off">';
            /*	  var cellTwo = row.insertCell(2);	
            	  cellTwo.id ='agenda_duration_'+i; 
            	  cellTwo.innerHTML='<input type="text"  name="agenda_duration[]" id="agenda_duration_'+i+'" class="form-control" style="width:80px;"/>';
            	 */
            var cellTwo = row.insertCell(2);
            cellTwo.id = 'agenda_title_' + i;
            cellTwo.innerHTML = '<input type="text"  name="agenda_title[]" id="agenda_title_' + i + '" class="form-control"/>';
            var cellTwo = row.insertCell(3);
            cellTwo.id = 'agenda_whom_' + i;
            cellTwo.innerHTML = '<input type="text"  name="agenda_whom[]" id="agenda_whom_' + i + '" class="form-control"/>';
            var cellTwo = row.insertCell(4);
            var el = document.createElement('span');
            el.innerHTML = '<input name="button" id="agenda_button_' + iteration + '" type="button" class="btn btn-info" onClick="call_agenda_add_rows()" value="+" />';
            cellTwo.appendChild(el);
            var btnid = 'agenda_button_' + (iteration - 1);
            document.getElementById(btnid).style.display = 'none';
            $("#agenda_date_" + i).datetimepicker({
                format: "dd-mm-yyyy hh:ii",
                weekStart: 1,
                autoclose: 0,
                startView: 2,
                forceParse: 0
            });
        }
        ///////////////////Create MM Agenda/////////////////////////	
        function call_mm_agenda_add_rows() {
            var tbl = document.getElementById('sample_mm_agenda');
            var lastRow = tbl.rows.length;
            var iteration = lastRow;
            var apha = toLetters(lastRow);
            var row = tbl.insertRow(lastRow);
            row.className = 'odd gradeX';
            var i = iteration - 1;
            var cellTwo = row.insertCell(0);
            // var agenda_id=document.getElementById('agenda_id').value;
            cellTwo.innerHTML = '<input class="form-control" name="mm_agenda_id[]" id="mm_agenda_id_' + i + '" type="hidden" >' + iteration;
             
            var cellTwo = row.insertCell(1);
            cellTwo.id = 'agenda_title_' + i;
            cellTwo.innerHTML = '<input type="text"  name="mm_agenda_title[]" id="mm_agenda_title_' + i + '" class="form-control"/>'; 
            var cellTwo = row.insertCell(2);
            var el = document.createElement('span');
            el.innerHTML = '<input name="button" id="mm_agenda_button_' + iteration + '" type="button" class="btn btn-info" onClick="call_mm_agenda_add_rows()" value="+" />';
            cellTwo.appendChild(el);
            var btnid = 'mm_agenda_button_' + (iteration - 1);
            document.getElementById(btnid).style.display = 'none';
             
        }
        
        /*****************************Participator*****************/
        function call_part_add_rows(aflag) {
            var tbl = document.getElementById('sample_participate');
            var lastRow = tbl.rows.length;
            var iteration = lastRow - 1;
            var apha = toLetters(lastRow);
            var row = tbl.insertRow(lastRow);
            row.className = 'odd gradeX';
            var i = iteration - 1;
            var cellTwo = row.insertCell(0);
            cellTwo.innerHTML = '<input class="form-control" name="part_id[]" id="part_id_' + i + '" type="hidden" >' + iteration;
            var cellTwo = row.insertCell(1);
            cellTwo.innerHTML = '<select class="form-control " id="part_participator_' + i + '" name="part_participator[]" > ' + document.getElementById('participator_str_ref').value + '</select>';
            var cellTwo = row.insertCell(2);
            cellTwo.innerHTML = '<input type="text"  name="part_member[]" id="part_member_' + i + '" class="form-control"/>';
            var cellTwo = row.insertCell(3);
            cellTwo.innerHTML = '<input type="text"  name="part_member_count[]" id="part_member_count_' + i + '" class="form-control"  style="width:80px;"/>';
            var cellTwo = row.insertCell(4);
            cellTwo.innerHTML = '<input type="checkbox"  name="part_register[' + i + ']" id="part_register_' + i + '" class="form-control"   onclick="CalPartAmount(' + i + ')"/>';
            var cellTwo = row.insertCell(5);
            cellTwo.innerHTML = '<input type="text"  name="part_amount[' + i + ']" id="part_amount_' + i + '" class="form-control"  style="width:80px;" disabled />';
            var cellTwo = row.insertCell(6);
            if(aflag==1){
            cellTwo.innerHTML = '<input type="text"  name="part_member_acount[]" id="part_member_acount_' + i + '" class="form-control"  style="width:80px;"/>';
            var cellTwo = row.insertCell(7);
            cellTwo.innerHTML = '<input type="checkbox"  name="part_aregister[' + i + ']" id="part_aregister_' + i + '" class="form-control"   onclick="CalPartAAmount(' + i + ')"/>';
            var cellTwo = row.insertCell(8);
            cellTwo.innerHTML = '<input type="text"  name="part_aamount[' + i + ']" id="part_aamount_' + i + '" class="form-control"  style="width:80px;" disabled />';
            var cellTwo = row.insertCell(9);
            }
            var el = document.createElement('span');
            el.innerHTML = '<input name="button" id="part_button_' + iteration + '" type="button" class="btn btn-info" onClick="call_part_add_rows('+aflag+')" value="+" />';
            cellTwo.appendChild(el);
            var btnid = 'part_button_' + (iteration - 1);
            document.getElementById(btnid).style.display = 'none';
        }
        function CalPartAmount(id) {
            if (document.getElementById("part_register_" + id).checked == true)
                document.getElementById("part_amount_" + id).disabled = false;
            else
                document.getElementById("part_amount_" + id).disabled = true;
        }
        function CalPartAAmount(id) {
            if (document.getElementById("part_aregister_" + id).checked == true)
                document.getElementById("part_aamount_" + id).disabled = false;
            else
                document.getElementById("part_aamount_" + id).disabled = true;
        }
        /*****************************Organization*****************/
        function call_organ_add_rows(aflag) {
            var tbl = document.getElementById('sample_organization');
            var lastRow = tbl.rows.length;
            var iteration = lastRow - 1;
            var apha = toLetters(lastRow);
            var row = tbl.insertRow(lastRow);
            row.className = 'odd gradeX';
            var i = iteration - 1;
            var cellTwo = row.insertCell(0);
            cellTwo.innerHTML = '<input class="form-control" name="organ_id[]" id="organ_id_' + i + '" type="hidden" >' + iteration;
            var cellTwo = row.insertCell(1);
            cellTwo.innerHTML = '<select class="form-control " id="organ_organization_' + i + '" name="organ_organization[]" > ' + document.getElementById('organization_str_ref').value + '</select>';
            var cellTwo = row.insertCell(2);
            cellTwo.innerHTML = '<input type="text"  name="organ_name[]" id="organ_name_' + i + '" class="form-control"/>';
            var cellTwo = row.insertCell(3);
            cellTwo.innerHTML = '<input type="file" name="tattach" id="organ_logo_' + i + '" class="form-control single_upload" /><span id="progress_organ_logo_' + i + '"></span>';
            var cellTwo = row.insertCell(4);
            cellTwo.id='panel_organ_logo_' + i;
            cellTwo.innerHTML = '';
            var cellTwo = row.insertCell(5);
            cellTwo.innerHTML = '<input type="text"  name="organ_amount[]" id="organ_amount_' + i + '" class="form-control" style="width:80px;"/>';
            var cellTwo = row.insertCell(6);
            if(aflag==1){
            cellTwo.innerHTML = '<input type="text"  name="organ_aamount[]" id="organ_aamount_' + i + '" class="form-control" style="width:80px;"/>';
            var cellTwo = row.insertCell(7);
            }
            var el = document.createElement('span');
            el.innerHTML = '<input name="button" id="organ_button_' + iteration + '" type="button" class="btn btn-info" onClick="call_organ_add_rows('+aflag+')" value="+" />';
            cellTwo.appendChild(el);
            var btnid = 'organ_button_' + (iteration - 1);
            document.getElementById(btnid).style.display = 'none';
            callFileautoUploader('organ_logo_'+i,'single');
            
        }
        /*****************************Photo Gallery*****************/
        function call_photo_add_rows() {
            var tbl = document.getElementById('sample_photo');
            var lastRow = tbl.rows.length;
            var iteration = lastRow;
            var apha = toLetters(lastRow);
            var row = tbl.insertRow(lastRow);
            row.className = 'odd gradeX';
            var i = iteration - 1;
            var cellTwo = row.insertCell(0);
            cellTwo.innerHTML = '<input class="form-control" name="photo_id[]" id="photo_id_' + i + '" type="hidden" >' + iteration;
            var cellTwo = row.insertCell(1);
            cellTwo.innerHTML = '<input type="text"  name="photo_title[]" id="photo_title_' + i + '" class="form-control"/>';
            var cellTwo = row.insertCell(2);
            cellTwo.innerHTML = '<input type="file" name="tattach" id="photo_pictures_' + i + '" class="form-control multi_upload" multiple="true" /><span id="progress_photo_pictures_' + i + '"></span>';
            var cellTwo = row.insertCell(3);
            cellTwo.id='panel_photo_pictures_' + i;
            cellTwo.innerHTML = '';
            var cellTwo = row.insertCell(4);
            var el = document.createElement('span');
            el.innerHTML = '<input name="button" id="photo_button_' + iteration + '" type="button" class="btn btn-info" onClick="call_photo_add_rows()" value="+" />';
            cellTwo.appendChild(el);
            var btnid = 'photo_button_' + (iteration - 1);
            document.getElementById(btnid).style.display = 'none';
            callFileautoUploader('photo_pictures_'+i,'multi');
        }
        ///////////////////Letter ++ /////////////////////////	 
        function toLetters(num) {
            "use strict";
            var mod = num % 26;
            var pow = num / 26 | 0;
            var out = mod ? String.fromCharCode(64 + mod) : (pow--, 'Z');
            return pow ? toLetters(pow) + out : out;
        }
        function callRemoveWGI(gid) {
            $('#' + gid).remove();
        }
        function call_letter_add_rows(){ 
            var tbl = document.getElementById('task_letter');
            var lastRow = tbl.rows.length;
            var iteration = (lastRow-1)/2 + 1; 
            var i = iteration - 1; 
            var row = tbl.insertRow(lastRow);
            
            var cellTwo = row.insertCell(0);
            cellTwo.rowSpan="2";
            cellTwo.innerHTML=iteration;
            
            var cellTwo = row.insertCell(1); 
            cellTwo.innerHTML=
                                '<input class="form-control" name="letter_title[]" id="letter_title_'+i+'" type="text"  >';
            var cellTwo = row.insertCell(2); 
            cellTwo.innerHTML='<input class="form-control" name="letter_responsibility[]" id="letter_responsibility_'+i+'" type="text" multiple="true">';                  
            
            var row = tbl.insertRow(lastRow+1);
            var cellTwo = row.insertCell(0);
            cellTwo.colSpan="2";
            cellTwo.innerHTML='<textarea name="letter_description[]" id="letter_description_'+i+'" style="height:100px;" class="form-control d_textarea" ></textarea>';
            
            //setTexteditor("#letter_description_"+i);  
        }
        function getLetterTitle(id,sval){
            if(sval=="Other")
            $("#letter_title_ref_"+id).css("display","block");
            else
            $("#letter_title_ref_"+id).css("display","none");
        }
        
        
        function call_cg_add_rows(){ 
            var tbl = document.getElementById('sample_cheif_guest');
            var lastRow = tbl.rows.length;
            var iteration = (lastRow-1)/2 + 1; 
            var i = iteration - 1; 
            var row = tbl.insertRow(lastRow);
            
            var cellTwo = row.insertCell(0);
            cellTwo.rowSpan="2";
            cellTwo.innerHTML=iteration;
            
            var cellTwo = row.insertCell(1); 
            cellTwo.innerHTML='<input name="cg_name[]" id="cg_name_'+i+'" type="text" class="form-control" placeholder="Name" >';
            var cellTwo = row.insertCell(2); 
            cellTwo.innerHTML='<input class="form-control" name="cg_designation[]" id="cg_designation_'+i+'" type="text" placeholder="Designation" >'; 
            var cellTwo = row.insertCell(3); 
            cellTwo.innerHTML='<input class="form-control" name="cg_organisation[]" id="cg_organisation_'+i+'" type="text" placeholder="Organisation" >';
            var cellTwo = row.insertCell(4); 
            cellTwo.innerHTML='<input class="form-control" name="cg_mobile[]" id="cg_mobile_'+i+'" type="text" placeholder="Mobile" >'; 
            var cellTwo = row.insertCell(5); 
            cellTwo.innerHTML='<input class="form-control" name="cg_email[]" id="cg_email_'+i+'" type="text" placeholder="Email" >';                   
            
            var row = tbl.insertRow(lastRow+1);
            var cellTwo = row.insertCell(0);
            cellTwo.colSpan="2";
            cellTwo.innerHTML='<input class="form-control" name="cg_subject[]" id="cg_subject_'+i+'" type="text" placeholder="Subject/Title">'; 
            var cellTwo = row.insertCell(1);
            cellTwo.colSpan="2";
            cellTwo.innerHTML='<textarea name="cg_about[]" id="cg_about_'+i+'" style="height:80px;" class="form-control" placeholder="About Chief Guest"></textarea>'; 
            var cellTwo = row.insertCell(2); 
            cellTwo.innerHTML='<input class="form-control single_upload" name="tattach" id="cg_photo_'+i+'" type="file"><span id="progress_cg_photo_' + i + '"></span><span id="panel_cg_photo_' + i + '"></span>';
            callFileautoUploader('cg_photo_'+i,'single');
            
        }
       
                
                 
        
        function callFileUploaderInit() { 
            $( ".single_upload" ).each(function( index ) {
              var fId = $( this ).attr('id');
              callFileautoUploader(fId,'single');
            });
            $( ".multi_upload" ).each(function( index ) {
              var fId = $( this ).attr('id');
              callFileautoUploader(fId,'multi');
            });
            callFileautoUploader1("mattach",'multi')

        }
        function callFileUploaderRemove(fId) {
            $('#' + fId).remove();
        }
        function callFileautoUploader(fId,ftype) {

        $('#' + fId).change(function () {

        $(this).simpleUpload("task_document_more.php", {

            allowedExts: ["jpg", "jpeg", "png", "gif" ], 
            maxFileSize: 51000000, //5MB in bytes 
            data: {   flag: 2  },
            start: function (file) { 
                $('#progress_' + fId).html(""); 
            }, 
            progress: function (progress) { 
                if(progress<100)
                $('#progress_' + fId).html("<p class='text-loading'>Uploading: " + Math.round(progress) + "%</p>");
                else
                $('#progress_' + fId).html("<p class='text-loading'>Loading...</p>");
            }, 
            success: function (data) { 
                $('#progress_' + fId).html("");
                var fid = 'success_' + parseInt(Math.random() * (99999 - 10001) + 10001);
                if (data.success == true) {    
                    var tdata = ' <div id="' +fid+ '" class="attach_img" >' +
                     '<input type="hidden" name="hd_' +fId + (ftype=='single'?'':'[]')+ '" value="' + data.fileUrl+ '" /> ' +
                     '<span class="a_remove" onclick="callRemoveWGI(\'' + fid + '\')"><i class="icon-remove"></i></span>' +
                     '<img src="files/task_document/' + data.fileUrl+ '"  />' +
                     '</div>'; 
                    if(ftype=='single') 
                        $('#panel_' + fId).html(tdata); 
                    else
                        $('#panel_' + fId).append(tdata);  
                  } else if (data.success == false) {
                      var tdata='<div id="' + fid + '" class="template-gallery"><span style="color:#FF0000;">' + data.error + ": " + data.message + " <a href='#' onclick='callFileUploaderRemove(\"" + fid + "\")'>Clear</a></span></div>";
                      if(ftype=='single') 
                        $('#panel_' + fId).html(tdata); 
                      else
                        $('#panel_' + fId).append(tdata);
                }
            }, 
            error: function (error) {  
                 var fid = 'error_' + parseInt(Math.random() * (99999 - 10001) + 10001);
                 var tdata='<div id="' + fid + '" class="template-gallery"><span style="color:#FF0000;">' + error.name + ": " + error.message + " <a href='#' onclick='callFileUploaderRemove(\"" + fid + "\")'>Clear</a></span></div>";
                 if(ftype=='single') 
                    $('#panel_' + fId).html(tdata); 
                 else
                    $('#panel_' + fId).append(tdata); 
            } 
        }); 
    });
}


        function callFileautoUploader1(fId,ftype) {

        $('#' + fId).change(function () {

        $(this).simpleUpload("task_document_more.php", {
            allowedExts: ["jpg", "jpeg", "png", "gif", "pdf", "doc", "docx","xls","xlsx", "ppt", "pptx", "zip" ], 
            maxFileSize: 53000000, //5MB in bytes 
            data: {   flag: 3  },
            start: function (file) { 
                $('#progress_' + fId).html(""); 
            }, 
            progress: function (progress) { 
                if(progress<100)
                $('#progress_' + fId).html("<p class='text-loading'>Uploading: " + Math.round(progress) + "%</p>");
                else
                $('#progress_' + fId).html("<p class='text-loading'>Loading...</p>");
            }, 
            success: function (data) { 
                $('#progress_' + fId).html("");
                var fid = 'success_' + parseInt(Math.random() * (99999 - 10001) + 10001);
                if (data.success == true) {    
                    var tdata = ' <div id="' +fid+ '" class="attach_img" >' +
                     '<input type="hidden" name="hd_' +fId + (ftype=='single'?'':'[]')+ '" value="' + data.fileUrl+ '" /> ' +
                     '<span class="a_remove" onclick="callRemoveWGI(\'' + fid + '\')"><i class="icon-remove"></i></span>' +
                     '<a href="files/task_document/' + data.fileUrl+ '" target="_blank" ><img src="'+(data.ftype=='image'?'files/task_document/' + data.fileUrl:'img/icon/attachment.png')+ '"  /></a>' +
                     '</div>'; 
                    if(ftype=='single') 
                        $('#panel_' + fId).html(tdata); 
                    else
                        $('#panel_' + fId).append(tdata);  
                  } else if (data.success == false) {
                      var tdata='<div id="' + fid + '" class="template-gallery"><span style="color:#FF0000;">' + data.error + ": " + data.message + " <a href='#' onclick='callFileUploaderRemove(\"" + fid + "\")'>Clear</a></span></div>";
                      if(ftype=='single') 
                        $('#panel_' + fId).html(tdata); 
                      else
                        $('#panel_' + fId).append(tdata);
                }
            }, 
            error: function (error) {  
                 var fid = 'error_' + parseInt(Math.random() * (99999 - 10001) + 10001);
                 var tdata='<div id="' + fid + '" class="template-gallery"><span style="color:#FF0000;">' + error.name + ": " + error.message + " <a href='#' onclick='callFileUploaderRemove(\"" + fid + "\")'>Clear</a></span></div>";
                 if(ftype=='single') 
                    $('#panel_' + fId).html(tdata); 
                 else
                    $('#panel_' + fId).append(tdata); 
            } 
        }); 
    });
}

                                    
   function setTexteditor(selid){     
        
        tinymce.init({
            selector: selid,
            theme: "modern",
            statusbar: false,
            paste_data_images: true,
            plugins: "paste",
            paste_retain_style_properties: "all",
            paste_webkit_styles: "all",
            paste_merge_formats: false,
            height : 150,
            plugins: [
                        "advlist autolink link image lists charmap print preview hr anchor pagebreak ",
                        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                        "table contextmenu directionality emoticons template textcolor paste textcolor colorpicker textpattern"
                ],
        
                toolbar1: "bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | insertfile undo redo  | link image media image_resize | styleselect | forecolor backcolor fullscreen",
                toolbar_items_size: 'small', 
                valid_elements : '*[*]'
         	 
        });
         
   }
 function call_pstatus(){
if(document.getElementById('closed_status0').checked==true)
$('.project-status').css('display','none');
else
$('.project-status').css('display','block');
}
        <?PHP if ($ref_task_id) echo "CallTaskDetails1();";
        else if ($ref_client_name) echo "CallClientTask();"; ?>
    </script>
   
</body>
</html>
 
              