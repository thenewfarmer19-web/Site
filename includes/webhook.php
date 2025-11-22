<?php
// Discord Webhook Helper

require_once 'config.php';

class Webhook {
    
    public static function send($url, $data) {
        if (empty($url)) return false;
        
        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return $response;
    }
    
    public static function sendTransaction($data) {
        $embed = [
            'embeds' => [[
                'title' => 'Transaction Alert',
                'description' => sprintf(
                    "**Type:** %s\n**Amount:** €%s\n**Tax:** €%s\n**Description:** %s",
                    ucfirst($data['type']),
                    number_format($data['amount'], 2),
                    number_format($data['tax'] ?? 0, 2),
                    $data['description'] ?? 'N/A'
                ),
                'color' => 3066993,
                'footer' => ['text' => SITE_NAME . ' Banking System'],
                'timestamp' => date('c')
            ]]
        ];
        
        return self::send(DISCORD_WEBHOOK_TRANSACTIONS, $embed);
    }
    
    public static function sendAdminLog($action, $details, $userId = null) {
        $embed = [
            'embeds' => [[
                'title' => 'Admin Action',
                'description' => sprintf(
                    "**Action:** %s\n**Details:** %s\n**Admin ID:** %s",
                    $action,
                    $details,
                    $userId ?? 'System'
                ),
                'color' => 15158332,
                'footer' => ['text' => SITE_NAME . ' Admin Panel'],
                'timestamp' => date('c')
            ]]
        ];
        
        return self::send(DISCORD_WEBHOOK_ADMIN, $embed);
    }
    
    public static function sendPolice($type, $data) {
        $colors = [
            'fine' => 15844367,
            'arrest' => 15158332,
            'impound' => 10181046
        ];
        
        $embed = [
            'embeds' => [[
                'title' => 'Police Activity: ' . ucfirst($type),
                'description' => $data['description'] ?? 'Police action logged',
                'color' => $colors[$type] ?? 5814783,
                'fields' => $data['fields'] ?? [],
                'footer' => ['text' => SITE_NAME . ' Police MDT'],
                'timestamp' => date('c')
            ]]
        ];
        
        return self::send(DISCORD_WEBHOOK_POLICE, $embed);
    }
    
    public static function sendSuspicious($data) {
        $embed = [
            'embeds' => [[
                'title' => 'Suspicious Activity Detected',
                'description' => sprintf(
                    "**Type:** %s\n**Details:** %s",
                    ucfirst($data['type']),
                    json_encode($data, JSON_PRETTY_PRINT)
                ),
                'color' => 16711680,
                'footer' => ['text' => SITE_NAME . ' Security System'],
                'timestamp' => date('c')
            ]]
        ];
        
        return self::send(DISCORD_WEBHOOK_SUSPICIOUS, $embed);
    }
}
?>