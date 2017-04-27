<?php
namespace Conlabz\Teasers\Block;

use Conlabz\Teasers\Model\TeaserFactory;
use Magento\Framework\View\Element\Template;

class Main extends \Magento\Framework\View\Element\Template
{
    /**
     * @var TeaserFactory
     */
    protected $teaserFactory;

    /**
     * Main constructor.
     * @param TeaserFactory $teaserFactory
     * @param Template\Context $context
     * @param array $data
     */
    public function __construct(
        TeaserFactory $teaserFactory,
        Template\Context $context,
        array $data = []
    ) {
        $this->teaserFactory = $teaserFactory;
        parent::__construct($context, $data);
    }

    public function getTeasers()
    {
        return [
            $this->teaserFactory->create()
        ];
    }
}
