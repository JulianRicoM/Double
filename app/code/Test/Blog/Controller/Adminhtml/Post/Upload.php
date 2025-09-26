<?php

declare(strict_types=1);

namespace Test\Blog\Controller\Adminhtml\Post;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\MediaStorage\Model\File\UploaderFactory;
use Magento\Framework\Filesystem;
use Magento\Framework\App\Filesystem\DirectoryList;

class Upload extends Action
{
    protected $uploaderFactory;
    protected $filesystem;

    public function __construct(
        Context $context,
        UploaderFactory $uploaderFactory,
        Filesystem $filesystem
    ) {
        parent::__construct($context);
        $this->uploaderFactory = $uploaderFactory;
        $this->filesystem = $filesystem;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        try {
            $uploader = $this->uploaderFactory->create(['fileId' => $data['param_name']]);
            $uploader->setAllowedExtensions(['jpg', 'jpeg', 'png', 'gif']);
            $uploader->setAllowRenameFiles(true);
            $uploader->setFilesDispersion(false);

            $mediaDirectory = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
            $destinationPath = $mediaDirectory->getAbsolutePath('Posts/');

            $result = $uploader->save($destinationPath);

            
            return $this->getResponse()->representJson(json_encode([
                'name' => $result['file'],
                'type' => $result['type'],
                'url'  => $this->_url->getBaseUrl(['_type' => \Magento\Framework\UrlInterface::URL_TYPE_MEDIA]) . 'Posts/' . $result['file']
            ]));
            
        } catch (\Exception $e) {
            return ['error' => $e->getMessage(), 'errorcode' => $e->getCode()];
        }
    }
}
