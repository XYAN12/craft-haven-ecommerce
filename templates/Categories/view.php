


<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Category $category
 */
?>


<h2><?= h($category->name) ?>'s Related Subcategories</h2>

<br>

<br><br>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Related Subcategories Table</h6>

    </div>

    <div class="card-body">
        <?php if (!empty($category->subcategories)) : ?>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Subcategory ID<i class="fas fa-sort"></i></th>
                            <th>Name<i class="fas fa-sort"></i></th>
                            <th class="actions"><?= __('Actions') ?></th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($category->subcategories as $subcategory) : ?>
                            <tr>
                                <td><?= h($subcategory->id) ?></td>
                                <td><?= h($subcategory->name) ?></td>
                                <td class="actions">
                                    <?= $this->Html->link(__('View Details'), ['controller' => 'Subcategories', 'action' => 'view', $subcategory->id], ['class' => 'btn btn-primary']) ?>
                                    <?= $this->Html->link(__('Edit'), ['controller' => 'Subcategories', 'action' => 'edit', $subcategory->id], ['class' => 'btn btn-primary']) ?>
                                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Subcategories', 'action' => 'delete', $subcategory->id], ['confirm' => __('Are you sure you want to delete # {0}?', $subcategory->id), 'class' => 'btn btn-danger']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

