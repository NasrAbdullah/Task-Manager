//

const html = document.documentElement;

const themeButton = document.getElementById('themeToggle');

// ظ‚ط±ط§ط،ط© ط§ظ„ظˆط¶ط¹ ط§ظ„ظ…ط­ظپظˆط¸
function getSavedTheme() {
    return localStorage.getItem('taskflow-theme') || 'dark';
}

// طھط·ط¨ظٹظ‚ ط§ظ„ظˆط¶ط¹
function applyTheme(theme) {
    const selectedTheme = theme === 'light' ? 'light' : 'dark';

    html.dataset.theme = selectedTheme;

    try {
        localStorage.setItem('taskflow-theme', selectedTheme);
    } catch (error) {
        // Theme remains active for the current page.
    }

    const themeIcon = themeButton?.querySelector('i');

    if (themeIcon) {
        themeIcon.classList.toggle('fa-sun', selectedTheme === 'dark');
        themeIcon.classList.toggle('fa-moon', selectedTheme === 'light');
    }

    themeButton?.setAttribute(
        'aria-label',
        selectedTheme === 'dark'
            ? 'Activate light mode'
            : 'Activate dark mode'
    );
}

// طھط·ط¨ظٹظ‚ ط§ظ„ظˆط¶ط¹ ط¹ظ†ط¯ ظپطھط­ ط§ظ„ظ…ظˆظ‚ط¹
applyTheme(getSavedTheme());

// ط§ظ„طھط¨ط¯ظٹظ„ ط¹ظ†ط¯ ط§ظ„ط¶ط؛ط·
themeButton?.addEventListener('click', () => {
    const currentTheme = html.dataset.theme;

    const newTheme =
        currentTheme === 'dark' ? 'light' : 'dark';

    applyTheme(newTheme);
});
const sidebar = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');

const sidebarToggle = document.getElementById('sidebarToggle');
const sidebarClose = document.getElementById('sidebarClose');

function openSidebar() {
    sidebar?.classList.remove('translate-x-full');
    sidebarOverlay?.classList.remove('hidden');
}

function closeSidebar() {
    sidebar?.classList.add('translate-x-full');
    sidebarOverlay?.classList.add('hidden');
}

sidebarToggle?.addEventListener('click', openSidebar);

sidebarClose?.addEventListener('click', closeSidebar);

sidebarOverlay?.addEventListener('click', closeSidebar);



/* =========================================
   TASKFLOW â€” TASK FILTERS
========================================= */

const taskSearch = document.getElementById('taskSearch');
const taskPriorityFilter = document.getElementById('taskPriorityFilter');
const taskFilterButtons = document.querySelectorAll('[data-task-filter]');
const taskCards = document.querySelectorAll('[data-task-card]');
const taskVisibleCount = document.getElementById('taskVisibleCount');
const noFilteredTasks = document.getElementById('noFilteredTasks');
const clearTaskFilters = document.getElementById('clearTaskFilters');

let activeTaskStatus = 'all';

function filterTasks() {
    const query = taskSearch?.value.trim().toLowerCase() || '';
    const priority = taskPriorityFilter?.value || 'all';

    let visibleCount = 0;

    taskCards.forEach((card) => {
        const statusMatches =
            activeTaskStatus === 'all' ||
            card.dataset.taskStatus === activeTaskStatus;

        const priorityMatches =
            priority === 'all' ||
            card.dataset.taskPriority === priority;

        const searchMatches =
            (card.dataset.taskSearch || '').includes(query);

        const isVisible =
            statusMatches && priorityMatches && searchMatches;

        card.classList.toggle('hidden', !isVisible);

        if (isVisible) {
            visibleCount++;
        }
    });

    if (taskVisibleCount) {
        taskVisibleCount.textContent = visibleCount;
    }

    noFilteredTasks?.classList.toggle(
        'hidden',
        visibleCount !== 0 || taskCards.length === 0
    );
}

function updateTaskFilterButtons() {
    taskFilterButtons.forEach((button) => {
        const isActive =
            button.dataset.taskFilter === activeTaskStatus;

        button.classList.toggle('bg-brand', isActive);
        button.classList.toggle('text-white', isActive);
        button.classList.toggle('border', !isActive);
        button.classList.toggle('border-app-border', !isActive);
        button.classList.toggle('text-app-muted', !isActive);
    });
}

taskFilterButtons.forEach((button) => {
    button.addEventListener('click', () => {
        activeTaskStatus = button.dataset.taskFilter;

        updateTaskFilterButtons();
        filterTasks();
    });
});

taskSearch?.addEventListener('input', filterTasks);

taskPriorityFilter?.addEventListener('change', filterTasks);

clearTaskFilters?.addEventListener('click', () => {
    activeTaskStatus = 'all';

    if (taskSearch) {
        taskSearch.value = '';
    }

    if (taskPriorityFilter) {
        taskPriorityFilter.value = 'all';
    }

    updateTaskFilterButtons();
    filterTasks();
});



/* =========================================
   TASKFLOW â€” PASSWORD VISIBILITY
========================================= */

document.querySelectorAll('[data-password-toggle]').forEach((button) => {

    button.addEventListener('click', () => {

        const inputId = button.dataset.passwordToggle;
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (!input || !icon) return;

        const shouldShow = input.type === 'password';

        input.type = shouldShow ? 'text' : 'password';

        icon.classList.toggle('fa-eye', !shouldShow);
        icon.classList.toggle('fa-eye-slash', shouldShow);

        button.setAttribute(
            'aria-label',
            shouldShow ? 'ط¥ط®ظپط§ط، ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±' : 'ط¥ط¸ظ‡ط§ط± ظƒظ„ظ…ط© ط§ظ„ظ…ط±ظˆط±'
        );

    });

});


/* =========================================
   TASKFLOW â€” PROJECT FILTERS
========================================= */

const projectSearchInput = document.getElementById('projectSearch');

const projectFilterButtons = document.querySelectorAll(
    '[data-project-filter]'
);

const projectCards = document.querySelectorAll(
    '[data-project-card]'
);

const projectVisibleCount = document.getElementById(
    'projectVisibleCount'
);

const noFilteredProjects = document.getElementById(
    'noFilteredProjects'
);

const clearProjectFilters = document.getElementById(
    'clearProjectFilters'
);

let activeProjectStatus = 'all';


function filterProjects() {
    const query = projectSearchInput?.value.trim().toLowerCase() || '';

    let visibleCount = 0;

    projectCards.forEach((card) => {

        const statusMatches =
            activeProjectStatus === 'all' ||
            card.dataset.projectStatus === activeProjectStatus;

        const searchMatches =
            (card.dataset.projectSearch || '').includes(query);

        const visible = statusMatches && searchMatches;

        card.classList.toggle('hidden', !visible);

        if (visible) {
            visibleCount++;
        }

    });


    if (projectVisibleCount) {
        projectVisibleCount.textContent = visibleCount;
    }

    noFilteredProjects?.classList.toggle(
        'hidden',
        visibleCount !== 0 || projectCards.length === 0
    );
}


function updateProjectFilterButtons() {

    projectFilterButtons.forEach((button) => {

        const isActive =
            button.dataset.projectFilter === activeProjectStatus;

        button.classList.toggle('bg-brand', isActive);
        button.classList.toggle('text-white', isActive);

        button.classList.toggle('border', !isActive);
        button.classList.toggle('border-app-border', !isActive);
        button.classList.toggle('text-app-muted', !isActive);

    });

}


projectFilterButtons.forEach((button) => {

    button.addEventListener('click', () => {

        activeProjectStatus = button.dataset.projectFilter;

        updateProjectFilterButtons();

        filterProjects();

    });

});


projectSearchInput?.addEventListener('input', filterProjects);


clearProjectFilters?.addEventListener('click', () => {

    activeProjectStatus = 'all';

    if (projectSearchInput) {
        projectSearchInput.value = '';
    }

    updateProjectFilterButtons();

    filterProjects();

});


/* =========================================
   TASKFLOW â€” PROJECT LIVE PREVIEW
========================================= */

const projectNameInput = document.getElementById(
    'projectNameInput'
);

const projectDescriptionInput = document.getElementById(
    'projectDescriptionInput'
);

const projectNamePreview = document.getElementById(
    'projectNamePreview'
);

const projectDescriptionPreview = document.getElementById(
    'projectDescriptionPreview'
);

const projectNameCount = document.getElementById(
    'projectNameCount'
);

const projectStatusPreview = document.getElementById(
    'projectStatusPreview'
);


function updateProjectPreview() {

    const name = projectNameInput?.value.trim() || '';

    const description =
        projectDescriptionInput?.value.trim() || '';

    if (projectNamePreview) {
        projectNamePreview.textContent =
            name || 'ط§ط³ظ… ظ…ط´ط±ظˆط¹ظƒ ظ‡ظ†ط§';
    }

    if (projectDescriptionPreview) {
        projectDescriptionPreview.textContent =
            description || 'ط³ظٹط¸ظ‡ط± ظˆطµظپ ظ…ط´ط±ظˆط¹ظƒ ظ‡ظ†ط§ ط¹ظ†ط¯ ظƒطھط§ط¨طھظ‡.';
    }

    if (projectNameCount && projectNameInput) {
        projectNameCount.textContent =
            `${projectNameInput.value.length} / 255`;
    }

}


projectNameInput?.addEventListener('input', updateProjectPreview);

projectDescriptionInput?.addEventListener(
    'input',
    updateProjectPreview
);


const projectStatusLabels = {
    active: {
        label: 'ظ†ط´ط·',
        classes: ['bg-emerald-500/10', 'text-emerald-500'],
    },

    on_hold: {
        label: 'ظ…طھظˆظ‚ظپ ظ…ط¤ظ‚طھظ‹ط§',
        classes: ['bg-amber-500/10', 'text-amber-500'],
    },

    completed: {
        label: 'ظ…ظƒطھظ…ظ„',
        classes: ['bg-sky-500/10', 'text-sky-500'],
    },
};


document.querySelectorAll('input[name="status"]').forEach((radio) => {

    radio.addEventListener('change', () => {

        const status = projectStatusLabels[radio.value];

        if (!status || !projectStatusPreview) return;

        projectStatusPreview.textContent = status.label;

        projectStatusPreview.classList.remove(
            'bg-emerald-500/10',
            'text-emerald-500',
            'bg-amber-500/10',
            'text-amber-500',
            'bg-sky-500/10',
            'text-sky-500'
        );

        projectStatusPreview.classList.add(...status.classes);

    });

});

updateProjectPreview();

