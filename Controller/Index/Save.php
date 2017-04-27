<?php
/**
 * Save
 *
 * @package
 * @author    Cornelius Adams (conlabz GmbH) <ca@conlabz.de>
 */

namespace Conlabz\Teasers\Controller\Index;


use Conlabz\Teasers\Model\Teaser;
use Conlabz\Teasers\Model\TeaserFactory;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\EntityManager\EntityManager;
use Magento\Framework\Stdlib\DateTime;
use Magento\Framework\View\Result\PageFactory;

class Save extends Action
{
    /**
     * @var PageFactory
     */
    protected $pageFactory;

    /**
     * @var EntityManager
     */
    protected $entityManager;

    /**
     * @var TeaserFactory
     */
    protected $teaserFactory;

    public function __construct(
        Context $context,
        PageFactory $pageResultFactory,
        EntityManager $entityManager,
        TeaserFactory $teaserFactory
    ) {
        parent::__construct($context);
        $this->pageFactory = $pageResultFactory;
        $this->entityManager = $entityManager;
        $this->teaserFactory = $teaserFactory;
    }


    /**
     * @inheritDoc
     */
    public function execute()
    {
        $teaser = $this->teaserFactory->create();

        $teaser->setImage('some-image.jpg')
            ->setTitle('Lorem Ipsum')
            ->setIsActive(1);

        $teaser->save();

        return $this->pageFactory->create();
    }
}
