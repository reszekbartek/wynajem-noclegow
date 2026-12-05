<?php
/**
 * Title: Noclegi
 * Slug: motyw/noclegi
 * Description: Lista typów noclegów z danymi i zdjęciami wprowadzonymi w MotoPress Hotel Booking.
 * Categories: motyw
 * Keywords: noclegi, domki, pokoje
 *
 * @package Motyw
 */

$motyw_rezerwacja = motyw_url_rezerwacji();
?>
<!-- wp:group {"className":"noclegi-wstep"} -->
<div class="wp-block-group noclegi-wstep"><!-- wp:paragraph -->
<p>Wybierz domek lub pokój odpowiedni dla Twojego pobytu. Przy każdym obiekcie znajdziesz zdjęcia, liczbę miejsc, wyposażenie i opis. Dostępność oraz cenę dla wybranego terminu sprawdzisz podczas rezerwacji.</p>
<!-- /wp:paragraph -->
<?php if ( $motyw_rezerwacja && untrailingslashit( $motyw_rezerwacja ) !== untrailingslashit( home_url( '/noclegi/' ) ) ) : ?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"pomaranczowy"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-pomaranczowy-background-color has-background wp-element-button" href="<?php echo esc_url( $motyw_rezerwacja ); ?>">Sprawdź dostępność</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php endif; ?>
</div>
<!-- /wp:group -->

