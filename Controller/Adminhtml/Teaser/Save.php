<?php
namespace Conlabz\Teasers\Controller\Adminhtml\Teaser;

use Magento\Backend\App\Action;
use Conlabz\Teasers\Model\Page;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;
            
class Save extends \Magento\Backend\App\Action
{
    /**
     * Authorization level of a basic admin session
     *
     * @see _isAllowed()
     */
    const ADMIN_RESOURCE = 'Conlabz_Teasers::teaser';

    /**
     * @var DataPersistorInterface
     */
    protected $dataPersistor;

    /**
     * @param Action\Context $context
     * @param DataPersistorInterface $dataPersistor
     */
    public function __construct(
        Action\Context $context,
        DataPersistorInterface $dataPersistor
    ) {
        $this->dataPersistor = $dataPersistor;
        parent::__construct($context);
    }

    /**
     * Save action
     *
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($data) {
            if (isset($data['is_active']) && $data['is_active'] === 'true') {
                $data['is_active'] = Conlabz\Teasers\Model\Teaser::STATUS_ENABLED;
            }
            if (empty($data['conlabz_teasers_teaser_id'])) {
                $data['conlabz_teasers_teaser_id'] = null;
            }

            /** @var Conlabz\Teasers\Model\Teaser $model */
            $model = $this->_objectManager->create('Conlabz\Teasers\Model\Teaser');

            $id = $this->getRequest()->getParam('conlabz_teasers_teaser_id');
            if ($id) {
                $model->load($id);
            }

            $model->setData($data);

            try {
                $model->save();
                $this->messageManager->addSuccess(__('You saved the thing.'));
                $this->dataPersistor->clear('conlabz_teasers_teaser');
                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['conlabz_teasers_teaser_id' => $model->getId(), '_current' => true]);
                }
                return $resultRedirect->setPath('*/*/');
            } catch (LocalizedException $e) {
                $this->messageManager->addError($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addException($e, __('Something went wrong while saving the data.'));
            }

            $this->dataPersistor->set('conlabz_teasers_teaser', $data);
            return $resultRedirect->setPath('*/*/edit', ['conlabz_teasers_teaser_id' => $this->getRequest()->getParam('conlabz_teasers_teaser_id')]);
        }
        return $resultRedirect->setPath('*/*/');
    }    
}
