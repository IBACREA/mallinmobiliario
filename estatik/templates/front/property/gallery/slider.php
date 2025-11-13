<?php

/**
 * @var $images array
 * @var $property_id int
 */
?>
<div class="es-slider js-es-slider">
    <div class="es-slider__image">
        <?php do_action( 'es_property_badges' ); ?>
        <?php do_action( 'es_property_control', array(
	        'show_sharing' => es_is_property( get_the_ID() ),
            'is_full' => true,
            'entity_id' => $property_id,
        ) ); ?>
        <div class="es-slider__page-info">
            <span class="es-icon es-icon_icon"></span>
            <span class="es-slider__page-info-text"></span>
        </div>
        <div class="es-slider__image-inner js-es-slider__image">
            <?php if ( is_array( $images ) && ! empty( $images ) ) : ?>
                <?php foreach ( $images as $attachment ) : 
                    $is_url = ! is_numeric( $attachment );
                    $full = $is_url ? esc_url( $attachment ) : wp_get_attachment_image_url( (int) $attachment, 'full' );
                    $caption = $is_url ? '' : wp_get_attachment_caption( (int) $attachment );
                    ?>
                    <a href="<?php echo $full; ?>"
                       class="es-slider__item js-es-image" title="<?php echo esc_attr( $caption ); ?>"
                       style="background-image: url('<?php echo $full; ?>'); background-size: cover;"></a>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="es-slider__item" title="<?php esc_attr( strip_tags( get_the_title() ) ); ?>"
                   style="background-image: url('<?php echo es_get_the_featured_image_url( 'full' ); ?>'); background-size: cover;"></div>
            <?php endif; ?>
        </div>
    </div>
    <?php if ( is_array( $images ) && ! empty( $images ) && count( $images ) > 1 ) : ?>
        <div class="es-slider__pager js-es-slider__pager">
            <?php foreach ( $images as $attachment ) : 
                $thumb = is_numeric( $attachment ) ? wp_get_attachment_image_url( (int) $attachment, 'medium' ) : esc_url( $attachment ); ?>
            <div>
                <div class="es-slider__item"
                     style="background-image: url('<?php echo $thumb; ?>'); background-size: cover;"></div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
