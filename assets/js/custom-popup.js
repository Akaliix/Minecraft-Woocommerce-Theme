/**
 * Custom Popup for Add to Cart - Minecraft Theme
 */

jQuery(document).ready(function($) {
    
    // Initialize click handlers for custom functionality
    function initializeClickHandlers() {
        // Copy functionality for ZURNACRAFT.NET header
        $('.hero-paper[aria-label="KOPYALA"]').on('click', function(e) {
            e.preventDefault();
            copyToClipboard('zurnacraft.net');
        });
        
        // Copy functionality for server card
        $('.server-card').on('click', function(e) {
            e.preventDefault();
            copyToClipboard('zurnacraft.net');
        });
        
        // Discord link functionality
        $('.stats-card').on('click', function(e) {
            e.preventDefault();
            window.open('https://discord.gg/zurnacraft', '_blank');
        });
        
        // How to Join redirect
        $('.guide-card').on('click', function(e) {
            e.preventDefault();
            window.open('https://www.youtube.com/watch?v=lczZbfGO5nI', '_blank');
        });
        
        // Statistics card - redirect to self (current page)
        $('.stats-card-2').on('click', function(e) {
            e.preventDefault();
            window.location.href = window.location.href;
        });
    }
    
    // Copy to clipboard function
    function copyToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            // Use modern clipboard API
            navigator.clipboard.writeText(text).then(function() {
                showCopyNotification('Copied: ' + text);
            }).catch(function(err) {
                console.error('Failed to copy: ', err);
                fallbackCopy(text);
            });
        } else {
            // Fallback for older browsers
            fallbackCopy(text);
        }
    }
    
    // Fallback copy method
    function fallbackCopy(text) {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.position = 'fixed';
        textArea.style.left = '-999999px';
        textArea.style.top = '-999999px';
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        
        try {
            const successful = document.execCommand('copy');
            if (successful) {
                showCopyNotification('Copied: ' + text);
            } else {
                showCopyNotification('Copy failed');
            }
        } catch (err) {
            console.error('Fallback copy failed: ', err);
            showCopyNotification('Copy not supported');
        }
        
        document.body.removeChild(textArea);
    }
    
    // Show copy notification popup
    function showCopyNotification(message) {
        // Remove existing notification if any
        $('.copy-notification').remove();
        
        // Create notification element
        const notification = $('<div class="copy-notification">' + message + '</div>');
        
        // Add to body
        $('body').append(notification);
        
        // Show with animation
        setTimeout(function() {
            notification.addClass('show');
        }, 10);
        
        // Hide after 2 seconds
        setTimeout(function() {
            notification.removeClass('show');
            setTimeout(function() {
                notification.remove();
            }, 300);
        }, 2000);
    }
    
    // Initialize click handlers for custom functionality (always run this)
    initializeClickHandlers();
    
    // Check if minecraft_ajax exists (only needed for cart functionality)
    if (typeof minecraft_ajax === 'undefined') {
        console.log('minecraft_ajax not defined, cart popup functionality may not work, but copy/redirect functionality will work');
        return;
    }
    
    // Initialize cart count on page load
    initializeCartCount();
    
    // Initialize cart count from WooCommerce
    function initializeCartCount() {
        // Always get fresh cart count via AJAX to ensure accuracy
        $.ajax({
            url: minecraft_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'get_cart_count',
                nonce: minecraft_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    updateCartCount(response.data.count);
                }
            },
            error: function() {
                // Fallback: try to get count from existing WooCommerce data
                const existingCount = $('.cart-contents-count, #cart-count').first().text();
                if (existingCount) {
                    updateCartCount(existingCount);
                }
            }
        });
    }
    
    // Create popup HTML structure (only once)
    function createPopupStructure() {
        if ($('#minecraft-cart-popup').length === 0) {
            const popupHTML = `
                <div id="minecraft-cart-popup" class="minecraft-popup-overlay">
                    <div class="minecraft-popup-content">
                        <button class="minecraft-popup-close">&times;</button>
                        <div class="minecraft-popup-header">
                            <div class="success-icon-css"></div>
                            <h3>${minecraft_popup_i18n.added_to_cart}</h3>
                        </div>
                        <div class="minecraft-popup-body">
                            <div class="product-info">
                                <h4 class="product-name"></h4>
                                <p class="success-message"></p>
                            </div>
                            <div class="cart-summary">
                                <p class="cart-count"></p>
                                <p class="cart-total"></p>
                            </div>
                        </div>
                        <div class="minecraft-popup-footer">
                            <div class="popup-timer-container">
                                <div class="popup-timer-bar">
                                    <div class="popup-timer-progress"></div>
                                </div>
                                <p class="popup-timer-text">${minecraft_popup_i18n.window_closes.replace('%d', '<span class="timer-countdown">5</span>')}</p>
                            </div>
                            <div class="popup-buttons">
                                <button class="btn-continue-shopping">${minecraft_popup_i18n.continue_shopping}</button>
                                <a href="#" class="btn-view-cart">${minecraft_popup_i18n.view_cart}</a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            $('body').append(popupHTML);
        }
    }
    
    // Show popup with timer
    function showPopup(data) {
        const popup = $('#minecraft-cart-popup');
        
        // Clear existing timer
        clearPopupTimer(popup);
        
        // Update content
        popup.find('.product-name').text(data.product_name);
        popup.find('.success-message').text(data.message);
        popup.find('.cart-count').text(minecraft_popup_i18n.items_in_cart.replace('%d', data.cart_count));
        popup.find('.cart-total').html(minecraft_popup_i18n.total + ' ' + data.cart_total);
        popup.find('.btn-view-cart').attr('href', data.cart_url);
        
        // Reset and show popup
        resetTimer(popup);
        popup.fadeIn(300).find('.minecraft-popup-content').addClass('popup-enter');
        
        // Start timer after animation
        setTimeout(() => startTimer(popup), 600);
    }
    
    // Reset timer elements
    function resetTimer(popup) {
        popup.find('.timer-countdown').text('5');
        popup.find('.popup-timer-progress').css({'width': '100%', 'transition': 'none'});
        popup.find('.popup-timer-container').removeClass('active');
    }
    
    // Start countdown timer
    function startTimer(popup) {
        if (!popup.is(':visible')) return;
        
        popup.find('.popup-timer-container').addClass('active');
        popup.find('.popup-timer-progress').css('transition', 'width 1s linear');
        
        let timeLeft = 5;
        const countdownElement = popup.find('.timer-countdown');
        const progressBar = popup.find('.popup-timer-progress');
        
        // Set initial state
        countdownElement.text(timeLeft);
        progressBar.css('width', '100%');
        
        // Start the countdown after a small delay
        setTimeout(() => {
            const timer = setInterval(() => {
                timeLeft--;
                
                // Update both text and progress bar simultaneously
                countdownElement.text(timeLeft);
                progressBar.css('width', (timeLeft / 5) * 100 + '%');
                
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    popup.removeData('timer-id');
                    // Wait for progress bar to finish animation before closing
                    setTimeout(() => hidePopup(), 1000);
                }
            }, 1000);
            
            popup.data('timer-id', timer);
        }, 1000); // Wait 1 full second before starting countdown
    }
    
    // Clear popup timer
    function clearPopupTimer(popup) {
        const timerId = popup.data('timer-id');
        if (timerId) {
            clearInterval(timerId);
            popup.removeData('timer-id');
        }
    }
    
    // Hide popup
    function hidePopup() {
        const popup = $('#minecraft-cart-popup');
        clearPopupTimer(popup);
        popup.find('.popup-timer-container').removeClass('active');
        popup.find('.minecraft-popup-content').removeClass('popup-enter');
        popup.fadeOut(300);
    }
    
    // AJAX add to cart
    function addToCart(productId, button) {
        button.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> ' + minecraft_popup_i18n.adding);
        
        $.ajax({
            url: minecraft_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'minecraft_add_to_cart',
                product_id: productId,
                quantity: 1,
                nonce: minecraft_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    createPopupStructure();
                    showPopup(response.data);
                    updateCartCount(response.data.cart_count);
                } else {
                    alert(response.data.message || minecraft_popup_i18n.error_occurred);
                }
            },
            error: () => alert(minecraft_popup_i18n.server_error),
            complete: function() {
                button.prop('disabled', false).html('<i class="bi bi-cart-plus"></i> ' + minecraft_popup_i18n.add_to_cart);
            }
        });
    }
    
    // Update cart count
    function updateCartCount(count) {
        $('.cart-contents-count, #cart-count').text(count);
        // Update cart-count elements that are NOT inside the popup
        $('.cart-count').not('#minecraft-cart-popup .cart-count').text(count);
        if (typeof wc_add_to_cart_params !== 'undefined') {
            $(document.body).trigger('wc_fragment_refresh');
        }
    }
    
    // Event handlers
    $(document).on('click', '.custom-add-to-cart-btn', function(e) {
        e.preventDefault();
        addToCart($(this).data('product-id'), $(this));
    });
    
    $(document).on('click', '.add_to_cart_button:not(.custom-add-to-cart-btn)', function(e) {
        e.preventDefault();
        addToCart($(this).data('product_id'), $(this));
    });
    
    $(document).on('click', '.minecraft-popup-close, .btn-continue-shopping', function(e) {
        e.preventDefault();
        hidePopup();
    });
    
    $(document).on('click', '.minecraft-popup-overlay', function(e) {
        if (e.target === this) hidePopup();
    });
    
    $(document).on('keydown', function(e) {
        if (e.keyCode === 27) hidePopup(); // ESC key
    });
    
});