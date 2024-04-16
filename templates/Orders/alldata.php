<h2>All Orders</h2>

<br><br>

<table id="example" class="table table-striped" style="width:100%">
<thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>status</th>
                    <th>Total Price</th>
                    <th>Order Date</th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= $this->Number->format($order->id) ?></td>
                    <td><?= $order->hasValue('customer') ? $this->Html->link($order->customer->first_name, ['controller' => 'Customers', 'action' => 'view', $order->customer->id]) : '' ?></td>
                    <td><?= h($order->status) ?></td>
                    <td><?= $this->Number->format($order->total_price) ?></td>
                    <td><?= h($order->order_date) ?></td>
                    <td class="actions">
                    <?= $this->Html->link(__('View Details'), ['action' => 'view', $order->id], ['class' => 'btn btn-primary']) ?>

                     </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
