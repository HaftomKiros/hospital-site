@extends('layouts.admin')
@section('title', 'Message from ' . $contact->name)
@section('page-title', 'Message Details')
@section('page-subtitle', 'From: ' . $contact->name)

@section('content')
<div class="flex flex-wrap gap-3 mt-5 mb-4">
    <a href="{{ route('admin.contacts.index') }}" class="btn btn-ghost btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Messages
    </a>
    <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject ?? 'Your message' }}"
       class="btn btn-primary btn-sm">
        <i class="fas fa-reply"></i> Reply via Email
    </a>
    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
          onsubmit="return confirm('Delete this message permanently?')" class="ml-auto">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">
            <i class="fas fa-trash-alt"></i> Delete Message
        </button>
    </form>
</div>

<div class="max-w-2xl space-y-5">

    {{-- Sender info --}}
    <div class="admin-card p-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center flex-shrink-0">
                <span class="text-white text-2xl font-bold">{{ strtoupper(substr($contact->name,0,1)) }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <h2 class="text-xl font-bold text-slate-900">{{ $contact->name }}</h2>
                <a href="mailto:{{ $contact->email }}" class="text-blue-600 hover:underline text-sm">{{ $contact->email }}</a>
            </div>
            @if($contact->is_read)
            <span class="status-badge bg-slate-100 text-slate-500">Read</span>
            @else
            <span class="status-badge bg-blue-100 text-blue-700">New</span>
            @endif
        </div>
    </div>

    {{-- Details --}}
    <div class="admin-card p-6">
        <h3 class="font-bold text-slate-700 mb-4 text-sm flex items-center gap-2">
            <i class="fas fa-info-circle text-blue-500"></i> Message Info
        </h3>
        <div class="grid sm:grid-cols-2 gap-4">
            @foreach([
                ['fas fa-phone',    'text-emerald-500', 'Phone',     $contact->phone ?? 'Not provided'],
                ['fas fa-tag',      'text-purple-500',  'Subject',   $contact->subject ?? 'No subject'],
                ['fas fa-calendar', 'text-amber-500',   'Received',  $contact->created_at->format('l, F d, Y')],
                ['fas fa-clock',    'text-slate-400',   'Time',      $contact->created_at->format('H:i A')],
            ] as [$icon,$icol,$label,$val])
            <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-xl">
                <div class="w-9 h-9 bg-white rounded-xl border border-slate-100 flex items-center justify-center flex-shrink-0 shadow-sm">
                    <i class="{{ $icon }} {{ $icol }} text-sm"></i>
                </div>
                <div>
                    <div class="text-xs text-slate-400 font-semibold uppercase tracking-wide">{{ $label }}</div>
                    <div class="font-semibold text-slate-800 mt-0.5 text-sm">{{ $val }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Message body --}}
    <div class="admin-card p-6">
        <h3 class="font-bold text-slate-700 mb-4 text-sm flex items-center gap-2">
            <i class="fas fa-envelope-open text-blue-500"></i> Message
        </h3>
        <div class="p-5 bg-slate-50 rounded-xl border border-slate-100">
            <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $contact->message }}</p>
        </div>
    </div>

    {{-- Quick reply --}}
    <div class="admin-card p-6">
        <h3 class="font-bold text-slate-700 mb-4 text-sm flex items-center gap-2">
            <i class="fas fa-reply text-blue-500"></i> Quick Reply
        </h3>
        <a href="mailto:{{ $contact->email }}?subject=Re: {{ urlencode($contact->subject ?? 'Your Enquiry') }}&body=Dear {{ urlencode($contact->name) }},%0A%0A"
           class="btn btn-primary btn-md">
            <i class="fas fa-paper-plane"></i> Open Email Client to Reply
        </a>
        <p class="text-xs text-slate-400 mt-2">Opens your email application pre-filled with the recipient's address.</p>
    </div>

</div>
@endsection
