<?php
error_reporting(E_ERROR);
require '/home/u783725167/domains/blogdemarketingdigital.com.br/public_html/wp-load.php';
$src=file_get_contents(WP_PLUGIN_DIR.'/wp-auto-post/wp-auto-post.php');
preg_match_all('/function\s+([A-Za-z][A-Za-z0-9_]*)\s*\(/',$src,$fn);
preg_match_all('/add_action\s*\(\s*[\\x27"]([^\\x27"]+)/',$src,$hooks);
preg_match_all('/add_filter\s*\(\s*[\\x27"]([^\\x27"]+)/',$src,$filters);
echo json_encode(['functions'=>array_slice(array_unique($fn[1]),0,100),'hooks'=>array_slice(array_unique($hooks[1]),0,60),'filters'=>array_slice(array_unique($filters[1]),0,40),'has_wp_insert_post'=>str_contains($src,'wp_insert_post'),'has_wp_remote_post'=>str_contains($src,'wp_remote_post'),'has_authorization'=>str_contains($src,'Authorization')],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
