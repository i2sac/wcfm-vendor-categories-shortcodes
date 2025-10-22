/**
 * Initialisation du carousel Swiper pour les catégories WCFM
 * 
 * @since 2.0.0
 */

(function($) {
    'use strict';

    // Attendre que le DOM soit chargé et que Swiper soit disponible
    $(document).ready(function() {
        
        // Vérifier si Swiper est disponible
        if (typeof Swiper === 'undefined') {
            console.error('Swiper n\'est pas chargé. Veuillez vérifier l\'inclusion de la bibliothèque.');
            return;
        }

        // Initialiser tous les carousels sur la page
        $('.wcfm-categories-carousel').each(function() {
            var $carousel = $(this);
            var carouselId = $carousel.attr('id');
            
            // Si pas d'ID, en générer un
            if (!carouselId) {
                carouselId = 'wcfm-carousel-' + Math.random().toString(36).substr(2, 9);
                $carousel.attr('id', carouselId);
            }

            // Récupérer le nombre de colonnes depuis l'attribut data-columns
            var columns = parseInt($carousel.attr('data-columns')) || 4;
            
            // Calculer les breakpoints en fonction du nombre de colonnes
            var slidesPerViewDesktop = columns;
            var slidesPerViewTablet = Math.min(columns, 3); // Max 3 sur tablette
            var slidesPerViewMobile = Math.min(columns, 2); // Max 2 sur petit écran

            // Configuration du carousel
            var swiperConfig = {
                // Navigation
                navigation: {
                    nextEl: '#' + carouselId + ' .swiper-button-next',
                    prevEl: '#' + carouselId + ' .swiper-button-prev',
                },
                
                // Pagination
                pagination: {
                    el: '#' + carouselId + ' .swiper-pagination',
                    clickable: true,
                    dynamicBullets: true,
                },
                
                // Responsive breakpoints
                breakpoints: {
                    // Mobile
                    320: {
                        slidesPerView: 1,
                        spaceBetween: 15,
                    },
                    // Petit écran
                    640: {
                        slidesPerView: slidesPerViewMobile,
                        spaceBetween: 20,
                    },
                    // Tablette
                    1024: {
                        slidesPerView: slidesPerViewTablet,
                        spaceBetween: 24,
                    },
                    // Desktop
                    1280: {
                        slidesPerView: slidesPerViewDesktop,
                        spaceBetween: 24,
                    },
                },
                
                // Autoplay (optionnel)
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
                
                // Loop - désactivé si pas assez de slides
                loop: false,
                
                // Keyboard
                keyboard: {
                    enabled: true,
                    onlyInViewport: true,
                },
                
                // Mousewheel
                mousewheel: {
                    forceToAxis: true,
                },
                
                // Effet de transition
                effect: 'slide',
                speed: 600,
                
                // Lazy loading des images
                lazy: {
                    loadPrevNext: true,
                    loadPrevNextAmount: 2,
                },
                
                // Centrer les slides
                centeredSlides: false,
                
                // Grab cursor
                grabCursor: true,
                
                // Watch overflow
                watchOverflow: true,
            };

            // Initialiser le carousel
            try {
                var swiper = new Swiper('#' + carouselId, swiperConfig);
                
                // Activer loop si assez de slides
                if (swiper.slides.length > slidesPerViewDesktop) {
                    swiper.params.loop = true;
                    swiper.update();
                }
                
                // Logger la création du carousel
                console.log('Carousel WCFM initialisé :', carouselId, 'avec', columns, 'colonnes');
                
                // Événements personnalisés (optionnel)
                swiper.on('slideChange', function() {
                    // Animation au changement de slide
                    var activeSlide = this.slides[this.activeIndex];
                    $(activeSlide).addClass('slide-active');
                    
                    // Retirer la classe des autres slides
                    this.slides.forEach(function(slide, index) {
                        if (index !== this.activeIndex) {
                            $(slide).removeClass('slide-active');
                        }
                    }.bind(this));
                });
                
            } catch (error) {
                console.error('Erreur lors de l\'initialisation du carousel:', error);
            }
        });
    });

})(jQuery);
