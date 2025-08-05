document.addEventListener('DOMContentLoaded', function () {
    // Only run in the block editor
    if (!document.body.classList.contains('block-editor-page')) return;

    function wrapTableHeaders() {
        // For each table with your custom style
        document.querySelectorAll('.wp-block-table.is-style-primary-header table thead tr:first-child th').forEach(function (th) {
            // Find the main content element (usually a div or span)
            let contentElem = th.firstElementChild;
            // If not already wrapped and there is content
            if (contentElem && !contentElem.classList.contains('vertical-header')) {
                // Wrap the content in a span.vertical-header
                let wrapper = document.createElement('span');
                wrapper.className = 'vertical-header';
                // Move all child nodes of contentElem into the wrapper
                while (contentElem.firstChild) {
                    wrapper.appendChild(contentElem.firstChild);
                }
                contentElem.appendChild(wrapper);
                // Optionally, add the class to contentElem as well for CSS targeting
                // contentElem.classList.add('vertical-header');
            }
        });
    }

    // Run once on load
    wrapTableHeaders();

    // Re-run whenever the editor updates (e.g., after editing the table)
    if (window.wp && wp.data && wp.data.subscribe) {
        wp.data.subscribe(wrapTableHeaders);
    }
});
