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
                <?php foreach ( $images as $image_data ) : 
                    // Soporta tanto el nuevo formato (array con 'url') como el antiguo (ID directo)
                    $attachment_id = is_array( $image_data ) ? $image_data['id'] : $image_data;
                    $image_url = is_array( $image_data ) ? $image_data['url'] : es_get_image_url( $image_data, 'full' );
                    $caption = is_numeric( $attachment_id ) ? wp_get_attachment_caption( $attachment_id ) : '';
                ?>
                    <a href="<?php echo esc_url( $image_url ); ?>"
                       class="es-slider__item js-es-image" title="<?php echo esc_attr( $caption ); ?>"
                       style="background-image: url('<?php echo esc_url( $image_url ); ?>'); background-size: cover;"></a>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="es-slider__item" title="<?php esc_attr( strip_tags( get_the_title() ) ); ?>"
                   style="background-image: url('<?php echo es_get_the_featured_image_url( 'full' ); ?>'); background-size: cover;"></div>
            <?php endif; ?>
        </div>
    </div>
    <?php if ( is_array( $images ) && ! empty( $images ) && count( $images ) > 1 ) : ?>
        <div class="es-slider__pager js-es-slider__pager">
            <?php foreach ( $images as $image_data ) : 
                $attachment_id = is_array( $image_data ) ? $image_data['id'] : $image_data;
                $image_url_thumb = is_array( $image_data ) && $image_data['type'] == 'url' ? $image_data['url'] : es_get_image_url( $attachment_id, 'medium' );
            ?>
            <div>
                <div class="es-slider__item"
                     style="background-image: url('<?php echo esc_url( $image_url_thumb ); ?>'); background-size: cover;"></div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
