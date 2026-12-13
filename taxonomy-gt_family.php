<?php
/** @package GranTradeV2 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$gt_term = get_queried_object();
get_template_part( 'template-parts/collections', null, array( 'category' => $gt_term ? $gt_term->slug : '' ) );
get_footer();
