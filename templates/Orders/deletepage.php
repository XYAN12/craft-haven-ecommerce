<h2>Delete Order</h2>

<br><br>

<table id="example" class="table table-striped" style="width:100%">
<thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('customer_id') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th><?= $this->Paginator->sort('total_price') ?></th>
                    <th><?= $this->Paginator->sort('order_date') ?></th>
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
                    <?= $this->Form->postLink(
                __('Delete'), 
                ['action' => 'delete', $order->id], 
                [
                    'confirm' => __('Are you sure you want to delete # {0}?', $order->id),
                    'class' => 'btn btn-danger' // Adds Bootstrap button classes for styling
                ]
            ) ?>
                     </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
