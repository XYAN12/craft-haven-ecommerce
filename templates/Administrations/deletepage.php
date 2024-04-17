<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Administration> $administrations
 */
?>
<h2>All Admins </h2>

<br><br>

<table id="example" class="table table-striped" style="width:100%">
    <thead>
        <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email Address</th>
                    <th>Password</th>
                    <th class="actions"><?= __('Actions') ?></th>
                    
                </tr>
            </thead>
            <tbody>
                <?php foreach ($administrations as $administration): ?>
                <tr>
                    <td><?= $this->Number->format($administration->id) ?></td>
                    <td><?= h($administration->first_name) ?></td>
                    <td><?= h($administration->last_name) ?></td>
                    <td><?= h($administration->email) ?></td>
                    <td><?= h($administration->admin_password) ?></td>
                    <td class="actions">
    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $administration->id], 
    ['confirm' => __('Are you sure you want to delete # {0}?', $administration->id),'class' => 'btn btn-danger']) ?>





</td>
                    
                    
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    
