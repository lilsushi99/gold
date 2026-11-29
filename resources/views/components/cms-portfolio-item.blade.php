<div class="mg-portfolio-item anim-zoomin-wrap col-xxl-6 col-lg-7" data-category="{{ $project->category_slug }}">
    <div class="mg-portfolio-thumb  anim-zoomin not-hide-cursor">
        <a class="cursor-hide" href="{{ $project->path() }}">
            <img data-speed=".8" class="w-100" src="{{ $project->cover?->url }}" alt="{{ $project->cover?->alt_text ?: $project->title }}" />
        </a>
    </div>
    <div class="mg-portfolio-content cs-portfolio-content d-flex align-items-center flex-wrap flex-md-nowrap justify-content-between">
        <div class="w-md-75">
            <h3 class="h5 cs-portfolio-title at-title-anim fix mr-20 at-ff-sequel-semi-bold">
                <a href="{{ $project->path() }}" class="at-title-text">{{ $project->title }}</a>
            </h3>
            <p class="fz-font-lg neutral-500">{{ $project->summary }}</p>
        </div>
        <div class="cs-portfolio-tag">
            <ul class="d-flex justify-content-md-end flex-wrap text-nowrap">@foreach (($project->tags ?? []) as $tag)<li><a href="#">{{ $tag }}</a></li>@endforeach</ul>
        </div>
    </div>
</div>
