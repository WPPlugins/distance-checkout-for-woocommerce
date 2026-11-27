<?php

class DISTCHFO_Admin
{

    const MENU_SLUG = 'distchfo_settings';

    private $settings;

    public function __construct()
    {
        $this->settings = new DISTCHFO_Settings();
    }

    public function add_settings_page()
    {
        add_submenu_page(
            'woocommerce',
            __('Distance Checkout', 'distance-checkout-for-woocommerce'),
            __('Distance Checkout', 'distance-checkout-for-woocommerce'),
            'manage_options',
            self::MENU_SLUG,
            array($this, 'render_settings_page')
        );
    }

    public function render_settings_page()
    {
        if (! current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to access this page.', 'distance-checkout-for-woocommerce'));
        }

        if (isset($_POST['submit']) && check_admin_referer('distchfo_settings_nonce')) {
            $input = isset($_POST['distchfo_settings']) ? map_deep(wp_unslash($_POST['distchfo_settings']), 'sanitize_textarea_field') : array();
            $this->handle_settings_save($input);
        }

        include DISTCHFO_PLUGIN_DIR . 'admin/views/settings-page.php';
    }

    private function handle_settings_save($input)
    {
        $settings = $this->settings->sanitize_settings($input);
        update_option('distchfo_settings', $settings);

        add_settings_error(
            'distchfo_settings',
            'settings_updated',
            __('Settings saved successfully.', 'distance-checkout-for-woocommerce'),
            'updated'
        );
    }

    public function enqueue_admin_assets($hook_suffix)
    {
        if (strpos($hook_suffix, self::MENU_SLUG) === false) {
            return;
        }

        wp_enqueue_script(
            'distchfo-admin',
            DISTCHFO_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            DISTCHFO_PLUGIN_VERSION,
            true
        );

        wp_enqueue_style(
            'distchfo-admin',
            DISTCHFO_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            DISTCHFO_PLUGIN_VERSION
        );
    }

    public function register_plugin_action_links()
    {
        $plugin_basename = plugin_basename(DISTCHFO_PLUGIN_FILE);
        add_filter(
            'plugin_action_links_' . $plugin_basename,
            array($this, 'add_plugin_action_links'),
            10,
            1
        );
    }

    public function add_plugin_action_links($links)
    {
        $settings_url = admin_url('admin.php?page=' . self::MENU_SLUG);
        $settings_link = '<a href="' . esc_url($settings_url) . '">' . esc_html__('Settings', 'distance-checkout-for-woocommerce') . '</a>';
        array_unshift($links, $settings_link);
        return $links;
    }
}
