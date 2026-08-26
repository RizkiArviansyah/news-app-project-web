<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>News</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @include('part_fe.css')
</head>

<body>
    @include('part_fe.header')

    <main>
    <!-- Trending Area Start -->
    <div class="trending-area fix">
    <div class="container">
        <div class="trending-main">

            <div class="row">
                <div class="col-lg-12">
                    <div class="trending-tittle">
                        <strong>Trending now</strong>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- LEFT -->
                <div class="col-lg-8">

                    <!-- Trending Top -->
                    <div class="trending-top mb-30">
                        <div class="trend-top-img">
                            <img src="{{ asset($top->gambar) }}" alt="">
                            <div class="trend-top-cap">
                                <span>{{ $top->kategori->name }}</span>
                                <h2><a href="details.html">{{ $top->judul }}</a></h2>
                            </div>
                        </div>
                    </div>

                    <!-- Trending Bottom (grid) -->
                    <div class="trending-bottom">
                        <div class="row">
                            @foreach($bottom as $item)
                                <div class="col-lg-4 col-md-6">
                                    <div class="single-bottom mb-35">
                                        <div class="trend-bottom-img mb-30">
                                            <img src="{{ asset($item->gambar) }}" alt="">
                                        </div>
                                        <div class="trend-bottom-cap">
                                            <span class="color1">{{ $item->kategori->name }}</span>
                                            <h4><a href="#">{{ Str::limit($item->judul,40) }}</a></h4>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

                <!-- RIGHT -->
                <div class="col-lg-4">
                    @foreach($right as $item)
                        <div class="trand-right-single d-flex mb-30">
                            <div class="trand-right-img">
                                <img src="{{ asset($item->gambar) }}" alt="">
                            </div>
                            <div class="trand-right-cap">
                                <span class="color1">{{ $item->kategori->name }}</span>
                                <h4><a href="#">{{ $item->judul }}</a></h4>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>

        </div>
    </div>
</div>
    </main>
    <!--================Blog Area =================-->

    @include('part_fe.footer')
    @include('part_fe.js')
</body>
</html>