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
    $grace_id=$_POST['grace_id'];
    $grace_title=$_POST['grace_title'];
    $grace_from_date=$_POST['grace_from_date'];
    $grace_to_date=$_POST['grace_to_date'];
    $grace_period=$_POST['grace_period'];
    $grace_approved=$_POST['grace_approved'];
    $payroll_type_ref=$_POST['payroll_type'];
    $grace_id=addslashes($grace_id);
    $grace_title=addslashes($grace_title);
    $grace_approved=addslashes($grace_approved);
    $grace_period=addslashes($grace_period);
    $grace_from_date=date('Y-m-d',strtotime($grace_from_date));
    $grace_to_date=date('Y-m-d',strtotime($grace_to_date));
    $grace_payroll_type=addslashes(implode(',',$payroll_type_ref));
    


      
    if($grace_id=='New')
    {
    $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], "INSERT INTO basic_setup_payroll_graceperiod( payroll_id, name, from_date, to_date, grace_time, approved, created_dt, created_ip, created_by ) VALUES ('$grace_payroll_type', '$grace_title', '$grace_from_date', '$grace_to_date', '$grace_period', '$grace_approved', '$a_user_dt', '$a_user_ip', '$a_username')");
    }
    else if(is_numeric($grace_id))
    {
    $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], 'UPDATE basic_setup_payroll_graceperiod SET
    payroll_id= "'.$grace_payroll_type.'",
    name= "'.$grace_title.'",
    from_date= "'.$grace_from_date.'",
    to_date= "'.$grace_to_date.'",
    grace_time= "'.$grace_period.'",
    approved= "'.$grace_approved.'",
    updated_by= "'.$a_username.'",
    updated_ip= "'.$a_user_ip.'",
    updated_dt = "'.$a_user_dt.'"
    where id ="'.$grace_id.'"');

        
         

    }
    if($result)
    {
    ////////////Update Log///////////////
    $log_object=array($url_ref,'Update','Successful',$grace_payroll_type,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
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
	<?PHP   echo $basic_style_details_array['basic'].$basic_style_details_array['date_picker'].$basic_style_details_array['drop_down']; ?>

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
          
    <?

        $grace_str='';
        for($i=1;$i<=15;$i++)
            {
                if($i==1)$min=' min'; else $min=' mins';
                $grace_str.='<option value="'.$i.'">'.$i.$min.'</option>';
            }
        $payroll_str='';$payroll_array=array();
            $sql_cat="SELECT DISTINCT(B.att_category), A.id, A.payroll_type FROM basic_setup_payroll_tb AS A LEFT JOIN staff_profile_tb AS B ON A.id=B.att_category WHERE A.del=1 AND B.del=1 AND (B.releaving_date ='0000-00-00' OR B.releaving_date>DATE(NOW())) order by A.payroll_type ASC";
              		$result_cat = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_cat);
              		while(($rows_cat = mysqli_fetch_array($result_cat)) != false)
              		{
              			$id_1=$rows_cat['id'];
              			$payroll_type_1=$rows_cat['payroll_type'];
              			$payroll_type_1=stripslashes($payroll_type_1);
              			$payroll_array[$id_1]=$payroll_type_1;
              			
              			$payroll_str.="<option value='$id_1'>$payroll_type_1</option>";
              		}
        
      echo '<div class="form-group "><div class="col-sm-10">
            <table class="table table-bordered">
                <thead><tr>
                    <th width="20%">Payroll Category</th>
                    <th width="20%">Title</th>
                    <th width="10%">From Date</th>
                    <th width="10%">To Date</th>
                    <th width="15%">Grace Period Time</th>
                    <th width="25%">Approved By</th>
                </tr></thead>
                <tbody><tr>
                    <td id="payroll_type_span"><select name="payroll_type[]" id="payroll_type" class="form-control mcheck" multiple required >'.$payroll_str.'</select></td>
                    <td><input name="grace_title" id="grace_title" class="form-control" required /><input name="grace_id" id="grace_id" class="form-control" type="hidden" value="New" /></td>
                    <td><input name="grace_from_date" id="grace_from_date" class="form-control calendar" required /></td>
                    <td><input name="grace_to_date" id="grace_to_date" class="form-control calendar" required /></td>
                    <td><select name="grace_period" id="grace_period" class="form-control" required ><option value="">-Select-</option>'.$grace_str.'</select></td>
                    <td><input name="grace_approved" id="grace_approved" class="form-control" required /></td>
               </tr> </tbody>
            </table>
           </div> 
        </div>';

      ?>  

        <div class="form-group"  id="f_status">
        <div class="col-sm-offset-4 col-sm-10">
        <button class="btn btn-danger" name="Submit" type="submit" value="Update">Save</button>
        <input type="hidden" name="form_reset" value="<?PHP echo date('His').rand(0000,1111);?>" />
        </div>
        </div>

                                  </form><br><br>
            <?PHP
            echo '<div class="form-group "><div class="col-sm-10">
            <table class="table table-bordered">
                <thead><tr>
                    <th width="30%">Payroll Category</th>
                    <th width="20%">Title</th>
                    <th width="10%">From Date</th>
                    <th width="10%">To Date</th>
                    <th width="15%">Grace Period Time</th>
                    <th width="10%">Approved By</th>
                    <th></th>
                </tr></thead>
                <tbody>';
                
               $sql_grace="SELECT * FROM basic_setup_payroll_graceperiod WHERE del=1 order by from_date DESC"; 
               $cnt=0;
          		$result_grace = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_grace);
          		while(($rows_grace = mysqli_fetch_array($result_grace)) != false)
          		{ 
          		    $id=$rows_grace['id'];
          		    $pyid=$rows_grace['payroll_id'];
          		    $pyid_arr=explode(',',$rows_grace['payroll_id']);
          		    $title=$rows_grace['name'];
          		    $fdt=$rows_grace['from_date'];
          		    $tdt=$rows_grace['to_date'];
          		    $gtime=$rows_grace['grace_time'];
          		    $arrvd=$rows_grace['approved'];
              
              $payroll_namestr=''; 
              foreach($payroll_array as $payid => $payname) 
               {
                 if(in_array($payid,$pyid_arr)==true)
              	    $payroll_namestr.=$payname.' | ';
              	 
               }
               
               echo' <tr>
                    <td>'.substr($payroll_namestr,0,-3).'<input type="hidden" id="gpy_type_'.$cnt.'" value="'.$pyid.'" /></td>
                    <td>'.$title.'<input type="hidden" id="gpy_title_'.$cnt.'"  value="'.$title.'" />
                        <input type="hidden" id="gpy_id_'.$cnt.'"  value="'.$id.'" /></td>
                    <td>'.date('d-M-Y',strtotime($fdt)).'<input type="hidden" id="gpy_from_date_'.$cnt.'" value="'.$fdt.'"  /></td>
                    <td>'.date('d-M-Y',strtotime($tdt)).'<input type="hidden" id="gpy_to_date_'.$cnt.'" value="'.$tdt.'"  /></td>
                    <td>'.$gtime.($gtime>1?' mins':' min').' <input type="hidden" id="gpy_period_'.$cnt.'"  value="'.$gtime.'" /></td>
                    <td>'.$arrvd.'<input type="hidden" id="gpy_approved_'.$cnt.'" value="'.$arrvd.'" /></td>
                    <td><a onclick="callGraceEdit(\''.$cnt.'\')"><i class="icon-edit"></i></a></td>
                </tr>';
                
               } 
                
                echo '</tbody>
            </table>
           </div> 
        </div>';
            
            ?>
                              </div>
						  <?PHP ////  echo $report ?>
						   </div>
                      </section></div>    </aside>
			 </div>
		 </section>
      </section>
      <!--main content end-->
  </section>
<span id="update_script">  </span>



   <?PHP   echo $basic_js_details_array['basic'].$basic_js_details_array['date_picker'].$basic_js_details_array['drop_down']; ?>
<script>
//////////////////////////Row Add//////////////////////////
setDatepicker("#grace_from_date","#grace_to_date");
$(document).ready(function() {
    $('#payroll_type').multipleSelect({ });
///callPayrollSelect();
});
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
function callGraceEdit(rid)
{
    var tdt=$('#gpy_id_'+rid).val();
    var tamt=$('#gpy_title_'+rid).val();
    var tfor=$('#gpy_from_date_'+rid).val();
    var tstpe=$('#gpy_to_date_'+rid).val();
    var tmde=$('#gpy_period_'+rid).val();
    var tref=$('#gpy_approved_'+rid).val();
    
    $('#grace_id').val(tdt);
    $('#grace_title').val(tamt);
    $('#grace_from_date').val(tfor);
    $('#grace_to_date').val(tstpe);
    $('#grace_period').val(tmde);
    $('#grace_approved').val(tref);
    callPayrollSelect(rid);
}
function callPayrollSelect(rid)
{
    $("#payroll_type_span").html("");
    var tid = $('#gpy_type_'+rid).val();
    dataString="pyrl="+tid+"&flag=1";
    $.ajax({
    type: "POST",
    url: "staff_payroll_grace_setup_more.php",
    data: dataString,
     cache:false,
     async: false,
     success:function(response_text)
       {
            $("#payroll_type_span").html(response_text);
             $('#payroll_type').multipleSelect({ });
            
       }
 });

}

</script>
  </body>
</html>
