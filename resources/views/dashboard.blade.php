<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSU Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="flex h-screen bg-gray-100" x-data="{ sidebarOpen: true }">

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'w-64' : 'w-16'" class="bg-blue-900 text-white flex flex-col transition-width duration-200 ease-in-out">
        <div class="flex items-center justify-between p-4 border-b border-blue-800">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/psu.png') }}" alt="PSU Logo" class="h-10 w-auto">
                <span x-show="sidebarOpen" class="font-bold text-lg">Data Management</span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded hover:bg-blue-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM4 15a1 1 0 100 2h12a1 1 0 100-2H4z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 p-3">
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('dashboard') }}" class="flex items-center p-2 rounded hover:bg-blue-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M3 3h4v4H3V3zM3 13h4v4H3v-4zM13 3h4v4h-4V3zM13 13h4v4h-4v-4z"/></svg>
                        <span x-show="sidebarOpen" class="ml-3 font-semibold">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('enroll') }}" class="flex items-center p-2 rounded hover:bg-blue-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M5 3a2 2 0 00-2 2v2h14V5a2 2 0 00-2-2H5zM3 9v4a2 2 0 002 2h10a2 2 0 002-2V9H3z"/></svg>
                        <span x-show="sidebarOpen" class="ml-3 font-semibold">Enrollees</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('accounts') }}" class="flex items-center p-2 rounded hover:bg-blue-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 4a2 2 0 110 4 2 2 0 010-4zM4 12a6 6 0 0112 0v2H4v-2z"/></svg>
                        <span x-show="sidebarOpen" class="ml-3 font-semibold">Accounts</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('settings') }}" class="flex items-center p-2 rounded hover:bg-blue-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M11.3 1.046a1 1 0 00-2.6 0l-.2.666a8.035 8.035 0 00-1.54.5L5.7 1.9A1 1 0 004.3 3.1l.5 1.26a8.12 8.12 0 00-.4 1.55l-.68.2a1 1 0 000 2.6l.68.2c.08.54.2 1.06.4 1.55l-.5 1.26a1 1 0 001.4 1.2l1.26-.5c.48.2 1 .32 1.55.4l.2.68a1 1 0 002.6 0l.2-.68c.54-.08 1.06-.2 1.55-.4l1.26.5a1 1 0 001.2-1.4l-.5-1.26c.2-.48.32-1 .4-1.55l.68-.2a1 1 0 000-2.6l-.68-.2a8.12 8.12 0 00-.4-1.55l.5-1.26A1 1 0 0014.3 1.9l-1.26.5a8.035 8.035 0 00-1.55-.4l-.19-.666z"/></svg>
                        <span x-show="sidebarOpen" class="ml-3 font-semibold">Settings</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="p-3 border-t border-blue-800">
            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center p-2 rounded hover:bg-blue-800 font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M3 10a1 1 0 011-1h8a1 1 0 110 2H4a1 1 0 01-1-1z"/></svg>
                    <span x-show="sidebarOpen" class="ml-3">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main content -->
    <main class="flex-1 overflow-auto">
        <header class="flex items-center justify-between bg-white p-4 border-b">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 rounded hover:bg-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
                <h1 class="text-2xl font-bold text-gray-800">Welcome to PSU Dashboard</h1>
            </div>

            <div class="flex items-center gap-4">
                <div>
                    <input type="search" placeholder="Search enrollees or programs..." class="px-4 py-2 border rounded-lg w-64 focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-600">{{ Auth::user()->name ?? 'User' }}</span>
                    <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">{{ Auth::user()->role ?? '' }}</span>
                    <img src="{{ asset('images/avatar.png') }}" alt="avatar" class="h-8 w-8 rounded-full">
                </div>
            </div>
        </header>

        <section class="p-6">
            <!-- Enrollees filter subcategory -->
            <div class="mb-6 bg-white p-4 rounded-xl shadow flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3 overflow-auto">
                    <a href="{{ route('enroll') }}" class="inline-block px-4 py-2 rounded-full bg-blue-600 text-white font-semibold">All Enrollees</a>
                    <div class="flex gap-2 items-center">
                        <span class="text-sm text-gray-500">Programs:</span>
                        <div class="flex gap-2 flex-wrap">
                            <a href="{{ route('enroll') }}?program=Bachelor%20of%20Arts%20in%20English%20Language%20(ABEL)" class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 hover:bg-blue-50">ABEL</a>
                            <a href="{{ route('enroll') }}?program=Bachelor%20of%20Early%20Childhood%20Education%20(BECED)" class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 hover:bg-blue-50">BECED</a>
                            <a href="{{ route('enroll') }}?program=Bachelor%20of%20Secondary%20Education%20major%20in%20Science" class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 hover:bg-blue-50">BSE Sci</a>
                            <a href="{{ route('enroll') }}?program=Bachelor%20of%20Secondary%20Education%20major%20in%20Filipino" class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 hover:bg-blue-50">BSE Filipino</a>
                            <a href="{{ route('enroll') }}?program=Bachelor%20of%20Science%20in%20Mathematics" class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 hover:bg-blue-50">BS Math</a>
                            <a href="{{ route('enroll') }}?program=Bachelor%20of%20Science%20in%20Information%20Technology%20(BSIT)" class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 hover:bg-blue-50">BSIT</a>
                            <a href="{{ route('enroll') }}?program=Bachelor%20of%20Science%20in%20Architecture%20(BS%20Arch)" class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 hover:bg-blue-50">BS Arch</a>
                            <a href="{{ route('enroll') }}?program=Bachelor%20of%20Science%20in%20Civil%20Engineering%20(BSCE)" class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 hover:bg-blue-50">BSCE</a>
                            <a href="{{ route('enroll') }}?program=Bachelor%20of%20Science%20in%20Computer%20Engineering%20(BSCpE)" class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 hover:bg-blue-50">BSCpE</a>
                            <a href="{{ route('enroll') }}?program=Bachelor%20of%20Science%20in%20Mechanical%20Engineering%20(BSME)" class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 hover:bg-blue-50">BSME</a>
                            <a href="{{ route('enroll') }}?program=Bachelor%20of%20Science%20in%20Electrical%20Engineering%20(BSEE)" class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 hover:bg-blue-50">BSEE</a>
                        </div>
                    </div>
                </div>
                <div class="text-sm text-gray-500">Filter enrollees quickly by program or view all.</div>
            </div>

            <!-- Summary cards -->
            <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow">
                    <h2 class="text-sm font-semibold text-gray-500">Total Students (Unique)</h2>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($totalStudents ?? 0) }}</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h2 class="text-sm font-semibold text-gray-500">Male Enrollments</h2>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($totalGenderCounts['Male']->total_count ?? 0) }}</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h2 class="text-sm font-semibold text-gray-500">Female Enrollments</h2>
                    <p class="text-3xl font-bold text-gray-800">{{ number_format($totalGenderCounts['Female']->total_count ?? 0) }}</p>
                </div>
            </div>
                <div>
                    <label for="year1" class="block text-sm font-medium text-gray-700">School Year 1</label>
                    <select id="year1" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm">
                        <option value="">Select Year 1</option>
                    </select>
                </div>
                <div>
                    <label for="year2" class="block text-sm font-medium text-gray-700">School Year 2</label>
                    <select id="year2" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm">
                        <option value="">Select Year 2</option>
                    </select>
                </div>
                <button id="compareButton" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md shadow-md hover:bg-blue-700 transition duration-150 sm:mt-0 mt-2">
                    Compare Years
                </button>
            </div>
            <div style="height: 400px;">
                <canvas id="enrollmentChart"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow w-full max-w-full">
            <h2 class="text-xl font-semibold mb-4">Enrollment by Gender (Per School Year)</h2>
            <div style="height: 400px;">
                <canvas id="genderChart"></canvas>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Store the full dataset passed from the controller
            const fullEnrollmentData = @json($enrollmentData ?? []);
            const fullGenderData = @json($genderData ?? []); 
            
            let chartInstance = null; // Variable to hold the Chart.js instance for Enrollment Comparison

            // --- 1. Enrollment Comparison Chart Logic ---
            
            const year1Select = document.getElementById('year1');
            const year2Select = document.getElementById('year2');
            const compareButton = document.getElementById('compareButton');
            
            // Get unique school years
            const uniqueYears = fullEnrollmentData.map(item => item.school_year).sort();

            // Populate Dropdowns
            uniqueYears.forEach(year => {
                const option1 = new Option(year, year);
                const option2 = new Option(year, year);
                year1Select.add(option1);
                year2Select.add(option2);
            });

            // Chart Initialization Function
            function initChart(labels, dataPoints) {
                const ctx = document.getElementById('enrollmentChart').getContext('2d');

                if (chartInstance) {
                    chartInstance.destroy();
                }

                chartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Total Enrollments',
                            data: dataPoints,
                            backgroundColor: labels.map((_, index) => 
                                index % 2 === 0 ? 'rgba(29, 78, 216, 0.8)' : 'rgba(56, 189, 248, 0.8)'
                            ),
                            borderColor: 'rgba(29, 78, 216, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Number of Enrollments'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'School Year'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            // Filtering and Rendering Logic (only called on button click)
            function filterAndRenderChart() {
                const year1 = year1Select.value;
                const year2 = year2Select.value;

                if (!year1 || !year2) {
                    alert('Please select both School Year 1 and School Year 2 to compare.');
                    return;
                }

                const selectedYears = [year1, year2].sort();
                
                const filteredData = fullEnrollmentData.filter(item => selectedYears.includes(item.school_year));
                
                const labels = [];
                const dataPoints = [];
                
                selectedYears.forEach(year => {
                    const dataItem = filteredData.find(item => item.school_year === year);
                    labels.push(year);
                    dataPoints.push(dataItem ? dataItem.count : 0);
                });
                
                initChart(labels, dataPoints);
            }

            // --- 4. Initial Chart Load & Button Event (UPDATED) ---
            if (fullEnrollmentData.length > 0) {
                // RENDER ALL YEARS BY DEFAULT
                const labels = fullEnrollmentData.map(item => item.school_year);
                const dataPoints = fullEnrollmentData.map(item => item.count);
                initChart(labels, dataPoints);
                
                // Set up the listener for when the user explicitly clicks compare
                compareButton.addEventListener('click', filterAndRenderChart);

            } else {
                const chartContainer = document.getElementById('enrollmentChart').parentNode;
                chartContainer.innerHTML = '<p class="text-center text-gray-500">No enrollment data available to show trend.</p>';
            }

            // --- 5. Gender Breakdown Chart Logic (Now shows Male, Female, and Total) ---
            if (fullGenderData.length > 0) {
                const years = [...new Set(fullGenderData.map(item => item.school_year))].sort();
                const maleCounts = [];
                const femaleCounts = [];
                const totalCounts = [];

                years.forEach(year => {
                    const maleEntry = fullGenderData.find(item => item.school_year === year && item.gender === 'Male');
                    const femaleEntry = fullGenderData.find(item => item.school_year === year && item.gender === 'Female');
                    
                    // Uses the enrollment data for the combined total bar
                    const totalEntry = fullEnrollmentData.find(item => item.school_year === year);
                    
                    maleCounts.push(maleEntry ? maleEntry.count : 0);
                    femaleCounts.push(femaleEntry ? femaleEntry.count : 0);
                    totalCounts.push(totalEntry ? totalEntry.count : 0);
                });

                const ctxGender = document.getElementById('genderChart').getContext('2d');
                
                new Chart(ctxGender, {
                    type: 'bar',
                    data: {
                        labels: years,
                        datasets: [
                            {
                                label: 'Male Students',
                                data: maleCounts,
                                backgroundColor: 'rgba(59, 130, 246, 0.8)', // Blue
                                borderColor: 'rgb(59, 130, 246)',
                                borderWidth: 1
                            },
                            {
                                label: 'Female Students',
                                data: femaleCounts,
                                backgroundColor: 'rgba(236, 72, 153, 0.8)', // Pink/Red
                                borderColor: 'rgb(236, 72, 153)',
                                borderWidth: 1
                            },
                            { 
                                label: 'Total', // Using 'Total' label
                                data: totalCounts,
                                backgroundColor: 'rgba(29, 78, 216, 0.5)', 
                                borderColor: 'rgb(29, 78, 216)',
                                borderWidth: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { 
                                stacked: false, 
                                title: {
                                    display: true,
                                    text: 'School Year'
                                }
                            }, 
                            y: { 
                                stacked: false,
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Number of Enrollments'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: true
                            }
                        }
                    }
                });

            } else {
                const genderChartContainer = document.getElementById('genderChart').parentNode;
                genderChartContainer.innerHTML = '<p class="text-center text-gray-500">No gender data available to show trend.</p>';
            }
        });
    </script>

</body>

</html>