<div class="sec-3-about bg-neutral-50 pt-120 pb-120">
                    <div class="container">
                        <div class="row align-items-end">
                            <div class="col-lg-3 col-md-6">
                                <h2 class="h1 fw-500 fz-ds-1 mb-0">{{ $s['s1'] }}</h2>
                            </div>
                            <div class="col-lg-3 col-md-4 ms-auto mb-lg-4 d-flex justify-content-lg-end">
                                <div class="at-btn-group at-btn-group-transparent at_fade_anim" data-delay=".5" data-fade-from="bottom" data-ease="bounce">
                                    <a class="at-btn-circle" href="{{ cms_url($s['s2']) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M5.00013 13.9999L5 5.00003L7 5L7.0001 11.9999L17.1719 12L13.2222 8.05027L14.6364 6.63606L21.0003 13L14.6364 19.364L13.2222 17.9497L17.1719 14L5.00013 13.9999Z" fill="currentColor" />
                                        </svg>
                                    </a>
                                    <a class="at-btn z-index-1" href="{{ cms_url($s['s3']) }}">{{ $s['s4'] }}</a>
                                    <a class="at-btn-circle" href="{{ cms_url($s['s5']) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M5.00013 13.9999L5 5.00003L7 5L7.0001 11.9999L17.1719 12L13.2222 8.05027L14.6364 6.63606L21.0003 13L14.6364 19.364L13.2222 17.9497L17.1719 14L5.00013 13.9999Z" fill="currentColor" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="row pt-120">
                            <div class="col-12">
                                @foreach (($g['g1'] ?? []) as $it)<div class="card-award style-1 scroll-move-up" data-img-award="{{ $it['t1'] }}">
                                    <a href="{{ cms_url($it['t2']) }}" target="_blank" class="card-award-link">
                                        <span class="card-award-date">{{ $it['t3'] }}</span>
                                        <div class="card-award-content">
                                            <div class="card-award-image">
                                                <img src="{{ cms_url($it['t4']) }}" alt="{{ $it['t5'] }}" class="w-100 h-100" />
                                            </div>
                                            <h3 class="h6 card-award-title mb-0">{{ $it['t6'] }}</h3>
                                        </div>
                                        <h4 class="h6 card-award-web-excellence mb-0">{{ $it['t7'] }}</h4>

                                        <div class="card-award-meta">
                                            <span class="card-award-url fz-font-lg">{{ $it['t8'] }}</span>
                                        </div>
                                        <div class="card-award-icon ms-auto">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 13 13" fill="none">
                                                <path d="M10.0208 3.41421L1.41421 12.0208L0 10.6066L8.60659 2H1.02082V0H12.0208V11H10.0208V3.41421Z" fill="currentColor" />
                                            </svg>
                                        </div>
                                    </a>
                                </div>@endforeach
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-7 col-12 ms-auto pt-80">
                                <div class="award-description d-flex gap-5">
                                    <div class="icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="83" height="83" viewBox="0 0 83 83" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M41.5 0H0L41.5 41.5H0L41.5 83H83L41.5 41.5H83L41.5 0Z" fill="currentColor" />
                                        </svg>
                                    </div>
                                    <div class="content">
                                        <h5 class="revert-text mb-0 reveal-text">{{ $s['s6'] }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
