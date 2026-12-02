<?php
if(PHP_SAPI!=='cli') exit;
error_reporting(E_ERROR);
require '/home/u783725167/domains/blogdemarketingdigital.com.br/public_html/wp-load.php';
$out=[];
foreach(['n8n','webhook','automação','404'] as $q){
 $items=get_posts(['post_type'=>'post','post_status'=>['publish','draft','pending','future'],'s'=>$q,'posts_per_page'=>100]);
 $out[$q]=array_map(fn($p)=>['id'=>$p->ID,'title'=>$p->post_title,'slug'=>$p->post_name,'status'=>$p->post_status],$items);
}
echo json_encode(['slug_exists'=>!!get_page_by_path('webhook-n8n-nao-funciona-producao-erro-404',OBJECT,'post'),'matches'=>$out,'site'=>home_url('/')],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
