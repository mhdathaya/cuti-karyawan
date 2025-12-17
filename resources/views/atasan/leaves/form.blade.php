@extends('layouts.app', ['title' => 'Input Cuti'])

@section('content')
<div class="welcome-banner">
    <div class="welcome-left">Selamat Datang, {{ auth()->user()->name }}</div>
    </div>

<div style="display:flex; justify-content:center; margin-top:16px;">
    <div class="card" style="width:min(720px, 96%); max-width:720px; background:#eee;">
        <div style="max-width:540px; margin:0 auto; background:#efefef;">
            <div style="background:#efefef;">
                <div style="margin:0 auto; max-width:520px; border:3px solid #2b6cb0; border-radius:6px; padding:18px 18px 12px; background:#f3f3f3;">
                    <div style="font-weight:600; margin-bottom:12px;">Input Cuti</div>

                    <form method="POST" action="{{ route('atasan.leaves.store') }}" id="form-leave">
                        @csrf
                        
                        @if ($errors->any())
                            <div style="background:#fee2e2; border:1px solid #fca5a5; color:#dc2626; padding:12px; border-radius:6px; margin-bottom:16px;">
                                <strong>Error:</strong>
                                <ul style="margin:8px 0 0 0; padding-left:20px;">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="row">
                            <label>Username</label>
                            <input class="line" type="text" value="{{ auth()->user()->username }}" readonly>
                        </div>
                        <div class="row">
                            <label>Nip</label>
                            <input class="line" type="text" value="{{ optional(auth()->user()->employee)->nip }}" readonly>
                        </div>
                        <div class="row">
                            <label>Nama</label>
                            <input class="line" type="text" value="{{ auth()->user()->name }}" readonly>
                        </div>
                        <div class="row">
                            <label>Jabatan</label>
                            <input class="line" type="text" value="{{ optional(auth()->user()->employee)->position }}" readonly>
                        </div>
                        <div class="row">
                            <label>Bagian</label>
                            <input class="line" type="text" value="{{ optional(auth()->user()->employee)->department }}" readonly>
                        </div>
                        <div class="row">
                            <label>Kuota Cuti Tahunan</label>
                            <input class="line" type="text" value="2 kali per tahun" readonly>
                        </div>
                        <div class="row">
                            <label>Sisa Cuti Tahun {{ now()->year }}</label>
                            <input class="line" type="text" value="{{ max(2 - (optional(auth()->user()->employee)->leaveRequests()->where('status','approved')->whereYear('start_date', now()->year)->count() ?? 0), 0) }} kali" readonly>
                        </div>
                        <div class="row">
                            <label>Keterangan</label>
                            <input class="line" type="text" name="reason" value="{{ old('reason') }}" placeholder=""> 
                        </div>

                        <div class="row">
                            <label>Tanggal Cuti</label>
                            <div class="date-wrap">
                                <input class="date" type="text" name="start_date" id="start_date" value="{{ old('start_date') }}" placeholder="hh/bb/tttt" readonly required>
                                <button class="cal" type="button" onclick="openCalendar('start_date')">📅</button>
                            </div>
                        </div>
                        <div class="row">
                            <label>Tanggal Masuk</label>
                            <div class="date-wrap">
                                <input class="date" type="text" name="end_date" id="end_date" value="{{ old('end_date') }}" placeholder="hh/bb/tttt" readonly required>
                                <button class="cal" type="button" onclick="openCalendar('end_date')">📅</button>
                            </div>
                        </div>

                        <div style="margin-top:12px; display:flex; gap:8px;">
                            <button class="btn-primary" type="submit">Simpan data</button>
                            <a class="btn-secondary" href="{{ route('atasan.dashboard') }}">Tutup</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Calendar Widget -->
<div id="calendar-widget" class="calendar-widget" style="display: none;">
    <div class="calendar-header">
        <div class="month-year">
            <span id="calendar-month-year">November 2018</span>
            <span class="dropdown-arrow">▼</span>
        </div>
        <div class="nav-buttons">
            <button type="button" onclick="changeMonth(-1)">‹</button>
            <button type="button" onclick="goToToday()">•</button>
            <button type="button" onclick="changeMonth(1)">›</button>
        </div>
    </div>
    <div class="calendar-days">
        <div class="day-header">Sen</div>
        <div class="day-header">Sel</div>
        <div class="day-header">Rab</div>
        <div class="day-header">Kam</div>
        <div class="day-header">Jum</div>
        <div class="day-header">Sab</div>
        <div class="day-header">Mgg</div>
    </div>
    <div id="calendar-dates" class="calendar-dates"></div>
</div>

<style>
    .row { display:grid; grid-template-columns: 140px minmax(0, 1fr); align-items:center; gap:12px; margin:8px 0; }
    .row.two { grid-template-columns: 1fr 1fr; gap:12px; }
    .row.two > div { display:grid; grid-template-columns: 140px minmax(0, 1fr); align-items:center; gap:12px; min-width:0; }
    .line {
        border:none; border-bottom:1px solid #cbd5e1; background:transparent; padding:6px 4px; width:100%;
    }
    .line[readonly] { color:#111827; }
    .date-wrap { display:flex; align-items:center; gap:6px; width:100%; }
    .date { border:1px solid #cbd5e1; border-radius:4px; padding:6px 8px; background:#fff; flex:1; min-width:130px; }
    .cal { border:1px solid #cbd5e1; background:#e5e7eb; padding:6px 10px; border-radius:4px; cursor:pointer; }

    /* Custom Calendar Widget Styles */
    .calendar-widget {
        position: fixed;
        background: white;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        z-index: 1000;
        padding: 10px;
        min-width: 250px;
    }
    
    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    
    .month-year {
        display: flex;
        align-items: center;
        gap: 5px;
        font-weight: bold;
    }
    
    .dropdown-arrow {
        font-size: 10px;
        color: #666;
    }
    
    .nav-buttons {
        display: flex;
        gap: 5px;
    }
    
    .nav-buttons button {
        background: #f0f0f0;
        border: 1px solid #ccc;
        border-radius: 3px;
        padding: 4px 8px;
        cursor: pointer;
        font-size: 14px;
    }
    
    .nav-buttons button:hover {
        background: #e0e0e0;
    }
    
    .calendar-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 1px;
        margin-bottom: 5px;
    }
    
    .day-header {
        text-align: center;
        font-size: 12px;
        font-weight: bold;
        padding: 5px;
        color: #666;
    }
    
    .calendar-dates {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 1px;
    }
    
    .calendar-date {
        padding: 8px;
        text-align: center;
        cursor: pointer;
        border-radius: 3px;
        font-size: 14px;
    }
    
    .calendar-date:hover {
        background: #f0f0f0;
    }
    
    .calendar-date.selected {
        background: #e0e0e0;
        border: 1px solid #999;
    }
    
    .calendar-date.other-month {
        color: #ccc;
    }
    
    .calendar-date.today {
        font-weight: bold;
    }

    /* Responsive */
    @media (max-width: 980px) {
        .row { grid-template-columns: 1fr; }
        .row > label { margin-bottom:4px; }
        .row.two { grid-template-columns: 1fr; }
        .row.two > div { grid-template-columns: 1fr; }
    }
</style>

<script>
    (function(){
        let currentDate = new Date();
        let currentMonth = currentDate.getMonth();
        let currentYear = currentDate.getFullYear();
        let selectedDate = null;
        let activeInput = null;
        
        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        const dayNames = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Mgg'];
        
        function formatDate(date) {
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            return `${day}/${month}/${year}`;
        }
        
        function updateCalendar() {
            const monthYearElement = document.getElementById('calendar-month-year');
            monthYearElement.textContent = `${monthNames[currentMonth]} ${currentYear}`;
            
            const datesContainer = document.getElementById('calendar-dates');
            datesContainer.innerHTML = '';
            
            const firstDay = new Date(currentYear, currentMonth, 1);
            const lastDay = new Date(currentYear, currentMonth + 1, 0);
            const startDate = new Date(firstDay);
            startDate.setDate(startDate.getDate() - firstDay.getDay());
            
            const today = new Date();
            
            for (let i = 0; i < 42; i++) {
                const date = new Date(startDate);
                date.setDate(startDate.getDate() + i);
                
                const dateElement = document.createElement('div');
                dateElement.className = 'calendar-date';
                dateElement.textContent = date.getDate();
                
                if (date.getMonth() !== currentMonth) {
                    dateElement.classList.add('other-month');
                }
                
                if (date.toDateString() === today.toDateString()) {
                    dateElement.classList.add('today');
                }
                
                if (selectedDate && date.toDateString() === selectedDate.toDateString()) {
                    dateElement.classList.add('selected');
                }
                
                dateElement.addEventListener('click', () => selectDate(date));
                datesContainer.appendChild(dateElement);
            }
        }
        
        function selectDate(date) {
            selectedDate = date;
            if (activeInput) {
                activeInput.value = formatDate(date);
                syncMin();
            }
            hideCalendar();
        }
        
        function syncMin() {
            const startInput = document.getElementById('start_date');
            const endInput = document.getElementById('end_date');
            
            if (startInput.value && endInput.value) {
                const startDate = new Date(startInput.value.split('/').reverse().join('-'));
                const endDate = new Date(endInput.value.split('/').reverse().join('-'));
                
                if (endDate < startDate) {
                    endInput.value = startInput.value;
                }
            }
        }
        
        function showCalendar(inputId) {
            activeInput = document.getElementById(inputId);
            const calendar = document.getElementById('calendar-widget');
            const inputRect = activeInput.getBoundingClientRect();
            
            calendar.style.display = 'block';
            // Position using viewport coordinates (fixed)
            const left = Math.min(inputRect.left, window.innerWidth - calendar.offsetWidth - 8);
            const top = Math.min(inputRect.bottom + 5, window.innerHeight - calendar.offsetHeight - 8);
            calendar.style.left = Math.max(8, left) + 'px';
            calendar.style.top = Math.max(8, top) + 'px';
            
            updateCalendar();
        }
        
        function hideCalendar() {
            document.getElementById('calendar-widget').style.display = 'none';
            activeInput = null;
        }
        
        function changeMonth(direction) {
            currentMonth += direction;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            } else if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            updateCalendar();
        }
        
        function goToToday() {
            const today = new Date();
            currentMonth = today.getMonth();
            currentYear = today.getFullYear();
            updateCalendar();
        }
        
        // Global functions
        window.openCalendar = showCalendar;
        window.changeMonth = changeMonth;
        window.goToToday = goToToday;
        
        // Hide calendar when clicking outside
        document.addEventListener('click', function(e) {
            const calendar = document.getElementById('calendar-widget');
            const dateInputs = document.querySelectorAll('.date');
            const calButtons = document.querySelectorAll('.cal');
            
            if (!calendar.contains(e.target) && 
                !Array.from(dateInputs).includes(e.target) && 
                !Array.from(calButtons).includes(e.target)) {
                hideCalendar();
            }
        });
        
        // Initialize
        updateCalendar();
    })();
</script>
@endsection

