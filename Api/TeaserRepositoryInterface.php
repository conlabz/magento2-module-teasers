<?php
/**
 * @package Conlabz_Teasers
 * @author Cornelius Adams (conlabz GmbH) <cornelius.adams@conlabz.de>
 */

namespace Conlabz\Teasers\Api;

use Conlabz\Teasers\Api\Data\TeaserInterface;
use Magento\Cms\Api\Data\PageInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;

interface TeaserRepositoryInterface
{
    /**
     * @param TeaserInterface $teaser
     * @return TeaserInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(TeaserInterface $teaser);

    /**
     * Retrieve page.
     *
     * @param int $teaserId
     * @return PageInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getById($teaserId);

    /**
     * Retrieve pages matching the specified criteria.
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return SearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(SearchCriteriaInterface $searchCriteria);

    /**
     * Delete teaser.
     *
     * @param TeaserInterface $teaser
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(TeaserInterface $teaser);

    /**
     * Delete teaser by ID.
     *
     * @param int $teaserId
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($teaserId);
}
