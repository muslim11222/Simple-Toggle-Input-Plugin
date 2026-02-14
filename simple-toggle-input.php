<?php
/*
Plugin Name: Simple Toggle Input
Description: Admin toggle 
Version: 1.0.0
Author: Muslim
*/

if ( ! defined('ABSPATH') ) exit;

class Simple_Toggle_Input_Plugin {

    const OPTION_NAME = 'sti_input_status';

    public function __construct() {
        add_action('admin_menu', [$this, 'add_admin_page']);
        add_action('admin_post_sti_save_toggle', [$this, 'save_toggle_setting']);
        add_shortcode('sti_input', [$this, 'render_shortcode']);
    }

    // Admin Menu
    public function add_admin_page() {
        add_menu_page(
            'Simple Toggle Input',
            'Toggle Input',
            'manage_options',
            'sti-toggle-input',
            [$this, 'admin_page_html'],
            'dashicons-admin-generic'
        );
    }

    // Admin Page HTML
    public function admin_page_html() {
        $status = get_option(self::OPTION_NAME, 'enabled');
        ?>
        <div class="wrap">
            <h1>Toggle Frontend Input</h1>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <?php wp_nonce_field('sti_toggle_action','sti_toggle_nonce'); ?>
                <input type="hidden" name="action" value="sti_save_toggle">
                <label>
                    <input type="checkbox" name="sti_toggle" <?php checked($status, 'enabled'); ?>>
                    Enable Frontend Input
                </label>
                <p><input type="submit" class="button button-primary" value="Save"></p>
            </form>
        </div>
        <?php
    }

    // Save toggle
    public function save_toggle_setting() {
        if (!current_user_can('manage_options')) wp_die('Permission denied!');
        if (!isset($_POST['sti_toggle_nonce']) || !wp_verify_nonce(sanitize_text_field($_POST['sti_toggle_nonce']), 'sti_toggle_action')) {
            wp_die('Security check failed!');
        }

        $new_status = isset($_POST['sti_toggle']) ? 'enabled' : 'disabled';
        update_option(self::OPTION_NAME, $new_status);

        wp_safe_redirect(admin_url('admin.php?page=sti-toggle-input&updated=1'));
        exit;
    }

    // Shortcode
    public function render_shortcode() {
        $status = get_option(self::OPTION_NAME, 'enabled');
        if ($status !== 'enabled') return ''; // hide input if disabled

        return '<input type="text" name="simple_input" placeholder="Type here..." />';
    }
}

// Initialize plugin
new Simple_Toggle_Input_Plugin();
