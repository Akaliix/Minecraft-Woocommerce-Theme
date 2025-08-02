<?php
get_header(); ?>

<div class="container">
    <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
        <div class="card">
            <div class="card-body">
                <h1 class="card-title display-4 mb-4"><?php the_title(); ?></h1>
                
                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-thumbnail mb-4">
                        <?php the_post_thumbnail('large', array('class' => 'img-fluid rounded')); ?>
                    </div>
                <?php endif; ?>
                
                <div class="post-content">
                    <?php the_content(); ?>
                </div>
                
                <?php if (comments_open() || get_comments_number()) : ?>
                    <div class="comments-section mt-5">
                        <hr>
                        <?php comments_template(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </article>
</div>

<?php get_footer(); ?>
