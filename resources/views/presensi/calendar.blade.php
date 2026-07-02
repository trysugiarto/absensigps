@extends('layouts.absensi')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>

    <div class="pageTitle">Kalender</div>

    <div class="right"></div>
</div>
@endsection

@section('content')

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">

<style>

    #calendar{
        background: #ffffff;
        border-radius:20px;
        padding:10px;
    }

    .fc-toolbar-title{
        font-size:22px !important;
        font-weight:bold;
        color:#1d4ed8;
    }

    .fc-button{
        background:#1d4ed8 !important;
        border:none !important;
        border-radius:10px !important;
        padding:5px 10px !important;
        box-shadow:none !important;
    }

    .fc-button:hover{
        background:#2563eb !important;
    }

    .fc-col-header-cell{
        background:#f8fafc;
        padding:10px 0 !important;
        font-weight:bold;
    }

    .fc-col-header-cell-cushion{
        color:#333 !important;
        text-decoration:none !important;
        font-weight:bold;
    }

    /* Minggu */
    .fc-day-sun .fc-daygrid-day-number,
    .fc-day-sun .fc-col-header-cell-cushion{
        color:red !important;
        font-weight:bold;
    }

    /* Jumat */
    .fc-day-fri .fc-daygrid-day-number,
    .fc-day-fri .fc-col-header-cell-cushion{
        color:green !important;
        font-weight:bold;
    }

    /* Hari ini */
    .fc-day-today{
        background:#e0f2fe !important;
    }

    .fc-day-today .fc-daygrid-day-number{
        background:#2563eb;
        color:white !important;
        width:35px;
        height:35px;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
        margin:auto;
        font-weight:bold;
    }

    /* Hover */
    .fc-daygrid-day:hover{
        background:#f5f5f5;
        transition:0.2s;
    }

    /* Libur nasional */
    .holiday{
        color:red !important;
        font-weight:bold !important;
    }

    .fc-scrollgrid{
        border-radius:15px;
        overflow:hidden;
    }

</style>

<div class="section mt-3">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <div id="calendar"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', async function() {

    let holidayDates = [];

    try {

        const response = await fetch(
            'https://tanggalmerah.upset.dev/api/holidays?year=' +
            new Date().getFullYear()
        );

        const result = await response.json();

        if(result.success){
            holidayDates = result.data.map(item => item.date);
        }

    } catch(error){
        console.log('Gagal mengambil data libur nasional');
    }

    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {

        initialView: 'dayGridMonth',
        locale: 'id',
        height: 'auto',

        headerToolbar:{
            left:'prev,next',
            center:'title',
            right:''
        },

        dayCellDidMount:function(info){

            const year  = info.date.getFullYear();
            const month = String(info.date.getMonth()+1).padStart(2,'0');
            const day   = String(info.date.getDate()).padStart(2,'0');

            const tanggal = `${year}-${month}-${day}`;

            // Libur Nasional
            if(holidayDates.includes(tanggal)){
                const number = info.el.querySelector('.fc-daygrid-day-number');

                if(number){
                    number.classList.add('holiday');
                }
            }
        }

    });

    calendar.render();

});
</script>

@endsection