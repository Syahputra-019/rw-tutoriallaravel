{{-- menghubungkan dengan view template master --}}
@extends('blog.master')

{{-- isi bagian judul halaman --}}
{{-- cara penulisan isi section yang pendel --}}
@section('title', 'Halaman Kontak')

{{-- isi bagian konten --}}
{{-- cara penulisan isi section yang panjang --}}
@section('content')
    <p>Ini adalah halaman kontak</p>
    <table border="1">
        <tr>
            <td>Email</td>
            <td>:</td>
            <td>Tenis@rumaweb.com</td>
        </tr>
        <tr>
            <td>Hp</td>
            <td>:</td>
            <td>09089879876</td>
        </tr>
    </table>
@endsection
