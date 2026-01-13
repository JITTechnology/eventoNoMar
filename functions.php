<?php

function twentytwentyfive_enqueue_styles() {
   wp_enqueue_style(
			'twentytwentyfive-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			wp_get_theme()->get( 'Version' )
	);
}
add_action('after_setup_theme', 'twentytwentyfive_enqueue_styles')
?>