@include('pages.laboratorium._style')
@push('styles')
<style>
    .sr-jenis { display: inline-flex; align-items: center; gap: 4px; font-size: 11.5px; font-weight: 700; }
    .sr-pri { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 4px; vertical-align: middle; }
    .sr-pri.tinggi { background: #d92d20; box-shadow: 0 0 0 3px rgba(217,45,32,.15); }
    .sr-pri.normal { background: #98a2b3; }
    .sr-pri.rendah { background: #d0d5dd; }
    .sr-sla { display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; color: #b42318; background: #fee4e2; }
    .sr-isi { white-space: pre-line; font-size: 15px; line-height: 1.7; color: #1f2937; background: #f9fafb; border: 1px solid #eaecf0; border-radius: 12px; padding: 14px 16px; }
    .sr-log { position: relative; padding-left: 26px; }
    .sr-log::before { content: ""; position: absolute; left: 9px; top: 6px; bottom: 6px; width: 2px; background: #eaecf0; }
    .sr-log > div { position: relative; padding-bottom: 12px; font-size: 13px; }
    .sr-log > div > i { position: absolute; left: -26px; top: 0; width: 20px; height: 20px; border-radius: 50%; display: grid; place-items: center; font-size: 10px; color: #fff; background: #9f1521; }
    .sr-log b { color: #1f2937; }
    .sr-stars { display: inline-flex; gap: 2px; color: #f5b301; }
    .sr-kpi { background: #fff; border: 1px solid #eaecf0; border-radius: 14px; padding: 16px 18px; height: 100%; }
    .sr-kpi b { display: block; font-size: 26px; font-weight: 800; color: #1f2937; line-height: 1.1; }
    .sr-kpi span { font-size: 12.5px; color: #667085; }
    .sr-kpi small { display: block; margin-top: 4px; font-size: 11.5px; color: #98a2b3; }
    .sr-kpi.ok b { color: #046B26; }
    .sr-kpi.warn b { color: #B54708; }
    .sr-bars { display: flex; align-items: flex-end; gap: 6px; height: 150px; padding-top: 18px; }
    .sr-bars > div { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; min-width: 0; }
    .sr-bars i { display: block; width: 100%; max-width: 38px; border-radius: 6px 6px 2px 2px; background: #9f1521; min-height: 2px; position: relative; }
    .sr-bars i em { position: absolute; top: -17px; left: 0; right: 0; text-align: center; font-style: normal; font-size: 11px; font-weight: 700; color: #344054; }
    .sr-bars small { margin-top: 5px; font-size: 10.5px; color: #667085; white-space: nowrap; }
    .sr-hbar { display: grid; grid-template-columns: minmax(120px, 210px) 1fr 40px; align-items: center; gap: 10px; font-size: 13px; padding: 4px 0; }
    .sr-hbar .lb-bar { height: 9px; }
    .sr-pj-now { background: #eff6ff; border: 1px solid #d1e9ff; border-radius: 12px; padding: 10px 14px; margin-bottom: 14px; }
    .sr-pj-now small { display: block; font-size: 11px; font-weight: 700; color: #1849A9; text-transform: uppercase; letter-spacing: .4px; }
    .sr-pj-now b { display: block; color: #1f2937; }
    .sr-pj-now span { display: block; font-size: 12.5px; color: #667085; }
    .sr-unit-edit { border: 1px dashed #d0d5dd; border-radius: 10px; padding: 8px 12px; font-size: 13px; }
    .sr-unit-edit summary { cursor: pointer; font-weight: 600; color: #475467; }
    .sr-top { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 12px; margin-bottom: 18px; }
    .sr-scope { display: flex; gap: 10px; align-items: flex-start; font-size: 13px; color: #475467; background: #fffbea; border: 1px solid #fde68a; border-radius: 12px; padding: 10px 14px; margin-bottom: 16px; }
    .sr-scope i { color: #9a7b00; margin-top: 1px; }

    /* KPI */
    .sr-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; margin-bottom: 18px; }
    .sr-k { display: flex; align-items: center; gap: 12px; background: #fff; border: 1.5px solid transparent; border-radius: 14px; padding: 14px 16px; box-shadow: 0 2px 10px rgba(16,24,40,.06); text-decoration: none; transition: border-color .15s, transform .15s, box-shadow .15s; }
    a.sr-k:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(16,24,40,.08); }
    .sr-k.on { border-color: #9f1521; }
    .sr-k > i { flex: none; width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center; font-size: 19px; color: var(--c); background: var(--b); }
    .sr-k b { display: block; font-size: 24px; line-height: 1.05; font-weight: 800; color: #1f2937; }
    .sr-k span { display: block; font-size: 13px; font-weight: 700; color: #344054; }
    .sr-k small { display: block; font-size: 11.5px; color: #98a2b3; }
    .sr-k.alert-k b { color: #b42318; }

    @media print {
        #header, #sidebar, .sr-noprint, .pagetitle nav, footer { display: none !important; }
        #main { margin: 0 !important; padding: 0 !important; }
        .card { box-shadow: none !important; border: 1px solid #ddd !important; break-inside: avoid; }
    }
</style>
@endpush
