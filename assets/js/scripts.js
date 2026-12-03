;(function ($) {

    'use strict';

    $('a[href=\\#]').on('click', function (e) {
        e.preventDefault();
    })

    var RadiusHotel = {

        _init: function () {

            var offCanvas = {
                menuBar: $('.trigger-off-canvas'),
                drawer: $('.radiushotel-offcanvas-drawer'),
                drawerClass: '.radiushotel-offcanvas-drawer',
                menuDropdown: $('.dropdown-menu.depth_0'),
            };


            RadiusHotel.readyFunctionality();
            RadiusHotel.magnificPopup();
            RadiusHotel.headerSticky();
            RadiusHotel.menuDrawerOpen(offCanvas);
            RadiusHotel.offcanvasMenuToggle(offCanvas);
            RadiusHotel.headerSearchOpen();
            RadiusHotel.backToTop();
            // RadiusHotel.counterUp();
            // RadiusHotel.pricingTab();
            // RadiusHotel.parallaxMouse();
            RadiusHotel.preLoader();
            // RadiusHotel.ProgressBar();
            RadiusHotel.menuOffset();
            RadiusHotel.AjaxSearch();
            RadiusHotel.wow();
            //RadiusHotel.hasAnimation();
            RadiusHotel.masonary();
            RadiusHotel.documentReady();
            RadiusHotel.circleMouseEffect();
        },


        circleMouseEffect: function () {

            var $cursor = $(".radiushotel-mouse-cursor");

            if (!$cursor.length) return;

            var mouseX = 0,
                mouseY = 0;

            // Move the cursor smoothly
            const moveCursor = () => {
                $cursor.css('transform', `translate(${mouseX}px, ${mouseY}px)`);
                requestAnimationFrame(moveCursor);
            };
            moveCursor();

            // Update mouse position on move
            $(document).on('mousemove', e => {
                mouseX = e.clientX;
                mouseY = e.clientY;
                $cursor.addClass('visible');
            }).on('mouseleave', () => {
                $cursor.removeClass('visible');
            });

            var interactiveElements = 'a, .radiushotel-cursor, button, input[type="button"], input[type="reset"], input[type="submit"]';

            $('body').on('mouseenter mouseleave', interactiveElements, function (e) {
                $cursor.toggleClass('hovered', e.type === 'mouseenter');
            });
        },

        documentReady: function () {
            // $('.menu-icon-wrapper .radiushotel-button').prev().addClass('nav-button-prev');

            $('.radiushotel-navigation ul li.mega-menu > ul.dropdown-menu').each(function () {
                var liCount = $(this).children('li').length;
                $(this).addClass('columns-' + liCount);
            });
        },

        masonary: function () {
            if (typeof $.fn.masonry === 'function') {
                var masonryGrid = $('.radiushotel-masonry-grid').masonry({
                    itemSelector: '.masonry-item',
                    columnWidth: '.masonry-item',
                    percentPosition: true
                });

                // Trigger layout after images load
                masonryGrid.imagesLoaded().progress(function () {
                    masonryGrid.masonry('layout');
                });
            }
        },
        headerSticky: function () {

            if ($('body').hasClass('has-sticky-header')) {

                var stickyPlaceHolder = $("#radiushotel-sticky-placeholder");
                var mainMenu = $(".main-header-section");
                var menuParent = mainMenu.closest('.site-header');
                var menuHeight = mainMenu.outerHeight() || 0;
                var headerTopbar = $('.radiushotel-topbar').outerHeight() || 0;
                var targrtScroll = headerTopbar + menuHeight;

                if ($('body').hasClass('radiushotel-header-2')) {
                    targrtScroll = $(window).height() - menuHeight;
                }

                // Main Menu
                if ($(window).scrollTop() > targrtScroll) {
                    menuParent.addClass('radiushotel-sticky');
                    stickyPlaceHolder.height(menuHeight);
                } else {
                    menuParent.removeClass('radiushotel-sticky');
                    stickyPlaceHolder.height(0);
                }

                //Mobile Menu
                var mobileMenu = $("#meanmenu");
                var mobileTopHeight = $('#mobile-menu-sticky-placeholder');

                if ($(window).scrollTop() > mobileMenu.outerHeight() + headerTopbar) {
                    mobileMenu.addClass('radiushotel-sticky');
                    mobileTopHeight.height(mobileMenu.outerHeight());
                } else {
                    mobileMenu.removeClass('radiushotel-sticky');
                    mobileTopHeight.height(0);
                }
            }
        },


        magnificPopup: function () {
            var yPopup = $(".radiushotel-popup-video");

            if (yPopup.length) {
                yPopup.magnificPopup({
                    disableOn: 700,
                    type: 'iframe',
                    mainClass: 'mfp-fade',
                    removalDelay: 160,
                    preloader: false,
                    fixedContentPos: false
                });
            }
        },


        wow: function () {
            var wow = new WOW({
                boxClass: 'wow',
                animateClass: 'animated',
                offset: 0,
                mobile: false,
                live: true,
                scrollContainer: null,
            });
            wow.init();
        },

        // Ajax search 1
        AjaxSearch: function () {
            if ($(".radiushotel-hero-section-search").length) {
                $(".radiushotel-hero-section-search").focusin(function () {
                    $('body').addClass('radiushotel-search-active');
                    $(this).css('z-index', '100')
                });
                $(".radiushotel-hero-section-search").focusout(function () {
                    $('body').removeClass('radiushotel-search-active');
                    $(this).attr('style', '')
                });
            }
            //nice-select
            if ($(".radiushotel-search-box-form").length) {
                $('select').niceSelect();
            }
            // Search ajax
            if ($("#radiushotel_datafetch").length) {
                $('#searchInput').on('keyup', function () {
                    fetchResults();
                });
                $(document).on('radiushotel_search_input_change', function () {
                    fetchResults();
                    $('#searchInput').focus();
                });

                function fetchResults() {
                    var keyword = $('#searchInput').val();
                    var meta = $('#categories').val();
                    var searchkey = $('.radiushotel-addon-search .keyword a').val();
                    var searchTerm = $('#searchInput').val();
                    $('#cleanText').on('click', function () {
                        $('#searchInput').val('');
                        $('.radiushotel-search-box-container').removeClass('radiushotel-search-container');
                    });
                    if (searchTerm.length > 0) {
                        $('.radiushotel-search-box-container').addClass('radiushotel-search-container');

                    } else {
                        $('.radiushotel-search-box-container').removeClass('radiushotel-search-container');
                    }

                    if (keyword.length < 3) {
                        $('#radiushotel_datafetch').html("<span class='letters'>Minimum 3 Latters</span>");
                        return;
                    }
                    $.ajax({
                        url: radiushotelObj.ajaxURL,
                        type: 'post',
                        data: {
                            action: 'radiushotel_data_fetch',
                            security: radiushotelObj.radiushotelNonce,
                            keyword: keyword,
                            meta: meta,
                            searchkey: searchkey,
                        },
                        success: function (data) {
                            $('#radiushotel_datafetch').html(data);
                        }
                    });
                }

                //Search Keyword
                $(".radiushotel-addon-search .keyword").on("click", function () {
                    var keyword = $(this).text();
                    $('.radiushotel-input-wrap #searchInput').val(keyword);
                    $(document).trigger('radiushotel_search_input_change');
                });

            }

            $('form.radiushotel-search-box-form').on('submit', function (e) {
                e.preventDefault();
                var $form = $(this);
                var catLink = $form.find('select[name=categories]').val();
                var searchValue = $form.find('input.search-box-input').val();
                if (catLink) {
                    var newUrl = new URL(catLink);
                    if (searchValue) {
                        newUrl.searchParams.set('s', searchValue);
                    }
                    window.location = newUrl.toString();
                } else {
                    if (searchValue) {
                        $form[0].submit();
                    }
                }
            })
        },

        menuOffset: function () {
            var $dropDownMenu = $('.dropdown-menu > li');
            if ($dropDownMenu.length) {
                setTimeout(function () {
                    $dropDownMenu.each(function () {
                        var $this = $(this),
                            $win = $(window);

                        if ($this.offset().left + ($this.width() + 30) > $win.width() + $win.scrollLeft() - $this.width()) {
                            $this.addClass("dropdown-inverse");
                        } else if ($this.offset().left < ($this.width() + 30)) {
                            $this.addClass("dropdown-inverse-left");
                        } else {
                            $this.removeClass("dropdown-inverse");
                        }
                    });
                }, 500);

            }
        },

        readyFunctionality: function () {
            const siteHeader = $('.site-header');
            const adminBar = $('#wpadminbar');
            const paddingTop = siteHeader.height() + 30 + adminBar.height();

            const headerHeight = $('.site-header').outerHeight();
            const topbarHeight = $('.radiushotel-topbar').outerHeight() || 0;

            // Set CSS variables on the body
            $('body').css({
                '--header-height': `${headerHeight}px`,
                '--topbar-height': `${topbarHeight}px`
            });
            $('.has-trheader .radiushotel-breadcrumb-wrapper').css({'paddingTop': paddingTop + 'px', 'opacity': 1})
            $('.has-trheader.no-banner .content-area').css({'paddingTop': (paddingTop + 20) + 'px', 'opacity': 1})
        },

        menuDrawerOpen: function (offCanvas) {
            offCanvas.menuBar.on('click', e => {
                e.preventDefault();
                offCanvas.menuBar.toggleClass('is-open')
                offCanvas.drawer.toggleClass('is-open');
                e.stopPropagation()
            });

            $(document).on('click', e => {
                if (!$(e.target).closest(offCanvas.drawerClass).length) {
                    offCanvas.drawer.removeClass('is-open');
                    offCanvas.menuBar.removeClass('is-open')
                }
            });
        },

        offcanvasMenuToggle: function (offCanvas) {
            offCanvas.drawer.each(function () {
                const caret = $(this).find('.caret');
                caret.on('click', function (e) {
                    e.preventDefault();
                    $(this).closest('li').toggleClass('is-open');
                    $(this).closest('a').next().slideToggle(300);
                })
            })
        },

        headerSearchOpen: function () {
            const $headerSearch = $('#radiushotel-header-search');
            const $openButton = $('a[href="#header-search"]');
            const $closeButton = $headerSearch.find('button.close');

            // Open the search popup
            $openButton.on("click", function (event) {
                event.preventDefault();
                event.stopPropagation();
                $headerSearch.addClass("open");

                setTimeout(function () {
                    $headerSearch.find('input[type="search"]').focus();
                }, 500)
            });

            // Close the search popup on close button click
            $closeButton.on("click", function (event) {
                event.preventDefault();
                $headerSearch.removeClass("open");
            });

            // Close the search popup when clicking outside
            $('body').on('click', function (event) {
                if (
                    $headerSearch.hasClass('open') &&
                    !$(event.target).closest($headerSearch).length &&
                    !$(event.target).is($openButton)
                ) {
                    $headerSearch.removeClass("open");
                }
            });
        }
        ,

        backToTop: function () {
            /* Scroll to top */
            $('.scrollToTop').on('click', function () {
                $('html, body').animate({scrollTop: 0}, 800);
                return false;
            });
        },

        /* windrow back to top scroll */
        backTopTopScroll: function () {
            if ($(window).scrollTop() > 100) {
                $('.scrollToTop').addClass('show');
            } else {
                $('.scrollToTop').removeClass('show');
            }
        },


        /* preloader */
        preLoader: function () {
            $('#preloader').fadeOut('slow', function () {
                $(this).remove();
            });
        },

        // with skill bar
        ProgressBar: function () {
            let counter = true;
            $(".counter-appear").appear();
            $(".counter-appear").on("appear", function () {
                if (counter) {
                    // with skill bar
                    $(".skill-per").each(function () {
                        let $this = $(this);
                        let per = $this.attr("data-per");
                        $this.css("width", per + "%");
                        $({animatedValue: 0}).animate(
                            {animatedValue: per},
                            {
                                duration: 500,
                                step: function () {
                                    $this.attr("data-per", Math.floor(this.animatedValue) + "%");
                                },
                                complete: function () {
                                    $this.attr("data-per", Math.floor(this.animatedValue) + "%");
                                },
                            }
                        );
                    });
                    counter = false;
                }
            });
        },

        /* windrow scroll animation */
        hasAnimation: function () {
            if (!!window.IntersectionObserver) {
                let observer = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add("active-animation");
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    rootMargin: "0px 0px -100px 0px"
                });
                document.querySelectorAll('.has-animation').forEach(block => {
                    observer.observe(block)
                });
            } else {
                document.querySelectorAll('.has-animation').forEach(block => {
                    block.classList.remove('has-animation')
                });
            }
        },

    };

    $(document).ready(function (e) {
        RadiusHotel._init();
    });

    $(document).on('load', () => {
        RadiusHotel.menuOffset();
    })

    $(window).on('scroll', (event) => {
        RadiusHotel.headerSticky(event);
        RadiusHotel.backTopTopScroll(event);
    });

    $(window).on('resize', () => {
        RadiusHotel.menuOffset();
    });

    $(window).on('elementor/frontend/init', () => {
        if (elementorFrontend.isEditMode()) {
            //For all widgets
            elementorFrontend.hooks.addAction('frontend/element_ready/widget', () => {
                RadiusHotel._init();
            });

        }
    });

    window.RadiusHotel = RadiusHotel;

})(jQuery);
