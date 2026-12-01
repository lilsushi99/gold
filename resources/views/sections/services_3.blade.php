<div class="sec-5-about pt-65 pb-65 pt-0">
                    
                    <div class="mg-gallery-area fix">
                        <div class="container-fluid container-2200">
                            <div class="at-gallery-wrapper">
                                <div class="row gx-30">
                                    @foreach (($g['g1'] ?? []) as $it)<div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                        <div class="at-gallery-item-wrapper" data-speed="{{ $it['t1'] }}">
                                            <div class="at-gallery-item mb-30">
                                                <a href="{{ cms_url($it['t2']) }}"><img class="w-100" src="{{ cms_url($it['t3']) }}" alt="{{ $it['t4'] }}"></a>
                                            </div>
                                            <div class="{{ $it['t5'] }}">
                                                <a href="{{ cms_url($it['t6']) }}"><img class="w-100" src="{{ cms_url($it['t7']) }}" alt="{{ $it['t8'] }}"></a>
                                            </div>
                                            <div class="at-gallery-item mb-30">
                                                <a href="{{ cms_url($it['t9']) }}"><img class="w-100" src="{{ cms_url($it['t10']) }}" alt="{{ $it['t11'] }}"></a>
                                            </div>
                                            <div class="at-gallery-item mb-30">
                                                <a href="{{ cms_url($it['t12']) }}"><img class="w-100" src="{{ cms_url($it['t13']) }}" alt="{{ $it['t14'] }}"></a>
                                            </div>
                                            <div class="at-gallery-item mb-30">
                                                <a href="{{ cms_url($it['t15']) }}"><img class="w-100" src="{{ cms_url($it['t16']) }}" alt="{{ $it['t17'] }}"></a>
                                            </div>
                                            <div class="at-gallery-item mb-30">
                                                <a href="{{ cms_url($it['t18']) }}"><img class="w-100" src="{{ cms_url($it['t19']) }}" alt="{{ $it['t20'] }}"></a>
                                            </div>
                                        </div>
                                    </div>@endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
