<?php

if (! defined('ABSPATH')) {
    exit;
}

if (! function_exists('distchfo_get_settings')) {
    function distchfo_get_settings()
    {
        return new DISTCHFO_Settings();
    }
}

if (! function_exists('distchfo_get_logger')) {
    function distchfo_get_logger()
    {
        return new DISTCHFO_Logger();
    }
}

if (! function_exists('distchfo_get_distance_service')) {
    function distchfo_get_distance_service()
    {
        return new DISTCHFO_Distance_Service();
    }
}

if (! function_exists('distchfo_get_tax_service')) {
    function distchfo_get_tax_service()
    {
        return new DISTCHFO_Tax_Service();
    }
}

if (! function_exists('distchfo_get_address_resolver')) {
    function distchfo_get_address_resolver()
    {
        return new DISTCHFO_Address_Resolver();
    }
}
