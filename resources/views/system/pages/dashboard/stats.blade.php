@canPerm('dashboard.view')
<div class="col-12 col-lg-4">
    <div class="card radius-15 bg-primary">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h2 class="mb-0 text-white">{{ moneyUnit($totalDues->total_amount ?: 0) }} <i class='bx bxs-up-arrow-alt font-14 text-white'></i> </h2>
                </div>
                <div class="ms-auto font-35 text-white"><i class="bx bx-coin"></i>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div>
                    <p class="mb-0 text-white"> Total Revenue</p>
                </div>
                <div class="ms-auto font-14 text-white">Tsh</div>
            </div>
        </div>
    </div>
</div>
<div class="col-12 col-lg-4">
    <div class="card radius-15 bg-success">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h2 class="mb-0 text-white">{{ moneyUnit($totalDues->total_paid ?: 0) }} <i class='bx bxs-up-arrow-alt font-14 text-white'></i> </h2>
                </div>
                <div class="ms-auto font-35 text-white"><i class="bx bx-coin"></i>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div>
                    <p class="mb-0 text-white"> Total Collected</p>
                </div>
                <div class="ms-auto font-14 text-white">Tsh</div>
            </div>
        </div>
    </div>
</div>
<div class="col-12 col-lg-4">
    <div class="card radius-15 bg-rose">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h2 class="mb-0 text-white">{{ moneyUnit($totalDues->total_balance ?: 0) }} <i class='bx bxs-up-arrow-alt font-14 text-white'></i> </h2>
                </div>
                <div class="ms-auto font-35 text-white"><i class="bx bx-coin"></i>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div>
                    <p class="mb-0 text-white"> Total Due</p>
                </div>
                <div class="ms-auto font-14 text-white">Tsh</div>
            </div>
        </div>
    </div>
</div>
<div class="col-12 col-lg-4">
    <div class="card radius-15 bg-voilet">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h2 class="mb-0 text-white">{{ numberUnit($totalPlots ?: 0) }} <i class='bx bxs-up-arrow-alt font-14 text-white'></i> </h2>
                </div>
                <div class="ms-auto font-35 text-white"><i class="bx bx-building"></i>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div>
                    <p class="mb-0 text-white">Total Plots</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-12 col-lg-4">
    <div class="card radius-15 bg-primary-blue">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h2 class="mb-0 text-white">{{ numberUnit($bookedPlots ?: 0) }} <i class='bx bxs-up-arrow-alt font-14 text-white'></i> </h2>
                </div>
                <div class="ms-auto font-35 text-white"><i class="bx bx-building"></i>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div>
                    <p class="mb-0 text-white">Sold Plots</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-12 col-lg-4">
    <div class="card radius-15 bg-sunset">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h2 class="mb-0 text-white">{{ numberUnit($availablePlots ?: 0) }} <i class='bx bxs-up-arrow-alt font-14 text-white'></i> </h2>
                </div>
                <div class="ms-auto font-35 text-white"><i class="bx bx-building"></i>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div>
                    <p class="mb-0 text-white">Available Plots</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-12 col-lg-4">
    <div class="card radius-15 bg-dribbble">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h2 class="mb-0 text-white">{{ numberUnit($reservedPlots ?: 0) }} <i class='bx bxs-up-arrow-alt font-14 text-white'></i> </h2>
                </div>
                <div class="ms-auto font-35 text-white"><i class="bx bx-building"></i>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div>
                    <p class="mb-0 text-white">Reserved Plots</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-12 col-lg-4">
    <div class="card radius-15 bg-dribbble">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h2 class="mb-0 text-white">{{ numberUnit($onAgreement ?: 0) }} <i class='bx bxs-up-arrow-alt font-14 text-white'></i> </h2>
                </div>
                <div class="ms-auto font-35 text-white"><i class="bx bx-building"></i>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div>
                    <p class="mb-0 text-white">On Agreement</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-12 col-lg-4">
    <div class="card radius-15 bg-wall">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h2 class="mb-0 text-white">{{ numberUnit($customers ?: 0) }} <i class='bx bxs-up-arrow-alt font-14 text-white'></i> </h2>
                </div>
                <div class="ms-auto font-35 text-white"><i class="bx bx-group"></i>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div>
                    <p class="mb-0 text-white">Total Customers</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-12 col-lg-12">
    <div class="card radius-15">
        <div class="card-header border-bottom-0">
            <div class="d-lg-flex align-items-center">
                <div>
                    <h5 class="mb-2 mb-lg-0">Sales Update</h5>
                </div>
                <div class="ms-lg-auto mb-2 mb-lg-0">
{{--                    <div class="btn-group-round">--}}
{{--                        <div class="btn-group">--}}
{{--                            <button type="button" class="btn btn-white">Daily</button>--}}
{{--                            <button type="button" class="btn btn-white">Weekly</button>--}}
{{--                            <button type="button" class="btn btn-white">Monthly</button>--}}
{{--                        </div>--}}
{{--                    </div>--}}
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="rounded border-1 shadow-sm p-4">
                <canvas id="salesChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="col-12 col-lg-12 d-flex">
    <div class="card radius-15 w-100">
        <div class="card-body">
            <div class="d-lg-flex align-items-center">
                <div><h5 class="mb-4">Top Land Uses <small class="text-muted">(sold/total)</small></h5></div>
            </div>
            @if($categories->count())
                @php
                    // Build an array with calculated data
                    $categoryData = $categories->map(function($category) {
                        $totalPlots = \App\Models\Plot::where('category_id', $category->id)->count();
                        $soldPlots = \App\Models\Plot::where([
                            'category_id' => $category->id,
                            'status' => 'booked'
                        ])->count();

                        $soldPercent = $totalPlots > 0 ? ($soldPlots / $totalPlots) * 100 : 0;

                        if ($soldPercent > 0 && $soldPercent <= 60){
                            $bg = 'bg-success';
                        } elseif ($soldPercent > 60 && $soldPercent <= 90){
                            $bg = 'bg-light-danger';
                        } elseif ($soldPercent > 90 && $soldPercent <= 100){
                            $bg = 'bg-danger';
                        } else {
                            $bg = '';
                        }

                        return (object)[
                            'name' => $category->name,
                            'totalPlots' => $totalPlots,
                            'soldPlots' => $soldPlots,
                            'soldPercent' => $soldPercent,
                            'bg' => $bg,
                        ];
                    });

                    // Sort by highest sold percentage
                    $categoryData = $categoryData->sortByDesc('soldPercent');
                @endphp

                @foreach($categoryData as $data)
                    <div class="progress-wrapper mb-4">
                        <p class="mb-1">
                            {{ $data->name }} ({{ $data->soldPlots }}/{{ $data->totalPlots }})
                            <span class="float-end">{{ number_format($data->soldPercent) }}%</span>
                        </p>
                        <div class="progress radius-15" style="height:5px;">
                            <div class="progress-bar {{ $data->bg }}" role="progressbar" style="width: {{ $data->soldPercent }}%"></div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endcanPerm
