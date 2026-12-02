<?php
/**
 * One-shot publishing of reviewed Lovable/Google guide using the user's WP Auto Post plugin.
 * No credentials, no new endpoint, no recurring side effects after first post.
 * Content pinned to a reviewed public GitHub commit. Should only be invoked via CLI.
 */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
error_reporting(E_ERROR);
@set_time_limit(150);
require '/home/u783725167/domains/blogdemarketingdigital.com.br/public_html/wp-load.php';

$title = 'Site do Lovable não aparece no Google após migrar? 7 testes';
$slug = 'lovable-nao-aparece-google-apos-migrar';
$description = 'Migrou um site do Lovable para Hostinger, Vercel ou Netlify e ele sumiu do Google? Confira HTML, sitemap, canonical e Search Console em 7 testes.';
$keyword = 'lovable não aparece no google após migrar';
$lock = 'bmd_lovable_google_publish_20261202_v1';
$found = get_page_by_path($slug, OBJECT, 'post');
if ($found) { echo json_encode(['status'=>'ALREADY_EXISTS','id'=>$found->ID,'url'=>get_permalink($found->ID)]); exit; }
if (!function_exists('processar_create_post')) { echo '{"status":"ERROR","message":"WP Auto Post indisponivel"}'; exit(3); }
if (!add_option($lock, gmdate('c'), '', 'no')) { echo '{"status":"LOCKED_OR_ALREADY_ATTEMPTED"}'; exit(4); }

$article = 'https://raw.githubusercontent.com/diogomanala/seomachine/cd99919961f695ea1c245bbf6f9f417b4684fb22/drafts/lovable-nao-aparece-google-apos-migrar-2026-12-02.html';
$res = wp_remote_get($article, ['timeout'=>40, 'redirection'=>2]);
$body = is_wp_error($res) ? '' : wp_remote_retrieve_body($res);
if (strlen($body) < 15000 || strpos($body, 'bmd-lovable-editorial') === false || strpos($body, 'Teste 7.') === false) {
  delete_option($lock); echo '{"status":"ERROR","message":"HTML ausente ou invalido; nada publicado"}'; exit(5);
}

// Build a customized 1200x630 image based on a freely licensed Unsplash photo.
$srcURL = 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1600&h=840&fit=crop&q=86';
$pic = wp_remote_get($srcURL, ['timeout'=>40, 'redirection'=>2]);
$bytes = is_wp_error($pic) ? '' : wp_remote_retrieve_body($pic);
if (strlen($bytes) < 20000 || substr((string)wp_remote_retrieve_header($pic,'content-type'),0,5) !== 'image') {
  delete_option($lock); echo '{"status":"ERROR","message":"Foto de capa indisponivel; nada publicado"}'; exit(6);
}
$featuredBytes = $bytes;
$featuredExt = 'jpg';
$wasDesigned = false;
if (function_exists('imagecreatefromstring') && function_exists('imagewebp')) {
  $raw = @imagecreatefromstring($bytes);
  if ($raw) {
    $w=1200; $h=630; $sw=imagesx($raw); $sh=imagesy($raw);
    $canvas=imagecreatetruecolor($w,$h);
    $scale=max($w/$sw,$h/$sh); $nw=(int)ceil($sw*$scale); $nh=(int)ceil($sh*$scale);
    imagecopyresampled($canvas,$raw,(int)(($w-$nw)/2),(int)(($h-$nh)/2),0,0,$nw,$nh,$sw,$sh);
    if (function_exists('imageflip')) imageflip($canvas, IMG_FLIP_HORIZONTAL);
    imagealphablending($canvas,true);
    // Solid-but-graduated left overlay provides sufficient heading contrast.
    for($x=0;$x<880;$x++){
      $opacity=(1-$x/880); $opacity=$opacity*$opacity*(3-2*$opacity);
      $alpha=127-(int)(106*$opacity);
      $shade=imagecolorallocatealpha($canvas,4,20,34,$alpha);
      imagefilledrectangle($canvas,$x,0,$x,$h,$shade);
    }
    $font=null;
    $candidates=[
      '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
      '/usr/share/fonts/truetype/liberation2/LiberationSans-Bold.ttf',
      '/usr/share/fonts/TTF/DejaVuSans-Bold.ttf',
      '/usr/share/fonts/dejavu-sans-fonts/DejaVuSans-Bold.ttf',
      '/usr/local/share/fonts/DejaVuSans-Bold.ttf'
    ];
    foreach($candidates as $f){if(is_readable($f)){$font=$f;break;}}
    if ($font && function_exists('imagettftext')) {
      $white=imagecolorallocate($canvas,248,252,255);
      $mint=imagecolorallocate($canvas,90,225,225);
      $texts=['SEU SITE DO','LOVABLE NÃO','APARECE NO','GOOGLE?'];
      foreach($texts as $n=>$text){imagettftext($canvas,52,0,60,207+74*$n,$white,$font,$text);}
      imagefilledrectangle($canvas,60,504,410,560,imagecolorallocate($canvas,24,137,152));
      imagettftext($canvas,20,0,79,542,$white,$font,'7 TESTES APÓS MIGRAR');
      imagettftext($canvas,13,0,61,591,$mint,$font,'BLOGDEMARKETINGDIGITAL.COM.BR');
      $wasDesigned=true;
    }
    ob_start(); imagewebp($canvas,null,84); $render=ob_get_clean();
    if(strlen($render)>15000){$featuredBytes=$render;$featuredExt='webp';}
    imagedestroy($canvas);imagedestroy($raw);
  }
}
$upload=wp_upload_bits('capa-lovable-google-7-testes-2026.'.$featuredExt, null, $featuredBytes);
if (!empty($upload['error']) || empty($upload['file'])) {
  delete_option($lock); echo '{"status":"ERROR","message":"Falha ao salvar imagem destacada; nada publicado"}'; exit(7);
}
$filePath=$upload['file']; $mime=$featuredExt==='webp'?'image/webp':'image/jpeg';
$attachmentId=wp_insert_attachment([
  'post_mime_type'=>$mime,
  'post_title'=>'Lovable não aparece no Google: diagnóstico após migração',
  'post_status'=>'inherit',
  'post_excerpt'=>'Capa personalizada com fotografia de laptop e sete testes de indexação'
],$filePath,0,true);
if(is_wp_error($attachmentId)){
  @unlink($filePath);delete_option($lock);echo '{"status":"ERROR","message":"Erro ao registrar imagem destacada; nada publicado"}';exit(8);
}
require_once ABSPATH.'wp-admin/includes/image.php';
wp_update_attachment_metadata($attachmentId,wp_generate_attachment_metadata($attachmentId,$filePath));
update_post_meta($attachmentId,'_wp_attachment_image_alt','Notebook com painel de dados e título do guia Lovable não aparece no Google após migrar');
update_post_meta($attachmentId,'_bmd_original_image_source','https://images.unsplash.com/photo-1460925895917-afdab827c52f');

// Let the existing first-party plugin do the post insertion; hooks add Rank Math fields and featured image.
add_filter('wp_insert_post_data',function($data,$postarr) use($title,$slug){
  if(($data['post_title']??'')===$title && ($data['post_type']??'post')==='post'){
    $data['post_name']=$slug;
    $data['post_status']='publish';
    $admins=get_users(['role'=>'administrator','number'=>1,'fields'=>'ID']);
    if($admins) $data['post_author']=(int)$admins[0];
  }
  return $data;
},99,2);

$GLOBALS['bmd_publish_postid']=0;
add_action('save_post',function($id,$post,$update) use($title,$slug,$attachmentId,$description,$keyword){
  if(($post->post_type??'')!=='post'||($post->post_title??'')!==$title)return;
  $GLOBALS['bmd_publish_postid']=$id;
  update_post_meta($id,'rank_math_title','Lovable não aparece no Google após migrar? 7 testes');
  update_post_meta($id,'rank_math_description',$description);
  update_post_meta($id,'rank_math_focus_keyword',$keyword);
  $cat=get_term_by('name','Wordpress & Web','category');
  if(!$cat)$cat=get_term_by('slug','wordpress-web','category');
  if($cat)wp_set_post_categories($id,[(int)$cat->term_id],false);
  set_post_thumbnail($id,$attachmentId);
  if($post->post_name!==$slug){
    remove_action('save_post',__FUNCTION__,10); // slug should already be set by wp_insert_post_data
  }
},99,3);

// Plugin emits JSON + terminates. WordPress shutdown records a verifiable status for cron polling.
register_shutdown_function(function() use($lock,$slug,$attachmentId,$wasDesigned,$filePath){
  $post=get_page_by_path($slug,OBJECT,'post');
  if($post){
    update_option('bmd_lovable_google_publish_result_20261202',[
      'id'=>$post->ID,'url'=>get_permalink($post->ID),'status'=>get_post_status($post->ID),
      'featured_media'=>get_post_thumbnail_id($post->ID),'image_customized'=>$wasDesigned,
      'time'=>current_time('mysql')
    ],false);
  } else {
    // Preserve lock for investigation rather than creating another post automatically.
    update_option('bmd_lovable_google_publish_result_20261202',['status'=>'ERROR_NO_POST','attachment'=>$attachmentId],false);
  }
});

processar_create_post(['post_data'=>[
  'title'=>$title,
  'content_html'=>$body,
  'meta_description'=>$description,
  'image_urls'=>[]
]]);
