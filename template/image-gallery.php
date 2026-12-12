<?php
/**
 * Book gallery presentation. All dynamic output is escaped here.
 * @file inc/helpers.php::webbooks_render_book_gallery(); src/Book/GalleryImages.php::forPost()
 * @var array{book: WP_Post} $args
 * @var WP_Post|null $book
 * @var list<array{id:int,url:string,alt:string}> $images
 * @var string $gallery_id
 * @var int $index
 * @var array{id:int,url:string,alt:string} $image
 */
$book = $args['book'] ?? null;
if ( ! $book instanceof WP_Post ) {
	return;
}
$images = \Webbooks\Book\GalleryImages::forPost( $book );
if ( ! $images ) {
	printf( '<img class="book-cover-default" src="%s" alt="%s" width="600" height="800" decoding="async" style="display:block;width:auto;max-width:100%%;max-height:480px;height:auto;margin:auto">', esc_url( webbooks_book_placeholder_url() ), esc_attr( $book->post_title ) );
	return;
}
$gallery_id = wp_unique_id( 'book-gallery-' );
?>
<div class="book-gallery" data-book-gallery="<?php echo esc_attr( $gallery_id ); ?>" role="region" aria-label="<?php echo esc_attr( $book->post_title ); ?>">
	<div class="book-gallery-stage" data-gallery-stage>
		<?php if ( count( $images ) > 1 ) : ?>
			<button type="button" class="book-gallery-nav book-gallery-nav--previous" data-gallery-prev aria-label="<?php esc_attr_e( 'gallery.previous', 'webbooks' ); ?>"><span class="book-gallery-chevron" aria-hidden="true"></span></button>
		<?php endif; ?>
		<div class="swiper book-gallery-main" tabindex="0">
			<div class="swiper-wrapper">
				<?php foreach ( $images as $index => $image ) : ?>
					<div class="swiper-slide"><div class="swiper-zoom-container">
						<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ?: $book->post_title ); ?>" loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>" decoding="async">
					</div></div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php if ( count( $images ) > 1 ) : ?>
			<button type="button" class="book-gallery-nav book-gallery-nav--next" data-gallery-next aria-label="<?php esc_attr_e( 'gallery.next', 'webbooks' ); ?>"><span class="book-gallery-chevron" aria-hidden="true"></span></button>
		<?php endif; ?>
	</div>
	<div class="book-gallery-toolbar">
		<span class="book-gallery-counter" data-gallery-counter data-position="<?php esc_attr_e( 'gallery.position', 'webbooks' ); ?>" role="status" aria-atomic="true">1 / <?php echo count( $images ); ?></span>
		<button type="button" class="book-gallery-expand" data-gallery-expand aria-haspopup="dialog"><i class="fa fa-search-plus" aria-hidden="true"></i><span><?php esc_html_e( 'gallery.enlarge', 'webbooks' ); ?></span></button>
	</div>
	<dialog class="book-gallery-dialog" aria-label="<?php echo esc_attr( $book->post_title ); ?>">
		<div class="book-gallery-dialog__toolbar">
			<span class="book-gallery-counter" data-gallery-dialog-counter data-position="<?php esc_attr_e( 'gallery.position', 'webbooks' ); ?>" role="status" aria-atomic="true"></span>
			<button type="button" class="book-gallery-close" data-gallery-close><i class="fa fa-times" aria-hidden="true"></i><span><?php esc_html_e( 'gallery.close', 'webbooks' ); ?></span></button>
		</div>
		<div class="book-gallery-stage" data-gallery-dialog-stage>
			<?php if ( count( $images ) > 1 ) : ?>
				<button type="button" class="book-gallery-nav book-gallery-nav--previous" data-gallery-prev aria-label="<?php esc_attr_e( 'gallery.previous', 'webbooks' ); ?>"><span class="book-gallery-chevron" aria-hidden="true"></span></button>
			<?php endif; ?>
			<div data-gallery-dialog-content></div>
			<?php if ( count( $images ) > 1 ) : ?>
				<button type="button" class="book-gallery-nav book-gallery-nav--next" data-gallery-next aria-label="<?php esc_attr_e( 'gallery.next', 'webbooks' ); ?>"><span class="book-gallery-chevron" aria-hidden="true"></span></button>
			<?php endif; ?>
		</div>
	</dialog>
</div>
