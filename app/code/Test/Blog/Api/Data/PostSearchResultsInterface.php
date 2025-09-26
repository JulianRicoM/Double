<?php

declare(strict_types=1);

namespace Test\Blog\Api\Data;

use Test\Blog\Api\Data\PostInterface;
use Magento\Framework\Api\SearchResultsInterface;

interface PostSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get Post list.
     * 
     * @return PostInterface[]
     */
    public function getItems();

    /**
     * Set Post list.
     * 
     * @param PostInterface[] $items
     * @return PostSearchResultsInterface
     */
    public function setItems(array $items);
}
