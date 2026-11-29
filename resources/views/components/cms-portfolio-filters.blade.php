<a href="#" class="at-btn filter-btn btn-sm active" data-filter="all">All Work</a>
@foreach ($categories as $slug => $label)
    <a href="#" class="at-btn filter-btn btn-sm" data-filter="{{ $slug }}">{{ $label }}</a>
@endforeach
