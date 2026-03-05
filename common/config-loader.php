<?php
/**
 * Configuration Loader Helper
 * Automatically detects city folder and loads appropriate config
 */
function loadCityConfig() {
    // Get the current script's directory
    $currentDir = dirname($_SERVER['SCRIPT_FILENAME']);
    $config = null;
    
    // Check if we're in a city folder (Mumbai, Bangalore, Pune, South-Delhi)
    $cityFolders = ['Mumbai', 'Bangalore', 'Pune', 'South-Delhi'];
    
    // First, try to detect from current directory name (when script is inside city folder)
    $dirName = basename($currentDir);
    if (in_array($dirName, $cityFolders)) {
        $configPath = $currentDir . DIRECTORY_SEPARATOR . 'config.php';
        if (file_exists($configPath)) {
            $config = require $configPath;
            $GLOBALS['CITY_CONFIG'] = $config;
            return $config;
        }
    }
    
    // If not found, check parent directory
    foreach ($cityFolders as $city) {
        $configPath = dirname($currentDir) . DIRECTORY_SEPARATOR . $city . DIRECTORY_SEPARATOR . 'config.php';
        if (file_exists($configPath)) {
            $config = require $configPath;
            $GLOBALS['CITY_CONFIG'] = $config;
            return $config;
        }
    }
    
    // Default fallback config (Gurgaon - original)
    $config = [
        'city_name' => 'Gurgaon',
        'brand_name' => 'Home Tuition Gurgaon',
        'admin_email' => 'dubeyhardik761@gmail.com',
        'smtp_email' => 'dubeyhardik761@gmail.com',
        'smtp_password' => 'kuwo dvqw irje tyfo',
        'phone_1' => '+91-6200030268',
        'phone_2' => '+91-9852162367',
        'contact_email' => 'info@hometuitiongurgaon.com',
        'help_email' => 'help@hometuitiongurgaon.com',
        'website_url' => 'www.hometuitiongurgaon.com',
        'address' => 'F318, F Block Road Sushant Lok III GURGAON',
        'whatsapp_number' => '916200030268',
    ];
    
    $GLOBALS['CITY_CONFIG'] = $config;
    return $config;
}

// Auto-load config when this file is included
if (!isset($GLOBALS['CITY_CONFIG'])) {
    loadCityConfig();
}

// Helper function to get config value
function getConfig($key, $default = '') {
    if (isset($GLOBALS['CITY_CONFIG'][$key])) {
        return $GLOBALS['CITY_CONFIG'][$key];
    }
    return $default;
}

