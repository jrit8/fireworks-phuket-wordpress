<?php
defined( 'ABSPATH' ) || exit;
$questions = array(
    array(
        __( 'How much does a beach proposal in Phuket cost?', 'fireworks-phuket' ),
        // translators: %s is the fixed Intimate Reveal package price in Thai baht.
        sprintf( __( 'The Intimate Reveal is %s for about 10 minutes, including the fire show, the “Marry Me” reveal and a secluded beach area permit. For The Sparkling Yes and The Grand Proposal, the prices shown are fireworks guides. The setup and extras are quoted separately.', 'fireworks-phuket' ), '฿' . number_format_i18n( FP_INTIMATE_REVEAL_PRICE ) ),
    ),
    array(
        __( 'Can I propose at a resort or on a beach?', 'fireworks-phuket' ),
        __( 'Tell us the beach, resort or area you have in mind. We’ll check the location and the effects it can accommodate before confirming your booking. If you haven’t picked a spot, share where you’re staying so we can discuss suitable locations.', 'fireworks-phuket' ),
    ),
    array(
        __( 'Can I add photography, flowers or fireworks?', 'fireworks-phuket' ),
        __( 'Ask about photography, flowers and a fireworks finale when you enquire. We’ll confirm availability and quote any additions separately so you can compare the total for your date and venue.', 'fireworks-phuket' ),
    ),
    array(
        __( 'What should I include in my proposal enquiry?', 'fireworks-phuket' ),
        __( 'Share your preferred date, location or hotel, budget and the package you’re considering. If it’s a surprise, tell us your preferred way to contact you and any timing details we should know.', 'fireworks-phuket' ),
    ),
);
?>
<section id="proposal-faq" class="section bordered" aria-labelledby="proposal-faq-title">
    <div class="container faq-grid">
        <div class="section-title">
            <h2 id="proposal-faq-title"><?php esc_html_e( 'Planning a beach proposal in Phuket', 'fireworks-phuket' ); ?></h2>
            <p><a class="text-link" href="<?php echo esc_url( fp_page_url( 'gallery' ) . '#beach-proposal-video' ); ?>"><?php esc_html_e( 'See proposal video →', 'fireworks-phuket' ); ?></a></p>
        </div>
        <div>
            <?php foreach ( $questions as $question ) : ?>
                <details>
                    <summary><?php echo esc_html( $question[0] ); ?></summary>
                    <p class="copy"><?php echo esc_html( $question[1] ); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
