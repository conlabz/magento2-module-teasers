<?php
namespace Conlabz\Teasers\Ui\Component\Listing\DataProviders;

use Conlabz\Teasers\Model\ResourceModel\Teaser\CollectionFactory;
use Magento\Ui\DataProvider\AbstractDataProvider;

class Teaser extends AbstractDataProvider
{
    /**
     * Teaser constructor.
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
        $this->collection = $collectionFactory->create();
    }
}
