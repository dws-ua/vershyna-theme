<?php
get_header();
?>
<section class="page-plain page-404"><div class="wrap">
	<span class="eyebrow">Помилка 404</span>
	<h1>Такої сторінки немає</h1>
	<p class="lead">Можливо, посилання застаріло. Поверніться на головну або зателефонуйте нам.</p>
	<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">На головну<span class="arr">→</span></a></p>
</div></section>
<?php
get_footer();
