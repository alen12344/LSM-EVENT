@extends('layouts.admin')

@section('title', 'Manage Social Links')

@section('content')
<div class="d-flex justify-between align-center mb-4">
    <h1>Manage Social Links</h1>
    <a href="{{ route('admin.social-links.create') }}" class="btn btn-primary">Add Link</a>
</div>

<div class="glass-panel" style="overflow-x: auto;">
    <table style="width: 100%; text-align: left; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px solid var(--glass-border);">
                <th style="padding: 1rem;">Platform</th>
                <th style="padding: 1rem;">URL</th>
                <th style="padding: 1rem;">Status</th>
                <th style="padding: 1rem;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($links as $link)
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 1rem;">{{ $link->platform }}</td>
                    <td style="padding: 1rem;">{{ $link->url }}</td>
                    <td style="padding: 1rem;">
                        <span class="badge {{ $link->is_active ? 'badge-free' : 'badge-paid' }}">
                            {{ $link->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td style="padding: 1rem;">
                        <a href="{{ route('admin.social-links.edit', $link->id) }}" class="btn btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">Edit</a>
                        <form action="{{ route('admin.social-links.destroy', $link->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; border-color: #ef4444; color: #ef4444;" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    @if($links->isEmpty())
        <p class="text-center mt-4 text-muted">No social links found.</p>
    @endif
</div>
@endsection
