/**
 * Preview Pane Toggle for the Elastic skin
 *
 * Roundcube's core already has a "no preview frame" mode: when
 * rcmail.env.contentframe is empty, selecting a message only highlights it,
 * and double-click or Enter opens it full-page. This script switches that
 * mode on for desktop-sized windows, and back off for narrow windows where
 * Elastic shows one pane at a time and needs the frame.
 *
 * @license GNU GPLv3+
 */

window.rcmail && rcmail.addEventListener('init', function() {
    if (rcmail.task != 'mail' || rcmail.env.action || !rcmail.env.elastic_preview_pane_off) {
        return;
    }

    var frame_name = rcmail.env.contentframe,
        // Must match the media query in skins/elastic/elastic_preview_pane_off.css
        // (Elastic's "small" breakpoint is 768px)
        mq = window.matchMedia ? window.matchMedia('(min-width: 769px)') : null;

    if (!frame_name) {
        return;
    }

    var apply = function() {
        var wide = !mq || mq.matches;

        if (wide) {
            if (rcmail.env.contentframe) {
                // Stop any preview that is loading or showing
                rcmail.show_contentframe(false);
                rcmail.env.contentframe = null;
            }
        }
        else {
            rcmail.env.contentframe = frame_name;
        }
    };

    apply();

    if (mq) {
        if (mq.addEventListener) {
            mq.addEventListener('change', apply);
        }
        else if (mq.addListener) { // older Safari
            mq.addListener(apply);
        }
    }
});
