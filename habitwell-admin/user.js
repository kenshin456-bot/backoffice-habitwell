(() => {
    const storageKey = "habitwell.figma-home.v1";
    const initialHabits = [
        { id: "water", category: "HEALTH", time: "08:00 AM", name: "Drink 8 Glasses of Water", detail: "5 of 8 Glasses logged", icon: "droplets", complete: true },
        { id: "exercise", category: "FITNESS", time: "07:00 AM", name: "Morning Exercise", detail: "30 mins completed", icon: "dumbbell", complete: true },
        { id: "reading", category: "PRODUCTIVITY", time: "09:00 PM", name: "Read 10 Pages", detail: "Atomic Habits • Target: 10 pgs", icon: "book-open", complete: false },
        { id: "breathing", category: "MINDFULNESS", time: "12:30 PM", name: "10-Min Box Breathing", detail: "Calm headspace logged", icon: "flower-2", complete: true },
        { id: "sleep", category: "HEALTH", time: "10:15 PM", name: "Sleep Early", detail: "Wind-down routine", icon: "moon", complete: false }
    ];
    let habits = loadHabits();
    let toastTimer;

    function loadHabits() {
        try {
            const data = JSON.parse(localStorage.getItem(storageKey) || "null");
            if (!Array.isArray(data) || !data.length) return initialHabits;
            return data;
        } catch (error) {
            console.error("Could not load HabitWell demo data.", error);
            return initialHabits;
        }
    }

    function saveHabits() {
        try {
            localStorage.setItem(storageKey, JSON.stringify(habits));
        } catch (error) {
            console.error("Could not save HabitWell demo data.", error);
            showToast("Changes could not be saved in this browser.");
        }
    }

    function escapeHTML(value) {
        return String(value).replace(/[&<>"']/g, character => ({
            "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
        })[character]);
    }

    function renderHabits() {
        const list = document.getElementById("habit-list");
        list.innerHTML = habits.map(habit => `
            <article class="habit-card${habit.complete ? " done" : ""}">
                <div class="habit-icon"><i data-lucide="${escapeHTML(habit.icon)}"></i></div>
                <div class="habit-info">
                    <div class="habit-meta"><span class="habit-category">${escapeHTML(habit.category)}</span><span>•</span><span class="habit-time">${escapeHTML(habit.time)}</span></div>
                    <b class="habit-name">${escapeHTML(habit.name)}</b>
                    <span class="habit-sub"><i data-lucide="${habit.id === "water" ? "glass-water" : habit.id === "exercise" ? "clock-3" : habit.id === "reading" ? "bookmark" : "leaf"}"></i>${escapeHTML(habit.detail)}</span>
                </div>
                <button class="habit-toggle" type="button" data-habit-id="${escapeHTML(habit.id)}" aria-label="${habit.complete ? "Mark incomplete" : "Mark complete"}: ${escapeHTML(habit.name)}" aria-pressed="${habit.complete}">
                    <i data-lucide="check"></i>
                </button>
            </article>
        `).join("");
        list.querySelectorAll("[data-habit-id]").forEach(button => button.addEventListener("click", () => toggleHabit(button.dataset.habitId)));
        if (window.lucide) window.lucide.createIcons();
        updateProgress();
    }

    function updateProgress() {
        const complete = habits.filter(habit => habit.complete).length;
        const total = habits.length;
        const percent = total ? Math.round(complete / total * 100) : 0;
        document.getElementById("goal-count").textContent = `${complete} of ${total} habits completed`;
        document.getElementById("goal-percent").textContent = `${percent}%`;
        document.getElementById("goal-ring").style.setProperty("--progress", `${percent}%`);
        document.getElementById("goal-ring").setAttribute("aria-label", `${percent} percent done`);
        document.getElementById("habits-count").textContent = `${complete}/${total}`;
        renderWeeklyChart(complete, total);
    }

    function renderWeeklyChart(complete, total) {
        const day = new Date().getDay();
        const labels = ["S", "M", "T", "W", "T", "F", "S"];
        const values = [48, 69, 58, 83, 74, 62, 78];
        document.getElementById("weekly-chart").innerHTML = labels.map((label, index) => {
            const current = index === day;
            const height = current ? (total ? complete / total * 100 : 0) : values[index];
            return `<div class="chart-day"><div class="chart-bar-wrap"><div class="chart-bar${current ? " today" : ""}" style="height:${Math.max(height, 7)}%"></div></div><small>${label}</small></div>`;
        }).join("");
    }

    function toggleHabit(id) {
        habits = habits.map(habit => habit.id === id ? { ...habit, complete: !habit.complete } : habit);
        saveHabits();
        renderHabits();
        const habit = habits.find(item => item.id === id);
        showToast(habit.complete ? "Great job! One more step for you." : "Habit marked as not completed.");
    }

    function showToast(message) {
        const toast = document.getElementById("toast");
        toast.textContent = message;
        toast.classList.add("show");
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toast.classList.remove("show"), 2400);
    }

    function addHabit(event) {
        event.preventDefault();
        const formData = new FormData(event.currentTarget);
        const name = String(formData.get("habitName") || "").trim();
        if (!name) return;
        const category = String(formData.get("category") || "Health");
        const icons = { Health: "droplets", Fitness: "dumbbell", Productivity: "book-open", Mindfulness: "flower-2" };
        habits = [...habits, {
            id: `custom-${Date.now()}`,
            category: category.toUpperCase(),
            time: "ANYTIME",
            name,
            detail: "New habit • Start today",
            icon: icons[category] || "sparkles",
            complete: false
        }];
        saveHabits();
        renderHabits();
        document.getElementById("habit-dialog").close();
        event.currentTarget.reset();
        showToast("Your new habit is ready.");
    }

    const date = new Intl.DateTimeFormat("en-US", { weekday: "short", month: "short", day: "numeric" }).format(new Date());
    document.getElementById("today-date").textContent = date;
    document.getElementById("open-add-habit").addEventListener("click", () => document.getElementById("habit-dialog").showModal());
    document.getElementById("close-dialog").addEventListener("click", () => document.getElementById("habit-dialog").close());
    document.getElementById("habit-form").addEventListener("submit", addHabit);
    document.getElementById("habit-dialog").addEventListener("click", event => {
        if (event.target === event.currentTarget) event.currentTarget.close();
    });
    document.querySelectorAll("[data-nav]").forEach(link => link.addEventListener("click", () => {
        document.querySelectorAll("[data-nav]").forEach(item => item.classList.toggle("active", item === link));
    }));
    const hashNav = document.querySelector(`[data-nav="${location.hash.slice(1)}"]`);
    if (hashNav) {
        document.querySelectorAll("[data-nav]").forEach(item => item.classList.toggle("active", item === hashNav));
    }

    renderHabits();
    if (window.lucide) window.lucide.createIcons();
})();
