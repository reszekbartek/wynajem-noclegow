<?php
/**
 * Szczegóły domku lub pokoju MotoPress.
 *
 * @package Motyw
 */

get_header();
?>
<div class="kontener nocleg">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		if ( post_password_required() ) {
			echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			continue;
		}
		if ( function_exists( 'MPHB' ) ) {
			remove_filter( 'the_content', array( MPHB()->postTypes()->roomType(), 'appendRoomMetas' ) );
		}
		?>
		<?php
		$id        = get_the_ID();
		$pojemnosc = (int) get_post_meta( $id, 'mphb_total_capacity', true );
		if ( ! $pojemnosc ) {
			$pojemnosc = (int) get_post_meta( $id, 'mphb_adults_capacity', true ) + (int) get_post_meta( $id, 'mphb_children_capacity', true );
		}
		$udogodnienia = get_the_terms( $id, 'mphb_room_type_facility' );
		$galeria      = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $id, 'mphb_gallery', true ) ) ) );
		$zdjecie      = get_post_thumbnail_id( $id );
		if ( ! $zdjecie && $galeria ) {
			$zdjecie = reset( $galeria );
		}
		$zdjecia      = array_unique( array_filter( array_merge( array( $zdjecie ), $galeria ) ) );
		?>
		<nav class="nocleg__powrot" aria-label="<?php esc_attr_e( 'Powrót do katalogu', 'motyw' ); ?>">
			<a href="<?php echo esc_url( home_url( '/noclegi/' ) ); ?>">← <?php esc_html_e( 'Wszystkie noclegi', 'motyw' ); ?></a>
		</nav>
		<header class="nocleg__naglowek">
			<p class="noclegi__nadtytul"><?php esc_html_e( 'Ośrodek BEAVER', 'motyw' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<?php if ( $pojemnosc ) : ?>
				<p><?php echo esc_html( sprintf( _n( 'Dla maksymalnie %d gościa', 'Dla maksymalnie %d gości', $pojemnosc, 'motyw' ), $pojemnosc ) ); ?></p>
			<?php endif; ?>
		</header>

		<div class="nocleg__opis">
			<div class="nocleg__tekst"><?php the_content(); ?></div>
			<?php if ( $udogodnienia && ! is_wp_error( $udogodnienia ) ) : ?>
				<section class="nocleg__wyposazenie">
					<h2><?php esc_html_e( 'Wyposażenie', 'motyw' ); ?></h2>
					<ul><?php foreach ( $udogodnienia as $udogodnienie ) : ?><li><?php echo esc_html( $udogodnienie->name ); ?></li><?php endforeach; ?></ul>
				</section>
			<?php endif; ?>
		</div>

		<?php if ( $zdjecia ) : ?>
			<section class="nocleg__galeria" aria-labelledby="nocleg-galeria">
				<h2 id="nocleg-galeria"><?php esc_html_e( 'Galeria zdjęć', 'motyw' ); ?></h2>
				<div class="nocleg__zdjecia" data-nocleg-gallery>
					<?php foreach ( $zdjecia as $obraz_id ) : ?>
						<a href="<?php echo esc_url( wp_get_attachment_image_url( $obraz_id, 'full' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Powiększ zdjęcie: %s', 'motyw' ), get_post_meta( $obraz_id, '_wp_attachment_image_alt', true ) ?: get_the_title() ) ); ?>" data-gallery-image>
							<?php echo wp_get_attachment_image( $obraz_id, 'medium_large', false, array( 'loading' => 'lazy' ) ); ?>
						</a>
					<?php endforeach; ?>
				</div>
				<dialog class="nocleg__lightbox" aria-label="<?php esc_attr_e( 'Galeria zdjęć noclegu', 'motyw' ); ?>" data-gallery-dialog>
					<button class="nocleg__lightbox-zamknij" type="button" aria-label="<?php esc_attr_e( 'Zamknij galerię', 'motyw' ); ?>" data-gallery-close>×</button>
					<button class="nocleg__lightbox-strzalka" type="button" aria-label="<?php esc_attr_e( 'Poprzednie zdjęcie', 'motyw' ); ?>" data-gallery-prev>‹</button>
					<figure><img alt="" data-gallery-current><figcaption aria-live="polite" data-gallery-count></figcaption></figure>
					<button class="nocleg__lightbox-strzalka" type="button" aria-label="<?php esc_attr_e( 'Następne zdjęcie', 'motyw' ); ?>" data-gallery-next>›</button>
				</dialog>
			</section>
		<?php endif; ?>

		<?php if ( shortcode_exists( 'mphb_availability' ) ) : ?>
			<section class="nocleg__rezerwacja" aria-labelledby="nocleg-rezerwacja">
				<h2 id="nocleg-rezerwacja"><?php esc_html_e( 'Zarezerwuj ten obiekt', 'motyw' ); ?></h2>
				<p><?php esc_html_e( 'Wybierz termin i liczbę gości, aby sprawdzić dostępność tego obiektu.', 'motyw' ); ?></p>
				<?php echo do_shortcode( '[mphb_availability id="' . absint( $id ) . '"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
</div>
<?php get_footer(); ?>
