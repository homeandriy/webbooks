<?php
/** Keep existing Custom Post Templates assignments working during migration. */
add_filter( 'single_template', static function ( string $template ): string {
	$id = get_queried_object_id();
	$native = get_post_meta( $id, '_wp_page_template', true );
	$legacy = get_post_meta( $id, 'custom_post_template', true );
	if ( ( $native === '' || $native === 'default' ) && $legacy === 'single-post-type.php' ) {
		return locate_template( 'single-post-type.php' ) ?: $template;
	}
	return $template;
} );

/** Return a real external article source, never a book download redirect. */
function webbooks_article_source_url( int $post_id ): string {
	$source = \Webbooks\Book\BookMeta::getFieldText( $post_id, 'download' );
	$parts  = wp_parse_url( $source );

	if ( ! is_array( $parts ) || empty( $parts['host'] )
		|| ! in_array( strtolower( $parts['scheme'] ?? '' ), array( 'http', 'https' ), true ) ) {
		return '';
	}

	$source_host = preg_replace( '/^www\./i', '', $parts['host'] );
	$site_host   = preg_replace( '/^www\./i', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );

	return strcasecmp( $source_host, $site_host ) === 0 ? '' : esc_url_raw( $source, array( 'http', 'https' ) );
}

/**
 * Return a single category branch, preferring the deepest assigned category.
 *
 * @return list<array{name: string, url: string}>
 */
function webbooks_article_breadcrumbs( int $post_id ): array {
	$items = array(
		array(
			'name' => __( 'Home', 'webbooks' ),
			'url'  => \Webbooks\Localization\Polylang::homeUrl(),
		),
	);
	$categories = get_the_category( $post_id );
	usort(
		$categories,
		static function ( WP_Term $first, WP_Term $second ): int {
			$depth = count( get_ancestors( $second->term_id, 'category' ) )
				<=> count( get_ancestors( $first->term_id, 'category' ) );
			return 0 !== $depth ? $depth : $first->term_id <=> $second->term_id;
		}
	);
	if ( empty( $categories ) ) {
		return $items;
	}

	$category = $categories[0];
	$branch   = array_reverse( get_ancestors( $category->term_id, 'category' ) );
	$branch[] = $category->term_id;
	foreach ( $branch as $term_id ) {
		$term = get_term( $term_id, 'category' );
		if ( ! $term instanceof WP_Term ) {
			continue;
		}
		$url = get_term_link( $term );
		if ( ! is_wp_error( $url ) ) {
			$items[] = array( 'name' => $term->name, 'url' => $url );
		}
	}
	return $items;
}
