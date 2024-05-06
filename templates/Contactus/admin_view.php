
<h2>All Contact Messages</h2>

<br><br>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">All Contact Messages Table</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                <tr>
                    <th>ID<i class="fas fa-sort"></i></th>
                    <th>Email<i class="fas fa-sort"></i></th>
                    <th>Heading<i class="fas fa-sort"></i></th>
                    <th>Message<i class="fas fa-sort"></i></th>
                    <th>Admin Response<i class="fas fa-sort"></i></th>
                    <th>Created At<i class="fas fa-sort"></i></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($contactus as $message): ?>
                    <tr>
                        <td><?= $this->Number->format($message->id) ?></td>
                        <td><?= h($message->email) ?></td>
                        <td><?= h($message->heading) ?></td>
                        <td><?= h($message->message) ?></td>
                        <td><?= h($message->admin_response) ?></td>
                        <td><?= h($message->created_at->format('Y-m-d H:i:s')) ?></td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['action' => 'view', $message->id], ['class' => 'btn btn-primary']) ?>
                            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $message->id], ['class' => 'btn btn-primary']) ?>
                            <?= $this->Form->postLink(
                                __('Delete'),
                                ['action' => 'delete', $message->id],
                                [
                                    'confirm' => __('Are you sure you want to delete # {0}?', $message->id),
                                    'class' => 'btn btn-danger' // Adds Bootstrap button classes for styling
                                ]
                            ) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="paginator">
            <ul class="pagination">
                <?= $this->Paginator->first('<< ' . __('first')) ?>
                <?= $this->Paginator->prev('< ' . __('previous')) ?>
                <?= $this->Paginator->numbers() ?>
                <?= $this->Paginator->next(__('next') . ' >') ?>
                <?= $this->Paginator->last(__('last') . ' >>') ?>
            </ul>
            <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
        </div>
    </div>
</div>
