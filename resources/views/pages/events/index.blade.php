@extends('layouts.default')
@section('page-title')
    Подборки записей
@endsection
@section('content')
    <div class="row row--align-start">
        <div class="col col--2-5">
            <div class="box">
                <div class="box__heading">
                    <h1 class="box__heading__inner">
                        Подборки записей
                    </h1>
                    <div class="box__heading__buttons">
                        <a href="/events/add" class="button">Предложить свою</a>
                    </div>
                </div>
                <div class="box__inner">
                    @if ($big_event)
                        @include('blocks.events.item-big', ['event' => $big_event])
                    @endif
                    @foreach($events as $event)
                        @include('blocks.events.item', ['event' => $event])
                    @endforeach
                </div>
            </div>

            <div class="pager-container pager-container--box">
                {{$events->links()}}
            </div>
        </div>
        <div class="col col--sidebar">
            @include('blocks.global.generic-sidebar')
        </div>
    </div>
@endsection
