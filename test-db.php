<?php
    include_once("bootstrap.php");

    try {
        $a = \Figma\Db::getInstance();
        $b = \Figma\Db::getInstance();

        echo "Connected!<br>";
        // Singleton check: both variables should point to the very same object
        echo $a === $b ? "Same connection both times (Singleton works)" : "Different connections?!";
    } catch (\Throwable $e) {
        echo "Error: " . \Figma\Security::xss($e->getMessage());
    }
