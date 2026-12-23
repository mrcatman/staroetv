@extends('layouts.default')
@section('page-title')
    {{$event->title}}
@endsection
@section('head')
    <meta property="og:title" content="{{$event->title}}"/>
    <meta property="og:description" content="{{$event->short_description}}"/>
    @if ($event->coverPicture)
        <meta property="og:image" content="https://staroetv.su/{{$event->coverPicture->url}}"/>
    @endif
@endsection
@section('content')
    <div class="row row--stretch">
        <div class="col col--2">
            <div class="box">
                <div class="box__breadcrumbs">
                    <div class="breadcrumbs">
                        <a class="breadcrumbs__item"
                           href="{{route('events.index')}}">Подборки записей</a>
                        <a class="breadcrumbs__item breadcrumbs__item--current">{{$event->title}}</a>
                    </div>
                </div>
                <div class="box__heading">
                    <h1 class="box__heading__inner">
                        {{$event->title}}
                    </h1>
                    <div class="box__heading__right">
                        @if ($event->can_edit || \App\Helpers\PermissionsHelper::allows('historyapprove'))
                            <span class="button button--light button--dropdown">
                            <span class="button--dropdown__text">Действия</span>
                            <span class="button--dropdown__icon">
                                <i class="fa fa-chevron-down"></i>
                            </span>
                            <div class="menu button--dropdown__list">
                                @if ($event->can_edit)
                                    <a class="menu__item button--dropdown__list__item"
                                       href="/events/{{$event->id}}/edit">Редактировать</a>
                                @endif
                                @if (\App\Helpers\PermissionsHelper::allows('historyapprove'))
                                    <a class="menu__item button--dropdown__list__item" data-approve="events"
                                       data-approve-id="{{$event->id}}">{{$event->pending ? "Одобрить" : "Скрыть"}}</a>
                                @endif
                                @if ($event->can_edit)
                                    <a class="menu__item button--dropdown__list__item"
                                       data-confirm-form-input-value="{{$event->id}}"
                                       data-confirm-form-text="Вы уверены, что хотите удалить подборку?"
                                       data-confirm-form-url="/events/delete">Удалить</a>
                                @endif
                            </div>
                        </span>
                        @endif
                    </div>
                </div>
                <div class="box__inner">
                    @if ( $event->description != '')
                        <div class="text-content">
                            {!! $event->description !!}
                        </div>
                    @endif

                    @if ($event->unsorted)
                        <div class="categories-list">
                            <a class="category @if (!$block) category--active @endif" href="{{$event->full_url}}">
                                Все
                            </a>
                            @foreach ($event->blocks as $block_item)
                                <a class="category @if ($block && $block_item->id == $block->id) category--active @endif"
                                   href="{{route('events.show', $event->url)}}?category={{$block_item->id}}">
                                    {{strip_tags($block_item->description)}}
                                </a>
                            @endforeach
                        </div>
                    @else
                        @foreach ($event->blocks as $block)
                            <hr/>
                            <div class="text-content">
                                {!! $block->description !!}
                            </div>

                            @if ($block->records->count() > 0)
                                <div
                                    class="event-page__records @if (count($block->records) > 1) event-page__records--many @endif">
                                    @foreach($block->records as $record)
                                        <div class="event-page__player-container__outer">
                                            <div class="event-page__player-container">
                                                @include('blocks.records.player', ['record' => $record])
                                            </div>
                                            <div class="event-page__player-container__title">{{$record->title}}</div>
                                            @if ($record->block_description)
                                                <div
                                                    class="event-page__player-container__description">{{$record->block_description}}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endforeach
                    @endif

                    @include('blocks.global.share')
                </div>
            </div>
            @if ($event->unsorted)
                @include('blocks.records.list', ['conditions' => $records_conditions])
            @endif
            @include('blocks.comments.list', ['class' => 'event-page__comments', 'ajax' => false, 'page' => 1, 'conditions' => ['material_type' => \App\Constants\MaterialTypes::TYPE_HISTORY_EVENTS, 'material_id' => $event->id]])
        </div>
        <!--
        <div class="col col--sidebar">
            @include('blocks.global.generic-sidebar')
        </div>
        -->
    </div>
@endsection
