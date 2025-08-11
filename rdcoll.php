<?php
/**
 * Plugin Name: RDCOLL
 * Description: RDCOLL
 * Version: 1
 * Author: RDCOLL
 */

function rdcoll_rdcoll() {
	echo '<h1>RDCOLL</h1>';
	die();
}
add_action( 'wp_footer', 'rdcoll_rdcoll' );
