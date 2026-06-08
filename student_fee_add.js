$(document).ready(function() {
$('#paid_date').datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 1, startView: 0 });
$('#cheque_date').datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 1, startView: 0 });
$('#bank_date').datepicker({format: "dd-mm-yyyy",	weekStart: 1,  autoclose: 1, todayHighlight: 1, startView: 0 });
});
function showAllPanel(id)
{
	if(id==1)
	{
	$(".tab-pane").css("display","block");
	$(".fee-summary").css("margin-top","0px"); 
	}
	else
	$(".fee-summary").css("margin-top","-145px"); 
}
function call_fee_paid_check_all(ref_fee_type)
{
var row_counter=document.getElementById('fee_counter').value;
for(var i=0;i<row_counter;i++)
{
var check='fee_paid['+i+']';
var feetype='fee_type['+i+']';
if(ref_fee_type==document.getElementById(feetype).value)
{
if(document.getElementById('s_fee_paid_all_'+ref_fee_type).checked==true)
document.getElementById(check).checked=true;
else
document.getElementById(check).checked=false;
}
}
call_fee_total(ref_fee_type)
}

function call_fee_total(ref_fee_type)
{
var row_counter=document.getElementById('fee_counter').value;

var total_amount=0,total_fee_amoumt=0,total_fine_amount=0;
var check,paid_amount,balance_amount,p_amount,b_amount,fee_fine,facademic_year,ac_array= [];
///////////////////////Pending Check/////////////////////////////
var ftype='';
var fee_tot= {};
for(var i=0;i<row_counter;i++)
{
var feetype='fee_type['+i+']';
ftype=document.getElementById(feetype).value;
if(fee_tot[ftype]=== undefined)
{ 
	fee_tot[ftype]={};

	fee_tot[ftype]["tot"]=0;
	fee_tot[ftype]["fine"]=0;
	ac_array[ftype]=[];
}
 
 check='fee_paid['+i+']';
 balance_amount='balance_amount['+i+']';
 paid_amount='fee_amount['+i+']';
 fee_fine='fee_fine['+i+']';
 facademic_year='fee_academic_year['+i+']';
 if(document.getElementById(check).checked==true)
 {
	p_amount=parseInt(document.getElementById(paid_amount).value);
	b_amount=parseInt(document.getElementById(balance_amount).value);
  if(!isNaN(p_amount) && !isNaN(b_amount)  && p_amount!=''  && b_amount!='')
  {
	if(p_amount>b_amount)
	p_amount=b_amount;
	if(p_amount<0)
	p_amount=0;
	document.getElementById(paid_amount).value=p_amount;
 
	fee_tot[ftype]["tot"]+=p_amount;
	if(ac_array[ftype].indexOf(document.getElementById(facademic_year).value) == -1)
	{ 	
	fee_tot[ftype]["fine"]+=parseFloat(document.getElementById(fee_fine).value);
	ac_array[ftype].push(document.getElementById(facademic_year).value);
	}
	 
  }
  }


 
}
var fine_tot=0; fine_type='';
$.each( fee_tot, function( key, value ) {
	if(fee_tot[key]["fine"]>fine_tot)
	{
		fine_type=key;
		fine_tot=fee_tot[key]["fine"];
	}
}); 
var total_amounts=0;
var total_amount=0;
var fine_amount=0;
var discount_amount=0;
$.each( fee_tot, function( ref_fee_type, value ) {

var fine_label='fine_amount_'+ref_fee_type;
var total_label='total_fee_amount_'+ref_fee_type;
var final_total_label='total_amount_'+ref_fee_type;
var discount_label='discount_amount_'+ref_fee_type;
var discount_flag_label='discount_flag_'+ref_fee_type;
var discount_flag_1_label='discount_flag_1_'+ref_fee_type;

fine_amount=0;
total_amount=parseFloat(fee_tot[ref_fee_type]["tot"]);
if(fine_type==ref_fee_type)
fine_amount=parseFloat(fee_tot[ref_fee_type]["fine"]);

document.getElementById(fine_label).value=fine_amount;
discount_amount=parseFloat(document.getElementById(discount_label).value); 
document.getElementById(total_label).value=total_amount;

if(!isNaN(fine_amount) && fine_amount!='')
{
total_amount+=fine_amount;
}
else
{
document.getElementById(fine_label).value=0;
}

document.getElementById(discount_flag_label).style.display='none';
document.getElementById(discount_flag_1_label).style.display='none';

if(!isNaN(discount_amount) && discount_amount!='')
{
total_amount-=discount_amount;
if(discount_amount>0)
{
document.getElementById(discount_flag_label).style.display='block';
document.getElementById(discount_flag_1_label).style.display='block';
}
}
else
{
document.getElementById(discount_label).value=0;
}

document.getElementById(final_total_label).value=total_amount;
if(!isNaN(total_amount) && total_amount!='')
total_amounts+=total_amount;
});

 
document.getElementById('total_amounts').value=total_amounts;
 

call_cash_total();
}




function getDistinctObjArray(arr) {
    var tmp = [];
    for(var i = 0; i < arr.length; i++){
        if(tmp.indexOf(arr[i]) == -1){
        tmp.push(arr[i]);
        }
    }
    return tmp;
}



function call_mode(mode)
{
document.getElementById('cash_mode').style.display='none';
document.getElementById('cheque_mode').style.display='none';
document.getElementById('bank_mode').style.display='none';
if(mode=='Bank' || mode=='Online')
document.getElementById('bank_mode').style.display='block';
else if(mode=='Cash')
document.getElementById('cash_mode').style.display='block';
else
document.getElementById('cheque_mode').style.display='block';

}

function call_cash_total()
{
var otherte=parseInt(document.getElementById('otherte').value);
var fivete=parseInt(document.getElementById('fivete').value);
var onehu=parseInt(document.getElementById('onehu').value);
var fivehu=parseInt(document.getElementById('fivehu').value);
var oneth=parseInt(document.getElementById('oneth').value);
var total_fee_amount=parseInt(document.getElementById('total_amounts').value);
var tamont=0;
document.getElementById('t_otherte').innerHTML='';
document.getElementById('t_fivete').innerHTML='';
document.getElementById('t_onehu').innerHTML='';
document.getElementById('t_fivehu').innerHTML='';
document.getElementById('t_oneth').innerHTML='';
document.getElementById('t_total').innerHTML='';

if(otherte)
{
document.getElementById('t_otherte').innerHTML=1*otherte;
tamont+=1*otherte;
}
if(fivete)
{
document.getElementById('t_fivete').innerHTML=50*fivete;
tamont+=50*fivete;
}
if(onehu)
{
document.getElementById('t_onehu').innerHTML=100*onehu;
tamont+=100*onehu;
}
if(fivehu)
{
document.getElementById('t_fivehu').innerHTML=500*fivehu;
tamont+=500*fivehu;
}
if(oneth)
{
document.getElementById('t_oneth').innerHTML=2000*oneth;
tamont+=2000*oneth;
}
if(tamont>0)
document.getElementById('t_total').innerHTML=tamont;
else
document.getElementById('t_total').innerHTML='';

if(tamont>=total_fee_amount)
document.getElementById('t_total_balance').innerHTML=(tamont-total_fee_amount);
else
document.getElementById('t_total_balance').innerHTML='';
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

function callReceiptPrint(id)
{
  $('#receipt-tab-'+id).printElement({
              overrideElementCSS:[
      'css/receipt_new.css',
      { href:'css/receipt_new.css',media:'print'}]
              });
}
