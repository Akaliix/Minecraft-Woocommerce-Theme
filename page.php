<?php
get_header(); ?>

<div class="container">
    <div class="card">
        <div class="card-body">
            <h1 class="card-title display-4 mb-4"><?php the_title(); ?></h1>
            
            <?php if (has_post_thumbnail()) : ?>
                <div class="page-thumbnail mb-4">
                    <?php the_post_thumbnail('large', array('class' => 'img-fluid rounded')); ?>
                </div>
            <?php endif; ?>
            
            <div class="page-content">
                <?php the_content(); ?>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
