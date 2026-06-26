@extends('admin.layout')
@section('title','Messages')
@section('content')

<div class="adm-toolbar">
    <div class="adm-section-title" style="margin:0">Contact Messages ({{ $messages->total() }})</div>
    <form method="POST" action="{{ route('admin.messages.readAll') }}">@csrf
        <button type="submit" class="adm-btn-out">✅ Mark All as Read</button>
    </form>
</div>

<div class="msg-list">
    @forelse($messages as $msg)
    <div class="msg-card {{ !$msg->read ? 'msg-unread' : '' }}">
        <div class="msg-top">
            <div class="msg-avatar">{{ strtoupper(substr($msg->name,0,1)) }}</div>
            <div class="msg-meta">
                <div class="msg-name">{{ $msg->name }}
                    @if(!$msg->read)<span class="badge badge-gold"
                        style="margin-left:8px;font-size:9px">New</span>@endif
                </div>
                <div class="msg-email">{{ $msg->email }} · {{ $msg->created_at->diffForHumans() }}</div>
            </div>
            <div class="msg-actions">
                @if(!$msg->read)
                <form method="POST" action="{{ route('admin.messages.read', $msg->id) }}" style="display:inline">
                    @csrf <button type="submit" class="act-edit">✅ Read</button>
                </form>
                @endif
                <a href="mailto:{{ $msg->email }}" class="act-edit">📧 Reply</a>
                <form method="POST" action="{{ route('admin.messages.destroy', $msg->id) }}"
                    onsubmit="return confirm('Delete karna hai?')" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="act-del">🗑️</button>
                </form>
            </div>
        </div>
        @if($msg->subject)<div class="msg-subject">{{ $msg->subject }}</div>@endif
        <div class="msg-body">{{ $msg->message }}</div>
        @if($msg->budget)<div style="margin-top:8px"><span class="badge badge-grey">{{ $msg->budget }}</span></div>
        @endif
    </div>
    @empty
    <div style="text-align:center;padding:48px;color:rgba(232,224,204,0.3)">Koi message nahi aaya abhi tak.</div>
    @endforelse
</div>

<div style="margin-top:20px">{{ $messages->links() }}</div>
@endsection