<div class="contactUs index content">
    <h2><?= __('Customer Inquiries') ?></h2>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Customer Inquiries Table</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                    <tr>
                        <th><?= $this->Paginator->sort('From') ?></th>
                        <th><?= $this->Paginator->sort('Subject') ?></th>
                        <th><?= $this->Paginator->sort('Responded to') ?></th>
                        <th><?= $this->Paginator->sort('Time Received') ?></th>
                        <th class="actions"><?= __('Actions') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($contactUs as $inquiry): ?>
                        <tr>
                            <td><?= h($inquiry->email) ?></td>
                            <td><?= h($inquiry->heading) ?></td>
                            <td><?= h($inquiry->admin_response) ?></td>
                            <td><?= h($inquiry->created_at) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['action' => 'view', $inquiry->id], ['class' => 'btn btn-primary']) ?>
                                <?= $this->Html->link(__('Respond'), ['action' => 'respond', $inquiry->id], ['class' => 'btn btn-success']) ?>
                                <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $inquiry->id], ['confirm' => __('Are you sure you want to delete # {0}?', $inquiry->id), 'class' => 'btn btn-danger']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first'), ['class' => 'page-link']) ?>
            <?= $this->Paginator->prev('< ' . __('previous'), ['class' => 'page-link']) ?>
            <?= $this->Paginator->numbers(['class' => 'page-link']) ?>
            <?= $this->Paginator->next(__('next') . ' >', ['class' => 'page-link']) ?>
            <?= $this->Paginator->last(__('last') . ' >>', ['class' => 'page-link']) ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
