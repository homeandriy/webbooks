<?php
/**
 * @file src/Book/DownloadLinks.php::returnLinkToBook()
 * @var list<array{link:string,name:string,description?:string}> $sources
 * @var array{link:string,name:string,description?:string} $source
 */
?>
<div class="download-links__items">
	<?php if ( ! $sources ) : ?>
		<p role="alert"><?php esc_html_e( 'Download links are unavailable.', 'webbooks' ); ?></p>
	<?php else : ?>
		<?php foreach ( $sources as $source ) : ?>
			<div class="download-links__item">
				<h2 class="download-links__source"><?php echo esc_html( $source['name'] ); ?></h2>
				<img class="download-links__illustration" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/cloud-book-download.webp' ); ?>" width="630" height="420" alt="" decoding="async">
				<?php if ( ! empty( $source['description'] ) ) : ?>
					<p class="download-links__description"><?php echo esc_html( $source['description'] ); ?></p>
				<?php endif; ?>
				<a href="<?php echo esc_url( $source['link'] ); ?>" class="btn btn-primary download-links__button" target="_blank" rel="noopener noreferrer"><?php echo esc_html( ! empty( $source['description'] ) ? __( 'download.button', 'webbooks' ) : __( 'Download', 'webbooks' ) ); ?></a>
			</div>
		<?php endforeach; ?>
	<?php endif; ?>
</div>
