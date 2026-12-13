<?php
/** Generic archive (old portfolio/post URLs keep rendering). @package GranTradeV2 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<section class="gt-section"><div class="gt-wrap">
	<h1><?php the_archive_title(); ?></h1>
	<?php if ( have_posts() ) : ?><div class="gt-grid">
	<?php while ( have_posts() ) : the_post(); ?>
		<article class="gt-card">
			<?php if ( has_post_thumbnail() ) : ?><a class="gt-card-media" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'full', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?>
			<div class="gt-card-body"><h3 class="gt-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p class="gt-card-meta"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p></div>
		</article>
	<?php endwhile; ?></div>
	<?php the_posts_pagination(); else : ?><p class="gt-muted"><?php esc_html_e( 'Nothing found.', 'grantrade' ); ?></p><?php endif; ?>
</div></section>
<?php get_footer();
