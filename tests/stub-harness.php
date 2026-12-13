<?php
error_reporting(E_ALL); ini_set('display_errors',1);
define('ABSPATH','/tmp/'); define('MINUTE_IN_SECONDS',60); define('DAY_IN_SECONDS',86400); define('HOUR_IN_SECONDS',3600);
$D=dirname(__DIR__);
$GLOBALS['hooks']=[];$GLOBALS['transients']=[];$GLOBALS['options']=['page_on_front'=>1,'theme_mods_grantrade'=>['gt_phone_display'=>'(201) 438-1888','nav_menu_locations'=>[]]];
function add_action(...$a){$GLOBALS['hooks'][]=$a[0];} function add_filter(...$a){$GLOBALS['hooks'][]=$a[0];}
function __($s,$d=null){return $s;} function _e($s,$d=null){echo $s;}
function esc_html__($s,$d=null){return htmlspecialchars($s,ENT_QUOTES);} function esc_attr__($s,$d=null){return htmlspecialchars($s,ENT_QUOTES);}
function esc_html_e($s,$d=null){echo htmlspecialchars($s,ENT_QUOTES);} function esc_attr_e($s,$d=null){echo htmlspecialchars($s,ENT_QUOTES);}
function esc_html($s){return htmlspecialchars((string)$s,ENT_QUOTES);} function esc_attr($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function esc_url($s){return htmlspecialchars((string)$s,ENT_QUOTES);} function esc_url_raw($s){return trim((string)$s);}
function sanitize_text_field($s){return trim(strip_tags((string)$s));} function sanitize_textarea_field($s){return trim(strip_tags((string)$s));}
function sanitize_key($s){return preg_replace('/[^a-z0-9_\-]/','',strtolower((string)$s));} function sanitize_title($s){return sanitize_key(str_replace(' ','-',$s));}
function sanitize_email($s){return trim((string)$s);} function sanitize_file_name($s){return $s;}
function wp_unslash($v){return $v;} function absint($v){return abs((int)$v);}
function get_option($k,$d=false){return $GLOBALS['options'][$k]??$d;} function update_option($k,$v){$GLOBALS['options'][$k]=$v;return true;}
function get_transient($k){return $GLOBALS['transients'][$k]??false;} function set_transient($k,$v,$e=0){$GLOBALS['transients'][$k]=$v;return true;} function delete_transient($k){unset($GLOBALS['transients'][$k]);}
function get_template_directory(){global $D;return $D;} function get_template_directory_uri(){return 'https://example.test/wp-content/themes/gran-trade-theme-v2';}
function get_stylesheet_uri(){return get_template_directory_uri().'/style.css';}
function home_url($p='/'){return 'https://example.test'.$p;} function admin_url($p=''){return 'https://example.test/wp-admin/'.$p;}
function get_bloginfo($k){return 'Gran Trade Inc.';} function bloginfo($k){echo $k==='charset'?'UTF-8':'Gran Trade Inc.';}
function wp_create_nonce($a){return 'nonce';} function wp_nonce_field($a,$n){echo '<input type="hidden" name="'.$n.'" value="x">';}
function get_theme_mod($k,$d=false){return $d;} function get_pages($a){return [];} function get_page_by_path($s,$o=null,$t=null){return null;}
function get_permalink($id=0){return 'https://example.test/stone/x/';}
function add_query_arg($args,$url=null){ if(!is_array($args)){$args=[$args=>$url];$url=func_get_arg(2);} $q=http_build_query($args); return $url.(strpos($url,'?')!==false?'&':'?').$q; }
function has_nav_menu($l){return false;} function wp_nav_menu($a){return '';} function wp_get_nav_menu_object($id){return false;}
function wp_get_attachment_image_url($id,$s){return '';} function number_format_i18n($n){return number_format($n);}
function wp_json_encode($v){return json_encode($v);} function selected($a,$b){if((string)$a===(string)$b)echo ' selected';} function checked($a){if($a)echo ' checked';}
function get_post_meta($id,$k,$s=false){return '';} function is_wp_error($v){return $v instanceof WP_Error;}
class WP_Error{public $m;function __construct($c='',$m=''){$this->m=$m;}function get_error_message(){return $this->m;}}
function language_attributes(){echo 'lang="en"';} function body_class(){echo 'class="gt-v2"';}
function wp_head(){} function wp_footer(){} function wp_body_open(){}
function get_header(){global $D;include $D.'/header.php';} function get_footer(){global $D;include $D.'/footer.php';}
function get_template_part($slug,$name=null,$args=[]){global $D;include $D.'/'.$slug.'.php';}
function get_queried_object_id(){return 1;} function get_page_template_slug($id){return '';}
function current_time($f){return date($f);} function wp_strip_all_tags($s){return strip_tags((string)$s);}
function get_posts($a){return [];} function get_term_by($a,$b,$c){return false;}
function wp_salt($s=''){return 'salt';} function shortcode_exists($s){return false;}
function remove_action(...$a){} function is_front_page(){return false;} function is_singular($t=null){return false;} function remove_filter(...$a){}
function __return_false(){return false;} function __return_empty_string(){return '';}
require $D.'/functions.php';
$sample=[];
$fams=array_keys(grantrade_v2_live_families());
foreach($fams as $i=>$f){ for($j=0;$j<4;$j++){ $sample[]=['id'=>"$f-$j",'postId'=>$i*10+$j+1,'name'=>ucfirst($f)." Sample $j",'category'=>$f,'categoryLabel'=>grantrade_v2_live_families()[$f],'gtNumber'=>$f==='quartz'?'GT-100'.$j:'','lotNumber'=>'85'.$i.$j,'thickness'=>$j%2?'2 cm':'3 cm','size'=>'126 x 74','finish'=>$j%2?'Honed':'Polished','origin'=>'','application'=>'','colors'=>[$j%2?'white':'black'],'tags'=>[],'description'=>'','image1'=>grantrade_v2_family_fallback_image($f),'image2'=>'','permalink'=>"https://example.test/stone/$f-$j/",'date'=>gmdate('c',time()-$j*86400*10),'inStock'=>true]; } }
usort($sample,function($a,$b){return strcmp($b['date'],$a['date']);}); // real catalog is newest-first
$GLOBALS['transients']['gt_v2_catalog_v2']=$sample;
$assert=function($c,$m){ if(!$c){fwrite(STDERR,"FAIL: $m\n");exit(1);} echo "ok: $m\n"; };
$assert(count(grantrade_v2_live_families())===8,'8 live families');
$old=(object)['slug'=>'gran-trade-quartz']; $new=(object)['slug'=>'quartz'];
$assert(grantrade_v2_pick_family_slug([$old,$new])==='quartz','old+new term picks live');
$assert(grantrade_v2_pick_family_slug([$old])==='quartz','legacy-only maps live');
$assert(count(grantrade_v2_filter_catalog(['category'=>'marble']))===4,'family filter');
$assert(count(grantrade_v2_filter_catalog(['q'=>'8501']))>=1,'lot search');
$assert(count(grantrade_v2_filter_catalog(['finish'=>'Honed','thickness'=>'2 cm']))===16,'finish+thickness');
$ai=grantrade_v2_ai_retrieve('white quartzite 3 cm');
$assert($ai && $ai[0]['category']==='quartzite','AI retrieval quartzite first');
$assert(strpos(grantrade_v2_ai_fact_answer('yard hours'),'178 Commerce')!==false,'AI hours fact');
$assert(strpos(grantrade_v2_ai_fact_answer('price please'),'confirmed by the yard')!==false,'AI no invented price');
ob_start(); include $D.'/front-page.php'; $home=ob_get_clean();
$assert(substr_count($home,'Come walk the slab yard')===1,'homepage yard section once');
$assert(strpos($home,'gt-hero')!==false && strpos($home,'Ask the stone assistant')!==false,'homepage hero + AI');
$assert(strpos($home,'logo-white')===false,'black logo only');
$assert(count(grantrade_v2_hero_slides())>=3,'cinematic hero slides from own photos');
$assert(substr_count($home,'data-gt-src=')>=2 && substr_count($home,'fetchpriority="high"')===1,'only first hero photo in critical path');
$assert(strpos($home,'gt-mega-panel')!==false && strpos($home,'Shop by material')!==false,'materials mega menu');
$assert(strpos($home,'gt-search-panel')!==false,'prominent header search');
$assert(strpos($home,'data-gt-rail')!==false && strpos($home,'New to the yard')!==false,'new arrivals rail');
$assert(count(grantrade_v2_curated_edits())===3 && strpos($home,'gt-edit-grid')!==false,'curated edits from real meta');
$assert(strpos($home,'data-gt-calc')!==false && strpos($home,'Project board')!==false && strpos($home,'Compare slabs')!==false,'design tools + calculator');
$assert(strpos($home,'Schedule a visit')!==false && strpos($home,'Trade account inquiry')!==false,'trade + schedule visit');
$assert(stripos($home,'testimonial')===false && stripos($home,'gfo')===false,'no fake reviews, no copied brand');
file_put_contents('/tmp/gt-home.html',$home);
$_GET=['category'=>'quartzite','sort'=>'newest'];
ob_start(); get_header(); get_template_part('template-parts/collections'); get_footer(); $col=ob_get_clean();
$assert(substr_count($col,'gt-card"')===4,'collections renders 4 quartzite cards');
$_GET=[]; ob_start(); get_template_part('template-parts/collections'); $all=ob_get_clean();
$assert(substr_count($all,'gt-card"')===24 && substr_count($all,'loading="lazy"')>=20 && substr_count($all,'loading="eager"')===4,'24/page, 4 eager, rest lazy');
file_put_contents('/tmp/gt-collections.html',$col);
$_GET=['stone'=>'Taj Mahal','lot'=>'8545','gt'=>'GT-1','inquiry'=>'sample'];
ob_start(); include $D.'/page-contact.php'; $ct=ob_get_clean();
$assert(strpos($ct,'Taj Mahal · GT-1 · Lot 8545')!==false,'contact lot prefill');
$assert(strpos($ct,'Follow &')===false,'no Follow & Reviews');
$assert(strpos($ct,'(201) 438-8126')!==false,'footer/contact phones');
$assert(strpos($ct,'value="sample" selected')!==false,'sample inquiry preselected');
echo "ALL HARNESS TESTS PASSED (".count($GLOBALS['hooks'])." hooks registered)\n";
