@include('website.header')

<!--===== HERO AREA STARTS =======-->
<div class="hero2-slider-sectionarea">
    <div class="hero2-slider-area">
        <img src="{{ asset('assets/img/all-images/hero/plot3.png') }}" alt="amanitown" class="hero2-img1">
        <div class="img1">
            <img src="{{ asset('assets/img/all-images/bg/amani_town2.jpg') }}" alt="amanitown">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="hero2-header">
                        <h5 style="background-color:white;color:#E12029 !important">Discover Your Ideal Property Today!</h5>
                        <div class="space20"></div>
                        <h1>Turning Dreams into Reality with Real Estate</h1>
                        <div class="space20"></div>
                        <div class="btn-area1">
                            <a href="{{ route('plots') }}" class="theme-btn5">
                                Find Your Plot Now
                                <span class="arrow1">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 24 24"
                                         width="24" height="24"
                                         style="transform: rotate(90deg);" fill="currentColor">
                                      <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hero2-slider-area">
        <img src="{{ asset('assets/img/all-images/hero/plot3.png') }}" alt="amanitown" class="hero2-img1">
        <div class="img1">
{{--            <img src="{{ asset('assets/img/all-images/bg/plot4.png') }}" alt="amanitown">--}}
            <img src="{{ asset('assets/img/all-images/bg/10_15_meter_road.jpg') }}" alt="amanitown">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="hero2-header">
                        <h5 style="background-color:white;color:#E12029 !important">Discover Your Ideal Property Today!</h5>
                        <div class="space20"></div>
                        <h1>Turning Dreams into Reality with Real Estate</h1>
                        <div class="space20"></div>
                        <div class="btn-area1">
                            <a href="{{ route('plots') }}" class="theme-btn5">
                                Find Your Plot Now
                                <span class="arrow1">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 24 24"
                                         width="24" height="24"
                                         style="transform: rotate(90deg);" fill="currentColor">
                                      <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hero2-slider-area">
        <img src="{{ asset('assets/img/all-images/hero/plot3.png') }}" alt="amanitown" class="hero2-img1">
        <div class="img1">
{{--            <img src="assets/img/all-images/hero/hero2-img4.png" alt="housebox">--}}
            <img src="{{ asset('assets/img/all-images/bg/survey_303_1103.jpg') }}" alt="amanitown">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="hero2-header">
                        <h5 style="background-color:white;color:#E12029 !important">Discover Your Ideal Property Today!</h5>
                        <div class="space20"></div>
                        <h1>Turning Dreams into Reality with Real Estate</h1>
                        <div class="space20"></div>
                        <div class="btn-area1">
                            <a href="{{ route('plots') }}" class="theme-btn5">
                                Find Your Plot Now
                                <span class="arrow1">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 24 24"
                                         width="24" height="24"
                                         style="transform: rotate(90deg);" fill="currentColor">
                                      <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="hero2-small-img">
    <div class="img1">
        <img src="{{ asset('assets/img/all-images/hero/plot3.png') }}" alt="amanitown">
    </div>

    <div class="img1">
        <img src="{{ asset('assets/img/all-images/bg/plot4.png') }}" alt="amanitown">
    </div>

    <div class="img1">
        <img src="{{ asset('assets/img/all-images/bg/amani_town2.jpg') }}" alt="amanitown">
    </div>

    <div class="img1">
        <img src="{{ asset('assets/img/all-images/bg/plot4.png') }}" alt="amanitown">
    </div>
</div>
<!--===== HERO AREA ENDS =======-->

@php //var_dump($landUses); @endphp

<!--===== MAP IMAGE STARTS =======-->
{{--<div class="row mt-3 vh-100"--}}
{{--     style="background-image: url({{ asset('assets/img/all-images/bg/amani_town.webp') }});--}}
{{--         background-position: center;--}}
{{--         background-repeat: no-repeat;--}}
{{--         background-size: 100% 100%;">--}}
{{--</div>--}}
<!--===== MAP IMAGE END =======-->

<!--===== OTHERS AREA STARTS =======-->

<!--===== PROPERTIES AREA STARTS =======-->
<div class="about3-section-area sp1">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 m-auto">
                <div class="about2-header text-center heading2">
                    <h5 data-aos="fade-left" data-aos-duration="800">Property Location</h5>
                    <div class="space10"></div>
                    <h2 class="text-anime-style-3">Explore our property and book now</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<div  class="properties3-section-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12" data-aos="fade-up" data-aos-duration="1000">
                <div class="property-feature-slider">
                    <div class="col-lg-12 m-auto">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between gap-1 align-items-center table-responsive">
                                    <h6 class="m-0"> Filter</h6>
                                    <select name="area" class="area" id="area_id">
                                        @foreach($areas as $data)
                                            <option value="{{ @$data->id }}">{{ @$data->name.' ('.@$data->address.')' }}</option>
                                        @endforeach
                                    </select>
                                    <select id="landUseFilter" style="width: 180px">
                                        <option value="">All land uses</option>
                                        @if($landUses->count())
                                            @foreach($landUses as $use)
                                                <option value="{{ $use->use_code }}">{{ $use->land_use }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <select id="statusFilter" style="width:180px;display:inline-block;">
                                        <option value="">All statuses</option>
                                        <option value="available">Available</option>
                                        <option value="booked">Booked</option>
                                        <option value="reserved">Reserved</option>
                                        <option value="agreement">On Agreement</option>
                                    </select>
                                    <select id="inputPlotNumber" name="plot_number" class="form-control" style="width: 180px"></select>
                                </div>
                            </div>
                            <div class="card-body" style="height: 160vh">
                                <!-- Map container -->
                                <div id="map" style="z-index: 1"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== PROPERTIES AREA ENDS =======-->

<!--===== ABOUT AREA STARTS =======-->
<div class="about3-section-area sp1">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 m-auto">
                <div class="about2-header text-center heading2">
{{--                    <h5 data-aos="fade-left" data-aos-duration="800">About housebox</h5>--}}
{{--                    <div class="space20"></div>--}}
                    <h2 class="text-anime-style-3">Our Timeless Values</h2>
                </div>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-lg-4 col-md-6 d-lg-block d-none" data-aos="fade-right" data-aos-duration="1000">
                <div class="about-list-box box1">
                    <span style="background: #E12029">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="color: #ffffff" fill="currentColor">
                        <path d="M9.9997 15.1709L19.1921 5.97852L20.6063 7.39273L9.9997 17.9993L3.63574 11.6354L5.04996 10.2212L9.9997 15.1709Z"></path>
                        </svg>
                    </span>
                    Efficient Plot Search
                </div>
                <div class="space56"></div>
                <div class="about-list-box box2">
                    <span style="background: #E12029">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="color: #ffffff" fill="currentColor">
                        <path d="M9.9997 15.1709L19.1921 5.97852L20.6063 7.39273L9.9997 17.9993L3.63574 11.6354L5.04996 10.2212L9.9997 15.1709Z"></path>
                        </svg>
                    </span>
                    Our Transparency
                </div>
                <div class="space56"></div>
                <div class="about-list-box box3">
                    <span style="background: #E12029">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="color: #ffffff" fill="currentColor">
                        <path d="M9.9997 15.1709L19.1921 5.97852L20.6063 7.39273L9.9997 17.9993L3.63574 11.6354L5.04996 10.2212L9.9997 15.1709Z"></path>
                        </svg>
                    </span>
                    Cost Efficient
                </div>
            </div>
            <div class="col-lg-4">
                <div class="about-images">
                    <div class="img1 reveal">
                        <img src="{{ asset('assets/img/all-images/bg/amani_town2.jpg') }}" style="height: 400px" alt="amanitown">
                    </div>
                </div>
                <div class="space30 d-lg-none d-block"></div>
            </div>

            <div class="col-lg-4 col-md-6 d-lg-none d-block">
                <div class="about-list-box box1">
            <span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M9.9997 15.1709L19.1921 5.97852L20.6063 7.39273L9.9997 17.9993L3.63574 11.6354L5.04996 10.2212L9.9997 15.1709Z"></path>
              </svg></span>
                    Photography For Listings
                </div>
                <div class="space56"></div>
                <div class="about-list-box box2">
            <span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M9.9997 15.1709L19.1921 5.97852L20.6063 7.39273L9.9997 17.9993L3.63574 11.6354L5.04996 10.2212L9.9997 15.1709Z"></path>
              </svg></span>
                    Virtual Tours Available
                </div>
                <div class="space56"></div>
                <div class="about-list-box box3">
            <span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M9.9997 15.1709L19.1921 5.97852L20.6063 7.39273L9.9997 17.9993L3.63574 11.6354L5.04996 10.2212L9.9997 15.1709Z"></path>
              </svg></span>
                    Seamless Financing Option
                </div>
                <div class="space56 d-lg-none d-block"></div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-left" data-aos-duration="1000">
                <div class="about-list-box2 box1">
                    <span style="background: #E12029">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="color: #ffffff" fill="currentColor">
                        <path d="M9.9997 15.1709L19.1921 5.97852L20.6063 7.39273L9.9997 17.9993L3.63574 11.6354L5.04996 10.2212L9.9997 15.1709Z"></path>
                        </svg>
                    </span>
                    Flexible Contract Terms
                </div>
                <div class="space56"></div>
                <div class="about-list-box2 box2">
                    <span style="background: #E12029">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="color: #ffffff" fill="currentColor">
                        <path d="M9.9997 15.1709L19.1921 5.97852L20.6063 7.39273L9.9997 17.9993L3.63574 11.6354L5.04996 10.2212L9.9997 15.1709Z"></path>
                        </svg>
                    </span>
                    Legally Valued Plots
                </div>
                <div class="space56"></div>
                <div class="about-list-box2 box3">
                    <span style="background: #E12029">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="color: #ffffff" fill="currentColor">
                        <path d="M9.9997 15.1709L19.1921 5.97852L20.6063 7.39273L9.9997 17.9993L3.63574 11.6354L5.04996 10.2212L9.9997 15.1709Z"></path>
                        </svg>
                    </span>
                    Trusted Firm
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== ABOUT AREA ENDS =======-->


<!--===== ITEMS AREA STARTS =======-->

<!--===== ITEMS AREA ENDS =======-->


<!--===== PROPERTY-LOCATION AREA STARTS =======-->
<div class="property-loaction3-section sp2"  >
    <div class="container">
        <div class="row">
            <div class="col-lg-6 m-auto">
                <div class="heading2 text-center space-margin60">
                    <h5 data-aos="fade-left" data-aos-duration="800">Plot  Categories</h5>
                    <div class="space20"></div>
                    <h2 class="text-anime-style-3">Our Plot  Categories</h2>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="loaction-slider-property owl-carousel">
                @foreach($category as $data)

                    <div class="propety-loaction">
                        <div class="img1">
                            <img src="{{ asset('assets/img/all-images/about/about-img2.jpeg') }}" style="height:220px;width:400px" alt="housebox">
                        </div>
                        <div class="content-area">
                            <a href="#">{{ $data->name }}</a>
                            <!-- <h3></h3> -->
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<!--===== PROPERTY-LOCATION AREA ENDS =======-->

<!--===== CTA AREA STARTS =======-->
<div class="cta1-section-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="cta-bg-area" style="background-image: url({{ asset('assets/img/all-images/bg/cta-bg2.png') }}); background-position: center; background-repeat: no-repeat; background-size: cover;">
                    <div class="row align-items-center">
                        <div class="col-lg-5">
                            <div class="cta-header">
                                <h2 class="text-anime-style-3">Invest Your Dream Home within Amani Town</h2>
                                <div class="space16"></div>
                                <p data-aos="fade-left" data-aos-duration="1000">At Amani, we believe your next home is more than just a place, it is where your future begins.</p>
                            </div>
                        </div>
                        <div class="col-lg-2"></div>
                        <div class="col-lg-5">
                            <div class="btn-area1 text-center">
                                <a href="{{ route('contact_us') }}" class="theme-btn4">Contact Us<span class="arrow1"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                        <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
                      </svg></span><span class="arrow2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                        <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
                      </svg></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== CTA AREA ENDS =======-->

<!--===== TERMS & CONDITIONS =======-->
<div class="modal fade" id="termPreviewModal" tabindex="-1" aria-hidden="true" style="z-index: 9999">
    <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width:1100px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="termPreviewModalLabel">Preview <label id="previewLabel"></label></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" id="termPreviewModalBody" style="min-height:70vh">
                <div class="text-center py-6">Loading preview…</div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Dependencies -->
{{--<script src="https://unpkg.com/@turf/turf@6.5.0/turf.min.js"></script>--}}
{{--<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">--}}

{{--<style>--}}
{{--    /* Status pill (non-interactive) */--}}
{{--    .plot-status-pill {--}}
{{--        pointer-events: none;--}}
{{--        display: inline-block;--}}
{{--        padding: 2px 6px;--}}
{{--        border-radius: 10px;--}}
{{--        font-size: 11px;--}}
{{--        font-weight: 600;--}}
{{--        line-height: 1;--}}
{{--        text-align: center;--}}
{{--        color: #fff;--}}
{{--        text-shadow: 0 1px 0 rgba(0,0,0,0.25);--}}
{{--        transform: translate(-50%, -50%);--}}
{{--        box-shadow: 0 1px 3px rgba(0,0,0,0.35);--}}
{{--    }--}}

{{--    /* Colors per status */--}}
{{--    .plot-status-pill.available  { background: #27ae60; }  /* green */--}}
{{--    .plot-status-pill.booked     { background: #c0392b; }  /* red */--}}
{{--    .plot-status-pill.reserved   { background: #1034a0; }  /* blue */--}}
{{--    .plot-status-pill.agreement  { background: #e5c44a; color:#111; } /* yellow */--}}
{{--    .plot-status-pill.other      { background: #666; }     /* gray fallback */--}}
{{--</style>--}}


@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        //Select2
        $('#statusFilter, #landUseFilter, #area_id').select2({})

        //helper
        function formatPlots (plot) {
            return plot.text;
        }

        //Plot number option search
        $('#inputPlotNumber').select2({
            placeholder: '-- plot number --',
            allowClear: true,
            minimumInputLength: 1,
            ajax: {
                url: "{{ route('plots.ajax') }}",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term, // search term
                        page: params.page || 1
                    };
                },
                processResults: function (data, params) {
                    params.page = params.page || 1;
                    return {
                        results: data.results,
                        pagination: { more: data.pagination.more }
                    };
                },
                cache: true
            },
            templateResult: formatPlots,
            templateSelection: formatPlots,
        });
    </script>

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
            const plotId  = document.getElementById('inputPlotNumber').value || '';
            if (!areaId) { alert('Please select Plot Area'); throw new Error('Missing area'); }

            const url = new URL(`{{ route('plots.geojson') }}`, window.location.origin);
            url.searchParams.set('area', areaId);
            if (status)  url.searchParams.set('status', status);
            if (landUse) url.searchParams.set('land_use', landUse);
            if (plotId) url.searchParams.set('plot', plotId);
            return url.toString();
        }

        /* --- helper to load a popup on a selected plot number --- */
        function openSelectedPlotPopup() {
            const plotId = document.getElementById('inputPlotNumber').value;
            if (!plotId || !plotsLayer) return;

            let foundLayer = null;

            plotsLayer.eachLayer(layer => {
                const p = layer.feature?.properties;
                if (!p) return;

                // Match by ID
                if (String(p.id) === String(plotId)) {
                    foundLayer = layer;
                }

                // OR match by plot number if needed
                // if (String(p.plot_no) === String(plotId)) foundLayer = layer;
            });

            if (foundLayer) {
                const bounds = foundLayer.getBounds
                    ? foundLayer.getBounds()
                    : L.latLngBounds(foundLayer.getLatLng(), foundLayer.getLatLng());

                map.fitBounds(bounds, {
                    maxZoom: 16,
                    animate: true
                });

                foundLayer.openPopup();
            }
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
                                        <a class="btn btn-sm btn-outline-secondary" href="javascript:;" data-bs-toggle="modal" data-bs-target="#termPreviewModal" data-bs-id="{{ $offers?->id }}">Offered Services</a>
                                        <a class="btn btn-sm btn-outline-secondary" href="javascript:;" data-bs-toggle="modal" data-bs-target="#termPreviewModal" data-bs-id="{{ $terms?->id }}">Terms & Conditions</a>
                                      </div>
                                      <div class="mt-2">
                                        <a class="btn btn-sm btn-success text-white w-100" href="/plot/${encodeURIComponent(p.id)}/booking/check-out">BOOK PLOT</a>
                                      </div>` : ''}
                                </div>`;
                                layer.bindPopup(html);
                                layer.on('mouseover', () => layer.setStyle({ weight: 2 }));
                                layer.on('mouseout',  () => layer.setStyle({ weight: 1 }));

                                // Auto-open popup if a plot is selected
                                setTimeout(() => {
                                    openSelectedPlotPopup();
                                }, 300);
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
        $(document).on('change', '#inputPlotNumber', loadPlots);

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

{{--    <script>--}}
{{--        $('#area_id').css('display','none');--}}

{{--        // --- Base layers -----}}
{{--        const streets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {--}}
{{--            attribution: '&copy; OpenStreetMap contributors', maxNativeZoom: 19, maxZoom: 22--}}
{{--        });--}}
{{--        const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {--}}
{{--            attribution: 'Tiles © Esri — Source: Esri', maxNativeZoom: 19, maxZoom: 22--}}
{{--        });--}}
{{--        const topo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {--}}
{{--            attribution: '© OpenTopoMap, © OSM contributors', maxNativeZoom: 17, maxZoom: 22--}}
{{--        });--}}

{{--        // --- Static USE CODE color + labels -----}}
{{--        const USE_CODE_TABLE = {--}}
{{--            1000: { name: 'Low Density Residential', color: '#ffffb3' },--}}
{{--            1001: { name: 'Medium Density Residential', color: '#ffff00' },--}}
{{--            1002: { name: 'High Density Residential', color: '#e6b800' },--}}
{{--            1003: { name: 'Commercial', color: '#0000ff' },--}}
{{--            1004: { name: 'Commercial Residential', color: '#66b2ff' },--}}
{{--            1005: { name: 'Housing Estate', color: '#ffff99' },--}}
{{--            1006: { name: 'Industry', color: '#9966cc' },--}}
{{--            1007: { name: 'Open Space', color: '#00ff00' },--}}
{{--            1008: { name: 'Petrol Station', color: '#000099' },--}}
{{--            1009: { name: 'Institution', color: '#ff0000' },--}}
{{--            1010: { name: 'Market', color: '#3366cc' },--}}
{{--            1011: { name: 'Cemetery Site', color: '#669999' },--}}
{{--            1012: { name: 'Service Industry', color: '#cc66cc' },--}}
{{--        };--}}
{{--        const FALLBACK_COLOR = '#aaaaaa';--}}

{{--        // --- Status stroke colors -----}}
{{--        const STATUS_STYLES = {--}}
{{--            available: { color: '#27ae60' },--}}
{{--            booked:    { color: '#c0392b' },--}}
{{--            reserved:  { color: '#1034a0' },--}}
{{--            agreement: { color: '#e5c44a' },--}}
{{--            other:     { color: '#666666' }--}}
{{--        };--}}

{{--        function fillForUseCode(code) {--}}
{{--            const row = USE_CODE_TABLE[Number(code)];--}}
{{--            return row ? row.color : FALLBACK_COLOR;--}}
{{--        }--}}

{{--        // --- Map init -----}}
{{--        const map = L.map('map', {--}}
{{--            center: [-6.4946, 38.8006],--}}
{{--            zoom: 15.6,--}}
{{--            minZoom: 3,--}}
{{--            maxZoom: 22,--}}
{{--            layers: [streets]--}}
{{--        });--}}

{{--        L.control.layers({--}}
{{--            'Street View': streets,--}}
{{--            'Satellite View': satellite,--}}
{{--            'Topo Map': topo--}}
{{--        }).addTo(map);--}}

{{--        // --- Static Legend (always visible) -----}}
{{--        const legend = L.control({ position: 'bottomleft' });--}}
{{--        legend.onAdd = function() {--}}
{{--            const div = L.DomUtil.create('div', 'legend');--}}
{{--            div.innerHTML = `<div class="legend-title fw-semibold">LAND USE LEGEND</div>` +--}}
{{--                Object.entries(USE_CODE_TABLE).map(([code, row]) => `--}}
{{--                            <div class="legend-row">--}}
{{--                              <i style="background:${row.color}; border-color:${row.color}"></i>--}}
{{--                              <span><strong>${row.name}</strong></span>--}}
{{--                            </div>--}}
{{--                            `).join('');--}}
{{--            L.DomEvent.disableClickPropagation(div);--}}
{{--            return div;--}}
{{--        };--}}
{{--        legend.addTo(map);--}}

{{--        // --- Price config -----}}
{{--        const PRICE_PER_SQM   = Number({{ @$priceStructure->price_per_sqm ?? 0 }});--}}
{{--        const APPLICATION_FEE = Number({{ @$applicationFee->amount ?? 0 }});--}}

{{--        let plotsLayer, currentAbort;--}}
{{--        let didCenterOnce = false;--}}

{{--        function formatMoney(n) {--}}
{{--            return Number(n || 0).toLocaleString(undefined, { maximumFractionDigits: 2 });--}}
{{--        }--}}

{{--        function buildUrl() {--}}
{{--            const status  = document.getElementById('statusFilter').value || '';--}}
{{--            const landUse = document.getElementById('landUseFilter')?.value || '';--}}
{{--            const areaId  = document.getElementById('area_id').value;--}}
{{--            if (!areaId) { alert('Please select Plot Area'); throw new Error('Missing area'); }--}}

{{--            const url = new URL(`{{ route('plots.geojson') }}`, window.location.origin);--}}
{{--            url.searchParams.set('area', areaId);--}}
{{--            if (status)  url.searchParams.set('status', status);--}}
{{--            if (landUse) url.searchParams.set('land_use', landUse);--}}
{{--            return url.toString();--}}
{{--        }--}}

{{--        function loadPlots() {--}}
{{--            let url;--}}
{{--            try { url = buildUrl(); } catch { return; }--}}

{{--            if (currentAbort) currentAbort.abort();--}}
{{--            currentAbort = new AbortController();--}}

{{--            const prevCenter = map.getCenter();--}}
{{--            const prevZoom   = map.getZoom();--}}

{{--            fetch(url, { signal: currentAbort.signal })--}}
{{--                .then(r => r.json())--}}
{{--                .then(geojson => {--}}
{{--                    if (plotsLayer) map.removeLayer(plotsLayer);--}}

{{--                    plotsLayer = L.geoJSON(geojson, {--}}
{{--                        style: f => {--}}
{{--                            const p = f.properties || {};--}}
{{--                            const stroke = (STATUS_STYLES[p.status]?.color) || STATUS_STYLES.other.color;--}}
{{--                            const fill   = fillForUseCode(p.use_code);--}}
{{--                            return { color: stroke, weight: 1.5, fillColor: fill, fillOpacity: 1 };--}}
{{--                        },--}}
{{--                        onEachFeature: (feature, layer) => {--}}
{{--                            const p = feature.properties || {};--}}
{{--                            const areaStr = (p.size_sqm != null)--}}
{{--                                ? Number(p.size_sqm).toLocaleString(undefined, { maximumFractionDigits: 2 }) + ' sqm'--}}
{{--                                : '—';--}}
{{--                            //const price = (p.size_sqm != null) ? Number(p.size_sqm) * PRICE_PER_SQM : null;--}}
{{--                            const price = p.price;--}}

{{--                            const html = `--}}
{{--                                          <div class="plot-popup">--}}
{{--                                            <div><strong>${p.plot_code || '—'}</strong></div>--}}
{{--                                            <div>Plot No: <span class="plot-badge">${p.plot_no || '—'}</span></div>--}}
{{--                                            <div>Use: ${p.land_use || '—'}</div>--}}
{{--                                            <div>Area: ${areaStr}</div>--}}
{{--                                            <div>Price: ${price != null ? formatMoney(price) : '—'} TZS</div>--}}
{{--                                            <div>Application Fee: ${formatMoney(APPLICATION_FEE)} TZS</div>--}}
{{--                                            <div>Status: <span class="plot-badge text-uppercase">${p.status || '—'}</span></div>--}}
{{--                                            ${p.status === 'available'--}}
{{--                                ? `<div class="mt-2">--}}
{{--                                                   <a class="btn btn-sm btn-success text-white"--}}
{{--                                                      href="/plot/${encodeURIComponent(p.id)}/booking/check-out">BOOK PLOT</a>--}}
{{--                                                 </div>--}}
{{--                                                 <div class="mt-2">--}}
{{--                                                   <a class="btn btn-sm btn-outline-secondary"--}}
{{--                                                      href="javascript:;" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a>--}}
{{--                                                 </div>`--}}
{{--                                : ''--}}
{{--                            }--}}
{{--                                          </div>`;--}}
{{--                            layer.bindPopup(html);--}}
{{--                            layer.on('mouseover', () => layer.setStyle({ weight: 2 }));--}}
{{--                            layer.on('mouseout',  () => layer.setStyle({ weight: 1 }));--}}
{{--                        }--}}
{{--                    }).addTo(map);--}}

{{--                    const hasFeatures = plotsLayer.getLayers().length > 0;--}}
{{--                    if (hasFeatures) {--}}
{{--                        const b = plotsLayer.getBounds();--}}
{{--                        if (!didCenterOnce && b.isValid()) {--}}
{{--                            map.setView(b.getCenter(), map.getZoom(), { animate: false });--}}
{{--                            didCenterOnce = true;--}}
{{--                        } else {--}}
{{--                            map.setView(prevCenter, prevZoom, { animate: false });--}}
{{--                        }--}}
{{--                    }--}}
{{--                })--}}
{{--                .catch(err => {--}}
{{--                    if (err.name === 'AbortError') return;--}}
{{--                    console.error('Failed to load plots:', err);--}}
{{--                    alert('Failed to load plots. Please try again.');--}}
{{--                });--}}
{{--        }--}}

{{--        // Filters--}}
{{--        $(document).on('change', '#statusFilter', loadPlots);--}}
{{--        $(document).on('change', '#landUseFilter', loadPlots);--}}

{{--        const areaEl = document.getElementById('area_id');--}}
{{--        if (areaEl) {--}}
{{--            areaEl.addEventListener('change', () => {--}}
{{--                didCenterOnce = false;--}}
{{--                loadPlots();--}}
{{--            });--}}
{{--        }--}}

{{--        loadPlots();--}}
{{--    </script>--}}

{{--    <script>--}}
{{--        $('#area_id').css('display','none');--}}

{{--        // --- Base layers -----}}
{{--        const streets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {--}}
{{--            attribution: '&copy; OpenStreetMap contributors', maxNativeZoom: 19, maxZoom: 22--}}
{{--        });--}}
{{--        const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {--}}
{{--            attribution: 'Tiles © Esri — Source: Esri', maxNativeZoom: 19, maxZoom: 22--}}
{{--        });--}}
{{--        const topo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {--}}
{{--            attribution: '© OpenTopoMap, © OSM contributors', maxNativeZoom: 17, maxZoom: 22--}}
{{--        });--}}

{{--        // --- USE_CODE colors -----}}
{{--        const USE_CODE_TABLE = {--}}
{{--            1000: { name: 'Low Density Residential', color: '#ffffb3' },--}}
{{--            1001: { name: 'Medium Density Residential', color: '#ffff00' },--}}
{{--            1002: { name: 'High Density Residential', color: '#e6b800' },--}}
{{--            1003: { name: 'Commercial', color: '#0000ff' },--}}
{{--            1004: { name: 'Commercial Residential', color: '#66b2ff' },--}}
{{--            1005: { name: 'Housing Estate', color: '#ffff99' },--}}
{{--            1006: { name: 'Industry', color: '#9966cc' },--}}
{{--            1007: { name: 'Open Space', color: '#00ff00' },--}}
{{--            1008: { name: 'Petrol Station', color: '#000099' },--}}
{{--            1009: { name: 'Institution', color: '#ff0000' },--}}
{{--            1010: { name: 'Market', color: '#3366cc' },--}}
{{--            1011: { name: 'Cemetery Site', color: '#669999' },--}}
{{--            1012: { name: 'Service Industry', color: '#cc66cc' },--}}
{{--        };--}}
{{--        const FALLBACK_COLOR = '#aaaaaa';--}}

{{--        function fillForUseCode(code) {--}}
{{--            const row = USE_CODE_TABLE[Number(code)];--}}
{{--            return row ? row.color : FALLBACK_COLOR;--}}
{{--        }--}}

{{--        // --- Status stroke colors -----}}
{{--        const STATUS_STYLES = {--}}
{{--            available: { color: '#27ae60' },--}}
{{--            booked:    { color: '#c0392b' },--}}
{{--            reserved:  { color: '#1034a0' },--}}
{{--            agreement: { color: '#e5c44a' },--}}
{{--            other:     { color: '#666666' }--}}
{{--        };--}}

{{--        // --- Map init -----}}
{{--        const map = L.map('map', {--}}
{{--            center: [-6.4946, 38.8006],--}}
{{--            zoom: 15.5,--}}
{{--            minZoom: 3,--}}
{{--            maxZoom: 22,--}}
{{--            layers: [streets]--}}
{{--        });--}}

{{--        L.control.layers({--}}
{{--            'Street View': streets,--}}
{{--            'Satellite View': satellite,--}}
{{--            'Topo Map': topo--}}
{{--        }).addTo(map);--}}

{{--        // --- Pane for plot status pills -----}}
{{--        if (!map.getPane('plotIconsPane')) map.createPane('plotIconsPane');--}}
{{--        map.getPane('plotIconsPane').style.zIndex = 650;--}}
{{--        map.getPane('plotIconsPane').style.pointerEvents = 'none';--}}

{{--        let plotIconLayer = L.layerGroup([], { pane: 'plotIconsPane' }).addTo(map);--}}

{{--        // --- Static Legend -----}}
{{--        const legend = L.control({ position: 'bottomleft' });--}}
{{--        legend.onAdd = function() {--}}
{{--            const div = L.DomUtil.create('div', 'legend');--}}
{{--            div.innerHTML = `<div class="legend-title fw-semibold">LAND USE LEGEND</div>` +--}}
{{--                Object.entries(USE_CODE_TABLE).map(([code, row]) => `--}}
{{--        <div class="legend-row">--}}
{{--          <i style="background:${row.color}; border-color:${row.color}"></i>--}}
{{--          <span><strong>${row.name}</strong></span>--}}
{{--        </div>`).join('') +--}}
{{--                `<div class="legend-title mt-4 fw-semibold">PLOT STATUS LEGEND</div>--}}
{{--         <div class="legend-row"><span class="plot-status-pill available">A</span> Available</div>--}}
{{--         <div class="legend-row"><span class="plot-status-pill booked">B</span> Booked</div>--}}
{{--         <div class="legend-row"><span class="plot-status-pill reserved">R</span> Reserved</div>--}}
{{--         <div class="legend-row"><span class="plot-status-pill agreement">AG</span> Agreement</div>`;--}}
{{--            L.DomEvent.disableClickPropagation(div);--}}
{{--            return div;--}}
{{--        };--}}
{{--        legend.addTo(map);--}}

{{--        // --- Config -----}}
{{--        const PRICE_PER_SQM   = Number({{ @$priceStructure->price_per_sqm ?? 0 }});--}}
{{--        const APPLICATION_FEE = Number({{ @$priceStructure->application_fee ?? 0 }});--}}
{{--        let plotsLayer, currentAbort;--}}
{{--        let didCenterOnce = false;--}}
{{--        const ICON_ZOOM_THRESHOLD = 15;--}}

{{--        // --- Utilities -----}}
{{--        function formatMoney(n) {--}}
{{--            return Number(n || 0).toLocaleString(undefined, { maximumFractionDigits: 2 });--}}
{{--        }--}}

{{--        function buildUrl() {--}}
{{--            const status  = document.getElementById('statusFilter').value || '';--}}
{{--            const landUse = document.getElementById('landUseFilter')?.value || '';--}}
{{--            const areaId  = document.getElementById('area_id').value;--}}
{{--            if (!areaId) { alert('Please select Plot Area'); throw new Error('Missing area'); }--}}

{{--            const url = new URL(`{{ route('plots.geojson') }}`, window.location.origin);--}}
{{--            url.searchParams.set('area', areaId);--}}
{{--            if (status)  url.searchParams.set('status', status);--}}
{{--            if (landUse) url.searchParams.set('land_use', landUse);--}}
{{--            return url.toString();--}}
{{--        }--}}

{{--        // --- Main Loader -----}}
{{--        function loadPlots() {--}}
{{--            let url;--}}
{{--            try { url = buildUrl(); } catch { return; }--}}

{{--            if (currentAbort) currentAbort.abort();--}}
{{--            currentAbort = new AbortController();--}}

{{--            const prevCenter = map.getCenter();--}}
{{--            const prevZoom   = map.getZoom();--}}

{{--            fetch(url, { signal: currentAbort.signal })--}}
{{--                .then(r => r.json())--}}
{{--                .then(geojson => {--}}
{{--                    plotIconLayer.clearLayers();--}}
{{--                    if (plotsLayer) map.removeLayer(plotsLayer);--}}

{{--                    plotsLayer = L.geoJSON(geojson, {--}}
{{--                        style: f => {--}}
{{--                            const p = f.properties || {};--}}
{{--                            const stroke = (STATUS_STYLES[p.status]?.color) || STATUS_STYLES.other.color;--}}
{{--                            const fill   = fillForUseCode(p.use_code);--}}
{{--                            return { color: stroke, weight: 1.5, fillColor: fill, fillOpacity: 1 };--}}
{{--                        },--}}
{{--                        onEachFeature: (feature, layer) => {--}}
{{--                            const p = feature.properties || {};--}}
{{--                            const areaStr = (p.size_sqm != null)--}}
{{--                                ? Number(p.size_sqm).toLocaleString(undefined, { maximumFractionDigits: 2 }) + ' sqm'--}}
{{--                                : '—';--}}
{{--                            const price = (p.size_sqm != null) ? Number(p.size_sqm) * PRICE_PER_SQM : null;--}}

{{--                            const html = `--}}
{{--                        <div class="plot-popup">--}}
{{--                            <div><strong>${p.plot_code || '—'}</strong></div>--}}
{{--                            <div>Plot No: <span class="plot-badge">${p.plot_no || '—'}</span></div>--}}
{{--                            <div>Use: ${p.land_use || '—'}</div>--}}
{{--                            <div>Area: ${areaStr}</div>--}}
{{--                            <div>Price: ${price != null ? formatMoney(price) : '—'} TZS</div>--}}
{{--                            <div>Application Fee: ${formatMoney(APPLICATION_FEE)} TZS</div>--}}
{{--                            <div>Status: <span class="plot-badge text-uppercase">${p.status || '—'}</span></div>--}}
{{--                            ${p.status === 'available'--}}
{{--                                ? `<div class="mt-2">--}}
{{--                                      <a class="btn btn-sm btn-success text-white"--}}
{{--                                         href="/plot/${encodeURIComponent(p.id)}/booking/check-out">BOOK PLOT</a>--}}
{{--                                   </div>--}}
{{--                                   <div class="mt-2">--}}
{{--                                      <a class="btn btn-sm btn-outline-secondary"--}}
{{--                                         href="javascript:;" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a>--}}
{{--                                   </div>`--}}
{{--                                : ''}--}}
{{--                        </div>`;--}}
{{--                            layer.bindPopup(html);--}}
{{--                            layer.on('mouseover', () => layer.setStyle({ weight: 2 }));--}}
{{--                            layer.on('mouseout',  () => layer.setStyle({ weight: 1 }));--}}

{{--                            // ---- place status pill for ALL plots ------}}
{{--                            try {--}}
{{--                                const statusKey = (p.status || 'other').toLowerCase();--}}
{{--                                const STATUS_INITIALS = {--}}
{{--                                    available: 'A',--}}
{{--                                    booked: 'B',--}}
{{--                                    reserved: 'R',--}}
{{--                                    agreement: 'AG',--}}
{{--                                    other: 'O'--}}
{{--                                };--}}
{{--                                let centerLatLng = null;--}}
{{--                                try {--}}
{{--                                    if (feature && feature.geometry) {--}}
{{--                                        const pt = turf.pointOnFeature(feature);--}}
{{--                                        if (pt && pt.geometry && Array.isArray(pt.geometry.coordinates)) {--}}
{{--                                            const [lng, lat] = pt.geometry.coordinates;--}}
{{--                                            centerLatLng = L.latLng(lat, lng);--}}
{{--                                        }--}}
{{--                                    }--}}
{{--                                } catch (tErr) {--}}
{{--                                    console.warn('turf.pointOnFeature failed, fallback to bounds center', tErr);--}}
{{--                                }--}}
{{--                                if (!centerLatLng && layer.getBounds)--}}
{{--                                    centerLatLng = layer.getBounds().getCenter();--}}

{{--                                if (centerLatLng && map.getZoom() >= ICON_ZOOM_THRESHOLD) {--}}
{{--                                    const initials = STATUS_INITIALS[statusKey] || 'O';--}}
{{--                                    const divIcon = L.divIcon({--}}
{{--                                        className: 'plot-status-icon',--}}
{{--                                        html: `<div class="plot-status-pill ${statusKey}">${initials}</div>`,--}}
{{--                                        iconSize: [28, 18],--}}
{{--                                        iconAnchor: [14, 9]--}}
{{--                                    });--}}
{{--                                    const marker = L.marker(centerLatLng, {--}}
{{--                                        icon: divIcon,--}}
{{--                                        interactive: false,--}}
{{--                                        pane: 'plotIconsPane'--}}
{{--                                    });--}}
{{--                                    plotIconLayer.addLayer(marker);--}}
{{--                                }--}}
{{--                            } catch (e) {--}}
{{--                                console.warn('Failed to place status pill', e);--}}
{{--                            }--}}
{{--                        }--}}
{{--                    }).addTo(map);--}}

{{--                    if (map.getZoom() < ICON_ZOOM_THRESHOLD) {--}}
{{--                        plotIconLayer.eachLayer(m => {--}}
{{--                            const el = m.getElement();--}}
{{--                            if (el) el.style.display = 'none';--}}
{{--                        });--}}
{{--                    }--}}

{{--                    const hasFeatures = plotsLayer.getLayers().length > 0;--}}
{{--                    if (hasFeatures) {--}}
{{--                        const b = plotsLayer.getBounds();--}}
{{--                        if (!didCenterOnce && b.isValid()) {--}}
{{--                            map.setView(b.getCenter(), map.getZoom(), { animate: false });--}}
{{--                            didCenterOnce = true;--}}
{{--                        } else {--}}
{{--                            map.setView(prevCenter, prevZoom, { animate: false });--}}
{{--                        }--}}
{{--                    }--}}
{{--                })--}}
{{--                .catch(err => {--}}
{{--                    if (err.name === 'AbortError') return;--}}
{{--                    console.error('Failed to load plots:', err);--}}
{{--                    alert('Failed to load plots. Please try again.');--}}
{{--                });--}}
{{--        }--}}

{{--        // --- Zoom-based show/hide for pills -----}}
{{--        map.on('zoomend', () => {--}}
{{--            const z = map.getZoom();--}}
{{--            plotIconLayer.eachLayer(m => {--}}
{{--                const el = m.getElement();--}}
{{--                if (!el) return;--}}
{{--                el.style.display = z >= ICON_ZOOM_THRESHOLD ? '' : 'none';--}}
{{--            });--}}
{{--        });--}}

{{--        // --- Filters -----}}
{{--        $(document).on('change', '#statusFilter', loadPlots);--}}
{{--        $(document).on('change', '#landUseFilter', loadPlots);--}}

{{--        const areaEl = document.getElementById('area_id');--}}
{{--        if (areaEl) {--}}
{{--            areaEl.addEventListener('change', () => {--}}
{{--                didCenterOnce = false;--}}
{{--                loadPlots();--}}
{{--            });--}}
{{--        }--}}

{{--        loadPlots();--}}
{{--    </script>--}}

    {{--<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>--}}
{{--<script>--}}
{{--    $('#area_id').css('display','none');--}}
{{--    // --- Base layers with realistic native zooms + allow over-zooming -----}}
{{--    const streets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {--}}
{{--        attribution: '&copy; OpenStreetMap contributors',--}}
{{--        maxNativeZoom: 19,--}}
{{--        maxZoom: 22--}}
{{--    });--}}

{{--    const satellite = L.tileLayer(--}}
{{--        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',--}}
{{--        { attribution: 'Tiles © Esri — Source: Esri', maxNativeZoom: 19, maxZoom: 22 }--}}
{{--    );--}}

{{--    const topo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {--}}
{{--        attribution: '© OpenTopoMap, © OSM contributors',--}}
{{--        maxNativeZoom: 17,--}}
{{--        maxZoom: 22--}}
{{--    });--}}

{{--    // --- Status colors/labels -----}}
{{--    const STATUS_STYLES = {--}}
{{--        available: { label: 'Available',    color: '#27ae60' },--}}
{{--        booked:    { label: 'Booked',       color: '#c0392b' },--}}
{{--        reserved:  { label: 'Reserved',     color: '#1034a0' },--}}
{{--        agreement: { label: 'On Agreement', color: '#e5c44a' },--}}
{{--        other:     { label: 'Other',        color: '#666666' }--}}
{{--    };--}}

{{--    // --- Map init -----}}
{{--    const map = L.map('map', {--}}
{{--        center: [-6.4946, 38.8006],--}}
{{--        zoom: 15.5,--}}
{{--        minZoom: 3,--}}
{{--        maxZoom: 22,--}}
{{--        zoomControl: true,--}}
{{--        scrollWheelZoom: true,--}}
{{--        layers: [streets]--}}
{{--    });--}}

{{--    L.control.layers(--}}
{{--        { 'Street View': streets, 'Satellite View': satellite, 'Topo Map': topo }--}}
{{--    ).addTo(map);--}}

{{--    // --- Legend -----}}
{{--    const legend = L.control({ position: 'bottomright' });--}}
{{--    legend.onAdd = function () {--}}
{{--        const div = L.DomUtil.create('div', 'legend');--}}
{{--        div.innerHTML =--}}
{{--            `<div class="legend-title">Plot Status</div>` +--}}
{{--            Object.entries(STATUS_STYLES)--}}
{{--                .filter(([k]) => k !== 'other')--}}
{{--                .map(([k, s]) =>--}}
{{--                    `<div class="legend-row" data-status="${k}">--}}
{{--                       <i style="background:${s.color}; border-color:${s.color}"></i>--}}
{{--                       <span>${s.label}</span>--}}
{{--                     </div>`--}}
{{--                ).join('');--}}
{{--        L.DomEvent.disableClickPropagation(div);--}}
{{--        return div;--}}
{{--    };--}}
{{--    legend.addTo(map);--}}

{{--    // --- Price config -----}}
{{--    const PRICE_PER_SQM   = Number({{ @$priceStructure->price_per_sqm ?? 0 }});--}}
{{--    const APPLICATION_FEE = Number({{ @$priceStructure->application_fee ?? 0 }});--}}

{{--    // --- Plots layer + first-load behavior -----}}
{{--    let plotsLayer;--}}
{{--    let didCenterOnce = false; // we will only re-center (not re-zoom) once on first load--}}
{{--    let currentAbort;--}}

{{--    function formatMoney(n) {--}}
{{--        return Number(n || 0).toLocaleString(undefined, { maximumFractionDigits: 2 });--}}
{{--    }--}}

{{--    function updateLegendHighlight() {--}}
{{--        const selected = document.getElementById('statusFilter').value || '';--}}
{{--        document.querySelectorAll('.legend .legend-row').forEach(row => {--}}
{{--            const isActive = selected && row.dataset.status === selected;--}}
{{--            row.style.opacity = selected ? (isActive ? '1' : '.45') : '1';--}}
{{--            row.classList.toggle('active', isActive);--}}
{{--        });--}}
{{--    }--}}

{{--    function loadPlots() {--}}
{{--        const status = document.getElementById('statusFilter').value;--}}
{{--        const areaId = document.getElementById('area_id').value;--}}
{{--        if (!areaId) { alert('Please select Plot Area'); return; }--}}

{{--        const url = status--}}
{{--            ? `{{ route('plots.geojson') }}?status=${encodeURIComponent(status)}&area=${areaId}`--}}
{{--            : `{{ route('plots.geojson') }}?area=${areaId}`;--}}

{{--        // cancel any previous in-flight request--}}
{{--        if (currentAbort) currentAbort.abort();--}}
{{--        currentAbort = new AbortController();--}}

{{--        // remember current view so filters don’t change it--}}
{{--        const prevCenter = map.getCenter();--}}
{{--        const prevZoom   = map.getZoom();--}}

{{--        fetch(url, { signal: currentAbort.signal })--}}
{{--            .then(r => r.json())--}}
{{--            .then(geojson => {--}}
{{--                if (plotsLayer) map.removeLayer(plotsLayer);--}}

{{--                plotsLayer = L.geoJSON(geojson, {--}}
{{--                    style: f => {--}}
{{--                        const s = (f.properties || {}).status;--}}
{{--                        const color = (STATUS_STYLES[s]?.color) || STATUS_STYLES.other.color;--}}
{{--                        return { color, weight: 1, fillOpacity: 0.5 };--}}
{{--                    },--}}
{{--                    onEachFeature: (feature, layer) => {--}}
{{--                        const p = feature.properties || {};--}}
{{--                        const areaStr = (p.size_sqm != null)--}}
{{--                            ? Number(p.size_sqm).toLocaleString(undefined, { maximumFractionDigits: 2 }) + ' sqm'--}}
{{--                            : '—';--}}

{{--                        const price = (p.size_sqm != null) ? Number(p.size_sqm) * PRICE_PER_SQM : null;--}}

{{--                        const html = `--}}
{{--                                        <div class="plot-popup">--}}
{{--                                          <div><strong>${p.plot_code || '—'}</strong></div>--}}
{{--                                          <div>Plot No: <span class="plot-badge">${p.plot_no || '—'}</span></div>--}}
{{--                                          <div>Use: ${p.land_use || '—'}</div>--}}
{{--                                          <div>Area: ${areaStr}</div>--}}
{{--                                          <div>Price: ${price != null ? formatMoney(price) : '—'} TZS</div>--}}
{{--                                          <div>Application Fee: ${formatMoney(APPLICATION_FEE)} TZS</div>--}}
{{--                                          <div>Status: <span class="plot-badge text-uppercase">${p.status || '—'}</span></div>--}}
{{--                                          ${p.status === 'available'--}}
{{--                                                        ? `<div class="mt-2">--}}
{{--                                                             <a class="btn btn-sm btn-success text-white"--}}
{{--                                                                href="/plot/${encodeURIComponent(p.id)}/booking/check-out">BOOK PLOT</a>--}}
{{--                                                           </div>--}}
{{--                                                            <div class="mt-2">--}}
{{--                                                             <a class="btn btn-sm btn-outline-secondary"--}}
{{--                                                                href="javascript:;"  data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a>--}}
{{--                                                           </div>`--}}
{{--                                                        : ''--}}
{{--                                                    }--}}
{{--                                        </div>`;--}}
{{--                        layer.bindPopup(html);--}}
{{--                        layer.on('mouseover', () => layer.setStyle({ weight: 2 }));--}}
{{--                        layer.on('mouseout',  () => layer.setStyle({ weight: 1 }));--}}
{{--                    }--}}
{{--                }).addTo(map);--}}

{{--                // --- Keep initial zoom. On the very first data load, only recenter. -----}}
{{--                const hasFeatures = plotsLayer.getLayers().length > 0;--}}
{{--                if (hasFeatures) {--}}
{{--                    const b = plotsLayer.getBounds();--}}
{{--                    if (!didCenterOnce && b.isValid()) {--}}
{{--                        // recenter to plots but KEEP current zoom exactly--}}
{{--                        map.setView(b.getCenter(), map.getZoom(), { animate: false });--}}
{{--                        didCenterOnce = true;--}}
{{--                    } else {--}}
{{--                        // for subsequent loads/filter changes, preserve previous view--}}
{{--                        map.setView(prevCenter, prevZoom, { animate: false });--}}
{{--                    }--}}
{{--                }--}}

{{--                updateLegendHighlight();--}}
{{--            })--}}
{{--            .catch(err => {--}}
{{--                if (err.name === 'AbortError') return;--}}
{{--                console.error('Failed to load plots:', err);--}}
{{--                alert('Failed to load plots. Please try again.');--}}
{{--            });--}}
{{--    }--}}

{{--    // --- Wire up filters -----}}
{{--    // document.getElementById('statusFilter').addEventListener('change', () => {--}}
{{--    //     loadPlots();--}}
{{--    //     updateLegendHighlight();--}}
{{--    // });--}}
{{--    $(document).on('change', '#statusFilter', function () {--}}
{{--        //alert($(this).val())--}}
{{--        loadPlots();--}}
{{--        updateLegendHighlight();--}}
{{--    })--}}

{{--    // If area changes, just recenter once again (still keep zoom)--}}
{{--    const areaEl = document.getElementById('area_id');--}}
{{--    if (areaEl) {--}}
{{--        areaEl.addEventListener('change', () => {--}}
{{--            didCenterOnce = false; // allow one recenter for the new area--}}
{{--            loadPlots();--}}
{{--        });--}}
{{--    }--}}

{{--    // Initial load--}}
{{--    loadPlots();--}}
{{--</script>--}}
@endsection

@include('website.footer')
