<script data-cfasync="false" src="https://cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js" ></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js" ></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" ></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/js/all.min.js"></script>


<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.js"></script>

<script id="ze-snippet" src="https://static.zdassets.com/ekr/snippet.js?key=263eac02-a53f-44c3-9d68-4845232bcf01" ></script>
<script>
//   // Function to initialize the chat window
//   function initializeChat() {
//     if (window.$zopim && $zopim.livechat) {
//       $zopim.livechat.window.show();
//     } else {
//       console.error("$zopim is not available");
//     }
//   }
 
//   // Wait for the page to fully load
//   window.addEventListener('load', function() {
//     // Set a timeout to delay the chat initialization by 2 minutes (120,000 milliseconds)
//     setTimeout(initializeChat, 2000);
//   });
  
    zE(function() {
        $zopim(function() {
          $zopim.livechat.setOnUnreadMsgs(unread);
     
          function unread(number) {
            if (number >= 1) {
              $zopim.livechat.window.show();
            }
          }
        });
      });
    // $('.referer').val(window.location.href);
 
    /* Force popup */
        zE(function() {
            zE.activate();
        });
    /* Force popup */
</script>
<script>
   function initAOS() {
      AOS.init({
        duration: 2500, // Animation duration
        easing: 'ease-in-out', // Smooth easing
        once: true, // Animation only happens once per scroll
        disable: 'mobile', // Optional: Disables AOS on mobile devices (optional)
      });
    }

    // Run initAOS when page loads
    window.addEventListener('load', initAOS);

    // Reinitialize AOS after scroll to avoid animation on page load
    window.addEventListener('scroll', function() {
      if (!document.body.classList.contains('aos-processed')) {
        initAOS();
      }
    });
</script>







    <!-- <script src="assets/js/lazysizes.min.js"></script> -->
<!-- <script>
    var isloading = true;

    function removeLoading() {
    if (isloading) {
    $("head").append(`
    
    
   

    



    
    `);

    $('.myLazy').each(function() {
    $(this).attr("src", $(this).attr('data-src'))
    })
    isloading = false
    }
    }
    $(document).mousemove(removeLoading)
    $(document).scroll(removeLoading)
    $(document).on("touchmove", removeLoading)
    setInterval(removeLoading, 5000);
    </script> -->
<script>
document.getElementById('form1').addEventListener('submit', function(e) {
var honeypot = document.getElementById('honeypot').value;
if (honeypot) {
e.preventDefault(); // Stop form submission
console.log('Bot detected');
// Optionally show a fake success message so bots don't keep spamming
}
});
</script>
<script>
document.getElementById('form2').addEventListener('submit', function(e) {
var honeypot = document.getElementById('honeypot2').value;
if (honeypot) {
e.preventDefault(); // Stop form submission
console.log('Bot detected');
// Optionally show a fake success message so bots don't keep spamming
}
});
</script>
<script>
document.getElementById('form3').addEventListener('submit', function(e) {
var honeypot = document.getElementById('honeypot3').value;
if (honeypot && honeypot.length > 0) {
e.preventDefault(); // Stop form submission
console.log('Bot detected');
// Optionally show a fake success message so bots don't keep spamming
}
});
</script>
<script>
  $(document).ready(function(){
    $('.slick-container').slick({
      slidesToShow: 3,
      slidesToScroll: 1,
      autoplay: true,
      autoplaySpeed: 2000,
      dots: true,
      arrows: true,
      responsive: [
        {
          breakpoint: 768,
          settings: {
            slidesToShow: 1
          }
        },
        {
          breakpoint: 1024,
          settings: {
            slidesToShow: 2
          }
        }
      ]
    });
  });
</script>
<script>


$(document).ready(function () {
    $('.logo_slider').slick({
        dots: false,
        arrows: true,
        infinite: true,
        speed: 1000,
        autoplay: true,
        slidesToShow: 4,
        slidesToScroll: 1,
        responsive: [
            {
                breakpoint: 1200, // Screen size below 1200px
                settings: {
                    slidesToShow: 4,  // 4 slides visible
                    slidesToScroll: 1,
                    infinite: true,
                    arrows:false,
                    dots: false
                }
            },
            {
                breakpoint: 1024, // Screen size below 1024px
                settings: {
                    slidesToShow: 3,  // 3 slides visible
                    slidesToScroll: 1,
                    infinite: true,
                    arrows: false,
                    dots: false,
                    
                }
            },
            {
                breakpoint: 991, // Screen size below 768px
                settings: {
                    slidesToShow: 2,  // 2 slides visible
                    arrows: false,
                    slidesToScroll: 1,
                    
                    
                }
            },
            {
                breakpoint: 768, // Screen size below 768px
                settings: {
                    slidesToShow: 2,  // 2 slides visible
                    arrows: false,
                    slidesToScroll: 1,
                    
                    
                }
            },
            {
                breakpoint: 480, // Screen size below 480px
                settings: {
                    slidesToShow: 1,  // 1 slide visible
                    arrows: false,
                    slidesToScroll: 1
                }
            }
        ]
    });
});



    $('.book_slider_new').slick({
        dots: false,
        arrows:false,
       infinite: true,
        speed: 7000,
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 0,
        cssEase: 'linear',
        responsive: [
            {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    infinite: true,
                    arrows:false,
                    dots: false
                }
            },
            
            {
                breakpoint: 991,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1
                }
            },
            {
                breakpoint: 600,
                settings: {
                    arrows: false,
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
            }
            // You can unslick at a given breakpoint now by adding:
            // settings: "unslick"
            // instead of a settings object
        ]
    });

    $('.mobile_sldier').slick({
        dots: false,
        arrows: false,
        infinite: true,
        speed: 300,
        slidesToShow: 1,
        slidesToScroll: 1,
        responsive: [
            {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    infinite: true,
                    dots: true
                }
            },
            {
                breakpoint: 600,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
            }
            // You can unslick at a given breakpoint now by adding:
            // settings: "unslick"
            // instead of a settings object
        ]
    });

    $(document).ready(function () {
        $('.project_slider').slick({
        dots: false,
        arrows:false,
        infinite: true,
        speed: 7000,
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 0,
        cssEase: 'linear',
            pauseOnHover: true, // Pause autoplay on hover
            responsive: [
                {
                    breakpoint: 768, 
                    settings: {
                        slidesToShow: 4
                    }
                },
                {
                    breakpoint: 1024, 
                    settings: {
                        slidesToShow: 4
                    }
                }
            ]
        });
    });


    jQuery('[data-fancybox]').fancybox({
        // Options will go here
        buttons: [
            'close'
        ],
        wheel: false,
        transitionEffect: "slide",
        // thumbs          : false,
        // hash            : false,
        loop: true,
        // keyboard        : true,
        toolbar: true,
        // animationEffect : false,
        // arrows          : true,
        clickContent: false
    });


    (function ($) {
        $.fn.countTo = function (options) {
            options = options || {};

            return $(this).each(function () {
                // set options for current element
                var settings = $.extend({}, $.fn.countTo.defaults, {
                    from: $(this).data('from'),
                    to: $(this).data('to'),
                    speed: $(this).data('speed'),
                    refreshInterval: $(this).data('refresh-interval'),
                    decimals: $(this).data('decimals')
                }, options);

                // how many times to update the value, and how much to increment the value on each update
                var loops = Math.ceil(settings.speed / settings.refreshInterval),
                    increment = (settings.to - settings.from) / loops;

                // references & variables that will change with each update
                var self = this,
                    $self = $(this),
                    loopCount = 0,
                    value = settings.from,
                    data = $self.data('countTo') || {};

                $self.data('countTo', data);

                // if an existing interval can be found, clear it first
                if (data.interval) {
                    clearInterval(data.interval);
                }
                data.interval = setInterval(updateTimer, settings.refreshInterval);

                // initialize the element with the starting value
                render(value);

                function updateTimer() {
                    value += increment;
                    loopCount++;

                    render(value);

                    if (typeof (settings.onUpdate) == 'function') {
                        settings.onUpdate.call(self, value);
                    }

                    if (loopCount >= loops) {
                        // remove the interval
                        $self.removeData('countTo');
                        clearInterval(data.interval);
                        value = settings.to;

                        if (typeof (settings.onComplete) == 'function') {
                            settings.onComplete.call(self, value);
                        }
                    }
                }

                function render(value) {
                    var formattedValue = settings.formatter.call(self, value, settings);
                    $self.html(formattedValue);
                }
            });
        };

        $.fn.countTo.defaults = {
            from: 0,               // the number the element should start at
            to: 0,                 // the number the element should end at
            speed: 1000,           // how long it should take to count between the target numbers
            refreshInterval: 100,  // how often the element should be updated
            decimals: 0,           // the number of decimal places to show
            formatter: formatter,  // handler for formatting the value before rendering
            onUpdate: null,        // callback method for every time the element is updated
            onComplete: null       // callback method for when the element finishes updating
        };

        function formatter(value, settings) {
            return value.toFixed(settings.decimals);
        }
    }(jQuery));

    jQuery(function ($) {
        // custom formatting example
        $('.count-number').data('countToOptions', {
            formatter: function (value, options) {
                return value.toFixed(options.decimals).replace(/\B(?=(?:\d{3})+(?!\d))/g, ',');
            }
        });

        // start all the timers
        $('.timer').each(count);

        function count(options) {
            var $this = $(this);
            options = $.extend({}, options || {}, $this.data('countToOptions') || {});
            $this.countTo(options);
        }
    });

</script>


<script>

    var rev = $('.rev_slider');
    rev.on('init', function (event, slick, currentSlide) {
        var
            cur = $(slick.$slides[slick.currentSlide]),
            next = cur.next(),
            prev = cur.prev();
        prev.addClass('slick-sprev');
        next.addClass('slick-snext');
        cur.removeClass('slick-snext').removeClass('slick-sprev');
        slick.$prev = prev;
        slick.$next = next;
    }).on('beforeChange', function (event, slick, currentSlide, nextSlide) {
        //console.log('beforeChange');
        var
            cur = $(slick.$slides[nextSlide]);
        //console.log(slick.$prev, slick.$next);
        slick.$prev.removeClass('slick-sprev');
        slick.$next.removeClass('slick-snext');
        next = cur.next(),
            prev = cur.prev();
        prev.prev();
        prev.next();
        prev.addClass('slick-sprev');
        next.addClass('slick-snext');
        slick.$prev = prev;
        slick.$next = next;
        cur.removeClass('slick-next').removeClass('slick-sprev');
    });

    rev.slick({
        speed: 1000,
        arrows: true,
        dots: false,
        focusOnSelect: true,
        prevArrow: '<button> prev</button>',
        nextArrow: '<button> next</button>',
        infinite: true,
        centerMode: true,
        slidesPerRow: 1,
        slidesToShow: 1,
        slidesToScroll: 1,
        centerPadding: '0',
        swipe: true,
        customPaging: function (slider, i) {
            return '';
        },
        /*infinite: false,*/
    });

</script>



<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/css/intlTelInput.css">
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/intlTelInput.min.js"></script>
<script>
  const inputs = document.querySelectorAll(".phone");
 
  inputs.forEach((input) => {
  const iti = window.intlTelInput(input, {
  initialCountry: "auto",
  geoIpLookup: callback => {
    fetch("https://ipapi.co/json")
      .then(res => res.json())
      .then(data => callback(data.country_code))
      .catch(() => callback("us"));
  },
    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/utils.js",
  });
 
  const errorMap = [
    "Invalid number",
    "Invalid country code",
    "Too short",
    "Too long",
    "Invalid number",
  ];
 
  const errorMsg = input.nextElementSibling;
 
  input.addEventListener('blur', () => {
    if (input.value.trim()) {
      if (iti.isValidNumber()) {
        errorMsg.textContent = "";
      } else {
        const errorCode = iti.getValidationError();
        errorMsg.textContent = errorMap[errorCode] || "Invalid number";
      }
    } else {
      errorMsg.textContent = "";
    }
  });
 
  input.addEventListener('input', () => {
    errorMsg.textContent = "";
  });
 
  // New: Remove alphabetic characters on keyup
  input.addEventListener('keyup', () => {
    // Allow digits, plus sign, spaces, parentheses, hyphens
    input.value = input.value.replace(/[^0-9+\-\s\(\)]/g, '');
  });
});
 
</script>






</body>


</html>