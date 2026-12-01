<?php
/**
 * Copyright © ViaBill. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Viabillhq\Payment\Model\Adminhtml\Backend;

use Magento\Framework\Exception\LocalizedException;

/**
 * Margin of the legal note (top, bottom or left).
 *
 * It is stored in its normalized form (e.g. "-12" becomes "-12px"); empty
 * means the default.
 */
class LegalNoteMargin extends AbstractLegalNoteValue
{
    /**
     * Validate the margin and store it in its normalized form, or the default if empty.
     *
     * @return $this
     * @throws LocalizedException
     */
    public function beforeSave()
    {
        $value = trim((string) $this->getValue());
        $margin = $this->legalNote->sanitizeMargin($value);

        if ($value !== '' && $margin === '') {
            throw new LocalizedException(
                __('The margin of the legal note is not valid. Use a value such as 4px, -12px or 0.5em.')
            );
        }

        $this->setValue($margin !== '' ? $margin : $this->legalNote->getDefaultMargin($this->getPath()));

        return parent::beforeSave();
    }
}
