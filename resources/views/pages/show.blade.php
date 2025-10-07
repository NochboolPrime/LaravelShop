@extends('layouts.app')

@section('content')
<article>
    <h1>{{ $page->title }}</h1>
    <div>{!! $page->content !!}</div>
</article>
@endsection
