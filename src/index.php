<?php

function getGreeting() {
    return "Hello from PHP in Docker! 🐳";
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) {
    echo getGreeting() . PHP_EOL;
}
