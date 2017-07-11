<?php
/**
 * Save
 *
 * @package
 * @author    Cornelius Adams (conlabz GmbH) <ca@conlabz.de>
 */

namespace Conlabz\Teasers\Controller\Index;


use Conlabz\Teasers\Api\TeaserRepositoryInterface;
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

    /**
     * @var TeaserRepositoryInterface
     */
    protected $teaserRepository;

    public function __construct(
        Context $context,
        PageFactory $pageResultFactory,
        EntityManager $entityManager,
        TeaserFactory $teaserFactory,
        TeaserRepositoryInterface $teaserRepository
    ) {
        parent::__construct($context);
        $this->pageFactory = $pageResultFactory;
        $this->entityManager = $entityManager;
        $this->teaserFactory = $teaserFactory;
        $this->teaserRepository = $teaserRepository;
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        $teaser = $this->teaserFactory->create();

        $teaser->setImage('some-image.jpg')
            ->setStores([0, 1])
            ->setTitle('Lorem Ipsum')
            ->setIsActive(1);

        $this->teaserRepository->save($teaser);

        return $this->pageFactory->create();
    }
}
