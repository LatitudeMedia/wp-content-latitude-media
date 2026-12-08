/**
 * ACF's block.json `"mode": "preview"` renders a live front-end preview in
 * the editor, and `render.php` handles both, so there is no edit component
 * here. This entry bundles `style.scss` (webpack's block.json scan only
 * compiles styles reachable from a script entry — see
 * event-preview-block/index.js for the same pattern) and the editor behaviour.
 *
 * `editor.js` must stay imported here: it is not referenced from block.json, so
 * dropping this line silently removes the Custom-style color panel.
 */
import './style.scss';
import './editor.js';
