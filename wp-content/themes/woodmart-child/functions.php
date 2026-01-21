<?php

/**

 * Enqueue script and styles for child theme

 */

function woodmart_child_enqueue_styles() {

    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array( 'woodmart-style' ), woodmart_get_theme_info( 'Version' ) );

}

add_action( 'wp_enqueue_scripts', 'woodmart_child_enqueue_styles', 10010 );

function rita_echo_wc_sku() {

	global $product;
	$sku = $product->get_sku();
    return '<p><b>מק"ט: </b>'. $sku .'</p>';

}
add_shortcode( 'rita_echo_wc_sku', 'rita_echo_wc_sku' );

add_action('wp_head', '__ZGV2Uml0YVJhdmluc2t5');
function __ZGV2Uml0YVJhdmluc2t5(){

	/**
	 * Code watermark
	 */

	?>
		<h3 class="ritar base64" style="display: none;">ZGV2Uml0YVJhdmluc2t5</h3>
	<?php
}

add_shortcode( 'rita_product_reviews_shortcode', 'rita_product_reviews_shortcode' );
 
function rita_product_reviews_shortcode( $atts ) {
    
   if ( empty( $atts ) ) return '';
 
   if ( ! isset( $atts['id'] ) ) return '';
       
   $comments = get_comments( 'post_id=' . $atts['id'] );
    
   if ( ! $comments ) return '';
    
   $html .= '<div class="woocommerce-tabs"><div id="reviews"><ol class="commentlist">';
    
   foreach ( $comments as $comment ) {   
      $rating = intval( get_comment_meta( $comment->comment_ID, 'rating', true ) );
      $html .= '<li class="review">';
      $html .= get_avatar( $comment, '60' );
      $html .= '<div class="comment-text">';
      if ( $rating ) $html .= wc_get_rating_html( $rating );
      $html .= '<p class="meta"><strong class="woocommerce-review__author">';
      $html .= get_comment_author( $comment );
      $html .= '</strong></p>';
      $html .= '<div class="description">';
      $html .= $comment->comment_content;
      $html .= '</div></div>';
      $html .= '</li>';
   }
    
   $html .= '</ol></div></div>';
    
   return $html;
}