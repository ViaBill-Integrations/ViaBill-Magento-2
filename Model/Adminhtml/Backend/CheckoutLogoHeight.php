<?php
/**
 * Copyright © ViaBill. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Viabillhq\Payment\Model\Adminhtml\Backend;

use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Config\Value;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\Context;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Registry;
use Viabillhq\Payment\Model\CheckoutLogo;

/**
 * Height of the ViaBill logo at checkout.
 *
 * It is stored in its normalized form (e.g. "20" becomes "20px"); empty means the default.
 */
class CheckoutLogoHeight extends Value
{
    /**
     * @var CheckoutLogo
     */
    private $checkoutLogo;

    /**
     * @param Context $context
     * @param Registry $registry
     * @param ScopeConfigInterface $config
     * @param TypeListInterface $cacheTypeList
     * @param CheckoutLogo $checkoutLogo
     * @param AbstractResource|null $resource
     * @param AbstractDb|null $resourceCollection
     * @param array $data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        ScopeConfigInterface $config,
        TypeListInterface $cacheTypeList,
        CheckoutLogo $checkoutLogo,
        ?AbstractResource $resource = null,
        ?AbstractDb $resourceCollection = null,
        array $data = []
    ) {
        $this->checkoutLogo = $checkoutLogo;
        parent::__construct($context, $registry, $config, $cacheTypeList, $resource, $resourceCollection, $data);
    }

    /**
     * Validate the height and store it in its normalized form, or the default if empty.
     *
     * @return $this
     * @throws LocalizedException
     */
    public function beforeSave()
    {
        $value = trim((string) $this->getValue());
        $height = $this->checkoutLogo->sanitizeHeight($value);

        if ($value !== '' && $height === '') {
            throw new LocalizedException(
                __('The height of the ViaBill logo is not valid. Use a value between 10px and 100px, such as 20px.')
            );
        }

        $this->setValue($height !== '' ? $height : CheckoutLogo::DEFAULT_LOGO_HEIGHT);

        return parent::beforeSave();
    }
}
