<?php
/**
 * @package Conlabz_Teasers
 * @author Cornelius Adams (conlabz GmbH) <cornelius.adams@conlabz.de>
 */

namespace Conlabz\Teasers\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\UrlInterface;

class Data extends AbstractHelper
{
    const IMAGE_PATH = 'teasers';

    /**
     * @param string $file
     * @return string
     */
    public function getImageUrl($file)
    {
        $baseUrl = $this->_urlBuilder->getBaseUrl([
            '_type' => UrlInterface::URL_TYPE_MEDIA
        ]);
        return $baseUrl . static::IMAGE_PATH . '/' . $file;
    }
}
