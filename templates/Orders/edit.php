<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 * @var string[]|\Cake\Collection\CollectionInterface $customers
 */
?>

<section class="vh-100">
    <div class="container-fluid h-custom">
        <div>
            <div class="col-md-8 col-lg-6 col-xl-4 mx-auto">
                <?= $this->Form->create($order, ['class' => 'form']) ?>
                <fieldset>
                    <legend><?= __('Edit Order') ?></legend>
                    

                    <?= $this->Form->control('status', [
    'type' => 'select',
    'options' => [
        'pending' => 'Pending',
        'completed' => 'Completed',
        'shipped' => 'Shipped'
    ],
    'class' => 'form-control',
    'empty' => 'Select status', // Optionally add a prompt
    'label' => 'Order Status' // Optionally add a label
]) ?>


                    <?= $this->Form->control('total_price', [
                        'class' => 'form-control',
                        'type' => 'number',
                        'step' => '0.01'  // Allows decimal values for prices
                    ]) ?>
                    <?= $this->Form->control('order_date', [
                        'class' => 'form-control',
                        
                    ]) ?>
                    <?= $this->Form->control('shipping_address', ['class' => 'form-control']) ?>
                </fieldset>
                <div class="text-center text-lg-start mt-4 pt-2">
                    <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</section>
