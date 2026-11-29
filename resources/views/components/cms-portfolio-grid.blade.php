@foreach ($projects as $project)
    @include('components.cms-portfolio-item', ['project' => $project])
@endforeach
