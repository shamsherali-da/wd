<?php
/**
 *  Functions and definitions for auxin framework
 *
 * 
 * @package    Auxin
 * @author     averta (c) 2014-2026
 * @link       http://averta.net
 */

/*-----------------------------------------------------------------------------------*/
/*  Add your custom functions here -  We recommend you to use "code-snippets" plugin instead
/*  https://wordpress.org/plugins/code-snippets/
/*-----------------------------------------------------------------------------------*/



/*-----------------------------------------------------------------------------------*/
/*  Init theme framework
/*-----------------------------------------------------------------------------------*/
require( 'auxin/auxin-include/auxin.php' );
/*-----------------------------------------------------------------------------------*/
// Allow WebP uploads
// Allow WebP uploads
function allow_webp_uploads($mime_types) {
    $mime_types['webp']  = 'image/webp';
    $mime_types['webp2'] = 'image/webp'; // extra safeguard for batch uploads
    return $mime_types;
}
add_filter('upload_mimes', 'allow_webp_uploads');
