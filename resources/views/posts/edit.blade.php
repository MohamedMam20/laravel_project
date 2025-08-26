@extends('layouts.app')

@section('content')
<h2>Edit Post</h2>
<form method="POST" action="{{ route('posts.update', $post['id']) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" value="{{ $post['title'] }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ $post['description'] }}</textarea>
    </div>
    <div class="mb-3">
        <label>Posted By</label>
        <select name="posted_by" class="form-control">
            @foreach($users as $user)
            <option value="{{ $user }}" @if($post['posted_by'] == $user) selected @endif>{{ $user }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
