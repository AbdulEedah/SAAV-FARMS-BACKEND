<?php
// includes/functions.php

/**
 * Checks if the chicken product is in season
 * In a full app, this would check the database 'sale_periods' table
 */
function isChickenSeason() {
    $currentDate = date('Y-m-d');
    $seasonStart = "2025-12-01"; // Example Start
    $seasonEnd = "2025-12-31";   // Example End
    
    return ($currentDate >= $seasonStart && $currentDate <= $seasonEnd);
}

/**
 * Formats currency to Nigerian Naira
 */
function formatNaira($amount) {
    return "₦" . number_format($amount, 2);
}
?>