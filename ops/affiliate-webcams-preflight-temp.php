<?php
if(PHP_SAPI!=='cli')exit;
require '/home/u783725167/domains/blogdemarketingdigital.com.br/public_html/wp-load.php';
$slug='logitech-c920s-vs-brio-500-qual-webcam-vale-a-pena';
$results=[];
foreach(['webcam','c920','brio 500'] as $term){
  $posts=get_posts(['post_type'=>'post','post_status'=>['publish','draft','pending','future'],'s'=>$term,'posts_per_page'=>100]);
  $results[$term]=array_map(fn($x)=>['id'=>$x->ID,'title'=>$x->post_title,'slug'=>$x->post_name,'status'=>$x->post_status],$posts);
}
echo json_encode(['slug_exists'=>!!get_page_by_path($slug,OBJECT,'post'),'matched'=>$results,'home'=>home_url('/')],JSON_UNESCAPED_UNICODE);
