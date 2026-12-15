<?php
/**
 * Plugin Name: Aviso de envío gratis - Personalizado
 * Description: Versión de prácticas con mensajes, estilos y ajustes de umbral personalizables.
 * Version: 1.1.0
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires Plugins: woocommerce
 * Text Domain: aviso-envio-gratis-personalizado
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Reto 1: se cambia el umbral inicial de 50 a 60 euros.
if ( ! defined( 'WCAE_MINIMO' ) ) {
    define( 'WCAE_MINIMO', 60 );
}

define( 'WCAE_LABORATORIO_VERSION', '1.1.0' );
define( 'WCAE_LABORATORIO_OPTION', 'wcae_lab_minimo' );
define( 'WCAE_LABORATORIO_TEXTDOMAIN', 'aviso-envio-gratis-personalizado' );

function wcae_lab_load_textdomain() {
    load_plugin_textdomain(
        WCAE_LABORATORIO_TEXTDOMAIN,
        false,
        dirname( plugin_basename( __FILE__ ) ) . '/languages'
    );
}
add_action( 'plugins_loaded', 'wcae_lab_load_textdomain' );

function wcae_lab_activate() {
    if ( false === get_option( WCAE_LABORATORIO_OPTION, false ) ) {
        add_option( WCAE_LABORATORIO_OPTION, WCAE_MINIMO, '', 'no' );
    }
}
register_activation_hook( __FILE__, 'wcae_lab_activate' );

function wcae_lab_get_minimo() {
    return max( 1, absint( get_option( WCAE_LABORATORIO_OPTION, WCAE_MINIMO ) ) );
}

function wcae_lab_sanitize_minimo( $value ) {
    return max( 1, absint( $value ) );
}

function wcae_lab_register_settings() {
    register_setting(
        'wcae_lab_settings_group',
        WCAE_LABORATORIO_OPTION,
        array(
            'type'              => 'integer',
            'sanitize_callback' => 'wcae_lab_sanitize_minimo',
            'default'           => WCAE_MINIMO,
        )
    );

    add_settings_section(
        'wcae_lab_main_section',
        __( 'Configuración del aviso', WCAE_LABORATORIO_TEXTDOMAIN ),
        '__return_false',
        'wcae-laboratorio'
    );

    add_settings_field(
        WCAE_LABORATORIO_OPTION,
        __( 'Importe mínimo para el envío gratis', WCAE_LABORATORIO_TEXTDOMAIN ),
        'wcae_lab_render_minimo_field',
        'wcae-laboratorio',
        'wcae_lab_main_section'
    );
}
add_action( 'admin_init', 'wcae_lab_register_settings' );

function wcae_lab_render_minimo_field() {
    $value = wcae_lab_get_minimo();
    printf(
        '<input type="number" min="1" step="1" id="%1$s" name="%1$s" value="%2$s" class="small-text" /> <span>%3$s</span>',
        esc_attr( WCAE_LABORATORIO_OPTION ),
        esc_attr( $value ),
        esc_html__( 'euros', WCAE_LABORATORIO_TEXTDOMAIN )
    );
}

function wcae_lab_add_settings_page() {
    add_options_page(
        __( 'Aviso de envío gratis personalizado', WCAE_LABORATORIO_TEXTDOMAIN ),
        __( 'Aviso de envío gratis', WCAE_LABORATORIO_TEXTDOMAIN ),
        'manage_options',
        'wcae-laboratorio',
        'wcae_lab_render_settings_page'
    );
}
add_action( 'admin_menu', 'wcae_lab_add_settings_page' );

function wcae_lab_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php echo esc_html__( 'Aviso de envío gratis personalizado', WCAE_LABORATORIO_TEXTDOMAIN ); ?></h1>
        <form action="options.php" method="post">
            <?php
            settings_fields( 'wcae_lab_settings_group' );
            do_settings_sections( 'wcae-laboratorio' );
            submit_button( __( 'Guardar cambios', WCAE_LABORATORIO_TEXTDOMAIN ) );
            ?>
        </form>
    </div>
    <?php
}

function wcae_lab_enqueue_styles() {
    if ( function_exists( 'is_cart' ) && is_cart() ) {
        wp_enqueue_style(
            'wcae-laboratorio',
            plugin_dir_url( __FILE__ ) . 'assets/css/aviso-envio-gratis.css',
            array(),
            WCAE_LABORATORIO_VERSION
        );
    }
}
add_action( 'wp_enqueue_scripts', 'wcae_lab_enqueue_styles' );

function wcae_lab_mostrar_aviso() {
    if ( ! function_exists( 'WC' ) ) {
        return;
    }

    $woocommerce = WC();
    if ( ! $woocommerce || ! isset( $woocommerce->cart ) || ! $woocommerce->cart ) {
        return;
    }

    $subtotal = (float) $woocommerce->cart->get_subtotal();
    $minimo  = (float) wcae_lab_get_minimo();

    if ( $subtotal >= $minimo ) {
        // Reto 3 opcional: el mensaje alcanzado contiene una segunda frase.
        $mensaje = __( '¡Has alcanzado el envío gratis! Tu pedido ya puede continuar sin gastos de envío.', WCAE_LABORATORIO_TEXTDOMAIN );
    } else {
        $falta   = max( 0, $minimo - $subtotal );
        $mensaje = sprintf(
            __( '¡El envío gratis está cerca! Te faltan %s para conseguirlo.', WCAE_LABORATORIO_TEXTDOMAIN ),
            wc_price( $falta )
        );
    }

    echo '<p class="woocommerce-info wcae-personalizado">' . wp_kses_post( $mensaje ) . '</p>';
}
add_action( 'woocommerce_before_cart', 'wcae_lab_mostrar_aviso' );
