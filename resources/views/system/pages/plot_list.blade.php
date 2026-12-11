@include('system.pages.staff_header')
<style>
    .legend { background:#fff; padding:8px 10px; border-radius:8px; box-shadow:0 1px 6px rgba(0,0,0,.15); font-size:.92rem; }
    .legend .row { display:flex; align-items:center; gap:6px; margin:4px 0; }
    .legend i { width:14px; height:14px; border:1px solid #0002; border-radius:3px; display:inline-block; }
</style>
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Plots</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page"> Plot List</li>
                        </ol>
                    </nav>
                </div>
                <div class="ms-auto">

                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col-xl-12 mx-auto">
                    <hr>
                    <div class="card border-top border-0 border-4 border-primary">
                        <div class="card-body p-5">
                            {{--   <a href="{{ route('add_plot') }}"><button class="btn btn-success"  style="float:right">+ Add Plot</button></a>--}}


                            <div class="card-title d-flex align-items-center">
                                <div><i class="bx bxs-buildings me-1 font-22 text-primary"></i>
                                </div>
                                <h5 class="mb-0 text-primary">Plot List</h5>
                            </div>
                            <hr>
                            {{-- Bulk toolbar --}}
                            <div id="bulk-toolbar" class="d-none mb-3">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body d-flex flex-wrap gap-2 align-items-center">
                                        <span class="fw-semibold">
                                            Selected: <span id="selected-count">0</span>
                                        </span>
                                        <div class="vr mx-2"></div>
                                        <button class="btn btn-sm btn-outline-primary" id="btn-reserve">
                                            Reserve
                                        </button>
                                        <button class="btn btn-sm btn-outline-success" id="btn-available">
                                            Set As Available
                                        </button>
{{--                                        <button class="btn btn-sm btn-outline-danger" id="btn-delete">--}}
{{--                                            Delete--}}
{{--                                        </button>--}}
                                        <div class="ms-auto small text-muted" id="bulk-status"></div>
                                    </div>
                                </div>
                            </div>

                            <div id="bulk-alert" class="alert d-none"></div>
                            <div class="table-responsive">
                                <table id="plots-table" class="table table-striped table-bordered" style="width:100%">
                                    <thead>
                                    <tr>
                                        <th style="width:36px;">
                                            <input type="checkbox" id="select-all" class="form-check-input" />
                                        </th>
                                        <th>SN</th>
                                        <th>Plot No</th>
                                        <th>Plot Label</th>
                                        <th>Use</th>
                                        <th>Area</th>
                                        <th>Size (SQM)</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($plots as $index => $data)
                                        @php
                                            $ps = \App\Models\PricingStructure::where([
                                                'category_id' => $data->category_id,
                                                'area_id' => $data->area_id,
                                            ])->first();
                                            $price = $ps->sqm_price * $data->size_sqm;
                                        @endphp
                                        <tr data-id="{{ $data->id }}">
                                            <td>
                                                <input type="checkbox" class="row-check form-check-input" value="{{ $data->id }}" />
                                            </td>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $data->plot_no }}</td>
                                            <td>{{ $data->plot_code }}</td>
                                            <td>{{ $data->land_use }}</td>
                                            <td>{{ @$data->plotArea->name }} </td>
                                            <td>{{ number_format(@$data->size_sqm, 2) }}</td>
                                            <td>{{ number_format($price, 2) }} </td>
                                            <td>
                                                @if ($data->status === 'available')
                                                    <span href="javascript:;"
                                                          class="badge bg-success p-1 text-uppercase">{{ $data->status }}</span>
                                                @endif
                                                @if ($data->status === 'reserved')
                                                    <span href="javascript:;"
                                                          class="badge bg-dark p-1 text-uppercase">{{ $data->status }}</span>
                                                @endif
                                                @if ($data->status === 'agreement')
                                                    <span href="javascript:;"
                                                          class="badge bg-primary p-1 text-uppercase">{{ $data->status }}</span>
                                                @endif
                                                @if ($data->status === 'booked')
                                                    <span href="javascript:;"
                                                          class="badge bg-danger p-1 text-uppercase">{{ $data->status }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @canPerm('plots.update')
                                                <a href="javascript:;" class="btn btn-sm btn-primary"
                                                   data-bs-toggle="modal" data-bs-target="#editPlot"
                                                   data-bs-id="{{ $data->id }}" title="Edit Plot"><i
                                                        class="bx bx-edit"></i> </a>
                                                @if($data->status === 'available')
                                                    <a href="javascript:;" class="btn btn-sm btn-primary"
                                                       onclick="reservePlot({{ $data->id }})">Reserve</a>
                                                @endif
                                                @if($data->status === 'reserved')
                                                    <a href="javascript:;" class="btn btn-sm btn-primary"
                                                       onclick="unReservePlot({{ $data->id }})">Set Available</a>
                                                @endif
                                                @endcanPerm
                                                <button
                                                    class="btn btn-sm btn-outline-primary show-on-map-btn"
                                                    data-plot-id="{{ $data->id }}"
                                                    data-area-id="{{ $data->area_id }}"
                                                >
                                                    Show on map
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                    <tfoot></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal fade" id="editPlot" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Plot</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editPlotForm" method="post">
                            @csrf
                            <div class="modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit " class="btn btn-warning">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="plotMapModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header py-2">
                            <h5 class="modal-title">Plot & Neighbors</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-0">
                            <div id="plotMap" style="height: 80vh; width:100%;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end page-content-wrapper-->
        </div>
        <!--===== TERMS & CONDITIONS =======-->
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

        <!--===== SERVICES OFFERED =======-->
        <div class="modal fade" id="servicesModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog  modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Services Offered</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{--                <h6>1. Overview</h6>--}}
                        {{--                <p>These Terms govern your use of our plot booking and installment payment services. By booking a plot, paying the application fee, or using our portal, you agree to these Terms.</p>--}}

                        {{--                <h6>2. Booking & Application Fee</h6>--}}
                        {{--                <ul>--}}
                        {{--                    <li>Booking holds a plot temporarily once the <strong>application fee</strong> is paid and verified.</li>--}}
                        {{--                    <li>Approval is subject to verification and may be <strong>rejected</strong> with reasons.</li>--}}
                        {{--                    <li>Application fee may be <strong>non-refundable</strong> except where required by law or our policy.</li>--}}
                        {{--                </ul>--}}

                        {{--                <h6>3. Price & Installments</h6>--}}
                        {{--                <ul>--}}
                        {{--                    <li>Total price is calculated as <code>price_per_sqm × plot_size_sqm</code> from our current price structure.</li>--}}
                        {{--                    <li>Standard plan: <strong>12 monthly installments</strong> starting from the application fee approval date.</li>--}}
                        {{--                    <li>Early or lump-sum payments are allowed; any excess may be recorded as <strong>credit</strong> for your booking.</li>--}}
                        {{--                </ul>--}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        @section('scripts')
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
            <script src="https://unpkg.com/@turf/turf@6/turf.min.js"></script>
            <script src="https://unpkg.com/rbush@3.0.1/rbush.min.js"></script>

            <script>
                (function () {
                    // ---- Map globals (created on first modal open) ----
                    let plotMap = null;
                    let baseStreets, baseSatellite, baseTopo;

                    let plotsLayer = null;        // all plots (context)
                    let neighborsLayer = null;    // neighbors overlay (lower z)
                    let selectedLayer  = null;    // selected overlay (higher z)

                    let spatialIndex = null;      // rbush index (or null if fallback)
                    let featureById = new Map();  // id -> GeoJSON Feature
                    let currentFC = null;         // FeatureCollection for fallback scans
                    let loadedAreaId = null;      // cache currently loaded area id
                    let currentAbort = null;

                    // Colors for highlighting
                    const SELECTED_COLOR  = '#2ecc71'; // green
                    const NEIGHBOR_COLOR  = '#f1c40f'; // yellow

                    // Pricing from backend (Blade)
                    const APPLICATION_FEE = Number({{ @$appFee->amount ?: 0 }});

                    // ---- Helpers for popup content ----
                    function formatMoney(n) {
                        return Number(n || 0).toLocaleString(undefined, { maximumFractionDigits: 2 });
                    }
                    function popupHtml(p) {
                        const areaStr = (p?.size_sqm != null)
                            ? Number(p.size_sqm).toLocaleString(undefined, { maximumFractionDigits: 2 }) + ' sqm'
                            : '—';
                        const price = p.price ?? 0;
                        const firstInstallment = p.initial_amount;
                        return `
                                  <div class="plot-popup">
                                    <div><strong>${p?.plot_code ?? '—'}</strong></div>
                                    <div>Plot No: <span class="plot-badge">${p?.plot_no ?? '—'}</span></div>
                                    <div>Use: ${p?.land_use ?? '—'}</div>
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
                    }

                    // ----- Map in modal (create once) -----
                    function ensureModalMap() {
                        if (plotMap) return;

                        baseStreets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap contributors',
                            maxNativeZoom: 19, maxZoom: 22
                        });
                        baseSatellite = L.tileLayer(
                            'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                            { attribution: 'Tiles © Esri', maxNativeZoom: 19, maxZoom: 22 }
                        );
                        baseTopo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                            attribution: '© OpenTopoMap, © OSM contributors',
                            maxNativeZoom: 17, maxZoom: 22
                        });

                        plotMap = L.map('plotMap', {
                            center: [-6.4946, 38.8006],
                            zoom: 18,
                            minZoom: 3,
                            maxZoom: 22,
                            layers: [baseStreets],
                            zoomControl: true,
                            scrollWheelZoom: true
                        });

                        L.control.layers({ Street: baseStreets, Satellite: baseSatellite, Topo: baseTopo }).addTo(plotMap);

                        // Create panes so selected is always above neighbors
                        plotMap.createPane('neighborsPane'); plotMap.getPane('neighborsPane').style.zIndex = 430;
                        plotMap.createPane('selectedPane');  plotMap.getPane('selectedPane').style.zIndex = 440;

                        // Legend for highlight colors
                        const hiLegend = L.control({ position: 'bottomright' });
                        hiLegend.onAdd = function () {
                            const div = L.DomUtil.create('div', 'legend');
                            div.innerHTML = `
                                            <div class="legend-tile"><strong>Highlight</strong></div>
                                            <div class="legend-row"><i style="background:${SELECTED_COLOR}; border-color:${SELECTED_COLOR}"></i><span>Selected plot</span></div>
                                            <div class="legend-row"><i style="background:${NEIGHBOR_COLOR}; border-color:${NEIGHBOR_COLOR}"></i><span>Neighbors</span></div>
                                          `;
                            L.DomEvent.disableClickPropagation(div);
                            return div;
                        };
                        hiLegend.addTo(plotMap);

                        // Fix map sizing when modal opens
                        const modalEl = document.getElementById('plotMapModal');
                        modalEl.addEventListener('shown.bs.modal', () => setTimeout(() => plotMap.invalidateSize(), 50));
                    }

                    // ----- Spatial helpers -----
                    function featureId(f, fallback) {
                        // Tweak these property names to match your GeoJSON
                        return String(f?.properties?.id ?? f?.properties?.plot_id ?? f?.properties?.plot_code ?? fallback);
                    }

                    function createRBush() {
                        const RB = window.rbush || window.RBush;
                        if (!RB) return null;
                        try { return new RB(); } catch (_) { try { return RB(); } catch { return null; } }
                    }

                    function buildSpatialIndex(fc) {
                        currentFC = fc;                 // keep for fallback
                        spatialIndex = createRBush();   // may be null if library missing
                        featureById.clear();

                        if (!spatialIndex) {
                            console.warn('rbush not available; using linear neighbor scan.');
                            fc.features.forEach((f, i) => featureById.set(featureId(f, i), f));
                            return;
                        }

                        const items = fc.features.map((f, i) => {
                            const id = featureId(f, i);
                            featureById.set(id, f);
                            const [minX, minY, maxX, maxY] = turf.bbox(f);
                            return { minX, minY, maxX, maxY, id };
                        });
                        spatialIndex.load(items);
                    }

                    // Turf v6: use booleanIntersects; for "nearby", test a small buffer
                    function getNeighbors(feature, { touchingOnly = true, withinMeters = 2 } = {}) {
                        const searchGeom = touchingOnly ? feature : turf.buffer(feature, withinMeters, { units: 'meters' });
                        const [minX, minY, maxX, maxY] = turf.bbox(searchGeom);

                        const candidates = [];
                        if (spatialIndex) {
                            for (const h of spatialIndex.search({ minX, minY, maxX, maxY })) {
                                const g = featureById.get(String(h.id));
                                if (g) candidates.push(g);
                            }
                        } else if (currentFC) {
                            candidates.push(...currentFC.features);
                        }

                        const out = [];
                        for (const g of candidates) {
                            if (!g || g === feature) continue;
                            const geomToTest = touchingOnly ? feature : searchGeom;
                            if (turf.booleanIntersects(geomToTest, g)) out.push(g);
                        }
                        return out;
                    }

                    // ----- Layers + interactions -----
                    function drawContextLayer(geojson) {
                        if (plotsLayer) plotMap.removeLayer(plotsLayer);

                        plotsLayer = L.geoJSON(geojson, {
                            style: { color: '#4e73df', weight: 0.7, fillOpacity: 0.15 }, // subtle context
                            onEachFeature: (feature, layer) => {
                                // Bind popup to every plot
                                layer.bindPopup(popupHtml(feature.properties));

                                // Clicking a plot selects it, shows neighbors, and opens the popup on the selected overlay
                                // layer.on('click', () => {
                                //     highlightSelectedAndNeighbors(feature, { openPopup: true });
                                // });
                            }
                        }).addTo(plotMap);
                    }

                    function highlightSelectedAndNeighbors(selectedFeature, { openPopup = false } = {}) {
                        const neighbors = getNeighbors(selectedFeature, { touchingOnly: true, withinMeters: 1.5 });

                        // Clear previous overlays
                        if (neighborsLayer) plotMap.removeLayer(neighborsLayer);
                        if (selectedLayer)  plotMap.removeLayer(selectedLayer);

                        // Draw neighbors (lower pane) - non-interactive so clicks fall through to context layer
                        neighborsLayer = L.geoJSON(
                            { type: 'FeatureCollection', features: neighbors },
                            { pane: 'neighborsPane', interactive: false,
                                style: { color: NEIGHBOR_COLOR, weight: 2, fillColor: NEIGHBOR_COLOR, fillOpacity: 0.14 } }
                        ).addTo(plotMap);

                        // Draw selected (top pane) with its own popup
                        selectedLayer = L.geoJSON(
                            selectedFeature,
                            { pane: 'selectedPane',
                                style: { color: SELECTED_COLOR, weight: 3, fillColor: SELECTED_COLOR, fillOpacity: 0.18 } }
                        ).addTo(plotMap);

                        // Bind + optionally open popup on the selected overlay
                        selectedLayer.eachLayer(l => {
                            l.bindPopup(popupHtml(selectedFeature.properties));
                            l.bringToFront();
                            if (openPopup) l.openPopup();
                        });

                        // Recenter to selected without changing zoom
                        const [lng, lat] = turf.centerOfMass(selectedFeature).geometry.coordinates;
                        plotMap.setView([lat, lng], plotMap.getZoom(), { animate: false });
                    }

                    async function ensureAreaData(areaId) {
                        if (loadedAreaId === String(areaId) && plotsLayer && (spatialIndex || currentFC)) return;

                        if (currentAbort) currentAbort.abort();
                        currentAbort = new AbortController();

                        const url = "{{ route('plots.geojson') }}" + "?area=" + encodeURIComponent(areaId);
                        const res = await fetch(url, { signal: currentAbort.signal });
                        const geojson = await res.json();

                        buildSpatialIndex(geojson);
                        drawContextLayer(geojson);
                        loadedAreaId = String(areaId);

                        // First time for this area: center roughly on bounds but keep zoom
                        const b = plotsLayer.getBounds();
                        if (b.isValid()) plotMap.setView(b.getCenter(), plotMap.getZoom(), { animate: false });
                    }

                    function focusPlotById(plotId, openPopup = true) {
                        const f = featureById.get(String(plotId));
                        if (!f) { alert('Selected plot is not loaded on this map/area.'); return; }
                        highlightSelectedAndNeighbors(f, { openPopup });
                    }

                    // Public entry: open the modal and show selected plot + neighbors
                    async function openPlotMap(plotId, areaId) {
                        ensureModalMap();

                        const modal = new bootstrap.Modal(document.getElementById('plotMapModal'));
                        modal.show();

                        setTimeout(async () => {
                            plotMap.invalidateSize();
                            await ensureAreaData(areaId);
                            // focus & open popup for the initially requested plot
                            focusPlotById(plotId, true);
                        }, 60);
                    }

                    // Event delegation for all "Show on map" buttons in table
                    document.addEventListener('click', (e) => {
                        const btn = e.target.closest('.show-on-map-btn');
                        if (!btn) return;
                        const plotId = btn.getAttribute('data-plot-id');
                        const areaId = btn.getAttribute('data-area-id');
                        if (!plotId || !areaId) { alert('Plot data missing!.'); return; }
                        openPlotMap(plotId, areaId);
                    });

                })();
            </script>



            <script>
                $('#editPlot').on('show.bs.modal', function (e) {
                    let modal = $(this)
                    modal.find('.modal-body').html(loadingUI());
                    let button = $(e.relatedTarget);
                    let id = button.data('bs-id');
                    //alert(id); return
                    modal.find('.modal-body').load(`/plot/${id}/show-edit-form`);
                })

                $('#editPlotForm').submit(function (e) {
                    e.preventDefault();
                    const form = $(this);
                    let formData = form.serialize();
                    let modal = $('#editPlot')
                    //alert(formData); return
                    modal.block({message: loadingUI()})
                    $.ajax({
                        url: '/plot/update',
                        type: 'POST',
                        dataType: 'json',
                        data: formData,
                        success: function (response) {
                            if (response.status === 'success') {
                                modal.modal('hide');
                                notifySuccess(response.message)
                                window.location.reload();
                            }
                        },
                        error: function (hxr) {
                            notifyError(hxr.responseJSON?.message)
                        },
                        complete: function () {
                            modal.unblock();
                        }
                    })
                })

                function reservePlot(id) {
                    Swal.fire({
                        text: "Are you sure to perform this operation?\n The plot will no longer available for sale.",
                        icon: "question",
                        showCancelButton: true,
                        confirmButtonText: "Yes, Reserve!",
                    }).then((result) => {
                        if (result.isConfirmed) {

                            $.blockUI({message: loadingUI()});

                            $.ajax({
                                url: `/plot/${id}/reserve`,
                                type: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                dataType: 'json',
                                success: function (response) {
                                    if (response.status === 'success') {
                                        notifySuccess(response.message)
                                        window.location.reload();
                                    }
                                },
                                error: function (xhr) {
                                    notifyError(xhr.responseJSON?.message)
                                },
                                complete: function () {
                                    $.unblockUI();
                                }
                            })
                        }
                    });
                }

                function unReservePlot(id) {
                    Swal.fire({
                        text: "Are you sure to perform this operation?",
                        icon: "question",
                        showCancelButton: true,
                        confirmButtonText: "Yes, Set As Available!",
                    }).then((result) => {
                        if (result.isConfirmed) {

                            $.blockUI({message: loadingUI()});

                            $.ajax({
                                url: `/plot/${id}/un-reserve`,
                                type: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                dataType: 'json',
                                success: function (response) {
                                    if (response.status === 'success') {
                                        notifySuccess(response.message)
                                        window.location.reload();
                                    }
                                },
                                error: function (xhr) {
                                    notifyError(xhr.responseJSON?.message)
                                },
                                complete: function () {
                                    $.unblockUI();
                                }
                            })
                        }
                    });
                }
            </script>
            <script>
                (function($){
                    const $toolbar  = $('#bulk-toolbar');
                    const $selCount = $('#selected-count');
                    const $alert    = $('#bulk-alert');
                    const $status   = $('#bulk-status');

                    // --- Helpers ---
                    function allRowChecks() {
                        // Only body rows; ignore disabled
                        return $('#plots-table tbody').find('.row-check:not(:disabled)');
                    }

                    function getSelectedIds() {
                        return allRowChecks().filter(':checked').map(function(){ return $(this).val(); }).get();
                    }

                    function refreshSelectAll() {
                        const $rows    = allRowChecks();
                        const total    = $rows.length;
                        const checked  = $rows.filter(':checked').length;
                        const $selectAll = $('#select-all'); // re-query in case header was re-rendered

                        $selectAll.prop('checked', total > 0 && checked === total);
                        $selectAll.prop('indeterminate', checked > 0 && checked < total);
                    }

                    function updateToolbar() {
                        const count = getSelectedIds().length;
                        $selCount.text(count);
                        $toolbar.toggleClass('d-none', count === 0);
                        refreshSelectAll();
                    }

                    function flashAlert(type, msg) {
                        $alert.removeClass('d-none alert-success alert-danger alert-warning')
                            .addClass('alert-' + type)
                            .html(msg);
                        setTimeout(()=> $alert.addClass('d-none'), 4000);
                    }

                    async function sendBulk(action) {
                        const ids = getSelectedIds();
                        if (!ids.length) return;

                        if (action === 'delete'    && !confirm(`Delete ${ids.length} plot(s)? This cannot be undone.`)) return;
                        if (action === 'reserve'   && !confirm(`Reserve ${ids.length} plot(s)?`)) return;
                        if (action === 'available' && !confirm(`Set ${ids.length} plot(s) as Available?`)) return;

                        $status.text('Processing...');
                        try {
                            const res = await fetch(`{{ route('plots.bulk') }}`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': `{{ csrf_token() }}`,
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({ action, ids })
                            });
                            const json = await res.json();
                            if (!res.ok || !json.ok) throw new Error(json.message || 'Bulk action failed.');

                            flashAlert('success', json.message);

                            // Optimistic UI update
                            if (action === 'delete') {
                                ids.forEach(id => $(`tr[data-id="${id}"]`).remove());
                            } else {
                                ids.forEach(id => {
                                    const $row = $(`tr[data-id="${id}"]`);
                                    const badge = action === 'reserve'
                                        ? '<span class="badge bg-dark text-uppercase">Reserved</span>'
                                        : '<span class="badge bg-success text-uppercase">Available</span>';
                                    // update status badge
                                    $row.find('td').eq(8).html(badge);
                                });
                            }

                            // Clear selections
                            allRowChecks().prop('checked', false);
                            $('#select-all').prop({ checked:false, indeterminate:false });
                            updateToolbar();
                        } catch (e) {
                            console.error(e);
                            flashAlert('danger', e.message ?? 'Something went wrong.');
                        } finally {
                            $status.text('');
                        }
                    }

                    // --- Events (delegated for robustness) ---
                    // Select All toggles all visible/enabled row checkboxes
                    $(document).on('change', '#select-all', function(){
                        const checked = this.checked;
                        const $rows = allRowChecks();
                        $rows.prop('checked', checked);
                        updateToolbar();
                    });

                    // Row checkbox change
                    $(document).on('change', '#plots-table tbody .row-check', function(){
                        updateToolbar();
                    });

                    // Optional: click row to toggle checkbox (skip interactive elements)
                    $('#plots-table').on('click', 'tbody tr', function(e){
                        if ($(e.target).is('input,button,a,label,svg,i,.btn,.badge')) return;
                        const $cb = $(this).find('.row-check:not(:disabled)');
                        if ($cb.length) {
                            $cb.prop('checked', !$cb.prop('checked'));
                            updateToolbar();
                        }
                    });

                    // Bulk buttons
                    $('#btn-reserve').on('click', () => sendBulk('reserve'));
                    $('#btn-available').on('click', () => sendBulk('available'));
                    $('#btn-delete').on('click', () => sendBulk('delete'));

                    // Init
                    updateToolbar();
                })(jQuery);
            </script>
        @endsection
@include('system.pages.all_footer')
