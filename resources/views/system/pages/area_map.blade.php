@include('system.pages.staff_header')
{{--<style>--}}
{{--    /*#map { height: calc(100vh - 120px); }*/--}}
{{--    /*.legend { background:#fff; padding:6px 10px; border-radius:6px; line-height:1.4; }*/--}}
{{--    /*.legend i { width:14px; height:14px; float:left; margin-right:6px; opacity:.85; }*/--}}
{{--</style>--}}
{{--<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>--}}

{{--<style>--}}
{{--    #map { height: 80vh; width: 100%; }--}}
{{--    .plot-popup { font-size: 14px; line-height: 1.3; }--}}
{{--    .plot-badge { display:inline-block; padding:2px 6px; border-radius:4px; background:#eee; }--}}
{{--</style>--}}
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
{{--            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">--}}
{{--                <div class="breadcrumb-title pe-3">Plot Area</div>--}}
{{--                <div class="ps-3">--}}
{{--                    <nav aria-label="breadcrumb">--}}
{{--                        <ol class="breadcrumb mb-0 p-0">--}}
{{--                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>--}}
{{--                            </li>--}}
{{--                            <li class="breadcrumb-item active" aria-current="page"> Area Map </li>--}}
{{--                        </ol>--}}
{{--                    </nav>--}}
{{--                </div>--}}
{{--            </div>--}}
            <!--end breadcrumb-->

            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                        <h6 class="m-0"> Click on any plot to start booking</h6>
                        <select name="area" id="area_id">
                            <option value="" disabled>-- select area --</option>
                            @foreach($areas as $data)
                                <option {{ $data->id === $areaId ? 'selected':'' }} value="{{ @$data->id }}">{{ @$data->name.' ('.@$data->address.')' }}</option>
                            @endforeach
                        </select>
                        <select id="landUseFilter">
                            <option value="">All land uses</option>
                            @if($landUses->count())
                                @foreach($landUses as $use)
                                    <option value="{{ $use->use_code }}">{{ $use->land_use }}</option>
                                @endforeach
                            @endif
                        </select>
                        <div>
                            <select id="statusFilter" style="width:180px;display:inline-block;">
                                <option value="">All statuses</option>
                                <option value="available">Available</option>
                                <option value="booked">Booked</option>
                                <option value="reserved">Reserved</option>
                                <option value="agreement">On Agreement</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body" style="height: 160vh">
                    <!-- Map container -->
                    <div id="map" style="height:150vh;z-index: 1"></div>
                </div>
            </div>
            <!--end page-content-wrapper-->
        </div>

        <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog  modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Terms of Service</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-2">
                            <strong>Effective:</strong> Sep 27, 2025 • <strong>Version:</strong> 1
                        </p>

                        <h6>1. Overview</h6>
                        <p>These Terms govern your use of our plot booking and installment payment services. By booking a plot, paying the application fee, or using our portal, you agree to these Terms.</p>

                        <h6>2. Booking & Application Fee</h6>
                        <ul>
                            <li>Booking holds a plot temporarily once the <strong>application fee</strong> is paid and verified.</li>
                            <li>Approval is subject to verification and may be <strong>rejected</strong> with reasons.</li>
                            <li>Application fee may be <strong>non-refundable</strong> except where required by law or our policy.</li>
                        </ul>

                        <h6>3. Price & Installments</h6>
                        <ul>
                            <li>Total price is calculated as <code>price_per_sqm × plot_size_sqm</code> from our current price structure.</li>
                            <li>Standard plan: <strong>12 monthly installments</strong> starting from the application fee approval date.</li>
                            <li>Early or lump-sum payments are allowed; any excess may be recorded as <strong>credit</strong> for your booking.</li>
                        </ul>

                        <h6>4. Payment Allocation</h6>
                        <ul>
                            <li>Payments are applied to the <strong>oldest unpaid</strong> installment(s) first.</li>
                            <li>Overpayments may be held as booking credit and are <strong>not auto-consumed</strong> unless you make a new payment request.</li>
                        </ul>

                        <h6>5. Defaults & Remedies</h6>
                        <ul>
                            <li>Late or missed installments may incur penalties or lead to booking cancellation as per policy.</li>
                            <li>We may send reminders by email/SMS for due or overdue installments.</li>
                        </ul>

                        <h6>6. Refunds</h6>
                        <p>Refunds (if any) follow our posted refund policy and applicable law. Bank/M-Pesa fees may be non-refundable.</p>

                        <h6>7. Communications</h6>
                        <ul>
                            <li>You consent to receive service emails (receipts, approvals, reminders). Marketing emails include an <strong>unsubscribe</strong> option.</li>
                        </ul>

                        <h6>8. Data & Privacy</h6>
                        <p>We collect and process your data to operate the service. See our Privacy Policy for details.</p>

                        <h6>9. Disclaimers & Liability</h6>
                        <p>Service is provided “as is”. To the extent permitted by law, our liability is limited to amounts you paid to us for the service at issue.</p>

                        <h6>10. Changes</h6>
                        <p>We may update these Terms. Continued use after the effective date constitutes acceptance of the new version.</p>

                        <h6>11. Contact</h6>
                        <p>Questions? Email <a href="mailto:info@amanitown.co.tz">info@amanitown.co.tz</a>.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        @section('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
                /* --- Base layers --- */
                const streets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors', maxNativeZoom: 19, maxZoom: 22
                });
                const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    attribution: 'Tiles © Esri — Source: Esri', maxNativeZoom: 19, maxZoom: 22
                });
                const topo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenTopoMap, © OSM contributors', maxNativeZoom: 17, maxZoom: 22
                });

                /* --- USE_CODE_TABLE, STATUS_STYLES, helpers --- */
                const USE_CODE_TABLE = {
                    1000: { name: 'Low Density Residential', color: '#ffffb3' },
                    1001: { name: 'Medium Density Residential', color: '#ffff00' },
                    1002: { name: 'High Density Residential', color: '#e6b800' },
                    1003: { name: 'Commercial', color: '#0000ff' },
                    1004: { name: 'Commercial Residential', color: '#66b2ff' },
                    1005: { name: 'Housing Estate', color: '#ffff99' },
                    1006: { name: 'Industry', color: '#9966cc' },
                    1007: { name: 'Open Space', color: '#00ff00' },
                    1008: { name: 'Petrol Station', color: '#000099' },
                    1009: { name: 'Institution', color: '#ff0000' },
                    1010: { name: 'Market', color: '#3366cc' },
                    1011: { name: 'Cemetery Site', color: '#669999' },
                    1012: { name: 'Service Industry', color: '#cc66cc' },
                };
                const FALLBACK_COLOR = '#aaaaaa';

                const STATUS_STYLES = {
                    available: { color: '#27ae60' },
                    booked:    { color: '#c0392b' },
                    reserved:  { color: '#1034a0' },
                    agreement: { color: '#e5c44a' },
                    other:     { color: '#666666' }
                };

                function fillForUseCode(code) {
                    const row = USE_CODE_TABLE[Number(code)];
                    return row ? row.color : FALLBACK_COLOR;
                }

                /* --- Map init --- */
                const map = L.map('map', {
                    center: [-6.4946, 38.8006],
                    zoom: 15.5,
                    minZoom: 3,
                    maxZoom: 22,
                    layers: [streets]
                });

                L.control.layers({
                    'Street View': streets,
                    'Satellite View': satellite,
                    'Topo Map': topo
                }).addTo(map);

                // --- Static Legend ---
                const legend = L.control({ position: 'bottomleft' });
                legend.onAdd = function() {
                    const div = L.DomUtil.create('div', 'legend');
                    div.innerHTML = `<div class="legend-title fw-semibold">LAND USE LEGEND</div>` +
                        Object.entries(USE_CODE_TABLE).map(([code, row]) => `
                            <div class="legend-row">
                              <i style="background:${row.color}; border-color:${row.color}"></i>
                              <span><strong>${row.name}</strong></span>
                            </div>
                            `).join('')+`
                            <div class="legend-row">
                                <i style="background:#000000; border-color:#000000; color: #FFFFFF">---</i>
                                <span><strong>Road</strong></span>
                            </div>`;
                    L.DomEvent.disableClickPropagation(div);
                    return div;
                };
                legend.addTo(map);

                /* --- Price config --- */
                //const PRICE_PER_SQM   = Number({/{ @$priceStructure->price_per_sqm ?? 0 }});
                const APPLICATION_FEE = Number({{ @$applicationFee->amount ?? 0 }});

                /* --- state --- */
                let plotsLayer = null;
                let dbLayers = []; // keep DB layers added to map so we can control z-order
                let currentAbort;
                let didCenterOnce = false;

                /* --- helper that draws a DB layer with enforced style rules --- */
                function drawDbLayer(layerObj) {
                    // layerObj: { id, name, layer_type, geojson, style, interactive, z_index }
                    const geojson = layerObj.geojson || { type: 'FeatureCollection', features: [] };
                    // start with DB-provided style if any
                    const styleSpec = layerObj.style || {};

                    // enforce special colors & non-interactive behaviour
                    let layerStyleFunc = function(feature) {
                        // per-feature style - allow DB style to give overrides
                        const base = {};
                        // If layer_type is 'road', we want black fill (and black stroke)
                        if (layerObj.layer_type === 'road') {
                            base.fillColor = styleSpec.fill || '#000000';
                            base.fillOpacity = styleSpec.fillOpacity !== undefined ? styleSpec.fillOpacity : 1;
                            base.color = styleSpec.color || base.fillColor;
                            base.weight = styleSpec.weight !== undefined ? styleSpec.weight : 1;
                        }
                        // If centerline, white stroke, no fill
                        else if (layerObj.layer_type === 'centerline') {
                            base.color = styleSpec.color || '#FFFFFF';
                            base.weight = styleSpec.weight !== undefined ? styleSpec.weight : 3;
                            base.fillOpacity = 0;
                            if (styleSpec.dashArray) base.dashArray = styleSpec.dashArray;
                        } else {
                            // generic: honor DB style keys (color, fill, weight, fillOpacity)
                            if (styleSpec.color) base.color = styleSpec.color;
                            if (styleSpec.fill) base.fillColor = styleSpec.fill;
                            if (styleSpec.fillOpacity !== undefined) base.fillOpacity = styleSpec.fillOpacity;
                            if (styleSpec.weight !== undefined) base.weight = styleSpec.weight;
                            if (styleSpec.dashArray) base.dashArray = styleSpec.dashArray;
                        }
                        // ensure sensible defaults
                        if (!('weight' in base)) base.weight = 1;
                        if (!('fillOpacity' in base)) base.fillOpacity = 0.5;
                        if (!('color' in base) && ('fillColor' in base)) base.color = base.fillColor;
                        return base;
                    };

                    const interactiveFlag = !!layerObj.interactive && layerObj.layer_type !== 'road' && layerObj.layer_type !== 'centerline' ? true : false;

                    const ll = L.geoJSON(geojson, {
                        style: layerStyleFunc,
                        onEachFeature: function(feature, layer) {
                            // remove interactions for non-interactive layers (roads & centerlines)
                            if (!interactiveFlag) {
                                layer.options.interactive = false;
                                // remove any bound popups / events
                                try { layer.off(); } catch(e) {}
                            } else {
                                // optionally bind popups if interactiveFlag true (not used in your case)
                                // layer.bindPopup(layerObj.name || '');
                            }
                        }
                    }).addTo(map);

                    // z-order: lower z_index should be under higher ones; we will manage bringToBack later
                    dbLayers.push({ leafletLayer: ll, z: (layerObj.z_index || 0) });
                }

                /* --- fetch DB layers for current area and draw them in z_order --- */
                function loadDbLayersForArea(areaId) {
                    if (!areaId) return Promise.resolve();
                    return fetch(`/layers/area/${encodeURIComponent(areaId)}`)
                        .then(r => r.json())
                        .then(json => {
                            if (!json || !json.ok) {
                                console.warn('Failed to load DB layers', json);
                                return;
                            }
                            const layers = json.layers || [];
                            // draw in ascending z (lowest first)
                            layers.sort((a,b) => (a.z_index||0) - (b.z_index||0));
                            layers.forEach(l => drawDbLayer(l));

                            // ensure z ordering: bring lowest to back so plots will be on top later
                            try {
                                // sort stored dbLayers by z ascending then bringToBack in that order
                                dbLayers.sort((a,b) => a.z - b.z);
                                dbLayers.forEach(obj => {
                                    try { obj.leafletLayer.bringToBack(); } catch(e){}
                                });
                            } catch(e){ console.warn('z-order arrange failed', e); }
                        })
                        .catch(err => {
                            console.error('Error loading DB layers', err);
                        });
                }

                /* --- helper to build plots URL --- */
                function buildUrl() {
                    const status  = document.getElementById('statusFilter').value || '';
                    const landUse = document.getElementById('landUseFilter')?.value || '';
                    const areaId  = document.getElementById('area_id').value;
                    if (!areaId) { alert('Please select Plot Area'); throw new Error('Missing area'); }

                    const url = new URL(`{{ route('plots.geojson') }}`, window.location.origin);
                    url.searchParams.set('area', areaId);
                    if (status)  url.searchParams.set('status', status);
                    if (landUse) url.searchParams.set('land_use', landUse);
                    return url.toString();
                }

                /* --- main loader: load DB layers first, then plots --- */
                function loadPlots() {
                    let url;
                    try { url = buildUrl(); } catch { return; }

                    const areaId = document.getElementById('area_id').value;
                    if (!areaId) { return; }

                    // abort any previous fetches
                    if (currentAbort) currentAbort.abort();
                    currentAbort = new AbortController();

                    // remove previous DB layers & plots
                    dbLayers.forEach(obj => {
                        try { map.removeLayer(obj.leafletLayer); } catch(e) {}
                    });
                    dbLayers = [];
                    if (plotsLayer) {
                        try { map.removeLayer(plotsLayer); } catch(e) {}
                        plotsLayer = null;
                    }

                    // 1) load DB layers for this area (roads + centerlines)
                    loadDbLayersForArea(areaId).finally(() => {
                        // 2) after DB layers attempted/added, load plots (clickable) last
                        fetch(url, { signal: currentAbort.signal })
                            .then(r => r.json())
                            .then(geojson => {
                                // Draw plots layer on top
                                plotsLayer = L.geoJSON(geojson, {
                                    style: f => {
                                        const p = f.properties || {};
                                        //const stroke = (STATUS_STYLES[p.status]?.color) || STATUS_STYLES.other.color;
                                        const stroke = '#4b4949';
                                        const fill   = fillForUseCode(p.use_code);
                                        return { color: stroke, weight: 1.5, fillColor: fill, fillOpacity: 1 };
                                    },
                                    onEachFeature: (feature, layer) => {
                                        const p = feature.properties || {};
                                        const areaStr = (p.size_sqm != null)
                                            ? Number(p.size_sqm).toLocaleString(undefined, { maximumFractionDigits: 2 }) + ' sqm'
                                            : '—';
                                        const price = p.price;
                                        const firstInstallment = p.initial_amount;
                                        const html = `
                                                    <div class="plot-popup">
                                                        <div><strong>${p.plot_code || '—'}</strong></div>
                                                        <div>Plot No: <span class="plot-badge">${p.plot_no || '—'}</span></div>
                                                        <div>Use: ${p.land_use || '—'}</div>
                                                        <div>Area: ${areaStr}</div>
                                                        ${p.status === 'available' && p.for_sale ? `
                                                        <div>Price: ${price != null ? formatMoney(price) : '—'} TZS</div>
                                                        <div>Application Fee: ${formatMoney(APPLICATION_FEE)} TZS</div>
                                                        <div>First Installment: ${firstInstallment != null ? formatMoney(firstInstallment) : '—'} TZS</div>` : ''}
                                                        <div>Status: <span class="plot-badge text-uppercase">${p.status || '—'}</span></div>
                                                        ${p.status === 'available' && p.for_sale ? `
                                                          <div class="mt-2">
                                                            <a class="btn btn-sm btn-outline-secondary" href="javascript:;" data-bs-toggle="modal" data-bs-target="#servicesModal">Offered Servies</a>
                                                            <a class="btn btn-sm btn-outline-secondary" href="javascript:;" data-bs-toggle="modal" data-bs-target="#termsModal">Terms & Conditions</a>
                                                          </div>
                                                          <div class="mt-2">
                                                            <a class="btn btn-sm btn-success text-white w-100" href="/plot/${encodeURIComponent(p.id)}/book">BOOK PLOT</a>
                                                          </div>` : ''}
                                                    </div>`;
                                        layer.bindPopup(html);
                                        layer.on('mouseover', () => layer.setStyle({ weight: 2 }));
                                        layer.on('mouseout',  () => layer.setStyle({ weight: 1 }));
                                    }
                                }).addTo(map);

                                // bring plots to front
                                try { plotsLayer.bringToFront(); } catch(e){}

                                // ensure DB layers stay under plots (bring DB layers back)
                                dbLayers.forEach(obj => {
                                    try { obj.leafletLayer.bringToBack(); } catch(e){}
                                });

                                // fit bounds once
                                const hasFeatures = plotsLayer.getLayers().length > 0;
                                if (hasFeatures) {
                                    const b = plotsLayer.getBounds();
                                    if (!didCenterOnce && b.isValid()) {
                                        map.setView(b.getCenter(), map.getZoom(), { animate: false });
                                        didCenterOnce = true;
                                    }
                                }
                            })
                            .catch(err => {
                                if (err.name === 'AbortError') return;
                                console.error('Failed to load plots:', err);
                                alert('Failed to load plots. Please try again.');
                            });
                    });
                }

                /* --- Filters binding --- */
                $(document).on('change', '#statusFilter', loadPlots);
                $(document).on('change', '#landUseFilter', loadPlots);

                /* --- area change handling --- */
                const areaEl = document.getElementById('area_id');
                if (areaEl) {
                    areaEl.addEventListener('change', () => {
                        didCenterOnce = false;
                        loadPlots();
                    });
                }

                /* --- helper money format --- */
                function formatMoney(n) {
                    return Number(n || 0).toLocaleString(undefined, { maximumFractionDigits: 2 });
                }

                /* --- initial load --- */
                loadPlots();
            </script>

{{--        <script>--}}
{{--            // --- Base layers with realistic native zooms + allow over-zooming -----}}
{{--            const streets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {--}}
{{--                attribution: '&copy; OpenStreetMap contributors',--}}
{{--                maxNativeZoom: 19,--}}
{{--                maxZoom: 22--}}
{{--            });--}}

{{--            const satellite = L.tileLayer(--}}
{{--                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',--}}
{{--                { attribution: 'Tiles © Esri — Source: Esri', maxNativeZoom: 19, maxZoom: 22 }--}}
{{--            );--}}

{{--            const topo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {--}}
{{--                attribution: '© OpenTopoMap, © OSM contributors',--}}
{{--                maxNativeZoom: 17,--}}
{{--                maxZoom: 22--}}
{{--            });--}}

{{--            // --- Status colors/labels -----}}
{{--            const STATUS_STYLES = {--}}
{{--                available: { label: 'Available',    color: '#27ae60' },--}}
{{--                booked:    { label: 'Booked',       color: '#c0392b' },--}}
{{--                reserved:  { label: 'Reserved',     color: '#1034a0' },--}}
{{--                agreement: { label: 'On Agreement', color: '#e5c44a' },--}}
{{--                other:     { label: 'Other',        color: '#666666' }--}}
{{--            };--}}

{{--            // --- Map init -----}}
{{--            const map = L.map('map', {--}}
{{--                center: [-6.4946, 38.8006],--}}
{{--                zoom: 15.4,--}}
{{--                minZoom: 3,--}}
{{--                maxZoom: 22,--}}
{{--                zoomControl: true,--}}
{{--                scrollWheelZoom: true,--}}
{{--                layers: [streets]--}}
{{--            });--}}

{{--            L.control.layers(--}}
{{--                { 'Street View': streets, 'Satellite View': satellite, 'Topo Map': topo }--}}
{{--            ).addTo(map);--}}

{{--            // --- Legend -----}}
{{--            const legend = L.control({ position: 'bottomright' });--}}
{{--            legend.onAdd = function () {--}}
{{--                const div = L.DomUtil.create('div', 'legend');--}}
{{--                div.innerHTML =--}}
{{--                    `<div class="legend-title">Plot Status</div>` +--}}
{{--                    Object.entries(STATUS_STYLES)--}}
{{--                        .filter(([k]) => k !== 'other')--}}
{{--                        .map(([k, s]) =>--}}
{{--                            `<div class="legend-row" data-status="${k}">--}}
{{--                               <i style="background:${s.color}; border-color:${s.color}"></i>--}}
{{--                               <span>${s.label}</span>--}}
{{--                             </div>`--}}
{{--                        ).join('');--}}
{{--                L.DomEvent.disableClickPropagation(div);--}}
{{--                return div;--}}
{{--            };--}}
{{--            legend.addTo(map);--}}

{{--            // --- Price config from backend (Blade) -----}}
{{--            const PRICE_PER_SQM   = Number({{ @$priceStructure->price_per_sqm ?: 0 }});--}}
{{--            const APPLICATION_FEE = Number({{ @$priceStructure->application_fee ?: 0 }});--}}

{{--            // --- Plots layer + first-load behavior -----}}
{{--            let plotsLayer;--}}
{{--            let didCenterOnce = false; // we will only re-center (not re-zoom) once on first load--}}
{{--            let currentAbort;--}}

{{--            function formatMoney(n) {--}}
{{--                return Number(n || 0).toLocaleString(undefined, { maximumFractionDigits: 2 });--}}
{{--            }--}}

{{--            function updateLegendHighlight() {--}}
{{--                const selected = document.getElementById('statusFilter').value || '';--}}
{{--                document.querySelectorAll('.legend .legend-row').forEach(row => {--}}
{{--                    const isActive = selected && row.dataset.status === selected;--}}
{{--                    row.style.opacity = selected ? (isActive ? '1' : '.45') : '1';--}}
{{--                    row.classList.toggle('active', isActive);--}}
{{--                });--}}
{{--            }--}}

{{--            function loadPlots() {--}}
{{--                const status = document.getElementById('statusFilter').value;--}}
{{--                //const areaId = document.getElementById('area_id').value;--}}
{{--                //if (!areaId) { alert('Please select Plot Area'); return; }--}}

{{--                const url = status--}}
{{--                    ? `{{ route('plots.geojson') }}?status=${encodeURIComponent(status)}&area={{@$plotArea->id}}`--}}
{{--                    : `{{ route('plots.geojson') }}?area={{@$plotArea->id}}`;--}}

{{--                // cancel any previous in-flight request--}}
{{--                if (currentAbort) currentAbort.abort();--}}
{{--                currentAbort = new AbortController();--}}

{{--                // remember current view so filters don’t change it--}}
{{--                const prevCenter = map.getCenter();--}}
{{--                const prevZoom   = map.getZoom();--}}

{{--                fetch(url, { signal: currentAbort.signal })--}}
{{--                    .then(r => r.json())--}}
{{--                    .then(geojson => {--}}
{{--                        if (plotsLayer) map.removeLayer(plotsLayer);--}}

{{--                        plotsLayer = L.geoJSON(geojson, {--}}
{{--                            style: f => {--}}
{{--                                const s = (f.properties || {}).status;--}}
{{--                                const color = (STATUS_STYLES[s]?.color) || STATUS_STYLES.other.color;--}}
{{--                                return { color, weight: 1, fillOpacity: 0.5 };--}}
{{--                            },--}}
{{--                            onEachFeature: (feature, layer) => {--}}
{{--                                const p = feature.properties || {};--}}
{{--                                const areaStr = (p.size_sqm != null)--}}
{{--                                    ? Number(p.size_sqm).toLocaleString(undefined, { maximumFractionDigits: 2 }) + ' sqm'--}}
{{--                                    : '—';--}}

{{--                                const price = (p.size_sqm != null) ? Number(p.size_sqm) * PRICE_PER_SQM : null;--}}

{{--                                const html = `--}}
{{--                                                <div class="plot-popup">--}}
{{--                                                  <div><strong>${p.plot_code || '—'}</strong></div>--}}
{{--                                                  <div>Plot No: <span class="plot-badge">${p.plot_no || '—'}</span></div>--}}
{{--                                                  <div>Use: ${p.land_use || '—'}</div>--}}
{{--                                                  <div>Area: ${areaStr}</div>--}}
{{--                                                  <div>Price: ${price != null ? formatMoney(price) : '—'} TZS</div>--}}
{{--                                                  <div>Application Fee: ${formatMoney(APPLICATION_FEE)} TZS</div>--}}
{{--                                                  <div>Status: <span class="plot-badge text-uppercase">${p.status || '—'}</span></div>--}}
{{--                                                  ${p.status === 'available'--}}
{{--                                                                        ? `<div class="mt-2">--}}
{{--                                                         <a class="btn btn-sm btn-success text-white"--}}
{{--                                                            href="/plot/${encodeURIComponent(p.id)}/book">BOOK PLOT</a>--}}
{{--                                                       </div>`--}}
{{--                                                                        : ''--}}
{{--                                                                    }--}}
{{--                                                </div>`;--}}
{{--                                layer.bindPopup(html);--}}
{{--                                layer.on('mouseover', () => layer.setStyle({ weight: 2 }));--}}
{{--                                layer.on('mouseout',  () => layer.setStyle({ weight: 1 }));--}}
{{--                            }--}}
{{--                        }).addTo(map);--}}

{{--                        // --- Keep your initial zoom. On the very first data load, only recenter. -----}}
{{--                        const hasFeatures = plotsLayer.getLayers().length > 0;--}}
{{--                        if (hasFeatures) {--}}
{{--                            const b = plotsLayer.getBounds();--}}
{{--                            if (!didCenterOnce && b.isValid()) {--}}
{{--                                // recenter to plots but KEEP current zoom exactly--}}
{{--                                map.setView(b.getCenter(), map.getZoom(), { animate: false });--}}
{{--                                didCenterOnce = true;--}}
{{--                            } else {--}}
{{--                                // for subsequent loads/filter changes, preserve previous view--}}
{{--                                map.setView(prevCenter, prevZoom, { animate: false });--}}
{{--                            }--}}
{{--                        }--}}

{{--                        updateLegendHighlight();--}}
{{--                    })--}}
{{--                    .catch(err => {--}}
{{--                        if (err.name === 'AbortError') return;--}}
{{--                        console.error('Failed to load plots:', err);--}}
{{--                        alert('Failed to load plots. Please try again.');--}}
{{--                    });--}}
{{--            }--}}

{{--            // --- Wire up filters -----}}
{{--            document.getElementById('statusFilter').addEventListener('change', () => {--}}
{{--                loadPlots();--}}
{{--                updateLegendHighlight();--}}
{{--            });--}}

{{--            // If area changes, just recenter once again (still keep zoom)--}}
{{--            const areaEl = document.getElementById('area_id');--}}
{{--            if (areaEl) {--}}
{{--                areaEl.addEventListener('change', () => {--}}
{{--                    didCenterOnce = false; // allow one recenter for the new area--}}
{{--                    loadPlots();--}}
{{--                });--}}
{{--            }--}}

{{--            // Initial load--}}
{{--            loadPlots();--}}
{{--        </script>--}}
@endsection
@include('system.pages.all_footer')

