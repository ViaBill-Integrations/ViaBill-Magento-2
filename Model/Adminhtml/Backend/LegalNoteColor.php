<?php
/**
 * Copyright © ViaBill. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Viabillhq\Payment\Model\Adminhtml\Backend;

use Magento\Framework\Exception\LocalizedException;

/**
 * Text color of the legal note; empty means the text color of the theme.
 */
class LegalNoteColor extends AbstractLegalNoteValue
{
    /**
     * Validate the text color and store it trimmed.
     *
     * @return $this
     * @throws LocalizedException
     */
    public function beforeSave()
    {
        $value = trim((string) $this->getValue());
        $color = $this->legalNote->sanitizeColor($value);

        if ($value !== '' && $color === '') {
            throw new LocalizedException(
                __('The text color of the legal note is not valid. Use a color code such as #cc0000.')
            );
        }

        $this->setValue($color);

        return parent::beforeSave();
    }
}
