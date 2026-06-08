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

  if($_POST['delete']=='Confirm')
  {
  $confirm=$_POST['confirm'];
  $sql_query='UPDATE att_menu_tb SET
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
  else if($_POST['Submit']=='Update')
  {

  $m_enable=$_POST['m_enable'];
  $m_id=$_POST['m_id'];
  $m_order=$_POST['m_order'];
  $m_name=$_POST['m_name'];
  $m_url=$_POST['m_url'];
  $m_icon=$_POST['m_icon'];

  $m_bgcolor=$_POST['m_bgcolor'];
  $m_color=$_POST['m_color'];
  $m_abgcolor=$_POST['m_abgcolor'];
  $m_acolor=$_POST['m_acolor'];
  $m_type=$_POST['menu_category'];
  $m_type=addslashes($m_type);

  for($i=0;$i<sizeof($m_order);$i++)
  {
  $m_enable[$i]=addslashes($m_enable[$i]);
  $m_id[$i]=addslashes($m_id[$i]);
  $m_order[$i]=addslashes($m_order[$i]);
  $m_name[$i]=addslashes($m_name[$i]);
  $m_url[$i]=addslashes($m_url[$i]);
  $m_icon[$i]=addslashes($m_icon[$i]);
  $m_bgcolor[$i]=addslashes($m_bgcolor[$i]);
  $m_color[$i]=addslashes($m_color[$i]);
  $m_abgcolor[$i]=addslashes($m_abgcolor[$i]);
  $m_acolor[$i]=addslashes($m_acolor[$i]);


  if($m_id[$i]=='')
  {
    $sql_query="INSERT INTO att_menu_tb(m_type, m_title, m_url, m_icon, m_enable, m_order, back_bg, back_color, fore_bg, fore_color, created_dt, created_ip, created_by) VALUES ('$m_type', '$m_name[$i]', '$m_url[$i]', '$m_icon[$i]', '$m_enable[$i]', '$m_order[$i]', '$m_bgcolor[$i]', '$m_color[$i]', '$m_abgcolor[$i]', '$m_acolor[$i]', '$a_user_dt', '$a_user_ip', '$a_username') ";
    $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
  }
  else
  {
    $sql_query='UPDATE att_menu_tb SET
    m_type= "'.$m_type.'",
    m_title= "'.$m_name[$i].'",
    m_url= "'.$m_url[$i].'",
    m_icon= "'.$m_icon[$i].'",
    m_enable= "'.$m_enable[$i].'",
    m_order= "'.$m_order[$i].'",
    back_bg= "'.$m_bgcolor[$i].'",
    back_color= "'.$m_color[$i].'",
    fore_bg= "'.$m_abgcolor[$i].'",
    fore_color= "'.$m_acolor[$i].'",
    updated_by= "'.$a_username.'",
    updated_ip= "'.$a_user_ip.'",
    updated_dt = "'.$a_user_dt.'"
    where id ="'.$m_id[$i].'"';
    $result=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);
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

            <div class="form-group ">
            <label for="search_category" class="control-label col-sm-2">Category<span class="text-danger" >*</span></label>
            <div class="col-sm-3">
              <select name="menu_category" id="menu_category" class="form-control" onchange="this.form.submit()">
              <option value="">--Select--</option> <?
              $menu_category_ref=$_REQUEST['menu_category'];
              $menu_cat=array('staff' => 'Staff', 'student' => 'Student', 'hostel' => 'Hostel', 'inventory' => 'Inventory', 'material' => 'Material');
              foreach($menu_cat as $cat_id => $cat_name)
              {
                if($cat_id==$menu_category_ref)
                echo '<option value="'.$cat_id.'"  selected>'.$cat_name.'</option>';
                else
                echo '<option value="'.$cat_id.'"  >'.$cat_name.'</option>';
              }
              ?>
               </select>

            </div>
            </div>

<?PHP if($menu_category_ref){ ?>

    <div class="form-group ">
    <div class="col-sm-10">
<?

     $subject_details='<table width="100%" border="0" cellspacing="0" cellpadding="5" class="table table-bordered" id="mySampleTable">
    	  <tr bgcolor="#CCCCCC">
    		  <td width="5%">Enable</td>
    		  <td width="10%">Order</td>
          <td width="15%">Name</td>
          <td width="15%">Url</td>
          <td width="15%" nowrap>Icon</td>
    		  <td width="10%">Bg</td>
    		  <td width="10%">Color</td>
    		  <td width="10%">Active Bg.</td>
    		  <td width="10%">Active Color</td>
          <td  width="5%" ></td>
              </tr>';
     $sql_section='SELECT * FROM  att_menu_tb WHERE  del=1 AND m_type="'.$menu_category_ref.'" ORDER BY m_order ASC';
       $result_section=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);

       $final_style_content_details='';
       if((mysqli_num_rows($result_section))==0)
       {
       $subject_details.='<tr>
    		  <td  ><input name="m_enable[0]" type="checkbox"   id="m_enable[0]"  value="1" checked/></td>
    		  <td  ><input name="m_order[]" type="text" class="form-control" id="m_order[]"  maxlength="6" value="1" /></td>
          <td  ><input name="m_name[]" type="text" class="form-control" id="m_name[]"  maxlength="155" /></td>
          <td  ><input name="m_url[]" type="text" class="form-control" id="m_url[]" maxlength="155" /></td>
          <td  ><input name="m_icon[]" type="text" class="form-control" id="m_icon[]" /></td>

          <td  ><input name="m_bgcolor[]" type="text" class="form-control color" id="m_bgcolor[]" /></td>
          <td  ><input name="m_color[]" type="text" class="form-control color" id="m_color[]" /></td>
          <td  ><input name="m_abgcolor[]" type="text" class="form-control color" id="m_abgcolor[]" /></td>
          <td  ><input name="m_acolor[]" type="text" class="form-control color" id="m_acolor[]" /></td>
          <td  ></td>
    		</tr>';
       }
       else
       {
       $count=0;
    	   while(($row_section=mysqli_fetch_array($result_section))!=false)
    	   {
    		  $mn_id=$row_section['id'];
    			$mn_name=$row_section['m_title'];
    			$mn_url=$row_section['m_url'];
    			$mn_icon=$row_section['m_icon'];
    			$mn_enable=$row_section['m_enable'];
    			$mn_order=$row_section['m_order'];

    			$mback_bg=$row_section['back_bg'];
    			$mback_color=$row_section['back_color'];
    			$mfore_bg=$row_section['fore_bg'];
    			$mfore_color=$row_section['fore_color'];


    			$mn_name=stripslashes($mn_name);
    			$mn_url=stripslashes($mn_url);
    			$mn_icon=stripslashes($mn_icon);
    			$mn_order=stripslashes($mn_order);
    			if($mn_enable==1)
    			$del_check=' checked="checked"';
    			else
    			$del_check='';
          $d_fore_color=$mback_color;
          $d_bg_color=$mback_bg;
          $a_fore_color=$mfore_color;
          $a_bg_color=$mfore_bg;

          if($d_fore_color || $d_bg_color || $a_fore_color || $a_bg_color)
          {
          $final_style_content_details.='
#menu'.$mn_id.'{ background-color: #'.$d_bg_color.'; }
#menu'.$mn_id.' a{ color:#'.$d_fore_color.'; }
#menu'.$mn_id.' > a:hover, #menu'.$mn_id.' > a:focus,#menu'.$mn_id.':hover, #menu'.$mn_id.':focus, #menu'.$mn_id.'.active, #menu'.$mn_id.'.active > a, #menu'.$mn_id.'.open, #menu'.$mn_id.'.open > a{background-color:#'.$a_bg_color.';}
#menu'.$mn_id.'.open > a, #menu'.$mn_id.'.active > a, #menu'.$mn_id.' > a:hover, #menu'.$mn_id.' > a:focus, #menu'.$mn_id.'.open > a:hover, #menu'.$mn_id.'.open > a:focus{color:#'.$a_fore_color.';}';
          }


    		$subject_details.='<tr>
     		  <td  ><input name="m_enable['.$count.']" type="checkbox" id="m_enable['.$count.']" '.$del_check.'  value="1" /><input name="m_id[]" type="hidden" id="m_id[]"  value="'.$mn_id.'"/></td>
     		  <td  ><input name="m_order[]" type="text" class="form-control" id="m_order[]"  maxlength="6"  value="'.$mn_order.'"/></td>
           <td  ><input name="m_name[]" type="text" class="form-control" id="m_name[]"  maxlength="155"  value="'.$mn_name.'"/></td>
           <td  ><input name="m_url[]" type="text" class="form-control" id="m_url[]" maxlength="155"  value="'.$mn_url.'"/></td>
           <td  ><input name="m_icon[]" type="text" class="form-control" id="m_icon[]"  value="'.$mn_icon.'"/></td>


           <td  ><input name="m_bgcolor[]" type="text" class="form-control color" id="m_bgcolor[]" value="'.$mback_bg.'" /></td>
           <td  ><input name="m_color[]" type="text" class="form-control color" id="m_color[]" value="'.$mback_color.'" /></td>
           <td  ><input name="m_abgcolor[]" type="text" class="form-control color" id="m_abgcolor[]" value="'.$mfore_bg.'" /></td>
           <td  ><input name="m_acolor[]" type="text" class="form-control color" id="m_acolor[]" value="'.$mfore_color.'" /></td>

         		  <td><a class="btn btn-sm btn-danger padding_8" title="Trash"  data-toggle="modal" href="#myModal2" onClick="document.getElementById(\'confirm\').value=\''.$s_id.'\'"><i class="icon-trash " ></i></a> </td>
    		  </tr>';
    		$count++;
    	   }
    	   }
     $subject_details.='</table>';

    echo $subject_details;

    if($_POST['Submit']=='Update' || $_POST['delete']=='Confirm')
    file_put_contents('attendance/css/'.$menu_category_ref.'_menu.css', utf8_encode($final_style_content_details));
?>

                                          </div>
                                                             <div class="col-sm-10 text-right">
                                    <input name="button3" type="button" class="btn btn-sm btn-info" onclick="subject_addRow()" value="+" />  </div>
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

<script src="assets/jscolor/jscolor.js"></script>


   <?PHP   echo $basic_js_details_array['basic']; ?>
<script>



//////////////////////////Row Add//////////////////////////
function subject_addRow()
     {
          var tbl = document.getElementById('mySampleTable');
          var lastRow = tbl.rows.length;
          var iteration = lastRow;
          var row = tbl.insertRow(lastRow);
		  var i=iteration-1;
		  var cellTwo = row.insertCell(0);
	      var el = document.createElement('input');
		  el.type = 'checkbox';
      el.name = 'm_enable['+i+']';
		  el.id = 'm_enable['+i+']';
		  el.value =1;
      el.checked=true;
		  cellTwo.appendChild(el);


		  var cellTwo = row.insertCell(1);
	      var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control';
      el.name = 'm_order[]';
		  el.id = 'm_order[]';
		  el.value =iteration;
		  cellTwo.appendChild(el);


		  var cellTwo = row.insertCell(2);
	    var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control';
      el.name = 'm_name[]';
		  el.id = 'm_name[]';
		  cellTwo.appendChild(el);

		  var cellTwo = row.insertCell(3);
	    var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control';
      el.name = 'm_url[]';
		  el.id = 'm_url[]';
		  cellTwo.appendChild(el);

		  var cellTwo = row.insertCell(4);
	    var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control';
      el.name = 'm_icon[]';
		  el.id = 'm_icon[]';
		  cellTwo.appendChild(el);

		  var cellTwo = row.insertCell(5);
	    var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control color';
      el.name = 'm_bgcolor[]';
		  el.id = 'm_bgcolor[]';
		  cellTwo.appendChild(el);

		  var cellTwo = row.insertCell(6);
	    var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control color';
      el.name = 'm_color[]';
		  el.id = 'm_color[]';
		  cellTwo.appendChild(el);

		  var cellTwo = row.insertCell(7);
	    var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control color';
      el.name = 'm_abgcolor[]';
		  el.id = 'm_abgcolor[]';
		  cellTwo.appendChild(el);

		  var cellTwo = row.insertCell(8);
	    var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control color';
      el.name = 'm_acolor[]';
		  el.id = 'm_acolor[]';
		  cellTwo.appendChild(el);

      var cellTwo = row.insertCell(9);
      jscolor.init()

 }

</script>
  </body>
</html>
