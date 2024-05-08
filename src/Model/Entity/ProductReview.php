<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ProductReview Entity
 *
 * @property int $review_id
 * @property int|null $userid
 * @property int|null $productid
 * @property int|null $rating
 * @property string|null $review_text
 * @property \Cake\I18n\DateTime $review_date
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Product $product
 */
class ProductReview extends Entity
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
        'userid' => true,
        'productid' => true,
        'rating' => true,
        'review_text' => true,
        'review_date' => true,
        'user' => true,
        'product' => true,
    ];
}
