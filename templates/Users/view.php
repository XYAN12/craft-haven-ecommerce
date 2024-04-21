<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="container mt-4" style="text-align: left;">
    <div class="row">
        
        <div class="col-md-9">
            <div class="customers view content">
                <table class="table table-striped">
                <h2 style="text-align: left;">User Details</h2>
                <br><br>
    <tr>
        <th style="text-align: left;"><?= __('Id') ?></th>
        <td style="text-align: left;"><?= $this->Number->format($user->id) ?></td>
    </tr>
    <tr>
        <th style="text-align: left;"><?= __('First Name') ?></th>
        <td style="text-align: left;"><?= h($user->first_name) ?></td>
    </tr>
    <tr>
        <th style="text-align: left;"><?= __('Last Name') ?></th>
        <td style="text-align: left;"><?= h($user->last_name) ?></td>
    </tr>
    <tr>
        <th style="text-align: left;"><?= __('Email') ?></th>
        <td style="text-align: left;"><?= h($user->email) ?></td>
    </tr>
    <tr>
        <th style="text-align: left;"><?= __('Phone') ?></th>
        <td style="text-align: left;"><?= h($user->phone) ?></td>
    </tr>
    <tr>
        <th style="text-align: left;"><?= __('Role') ?></th>
        <td style="text-align: left;"><?= h($user->role) ?></td>
    </tr>
    <tr>
        <th style="text-align: left;"><?= __('Address') ?></th>
        <td style="text-align: left;"><?= h($user->address) ?></td>
    </tr>
</table>

            
            <!--
            <div class="related">
                <h4><?= __('Related Orders') ?></h4>
                <?php if (!empty($user->orders)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('User Id') ?></th>
                            <th><?= __('Total Price') ?></th>
                            <th><?= __('Status') ?></th>
                            <th><?= __('Order Date') ?></th>
                            <th><?= __('Shipping Address') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($user->orders as $order) : ?>
                        <tr>
                            <td><?= h($order->id) ?></td>
                            <td><?= h($order->user_id) ?></td>
                            <td><?= h($order->total_price) ?></td>
                            <td><?= h($order->status) ?></td>
                            <td><?= h($order->order_date) ?></td>
                            <td><?= h($order->shipping_address) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Orders', 'action' => 'view', $order->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Orders', 'action' => 'edit', $order->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Orders', 'action' => 'delete', $order->id], ['confirm' => __('Are you sure you want to delete # {0}?', $order->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
                        -->
        </div>
    </div>
</div>


