@extends('layout.app')

@push('scripts')
<script>
    let data = @json($taskLists);   
    let selectedListIndex = @json($currentListId);
    if (selectedListIndex) {
        data[0].tasks = @json($firstListTasks);
    }
    console.log(data); 
</script>
@endpush 

@section('body')
    @include('layout.sidebar')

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
                    </div>
                    <div class="column__tasks">
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('tasks.create-list-modal')
    @include('tasks.create-task-modal')
    @include('tasks.delete-modal')
@endsection



{{-- @push('scripts')
    @vite('resources/js/app.js')
@endpush --}}