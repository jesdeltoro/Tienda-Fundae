<?php
/**
 * Elimina el ajuste del plugin cuando se desinstala.
 */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

delete_option( 'wcae_lab_minimo' );
