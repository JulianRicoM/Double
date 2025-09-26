<?php

declare(strict_types=1);

namespace Test\Blog\Model\ResourceModel\Post;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Test\Blog\Model\Post as Model;
use Test\Blog\Model\ResourceModel\Post as ResourceModel;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'post_id';
    /**
     * Define the resource model & the model.
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(Model::class, ResourceModel::class);
    }
}
