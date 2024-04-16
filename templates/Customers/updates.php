<h2>Update Customers</h2>

<br><br>

<table id="example" class="table table-striped" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Address</th>
            <th>Phone</th>
            <th class="actions"><?= __('Actions') ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($customers as $customer): ?>
        <tr>
            <td><?= h($customer->id) ?></td>
            <td><?= h($customer->first_name) ?></td>
            <td><?= h($customer->last_name) ?></td>
            <td><?= h($customer->email) ?></td>
            <td><?= h($customer->address) ?></td>
            <td><?= h($customer->phone) ?></td>
            <td class="actions">
    <?= $this->Html->link(__('Update'), ['action' => 'adminupdate', $customer->id], ['class' => 'btn btn-primary']) ?>
</td>

        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
