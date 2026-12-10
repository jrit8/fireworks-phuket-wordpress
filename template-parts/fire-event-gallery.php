<?php defined( 'ABSPATH' ) || exit; ?>
<div class="fire-event-gallery" aria-label="<?php esc_attr_e( 'Real wedding fire-show photographs', 'fireworks-phuket' ); ?>">
<?php
$fire_photos = array(
    array( 'fire-performance', __( 'A dramatic flame moment', 'fireworks-phuket' ), __( 'A beach fire performance with a large flame above circular fire trails', 'fireworks-phuket' ) ),
    array( 'wedding-fire-heart-extended', __( 'A wedding fire-heart moment', 'fireworks-phuket' ), __( 'A wedding couple kisses inside an illuminated fire heart on the beach', 'fireworks-phuket' ) ),
);
foreach ( $fire_photos as $photo ) : ?>
<figure><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/phuketweds-' . $photo[0] . '.webp' ); ?>" alt="<?php echo esc_attr( $photo[2] ); ?>" width="766" height="510" loading="lazy" decoding="async"><figcaption><?php echo esc_html( $photo[1] ); ?></figcaption></figure>
<?php endforeach; ?>
</div>
<p class="small copy fire-gallery-credit"><?php echo wp_kses_post( __( 'Real wedding moments from <a href="https://phuketweds.com/phuket-wedding-photography/facebook-album/2532500900352883">PhuketWeds: Wim &amp; Marcia</a>. Photos illustrate past performances; effects and staging are agreed separately for your venue and event.', 'fireworks-phuket' ) ); ?></p>

<?php if ( fp_is_page( 'gallery' ) || fp_is_page( 'fire-shows' ) ) : ?>
<figure class="kamala-fire-photo">
    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/kamala-beach-vow-renewal-fire-show.jpg' ); ?>"
        alt="<?php esc_attr_e( 'A couple stands between two columns of flame during their vow renewal on Kamala Beach, Phuket', 'fireworks-phuket' ); ?>"
        width="1274" height="1710" loading="lazy" decoding="async">
    <figcaption>
        <h3><?php esc_html_e( 'Kamala Beach vow renewal', 'fireworks-phuket' ); ?></h3>
        <p class="copy"><?php esc_html_e( 'A live fire show on the sand during a vow renewal in Phuket.', 'fireworks-phuket' ); ?></p>
    </figcaption>
</figure>
<?php endif; ?>
