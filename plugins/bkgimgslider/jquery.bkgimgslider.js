/* ===========================================================
 * jquery-bkgimageslider.js v1.0
 * ===========================================================
 * Copyright 2015 Nico Martin.
 * http://www.vir2al.ch
 *
 * License: GPL v3
 *
 * ========================================================== */

(function($, window, document) {

    /*settings*/

    $.fn.bkgimageslider = function( options ) {
        var settings = $.extend({
            images      :   [],
            minWidth    :   719,
            fadeSpeed   :   800,
            fadeDelay   :   4000,
            nextContent :   'next',
            prevContent :   'prev',
            container   :   this
        }, options );

    /*action*/
      if($( document ).width()>settings.minWidth){
        setUp(settings);

        $( window ).resize(function() {
            setTimeout(function(){updateSize(settings);},500);
        });
        var intervalHandle = null;
        intervalHandle=window.setInterval(function(){
          var nextE = ($('ul#bkgimageslider li.active').nextOrFirst());
          gotoImg(nextE,settings);
        }, settings.fadeDelay);

        $('.bkgimageslider_pagination a.control_next').click(function(){
          var nextE = ($('ul#bkgimageslider li.active').nextOrFirst());
          gotoImg(nextE,settings);
          clearInterval(intervalHandle);
        });

        $('.bkgimageslider_pagination a.control_prev').click(function(){
          var prevE = ($('ul#bkgimageslider li.active').prevOrLast());
          gotoImg(prevE,settings);
          clearInterval(intervalHandle);
        });

      }
    };

    function gotoImg(new_img,settings){

      if(!$(new_img).hasClass('active')){

        var active_img = $('ul#bkgimageslider li.active');

        $(new_img).fadeIn(settings.fadeSpeed);
        $(new_img).addClass('active');

        $(active_img).fadeOut(settings.fadeSpeed);
        $(active_img).removeClass('active');

        $('.bkgimageslider_pagination .imgcount .curr').html($(new_img).attr('data-img-id'));

      }
    }

    function setUp(settings){
        $(settings.container).css('position','relative');
        $(settings.container).html('<div id="bkgimageslider_container"></div>');
        $('#bkgimageslider_container').append('<ul id="bkgimageslider"></ul>');
        var i=0;
        $.each(settings.images,function(index,value){
          i++;
          if(i==1){var theclass='active';}else{var theclass='';}
          if(i==1){var thedisplay='list-item';}else{var thedisplay='none';}
          $('ul#bkgimageslider').append('<li style="background-image:url(\''+value+'\');display:'+thedisplay+'" data-img-id="'+i+'" class="'+theclass+'"></li>');
        });
        updateSize(settings);

        $(settings.container).append('<div class="bkgimageslider_pagination"></div>');
        $('.bkgimageslider_pagination').append('<a class="control control_prev">'+settings.prevContent+'</a>');
        $('.bkgimageslider_pagination').append('<span class="imgcount"><span class="curr">1</span> / '+i+'</a>');
        $('.bkgimageslider_pagination').append('<a class="control control_next">'+settings.nextContent+'</a>');

    }

    function updateSize(settings){
      if($( document ).width()<settings.minWidth){

        $(settings.container).hide();

      }else{

        $(settings.container).show();
        var viewportHeight=$(window).height();
        $(settings.container).height(viewportHeight-20);

      }
    }

    function nextorfirst(selector){
        var next = this.next(selector);
        return (next.length) ? next : this.prevAll(selector).last();
    }

}( jQuery,window,document ));



/********************************************************************************
 * jQuery.nextOrFirst()
 *
 * PURPOSE:  Works like next(), except gets the first item from siblings if there is no "next" sibling to get.
 ********************************************************************************/
jQuery.fn.nextOrFirst = function(selector){
    var next = this.next(selector);
    return (next.length) ? next : this.prevAll(selector).last();
}

/********************************************************************************
 * jQuery.prevOrLast()
 * PURPOSE:
 * Works like prev(), except gets the last item from siblings if there is no "prev" sibling to get.
 ********************************************************************************/
jQuery.fn.prevOrLast = function(selector){
    var prev = this.prev(selector);
    return (prev.length) ? prev : this.nextAll(selector).last();
}






