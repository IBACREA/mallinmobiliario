<?php if ( ! empty( $attachments_ids ) ) : ?>
    <div class="es-images js-es-images">
        <?php foreach ( $attachments_ids as $attachment_id ) : ?>
            <?php
            $full_url = is_numeric( $attachment_id ) ? wp_get_attachment_image_url( (int) $attachment_id, 'full' ) : esc_url( $attachment_id );
            $thumb_url = is_numeric( $attachment_id ) ? wp_get_attachment_image_url( (int) $attachment_id, 'medium' ) : esc_url( $attachment_id );
            $caption = is_numeric( $attachment_id ) ? wp_get_attachment_caption( (int) $attachment_id ) : '';
            ?>
            <div class="es-image">
                <a class="js-es-image" href="<?php echo $full_url; ?>">
                    <div class="es-image__background" style="background-image: url('<?php echo $thumb_url; ?>'); background-size: cover; background-repeat: no-repeat"></div>
                    <?php if ( $caption ) : ?>
                        <span class="es-image__name"><?php echo $caption; ?></span>
                    <?php endif; ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif;
