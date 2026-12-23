<a href="{{$event->full_url}}" class="big-event"
   style="background-image:url({{$event->coverPicture ? $event->coverPicture->url : ''}})">
    <div class="big-event__texts">
        <div class="big-event__title">{{$event->title}}</div>
        <div
            class="big-event__description">{{$event->short_description}}</div>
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
    </div>
</a>
