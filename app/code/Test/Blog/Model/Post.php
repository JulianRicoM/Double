<?php

declare(strict_types=1);

namespace Test\Blog\Model;

use Magento\Framework\Model\AbstractModel;
use Test\Blog\Api\Data\PostInterface;
use Test\Blog\Model\ResourceModel\Post as PostResourceModel;

class Post extends AbstractModel implements PostInterface
{
    /**
     * Initializes the Resource Model
     */
    protected function _construct()
    {
        $this->_init(PostResourceModel::class);
    }

    /**
     * @inheritDoc
     */
    public function getPostId() : string
    {
        return $this->getData(self::POST_ID);
    }
    /**
     * @inheritDoc
     */
    public function setPostId(string $postId): PostInterface
    {
        return $this->setData(self::POST_ID, $postId);
    }

    /**
     * @inheritDoc
     */
    public function getTitle(): ?string
    {
        return $this->getData(self::TITLE);
    }

    /**
     * @inheritDoc
     */
    public function setTitle(string $title): PostInterface
    {
        return $this->setData(self::TITLE, $title);
    }

    /**
     * @inheritDoc
     */
    public function getContent(): ?string
    {
        return $this->getData(self::CONTENT);
    }

    /**
     * @inheritDoc
     */
    public function setContent(string $content): PostInterface
    {
        return $this->setData(self::CONTENT, $content);
    }

    /**
     * @inheritDoc
     */
    public function getImage(): ?string
    {
        return $this->getData(self::IMAGE);
    }

    /**
     * @inheritDoc
     */
    public function setImage(string $image): PostInterface
    {
        return $this->setData(self::IMAGE, $image);
    }

    /**
     * @inheritDoc
     */
    public function getCreateAt(): ?string
    {
        return $this->getData(self::CREATED_AT);
    }
}
