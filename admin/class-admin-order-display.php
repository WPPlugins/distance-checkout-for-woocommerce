<?php

class DISTCHFO_Admin_Order_Display
{

    /**
     * @var bool Prevent duplicate DISTCHFO output in the same request
     */
    private $distchfo_output_rendered = false;

    /**
     * Register admin hooks for order display
     */
    public function register_hooks($loader)
    {
        $loader->add_action('add_meta_boxes', $this, 'register_metabox');
        $loader->add_action('add_meta_boxes_shop_order', $this, 'register_metabox');
    }

    /**
     * Register the DISTCHFO metabox on order screen
     * Compatible with both HPOS and legacy post editing
     */
    public function register_metabox()
    {
        // Legacy shop_order post type
        add_meta_box(
            'distchfo_order_data',
            __('DISTCHFO Calculation Details', 'distance-checkout-for-woocommerce'),
            array($this, 'render_metabox'),
            'shop_order',
            'normal',
            'default'
        );

        // HPOS-specific additional screen id; may be used by some WooCommerce versions
        if (function_exists('wc_get_page_screen_id')) {
            add_meta_box(
                'distchfo_order_data',
                __('DISTCHFO Calculation Details', 'distance-checkout-for-woocommerce'),
                array($this, 'render_metabox'),
                wc_get_page_screen_id('shop-order'),
                'normal',
                'default'
            );
        }
    }

    /**
     * Render the DISTCHFO order metabox
     *
     * @param object|WC_Order|null $post WP_Post object (legacy) or WC_Order or null (HPOS)
     */
    public function render_metabox($post = null)
    {
        if ($this->distchfo_output_rendered) {
            return;
        }

        // Get order object from post/order object/global context
        $order = $this->get_order_from_context($post);

        if (! $order) {
            echo '<p>' . esc_html__('Unable to load order data.', 'distance-checkout-for-woocommerce') . '</p>';
            return;
        }

        $this->distchfo_output_rendered = true;
        $this->render_distchfo_block($order);
    }

    /**
     * Render the DISTCHFO block content for an order
     *
     * @param WC_Order $order
     */
    private function render_distchfo_block($order)
    {
        // Check if DISTCHFO meta exists on this order
        if (! $this->has_distchfo_meta($order)) {
            echo '<p>' . esc_html__('No DISTCHFO calculation data stored for this order.', 'distance-checkout-for-woocommerce') . '</p>';
            return;
        }

        // Fetch all DISTCHFO meta fields
        $distchfo_data = $this->fetch_distchfo_data($order);

        // Render the data in a table format
        $this->render_distchfo_table($distchfo_data);
    }

    /**
     * Get order object from context (legacy post or HPOS)
     *
     * @param object $post WP_Post object or null
     * @return WC_Order|false
     */
    private function get_order_from_context($post = null)
    {
        global $post;

        // Accept a WC_Order object directly
        if ($post instanceof WC_Order) {
            return $post;
        }

        // If post is provided and is a WP_Post object
        if ($post && isset($post->ID)) {
            return wc_get_order($post->ID);
        }

        // If global post is available
        if (isset($post) && is_object($post) && property_exists($post, 'ID')) {
            return wc_get_order($post->ID);
        }

        // Try to get from request parameters (HPOS)
        if (isset($_GET['id'])) { // phpcs:ignore WordPress.Security.NonceVerification
            $order_id = absint($_GET['id']); // phpcs:ignore WordPress.Security.NonceVerification
            return wc_get_order($order_id);
        }

        return false;
    }

    /**
     * Check if order has DISTCHFO meta fields
     *
     * @param WC_Order $order
     * @return bool
     */
    private function has_distchfo_meta($order)
    {
        return (bool) DISTCHFO_Order_Meta::read($order, 'fulfillment_method');
    }

    /**
     * Fetch all DISTCHFO meta from order
     *
     * @param WC_Order $order
     * @return array
     */
    private function fetch_distchfo_data($order)
    {
        return array(
            'fulfillment_method'   => DISTCHFO_Order_Meta::read($order, 'fulfillment_method'),
            'store_id'             => DISTCHFO_Order_Meta::read($order, 'store_id'),
            'store_name'           => DISTCHFO_Order_Meta::read($order, 'store_name'),
            'store_address'        => DISTCHFO_Order_Meta::read($order, 'store_address'),
            'customer_address'     => DISTCHFO_Order_Meta::read($order, 'customer_address'),
            'distance_miles'       => DISTCHFO_Order_Meta::read($order, 'distance_miles'),
            'shipping_amount'      => DISTCHFO_Order_Meta::read($order, 'shipping_amount'),
            'sales_tax_amount'     => DISTCHFO_Order_Meta::read($order, 'sales_tax_amount'),
            'shipping_tax_amount'  => DISTCHFO_Order_Meta::read($order, 'shipping_tax_amount'),
            'tax_rate'             => DISTCHFO_Order_Meta::read($order, 'tax_rate'),
            'tax_source_type'      => DISTCHFO_Order_Meta::read($order, 'tax_source_type'),
            'calculation_success'  => DISTCHFO_Order_Meta::read($order, 'calculation_success'),
            'calculation_message'  => DISTCHFO_Order_Meta::read($order, 'calculation_message'),
            'calculation_mode'     => DISTCHFO_Order_Meta::read($order, 'calculation_mode'),
            'mock_scenario'        => DISTCHFO_Order_Meta::read($order, 'mock_scenario'),
            'tax_fallback_used'    => DISTCHFO_Order_Meta::read($order, 'tax_fallback_used'),
        );
    }

    /**
     * Format and display DISTCHFO data in table format
     *
     * @param array $distchfo_data
     */
    private function render_distchfo_table($distchfo_data)
    {
        $fulfillment_method = $this->get_safe_value($distchfo_data['fulfillment_method']);
        $is_delivery         = 'delivery' === $fulfillment_method;
        $is_pickup           = 'pickup' === $fulfillment_method;

        echo '<table class="distchfo-order-data-table" style="width: 100%; border-collapse: collapse;">';

        // Core fulfillment info
        echo '<tr>';
        echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold; width: 30%;">' . esc_html__('Fulfillment Method', 'distance-checkout-for-woocommerce') . '</th>';
        echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . esc_html(ucfirst($fulfillment_method)) . '</td>';
        echo '</tr>';

        // Store information (relevant for both delivery and pickup)
        echo '<tr>';
        echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">' . esc_html__('Store ID', 'distance-checkout-for-woocommerce') . '</th>';
        echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . esc_html($this->get_safe_value($distchfo_data['store_id'])) . '</td>';
        echo '</tr>';

        echo '<tr>';
        echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">' . esc_html__('Store Name', 'distance-checkout-for-woocommerce') . '</th>';
        echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . esc_html($this->get_safe_value($distchfo_data['store_name'])) . '</td>';
        echo '</tr>';

        // Store & Customer Address (delivery only)
        if ($is_delivery) {
            echo '<tr>';
            echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;" valign="top">' . esc_html__('Store Address', 'distance-checkout-for-woocommerce') . '</th>';
            echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . wp_kses_post($this->format_address($distchfo_data['store_address'])) . '</td>';
            echo '</tr>';

            echo '<tr>';
            echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;" valign="top">' . esc_html__('Customer Address', 'distance-checkout-for-woocommerce') . '</th>';
            echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . wp_kses_post($this->format_address($distchfo_data['customer_address'])) . '</td>';
            echo '</tr>';

            // Distance and shipping (delivery only)
            echo '<tr>';
            echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">' . esc_html__('Distance', 'distance-checkout-for-woocommerce') . '</th>';
            echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . esc_html($this->get_distance_display($distchfo_data['distance_miles'])) . '</td>';
            echo '</tr>';

            echo '<tr>';
            echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">' . esc_html__('Shipping Amount', 'distance-checkout-for-woocommerce') . '</th>';
            echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . wp_kses_post($this->format_money($distchfo_data['shipping_amount'])) . '</td>';
            echo '</tr>';

            // Tax info
            echo '<tr>';
            echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">' . esc_html__('Tax Rate', 'distance-checkout-for-woocommerce') . '</th>';
            echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . esc_html($this->get_tax_rate_display($distchfo_data['tax_rate'])) . '</td>';
            echo '</tr>';

            echo '<tr>';
            echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">' . esc_html__('Sales Tax Amount', 'distance-checkout-for-woocommerce') . '</th>';
            echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . wp_kses_post($this->format_money($distchfo_data['sales_tax_amount'])) . '</td>';
            echo '</tr>';

            echo '<tr>';
            echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">' . esc_html__('Shipping Tax Amount', 'distance-checkout-for-woocommerce') . '</th>';
            echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . wp_kses_post($this->format_money($distchfo_data['shipping_tax_amount'])) . '</td>';
            echo '</tr>';

            echo '<tr>';
            echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">' . esc_html__('Tax Source', 'distance-checkout-for-woocommerce') . '</th>';
            echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . esc_html(ucfirst(str_replace('_', ' ', $distchfo_data['tax_source_type']))) . '</td>';
            echo '</tr>';
        } elseif ($is_pickup) {
            // Pickup note: shipping not required
            echo '<tr>';
            echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">' . esc_html__('Shipping Required', 'distance-checkout-for-woocommerce') . '</th>';
            echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . esc_html__('No', 'distance-checkout-for-woocommerce') . '</td>';
            echo '</tr>';
        }

        // Calculation status (both delivery and pickup)
        echo '<tr>';
        echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">' . esc_html__('Calculation Success', 'distance-checkout-for-woocommerce') . '</th>';
        echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">';
        echo $distchfo_data['calculation_success'] ? esc_html__('Yes', 'distance-checkout-for-woocommerce') : esc_html__('No', 'distance-checkout-for-woocommerce');
        echo '</td>';
        echo '</tr>';

        if ($distchfo_data['calculation_message']) {
            echo '<tr>';
            echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;" valign="top">' . esc_html__('Calculation Message', 'distance-checkout-for-woocommerce') . '</th>';
            echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . esc_html($distchfo_data['calculation_message']) . '</td>';
            echo '</tr>';
        }

        // Tax fallback status
        if ('yes' === $distchfo_data['tax_fallback_used']) {
            echo '<tr style="background-color: #fff3cd;">';
            echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold; color: #856404;">⚠️ ' . esc_html__('Tax Fallback Used', 'distance-checkout-for-woocommerce') . '</th>';
            echo '<td style="padding: 8px; border-bottom: 1px solid #ddd; color: #856404;">' . esc_html__('Tax could not be automatically calculated. Manual review may be needed.', 'distance-checkout-for-woocommerce') . '</td>';
            echo '</tr>';
        }

        // Calculation mode & scenario (debug info)
        echo '<tr>';
        echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">' . esc_html__('Calculation Mode', 'distance-checkout-for-woocommerce') . '</th>';
        echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . esc_html(ucfirst($distchfo_data['calculation_mode'])) . '</td>';
        echo '</tr>';

        if ($distchfo_data['mock_scenario']) {
            echo '<tr>';
            echo '<th style="text-align: left; padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">' . esc_html__('Mock Scenario', 'distance-checkout-for-woocommerce') . '</th>';
            echo '<td style="padding: 8px; border-bottom: 1px solid #ddd;">' . esc_html(ucfirst(str_replace('_', ' ', $distchfo_data['mock_scenario']))) . '</td>';
            echo '</tr>';
        }

        echo '</table>';
    }

    /**
     * Get safe display value
     *
     * @param mixed $value
     * @return string
     */
    private function get_safe_value($value)
    {
        if (empty($value) || is_null($value)) {
            return '—';
        }
        return (string) $value;
    }

    /**
     * Format address from JSON or array
     *
     * @param mixed $address JSON string or array
     * @return string
     */
    private function format_address($address)
    {
        if (empty($address)) {
            return '<em>—</em>';
        }

        // If it's a JSON string, decode it
        if (is_string($address)) {
            $address = json_decode($address, true);
        }

        if (! is_array($address)) {
            return '<em>—</em>';
        }

        // Build address string from components
        $parts = array();
        if (! empty($address['street'])) {
            $parts[] = $address['street'];
        }
        if (! empty($address['city'])) {
            $parts[] = $address['city'];
        }
        if (! empty($address['state'])) {
            $parts[] = $address['state'];
        }
        if (! empty($address['zip'])) {
            $parts[] = $address['zip'];
        }
        if (! empty($address['country'])) {
            $parts[] = $address['country'];
        }

        if (empty($parts)) {
            return '<em>—</em>';
        }

        return esc_html(implode(', ', $parts));
    }

    /**
     * Format distance display
     *
     * @param mixed $distance
     * @return string
     */
    private function get_distance_display($distance)
    {
        if (empty($distance) || is_null($distance)) {
            return '—';
        }
        return (float) $distance . ' ' . esc_html__('miles', 'distance-checkout-for-woocommerce');
    }

    /**
     * Format tax rate display
     *
     * @param mixed $tax_rate
     * @return string
     */
    private function get_tax_rate_display($tax_rate)
    {
        if (empty($tax_rate) || is_null($tax_rate)) {
            return '—';
        }
        return (float) $tax_rate . '%';
    }

    /**
     * Format money values as plain readable text.
     *
     * @param mixed $amount
     * @return string
     */
    private function format_money($amount)
    {
        if ($amount === '' || $amount === null || $amount === false || ! is_numeric($amount)) {
            return '—';
        }

        $formatted = wc_price((float) $amount);

        // Strip HTML tags to avoid escaped markup output in admin table and keep clean text value
        return esc_html(trim(wp_strip_all_tags($formatted)));
    }
}
