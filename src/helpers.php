<?php

// Makes text safe to display, so typed code cannot run in the page
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}