<?php
// Utility Helper Functions

class Helpers {
    
    public static function formatMoney($amount) {
        return '€' . number_format($amount, 0);
    }
    
    public static function formatDate($timestamp) {
        return date('M j, Y', strtotime($timestamp));
    }
    
    public static function formatDateTime($timestamp) {
        return date('M j, Y g:i A', strtotime($timestamp));
    }
    
    public static function timeAgo($timestamp) {
        $time = strtotime($timestamp);
        $diff = time() - $time;
        
        if ($diff < 60) return $diff . ' seconds ago';
        if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
        if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
        if ($diff < 604800) return floor($diff / 86400) . ' days ago';
        if ($diff < 2592000) return floor($diff / 604800) . ' weeks ago';
        return self::formatDate($timestamp);
    }
    
    public static function uploadImage($file, $directory = 'uploads') {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $file['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            return ['success' => false, 'error' => 'Invalid file type'];
        }
        
        $newName = uniqid() . '_' . time() . '.' . $ext;
        $targetPath = __DIR__ . '/../' . $directory . '/' . $newName;
        
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return ['success' => true, 'path' => $directory . '/' . $newName];
        }
        
        return ['success' => false, 'error' => 'Upload failed'];
    }
    
    public static function sanitize($string) {
        return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
    }
    
    public static function redirect($url) {
        header('Location: ' . $url);
        exit;
    }
    
    public static function isAdmin() {
        return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
    }
    
    public static function isPoliceChief() {
        return isset($_SESSION['is_police_chief']) && $_SESSION['is_police_chief'] === true;
    }
}
?>