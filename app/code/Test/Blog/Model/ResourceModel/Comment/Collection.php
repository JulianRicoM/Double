<?php

declare(strict_types=1);

namespace Test\Blog\Model\ResourceModel\Comment;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Test\Blog\Model\Comment as Model;
use Test\Blog\Model\ResourceModel\Comment as ResourceModel;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'commet_id';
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