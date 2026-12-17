<?php
require 'session_config.php'
$_SESSION['username'] = 'Ram';
$_SESSION['visit_count'] = ($_SESSION['visit_count'] ?? 0) + 1;
echo "Visit count: " . $_SESSION['visit_count'];

