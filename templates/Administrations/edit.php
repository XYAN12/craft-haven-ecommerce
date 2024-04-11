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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $administration->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $administration->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Administrations'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="administrations form content">
            <?= $this->Form->create($administration) ?>
            <fieldset>
                <legend><?= __('Edit Administration') ?></legend>
                <?php
                    echo $this->Form->control('first_name');
                    echo $this->Form->control('last_name');
                    echo $this->Form->control('admin_password');
                    echo $this->Form->control('email');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
