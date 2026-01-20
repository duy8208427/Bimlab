<?php
/**
 * Configuration and Helper Functions
 * Provides base path calculation for relative URLs
 */

// Prevent direct access
if (!defined('INCLUDED')) {
    define('INCLUDED', true);
}

/**
 * Get base path for relative URLs based on current script location
 * @return string Base path (e.g., '', '../', '../../', etc.)
 */
function getBasePath() {
    $scriptPath = $_SERVER['SCRIPT_NAME'];
    $scriptDir = dirname($scriptPath);
    
    // Count directory depth (how many levels deep from root)
    $depth = substr_count($scriptDir, '/');
    
    // If we're in root directory
    if ($depth <= 1) {
        return '';
    }
    
    // Build relative path - each directory level needs one '../'
    $basePath = '';
    for ($i = 1; $i < $depth; $i++) {
        $basePath .= '../';
    }
    
    return $basePath;
}

/**
 * Get current page filename
 * @return string Current page filename
 */
function getCurrentPage() {
    return basename($_SERVER['PHP_SELF']);
}

/**
 * Check if current page matches given page
 * @param string $page Page name to check
 * @return bool True if matches
 */
function isCurrentPage($page) {
    return getCurrentPage() === $page;
}
