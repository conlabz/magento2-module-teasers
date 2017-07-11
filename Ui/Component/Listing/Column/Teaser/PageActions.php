<?php

namespace Conlabz\Teasers\Ui\Component\Listing\Column\Teaser;

use Magento\Ui\Component\Listing\Columns\Column;

class PageActions extends Column
{
    /**
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as &$item) {
                $name = $this->getData('name');
                $id = 'X';
                if (isset($item['teaser_id'])) {
                    $id = $item['teaser_id'];
                }
                $item[$name]['edit'] = [
                    'href' => $this->getContext()->getUrl(
                        'teasers/teaser/edit',
                        ['teaser_id' => $id]
                    ),
                    'label' => __('Edit')
                ];
            }
        }
        return $dataSource;
    }
}
