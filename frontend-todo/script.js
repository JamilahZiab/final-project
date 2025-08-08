// Select the tags I need
const taskInput = document.getElementById("taskInput");
const taskList = document.getElementById("taskList");
const pageBody = document.getElementById("page_body");
const themeToggleBtn = document.getElementById("themeToggleBtn");

// Functions
function addTask() {
    let text = taskInput.value;

    if (text === "") {
        alert("Please type something!");
        return;
    }

    // Create task div
    let newTask = document.createElement("div");
    newTask.classList.add("task-item");
    newTask.innerHTML =
        text +
        " <button onclick='markDone(this)'>Done</button>" +
        " <button onclick='editTask(this)'>Edit</button>" +
        " <button onclick='deleteTask(this)'>Delete</button>";

    taskList.appendChild(newTask);

    taskInput.value = "";
}

function markDone(button) {
    let taskDiv = button.parentElement;
    taskDiv.classList.toggle("done");
}

function editTask(button) {
    let taskDiv = button.parentElement;
    let oldText = taskDiv.firstChild.textContent.trim();

    taskInput.value = oldText;
    taskDiv.remove();
    taskInput.focus();
}

function deleteTask(button) {
    let taskDiv = button.parentElement;
    taskDiv.remove();
}

function toggleTheme() {
    pageBody.classList.toggle("dark-theme");
    pageBody.classList.toggle("light-theme");

    if (pageBody.classList.contains("dark-theme")) {
        themeToggleBtn.innerText = "Light Mode";
    } else {
        themeToggleBtn.innerText = "Dark Mode";
    }
}
