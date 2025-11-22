<?php
// Authentication System

require_once 'db.php';
require_once 'config.php';

class Auth {
    
    public static function login($discord_name, $password) {
        global $db;
        
        $user = $db->findBy('users', 'discord_name', $discord_name);
        
        if (!$user) {
            return false;
        }
        
        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['discord_name'] = $user['discord_name'];
            $_SESSION['is_admin'] = $user['is_admin'] ?? false;
            $_SESSION['is_police_chief'] = $user['is_police_chief'] ?? false;
            $_SESSION['active_character_id'] = null;
            
            self::logActivity($user['id'], 'login', 'User logged in');
            
            return true;
        }
        
        return false;
    }
    
    public static function register($discord_name, $password, $ingame_name = '') {
        global $db;
        
        if ($db->findBy('users', 'discord_name', $discord_name)) {
            return ['success' => false, 'error' => 'Username already exists'];
        }
        
        $userId = $db->generateId('USER');
        $bankId = $db->generateId('BANK');
        
        $user = [
            'id' => $userId,
            'discord_name' => $discord_name,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'is_admin' => false,
            'is_police_chief' => false,
            'bank_account_id' => $bankId,
            'characters' => [],
            'credit_score' => 750,
            'created_at' => date('c')
        ];
        
        $db->insert('users', $user);
        
        $bankAccount = [
            'id' => $bankId,
            'type' => 'personal',
            'owner_id' => $userId,
            'balance' => Config::get('banking.starting_balance', 5000),
            'created_at' => date('c')
        ];
        
        $db->insert('bank_accounts', $bankAccount);
        
        return ['success' => true, 'user_id' => $userId];
    }
    
    public static function logout() {
        session_destroy();
        header('Location: /login.php');
        exit;
    }
    
    public static function requireLogin() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login.php');
            exit;
        }
    }
    
    public static function requireAdmin() {
        self::requireLogin();
        if (!$_SESSION['is_admin']) {
            die('Admin access required');
        }
    }
    
    public static function requirePoliceChief() {
        self::requireLogin();
        if (!$_SESSION['is_police_chief']) {
            die('Police Chief access required');
        }
    }
    
    public static function getCurrentUser() {
        global $db;
        if (!isset($_SESSION['user_id'])) {
            return null;
        }
        return $db->findById('users', $_SESSION['user_id']);
    }
    
    public static function getActiveCharacter() {
        global $db;
        if (!isset($_SESSION['active_character_id'])) {
            return null;
        }
        return $db->findById('characters', $_SESSION['active_character_id']);
    }
    
    public static function switchCharacter($characterId) {
        global $db;
        $user = self::getCurrentUser();
        if (!$user) return false;
        
        $character = $db->findById('characters', $characterId);
        if (!$character || $character['user_id'] != $user['id']) {
            return false;
        }
        
        $_SESSION['active_character_id'] = $characterId;
        return true;
    }
    
    public static function logActivity($userId, $action, $details) {
        global $db;
        $log = [
            'user_id' => $userId,
            'action' => $action,
            'details' => $details,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'timestamp' => date('c')
        ];
        $db->insert('audit_logs', $log);
    }
    
    public static function changePassword($userId, $newPassword) {
        global $db;
        return $db->update('users', $userId, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
    }
}
?>