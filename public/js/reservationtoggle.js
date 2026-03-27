    function showCalendar(type) {
      document.getElementById('calendar-privatisation').style.display = 'none';
      document.getElementById('calendar-table').style.display = 'none';

      if (type === 'privatisation') {
        document.getElementById('calendar-privatisation').style.display = 'block';
      } else if (type === 'table') {
        document.getElementById('calendar-table').style.display = 'block';
      }
    }