<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Add admin menu
function wfb_add_admin_menu() {
    add_menu_page(
        'WhatsApp Button Settings',
        'WhatsApp Button',
        'manage_options',
        'whatsapp-floating-button',
        'wfb_settings_page',
        'dashicons-whatsapp',
        30
    );
}
add_action('admin_menu', 'wfb_add_admin_menu');

// Register settings
function wfb_register_settings() {
    register_setting('wfb_settings_group', 'wfb_settings');

    add_settings_section(
        'wfb_main_section',
        'Main Settings',
        'wfb_main_section_callback',
        'whatsapp-floating-button'
    );

    add_settings_field(
        'whatsapp_number',
        'WhatsApp Number',
        'wfb_whatsapp_number_callback',
        'whatsapp-floating-button',
        'wfb_main_section'
    );

    add_settings_field(
        'default_message',
        'Default Message',
        'wfb_default_message_callback',
        'whatsapp-floating-button',
        'wfb_main_section'
    );

    add_settings_field(
        'color',
        'Button Color',
        'wfb_color_callback',
        'whatsapp-floating-button',
        'wfb_main_section'
    );

    add_settings_field(
        'position',
        'Button Position',
        'wfb_position_callback',
        'whatsapp-floating-button',
        'wfb_main_section'
    );

    add_settings_field(
        'position_offset_top',
        'Position Offset Top (px)',
        'wfb_position_offset_top_callback',
        'whatsapp-floating-button',
        'wfb_main_section'
    );

    add_settings_field(
        'position_offset_bottom',
        'Position Offset Bottom (px)',
        'wfb_position_offset_bottom_callback',
        'whatsapp-floating-button',
        'wfb_main_section'
    );

    add_settings_field(
        'position_offset_left',
        'Position Offset Left (px)',
        'wfb_position_offset_left_callback',
        'whatsapp-floating-button',
        'wfb_main_section'
    );

    add_settings_field(
        'position_offset_right',
        'Position Offset Right (px)',
        'wfb_position_offset_right_callback',
        'whatsapp-floating-button',
        'wfb_main_section'
    );

    add_settings_field(
        'size',
        'Button Size (px)',
        'wfb_size_callback',
        'whatsapp-floating-button',
        'wfb_main_section'
    );

    add_settings_field(
        'hover_effect',
        'Hover Effect',
        'wfb_hover_effect_callback',
        'whatsapp-floating-button',
        'wfb_main_section'
    );
}
add_action('admin_init', 'wfb_register_settings');

// Settings page callback
function wfb_settings_page() {
    ?>
    <div class="wrap">
        <h1>WhatsApp Floating Button Settings</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('wfb_settings_group');
            do_settings_sections('whatsapp-floating-button');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

// Section callback
function wfb_main_section_callback() {
    echo '<p>Configure your WhatsApp floating button settings below.</p>';
}

// Field callbacks
function wfb_whatsapp_number_callback() {
    $options = get_option('wfb_settings');
    $value = isset($options['whatsapp_number']) ? $options['whatsapp_number'] : '12345687';
    echo '<input type="text" name="wfb_settings[whatsapp_number]" value="' . esc_attr($value) . '" placeholder="12345678" />';
    echo '<p class="description">Enter the WhatsApp number in international format without + or spaces (e.g., 12345678).</p>';
}

function wfb_default_message_callback() {
    $options = get_option('wfb_settings');
    $value = isset($options['default_message']) ? $options['default_message'] : 'Hello! I\'d like to know more about your services.';
    echo '<textarea name="wfb_settings[default_message]" rows="3" cols="50">' . esc_textarea($value) . '</textarea>';
    echo '<p class="description">The default message that will be pre-filled when users click the button.</p>';
}

function wfb_color_callback() {
    $options = get_option('wfb_settings');
    $value = isset($options['color']) ? $options['color'] : '#25d366';
    echo '<input type="color" name="wfb_settings[color]" value="' . esc_attr($value) . '" />';
    echo '<p class="description">Choose the background color for the WhatsApp button.</p>';
}

function wfb_position_callback() {
    $options = get_option('wfb_settings');
    $value = isset($options['position']) ? $options['position'] : 'bottom-right';
    $positions = array(
        'bottom-right' => 'Bottom Right',
        'bottom-left' => 'Bottom Left',
        'top-right' => 'Top Right',
        'top-left' => 'Top Left'
    );
    echo '<select name="wfb_settings[position]">';
    foreach ($positions as $key => $label) {
        echo '<option value="' . esc_attr($key) . '" ' . selected($value, $key, false) . '>' . esc_html($label) . '</option>';
    }
    echo '</select>';
    echo '<p class="description">Select the base position of the floating button.</p>';
}

function wfb_position_offset_top_callback() {
    $options = get_option('wfb_settings');
    $value = isset($options['position_offset_top']) ? $options['position_offset_top'] : '';
    echo '<input type="number" name="wfb_settings[position_offset_top]" value="' . esc_attr($value) . '" min="0" max="1000" step="1" />';
    echo '<p class="description">Additional offset from top in pixels (leave empty for default).</p>';
}

function wfb_position_offset_bottom_callback() {
    $options = get_option('wfb_settings');
    $value = isset($options['position_offset_bottom']) ? $options['position_offset_bottom'] : '';
    echo '<input type="number" name="wfb_settings[position_offset_bottom]" value="' . esc_attr($value) . '" min="0" max="1000" step="1" />';
    echo '<p class="description">Additional offset from bottom in pixels (leave empty for default).</p>';
}

function wfb_position_offset_left_callback() {
    $options = get_option('wfb_settings');
    $value = isset($options['position_offset_left']) ? $options['position_offset_left'] : '';
    echo '<input type="number" name="wfb_settings[position_offset_left]" value="' . esc_attr($value) . '" min="0" max="1000" step="1" />';
    echo '<p class="description">Additional offset from left in pixels (leave empty for default).</p>';
}

function wfb_position_offset_right_callback() {
    $options = get_option('wfb_settings');
    $value = isset($options['position_offset_right']) ? $options['position_offset_right'] : '';
    echo '<input type="number" name="wfb_settings[position_offset_right]" value="' . esc_attr($value) . '" min="0" max="1000" step="1" />';
    echo '<p class="description">Additional offset from right in pixels (leave empty for default).</p>';
}

function wfb_size_callback() {
    $options = get_option('wfb_settings');
    $value = isset($options['size']) ? $options['size'] : '60';
    echo '<input type="number" name="wfb_settings[size]" value="' . esc_attr($value) . '" min="40" max="100" step="5" />';
    echo '<p class="description">Set the size of the button in pixels (40-100).</p>';
}

function wfb_hover_effect_callback() {
    $options = get_option('wfb_settings');
    $value = isset($options['hover_effect']) ? $options['hover_effect'] : 'scale';
    $effects = array(
        'scale' => 'Scale Up',
        'bounce' => 'Bounce',
        'pulse' => 'Pulse',
        'none' => 'None'
    );
    echo '<select name="wfb_settings[hover_effect]">';
    foreach ($effects as $key => $label) {
        echo '<option value="' . esc_attr($key) . '" ' . selected($value, $key, false) . '>' . esc_html($label) . '</option>';
    }
    echo '</select>';
    echo '<p class="description">Choose the hover effect for the button.</p>';
}