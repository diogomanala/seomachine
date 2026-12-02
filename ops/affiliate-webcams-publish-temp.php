<?php
// Single-use Amazon Associates comparison publication. Local WP via CLI, no public endpoint.
if(PHP_SAPI!=='cli'){http_response_code(403);exit;}
error_reporting(E_ERROR);
@set_time_limit(120);
require '/home/u783725167/domains/blogdemarketingdigital.com.br/public_html/wp-load.php';
$title='Logitech C920s vs Brio 500: qual webcam vale a pena em 2026?';
$slug='logitech-c920s-vs-brio-500-qual-webcam-vale-a-pena';
$desc='Logitech C920s ou Brio 500? Compare qualidade de vídeo, foco, microfones, conexão, recursos e preços na Amazon com links de afiliado.';
$seoTitle='Logitech C920s vs Brio 500: qual vale mais a pena?';
$keyword='logitech c920s vs brio 500';
$existing=get_page_by_path($slug,OBJECT,'post');
if($existing){echo json_encode(['result'=>'ALREADY_EXISTS','id'=>$existing->ID,'url'=>get_permalink($existing->ID)]);exit;}
foreach(get_posts(['post_type'=>'post','post_status'=>['publish','draft','pending','future'],'s'=>'Brio 500','posts_per_page'=>100]) as $p){
 $t=mb_strtolower(trim($p->post_title));
 if(str_contains($t,'c920s')&&str_contains($t,'brio')){echo json_encode(['result'=>'SIMILAR_EXISTS','id'=>$p->ID,'url'=>get_permalink($p->ID)],JSON_UNESCAPED_UNICODE);exit;}
}
$lock='bmd_webcams_amazon_publish_20261202_v1';
if(!add_option($lock,gmdate('c'),'','no')){echo '{"result":"LOCKED_OR_ALREADY_ATTEMPTED"}';exit(2);}
function stop_bmd($step,$lock){delete_option($lock);echo json_encode(['result'=>'ERROR','step'=>$step]);exit(3);}
$url='https://raw.githubusercontent.com/diogomanala/seomachine/2ee3ee29152735f7be3258a6fe034f1de59cd860/drafts/logitech-c920s-vs-brio-500-review-afiliados-2026-12-02.html';
$r=wp_remote_get($url,['timeout'=>35,'redirection'=>2]);
$html=is_wp_error($r)?'':wp_remote_retrieve_body($r);
if(strlen($html)<21000||substr_count($html,'supercompra0d-20')!==4||!str_contains($html,'bmd-review-webcams-2026')||!str_contains($html,'Como associado da Amazon, eu recebo por compras qualificadas.')) stop_bmd('content_validation',$lock);
// Prepare editorial featured illustration from a free-to-use photo, not from copyrighted Amazon product imagery.
$photos=[
 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1600&h=840&q=87',
 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&h=840&q=87'
];
$raw=null;$source='';
foreach($photos as $photoUrl){
 $ir=wp_remote_get($photoUrl,['timeout'=>35,'redirection'=>2]);
 if(is_wp_error($ir))continue;
 $b=wp_remote_retrieve_body($ir);
 if(strlen($b)>20000&&@getimagesizefromstring($b)){$raw=$b;$source=$photoUrl;break;}
}
if(!$raw)stop_bmd('cover_download',$lock);
if(!function_exists('imagecreatefromstring')||!function_exists('imagewebp'))stop_bmd('gd_webp_unavailable',$lock);
$src=@imagecreatefromstring($raw);
if(!$src)stop_bmd('photo_decode',$lock);
$w=1200;$h=630;$sw=imagesx($src);$sh=imagesy($src);
$img=imagecreatetruecolor($w,$h);
$scale=max($w/$sw,$h/$sh);$rw=(int)ceil($sw*$scale);$rh=(int)ceil($sh*$scale);
imagecopyresampled($img,$src,(int)(($w-$rw)/2),(int)(($h-$rh)/2),0,0,$rw,$rh,$sw,$sh);
if(function_exists('imageflip'))imageflip($img,IMG_FLIP_HORIZONTAL);
imagealphablending($img,true);
for($x=0;$x<1040;$x++){
 $f=max(0,1-$x/1040);
 $alpha=127-(int)(112*pow($f,1.6));
 $shd=imagecolorallocatealpha($img,4,19,33,$alpha);
 imagefilledrectangle($img,$x,0,$x,$h,$shd);
}
$fonts=['/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf','/usr/share/fonts/truetype/liberation2/LiberationSans-Bold.ttf','/usr/share/fonts/dejavu-sans-fonts/DejaVuSans-Bold.ttf','/usr/local/share/fonts/DejaVuSans-Bold.ttf'];
$font='';foreach($fonts as $f){if(is_readable($f)){$font=$f;break;}}
function bmd_draw_text($canvas,$text,$x,$y,$size,$color,$ttf){
 if($ttf&&function_exists('imagettftext')){imagettftext($canvas,$size,0,$x,$y+$size,$color,$ttf,$text);return;}
 $width=max(12,strlen($text)*imagefontwidth(5)+6);$height=imagefontheight(5)+6;
 $small=imagecreatetruecolor($width,$height);
 imagealphablending($small,false);
 $clear=imagecolorallocatealpha($small,0,0,0,127);
 imagefill($small,0,0,$clear);imagesavealpha($small,true);
 $ink=imagecolorallocate($small,($color>>16)&255,($color>>8)&255,$color&255);
 imagestring($small,5,3,3,$text,$ink);
 imagealphablending($canvas,true);
 $f=$size/15;
 imagecopyresampled($canvas,$small,$x,$y,0,0,(int)round($width*$f),(int)round($height*$f),$width,$height);
 imagedestroy($small);
}
$white=imagecolorallocate($img,255,255,255);
$teal=imagecolorallocate($img,69,212,232);
$dark=imagecolorallocate($img,5,28,40);
imagefilledrectangle($img,58,70,348,121,$teal);
bmd_draw_text($img,'COMPARATIVO 2026',76,82,22,$dark,$font);
bmd_draw_text($img,'LOGITECH C920s',54,176,48,$white,$font);
bmd_draw_text($img,'VS BRIO 500',54,264,54,$white,$font);
bmd_draw_text($img,'QUAL WEBCAM',54,366,34,$white,$font);
bmd_draw_text($img,'VALE A PENA?',54,423,34,$white,$font);
imagefilledrectangle($img,58,532,556,587,$teal);
bmd_draw_text($img,'AULAS, REUNIOES E VIDEOS',72,542,22,$dark,$font);
ob_start();imagewebp($img,null,86);$cover=ob_get_clean();
imagedestroy($src);imagedestroy($img);
if(strlen($cover)<20000)stop_bmd('cover_encoding',$lock);
$uploaded=wp_upload_bits('capa-logitech-c920s-vs-brio-500-amazon-2026.webp',null,$cover);
if(!empty($uploaded['error'])||empty($uploaded['file']))stop_bmd('cover_saving',$lock);
$path=$uploaded['file'];
$mediaId=wp_insert_attachment([
 'post_mime_type'=>'image/webp','post_title'=>'C920s vs Brio 500: comparativo de webcams para aulas',
 'post_excerpt'=>'Fotografia editorial ilustrativa com comparação Logitech C920s e Brio 500',
 'post_status'=>'inherit'
],$path,0,true);
if(is_wp_error($mediaId)){@unlink($path);stop_bmd('cover_register',$lock);}
require_once ABSPATH.'wp-admin/includes/image.php';
wp_update_attachment_metadata($mediaId,wp_generate_attachment_metadata($mediaId,$path));
update_post_meta($mediaId,'_wp_attachment_image_alt','Comparativo Logitech C920s vs Brio 500: escolha de webcam para cursos e reuniões');
update_post_meta($mediaId,'_bmd_photo_source',$source);
$authors=get_users(['role'=>'administrator','number'=>1,'fields'=>'ID']);
$categories=wp_get_post_categories(9166);
$postId=wp_insert_post([
 'post_type'=>'post','post_status'=>'publish','post_title'=>$title,'post_name'=>$slug,
 'post_content'=>wp_kses_post($html),'post_excerpt'=>$desc,
 'post_author'=>$authors?(int)$authors[0]:1,'post_category'=>$categories?:[],
],true);
if(is_wp_error($postId)||!$postId){
 update_option('bmd_webcams_amazon_publish_result_20261202',['result'=>'ERROR_POST','image_id'=>$mediaId],false);
 echo '{"result":"ERROR_POST"}';exit(4);
}
set_post_thumbnail($postId,$mediaId);
wp_update_post(['ID'=>$mediaId,'post_parent'=>$postId]);
update_post_meta($postId,'rank_math_title',$seoTitle);
update_post_meta($postId,'rank_math_description',$desc);
update_post_meta($postId,'rank_math_focus_keyword',$keyword);
update_post_meta($postId,'_bmd_affiliate_disclosure','Como associado da Amazon, eu recebo por compras qualificadas.');
$body=get_post_field('post_content',$postId);
$res=[
 'result'=>'PUBLISHED','id'=>$postId,'url'=>get_permalink($postId),'status'=>get_post_status($postId),
 'featured_media'=>get_post_thumbnail_id($postId),'featured_url'=>wp_get_attachment_url($mediaId),
 'featured_dimensions'=>wp_get_attachment_metadata($mediaId)['width']??null,
 'chars'=>strlen($body),'affiliate_tag_count'=>substr_count($body,'supercompra0d-20'),
 'disclosure_present'=>str_contains($body,'Como associado da Amazon, eu recebo por compras qualificadas.'),
 'meta_title'=>get_post_meta($postId,'rank_math_title',true),
 'categories'=>wp_get_post_categories($postId)
];
update_option('bmd_webcams_amazon_publish_result_20261202',$res,false);
echo json_encode($res,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
