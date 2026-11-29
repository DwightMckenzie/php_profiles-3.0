<?php
  // Escape a value for safe output in HTML
  if (!function_exists('e')) {
    function e($value): string {
      return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
  }