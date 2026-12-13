<?php
/** @package GranTradeV2 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<section class="gt-section"><div class="gt-wrap gt-narrow">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
	<article>
		<h1><?php the_title(); ?></h1>
		<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'full', array( 'class' => 'gt-split-img', 'loading' => 'lazy' ) ); } ?>
		<div class="gt-content"><?php the_content(); ?></div>
		<?php wp_link_pages(); ?>
	</article>
<?php endwhile; else : ?>
	<h1><?php esc_html_e( 'Nothing here yet', 'grantrade' ); ?></h1>
<?php endif; ?>
</div></section>
<?php get_footer();
