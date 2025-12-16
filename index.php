<?php

/**
 * This file allows CodeIgniter to be accessed from the root folder
 * when installed in a subfolder. It redirects all requests to the public folder.
 */

// Simply include the public index.php - CodeIgniter will handle the routing
require_once __DIR__ . '/public/index.php';
