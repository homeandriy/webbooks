<?php
/** Disposable browser fixtures; never run against a production database. */
$_SERVER['HTTP_HOST'] = 'preview:8080';
$_SERVER['SERVER_NAME'] = 'preview';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
$_SERVER['REQUEST_URI'] = '/';
require '/var/www/html/wp-load.php';
if ( DB_NAME !== 'webbooks_tests' ) {
	exit( 1 );
}
update_option( 'home', 'http://preview:8080' );
update_option( 'siteurl', 'http://preview:8080' );
update_option( 'WPLANG', 'uk_UA' );
$urls = array_map( static fn ( string $file ): string => home_url( '/wp-content/themes/webbooks/assets/images/' . $file ), array( 'book-cover-default.webp', 'cloud-book-download.webp', '404-books.svg' ) );
$settings = (array) get_option( 'webbooks_site_settings', array() );
$settings['partner_url'] = home_url();
$settings['partner_image'] = $urls[0];
update_option( 'webbooks_site_settings', $settings );
$posts = array();
foreach ( array( 'multiple' => $urls, 'single' => array( $urls[0] ) ) as $name => $images ) {
	$id = wp_insert_post( array( 'post_title' => 'Gallery fixture ' . $name, 'post_content' => '<p>Browser verification of gallery controls, native dialog and touch navigation.</p>', 'post_status' => 'publish' ) );
	update_post_meta( $id, 'gallery', array_map( static fn ( string $url ): array => array( 'url' => $url, 'alt' => 'Gallery preview' ), $images ) );
	$posts[ $name ] = home_url( '/?p=' . $id );
}
file_put_contents( '/var/www/html/gallery-fixtures.json', wp_json_encode( $posts ) );
echo wp_json_encode( $posts ) . PHP_EOL;
