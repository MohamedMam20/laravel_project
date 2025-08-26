@extends('layouts.app')

@section('content')
<h2>{{ $post['title'] }}</h2>
<p>{{ $post['description'] }}</p>
<p><strong>Posted By:</strong> {{ $post['posted_by'] }}</p>
<p><strong>Created At:</strong> {{ $post['created_at'] }}</p>
<a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
@endsection
