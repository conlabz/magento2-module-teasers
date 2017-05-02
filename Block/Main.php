<?php
namespace Conlabz\Teasers\Block;

use Conlabz\Teasers\Api\Data\TeaserInterface;
use Conlabz\Teasers\Api\TeaserRepositoryInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\View\Element\Template;

class Main extends \Magento\Framework\View\Element\Template
{
    /**
     * @var TeaserRepositoryInterface
     */
    protected $teaserRepository;

    /**
     * @var SearchCriteriaBuilder
     */
    protected $searchCriteriaBuilder;

    /**
     * Main constructor.
     * @param TeaserRepositoryInterface $teaserRepository
     * @param Template\Context $context
     * @param array $data
     */
    public function __construct(
        TeaserRepositoryInterface $teaserRepository,
        Template\Context $context,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        array $data = []
    ) {
        $this->teaserRepository = $teaserRepository;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        parent::__construct($context, $data);
    }

    /**
     * @return \Magento\Framework\Api\SearchResultsInterface
     */
    public function getTeasers()
    {
        $searchCriteria = $this->searchCriteriaBuilder
            ->addFilter(TeaserInterface::TEASER_ID, 0, 'gt')
            ->create();
        return $this->teaserRepository->getList($searchCriteria)->getItems();
    }

    public function getTeaser($id)
    {
        return $this->teaserRepository->getById($id);
    }
}
