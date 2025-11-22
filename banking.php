<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/banking.php';
require_once 'includes/helpers.php';
session_start();

Auth::requireLogin();

$user = Auth::getCurrentUser();
$bankAccount = Banking::getAccount($user['bank_account_id']);

$error = '';
$success = '';

// Handle money transfer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'transfer') {
    $recipientName = trim($_POST['recipient_discord_name']);
    $amount = floatval($_POST['amount']);
    $description = trim($_POST['description']);
    
    if (empty($recipientName) || $amount <= 0) {
        $error = 'Invalid transfer details';
    } else {
        $recipient = $db->findBy('users', 'discord_name', $recipientName);
        
        if (!$recipient) {
            $error = 'Recipient not found';
        } elseif ($recipient['id'] == $user['id']) {
            $error = 'Cannot transfer to yourself';
        } else {
            $result = Banking::transfer(
                $user['bank_account_id'],
                $recipient['bank_account_id'],
                $amount,
                $description
            );
            
            if ($result['success']) {
                $success = 'Transfer successful! Tax: ' . Helpers::formatMoney($result['tax']);
                $bankAccount = Banking::getAccount($user['bank_account_id']); // Refresh balance
            } else {
                $error = $result['error'];
            }
        }
    }
}

$transactions = Banking::getTransactionHistory($user['bank_account_id'], 50);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banking - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>Banking</h1>
                <p class="text-muted">Manage your finances</p>
            </div>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <!-- Account Info -->
        <div class="bank-card">
            <div class="bank-card-header">
                <h2>Account Balance</h2>
                <div class="account-number">ID: <?php echo $bankAccount['id']; ?></div>
            </div>
            <div class="bank-balance">
                <?php echo Helpers::formatMoney($bankAccount['balance']); ?>
            </div>
            <div class="bank-card-footer">
                <div>Credit Score: <strong><?php echo $user['credit_score'] ?? 750; ?></strong></div>
                <div>Tax Rate: <strong><?php echo TAX_RATE; ?>%</strong></div>
            </div>
        </div>
        
        <!-- Transfer Money -->
        <div class="card">
            <h2>Transfer Money</h2>
            <form method="POST" class="transfer-form">
                <input type="hidden" name="action" value="transfer">
                
                <div class="form-group">
                    <label>Recipient Discord Name</label>
                    <input type="text" name="recipient_discord_name" required placeholder="username#1234">
                </div>
                
                <div class="form-group">
                    <label>Amount</label>
                    <input type="number" name="amount" required min="1" step="0.01" placeholder="1000">
                    <small class="text-muted">Note: <?php echo TAX_RATE; ?>% tax will be applied</small>
                </div>
                
                <div class="form-group">
                    <label>Description (Optional)</label>
                    <input type="text" name="description" placeholder="Payment for...">
                </div>
                
                <button type="submit" class="btn btn-primary">Send Money</button>
            </form>
        </div>
        
        <!-- Transaction History -->
        <div class="card">
            <h2>Transaction History</h2>
            <?php if (empty($transactions)): ?>
                <p class="text-muted">No transactions yet</p>
            <?php else: ?>
                <div class="transaction-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Tax</th>
                                <th>Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $tx): ?>
                                <tr>
                                    <td><?php echo Helpers::formatDateTime($tx['timestamp']); ?></td>
                                    <td><span class="badge"><?php echo ucfirst($tx['type']); ?></span></td>
                                    <td><?php echo Helpers::sanitize($tx['description']); ?></td>
                                    <td class="<?php echo $tx['to_account_id'] == $user['bank_account_id'] ? 'positive' : 'negative'; ?>">
                                        <?php echo $tx['to_account_id'] == $user['bank_account_id'] ? '+' : '-'; ?>
                                        <?php echo Helpers::formatMoney($tx['amount']); ?>
                                    </td>
                                    <td><?php echo Helpers::formatMoney($tx['tax'] ?? 0); ?></td>
                                    <td>-</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>