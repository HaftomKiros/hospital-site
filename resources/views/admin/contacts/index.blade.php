@extends('layouts.admin')
@section('title', 'Messages')
@section('page-title', 'Contact Messages')
@section('page-subtitle', 'Messages submitted through the website contact form')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mt-5 mb-4">
    <div class="text-sm text-slate-500">
        {{ $contacts->total() }} message(s) —
        <span class="text-red-500 font-semibold">{{ \App\Models\Contact::where('is_read',false)->count() }} unread</span>
    </div>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full admin-table">
            <thead><tr>
                <th></th>
                <th>Sender</th>
                <th class="hidden md:table-cell">Subject</th>
                <th class="hidden lg:table-cell">Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr></thead>
            <tbody>
                @forelse($contacts as $contact)
                <tr class="{{ !$contact->is_read ? 'bg-blue-50/40' : '' }}">
                    <td class="w-8">
                        @if(!$contact->is_read)
                        <div class="w-2.5 h-2.5 bg-blue-500 rounded-full mx-auto"></div>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-white text-xs font-bold">{{ strtoupper(substr($contact->name,0,1)) }}</span>
                            </div>
                            <div>
                                <div class="font-semibold text-slate-800 text-sm {{ !$contact->is_read ? 'font-bold' : '' }}">{{ $contact->name }}</div>
                                <div class="text-xs text-slate-400">{{ $contact->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="hidden md:table-cell text-slate-600 text-sm">
                        {{ $contact->subject ?? Str::limit($contact->message, 50) }}
                    </td>
                    <td class="hidden lg:table-cell text-slate-400 text-xs">
                        {{ $contact->created_at->format('M d, Y') }}<br>
                        {{ $contact->created_at->format('H:i') }}
                    </td>
                    <td>
                        @if($contact->is_read)
                        <span class="status-badge bg-slate-100 text-slate-500">Read</span>
                        @else
                        <span class="status-badge bg-blue-100 text-blue-700">New</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> Read
                            </a>
                            <a href="mailto:{{ $contact->email }}" class="btn btn-ghost btn-sm" title="Reply by email">
                                <i class="fas fa-reply text-slate-500"></i>
                            </a>
                            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                                  onsubmit="return confirm('Delete this message from {{ addslashes($contact->name) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6">
                    <div class="text-center py-16 text-slate-400">
                        <i class="fas fa-inbox text-4xl mb-3 opacity-20"></i>
                        <p class="text-sm font-medium">No messages yet</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($contacts->hasPages())
    <div class="px-5 py-4 border-t border-slate-100">{{ $contacts->links() }}</div>
    @endif
</div>
@endsection
