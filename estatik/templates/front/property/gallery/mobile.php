<?php

/**
 * @var $slick_config array
 * @var $images array
 * @var $property_id int
 */

?>
<div class="es-mobile-gallery-wrap">
    <?php do_action( 'es_property_badges' ); ?>
    <?php do_action( 'es_property_control', array(
	    'show_sharing' => es_is_property( get_the_ID() ),
        'is_full' => true,
        'context' => 'mobile-gallery',
        'entity_id' => $property_id,
    ) ); ?>

    <div class="es-mobile-gallery js-es-mobile-gallery">
        <?php if ( is_array( $images ) && ! empty( $images ) ) : ?>
            <?php foreach ( $images as $image_data ) : 
                $attachment_id = is_array( $image_data ) ? $image_data['id'] : $image_data;
                $image_url = is_array( $image_data ) ? $image_data['url'] : es_get_image_url( $image_data, 'medium' );
                
                // Si es un ID numérico, usar wp_get_attachment_image para mantener funcionalidad completa
                if ( is_numeric( $attachment_id ) && $image_data['type'] == 'attachment_id' ) {
                    echo wp_get_attachment_image( $attachment_id, 'medium' );
                } else {
                    // Si es una URL, crear img tag manualmente
                    echo '<img src="' . esc_url( $image_url ) . '" alt="' . esc_attr( get_the_title( $property_id ) ) . '">';
                }
            ?>
            <?php endforeach; ?>
        <?php else : ?>
            <img src="<?php echo es_get_the_featured_image_url( 'full', $property_id ) ; ?>" alt="<?php esc_attr( strip_tags( get_the_title() ) ); ?>"/>
        <?php endif; ?>
    </div>
	<?php if ( is_array( $images ) && ! empty( $images ) ) : ?>
        <div class="es-mobile-gallery__pager">
            <div class="es-icon es-icon_icon"></div>
            <div class="js-es-mobile-gallery__pager"></div>
        </div>
    <?php endif; ?>
</div>
