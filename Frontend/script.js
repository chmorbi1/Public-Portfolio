document.addEventListener('DOMContentLoaded', init);

function init() {
    loadWork();
    loadSchool();
    loadSkills();
    if (pageMode === 'edit') setupProfile();
}

function toggleBox(btn) {
    const box = btn.closest('.box');
    box.classList.toggle('hidden');
    btn.textContent = box.classList.contains('hidden') ? '+' : '−';
}

async function loadWork() {
    const res = await fetch(`api.php?action=get_experiences&user_id=${userId}`);
    const data = await res.json();
    
    const list = document.getElementById('work-list');
    list.innerHTML = '';
    
    data.forEach(w => {
        const div = document.createElement('div');
        div.className = 'item';
        
        const end = w.end_date ? formatDate(w.end_date) : 'Present';
        
        div.innerHTML = `
            <h3>${w.title}</h3>
            <p><strong>${w.company}</strong></p>
            <div class="date">${formatDate(w.start_date)} - ${end}</div>
            <p>${w.description || ''}</p>
        `;
        
        if (pageMode === 'edit') {
            const btns = document.createElement('div');
            btns.className = 'actions';
            btns.innerHTML = `
                <button class="edit-item-btn" onclick="editWork(${w.experience_id})">Edit</button>
                <button class="delete-btn" onclick="deleteWork(${w.experience_id})">Delete</button>
            `;
            div.appendChild(btns);
        }
        
        list.appendChild(div);
    });
}

async function loadSchool() {
    const res = await fetch(`api.php?action=get_education&user_id=${userId}`);
    const data = await res.json();
    
    const list = document.getElementById('school-list');
    list.innerHTML = '';
    
    data.forEach(s => {
        const div = document.createElement('div');
        div.className = 'item';
        
        const end = s.end_date ? formatDate(s.end_date) : 'Current';
        
        div.innerHTML = `
            <h3>${s.degree}</h3>
            <p><strong>${s.institution}</strong></p>
            <div class="date">${formatDate(s.start_date)} - ${end}</div>
        `;
        
        if (pageMode === 'edit') {
            const btns = document.createElement('div');
            btns.className = 'actions';
            btns.innerHTML = `
                <button class="edit-item-btn" onclick="editSchool(${s.education_id})">Edit</button>
                <button class="delete-btn" onclick="deleteSchool(${s.education_id})">Delete</button>
            `;
            div.appendChild(btns);
        }
        
        list.appendChild(div);
    });
}

async function loadSkills() {
    const res = await fetch(`api.php?action=get_skills&user_id=${userId}`);
    const data = await res.json();
    
    const levels = {beginner: 'Beginner', proficient: 'Good', expert: 'Expert'};
    const list = document.getElementById('skills-list');
    list.innerHTML = '';
    
    data.forEach(sk => {
        const span = document.createElement('span');
        span.className = 'tag';
        span.innerHTML = `${sk.skill_name} - ${levels[sk.level]}`;
        
        if (pageMode === 'edit') {
            span.onclick = () => editSkill(sk.skill_id);
            span.ondblclick = () => deleteSkill(sk.skill_id);
            span.style.cursor = 'pointer';
            span.title = 'Click: Edit | Double-click: Delete';
        }
        
        list.appendChild(span);
    });
}

function formatDate(d) {
    const date = new Date(d);
    const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    return `${months[date.getMonth()]} ${date.getFullYear()}`;
}

function setupProfile() {
    document.getElementById('profile-form').onsubmit = async (e) => {
        e.preventDefault();
        
        const form = new FormData();
        form.append('action', 'update_profile');
        form.append('user_id', userId);
        form.append('name', document.getElementById('name').value);
        form.append('first_name', document.getElementById('first_name').value);
        form.append('email', document.getElementById('email').value);
        form.append('phone', document.getElementById('phone').value);
        form.append('photo_url', document.getElementById('photo_url').value);
        form.append('bio', document.getElementById('bio').value);
        
        await fetch('api.php', {method: 'POST', body: form});
        alert('Profile updated!');
        location.reload();
    };
}

function showAddPopup(type) {
    const popup = document.getElementById('popup');
    const content = document.getElementById('popup-content');
    
    if (type === 'work') {
        content.innerHTML = `
            <h2>Add Work</h2>
            <form id="add-form" class="form">
                <input name="title" placeholder="Job title" required>
                <input name="company" placeholder="Company" required>
                <input type="date" name="start_date" required>
                <input type="date" name="end_date">
                <textarea name="description" placeholder="Description"></textarea>
                <button type="submit" class="save-btn">Add</button>
            </form>
        `;
    } else if (type === 'school') {
        content.innerHTML = `
            <h2>Add Education</h2>
            <form id="add-form" class="form">
                <input name="degree" placeholder="Degree" required>
                <input name="institution" placeholder="School" required>
                <input type="date" name="start_date" required>
                <input type="date" name="end_date">
                <button type="submit" class="save-btn">Add</button>
            </form>
        `;
    } else {
        content.innerHTML = `
            <h2>Add Skill</h2>
            <form id="add-form" class="form">
                <input name="skill_name" placeholder="Skill name" required>
                <select name="level" required>
                    <option value="">Select level</option>
                    <option value="beginner">Beginner</option>
                    <option value="proficient">Good</option>
                    <option value="expert">Expert</option>
                </select>
                <input name="category" placeholder="Category">
                <button type="submit" class="save-btn">Add</button>
            </form>
        `;
    }
    
    popup.style.display = 'block';
    
    document.getElementById('add-form').onsubmit = async (e) => {
        e.preventDefault();
        const form = new FormData(e.target);
        form.append('action', `add_${type === 'work' ? 'experience' : type === 'school' ? 'education' : 'skill'}`);
        form.append('user_id', userId);
        
        await fetch('api.php', {method: 'POST', body: form});
        closePopup();
        init();
    };
}

async function editWork(id) {
    const res = await fetch(`api.php?action=get_experiences&user_id=${userId}`);
    const data = await res.json();
    const item = data.find(w => w.experience_id == id);
    
    const popup = document.getElementById('popup');
    const content = document.getElementById('popup-content');
    
    content.innerHTML = `
        <h2>Edit Work</h2>
        <form id="edit-form" class="form">
            <input name="title" value="${item.title}" required>
            <input name="company" value="${item.company || ''}" required>
            <input type="date" name="start_date" value="${item.start_date}" required>
            <input type="date" name="end_date" value="${item.end_date || ''}">
            <textarea name="description">${item.description || ''}</textarea>
            <button type="submit" class="save-btn">Save</button>
        </form>
    `;
    
    popup.style.display = 'block';
    
    document.getElementById('edit-form').onsubmit = async (e) => {
        e.preventDefault();
        const form = new FormData(e.target);
        form.append('action', 'update_experience');
        form.append('user_id', userId);
        form.append('id', id);
        
        await fetch('api.php', {method: 'POST', body: form});
        closePopup();
        loadWork();
    };
}

async function deleteWork(id) {
    if (!confirm('Delete this work?')) return;
    
    const form = new FormData();
    form.append('action', 'delete_experience');
    form.append('user_id', userId);
    form.append('id', id);
    
    await fetch('api.php', {method: 'POST', body: form});
    loadWork();
}

async function editSchool(id) {
    const res = await fetch(`api.php?action=get_education&user_id=${userId}`);
    const data = await res.json();
    const item = data.find(s => s.education_id == id);
    
    const popup = document.getElementById('popup');
    const content = document.getElementById('popup-content');
    
    content.innerHTML = `
        <h2>Edit Education</h2>
        <form id="edit-form" class="form">
            <input name="degree" value="${item.degree}" required>
            <input name="institution" value="${item.institution}" required>
            <input type="date" name="start_date" value="${item.start_date}" required>
            <input type="date" name="end_date" value="${item.end_date || ''}">
            <button type="submit" class="save-btn">Save</button>
        </form>
    `;
    
    popup.style.display = 'block';
    
    document.getElementById('edit-form').onsubmit = async (e) => {
        e.preventDefault();
        const form = new FormData(e.target);
        form.append('action', 'update_education');
        form.append('user_id', userId);
        form.append('id', id);
        
        await fetch('api.php', {method: 'POST', body: form});
        closePopup();
        loadSchool();
    };
}

async function deleteSchool(id) {
    if (!confirm('Delete this education?')) return;
    
    const form = new FormData();
    form.append('action', 'delete_education');
    form.append('user_id', userId);
    form.append('id', id);
    
    await fetch('api.php', {method: 'POST', body: form});
    loadSchool();
}

async function editSkill(id) {
    const res = await fetch(`api.php?action=get_skills&user_id=${userId}`);
    const data = await res.json();
    const item = data.find(s => s.skill_id == id);
    
    const popup = document.getElementById('popup');
    const content = document.getElementById('popup-content');
    
    content.innerHTML = `
        <h2>Edit Skill</h2>
        <form id="edit-form" class="form">
            <input name="skill_name" value="${item.skill_name}" required>
            <select name="level" required>
                <option value="beginner" ${item.level === 'beginner' ? 'selected' : ''}>Beginner</option>
                <option value="proficient" ${item.level === 'proficient' ? 'selected' : ''}>Good</option>
                <option value="expert" ${item.level === 'expert' ? 'selected' : ''}>Expert</option>
            </select>
            <input name="category" value="${item.category || ''}">
            <button type="submit" class="save-btn">Save</button>
        </form>
    `;
    
    popup.style.display = 'block';
    
    document.getElementById('edit-form').onsubmit = async (e) => {
        e.preventDefault();
        const form = new FormData(e.target);
        form.append('action', 'update_skill');
        form.append('user_id', userId);
        form.append('id', id);
        
        await fetch('api.php', {method: 'POST', body: form});
        closePopup();
        loadSkills();
    };
}

async function deleteSkill(id) {
    if (!confirm('Delete this skill?')) return;
    
    const form = new FormData();
    form.append('action', 'delete_skill');
    form.append('user_id', userId);
    form.append('id', id);
    
    await fetch('api.php', {method: 'POST', body: form});
    loadSkills();
}

function closePopup() {
    document.getElementById('popup').style.display = 'none';
}

window.onclick = (e) => {
    if (e.target.id === 'popup') closePopup();
};

document.querySelectorAll('.menu a[href^="#"]').forEach(link => {
    link.onclick = (e) => {
        e.preventDefault();
        document.querySelector(link.getAttribute('href')).scrollIntoView({behavior: 'smooth'});
    };
});