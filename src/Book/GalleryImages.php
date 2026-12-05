<?php

/** Select approved S3 previews, preserving the existing gallery and cover fallback. */
declare( strict_types=1 );

namespace Webbooks\Book;

final class GalleryImages {
	/** @return list<array{id:int,url:string,alt:string}> */
	public static function forPost( \WP_Post $book ): array {
		$images = self::s3( $book );
		if ( $images !== array() ) {
			return $images;
		}
		$images  = array();
		$gallery = function_exists( 'get_field' ) ? get_field( 'gallery', $book->ID ) : get_post_meta( $book->ID,
			'gallery',
			true );
		if ( ! is_array( $gallery ) ) {
			$gallery = get_post_meta( $book->ID, 'gallery', true );
		}
		if ( is_array( $gallery ) ) {
			foreach ( $gallery as $image ) {
				$id = is_array( $image ) ? absint( is_scalar( $image['ID'] ?? $image['id'] ?? 0 ) ? ( $image['ID'] ?? $image['id'] ?? 0 ) : 0 ) : ( is_numeric( $image ) ? absint( $image ) : 0 );
				if ( $id && wp_attachment_is_image( $id ) ) {
					$images[] = array(
						'id'  => $id,
						'url' => wp_get_attachment_image_url( $id, 'full' ),
						'alt' => get_post_meta( $id, '_wp_attachment_image_alt', true )
					);
				} elseif ( is_array( $image ) && isset( $image['url'] ) && is_string( $image['url'] ) ) {
					$images[] = array(
						'id'  => 0,
						'url' => $image['url'],
						'alt' => is_scalar( $image['alt'] ?? null ) ? (string) $image['alt'] : ''
					);
				}
			}
		}
		if ( ! $images && class_exists( 'S3_Service' ) && defined( 'S3_Service::IMAGES_META_KEY' ) ) {
			$raw = get_post_meta( $book->ID, \S3_Service::IMAGES_META_KEY, true );
			$s3  = is_string( $raw ) ? json_decode( $raw, true ) : null;
			if ( is_array( $s3 ) ) {
				foreach ( $s3 as $url ) {
					if ( is_string( $url ) && esc_url( $url ) !== '' ) {
						$images[] = array( 'id' => 0, 'url' => $url, 'alt' => $book->post_title );
					}
				}
			}
		}
		$images = array_values( array_filter( $images, static function ( array $image ): bool {
			$url = is_string( $image['url'] ) ? $image['url'] : '';

			return in_array( wp_parse_url( $url, PHP_URL_SCHEME ),
					array( 'http', 'https' ),
					true ) && (bool) wp_parse_url( $url, PHP_URL_HOST );
		} ) );
		if ( ! $images ) {
			$id = get_post_thumbnail_id( $book );
			if ( $id && ( $cover_url = wp_get_attachment_image_url( $id, 'full' ) ) ) {
				$images[] = array( 'id' => $id, 'url' => $cover_url, 'alt' => $book->post_title );
			}
		}

		return $images;
	}

	/** @return list<array{id:int,url:string,alt:string}> */
	private static function s3( \WP_Post $book ): array {
		if ( ! apply_filters( 'book_processor_has_book', false, $book ) ) {
			return array();
		}
		$urls = apply_filters( 'book_processor_gallery', $book );
		if ( ! is_array( $urls ) ) {
			return array();
		}
		$images = array();
		foreach ( $urls as $url ) {
			if ( is_string( $url ) && in_array( wp_parse_url( $url, PHP_URL_SCHEME ), array( 'http', 'https' ), true )
			     && wp_parse_url( $url, PHP_URL_HOST ) ) {
				$images[] = array( 'id' => 0, 'url' => $url, 'alt' => $book->post_title );
			}
		}

		return $images;
	}
}
