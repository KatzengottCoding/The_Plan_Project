const monthYear = document.getElementById("monthYear");
const calenDays = document.getElementById("calenDays");
const prevMonthBtn = document.getElementById("prevMonth");
const nextMonthBtn = document.getElementById("nextMonth");

let currentDate = new Date();

function rendCalendar () {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();

    monthYear.innerText = `${currentDate.toLocaleString("default", { month: "long"})} ${year}`;

    const firstDay = new Date(year, month, 1).getDay();
    const lastDate = new Date(year, month + 1, 0).getDate();

    let daysHtml = "";

    for (let i = 0; i < firstDay; i++) {
        daysHtml += "<div class = 'day'></div>";
    }

    for(let day = 1; day <= lastDate; day++) {
        daysHtml += `<div class = 'day'>${day}</div>`;
    }

    calenDays.innerHTML = daysHtml;
}

prevMonthBtn.addEventListener("click", () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    rendCalendar();
});

nextMonthBtn.addEventListener("click", () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    rendCalendar();
});

rendCalendar();