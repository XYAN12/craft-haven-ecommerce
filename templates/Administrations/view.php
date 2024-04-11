<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Administration $administration
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Administration'), ['action' => 'edit', $administration->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Administration'), ['action' => 'delete', $administration->id], ['confirm' => __('Are you sure you want to delete # {0}?', $administration->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Administrations'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Administration'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="administrations view content">
            <h3><?= h($administration->first_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('First Name') ?></th>
                    <td><?= h($administration->first_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Last Name') ?></th>
                    <td><?= h($administration->last_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Admin Password') ?></th>
                    <td><?= h($administration->admin_password) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($administration->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($administration->id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
