<style>
    :root {
        --app-surface-1: hsl(255, 3%, 18%);
        --app-surface-2: hsl(255, 4%, 16%);
        --app-surface-3: hsl(240, 4%, 24%);
        --app-text-1: hsl(0, 0%, 98%);
        --app-text-2: hsl(0, 0%, 78%);
        --app-focus-hsl: 208, 90%, 62%;
        --app-brand: hsl(168, 76%, 42%);
        --app-brand-hover: hsl(168, 76%, 38%);
        --app-brand-contrast: hsl(0, 0%, 100%);
        --app-selected: hsl(208, 40%, 20%);
        --app-selected-hover: hsl(208, 42%, 24%);

        --ck-color-base-background: var(--app-surface-1);
        --ck-color-base-foreground: var(--app-surface-2);
        --ck-color-base-border: var(--app-surface-3);
        --ck-color-base-border-light: var(--app-surface-3);
        --ck-color-base-text: var(--app-text-1);
        --ck-color-base-hover: var(--app-surface-2);
        --ck-color-base-hover-strong: var(--app-surface-3);
        --ck-color-base-selected: var(--app-selected);
        --ck-color-base-selected-hover: var(--app-selected-hover);
        --ck-color-base-action: var(--app-brand);
        --ck-color-base-action-hover: var(--app-brand-hover);
        --ck-color-base-action-muted: var(--app-selected);
        --ck-color-base-action-disabled: hsl(168, 30%, 30%);
        --ck-color-base-error: hsl(10, 90%, 62%);
        --ck-color-base-error-shadow: hsla(10, 90%, 62%, .3);
        --ck-color-base-focus: hsl(var(--app-focus-hsl));
        --ck-color-base-focus-shadow: hsla(var(--app-focus-hsl), .4);

        --ck-color-surface-inverse: hsl(252, 7%, 14%);
        --ck-color-text-inverse: var(--app-brand-contrast);

        --ck-color-text-secondary: hsl(0, 0%, 86%);
        --ck-color-text-disabled: var(--app-text-2);

        --ck-color-text-accent: hsl(205, 100%, 74%);

        --ck-color-interactive-active-surface: hsl(255, 4%, 14%);

        --ck-color-text-placeholder: var(--app-text-2);
        --ck-color-surface-skeleton: var(--app-surface-2);
        --ck-color-surface-skeleton-highlight: var(--app-surface-3);
        --ck-color-interactive-disabled-surface: hsl(255, 4%, 21%);
        --ck-color-interactive-focus-border-coordinates: var(--app-focus-hsl);

        --ck-dialog-shadow: 0 10px 24px 2px hsla(0, 0%, 0%, .35);
        --ck-widget-hover-border-color: hsl(43, 100%, 68%);

        --ck-color-link-default: hsl(190, 100%, 75%);

        --ck-color-button-default-hover-background: var(--app-surface-2);
        --ck-color-button-on-background: var(--app-surface-2);
        --ck-color-button-on-hover-background: var(--app-surface-3);
        --ck-color-button-default-active-background: var(--app-surface-3);
        --ck-color-split-button-hover-background: var(--app-surface-2);
    }

    :root {
        --ck-content-font-color: var(--app-text-1);

        --ck-content-image-caption-background-color: var(--app-surface-2);
        --ck-content-image-caption-text-color: var(--app-text-2);

        --ck-content-block-quote-border-color: var(--app-surface-3);

        --ck-content-code-block-background: var(--app-surface-2);
        --ck-content-code-block-text-color: hsl(0, 0%, 91%);
        --ck-content-code-block-border-color: var(--app-surface-3);

        --ck-content-table-border-color: var(--app-surface-3);
        --ck-content-table-cell-border-color: var(--app-surface-3);
        --ck-content-table-header-background: var(--app-surface-2);

    }

    .ck.ck-editor__editable a {
        color: hsl(210, 100%, 63%);
    }
</style>
<script src="{{ asset('assets/libs/ckeditor5/build/ckeditor.js') }}"></script>
<script>
    const editors = document.querySelectorAll('.editor');

    editors.forEach(editor => {
        ClassicEditor
            .create(editor, {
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
                        },
                        {
                            model: 'heading4',
                            view: 'h4',
                            title: 'Heading 4',
                            class: 'ck-heading_heading4'
                        },
                        {
                            model: 'heading5',
                            view: 'h5',
                            title: 'Heading 5',
                            class: 'ck-heading_heading5'
                        },
                        {
                            model: 'heading6',
                            view: 'h6',
                            title: 'Heading 6',
                            class: 'ck-heading_heading6'
                        }
                    ]
                }
            })
            .catch(error => console.error(error));
    });
</script>
