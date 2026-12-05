<?php

namespace Webbooks\Book;

final class DownloadLinks {
	/** Only validated HTTP(S) URLs from public, unprotected posts are exposed. */
	public static function sources( int $id ): array {
		if ( ! \Webbooks\Statistics\Views::isPublic( $id ) ) {
			return array();
		}
		if ( self::hasS3( $id ) ) {
			$post   = get_post( $id );
			$links  = apply_filters( 'book_processor_download', $post );
			$result = array();
			foreach ( is_array( $links ) ? $links : array() as $link ) {
				if ( is_string( $link ) && in_array( wp_parse_url( $link, PHP_URL_SCHEME ),
						array( 'http', 'https' ),
						true ) && wp_parse_url( $link, PHP_URL_HOST ) ) {
					$result[] = array(
						'link'        => $link,
						'name'        => __( 'Cloud storage', 'webbooks' ),
						'description' => __( 'downloads.valid_for_hour', 'books-s3-convert' )
					);
				}
			}

			return $result;
		}
		$labels = array(
			'download_pcloud' => 'pCloud',
			'download_hubic'  => __( 'Cloud storage', 'webbooks' ),
			'download_mega'   => 'Mega',
			'download'        => 'Cloud Mail.ru'
		);
		$result = array();
		foreach ( $labels as $key => $label ) {
			$url = esc_url_raw( BookMeta::getText( $id, $key ), array( 'http', 'https' ) );
			if ( $url !== '' && in_array( wp_parse_url( $url, PHP_URL_SCHEME ),
					array( 'http', 'https' ),
					true ) && wp_parse_url( $url, PHP_URL_HOST ) ) {
				$result[] = array( 'link' => $url, 'name' => $label );
			}
		}

		return $result;
	}

	public static function hasS3( int $id ): bool {
		$post = get_post( $id );

		return $post instanceof \WP_Post && \Webbooks\Statistics\Views::isPublic( $id )
		       && (bool) apply_filters( 'book_processor_has_book', false, $post );
	}

	public static function returnLinkToBook(): void {
		check_ajax_referer( WEBBOOKS_DOWNLOAD_NONCE, '_nonce' );
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Only the integer post ID is read and validated below.
		$raw        = isset( $_POST['parameters'] ) ? wp_unslash( $_POST['parameters'] ) : array();
		$parameters = is_array( $raw ) ? $raw : ( is_string( $raw ) ? json_decode( $raw, true ) : array() );
		$id         = is_array( $parameters ) && is_scalar( $parameters['id'] ?? null ) ? absint( $parameters['id'] ) : 0;
		if ( ! \Webbooks\Statistics\Views::isPublic( $id ) ) {
			wp_send_json_error( array( 'message' => __( 'The requested book is unavailable.', 'webbooks' ) ), 404 );
		}
		nocache_headers();
		$sources = self::sources( $id );
		ob_start();
		include WEBBOOKS_PATH . '/template-parts/download-links.php';
		wp_send_json_success( array( 'html' => ob_get_clean() ) );
	}
}
