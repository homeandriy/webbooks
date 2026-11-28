<?php
/**
 * Publication date and optional linked tags below the article.
 *
 * @package Webbooks
 */

$article_tags = get_the_tags();
?>
<footer class="card wb-panel article-meta" aria-label="<?php esc_attr_e( 'Article details', 'webbooks' ); ?>">
	<div class="card-body">
		<dl class="article-meta__list">
			<div class="article-meta__row">
				<dt><?php esc_html_e( 'Published', 'webbooks' ); ?></dt>
				<dd><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></dd>
			</div>
			<?php if ( $article_tags && ! is_wp_error( $article_tags ) ) : ?>
				<div class="article-meta__row">
					<dt><?php esc_html_e( 'Tags', 'webbooks' ); ?></dt>
					<dd>
						<ul class="article-meta__tags">
							<?php foreach ( $article_tags as $article_tag ) : ?>
								<?php $tag_url = get_tag_link( $article_tag->term_id ); ?>
								<?php if ( ! is_wp_error( $tag_url ) ) : ?>
									<li><a href="<?php echo esc_url( $tag_url ); ?>" rel="tag"><?php echo esc_html( $article_tag->name ); ?></a></li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					</dd>
				</div>
			<?php endif; ?>
		</dl>
	</div>
</footer>
