(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.owl = {
    attach: function (context, settings) {

      let isRtl = false;
      if (jQuery("body").hasClass("dir-rtl")) {
        isRtl = true;
      }

          if ($(".view-id-articles.view-display-id-block_1 .view-content .views-row").length > '1') {
            $(".view-id-articles.view-display-id-block_1 .view-content").owlCarousel({
              rtl: isRtl,
              autoplay:false,
              loop:false,
              nav: true,
              dots: false,
              navRewind: false,
              responsive : {
                0 : {
                  items: 1,
                  slideBy: 1,
                  margin:20,
                },
                769 : {
                  items: 2,
                  slideBy: 2,
                  margin:30,
                },
                1025 :{
                  items: 4,
                  slideBy: 4,
                  margin:55,
                }
              }
            });
          }


     }
  };

})(jQuery, Drupal);

