@extends('layouts.app')
@section('title', 'New task')
@section('content')

<x-masthead title="New task" />

<!-- add new task form -->
<form class="form" action="{{ route('items.store') }}" method="POST">
    @csrf

    @if ($errors->any())
    <ul class="field-error">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    <div class="field">
        <label for="title">Title</label>
        <input class="input" id="title" name="title" type="text" autocomplete="off" placeholder="What needs to be done?" aria-describedby="title-error">
        <p class="field-error" id="title-error" hidden>Enter a title for the task.</p>
    </div>

<div class="field">
    <label for="due">Due date & time</label>
    <input class="input" id="due" name="scheduler" type="datetime-local">
</div>

    <fieldset class="field">
        <legend>Priority</legend>
        <div class="chips">
            <label class="chip"><input type="radio" name="priority" value="low"><span>Low</span></label>
            <label class="chip"><input type="radio" name="priority" value="normal" checked><span>Normal</span></label>
            <label class="chip"><input type="radio" name="priority" value="high"><span>High</span></label>
        </div>
    </fieldset>

    <div class="field">
        <label for="note">Notes</label>
        <textarea class="input" id="note" name="notes" rows="4" placeholder="Optional"></textarea>
    </div>

    <div class="actions">
        <button class="ui-pill ui-pill-done" type="submit">Save task</button>
    </div>
</form>
<!-- end of add new task form -->
@endsection