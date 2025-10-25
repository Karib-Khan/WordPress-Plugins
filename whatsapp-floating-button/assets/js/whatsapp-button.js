(function($) {
    'use strict';

    $(document).ready(function() {
        const $button = $('#whatsappButton');
        if (!$button.length) return;

        const size = $button.data('size') || 60;
        const color = $button.data('color') || '#25d366';
        const hoverEffect = $button.data('hover') || 'scale';

        // Apply dynamic styles
        $button.css({
            'width': size + 'px',
            'height': size + 'px',
            'background-color': color,
            'font-size': (size * 0.47) + 'px'
        });

        // Apply position offsets if set
        if (wfbSettings.positionOffsetTop) {
            $button.css('top', wfbSettings.positionOffsetTop + 'px');
        }
        if (wfbSettings.positionOffsetBottom) {
            $button.css('bottom', wfbSettings.positionOffsetBottom + 'px');
        }
        if (wfbSettings.positionOffsetLeft) {
            $button.css('left', wfbSettings.positionOffsetLeft + 'px');
        }
        if (wfbSettings.positionOffsetRight) {
            $button.css('right', wfbSettings.positionOffsetRight + 'px');
        }

        // Apply hover effect
        $button.off('mouseenter mouseleave'); // Remove existing handlers

        if (hoverEffect === 'scale') {
            $button.hover(
                function() { $(this).css('transform', 'scale(1.1)'); },
                function() { $(this).css('transform', 'scale(1)'); }
            );
        } else if (hoverEffect === 'bounce') {
            $button.hover(
                function() { $(this).addClass('bounce-effect'); },
                function() { $(this).removeClass('bounce-effect'); }
            );
        } else if (hoverEffect === 'pulse') {
            $button.hover(
                function() { $(this).addClass('pulse-effect'); },
                function() { $(this).removeClass('pulse-effect'); }
            );
        }

        // Click handler
        $button.off('click').on('click', function(e) {
            e.preventDefault();
            const whatsappNumber = wfbSettings.whatsappNumber;
            const defaultMessage = wfbSettings.defaultMessage;
            const msg = encodeURIComponent(defaultMessage);
            window.open(`https://wa.me/${whatsappNumber}?text=${msg}`, '_blank');
        });

        // Add fade-in animation
        $button.css('animation', 'fadeIn 0.5s ease-in-out');
    });

})(jQuery);