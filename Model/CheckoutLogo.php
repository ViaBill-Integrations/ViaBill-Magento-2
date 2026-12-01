<?php
/**
 * Copyright © ViaBill. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Viabillhq\Payment\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * How the ViaBill payment methods are shown in the list of payment methods at checkout:
 * as the ViaBill logo, as the title of the payment method (plain text, like the other
 * payment methods), or as both. Also the height of the logo, so it fits the theme.
 */
class CheckoutLogo
{
    public const CONFIG_PATH_DISPLAY = 'payment/viabill/checkout_display';
    public const CONFIG_PATH_LOGO_HEIGHT = 'payment/viabill/checkout_logo_height';

    public const DISPLAY_LOGO = 'logo';
    public const DISPLAY_TITLE = 'title';
    public const DISPLAY_LOGO_TITLE = 'logo_title';
    public const DISPLAYS = [self::DISPLAY_LOGO, self::DISPLAY_TITLE, self::DISPLAY_LOGO_TITLE];

    public const DEFAULT_DISPLAY = self::DISPLAY_LOGO;
    public const DEFAULT_LOGO_HEIGHT = '20px';

    /**
     * Limits of a logo height in pixels, so a typo can't hide the logo or make it huge.
     */
    public const MIN_HEIGHT_PX = 10;
    public const MAX_HEIGHT_PX = 100;

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * Return how the payment method is shown: one of the DISPLAY_* values.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getDisplay($storeId = null)
    {
        $display = (string) $this->scopeConfig->getValue(
            self::CONFIG_PATH_DISPLAY,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        return in_array($display, self::DISPLAYS, true) ? $display : self::DEFAULT_DISPLAY;
    }

    /**
     * Return the height of the logo, e.g. "20px".
     *
     * @param int|null $storeId
     * @return string
     */
    public function getLogoHeight($storeId = null)
    {
        $height = $this->sanitizeHeight((string) $this->scopeConfig->getValue(
            self::CONFIG_PATH_LOGO_HEIGHT,
            ScopeInterface::SCOPE_STORE,
            $storeId
        ));

        return $height !== '' ? $height : self::DEFAULT_LOGO_HEIGHT;
    }

    /**
     * Return the inline style of the logo. The width follows the height, so the logo keeps its proportions.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getLogoStyle($storeId = null)
    {
        return 'height:' . $this->getLogoHeight($storeId) . ';width:auto;max-width:100%;vertical-align:middle';
    }

    /**
     * Return a valid CSS height, or empty string.
     *
     * A plain number is taken as pixels. Pixel values must be between MIN_HEIGHT_PX and MAX_HEIGHT_PX.
     *
     * @param mixed $value Value entered by the merchant
     * @return string
     */
    public function sanitizeHeight($value)
    {
        $value = is_string($value) ? strtolower(trim($value)) : '';
        $value = str_replace(',', '.', $value);

        if (!preg_match('/^(\d+(?:\.\d+)?|\.\d+)\s*(px|em|rem)?$/', $value, $matches)) {
            return '';
        }
        $number = (float) $matches[1];
        $unit = empty($matches[2]) ? 'px' : $matches[2];

        if ($number <= 0) {
            return '';
        }
        if ($unit === 'px' && ($number < self::MIN_HEIGHT_PX || $number > self::MAX_HEIGHT_PX)) {
            return '';
        }

        return $matches[1] . $unit;
    }
}
