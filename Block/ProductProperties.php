<?php

namespace KingfisherDirect\Posthog\Block;

use KingfisherDirect\Posthog\Helper\Data as PosthogHelper;
use KingfisherDirect\Posthog\Model\AttributeValueResolver;
use KingfisherDirect\Posthog\Model\ProductAttributesConfig;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\Template\Context;

class ProductProperties extends AbstractPosthogBlock
{
    private const IN_STOCK_KEY = 'product_in_stock';

    private ?array $attributeCodes = null;

    public function __construct(
        Context $context,
        private Registry $registry,
        private ProductAttributesConfig $attributesConfig,
        PosthogHelper $posthogHelper,
        private AttributeValueResolver $attributeValueResolver,
        array $data = []
    ) {
        parent::__construct($context, $posthogHelper, $data);
    }

    public function getPropertyKeys(): array
    {
        $keys = array_map(
            static fn (string $attributeCode): string => 'product_' . $attributeCode,
            $this->getAttributeCodes()
        );
        $keys[] = self::IN_STOCK_KEY;

        return $keys;
    }

    public function getPropertiesToRegister(): array
    {
        $product = $this->registry->registry('product');
        if (!$product) {
            return [];
        }

        $properties = $this->attributeValueResolver->resolveProperties($product, $this->getAttributeCodes());
        $properties[self::IN_STOCK_KEY] = (bool) $product->isSalable();

        return $properties;
    }

    private function getAttributeCodes(): array
    {
        return $this->attributeCodes ??= $this->attributesConfig->getAttributesForProductPage();
    }
}
