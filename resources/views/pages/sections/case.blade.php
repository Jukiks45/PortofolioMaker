<div class="case1-section-area sp1">
    <div class="case-works-section-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="others-widget-area">
                        <div class="row align-items-center">
                            <div class="col-lg-4">
                                <div class="card-boxarea box1" data-aos="zoom-in" data-aos-duration="800">
                                    <div class="div text-end">
                                        <h3>01</h3>
                                    </div>
                                    <div class="content-area">
                                        <a href="#">Isi Data Diri</a>
                                        <div class="space14"></div>
                                        <p>Masukkan informasi seperti nama, pendidikan, pengalaman, dan keterampilan
                                            untuk membuat portfolio Anda.</p>
                                    </div>
                                </div>
                                <div class="space30"></div>
                                <div class="card-boxarea box2" data-aos="zoom-in" data-aos-duration="900">
                                    <div class="content-area">
                                        <a href="#">Pilih Template</a>
                                        <div class="space14"></div>
                                        <p>Pilih desain template portfolio yang sesuai dengan kebutuhan dan gaya
                                            profesional Anda.</p>
                                    </div>
                                    <div class="div text-end">
                                        <h3>02</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="images" data-aos="zoom-in" data-aos-duration="1000">
                                    <img src="{{ asset('assets/img/elements/elements12.png') }}" alt=""
                                        class="elements12">
                                    <img src="{{ asset('assets/img/elements/elements13.png') }}" alt=""
                                        class="elements13">
                                    <img src="{{ asset('assets/img/elements/elements14.png') }}" alt=""
                                        class="elements14">
                                    <img src="{{ asset('assets/img/elements/elements15.png') }}" alt=""
                                        class="elements15">
                                    <div class="img1">
                                        <img src="{{ asset('assets/img/all-images/case/case-img4.png') }}"
                                            alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="card-boxarea box3" data-aos="zoom-in" data-aos-duration="800">
                                    <div class="div">
                                        <h3>03</h3>
                                    </div>
                                    <div class="content-area2">
                                        <a href="#">Preview Portfolio</a>
                                        <div class="space14"></div>
                                        <p>Lihat tampilan portfolio secara langsung sebelum digunakan atau diunduh.</p>
                                    </div>
                                </div>
                                <div class="space30"></div>
                                <div class="card-boxarea box4" data-aos="zoom-in" data-aos-duration="1000">
                                    <div class="content-area2">
                                        <a href="#">Unduh CV</a>
                                        <div class="space14"></div>
                                        <p>Unduh CV dalam format PDF dan gunakan untuk melamar pekerjaan atau program
                                            magang.</p>
                                    </div>
                                    <div class="div">
                                        <h3>04</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ini bagian list template --}}
    <div class="container" id="case">
        <div class="row">
            <div class="col-lg-5">
                <div class="case-header heading2 space-margin60">
                    <h5>
                        <span>
                            <img src="{{ asset('assets/img/icons/sub-logo1.svg') }}" alt="">
                        </span>
                        Template Portfolio
                    </h5>
                    <div class="space24"></div>
                    <h2 class="text-anime-style-3">Pilih Template Portfolio Profesional</h2>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="case-slider-widget owl-carousel">
                @forelse($templates as $template)
                    <div class="case-slider-boxarea">
                        <div class="img1 image-anime">
                            @if($template->image_path)
                                <img src="{{ asset('storage/' . $template->image_path) }}" alt="{{ $template->title }}">
                            @else
                                <img src="{{ asset('assets/img/all-images/case/case-img1.png') }}" alt="{{ $template->title }}">
                            @endif
                        </div>
                        <div class="content-area">
                            <p>#Template Portfolio</p>
                            <div class="space16"></div>
                            <a href="#">{{ $template->title }}</a>
                            <div class="arrow">
                                <a href="{{ route('guest.portfolio.create', ['template_id' => $template->id]) }}">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    {{-- Fallback jika belum ada template di database --}}
                    @for($i = 1; $i <= 3; $i++)
                        <div class="case-slider-boxarea">
                            <div class="img1 image-anime">
                                <img src="{{ asset('assets/img/all-images/case/case-img' . $i . '.png') }}" alt="">
                            </div>
                            <div class="content-area">
                                <p>#Template Portfolio</p>
                                <div class="space16"></div>
                                <a href="#">Template Portfolio {{ $i }}</a>
                                <div class="arrow">
                                    <a href="#">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endfor
                @endforelse
            </div>
        </div>
    </div>
</div>
