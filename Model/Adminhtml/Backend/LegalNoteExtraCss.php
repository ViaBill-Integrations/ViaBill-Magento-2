<?php
/**
 * Copyright © ViaBill. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Viabillhq\Payment\Model\Adminhtml\Backend;

/**
 * Extra CSS of the legal note.
 *
 * Only CSS declarations are kept, see LegalNote::sanitizeExtraCss().
 */
class LegalNoteExtraCss extends AbstractLegalNoteValue
{
    /**
     * Store only the CSS declarations of the extra CSS.
     *
     * @return $this
     */
    public function beforeSave()
    {
        $this->setValue($this->legalNote->sanitizeExtraCss((string) $this->getValue()));

        return parent::beforeSave();
    }
}
