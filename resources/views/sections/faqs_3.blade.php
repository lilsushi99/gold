<div class="sec-3-faqs p-relative z-n1 pb-100">
                    <div class="scroll-section">
                        <div class="wrapper">
                            <div class="item bg-neutral-0 d-block">
                                <div class="pt-100 border-top-100">
                                    <div class="container">
                                        <div class="row g-4">
                                            <div class="col-lg-4 h-100">
                                                <span class="at-btn common-black text-uppercase bg-transparent mb-10 rounded-0 p-0">
                                                    <span class="text-uppercase">
                                                        <span class="text-1">{{ $s['s1'] }}</span>
                                                        <span class="text-2">{{ $s['s2'] }}</span>
                                                    </span>
                                                    <i>
                                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor" />
                                                        </svg>
                                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor" />
                                                        </svg>
                                                    </i>
                                                </span>
                                                <h3 class="reveal-text">{{ $s['s3'] }}</h3>
                                                <h4 class="h6 fw-500 mb-0 fz-font-lg">{{ $s['s4'] }}</h4>

                                                <div class="section-title-pin"></div>
                                            </div>
                                            <div class="col-lg-7 offset-lg-1 p-relative">
                                                <div class="accordion p-relative z-index-3" id="accordionFaq1">
                                                    <div class="at-faq-item bg-neutral-0 border-100 rounded-4">
                                                        <div class="at-faq-header d-flex gap-2">
                                                            <div class="box-number">
                                                                <span class="at-faq-number">{{ $s['s5'] }}</span>
                                                            </div>
                                                            <button class="at-faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq1-1" aria-expanded="true" aria-controls="collapseFaq1-1">{{ $s['s6'] }}</button>
                                                        </div>
                                                        <div id="collapseFaq1-1" class="at-faq-collapse collapse show" data-bs-parent="#accordionFaq1">
                                                            <div class="at-faq-body">
                                                                <p>{{ $s['s7'] }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @foreach (($g['g1'] ?? []) as $it)<div class="at-faq-item bg-neutral-0 border-100 rounded-4">
                                                        <div class="at-faq-header d-flex gap-2">
                                                            <div class="box-number">
                                                                <span class="at-faq-number">{{ $it['t1'] }}</span>
                                                            </div>
                                                            <button class="at-faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="{{ $it['t2'] }}" aria-expanded="false" aria-controls="{{ $it['t3'] }}">{{ $it['t4'] }}</button>
                                                        </div>
                                                        <div id="{{ $it['t5'] }}" class="at-faq-collapse collapse" data-bs-parent="#accordionFaq1">
                                                            <div class="at-faq-body">
                                                                <p>{{ $it['t6'] }}</p>
                                                            </div>
                                                        </div>
                                                    </div>@endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item bg-neutral-0 d-block">
                                <div class="pt-100 border-top-100">
                                    <div class="container">
                                        <div class="row g-4">
                                            <div class="col-lg-4 h-100">
                                                <span class="at-btn common-black text-uppercase bg-transparent mb-10 rounded-0 p-0">
                                                    <span class="text-uppercase">
                                                        <span class="text-1">{{ $s['s8'] }}</span>
                                                        <span class="text-2">{{ $s['s9'] }}</span>
                                                    </span>
                                                    <i>
                                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor" />
                                                        </svg>
                                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor" />
                                                        </svg>
                                                    </i>
                                                </span>
                                                <h3 class="reveal-text">
                                                    {{ $s['s10'] }} <br>
                                                    {{ $s['s11'] }}
                                                </h3>
                                                <h4 class="h6 fw-500 mb-0 fz-font-lg">{{ $s['s12'] }}</h4>

                                                <div class="section-title-pin"></div>
                                            </div>
                                            <div class="col-lg-7 offset-lg-1 p-relative">
                                                <div class="accordion p-relative z-index-3" id="accordionFaq2">
                                                    <div class="at-faq-item bg-neutral-0 border-100 rounded-4">
                                                        <div class="at-faq-header d-flex gap-2">
                                                            <div class="box-number">
                                                                <span class="at-faq-number">{{ $s['s13'] }}</span>
                                                            </div>
                                                            <button class="at-faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq2-1" aria-expanded="true" aria-controls="collapseFaq2-1">{{ $s['s14'] }}</button>
                                                        </div>
                                                        <div id="collapseFaq2-1" class="at-faq-collapse collapse show" data-bs-parent="#accordionFaq2">
                                                            <div class="at-faq-body">
                                                                <p>{{ $s['s15'] }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @foreach (($g['g2'] ?? []) as $it)<div class="at-faq-item bg-neutral-0 border-100 rounded-4">
                                                        <div class="at-faq-header d-flex gap-2">
                                                            <div class="box-number">
                                                                <span class="at-faq-number">{{ $it['t1'] }}</span>
                                                            </div>
                                                            <button class="at-faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="{{ $it['t2'] }}" aria-expanded="false" aria-controls="{{ $it['t3'] }}">{{ $it['t4'] }}</button>
                                                        </div>
                                                        <div id="{{ $it['t5'] }}" class="at-faq-collapse collapse" data-bs-parent="#accordionFaq2">
                                                            <div class="at-faq-body">
                                                                <p>{{ $it['t6'] }}</p>
                                                            </div>
                                                        </div>
                                                    </div>@endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item bg-neutral-0 d-block">
                                <div class="pt-100 border-top-100">
                                    <div class="container">
                                        <div class="row g-4">
                                            <div class="col-lg-4 h-100">
                                                <span class="at-btn common-black text-uppercase bg-transparent mb-10 rounded-0 p-0">
                                                    <span class="text-uppercase">
                                                        <span class="text-1">{{ $s['s16'] }}</span>
                                                        <span class="text-2">{{ $s['s17'] }}</span>
                                                    </span>
                                                    <i>
                                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor" />
                                                        </svg>
                                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor" />
                                                        </svg>
                                                    </i>
                                                </span>
                                                <h3 class="reveal-text">{{ $s['s18'] }}</h3>
                                                <h4 class="h6 fw-500 mb-0 fz-font-lg">{{ $s['s19'] }}</h4>

                                                <div class="section-title-pin"></div>
                                            </div>
                                            <div class="col-lg-7 offset-lg-1 p-relative">
                                                <div class="accordion p-relative z-index-3" id="accordionFaq3">
                                                    <div class="at-faq-item bg-neutral-0 border-100 rounded-4">
                                                        <div class="at-faq-header d-flex gap-2">
                                                            <div class="box-number">
                                                                <span class="at-faq-number">{{ $s['s20'] }}</span>
                                                            </div>
                                                            <button class="at-faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq3-1" aria-expanded="true" aria-controls="collapseFaq3-1">{{ $s['s21'] }}</button>
                                                        </div>
                                                        <div id="collapseFaq3-1" class="at-faq-collapse collapse show" data-bs-parent="#accordionFaq3">
                                                            <div class="at-faq-body">
                                                                <p>{{ $s['s22'] }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @foreach (($g['g3'] ?? []) as $it)<div class="at-faq-item bg-neutral-0 border-100 rounded-4">
                                                        <div class="at-faq-header d-flex gap-2">
                                                            <div class="box-number">
                                                                <span class="at-faq-number">{{ $it['t1'] }}</span>
                                                            </div>
                                                            <button class="at-faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="{{ $it['t2'] }}" aria-expanded="false" aria-controls="{{ $it['t3'] }}">{{ $it['t4'] }}</button>
                                                        </div>
                                                        <div id="{{ $it['t5'] }}" class="at-faq-collapse collapse" data-bs-parent="#accordionFaq3">
                                                            <div class="at-faq-body">
                                                                <p>{{ $it['t6'] }}</p>
                                                            </div>
                                                        </div>
                                                    </div>@endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item bg-neutral-0 d-block">
                                <div class="pt-100 border-top-100">
                                    <div class="container">
                                        <div class="row g-4">
                                            <div class="col-lg-4 h-100">
                                                <span class="at-btn common-black text-uppercase bg-transparent mb-10 rounded-0 p-0">
                                                    <span class="text-uppercase">
                                                        <span class="text-1">{{ $s['s23'] }}</span>
                                                        <span class="text-2">{{ $s['s24'] }}</span>
                                                    </span>
                                                    <i>
                                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor" />
                                                        </svg>
                                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor" />
                                                        </svg>
                                                    </i>
                                                </span>
                                                <h3 class="reveal-text">
                                                    {{ $s['s25'] }} <br>
                                                    {{ $s['s26'] }}
                                                </h3>
                                                <h4 class="h6 fw-500 mb-0 fz-font-lg">{{ $s['s27'] }}</h4>

                                                <div class="section-title-pin"></div>
                                            </div>
                                            <div class="col-lg-7 offset-lg-1 p-relative">
                                                <div class="accordion p-relative z-index-3" id="accordionFaq4">
                                                    <div class="at-faq-item bg-neutral-0 border-100 rounded-4">
                                                        <div class="at-faq-header d-flex gap-2">
                                                            <div class="box-number">
                                                                <span class="at-faq-number">{{ $s['s28'] }}</span>
                                                            </div>
                                                            <button class="at-faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq4-1" aria-expanded="true" aria-controls="collapseFaq4-1">{{ $s['s29'] }}</button>
                                                        </div>
                                                        <div id="collapseFaq4-1" class="at-faq-collapse collapse show" data-bs-parent="#accordionFaq4">
                                                            <div class="at-faq-body">
                                                                <p>{{ $s['s30'] }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @foreach (($g['g4'] ?? []) as $it)<div class="at-faq-item bg-neutral-0 border-100 rounded-4">
                                                        <div class="at-faq-header d-flex gap-2">
                                                            <div class="box-number">
                                                                <span class="at-faq-number">{{ $it['t1'] }}</span>
                                                            </div>
                                                            <button class="at-faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="{{ $it['t2'] }}" aria-expanded="false" aria-controls="{{ $it['t3'] }}">{{ $it['t4'] }}</button>
                                                        </div>
                                                        <div id="{{ $it['t5'] }}" class="at-faq-collapse collapse" data-bs-parent="#accordionFaq4">
                                                            <div class="at-faq-body">
                                                                <p>{{ $it['t6'] }}</p>
                                                            </div>
                                                        </div>
                                                    </div>@endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
