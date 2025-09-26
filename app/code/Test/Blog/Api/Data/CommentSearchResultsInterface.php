<?php

declare(strict_types=1);

namespace Test\Blog\Api\Data;

use Test\Blog\Api\Data\CommentInterface;
use Magento\Framework\Api\SearchResultsInterface;

interface CommentSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get Post list.
     * 
     * @return CommentInterface[]
     */
    public function getItems();

    /**
     * Set Post list.
     * 
     * @param CommentInterface[] $items
     * @return CommentSearchResultsInterface
     */
    public function setItems(array $items);
}
