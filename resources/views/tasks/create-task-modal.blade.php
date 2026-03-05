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
                required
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