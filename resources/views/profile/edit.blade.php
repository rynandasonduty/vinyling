@extends('layouts.theme')

@section('title', 'Profile Settings - Vinyling')

@section('content')
    <main class="main">
        <section class="profile-page section container">
            <h1 class="section__title">Profile Settings</h1>

            <div class="profile-settings-container">
                <div class="settings-card">
                    @include('profile.partials.update-profile-information-form')
                </div>
                <div class="settings-card">
                    @include('profile.partials.update-password-form')
                </div>
                <div class="settings-card">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </section>
    </main>
@endsection