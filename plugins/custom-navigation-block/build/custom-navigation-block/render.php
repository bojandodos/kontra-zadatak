<?php
if (!defined('ABSPATH')) exit;

$classes = 'kontra-main-navigation';
if (!empty($block->classes)) $classes .= ' ' . esc_attr($block->classes);

echo '<div class="' . $classes . '">';

// Hamburger toggle
echo '<div class="toggle">
        <span class="line-toggle"></span>
        <span class="line-toggle"></span>
        <span class="line-toggle"></span>
      </div>';

// Render saved InnerBlocks content

echo $content; // now contains the saved core/navigation


echo '</div>';



