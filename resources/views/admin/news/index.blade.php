@extends('layouts.admin')
@section('title','News & Events')
@section('page-title','News & Events')
@section('page-subtitle','Manage articles, events and announcements shown on /news')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mt-5 mb-5">
    <div class="flex flex-wrap gap-2">
        @php $cats = [''=>'All','news'=>'News','event'=>'Events','announcement'=>'Announcements','health-tip'=>'Health Tips','press'=>'Press']; @endphp
        @foreach($cats as $k=>$l)
        @php $cnt = $k ? $articles->where('category',$k)->count() : $articles->count(); @endphp
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-600">
            {{ $l }} <span class="bg-slate-100 px-1.5 py-0.5 rounded-full text-[10px] font-bold">{{ $cnt }}</span>
        </span>
        @endforeach
    </div>
    <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-md">
        <i class="fas fa-plus"></i> Add Article
    </a>
</div>

<div class="admin-card overflow-hidden">
    <table class="w-full admin-table">
        <thead><tr>
            <th class="w-16">Image</th>
            <th>Title</th>
            <th>Category</th>
            <th class="hidden md:table-cell">Author</th>
            <th class="hidden lg:table-cell">Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr></thead>
        <tbody>
            @forelse($articles as $a)
            <tr>
                <td>
                    @if($a->image)
                    <img src="{{ $a->image }}" class="w-12 h-10 object-cover rounded-lg" alt="">
                    @else
                    <div class="w-12 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-newspaper text-blue-400 text-sm"></i>
                    </div>
                    @endif
                </td>
                <td>
                    <div class="font-semibold text-slate-800 text-sm">{{ Str::limit($a->title,55) }}</div>
                    <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-2">
                        <i class="fas fa-eye text-[9px]"></i> {{ $a->views }} views
                        @if($a->event_date)
                        · <i class="fas fa-calendar text-[9px]"></i> Event: {{ $a->event_date->format('M d, Y') }}
                        @endif
                    </div>
                </td>
                <td>
                    <span class="{{ $a->category_color }} status-badge">{{ $a->category_label }}</span>
                </td>
                <td class="hidden md:table-cell text-slate-600 text-sm">{{ $a->author ?? '—' }}</td>
                <td class="hidden lg:table-cell text-slate-500 text-xs">
                    {{ $a->published_at ? $a->published_at->format('M d, Y') : '—' }}
                </td>
                <td>
                    @if($a->status === 'published')
                    <span class="status-badge bg-emerald-100 text-emerald-700"><i class="fas fa-circle text-[6px]"></i> Published</span>
                    @else
                    <span class="status-badge bg-amber-100 text-amber-700"><i class="fas fa-circle text-[6px]"></i> Draft</span>
                    @endif
                </td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('news.show', $a->slug) }}" target="_blank"
                           class="btn btn-ghost btn-sm" title="View public">
                            <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                        </a>
                        <a href="{{ route('admin.news.edit', $a) }}" class="btn btn-ghost btn-sm">
                            <i class="fas fa-edit text-blue-500"></i> Edit
                        </a>
                        <form action="{{ route('admin.news.destroy', $a) }}" method="POST"
                              onsubmit="return confirm('Delete «{{ addslashes($a->title) }}»?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7">
                <div class="text-center py-16 text-slate-400">
                    <i class="fas fa-newspaper text-4xl mb-3 opacity-20"></i>
                    <p class="text-sm font-medium">No articles yet</p>
                    <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm mt-4 inline-flex">
                        <i class="fas fa-plus"></i> Add First Article
                    </a>
                </div>
            </td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
