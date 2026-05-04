<?php
/**
 * TAVARDT Elite Nextcloud Security & Performance Snippets
 * 
 * Instructions: Add these key-value pairs into the main array of your 
 * Nextcloud `config/config.php` file.
 */

$CONFIG = array (
  
  // 1. Force HTTPS (Critical for enterprise security)
  'overwriteprotocol' => 'https',

  // 2. Strict Trusted Domains (Prevents Host Header Poisoning)
  // Ensure ONLY your exact domains are listed here.
  'trusted_domains' => 
  array (
    0 => 'cloud.tavardt.com',
  ),

  // 3. Hybrid Cache Architecture (Performance & Stability)
  // Use APCu for ultra-fast local memory cache
  'memcache.local' => '\\OC\\Memcache\\APCu',
  
  // Use Redis strictly for File Locking and Distributed Cache
  // This prevents DB deadlocks when multiple users edit files simultaneously.
  'memcache.distributed' => '\\OC\\Memcache\\Redis',
  'memcache.locking' => '\\OC\\Memcache\\Redis',
  'redis' => 
  array (
    'host' => '127.0.0.1',
    'port' => 6379,
    'timeout' => 1.5,
  ),

  // 4. Default Phone Region (Reduces log noise and fixes warning)
  'default_phone_region' => 'BR',

  // 5. Hide simple passwords policy (Enforce strong passwords)
  'password_policy' => 
  array (
    'minLength' => 10,
    'enforceNumeric' => true,
    'enforceUpperLowerCase' => true,
    'enforceSpecialCharacters' => true,
    'generateLength' => 16,
  ),

  // 6. Maintenance Window (Optimizes background jobs during off-hours)
  // Prevents heavy tasks from running during business hours.
  'maintenance_window_start' => 1, // 1 AM UTC
);
