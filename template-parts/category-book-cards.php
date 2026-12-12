<?php
/**
 * Category recommendation grid.
 * @file single.php — supplies the query and resets post data after rendering.
 * @var \WP_Query $related
 * @var string $book_title Local title from the query's current post.
 */
?>
<div class="book-recommendations__grid">
	<?php while ( $related->have_posts() ) : ?>
		<?php $related->the_post(); ?>
		<?php $book_title = get_the_title(); ?>
		<article class="recommended-book">
			<a class="recommended-book__cover" href="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php echo esc_attr( $book_title ); ?>">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large', array( 'class' => 'recommended-book__image', 'loading' => 'lazy', 'alt' => '' ) ); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( webbooks_book_placeholder_url() ); ?>" alt="" class="recommended-book__image" width="240" height="320" loading="lazy">
				<?php endif; ?>
			</a>
			<div class="recommended-book__body">
				<h3 class="recommended-book__title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( $book_title ); ?></a></h3>
				<p class="recommended-book__description"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_content() ), 28, '…' ) ); ?></p>
				<a href="<?php echo esc_url( get_permalink() ); ?>" class="recommended-book__button"><i class="fa fa-book" aria-hidden="true"></i><span><?php esc_html_e( 'View', 'webbooks' ); ?></span></a>
			</div>
		</article>
	<?php endwhile; ?>
</div>
