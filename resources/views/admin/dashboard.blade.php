@extends('admin.layout')
@section('title','Dashboard')
@section('content')

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-ic">🗂️</div>
        <div class="stat-num">{{ $counts['projects'] ?? 0 }}</div>
        <div class="stat-label">Projects</div>
    </div>
    <div class="stat-card">
        <div class="stat-ic">⚡</div>
        <div class="stat-num">{{ $counts['skills'] ?? 0 }}</div>
        <div class="stat-label">Skills</div>
    </div>
    <div class="stat-card">
        <div class="stat-ic">🛠️</div>
        <div class="stat-num">{{ $counts['services'] ?? 0 }}</div>
        <div class="stat-label">Services</div>
    </div>
    <div class="stat-card stat-card-gold">
        <div class="stat-ic">✉️</div>
        <div class="stat-num">{{ $counts['unread'] ?? 0 }}</div>
        <div class="stat-label">Unread Messages</div>
    </div>
</div>

<!-- Quick Actions -->
<div class="adm-section-title">Quick Actions</div>
<div class="qa-grid">
    <a href="{{ route('admin.projects.create') }}" class="qa-btn">➕ New Project</a>
    <a href="{{ route('admin.skills.create') }}" class="qa-btn">➕ New Skill</a>
    <a href="{{ route('admin.services.create') }}" class="qa-btn">➕ New Service</a>
    <a href="{{ route('admin.messages') }}" class="qa-btn">✉️ View Messages</a>
</div>

<!-- Recent Messages -->
<div class="adm-section-title" style="margin-top:32px">Recent Messages</div>
<div class="adm-table-wrap">
    <table class="adm-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Number</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentMessages ?? [] as $msg)
            <tr class="{{ !$msg->read ? 'tr-unread' : '' }}">
                <td>{{ $msg->name }}</td>
                <td>{{ $msg->email }}</td>
                <td>{{ Str::limit($msg->number ?? 'N/A', 10) }}</td>
                <td>{{ Str::limit($msg->subject ?? 'N/A', 30) }}</td>
                <td>{{ $msg->created_at->format('d M') }}</td>
                <td><span
                        class="badge {{ $msg->read ? 'badge-grey' : 'badge-gold' }}">{{ $msg->read ? 'Read' : 'New' }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="td-empty">No messages have been received yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection