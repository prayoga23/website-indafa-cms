<script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selector = @json($selector ?? '#editor');
    const folder = @json($folder ?? 'news');
    const editorEl = document.querySelector(selector);
    if (!editorEl) {
        return;
    }

    class KampusUploadAdapter {
        constructor(loader) {
            this.loader = loader;
        }

        upload() {
            return this.loader.file.then(async (rawFile) => {
                let file = rawFile;
                if (typeof window.compressImageFile === 'function') {
                    try {
                        file = await window.compressImageFile(rawFile);
                    } catch (e) {
                        file = rawFile;
                    }
                }

                const formData = new FormData();
                formData.append('upload', file);
                formData.append('folder', folder);

                const response = await fetch("{{ route('ckeditor.upload') }}", {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                });

                let result = null;
                try {
                    result = await response.json();
                } catch (e) {
                    result = null;
                }

                if (!response.ok || !result || !result.url) {
                    const errMsg = (result && result.error && (result.error.message || result.error))
                        || (result && result.message)
                        || 'Gagal mengupload gambar ke editor (status ' + response.status + ').';
                    throw errMsg;
                }

                return { default: result.url };
            });
        }

        abort() {}
    }

    function KampusUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
            return new KampusUploadAdapter(loader);
        };
    }

    const config = {
        extraPlugins: [KampusUploadAdapterPlugin]
    };

    @if(!empty($compactToolbar))
    config.toolbar = [
        'heading', '|',
        'bold', 'italic', 'link', '|',
        'bulletedList', 'numberedList', 'blockQuote', '|',
        'uploadImage', 'insertTable', '|',
        'undo', 'redo'
    ];
    @endif

    ClassicEditor
        .create(editorEl, config)
        .catch(error => {
            console.error(error);
        });
});
</script>
