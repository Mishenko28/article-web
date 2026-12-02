<script src="{{ asset('assets/libs/ckeditor5/build/ckeditor.js') }}"></script>
<script>
    window.articleEditors = window.articleEditors || {};

    document.querySelectorAll('.editor').forEach(function(element) {
        ClassicEditor
            .create(element, {
                toolbar: [
                    'heading', '|',
                    'bold', 'italic', 'underline', '|',
                    'bulletedList', 'numberedList', 'link', '|',
                    'fontFamily', 'fontColor', 'fontBackgroundColor', '|',
                    'undo', 'redo'
                ],
                fontFamily: {
                    supportAllValues: true
                },
                heading: {
                    options: [{
                            model: 'paragraph',
                            title: 'Paragraph',
                            class: 'ck-heading_paragraph'
                        },
                        {
                            model: 'heading1',
                            view: 'h1',
                            title: 'Heading 1',
                            class: 'ck-heading_heading1'
                        },
                        {
                            model: 'heading2',
                            view: 'h2',
                            title: 'Heading 2',
                            class: 'ck-heading_heading2'
                        },
                        {
                            model: 'heading3',
                            view: 'h3',
                            title: 'Heading 3',
                            class: 'ck-heading_heading3'
                        }
                    ]
                }
            })
            .then(function(editor) {
                if (element.id) {
                    window.articleEditors[element.id] = editor;
                }

                const form = element.closest('form');
                if (form && !form.dataset.ckeditorSyncAttached) {
                    form.dataset.ckeditorSyncAttached = 'true';
                    form.addEventListener('submit', function() {
                        Object.values(window.articleEditors).forEach(function(instance) {
                            instance.updateSourceElement();
                        });
                    });
                }
            })
            .catch(function(error) {
                console.error(error);
            });
    });
</script>
