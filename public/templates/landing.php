<?php
/**
 * Template: Landing Page Base
 */

if (!defined('ABSPATH')) {
    exit;
}

global $post;

$renderer = new LBP_Renderer();
$renderer->render($post);
