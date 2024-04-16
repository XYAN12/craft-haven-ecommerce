<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Product Entity
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $description
 * @property string $price
 * @property int|null $stock
 * @property string|null $image1
 * @property string|null $image2
 * @property string|null $image3
 *
 * @property \App\Model\Entity\AdminActivity[] $admin_activities
 * @property \App\Model\Entity\OrderItem[] $order_items
 * @property \App\Model\Entity\ProductImage[] $product_images
 */
class Product extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'name' => true,
        'description' => true,
        'price' => true,
        'stock' => true,
        'image1' => true,
        'image2' => true,
        'image3' => true,
        'admin_activities' => true,
        'order_items' => true,
        'product_images' => true,
    ];
}
