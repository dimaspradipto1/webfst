@include('pages.informasi._style')
@push('styles')
<style>
    .lb-ic { flex: none; width: 46px; height: 46px; border-radius: 12px; display: grid; place-items: center; font-size: 21px; color: #fff; background: linear-gradient(145deg, #9f1521, #6b0f17); box-shadow: 0 6px 14px rgba(159,21,33,.25); }
    .lb-ic.sm { width: 36px; height: 36px; font-size: 16px; border-radius: 10px; }
    .lb-head { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; margin-bottom: 16px; }
    .lb-head h2 { font-size: 20px; font-weight: 800; margin: 0; color: #1f2937; }
    .lb-head small { color: #667085; }
    .lb-tabs { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 18px; border-bottom: 1px solid #eaecf0; }
    .lb-tabs a { padding: 10px 14px; font-weight: 700; font-size: 14px; color: #667085; border-bottom: 3px solid transparent; margin-bottom: -1px; text-decoration: none; }
    .lb-tabs a:hover { color: #9f1521; }
    .lb-tabs a.active { color: #9f1521; border-bottom-color: #9f1521; }
    .lb-tabs .ms-auto { margin-left: auto; }
    .lb-st { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
    .lb-bar { height: 7px; border-radius: 99px; background: #f2f4f7; overflow: hidden; display: flex; }
    .lb-bar i { display: block; height: 100%; }
    .lb-switch { min-width: 220px; }
    .lb-form label { font-weight: 600; font-size: 13.5px; }
</style>
@endpush
