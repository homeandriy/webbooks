<?php
/**
 * Шаблон обычной страницы (page.php)
 * @package WordPress
 * @subpackage webbooks
 * Template Name: download-book
 */
get_header();

$post_id          = absint( filter_input( INPUT_GET, 'count', FILTER_SANITIZE_NUMBER_INT ) ?: 0 );
$post             = $post_id ? get_post( $post_id ) : null;
$is_download_post = \Webbooks\Statistics\Views::isPublic( $post_id );
$post_title       = $is_download_post ? get_the_title( $post ) : '';
$post_permalink   = $is_download_post ? get_permalink( $post ) : '';
$thumbnail_url    = $is_download_post ? ( get_the_post_thumbnail_url( $post, 'medium' ) ?: webbooks_book_placeholder_url() ) : '';
$category_id      = absint( filter_input( INPUT_GET, 'cat', FILTER_SANITIZE_NUMBER_INT ) ?: webbooks_category_root( 'books' ) );
?>
<?php get_sidebar(); ?>
<aside class="right-section">
	<section class="content">
		<div class="container-fluid mrg-tb white-bg download-page">
			<div class="row">
				<div class="col-md-12 col-lg-12 col-xl-12 section-title">
					<h1 class="post-title entry-title text-center">
						<?php esc_html_e( 'Download', 'webbooks' ); ?> <strong>"<?php echo esc_html( $post_title ); ?>"</strong>.
					</h1>
					<hr>
				</div>
				<div class="col-md-12 col-lg-12 col-xl-12">
					<div class="container-fluid">
						<div class="row">
							<div class="col-md-12 col-lg-12 col-xl-12">
								<div class="card wb-panel border-primary">
									<div class="card-header download-panel">
										<?php get_template_part( 'template-parts/download-status' ); ?>
										<div id="js-content" class="download-links" aria-busy="false"></div>
									</div>
									<div class="card-body">
										<div class="text-center">
												<?php echo wp_kses_post( webbooks_partner_banner() ); ?>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-12 col-lg-12 col-xl-12">
					<div class="download-book-list">
						<a href="<?php echo esc_url( $post_permalink ); ?>" class="download-book-card" target="_blank" rel="noopener noreferrer">
							<div class="download-book-card__layout">
								<div class="download-book-card__cover">
									<img
										width="128"
										height="180"
										class="download-book-card__image"
										src="<?php echo esc_url( $thumbnail_url ); ?>"
										alt="<?php echo esc_attr( $post_title ); ?>"
										loading="lazy"
									>
								</div>
								<div class="download-book-card__body">
									<h3 class="download-book-card__title"><?php echo esc_html( $post_title ); ?></h3>
								</div>
							</div>
						</a>
					</div>
				</div>
				<div class="col-12 download-recommendations">
					<h2 class="download-recommendations__heading"><?php esc_html_e( 'download.recommended', 'webbooks' ); ?></h2>
					<p class="download-recommendations__hint"><?php esc_html_e( 'download.opens_new_tab', 'webbooks' ); ?></p>
					<?php
					// Поулчить текущую категорию, для виборки
					$query_arguments             = array(
						'posts_per_page' => 5,
						'category__in'   => $category_id,
						'post_status'    => 'publish',
						'orderby'        => 'date',
					);
					$related_books_for_downloads = webbooks_related_query( $query_arguments );
					?>

					<?php if ( $related_books_for_downloads->have_posts() ) : ?>
						<?php while ( $related_books_for_downloads->have_posts() ) : ?>
							<?php $related_books_for_downloads->the_post(); ?>
							<?php $url = ( get_the_post_thumbnail_url( $post, 'medium' ) ?: webbooks_book_placeholder_url() ); ?>
							<div class="download-book-list">
								<a href="<?php echo esc_url( get_permalink() ); ?>" class="download-book-card" target="_blank" rel="noopener noreferrer">
									<div class="download-book-card__layout">
										<div class="download-book-card__cover">
											<img width="128" height="180" class="download-book-card__image" src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
										</div>
										<div class="download-book-card__body">
											<h3 class="download-book-card__title"><?php echo esc_html( get_the_title() ); ?></h3>
											<p class="download-book-card__description">
												<?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_content() ), 40, '... ' ) ); ?>
											</p>
										</div>
									</div>
								</a>
							</div>
						<?php endwhile; ?>
					<?php endif; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			</div>
		</div>
	</section>
</aside>
<?php get_footer(); ?>
