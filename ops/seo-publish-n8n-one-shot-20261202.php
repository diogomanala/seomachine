<?php
// One-time editorial publication with first-party WordPress core.
// User authorized publishing the next blog article on 2026-12-02.
// No public endpoint or secrets. Must run under CLI.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
error_reporting(E_ERROR);
@set_time_limit(180);
require '/home/u783725167/domains/blogdemarketingdigital.com.br/public_html/wp-load.php';
$title='Webhook do n8n funciona no teste, mas falha em produção? 9 verificações';
$slug='webhook-n8n-nao-funciona-producao-erro-404';
$seoTitle='Webhook n8n não funciona em produção? Corrija o 404';
$description='Webhook do n8n funciona no teste, mas falha em produção? Veja 9 testes para corrigir erro 404, URL, workflow, HTTP, proxy e reenvios.';
$keyword='webhook n8n não funciona em produção';
$lock='bmd_n8n_webhook_publish_20261202_v1';
$article='https://raw.githubusercontent.com/diogomanala/seomachine/ddd03fe8c957054248c754ab4b77cf6da837e030/drafts/webhook-n8n-nao-funciona-producao-2026-12-02.html';
$existing=get_page_by_path($slug,OBJECT,'post');
if($existing){echo json_encode(['result'=>'ALREADY_EXISTS','id'=>$existing->ID,'url'=>get_permalink($existing->ID)]);exit;}
foreach(get_posts(['post_type'=>'post','post_status'=>['publish','draft','pending','future'],'s'=>'webhook n8n','posts_per_page'=>40]) as $p){
 if(mb_strtolower(trim($p->post_title))===mb_strtolower($title)){echo json_encode(['result'=>'TITLE_EXISTS','id'=>$p->ID]);exit;}
}
if(!add_option($lock,gmdate('c'),'','no')){echo '{"result":"LOCKED_ALREADY_ATTEMPTED"}';exit(2);}
function bmdn8n_fail($lock,$reason){delete_option($lock);echo json_encode(['result'=>'ERROR','step'=>$reason]);exit(3);}
$r=wp_remote_get($article,['timeout'=>35,'redirection'=>2]);
$html=is_wp_error($r)?'':wp_remote_retrieve_body($r);
if(strlen($html)<19000||strpos($html,'bmd-n8n-guide')===false||strpos($html,'Teste 9.')===false||strpos($html,'docs.n8n.io')===false){bmdn8n_fail($lock,'article_integrity');}
// Add an internal link contextualizing the previous n8n guide.
$html=str_replace(
 'Para automações de Instagram, veja também nosso guia sobre',
 'Para integrar o n8n ao WhatsApp, confira <a href="https://blogdemarketingdigital.com.br/como-integrar-evolution-api-n8n-whatsapp/" style="color:#096f88;text-decoration:underline">nosso tutorial de integração com Evolution API</a>. Para automações de Instagram, veja também nosso guia sobre',
 $html
);
$unsplash=[
 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1600&h=840&q=85',
 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1600&h=840&q=85'
];
$bytes='';$source='';
foreach($unsplash as $url){
  $rr=wp_remote_get($url,['timeout'=>35,'redirection'=>2]);
  if(is_wp_error($rr))continue;
  $candidate=wp_remote_retrieve_body($rr);
  if(strlen($candidate)>30000&&@getimagesizefromstring($candidate)){ $bytes=$candidate;$source=$url;break; }
}
if(!$bytes){bmdn8n_fail($lock,'photo_download');}
if(!function_exists('imagecreatefromstring')||!function_exists('imagewebp')||!function_exists('imagettftext')){bmdn8n_fail($lock,'gd_or_font_unavailable');}
$photo=@imagecreatefromstring($bytes);
if(!$photo){bmdn8n_fail($lock,'photo_decode');}
$W=1200;$H=630;$sw=imagesx($photo);$sh=imagesy($photo);
$canvas=imagecreatetruecolor($W,$H);
$scale=max($W/$sw,$H/$sh);$rw=(int)ceil($sw*$scale);$rh=(int)ceil($sh*$scale);
imagecopyresampled($canvas,$photo,(int)(($W-$rw)/2),(int)(($H-$rh)/2),0,0,$rw,$rh,$sw,$sh);
if(function_exists('imageflip'))imageflip($canvas,IMG_FLIP_HORIZONTAL);
imagealphablending($canvas,true);
for($x=0;$x<1050;$x++){
  $alpha=127-(int)(110*pow(max(0,1-$x/1050),1.15));
  $col=imagecolorallocatealpha($canvas,6,22,38,$alpha);
  imagefilledrectangle($canvas,$x,0,$x,$H,$col);
}
$fonts=['/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf','/usr/share/fonts/truetype/liberation2/LiberationSans-Bold.ttf','/usr/share/fonts/truetype/dejavu-sans-fonts/DejaVuSans-Bold.ttf','/usr/local/share/fonts/DejaVuSans-Bold.ttf'];
$font='';foreach($fonts as $f)if(is_readable($f)){$font=$f;break;}
$white=imagecolorallocate($canvas,248,252,255);
$teal=imagecolorallocate($canvas,85,238,226);
$deep=imagecolorallocate($canvas,10,53,66);
// A TrueType font is optional. Hostinger's PHP build may have GD WebP
// without any readable TTF files. Render legible bitmap type at scale.
function bmd_n8n_text($im,$str,$x,$y,$size,$col,$font){
 if($font && function_exists('imagettftext')){
   imagettftext($im,$size,0,$x,$y+$size,$col,$font,$str);return;
 }
 $fw=imagefontwidth(5);$fh=imagefontheight(5);
 $tw=max(10,strlen($str)*$fw+4);$th=$fh+4;
 $layer=imagecreatetruecolor($tw,$th);
 imagealphablending($layer,false);
 $transparent=imagecolorallocatealpha($layer,0,0,0,127);
 imagefill($layer,0,0,$transparent);
 imagesavealpha($layer,true);
 $r=($col>>16)&255;$g=($col>>8)&255;$b=$col&255;
 $ink=imagecolorallocate($layer,$r,$g,$b);
 imagestring($layer,5,2,2,$str,$ink);
 imagealphablending($im,true);
 $scale=$size/15;
 imagecopyresampled($im,$layer,$x,$y,0,0,(int)round($tw*$scale),(int)round($th*$scale),$tw,$th);
 imagedestroy($layer);
}
imagefilledrectangle($canvas,64,67,315,115,$teal);
bmd_n8n_text($canvas,'AUTOMACAO N8N',82,76,22,$deep,$font);
foreach(['WEBHOOK DO N8N','FUNCIONA NO TESTE,','MAS FALHA EM','PRODUCAO?'] as $i=>$line){
 bmd_n8n_text($canvas,$line,62,155+80*$i,50,$white,$font);
}
imagefilledrectangle($canvas,64,527,532,585,$teal);
bmd_n8n_text($canvas,'9 VERIFICACOES PRATICAS',83,539,26,$deep,$font);
bmd_n8n_text($canvas,'BLOGDEMARKETINGDIGITAL.COM.BR',64,594,16,$white,$font);
ob_start();imagewebp($canvas,null,85);$cover=ob_get_clean();
imagedestroy($canvas);imagedestroy($photo);
if(strlen($cover)<20000){bmdn8n_fail($lock,'cover_encoding');}
$upload=wp_upload_bits('capa-webhook-n8n-teste-producao-2026.webp',null,$cover);
if(!empty($upload['error'])||empty($upload['file'])){bmdn8n_fail($lock,'cover_upload');}
$path=$upload['file'];
$mediaId=wp_insert_attachment(['post_mime_type'=>'image/webp','post_title'=>'Webhook n8n: teste e produção, 9 verificações','post_status'=>'inherit','post_excerpt'=>'Capa editorial com imagem de infraestrutura e texto sobre webhook do n8n'], $path,0,true);
if(is_wp_error($mediaId)){
  @unlink($path);bmdn8n_fail($lock,'cover_attachment');
}
require_once ABSPATH.'wp-admin/includes/image.php';
wp_update_attachment_metadata($mediaId,wp_generate_attachment_metadata($mediaId,$path));
update_post_meta($mediaId,'_wp_attachment_image_alt','Webhook n8n funciona no teste, mas falha em produção: 9 verificações');
update_post_meta($mediaId,'_bmd_photo_source',$source);
$cats=wp_get_post_categories(9287);
$authors=get_users(['role'=>'administrator','number'=>1,'fields'=>'ID']);
$postId=wp_insert_post([
  'post_type'=>'post','post_title'=>$title,'post_name'=>$slug,'post_status'=>'publish',
  'post_content'=>wp_kses_post($html),'post_excerpt'=>$description,
  'post_author'=>$authors?(int)$authors[0]:1,'post_category'=>$cats?:[],
],true);
if(is_wp_error($postId)||!$postId){
 update_option('bmd_n8n_webhook_publish_result_20261202',['result'=>'ERROR','step'=>'post_create','media'=>$mediaId],false);
 echo '{"result":"ERROR","step":"post_create"}';exit(4);
}
set_post_thumbnail($postId,$mediaId);
wp_update_post(['ID'=>$mediaId,'post_parent'=>$postId]);
update_post_meta($postId,'rank_math_title',$seoTitle);
update_post_meta($postId,'rank_math_description',$description);
update_post_meta($postId,'rank_math_focus_keyword',$keyword);
update_post_meta($postId,'_bmd_editorial_source','diogomanala/seomachine/drafts/webhook-n8n-nao-funciona-producao-2026-12-02.html');
$result=[
 'result'=>'PUBLISHED','id'=>$postId,'url'=>get_permalink($postId),'status'=>get_post_status($postId),
 'featured_media'=>get_post_thumbnail_id($postId),'featured_url'=>wp_get_attachment_url($mediaId),
 'media_dimensions'=>wp_get_attachment_metadata($mediaId)['width']??null,
 'html_length'=>strlen(get_post_field('post_content',$postId)),
 'h2_count'=>substr_count(get_post_field('post_content',$postId),'<h2'),
 'title'=>get_the_title($postId),'meta_title'=>get_post_meta($postId,'rank_math_title',true),
 'category_ids'=>wp_get_post_categories($postId)
];
update_option('bmd_n8n_webhook_publish_result_20261202',$result,false);
echo json_encode($result,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
