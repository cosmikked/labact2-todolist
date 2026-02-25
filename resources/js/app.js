import './bootstrap';

let data = [
    {
        name: "Product Launch", 
        tasks: [
            {name: "Finalize landing page copy", notes: "Review with marketing team before publishing", deadline: "March 10, 2025", status: "todo"},
            {name: "Prepare Q2 budget report", notes: "Include updated revenue projections and expense breakdown", deadline: "April 5, 2025", status: "inprogress"},
            {name: "Update user onboarding flow", notes: "Incorporate feedback from usability testing sessions", deadline: "March 18, 2025", status: "todo"},
            {name: "Schedule client strategy meeting", notes: "Coordinate availability with stakeholders and send agenda in advance", deadline: "March 12, 2025", status: "completed"},
            {name: "Deploy performance optimization patch", notes: "Run full regression tests before pushing to production", deadline: "March 22, 2025", status: "inprogress"}
        ],
        count: 5
    },
    {
        name: "Website Redesign", 
        tasks: [
            {name: "Create wireframes", notes: "Review layout options with UX team", deadline: "March 8, 2025", status: "completed"},
            {name: "Design new homepage mockup", notes: "Follow updated brand guidelines", deadline: "March 15, 2025", status: "inprogress"},
            {name: "Implement responsive styles", notes: "Test across major devices and browsers", deadline: "March 25, 2025", status: "todo"},
            {name: "Optimize images and assets", notes: "Compress files to improve load times", deadline: "March 28, 2025", status: "todo"},
            {name: "QA and bug fixes", notes: "Document and resolve all critical issues", deadline: "April 2, 2025", status: "todo"}
        ],
        count: 5
    },
    {
        name: "Marketing Campaign", 
        tasks: [
            {name: "Define target audience", notes: "Analyze customer data and build personas", deadline: "March 5, 2025", status: "completed"},
            {name: "Write email campaign copy", notes: "Draft 3 variations for A/B testing", deadline: "March 14, 2025", status: "inprogress"},
            {name: "Design social media graphics", notes: "Create assets for Instagram and LinkedIn", deadline: "March 16, 2025", status: "todo"},
            {name: "Launch paid ads", notes: "Set budget and targeting parameters", deadline: "March 20, 2025", status: "todo"},
            {name: "Analyze campaign performance", notes: "Prepare performance report with KPIs", deadline: "April 10, 2025", status: "todo"}
        ],
        count: 5
    },
    {
        name: "Mobile App Development", 
        tasks: [
            {name: "Set up project repository", notes: "Initialize repo with proper branching strategy", deadline: "March 3, 2025", status: "completed"},
            {name: "Develop authentication flow", notes: "Implement login and registration with validation", deadline: "March 18, 2025", status: "inprogress"},
            {name: "Integrate API endpoints", notes: "Connect frontend with backend services", deadline: "March 24, 2025", status: "todo"},
            {name: "Implement push notifications", notes: "Configure Firebase or equivalent service", deadline: "March 27, 2025", status: "todo"},
            {name: "App store submission", notes: "Prepare screenshots and app descriptions", deadline: "April 15, 2025", status: "todo"}
        ],
        count: 5
    },
    {
        name: "Team Operations", 
        tasks: [
            {name: "Conduct performance reviews", notes: "Schedule 1:1 meetings with each team member", deadline: "March 30, 2025", status: "inprogress"},
            {name: "Plan team offsite", notes: "Finalize venue and agenda", deadline: "April 12, 2025", status: "todo"},
            {name: "Update onboarding documentation", notes: "Reflect latest tooling and processes", deadline: "March 22, 2025", status: "todo"},
            {name: "Organize knowledge sharing session", notes: "Assign presenter and topic", deadline: "March 19, 2025", status: "completed"},
            {name: "Review quarterly OKRs", notes: "Assess progress and adjust goals if needed", deadline: "April 5, 2025", status: "todo"}
        ],
        count: 5
    }
];

let selectedListIndex = null;  // index of the selected list item in the data array
let editingListId = null;      // ID of the list currently being edited; null = creating new list
let editingTaskId = null;

const listUl = document.querySelector('.sidebar__lists');
const addListBtn = document.querySelector('.sidebar__section-add-list-btn');
const listFormDialog = document.querySelector('.modal__list-create-form');
const listForm = listFormDialog.querySelector('#list-create-form');
const listConfirmDeleteDialog = document.querySelector('.modal__list-confirm-delete');
const addTaskBtn = document.querySelector('.board-header__add-task-btn');
const taskFormDialog = document.querySelector('.modal__task');
const taskForm = document.querySelector('.modal__form');
const listTitle = document.querySelector('.board-header__title');

listUl.addEventListener('click', (event) => {
    if (event.target.closest('.sidebar__list-delete-btn')) {
        editingListId = event.target.closest('.sidebar__list-item').dataset.listId;
        listConfirmDeleteDialog.showModal();
    } else if (event.target.closest('.sidebar__list-edit-btn')) {
        editingListId = event.target.closest('.sidebar__list-item').dataset.listId;
        openListModal(editingListId);
    } else if (event.target.closest('.sidebar__list-item')) {
        selectedListIndex = event.target.closest('.sidebar__list-item').dataset.listId;
        renderBody(selectedListIndex);
    } 
});

listFormDialog.addEventListener('close', () => {
    if (listFormDialog.returnValue === 'submit') {
        const formData = new FormData(listForm);
        const listName = formData.get('name');

        if (editingListId === null) {
            handleAddList(listName);
            console.log(data);
        } else if (editingListId !== null) {
            handleEditList(editingListId, listName);
        }
    }
    listForm.reset();
});

function openListModal(listId = null) {
  editingListId = listId;
  if (editingListId === null) {
    listFormDialog.showModal();
  } else {
    let editingList = data[editingListId];
    listForm.name.value = editingList.name;
    listFormDialog.showModal();
  }
}


// ADDING DATA //
addListBtn.addEventListener('click', () => {
    openListModal();
});

function handleAddList(name) {
    addList(name);
    listUl.innerHTML = '';
    renderLists();
}

function addList(name) {
    data.push({
        name: name,
        tasks: [],
        count: 0
    });
    console.log(data);
}

// DELETING DATA // 

listConfirmDeleteDialog.addEventListener('close', (e) => {
    if (listConfirmDeleteDialog.returnValue === 'delete') {
        handleRemoveList(editingListId);
    }
});

function handleRemoveList(index) {
    removeList(index);
    listUl.innerHTML = '';
    renderLists();
    editingListId = null;
}

function removeList(index) {
    console.log(index);
    data.splice(index, 1);
}

function handleEditList(index, newName) {
    editList(index, newName);
    listUl.innerHTML = '';
    renderLists();
    editingListId = null;
}

function editList(index, newName) {
    data[index].name = newName;
}

// -------------- TASKS ----------------- // 
function openTaskModal(taskId = null) {
    editingTaskId = taskId;
    if (editingTaskId === null) {
        taskFormDialog.showModal();
    } else if (editingTaskId !== null) {
        let editingTask = data[selectedListIndex][editingTaskId]
        prefillTaskForm(editingTask);
        taskFormDialog.showModal();
    }
}

function prefillTaskForm(task) {
    if (task === null) return;
    taskForm.reset();

    taskForm.name.value = task.name;
    taskForm.date.value = task.deadline;
    taskForm.notes.value = task.notes ?? "";
    taskForm.status.value = task.status;
}

taskFormDialog.addEventListener('close', () => {
    if (taskFormDialog.returnValue === 'submit') {
        const formData = new FormData(taskForm);
        const task = Object.fromEntries(formData.entries());
        console.log('before handleAdd');
        handleAddTask(selectedListIndex, task);
    }
    taskForm.reset();
});

// ADDING TASKS 
addTaskBtn.addEventListener('click', () => {
    openTaskModal();
});

function handleAddTask(listId, task) {
    addTask(listId, task);
    renderBody(listId);
    console.log(editingTaskId);

}
function addTask(listId, task) {
    data[listId].tasks.push(task);
    console.log(data[listId]);
}

// EDITING TASKS 


// DELETING TASKS 

// -------- RENDER FUNCTIONS --------------- // 
function renderBody(listId) {
    listTitle.textContent = data[listId].name;
    renderTasks(listId);
}

// makes an html string for each list then puts it inside the ul element
function renderLists() {
    listUl.innerHTML = data.map(
        task => renderListItem(task))
        .join('');
}

function renderListItem(list) {
    let listId = data.indexOf(list);
    return `
            <li class="sidebar__list-item" data-list-id="${listId}">
                <div class="sidebar__list-content">
                    <span class="sidebar__list-title">${list.name}</span>
                    <span class="sidebar__list-count">${list.count}</span>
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

function renderTasks(listId) {
    let list = data[listId];

    if (list === null) return;

    let todoTasks = filterTasks(listId, 'todo');
    let inprogTasks = filterTasks(listId, 'inprogress');
    let completedTasks = filterTasks(listId, 'completed');
    console.log(completedTasks);
    const todoCol = document.querySelector('#to-do .column__tasks');
    const inprogressCol = document.querySelector('#in-progress .column__tasks');
    const completedCol = document.querySelector('#completed .column__tasks');

    renderTaskColumn(todoCol, listId, todoTasks);
    renderTaskColumn(inprogressCol, listId, inprogTasks);
    renderTaskColumn(completedCol, listId, completedTasks);
}

function renderTaskColumn(column, listId, tasks) {
    column.innerHTML = tasks.map(
        task => renderTaskItem(listId, task))
        .join('');
}

function renderTaskItem(listId, task) {
    let taskId = data[listId].tasks.indexOf(task);
    return `<div class="column__task-item" data-task-id=${taskId}>
                <div class="task-item-header">
                    <span class="task-item-name">${task.name}</span>
                    <button class="task-item-edit-btn">Edit</button>
                    <button class="task-item-delete-btn">Delete</button>
                </div>
                <div class="task-item-body">
                    <div class="task-item-notes">${task.notes}</div>
                    <hr>
                </div>
                <div class="task-item-footer">
                    <span class="task-item-due-label">DUE</span>
                    <span class="task-item-due-date">${task.deadline}</span>
                </div>
            </div>`;
}

// ---------- UTILITY FUNCTIONS ----------- //

function filterTasks(listId, status) {
    return data[listId].tasks.filter(task => task.status === status)
}


function runApp() {
    renderLists();

    if (data !== null) {
        selectedListIndex = 0;
    }

    renderBody(selectedListIndex);
}

runApp();