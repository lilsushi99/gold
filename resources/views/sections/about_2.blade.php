<div class="home-2-section-9 at-item-anime-area">
                    <div class="container pt-100 pb-100">
                        <div class="row justify-content-center">
                            <div class="col-lg-4 col-md-6 col-6 text-center">
                                <h2 class="h1 fz-ds-1 fw-500 mb-0 text-nowrap">{{ $s['s1'] }}<span class="odometer" data-count="{{ $s['s2'] }}"></span>{{ $s['s3'] }}</h2>
                                <h3 class="h6 fw-500">{{ $s['s4'] }} <br> {{ $s['s5'] }}</h3>
                            </div>
                            @foreach (($g['g1'] ?? []) as $it)<div class="col-lg-4 col-md-6 col-6 text-center">
                                <h2 class="h1 fz-ds-1 fw-500 mb-0 text-nowrap"><span class="odometer" data-count="{{ $it['t1'] }}"></span>{{ $it['t2'] }}</h2>
                                <h3 class="h6 fw-500">{{ $it['t3'] }} <br> {{ $it['t4'] }}</h3>
                            </div>@endforeach
                        </div>
                    </div>
                </div>
