<?php

declare(strict_types=1);

namespace Test\Blog\Api\Data;

interface PostInterface {

    const POST_ID = 'post_id';
    const TITLE = 'title';
    const CONTENT = 'content';
    const IMAGE = 'image';
    const CREATED_AT = 'created_at';

    /**
     * @return string
     */
    public function getPostId(): string;

    /**
     * @param string $postId
     * @return PostInterface
     */
    public function setPostId(string $postId): PostInterface;

    /**
     * @return string|null
     */
    public function getTitle(): ? string;

    /**
     * @param string $title
     * @return PostInterface
     */
    public function setTitle(string $title): PostInterface;

    /**
     * @return string|null
     */
    public function getContent(): ? string;

    /**
     * @param string $content
     * @return PostInterface
     */
    public function setContent(string $content): PostInterface;

    /**
     * @return string|null
     */
    public function getImage(): ? string;

    /**
     * @param string $imagePath
     * @return PostInterface
     */
    public function setImage(string $imagePath): PostInterface;

    /**
     * @return string
     */
    public function getCreateAt(): ? string;
}
