<?php
get_header();
?>
<section class="page-plain"><div class="wrap">
<?php if ( have_posts() ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<div class="entry"><?php the_excerpt(); ?></div>
		</article>
	<?php endwhile; ?>
	<?php the_posts_pagination(); ?>
<?php else : ?>
	<h1>Нічого не знайдено</h1>
<?php endif; ?>
</div></section>
<?php
get_footer();
