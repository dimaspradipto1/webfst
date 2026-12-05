{{--
  Galeri multi foto (drag & drop) untuk form admin.
  Param: $images (koleksi model foto dengan ->id, ->url, ->caption)
  Field terkirim: images[], new_captions[], captions[id], image_order[], delete_images[]
  Event: document 'gallery:cover' { detail: { src } } saat foto sampul berubah.
--}}
@php $images = $images ?? collect(); @endphp

<div class="gallery-uploader" id="galleryUploader">
    <div class="d-flex justify-content-between align-items-start mb-2">
        <small class="text-muted">Foto pertama menjadi sampul. JPG, PNG, WebP — maks 5 MB per foto, 20 foto per simpan.</small>
        <span class="badge bg-light text-dark border" data-gu-count>{{ $images->count() }} foto</span>
    </div>

    @if($images->count())
        <p class="small fw-semibold mb-2"><i class="bi bi-arrows-move me-1"></i> Foto tersimpan — seret untuk mengubah urutan, klik <i class="bi bi-trash3-fill text-danger"></i> untuk menandai hapus:</p>
        <div class="sg-grid mb-4" data-gu-existing>
            @foreach($images as $img)
                <div class="sg-item" draggable="true" data-id="{{ $img->id }}">
                    <input type="hidden" name="image_order[]" value="{{ $img->id }}">
                    <div class="sg-thumb">
                        <img src="{{ $img->url }}" alt="">
                        <span class="sg-cover">Sampul</span>
                        <label class="sg-del" title="Tandai untuk dihapus">
                            <input type="checkbox" name="delete_images[]" value="{{ $img->id }}">
                            <i class="bi bi-trash3-fill"></i>
                        </label>
                    </div>
                    <input type="text" name="captions[{{ $img->id }}]" class="form-control form-control-sm mt-1" maxlength="200"
                           value="{{ old('captions.'.$img->id, $img->caption) }}" placeholder="Keterangan foto (opsional)">
                </div>
            @endforeach
        </div>
    @endif

    <label class="sg-drop" data-gu-drop>
        <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple hidden data-gu-input>
        <i class="bi bi-cloud-arrow-up"></i>
        <strong>Seret & lepas foto di sini</strong>
        <span>atau klik untuk memilih beberapa foto sekaligus</span>
    </label>
    <div class="sg-grid mt-3" data-gu-new></div>
</div>

@once
@push('styles')
<style>
    .sg-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; }
    .sg-item { cursor: grab; }
    .sg-item.dragging { opacity: .4; }
    .sg-thumb { position: relative; aspect-ratio: 4/3; border-radius: 10px; overflow: hidden; background: #f1f3f5; border: 1px solid #e9ecef; }
    .sg-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .sg-cover { display: none; position: absolute; left: 6px; top: 6px; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 20px; background: var(--admin-primary, #9f1521); color: #fff; }
    [data-gu-existing] .sg-item:first-child .sg-cover { display: inline-block; }
    .sg-del, .sg-remove { position: absolute; right: 6px; top: 6px; width: 30px; height: 30px; border-radius: 8px; border: 0; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,.92); color: #dc3545; cursor: pointer; margin: 0; box-shadow: 0 2px 6px rgba(0,0,0,.15); }
    .sg-del input { display: none; }
    .sg-item:has(.sg-del input:checked) .sg-thumb { outline: 3px solid #dc3545; }
    .sg-item:has(.sg-del input:checked) .sg-thumb img { filter: grayscale(1) opacity(.45); }
    .sg-item:has(.sg-del input:checked) .sg-del { background: #dc3545; color: #fff; }
    .sg-new { position: absolute; left: 6px; bottom: 6px; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 20px; background: #198754; color: #fff; }
    .sg-drop { display: flex; flex-direction: column; align-items: center; gap: 2px; padding: 28px 16px; border: 2px dashed #ced4da; border-radius: 14px; background: #fafbfc; text-align: center; cursor: pointer; transition: all .2s; margin: 0; }
    .sg-drop i { font-size: 34px; color: var(--admin-primary, #9f1521); }
    .sg-drop span { font-size: 13px; color: #6c757d; }
    .sg-drop.is-over { border-color: var(--admin-primary, #9f1521); background: #fdf4f5; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.gallery-uploader').forEach(function (root) {
        var grid = root.querySelector('[data-gu-existing]');
        var input = root.querySelector('[data-gu-input]');
        var drop = root.querySelector('[data-gu-drop]');
        var newGrid = root.querySelector('[data-gu-new]');
        var counter = root.querySelector('[data-gu-count]');
        var dt = new DataTransfer();
        var captions = [];

        function emitCover() {
            var first = grid && grid.querySelector('.sg-item img');
            var firstNew = newGrid.querySelector('img');
            var src = first ? first.src : (firstNew ? firstNew.src : '');
            document.dispatchEvent(new CustomEvent('gallery:cover', { detail: { src: src } }));
        }

        // Urutkan foto lama
        if (grid) {
            var dragged = null;
            grid.addEventListener('dragstart', function (e) {
                dragged = e.target.closest('.sg-item');
                if (dragged) dragged.classList.add('dragging');
            });
            grid.addEventListener('dragend', function () {
                if (dragged) dragged.classList.remove('dragging');
                dragged = null;
                emitCover();
            });
            grid.addEventListener('dragover', function (e) {
                e.preventDefault();
                var over = e.target.closest('.sg-item');
                if (!dragged || !over || over === dragged) return;
                var r = over.getBoundingClientRect();
                grid.insertBefore(dragged, (e.clientX - r.left) > r.width / 2 ? over.nextSibling : over);
            });
        }

        // Foto baru
        function render() {
            newGrid.innerHTML = '';
            Array.prototype.forEach.call(dt.files, function (file, i) {
                var item = document.createElement('div');
                item.className = 'sg-item';
                item.innerHTML = '<div class="sg-thumb"><img alt=""><span class="sg-new">Baru</span>' +
                    '<button type="button" class="sg-remove" title="Batal upload"><i class="bi bi-x-lg"></i></button></div>' +
                    '<input type="text" name="new_captions[]" class="form-control form-control-sm mt-1" maxlength="200" placeholder="Keterangan foto (opsional)">';
                item.querySelector('img').src = URL.createObjectURL(file);
                var cap = item.querySelector('input');
                cap.value = captions[i] || '';
                cap.addEventListener('input', function () { captions[i] = this.value; });
                item.querySelector('.sg-remove').addEventListener('click', function () {
                    var next = new DataTransfer();
                    Array.prototype.forEach.call(dt.files, function (f, k) { if (k !== i) next.items.add(f); });
                    captions.splice(i, 1);
                    dt = next;
                    sync();
                });
                newGrid.appendChild(item);
            });
            var total = (grid ? grid.querySelectorAll('.sg-item').length : 0) + dt.files.length;
            counter.textContent = total + ' foto' + (dt.files.length ? ' (' + dt.files.length + ' baru)' : '');
            emitCover();
        }
        function sync() { input.files = dt.files; render(); }
        function addFiles(list) {
            Array.prototype.forEach.call(list, function (f) {
                if (!/^image\/(jpeg|png|webp)$/.test(f.type)) return;
                if (f.size > 5 * 1024 * 1024) { alert('"' + f.name + '" lebih dari 5 MB dan dilewati.'); return; }
                if (dt.files.length >= 20) return;
                dt.items.add(f);
            });
            sync();
        }
        input.addEventListener('change', function () {
            var picked = Array.prototype.slice.call(this.files);
            this.files = dt.files;
            addFiles(picked);
        });
        ['dragenter', 'dragover'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('is-over'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('is-over'); });
        });
        drop.addEventListener('drop', function (e) { addFiles(e.dataTransfer.files); });
    });
});
</script>
@endpush
@endonce
