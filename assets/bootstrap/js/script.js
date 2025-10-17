// Efek fade in/out saat scroll
function checkFadeElements() {
  const elements = document.querySelectorAll('.fade-in');
  const triggerBottom = window.innerHeight * 0.8;

  elements.forEach(el => {
    const rect = el.getBoundingClientRect();
    const isVisible = rect.top < triggerBottom && rect.bottom > 0;

    if (isVisible) {
      el.classList.add('visible');
    } else {
      el.classList.remove('visible');
    }
  });
}

window.addEventListener('scroll', checkFadeElements);
window.addEventListener('load', checkFadeElements);

// Navbar berubah warna saat discroll
window.addEventListener('scroll', () => {
  const navbar = document.querySelector('.navbar');
  navbar.classList.toggle('scrolled', window.scrollY > 50);
});
// Sales Performance Chart
const salesChart = document.getElementById('salesChart');
if (salesChart) {
  const chart = new Chart(salesChart, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
      datasets: [{
        label: 'Cars Sold',
        data: [12, 19, 15, 22, 18, 25, 30, 28, 32, 35, 40, 45],
        backgroundColor: 'rgba(0, 188, 212, 0.2)',
        borderColor: 'rgba(0, 188, 212, 1)',
        borderWidth: 3,
        tension: 0.4,
        pointBackgroundColor: 'rgba(0, 188, 212, 1)',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: 5,
        pointHoverRadius: 7
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          labels: {
            color: '#e0e0e0',
            font: {
              size: 14
            }
          }
        },
        tooltip: {
          backgroundColor: 'rgba(30, 30, 30, 0.9)',
          titleColor: '#00bcd4',
          bodyColor: '#e0e0e0',
          borderColor: '#00bcd4',
          borderWidth: 1
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: 'rgba(255, 255, 255, 0.1)'
          },
          ticks: {
            color: '#e0e0e0'
          }
        },
        x: {
          grid: {
            color: 'rgba(255, 255, 255, 0.1)'
          },
          ticks: {
            color: '#e0e0e0'
          }
        }
      }
    }
  });
}