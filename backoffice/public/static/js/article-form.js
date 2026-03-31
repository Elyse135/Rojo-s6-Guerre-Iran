const articleForm = document.querySelector('.admin-form');

if (window.tinymce && document.querySelector('#content')) {
    tinymce.init({
        selector: '#content',
        height: 520,
        menubar: 'file edit view insert format tools table help',
        plugins: 'anchor autolink charmap code fullscreen image insertdatetime link lists media preview table wordcount',
        toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media table | code fullscreen preview',
        browser_spellcheck: true,
        contextmenu: false,
        statusbar: false,
        branding: false,
        promotion: false,
        convert_urls: false,
        readonly: false
    });
}

if (articleForm) {
    articleForm.addEventListener('submit', function (event) {
        if (window.tinymce) {
            tinymce.triggerSave();

            const editor = tinymce.get('content');
            if (editor) {
                const contentText = editor.getContent({ format: 'text' }).trim();
                if (!contentText) {
                    event.preventDefault();
                    alert('Le contenu est requis.');
                    editor.focus();
                    return;
                }
            }
        }
    });
}
