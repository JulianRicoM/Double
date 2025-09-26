<?php
namespace Test\Blog\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\Controller\Result\RedirectFactory;
use Test\Blog\Model\CommentFactory;

class SaveComment extends Action
{   
    /**
     * @param FormKeyValidator
     */
    protected $formKeyValidator;

    /**
     * @param ManagerInterface
     */
    protected $messageManager;

    /**
     * @param RedirectFactory
     */
    protected $resultRedirectFactory;

    /**
     * @param CommentFactory
     */
    protected $commentFactory;

    /**
     * Construct
     * @param Context $context
     * @param FormKeyValidator $formKeyValidator
     * @param ManagerInterface $messageManager
     * @param RedirectFactory $resultRedirectFactory
     * @param CommentFactory $commentFactory
     */
    public function __construct(
        Context $context,
        FormKeyValidator $formKeyValidator,
        ManagerInterface $messageManager,
        RedirectFactory $resultRedirectFactory,
        CommentFactory $commentFactory
    ) {
        parent::__construct($context);
        $this->formKeyValidator = $formKeyValidator;
        $this->messageManager = $messageManager;
        $this->resultRedirectFactory = $resultRedirectFactory;
        $this->commentFactory = $commentFactory;
    }

    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $request = $this->getRequest();

        if (!$this->formKeyValidator->validate($request)) {
            $this->messageManager->addErrorMessage(__('Token inválido.'));
            return $resultRedirect->setPath('blog/index/index');
        }

        $postId = (int) $request->getParam('post_id');
        $content = trim((string) $request->getParam('content'));

        if ($postId && $content && strlen($content) <= 250) {
            try {
                $comment = $this->commentFactory->create();
                $comment->setData([
                    'post_id' => $postId,
                    'content' => $content
                ]);
                $comment->save();

                $this->messageManager->addSuccessMessage(__('Your comment has been sent.'));
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Error saving comment.'));
            }
        } else {
            $this->messageManager->addErrorMessage(__('Invalid comment.'));
        }

        return $resultRedirect->setPath('blog/index/index');
    }
}
