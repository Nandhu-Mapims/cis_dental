<?PHP 
/****************Session Start*************/
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
/****************Session End*************/
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
/*** F5 ****/
  $form_reset=$_POST['form_reset'];
  if($_SESSION['check_form_submit']!=$form_reset)
  {
  $_SESSION['check_form_submit']=$form_reset;
/*** F5 ****/
  if($_POST['Submit']=='Submit')
  {
$i_auto=$_POST['i_auto'];
$i_title=$_POST['i_title'];
$i_date=$_POST['i_date'];
$i_date_time=$_POST['i_date_time'];
$i_category=$_POST['i_category'];
$i_categorys=$_POST['i_categorys'];
$i_message=$_POST['i_message'];
$i_location=$_POST['i_location'];
$i_reportedto=$_POST['i_reportedto'];
$i_first_aid1=$_POST['i_first_aid1'];
$i_first_aid2=$_POST['i_first_aid2'];
$i_first_aid3=$_POST['i_first_aid3'];
$i_from_to_date=$_POST['i_from_to_date'];
$i_fromdate=$_POST['fromdate'];
$i_todate=$_POST['todate'];
$i_from_date_time=$_POST['from_date_time'];
$i_to_date_time=$_POST['to_date_time'];



/*********combine from and to date*************/
if($i_from_to_date!=''){
$date_temp=explode(' to ',$i_from_to_date);
$from_date=$date_temp[0];
$to_date=$date_temp[1];
$i_from_date=date('Y-m-d',strtotime($from_date));
$i_to_date=date('Y-m-d',strtotime($to_date));
}

/*********only date*************/
if($i_date!='')
$i_date=date('Y-m-d',strtotime($i_date));

/*********date & time*************/
if($i_date_time!='')
{
$i_date_time.=':00';
$i_date_time=date('Y-m-d H:i:s',strtotime($i_date_time));
}
$i_date_time=date('Y-m-d H:i:s',strtotime($i_date_time));


/*********seperate from and to date*************/
if($i_fromdate!='')
$i_fromdate=date('Y-m-d',strtotime($i_fromdate));
if($i_todate!='')
$i_todate=date('Y-m-d',strtotime($i_todate));

/*********seperate from and to date time*************/
if($i_from_date_time!=''){
$i_from_date_time.=':00';
$i_from_date_time=date('Y-m-d H:i:s',strtotime($i_from_date_time));
}
$i_from_date_time=date('Y-m-d H:i:s',strtotime($i_from_date_time));

if($i_to_date_time!=''){
$i_to_date_time.=':00';
$i_to_date_time=date('Y-m-d H:i:s',strtotime($i_to_date_time));
}
$i_to_date_time=date('Y-m-d H:i:s',strtotime($i_to_date_time));


$i_title=addslashes($i_title);
$i_message=addslashes($i_message);
$i_location=addslashes($i_location);
$i_reportedto=addslashes($i_reportedto);

/************File Attachment****************/
$insert_count=0;
$attach_condition1 = $_FILES['i_photo']['name'];
/*********************Upload Condition One*********************/
if( $attach_condition1 !="")
{
$path_info = pathinfo($_FILES['i_photo']['name']);
// remove escape characters from $_POST array
$fileSize = $_FILES['i_photo']['size'];
$fileSize= $fileSize/1024;
if($fileSize<2048)
{
if (!in_array(strtolower($path_info['extension']),array('jpeg','gif','jpg','png')))//array('jpeg','gif','jpg')
{
//  die ("Cannot Upload This Type of File:: Only Image Format");
$insert_count="1";
 $report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Wrong!</strong>Please Upload  PNG,JPEG,GIF Formats...</div>';
}else{

// remove escape characters from $_POST array
$fileName = $_FILES['i_photo']['name'];
$tmpName  = $_FILES['i_photo']['tmp_name'];
$fileSize = $_FILES['i_photo']['size'];
$fileType = $_FILES['i_photo']['type'];

$fp      = fopen($tmpName, 'r');
$content = fread($fp, filesize($tmpName));
$content = addslashes($content);
fclose($fp);

if(!get_magic_quotes_gpc())
{
$fileName = addslashes($fileName);
}
//generate random number
$random_digit=rand(0000,9999);
$new_file_name=$random_digit.$fileName;
//echo "New_file_name".$new_file_name;
$path= "files/sample/".$new_file_name;

// ***********************************
//if(copy($HTTP_POST_FILES['p_picture']['tmp_name'], $path))(some timesthis code  works in some servers)
if(copy($_FILES['i_photo']['tmp_name'], $path))//(some times this code works in some servers)
{ }
else
{
echo "Error";
}
}//else condition for jpeg document file
$attach_file_1 =str_replace(" ","%20",$new_file_name);


}else
{
$insert_count="1";
 $report='<div class="alert alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Wrong!</strong> Image Size Must be less than 2 MB..</div>';
}
}


if($insert_count==0)
{

   $sql_query="INSERT INTO  sample_tb(i_auto,incident_date_time, incident_category, incident_category_search,incident_title,incident_date,incident_details,  incident_location,first_aid_by1,first_aid_by2,first_aid_by3,reported_to, file_attachment,from_date,to_date,fromdate,todate,from_date_time,to_date_time,created_dt, created_ip, created_by) VALUES ('$i_auto','$i_date_time', '$i_category','$i_categorys', '$i_title', '$i_date', '$i_message',   '$i_location',  '$i_first_aid1', '$i_first_aid2', '$i_first_aid3','$i_reportedto','$attach_file_1',  '$i_from_date','$i_to_date','$i_fromdate','$i_todate','$i_from_date_time','$i_to_date_time','$a_user_dt', '$a_user_ip', '$a_username') ";
   //echo $sql_query;
  $result=mysqlii_query($GLOBALS["___CIS__mysqliI"],$sql_query);
if($result)
{
  $report='<div class="alert alert-success fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button><strong>Success!</strong> Your details are added...</div>';
  $log_object=array($url_ref,'Add','Successful','',$a_user_dt,$a_user_ip,$a_user_os,$a_username);
  insert_log($log_object);
  }
}//attahment $insert_count
}
}//f5
}
else
{
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
}
/***********Auto Increment **************/
$query_last= "SELECT CONCAT('SAM',LPAD((substr(i_auto,4)+1),4,'0')) FROM sample_tb WHERE i_auto LIKE 'SAM%' AND del=1 ORDER BY substr(i_auto,4)+0 DESC LIMIT 0,1 ";
$result_last = mysqlii_query($GLOBALS["___CIS__mysqliI"],$query_last);
$row_last = mysqlii_fetch_array($result_last);
$ref_code_no =$row_last[0];
if($ref_code_no=='')
$ref_code_no='SAM0001'; 

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
 <!--style -->
   <?PHP 
     echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down'].$basic_style_details_array['date_picker']
         .$basic_style_details_array['date_range'];
   ?>
</head>
<body>
  <section id="container" >
      <!--header start-->
      <?PHP    require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP    require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper">
		  <?PHP    echo $breadcrumb_details ?>
              <div class="row">
                       <?PHP 
                            if($bs_sidebar_details !='')
                            echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
                            else
                            echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
                       ?>
		 <!-- Popup message-->
         <div id="top_notification"><div class="top_notification_message"><?PHP  echo $report; ?></div></div>
         <!-- Main Page Start-->
         <div class="col-lg-12"><section class="panel">
            <div class="panel-body">
                <div class="form">
				    <!--  enctype="multipart/form-data"  add it in within<form> tag for attachment -->
                    <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post" >
                    <div class="form-group ">
                   		<label for="i_auto" class="control-label col-sm-2">AutoIncrement  <span class="text-danger">*</span></label>
                   		<div class="col-sm-1">
                            <input name="i_auto" type="text" class="form-control" readonly required value="<?PHP echo $ref_code_no ?>"/>
                        </div>
                    </div>
                    
                    
                    <div class="form-group ">
                   		<label for="i_title" class="control-label col-sm-2">Title  <span class="text-danger">*</span></label>
                   		<div class="col-sm-3">
                            <input name="i_title" type="text" class="form-control" maxlength="255" required/>
                        </div>
                    </div>
                    <div class="form-group ">
                   		<label for="i_date" class="control-label col-sm-2">Only Date</label>
                   		<div class="col-sm-3"> 
                            <input class="form-control calendar" id="i_date" name="i_date" maxlength="10" value="<?PHP  echo date('d-m-Y') ?>"  type="text" required />
                         </div>
                    </div>
                    <div class="form-group ">
                     	<label for="i_date_time" class="control-label col-sm-2">Date & Time<span class="text-danger" >*</span></label>
                     	<div class="col-sm-3"> 
                            <input name="i_date_time" type="text"  class="form-control dtcalendar"  id="i_date_time"  required value="<?PHP  echo date('d-m-Y H:i'); ?>"  maxlength="16" />
                       	</div>
                    </div>
                    
                     <div class="form-group ">
                     	<label for="i_from_to_date" class="control-label col-sm-2">From & To Date<span class="text-danger" >*</span></label>
                     	<div class="col-sm-2"> 
                            <input name="i_from_to_date" type="text"  class="form-control daterange_picker"  id="i_from_to_date"  required value="<?PHP  echo date('d-m-Y').' to '.date('d-m-Y'); ?>" autocomplete="off"   />
                       	</div>
                    </div>
                    
     
      <div class="form-group ">
      <label  for="fromdate" class="control-label col-sm-2">From date<span class="text-danger">*</span>
      </label>
      <div class="col-sm-1">
      <input name="fromdate" type="text" class="form-control calendar" required id="fromdate"  maxlength="10" value="<?PHP  echo date('d-m-Y'); ?>"/>
      </div>
      <label  for="todate" class="control-label col-sm-1">To date<span class="text-danger">*</span>
      </label>
      <div class="col-sm-1">
      <input name="todate" type="text" class="form-control calendar" required id="todate"  maxlength="10" value="<?PHP  echo date('d-m-Y'); ?>"/>
      </div>
      </div>  
      
      
      <div class="form-group ">
      <label for="from_date_time"  class="control-label col-sm-2">
      From Date & Time
      </label>
      <div class="col-sm-2">
        <input name="from_date_time" type="text" class="form-control dtcalendar" id="from_date_time"  value="<?PHP  echo date('d-m-Y H:m') ?>" />
      </div>
      
      <label for="to_date_time"  class="control-label col-sm-2">
      To Date & Time
      </label>
      <div class="col-sm-2">
        <input name="to_date_time" type="text" class="form-control dtcalendar" id="to_date_time"  value="<?PHP   echo date('d-m-Y H:m') ?>" />
      </div>
      </div>
      
       
                    <div class="form-group ">
                       <label for="i_category" class="control-label col-sm-2">Department<span class="text-danger" >*</span></label>
                        <div class="col-sm-3">
						<select name="i_category" id="i_category" class="form-control " style="width:250px;"  required>
	                     <option value="" >--Select--</option>
                                <?PHP 
                                $sql_section='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
                                $result_section=mysqlii_query($GLOBALS["___CIS__mysqliI"],$sql_section);
                                while(($row_section=mysqlii_fetch_array($result_section))!=false)
                                {
                                        $s_id=$row_section['id'];
                                        $category_name=$row_section['name'];
                                        $category_name=stripslashes($category_name);
                                    echo "<option value='$s_id' >".htmlentities($category_name,ENT_QUOTES)."</option>";
                                    $dept_str.="<option value='$s_id' >".htmlentities($category_name,ENT_QUOTES)."</option>";
                                }
                                ?>
                            </select>
                             </div>
                    </div>         
                    <div class="form-group ">
                       <label for="i_categorys" class="control-label col-sm-2">Department with Search<span class="text-danger" >*</span></label>
                       <div class="col-sm-3">
							<select name="i_categorys" id="i_categorys" class="form-control multiple" style="width:250px;"  required>
                            <option value="" >--Select--</option>
                                <?PHP 
                                $sql_section='SELECT * FROM  staff_dept_master WHERE   del=1 ORDER BY d_order ASC';
                                $result_section=mysqlii_query($GLOBALS["___CIS__mysqliI"],$sql_section);
                                while(($row_section=mysqlii_fetch_array($result_section))!=false)
                                {
                                        $s_id=$row_section['id'];
                                        $category_name=$row_section['name'];
                                        $category_name=stripslashes($category_name);
                                    echo "<option value='$s_id' >".htmlentities($category_name,ENT_QUOTES)."</option>";
                                    $dept_str.="<option value='$s_id' >".htmlentities($category_name,ENT_QUOTES)."</option>";
                                }
                                ?>
                            </select>
                      </div>
                    </div>
                <div class="form-group ">
				         <label for="i_location" class="control-label col-sm-2">Static Dropdown </label>
				         <div class="col-sm-2">
                            <select name="i_location" id="i_location" class="form-control">
                            <option value="select">--Select Location--</option>
                            <option value="class room">Class Room</option>
                            <option value="lab">Lab</option>
                            <option value="ground">Ground</option>
                            <option value="library">Library</option>
                            </select>
                         </div>
      		  </div>       
               <div class="form-group ">
				      <label for="i_first_aid" class="control-label col-sm-2">Checkbox</label>
				      <div class="col-sm-3"><label><input name="i_first_aid1" type="checkbox" value="1" >&nbsp;&nbsp;Student&nbsp;&nbsp;</label>
                      <label><input name="i_first_aid2" type="checkbox" value="1">&nbsp;&nbsp;Staff&nbsp;&nbsp;</label>
                      <label><input name="i_first_aid3" type="checkbox" value="1">&nbsp;&nbsp;Management&nbsp;&nbsp; </label>
                    </div>
				</div>
                <div class="form-group ">
                    <label for="i_reportedto" class="control-label col-sm-2">Radio Button</label>
                    <div class="col-sm-3">
                    <label>    <input name="i_reportedto" type="radio" value="admin" checked="checked">&nbsp;&nbsp;Admin&nbsp;&nbsp;</label>
                    <label>  <input name="i_reportedto" type="radio" value="office">&nbsp;&nbsp;Office&nbsp;&nbsp;</label>
                    <label>  <input name="i_reportedto" type="radio" value="management">&nbsp;&nbsp;Management&nbsp;&nbsp; </label>
                    </div>
                </div>

                <div class="form-group ">
                    <label for="i_photo" class="control-label col-sm-2">Attachment</label>
                    <div class="col-sm-3">
                    <input name="i_photo" type="file" class="form-control" id="i_photo"  />
                    </div>
                </div>
                <div class="form-group ">
                    <label for="i_message" class="control-label col-sm-2">Details <span class="text-danger">*</span></label>
                    <div class="col-sm-5"><textarea name="i_message" class="form-control" rows="5"  id="elm2" required></textarea>
                    </div>
                </div>

                <div class="form-group"  id="f_status">
                  <div class="col-sm-offset-2 col-sm-10">
                          <button class="btn btn-danger" name="Submit" type="submit" value="Submit">Save</button>
                          <button class="btn btn-default" type="reset">Reset</button>
						  <input type="hidden" name="form_reset" value="<?PHP  echo date('His').rand(0000,1111);?>" />
                   </div>
                </div>
                </form>
                </div>
			 <?PHP    echo $report ?>
			  </div>
              </section>
            </div>  
          </aside>
		 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>
<!-- Defualt Script-->
<?PHP echo $basic_js_details_array['basic'].$basic_js_details_array['date_time_picker'].$basic_js_details_array['text_editor']
    .$basic_js_details_array['drop_down']
    .$basic_js_details_array['date_picker']
    .$basic_js_details_array['date_range'];
    ?>
 
<script>
$(function() {
    /***only date******/
  $('#i_date').datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 1, startView: 0   });  
  
   /***date & time******/
  $('#i_date_time').datetimepicker({
	format: "DD-MM-YYYY HH:mm"
    });
   
    /***from & to combine******/ 
    $('#i_from_to_date').daterangepicker({
    });
    
     /***Seperate From  & To Date******/
     setDatepicker("#fromdate","#todate");
     
   /***Seperate From Time & To Date Time******/  
 $('#from_date_time').datetimepicker({
  	format: "DD-MM-YYYY HH:mm"});
    $('#to_date_time').datetimepicker({
  	format: "DD-MM-YYYY HH:mm",
        useCurrent: false
    });
    $("#from_date_time").on("dp.change", function (e) {
        $('#to_date_time').data("DateTimePicker").minDate(e.date);
    });
    $("#to_date_time").on("dp.change", function (e) {
        $('#from_date_time').data("DateTimePicker").maxDate(e.date);
    });
     
     
      /***dropdown search******/
    $('.multiple').multipleSelect({ filter: true, single: true  }); 
 });
 
 /***********Seperate From  & To Date ***************/
 function setDatepicker(frange,trange)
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
startDate: "'"+frval+"'"  });
}
else {
  $( trange ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0   });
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
startDate: "'"+frval+"'"  });
}
});
}
</script>


</body>
</html>
