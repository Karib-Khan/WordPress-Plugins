<?php
/**
 * Plugin Name: WhatsApp Floating Button
 * Plugin URI: https://example.com/whatsapp-floating-button
 * Description: A customizable floating WhatsApp button for WordPress sites.
 * Version: 1.0.0
 * Author: Karib Khan
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: whatsapp-floating-button
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('WFB_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WFB_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include admin settings
require_once WFB_PLUGIN_DIR . 'includes/admin-settings.php';

// Enqueue scripts and styles
function wfb_enqueue_assets() {
    wp_enqueue_style('wfb-styles', WFB_PLUGIN_URL . 'assets/css/whatsapp-button.css', array(), '1.0.0');
    wp_enqueue_script('wfb-script', WFB_PLUGIN_URL . 'assets/js/whatsapp-button.js', array('jquery'), '1.0.0', true);

    // Pass settings to JavaScript
    $options = get_option('wfb_settings');
    wp_localize_script('wfb-script', 'wfbSettings', array(
        'whatsappNumber' => isset($options['whatsapp_number']) ? $options['whatsapp_number'] : '1234567890',
        'defaultMessage' => isset($options['default_message']) ? $options['default_message'] : 'Hello! I\'d like to know more about your services.',
        'position' => isset($options['position']) ? $options['position'] : 'bottom-right',
        'positionOffsetTop' => isset($options['position_offset_top']) ? $options['position_offset_top'] : '',
        'positionOffsetBottom' => isset($options['position_offset_bottom']) ? $options['position_offset_bottom'] : '',
        'positionOffsetLeft' => isset($options['position_offset_left']) ? $options['position_offset_left'] : '',
        'positionOffsetRight' => isset($options['position_offset_right']) ? $options['position_offset_right'] : '',
    ));
}
add_action('wp_enqueue_scripts', 'wfb_enqueue_assets');

// Output the floating button
function wfb_output_button() {
    $options = get_option('wfb_settings');
    $position = isset($options['position']) ? $options['position'] : 'bottom-right';
    $size = isset($options['size']) ? $options['size'] : '60';
    $color = isset($options['color']) ? $options['color'] : '#25d366';
    $hover_effect = isset($options['hover_effect']) ? $options['hover_effect'] : 'scale';

    echo '<div class="whatsapp-float whatsapp-' . esc_attr($position) . '" id="whatsappButton" title="Chat on WhatsApp" data-size="' . esc_attr($size) . '" data-color="' . esc_attr($color) . '" data-hover="' . esc_attr($hover_effect) . '">';
    echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="32" height="32" fill="#fff">';
    echo '<path d="M16 0C7.163 0 0 6.477 0 14.457c0 2.555.73 5.005 2.112 7.172L.133 31.999l10.551-2.782c1.97.545 4.028.822 6.067.822 8.837 0 16-6.477 16-14.457C32 6.477 24.837 0 16 0zm0 27.698c-1.795 0-3.584-.251-5.316-.746l-.381-.108-6.261 1.648 1.67-5.948-.249-.381C4.458 20.197 3.6 17.366 3.6 14.457 3.6 8.036 9.11 2.992 16 2.992c6.89 0 12.4 5.044 12.4 11.465 0 6.42-5.51 11.465-12.4 11.465z"/>';
    echo '<path d="M23.64 18.885c-.392-.197-2.314-1.146-2.674-1.277-.36-.132-.623-.197-.884.198-.261.395-1.015 1.276-1.245 1.54-.23.263-.46.296-.852.099-.392-.198-1.657-.592-3.157-1.886-1.167-1.022-1.955-2.282-2.186-2.677-.23-.395-.024-.608.173-.804.177-.176.392-.46.588-.69.197-.23.262-.395.393-.658.132-.263.066-.494-.033-.691-.099-.197-.884-2.132-1.21-2.922-.319-.766-.64-.662-.884-.675l-.753-.014c-.23 0-.607.086-.926.412-.319.328-1.216 1.187-1.216 2.895 0 1.708 1.245 3.359 1.419 3.593.174.234 2.45 3.874 5.934 5.253.83.359 1.478.573 1.983.733.833.266 1.59.228 2.187.139.667-.1 2.314-.946 2.643-1.86.328-.914.328-1.697.23-1.86-.099-.164-.36-.263-.753-.46z"/>';
    echo '</svg>';
    echo '</div>';
}
add_action('wp_footer', 'wfb_output_button');