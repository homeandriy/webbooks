<?php
/**
 * Compact book recommendations.
 * @file single.php — supplies the query and resets post data after rendering.
 * @var \WP_Query $related
 */
?>
<div class="book-sidebar-recommendations__list">
	<?php while ( $related->have_posts() ) : ?>
		<?php $related->the_post(); ?>
		<article class="recommended-book book-sidebar-card">
			<div class="recommended-book__body">
				<h4 class="recommended-book__title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h4>
				<p class="recommended-book__description"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_content() ), 20, '…' ) ); ?></p>
				<a class="recommended-book__button" href="<?php echo esc_url( get_permalink() ); ?>"><i class="fa fa-book" aria-hidden="true"></i><span><?php esc_html_e( 'View', 'webbooks' ); ?></span></a>
			</div>
		</article>
	<?php endwhile; ?>
</div>
