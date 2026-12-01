<?php
/**
 * Copyright © ViaBill. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Viabillhq\Payment\Model\Checkout;

use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Framework\View\Asset\Repository;
use Magento\Payment\Gateway\ConfigInterface;
use Viabillhq\Payment\Model\CheckoutLogo;
use Viabillhq\Payment\Model\LegalNote;
use Viabillhq\Payment\Model\PriceTag\PriceTagDataProvider;
use Viabillhq\Payment\Model\UrlProvider;

class ConfigProvider implements ConfigProviderInterface
{
    /**
     * @var UrlProvider
     */
    private $urlProvider;

    /**
     * @var PriceTagDataProvider
     */
    private $priceTag;

    /**
     * @var ConfigInterface
     */
    private $config;
    
    /**
     * @var Repository
     */
    private $repository;

    /**
     * @var LegalNote
     */
    private $legalNote;

    /**
     * @var CheckoutLogo
     */
    private $checkoutLogo;

    /**
     * SessionWrapper constructor.
     *
     * @param UrlProvider $urlProvider
     * @param PriceTagDataProvider $priceTag
     * @param ConfigInterface $config
     * @param Repository $repository
     * @param LegalNote $legalNote
     * @param CheckoutLogo $checkoutLogo
     */
    public function __construct(
        UrlProvider $urlProvider,
        PriceTagDataProvider $priceTag,
        ConfigInterface $config,
        Repository $repository,
        LegalNote $legalNote,
        CheckoutLogo $checkoutLogo
    ) {
        $this->urlProvider = $urlProvider;
        $this->priceTag = $priceTag;
        $this->config = $config;
        $this->repository = $repository;
        $this->legalNote = $legalNote;
        $this->checkoutLogo = $checkoutLogo;
    }

    /**
     * Retrieve assoc array of checkout configuration
     *
     * @return array
     */
    public function getConfig()
    {
        $logo_filename = 'ViaBill_Logo';
        $logo_try_filename = 'ViaBillTry_Logo';
        $lang = strtoupper($this->priceTag->getDataLanguage());
        switch ($lang) {
            case 'EN':
                $logo_filename ='ViaBill_Logo_EN';
                $logo_try_filename = 'ViaBillTry_Logo_EN';
                break;
            case 'ES':
                $logo_filename ='ViaBill_Logo_ES';
                $logo_try_filename = 'ViaBillTry_Logo_ES';
                break;
            case 'DA':
                   $logo_filename ='ViaBill_Logo_DA';
                $logo_try_filename = 'ViaBillTry_Logo_DA';
                break;
            default:
                $logo_filename ='ViaBill_Logo';
                $logo_try_filename = 'ViaBillTry_Logo';
                break;
        }

        $legalNote = $this->legalNote->getText();
        $legalNoteStyle = $this->legalNote->getStyle();
        $checkoutDisplay = $this->checkoutLogo->getDisplay();
        $logoStyle = $this->checkoutLogo->getLogoStyle();

        $config = [
            'payment' => [
                'viabill' => [
                    'authorizeUrl' => $this->getAuthorizeUrl(),
                    'title' => $this->config->getValue('title'),
                    'description' => $this->config->getValue('description'),
                    'legalNote' => $legalNote,
                    'legalNoteStyle' => $legalNoteStyle,
                    'checkoutDisplay' => $checkoutDisplay,
                    'logoStyle' => $logoStyle,
                    'logo' => $this->repository->getUrl('Viabillhq_Payment::images/'.$logo_filename.'.png'),
                    'priceTagScript' => $this->config->getValue('price_tag_script'),
                    'priceTag' => [
                        'language' => $this->priceTag->getDataLanguage(),
                        'currency' => $this->priceTag->getDataCurrency(),
                        'countryCode' => $this->priceTag->getDataCountryCode()
                    ]
                ],
                'viabill_try' => [
                    'authorizeUrl' => $this->getAuthorizeTryUrl(),
                    'title' => $this->config->getValue('title_try'),
                    'description' => $this->config->getValue('description_try'),
                    'legalNote' => $legalNote,
                    'legalNoteStyle' => $legalNoteStyle,
                    'checkoutDisplay' => $checkoutDisplay,
                    'logoStyle' => $logoStyle,
                    'logo' => $this->repository->getUrl('Viabillhq_Payment::images/'.$logo_try_filename.'.png')
                ]
            ]
        ];

        return $config;
    }

    /**
     * Get Authorize URL
     *
     * @return string
     */
    private function getAuthorizeUrl()
    {
        return $this->urlProvider->getUrl('viabill/payment/authorize', ['_secure' => true]);
    }

    /**
     * Get Authorize URL
     *
     * @return string
     */
    private function getAuthorizeTryUrl()
    {
        return $this->urlProvider->getUrl('viabill/payment/authorize', ['_secure' => true, 'trybeforebuy' => 1]);
    }
}
