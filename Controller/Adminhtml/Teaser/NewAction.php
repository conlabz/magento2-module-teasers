<?php
namespace Conlabz\Teasers\Controller\Adminhtml\Teaser;

class NewAction extends \Magento\Backend\App\Action
{
    const ADMIN_RESOURCE = 'Conlabz_Teasers::teaser';       
    protected $resultPageFactory;
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory)
    {
        $this->resultPageFactory = $resultPageFactory;        
        parent::__construct($context);
    }
    
    public function execute()
    {
        return $this->resultPageFactory->create();  
    }    
}
