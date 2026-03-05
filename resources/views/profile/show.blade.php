@extends('layout.app')

@section('body')
    <div class="profile-page">

        {{-- TOP NAV --}}
        <div class="profile-nav">
            <a href="{{ route('tasks.index') }}" class="profile-nav__back">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" width="16px">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Back
            </a>
            <div class="profile-nav__brand">
                <div class="profile-nav__brand-icon">&#10022;</div>
                <span class="profile-nav__brand-name">TASKFLOW</span>
            </div>
        </div>

        <div class="profile-content">

            {{-- PROFILE HERO CARD --}}
            <div class="profile-card">
                <div class="profile-card__avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}{{ strtoupper(substr(strstr($user->name, ' '), 1, 1)) }}
                </div>
                <h2 class="profile-card__name">{{ $user->name }}</h2>
                <span class="profile-card__email">{{ $user->email }}</span>
            </div>

            {{-- PROFILE DETAILS CARD --}}
            <div class="profile-details-card" id="js-profile-details">
                <div class="profile-details-card__header">
                    <span class="profile-details-card__title">Profile Details</span>
                    <button class="profile-details-card__edit-btn" id="js-edit-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" width="14px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                        </svg>
                        Edit
                    </button>
                </div>
                <div class="profile-details-card__row">
                    <span class="profile-details-card__label">Full Name</span>
                    <span class="profile-details-card__value">{{ $user->name }}</span>
                </div>
                <div class="profile-details-card__row">
                    <span class="profile-details-card__label">Email Address</span>
                    <span class="profile-details-card__value">{{ $user->email }}</span>
                </div>
            </div>

            {{-- EDIT PROFILE FORM (hidden by default) --}}
            <div class="profile-edit-card" id="js-profile-edit" style="display: none;">
                <div class="profile-details-card__header">
                    <span class="profile-details-card__title">Edit Profile</span>
                    <button class="profile-edit-card__cancel-btn" id="js-cancel-btn" type="button">
                        &times; Cancel
                    </button>
                </div>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    @if ($errors->any())
                        <ul class="profile-edit-card__errors">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="profile-edit-card__field">
                        <label class="profile-edit-card__label" for="edit-name">FULL NAME</label>
                        <input class="profile-edit-card__input" type="text" id="edit-name" name="name"
                            value="{{ old('name', $user->name) }}" />
                    </div>
                    <div class="profile-edit-card__field">
                        <label class="profile-edit-card__label" for="edit-email">EMAIL ADDRESS</label>
                        <input class="profile-edit-card__input" type="email" id="edit-email" name="email"
                            value="{{ old('email', $user->email) }}" />
                    </div>
                    <div class="profile-edit-card__field">
                        <label class="profile-edit-card__label" for="edit-password">NEW PASSWORD</label>
                        <input class="profile-edit-card__input" type="password" id="edit-password" name="password"
                            placeholder="Leave blank to keep current password" />
                    </div>
                    <div class="profile-edit-card__field">
                        <label class="profile-edit-card__label" for="edit-password-confirm">CONFIRM NEW PASSWORD</label>
                        <input class="profile-edit-card__input" type="password" id="edit-password-confirm"
                            name="password_confirmation" placeholder="Repeat new password" />
                    </div>

                    <div class="profile-edit-card__actions">
                        <button type="button" class="profile-edit-card__btn profile-edit-card__btn--cancel"
                            id="js-cancel-btn-2">
                            Cancel
                        </button>
                        <button type="submit" class="profile-edit-card__btn profile-edit-card__btn--save">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            {{-- LOG OUT --}}
            <div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="profile-logout-btn">
                        &rarr; Log Out
                    </button>
                </form>
            </div>
        
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const detailsCard = document.getElementById('js-profile-details');
        const editCard = document.getElementById('js-profile-edit');

        function showEdit() {
            detailsCard.style.display = 'none';
            editCard.style.display = '';
        }

        function showDetails() {
            editCard.style.display = 'none';
            detailsCard.style.display = '';
        }

        document.getElementById('js-edit-btn').addEventListener('click', showEdit);
        document.getElementById('js-cancel-btn').addEventListener('click', showDetails);
        document.getElementById('js-cancel-btn-2').addEventListener('click', showDetails);

        // If validation failed, re-open the edit form automatically
        @if ($errors->any())
            showEdit();
        @endif
    </script>
@endpush