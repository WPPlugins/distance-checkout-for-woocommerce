<?php

/**
 * Store Selector Template for Checkout
 *
 * Displays a store selector for pickup, or a static store address when only one store exists.
 *
 * @package WooDistanceCheckout
 * @var array $distchfo_available_stores Array of stores with id, name, address keys
 * @var int $distchfo_selected_store Currently selected store ID
 */

if (! defined('ABSPATH')) {
    exit;
}

$distchfo_store_count = count($distchfo_available_stores);
$distchfo_single_store = 1 === $distchfo_store_count ? reset($distchfo_available_stores) : null;
?>
<div id="distchfo-store-selector" class="distchfo-store-selector <?php echo $distchfo_is_pickup ? 'distchfo-store-selector--visible' : 'distchfo-store-selector--hidden'; ?>">
    <h3><?php echo 1 === $distchfo_store_count ? esc_html__('Pickup Location', 'distance-checkout-for-woocommerce') : esc_html__('Select Pickup Store', 'distance-checkout-for-woocommerce'); ?></h3>

    <?php if (empty($distchfo_available_stores)) : ?>
        <p class="distchfo-store-selector-message"><?php esc_html_e('No pickup store configured.', 'distance-checkout-for-woocommerce'); ?></p>
    <?php elseif (1 === $distchfo_store_count) : ?>
        <div class="distchfo-store-selector-badge">
            <p><?php echo esc_html($distchfo_single_store['address']); ?></p>
        </div>
    <?php else : ?>
        <select
            id="distchfo-store-selector-input"
            class="distchfo-store-selector-input"
            name="distchfo_store_id">
            <?php foreach ($distchfo_available_stores as $distchfo_store) : ?>
                <option
                    value="<?php echo intval($distchfo_store['id']); ?>"
                    <?php selected($distchfo_selected_store, $distchfo_store['id']); ?>>
                    <?php echo esc_html($distchfo_store['name']); ?> - <?php echo esc_html($distchfo_store['address']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>
</div>