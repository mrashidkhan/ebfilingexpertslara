<!-- Page Header Start -->
<div class="container-fluid bg-breadcrumb py-5 wow fadeIn" data-wow-delay="0.1s" style="background: linear-gradient(rgba(0, 58, 102, 0.9), rgba(0, 58, 102, 0.8)), url({{ asset('img/breadcrumb.png') }}); background-position: center center; background-repeat: no-repeat; background-attachment: initial; background-size: cover;">
    <div class="container text-center py-5">
        <h1 class="display-2 text-white mb-4 animated slideInDown">{{ $title ?? 'Page' }}</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                @if(isset($parent))
                    <li class="breadcrumb-item"><a href="{{ $parentUrl ?? '#' }}">{{ $parent }}</a></li>
                @endif
                <li class="breadcrumb-item text-primary" aria-current="page">{{ $title ?? 'Page' }}</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->
