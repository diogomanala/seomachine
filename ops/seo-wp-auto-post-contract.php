<?php
error_reporting(E_ERROR);
require '/home/u783725167/domains/blogdemarketingdigital.com.br/public_html/wp-load.php';
$src=file_get_contents(WP_PLUGIN_DIR.'/wp-auto-post/wp-auto-post.php');
$lines=preg_split('/\r?\n/',$src);
$fns=['processar_create_post','processar_upload_image','processar_check_post_title','processar_evento_webhook','wap_upload_imagem_robusta'];
$out=[];
foreach($fns as $fn){
 $hits=[];
 $active=false;
 foreach($lines as $n=>$line){
  if(preg_match('/function\s+'.preg_quote($fn,'/').'\s*\(/',$line)){$active=true;}
  else if($active && preg_match('/^\s*(public |private |protected )?(static )?function\s+[a-zA-Z0-9_]+\s*\(/',$line))break;
  if(!$active)continue;
  if(preg_match('/secret|password|authorization|bearer|token|api.?key|credential|autenticar|header.*request/i',$line))continue;
  if(preg_match('/function|\$_|\$data|\$post|\$params|\$request|json_decode|wp_insert_post|wp_update_post|media|image|thumb|title|content|slug|status|categor|tag|featured|excerpt|meta|wp_set_|nonce|return|echo|wp_send_json|php:\/\/input/i',$line))$hits[]=trim(substr($line,0,195));
  if(count($hits)>=65)break;
 }
 $out[$fn]=$hits;
}
echo json_encode($out,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
