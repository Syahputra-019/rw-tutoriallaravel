{{-- menghubungkan dengan view template master --}}
@extends('blog.master')

{{-- isi bagian judul halaman --}}
{{-- cara penulisan isi section yang pendek --}}
@section('title', 'Halaman Tentang')

{{-- isi bagian konten --}}
{{-- cara penulisan isi section yang panjang --}}
@section('content')
    <p>Ini adalah halaman tentang</p>
    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Commodi officiis in dolor reprehenderit eligendi tenetur
        nesciunt vel, veniam impedit eveniet neque assumenda eos. Eaque sequi, nobis sunt deleniti dolores iure?</p>
@endsection
