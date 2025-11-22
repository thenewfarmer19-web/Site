<?php
// Configuration Loader

class Config {
    private static $config = null;
    
    public static function load() {
        if (self::$config === null) {
            $path = __DIR__ . '/../configs/config.json';
            if (file_exists($path)) {
                $content = file_get_contents($path);
                self::$config = json_decode($content, true);
            } else {
                die('Configuration file not found!');
            }
        }
        return self::$config;
    }
    
    public static function get($key, $default = null) {
        $config = self::load();
        $keys = explode('.', $key);
        $value = $config;
        
        foreach ($keys as $k) {
            if (isset($value[$k])) {
                $value = $value[$k];
            } else {
                return $default;
            }
        }
        
        return $value;
    }
    
    public static function set($key, $value) {
        $config = self::load();
        $keys = explode('.', $key);
        $current = &$config;
        
        foreach ($keys as $i => $k) {
            if ($i === count($keys) - 1) {
                $current[$k] = $value;
            } else {
                if (!isset($current[$k])) {
                    $current[$k] = [];
                }
                $current = &$current[$k];
            }
        }
        
        $path = __DIR__ . '/../configs/config.json';
        file_put_contents($path, json_encode($config, JSON_PRETTY_PRINT));
        self::$config = $config;
        return true;
    }
    
    public static function save($config) {
        $path = __DIR__ . '/../configs/config.json';
        file_put_contents($path, json_encode($config, JSON_PRETTY_PRINT));
        self::$config = $config;
    }
}

define('SITE_NAME', Config::get('site.name', 'BeamEstate'));
define('SITE_TAGLINE', Config::get('site.tagline', 'East Coast RP'));
define('SITE_URL', Config::get('site.url', 'http://localhost'));
define('DISCORD_WEBHOOK_TRANSACTIONS', Config::get('discord.webhook_transactions', ''));
define('DISCORD_WEBHOOK_ADMIN', Config::get('discord.webhook_admin_logs', ''));
define('DISCORD_WEBHOOK_POLICE', Config::get('discord.webhook_police', ''));
define('DISCORD_WEBHOOK_SUSPICIOUS', Config::get('discord.webhook_suspicious', ''));
define('TAX_RATE', Config::get('banking.tax_rate', 2.5));
define('GOVT_ACCOUNT_ID', Config::get('banking.government_account_id', 'GOVT-000001'));
?>