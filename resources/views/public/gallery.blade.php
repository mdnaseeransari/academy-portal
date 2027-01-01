@extends('layouts.public')
@section('title', 'Gallery | Classrooms & Campus Life | Optimal Classes Varanasi')
@section('meta_description', 'Photos of Optimal Classes Varanasi — smart digital classrooms, student life and campus facilities near Kakarmatta and DLW Colony.')
@section('meta_keywords', 'optimal classes gallery varanasi, coaching classrooms kakarmatta, optimal classes campus photos')

@section('content')
<!-- Gallery Header Section -->
<section class="bg-gradient-to-br from-[#1e2d5e] via-[#2c3e80] to-[#1e2d5e] py-16 sm:py-20 text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold mb-4 tracking-tight">Visions of Excellence</h1>
        <p class="text-base sm:text-xl text-slate-200 max-w-3xl mx-auto leading-relaxed font-medium">
            Explore our state-of-the-art facilities, dynamic classrooms, and memorable campus moments.
        </p>
    </div>
</section>

<div class="bg-slate-50 py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Gallery Grid -->
        <div class="gallery-masonry">
            @php
                $newImages = [
                    'gallery1/gallery1-05.webp',
                    'gallery1/gallery1-06.webp',
                    'gallery1/gallery1-01.webp',
                    'gallery1/gallery1-02.webp',
                    'gallery1/gallery1-03.webp',
                    'gallery1/gallery1-04.webp',
                    '1.webp',
                    '2.webp',
                    '4.webp',
                    '5.webp',
                    '6.webp',
                    '7.webp',
                    '8.webp',
                    '9.webp',
                    '10.webp',
                    '11.webp',
                    '12.webp',
                    '13.webp',
                    '14.webp'
                ];
                $gallery = array_map(function ($img) {
                    $name = pathinfo($img, PATHINFO_FILENAME);
                    return [
                        'img' => $img,
                        'title' => ucwords(str_replace(['-', '_'], ' ', $name)),
                        'cat' => 'Gallery',
                    ];
                }, $newImages);
            @endphp

            @foreach($gallery as $item)
            <div class="gallery-item group relative bg-white border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-300">
                <img src="{{ asset('images/gallary/' . $item['img']) }}" class="gallery-masonry-img group-hover:scale-105 transition-transform duration-500" alt="Optimal Classes - {{ $item['title'] }}" loading="lazy" decoding="async">
            </div>
            @endforeach
        </div>
    </div>
</div>

<style>
.gallery-masonry {
    column-count: 4;
    column-gap: 14px;
}
.gallery-item {
    display: inline-block;
    width: 100%;
    margin-bottom: 14px;
    break-inside: avoid;
    border-radius: 14px;
    overflow: hidden;
}
.gallery-masonry-img {
    width: 100%;
    height: auto;
    display: block;
}

@media (max-width: 992px) {
    .gallery-masonry {
        column-count: 3;
    }
}
@media (max-width: 576px) {
    .gallery-masonry {
        column-count: 2;
        column-gap: 10px;
    }
    .gallery-item {
        margin-bottom: 10px;
    }
}
</style>
@endsection
