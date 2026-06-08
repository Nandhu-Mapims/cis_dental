
function callSearchOption()
{
  var sopt=document.getElementsByName('search_by');
  if(sopt[0].checked==true){
    document.getElementById('rollno_search').style.display='block';
    document.getElementById('batch_search').style.display='none';
  }
  else{
    document.getElementById('rollno_search').style.display='none';
    document.getElementById('batch_search').style.display='block';
  }
}

function callstudentDetails()
{
  var sopt=document.getElementsByName('search_by');
  $('#sResult_pane').html('');
  $('#form_details_panel').html('');
  var flag=0, search_str='';
  if(sopt[0].checked==true){
  search_str=$("#search_input").val();
  flag=1;
  }
  else {
    search_str=$("#search_course").val();
    flag=2;
  }
  var remove_discontinued=0;
  if(document.getElementById('remove_discontinued').checked==true)
  remove_discontinued=1;
  var issue_date=$("#issue_date").val();
  if(flag>0 && search_str!='')
  {
   $('#sResult_pane').html('<img src="img/loading.gif" width="20" /> Loading...');
  $.ajax({
  type:"GET",
  url:"tc_generate_more.php?search_str="+search_str+"&issue_date="+issue_date+"&remove_discontinued="+remove_discontinued+"&flag="+flag,
  cache:false,
  success:function(rsponse)
    {
      rsponse_array=rsponse.split("^^^^^")
     $('#sResult_pane').html(rsponse_array[0]);
    $('#form_details_panel').html(rsponse_array[1]);

    }
  });
  }
}
function getStudent(sid)
{
  $(".btn_result").css("color","#000");
  var remove_discontinued=0;
  if(document.getElementById('remove_discontinued').checked==true)
  remove_discontinued=1;
  var issue_date=$("#issue_date").val();
  if(sid!='')
  {
   $("#st_"+sid).css("color","#7AB12C");
   $('#form_details_panel').html('<img src="img/loading.gif" width="20" /> Loading...');
  $.ajax({
  type:"GET",
  url:"tc_generate_more.php?sid="+sid+"&issue_date="+issue_date+"&remove_discontinued="+remove_discontinued+"&flag=3",
  cache:false,
  success:function(rsponse)
    {
      $('#form_details_panel').html(rsponse);
    }
  });
  }
}
