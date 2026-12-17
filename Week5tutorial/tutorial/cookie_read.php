<?php
if (isset($_COOKIE['username'])) {
    echo "Welcome back, " . htmlspecialchars($_COOKIE['username']);
} else {
    echo "No cookie found.";
}

