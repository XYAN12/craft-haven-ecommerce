<div class="contactUs index content">
    <h2><?= __('Customer Inquiry') ?></h2>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Customer Inquiry Details</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                    <tr>
                        <th><?= __('From') ?></th>
                        <th><?= __('Subject') ?></th>
                        <th><?= __('Responded to') ?></th>
                        <th><?= __('Time Received') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td><?= h($contactUs->email) ?></td>
                        <td><?= h($contactUs->heading) ?></td>
                        <td><?= h($contactUs->admin_response) ?></td>
                        <td><?= h($contactUs->created_at) ?></td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div>
                <strong><?= __('Message') ?>:</strong><br>
                <?= nl2br(h($contactUs->message)) ?>
            </div>
            <div class="mt-3">
                <?= $this->Html->link(__('Back'), ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
                <?= $this->Html->link(__('Respond'), ['action' => 'respond', $contactUs->id], ['class' => 'btn btn-success']) ?>
                <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $contactUs->id], ['confirm' => __('Are you sure you want to delete this inquiry?'), 'class' => 'btn btn-danger']) ?>
            </div>
        </div>
    </div>
</div>

