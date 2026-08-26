<html><!--================Blog Area =================-->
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
    <section class="blog_area section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mb-5 mb-lg-0">
                        <div class="blog_left_sidebar">
                           
                    @foreach ($berita as $item)
                        <article class="blog_item">
                            <div class="blog_item_img">
                                <img class="card-img rounded-0"
                                     src="{{ asset($item->gambar) }}"
                                     alt="{{ $item->judul }}">
                                
                                <a href="{{ route('det_berita', $item->slug) }}" class="blog_item_date">
                                    <h3>{{ $item->created_at->format('d') }}</h3>
                                    <p>{{ $item->created_at->format('M') }}</p>
                                </a>
                            </div>

                            <div class="blog_details">
                                <a class="d-inline-block" href="{{ route('det_berita', $item->slug) }}">
                                    <h2>{{ $item->judul }}</h2>
                                </a>

                                <p>{{ Str::limit($item->deskripsi, 120) }}</p>

                                <ul class="blog-info-link">
                                    <li>
                                        <i class="fa fa-user"></i> {{ $item->kategori->name }}
                                    </li>
                                </ul>
                            </div>
                        </article>
                    @endforeach

                    <nav class="blog-pagination justify-content-center d-flex">
                        <ul class="pagination">

                            {{-- Prev --}}
                            @if ($berita->onFirstPage())
                                <li class="page-item disabled">
                                    <a class="page-link"><i class="ti-angle-left"></i></a>
                                </li>
                            @else
                                <li class="page-item">
                                    <a href="{{ $berita->previousPageUrl() }}" class="page-link">
                                        <i class="ti-angle-left"></i>
                                    </a>
                                </li>
                            @endif


                            {{-- Page Numbers --}}
                            @foreach ($berita->links()->elements[0] ?? [] as $page => $url)
                                <li class="page-item {{ $page == $berita->currentPage() ? 'active' : '' }}">
                                    <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                </li>
                            @endforeach

                            {{-- Next --}}
                            @if ($berita->hasMorePages())
                                <li class="page-item">
                                    <a href="{{ $berita->nextPageUrl() }}" class="page-link">
                                        <i class="ti-angle-right"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <a class="page-link"><i class="ti-angle-right"></i></a>
                                </li>
                            @endif

                        </ul>
                    </nav>

                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="blog_right_sidebar">
                            <aside class="single_sidebar_widget search_widget">
                                <form action="#">
                                    <div class="form-group">
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" placeholder='Search Keyword'
                                                onfocus="this.placeholder = ''"
                                                onblur="this.placeholder = 'Search Keyword'">
                                            <div class="input-group-append">
                                                <button class="btns" type="button"><i class="ti-search"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="button rounded-0 primary-bg text-white w-100 btn_1 boxed-btn"
                                        type="submit">Search</button>
                                </form>
                            </aside>

                            <aside class="single_sidebar_widget post_category_widget">
                                <h4 class="widget_title">Category</h4>
                                <ul class="list cat-list">
                                @foreach ($kategori  as $k)
                                    <li>
                                    <a href="#" class="d-flex">
                                        <p>{{ $k->name }}</p>
                                        <p>( {{ $k->berita_count }} )</p>
                                    </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </aside>

                            <aside class="single_sidebar_widget popular_post_widget">
                                <h3 class="widget_title">Recent Post</h3>
                                <div class="media post_item">
                                    <img src="{{ asset('frontend/assets/img/post/post_1.png') }}" alt="post">
                                    <div class="media-body">
                                        <a href="single-blog.html">
                                            <h3>From life was you fish...</h3>
                                        </a>
                                        <p>January 12, 2019</p>
                                    </div>
                                </div>
                                <div class="media post_item">
                                    <img src="{{ asset('frontend/assets/img/post/post_2.png') }}" alt="post">
                                    <div class="media-body">
                                        <a href="single-blog.html">
                                            <h3>The Amazing Hubble</h3>
                                        </a>
                                        <p>02 Hours ago</p>
                                    </div>
                                </div>
                                <div class="media post_item">
                                    <img src="{{ asset('frontend/assets/img/post/post_3.png') }}" alt="post">
                                    <div class="media-body">
                                        <a href="single-blog.html">
                                            <h3>Astronomy Or Astrology</h3>
                                        </a>
                                        <p>03 Hours ago</p>
                                    </div>
                                </div>
                                <div class="media post_item">
                                    <img src="{{ asset('frontend/assets/img/post/post_4.png') }}" alt="post">
                                    <div class="media-body">
                                        <a href="single-blog.html">
                                            <h3>Asteroids telescope</h3>
                                        </a>
                                        <p>01 Hours ago</p>
                                    </div>
                                </div>
                            </aside>
                            <!-- <aside class="single_sidebar_widget tag_cloud_widget">
                                <h4 class="widget_title">Tag Clouds</h4>
                                <ul class="list">
                                    <li>
                                        <a href="#">project</a>
                                    </li>
                                    <li>
                                        <a href="#">love</a>
                                    </li>
                                    <li>
                                        <a href="#">technology</a>
                                    </li>
                                    <li>
                                        <a href="#">travel</a>
                                    </li>
                                    <li>
                                        <a href="#">restaurant</a>
                                    </li>
                                    <li>
                                        <a href="#">life style</a>
                                    </li>
                                    <li>
                                        <a href="#">design</a>
                                    </li>
                                    <li>
                                        <a href="#">illustration</a>
                                    </li>
                                </ul>
                            </aside> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @include('part_fe.footer')
    @include('part_fe.js')
    </body>
</html>
    <!--================Blog Area =================-->