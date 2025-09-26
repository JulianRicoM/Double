<?php
declare(strict_types=1);

namespace Test\Blog\ViewModel;

use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Reflection\DataObjectProcessor;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;
use Test\Blog\Api\Data\PostInterface;
use Test\Blog\Api\PostRepositoryInterface;

class PostList implements ArgumentInterface
{
    public function __construct(
        private readonly PostRepositoryInterface $postRepository,
        private readonly SearchCriteriaBuilder $searchCriteriaBuilder,
        private readonly StoreManagerInterface $storeManager,
        private readonly DataObjectProcessor $dataObjectProcessor,
        private readonly Json $json                
    ) {}

    /**
     * @return PostInterface[]
     */
    public function getPosts(): array
    {
        $criteria = $this->searchCriteriaBuilder->create();
        $result = $this->postRepository->getList($criteria);
        return $result->getItems(); // típicamente [id => PostInterface]
    }

    public function getPostsArray(): array
    {
        $items = $this->getPosts();
        $out = [];

        foreach ($items as $post) {
            $row = $this->dataObjectProcessor->buildOutputDataArray(
                $post,
                PostInterface::class
            );
            if (!empty($row['image'])) {
                $row['image_url'] = $this->getImageUrl((string)$row['image']);
            }
            if (!empty($row['created_at'])) {
                $row['created_at_iso'] = date(DATE_ATOM, strtotime((string)$row['created_at']));
            }
            $out[] = $row;
        }

        return $out;
    }

    
    public function getPostsJson(): string
    {
        return $this->json->serialize($this->getPostsArray());
    }

    private function getImageUrl(string $imagePath): string
    {
        $imagePath = preg_replace('/^pub\//', '', $imagePath);
        $imagePath = preg_replace('/^media\//', '', $imagePath);
        return rtrim($this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA), '/')
            . '/' . ltrim($imagePath, '/');
    }
}
