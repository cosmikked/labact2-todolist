<div class="sidebar">
    <div class="sidebar__brand">
        <div class="sidebar__brand-icon">&#10022;</div>
        <div class="sidebar__brand-text">
            <span class="sidebar__brand-name">TASKFLOW</span>
            <span class="sidebar__brand-tagline">Organize your work</span>
        </div>
    </div>
    <div class="sidebar__body">
        <div class="sidebar__section-header">
            <span class="sidebar__section-label">MY LISTS</span>
            <button class="sidebar__section-add-list-btn">+</button>
        </div>

        <div class="sidebar__lists-container" id="js-lists-container">
            <ul class="sidebar__lists">
            </ul>
        </div>
    </div>

    <div class="sidebar_profile-section">
        <div>
            <form method="GET" action="{{ route('profile.index') }}">
            <button type="submit" class="sidebar__profile-view">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" width="30px">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
                <span>View Profile</span>
            </button>
        </form>
        </div>
        
        <div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar__profile-logout">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="30px">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                    </svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </div>
</div>