/**
 * ACF's block.json `"mode": "preview"` renders a live front-end preview in the
 * editor, and `render.php` handles both the preview and the front end, so there
 * is no edit component here. This entry adds the "Heading line color" picker
 * to the Styles tab and bundles style.scss, which applies that color.
 */
import './style.scss';
import { addHeadingLineColorControl } from '../shared/heading-line-color';

addHeadingLineColorControl( 'acf/event-speakers-block' );
