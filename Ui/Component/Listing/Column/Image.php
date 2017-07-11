<?php
/**
 * @package Conlabz_Teasers
 * @author Cornelius Adams (conlabz GmbH) <cornelius.adams@conlabz.de>
 */

namespace Conlabz\Teasers\Ui\Component\Listing\Column;


use Conlabz\Teasers\Helper\Data;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

class Image extends Column
{
    const IMAGE_HEIGHT = '60';

    /**
     * @var Data
     */
    protected $helper;

    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        Data $helper,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
        $this->helper = $helper;
    }

    /**
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as &$item) {
                $this->_prepareItem($item);
            }
        }
        return $dataSource;
    }

    /**
     * prepare item.
     *
     * @param array $item
     *
     * @return array
     */
    protected function _prepareItem(array &$item)
    {
        $height = self::IMAGE_HEIGHT;
        $name   = $this->getData('name');
        if (isset($item[$name])) {
            if ($item[$name]) {
                $srcImage = $this->helper->getImageUrl($item[$name]);
                $item[$name] = sprintf(
                    '<img src="%s" height="%s" />',
                    $srcImage,
                    $height
                );
            } else {
                $item[$name] = '';
            }
        }
        return $item;
    }
}
