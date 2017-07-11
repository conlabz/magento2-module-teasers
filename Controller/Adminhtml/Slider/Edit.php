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

/**
 * Edit Slider action
 * @category Conlabz
 * @package  Conlabz_Bannerslider
 * @module   Bannerslider
 * @author   Conlabz Developer
 */
class Edit extends \Conlabz\Bannerslider\Controller\Adminhtml\Slider
{
    /**
     * @var \Magento\Framework\View\Result\PageFactory
     */
    public function execute()
    {
        $resultPage = $this->_resultPageFactory->create();

        $id = $this->getRequest()->getParam('slider_id');
        $model = $this->_sliderFactory->create();

        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addError(__('This slider no longer exists.'));

                $resultRedirect = $this->resultRedirectFactory->create();

                return $resultRedirect->setPath('*/*/');
            }
        }

        $data = $this->_getSession()->getFormData(true);

        if (!empty($data)) {
            $model->setData($data);
        }
        $this->_coreRegistry->register('slider', $model);

        return $resultPage;
    }
}
