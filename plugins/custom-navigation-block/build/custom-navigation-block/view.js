/******/ (() => { // webpackBootstrap
/*!*********************************************!*\
  !*** ./src/custom-navigation-block/view.js ***!
  \*********************************************/
/**
 * Use this file for JavaScript code that you want to run in the front-end
 * on posts/pages that contain this block.
 *
 * When this file is defined as the value of the `viewScript` property
 * in `block.json` it will be enqueued on the front end of the site.
 *
 * Example:
 *
 * ```js
 * {
 *   "viewScript": "file:./view.js"
 * }
 * ```
 *
 * If you're not making any changes to this file because your project doesn't need any
 * JavaScript running in the front-end, then you should delete this file and remove
 * the `viewScript` property from `block.json`.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-metadata/#view-script
 */

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.kontra-main-navigation').forEach(blockEl => {
    const toggle = blockEl.querySelector('.toggle');
    if (!toggle) return;
    toggle.addEventListener('click', () => {
      // Toggle parent block state
      blockEl.classList.toggle('open');

      // Toggle only "activate" on the toggle button
      toggle.classList.toggle('activate');
    });
  });
});
/******/ })()
;
//# sourceMappingURL=view.js.map