
function callEventDetails(edate)
{
    $("#load_"+edate).css("display","block");
	$.ajax({
		type:"GET",
		url:"tv_aevent_more.php?edate="+edate+"&flag=1",
		cache:false,
		async: false,
		success:function(responseText)
		{ 	
			var obj = JSON.parse(responseText); 
			if(obj[0]==1)
			{
			    $("#load_"+edate).css("display","none");
				$("#event_table_container").css("display","none");
				$("#event_data_container").css("display","block");
				$("#event_data_container").html(obj[1]);
				callDatepicker();
			} 
		}
	}); 
}
function callBack()
{ 
	$("#event_table_container").css("display","block");
	$("#event_data_container").css("display","none");
	$("#event_data_container").html("");
}
 
function callDatepicker()
{
  var from_date=document.getElementsByName('from_date[]');
  for(var i=0;i<from_date.length;i++)
  setDatepicker("#from_date_"+i,"#to_date_"+i);
  $('.multiple_check').change(function(){}).multipleSelect({ }); 
}


function setDatepicker(frange,trange)
{
var revent_dt=document.getElementById("revent_dt").value;
$( frange ).datetimepicker( "remove" );
$( trange ).datetimepicker( "remove" );

var frval=$(frange).val();
var trval=$(trange).val();
if(trval)
{
$(frange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0,  startView: 2, startDate: "'"+revent_dt+"'", endDate: "'"+trval+"'", forceParse: 0 });
}
else{
$(frange ).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startDate: "'"+revent_dt+"'", startView: 2, forceParse: 0  });
}
if(frval)
{
$(trange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0,  startView: 2, startDate: "'"+frval+"'", forceParse: 0  });
}
else {
$( trange ).datetimepicker({ format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 2, startDate: "'"+revent_dt+"'", forceParse: 0   });
}


$(frange+", "+trange).change(function(){
var frval=$(frange).val();
var trval=$(trange).val();
if(trval)
{
$( frange ).datetimepicker( "remove" );
$(frange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 2, forceParse: 0, startDate: "'"+revent_dt+"'", endDate: "'"+trval+"'" });
}
if(frval)
{
$( trange ).datetimepicker( "remove" );
$(trange).datetimepicker({format: "dd-mm-yyyy hh:ii",	weekStart: 1,  autoclose: 1, todayHighlight: 0, startView: 2, forceParse: 0, startDate: "'"+frval+"'"  });
}
});
}

function call_subtaskdetails(i)
{  
var tname=document.getElementById('event_title_'+i).value; 
var tdetails=document.getElementById('event_decription_'+i).value;  
document.getElementById('subtask_description_id').value=i;
document.getElementById('subtask_title_id').innerHTML="#"+(i+1)+":"+tname;
tinyMCE.get('elm2').setContent(tdetails);
}
///////////////////Subtask details update/////////////////////////
function call_subtask_update()
{
var ti=document.getElementById('subtask_description_id').value;
var term = tinyMCE.get('elm2').getContent();  
document.getElementById('event_decription_'+ti).value=term;  
$('#myModal2').modal('hide');
tinyMCE.get('elm2').setContent('');
document.getElementById('subtask_description_id').value='';

}


function ex_subject_addRow()
{
	var tbl = document.getElementById('ex_mySampleTable');
	var lastRow = tbl.rows.length;
	var row = tbl.insertRow(lastRow);
	var iteration = ((lastRow-1)/2)+1;
	row.style.verticalAlign ='top';
	row.style.height ='30px';

	var event_id=document.getElementById('f_event_dt').value+""+((iteration.toString().length==1)? "0"+iteration : iteration);
    var revent_dt=document.getElementById("revent_dt").value;

	var i=iteration-1;
	var cellTwo = row.insertCell(0);
	cellTwo.rowSpan="2";
	cellTwo.innerHTML = iteration;
	
	var cellTwo = row.insertCell(1); 
	cellTwo.innerHTML='<select name="event_type[]" id="event_type_'+i+'"   class="form-control" ><option value="">--Type--</option>'+document.getElementById('event_type_list').value+'</select>';

	var cellTwo = row.insertCell(2);
	cellTwo.innerHTML='<select name="dept_type_'+i+'[]" id="dept_type_'+i+'" onchange="getStaffList('+i+')" multiple class="multiple_check form-control" >'+document.getElementById('dept_type_list').value+'</select>';

	var cellTwo = row.insertCell(3);
	cellTwo.innerHTML='<select name="event_category[]" id="event_category_'+i+'"   class="form-control"  style="display:none;" ><option value="">--Category--</option>'+document.getElementById('event_cate_list').value+'</select><input type="hidden" name="event_id[]" id="event_id_'+i+'" value="'+event_id+'" /><input name="event_title[]" id="event_title_'+i+'" class="form-control" type="text" autocomplete="off" />';
 

	var cellTwo = row.insertCell(4);
	cellTwo.innerHTML='<input name="from_date[]" id="from_date_'+i+'" class="form-control dtcalendar" type="text" maxlength="16" placeholder="dd-mm-yyyy HH:MM" autocomplete="off" value="'+revent_dt.replace(' 00:00', ' 09:00')+'"/>';

	var cellTwo = row.insertCell(5);
	cellTwo.innerHTML='<input name="to_date[]" id="to_date_'+i+'" class="form-control dtcalendar" type="text" maxlength="16" placeholder="dd-mm-yyyy HH:MM" autocomplete="off" value="'+revent_dt.replace(' 00:00', ' 17:00')+'"/>';

	var cellTwo = row.insertCell(6);
	cellTwo.rowSpan="2"; 

  $('#dept_type_'+i).multipleSelect({ });
	setDatepicker("#from_date_"+i,"#to_date_"+i);
	

	var row = tbl.insertRow(lastRow+1);
	row.style.verticalAlign ='top';
	row.style.height ='30px'
	var cellTwo = row.insertCell(0);
	cellTwo.colSpan="5";
	cellTwo.className="no-padding"; 
	cellTwo.innerHTML='<table cellpadding="3" cellspacing="0"  class="no-margin table table-bordered">'+
	'<tr>'+
	'<td><a data-toggle="modal" href="#myModal2"  style="color:#0000CC; text-decoration:underline;" onclick="call_subtaskdetails('+i+')">Description</a><textarea name="event_decription[]" id="event_decription_'+i+'" style="display:none;"></textarea></td>'+
	'<td><label><input type="checkbox" name="e_icampus['+i+']" value="1"> In </label></td>'+
	'<td><select name="e_ilocation[]" id="e_ilocation_'+i+'"   class="form-control" ><option value="">--Location--</option> '+document.getElementById('event_location_list').value+'</select></td>'+
	'<td><label><input type="checkbox" name="e_ocampus['+i+']" value="1"> Out </label></td>'+
	'<td><input name="e_olocation[]" id="e_olocation_'+i+'" type="text"  class="form-control" /></td>'+
	'<td><label><input type="checkbox" name="e_task['+i+']" value="1"> Create Task </label></td>'+
	'<td id="towner_con_'+i+'"><select name="e_towner[]" id="e_towner_'+i+'"   style="width:180px;" class="form-control" ><option value="">--Task Owner--</option> </select></td>'+
	'</tr>'+
	'</table>';



}
/////////////////////Remove Row////////////////////////////
function ex_subject_removeRow()
{
  var tbl = document.getElementById('ex_mySampleTable');
  var lastRow = tbl.rows.length;
  if (lastRow > 1)
  {
	var r=confirm("Confirm to remove last row!");
	if (r==true)
	tbl.deleteRow(lastRow - 1);
 }
}

function getStaffList(i){
	var dept_list=$("#dept_type_"+i).val();
	if(dept_list.length>0){	
		$('#towner_con_'+i).html('<select name="e_towner[]" id="e_towner_'+i+'"   class="form-control"  style="width:180px;"><option value="">--Task Owner--</option> </select>');

		$.ajax({
				url: 'tv_aevent_more.php?flag=2',
				type: 'POST',
				data: {
						dept: dept_list 
				},
				success: function (response_text) {
						var obj = JSON.parse(response_text);
						var staff_list='';
						if (obj[0] == 1) {
									staff_list=obj[1];  
						} 
						$('#towner_con_'+i).html('<select name="e_towner[]" id="e_towner_'+i+'"   class="form-control" style="width:180px;" ><option value="">--Task Owner--</option> '+staff_list+'</select>');
				}
		});
	}
	else{
		$('#towner_con_'+i).html('<select name="e_towner[]" id="e_towner_'+i+'"   class="form-control"  style="width:180px;"><option value="">--Task Owner--</option> </select>');
	}
}