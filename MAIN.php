<!-- SANTOS Jeorge Andrei Benedict Manito
WD-201
15/01/26 -->

<?php
include 'mod5/classes/Account.php';
include 'mod5/classes/Customer.php';

$accounts = [
    new Account(20986323, 'Checking', 1000.00),
    new Account(20986992, 'Savings', 14000.00),
    new Account(20986996, 'Payroll', 0.00),
    new Account(20986993, 'Emergency Funds', -9000.00)
];

$customer = new Customer('SANTOS', 'Jeorge Andrei Benedict Manito', $accounts);
?>

<?php include 'mod5/includes/header.php'; ?>

<h2><?= $customer -> getFullName(); ?> <br><br>Account Overview</h2>

<table>
    <tr>
        <th>Account Number</th>
        <th>Account Type</th>
        <th>Balance</th>
    </tr>

    <?php foreach ($customer -> accounts as $account): ?>
        <tr>
            <td><?= $account -> number; ?></td>
            <td><?= $account -> type; ?></td>

            <?php if ($account -> balance >= 0): ?>
                <td class="credit">
                    ₱<?= number_format($account -> balance, 2); ?>
                </td>
            <?php else: ?>
                <td class="overdrawn">
                    ₱<?= number_format($account -> balance, 2); ?>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
</table>

<?php include 'mod5/includes/footer.php'; ?>
