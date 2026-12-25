<?php

namespace htrxuan\hddts;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Registers the Delivery Date and Delivery Time Slot fields on the block-based Checkout via
 * woocommerce_register_additional_checkout_field() -- confirmed directly in WooCommerce core
 * source (Blocks/Domain/Services/functions.php + CheckoutFields.php) to be the correct, native
 * way to add a field there; WooCommerce's own Checkout block renders it, no custom React/JS
 * needed. Only 'text'/'select'/'checkbox' field types exist (no native date-input type,
 * confirmed via CheckoutFields::$supported_field_types), so both fields are 'select' dropdowns
 * populated from HDDTS_Availability -- the same source the classic-checkout path uses, so the
 * two checkout types can never offer different options.
 */
class HDDTS_Checkout_Blocks
{

    private static $instance = null;

    const DATE_FIELD_ID = 'hddts/delivery-date';
    const SLOT_FIELD_ID = 'hddts/delivery-slot';

    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        add_action('init', array($this, 'register_fields'));

        if (did_action('woocommerce_blocks_loaded')) {
            $this->register_cart_data();
        } else {
            add_action('woocommerce_blocks_loaded', array($this, 'register_cart_data'));
        }
    }

    /** Tells the checkout block whether the cart has anything to deliver. */
    public function register_cart_data()
    {
        if (!function_exists('woocommerce_store_api_register_endpoint_data')) {
            return;
        }

        woocommerce_store_api_register_endpoint_data(array(
            'endpoint'        => 'cart',
            'namespace'       => 'hddts',
            'data_callback'   => static function () {
                return array('needs_delivery' => HDDTS_Availability::cart_needs_delivery());
            },
            'schema_callback' => static function () {
                return array(
                    'needs_delivery' => array(
                        'description' => __('Whether the cart has items to deliver.', 'hdwebmobile-checkout-delivery-scheduler'),
                        'type'        => 'boolean',
                        'context'     => array('view', 'edit'),
                        'readonly'    => true,
                    ),
                );
            },
            'schema_type'     => ARRAY_A,
        ));
    }

    /** A checkout field rule that matches when the cart does, or does not, need delivery. */
    private static function when_delivery_is($needed)
    {
        return array(
            'cart' => array(
                'properties' => array(
                    'extensions' => array(
                        'properties' => array(
                            'hddts' => array(
                                'properties' => array('needs_delivery' => array('const' => $needed)),
                                'required'   => array('needs_delivery'),
                            ),
                        ),
                        'required'   => array('hddts'),
                    ),
                ),
            ),
        );
    }

    public function register_fields()
    {
        if (!function_exists('woocommerce_register_additional_checkout_field')) {
            return;
        }

        $options = HDDTS_Admin::get_options();

        $dates = self::to_field_options(HDDTS_Availability::get_valid_dates());
        $slots = self::to_field_options(HDDTS_Availability::get_time_slots());

        if (empty($dates) || empty($slots)) {
            // Nothing valid to offer (e.g. every upcoming day is blocked, or no slots
            // configured yet) -- registering a select field with zero options would just be
            // a broken required field the shopper can never satisfy.
            return;
        }

        // Conditional fields arrived in WooCommerce 9.9; older versions always ask.
        $conditional = defined('WC_VERSION') && version_compare(WC_VERSION, '9.9', '>=');
        $required    = $conditional ? self::when_delivery_is(true) : true;
        $visibility  = $conditional ? array('hidden' => self::when_delivery_is(false)) : array();

        woocommerce_register_additional_checkout_field($visibility + array(
            'id'                => self::DATE_FIELD_ID,
            'label'             => $options['date_field_label'],
            'location'          => 'order',
            'type'              => 'select',
            'required'          => $required,
            'options'           => $dates,
            'sanitize_callback' => 'sanitize_text_field',
            'validate_callback' => array($this, 'validate_date'),
        ));

        woocommerce_register_additional_checkout_field($visibility + array(
            'id'                => self::SLOT_FIELD_ID,
            'label'             => $options['slot_field_label'],
            'location'          => 'order',
            'type'              => 'select',
            'required'          => $required,
            'options'           => $slots,
            'sanitize_callback' => 'sanitize_text_field',
            'validate_callback' => array($this, 'validate_slot'),
        ));
    }

    private static function to_field_options($items)
    {
        $options = array();
        foreach ($items as $item) {
            $options[] = array('value' => $item['value'], 'label' => $item['label']);
        }
        return $options;
    }

    /**
     * Re-validates server-side against the live availability rules -- never trusts that a
     * submitted value actually came from the dropdown the shopper was shown, since the field
     * options were only current at page-load time.
     */
    public function validate_date($value)
    {
        if (!HDDTS_Availability::is_valid_date($value)) {
            return new \WP_Error('hddts_invalid_date', __('Please choose a valid delivery date.', 'hdwebmobile-checkout-delivery-scheduler'));
        }
        return true;
    }

    public function validate_slot($value)
    {
        if (!HDDTS_Availability::is_valid_slot($value)) {
            return new \WP_Error('hddts_invalid_slot', __('Please choose a valid delivery time slot.', 'hdwebmobile-checkout-delivery-scheduler'));
        }
        return true;
    }
}
