@extends('layouts.app')
@section('title', 'My Tasks')
@section('content')

@php
$groups = collect($items)
->sortByDesc(fn ($item) => $item->due_at ?? $item->created_at)
->groupBy(fn ($item) => \Carbon\Carbon::parse($item->due_at ?? $item->created_at)->format('D, d M Y'));
@endphp

<div class="tasks-page">
    <div class="tasks-top">
        <div>
            <h1 class="tasks-heading">My Tasks</h1>
            <div class="tasks-count">{{ count($items) }} tasks · {{ auth()->user()?->name ?? 'Me' }}</div>
        </div>

        <label class="show-done-label">
            <input type="checkbox" id="show-done" checked>
            <span>Show done</span>
        </label>
    </div>

    <!-- flash messages -->
    @if (session('success'))
    <div class="flash-ok">{{ session('success') }}</div>
    @endif
     @if (session('success-delete'))
    <div class="flash-danger">{{ session('success-delete') }}</div>
    @endif
    <!-- end of flash messages -->


    @forelse ($groups as $day => $tasks)
    <section data-group class="day-section">

        <h2 class="day-title">{{ $day }}</h2>

        <!-- fetching tasks details -->
        @foreach ($tasks as $item)
        @php
        $date = \Carbon\Carbon::parse($item->due_at ?? $item->created_at);
        $isDone = $item->status === 'done';
        $isOverdue = ! $isDone && $item->due_at && $date->isPast();
        @endphp

        <article data-status="{{ $item->status }}" class="ui-card">
            <div class="ui-card-head">
                <div class="ui-card-body">
                    <h3 class="ui-card-title">{{ $item->title }}</h3>
                    @if (!empty($item->description))
                    <p class="ui-card-desc">{{ $item->description }}</p>
                    @endif
                </div>

                <div class="ui-card-time">
                    <div>{{ $date->format('d M h:i A') }}</div>
                    <span class="ui-badge {{ $isDone ? 'is-done' : ($isOverdue ? 'is-overdue' : '') }}">
                        {{ $isDone ? 'Completed' : ($isOverdue ? 'Overdue' : 'Open') }}
                    </span>
                </div>
            </div>

            <div class="ui-card-footer">

                <form method="GET" action="{{ route('items.show', $item->id) }}">
                    <button type="submit" class="ui-pill ui-pill-remind">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                        </svg>
                        <span>Details</span>
                    </button>
                </form>
                <form action="{{ route('items.done', $item->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="ui-pill ui-pill-done" aria-label="{{ $isDone ? 'Completed' : 'Mark as Done' }}" @disabled($isDone)>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2.25c1.1 0 2.04.67 2.44 1.63a2.6 2.6 0 0 0 2.86 1.56c1.05-.2 2.1.27 2.65 1.2.55.92.45 2.08-.25 2.89a2.6 2.6 0 0 0 0 3.34c.7.81.8 1.97.25 2.89-.55.93-1.6 1.4-2.65 1.2a2.6 2.6 0 0 0-2.86 1.56A2.62 2.62 0 0 1 12 21.75c-1.1 0-2.04-.67-2.44-1.63a2.6 2.6 0 0 0-2.86-1.56c-1.05.2-2.1-.27-2.65-1.2-.55-.92-.45-2.08.25-2.89a2.6 2.6 0 0 0 0-3.34c-.7-.81-.8-1.97-.25-2.89.55-.93 1.6-1.4 2.65-1.2a2.6 2.6 0 0 0 2.86-1.56A2.62 2.62 0 0 1 12 2.25Zm3.53 7.72a.75.75 0 0 0-1.06-1.06l-3.47 3.47-1.47-1.47a.75.75 0 1 0-1.06 1.06l2 2a.75.75 0 0 0 1.06 0l4-4Z" />
                        </svg>
                        <span>{{ $isDone ? 'Completed' : 'Mark as Done' }}</span>
                    </button>
                </form>
            </div>
        </article>
        @endforeach
        <!-- end of fetching tasks details -->

    </section>

 
    <!-- add new tasks -->
    @empty
    <p class="ui-empty">No tasks yet. Tap + to add one.</p>
    @endforelse
     
    <a href="{{ route('items.create') }}" aria-label="New task" class="ui-fab">+</a>
    <!-- end of the link  -->

</div>

@include('components.script')

@endsection