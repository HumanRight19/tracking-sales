// untuk calendar supervisor

import { Calendar } from "@fullcalendar/core";

import dayGridPlugin from "@fullcalendar/daygrid";
import timeGridPlugin from "@fullcalendar/timegrid";
import interactionPlugin from "@fullcalendar/interaction";

document.addEventListener("DOMContentLoaded", () => {
    const calendarEl = document.getElementById("supervisor-rkh-calendar");

    if (!calendarEl) {
        return;
    }

    const calendar = new Calendar(calendarEl, {
        plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],

        initialView: "dayGridMonth",

        height: "auto",

        headerToolbar: {
            left: "prev,next today",

            center: "title",

            right: "dayGridMonth,timeGridWeek",
        },

        events: [
            {
                title: "Aldo - PT Maju Jaya",
                start: "2026-05-13",
                color: "#3b82f6",
            },

            {
                title: "Rina - Follow Up",
                start: "2026-05-14",
                color: "#10b981",
            },

            {
                title: "Budi - Overdue",
                start: "2026-05-15",
                color: "#ef4444",
            },

            {
                title: "Sinta - Pipeline",
                start: "2026-05-16",
                color: "#f59e0b",
            },
        ],

        eventClick(info) {
            alert(info.event.title);
        },
    });

    calendar.render();
});
