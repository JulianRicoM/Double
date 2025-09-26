<?php

declare(strict_types=1);

namespace Test\Blog\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Test\Blog\Api\Data\CommentInterface;
use Test\Blog\Api\Data\CommentSearchResultsInterface;

interface CommentRepositoryInterface
{
    /**
     * @param int $commentId
     * @return CommentInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $commentId);

    /**
     * @param CommentInterface $comment
     * @return CommentInterface
     */
    public function save(CommentInterface $comment);

    /**
     * @param CommentInterface $comment
     * @return bool
     */
    public function delete(CommentInterface $comment);

    /**
     * @param int $commentId
     * @return bool
     */
    public function deleteById(int $commentId);

    /**
     * Retrieve a list of comments.
     *
     * @return array An array containing comment data.
     */
    public function getAll();

    /**
     * @param SearchCriteriaInterface $searchCriteria
     * @return CommentSearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria);
}
