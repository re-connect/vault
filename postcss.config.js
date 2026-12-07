// Right-to-left layout for Arabic, Pashto and Dari (RGAA 8.10).
// postcss-rtlcss adds [dir="rtl"] overrides that mirror margins, paddings, offsets,
// floats, positions and text alignment, for Bootstrap and the site styles alike.
// "override" mode keeps the original rules untouched: left-to-right pages do not change.
const postcssRTLCSS = require('postcss-rtlcss');
const { Mode } = require('postcss-rtlcss/options');

// Stylesheets left as they are:
// - intl-tel-input: the phone number field stays left to right, like the number
//   itself. Mirroring its stylesheet moved the dial code over the number and
//   shifted the flag sprite, so the wrong flags were shown.
// - Uppy (document upload window) has its own right-to-left rules. Mirroring
//   them again centred the window from the right while its opening animation
//   still started from the left, so the window first showed up on the left.
const keepAsIs = /[\\/]node_modules[\\/](intl-tel-input|@uppy)[\\/]/;

module.exports = (api) => ({
  plugins: keepAsIs.test(api.file || '') ? [] : [postcssRTLCSS({ mode: Mode.override })],
});
