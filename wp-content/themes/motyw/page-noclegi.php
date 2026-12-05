<?php
/**
 * Katalog typów noclegów z MotoPress.
 *
 * @package Motyw
 */

get_header();
?>
<div class="kontener noclegi">
	<?php while ( have_posts() ) : the_post(); ?>
		<header class="noclegi__naglowek">
			<p class="noclegi__nadtytul"><?php esc_html_e( 'Ośrodek BEAVER', 'motyw' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<?php
			// Strony utworzone przed zmianą szablonu mogą zawierać dawną listę MotoPress.
			$tresc = preg_replace( '/\[mphb_rooms(?:\s[^\]]*)?\]/', '', get_the_content() );
			echo apply_filters( 'the_content', $tresc ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</header>
	<?php endwhile; ?>

	<?php
	$noclegi = new WP_Query( array(
		'post_type'      => 'mphb_room_type',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	) );
	?>
	<?php if ( $noclegi->have_posts() ) : ?>
		<div class="noclegi__siatka">
			<?php while ( $noclegi->have_posts() ) : $noclegi->the_post(); ?>
				<?php
				$zdjecie_id = get_post_thumbnail_id();
				if ( ! $zdjecie_id ) {
					$galeria = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( get_the_ID(), 'mphb_gallery', true ) ) ) );
					$zdjecie_id = $galeria ? reset( $galeria ) : 0;
				}
				$zdjecie = $zdjecie_id ? wp_get_attachment_image( $zdjecie_id, 'large', false, array( 'loading' => 'lazy' ) ) : '';
				?>
				<a class="noclegi__karta" href="<?php the_permalink(); ?>">
					<span class="noclegi__zdjecie">
						<?php if ( $zdjecie ) : ?>
							<?php echo $zdjecie; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<span><?php esc_html_e( 'Zdjęcie wkrótce', 'motyw' ); ?></span>
						<?php endif; ?>
					</span>
					<span class="noclegi__nazwa"><?php the_title(); ?></span>
				</a>
			<?php endwhile; ?>
		</div>
		<?php wp_reset_postdata(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Opisy noclegów pojawią się wkrótce.', 'motyw' ); ?></p>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
