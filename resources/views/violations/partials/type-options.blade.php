<option value="all" @selected($filters['type'] === 'all')>All incident types</option>
@foreach ($types as $type)
    <option value="{{ $type }}" @selected($filters['type'] === $type)>{{ $type }}</option>
@endforeach
