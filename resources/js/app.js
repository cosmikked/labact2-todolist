import './bootstrap';

// let data = [];
// let selectedListIndex = null;  // index of the selected list item in the data array
let editingListId = null;      // ID of the list currently being edited; null = creating new list
let editingTaskId = null;

const listUl = document.querySelector('.sidebar__lists');
const addListBtn = document.querySelector('.sidebar__section-add-list-btn');
const listFormDialog = document.querySelector('.modal__list-create-form');
const listForm = listFormDialog.querySelector('#list-create-form');
const confirmDeleteDialog = document.querySelector('.modal__confirm-delete');
const confirmDeleteMessage = document.querySelector('#confirm-delete-message');
let deletingType = null;
let deletingTaskId = null;
const addTaskBtn = document.querySelector('.board-header__add-task-btn');
const taskFormDialog = document.querySelector('.modal__task');
const taskForm = document.querySelector('.modal__form');
const listTitle = document.querySelector('.board-header__title');
const taskBoards = document.querySelector('.board-columns');

const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content;

listUl.addEventListener('click', async (event) => {
    if (event.target.closest('.sidebar__list-delete-btn')) {
        editingListId = event.target.closest('.sidebar__list-item').dataset.listId;
        deletingType = 'list';
        confirmDeleteMessage.textContent = 'This action deletes this list and all its associated tasks.';
        confirmDeleteDialog.showModal();
    } else if (event.target.closest('.sidebar__list-edit-btn')) {
        editingListId = event.target.closest('.sidebar__list-item').dataset.listId;
        console.log(`before openListModal ${data}`);
        openListModal(editingListId);
    } else if (event.target.closest('.sidebar__list-item')) {
        selectedListIndex = event.target.closest('.sidebar__list-item').dataset.listId;
        // console.log(`${selectedListIndex} in listUl event listener`);
        // console.log(data);
        await renderBody(selectedListIndex);
    } 
});

listFormDialog.addEventListener('close', async () => {
    if (listFormDialog.returnValue === 'submit') {
        const formData = new FormData(listForm);
        // const listName = formData.get('name');

        if (editingListId === null) {
            await handleAddList(formData);
            // console.log(data);
        } else if (editingListId !== null) {
            console.log(`before handleEditList ${data}`);
            await handleEditList(editingListId, formData);
        }
    }
    listForm.reset();
});

function openListModal(listId = null) {
  if (listId === null) {
    listFormDialog.showModal();
  } else {
    const listIndex = parseInt(listId);
    let editingList = data.find(list => list.id === listIndex);
    console.log(listId);
    console.log(editingList);
    listForm.name.value = editingList.name;
    listFormDialog.showModal();
  }
}


// ADDING DATA //
addListBtn.addEventListener('click', () => {
    openListModal();
});

async function handleAddList(formData) {
    let taskList = await addList(formData);
    data.push(taskList);
    console.log(data);
    listUl.innerHTML = '';
    renderLists();
    selectedListIndex = taskList.id;
    renderBody(selectedListIndex);
}

async function addList(formData) {
    const response = await fetch('/taskLists', {
        method: "POST",
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
        },
        body: formData
    });

    if(response.status !== 201) {
        throw new Error('Unable to create list');
    }

    return await response.json();
}

// DELETING DATA // 

confirmDeleteDialog.addEventListener('close', async (e) => {
    if (confirmDeleteDialog.returnValue === 'delete') {
        if (deletingType === 'list') {
            await handleRemoveList(editingListId);
        } else if (deletingType === 'task') {
            await handleDeleteTask(selectedListIndex, deletingTaskId);
        }
    }
    deletingType = null;
    deletingTaskId = null;
});

async function handleRemoveList(listId) {
    const isRemoved = await removeList(listId);
    if(isRemoved) {
        const index = data.indexOf(data.find(list => list.id === parseInt(listId)));
        data.splice(index, 1)
        listUl.innerHTML = '';
        renderLists();
        selectedListIndex = data[0]?.id;
        renderBody(selectedListIndex);
        editingListId = null;
    }
}

async function removeList(listId) {
    const response = await fetch(`/taskLists/${listId}/delete`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        }
    });

    if(!response.ok) {
        throw new Error('Unable to delete list');
    }

    return true;
}

// EDITING DATA //
async function handleEditList(listId, formData) {
    const updatedList = await editList(listId, formData);
    console.log(data);
    data.splice(listId - 1, 1, updatedList);
    console.log(data);
    listUl.innerHTML = '';
    renderLists();
    editingListId = null;
}

async function editList(listId, formData) {
    formData.append('_method', 'PATCH');
    const response = await fetch(`/taskLists/${listId}/edit`, {
        method: "POST",
        headers: {
            'Accept-Type' : 'application/json',
            'X-CSRF-TOKEN' : getCsrfToken()
        },
        body: formData
    });

    if(!response.ok) {
        throw new Error('Unable to update list');
    }

    return await response.json();
}

// -------------- TASKS ----------------- // 
taskBoards.addEventListener('click', (event) => {
    if(event.target.closest('.task-item-edit-btn')) {
        let selectedTaskId = event.target.closest('.column__task-item').dataset.taskId;
        openTaskModal(selectedTaskId);
    } else if(event.target.closest('.task-item-delete-btn')) {
        deletingTaskId = event.target.closest('.column__task-item').dataset.taskId;
        deletingType = 'task';
        confirmDeleteMessage.textContent = 'This action permanently deletes this task.';
        confirmDeleteDialog.showModal();
    }
});

const statusOptions = document.querySelectorAll('.status-picker__option');
const statusInput = document.querySelector('#task-status');

statusOptions.forEach(option => {
    option.addEventListener('click', () => {
        statusInput.value = option.dataset.status;

        statusOptions.forEach(o => o.classList.remove('status-picker__option--active'));
        option.classList.add('status-picker__option--active');
    });
});

function openTaskModal(taskId = null) {
    if (taskId === null) {
        taskFormDialog.showModal();
    } else if (taskId !== null) {
        editingTaskId = parseInt(taskId);
        const currentList = data.find(list => list.id === selectedListIndex)
        let editingTask = currentList.tasks.find(task => task.id === parseInt(taskId));
        prefillTaskForm(editingTask);
        taskFormDialog.showModal();
    }
}

function prefillTaskForm(task) {
    if (task === null) return;
    taskForm.reset();

    taskForm.name.value = task.name;
    taskForm.deadline.value = task.deadline;
    taskForm.notes.value = task.notes ?? "";
    taskForm.status.value = task.status;
}

taskFormDialog.addEventListener('close', async () => {
    if (taskFormDialog.returnValue === 'submit') {
        const formData = new FormData(taskForm);
        // const task = Object.fromEntries(formData.entries());
        // console.log('before handleAdd');

        if(editingTaskId === null) {
            console.log('hello');
            await handleAddTask(selectedListIndex, formData);
        } else {
            await handleEditTask(selectedListIndex, editingTaskId, formData);
        }
        
    }
    taskForm.reset();
});

async function fetchTasks(listId) {
    const response = await fetch(`/taskLists/${listId}/tasks`, {
        method: "GET",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": getCsrfToken(),
        }
    });

    if(response.status === 401) {
        window.location.href = '/login';
        return;
    }

    if(!response.ok) {
        throw new Error('Failed to fetch tasks');
    }

    return await response.json();
}



// ADDING TASKS 
addTaskBtn.addEventListener('click', () => {
    openTaskModal();
});

async function handleAddTask(listId, formData) {
    const task = await addTask(listId, formData);
    console.log(data);
    console.log(listId);
    data.find(list => list.id == listId).tasks.push(task);
    renderBody(listId);
    console.log(editingTaskId);

}
async function addTask(listId, formData) {
    const response = await fetch(`/taskLists/${listId}/tasks`, {
        method: "POST",
        headers: {
            'Accept' : 'application/json',
            'X-CSRF-TOKEN' : getCsrfToken()
        },
        body: formData
    });

    if(!response.ok) {
        throw new Error('Unable to create task');
    }

    return await response.json();
}

// EDITING TASKS 
async function handleEditTask(listId, taskId, formData) {
    const updatedTask = await editTask(listId, taskId, formData);
    renderBody(listId);
    const currentList = data.find(list => list.id == listId);
    const taskIndex = currentList.tasks.indexOf(currentList.tasks.find(task => task.id == taskId));
    currentList.tasks.splice(taskIndex, 1, updatedTask);
    renderBody(listId);
}

async function editTask(listId, taskId, formData) {
    console.log(formData);
    formData.append('_method', 'PATCH');
    
    const response = await fetch(`/taskLists/${listId}/tasks/${taskId}/edit`, {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        }, 
        body: formData
    });

    if(!response.ok) {
        throw new Error('Unable to edit task');
    }

    return await response.json();

}

// DELETING TASKS 
async function deleteTask(listId, taskId) {
    const response = await fetch(`/taskLists/${listId}/tasks/${taskId}/delete`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        }
    });

    if (!response.ok) {
        throw new Error('Unable to delete task');
    }

    return true;
}

async function handleDeleteTask(listId, taskId) {
    const isDeleted = await deleteTask(listId, taskId);
    if(isDeleted) {
        const currentList = data.find(list => list.id === parseInt(listId));
        const taskIndex = currentList.tasks.findIndex(task => task.id === parseInt(taskId));
        currentList.tasks.splice(taskIndex, 1);
        renderBody(listId);
    }
}

// -------- RENDER FUNCTIONS --------------- // 

window.addEventListener('DOMContentLoaded', () => {
    renderLists();
    // console.log(selectedListIndex);
    renderBody(selectedListIndex);
});

// renders the task columns and the tasks for the currently selected list 
async function renderBody(listId) {
    if(data.length === 0) {
        console.log(data.length);
        console.log(`in renderBody ${data}`);
        renderEmptyListsState();
        return;
    }

    if(!taskBoards.querySelector('.column')) {
        restoreTaskColumns();
    }

    console.log('hello');
    // console.log(data);
    const listIndex = parseInt(listId);
    let currentList = data.find(item => item.id === listIndex);
    listTitle.textContent = currentList.name;
    await renderTasks(currentList);
}

function renderEmptyListsState() {
    listTitle.textContent = '';
    const allCols = taskBoards.querySelectorAll('.column__tasks');
    allCols.forEach(col => col.innerHTML = '');
    taskBoards.innerHTML = `
        <div class="board-empty-state">
            <p>No lists yet.</p>
            <p>Create a list to get started.</p>
        </div>
    `;
    return;
}

// makes an html string for each list then puts it inside the ul element
function renderLists() {
    listUl.innerHTML = data.map(
        taskList => renderListItem(taskList))
        .join('');
}

function renderListItem(list) {
    // console.log()
    let count = list.tasks?.length;
    // console.log(`${listId} in renderListItem`)
    return `
            <li class="sidebar__list-item" data-list-id="${list.id}">
                <div class="sidebar__list-content">
                    <span class="sidebar__list-title">${list.name}</span>
                    <div class="sidebar__list-right">
                        <button class="sidebar__list-edit-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="13px">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                            </svg>
                        </button>
                        <button class="sidebar__list-delete-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="15px">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </li>
        `;
}

// renders the tasks inside the to do, in progress, and completed columns
async function renderTasks(list) {
    // let list = data[listId];

    if (list === null) return;

    try {
        let tasks = await fetchTasks(list.id);

        let todoTasks = filterTasks(tasks, 'todo');
        let inprogTasks = filterTasks(tasks, 'inprogress');
        let completedTasks = filterTasks(tasks, 'completed');
        console.log(completedTasks);
        const todoCol = document.querySelector('#to-do .column__tasks');
        const inprogressCol = document.querySelector('#in-progress .column__tasks');
        const completedCol = document.querySelector('#completed .column__tasks');

        renderTaskColumn(todoCol, todoTasks);
        renderTaskColumn(inprogressCol, inprogTasks);
        renderTaskColumn(completedCol, completedTasks);
    } catch (error) {
        console.error('Error rendering tasks:', error);
    }
    
}

function restoreTaskColumns() {
    taskBoards.innerHTML = `
            <div class="column" id="to-do">
                <div class="column__header">
                    <span class="column-label">To Do</span>
                    <div class="column__header-right">
                        <span class="column-indicator"></span>
                        <span class="column-task-count">0</span>
                    </div>
                </div>
                <div class="column__tasks"></div>
            </div>
            <div class="column" id="in-progress">
                <div class="column__header">
                    <span class="column-label">In Progress</span>
                    <div class="column__header-right">
                        <span class="column-indicator"></span>
                        <span class="column-task-count">0</span>
                    </div>
                </div>
                <div class="column__tasks"></div>
            </div>
            <div class="column" id="completed">
                <div class="column__header">
                    <span class="column-label">Completed</span>
                    <div class="column__header-right">
                        <span class="column-indicator"></span>
                        <span class="column-task-count">0</span>
                    </div>
                </div>
                <div class="column__tasks"></div>
            </div>
        `;
}

function renderTaskColumn(column, tasks) {
    column.innerHTML = tasks.map(
        task => renderTaskItem(task))
        .join('');
}

function renderTaskItem(task) {
    return `<div class="column__task-item" data-task-id=${task.id}>
                <div class="task-item-header">
                    <span class="task-item-name">${task.name}</span>
                    <button class="task-item-edit-btn">Edit</button>
                    <button class="task-item-delete-btn">Delete</button>
                </div>
                <div class="task-item-body">
                    <div class="task-item-notes">${task.notes ?? ''}</div>
                    <hr>
                </div>
                <div class="task-item-footer">
                    <span class="task-item-due-label">DUE</span>
                    <span class="task-item-due-date">${task.deadline}</span>
                </div>
            </div>`;
}

function renderTaskCount() {

}
// ---------- UTILITY FUNCTIONS ----------- //

function filterTasks(tasks, status) {
    return tasks.filter(task => task.status === status)
}


function runApp() {
    renderLists();

    if (data !== null) {
        selectedListIndex = 0;
    }

    renderBody(selectedListIndex);
}

// runApp();