<div class="sec-5-about pt-65 pb-65">
                    <div class="at-brand-scroll carouselTicker carouselTicker-right">
                        <ul class="at-brand-scroll-wrap d-flex justify-content-center gap-2 carouselTicker__list">
                            @foreach (($g['g1'] ?? []) as $it)<li class="at-brand-item">
                                <div class="brand">
                                    <span class="brand-logo-slide" data-logo="{{ $it['t1'] }}"><img decoding="async" class="dark-mode-invert" src="{{ cms_url($it['t2']) }}" alt="{{ $it['t3'] }}"></span>
                                    <span class="brand-logo-slide" data-logo="{{ $it['t4'] }}"><img decoding="async" class="dark-mode-invert" src="{{ cms_url($it['t5']) }}" alt="{{ $it['t6'] }}"></span>
                                    <span class="brand-logo-slide" data-logo="{{ $it['t7'] }}"><img decoding="async" class="dark-mode-invert" src="{{ cms_url($it['t8']) }}" alt="{{ $it['t9'] }}"></span>
                                </div>
                            </li>@endforeach
                        </ul>
                    </div>
                </div>
