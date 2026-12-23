<a href="{{$event->full_url}}" class="event @if ($event->pending) event--pending @endif">

    @if ($event->coverPicture)
        <div class="event__cover"
           style="background-image:url({{$event->coverPicture->url}})"></div>
    @endif
    <div class="event__texts">
        <div class="event__title">{{$event->title}}</div>
        <div class="icon-blocks">
            <span class="icon-block">
                <i class="fa fa-video"></i><span class="icon-block__text">{{$event->records_count}}</span>
            </span>
            @if ($event->date)
            <span class="icon-block">
                <i class="fa fa-calendar"></i><span class="icon-block__text">{{$event->date_formatted}}</span>
            </span>
            @endif
        </div>
        <div class="event__short-description">
            {{$event->short_description}}
        </div>

    </div>
</a>
