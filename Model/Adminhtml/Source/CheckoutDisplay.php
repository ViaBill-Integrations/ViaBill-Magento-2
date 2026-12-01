<?php
/**
 * Copyright © ViaBill. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Viabillhq\Payment\Model\Adminhtml\Source;

use Viabillhq\Payment\Model\CheckoutLogo;

class CheckoutDisplay implements \Magento\Framework\Option\ArrayInterface
{
    /**
     * Return array of options as value-label pairs
     *
     * @return array Format: array(array('value' => '<value>', 'label' => '<label>'), ...)
     */
    public function toOptionArray()
    {
        return [
            [
                'value' => CheckoutLogo::DISPLAY_LOGO,
                'label' => __('Logo')
            ],
            [
                'value' => CheckoutLogo::DISPLAY_TITLE,
                'label' => __('Title (text)')
            ],
            [
                'value' => CheckoutLogo::DISPLAY_LOGO_TITLE,
                'label' => __('Logo and title')
            ],
        ];
    }
}
