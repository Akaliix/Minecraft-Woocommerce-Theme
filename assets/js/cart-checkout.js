/**
 * Minecraft Theme Cart & Checkout JavaScript
 */

jQuery(document).ready(function($) {
    
    // Prevent all form submissions on cart page to avoid page refresh
    $(document).on('submit', 'form[name="cart"]', function(e) {
        console.log('Form submit blocked');
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        return false;
    });
    
    // Prevent any form submission
    $(document).on('submit', '.woocommerce-cart-form', function(e) {
        console.log('WooCommerce cart form submit blocked');
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        return false;
    });
    
    // Prevent all form submissions universally on cart page, but NOT on checkout page
    $(document).on('submit', 'form', function(e) {
        if ($('body').hasClass('woocommerce-cart') && !$('body').hasClass('woocommerce-checkout')) {
            console.log('Universal form submit blocked on cart page');
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            return false;
        }
    });
    
    // Block any quantity input change that might trigger form submit
    $(document).on('change input', '.qty, .quantity input, input[name*="cart"]', function(e) {
        console.log('Input change blocked');
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        return false;
    });
    
    // Cart quantity controls
    $(document).on('click', '.qty-btn.minus', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        console.log('Minus button clicked');
        
        var $input = $(this).closest('.quantity-controls').find('.quantity input');
        var currentVal = parseInt($input.val());
        var cartKey = $(this).data('key');
        
        if (currentVal <= 1) {
            // Remove item if quantity is 1 or less
            updateCartItemAjax(cartKey, 0);
        } else {
            // Decrease quantity
            var newVal = currentVal - 1;
            $input.val(newVal);
            updateCartItemAjax(cartKey, newVal);
        }
        return false;
    });

    $(document).on('click', '.qty-btn.plus', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        console.log('Plus button clicked');
        
        var $input = $(this).closest('.quantity-controls').find('.quantity input');
        var currentVal = parseInt($input.val());
        var maxVal = $input.attr('max');
        var cartKey = $(this).data('key');
        
        if (!maxVal || currentVal < parseInt(maxVal)) {
            var newVal = currentVal + 1;
            $input.val(newVal);
            updateCartItemAjax(cartKey, newVal);
        }
        return false;
    });

    // Disable manual input changes on quantity field
    $(document).on('input change keypress', '.quantity input', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        return false;
    });

    // Make quantity input readonly
    $('.quantity input').attr('readonly', true);

    // Function to update cart item via AJAX (no page refresh)
    function updateCartItemAjax(cartKey, quantity) {
        var $cartItem = $('.cart-item[data-key="' + cartKey + '"]');
        
        // Add loading state
        $cartItem.addClass('updating');
        $('.qty-btn').prop('disabled', true);
        
        $.ajax({
            type: 'POST',
            url: wc_cart_params.ajax_url,
            data: {
                action: 'minecraft_update_cart_item',
                cart_key: cartKey,
                quantity: quantity,
                security: $('[name="woocommerce-cart-nonce"]').val()
            },
            success: function(response) {
                if (response.success) {
                    if (quantity === 0) {
                        // Remove item with animation
                        $cartItem.fadeOut(300, function() {
                            $(this).remove();
                            
                            // Check if cart is empty
                            if ($('.cart-item').length === 0) {
                                location.reload();
                            } else {
                                // Update cart totals and count
                                updateCartDisplay(response.data);
                            }
                        });
                    } else {
                        // Update cart display
                        updateCartDisplay(response.data);
                        
                        // Update item price if needed
                        if (response.data.item_total) {
                            $cartItem.find('.cart-item-price').html(response.data.item_total);
                        }
                    }
                } else {
                    console.log('Cart update failed:', response.data);
                    // Revert the input value on failure
                    location.reload();
                }
            },
            error: function(xhr, status, error) {
                console.log('AJAX error:', error);
                // Fallback to page refresh on error
                location.reload();
            },
            complete: function() {
                $cartItem.removeClass('updating');
                $('.qty-btn').prop('disabled', false);
            }
        });
    }

    // Function to update cart display elements
    function updateCartDisplay(data) {
        if (data.fragments) {
            // Update cart count
            if (data.fragments['.cart-summary .cart-item-count']) {
                $('.cart-summary .cart-item-count').text(data.fragments['.cart-summary .cart-item-count']);
            }
            
            // Update total amount
            if (data.fragments['.total-amount']) {
                $('.total-amount').html(data.fragments['.total-amount']);
            }
        }
        
        // Update cart total if available
        if (data.cart_total) {
            $('.total-amount').html(data.cart_total);
        }
        
        // Update cart count if available
        if (data.cart_count !== undefined) {
            var itemText = data.cart_count === 1 ? minecraft_cart_i18n.item : minecraft_cart_i18n.items;
            $('.cart-summary .cart-item-count').text(data.cart_count + ' ' + itemText);
        }
    }

    // Handle checkout form validation and enhancement
    if ($('body').hasClass('woocommerce-checkout')) {
        
        // Custom checkout form styling
        $('.woocommerce-checkout .form-row').each(function() {
            var $field = $(this);
            var $input = $field.find('input, select, textarea');
            
            if ($input.length) {
                $input.on('focus', function() {
                    $field.addClass('focused');
                });
                
                $input.on('blur', function() {
                    if ($(this).val() === '') {
                        $field.removeClass('focused');
                    }
                });
                
                // Check if field already has value
                if ($input.val() !== '') {
                    $field.addClass('focused');
                }
            }
        });
        
        // Enhance select fields
        $('.woocommerce-checkout select').each(function() {
            $(this).wrap('<div class="select-wrapper"></div>');
        });
    }

});
