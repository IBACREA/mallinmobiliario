<?php if ( ! empty( $attachments_ids ) ) : ?>
    <div class="es-images js-es-images">
        <?php foreach ( $attachments_ids as $attachment_id ) : 
            // Soporta tanto URLs como IDs de attachment
            $image_url = es_get_image_url( $attachment_id, 'full' );
            $image_url_thumb = es_get_image_url( $attachment_id, 'medium' );
            $caption = is_numeric( $attachment_id ) ? wp_get_attachment_caption( $attachment_id ) : '';
        ?>
            <div class="es-image">
                <a class="js-es-image" href="<?php echo esc_url( $image_url ); ?>">
                    <div class="es-image__background" style="background-image: url('<?php echo esc_url( $image_url_thumb ); ?>'); background-size: cover; background-repeat: no-repeat"></div>
                    <?php if ( $caption ) : ?>
                        <span class="es-image__name"><?php echo esc_html( $caption ); ?></span>
                    <?php endif; ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif;
