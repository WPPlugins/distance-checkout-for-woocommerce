<?php

class DISTCHFO_Address_Resolver
{

    private $logger;

    public function __construct()
    {
        $this->logger = new DISTCHFO_Logger();
    }

    public function get_checkout_address()
    {
        // Priority 1: WC()->customer — populated from post_data by WC before woocommerce_cart_calculate_fees.
        $customer = WC()->customer;
        if ($customer && is_object($customer)) {
            $address = array(
                'street'  => $customer->get_billing_address_1(),
                'street2' => $customer->get_billing_address_2(),
                'city'    => $customer->get_billing_city(),
                'state'   => $customer->get_billing_state(),
                'zip'     => $customer->get_billing_postcode(),
                'country' => $customer->get_billing_country(),
            );

            $normalized = $this->normalize_address($address);
            if ($this->validate_address($normalized)) {
                $this->logger->debug('Address resolved from WC()->customer: ' . $this->address_to_string($normalized));
                return $normalized;
            }
            $this->logger->debug('Address from WC()->customer failed validation: ' . wp_json_encode($address));
        }

        // Priority 2: parse $_POST['post_data'] — billing fields encoded as URL string
        // during update_order_review AJAX (fields are not top-level $_POST keys).
        $posted = $this->get_checkout_address_from_post();
        if (!empty($posted['street'])) {
            return $posted;
        }

        // Priority 4: WC()->checkout->get_value() fallback.
        if (isset(WC()->checkout) && is_object(WC()->checkout)) {
            $address = array(
                'street'  => WC()->checkout->get_value('billing_address_1'),
                'street2' => WC()->checkout->get_value('billing_address_2'),
                'city'    => WC()->checkout->get_value('billing_city'),
                'state'   => WC()->checkout->get_value('billing_state'),
                'zip'     => WC()->checkout->get_value('billing_postcode'),
                'country' => WC()->checkout->get_value('billing_country'),
            );
            $normalized = $this->normalize_address($address);
            if (!empty($normalized['street'])) {
                $this->logger->debug('Address resolved from WC()->checkout: ' . $this->address_to_string($normalized));
                return $normalized;
            }
        }

        $empty_normalized = $this->normalize_address(array());
        $this->logger->debug('Address resolution failed - returning empty address');
        return $empty_normalized;
    }

    public function normalize_address($address)
    {
        if (! is_array($address)) {
            return null;
        }

        $normalized = array(
            'street'  => sanitize_text_field($address['street'] ?? ''),
            'street2' => sanitize_text_field($address['street2'] ?? ''),
            'city'    => sanitize_text_field($address['city'] ?? ''),
            'state'   => sanitize_text_field($address['state'] ?? ''),
            'zip'     => sanitize_text_field($address['zip'] ?? ''),
            'country' => sanitize_text_field($address['country'] ?? ''),
        );

        return $normalized;
    }

    public function validate_address($address)
    {
        $required_fields = array('street', 'city', 'state', 'zip', 'country');

        foreach ($required_fields as $field) {
            if (empty($address[$field])) {
                return false;
            }
        }

        return true;
    }

    public function address_to_string($address)
    {
        $parts = array();

        if (! empty($address['street'])) {
            $parts[] = $address['street'];
        }
        if (! empty($address['street2'])) {
            $parts[] = $address['street2'];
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

        return implode(', ', $parts);
    }

    public function get_customer_address($customer_id = null)
    {
        if (is_null($customer_id)) {
            $customer_id = get_current_user_id();
        }

        $address = $this->get_customer_address_from_db($customer_id);
        return $this->normalize_address($address);
    }

    public function get_checkout_address_from_post()
    {
        $nonces = array(
            'security' => 'update-order-review',
            'woocommerce-process-checkout-nonce' => 'woocommerce-process_checkout',
            '_wpnonce' => 'woocommerce-process_checkout',
            'nonce' => 'distchfo_checkout_nonce',
        );
        $verified = false;
        foreach ($nonces as $field => $action) {
            if (isset($_POST[$field]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST[$field])), $action)) {
                $verified = true;
                break;
            }
        }
        if (!$verified) {
            return $this->normalize_address(array());
        }

        $posted = array();
        if (isset($_POST['post_data']) && is_string($_POST['post_data'])) {
            // Decode first so encoded address characters survive. Individual fields are sanitized below.
            wp_parse_str(wp_unslash($_POST['post_data']), $posted);
        }
        $fields = array('street' => 'address_1', 'street2' => 'address_2', 'city' => 'city',
            'state' => 'state', 'zip' => 'postcode', 'country' => 'country');
        $address = array();
        foreach ($fields as $key => $suffix) {
            $field = 'billing_' . $suffix;
            $address[$key] = !empty($posted['billing_address_1'])
                ? sanitize_text_field($posted[$field] ?? '')
                : sanitize_text_field(wp_unslash($_POST[$field] ?? ''));
        }
        return $this->normalize_address($address);
    }

    public function get_normalized_address()
    {
        return $this->get_checkout_address();
    }

    public function is_address_complete_for_delivery()
    {
        $address = $this->get_normalized_address();

        if (! $address) {
            return false;
        }

        return $this->validate_address($address);
    }

    private function get_customer_address_from_db($customer_id)
    {
        if (! $customer_id) {
            return array();
        }

        $customer = new WC_Customer($customer_id);

        return array(
            'street'  => $customer->get_billing_address_1(),
            'street2' => $customer->get_billing_address_2(),
            'city'    => $customer->get_billing_city(),
            'state'   => $customer->get_billing_state(),
            'zip'     => $customer->get_billing_postcode(),
            'country' => $customer->get_billing_country(),
        );
    }
}
