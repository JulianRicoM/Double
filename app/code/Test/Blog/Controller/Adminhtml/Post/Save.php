<?php

declare(strict_types=1);

namespace Test\Blog\Controller\Adminhtml\Post;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context as ActionContex;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;

use Test\Blog\Model\PostFactory;

class Save extends Action
{
    /**
     * @param DataPersistorInterface
     */
    protected $dataPersistor;

    /**
     * @param PostFactory
     */
    protected $postFactory;

    /**
     * Construct
     *
     * @param ActionContex $context
     * @param DataPersistorInterface $dataPersistor
     * @param PostFactory $postFactory
     */
    public function __construct(
        ActionContex $context,
        DataPersistorInterface $dataPersistor,
        PostFactory $postFactory
    ) {
        parent::__construct($context);
        $this->dataPersistor = $dataPersistor;
        $this->postFactory = $postFactory;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();

        if (!$data) {
            $this->_redirect('*/*/');
            return;
        }

        try {
            $post = $this->postFactory->create();
            $post->setTitle($data['title']);
            $post->setContent($data['content']);
            
            if (isset($data['image'])) {
                $image = 'pub' . strstr($data["image"][0]["url"], '/media');
                $post->setImage($image);
            }

            $post->save();

            $this->messageManager->addSuccessMessage(__('The Post has been saved.'));
            $this->dataPersistor->clear('post');
            $this->_redirect('*/*/');

        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            $this->dataPersistor->set('post', $data);
            $this->_redirect('*/*/save', ['post_id' => $data['entity_id'] ?? null]);

        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Something went wrong while saving the banner.'));
            $this->_redirect('*/*/save', ['post_id' => $data['post_id'] ?? null]);
        }
    }
}
