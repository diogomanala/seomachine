<?php
// Diagnostic-only, no writes, no credentials or secrets in output.
error_reporting(E_ERROR);
require '/home/u783725167/domains/blogdemarketingdigital.com.br/public_html/wp-load.php';
$posts=get_posts(['post_type'=>'post','post_status'=>['publish','draft','pending','future'],'s'=>'lovable','posts_per_page'=>100]);
$rows=[];
foreach($posts as $p){$rows[]=['id'=>$p->ID,'slug'=>$p->post_name,'title'=>$p->post_title,'status'=>$p->post_status];}
$plugin=WP_PLUGIN_DIR.'/wp-auto-post/wp-auto-post.php';
$src=@file_get_contents($plugin);
preg_match_all('/register_rest_route\s*\([^;]{0,180}/',$src?:'', $rt);
preg_match_all('/admin_post_[a-zA-Z0-9_]+/',$src?:'',$hk);
$e=WP_PLUGIN_DIR.'/wp-auto-post/endpoint.php';
echo json_encode(['wordpress'=>get_bloginfo('url'),'posts'=>$rows,'slug_exists'=>boolval(get_page_by_path('lovable-nao-aparece-google-apos-migrar',OBJECT,'post')),'wp_auto_post_active'=>is_plugin_active('wp-auto-post/wp-auto-post.php'),'rest_register_candidates'=>array_slice($rt[0],0,5),'admin_post_hooks'=>array_values(array_unique($hk[0])),'endpoint_size'=>file_exists($e)?filesize($e):0],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
