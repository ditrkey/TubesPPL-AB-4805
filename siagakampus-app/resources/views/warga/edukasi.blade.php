@extends('layouts.admintemp')

@section('title', 'Edukasi & SOP Mitigasi — SiagaKampus')
@section('header', 'Katalog Edukasi & SOP Penanganan Krisis')

@section('content')
    @if(auth()->user()?->hasAnyRole(['admin', 'superadmin']))
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-base mb-3">+ Tambah Materi Edukasi / SOP Baru (PBI-13)</h3>
            <form action="{{ route('admin.articles.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3">
                @csrf
                <input type="text" name="title" required placeholder="Judul Artikel / SOP" class="text-sm rounded-xl border-slate-300">
                <select name="category" class="text-sm rounded-xl border-slate-300">
                    <option value="edukasi">Edukasi Mitigasi</option>
                    <option value="SOP krisis">SOP Krisis</option>
                </select>
                <button type="submit" class="bg-sky-600 text-white font-bold rounded-xl text-sm py-2">Publikasikan</button>
                <textarea name="content" rows="2" required placeholder="Isi panduan lengkap..." class="md:col-span-3 text-sm rounded-xl border-slate-300"></textarea>
            </form>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($articles as $article)
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <span class="text-[11px] font-bold uppercase px-2.5 py-0.5 rounded-full {{ $article->category === 'SOP krisis' ? 'bg-rose-100 text-rose-700' : 'bg-sky-100 text-sky-700' }}">
                    {{ $article->category }}
                </span>
                <h2 class="font-bold text-base text-slate-900 mt-2">{{ $article->title }}</h2>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed whitespace-pre-line">{{ $article->content }}</p>
            </div>
        @endforeach
    </div>
@endsection 