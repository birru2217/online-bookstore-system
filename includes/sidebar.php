<?php
// sidebar.php — reusable contextual sidebar markup.
function render_sidebar(array $items = []): void {
    if (empty($items)) {
        return;
    }
    echo '<aside class="page-sidebar">';
    echo '<div class="card" style="padding:1rem;">';
    echo '<h3>Quick Links</h3>';
    echo '<ul style="list-style:none;padding:0;margin:0;">';
    foreach ($items as $label => $href) {
        echo '<li><a href="'.e($href).'">'.e($label).'</a></li>';
    }
    echo '</ul>';
    echo '</div>';
    echo '</aside>';
}
