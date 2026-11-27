<?php

if (! defined('ABSPATH')) {
    exit;
}

if (! isset($distchfo_current_method)) {
    $distchfo_current_method = 'delivery';
}

?>

<div id="distchfo-fulfillment-method" class="distchfo-fulfillment-method">
    <h3><?php echo esc_html__('Choose delivery method', 'distance-checkout-for-woocommerce'); ?></h3>
    <fieldset class="distchfo-fulfillment-method-options" role="radiogroup" aria-label="<?php echo esc_attr__('Choose delivery method', 'distance-checkout-for-woocommerce'); ?>">
        <label class="distchfo-fulfillment-method-option">
            <input
                type="radio"
                name="distchfo_fulfillment_method"
                value="delivery"
                <?php checked($distchfo_current_method, 'delivery'); ?>
                class="distchfo-fulfillment-method-input"
                data-method="delivery" />
            <span class="distchfo-fulfillment-method-option-content">
                <span class="distchfo-fulfillment-method-option-title"><?php echo esc_html__('Delivery', 'distance-checkout-for-woocommerce'); ?></span>
                <span class="distchfo-fulfillment-method-option-description"><?php echo esc_html__('Shipping cost depends on distance', 'distance-checkout-for-woocommerce'); ?></span>
            </span>
        </label>
        <label class="distchfo-fulfillment-method-option">
            <input
                type="radio"
                name="distchfo_fulfillment_method"
                value="pickup"
                <?php checked($distchfo_current_method, 'pickup'); ?>
                class="distchfo-fulfillment-method-input"
                data-method="pickup" />
            <span class="distchfo-fulfillment-method-option-content">
                <span class="distchfo-fulfillment-method-option-title"><?php echo esc_html__('Pickup', 'distance-checkout-for-woocommerce'); ?></span>
                <span class="distchfo-fulfillment-method-option-description"><?php echo esc_html__('No Shipping Fee', 'distance-checkout-for-woocommerce'); ?></span>
            </span>
        </label>
    </fieldset>
</div>