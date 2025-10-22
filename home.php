<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aston Martin Dealer</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="inventory/bootstrap/css/bootstrap.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="inventory/css/mode.css">
</head>
<body>
    <!-- Background Carousel -->
    <div class="bg-carousel">
        <div class="carousel-slide active" style="background-image: url('inventory/img/bg-hero.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('inventory/img/bg-hero1.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('inventory/img/bg-hero2.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('inventory/img/bg-hero3.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('inventory/img/bg-hero4.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('inventory/img/bg-hero5.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('inventory/img/bg-hero6.jpg');"></div>
    </div>

    <!-- Hero Section -->
    <section id="hero" class="hero-section">
        <div class="container">
            <h1 class="hero-title fade-in">ASTON MARTIN</h1>
            <p class="hero-subtitle fade-in fade-delay-1">British Luxury. Uncompromised Performance.</p>
        </div>
    </section>

    <!-- Models Section -->
    <section id="models" class="models-section">
        <div class="container">
            <h2 class="section-title fade-in">Our Models</h2>
            <div class="row">
                <!-- Model 1 -->
                <div class="col-md-4 mb-4">
                    <div class="model-card fade-in" data-model="1">
                        <img src="inventory/img/hero1.jpg" alt="Aston Martin Valkyrie" class="model-image">
                        <div class="model-overlay">
                            <h3 class="model-name">Valkyrie</h3>
                        </div>
                    </div>
                </div>
                <!-- Model 2 -->
                <div class="col-md-4 mb-4">
                    <div class="model-card fade-in fade-delay-1" data-model="2">
                        <img src="inventory/img/hero2.jpg" alt="Aston Martin Vantage" class="model-image">
                        <div class="model-overlay">
                            <h3 class="model-name">Vantage</h3>
                        </div>
                    </div>
                </div>
                <!-- Model 3 -->
                <div class="col-md-4 mb-4">
                    <div class="model-card fade-in fade-delay-2" data-model="3">
                        <img src="inventory/img/hero3.jpg" alt="Aston Martin DBS" class="model-image">
                        <div class="model-overlay">
                            <h3 class="model-name">DBS</h3>
                        </div>
                    </div>
                </div>
                <!-- Model 4 -->
                <div class="col-md-4 mb-4">
                    <div class="model-card fade-in fade-delay-3" data-model="4">
                        <img src="inventory/img/hero4.jpg" alt="Aston Martin DBX" class="model-image">
                        <div class="model-overlay">
                            <h3 class="model-name">DBX</h3>
                        </div>
                    </div>
                </div>
                <!-- Model 5 -->
                <div class="col-md-4 mb-4">
                    <div class="model-card fade-in fade-delay-4" data-model="5">
                        <img src="inventory/img/hero5.jpg" alt="Aston Martin Valhalla" class="model-image">
                        <div class="model-overlay">
                            <h3 class="model-name">Valhalla</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sales Chart Section -->
    <section id="sales" class="sales-section">
        <div class="container">
            <h2 class="section-title fade-in-out">Annual Sales Performance</h2>
            <p class="section-subtitle fade-in-out">Global Sales Data 2019-2024</p>
            
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="chart-container fade-in-out">
                        <canvas id="annualSalesChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="sales-stats-card fade-in-out fade-delay-1">
                        <div class="stats-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stats-content">
                            <h3>6,280</h3>
                            <p>Total Units Sold</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sales-stats-card fade-in-out fade-delay-2">
                        <div class="stats-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="stats-content">
                            <h3>2024</h3>
                            <p>Best Year</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sales-stats-card fade-in-out fade-delay-3">
                        <div class="stats-icon">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <div class="stats-content">
                            <h3>+22.5%</h3>
                            <p>Growth 2024</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="sales-stats-card fade-in-out fade-delay-4">
                        <div class="stats-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <div class="stats-content">
                            <h3>1,850</h3>
                            <p>2024 Sales</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tambahkan section ini SETELAH Sales Chart Section yang sudah ada -->

<!-- Realtime Sales Section -->
<section id="realtime-sales" class="realtime-section">
    <div class="container">
        <h2 class="section-title fade-in-out">📊 Realtime Sales Dashboard</h2>
        <p class="section-subtitle fade-in-out">Live Sales Monitoring - Updates Every 5 Seconds</p>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="chart-container fade-in-out">
                    <canvas id="realtimeChart"></canvas>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="realtime-stats">
                    <div class="stat-card realtime-fade-in">
                        <div class="stat-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div class="stat-content">
                            <h3 id="currentSales">0</h3>
                            <p>Sales Today</p>
                        </div>
                    </div>
                    <div class="stat-card realtime-fade-in realtime-delay-1">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <h3 id="activeVisitors">0</h3>
                            <p>Active Visitors</p>
                        </div>
                    </div>
                    <div class="stat-card realtime-fade-in realtime-delay-2">
                        <div class="stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-content">
                            <h3 id="conversionRate">0%</h3>
                            <p>Conversion Rate</p>
                        </div>
                    </div>
                </div>
                
                <div class="realtime-controls mt-4">
                    <button id="startRealtime" class="btn btn-success btn-sm">
                        <i class="fas fa-play me-1"></i>Start Live Update
                    </button>
                    <button id="stopRealtime" class="btn btn-danger btn-sm ms-2">
                        <i class="fas fa-stop me-1"></i>Stop Live Update
                    </button>
                    <div class="mt-2">
                        <small class="text-muted" id="lastUpdate">Last update: Never</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Realtime Chart Implementation
let realtimeChart;
let realtimeInterval;
const realtimeData = {
    labels: [],
    sales: []
};

// Initialize realtime chart
function initRealtimeChart() {
    const ctx = document.getElementById('realtimeChart');
    if (!ctx) return;

    realtimeChart = new Chart(ctx.getContext('2d'), {
        type: 'line',
        data: {
            labels: realtimeData.labels,
            datasets: [{
                label: 'Real-time Sales',
                data: realtimeData.sales,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#007bff',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            size: 12,
                            weight: 'bold'
                        },
                        color: '#2c3e50'
                    }
                },
                title: {
                    display: true,
                    text: 'Live Sales Activity',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    color: '#2c3e50'
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(44, 62, 80, 0.95)',
                    titleFont: {
                        size: 12,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 11
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        font: {
                            size: 11
                        },
                        color: '#7f8c8d'
                    },
                    title: {
                        display: true,
                        text: 'Sales',
                        font: {
                            size: 12,
                            weight: 'bold'
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 11
                        },
                        color: '#7f8c8d',
                        maxRotation: 45
                    }
                }
            },
            animation: {
                duration: 1000,
                easing: 'easeOutQuart'
            },
            interaction: {
                intersect: false,
                mode: 'nearest'
            }
        }
    });
}

// Fetch realtime data
async function fetchRealtimeData() {
    try {
        const response = await fetch('realtime_data.php');
        const data = await response.json();
        
        if (data.success) {
            // Update chart data
            const now = new Date();
            const timeLabel = now.getHours().toString().padStart(2, '0') + ':' + 
                            now.getMinutes().toString().padStart(2, '0') + ':' + 
                            now.getSeconds().toString().padStart(2, '0');
            
            realtimeData.labels.push(timeLabel);
            realtimeData.sales.push(data.sales_today);
            
            // Keep only last 15 data points
            if (realtimeData.labels.length > 15) {
                realtimeData.labels.shift();
                realtimeData.sales.shift();
            }
            
            // Update chart
            realtimeChart.data.labels = realtimeData.labels;
            realtimeChart.data.datasets[0].data = realtimeData.sales;
            realtimeChart.update('none');
            
            // Update stats
            document.getElementById('currentSales').textContent = data.sales_today;
            document.getElementById('activeVisitors').textContent = data.active_visitors;
            document.getElementById('conversionRate').textContent = data.conversion_rate + '%';
            document.getElementById('lastUpdate').textContent = 'Last update: ' + timeLabel;
        }
    } catch (error) {
        console.error('Error fetching realtime data:', error);
    }
}

// Start realtime updates
function startRealtimeUpdates() {
    // Initial data
    fetchRealtimeData();
    
    // Set interval for updates
    realtimeInterval = setInterval(fetchRealtimeData, 5000); // Update every 5 seconds
    
    document.getElementById('startRealtime').disabled = true;
    document.getElementById('stopRealtime').disabled = false;
}

// Stop realtime updates
function stopRealtimeUpdates() {
    if (realtimeInterval) {
        clearInterval(realtimeInterval);
        realtimeInterval = null;
    }
    
    document.getElementById('startRealtime').disabled = false;
    document.getElementById('stopRealtime').disabled = true;
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    initRealtimeChart();
    
    // Event listeners for controls
    document.getElementById('startRealtime').addEventListener('click', startRealtimeUpdates);
    document.getElementById('stopRealtime').addEventListener('click', stopRealtimeUpdates);
    
    // Auto-start realtime updates after 2 seconds
    setTimeout(startRealtimeUpdates, 2000);
});

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    stopRealtimeUpdates();
});
</script>

    <!-- Additional Sections -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-text fade-in-out">
                        <h2 class="section-title">About Aston Martin</h2>
                        <p class="lead">For over a century, Aston Martin has represented the pinnacle of British luxury and performance automotive engineering.</p>
                        <p>Each vehicle is a masterpiece of design, crafted with meticulous attention to detail and engineered for exhilarating performance.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-image fade-in-out fade-delay-1">
                        <img src="inventory/img/hero1.jpg" alt="Aston Martin Heritage" class="img-fluid rounded">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="feature-section">
        <div class="container">
            <h2 class="section-title fade-in-out">Why Choose Aston Martin</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-item fade-in-out">
                        <h3>Heritage</h3>
                        <p>Over 100 years of automotive excellence and innovation.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-item fade-in-out fade-delay-1">
                        <h3>Performance</h3>
                        <p>Breathtaking power and precision engineering.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-item fade-in-out fade-delay-2">
                        <h3>Craftsmanship</h3>
                        <p>Hand-finished luxury with uncompromising quality.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Us Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <h2 class="section-title fade-in-out">Contact Us</h2>
            <div class="row">
                <div class="col-lg-6">
                    <div class="contact-info fade-in-out">
                        <h3>Get In Touch</h3>
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h4>Address</h4>
                                <p>Aston Martin Lagonda Ltd<br>Gaydon, Warwickshire<br>CV9 3DB, United Kingdom</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h4>Phone</h4>
                                <p>+44 (0)1926 644 644</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h4>Email</h4>
                                <p>info@astonmartin.com</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <h4>Business Hours</h4>
                                <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-form fade-in-out fade-delay-1">
                        <h3>Send Us a Message</h3>
                        <form id="contactForm" method="POST">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="tel" class="form-control" name="phone" placeholder="Your Phone">
                            </div>
                            <div class="mb-3">
                                <select class="form-control" name="subject" required>
                                    <option value="">Select Subject</option>
                                    <option value="test_drive">Test Drive</option>
                                    <option value="sales">Sales Inquiry</option>
                                    <option value="service">Service</option>
                                    <option value="general">General Information</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" name="message" rows="5" placeholder="Your Message" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-dark">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; 2024 Aston Martin Dealer. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="messages.php" class="text-white">View Messages</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Model Detail Overlay -->
    <div id="modelDetail" class="model-detail-overlay">
        <div class="model-detail-content">
            <span class="close-btn">&times;</span>
            <div id="detailContent">
                <!-- Detail content will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="inventory/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="inventory/bootstrap/js/mode.js"></script>
    
    <section id="sales" class="sales-section">
    <div class="container">
        <h2 class="section-title fade-in-out">📈 Annual Sales Performance</h2>
        <p class="section-subtitle fade-in-out">Live Global Sales Data 2019-2024 - Updates Every 10 Seconds</p>
        
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="chart-container fade-in-out">
                    <canvas id="annualSalesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-3">
                <div class="sales-stats-card fade-in-out fade-delay-1">
                    <div class="stats-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stats-content">
                        <h3 id="totalUnits">6,280</h3>
                        <p>Total Units Sold</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="sales-stats-card fade-in-out fade-delay-2">
                    <div class="stats-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="stats-content">
                        <h3 id="bestYear">2024</h3>
                        <p>Best Performing Year</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="sales-stats-card fade-in-out fade-delay-3">
                    <div class="stats-icon">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div class="stats-content">
                        <h3 id="growthRate">+22.5%</h3>
                        <p>2024 Growth Rate</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="sales-stats-card fade-in-out fade-delay-4">
                    <div class="stats-icon">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <div class="stats-content">
                        <h3 id="lastUpdateTime">--:--</h3>
                        <p>Last Update</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Realtime Controls -->
        <div class="row mt-4">
            <div class="col-12 text-center">
                <div class="realtime-controls">
                    <button id="startAnnualUpdate" class="btn btn-success btn-sm">
                        <i class="fas fa-play me-1"></i>Start Live Updates
                    </button>
                    <button id="stopAnnualUpdate" class="btn btn-danger btn-sm ms-2">
                        <i class="fas fa-stop me-1"></i>Stop Live Updates
                    </button>
                    <button id="resetAnnualData" class="btn btn-warning btn-sm ms-2">
                        <i class="fas fa-undo me-1"></i>Reset to Original
                    </button>
                    <div class="mt-2">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Chart updates every 10 seconds with simulated market data
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Annual Sales Chart dengan Realtime Updates
let annualSalesChart;
let annualUpdateInterval;
const originalSalesData = {
    years: ['2019', '2020', '2021', '2022', '2023', '2024'],
    units: [850, 920, 1100, 1250, 1510, 1850],
    revenues: [185, 210, 255, 295, 350, 430]
};

let currentSalesData = JSON.parse(JSON.stringify(originalSalesData));

// Initialize annual sales chart
function initAnnualSalesChart() {
    const ctx = document.getElementById('annualSalesChart');
    if (!ctx) return;

    annualSalesChart = new Chart(ctx.getContext('2d'), {
        type: 'bar',
        data: {
            labels: currentSalesData.years,
            datasets: [{
                label: 'Units Sold',
                data: currentSalesData.units,
                backgroundColor: [
                    'rgba(108, 117, 125, 0.8)',
                    'rgba(108, 117, 125, 0.8)',
                    'rgba(0, 123, 255, 0.8)',
                    'rgba(0, 123, 255, 0.8)',
                    'rgba(40, 167, 69, 0.8)',
                    'rgba(220, 53, 69, 0.8)'
                ],
                borderColor: [
                    'rgba(108, 117, 125, 1)',
                    'rgba(108, 117, 125, 1)',
                    'rgba(0, 123, 255, 1)',
                    'rgba(0, 123, 255, 1)',
                    'rgba(40, 167, 69, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            size: 14,
                            family: 'Arial',
                            weight: 'bold'
                        },
                        color: '#2c3e50',
                        padding: 20
                    }
                },
                title: {
                    display: true,
                    text: 'Aston Martin Annual Sales (2019-2024) - Live Updates',
                    font: {
                        size: 20,
                        family: 'Arial',
                        weight: 'bold'
                    },
                    color: '#2c3e50',
                    padding: 25
                },
                tooltip: {
                    backgroundColor: 'rgba(44, 62, 80, 0.95)',
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    padding: 15,
                    cornerRadius: 10,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            const change = calculateYearlyChange(context.dataIndex);
                            const changeText = change >= 0 ? `+${change}%` : `${change}%`;
                            const changeColor = change >= 0 ? '📈' : '📉';
                            return `Units Sold: ${context.parsed.y} ${changeColor} ${changeText}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.08)'
                    },
                    ticks: {
                        font: {
                            size: 12,
                            weight: '600'
                        },
                        color: '#7f8c8d',
                        padding: 10
                    },
                    title: {
                        display: true,
                        text: 'Units Sold',
                        font: {
                            size: 14,
                            weight: 'bold'
                        },
                        color: '#2c3e50',
                        padding: 15
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 12,
                            weight: '600'
                        },
                        color: '#7f8c8d'
                    }
                }
            },
            animation: {
                duration: 1000,
                easing: 'easeOutQuart'
            }
        }
    });
}

// Calculate yearly change percentage
function calculateYearlyChange(index) {
    if (index === 0) return 0;
    const current = currentSalesData.units[index];
    const previous = currentSalesData.units[index - 1];
    const change = ((current - previous) / previous) * 100;
    return Math.round(change * 10) / 10;
}

// Simulate realtime market data updates
function updateAnnualSalesData() {
    // Simulate market fluctuations
    const updatedData = JSON.parse(JSON.stringify(currentSalesData));
    
    // Apply random changes to each year (more volatility for recent years)
    updatedData.units = updatedData.units.map((units, index) => {
        let fluctuation;
        
        // More volatility for recent years
        if (index >= 4) { // 2023, 2024
            fluctuation = Math.random() * 40 - 10; // -10 to +30
        } else if (index >= 2) { // 2021, 2022
            fluctuation = Math.random() * 20 - 5; // -5 to +15
        } else { // 2019, 2020
            fluctuation = Math.random() * 10 - 2; // -2 to +8
        }
        
        return Math.max(800, Math.round(units + fluctuation));
    });

    // Update current data
    currentSalesData = updatedData;
    
    // Update chart
    annualSalesChart.data.datasets[0].data = currentSalesData.units;
    annualSalesChart.update();
    
    // Update statistics
    updateSalesStatistics();
    
    // Update timestamp
    const now = new Date();
    document.getElementById('lastUpdateTime').textContent = 
        now.getHours().toString().padStart(2, '0') + ':' + 
        now.getMinutes().toString().padStart(2, '0') + ':' + 
        now.getSeconds().toString().padStart(2, '0');
}

// Update sales statistics
function updateSalesStatistics() {
    // Total units
    const totalUnits = currentSalesData.units.reduce((sum, units) => sum + units, 0);
    document.getElementById('totalUnits').textContent = totalUnits.toLocaleString();
    
    // Best performing year
    const maxUnits = Math.max(...currentSalesData.units);
    const bestYearIndex = currentSalesData.units.indexOf(maxUnits);
    document.getElementById('bestYear').textContent = currentSalesData.years[bestYearIndex];
    
    // Growth rate for 2024
    const current2024 = currentSalesData.units[5];
    const previous2023 = currentSalesData.units[4];
    const growthRate = ((current2024 - previous2023) / previous2023) * 100;
    const growthText = growthRate >= 0 ? `+${growthRate.toFixed(1)}%` : `${growthRate.toFixed(1)}%`;
    document.getElementById('growthRate').textContent = growthText;
    
    // Add color coding for growth rate
    const growthElement = document.getElementById('growthRate');
    growthElement.className = '';
    if (growthRate > 15) {
        growthElement.classList.add('text-success');
    } else if (growthRate > 5) {
        growthElement.classList.add('text-warning');
    } else {
        growthElement.classList.add('text-danger');
    }
}

// Start annual sales updates
function startAnnualUpdates() {
    // Initial update
    updateAnnualSalesData();
    
    // Set interval for updates
    annualUpdateInterval = setInterval(updateAnnualSalesData, 10000); // Update every 10 seconds
    
    // Update button states
    document.getElementById('startAnnualUpdate').disabled = true;
    document.getElementById('stopAnnualUpdate').disabled = false;
    document.getElementById('resetAnnualData').disabled = false;
    
    // Visual feedback
    document.querySelector('.sales-section').classList.add('realtime-active');
}

// Stop annual sales updates
function stopAnnualUpdates() {
    if (annualUpdateInterval) {
        clearInterval(annualUpdateInterval);
        annualUpdateInterval = null;
    }
    
    // Update button states
    document.getElementById('startAnnualUpdate').disabled = false;
    document.getElementById('stopAnnualUpdate').disabled = true;
    
    // Remove visual feedback
    document.querySelector('.sales-section').classList.remove('realtime-active');
}

// Reset to original data
function resetAnnualData() {
    stopAnnualUpdates();
    currentSalesData = JSON.parse(JSON.stringify(originalSalesData));
    
    // Update chart
    annualSalesChart.data.datasets[0].data = currentSalesData.units;
    annualSalesChart.update();
    
    // Update statistics
    updateSalesStatistics();
    
    document.getElementById('lastUpdateTime').textContent = '--:--';
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    initAnnualSalesChart();
    updateSalesStatistics();
    
    // Event listeners
    document.getElementById('startAnnualUpdate').addEventListener('click', startAnnualUpdates);
    document.getElementById('stopAnnualUpdate').addEventListener('click', stopAnnualUpdates);
    document.getElementById('resetAnnualData').addEventListener('click', resetAnnualData);
    
    // Auto-start updates after 3 seconds
    setTimeout(startAnnualUpdates, 3000);
});

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    stopAnnualUpdates();
});
</script>
    <!-- Tambahkan script ini di bagian bawah home.php, sebelum </body> -->

<script>
// Annual Sales Chart Implementation dengan data dinamis
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('annualSalesChart');
    if (ctx) {
        // Data sample - dalam aplikasi real, ini bisa diambil dari database
        const salesData = {
            years: ['2019', '2020', '2021', '2022', '2023', '2024'],
            units: [850, 920, 1100, 1250, 1510, 1850],
            revenues: [185, 210, 255, 295, 350, 430] // dalam juta
        };

        const annualSalesChart = new Chart(ctx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: salesData.years,
                datasets: [{
                    label: 'Units Sold',
                    data: salesData.units,
                    backgroundColor: [
                        'rgba(108, 117, 125, 0.8)',
                        'rgba(108, 117, 125, 0.8)',
                        'rgba(0, 123, 255, 0.8)',
                        'rgba(0, 123, 255, 0.8)',
                        'rgba(40, 167, 69, 0.8)',
                        'rgba(220, 53, 69, 0.8)'
                    ],
                    borderColor: [
                        'rgba(108, 117, 125, 1)',
                        'rgba(108, 117, 125, 1)',
                        'rgba(0, 123, 255, 1)',
                        'rgba(0, 123, 255, 1)',
                        'rgba(40, 167, 69, 1)',
                        'rgba(220, 53, 69, 1)'
                    ],
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                size: 14,
                                family: 'Arial',
                                weight: 'bold'
                            },
                            color: '#2c3e50',
                            padding: 20
                        }
                    },
                    title: {
                        display: true,
                        text: 'Aston Martin Annual Sales (2019-2024)',
                        font: {
                            size: 20,
                            family: 'Arial',
                            weight: 'bold'
                        },
                        color: '#2c3e50',
                        padding: 25
                    },
                    tooltip: {
                        backgroundColor: 'rgba(44, 62, 80, 0.95)',
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        padding: 15,
                        cornerRadius: 10,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return `Units Sold: ${context.parsed.y}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.08)'
                        },
                        ticks: {
                            font: {
                                size: 12,
                                weight: '600'
                            },
                            color: '#7f8c8d',
                            padding: 10
                        },
                        title: {
                            display: true,
                            text: 'Units Sold',
                            font: {
                                size: 14,
                                weight: 'bold'
                            },
                            color: '#2c3e50',
                            padding: 15
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 12,
                                weight: '600'
                            },
                            color: '#7f8c8d'
                        }
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeOutQuart'
                }
            }
        });

        // Update chart on window resize for better responsiveness
        window.addEventListener('resize', function() {
            annualSalesChart.resize();
        });
    }
});
</script>
</body>
</html>