<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Administration> $administrations
 */
?>



<h2>All Products</h2>

<br><br>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">All Products Table</h6>
    </div>
<div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>ID<i class="fas fa-sort"></i></th>
                    <th>Name<i class="fas fa-sort"></i></th>
                    <th>Category<i class="fas fa-sort"></i></th>
                    <th>Price<i class="fas fa-sort"></i></th>
                    <th>Stock Quantity<i class="fas fa-sort"></i></th>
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
          

                    <td><?= $product->has('subcategory') ? h($product->subcategory->name) : 'No Subcategory' ?></td>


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
                        <?= $this->Html->link(__('View on website'), ['action' => 'view', $product->id], ['class' => 'btn btn-primary']) ?>
                        <?= $this->Html->link(__('Update'), ['action' => 'edit', $product->id], ['class' => 'btn btn-primary']) ?>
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
                        </div>
</div>






