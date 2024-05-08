<!-- src/Template/Payments/index.ctp -->

<!-- 页面标题和顶部导航栏 -->
<?php $this->assign('title', 'Payments Information'); ?>
<?= $this->element('navbar'); ?>

<div class="row">
    <div class="column">
        <h2>Payment Information</h2>
        <table>
            <tr>
                <th>Payment ID</th>
                <th>Amount</th>
                <th>Payment Date</th>
                <th>Action</th>
            </tr>
            <!-- 循环显示付款信息列表 -->
            <?php foreach ($payments as $payment): ?>
                <tr>
                    <td><?= $payment->id ?></td>
                    <td><?= $payment->amount ?></td>
                    <td><?= $payment->created ?></td>
                    <td><?= $this->Html->link('Edit', ['action' => 'edit', $payment->id]) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
