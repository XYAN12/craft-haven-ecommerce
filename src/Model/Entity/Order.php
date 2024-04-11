<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Order Entity
 *
 * @property int $id
 * @property int $customer_id
 * @property string $status
 * @property string $total_price
 * @property \Cake\I18n\DateTime $order_date
 * @property string $shipping_address
 *
 * @property \App\Model\Entity\Customer $customer
 * @property \App\Model\Entity\OrderItem[] $order_items
 * @property \App\Model\Entity\Payment[] $payments
 */
class Order extends Entity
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
        'customer_id' => true,
        'status' => true,
        'total_price' => true,
        'order_date' => true,
        'shipping_address' => true,
        'customer' => true,
        'order_items' => true,
        'payments' => true,
    ];
}
