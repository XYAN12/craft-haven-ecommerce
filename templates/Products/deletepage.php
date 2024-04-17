<h2>Delete Products</h2>

<br><br>

<table id="example" class="table table-striped" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock Quantity</th>
            <th>Image1</th>
            <th>Image2</th>
            <th>Image3</th>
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
            <?= $this->Html->image('product-img/' . h($product->image1), ['alt' => 'Product Image', 'width' => '100', 'height' => '100']) ?>
             </td>
             <td>            
            <?= $this->Html->image('product-img/' . h($product->image2), ['alt' => 'Product Image', 'width' => '100', 'height' => '100']) ?>
             </td>
             <td>            
            <?= $this->Html->image('product-img/' . h($product->image3), ['alt' => 'Product Image', 'width' => '100', 'height' => '100']) ?>
             </td>
            <td class="actions">
            <?= $this->Form->postLink(
                __('Delete'), 
                ['action' => 'delete', $product->id], 
                [
                    'confirm' => __('Are you sure you want to delete # {0}?', $product->id),
                    'class' => 'btn btn-danger' // Adds Bootstrap button classes for styling
                ]
            ) ?>

            </td>

        </tr>
        <?php endforeach; ?>
    </tbody>
    
</table>
