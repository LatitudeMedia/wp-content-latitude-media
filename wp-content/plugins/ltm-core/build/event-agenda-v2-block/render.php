<?php
/**
 * Server-side render for acf/event-agenda-v2-block.
 *
 * Fields are attached to the block itself (see
 * includes/Blocks/EventAgendaV2.php) and stored in the block's own embedded
 * data, so bare get_field() calls resolve via ACF's active block-meta
 * context rather than a post ID.
 *
 * @see https://www.advancedcustomfields.com/resources/blocks/
 */

$title   = get_field( 'title' ) ?: 'Agenda';
$days    = get_field( 'days' ) ?: [];
$display = get_field( 'display' );

// Not an ACF field but a block attribute (see block.json + editor.js), so the
// toggle can sit in the inspector's Styles tab beside the colour styles
// rather than inside the Expanded Editor modal.
$sticky = ! empty( $block['makeSticky'] );

if ( ! $display && ! is_admin() ) {
	return;
}

if ( empty( $days ) ) {
	return;
}

$processed_days = [];
foreach ( $days as $day_index => $day ) {
	$processed_day                 = $day;
	$processed_day['agenda_items'] = [];

	if ( ! empty( $day['agenda_items'] ) ) {
		foreach ( $day['agenda_items'] as $item_index => $item ) {
			$processed_item                     = $item;
			$processed_item['speakers_data']    = [];
			if ( ! empty( $item['speakers'] ) ) {
				$speaker_ids = [];
				foreach ( $item['speakers'] as $speaker ) {
					if ( is_object( $speaker ) && isset( $speaker->ID ) ) {
						$speaker_ids[] = $speaker->ID;
					} elseif ( is_numeric( $speaker ) ) {
						$speaker_ids[] = $speaker;
					}
				}
				if ( ! empty( $speaker_ids ) ) {
					$speakersPosts = get_published_posts_by_ids( $speaker_ids, [ 'post_type' => 'speakers' ] );
					if ( $speakersPosts->have_posts() ) {
						while ( $speakersPosts->have_posts() ) {
							$speakersPosts->the_post();
							$speaker_id                        = get_the_ID();
							$processed_item['speakers_data'][] = [
								'id'        => $speaker_id,
								'name'      => get_the_title(),
								'job_title' => get_field( 'job_title', $speaker_id ),
								'company'   => get_field( 'company', $speaker_id ),
								'image'     => has_post_thumbnail( $speaker_id ) ? get_the_post_thumbnail( $speaker_id, 'thumbnail', [ 'class' => 'event-agenda-v2-speaker-image' ] ) : '',
							];
						}
						wp_reset_postdata();
					}
				}
			}

			$processed_day['agenda_items'][] = $processed_item;
		}
	}

	$processed_days[] = $processed_day;
}

$block_id     = ( $block['anchor'] ?? '' ) ?: 'agenda-' . uniqid();
// className is passed through explicitly because ACF's AJAX preview re-render
// (acf/ajax/fetch-block) calls this template with no WP_Block, so
// WP_Block_Supports::$block_to_render is unset and
// get_block_wrapper_attributes() emits none of the supports-derived classes --
// including the `is-style-*` one carrying the Pink/Blue theme. Without this,
// picking a style and then clicking another block (which is when ACF re-renders
// the preview) dropped the theme and the agenda snapped back to green. Core
// array_unique()s the merged class list, so the front-end path, where the
// custom-class-name support does add it, is unchanged.
$block_classes = array_filter(
	[
		'content-block',
		'event-agenda-v2-section',
		$sticky ? 'is-sticky' : '',
		is_user_logged_in() ? 'is-admin' : '',
		\LTMCore\Blocks\Shared\BlockElementsColor::class_name( $block ),
    $block['className'] 
	]
);
$blockAttrs = wp_kses_data(
	get_block_wrapper_attributes(
		[
			'class' => implode( ' ', $block_classes ),
			'style' => \LTMCore\Blocks\Shared\BlockElementsColor::style( $block ),
			'id'    => $block_id,
		]
	)
);
?>

<div <?php echo $blockAttrs; ?>>
  <div class="container-narrow">
    <div class="bordered-title green"<?php echo \LTMCore\Blocks\Shared\HeadingLineColor::attributes( $block ); ?>><?php echo esc_html( $title ); ?></div>

    <?php if ( count( $processed_days ) > 1 ) : ?>
      <div class="event-agenda-v2-day-buttons" role="tablist" aria-label="<?php echo esc_attr( $title ); ?>">
        <?php foreach ( $processed_days as $index => $day ) : ?>
          <button
            type="button"
            class="event-agenda-v2-day-button<?php echo $index === 0 ? ' active' : ''; ?>"
            role="tab"
            aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>"
            aria-controls="<?php echo esc_attr( $block_id . '-day-' . $index ); ?>"
            data-day-target="<?php echo esc_attr( $block_id . '-day-' . $index ); ?>">
            <?php echo esc_html( $day['day_title'] ?: 'Day ' . ( $index + 1 ) ); ?>
          </button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="event-agenda-v2-days">
      <?php foreach ( $processed_days as $index => $day ) : ?>
        <?php
        $day_id       = 'day-' . $index;
        $day_title    = $day['day_title'] ?? '';
        $agenda_items = $day['agenda_items'] ?? [];
        ?>
        <div class="event-agenda-v2-day" id="<?php echo esc_attr( $block_id . '-' . $day_id ); ?>" data-day-index="<?php echo esc_attr( $index ); ?>" <?php echo $index === 0 ? '' : 'style="display: none;"'; ?>>

          <?php if ( ! empty( $agenda_items ) ) : ?>
            <div class="event-agenda-v2-agenda-items">
              <?php foreach ( $agenda_items as $item_index => $item ) : ?>
                <?php
                $same_time_as_previous = ! empty( $item['same_time_as_previous_item'] );
                $previous_time         = '';
                $previous_end_time     = '';
                for ( $i = $item_index - 1; $i >= 0; $i-- ) {
                	if ( ! empty( $agenda_items[ $i ]['time'] ) ) {
                		$previous_time     = $agenda_items[ $i ]['time'];
                		$previous_end_time = $agenda_items[ $i ]['end_time'] ?? '';
                		break;
                	}
                }
                $item_time_display     = ! empty( $item['time'] )
                	? esc_html( $item['time'] ) . ( ! empty( $item['end_time'] ) ? ' - ' . esc_html( $item['end_time'] ) : '' )
                	: '';
                $previous_time_display = ! empty( $previous_time )
                	? esc_html( $previous_time ) . ( ! empty( $previous_end_time ) ? ' - ' . esc_html( $previous_end_time ) : '' )
                	: '';
                ?>
                <div class="event-agenda-v2-item<?php echo $same_time_as_previous ? ' same_time_as_previous_agenda_item' : ''; ?>">
                  <?php if ( ! $same_time_as_previous && ! empty( $item_time_display ) ) : ?>
                    <div class="event-agenda-v2-item-time <?php echo ! empty( $item['title_image'] ) ? 'has-title-image' : ''; ?>"><?php echo $item_time_display; ?></div>
                  <?php endif; ?>
                  <?php if ( $same_time_as_previous && ! empty( $previous_time_display ) ) : ?>
                    <div class="event-agenda-v2-item-time"><?php echo $previous_time_display; ?></div>
                  <?php endif; ?>
                  <div class="event-agenda-v2-item-content">
                    <?php if ( ! empty( $item['title'] ) || ! empty( $item['title_image'] ) ) : ?>
                      <div class="event-agenda-v2-item-title-row">
                        <?php if ( ! empty( $item['title'] ) ) : ?>
                          <div class="event-agenda-v2-item-title"><?php echo esc_html( $item['title'] ); ?></div>
                        <?php endif; ?>
                        <?php if ( ! empty( $item['title_image'] ) ) : ?>
                          <div class="event-agenda-v2-item-title-image">
                            <img src="<?php echo esc_url( $item['title_image']['url'] ); ?>" alt="<?php echo esc_attr( $item['title_image']['alt'] ); ?>">
                          </div>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                    <?php if ( ! empty( $item['description'] ) ) : ?>
                      <div class="event-agenda-v2-item-description"><?php echo wp_kses_post( $item['description'] ); ?></div>
                    <?php endif; ?>
                    <?php if ( ! empty( $item['speakers_data'] ) ) : ?>
                      <div class="event-agenda-v2-item-speakers">
                        <?php foreach ( $item['speakers_data'] as $speaker_index => $speaker ) : ?>
                          <div class="event-agenda-v2-speaker">
                            <?php if ( $speaker['image'] ) : ?>
                              <div class="event-agenda-v2-speaker-image-wrapper">
                                <?php echo $speaker['image']; ?>
                              </div>
                            <?php endif; ?>
                            <div class="event-agenda-v2-speaker-info">
                              <?php if ( $speaker['name'] ) : ?>
                                <div class="event-agenda-v2-speaker-name"><?php echo esc_html( $speaker['name'] ); ?></div>
                              <?php endif; ?>
                              <?php if ( $speaker['job_title'] ) : ?>
                                <div class="event-agenda-v2-speaker-job-title"><?php echo esc_html( $speaker['job_title'] ); ?></div>
                              <?php endif; ?>
                              <?php if ( $speaker['company'] ) : ?>
                                <div class="event-agenda-v2-speaker-company"><?php echo esc_html( $speaker['company'] ); ?></div>
                              <?php endif; ?>
                              <?php if ( $speaker_index === 0 && ! empty( $item['show_moderator'] ) ) : ?>
                                <div class="event-agenda-v2-speaker-role">Moderator</div>
                              <?php endif; ?>
                            </div>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
