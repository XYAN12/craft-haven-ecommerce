<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Customer $customer
 */
?>

<div class="container mt-4">
    <div class="row">
        <h2> Customer Details</h2>

        
        <div class="col-md-9">
            <div class="customers view content">
            <br>

            <h4><?= __('Customer Information') ?></h4>
                <table class="table table-striped">
                    <tr>
                        <th><?= __('First Name') ?></th>
                        <td><?= h($customer->first_name) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Last Name') ?></th>
                        <td><?= h($customer->last_name) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Email') ?></th>
                        <td><?= h($customer->email) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Phone') ?></th>
                        <td><?= h($customer->phone) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Id') ?></th>
                        <td><?= $this->Number->format($customer->id) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Address') ?></th>
                        <td><?= h($customer->address) ?></td>
                    </tr>
                </table>
                
                <!-- Related Orders and Payments tables can remain here as originally structured -->
                <div class="related">
                    <br>
                <h4><?= __('Related Orders') ?></h4>
                <?php if (!empty($customer->orders)) : ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <tr>
                            <th scope="col"> <?= __('Id') ?></th>
                            <th scope="col"><?= __('Customer Id') ?></th>
                            <th scope="col"><?= __('Status') ?></th>
                            <th scope="col"><?= __('Total Price') ?></th>
                            <th scope="col"><?= __('Order Date') ?></th>
                            <th scope="col"><?= __('Shipping Address') ?></th>
                            <th scope="col" class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($customer->orders as $order) : ?>
                        <tr>
                            <th scope="row"><?= h($order->id) ?></td>
                            <td scope="row"><?= h($order->customer_id) ?></td>
                            <td scope="row"><?= h($order->status) ?></td>
                            <td scope="row"><?= h($order->total_price) ?></td>
                            <td scope="row"><?= h($order->order_date) ?></td>
                            <td scope="row"><?= h($order->shipping_address) ?></td>
                            <td scope="row" class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Orders', 'action' => 'view', $order->id], ['class' => 'btn btn-primary']) ?>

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
                <?php if (!empty($customer->payments)) : ?>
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
                        <?php foreach ($customer->payments as $payment) : ?>
                        <tr>
                            <th scope="row"><?= h($payment->id) ?></td>
                            <td scope="row"><?= h($payment->order_id) ?></td>
                            <td scope="row"> <?= h($payment->customer_id) ?></td>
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
 </div>