<x-dashboard-layout>

    <!-- Lesson details - Overlay -->
    <div id="lesson-details-overlay"
         class="hidden fixed inset-0 bg-black/65 z-63"
         onclick="closeLessonDetails()">
    </div>

    <div class="flex flex-col lg:flex-row gap-8 p-6">
        <!-- Lesson Details - SideBar -->
        <div id="lesson-details"
             class="fixed top-0 right-0 h-full w-150 max-w-full bg-white dark:bg-gray-800 rounded-s-xl border-l border-gray-300 dark:border-gray-700 shadow-lg transform translate-x-full transition-transform duration-300 z-64">
            <div class="flex flex-col h-full">
                <div class="flex justify-center items-center pb-4 pt-5 relative w-full dark:bg-gray-700 rounded-tl-xl ">
                    <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-100 ">Lesson details</h2>
                    <button onclick="closeLessonDetails()" class="text-gray-500 hover:text-red-500 text-xl"><img
                            src="{{ Vite::asset('resources/images/menu_close.svg') }}"
                            class="w-8 hover:rotate-180 hover:scale-150 hover:p-1.5 hover:bg-gray-500 rounded-full transition-all absolute right-5 top-5"
                            alt="">
                    </button>
                </div>
                <div id="lesson-details-content"
                     class="p-10 space-y-3 text-lg text-gray-700 dark:text-gray-200 overflow-auto">
                    Loading...
                </div>
            </div>
        </div>


        <!-- Overlay -->
        <div id="sidebar-overlay"
             class="hidden fixed inset-0 bg-black opacity-65 z-61"
             onclick="closeSidebar()">
        </div>

        <!-- Sidebar -->
        <div
            id="sidebar"
            class="fixed top-0 right-0 h-full w-150 max-w-full bg-white dark:bg-gray-800 rounded-s-xl border-l border-gray-300 dark:border-gray-700 shadow-lg transform translate-x-full transition-transform duration-300 z-62"
        >
            <div class="flex flex-col h-full">
                <div class="flex justify-center items-center pb-4 pt-5 relative w-full dark:bg-gray-700 rounded-tl-xl">
                    <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">Details</h2>
                    <button onclick="closeSidebar()" class="text-gray-500 hover:text-red-500 text-xl">
                        <img
                            src="{{ Vite::asset('resources/images/menu_close.svg') }}"
                            class="w-8 hover:rotate-180 hover:scale-150 hover:p-1.5 hover:bg-gray-500 rounded-full transition-all absolute right-5 top-5"
                            alt=""
                        />
                    </button>
                </div>
                <div id="sidebar-content" class="p-10 space-y-3 text-lg text-gray-700 dark:text-gray-200 overflow-auto">
                    <!-- Place for content -->
                </div>
            </div>
        </div>


        <!-- Schedule Popup Overlay -->
        <div id="popup-schedule" class="hidden fixed inset-0 z-50 flex items-center justify-center  p-4 z-60">
            <div
                class="bg-white dark:bg-gray-800 w-full max-w-3xl rounded-xl shadow-lg relative flex flex-col h-[95vh] min-w-[95dvw] z-2">
                <!-- Header -->
                <div class="flex justify-between items-center p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">Schedule</h2>
                    <button onclick="closeSchedulePopup()" class="text-gray-500 hover:text-red-500 transition-all">
                        <img src="{{ Vite::asset('resources/images/menu_close.svg') }}"
                             class="w-8 h-8 hover:rotate-180 hover:scale-110 rounded-full transition-all" alt="Close">
                    </button>
                </div>

                <!-- Content -->
                <div id="popup-schedule-content"
                     class="p-5 overflow-y-auto overflow-x-visible text-gray-800 dark:text-gray-200 text-sm  flex justify-center">
                    Loading schedule...
                </div>
            </div>
            <div id="overfloow" class="bg-black/50 w-full h-full absolute"></div>
        </div>


        <!-- Pop up info window -->
        <div id="popup-info" class="hidden fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
            <div
                class="bg-white dark:bg-gray-800 w-full max-w-[95vw] h-[95vh] rounded-xl shadow-lg relative flex flex-col">
                <div class="flex justify-between items-center p-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="font-bold text-2xl text-gray-900 dark:text-gray-100">Classes</h3>
                    <button id="close-popup" class="text-sm text-red-500">
                        <img
                            class="w-8 h-8 hover:rotate-180 hover:scale-125 hover:p-1.5 hover:bg-gray-500 dark:hover:bg-gray-600 rounded-full transition-all"
                            src="{{ Vite::asset('resources/images/menu_close.svg') }}"
                            alt="Close"
                        />
                    </button>
                </div>

                <div class="overflow-auto p-4 text-sm text-gray-900 dark:text-gray-100 "
                     style="max-height: calc(95vh - 100px);">
                    <div id="popup-content" class="min-h-[100px]">
                        Loading class...
                    </div>
                </div>
            </div>
        </div>


        <!-- Schools List -->
        <x-school-list :schools='$schools'></x-school-list>
        <div class="w-full lg:w-1/3 gap-5 flex flex-col">
            <!-- Search -->
            <x-search schools="1"></x-search>
        </div>
    </div>
    <!--PopUp's Script -->
    <script>
        function handleGroupClick(el, title) {
            const html = decodeURIComponent(el.dataset.html);
            showSidebarContent(html, title);
        }


        function showLessonDetails(entry) {
            const panel = document.getElementById('lesson-details');
            const content = document.getElementById('lesson-details-content');
            const overlay = document.getElementById('lesson-details-overlay');


            content.innerHTML = `
                                    <div class="mb-4">
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Subject:</p>
                                        <p class="text-base font-bold">${entry.subject_name || 'No subject'}</p>
                                    </div>
                                    <div class="mb-4">
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Time:</p>
                                        <p class="text-base">${formatHour(entry.start_time)} – ${formatHour(entry.end_time)}</p>
                                    </div>
                                    <div class="mb-4">
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Class:</p>
                                        <p class="text-base">${entry.class_name || '-'}</p>
                                    </div>
                                    <div class="mb-4">
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Teacher:</p>
                                        <p class="text-base">${entry.first_name + " " + entry.last_name || '-'}</p>
                                    </div>

                                `;

            panel.classList.remove('hidden');
            overlay.classList.remove('hidden');
            setTimeout(() => {
                panel.classList.remove('translate-x-full');
            }, 10);
        }

        function closeLessonDetails() {
            const panel = document.getElementById('lesson-details');
            const overlay = document.getElementById('lesson-details-overlay');
            panel.classList.add('translate-x-full');
            overlay.classList.add('hidden');
            setTimeout(() => {
                panel.classList.add('hidden');
            }, 300);
        }


        let lastScheduleId = null;

        function showLessonDetailsFromEncoded(encodedJson) {
            const entry = JSON.parse(decodeURIComponent(encodedJson));
            showLessonDetails(entry);
        }


        function showSchedule(id) {
            lastScheduleId = id;

            const popup = document.getElementById('popup-schedule');
            const content = document.getElementById('popup-schedule-content');

            popup.classList.remove('hidden');
            content.innerHTML = `
        <div class="flex justify-center items-center p-5">
            <span class="loader"></span>
        </div>
    `;

            fetch(`{{ route('testsHomeworks.fetch') }}`, {
                method: "POST",
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({id: id})
            })
                .then(res => res.json())
                .then(data => {
                    if (!data || !data.schedule || data.schedule.length === 0) {
                        content.innerHTML = `<p class="text-center text-lg text-gray-500 dark:text-gray-400">No schedule found.</p>`;
                        return;
                    }

                    console.log(data);

                    const paddingTop = 37;
                    const pxPerMinute = 1.5;
                    const containerHeight = 1478 * pxPerMinute;

                    const days = {
                        1: 'Mon',
                        2: 'Tue',
                        3: 'Wed',
                        4: 'Thu',
                        5: 'Fri',
                        6: 'Sat',
                        7: 'Sun'
                    };

                    const grouped = {};
                    data.schedule.forEach(entry => {
                        if (!grouped[entry.day_of_week]) grouped[entry.day_of_week] = [];
                        grouped[entry.day_of_week].push(entry);
                    });

                    let html = `
                                <div class="relative h-full">
                                    <div class="flex min-w-full">
                                        <div class="w-16 flex-shrink-0 relative border-r border-gray-300 dark:border-gray-700" style="height: ${containerHeight}px;">
                            `;

                    for (let i = 0; i <= 23; i++) {
                        const top = (i * 60 + paddingTop - 8) * pxPerMinute;
                        html += `
                                <div class="text-sm text-gray-500 dark:text-gray-400 absolute left-1" style="top: ${top}px; height: ${60 * pxPerMinute}px;">
                                    ${i.toString().padStart(2, '0')}:00
                                </div>
                            `;
                    }

                    html += `</div>`;

                    for (let day = 1; day <= 7; day++) {
                        const lessons = grouped[day] || [];
                        lessons.sort((a, b) => a.start_time - b.start_time);

                        function areOverlapping(a, b) {
                            const startA = Math.floor(a.start_time / 100) * 60 + (a.start_time % 100);
                            const endA = Math.floor(a.end_time / 100) * 60 + (a.end_time % 100);
                            const startB = Math.floor(b.start_time / 100) * 60 + (b.start_time % 100);
                            const endB = Math.floor(b.end_time / 100) * 60 + (b.end_time % 100);
                            return !(endA <= startB || endB <= startA);
                        }

                        let overlapGroups = [];
                        let currentGroup = [];

                        lessons.forEach(lesson => {
                            if (currentGroup.length === 0) {
                                currentGroup.push(lesson);
                            } else {
                                const overlaps = currentGroup.some(g => areOverlapping(g, lesson));
                                if (overlaps) {
                                    currentGroup.push(lesson);
                                } else {
                                    overlapGroups.push(currentGroup);
                                    currentGroup = [lesson];
                                }
                            }
                        });
                        if (currentGroup.length > 0) {
                            overlapGroups.push(currentGroup);
                        }

                        html += `
                                <div class="w-40 border-r border-gray-300 dark:border-gray-700 relative bg-white dark:bg-gray-800" style="height: ${containerHeight}px;">
                                    <div class="sticky -top-5 bg-gray-100 dark:bg-gray-700 text-center text-sm font-semibold text-gray-800 dark:text-gray-100 border-b border-gray-300 dark:border-gray-700 p-2 z-10">
                                        ${days[day]}
                                    </div>
                            `;

                        overlapGroups.forEach(group => {
                            const start = Math.min(...group.map(e => Math.floor(e.start_time / 100) * 60 + (e.start_time % 100)));
                            const end = Math.max(...group.map(e => Math.floor(e.end_time / 100) * 60 + (e.end_time % 100)));
                            const top = (start + paddingTop) * pxPerMinute;
                            const height = (end - start) * pxPerMinute;

                            if (group.length === 1) {
                                const entry = group[0];
                                html += `
                                        <div class="absolute left-2 right-2 bg-blue-600 text-white text-base rounded-xl shadow px-3 py-2 overflow-hidden z-2 cursor-pointer"
                                             style="top: ${top}px; height: ${height}px;"
                                             onclick='showLessonDetails(${JSON.stringify(entry)})'>
                                            <div class="font-bold truncate">${entry.subject_name || 'No subject'}</div>
                                            <div>${formatHour(entry.start_time)}–${formatHour(entry.end_time)}</div>
                                        </div>
                                    `;
                            } else {
                                const groupHtml = group.map(entry => {
                                    const entryJson = encodeURIComponent(JSON.stringify(entry));
                                    return `
                                            <li class="border-b pb-2 hover:bg-gray-100 dark:hover:bg-gray-700 p-2 rounded cursor-pointer"
                                                onclick="showLessonDetailsFromEncoded('${entryJson}')">
                                                <div class="font-bold">${entry.subject_name || 'No subject'}</div>
                                                <div>${formatHour(entry.start_time)} – ${formatHour(entry.end_time)}</div>
                                            </li>
                                        `;
                                }).join('');

                                const safeGroupHtml = encodeURIComponent(groupHtml);
                                html += `
                                    <div class="absolute left-2 right-2 bg-blue-600 text-white text-base rounded-xl shadow px-3 py-2 flex items-center justify-center font-bold overflow-hidden z-2 cursor-pointer"
                                         style="top: ${top}px; height: ${height}px;"
                                         data-html="${safeGroupHtml}"
                                         onclick="handleGroupClick(this, 'Overlapping lessons')">
                                        ${group.length}+
                                    </div>
                                `;



                            }
                        });

                        html += `</div>`;
                    }

                    // Line hour
                    html += `<div class="absolute top-0 left-16 right-0 z-0">`;
                    for (let i = 0; i <= 24; i++) {
                        const lineTop = (i * 60 + paddingTop) * pxPerMinute;
                        html += `
                                <div class="absolute w-full border-t border-dashed border-gray-300 dark:border-gray-600" style="top: ${lineTop}px;"></div>
                            `;
                    }
                    html += `</div>`;

                    // Line NOW
                    const now = new Date();
                    const nowMinutes = now.getHours() * 60 + now.getMinutes() + paddingTop;
                    html += `
                            <div class="absolute w-full border-t-2 border-red-500 z-10" style="top: ${nowMinutes * pxPerMinute}px;">
                                <div class="absolute -left-10 -top-3 text-xs text-white font-bold bg-red-500 rounded-2xl px-2 py-1">
                                    ${formatHour(now.getHours() * 100 + now.getMinutes())}
                                </div>
                            </div>
                        `;

                    html += `
                                </div> <!-- /linie -->
                            </div> <!-- /inner -->
                        </div> <!-- /scroll wrapper -->
                        `;

                    content.innerHTML = html;
                })
                .catch(() => {
                    content.innerHTML = `<p class="text-red-500 text-center">Error loading schedule.</p>`;
                });
        }


        function formatHour(value) {
            const hours = Math.floor(value / 100);
            const minutes = value % 100;
            return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
        }

        function closeSchedulePopup() {
            document.getElementById('popup-schedule').classList.add('hidden');
        }

        document.addEventListener('click', (e) => {
            const popup = document.getElementById('popup-schedule');
            if (!popup.classList.contains('hidden') && e.target.closest('#overfloow')) {
                closeSchedulePopup();
            }
        });

        function closeSidebar() {
            const overlay = document.getElementById('sidebar-overlay');
            const sidebar = document.getElementById('sidebar');

            sidebar.classList.add('translate-x-full');
            setTimeout(() => {
                overlay.classList.add('hidden');
            }, 300);
        }


        function showSidebarContent(innerHtml, title = 'Details') {
            const overlay = document.getElementById('sidebar-overlay');
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('sidebar-content');
            const titleElement = sidebar.querySelector('h2');

            content.innerHTML = `<ul class="space-y-3 text-sm">${innerHtml}</ul>`;
            titleElement.textContent = title;

            overlay.classList.remove('hidden');
            sidebar.classList.remove('translate-x-full');
        }


        document.addEventListener('DOMContentLoaded', () => {
            const popup = document.getElementById('popup-info');
            const popupContent = document.getElementById('popup-content');
            const closePopup = document.getElementById('close-popup');


            document.querySelectorAll('.user-card').forEach(card => {
                card.addEventListener('click', () => {
                    const userId = card.dataset.userToken;


                    popup.classList.remove('hidden');
                    popupContent.innerHTML = `
                        <div class="w-full flex justify-center items-center">
                            <div class="loader"></div>
                        </div>
                        <style>
                            .loader {
                              width: 50px;
                              aspect-ratio: 1;
                              color: #2b7fff;
                              position: relative;
                              animation: l40 .5s infinite alternate;
                            }
                            .loader:before,
                            .loader:after {
                              content: "";
                              position: absolute;
                              inset: 0;
                              background-size: 25px 25px;
                              background-position: 0 0,100% 0,100% 100%,0 100%;
                              background-repeat: no-repeat;
                            }
                            .loader:before {
                              background-image:
                                radial-gradient(farthest-side at top    left ,currentColor 96%,#0000),
                                radial-gradient(farthest-side at top    right,currentColor 96%,#0000),
                                radial-gradient(farthest-side at bottom right,currentColor 96%,#0000),
                                radial-gradient(farthest-side at bottom left ,currentColor 96%,#0000);
                              animation: l40-1 1s infinite;
                            }
                            .loader:after {
                              background-image:
                                radial-gradient(farthest-side at top    left ,#0000 94%,currentColor 96%),
                                radial-gradient(farthest-side at top    right,#0000 94%,currentColor 96%),
                                radial-gradient(farthest-side at bottom right,#0000 94%,currentColor 96%),
                                radial-gradient(farthest-side at bottom left ,#0000 94%,currentColor 96%);
                              animation: l40-2 1s infinite;
                            }
                            @keyframes l40-1 {
                              0%,10%,90%,100% {inset:0}
                              40%,60% {inset:-10px}
                            }
                            @keyframes l40-2 {
                              0%,40%  {transform: rotate(0)}
                              60%,100%{transform: rotate(90deg)}
                            }
                        </style>
                    `;

                    fetch("{{ route('schools.fetchT') }}", {
                        method: "POST",
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({user_token: userId})
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (!data || (data.class.length === 0)) {
                                popupContent.innerHTML = '<span class="text-xl text-gray-800 dark:text-gray-300 mb-6">No class found.</span>';
                            } else {
                                let classes = data.class;

                                let subjectsMap = {};
                                classes.forEach(g => {
                                    if (!subjectsMap[g.name]) {
                                        subjectsMap[g.name] = [];
                                    }

                                    subjectsMap[g.name].push({
                                        index: g.id,
                                        name: g.name,
                                        description: g.description || '-',
                                    })
                                })
                                let html = '<div class="space-y-6">';

                                Object.entries(subjectsMap).forEach(([subject, list]) => {
                                    html += `
                                            <div class="bg-white dark:bg-gray-800 shadow rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">
                                                <div class="bg-gray-100 dark:bg-gray-700 px-5 py-3 border-b border-gray-200 dark:border-gray-600">
                                                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100">${subject}</h3>
                                                </div>
                                                <ul class="divide-y divide-gray-200 dark:divide-gray-600">`;

                                    list.forEach(entry => {
                                        html += `
                                                    <li class="px-5 py-4 flex justify-between items-start hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                                        <div>
                                                            <p class="text-sm text-gray-600 dark:text-gray-400">Description</p>
                                                            <p class="text-base text-gray-900 dark:text-gray-100">${entry.description}</p>
                                                        </div>
                                                        <button
                                                            onclick="showSchedule(${entry.index})"
                                                            class="ml-4 inline-block px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition duration-200 shadow"
                                                        >
                                                            Test & Homeworks
                                                        </button>
                                                    </li>
                                            `;
                                    });

                                    html += `</div>`;
                                });

                                html += '</div>';
                                popupContent.innerHTML = html;

                            }
                        });


                    closePopup.addEventListener('click', () => {
                        popup.classList.add('hidden');
                    });

                    document.addEventListener('click', function (e) {
                        if (!e.target.closest('#popup-info > div') && !e.target.closest('.user-card') && !e.target.closest('#popup-schedule') && !e.target.closest('#lesson-details') && !e.target.closest('#lesson-details-overlay') && !e.target.closest('#sidebar') && !e.target.closest('#sidebar-overlay')) {
                            popup.classList.add('hidden');
                        }
                    });
                });

                function formatHourFromInt(num) {
                    const str = num.toString().padStart(4, '0');
                    return str.slice(0, 2) + ':' + str.slice(2);
                }


            })
        })
    </script>
</x-dashboard-layout>
