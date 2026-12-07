@push('styles')
<style>
    .ia-head { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 16px; }
    .ia-stats { display: flex; flex-wrap: wrap; gap: 10px; flex: 1; }
    .ia-stat { display: flex; align-items: center; gap: 10px; background: #fff; border-radius: 12px; padding: 10px 16px; box-shadow: 0 2px 10px rgba(16,24,40,.06); min-width: 150px; }
    .ia-stat i { width: 36px; height: 36px; border-radius: 10px; display: grid; place-items: center; font-size: 17px; background: #fbeef0; color: #9f1521; }
    .ia-stat.y i { background: #fff8d6; color: #9a7b00; }
    .ia-stat.g i { background: #eef2f6; color: #475467; }
    .ia-stat b { display: block; font-size: 20px; line-height: 1.1; color: #1f2937; }
    .ia-stat span { font-size: 12px; color: #6b7280; }
    .ia-btn { background: #9f1521; color: #fff; font-weight: 700; border: 0; }
    .ia-btn:hover { background: #7a0f19; color: #fff; }
    .ia-btn-ghost { border: 1px solid #9f1521; color: #9f1521; background: #fff; font-weight: 600; }
    .ia-btn-ghost:hover { background: #9f1521; color: #fff; }
    .ia-card { border: 0; border-radius: 14px; box-shadow: 0 2px 10px rgba(16,24,40,.06); overflow: hidden; }
    .ia-card > .card-body { padding: 20px 22px; }
    .ia-filter { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 14px 18px; border-bottom: 1px solid #f0f1f3; background: #fcfcfd; }
    .ia-tabs { display: flex; flex-wrap: wrap; gap: 4px; background: #f2f4f7; padding: 4px; border-radius: 10px; }
    .ia-tabs a { padding: 6px 12px; border-radius: 8px; font-size: 13px; font-weight: 600; color: #475467; text-decoration: none; }
    .ia-tabs a.active { background: #fff; color: #9f1521; box-shadow: 0 1px 3px rgba(16,24,40,.12); }
    .ia-table thead th { background: #f9fafb; font-size: 12.5px; color: #6b7280; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; border-bottom-width: 1px; }
    .ia-table td { vertical-align: middle; }
    .ia-title { font-weight: 700; color: #1f2937; text-decoration: none; }
    .ia-title:hover { color: #9f1521; }
    .ia-meta { font-size: 12.5px; color: #6b7280; }
    .ia-badge { display: inline-flex; align-items: center; gap: 4px; font-size: 11.5px; font-weight: 700; padding: 3px 9px; border-radius: 999px; }
    .ia-badge.kat { background: #fbeef0; color: #9f1521; }
    .ia-badge.pin { background: #FED802; color: #3b0a0f; }
    .ia-badge.on { background: #dcfce7; color: #166534; }
    .ia-badge.draft { background: #eef2f6; color: #475467; }
    .ia-badge.off { background: #fde2e4; color: #9f1521; }
    .ia-badge.wait { background: #e0ecff; color: #1d4ed8; }
    .ia-badge.live { background: #dcfce7; color: #166534; }
    .ia-badge.live::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: #16a34a; animation: iaPulse 1.4s infinite; }
    @keyframes iaPulse { 50% { opacity: .3; } }
    .ia-date { flex: none; width: 54px; text-align: center; border-radius: 10px; overflow: hidden; border: 1px solid #f1d6da; }
    .ia-date small { display: block; background: #9f1521; color: #fff; font-size: 10.5px; font-weight: 700; text-transform: uppercase; padding: 2px 0; }
    .ia-date b { display: block; font-size: 19px; color: #1f2937; padding: 3px 0; }
    .ia-actions { display: flex; gap: 5px; justify-content: center; }
    .ia-actions .btn { width: 32px; height: 32px; display: grid; place-items: center; padding: 0; }
    .ia-empty { text-align: center; padding: 42px 16px; color: #6b7280; }
    .ia-empty i { font-size: 40px; color: #d0a5ab; display: block; margin-bottom: 8px; }

    /* form */
    .ia-sec { display: flex; align-items: center; gap: 6px; font-size: 15.5px; font-weight: 800; color: #9f1521; margin: 0 0 16px; padding: 2px 0 2px 12px; border-left: 4px solid #FED802; }
    .ia-help { font-size: 12.5px; color: #6b7280; margin-top: 4px; }
    .ia-count { float: right; font-size: 12px; color: #98a2b3; font-weight: 500; }
    .ia-count.over { color: #dc2626; }
    .ia-seg { display: grid; grid-template-columns: repeat(auto-fit, minmax(90px, 1fr)); gap: 6px; }
    .ia-seg.ia-seg-wrap { display: flex; flex-wrap: wrap; }
    .ia-seg.ia-seg-wrap label { white-space: nowrap; padding: 8px 14px; }
    .ia-seg input { display: none; }
    .ia-seg label { display: flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 10px; border: 1.5px solid #e4e7ec; border-radius: 10px; font-size: 13.5px; font-weight: 600; color: #475467; cursor: pointer; transition: all .15s; margin: 0; }
    .ia-seg input:checked + label { border-color: #9f1521; background: #fbeef0; color: #9f1521; }
    .ia-sticky { position: sticky; top: 80px; }
    .ia-actions-bar { display: flex; gap: 8px; flex-wrap: wrap; }
    .ia-preview { border: 1px dashed #e3c6ca; border-radius: 12px; padding: 14px; background: #fdf7f8; }
    .ia-preview-label { font-size: 11px; font-weight: 700; color: #9f1521; text-transform: uppercase; letter-spacing: .6px; margin-bottom: 8px; }
    .ia-poster { width: 100%; aspect-ratio: 4 / 5; border-radius: 12px; overflow: hidden; border: 2px dashed #e3c6ca; background: #fdf7f8; display: grid; place-items: center; color: #b07a82; text-align: center; font-size: 13px; }
    .ia-poster img { width: 100%; height: 100%; object-fit: cover; }
</style>
@endpush
