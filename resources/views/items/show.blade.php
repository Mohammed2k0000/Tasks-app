@extends('layouts.app')
@section('title', $item['title'])
@section('hide-tabs', true)
@section('content')

<x-top-bar :back="route('home')" />

<!-- task details -->
<div class="chips">
    <label class="chip"><span>
            <h1 class="tasks-heading">{{ $item['title'] }}</h1>
        </span></label>
</div>

<br>

<dl class="facts">
    <div class="fact">
        <dt>Due</dt>
        <dd>{{ $item->scheduler}}</dd>
    </div>
    <div class="fact">
        <dt>Priority</dt>
        <dd>{{ $item->priority }}</dd>
    </div>
    <div class="fact">
        <dt>Status</dt>
        <dd>{{ $item->status }}</dd>
    </div>
</dl>

@if ($item['note'])
<p class="prose">{{ $item['note'] }}</p>
@endif
<!-- end of task details -->

<!-- update status form -->
@if($item['status']=='done')
<form action="{{ route('items.undone', $item->id) }}" method="POST">
    @csrf
    @method('PATCH')
    <div class="actions">
        <button type="submit" class="btn btn-primary" type="button" data-toggle-done data-next="{{ route('home') }}" data-message="{{ $item['status']==='pending' ? 'Task reopened' : 'Task marked as pending' }}">
            {{ $item['status']==='pending' ? 'Mark as done' : 'Mark as pending' }}
        </button>
        <button class="btn btn-quiet" type="button" data-open-sheet>Delete task</button>
    </div>
</form>
@else
<form action="{{ route('items.done', $item->id) }}" method="POST">
    @csrf
    @method('PATCH')
    <div class="actions">
        <button type="submit" class="btn btn-primary" type="button" data-toggle-done data-next="{{ route('home') }}" data-message="{{ $item['done'] ? 'Task reopened' : 'Task marked as done' }}">
            {{ $item['done'] ? 'Mark as open' : 'Mark as done' }}
        </button>
        <button class="btn btn-quiet" type="button" data-open-sheet>Delete task</button>
    </div>
</form>
@endif
<!-- end of status form -->

<!-- delete dialog -->
<dialog class="sheet" data-sheet aria-labelledby="sheet-title">
    <h2 id="sheet-title">Delete this task?</h2>
    <p>You can't undo this.</p>
    <div class="actions">
        <form action="{{ route('items.destroy', $item->id) }}" method="POST" id="delete-form">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">Delete task</button>
            <button class="btn btn-quiet" type="button" data-close-sheet>Keep task</button>
        </form>
    </div>
</dialog>
<!-- end of delete dialog -->
@endsection