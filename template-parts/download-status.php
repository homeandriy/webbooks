<?php
/**
 * @file download.php — download page status; no view variables.
 * JavaScript controller: assets/js/ajax-filter.js::initializeDownload().
 */
?>
<div id="countdown" class="download-countdown">
	<p class="download-countdown__status" data-role="status" role="status" aria-atomic="true"><?php esc_html_e( 'download.counting', 'webbooks' ); ?></p>
	<p class="download-countdown__seconds" data-role="seconds"></p>
	<progress class="download-countdown__progress" data-role="progress" max="20" value="0" aria-label="<?php esc_attr_e( 'download.progress', 'webbooks' ); ?>"></progress>
	<p class="download-countdown__error" data-role="error" role="alert" hidden></p>
	<button type="button" class="btn btn-outline-primary download-countdown__retry" data-role="retry" hidden><?php esc_html_e( 'download.retry', 'webbooks' ); ?></button>
	<noscript><p><?php esc_html_e( 'download.enable_javascript', 'webbooks' ); ?></p></noscript>
</div>
