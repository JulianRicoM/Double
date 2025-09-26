<?php
namespace Test\Blog\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Test\Blog\Model\PostFactory;
use Test\Blog\Model\CommentFactory;
use Magento\Framework\App\ResourceConnection;

class AddSamplePostAndComments implements DataPatchInterface
{
    /**
     * @var ModuleDataSetupInterface
     */
    private $moduleDataSetup;

    /**
     * @var PostFactory
     */
    private $postFactory;

    /**
     * @var CommentFactory
     */
    private $commentFactory;

    /**
     * @var ResourceConnection
     */
    private $resource;

    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        PostFactory $postFactory,
        CommentFactory $commentFactory,
        ResourceConnection $resource
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->postFactory = $postFactory;
        $this->commentFactory = $commentFactory;
        $this->resource = $resource;
    }

    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        // Create an example post
        $post = $this->postFactory->create();
        $post->setTitle('Hello World');
        $post->setContent('This is the initial content of the post.');
        // Example path but the image only appears when it is actually loaded
        $post->setImage('pub/media/sample-image.jpg'); 
        $post->save();

        $postId = $post->getId();

        // Create some comments associated with that Post
        $comments = [
            'Very good article, thanks for sharing.',
            'I would like more detail in the next posts.',
            'Excellent content, I look forward to more posts.'
        ];

        foreach ($comments as $text) {
            $comment = $this->commentFactory->create();
            $comment->setData([
                'post_id' => $postId,
                'content' => $text
            ]);
            $comment->save();
        }

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    public static function getDependencies()
    {
        return [];
    }

    public function getAliases()
    {
        return [];
    }
}
