<?php defined( 'ABSPATH' ) || exit;
$is_detail = fp_is_page( 'proposals' );
$intimate_url = add_query_arg( 'proposal', 'the-intimate-reveal', fp_page_url( 'contact', 'contact' ) ) . '#quote-form';
$intimate_name = __( 'The Intimate Reveal', 'fireworks-phuket' );
$intimate_summary = __( 'A private beach proposal in Phuket with a live fire show and a coordinated “Marry Me” reveal.', 'fireworks-phuket' );
$intimate_duration = __( 'About 10 minutes total', 'fireworks-phuket' );
$intimate_price = '฿' . number_format_i18n( FP_INTIMATE_REVEAL_PRICE );
$proposal_options = array(
    array( __( 'The Sparkling Yes', 'fireworks-phuket' ), 'concept-marry-me.webp', __( 'Concept of a romantic proposal with illuminated letters and sparklers', 'fireworks-phuket' ), __( 'Pair your proposal reveal with a private fireworks moment. Sparklers, letters, flowers or photography can be discussed as separate additions.', 'fireworks-phuket' ), __( 'Fireworks guide: ฿41,800+', 'fireworks-phuket' ), __( 'Proposal setup and all extras quoted separately.', 'fireworks-phuket' ), 'the-sparkling-yes' ),
    array( __( 'The Grand Proposal', 'fireworks-phuket' ), 'proposal-fireworks.jpg', __( 'Fireworks inspiration for a larger proposal finale', 'fireworks-phuket' ), __( 'Build a fuller celebration around your big question, with a larger fireworks finale and optional live fire performance.', 'fireworks-phuket' ), __( 'Fireworks guide: ฿69,600+', 'fireworks-phuket' ), __( 'Fire performance, proposal setup and extras quoted separately.', 'fireworks-phuket' ), 'the-grand-proposal' ),
);
?>
<section id="proposals" class="section proposals bordered">
    <div class="container">
        <?php fp_title( __( 'Make the question unforgettable', 'fireworks-phuket' ), __( 'Proposal packages in Phuket', 'fireworks-phuket' ), __( 'Book a secluded beach reveal or explore proposal ideas with a larger fireworks finale.', 'fireworks-phuket' ) ); ?>
        <div class="proposal-grid<?php echo $is_detail ? ' proposal-grid--detail' : ''; ?>">
            <?php if ( $is_detail ) : ?>
                <article id="the-intimate-reveal" class="proposal-feature" aria-labelledby="intimate-reveal-title">
                    <div>
                        <h3 id="intimate-reveal-title"><?php echo esc_html( $intimate_name ); ?></h3>
                        <p class="copy"><?php echo esc_html( $intimate_summary ); ?></p>
                        <div class="proposal-feature-meta">
                            <p class="proposal-price"><?php echo esc_html( $intimate_price ); ?></p>
                            <span><?php echo esc_html( $intimate_duration ); ?></span>
                        </div>
                        <h4><?php esc_html_e( 'What’s included', 'fireworks-phuket' ); ?></h4>
                        <ul class="proposal-inclusions">
                            <li><?php esc_html_e( '3–4-minute fire show', 'fireworks-phuket' ); ?></li>
                            <li><?php esc_html_e( 'Copyrighted drop-down “Marry Me” fire lettering display', 'fireworks-phuket' ); ?></li>
                            <li><?php esc_html_e( 'Sparkling fire effects in the background', 'fireworks-phuket' ); ?></li>
                            <li><?php esc_html_e( 'Fire heart on the sand', 'fireworks-phuket' ); ?></li>
                            <li><?php esc_html_e( 'Two pyrotechnic fountains', 'fireworks-phuket' ); ?></li>
                            <li><?php esc_html_e( 'Portable speaker', 'fireworks-phuket' ); ?></li>
                            <li><?php esc_html_e( 'Secluded beach area permit', 'fireworks-phuket' ); ?></li>
                        </ul>
                        <a class="button" href="<?php echo esc_url( $intimate_url ); ?>"><?php esc_html_e( 'Check availability →', 'fireworks-phuket' ); ?></a>
                    </div>
                    <figure class="proposal-video">
                        <figcaption><?php esc_html_e( 'Watch a beach proposal in Phuket', 'fireworks-phuket' ); ?></figcaption>
                        <iframe src="https://www.youtube-nocookie.com/embed/eAWoewGTa9U" width="320" height="569" loading="lazy"
                            title="<?php esc_attr_e( 'Video example of a Marry Me fire show beach proposal in Phuket', 'fireworks-phuket' ); ?>"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allow="encrypted-media; picture-in-picture" allowfullscreen></iframe>
                        <a class="text-link" href="https://www.youtube.com/shorts/eAWoewGTa9U" target="_blank" rel="noopener"><?php esc_html_e( 'Watch on YouTube ↗', 'fireworks-phuket' ); ?></a>
                    </figure>
                </article>
            <?php else : ?>
                <article class="proposal-card">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/concept-fire-letters.webp' ); ?>" alt="<?php esc_attr_e( 'Concept of MARRY ME spelled in fire letters on a beach at dusk', 'fireworks-phuket' ); ?>" width="1600" height="900" loading="lazy" decoding="async">
                    <div class="proposal-card-copy">
                        <h3><?php echo esc_html( $intimate_name ); ?></h3>
                        <p class="copy"><?php echo esc_html( $intimate_summary ); ?></p>
                        <p class="proposal-price"><?php echo esc_html( $intimate_price ); ?></p>
                        <p class="small copy"><?php echo esc_html( $intimate_duration ); ?></p>
                        <a class="text-link" href="<?php echo esc_url( fp_page_url( 'proposals', 'proposals' ) . '#the-intimate-reveal' ); ?>"><?php esc_html_e( 'Explore proposal packages →', 'fireworks-phuket' ); ?></a>
                    </div>
                </article>
            <?php endif; ?>
            <?php foreach ( $proposal_options as $option ) : ?>
                <article class="proposal-card">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/' . $option[1] ); ?>" alt="<?php echo esc_attr( $option[2] ); ?>" width="1600" height="900" loading="lazy" decoding="async">
                    <div class="proposal-card-copy">
                        <h3><?php echo esc_html( $option[0] ); ?></h3>
                        <p class="copy"><?php echo esc_html( $option[3] ); ?></p>
                        <?php if ( $is_detail ) : ?><p class="proposal-price"><?php echo esc_html( $option[4] ); ?></p><?php endif; ?>
                        <p class="small copy"><?php echo esc_html( $option[5] ); ?></p>
                        <a class="text-link" href="<?php echo esc_url( add_query_arg( 'proposal', $option[6], fp_page_url( 'contact', 'contact' ) ) . '#quote-form' ); ?>"><?php esc_html_e( 'Plan this proposal →', 'fireworks-phuket' ); ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="small copy concept-disclosure"><?php esc_html_e( 'Beach location and date are confirmed before booking. Concept images are illustrative. The fireworks guide prices cover the display only. Permissions, venue charges and special logistics for those displays are quoted separately.', 'fireworks-phuket' ); ?></p>
        <?php if ( ! $is_detail ) : ?>
            <p class="proposal-more"><a class="text-link" href="<?php echo esc_url( fp_page_url( 'proposals', 'proposals' ) ); ?>"><?php esc_html_e( 'Explore proposal packages →', 'fireworks-phuket' ); ?></a></p>
        <?php endif; ?>
    </div>
</section>
