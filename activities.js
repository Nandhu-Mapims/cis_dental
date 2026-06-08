//////////////////////////Others Row Add//////////////////////////
function o_subject_addRow()
     {
          var tbl = document.getElementById('o_mySampleTable');
          var lastRow = tbl.rows.length;


          var iteration = lastRow;
          var row = tbl.insertRow(lastRow);
		  row.style.verticalAlign ='top';

     	 var i=iteration-1;
	var cellTwo = row.insertCell(0);
	cellTwo.innerHTML = iteration;

		  var cellTwo = row.insertCell(1);
	      var el = document.createElement('input');
		  el.type = 'text';
		  el.className = 'form-control';
          el.name = 'prize_name[]';
		  el.id = 'prize_name[]';
		  el.size = 20;
		  cellTwo.appendChild(el);




		  var cellTwo = row.insertCell(2);
	      var el = document.createElement('textarea');
		  el.type = 'text';
		  el.className = 'form-control';
          el.name = 'admission_number[]';
		  el.id = 'admission_number_'+i;
		  el.onkeyup=function () {call_student_name_check(i); };
		   cellTwo.appendChild(el);

		   var cellTwo = row.insertCell(3);
	      var el = document.createElement('textarea');
		  el.type = 'text';
		  el.className = 'form-control';
          el.name = 'name_list[]';
		  el.id = 'name_list_'+i;
      el.readOnly = true;
		   cellTwo.appendChild(el);
 }
 /////////////////////Academic Remove Row////////////////////////////
      function o_subject_removeRow()
     {

          // grab the element again!
          var tbl = document.getElementById('o_mySampleTable');
          // grab the length!
          var lastRow = tbl.rows.length;
          // delete the last row if there is more than one row!
		  	var r=confirm("Confirm to remove last row!");
			if (r==true)
			  {
          if (lastRow > 2) tbl.deleteRow(lastRow - 1);
			  }
     }// JavaScript Document
///////////////////////Participants//////////////////////////////////////

function call_student_name(i)
{
  var	admission_number_temp='admission_number_'+i;
  var	admission_number=document.getElementById(admission_number_temp).value;
if(admission_number )
{
$.ajax({
type:"GET",
url:"activities_more.php?id="+i+"&admission_number="+admission_number+"&flag=1",
cache:false,
success:function(rsponse)
  {
    var array_return = rsponse.split( "^" );
    var name_list='name_list_'+array_return[0]
    document.getElementById(name_list).value=array_return[1];
    document.getElementById('report_span').innerHTML=array_return[2];
  }
});
}
}





///////////////////////Participants Check//////////////////////////////////////

function call_student_name_check(i)
{
  var	admission_number_temp='admission_number_'+i;
  var	admission_number_check=document.getElementById('admission_number_e').value;
  var	admission_number=document.getElementById(admission_number_temp).value;
if(admission_number )
{
$.ajax({
type:"GET",
url:"activities_more.php?id="+i+"&admission_number_check="+admission_number_check+"&admission_number="+admission_number+"&flag=2",
cache:false,
success:function(rsponse)
  {
    var array_return = rsponse.split( "^" );
	  var name_list='name_list_'+array_return[0]
		document.getElementById(name_list).value=array_return[1];
		document.getElementById('report_span').innerHTML=array_return[2];
  }
});
}
}
