<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css'])
    </head>
    <body>
        <div class="app">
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
                        <ul class="sidebar__lists"></ul>
                    </div>

                    <div class="progress-card">
                        <div class="progress-card__header">
                            <div class="progress-card__meta">
                                <span class="progress-card__title">Product Launch</span>
                                <span class="progress-card__subtitle">1 of 3 done</span>
                            </div>
                            <span class="progress-card__percentage">33%</span>
                        </div>

                        <div class="progress-card__bar">
                            <div class="progress-card__bar-fill"></div>
                        </div>

                        <div class="progress-card__stats">
                            <div class="progress-card__stat" id="to-do">
                                <span class="progress-card__stat-value">1</span>
                                <span class="progress-card__stat-label">To Do</span>
                            </div>
                            <div class="progress-card__stat" id="inprog">
                                <span class="progress-card__stat-value">1</span>
                                <span class="progress-card__stat-label">In Prog.</span>
                            </div>
                            <div class="progress-card__stat" id="complete">
                                <span class="progress-card__stat-value">1</span>
                                <span class="progress-card__stat-label">Completed</span>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="sidebar_profile-section">
                    <div class="sidebar__profile-view">
                        
                        </svg><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="30px">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <span>View Profile</span>
                    </div>
                    <div class="sidebar__profile-logout">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="30px">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                        </svg>
                        <span>Log Out</span>
                    </div>
                </div>
            </div>

            <div class="main">
                <div class="board-header">
                    <h3 class="board-header__title">My List</h3>
                    <button class="board-header__add-task-btn">+ Add Task</button>
                </div>

                <div class="board">
                    <div class="board-columns">
                        <div class="column" id="to-do">
                            <div class="column__header">
                                <div class="column__header-right">
                                    <div class="column-indicator"></div>
                                    <span class="column-label">To Do</span>
                                </div>
                                <span class="column-task-count">0</span>
                            </div>
                            <div class="column__tasks">
                            </div>
                        </div>
                        <div class="column" id="in-progress">
                            <div class="column__header">
                                <div class="column__header-right">
                                    <div class="column-indicator"></div>
                                    <span class="column-label">In Progress</span>
                                </div>
                                <span class="column-task-count">0</span>
                            </div>
                            <div class="column__tasks">
                            </div>
                        </div>
                        <div class="column" id="completed">
                            <div class="column__header">
                                <div class="column__header-right">
                                    <div class="column-indicator"></div>
                                    <span class="column-label">Completed</span>
                                </div>
                                <span class="column-task-count">0</span>
                            </div>
                            <div class="column__tasks">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODALS --}}

            <dialog class="modal__list-create-form">
                <form id="list-create-form" method="dialog">
                    <label for="name">List Name</label>
                    <input type="text" id="name" name="name" required>
                    <div class="modal__actions">
                        <button class="cancel-btn" value="cancel" formnovalidate>Cancel</button>
                        <button class="submit-btn" value="submit">Create List</button>
                    </div>
                </form>
            </dialog>

            <dialog class="modal__list-confirm-delete">
                <p>This action deletes this list and its associated tasks.</p>
                <p>Do you want to continue?</p>
                <form method="dialog">
                    <div class="modal__actions">
                        <button class="cancel-btn" value="cancel">Cancel</button>
                        <button class="delete-btn" value="delete">Delete</button>
                    </div>
                </form>
            </dialog>

            <dialog class="modal modal__task">
                <div class="modal__header">
                    <span class="modal__title">Add New Task</span>
                    <button class="modal__close-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form class="modal__form" method="dialog">
                    <div class="field">
                        <label class="field__label" for="task-name">Task Name</label>
                        <input
                            class="field__input"
                            type="text"
                            id="task-name"
                            name="name"
                            placeholder="What needs to be done?"
                            required
                        >
                    </div>
                    <div class="field">
                        <label class="field__label" for="task-date">Due Date</label>
                        <input
                            class="field__input"
                            type="date"
                            id="task-date"
                            name="deadline"
                        >
                    </div>
                    <div class="field">
                        <label class="field__label" for="task-notes">Notes</label>
                        <textarea
                            class="field__textarea"
                            id="task-notes"
                            name="notes"
                            placeholder="Any additional context or details..."
                            rows="4"
                        ></textarea>
                    </div>
                    <div class="field">
                        <label class="field__label">Status</label>
                        <div class="status-picker">
                            <button type="button" class="status-picker__option status-picker__option--todo status-picker__option--active js-status-option" data-status="todo">
                                <span class="status-picker__dot"></span>
                                To Do
                            </button>
                            <button type="button" class="status-picker__option status-picker__option--inprog js-status-option" data-status="inprogress">
                                <span class="status-picker__dot"></span>
                                In Progress
                            </button>
                            <button type="button" class="status-picker__option status-picker__option--done js-status-option" data-status="completed">
                                <span class="status-picker__dot"></span>
                                Completed
                            </button>
                        </div>
                        {{-- hidden input carries the selected status value on submit --}}
                        <input type="hidden" id="task-status" name="status" value="todo">
                    </div>
                    <div class="modal__footer">
                        <button class="btn btn--ghost" value="cancel" formnovalidate>Cancel</button>
                        <button class="btn btn--primary" value="submit">Add Task</button>
                    </div>

                </form>
            </dialog>
        </div>

        @vite(['resources/js/app.js'])
    </body>
</html>
