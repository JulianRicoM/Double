<?php

declare(strict_types=1);

namespace Test\Blog\Api\Data;

interface CommentInterface
{
    const COMMENT_ID = 'comment_id';
    const POST_ID    = 'post_id';
    const CONTENT    = 'content';
    const CREATED_AT = 'created_at';

    /**
     * @return int|null
     */
    public function getCommentId();


    /**
     * @return int
     */
    public function getPostId();

    /**
     * @param int $postId
     * @return CommentInterface
     */
    public function setPostId(string $postId) : CommentInterface;

    /**
     *
     * @return string
     */
    public function getContent();

    /**
     * @param string $content
     * @return CommentInterface 
     */
    public function setContent($content): CommentInterface;

    /**
     * @return string|null
     */
    public function getCreatedAt();

}
