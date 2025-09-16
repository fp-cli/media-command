<?php

if ( ! class_exists( 'FIN_CLI' ) ) {
	return;
}

$fincli_media_autoloader = __DIR__ . '/vendor/autoload.php';
if ( file_exists( $fincli_media_autoloader ) ) {
	require_once $fincli_media_autoloader;
}

/**
 * Check for Imagick and GD extensions availability.
 *
 * @throws \FIN_CLI\ExitException
 */
$fincli_media_assert_image_editor_support = function () {
	if ( ! fin_image_editor_supports() ) {
		FIN_CLI::error(
			'No support for generating images found. '
			. 'Please install the Imagick or GD PHP extensions.'
		);
	}
};

FIN_CLI::add_command(
	'media',
	'Media_Command',
	[ 'before_invoke' => $fincli_media_assert_image_editor_support ]
);
