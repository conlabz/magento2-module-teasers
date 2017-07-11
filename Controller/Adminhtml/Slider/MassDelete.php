<?php

/**
 * Conlabz
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Conlabz.com license that is
 * available through the world-wide-web at this URL:
 * http://www.conlabz.com/license-agreement.html
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade this extension to newer
 * version in the future.
 *
 * @category    Conlabz
 * @package     Conlabz_Bannerslider
 * @copyright   Copyright (c) 2012 Conlabz (http://www.conlabz.com/)
 * @license     http://www.conlabz.com/license-agreement.html
 */

namespace Conlabz\Bannerslider\Controller\Adminhtml\Slider;

use Magento\Framework\Controller\ResultFactory;
/**
 * MassDelete action.
 * @category Conlabz
 * @package  Conlabz_Bannerslider
 * @module   Bannerslider
 * @author   Conlabz Developer
 */
class MassDelete extends \Conlabz\Bannerslider\Controller\Adminhtml\AbstractAction
{

    public function execute()
    {
        $sliderIds = $this->getRequest()->getParam('slider');
        if (!is_array($sliderIds) || empty($sliderIds)) {
            $this->messageManager->addErrorMessage(__('Please select slider(s).'));
        } else {
            try {
                foreach ($sliderIds as $sliderUd) {
                    $slider = $this->_objectManager->create('Conlabz\Bannerslider\Model\Slider')
                        ->load($sliderUd);
                    $slider->delete();
                }
                $this->messageManager->addSuccessMessage(
                    __('A total of %1 record(s) have been deleted.', count($sliderIds))
                );
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            }
        }
        $resultRedirect = $this->resultRedirectFactory->create();
        return $resultRedirect->setPath('*/*/');
    }
}
