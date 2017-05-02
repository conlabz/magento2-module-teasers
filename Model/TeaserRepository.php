<?php
/**
 * TeaserRepository
 *
 * @package
 * @author    Cornelius Adams (conlabz GmbH) <ca@conlabz.de>
 */

namespace Conlabz\Teasers\Model;


use Conlabz\Teasers\Api\Data\TeaserInterface;
use Conlabz\Teasers\Api\Data\TeaserSearchResultsInterface;
use Conlabz\Teasers\Api\Data\TeaserSearchResultsInterfaceFactory;
use Conlabz\Teasers\Api\TeaserRepositoryInterface;
use Conlabz\Teasers\Model\ResourceModel\Teaser\Collection;
use Conlabz\Teasers\Model\ResourceModel\Teaser\CollectionFactory;
use Magento\Cms\Api\Data\PageInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class TeaserRepository implements TeaserRepositoryInterface
{
    /**
     * @var \Conlabz\Teasers\Model\ResourceModel\Teaser
     */
    protected $resource;

    /**
     * @var TeaserFactory
     */
    protected $teaserFactory;

    /**
     * @var TeaserSearchResultsInterfaceFactory
     */
    protected $searchResultsFactory;

    /**
     * @var CollectionFactory
     */
    protected $teaserCollectionFactory;

    /**
     * TeaserRepository constructor.
     * @param ResourceModel\Teaser $resource
     * @param TeaserFactory $teaserFactory
     * @param TeaserSearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionFactory $teaserCollectionFactory
     */
    public function __construct(
        ResourceModel\Teaser $resource,
        TeaserFactory $teaserFactory,
        TeaserSearchResultsInterfaceFactory $searchResultsFactory,
        CollectionFactory $teaserCollectionFactory
    ) {
        $this->resource = $resource;
        $this->teaserFactory = $teaserFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->teaserCollectionFactory = $teaserCollectionFactory;
    }

    /**
     * @inheritDoc
     */
    public function save(TeaserInterface $teaser)
    {
        try {
            $this->resource->save($teaser);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__($e->getMessage()));
        }
        return $teaser;
    }

    /**
     * @inheritDoc
     */
    public function getById($teaserId)
    {
        $teaser = $this->teaserFactory->create();
        $this->resource->load($teaser, $teaserId);
        if (!$teaser->getId()) {
            throw new NoSuchEntityException(__('Teaser with ID "%1" not found.', $teaserId));
        }
        return $teaser;
    }

    /**
     * @inheritDoc
     */
    public function getList(SearchCriteriaInterface $searchCriteria)
    {
        /** @var TeaserSearchResultsInterface $searchResults */
        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);

        /** @var Collection $collection */
        $collection = $this->teaserCollectionFactory->create();
        foreach ($searchCriteria->getFilterGroups() as $filterGroup) {
            foreach ($filterGroup->getFilters() as $filter) {
                $condition = $filter->getConditionType() ?: 'eq';
                $collection->addFieldToFilter(
                    $filter->getField(),
                    [$condition => $filter->getValue()]
                );
            }
        }
        $searchResults->setTotalCount($collection->getSize());
        $sortOrders = $searchCriteria->getSortOrders();
        if ($sortOrders) {
            foreach ($sortOrders as $sortOrder) {
                $collection->addOrder($sortOrder->getField(), $sortOrder->getDirection());
            }
        }
        $collection->setCurPage($searchCriteria->getCurrentPage());
        $collection->setPageSize($searchCriteria->getPageSize());

        $searchResults->setItems($collection->getItems());

        return $searchResults;
    }

    /**
     * @inheritDoc
     */
    public function delete(TeaserInterface $teaser)
    {
        try {
            $this->resource->delete($teaser);
        } catch (\Exception $e) {
            throw new CouldNotDeleteException(__($e->getMessage()));
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById($teaserId)
    {
        return $this->delete($this->getById($teaserId));
    }
}
