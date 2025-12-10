<?php

class Sanitizer {
    // Fungsi statis untuk membersihkan output
    public static function escape($string)
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}