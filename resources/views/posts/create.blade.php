@extends('layouts.app')

@section('content')
<h2>Create Post</h2>
<form method="POST" action="{{ route('posts.store') }}">
    @csrf
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control">
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label>Posted By</label>
        <select name="posted_by" class="form-control">
            @foreach($users as $user)
            <option value="{{ $user }}">{{ $user }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
</form>
@endsection
