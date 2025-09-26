<?php

declare(strict_types=1);

namespace Test\Blog\Model;

use Test\Blog\Api\PostRepositoryInterface;
use Test\Blog\Api\Data\PostInterface;
use Test\Blog\Api\Data\PostSearchResultsInterfaceFactory;
use Test\Blog\Model\PostFactory;
use Test\Blog\Model\ResourceModel\Post\CollectionFactory as PostCollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class PostRepository implements PostRepositoryInterface
{
    /**
     * @param PostFactory
     */
    protected $postFactory;

    /**
     * @param PostCollectionFactory
     */
    protected $postCollectionFactory;

    /**
     * @param PostSearchResultsInterfaceFactory
     */
    protected $searchResultsFactory;

    /**
     * @param CollectionProcessorInterface
     */
    protected $collectionProcessor;

    public function __construct(
        PostFactory $postFactory,
        PostCollectionFactory $postCollectionFactory,
        PostSearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->postFactory = $postFactory;
        $this->postCollectionFactory = $postCollectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * @inheritDoc
     */
    public function getById(int $id)
    {
        $post = $this->postFactory->create();
        $post->getResource()->load($post, $id);

        if (!$post->getPostId()) {
            throw new NoSuchEntityException(__('Post with id "%1" does not exist.', $id));
        }

        return $post;
    }

    /**
     * @inheritDoc
     */
    public function save(PostInterface $post)
    {
        try {
            $post->getResource()->save($post);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__($e->getMessage()));
        }
        return $post;
    }

    /**
     * @inheritDoc
     */
    public function delete(PostInterface $post)
    {
        try {
            $post->getResource()->delete($post);
        } catch (\Exception $e) {
            throw new CouldNotDeleteException(__($e->getMessage()));
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById($id)
    {
        $post = $this->getById($id);
        return $this->delete($post);
    }

    /**
     * @inheritDoc
     */
    public function getAll()
    {
        $collection = $this->postCollectionFactory->create();
        $result = [];
        foreach ($collection->getItems() as $item) {
            $result[] = $item->getData();
        }
        return $result;
    }

    /**
     * @inheritDoc
     */
    public function getList(SearchCriteriaInterface $searchCriteria)
    {
        $collection = $this->postCollectionFactory->create();
        $searchResults = $this->searchResultsFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);
        
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());
        $searchResults->setSearchCriteria($searchCriteria);
        return $searchResults;
    }
}
