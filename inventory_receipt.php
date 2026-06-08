<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');
 
$bs_post_data = print_r($_REQUEST, true);
$bs_post_data =addslashes($bs_post_data);
///////////////Update Log////////////////
$log_object=array($url_ref,'View','Successful',$bs_post_data,$a_user_dt,$a_user_ip,$a_user_os,$a_username);
insert_log($log_object);
 
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?PHP  echo $basic_style_details_array['basic']; ?>   
 
  </head> 
  <body> 
  <section id="container"> 
      <!--header start-->
      <?PHP   require('header.php'); ?>
      <!--header end-->
      <!--sidebar start-->
         <?PHP   require('sidebar.php'); ?>
      <!--sidebar end-->
      <!--main content start-->
      <section id="main-content">
          <section class=" wrapper ig_inventory">
		  <?PHP   echo $breadcrumb_details ?>
              <div class="row">
				<?PHP 
			  if($bs_sidebar_details !='')
			  echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
			  else
			  echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
			   ?>
			   <!-- Popup message-->
         <div id="top_notification"><div class="top_notification_message"><?PHP echo $report; ?></div></div>
	  
               <section class="panel"> 
   <div class="panel-body">
<form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" onsubmit="return false;" >

<h4><?PHP echo $menu_details[0] ?></h4>
          

           <div class="form-group ">
            <label class="control-label col-xs-2">Enter Purchase Request ID</label>
            <div class="col-xs-2">
            <input class="form-control" id="staff_id" name="staff_id" type="text"    size="10" onchange="this.disabled=true;" autocomplete="off"  autofocus  /></div>
            
            <div class="col-xs-2" > <input type="button"  onclick="getReceipt()" value="Go" class="btn btn-primary" /> </div>
            
            <div class="col-xs-2" >  <input type="button" onclick="clearReceipt()" value="Clear" class="btn btn-info clear-btn" style="display:none;"/> </div>
            <div class="col-xs-12" id="slip_emsg"></div>
            </div>

            

         <div class="form-group" id="submit_ref" style="display:none;">
         <div class="col-xs-11">
          <button class="btn btn-info btn-lg btn-block" id="print_btn" onclick="print_receipt(1)" name="Submit" type="button" value="Print" >Print Receipt</button> 
         </div>
       </div>
 

       <div class="col-xs-12" id="req_emsg"></div>
         </form>
                     
 
                  </div>  
                  </section>
				  </aside> 
							  
              </div>
			  
			  
            
          </section>
      </section>
      <!--main content end-->
  </section>

  <?PHP  echo $basic_js_details_array['basic'];  ?>
  
  <div id="print_container" style="display:none"> 
  </div>
 <script>

  document.getElementById("staff_id").addEventListener("change", function() { 
 getReceipt()
  });
function getReceipt(){
     var staff_id=document.getElementById("staff_id").value; 
  $("#submit_ref").css("display","none");
      $(".clear-btn").css("display","block");
  document.getElementById("req_emsg").innerHTML =''; 

  if(staff_id){
  document.getElementById("staff_id").disabled=true;
  $.ajax({
    type: "POST",
    url: "inventory_receipt_more.php?task_id="+staff_id+"&flag=1", 
    cache:false,
    async: false,
    success:function(response_text)
    {
      var response_arr=response_text.split( "^^^^^" );
      if(response_arr[0]==1)
      {
        document.getElementById("print_container").innerHTML = response_arr[1]; 
        $("#submit_ref").css("display","block"); 
      $(".clear-btn").css("display","none");  
      }
      else {
      document.getElementById("req_emsg").innerHTML = response_arr[1]; 
      }
      document.getElementById("staff_id").value="";
      document.getElementById("staff_id").disabled=false;
      document.getElementById("staff_id").focus(); 
      $(".clear-btn").css("display","none");
    }
  });
  }
  else
  { 
    document.getElementById("staff_id").value="";
    document.getElementById("staff_id").disabled=false;
    document.getElementById("staff_id").focus();  
    $(".clear-btn").css("display","none");
  }  
}
function clearReceipt(){
    document.getElementById("staff_id").value="";
    document.getElementById("staff_id").disabled=false;
    document.getElementById("staff_id").focus();  
    $(".clear-btn").css("display","none");
}
function print_receipt(id){
        var content=document.getElementById('print_container').innerHTML;
        var pwin=window.open('','print_content',"scrollbars=yes");
        pwin.document.open();
        pwin.document.write('<html><link rel="stylesheet" type="text/css" href="attendance/css/mat_receipt.css" /><body onload="window.print()" style="margin:0px; padding:0px;"><div id="print_container">'+content+'</div></body></html>');
        pwin.document.close(); 
        setTimeout(function(){},1000); 
}

</script>
  
  </body>
</html>
