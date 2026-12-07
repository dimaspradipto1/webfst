@php
    $shareUrl = urlencode(url()->current());
    $shareText = urlencode($title);
@endphp
<div class="inf-share">
    <span>Bagikan:</span>
    <a class="wa" href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
    <a class="fb" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" title="Facebook"><i class="bi bi-facebook"></i></a>
    <a class="x" href="https://twitter.com/intent/tweet?text={{ $shareText }}&url={{ $shareUrl }}" target="_blank" rel="noopener" title="X"><i class="bi bi-twitter-x"></i></a>
    <a class="tg" href="https://t.me/share/url?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank" rel="noopener" title="Telegram"><i class="bi bi-telegram"></i></a>
    <button type="button" class="cp" title="Salin tautan" data-copy-link><i class="bi bi-link-45deg"></i></button>
</div>

@once
@push('scripts')
<div class="inf-toast" id="infToast"><i class="bi bi-check-circle-fill"></i><span></span></div>
<script>
(function () {
    var toast = document.getElementById('infToast'), t;
    function show(msg) {
        toast.querySelector('span').textContent = msg;
        toast.classList.add('show'); clearTimeout(t);
        t = setTimeout(function () { toast.classList.remove('show'); }, 2200);
    }
    document.addEventListener('click', function (e) {
        var b = e.target.closest('[data-copy-link]'); if (!b) return;
        var url = window.location.href.split('#')[0];
        (navigator.clipboard ? navigator.clipboard.writeText(url) : Promise.reject())
            .then(function () { show('Tautan berhasil disalin'); })
            .catch(function () { window.prompt('Salin tautan berikut:', url); });
    });
})();
</script>
@endpush
@endonce
