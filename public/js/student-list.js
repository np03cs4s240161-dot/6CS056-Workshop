import { bindSearch, cloneRecordRow, createListRequest, emptyRow } from './list-search.js';

const searchInput = document.querySelector('#student-search');
const tableBody = document.querySelector('#student-table-body');
const feedback = document.querySelector('#student-feedback');
const rowTemplate = document.querySelector('#student-row');
const previousButton = document.querySelector('#student-previous');
const nextButton = document.querySelector('#student-next');
const pageLabel = document.querySelector('#student-page');
const request = createListRequest(searchInput.dataset.url);

let currentStudentPage = 1;
let lastStudentPage = 1;
let displayedSearch;

function renderStudents({ students }) {
    const rows = students.map((student) => {
        const row = cloneRecordRow(rowTemplate, student.id);
        const [id, name, email, phone] = row.cells;
        id.textContent = student.id;
        name.textContent = student.name;
        email.firstElementChild.textContent = student.email;
        email.firstElementChild.href = `mailto:${encodeURIComponent(student.email).replaceAll('%40', '@')}`;
        phone.textContent = student.phone;

        return row;
    });

    tableBody.replaceChildren(...(rows.length ? rows : [emptyRow(tableBody, 'No students found.')]));
}

function updateStudentPagination(loading = false) {
    const canNavigate = !loading && displayedSearch === searchInput.value.trim();
    previousButton.disabled = !canNavigate || currentStudentPage <= 1;
    nextButton.disabled = !canNavigate || currentStudentPage >= lastStudentPage;
    pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
}

function showLoading() {
    feedback.textContent = 'Loading students…';
    updateStudentPagination(true);
}

async function loadStudents(page = 1) {
    const search = searchInput.value.trim();
    showLoading();

    try {
        const data = await request.get({ search, page });
        renderStudents(data);
        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;
        displayedSearch = search;
        feedback.textContent = '';
    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }

        feedback.textContent = 'Students could not be loaded. Change your search or reload to try again.';
    }

    updateStudentPagination();
}

previousButton.addEventListener('click', () => {
    if (currentStudentPage > 1) {
        loadStudents(currentStudentPage - 1);
    }
});

nextButton.addEventListener('click', () => {
    if (currentStudentPage < lastStudentPage) {
        loadStudents(currentStudentPage + 1);
    }
});

bindSearch(searchInput, () => {
    request.cancel();
    showLoading();
}, loadStudents);

document.addEventListener('DOMContentLoaded', () => loadStudents());
