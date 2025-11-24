@props(['facets', 'filters', 'query', 'tab', 'sort'])

<div class="bg-white rounded-lg border p-4 sticky top-4">
    <h3 class="font-semibold text-lg mb-4">Filters</h3>
    
    <form id="filter-form" method="GET" action="{{ route('search.index') }}">
        <input type="hidden" name="q" value="{{ $query }}">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="hidden" name="sort" value="{{ $sort }}">

        {{-- Tags Filter --}}
        <div class="mb-6">
            <h4 class="font-medium text-gray-700 mb-2">Tags</h4>
            <div class="space-y-2 max-h-48 overflow-y-auto">
                @foreach($facets['tags'] as $tag)
                    <label class="flex items-center cursor-pointer hover:bg-gray-50 p-1 rounded">
                        <input type="checkbox" 
                               name="tags[]" 
                               value="{{ $tag->id }}"
                               {{ in_array($tag->id, old('tags', $filters['tags'] ?? [])) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-orange-500 focus:ring-orange-500"
                               onchange="document.getElementById('filter-form').submit()">
                        <span class="ml-2 text-sm text-gray-700">{{ $tag->name }}</span>
                        <span class="ml-auto text-xs text-gray-500">({{ $tag->articles_count }})</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Author Filter --}}
        <div class="mb-6">
            <h4 class="font-medium text-gray-700 mb-2">Authors</h4>
            <select name="author" 
                    class="w-full rounded-md border-gray-300 text-sm"
                    onchange="document.getElementById('filter-form').submit()">
                <option value="">All Authors</option>
                @foreach($facets['authors'] as $author)
                    <option value="{{ $author->id }}" 
                            {{ old('author', $filters['author'] ?? '') == $author->id ? 'selected' : '' }}>
                        {{ $author->name }} ({{ $author->articles_count }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Date Range Filter --}}
        <div class="mb-6">
            <h4 class="font-medium text-gray-700 mb-2">Published Date</h4>
            <div class="space-y-2">
                @foreach(['today' => 'Today', 'week' => 'This Week', 'month' => 'This Month', 'year' => 'This Year'] as $key => $label)
                    <label class="flex items-center cursor-pointer hover:bg-gray-50 p-1 rounded">
                        <input type="radio" 
                               name="date_range" 
                               value="{{ $key }}"
                               {{ old('date_range', $filters['date_range'] ?? '') == $key ? 'checked' : '' }}
                               class="border-gray-300 text-orange-500 focus:ring-orange-500"
                               onchange="this.form.querySelectorAll('input[name=date_from], input[name=date_to]').forEach(i => i.value = ''); document.getElementById('filter-form').submit()">
                        <span class="ml-2 text-sm text-gray-700">{{ $label }}</span>
                        <span class="ml-auto text-xs text-gray-500">({{ $facets['date_ranges'][$key] }})</span>
                    </label>
                @endforeach
            </div>
            
            {{-- Custom Date Range --}}
            <div class="mt-3 pt-3 border-t">
                <label class="text-sm text-gray-600">From:</label>
                <input type="date" 
                       name="date_from" 
                       value="{{ old('date_from', $filters['date_from'] ?? '') }}"
                       class="w-full rounded-md border-gray-300 text-sm mb-2"
                       onchange="this.form.querySelector('input[name=date_range]:checked') && (this.form.querySelector('input[name=date_range]:checked').checked = false); document.getElementById('filter-form').submit()">
                
                <label class="text-sm text-gray-600">To:</label>
                <input type="date" 
                       name="date_to" 
                       value="{{ old('date_to', $filters['date_to'] ?? '') }}"
                       class="w-full rounded-md border-gray-300 text-sm"
                       onchange="this.form.querySelector('input[name=date_range]:checked') && (this.form.querySelector('input[name=date_range]:checked').checked = false); document.getElementById('filter-form').submit()">
            </div>
        </div>

        {{-- View Count Filter --}}
        <div class="mb-6">
            <h4 class="font-medium text-gray-700 mb-2">Popularity (Views)</h4>
            <div class="space-y-2">
                @foreach(['0-100', '100-500', '500-1000', '1000+'] as $range)
                    <label class="flex items-center cursor-pointer hover:bg-gray-50 p-1 rounded">
                        <input type="radio" 
                               name="view_range" 
                               value="{{ $range }}"
                               {{ old('view_range', $filters['view_range'] ?? '') == $range ? 'checked' : '' }}
                               class="border-gray-300 text-orange-500 focus:ring-orange-500"
                               onchange="document.getElementById('filter-form').submit()">
                        <span class="ml-2 text-sm text-gray-700">{{ $range }} views</span>
                        <span class="ml-auto text-xs text-gray-500">({{ $facets['view_ranges'][$range] }})</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Additional Filters --}}
        <div class="mb-6">
            <h4 class="font-medium text-gray-700 mb-2">Content Type</h4>
            <label class="flex items-center cursor-pointer hover:bg-gray-50 p-1 rounded">
                <input type="checkbox" 
                       name="has_images" 
                       value="1"
                       {{ old('has_images', $filters['has_images'] ?? false) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-orange-500 focus:ring-orange-500"
                       onchange="document.getElementById('filter-form').submit()">
                <span class="ml-2 text-sm text-gray-700">Has Cover Image</span>
            </label>
        </div>

        {{-- Clear Filters Button --}}
        @if(array_filter($filters))
            <a href="{{ route('search.index', ['q' => $query, 'tab' => $tab, 'sort' => $sort]) }}" 
               class="block w-full text-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition-colors">
                Clear All Filters
            </a>
        @endif
    </form>
</div>