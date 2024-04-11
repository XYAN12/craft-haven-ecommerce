<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Payment Entity
 *
 * @property int $id
 * @property int $order_id
 * @property int $customer_id
 * @property string $total_price
 * @property string $payment_method
 * @property string $status
 *
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\Customer $customer
 */
class Payment extends Entity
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
        'order_id' => true,
        'customer_id' => true,
        'total_price' => true,
        'payment_method' => true,
        'status' => true,
        'order' => true,
        'customer' => true,
    ];
}
