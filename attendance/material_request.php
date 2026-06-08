<?
session_start();
if(!$_SESSION['myusername_login']){
header("location:logout");
}$a_username=$_SESSION['myusername_login'];
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);//////////////Log////////////
include_once('config.php');
include_once('log.php');
include_once('menu_widget.php');
include_once('staff_attendance.php');
date_default_timezone_set(ADMIN_TIME_ZONE);
$a_user_ip=$_SERVER['REMOTE_ADDR'];
$a_user_dt=date("Y-m-d H:i:s");
$a_user_os=$_SERVER['HTTP_USER_AGENT'];
$url_ref=$_SERVER['REQUEST_URI'];
$menu_details=menu_widget("material_request.php");

$st_id=$_SESSION['current_staffid'];
$session_id=$_SESSION['current_session'];
$sql_search="SELECT   A.att_category, A.staff_id FROM staff_profile_tb AS A INNER JOIN att_access_tb AS B ON A.id = B.staff_id WHERE A.del=1 AND A.id='$st_id' AND (A.releaving_date>DATE(NOW()) OR A.releaving_date='0000-00-00') AND B.del=1 AND B.staff_id='$st_id' AND B.id='$session_id' ";
$result_search=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_search);
$row_search=mysqli_fetch_array($result_search);
$att_category=$row_search[0];
$att_staff_id=$row_search[1];
 
 
?>
<!DOCTYPE html>
<html lang="en" oncontextmenu="return false;">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?PHP echo $menu_details[0] ?></title>
<?PHP echo $menu_details[1] ?>
<script type="text/javascript" src="keypad.js?v=1"></script>
 
<link rel="stylesheet" type="text/css" href="css/mat_receipt.css?v=<?PHP echo date('dmyHis') ?>" media="print"/>

<style>
.input-id, #unitBox{ padding:10px; font-size:26px; margin-bottom:15px; }

#unitBox {display:none;}
.soption{fnt-size:35px;}
.tagmargin{ margin:5px; }

@media screen  {
#print_container{ display:none; }
}
.ropt{ padding-bottom:10px;}
 .ropt label {
 display: inline-block;
 cursor: pointer;
 position: relative;
 padding: 12px;
 margin: 0px;
 margin-right: 5px;
 font-size: 21px;
 font-weight:normal;
 background: #999;
 color: #FFF;
}
.ropt input[type=radio] {display: none;}
  
.ropt input[type=radio]:checked + label {
	 background:#04887B;
}
.btn-lg1{ height:70px; font-size: 30px; }
.pass-modal{
position: fixed;
top: 0;
right: 0;
bottom: 0;
left: 0;
z-index: 1000;
display: none;
overflow: auto; 
overflow-y: scroll;
background: rgba(0,0,0,.5);
}
.number-pad { 
    background: #4a4a4a; 
}
.number-pad .pass-pad {
    width: 345px;
    height: 360px;
    padding: 10px 15px 0px;
}
.pass-num-pad {
    padding-left: 0px;
}

</style>
<script>
</script>
<script>
$(document).ready(function(){
$("#clear_btn").on('click', function(event) {
  formResets()
});
$("input").on('click, change', function(event) {
  callInputValidation()
}); 
 
initKeypadUnlimit("#p_count","default",1);

});
function formResets()
{
  document.getElementById("print_btn").style.display='none';
  $("#product_id_container").html('');
  $("#signupForm").trigger('reset'); 
}



 function generate_lrequest() {
  document.getElementById("req_emsg").innerHTML = '';
  document.getElementById("print_btn").style.display='none';
   var po_product_list=document.getElementsByName("po_product[]"); 
   var po_product='',po_quantity=''; 
    
   for(var i=0; i<po_product_list.length;i++)
   { 
    if(po_product){
     po_product=po_product+','+po_product_list[i].value;  
    }
   else{
     po_product=po_product_list[i].value; 
   }
   }
    
   if(po_product)
   {
    dataString = $("#signupForm").serialize()+"&flag=1";
     document.getElementById("req_emsg").innerHTML = '';
   $.ajax({
     type: "POST",
     url: "material_request_more.php",
     data: dataString,
      cache:false,
      async: false,
      success:function(response_text)
        {
          var response_arr=response_text.split( "^^^^^" );
          if(response_arr[0]==1)
          {
          document.getElementById("print_container").innerHTML = response_arr[1];
          //document.getElementById("print_btn").style.display='block';
          //document.getElementById("submit_ref").style.display='none';
          //document.getElementById("request_form").style.display='none';
          formResets();
          print_receipt(0);
          }
          else {
          document.getElementById("req_emsg").innerHTML = response_arr[1];
          }
        }
  });
 }
 else {
   document.getElementById("req_emsg").innerHTML='<div class="alert alert-block alert-danger fade in"><button data-dismiss="alert" class="close close-sm" type="button"><i class="icon-remove"></i></button>Please fill all fields... </div>';
 }
 }

 
 function print_receipt(id)
 {
  if(id==0)
  setTimeout("print_receipt(1)",3000)
  else
  window.print();
 }

function callAddProduct()
{
  callClearProduct(1);
  $('#myModal2').modal('show');
}

function callProductList(PCate){
callClearProduct(2)
if(PCate){ 
   $("#proSelectMessage").html('<img src="img/loading.gif" width="25"/> Loading...'); 
  $.ajax({
    type:"GET",
    url:"material_request_more.php?id="+PCate+"&flag=1",
    cache:false,
    success:function(responseText)
    { 
      $('#product_container_span').html(responseText);   
      $("#proContianer").css("display","block");
       $("#proSelectMessage").html(''); 
    }
  }); 
 } 
 else{ 
   $("#proSelectMessage").html('<p class="text-danger">Select Category...</p>'); 
 }
}

function callSubProductList(PSCate){ 
callClearProduct(3)
if(PSCate){
   $("#proSelectMessage").html('<img src="img/loading.gif" width="25"/> Loading...');   
  $.ajax({
    type:"GET",
    url:"material_request_more.php?id="+PSCate+"&flag=2",
    cache:false,
    success:function(responseText)
    { 
      $('#sproduct_container_span').html(responseText); 
      $("#sproContianer").css("display","block");  
       $("#proSelectMessage").html('');  
    }
  }); 
 } 
 else{ 
   $("#proSelectMessage").html('<p class="text-danger">Select Type...</p>'); 
 }
}
function usageTypeStr(utype)
{

  var utypeStr='';
  var ckd_str=' checked ';
  if(utype)
  {
  var usageType=utype.split(":");
  if(usageType[0]==1)
  {
    utypeStr='<input type="radio" name="p_usage" id="p_usage1" value="Consumable"'+ckd_str+'>  <label  for="p_usage1">Consumable</label>';
    ckd_str='';
  }
  if(usageType[1]==1)
  {
    utypeStr=utypeStr+'<input type="radio" name="p_usage" id="p_usage2" value="Returnable"'+ckd_str+'>  <label  for="p_usage2">Returnable</label>';
    ckd_str='';
  }
  if(usageType[2]==1)
  {
    utypeStr=utypeStr+'<input type="radio" name="p_usage" id="p_usage3" value="Partial Returnable"'+ckd_str+'>  <label  for="p_usage3">P.Returnable</label>';
    ckd_str='';
  }
   if(usageType[3]==1)
  {
    utypeStr=utypeStr+'<input type="radio" name="p_usage" id="p_usage4" value="Service"'+ckd_str+'>  <label  for="p_usage4">Service</label>';
    ckd_str='';
  }
   if(usageType[4]==1)
  {
    utypeStr=utypeStr+'<input type="radio" name="p_usage" id="p_usage5" value="Installation"'+ckd_str+'>  <label  for="p_usage5">Installation</label>';
    ckd_str='';
  }
  }

  if(utypeStr=='')
  {
    utypeStr='<input type="radio" name="p_usage" id="p_usage1" value="Consumable"'+ckd_str+'>  <label  for="p_usage1">Consumable</label>';
    ckd_str='';
  }

  $("#productUsageType").html(utypeStr);

}

function callProductBrand(PSCate){ 
callClearProduct(4)
if(PSCate){
 var opt_title=$("#p_sub_name").find("option:selected").attr("data-u-type"); 
 usageTypeStr(opt_title);  
   $("#proSelectMessage").html('<img src="img/loading.gif" width="25"/> Loading...');   
  $.ajax({
    type:"GET",
    url:"material_request_more.php?id="+PSCate+"&flag=3",
    cache:false,
    success:function(responseText)
    { 
      $('#probrand_container_span').html(responseText); 
      $("#probContianer").css("display","block");  
      $("#cproContianer").css("display","block");
      $("#usageType").css("display","block");
       $("#proSelectMessage").html(''); 
    }
  }); 
 } 
 else{ 
   $("#proSelectMessage").html('<p class="text-danger">Select Subtype...</p>'); 
 }
}


function callProductUpdate()
{
  var cid=$("#p_category").val();
  var pid=$("#product_name").val();
  var sid=$("#p_sub_name").val();
  var pcount=$("#p_count").val();
  var p_unit=$("#p_unit").val();
  var p_brand=$("#p_brand_name").val(); 
  var p_usage_list=document.getElementsByName("p_usage");
  var p_usage='';
  var p_brand1=3;
  for(var i=0;i<p_usage_list.length;i++)
  {
    if(p_usage_list[i].checked==true)
      p_usage=p_usage_list[i].value;
  } 
  if(cid && pid && sid && p_brand1 && pcount>0 && p_usage)
  {
   $("#proSelectMessage").html('<img src="img/loading.gif" width="25"/> Loading...');   
  $.ajax({
    type:"GET",
    url:"material_request_more.php?cid="+cid+"&pid="+pid+"&sid="+sid+"&pcount="+pcount+"&p_unit="+p_unit+"&p_brand="+p_brand+"&p_usage="+p_usage+"&flag=4",
    cache:false,
    success:function(responseText)
    {  
      callClearProduct(1);
      $('#myModal2').modal('hide');
      $('#product_id_container').append(responseText);  
    }
  }); 
 } 
 else{ 
   $("#proSelectMessage").html('<p class="text-danger">Select all fields...</p>'); 
 }

}

function callClearProduct(c_opt)
{
if(c_opt<5)
{
  $("#probrand_container_span").html('<select class="form-control  input-id" name="p_sub_name"  id="p_sub_name"  onchange="callProductValidate()"><option value="">--Select--</option></select>');
  $("#probContianer").css("display","none");
  $("#productChooser").css("display","none");
  $("#cproContianer").css("display","none");
  $("#usageType").css("display","none");
  $("#p_count").val("");
  $('#p_unit').prop('selectedIndex',0);
  var opt_title=$("#p_unit").find("option:selected").text();
  $("#unitBox").html(opt_title);
} 
if(c_opt<4)
{
  $("#sproduct_container_span").html('<select class="form-control  input-id" name="p_sub_name"  id="p_sub_name"  onchange="callProductValidate()"><option value="">--Select--</option></select>');
  $("#sproContianer").css("display","none");
  $("#usageType").css("display","none");
  $("#productUsageType").html('');
  
} 
if(c_opt<3)
{
$("#product_container_span").html('<select class="form-control  input-id" name="product_name"  id="product_name"   onchange="callSubProductList(this.value)"><option value="">--Select--</option></select>');
$("#proContianer").css("display","none");
} 
if(c_opt<2) 
 $("#p_category").val(''); 
 $("#proSelectMessage").html('');
  
}

function callProductValidate()
{
   if($("#p_brand_name").val())
   {
    var opt_title=$("#p_brand_name").find("option:selected").attr("data-u-unit"); 
    if(opt_title==0)
    $('#p_unit').prop('selectedIndex',0);
    else
    $("#p_unit").val(opt_title);
    var opt_title=$("#p_unit").find("option:selected").text();
    $("#unitBox").html(opt_title);

   }
 
  if($("#p_category").val() && $("#product_name").val() && $("#p_sub_name").val() && $("#p_brand_name").val() && $("#p_count").val()>0) 
  {
    
    $("#productChooser").css("display","block");
  }
  else
    $("#productChooser").css("display","block");
}
function callRemoveProduct(pid)
{
  $("#pOpt_"+pid).remove();
}

</script>
</head>
<body>
  <div id="hidden_print">
  <section id="container" >
  <?PHP echo $menu_details[2] ?>

  <aside class="left-container">
    <?
    if($menu_details[4])
    echo $menu_details[4]; ?>

          <div class="col-xs-12">
    <section class="panel">
          <div class="col-xs-12">
   <div class="panel-body">
      <div class="form form-horizontal tasi-form">
      <div class="form-group ">
      <div class="row">

      <div class="col-xs-8 nopadding">
         <div class="col-xs-12" id="request_form" > 

        <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
              <h4 class="modal-title">Product</h4>
              </div>
              <div class="modal-body"> 
                 <div class="form-group " >
                 <label class="control-label col-xs-12" for="category" >Category</label>
                 <div class="col-xs-8">
                  <select class="form-control input-id" name="p_category"  id="p_category"   onchange="callProductList(this.value)">
                  <option value="">--Select--</option>
                  <?PHP 
                    $sql_select="SELECT A.id, A.title, A.c_code, COUNT(B.id) FROM `inventory_category` AS A LEFT JOIN inventory_tb AS B ON A.id=B.p_category WHERE A.del=1 GROUP BY A.id ORDER BY A.c_code ASC";
                    $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select);
                    while(($row_select=mysqli_fetch_array($result_select))!=false)
                    {
                    $c_id=$row_select[0];
                    $c_title=$row_select[1]; 
                    $c_code=$row_select[2]; 
                    $c_flag=$row_select[3]; 
                    $c_flag=($c_flag>0?' *':'');
                    $c_title=stripslashes($c_title);
                    echo '<option value="'.$c_id.'" class="soption">'.$c_code.' - '.$c_title.$c_flag.'</option>'; 
                    }  
                  ?>
                  </select>
                 </div>
                 </div>

                 <div class="form-group" id="proContianer">
                 <label class="control-label col-xs-12" for="product_name">Type</label>
                 <div class="col-xs-8" id="product_container_span">
                  <select class="form-control input-id" name="product_name"  id="product_name"   onchange="callProductList(this.value)">
                  <option value="">--Select--</option>
                   
                  </select>
                 </div>
                 </div>

                 <div class="form-group" id="sproContianer">
                 <label class="control-label col-xs-12" for="p_sub_name">Sub Type</label>
                 <div class="col-xs-8" id="sproduct_container_span">
                  <select class="form-control input-id" name="p_sub_name"  id="p_sub_name"   onchange="callProductBrand()">
                  <option value="">--Select--</option>
                   
                  </select>
                 </div>
                 </div>

                 <div class="form-group" id="probContianer">
                 <label class="control-label col-xs-12" for="p_brand_name">Product</label>
                 <div class="col-xs-8" id="probrand_container_span">
                  <select class="form-control input-id" name="p_brand_name"  id="p_brand_name"   onchange="callProductValidate()">
                  <option value="">--Select--</option>
                   
                  </select>
                 </div>
                 </div>

                 <div class="form-group " id="cproContianer">
           <label class="control-label col-xs-12" for="p_count"  >Req.Quantity</label>
           <div class="col-xs-4">
           <input class="form-control input-id" id="p_count" name="p_count" type="text" required   maxlength="10"   autocomplete="off" readonly="true"  style="position: relative;"/>
           </div>
           <div class="col-xs-4">
                <select class="form-control input-id" name="p_unit"  id="p_unit"  > 
                <?PHP 
                  $sql_select="SELECT * FROM `inventory_unit` WHERE  del=1 ORDER BY u_order ASC";
                  $result_select=mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_select); 
                  while(($row_select=mysqli_fetch_array($result_select))!=false)
                  {
                  $c_id=$row_select['id'];
                  $c_title=$row_select['title'];  
                  $c_title=stripslashes($c_title);
                  echo '<option value="'.$c_id.'" class="soption">'.$c_title.'</option>'; 
                  }  
                ?>
                </select>
                <div id="unitBox"> </div>


           </div>
           </div>


<div class="form-group " id="usageType">
           <label class="control-label col-xs-12">Type</label>
           <div class="ropt col-xs-12" id="productUsageType">
            
           </div>
         </div>


                    <div id="proSelectMessage"></div>


               
              </div>
              <div class="modal-footer">  
              <button class="btn btn-danger btn-lg btn-block" id="productChooser" type="button" value="Update" name="Update" onClick="callProductUpdate()" >Add</button>
              </div>
            </div>
          </div>
        </div> 

           <form class="cmxform form-horizontal tasi-form" id="signupForm" method="post" >
 
          <h4><?PHP echo $menu_details[0] ?></h4>
          <div class="form-group ">
          <label class="control-label col-xs-12">Product</label>
          <div class="col-xs-12">
            <span id="product_id_container"></span>

            <button class="btn btn-info btn-lg" name="Submit" type="button" value="Submit" onClick="callAddProduct()">+ Add New</button> 
          </div> 
          </div>
 
          <div class="form-group ">
           <label class="control-label col-xs-12">Purpose</label>
           <div class="ropt col-xs-12">
            <input type="radio" name="po_purpose" id="leave_types1" value="college" checked > <label  for="leave_types1">College</label> 
            <input type="radio" name="po_purpose" id="leave_types2" value="Department" > <label  for="leave_types2">Department</label> 
            <input type="radio" name="po_purpose" id="leave_types3" value="Self-Work" > <label  for="leave_types3">Self-Work</label> 
            <input type="radio" name="po_purpose" id="leave_types4" value="Event-In" > <label  for="leave_types4">Event-In</label>
            <input type="radio" name="po_purpose" id="leave_types5" value="Event-Out" > <label  for="leave_types5">Event-Out</label>
           </div>
         </div> 
           
         <div class="form-group" id="submit_ref" >
         <div class="col-xs-11">
           <button class="btn btn-danger btn-lg btn-block btn-lg1" onClick="generate_lrequest()" name="Submit" type="button" value="Save">Submit & Print</button>
         </div>
       </div>

       <div class="col-xs-12" id="req_emsg"></div>
         </form>
           </div>
           <div class="col-xs-12" ><button class="btn btn-info btn-lg btn-block" id="print_btn" onClick="print_receipt(1)" name="Submit" type="button" value="Print" style="display:none;">Print Receipt</button></div>

        <script>



        </script>

        </div>

      </div>
      </div>
      </div>
        <?PHP  echo $report ?>
         </div></div>
                </section>
          </div>
    </aside>

<?PHP echo $menu_details[3] ?>



  </section>
  <?PHP include('widget.php'); ?>
</div>
  <div id="print_container"></div>
</body>
</html>
