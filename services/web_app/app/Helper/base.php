<?php

use App\Enums\BaseDivision;

if (!function_exists('baseDivisionLabel')) {
    function baseDivisionLabel($division)
    {
        if ((int)$division === BaseDivision::Office) {
            return __('base.message.list.base_office_label');
        }

        if ((int)$division === BaseDivision::Factory) {
            return __('base.message.list.base_factory_label');
        }

        if ((int)$division === BaseDivision::Shop) {
            return __('base.message.list.base_shop_label');
        }

        return __('base.message.list.base_other_label');
    }
}
