<?php
// Banking System

require_once 'db.php';
require_once 'config.php';
require_once 'webhook.php';

class Banking {
    
    public static function getAccount($accountId) {
        global $db;
        return $db->findById('bank_accounts', $accountId);
    }
    
    public static function getBalance($accountId) {
        $account = self::getAccount($accountId);
        return $account ? $account['balance'] : 0;
    }
    
    public static function deposit($accountId, $amount, $description = 'Deposit') {
        global $db;
        
        $account = self::getAccount($accountId);
        if (!$account) return false;
        
        $newBalance = $account['balance'] + $amount;
        $db->update('bank_accounts', $accountId, ['balance' => $newBalance]);
        
        self::logTransaction($accountId, null, $amount, 'deposit', $description);
        
        return true;
    }
    
    public static function withdraw($accountId, $amount, $description = 'Withdrawal', $allowNegative = false) {
        global $db;
        
        $account = self::getAccount($accountId);
        if (!$account) return false;
        
        if (!$allowNegative && $account['balance'] < $amount) {
            return false;
        }
        
        $newBalance = $account['balance'] - $amount;
        $db->update('bank_accounts', $accountId, ['balance' => $newBalance]);
        
        self::logTransaction(null, $accountId, $amount, 'withdrawal', $description);
        
        if ($newBalance < 0) {
            self::applyNegativeBalancePenalty($accountId);
        }
        
        return true;
    }
    
    public static function transfer($fromAccountId, $toAccountId, $amount, $description = 'Transfer', $applyTax = true) {
        global $db;
        
        $fromAccount = self::getAccount($fromAccountId);
        $toAccount = self::getAccount($toAccountId);
        
        if (!$fromAccount || !$toAccount) {
            return ['success' => false, 'error' => 'Invalid account'];
        }
        
        if ($fromAccount['balance'] < $amount) {
            return ['success' => false, 'error' => 'Insufficient funds'];
        }
        
        $taxAmount = 0;
        $finalAmount = $amount;
        
        if ($applyTax && TAX_RATE > 0) {
            $taxAmount = round($amount * (TAX_RATE / 100), 2);
            $finalAmount = $amount - $taxAmount;
        }
        
        $newFromBalance = $fromAccount['balance'] - $amount;
        $newToBalance = $toAccount['balance'] + $finalAmount;
        
        $db->update('bank_accounts', $fromAccountId, ['balance' => $newFromBalance]);
        $db->update('bank_accounts', $toAccountId, ['balance' => $newToBalance]);
        
        $transactionId = self::logTransaction($fromAccountId, $toAccountId, $amount, 'transfer', $description, $taxAmount);
        
        if ($taxAmount > 0) {
            $govAccount = self::getAccount(GOVT_ACCOUNT_ID);
            if ($govAccount) {
                $db->update('bank_accounts', GOVT_ACCOUNT_ID, [
                    'balance' => $govAccount['balance'] + $taxAmount
                ]);
            }
        }
        
        Webhook::sendTransaction([
            'type' => 'transfer',
            'from' => $fromAccountId,
            'to' => $toAccountId,
            'amount' => $amount,
            'tax' => $taxAmount,
            'description' => $description
        ]);
        
        return ['success' => true, 'transaction_id' => $transactionId, 'tax' => $taxAmount];
    }
    
    public static function logTransaction($fromAccountId, $toAccountId, $amount, $type, $description, $tax = 0) {
        global $db;
        
        $transaction = [
            'from_account_id' => $fromAccountId,
            'to_account_id' => $toAccountId,
            'amount' => $amount,
            'tax' => $tax,
            'type' => $type,
            'description' => $description,
            'timestamp' => date('c')
        ];
        
        return $db->insert('transactions', $transaction);
    }
    
    public static function getTransactionHistory($accountId, $limit = 50) {
        global $db;
        
        $allTransactions = $db->getAll('transactions');
        $filtered = array_filter($allTransactions, function($t) use ($accountId) {
            return $t['from_account_id'] == $accountId || $t['to_account_id'] == $accountId;
        });
        
        usort($filtered, function($a, $b) {
            return strtotime($b['timestamp']) - strtotime($a['timestamp']);
        });
        
        return array_slice($filtered, 0, $limit);
    }
    
    public static function applyNegativeBalancePenalty($accountId) {
        global $db;
        
        $account = self::getAccount($accountId);
        if (!$account || $account['balance'] >= 0) return;
        
        $penalty = abs($account['balance']) * (Config::get('banking.negative_balance_interest', 20) / 100);
        
        $db->update('bank_accounts', $accountId, [
            'balance' => $account['balance'] - $penalty
        ]);
        
        self::logTransaction(null, $accountId, $penalty, 'penalty', 'Negative balance interest penalty');
        
        Webhook::sendSuspicious([
            'type' => 'negative_balance',
            'account_id' => $accountId,
            'balance' => $account['balance'],
            'penalty' => $penalty
        ]);
    }
}
?>