<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Subcategory $subcategory
 */
?>
<style>
    .table {
        max-width: 100%;
        width: auto;
        border-collapse: collapse;
    }
    .table th, .table td {
        padding: 12px; /* Adjust padding as needed */
        text-align: left;
        border: 1px solid #dddddd;
    }
    .table th {
        background-color: #f2f2f2;
    }
</style>





    <div>
        <div>
            <h1>Subcategory Details</h1>
            <br>
        

<table class="table table-bordered">
    <tr>
        <th>Name</th>
        <td><?= h($subcategory->name) ?></td>
    </tr>
    <tr>
        <th>Subcategory ID</th>
        <td><?= h($subcategory->id) ?></td>
    </tr>
    <tr>
        <th>Category</th>
        <td>
            <?php if ($subcategory->hasValue('category')) : ?>
                <?= $this->Html->link($subcategory->category->name, ['controller' => 'Categories', 'action' => 'view', $subcategory->category->id]) ?>
            <?php endif; ?>
        </td>
    </tr>
</table>


            
            <br><br>
    <h1>Related Products</h1>
    <?php if (!empty($subcategory->products)) : ?>
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th><?= __('Id') ?><i class="fas fa-sort"></i></th>
                        <th><?= __('Name') ?><i class="fas fa-sort"></i></th>
                        <th><?= __('Description') ?><i class="fas fa-sort"></i></th>
                        <th><?= __('Price') ?><i class="fas fa-sort"></i></th>
                        <th><?= __('Stock') ?><i class="fas fa-sort"></i></th>
                        <th><?= __('Image1') ?><i class="fas fa-sort"></i></th>
                        <th><?= __('Image2') ?><i class="fas fa-sort"></i></th>
                        <th><?= __('Image3') ?><i class="fas fa-sort"></i></th>
                        <th class="actions"><?= __('Actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subcategory->products as $product) : ?>
                        <tr>
                            <td><?= h($product->id) ?></td>
                            <td><?= h($product->name) ?></td>
                            <td><?= h($product->description) ?></td>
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
                                <?= $this->Html->link(__('View'), ['controller' => 'Products', 'action' => 'view', $product->id], ['class' => 'btn btn-primary']) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Products', 'action' => 'edit', $product->id], ['class' => 'btn btn-primary']) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Products', 'action' => 'delete', $product->id], ['confirm' => __('Are you sure you want to delete # {0}?', $product->id), 'class' => 'btn btn-danger']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

            </div>
        </div>
    </div>
</div>
