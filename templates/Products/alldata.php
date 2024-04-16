<h2>All Products</h2>

<br><br>

<table id="example" class="table table-striped" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock Quantity</th>
            <th>Image</th>
            <th class="actions"><?= __('Actions') ?></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $product): ?>
        <tr>
            <td><?= $this->Number->format($product->id) ?></td>
            <td><?= h($product->name) ?></td>
            <td><?= h($product->price) ?></td>
            <td><?= h($product->stock) ?></td>
            <td>            
            <?= $this->Html->image('product-img/' . h($product->image1), ['alt' => 'Product Image', 'width' => '200', 'height' => '200']) ?>

        </td>
            <td class="actions">
                <?= $this->Html->link(__('View Details'), ['action' => 'view', $product->id], ['class' => 'btn btn-primary']) ?>

            </td>

        </tr>
        <?php endforeach; ?>
    </tbody>
    
</table>
