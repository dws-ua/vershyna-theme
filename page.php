<?php
get_header();
while ( have_posts() ) :
	the_post();
	if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) {
		continue;
	}
	$vrsh_is_builder = class_exists( '\\Elementor\\Plugin' ) && \Elementor\Plugin::$instance->documents->get( get_the_ID() ) && \Elementor\Plugin::$instance->documents->get( get_the_ID() )->is_built_with_elementor();
	if ( $vrsh_is_builder ) {
		the_content();
	} else {
		?>
		<section class="page-plain"><div class="wrap">
			<h1><?php the_title(); ?></h1>
			<div class="entry"><?php the_content(); ?></div>
		</div></section>
		<?php
	}
endwhile;
get_footer();
