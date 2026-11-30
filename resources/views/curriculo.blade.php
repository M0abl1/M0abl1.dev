@extends('layouts.site')

@section('content')

    @include('partials.header')

    <main id="conteudo-principal" tabindex="-1" class="focus:outline-none">
        @include('partials.hero')
        @include('partials.projects')
        @include('partials.skills')
        @include('partials.education')
    </main>

@endsection
