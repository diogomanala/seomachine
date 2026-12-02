<?php
/**
 * Update existing review 9302 to 2027, using authentic product images
 * and a featured image composed ONLY of those original photographs.
 * One-time CLI, idempotent, no new post, no public endpoint.
 */
if(PHP_SAPI!=='cli'){http_response_code(403);exit;}
error_reporting(E_ERROR);
@set_time_limit(180);
require '/home/u783725167/domains/blogdemarketingdigital.com.br/public_html/wp-load.php';
$postId=9302;
$p=get_post($postId);
if(!$p||$p->post_name!=='logitech-c920s-vs-brio-500-qual-webcam-vale-a-pena'){
 echo '{"result":"ERROR","reason":"post_mismatch"}';exit(2);
}
$current=get_post_meta($postId,'_bmd_webcams_real_photos_2027',true);
if($current && get_post_thumbnail_id($postId)){
 echo json_encode(['result'=>'ALREADY_DONE','id'=>$postId,'photo_info'=>$current,'title'=>get_the_title($postId)],JSON_UNESCAPED_UNICODE);exit;
}
if(!function_exists('imagecreatefromstring')||!function_exists('imagewebp')){echo '{"result":"ERROR","reason":"gd_missing"}';exit(3);}
$items=[
 'c920s'=>[
  'url'=>'https://fedtechmagazine.com/sites/fedtechmagazine.com/files/styles/cdw_hero/public/articles/%5Bcdw_tech_site%3Afield_site_shortname%5D/201906/FT_Q319_ProductReview_Strom_Hero.jpg?itok=bLqOxNQl',
  'source'=>'FedTech Magazine, foto real da Logitech C920s PRO, review de 2019',
  'alt'=>'Fotografia da webcam Logitech C920s PRO preta com lente central e tampa de privacidade aberta'
 ],
 'brio500'=>[
  'url'=>'https://hnau.imgix.net/media/catalog/product/l/o/logitech-brio-500-full-hd-webcam-hero_1.jpg',
  'source'=>'Harvey Norman, foto real da Logitech Brio 500 graphite',
  'alt'=>'Fotografia da webcam Logitech Brio 500 cinza grafite com lente e suporte para monitor'
 ]
];
require_once ABSPATH.'wp-admin/includes/file.php';
require_once ABSPATH.'wp-admin/includes/media.php';
require_once ABSPATH.'wp-admin/includes/image.php';
$media=[];$data=[];
foreach($items as $key=>$item){
 $tmp=download_url($item['url'],40);
 if(is_wp_error($tmp)){echo json_encode(['result'=>'ERROR','step'=>'download_'.$key,'reason'=>$tmp->get_error_message()],JSON_UNESCAPED_UNICODE);exit(4);}
 $bytes=@file_get_contents($tmp);$info=@getimagesizefromstring($bytes?:'');
 if(!$info||($info[0]<400)||($info[1]<350)||!in_array($info[2],[IMAGETYPE_JPEG,IMAGETYPE_PNG,IMAGETYPE_WEBP],true)){
  @unlink($tmp);echo json_encode(['result'=>'ERROR','step'=>'image_quality_'.$key]);exit(5);
 }
 $ext=($info[2]===IMAGETYPE_PNG?'png':($info[2]===IMAGETYPE_WEBP?'webp':'jpg'));
 $name='foto-real-logitech-'.$key.'-review-2027.'.$ext;
 $existing=get_posts(['post_type'=>'attachment','post_status'=>'inherit','posts_per_page'=>1,'meta_key'=>'_bmd_editorial_photo_origin_url','meta_value'=>$item['url']]);
 if($existing){$id=$existing[0]->ID;@unlink($tmp);}
 else {
  $upload=['name'=>$name,'tmp_name'=>$tmp];
  $id=media_handle_sideload($upload,$postId,'Imagem real do produto para comparação Logitech 2027');
  if(is_wp_error($id)){@unlink($tmp);echo json_encode(['result'=>'ERROR','step'=>'sideload_'.$key,'reason'=>$id->get_error_message()]);exit(6);}
 }
 update_post_meta($id,'_wp_attachment_image_alt',$item['alt']);
 update_post_meta($id,'_bmd_editorial_photo_source',$item['source']);
 update_post_meta($id,'_bmd_editorial_photo_origin_url',$item['url']);
 $imageUrl=wp_get_attachment_url($id);
 $media[$key]=['id'=>$id,'url'=>$imageUrl,'width'=>$info[0],'height'=>$info[1]];
 $data[$key]=$bytes;
}
$img=imagecreatetruecolor(1200,630);
$bg=imagecolorallocate($img,244,247,249);
$white=imagecolorallocate($img,255,255,255);
$ink=imagecolorallocate($img,20,46,64);
$blue=imagecolorallocate($img,16,99,124);
$muted=imagecolorallocate($img,64,91,108);
imagefill($img,0,0,$bg);
// Header text with native font fallback, no fabricated product.
$fonts=['/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf','/usr/share/fonts/truetype/liberation2/LiberationSans-Bold.ttf','/usr/share/fonts/truetype/dejavu-sans-fonts/DejaVuSans-Bold.ttf','/usr/local/share/fonts/DejaVuSans-Bold.ttf'];
$font='';foreach($fonts as $f)if(is_readable($f)){$font=$f;break;}
function print_text($img,$str,$x,$y,$sz,$col,$ttf){
 if($ttf&&function_exists('imagettftext')){imagettftext($img,$sz,0,$x,$y+$sz,$col,$ttf,$str);return;}
 $fw=imagefontwidth(5);$fh=imagefontheight(5);
 $sw=max(12,strlen($str)*$fw+8);$sh=$fh+8;
 $tmp=imagecreatetruecolor($sw,$sh);
 imagealphablending($tmp,false);$tr=imagecolorallocatealpha($tmp,0,0,0,127);imagefill($tmp,0,0,$tr);imagesavealpha($tmp,true);
 $copy=imagecolorallocate($tmp,($col>>16)&255,($col>>8)&255,$col&255);imagestring($tmp,5,3,3,$str,$copy);
 $ratio=$sz/16;
 imagecopyresampled($img,$tmp,$x,$y,0,0,(int)round($sw*$ratio),(int)round($sh*$ratio),$sw,$sh);
 imagedestroy($tmp);
}
imagefilledrectangle($img,52,43,258,84,$blue);
print_text($img,'COMPARATIVO 2027',66,49,20,$white,$font);
print_text($img,'C920s vs BRIO 500',52,105,49,$ink,$font);
print_text($img,'Qual webcam vale a pena?',53,175,27,$muted,$font);
function paste_photo($canvas,$bytes,$boxX,$boxY,$boxW,$boxH){
 $src=@imagecreatefromstring($bytes);if(!$src)return false;
 $sw=imagesx($src);$sh=imagesy($src);
 $ratio=min(($boxW-24)/$sw,($boxH-18)/$sh);
 $rw=(int)round($sw*$ratio);$rh=(int)round($sh*$ratio);
 $x=$boxX+(int)(($boxW-$rw)/2);$y=$boxY+(int)(($boxH-$rh)/2);
 imagecopyresampled($canvas,$src,$x,$y,0,0,$rw,$rh,$sw,$sh);
 imagedestroy($src);return true;
}
imagefilledrectangle($img,51,242,587,563,$white);
imagerectangle($img,51,242,587,563,imagecolorallocate($img,214,227,235));
imagefilledrectangle($img,613,242,1149,563,$white);
imagerectangle($img,613,242,1149,563,imagecolorallocate($img,214,227,235));
if(!paste_photo($img,$data['c920s'],68,256,500,254)||!paste_photo($img,$data['brio500'],630,256,500,254)){echo '{"result":"ERROR","step":"compose_images"}';exit(7);}
print_text($img,'Logitech C920s PRO',90,523,18,$ink,$font);
print_text($img,'Logitech Brio 500',651,523,18,$ink,$font);
print_text($img,'BLOG DE MARKETING DIGITAL',54,594,15,$muted,$font);
ob_start();imagewebp($img,null,88);$webp=ob_get_clean();imagedestroy($img);
if(strlen($webp)<20000){echo '{"result":"ERROR","step":"cover_webp"}';exit(8);}
$uploaded=wp_upload_bits('comparativo-webcams-fotos-reais-logitech-c920s-brio500-2027.webp',null,$webp);
if(!empty($uploaded['error'])){echo '{"result":"ERROR","step":"cover_upload"}';exit(9);}
$coverId=wp_insert_attachment([
 'post_mime_type'=>'image/webp',
 'post_title'=>'Logitech C920s vs Brio 500 fotos reais: comparativo 2027',
 'post_status'=>'inherit',
 'post_excerpt'=>'Montagem editorial com fotografias reais dos modelos C920s e Brio 500 e identificação do ano 2027'
],$uploaded['file'],$postId,true);
if(is_wp_error($coverId)){echo '{"result":"ERROR","step":"cover_register"}';exit(10);}
wp_update_attachment_metadata($coverId,wp_generate_attachment_metadata($coverId,$uploaded['file']));
update_post_meta($coverId,'_wp_attachment_image_alt','Logitech C920s vs Brio 500: fotos reais das duas webcams em comparativo 2027');
update_post_meta($coverId,'_bmd_photo_sources','FedTech Magazine; Harvey Norman; veja créditos no artigo.');
$body=get_post_field('post_content',$postId);
$intro='<div style="margin:18px 0 22px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px">';
foreach($media as $key=>$file){
 $label=$key==='c920s'?'Logitech C920s PRO':'Logitech Brio 500';
 $credit=$key==='c920s'?'FedTech Magazine':'Harvey Norman';
 $intro.='<figure style="margin:0;background:#fff;border:1px solid #dce6ed;border-radius:12px;padding:15px;text-align:center">'
  .'<img src="'.esc_url($file['url']).'" alt="'.esc_attr($items[$key]['alt']).'" loading="lazy" decoding="async" style="object-fit:contain;width:100%;height:250px;border-radius:8px;background:#fff" />'
  .'<figcaption style="margin-top:9px;font-size:13px;color:#466073"><strong>'.esc_html($label).'</strong><br>Foto real do produto. Fonte: '.esc_html($credit).'</figcaption></figure>';
}
$intro.='</div>';
// Place product images immediately before product comparison table.
// WordPress sanitizes HTML attributes; match the semantic h2 rather than exact markup.
$count=0;
$body=preg_replace('/(<h2\\b[^>]*>\\s*Logitech C920s vs Brio 500: tabela comparativa\\s*<\\/h2>)/iu',$intro.'$1',$body,1,$count);
if(!$count){
 $count=0;
 $body=preg_replace('/(<h2\\b[^>]*>[^<]*tabela comparativa[^<]*<\\/h2>)/iu',$intro.'$1',$body,1,$count);
}
if(!$count){echo '{"result":"ERROR","step":"comparison_heading_not_found"}';exit(11);}
$body=str_replace('COMPARATIVO 2026','COMPARATIVO 2027',$body);
$body=str_replace('em 2026','em 2027',$body);
$body=str_replace('Verificação editorial: 2 de dezembro de 2026','Verificação editorial: dezembro de 2026; guia de compras 2027',$body);
$body=str_replace('<strong>Fontes:</strong>','<strong>Créditos das fotos reais:</strong> <a href="https://fedtechmagazine.com/article/2019/06/review-logitech-c920s-pro-webcam-travels-feds-go" target="_blank" rel="noopener">FedTech Magazine (C920s)</a> e <a href="https://www.harveynorman.com.au/logitech-brio-500-full-hd-webcam.html" target="_blank" rel="noopener">Harvey Norman (Brio 500)</a>. Imagens usadas para identificar os produtos no contexto deste comparativo. <strong>Fontes técnicas:</strong>',$body);
$title='Logitech C920s vs Brio 500: qual webcam vale a pena em 2027?';
$updated=wp_update_post(['ID'=>$postId,'post_title'=>$title,'post_content'=>wp_kses_post($body)],true);
if(is_wp_error($updated)){echo '{"result":"ERROR","step":"update_post"}';exit(12);}
set_post_thumbnail($postId,$coverId);
update_post_meta($postId,'rank_math_title','Logitech C920s vs Brio 500: qual vale mais a pena em 2027?');
update_post_meta($postId,'rank_math_description','Logitech C920s vs Brio 500 em 2027: fotos reais, comparação de qualidade, microfone, luz, enquadramento e links de compra na Amazon.');
update_post_meta($postId,'_bmd_webcams_real_photos_2027',['images'=>$media,'cover_id'=>$coverId,'date'=>gmdate('c')]);
clean_post_cache($postId);
$res=[
 'result'=>'UPDATED',
 'id'=>$postId,'url'=>get_permalink($postId),'title'=>get_the_title($postId),
 'cover_id'=>get_post_thumbnail_id($postId),'cover_url'=>wp_get_attachment_url($coverId),
 'cover_dimensions'=>wp_get_attachment_metadata($coverId)['width']??null,
 'models'=>$media,'photos_in_body'=>substr_count(get_post_field('post_content',$postId),'foto-real-logitech-'),
 'year_2027_title'=>str_contains(get_the_title($postId),'2027'),
 'old_year_in_title'=>str_contains(get_the_title($postId),'2026'),
 'affiliate_links'=>substr_count(get_post_field('post_content',$postId),'supercompra0d-20'),
 'meta_title'=>get_post_meta($postId,'rank_math_title',true)
];
update_option('bmd_webcams_real_photo_update_2027',$res,false);
echo json_encode($res,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
