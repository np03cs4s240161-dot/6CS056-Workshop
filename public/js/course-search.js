import { bindSearch, cloneRecordRow, createListRequest, emptyRow } from './list-search.js';

const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');
const feedback = document.querySelector('#course-feedback');
const rowTemplate = document.querySelector('#course-row');
const request = createListRequest(searchInput.dataset.url);
const feeFormat = new Intl.NumberFormat('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});

function buildTableRow(course) {
    const row = cloneRecordRow(rowTemplate, course.id);
    const [id, name, duration, fee, difficulty, statusCell] = row.cells;
    id.textContent = course.id;
    name.textContent = course.name;
    duration.textContent = `${course.duration} weeks`;
    fee.textContent = feeFormat.format(course.fee);
    difficulty.textContent = course.difficulty;

    const status = statusCell.firstElementChild;
    status.textContent = course.is_active ? 'Active' : 'Inactive';
    status.classList.add(course.is_active ? 'status-active' : 'status-inactive');

    return row;
}

async function searchCourses() {
    try {
        const courses = await request.get({ search: searchInput.value.trim() });
        const rows = document.createDocumentFragment();
        for (const course of courses) {
            rows.append(buildTableRow(course));
        }
        if (courses.length === 0) {
            rows.append(emptyRow(courseResults, 'No courses found.'));
        }
        courseResults.replaceChildren(rows);
        feedback.textContent = '';
    } catch (error) {
        if (error.name !== 'AbortError') {
            feedback.textContent = 'Courses could not be loaded. Change your search to try again.';
        }
    }
}

bindSearch(searchInput, () => {
    request.cancel();
    feedback.textContent = 'Searching courses…';
}, searchCourses);
