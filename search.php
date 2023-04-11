<?php get_header(); ?>

<div class="col-md-12 col-xs-12">
    <div class="inner">
        <h1>Search Results</h1>
    </div>
</div> 

<?php if ( have_posts() ) :
    while ( have_posts() ) : the_post();
?>


<?php
    endwhile;
endif;
get_footer(); ?>