document.addEventListener("DOMContentLoaded", () => {
    const calendarContainer = document.querySelector("#calendar");
    const currentDate = new Date();
    let currentMonth = currentDate.getMonth();
    let currentYear = currentDate.getFullYear();
    const currentDay = currentDate.getDate();
  
    function renderCalendar(year, month) {
      const firstDayOfMonth = new Date(year, month, 1);
      const lastDayOfMonth = new Date(year, month + 1, 0);
  
      const firstDayOfWeek = firstDayOfMonth.getDay();
      const lastDate = lastDayOfMonth.getDate();
  
      let calendarHTML = '<div class="calendar-header">';
      calendarHTML += '<span class="prev-month">&lt;</span>';
      calendarHTML += `<span class="month-name">${firstDayOfMonth.toLocaleString('default', { month: 'long' })} ${year}</span>`;
      calendarHTML += '<span class="next-month">&gt;</span>';
      calendarHTML += '</div>';
  
      calendarHTML += '<div class="calendar-days"><div class="week-days">';
      ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].forEach(day => {
        calendarHTML += `<div class="day-name">${day}</div>`;
      });
      calendarHTML += '</div><div class="days-grid">';
  
      // Padding before the first day
      for (let i = 0; i < firstDayOfWeek; i++) {
        calendarHTML += '<div class="day empty"></div>';
      }
  
      // Days of the month
      for (let day = 1; day <= lastDate; day++) {
        const dayClass = day === currentDay && month === currentMonth && year === currentYear ? 'day today' : 'day';
        calendarHTML += `<div class="${dayClass}">${day}</div>`;
      }
  
      // Padding after the last day
      const remainingCells = 7 - (firstDayOfWeek + lastDate) % 7;
      for (let i = 0; i < remainingCells && remainingCells !== 7; i++) {
        calendarHTML += '<div class="day empty"></div>';
      }
  
      calendarHTML += '</div></div>';
      calendarContainer.innerHTML = calendarHTML;
  
      // Navigation events
      document.querySelector(".prev-month").addEventListener("click", () => {
        currentMonth = currentMonth === 0 ? 11 : currentMonth - 1;
        currentYear = currentMonth === 11 ? currentYear - 1 : currentYear;
        renderCalendar(currentYear, currentMonth);
      });
  
      document.querySelector(".next-month").addEventListener("click", () => {
        currentMonth = currentMonth === 11 ? 0 : currentMonth + 1;
        currentYear = currentMonth === 0 ? currentYear + 1 : currentYear;
        renderCalendar(currentYear, currentMonth);
      });
    }
  
    renderCalendar(currentYear, currentMonth);
  });
  