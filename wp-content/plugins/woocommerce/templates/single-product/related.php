<?php
/**
 * Related Products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/related.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     3.9.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}?>
<section class="collections woocommerce">
<h2><?php
$subheadingvalues1 = get_the_terms( $product->id, 'pa_kollektsiya');
if ($subheadingvalues1): ?>
Коллекция <?php foreach ( $subheadingvalues1 as $subheadingvalue1 ):
echo $subheadingvalue1->name;
endforeach;
endif; ?></h2>
<?php
$subheadingvalues2 = get_the_terms( $product->id, 'pa_kollektsiya');
if ($subheadingvalues2): ?><?php foreach ( $subheadingvalues2 as $subheadingvalue2 ):?>


	
<?php $loop = new WP_Query(
    array( 
        'post_type' => 'product', 
        'posts_per_page' => 30,
        'tax_query'      => array(
            'relation'      => 'AND',
            array(
                'taxonomy' => 'pa_kollektsiya',
                'field'    => 'slug',
                'terms'    =>  $subheadingvalue2->slug
            ),
        )
    )
); ?> 
<div class="swiper mySwiper col">

<ul class="products columns-4 swiper-wrapper">
<?php while ( $loop->have_posts() ) : ?>
	<?php $loop->the_post(); ?>
	<?php global $product; ?>
	<li class="one-col-p swiper-slide">
		<?php $post_thumbnail_id = $product->get_image_id(); ?>
<div class="product-welcome__slide"><img src="<?php echo wp_get_attachment_url( $post_thumbnail_id ); ?>" alt=""></div>
		<div class="rightt"><h2><?php the_title();?></h2><a class="smorrt" href="<?php the_permalink();?>">Смотреть <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M1 1L3.85858 3.85858C3.93668 3.93668 3.93668 4.06332 3.85858 4.14142L1 7" stroke="#213F74" stroke-width="1.5" stroke-linecap="round"/>
</svg>
</a></div>
	</li>
<?php endwhile; ?>
	</ul>
	<div class="swiper-pagination"></div>
		<div class="swiper-button-prev"></div>
  <div class="swiper-button-next"></div>
	</div>
	
<?php endforeach; endif; ?>
	
	
</section>
<?php if ( $related_products ) : ?>

	<section class="related products woocommerce">

		<?php
		$heading = apply_filters( 'woocommerce_product_related_products_heading', __( 'Related products', 'woocommerce' ) );

		if ( $heading ) :
			?>
			<h2>Подберите дополнительно</h2>
		<?php endif; ?>
		
		<div class="swiper mySwiper relateds">

<ul class="products columns-4 swiper-wrapper">
			<?php foreach ( $related_products as $related_product ) : ?>

					<?php
					$post_object = get_post( $related_product->get_id() );

					setup_postdata( $GLOBALS['post'] =& $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, Squiz.PHP.DisallowMultipleAssignments.Found
?>
	
	<?php
					wc_get_template_part( 'content', 'product' );
					?>

			<?php endforeach; ?>

		</ul>
			
		<div class="swiper-pagination"></div>
		<div class="swiper-button-prev"></div>
  <div class="swiper-button-next"></div>
			</div>
<script>
var swiper = new Swiper(".relateds", {
	slidesPerView: 4,
	spaceBetween: 25,
	navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
	breakpoints: {
  // when window width is >= 320px
  320: {
    slidesPerView: 1,
    spaceBetween: 25
	
  },
  // when window width is >= 480px
  480: {
	slidesPerView: 1,
    spaceBetween: 25
  },
  // when window width is >= 640px
  640: {
	slidesPerView: 2,
    spaceBetween: 25
  },
		768: {
	slidesPerView: 2,
    spaceBetween: 25
  },
		1024: {
	slidesPerView: 3,
    spaceBetween: 25
  }
}
});
</script>		
<script>
var swiper = new Swiper(".col", {
	slidesPerView: 4,
	spaceBetween: 25,
	navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
	breakpoints: {
  // when window width is >= 320px
  320: {
    slidesPerView: 1,
    spaceBetween: 25
	
  },
  // when window width is >= 480px
  480: {
	slidesPerView: 1,
    spaceBetween: 25
  },
  // when window width is >= 640px
  640: {
	slidesPerView: 2,
    spaceBetween: 25
  },
		768: {
	slidesPerView: 2,
    spaceBetween: 25
  },
		1024: {
	slidesPerView: 3,
    spaceBetween: 25
  }
}
});
</script>		
		
	</section>

	<?php
endif;

wp_reset_postdata();
