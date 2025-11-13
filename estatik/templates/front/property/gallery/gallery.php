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
        <?php if ( ! empty( $images ) ) : ?>
        <a href="<?php echo es_get_the_featured_image_url( 'full', $property_id ); ?>" class="js-es-image" title="<?php echo wp_get_attachment_caption( $images[0] ); ?>">
            <div class="es-gallery__image-background"
                 style="background-image: url('<?php echo es_get_the_featured_image_url( 'full', $property_id ); ?>'); background-size: cover;">
            </div>
        </a>
        <?php else : ?>
            <div class="es-gallery__image-background"
                 style="background-image: url('<?php echo es_get_the_featured_image_url( 'full', $property_id ); ?>'); background-size: cover;">
            </div>
        <?php endif; ?>
    </div>
    <?php if ( is_array( $images ) && count( $images ) >= 2 ) : $index = 0; ?>
        <div class="es-gallery__thumbs">
            <?php foreach ( $images as $image_data ) : 
                // Soporta tanto el nuevo formato (array con 'url') como el antiguo (ID directo)
                $attachment_id = is_array( $image_data ) ? $image_data['id'] : $image_data;
                $image_url = is_array( $image_data ) ? $image_data['url'] : es_get_image_url( $image_data, 'full' );
                $image_url_thumb = is_array( $image_data ) && $image_data['type'] == 'url' ? $image_data['url'] : es_get_image_url( $attachment_id, 'medium' );
                $caption = is_numeric( $attachment_id ) ? wp_get_attachment_caption( $attachment_id ) : '';
                
                if ( ! $index ) { $index++; continue; }
                if ( $index <= 3 ) : ?>
                <div class="es-gallery__thumb">
                    <?php if ( $index == 3 && count( $images ) > 4 ) : ?>
                        <span class="es-gallery__thumb-count heading-font">+<?php echo count( $images ) - 4; ?></span>
                    <?php endif; ?>
                    <a href="<?php echo esc_url( $image_url ); ?>" class="js-es-image" title="<?php echo esc_attr( $caption ); ?>">
                        <div class="es-gallery__thumb-inner" style="background-image: url('<?php echo esc_url( $image_url_thumb ); ?>')"></div>
                    </a>
                </div>
                <?php else : ?>
                    <a href="<?php echo esc_url( $image_url ); ?>" title="<?php echo esc_attr( $caption ); ?>" class="js-es-image es-hidden"></a>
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
