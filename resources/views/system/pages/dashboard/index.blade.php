@include('system.pages.staff_header')

<!--page-wrapper-->
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            @canPerm('dashboard.view')
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <form class="filter_form" method="post">
                                @csrf
                                <div class="row g-2 date_filter_inputs">
                                    <div class="col-md-5">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text text-uppercase" id="inputGroup-sizing-sm">Area</span>
                                            <select name="plot_area" class="form-select plot_area" id="plot_area">
                                                <option value="">All Areas</option>
                                                @if($areas->count())
                                                    @foreach($areas as $area)
                                                        <option value="{{ $area->id }}">{{ $area->name }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text text-uppercase" id="inputGroup-sizing-sm">From</span>
                                            <input type="date" name="start_date" value="{{ now()->startOfMonth()->format('Y-m-d') }}" class="form-control start_date" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text text-uppercase" id="inputGroup-sizing-sm">To</span>
                                            <input type="date" name="end_date" value="{{ now()->endOfMonth()->format('Y-m-d') }}" class="form-control end_date" required>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <button type="submit" class="btn btn-sm border border-1"><i class="bx bx-search"></i> </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endcanPerm

            <div class="row dashboard_contents"></div>
            <!--end row-->
        </div>
    </div>
    <!--end page-content-wrapper-->
</div>
@canPerm('dashboard.view')
@section('scripts')
    <script src="{{ asset('assets2/plugins/chartjs/chart.min.js') }}"></script>
    <script>
        let salesChart;
        const resultContent = $('.dashboard_contents');
        $('.filter_form').submit(function (e) {
            e.preventDefault();
            resultContent.html(refreshingDashboard());
            fetch('/dashboard/filter-stats', {
                method: 'POST',
                body: $(this).serialize(),
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.text())
                .then(data => {
                    resultContent.html(data);
                    loadSalesChart();
                })
                .catch(error => {
                    console.error('Error loading content:', error);
                    resultContent.html('<p class="text-danger fw-semibold">Error loading content.</p>');
                });
        })

        function initializeStats(){
            resultContent.html(refreshingDashboard());
            fetch('/dashboard/all-time-stats', {
                method: 'POST',
                body: $('.filter_form').serialize(),
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.text())
                .then(data => {
                    resultContent.html(data);
                    loadSalesChart()
                })
                .catch(error => {
                    console.error('Error loading content:', error);
                    resultContent.html('<p class="text-danger fw-semibold">Error loading content.</p>');
                });
        }

        function loadSalesChart() {
            let fromDate = document.querySelector('.start_date').value;
            let toDate = document.querySelector('.end_date').value;
            let area = document.querySelector('.plot_area').value;
            //alert(`Start Date : ${fromDate}\nEnd Date : ${toDate}\nPlot Area : ${area}`); return

            const ctx = document.getElementById('salesChart').getContext('2d');
            var gradientStroke1 = ctx.createLinearGradient(0, 0, 0, 300);
            gradientStroke1.addColorStop(0, '#009efd');
            gradientStroke1.addColorStop(1, '#2af598');

            var gradientStroke2 = ctx.createLinearGradient(0, 0, 0, 300);
            gradientStroke2.addColorStop(0, '#7928ca');
            gradientStroke2.addColorStop(1, '#ff0080');

            var gradientStroke3 = ctx.createLinearGradient(0, 0, 0, 300);
            gradientStroke3.addColorStop(0, '#ff8359');
            gradientStroke3.addColorStop(1, '#ffdf40');

            let url = `{{ route('chart.sales') }}?start_date=${fromDate}&end_date=${toDate}`;
            if(area){
                url += `&plot_area=${area}`
            }

            fetch(url)
                .then(res => res.json())
                .then(({ labels, datasets }) => {
                    //const colors = ['#4ade80', '#60a5fa']; // sales = green, orders = blue
                    const colors = [gradientStroke1, gradientStroke3, gradientStroke2]; // revenue = gradientStroke1, collections = gradientStroke3, plots = gradientStroke2

                    const chartData = {
                        labels,
                        datasets: datasets.map((ds, index) => ({
                            label: ds.label,
                            data: ds.data,
                            backgroundColor: colors[index % colors.length],
                            borderColor: colors[index % colors.length],
                            borderRadius: 20,
                            borderWidth: 0
                        }))
                    };

                    const config = {
                        type: 'bar',
                        data: chartData,
                        options: {
                            responsive: true,
                            //maintainAspectRatio: false,
                            barPercentage: 0.7,
                            categoryPercentage: 0.45,
                            plugins: {
                                legend: {
                                    maxWidth: 20,
                                    boxHeight: 20,
                                    display: true,
                                    position: 'bottom'
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(ctx) {
                                            const val = ctx.raw || 0;
                                            const label = ctx.dataset.label;

                                            if (label === 'Revenue') {
                                                return `${label}: TZS ${val.toLocaleString()}`;
                                            } else if (label === 'Collections') {
                                                return `${label}: TZS ${val.toLocaleString()}`;
                                            } else if (label === 'Sold Plots') {
                                                return `${label}: ${val.toLocaleString()}`;
                                            }

                                            return `${label}: ${val}`;
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: { stacked: false, beginAtZero: true },
                                y: {
                                    stacked: false,
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value, index, ticks) {
                                            // If the first dataset is Revenue, format with TZS
                                            const isRevenueFirst = salesChart?.data?.datasets?.[0]?.label === 'Revenue';
                                            return isRevenueFirst ? 'TZS ' + value.toLocaleString() : value.toLocaleString();
                                        }
                                    }
                                }
                            }
                        }
                    };

                    if (salesChart) salesChart.destroy();
                    salesChart = new Chart(ctx, config);
                });
        }

        initializeStats()
    </script>
@endsection
@endcanPerm
@include('system.pages.all_footer')
