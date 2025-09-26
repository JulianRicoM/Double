<?php

declare(strict_types=1);

namespace Test\Blog\Model;

use Test\Blog\Api\CommentRepositoryInterface;
use Test\Blog\Api\Data\CommentInterface;
use Test\Blog\Api\Data\CommentSearchResultsInterfaceFactory;
use Test\Blog\Model\CommentFactory;
use Test\Blog\Model\ResourceModel\Comment\CollectionFactory as CommentCollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class CommentRepository implements CommentRepositoryInterface
{
    /**
     * @param CommentFactory
     */
    protected $CommentFactory;

    /**
     * @param CommentCollectionFactory
     */
    protected $CommentCollectionFactory;

    /**
     * @param CommentSearchResultsInterfaceFactory
     */
    protected $searchResultsFactory;

    /**
     * @param CollectionProcessorInterface
     */
    protected $collectionProcessor;

    public function __construct(
        CommentFactory $CommentFactory,
        CommentCollectionFactory $CommentCollectionFactory,
        CommentSearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->CommentFactory = $CommentFactory;
        $this->CommentCollectionFactory = $CommentCollectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * @inheritDoc
     */
    public function getById(int $id)
    {
        $comment = $this->CommentFactory->create();
        $comment->getResource()->load($comment, $id);

        if (!$comment->getcommentId()) {
            throw new NoSuchEntityException(__('comment with id "%1" does not exist.', $id));
        }

        return $comment;
    }

    /**
     * @inheritDoc
     */
    public function save(CommentInterface $comment)
    {
        try {
            $comment->getResource()->save($comment);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__($e->getMessage()));
        }
        return $comment;
    }

    /**
     * @inheritDoc
     */
    public function delete(CommentInterface $comment)
    {
        try {
            $comment->getResource()->delete($comment);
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
        $comment = $this->getById($id);
        return $this->delete($comment);
    }

    /**
     * @inheritDoc
     */
    public function getAll()
    {
        $collection = $this->CommentCollectionFactory->create();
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
        $collection = $this->CommentCollectionFactory->create();
        $searchResults = $this->searchResultsFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);
        
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());
        $searchResults->setSearchCriteria($searchCriteria);
        return $searchResults;
    }
}
