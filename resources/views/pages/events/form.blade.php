@extends('layouts.default', ['vue' => true])
@section('page-title')
    {{ $event ? "Редактировать событие: ".$event->title : "Добавить событие" }}
@endsection
@section('content')
    <form class="form box" method="POST">
        <div class="box__heading">
            <div class="box__heading__inner">
                @yield('page-title')
            </div>
            <div class="box__heading__buttons">
                <a href="{{ $event ? $event->full_url : route('events.index') }}" class="button button--light">Назад</a>
            </div>
        </div>
        <div class="box__inner">
            <div class="form__content">
                @csrf
                <div class="response"></div>
                <div class="input-container">
                    <label class="input-container__label">Название<span class="input-container__required">*</span></label>
                    <div class="input-container__inner">
                        <input class="input" name="title" value="{{$event ? $event->title : ""}}"/>
                        <span class="input-container__message"></span>
                    </div>
                </div>
                <div class="input-container">
                    <label class="input-container__label">URL</label>
                    <div class="input-container__inner">
                        <input class="input" name="url" value="{{$event ? $event->url : ""}}"/>
                        <span class="input-container__message"></span>
                    </div>
                </div>
                <div class="input-container">
                    <label class="input-container__label">Краткое описание</label>
                    <div class="input-container__inner">
                        <input class="input" name="short_description" value="{{$event ? $event->short_description : ""}}"/>
                        <span class="input-container__message"></span>
                    </div>
                </div>
                <div class="input-container">
                    <label class="input-container__label">Описание</label>
                    <div class="input-container__inner">
                        <tiptap-editor name="description" :content='@json($event ? $event->description : '')'></tiptap-editor>
                        <span class="input-container__message"></span>
                    </div>
                </div>
                <div class="input-container">
                    <label class="input-container__label">Обложка</label>
                    <div class="input-container__inner">
                        <picture-uploader tag="history_event" name="cover_id" :data="{{$event && $event->coverPicture ? $event->coverPicture : "null"}}"></picture-uploader>
                        <span class="input-container__message"></span>
                    </div>
                </div>
                <history-event-editor :data="{{$event ? $event : "null"}}"></history-event-editor>
                <button class="button">Сохранить</button>
            </div>
        </div>
    </form>
@endsection
