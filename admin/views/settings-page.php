<?php

if (! defined('ABSPATH')) {
    exit;
}

$distchfo_settings = new DISTCHFO_Settings();
$distchfo_current_settings = $distchfo_settings->get_all_settings();

?>

<div class="wrap distchfo-settings-wrap">
    <h1><?php echo esc_html__('Distance Checkout for WooCommerce Settings', 'distance-checkout-for-woocommerce'); ?></h1>

    <?php settings_errors('distchfo_settings'); ?>

    <form method="post" action="">
        <?php wp_nonce_field('distchfo_settings_nonce'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="distchfo-google-maps-api-key">
                        <?php echo esc_html__('Google Frontend API Key', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <input
                        type="password"
                        id="distchfo-google-maps-api-key"
                        name="distchfo_settings[google_maps_api_key]"
                        value="<?php echo esc_attr($distchfo_current_settings['google_maps_api_key']); ?>"
                        class="regular-text" />
                    <p class="description">
                        <?php echo esc_html__('Used for checkout address autocomplete.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-google-maps-server-api-key">
                        <?php echo esc_html__('Google Backend API Key', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <input
                        type="password"
                        id="distchfo-google-maps-server-api-key"
                        name="distchfo_settings[google_maps_server_api_key]"
                        value="<?php echo esc_attr($distchfo_current_settings['google_maps_server_api_key']); ?>"
                        class="regular-text" />
                    <p class="description">
                        <?php echo esc_html__('Used for Geocoding and Distance Matrix requests from the server.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-tax-api-key">
                        <?php echo esc_html__('RapidAPI Tax API Key', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <input
                        type="password"
                        id="distchfo-tax-api-key"
                        name="distchfo_settings[tax_api_key]"
                        value="<?php echo esc_attr($distchfo_current_settings['tax_api_key']); ?>"
                        class="regular-text" />
                    <p class="description">
                        <?php echo esc_html__('Your RapidAPI key for Sales Tax Rates API. Get it from RapidAPI.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-store-address">
                        <?php echo esc_html__('Store Address', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <textarea
                        id="distchfo-store-address"
                        name="distchfo_settings[store_address]"
                        rows="4"
                        class="large-text"><?php echo esc_textarea($distchfo_current_settings['store_address']); ?></textarea>
                    <p class="description">
                        <?php echo esc_html__('Full address of your main store location.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-rate-per-mile">
                        <?php echo esc_html__('Rate per Mile', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <input
                        type="number"
                        id="distchfo-rate-per-mile"
                        name="distchfo_settings[rate_per_mile]"
                        value="<?php echo esc_attr($distchfo_current_settings['rate_per_mile']); ?>"
                        step="0.01"
                        min="0"
                        class="small-text" />
                    <p class="description">
                        <?php echo esc_html__('Shipping cost per mile.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-base-fee">
                        <?php echo esc_html__('Base Shipping Fee', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <input
                        type="number"
                        id="distchfo-base-fee"
                        name="distchfo_settings[base_fee]"
                        value="<?php echo esc_attr($distchfo_current_settings['base_fee']); ?>"
                        step="0.01"
                        min="0"
                        class="small-text" />
                    <p class="description">
                        <?php echo esc_html__('Base fee applied to all deliveries.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-minimum-shipping">
                        <?php echo esc_html__('Minimum Shipping Cost', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <input
                        type="number"
                        id="distchfo-minimum-shipping"
                        name="distchfo_settings[minimum_shipping]"
                        value="<?php echo esc_attr($distchfo_current_settings['minimum_shipping']); ?>"
                        step="0.01"
                        min="0"
                        class="small-text" />
                    <p class="description">
                        <?php echo esc_html__('Minimum shipping cost threshold.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-rounding-step">
                        <?php echo esc_html__('Rounding Step', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <input
                        type="number"
                        id="distchfo-rounding-step"
                        name="distchfo_settings[rounding_step]"
                        value="<?php echo esc_attr($distchfo_current_settings['rounding_step']); ?>"
                        step="1"
                        min="1"
                        class="small-text" />
                    <p class="description">
                        <?php echo esc_html__('Round up to the nearest whole dollar amount. For example, 5 rounds up to the nearest $5.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-maximum-delivery-distance">
                        <?php echo esc_html__('Maximum Delivery Distance (miles)', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <input
                        type="number"
                        id="distchfo-maximum-delivery-distance"
                        name="distchfo_settings[maximum_delivery_distance]"
                        value="<?php echo esc_attr($distchfo_current_settings['maximum_delivery_distance']); ?>"
                        min="1"
                        class="small-text" />
                    <p class="description">
                        <?php echo esc_html__('Maximum distance for delivery option availability.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-out-of-delivery-area-message">
                        <?php echo esc_html__('Out of delivery area message', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <textarea
                        id="distchfo-out-of-delivery-area-message"
                        name="distchfo_settings[out_of_delivery_area_message]"
                        rows="3"
                        class="large-text"><?php echo esc_textarea($distchfo_current_settings['out_of_delivery_area_message']); ?></textarea>
                    <p class="description">
                        <?php echo esc_html__('Shown to customers when their address is outside the allowed delivery distance. Leave empty to use the default message.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-taxable-shipping">
                        <?php echo esc_html__('Taxable Shipping', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <input
                        type="checkbox"
                        id="distchfo-taxable-shipping"
                        name="distchfo_settings[taxable_shipping]"
                        value="yes"
                        <?php checked($distchfo_current_settings['taxable_shipping'], 'yes'); ?> />
                    <label for="distchfo-taxable-shipping">
                        <?php echo esc_html__('Enable tax calculation on shipping costs.', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-debug-mode">
                        <?php echo esc_html__('Debug Mode', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <input
                        type="checkbox"
                        id="distchfo-debug-mode"
                        name="distchfo_settings[debug_mode]"
                        value="yes"
                        <?php checked($distchfo_current_settings['debug_mode'], 'yes'); ?> />
                    <label for="distchfo-debug-mode">
                        <?php echo esc_html__('Enable debug logging.', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-api-timeout">
                        <?php echo esc_html__('API Timeout (seconds)', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <input
                        type="number"
                        id="distchfo-api-timeout"
                        name="distchfo_settings[api_timeout]"
                        value="<?php echo esc_attr($distchfo_current_settings['api_timeout']); ?>"
                        min="1"
                        class="small-text" />
                    <p class="description">
                        <?php echo esc_html__('Timeout in seconds for external API requests.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-fallback-mode">
                        <?php echo esc_html__('Fallback Mode', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <select
                        id="distchfo-fallback-mode"
                        name="distchfo_settings[fallback_mode]"
                        class="regular-text">
                        <option value="block_checkout" <?php selected($distchfo_current_settings['fallback_mode'], 'block_checkout'); ?>>
                            <?php echo esc_html__('Block Checkout', 'distance-checkout-for-woocommerce'); ?>
                        </option>
                        <option value="hide_delivery" <?php selected($distchfo_current_settings['fallback_mode'], 'hide_delivery'); ?>>
                            <?php echo esc_html__('Hide Delivery Option', 'distance-checkout-for-woocommerce'); ?>
                        </option>
                        <option value="manual_review" <?php selected($distchfo_current_settings['fallback_mode'], 'manual_review'); ?>>
                            <?php echo esc_html__('Manual Review', 'distance-checkout-for-woocommerce'); ?>
                        </option>
                    </select>
                    <p class="description">
                        <?php echo esc_html__('Behavior when distance/tax service is unavailable.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-calculation-mode">
                        <?php echo esc_html__('Calculation Mode', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <select
                        id="distchfo-calculation-mode"
                        name="distchfo_settings[calculation_mode]"
                        class="regular-text">
                        <option value="live" <?php selected($distchfo_current_settings['calculation_mode'], 'live'); ?>>
                            <?php echo esc_html__('Live API', 'distance-checkout-for-woocommerce'); ?>
                        </option>
                        <option value="mock" <?php selected($distchfo_current_settings['calculation_mode'], 'mock'); ?>>
                            <?php echo esc_html__('Mock Data', 'distance-checkout-for-woocommerce'); ?>
                        </option>
                    </select>
                    <p class="description">
                        <?php echo esc_html__('Choose between live API calculations or mock data for testing.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="distchfo-mock-scenario">
                        <?php echo esc_html__('Mock Scenario', 'distance-checkout-for-woocommerce'); ?>
                    </label>
                </th>
                <td>
                    <select
                        id="distchfo-mock-scenario"
                        name="distchfo_settings[mock_scenario]"
                        class="regular-text">
                        <option value="happy_path" <?php selected($distchfo_current_settings['mock_scenario'], 'happy_path'); ?>>
                            <?php echo esc_html__('Happy Path (delivery succeeds)', 'distance-checkout-for-woocommerce'); ?>
                        </option>
                        <option value="incomplete_address" <?php selected($distchfo_current_settings['mock_scenario'], 'incomplete_address'); ?>>
                            <?php echo esc_html__('Incomplete Address', 'distance-checkout-for-woocommerce'); ?>
                        </option>
                        <option value="out_of_delivery_zone" <?php selected($distchfo_current_settings['mock_scenario'], 'out_of_delivery_zone'); ?>>
                            <?php echo esc_html__('Out of Delivery Zone', 'distance-checkout-for-woocommerce'); ?>
                        </option>
                        <option value="api_failure" <?php selected($distchfo_current_settings['mock_scenario'], 'api_failure'); ?>>
                            <?php echo esc_html__('API Failure', 'distance-checkout-for-woocommerce'); ?>
                        </option>
                    </select>
                    <p class="description">
                        <?php echo esc_html__('Active only when Calculation Mode is set to Mock Data.', 'distance-checkout-for-woocommerce'); ?>
                    </p>
                    <div class="inside distchfo-mock-legend" style="margin-top:1em;padding:0.8em 1em;border-left:4px solid #0073aa;background:#f1f1f1;">
                        <strong><?php echo esc_html__('Mock Mode Quick Guide', 'distance-checkout-for-woocommerce'); ?></strong>
                        <p style="margin:0.5em 0 0;">
                            <?php echo esc_html__('Mock mode uses real plugin inputs for business logic (Rate per Mile, Base Fee, Minimum Shipping, Rounding, Max Distance, Store Address, fulfillment method, checkout/session data). Only provider responses are simulated.', 'distance-checkout-for-woocommerce'); ?>
                        </p>
                        <p style="margin:0.5em 0 0;"><small><?php echo esc_html__('Scenario behavior:', 'distance-checkout-for-woocommerce'); ?></small></p>
                        <ul style="margin:0.25em 0 0 1em; padding:0; list-style-type: disc;">
                            <li><?php echo esc_html__('Happy Path — distance and tax provider responses succeed', 'distance-checkout-for-woocommerce'); ?></li>
                            <li><?php echo esc_html__('Incomplete Address — address validation fails in provider path', 'distance-checkout-for-woocommerce'); ?></li>
                            <li><?php echo esc_html__('Out of Delivery Zone — distance provider returns 100 miles (beyond max)', 'distance-checkout-for-woocommerce'); ?></li>
                            <li><?php echo esc_html__('API Failure — provider response is simulated as failure', 'distance-checkout-for-woocommerce'); ?></li>
                        </ul>
                        <p style="margin:0.5em 0 0;"><small><?php echo esc_html__('Example built-in mock defaults: happy_path distance = 12 mi, out_of_delivery_zone distance = 100 mi, delivery tax=8.25%, pickup tax=7.75%', 'distance-checkout-for-woocommerce'); ?></small></p>
                    </div>
                </td>
            </tr>
        </table>

        <?php submit_button(); ?>
    </form>
</div>