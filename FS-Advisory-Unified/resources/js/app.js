import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // Wrap Summernote tables in a horizontally scrollable container on mobile
    document
        .querySelectorAll('.rich-text-content table, .insight-rich-content table, .service-rich-content table')
        .forEach((table) => {
            if (table.parentElement && table.parentElement.classList.contains('rich-table-wrap')) {
                return;
            }
            const wrapper = document.createElement('div');
            wrapper.className = 'rich-table-wrap';
            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);
        });
});
