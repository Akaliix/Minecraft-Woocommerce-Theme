    </main>

    <footer class="site-footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-2">&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'minecraft-theme'); ?></p>
                    <p class="mb-0"><?php esc_html_e('Minecraft Server Store - Premium Items and Ranks', 'minecraft-theme'); ?></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Modern navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.site-header');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(13, 17, 23, 0.98)';
                navbar.style.borderBottomWidth = '1px';
            } else {
                navbar.style.background = 'rgba(13, 17, 23, 0.95)';
                navbar.style.borderBottomWidth = '2px';
            }
        });

        // Smooth close for mobile menu when clicking links
        document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if (navbarCollapse.classList.contains('show')) {
                    bootstrap.Collapse.getInstance(navbarCollapse).hide();
                }
            });
        });

        // Cart counter animation (WooCommerce integration)
        function updateCartCount() {
            if (typeof wc_add_to_cart_params !== 'undefined') {
                fetch(wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'get_refreshed_fragments'))
                    .then(response => response.json())
                    .then(data => {
                        const cartCount = document.getElementById('cart-count');
                        if (data.fragments && data.fragments['span.cart-contents-count']) {
                            const count = data.fragments['span.cart-contents-count'].match(/\d+/);
                            if (count && count[0] > 0) {
                                cartCount.textContent = count[0];
                                cartCount.style.display = 'inline-flex';
                            } else {
                                cartCount.style.display = 'none';
                            }
                        }
                    })
                    .catch(error => console.log('Cart update error:', error));
            }
        }

        // Initialize cart count on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
            
            // Update cart count when items are added
            document.addEventListener('added_to_cart', updateCartCount);
        });

        // Enhanced mobile menu animation
        const navbarToggler = document.querySelector('.navbar-toggler');
        const navbarCollapse = document.querySelector('.navbar-collapse');
        
        if (navbarToggler) {
            navbarToggler.addEventListener('click', function() {
                this.classList.toggle('active');
            });
        }

        // Add loading states to navigation links
        document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                if (!this.href.includes('#')) {
                    this.style.opacity = '0.7';
                    this.style.transform = 'scale(0.95)';
                }
            });
        });
    </script>
    
    <?php wp_footer(); ?>
</body>
</html>
