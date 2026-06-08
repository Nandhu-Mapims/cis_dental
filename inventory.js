  function handleFileSelect(evt) {
var files = evt.target.files; // FileList object
   // Loop through the FileList and render image files as thumbnails.


    for (var i = 0, f; f = files[i]; i++) {

        
		document.getElementById('loading_span').innerHTML='<img src="img/loading.gif" width="25" /> Uploading please wait....';
     

      var reader = new FileReader();

      // Closure to capture the file information.
      reader.onload = (function(theFile) {
        return function(e) {
          // Render thumbnail. 
		document.getElementById('loading_span').innerHTML='<img src="img/loading.gif" width="25" /> Uploading please wait....';
		
		var fname = theFile.name; 
		fname=fname.substring(fname.lastIndexOf(".")+1).toLowerCase();  
    	if(fname=='jpg' || fname=='jpeg' || fname=='png' || fname=='gif' || fname=='mp3' || fname=='mp4' || fname=='m4a'){	
		var file_name="inventory_more.php?flag=2&ufilename="+escape(theFile.name);
		var data= e.target.result;
		var ajax = new XMLHttpRequest();
		ajax.open("POST",file_name,false);
		ajax.setRequestHeader('Content-Type', 'application/upload');
		ajax.send(data);
		var response_text=ajax.responseText; 
        if(response_text!=0)
        {
        	   var imgfile='<a href="http://www.sis.bmdjainschool.com/redirect.php?url='+encodeURIComponent('http://www.sis.bmdjainschool.com/files/inventory/'+response_text)+'" target="_blank">'+response_text+'</a><input type="hidden" name="file_name[]" value="'+response_text+'" />'; 
               addRow(imgfile,response_text);
        }
        else
        document.getElementById('loading_span').innerHTML='Please Try Again....';
        
        }
              document.getElementById('loading_span').innerHTML=''; 
        };
      })(f);
      // Read in the image file as a data URL.
      reader.readAsDataURL(f);
    }


  }

  


  	function addRow(imgfile,response_text)
     {


	      var tbl = document.getElementById('answer_sheet_list');
          var lastRow = tbl.rows.length;
          var iteration = lastRow;
          var row = tbl.insertRow(lastRow);
		  row.style.verticalAlign ='middle';
		  row.style.height ='30px'; 
		  

		  var cellTwo = row.insertCell(0);
		  cellTwo.innerHTML='<input type="text" class="form-control" name="an_order[]" autocomplete="off" value="'+iteration+'" />';
		  
		  var cellTwo = row.insertCell(1); 
		  cellTwo.innerHTML='<input type="text" class="form-control" name="an_title[]" autocomplete="off"  />'+imgfile; 
		    

		  var cellTwo = row.insertCell(2); 
		  cellTwo.innerHTML='<input type="button" class="btn btn-sm btn-danger" name="del[]" value="Del" onclick="removeRow(\''+response_text+'\')" />';


     }

	 function removeRow(fname)
     {
          var tbl = document.getElementById('answer_sheet_list');
		  var file_name=document.getElementsByName('file_name[]');
		  var an_order=document.getElementsByName('an_order[]');
		  var del=0,rval=1;
		  for(var i=0;i<file_name.length;i++)
		  {
		   if(del==0){
		   if(file_name[i].value==fname){tbl.deleteRow(i+1); del=1; rval--;}
			}
		  }
		   for(var i=0;i<an_order.length;i++)
		   an_order[i].value =(i+1);
     } 

     //////////////////////////Row Add//////////////////////////
	function call_add_rows()
	{
	          var tbl = document.getElementById('t_add_on');
	          var lastRow = tbl.rows.length;		 
			  
	          var iteration = lastRow;
			  var i = parseInt(iteration-1)
	          var row = tbl.insertRow(lastRow);
			  row.className='odd gradeX';
		      var cellTwo = row.insertCell(0); 
		       cellTwo.innerHTML =iteration;
			
			
			   var cellTwo = row.insertCell(1); 
		       cellTwo.innerHTML ='<input type="text" name="p_add_on[]" class="form-control"  autocomplete="off" />';

			   var cellTwo = row.insertCell(2); 
		       cellTwo.innerHTML ='<input type="checkbox" name="p_addon_m['+i+']" value="1"/>'; 
	 }

	 /**********************Warantee/Guarntee****************/
	 function callWGType(val)
	 {  
		if( val != "none")
		{
		    document.getElementById("WGType").style.display="block";
			document.getElementById("WGType1").style.display="block";
		}
		else
		{
		    document.getElementById("WGType").style.display="none";
			document.getElementById("WGType1").style.display="none";
		}
	  } 


	function setProNav(n)
	{
	    $("#progressbar li").removeClass("nactive");
	    for(var i=0;i<n;i++)
	    $("#pnav_"+i).addClass("nactive"); 
	}
	  
	  
	function autosize(){
	  var el = this;
	  setTimeout(function(){
	    el.style.cssText = 'height:auto; padding:10px;';
	    // for box-sizing other than "content-box" use:
	    // el.style.cssText = '-moz-box-sizing:content-box';
	    el.style.cssText = 'height:' + el.scrollHeight + 'px; padding:10px;';
	  },0);
	}

 
	 function callRefValidation()
	 {  
	 	var p_category=$('#p_category').val();
	 	var product_name=$('#product_name').val();
	 	var p_sub_name=$('#p_sub_name').val();
	 	var r_id=$('#p_code').val();
	 	var tabref=$('#tabref').val();
	 	$('#tab-container').html('');
	 	$('#tab-container').css('display','block');
	 	if(r_id && p_category && product_name && p_sub_name){ 
	 	$('#tab-container').html('<img src="img/loading.gif" width="25" /> Fetching please wait....');
			$.ajax({
				type:"GET",
				url:"inventory_more.php?id="+r_id+"&tabref="+tabref+"&flag=1",
				cache:false,
				success:function(responseText)
				{ 
					$('#tab-container').html(responseText);  
					$('#tabref').val('');
					document.getElementById('files').addEventListener('change', handleFileSelect, false);
					var textarea = document.querySelector('textarea');
					textarea.addEventListener('keydown', autosize);   
					textarea.addEventListener('focus', autosize);
					$('.a_date').datepicker("remove");
					$('.a_date').datepicker({format: "dd-mm-yyyy", autoclose: true });
					$('.subdate').datepicker("remove");
					$('.subdate').datepicker({format: "dd-mm-yyyy", autoclose: true });
				}
			}); 
	 	} 
	 	else
	 	{ 
	 	$('#tab-container').html('<p class="test-danger">Please select all fields....</p>');
	 	}

	 }


$('#product_name').multipleSelect({filter: true, single: true}); 
$('#p_sub_name').multipleSelect({filter: true, single: true}); 
$('#p_code').multipleSelect({filter: true, single: true}); 


function callProductList(PCate){
$("#product_name_id").html('<select class="form-control" name="product_name"  id="product_name" required  onchange="callSubProductList(this.value)"></select>');
$("#sub_product_name_id").html('<select class="form-control" name="p_sub_name"  id="p_sub_name" required ></select>');
$("#sub_product_no_id").html('<select class="form-control" name="p_code"  id="p_code" required ></select>');
if(PCate){  
	$.ajax({
		type:"GET",
		url:"inventory_more.php?id="+PCate+"&flag=3",
		cache:false,
		success:function(responseText)
		{ 
			$('#product_name_id').html(responseText);    
			$('#product_name').multipleSelect({filter: true, single: true}); 
			$('#p_sub_name').multipleSelect({filter: true, single: true}); 
			$('#p_code').multipleSelect({filter: true, single: true}); 
		}
	}); 
 } 
}

function callSubProductList(PSCate){ 
$("#sub_product_name_id").html('<select class="form-control" name="p_sub_name"  id="p_sub_name" required ></select>');
$("#sub_product_no_id").html('<select class="form-control" name="p_code"  id="p_code" required ></select>');
if(PSCate){  
	$.ajax({
		type:"GET",
		url:"inventory_more.php?id="+PSCate+"&flag=4",
		cache:false,
		success:function(responseText)
		{ 
			$('#sub_product_name_id').html(responseText);  
			$('#p_sub_name').multipleSelect({filter: true, single: true}); 
			$('#p_code').multipleSelect({filter: true, single: true});  
		}
	}); 
 } 
}

function callProductIdList(PSCate){ 
$("#sub_product_no_id").html('<select class="form-control" name="p_code"  id="p_code" required ></select>');
if(PSCate){  
	$.ajax({
		type:"GET",
		url:"inventory_more.php?id="+PSCate+"&flag=5",
		cache:false,
		success:function(responseText)
		{ 
			$('#sub_product_no_id').html(responseText);  
			$('#p_code').multipleSelect({filter: true, single: true});   
		}
	}); 
 } 
}


	 
	 function addMonths() { 
        var calcval='';
        var start_date=document.getElementById("p_date").value;
        var term=document.getElementById("p_warranty").value;
        var p_warranty_dt=document.getElementById("p_warranty_dt").value; 
        if(start_date && term)
        {
        var set_start = start_date.split('-');  
        
        var day = set_start[0];  
        var month = (set_start[1] - 1);
        var year = set_start[2];
        var datetime = new Date(year, month, day);
        var newmonth = (month + parseInt(term)); 
        
        var newdate = datetime.setMonth(newmonth);  
        newdate = new Date(newdate);   
        day = newdate.getDate();
        month = newdate.getMonth() + 1;
        year = newdate.getFullYear();
         
        calcval = (((day <= 9) ? "0" + day : day) + "-" + ((month <= 9) ? "0" + month : month) + "-" + year); 
        document.getElementById("p_warranty_dt").value= calcval;
        } 
    }


     function callAddSubrow()
     { 
	      var tbl = document.getElementById('t_subscription');
          var lastRow = tbl.rows.length;
          var iteration = lastRow;
          var row = tbl.insertRow(lastRow);
		  row.style.verticalAlign ='middle';
		  row.style.height ='30px';  

	      var cellTwo = row.insertCell(0); 
	      cellTwo.innerHTML =iteration; 

		  var cellTwo = row.insertCell(1);
		  cellTwo.innerHTML='<input type="text" name="ps_sub_from[]" class="form-control subdate"  autocomplete="off" />';
		     
		  var cellTwo = row.insertCell(2); 
		  cellTwo.innerHTML='<input type="text" name="ps_t_amount[]" class="form-control"  autocomplete="off" />';
		  
		  var cellTwo = row.insertCell(3); 
		  cellTwo.innerHTML='<select name="ps_b_currency[]" class="form-control"><option value="inr">INR</option><option value="usd">USD</option><option value="kwd">KWD</option></select>';
		  

		  var cellTwo = row.insertCell(4); 
		  cellTwo.innerHTML='<input type="text" name="ps_interval[]" class="form-control"  autocomplete="off" />';
		    
		  var cellTwo = row.insertCell(5); 
		  cellTwo.innerHTML='<select name="ps_interval_type[]" class="form-control"><option value="year">Year</option><option value="month">Month</option><option value="day">Day</option></select>';
		    
		  var cellTwo = row.insertCell(6); 

		  $('.subdate').datepicker("remove");
		  $('.subdate').datepicker({format: "dd-mm-yyyy", autoclose: true });
     }

 
 

	 function removeSubRow(fname)
     {
          var tbl = document.getElementById('t_subscription');
		  var file_name=document.getElementsByName('p_sdel_opt[]');  
		  var del=0;
		  for(var i=0;i<file_name.length;i++)
		  {
		   if(del==0){ 
		   if(file_name[i].value==fname){tbl.deleteRow(i+1); del=1; }
			}
		  }
		  var tbl = document.getElementById('t_subscription');
		  var lastRow = tbl.rows.length;

		   for(var i=1;i<lastRow;i++)
		   { 
		   		 tbl.rows[i].cells[0].innerHTML=i;
		   }
		    
     }

