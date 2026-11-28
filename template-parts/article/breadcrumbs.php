<?php
/**
 * Article navigation, with an unlinked current-page title.
 *
 * @package Webbooks
 */

$breadcrumbs = webbooks_article_breadcrumbs( get_the_ID() );
?>
<nav class="article-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumbs', 'webbooks' ); ?>">
	<ol class="article-breadcrumbs__list">
		<?php foreach ( $breadcrumbs as $index => $breadcrumb ) : ?>
			<li>
				<?php if ( $index > 0 ) : ?><span class="article-breadcrumbs__separator" aria-hidden="true">&gt;</span><?php endif; ?>
				<a href="<?php echo esc_url( $breadcrumb['url'] ); ?>"<?php if ( 0 === $index ) : ?> aria-label="<?php esc_attr_e( 'Home', 'webbooks' ); ?>"<?php endif; ?>>
					<?php if ( 0 === $index ) : ?>
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1Z"/></svg>
					<?php else : ?>
						<?php echo esc_html( $breadcrumb['name'] ); ?>
					<?php endif; ?>
				</a>
			</li>
		<?php endforeach; ?>
		<li aria-current="page">
			<span class="article-breadcrumbs__separator" aria-hidden="true">&gt;</span>
			<span><?php echo esc_html( get_the_title() ); ?></span>
		</li>
	</ol>
</nav>
