<?php get_header(); ?>

<!-- Main Hero Section with Cards -->
<div id="root">
    <div class="main-container">
        <div class="container-lg">
            <!-- Hero Header -->
            <div class="hero-header">
                <div class="hero-paper hover-lift" aria-label="KOPYALA" style="cursor: pointer;">
                    <div class="hero-brand">
                        <img alt="copy" src="<?php echo get_template_directory_uri();?>/assets/copy.png" style="width: 40px; height: 40px; filter: invert(1) drop-shadow(rgba(0, 0, 0, 0.3) 1px 1px 2px); font-weight: bold; margin-left: -10px; margin-right: 10px;">
                        <h1 class="main-title">ZURNACRAFT.NET</h1>
                    </div>
                </div>
            </div>

            <!-- Main Feature Cards Grid -->
            <div class="feature-grid">
                <!-- Server Image Card -->
                <div class="feature-card">
                    <div class="feature-paper hover-lift server-card" style="cursor: pointer;">
                        <img class="server-image" alt="ZurnaCraft Server" src="<?php echo get_template_directory_uri(); ?>/assets/logo.png">
                    </div>
                </div>

                <!-- Market Card -->
                <div class="feature-card">
                    <div class="feature-paper hover-lift market-card"  onclick="window.location.href='<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>';" style="cursor: pointer;">
                        <h4 class="feature-title"><?php echo esc_html__('Shop', 'minecraft-theme'); ?></h4>
                    </div>
                </div>

                <!-- Discord Stats Card -->
                <div class="feature-card">
                    <div class="feature-paper hover-lift stats-card" style="cursor: pointer;">
                        <img alt="Discord" src="<?php echo get_template_directory_uri(); ?>/assets/discord.png" class="discord-icon">
                        <h4 class="stats-number">200+</h4>
                        <p class="stats-text"><span class="online-indicator">●</span> <?php echo esc_html__('Discord Members', 'minecraft-theme'); ?></p>
                    </div>
                </div>

                <!-- How to Join Card -->
                <div class="feature-card">
                    <div class="feature-paper hover-lift guide-card" style="cursor: pointer;">
                        <h4 class="feature-title"><?php echo esc_html__('How to Join', 'minecraft-theme'); ?></h4>
                    </div>
                </div>

                <!-- Statistics Card -->
                <div class="feature-card">
                    <div class="feature-paper hover-lift stats-card-2" style="cursor: pointer;">
                        <h4 class="feature-title"><?php echo esc_html__('Statistics', 'minecraft-theme'); ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Blog Posts Section -->
<div class="blog-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php echo esc_html__('Latest News', 'minecraft-theme'); ?></h2>
            <p class="section-subtitle"><?php echo esc_html__('Latest news and updates from our server', 'minecraft-theme'); ?></p>
        </div>

        <?php if (have_posts()) : ?>
            <div class="row">
                <?php while (have_posts()) : the_post(); ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <article id="post-<?php the_ID(); ?>" <?php post_class('post-card h-100'); ?>>
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="post-image">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('medium', array('class' => 'img-fluid')); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            <div class="post-content">
                                <h3 class="post-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <div class="post-meta">
                                    <span class="post-date"><?php echo get_the_date(); ?></span>
                                </div>
                                <div class="post-excerpt">
                                    <?php the_excerpt(); ?>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="read-more-btn"><?php echo esc_html__('Read More', 'minecraft-theme'); ?></a>
                            </div>
                        </article>
                    </div>
                <?php endwhile; ?>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <?php
                    the_posts_pagination(array(
                        'prev_text' => esc_html__('← Previous', 'minecraft-theme'),
                        'next_text' => esc_html__('Next →', 'minecraft-theme'),
                    ));
                    ?>
                </div>
            </div>
            
        <?php else : ?>
            <div class="no-posts">
                <div class="no-posts-card">
                    <h3><?php echo esc_html__('No News Yet', 'minecraft-theme'); ?></h3>
                    <p><?php echo esc_html__('News from our server will come soon. Stay tuned!', 'minecraft-theme'); ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>


<?php get_footer(); ?>
