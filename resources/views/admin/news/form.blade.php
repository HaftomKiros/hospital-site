@extends('layouts.admin')
@section('title', $article ? 'Edit: '.$article->title : 'Add Article')
@section('page-title', $article ? 'Edit Article' : 'Add New Article')
@section('page-subtitle', 'News, events and announcements for the public website')

@section('content')
<div class="mt-5 mb-6 flex items-center justify-between">
    <a href="{{ route('admin.news.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-primary-600 text-sm font-medium transition-colors">
        <i class="fas fa-arrow-left text-xs"></i> Back to News
    </a>
    @if($article)
    <div class="flex gap-2">
        <a href="{{ route('news.show', $article->slug) }}" target="_blank" class="btn btn-ghost btn-sm">
            <i class="fas fa-external-link-alt text-xs"></i> View Public
        </a>
        <form action="{{ route('admin.news.destroy', $article) }}" method="POST"
              onsubmit="return confirm('Delete this article permanently?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="fas fa-trash-alt"></i> Delete
            </button>
        </form>
    </div>
    @endif
</div>

<form action="{{ $article ? route('admin.news.update',$article) : route('admin.news.store') }}"
      method="POST" novalidate enctype="multipart/form-data">
    @csrf
    @if($article) @method('PUT') @endif

    <div class="grid xl:grid-cols-3 gap-6">

        {{-- LEFT: Content --}}
        <div class="xl:col-span-2 space-y-5">

            {{-- Title card --}}
            <div class="admin-card p-7">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-heading text-blue-600 text-sm"></i>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm">Title &amp; Category</h3>
                </div>

                {{-- Category --}}
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Category *</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['news'=>['News','fas fa-newspaper','bg-blue-100 text-blue-700'],'event'=>['Event','fas fa-calendar','bg-purple-100 text-purple-700'],'announcement'=>['Announcement','fas fa-bullhorn','bg-amber-100 text-amber-700'],'health-tip'=>['Health Tip','fas fa-heartbeat','bg-green-100 text-green-700'],'press'=>['Press Release','fas fa-file-alt','bg-slate-100 text-slate-700']] as $val=>[$lbl,$icon,$cls])
                        <label class="cursor-pointer">
                            <input type="radio" name="category" value="{{ $val }}" class="sr-only"
                                   @checked(old('category',$article?->category ?? 'news') === $val)>
                            <div class="flex items-center gap-2 px-4 py-2 rounded-xl border-2 transition font-semibold text-sm
                                        {{ old('category',$article?->category ?? 'news') === $val ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300' }}"
                                 onclick="this.closest('label').querySelector('input').checked=true">
                                <i class="{{ $icon }} text-xs"></i> {{ $lbl }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Title --}}
                <x-lang-input label="Title" name="title"
                    :value="old('title', $article?->title ?? '')"
                    :value_am="old('title_am', $article?->title_am ?? '')"
                    :value_ti="old('title_ti', $article?->title_ti ?? '')"
                    :required="true"
                    placeholder_en="e.g. Hospital Expands Maternity Ward"
                    placeholder_am="e.g. ሆስፒታሉ የወሊድ ዋርድ አስፋፋ"
                    placeholder_ti="e.g. ሆስፒታል ናይ ሕርሲ ዋርድ ኣስፊሑ" />
            </div>

            {{-- Content card --}}
            <div class="admin-card p-7">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-align-left text-purple-600 text-sm"></i>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm">Content</h3>
                </div>

                <div class="space-y-5">
                    <x-lang-input label="Excerpt / Summary" name="excerpt" type="textarea" :rows="3"
                        :value="old('excerpt', $article?->excerpt ?? '')"
                        :value_am="old('excerpt_am', $article?->excerpt_am ?? '')"
                        :value_ti="old('excerpt_ti', $article?->excerpt_ti ?? '')"
                        placeholder_en="Short summary shown on the news listing page..." />

                    <x-lang-input label="Full Body / Content" name="body" type="textarea" :rows="8"
                        :value="old('body', $article?->body ?? '')"
                        :value_am="old('body_am', $article?->body_am ?? '')"
                        :value_ti="old('body_ti', $article?->body_ti ?? '')"
                        placeholder_en="Write the full article content here..." />
                </div>
            </div>

            {{-- Event details card --}}
            <div class="admin-card p-7">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-amber-600 text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm">Event Details</h3>
                        <p class="text-xs text-slate-400">Only needed for Event category articles</p>
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Event Date</label>
                        <input type="date" name="event_date"
                               value="{{ old('event_date', $article?->event_date?->format('Y-m-d')) }}"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Event Location</label>
                        <input type="text" name="event_location"
                               value="{{ old('event_location', $article?->event_location) }}"
                               placeholder="e.g. Main Courtyard"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                </div>
            </div>

        </div>

        {{-- RIGHT: Settings --}}
        <div class="space-y-5">

            {{-- Publish --}}
            <div class="admin-card p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-cloud-upload-alt text-emerald-600 text-sm"></i>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm">Publish</h3>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Status *</label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach(['published'=>['Published','fas fa-check-circle','emerald'],'draft'=>['Draft','fas fa-edit','amber']] as $val=>[$lbl,$icon,$col])
                        <label class="cursor-pointer">
                            <input type="radio" name="status" value="{{ $val }}" class="sr-only"
                                   @checked(old('status',$article?->status ?? 'published') === $val)>
                            <div class="flex items-center justify-center gap-1.5 py-2.5 rounded-xl border-2 font-semibold text-xs transition
                                        {{ old('status',$article?->status ?? 'published') === $val ? "border-{$col}-500 bg-{$col}-50 text-{$col}-700" : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300' }}"
                                 onclick="this.closest('label').querySelector('input').checked=true">
                                <i class="{{ $icon }} text-xs"></i> {{ $lbl }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Publish Date</label>
                    <input type="datetime-local" name="published_at"
                           value="{{ old('published_at', $article?->published_at?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white py-3.5 rounded-xl font-bold text-sm flex items-center justify-center gap-2 shadow-md transition-all">
                    <i class="fas fa-save"></i>
                    {{ $article ? 'Update Article' : 'Publish Article' }}
                </button>
                <a href="{{ route('admin.news.index') }}"
                   class="w-full mt-3 bg-slate-100 hover:bg-slate-200 text-slate-700 py-3 rounded-xl font-semibold text-sm flex items-center justify-center gap-2 transition-colors">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>

            {{-- Meta --}}
            <div class="admin-card p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-info-circle text-blue-600 text-sm"></i>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm">Meta</h3>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Author</label>
                        <input type="text" name="author"
                               value="{{ old('author', $article?->author ?? ($settings['site_name'] ?? 'Semere Primary Hospital')) }}"
                               placeholder="e.g. Dr. Semere Tesfay"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Featured Image</label>
                        <input type="file" name="image_file" accept="image/*"
                               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-blue-500 mb-2">
                        <p class="text-xs text-slate-400 mb-2">Upload image — OR paste a URL below</p>
                        <input type="text" name="image"
                               value="{{ old('image', $article?->image) }}"
                               placeholder="https://... or leave empty if uploading"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500"
                               oninput="previewNewsImg(this.value)">
                        <img id="newsImgPreview" src="{{ $article?->image ?? '' }}"
                             class="mt-2 h-32 w-full object-cover rounded-xl border border-slate-200 {{ empty($article?->image) ? 'hidden' : '' }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Display Order</label>
                        <input type="number" name="sort_order" min="0"
                               value="{{ old('sort_order', $article?->sort_order ?? 0) }}"
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                </div>
            </div>

        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
function previewNewsImg(url) {
    var el = document.getElementById('newsImgPreview');
    if (!el) return;
    if (url && url.startsWith('http')) { el.src = url; el.classList.remove('hidden'); }
    else { el.classList.add('hidden'); }
}
</script>
@endpush
