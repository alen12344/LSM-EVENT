@extends('layouts.admin')

@section('title', 'Edit Social Link')

@section('content')
<div class="d-flex justify-between align-center mb-4">
    <h1>Edit Social Link</h1>
    <a href="{{ route('admin.social-links.index') }}" class="btn btn-outline">Back</a>
</div>

<div class="glass-panel" style="max-width: 600px;">
    <form action="{{ route('admin.social-links.update', $social_link->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Platform Name (e.g. Instagram, Github, LinkedIn)</label>
            <input type="text" name="platform" class="form-control" value="{{ old('platform', $social_link->platform) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">URL</label>
            <input type="url" name="url" class="form-control" value="{{ old('url', $social_link->url) }}" required>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem; background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 8px;">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $social_link->is_active) ? 'checked' : '' }} style="width: 20px; height: 20px;">
            <label for="is_active" style="margin: 0; font-weight: 500; cursor: pointer;">Active</label>
        </div>

        <button type="submit" class="btn btn-primary mt-4">Update Link</button>
    </form>
</div>
@endsection
