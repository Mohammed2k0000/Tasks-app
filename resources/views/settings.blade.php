@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <x-masthead title="Settings" />

    <h2 class="group-title">Appearance</h2>
    <div class="group">
        <div class="seg" role="group" aria-label="Theme">
            <button type="button" data-theme-set="auto"  aria-pressed="true">Automatic</button>
            <button type="button" data-theme-set="light" aria-pressed="false">Light</button>
            <button type="button" data-theme-set="dark"  aria-pressed="false">Dark</button>
        </div>
    </div>

    <h2 class="group-title">Notifications</h2>
    <div class="group">
        <label class="setting">
            <span>
                Due date reminders
                <span class="setting-hint">Get a reminder on the morning a task is due.</span>
            </span>
            <span class="switch"><input type="checkbox" role="switch" data-pref="reminders" checked><span></span></span>
        </label>
        <label class="setting">
            <span>Sounds</span>
            <span class="switch"><input type="checkbox" role="switch" data-pref="sounds"><span></span></span>
        </label>
    </div>

    <h2 class="group-title">About</h2>
    <div class="group">
        <div class="setting">
            <span>Version</span>
            <span class="setting-value">1.0.0</span>
        </div>
        <a class="setting" href="#">
            <span>Privacy policy</span>
            <svg class="flip setting-value" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
@endsection
