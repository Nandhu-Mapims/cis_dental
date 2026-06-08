function initKeypad(kid,poption,k_listener){
var myElement = document.querySelector(kid);
if(poption=='bottom')
{
  var postion_y = $(kid).offset().top+$(kid).outerHeight();
  var postion_x = $(kid).offset().left;
}
else {
  var postion_y = ($(kid).offset().top-390);
  var postion_x = $(kid).offset().left;
}

var el_id=myElement.id+"_kpad"+Math.floor((Math.random() * 100) + 1);
var el_id1="s_"+el_id;
var pass_pad="<div id='"+el_id+"' style=' left:" + postion_x  +"px; top:" + postion_y + "px;' class='number-pad'><div class='pass-pad'><div class='pass-num-pad'><div class='pass-col4'> <div class='pass-num clear "+el_id1+"''> <div class='pass-txt'> C </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 0 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"  go'> <div class='pass-txt'> Done </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 1 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 2 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 3 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 4 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 5 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 6 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 7 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 8 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 9 </div> </div> </div></div></div></div>";
$('body').append(pass_pad);
$(kid).on('focus', function (e) { $("#"+el_id).css("display","block"); });
$("."+el_id1).click(function () {
    var num = $(this);
    var text = $.trim(num.find(".pass-txt").clone().children().remove().end().text());
    var pinNumber = $(kid);
    if(text=="C")
      $(pinNumber).val("");
    else if(text=="Done")
      	$("#"+el_id).css("display","none");
    else if(pinNumber.val().length<4)
      $(pinNumber).val(pinNumber.val() + text);
      if(k_listener==1)
      passCheck();
});
}


function initKeypadUnlimit(kid,poption,k_listener){
var myElement = document.querySelector(kid);
if(poption=='bottom')
{
  var postion_y = $(kid).offset().top+$(kid).outerHeight();
  var postion_x = $(kid).offset().left;
}
else if(poption=='center'){
  var postion_y = ($(kid).offset().top-190);
  var postion_x = ($(kid).offset().left+250);
}
else if(poption=='top') {
  var postion_y = ($(kid).offset().top-390);
  var postion_x = $(kid).offset().left;
}
else {
  var postion_y = 65;
  var postion_x = 370;
}

var el_id=myElement.id+"_kpad"+Math.floor((Math.random() * 100) + 1);
var el_id1="s_"+el_id;
var pass_pad="<div id='pass-modal-"+el_id+"' class='pass-modal'></div><div id='"+el_id+"' style=' left:" + postion_x  +"px; top:" + postion_y + "px;' class='number-pad'><div class='pass-pad'><div class='pass-num-pad'><div class='pass-col4'> <div class='pass-num clear "+el_id1+"''> <div class='pass-txt'> C </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 0 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"  go'> <div class='pass-txt'> Done </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 1 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 2 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 3 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 4 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 5 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 6 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 7 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 8 </div> </div> </div><div class='pass-col4'> <div class='pass-num "+el_id1+"'> <div class='pass-txt'> 9 </div> </div> </div></div></div></div>";
 


$('body').append(pass_pad);
$(kid).on('focus', function (e) { $("#"+el_id).css("display","block"); $("#pass-modal-"+el_id).css("display","block"); $(kid).css("z-index", "3000"); });
$("#pass-modal-"+el_id).on('click', function (e) { $("#"+el_id).css("display","none"); $("#pass-modal-"+el_id).css("display","none"); });
$("."+el_id1).click(function () {
    var num = $(this);
    var text = $.trim(num.find(".pass-txt").clone().children().remove().end().text());
    var pinNumber = $(kid);
    if(text=="C")
      $(pinNumber).val("");
    else if(text=="Done")
    {
        $("#"+el_id).css("display","none");
        $("#pass-modal-"+el_id).css("display","none");
         $(kid).css("z-index", "1");
        if(k_listener==1)
        callProductValidate();
    }
    else
      $(pinNumber).val(pinNumber.val() + text);
      
});
}
