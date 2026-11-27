<?php

if (! defined('ABSPATH')) {
    exit;
}

if (! isset($distchfo_notice)) {
    $distchfo_notice = null;
}

?>

<div id="distchfo-notices" class="distchfo-checkout-notices">
    <?php if ($distchfo_notice) : ?>
        <div class="distchfo-notice distchfo-notice-<?php echo esc_attr($distchfo_notice['type']); ?>">
            <p><?php echo esc_html($distchfo_notice['message']); ?></p>
        </div>
    <?php endif; ?>
</div>
