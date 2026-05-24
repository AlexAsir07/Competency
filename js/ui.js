

$(function(){
    /*$(".home").click(function(){
        $(".partner-content").hide();
        $(".parent-home").show();
    });
    $(".math").click(function(){
        $(".partner-content").hide();
        $(".parent-math").show();
    });
    $(".science").click(function(){
        $(".partner-content").hide();
        $(".parent-science").show();
    });*/
	
    var hideHomeDiv = false;
    $(".menu-content > ul > li").mouseenter(function(){
        var thisIndex = $(this).index();
        $('.message-content > div').hide().eq(thisIndex).show();
    });
    $(".subject").mouseenter(function(){
        $(".content-page").show();
    }).mouseleave(function(){
        setTimeout( function(){
            if( hideHomeDiv ){
                $(".content-page").show();
            }else{
                $(".content-page").hide();
            }
            hideHomeDiv = false;
        }, 100);
    });
    $(".content-page").mouseleave(function(){
        $(".content-page").hide();
    }).mouseenter(function(){
        hideHomeDiv = true;
        $(".content-page").show();
    });

});