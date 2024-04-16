<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
?>

<div class="container mt-4">
    <div class="row">
        <h2> Order Details</h2>

        
        <div class="col-md-9">
            <div class="customers view content">
            <br>

            <h4><?= __('Order Information') ?></h4>
            
            <table class="table table-striped">
                <tr>
                    <th><?= __('Customer') ?></th>
                    <td><?= $order->hasValue('customer') ? $this->Html->link($order->customer->first_name, ['controller' => 'Customers', 'action' => 'view', $order->customer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($order->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($order->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Total Price') ?></th>
                    <td><?= $this->Number->format($order->total_price) ?></td>
                </tr>
                <tr>
                    <th><?= __('Order Date') ?></th>
                    <td><?= h($order->order_date) ?></td>
                </tr>
                <tr>
                        <th><?= __('Address') ?></th>
                        <td><?= h($order->shipping_address) ?></td>
                    </tr>
            </table>
            
            <div class="related">
                <br>
                <h4><?= __('Related Order Items') ?></h4>
                <?php if (!empty($order->order_items)) : ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <tr>
                            <th scope="col"><?= __('Id') ?></th>
                            <th scope="col"><?= __('Order Id') ?></th>
                            <th scope="col"><?= __('Product Id') ?></th>
                            <th scope="col"><?= __('Quantity') ?></th>
                            <th scope="col"><?= __('Price') ?></th>
                            <th scope="col" class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($order->order_items as $orderItem) : ?>
                        <tr>
                            <th scope="row"><?= h($orderItem->id) ?></td>
                            <td scope="row"><?= h($orderItem->order_id) ?></td>
                            <td scope="row"><?= h($orderItem->product_id) ?></td>
                            <td scope="row"><?= h($orderItem->quantity) ?></td>
                            <td scope="row"><?= h($orderItem->price) ?></td>
                            <td scope="row" class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'OrderItems', 'action' => 'view', $orderItem->id], ['class' => 'btn btn-primary']) ?>

                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <br>
                <h4><?= __('Related Payments') ?></h4>
                <?php if (!empty($order->payments)) : ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <tr>
                            <th scope="col"><?= __('Id') ?></th>
                            <th scope="col"><?= __('Order Id') ?></th>
                            <th scope="col"><?= __('Customer Id') ?></th>
                            <th scope="col"><?= __('Total Price') ?></th>
                            <th scope="col"><?= __('Payment Method') ?></th>
                            <th scope="col"><?= __('Status') ?></th>
                        </tr>
                        <?php foreach ($order->payments as $payment) : ?>
                        <tr>
                            <td scope="row"><?= h($payment->id) ?></td>
                            <td scope="row"><?= h($payment->order_id) ?></td>
                            <td scope="row"><?= h($payment->customer_id) ?></td>
                            <td scope="row"><?= h($payment->total_price) ?></td>
                            <td scope="row"><?= h($payment->payment_method) ?></td>
                            <td scope="row"><?= h($payment->status) ?></td>
                            
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


