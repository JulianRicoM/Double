<?php

declare(strict_types=1);

namespace Test\Blog\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Test\Blog\Api\Data\PostInterface;
use Test\Blog\Api\Data\PostSearchResultsInterface;
use Test\Blog\Model\Post;

interface PostRepositoryInterface
{
    /**
     * @param int $postId
     * @return PostInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $postId);

    /**
     * @param PostInterface $post
     * @return PostInterface
     */
    public function save(PostInterface $post);

    /**
     * @param PostInterface $post
     * @return bool
     */
    public function delete(PostInterface $post);

    /**
     * @param int $postId
     * @return bool
     */
    public function deleteById(int $postId);

    /**
     * Retrieve a list of posts.
     *
     * @return array An array containing post data.
     */
    public function getAll();

    /**
     * @param SearchCriteriaInterface $searchCriteria
     * @return PostSearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria);
}
