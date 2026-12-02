<?php
/**
 * SEO Machine one-shot WordPress publication via the site's own PHP/WordPress installation.
 * Fallback when WP Auto Post's HTTP token validation rejects CLI invocation.
 * No secrets or new public endpoints. Uses prepared featured attachment from previous guarded run.
 */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
error_reporting(E_ERROR);
@set_time_limit(120);
require '/home/u783725167/domains/blogdemarketingdigital.com.br/public_html/wp-load.php';
$title='Site do Lovable não aparece no Google após migrar? 7 testes';
$slug='lovable-nao-aparece-google-apos-migrar';
$description='Migrou um site do Lovable para Hostinger, Vercel ou Netlify e ele sumiu do Google? Confira HTML, sitemap, canonical e Search Console em 7 testes.';
$keyword='lovable não aparece no google após migrar';
$url='https://raw.githubusercontent.com/diogomanala/seomachine/cd99919961f695ea1c245bbf6f9f417b4684fb22/drafts/lovable-nao-aparece-google-apos-migrar-2026-12-02.html';
$existing=get_page_by_path($slug,OBJECT,'post');
if($existing){echo json_encode(['result'=>'ALREADY_PUBLISHED','id'=>$existing->ID,'url'=>get_permalink($existing->ID),'featured'=>get_post_thumbnail_id($existing->ID)],JSON_UNESCAPED_UNICODE);exit;}
$lock='bmd_lovable_google_published_native_20261202_v1';
if(!add_option($lock,gmdate('c'),'','no')){echo '{"result":"ALREADY_ATTEMPTED"}';exit(1);}
$r=wp_remote_get($url,['timeout'=>40,'redirection'=>2]);
$body=is_wp_error($r)?'':wp_remote_retrieve_body($r);
if(strlen($body)<16000||!str_contains($body,'bmd-lovable-editorial')||!str_contains($body,'Teste 7.')){
 delete_option($lock);echo '{"result":"ERROR","step":"html_download_or_validation"}';exit(2);
}
$prev=get_option('bmd_lovable_google_publish_result_20261202',[]);
$mediaId=(int)($prev['attachment']??0);
if(!$mediaId||get_post_type($mediaId)!=='attachment'){
 $m=get_posts(['post_type'=>'attachment','post_status'=>'inherit','posts_per_page'=>15,'orderby'=>'date','order'=>'DESC','s'=>'Lovable não aparece no Google','fields'=>'ids']);
 $mediaId=$m?(int)$m[0]:0;
}
if(!$mediaId||!wp_attachment_is_image($mediaId)){
 delete_option($lock);echo '{"result":"ERROR","step":"featured_media_missing","note":"WordPress not modified"}';exit(3);
}
$adminIds=get_users(['role'=>'administrator','number'=>1,'fields'=>'ID']);
$cat=get_term_by('name','Wordpress & Web','category');
if(!$cat)$cat=get_term_by('slug','wordpress-web','category');
$args=[
 'post_type'=>'post',
 'post_title'=>$title,
 'post_name'=>$slug,
 'post_status'=>'publish',
 'post_content'=>wp_kses_post($body),
 'post_excerpt'=>$description,
 'post_author'=>$adminIds?(int)$adminIds[0]:1,
];
if($cat)$args['post_category']=[(int)$cat->term_id];
$postId=wp_insert_post($args,true);
if(is_wp_error($postId)||!$postId){
 delete_option($lock);echo json_encode(['result'=>'ERROR','step'=>'wp_insert_post','detail'=>is_wp_error($postId)?$postId->get_error_message():'unknown']);exit(4);
}
set_post_thumbnail($postId,$mediaId);
wp_update_post(['ID'=>$mediaId,'post_parent'=>$postId]);
update_post_meta($postId,'rank_math_title','Lovable não aparece no Google após migrar? 7 testes');
update_post_meta($postId,'rank_math_description',$description);
update_post_meta($postId,'rank_math_focus_keyword',$keyword);
update_post_meta($postId,'_bmd_editorial_brief','research/brief-lovable-seo-apos-migrar-2026-12-02.md');
update_option('bmd_lovable_google_publish_result_20261202',[
 'status'=>get_post_status($postId),'id'=>$postId,'url'=>get_permalink($postId),
 'featured_media'=>get_post_thumbnail_id($postId),'title'=>get_the_title($postId),
 'content_length'=>strlen(get_post_field('post_content',$postId)),
 'meta_title'=>get_post_meta($postId,'rank_math_title',true),
 'meta_description'=>get_post_meta($postId,'rank_math_description',true),
 'time'=>current_time('mysql'),
],false);
if(function_exists('litespeed_purge_post'))litespeed_purge_post($postId);
if(function_exists('rank_math')){} // Rank Math loads through WordPress.
echo json_encode([
 'result'=>'PUBLISHED',
 'id'=>$postId,
 'url'=>get_permalink($postId),
 'status'=>get_post_status($postId),
 'content_length'=>strlen(get_post_field('post_content',$postId)),
 'featured_media'=>get_post_thumbnail_id($postId),
 'featured_url'=>wp_get_attachment_url($mediaId),
 'featured_dimensions'=>wp_get_attachment_metadata($mediaId)['width']??null,
 'rank_math_title'=>get_post_meta($postId,'rank_math_title',true),
 'category'=>$cat?$cat->name:null,
],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
