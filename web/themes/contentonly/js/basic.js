(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.my_custom_basic = {
    attach: function (context, settings) {



    // Form.
    var form = $('form')
    var navbar = $('header')
    form.find(':input').on('invalid', function (event) {
      var input = $(this);
      var first = form.find(':invalid').first();
      if (input[0] === first[0]) {
        var navbarHeight = navbar.height() + 50;
        var elementOffset = input.offset().top - navbarHeight;
        var pageOffset = window.pageYOffset - navbarHeight;
        if (elementOffset > pageOffset && elementOffset < pageOffset + window.innerHeight) {
          return true;
        }
        $('html,body').scrollTop(elementOffset)
      }
    });


      /**** hamburger  **********/

      $("body").addClass("close-menu");
      $("#menu-toggle").unbind('click').bind('click', function (e) {
        if ($("body").hasClass("open-menu")){
          $("body").removeClass("open-menu");
          $("body").addClass("close-menu");
        }
        else {
          $("body").addClass("open-menu");
          $("body").removeClass("close-menu");
        }
      });

      $(".layout-center").unbind('click').bind('click', function (e) {
          $("body").removeClass("open-menu");
          $("body").addClass("close-menu");

      });
    
      $("body").unbind('click').bind('click', function (e) {
        if(!$(e.target).closest($(".menu-wrapper")).length) {
          if(!$(e.target).closest($("#menu-toggle")).length) {
            $("body").removeClass( "open-menu" );
            $("body").addClass( "close-menu" );
          }
        }
      });
 

      /********  link active   ***********/

     var path = window.location.href; 
     $('a').each(function() {
      if (this.href === path) {
       $(this).addClass('active');
      }
     });



        /********  scroll ********/

        var scroll_pos = 0;
        $(document).scroll(function(e) {
            scroll_pos = $(this).scrollTop();
            if(scroll_pos > 0) {
              $("body").addClass('scroll');
              $("body").removeClass('not-scroll');
            }
            else {
              $("body").removeClass('scroll');
              $("body").addClass('not-scroll');
            }
        });

        var screenTop = $(document).scrollTop();
        if (screenTop > 0){
              $("body").addClass('scroll');
        } else{
              $("body").addClass('not-scroll');
        }


/*** input & textarea  */

$("input").on("focus",function(){
  $(this).parent().addClass("focus");
});

$("input").each(function(){
  if($(this).val() == ''){
    $(this).parent().removeClass("focus");
  }
  else{
    $(this).parent().addClass("focus");
  }
});

$("input").blur(function(){
  if($(this).val() == ''){
    $(this).parent().removeClass("focus");
  }
  else{
    $(this).parent().addClass("focus");
  }
});


$("textarea").on("focus",function(){
  $(this).parent().parent().addClass("focus");
});

$("textarea").each(function(){
  if($(this).val() == ''){
    $(this).parent().parent().removeClass("focus");
  }
  else{
    $(this).parent().parent().addClass("focus");
  }
});

$("textarea").blur(function(){
  if($(this).val() == ''){
    $(this).parent().parent().removeClass("focus");
  }
  else{
    $(this).parent().parent().addClass("focus");
  }
});



     }
  };

})(jQuery, Drupal);

document.addEventListener("DOMContentLoaded", function () {
  let elements = document.getElementsByTagName("INPUT");

  for (let i = 0; i < elements.length; i++) {
    elements[i].oninvalid = function (e) {
      e.target.setCustomValidity("");
      if (!e.target.validity.valid) {
        let message = Drupal.t('Please fill out this field');
        e.target.setCustomValidity(message);
        jQuery(this).parent().addClass("ERROR");
      }

      if (e.target.validity.typeMismatch) {
        let message = Drupal.t('Please fill out a valid email');
        jQuery(this).parent().addClass("ERROR");
        e.target.setCustomValidity(message);
      }
    };

    elements[i].oninput = function (e) {
      e.target.setCustomValidity("");
    };
  }
});