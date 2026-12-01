<div class="sec-2-404 pb-20">
                    <div class="container">
                        <div class="client-capsule-wrapper-box" data-t-throwable-scene="true" style="translate: none; rotate: none; scale: none; transform: translate(0px); opacity: 1; cursor: none;">
                            <div class="client-capsule-wrapper">
                                <p data-t-throwable-el="">
                                    <span class="client-box bg-neutral-500">
                                        <img class="invert-1" src="{{ cms_url($s['s1']) }}" alt="{{ $s['s2'] }}">
                                    </span>
                                </p>
                                @foreach (($g['g1'] ?? []) as $it)<p data-t-throwable-el="">
                                    <span class="client-box">
                                        <img class="invert-1" src="{{ cms_url($it['t1']) }}" alt="{{ $it['t2'] }}">
                                    </span>
                                </p>@endforeach
                                <p data-t-throwable-el="">
                                    <span class="client-box bg-neutral-500">
                                        <img class="invert-1" src="{{ cms_url($s['s3']) }}" alt="{{ $s['s4'] }}">
                                    </span>
                                </p>
                                @foreach (($g['g2'] ?? []) as $it)<p data-t-throwable-el="">
                                    <span class="client-box">
                                        <img class="invert-1" src="{{ cms_url($it['t1']) }}" alt="{{ $it['t2'] }}">
                                    </span>
                                </p>@endforeach
                                <p data-t-throwable-el="">
                                    <span class="client-box bg-neutral-500">
                                        <img class="invert-1" src="{{ cms_url($s['s5']) }}" alt="{{ $s['s6'] }}">
                                    </span>
                                </p>
                                @foreach (($g['g3'] ?? []) as $it)<p data-t-throwable-el="">
                                    <span class="client-box">
                                        <img class="invert-1" src="{{ cms_url($it['t1']) }}" alt="{{ $it['t2'] }}">
                                    </span>
                                </p>@endforeach
                            </div>
                        </div>
                    </div>
                </div>
