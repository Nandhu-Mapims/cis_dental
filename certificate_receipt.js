$(document).ready(function() {
 $('#a_date').datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 1, startView: 0   });
});
/////////////////////////Form Validation//////////////////////////
function validate_form(thisform)
{
with (thisform)
{
if (validate_reason()==false)
  {return false;}
  }
}


function validate_reason()
{

var certificate_name=document.getElementById('certificate_name').value;
document.getElementById('fill_status').innerHTML="";
if(certificate_name=="Bonafide")
{
var apply_for=document.getElementsByName('apply_for[]');
var aplyfor=0;
for(var a=0;a<apply_for.length;a++)
{
if(apply_for[a].checked==true)
aplyfor=1;
}

if(document.getElementById('apply_others').checked==true)
aplyfor=1;


if(aplyfor==0)
{
document.getElementById('fill_status').innerHTML="Please choose \"Reason\"";
return false;
}
else
return true;
}
else if(certificate_name=="Fee")
{
var apply_for=document.getElementsByName('fee_apply[]');
var aplyfor=0;
for(var a=0;a<apply_for.length;a++)
{
if(apply_for[a].checked==true)
aplyfor=1;
}

if(aplyfor==0)
{
document.getElementById('fill_status').innerHTML="Please choose \"Reason\"";
return false;
}
else
return true;

}
else if(certificate_name=="Others")
{
var apply_for=document.getElementsByName('other_apply[]');
var aplyfor=0;
for(var a=0;a<apply_for.length;a++)
{
if(apply_for[a].checked==true)
aplyfor=1;
}

if(aplyfor==0)
{
document.getElementById('fill_status').innerHTML="Please choose \"Reason\"";
return false;
}
else
return true;

}
else
{
return true;
}

}

function call_apply_other()
{
if(document.getElementById('apply_others').checked==true)
document.getElementById('apply_for_name').style.visibility="visible";
else
document.getElementById('apply_for_name').style.visibility="hidden";

}
function call_apply_other1(oval)
{
if(oval=='Others')
document.getElementById('other_apply_name').style.visibility='visible';
else
document.getElementById('other_apply_name').style.visibility='hidden';
var rno=document.getElementById("sutdent_name_list").innerHTML;

if((oval=='Others' || oval=='Scrap Sale') && (rno=='<span style="color:#FF0000;">Invalid roll number...</span>'))
document.getElementById("sutdent_name_list").style.visibility='hidden';
else
document.getElementById("sutdent_name_list").style.visibility='visible';
}


function call_student_name()
{
var register_no=$("#register_no").val();
if(register_no!='')
{
$.ajax({
		type:"GET",
		url:"certificate_receipt_more.php?register_no="+register_no+"&flag=1",
		cache:false,
		success:function(rsponse)
			{
			  document.getElementById("sutdent_name_list").innerHTML =rsponse;

			}
	});
}
}

function call_application_report()
{
var from_date=$("#from_date").val();
var to_date=$("#to_date").val();
var search_str=$("#search_str").val();
var search_by=$("#search_by").val();
document.getElementById("report_panel").innerHTML ='';
document.getElementById("sResult_pane").innerHTML ='';
document.getElementById("form_details_pane").innerHTML ='';
if(from_date!='' || to_date!='' || search_str!='' )
{
 $('#sResult_pane').html('<img src="img/loading.gif" width="20" /> Loading...');
$.ajax({
		type:"GET",
		url:"certificate_receipt_more.php?search_str="+search_str+"&search_by="+search_by+"&from_date="+from_date+"&to_date="+to_date+"&flag=2",
		cache:false,
		success:function(rsponse)
			{
        var rsponse_array=rsponse.split("^^^^^");
			  document.getElementById("report_panel").innerHTML =rsponse_array[0];
			  document.getElementById("sResult_pane").innerHTML =rsponse_array[1];
			  document.getElementById("form_details_pane").innerHTML =rsponse_array[2];
        if(rsponse_array[2]){
        $( "#a_date"  ).datepicker( "remove" );
        $( "#a_date" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0   });
        }

			}
	});
}
else {
  document.getElementById("sResult_pane").innerHTML ="<p class='text-danger'>Search string empty</p>";
}
}

function call_application_details(aid)
{
  $(".btn_result").css("color","#000");
 $('#form_details_pane').html('');
if(aid!='')
{
 $("#st_"+aid).css("color","#7AB12C");
 $('#form_details_pane').html('<img src="img/loading.gif" width="20" /> Loading...');
$.ajax({
		type:"GET",
		url:"certificate_receipt_more.php?a_id="+aid+"&flag=3",
		cache:false,
		success:function(rsponse)
			{
			  document.getElementById("form_details_pane").innerHTML =rsponse;
        if(rsponse){
        $( "#a_date"  ).datepicker( "remove" );
        $( "#a_date" ).datepicker({ format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 0   });
        }
			}
	});
}
}

function call_fee_options(opt)
{
  document.getElementById("bonafide_certificate").style.display="none";
  document.getElementById("fee_certificate").style.display="none";
  document.getElementById("others_certificate").style.display="none";
  document.getElementById("sutdent_name_list").style.visibility='visible';
  if(opt=="Bonafide")
  {
	document.getElementById("bonafide_certificate").style.display="block";
  }
  else  if(opt=="Fee")
  {
	document.getElementById("fee_certificate").style.display="block";
  }
  else  if(opt=="Others")
  {
	document.getElementById("others_certificate").style.display="block";
  }
}

function printReceipt()
{
$('#myModal2').modal('show');
$('#final_print_content').printElement({
            overrideElementCSS:[
    'css/receipt_new.css',
    { href:'css/receipt_new.css',media:'print'}]
            });
}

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
