/**
 * Main JavaScript file for Recruitement Exam Theme
 *
 * @package Recruitement_Exam_Theme
 * @since 1.0.0
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        // Smooth scroll for anchor links
        $('a[href^="#"]').on('click', function(e) {
            var target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 100
                }, 1000);
            }
        });

        // Mobile menu toggle
        if ($('.nav-menu').length) {
            var $menu = $('.nav-menu');
            var $toggle = $('<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">Menu</button>');
            
            $('.main-navigation').prepend($toggle);
            
            $toggle.on('click', function() {
                $menu.toggleClass('menu-open');
                $(this).attr('aria-expanded', $menu.hasClass('menu-open'));
            });
        }

        // Fade in animation on scroll
        function fadeInOnScroll() {
            $('.fade-in').each(function() {
                var elementTop = $(this).offset().top;
                var elementBottom = elementTop + $(this).outerHeight();
                var viewportTop = $(window).scrollTop();
                var viewportBottom = viewportTop + $(window).height();

                if (elementBottom > viewportTop && elementTop < viewportBottom) {
                    $(this).addClass('visible');
                }
            });
        }

        $(window).on('scroll', fadeInOnScroll);
        fadeInOnScroll();

        // Language selector change
        $('.language-selector').on('change', function() {
            var lang = $(this).val();
            // Implement language switching logic here
            console.log('Language changed to:', lang);
        });

        // Play button functionality
        $('.play-button').on('click', function() {
            var videoUrl = $(this).data('video-url');
            if (videoUrl) {
                // Implement video player logic here
                console.log('Play video:', videoUrl);
            }
        });
    });

})(jQuery);

