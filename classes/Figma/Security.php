<?php
    namespace Figma;

    class Security {
        // make text safe to print in HTML (protects against XSS)
        // static = you call it on the class: Security::xss($text), no "new" needed
        public static function xss(?string $value): string {
            // turns < > " ' & into harmless HTML entities like &lt; and &#039;
            // ENT_QUOTES = also escape single quotes (we use them in style='...')
            return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
        }
    }
