<?php

declare(strict_types=1);

namespace Test\Blog\Model;

use Magento\Framework\Model\AbstractModel;
use Test\Blog\Api\Data\CommentInterface;
use Test\Blog\Model\ResourceModel\Comment as CommentResourceModel;

class Comment extends AbstractModel implements CommentInterface
{
    /**
     * Initializes the Resource Model
     */
    protected function _construct()
    {
        $this->_init(CommentResourceModel::class);
    }

    /**
     * @inheritDoc
     */
    public function getCommentId() : ?int
    {
        return $this->getData(self::COMMENT_ID);
    }

    /**
     * @inheritDoc
     */
    public function getPostId() : ?int
    {
        return $this->getData(self::POST_ID);
    }

    /**
     * @inheritDoc
     */
    public function setPostId(string $commentId): CommentInterface
    {
        return $this->setData(self::COMMENT_ID, $commentId);
    }

    /**
     * @inheritDoc
     */
    public function getContent() : ?string
    {
        return $this->getData(self::CONTENT);
    }

    /**
     * @inheritDoc
     */
    public function setContent($content): CommentInterface
    {
        return $this->setData(self::CONTENT, $content);
    }

    /**
     * @inheritDoc
     */
    public function getCreatedAt() : ?string
    {
        return $this->getData(self::CREATED_AT);
    }


}
