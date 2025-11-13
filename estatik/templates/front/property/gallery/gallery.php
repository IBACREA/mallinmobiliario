<?php

/**
 * @var $images array
 * @var $property_id int
 */

?>
<div class="es-gallery js-es-property-gallery">
    <div class="es-gallery__image">
        <?php do_action( 'es_property_badges' ); ?>
        <?php do_action( 'es_property_control', array(
            'show_sharing' => es_is_property( get_the_ID() ),
            'is_full' => true,
            'icon_size' => 'big',
            'context' => 'property-gallery',
            'entity_id' => $property_id,
        ) ); ?>
        <?php
        // $images puede venir como array de URLs (normalizado por el filtro) o contener IDs resueltos a URL
        if ( ! empty( $images ) && is_array( $images ) ) :
            $first = $images[0];
            $first_url = ( is_numeric( $first ) ? wp_get_attachment_image_url( (int) $first, 'full' ) : $first );
            $first_url = esc_url( $first_url );
            $first_caption = is_numeric( $first ) ? wp_get_attachment_caption( (int) $first ) : '';
        ?>
            <a href="<?php echo $first_url; ?>" class="js-es-image" title="<?php echo esc_attr( $first_caption ); ?>">
                <div class="es-gallery__image-background"
                     style="background-image: url('<?php echo $first_url; ?>'); background-size: cover;">
                </div>
            </a>
        <?php else : ?>
            <div class="es-gallery__image-background"
                 style="background-image: url('<?php echo esc_url( es_get_the_featured_image_url( 'full', $property_id ) ); ?>'); background-size: cover;">
            </div>
        <?php endif; ?>
    </div>
    <?php if ( is_array( $images ) && count( $images ) >= 2 ) : $index = 0; ?>
        <div class="es-gallery__thumbs">
            <?php foreach ( $images as $attachment ) :
                // saltar el primero porque ya se usa como imagen principal
                if ( $index === 0 ) { $index++; continue; }
                $is_url = ! is_numeric( $attachment );
                $full_url = $is_url ? esc_url( $attachment ) : wp_get_attachment_image_url( (int) $attachment, 'full' );
                $thumb_url = $is_url ? esc_url( $attachment ) : wp_get_attachment_image_url( (int) $attachment, 'medium' );
                if ( $index <= 3 ) : ?>
                <div class="es-gallery__thumb">
                    <?php if ( $index == 3 && count( $images ) > 4 ) : ?>
                        <span class="es-gallery__thumb-count heading-font">+<?php echo count( $images ) - 4; ?></span>
                    <?php endif; ?>
                    <a href="<?php echo esc_url( $full_url ); ?>" class="js-es-image" title="">
                        <div class="es-gallery__thumb-inner" style="background-image: url('<?php echo esc_url( $thumb_url ); ?>')"></div>
                    </a>
                </div>
                <?php else : ?>
                    <a href="<?php echo esc_url( $full_url ); ?>" title="" class="js-es-image es-hidden"></a>
                <?php endif; ?>
            <?php $index++; endforeach; ?>
            <?php if ( count( $images ) < 4 ) : ?>
                <?php for( $i = 0; $i < ( 4 - count( $images ) ); $i++ ) : ?>
                    <div class="es-gallery__thumb"></div>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
