<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contactus $contactus
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $contactus->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $contactus->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Contactus'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="contactus form content">
            <?= $this->Form->create($contactus) ?>
            <fieldset>
                <legend><?= __('Edit Contactus') ?></legend>
                <?php
                    echo $this->Form->control('email');
                    echo $this->Form->control('heading');
                    echo $this->Form->control('message');
                    echo $this->Form->control('created_at');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
