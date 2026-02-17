/**
 * Main JavaScript for theme
 */

// Polyfill for crypto.randomUUID (for older browsers)
if (!crypto.randomUUID) {
    crypto.randomUUID = function() {
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
            const r = Math.random() * 16 | 0;
            const v = c === 'x' ? r : (r & 0x3 | 0x8);
            return v.toString(16);
        });
    };
}

jQuery(document).ready(function($) {
    // Add any general theme JavaScript here
    console.log('Theme JavaScript loaded');
});
