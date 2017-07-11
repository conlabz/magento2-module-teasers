<?php
namespace Conlabz\Teasers\Controller\Adminhtml\Teaser;

class Index extends \Magento\Backend\App\Action
{
    const ADMIN_RESOURCE = 'Conlabz_Teasers::teaser';  
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $resultRedirect->setPath('*/index/index');
        return $resultRedirect;
    }     
}
