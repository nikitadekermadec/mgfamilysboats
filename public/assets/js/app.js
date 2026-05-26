function frontT(key, replacements) {
    const source = window.MG_FRONT_I18N && window.MG_FRONT_I18N.translations
        ? window.MG_FRONT_I18N.translations
        : {};
    let text = source[key] || key;

    Object.keys(replacements || {}).forEach(function (name) {
        text = String(text).replaceAll(":" + name, String(replacements[name]));
    });

    return String(text);
}

function frontPeople(count) {
    return Number(count) > 1 ? frontT("persons") : frontT("person");
}

document.addEventListener("DOMContentLoaded", function () {
    const header = document.querySelector("[data-site-header]");
    const yearNode = document.querySelector("[data-current-year]");
    const reservationPicker = document.querySelector("[data-reservation-picker]");

    if (yearNode) {
        yearNode.textContent = new Date().getFullYear();
    }

    if (header) {
        const syncHeaderState = function () {
            header.classList.toggle("site-header-scrolled", window.scrollY > 18);
        };

        syncHeaderState();
        window.addEventListener("scroll", syncHeaderState, { passive: true });
    }

    if (!reservationPicker) {
        return;
    }

    const dataNode = document.getElementById("reservation-calendar-data");

    if (!dataNode) {
        return;
    }

    const config = JSON.parse(dataNode.textContent);
    if (config.translations) {
        window.MG_FRONT_I18N = window.MG_FRONT_I18N || {};
        window.MG_FRONT_I18N.translations = Object.assign({}, window.MG_FRONT_I18N.translations || {}, config.translations);
    }
    const locale = config.locale || "fr-FR";
    const datesEndpoint = config.datesEndpoint || "/reservation/availability-dates";
    const boatsEndpoint = config.boatsEndpoint || "/reservation/available-boats";
    const displayHours = config.displayHours || "09h30 - 16h00";
    const displayStartTime = config.displayStartTime || "09:30";
    const displayEndTime = config.displayEndTime || "16:00";
    const monthFormatter = new Intl.DateTimeFormat(locale, { month: "long", year: "numeric" });
    const dayFormatter = new Intl.DateTimeFormat(locale, { weekday: "long", day: "numeric", month: "long" });

    const boatInput = document.getElementById("boat_id");
    const participantsInput = document.getElementById("participants_count");
    const participantsHelpNode = document.querySelector("[data-participants-help]");
    const gridNode = reservationPicker.querySelector("[data-calendar-grid]");
    const monthNode = reservationPicker.querySelector("[data-calendar-month]");
    const slotsTitleNode = reservationPicker.querySelector("[data-slots-title]");
    const slotsSummaryNode = reservationPicker.querySelector("[data-slots-summary]");
    const boatsListNode = reservationPicker.querySelector("[data-boats-list]");
    const selectionLabelNode = reservationPicker.querySelector("[data-selection-label]");
    const selectionDetailNode = reservationPicker.querySelector("[data-selection-detail]");
    const submitButton = document.querySelector("[data-reservation-submit]");
    const prevButton = reservationPicker.querySelector("[data-calendar-prev]");
    const nextButton = reservationPicker.querySelector("[data-calendar-next]");

    const slotDateInput = document.getElementById("slot_date");
    const availabilityInput = document.getElementById("availability_id");
    const startTimeInput = document.getElementById("start_time");
    const endTimeInput = document.getElementById("end_time");

    const selectedDateFromMarkup = reservationPicker.dataset.selectedDate || "";
    const selectedBoatIdFromMarkup = reservationPicker.dataset.selectedBoatId || "";
    const selectedSlotIdFromMarkup = reservationPicker.dataset.selectedSlotId || "";
    const initialDateFromMarkup = reservationPicker.dataset.initialDate || selectedDateFromMarkup;
    const initialBoatIdFromMarkup = reservationPicker.dataset.initialBoatId || selectedBoatIdFromMarkup;
    const hasInitialDatePrefill = Boolean(initialDateFromMarkup);
    const hasInitialPrefill = Boolean(initialDateFromMarkup && initialBoatIdFromMarkup);

    const state = {
        monthDate: toMonthDate(config.monthStart || config.today),
        today: config.today || toIsoDate(new Date()),
        selectedDate: selectedDateFromMarkup,
        selectedBoatId: selectedBoatIdFromMarkup,
        requestedBoatId: hasInitialPrefill ? initialBoatIdFromMarkup : "",
        selectedAvailabilityId: selectedSlotIdFromMarkup,
        selectedBoatCapacity: 0,
        calendarDays: {},
        availableBoats: [],
        isLoadingDates: false,
        isLoadingBoats: false,
        errorMessage: "",
        boatsErrorMessage: "",
        prefillStatus: hasInitialPrefill ? "loading" : "",
        prefillMessage: hasInitialPrefill ? frontT("preparing") : "",
        shouldCelebratePrefill: hasInitialDatePrefill,
        hasScrolledToPrefill: false,
    };

    function toMonthDate(isoDate) {
        const [year, month] = isoDate.split("-").map(Number);
        return new Date(year, month - 1, 1);
    }

    function toIsoDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, "0");
        const day = String(date.getDate()).padStart(2, "0");
        return year + "-" + month + "-" + day;
    }

    function formatMonth(date) {
        const label = monthFormatter.format(date);
        return label.charAt(0).toUpperCase() + label.slice(1);
    }

    function formatDayLabel(isoDate) {
        const [year, month, day] = isoDate.split("-").map(Number);
        const label = dayFormatter.format(new Date(year, month - 1, day));
        return label.charAt(0).toUpperCase() + label.slice(1);
    }

    function compareIso(a, b) {
        return a.localeCompare(b);
    }

    function getMonthKey(date) {
        return date.getFullYear() + "-" + String(date.getMonth() + 1).padStart(2, "0");
    }

    function getDayData(isoDate) {
        return state.calendarDays[isoDate] || null;
    }

    function getDayStatus(isoDate) {
        if (compareIso(isoDate, state.today) < 0) {
            return "past";
        }

        const dayData = getDayData(isoDate);
        return dayData ? dayData.status || "unavailable" : "unavailable";
    }

    function getDayMeta(isoDate) {
        const dayData = getDayData(isoDate);
        const status = getDayStatus(isoDate);
        const availableCount = dayData ? Number(dayData.available_boats_count || 0) : 0;

        if (status === "past") {
            return { state: frontT("past"), note: frontT("not_bookable_date"), count: "" };
        }

        if (status === "unavailable") {
            return {
                state: frontT("unavailable"),
                note: frontT("no_boat_free"),
                count: "",
            };
        }

        return {
            state: frontT("available"),
            note: availableCount + " " + frontT(availableCount > 1 ? "boat_free_many" : "boat_free_one"),
            count: String(availableCount),
        };
    }

    function canSelectDay(isoDate) {
        return getDayStatus(isoDate) === "available";
    }

    function clearSelection() {
        state.selectedBoatId = "";
        state.selectedAvailabilityId = "";
        state.selectedBoatCapacity = 0;
        state.availableBoats = [];
        if (boatInput) {
            boatInput.value = "";
        }
        slotDateInput.value = "";
        availabilityInput.value = "";
        startTimeInput.value = displayStartTime;
        endTimeInput.value = displayEndTime;
        syncParticipantsCapacity();
    }

    function clearRequestedPrefill() {
        state.requestedBoatId = "";
        state.prefillStatus = "";
        state.prefillMessage = "";
    }

    function syncSubmitState() {
        const participantCount = participantsInput ? Number(participantsInput.value || 0) : 0;
        const participantReady = state.selectedBoatCapacity > 0
            && participantCount >= 1
            && participantCount <= state.selectedBoatCapacity;
        const isReady = Boolean(
            slotDateInput.value
            && boatInput.value
            && availabilityInput.value
            && startTimeInput.value
            && endTimeInput.value
            && participantReady
        );
        submitButton.disabled = !isReady;
    }

    function syncParticipantsCapacity() {
        if (!participantsInput) {
            return;
        }

        if (state.selectedBoatCapacity > 0) {
            participantsInput.max = String(state.selectedBoatCapacity);

            if (Number(participantsInput.value || 0) > state.selectedBoatCapacity) {
                participantsInput.value = String(state.selectedBoatCapacity);
            }

            if (Number(participantsInput.value || 0) < 1) {
                participantsInput.value = "1";
            }

            if (participantsHelpNode) {
                participantsHelpNode.textContent = frontT("capacity_selected", {
                    capacity: state.selectedBoatCapacity,
                    people: frontPeople(state.selectedBoatCapacity),
                });
            }
        } else {
            participantsInput.removeAttribute("max");

            if (participantsHelpNode) {
                participantsHelpNode.textContent = frontT("choose_boat_capacity");
            }
        }
    }

    function renderCalendar() {
        monthNode.textContent = formatMonth(state.monthDate);
        gridNode.innerHTML = "";

        const monthYear = state.monthDate.getFullYear();
        const monthIndex = state.monthDate.getMonth();
        const firstDay = new Date(monthYear, monthIndex, 1);
        const daysInMonth = new Date(monthYear, monthIndex + 1, 0).getDate();
        const startOffset = (firstDay.getDay() + 6) % 7;
        const totalCells = Math.ceil((startOffset + daysInMonth) / 7) * 7;

        for (let cellIndex = 0; cellIndex < totalCells; cellIndex += 1) {
            const dayNumber = cellIndex - startOffset + 1;
            const cellDate = new Date(monthYear, monthIndex, dayNumber);
            const isoDate = toIsoDate(cellDate);
            const inCurrentMonth = cellDate.getMonth() === monthIndex;
            const status = getDayStatus(isoDate);
            const meta = getDayMeta(isoDate);
            const isSelected = state.selectedDate === isoDate;

            const button = document.createElement("button");
            button.type = "button";
            button.className = [
                "reservation-calendar__day",
                "is-" + status,
                inCurrentMonth ? "" : "is-outside-month",
                isSelected ? "is-selected" : "",
                isSelected && state.shouldCelebratePrefill ? "is-prefill-celebrating" : "",
            ].join(" ").trim();
            button.disabled = state.isLoadingDates || !inCurrentMonth || !canSelectDay(isoDate);
            button.dataset.date = isoDate;
            button.setAttribute("aria-pressed", isSelected ? "true" : "false");
            button.setAttribute("aria-label", formatDayLabel(isoDate) + " - " + meta.state);

            button.innerHTML =
                '<span class="reservation-calendar__day-top">' +
                    '<span class="reservation-calendar__day-number">' + String(cellDate.getDate()) + "</span>" +
                    '<span class="reservation-calendar__day-pill">' + (meta.count || "•") + "</span>" +
                "</span>" +
                '<span class="reservation-calendar__day-meta">' +
                    '<span class="reservation-calendar__day-state">' + meta.state + "</span>" +
                    '<span class="reservation-calendar__day-note">' + meta.note + "</span>" +
                "</span>" +
                (isSelected && state.shouldCelebratePrefill
                    ? '<span class="reservation-calendar__bubbles" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span></span>'
                    : "");

            gridNode.appendChild(button);
        }
    }

    function revealPrefilledDate() {
        if (!state.shouldCelebratePrefill || state.hasScrolledToPrefill || !state.selectedDate) {
            return;
        }

        const selectedDay = Array.from(gridNode.querySelectorAll(".reservation-calendar__day")).find(function (day) {
            return day.dataset.date === state.selectedDate;
        });

        if (!selectedDay) {
            return;
        }

        state.hasScrolledToPrefill = true;
        selectedDay.scrollIntoView({ behavior: "smooth", block: "center", inline: "nearest" });

        window.setTimeout(function () {
            selectedDay.focus({ preventScroll: true });
        }, 650);

        window.setTimeout(function () {
            state.shouldCelebratePrefill = false;
            renderCalendar();
        }, 2600);
    }

    function renderBoats() {
        if (state.isLoadingDates) {
            slotsTitleNode.textContent = frontT("loading_title");
            slotsSummaryNode.textContent = state.prefillMessage || frontT("loading_dates");
            boatsListNode.innerHTML = '<div class="reservation-slot-empty">' + escapeHtml(state.prefillMessage || frontT("loading_days")) + "</div>";
            selectionLabelNode.textContent = frontT("loading");
            selectionDetailNode.textContent = state.prefillMessage || frontT("calendar_sync");
            syncSubmitState();
            return;
        }

        if (state.errorMessage) {
            slotsTitleNode.textContent = frontT("days_unavailable");
            slotsSummaryNode.textContent = frontT("display_days_error");
            boatsListNode.innerHTML = '<div class="reservation-slot-empty">' + escapeHtml(state.errorMessage) + "</div>";
            selectionLabelNode.textContent = frontT("no_day_selected");
            selectionDetailNode.textContent = frontT("try_again");
            clearSelection();
            syncSubmitState();
            return;
        }

        if (!state.selectedDate) {
            slotsTitleNode.textContent = frontT("choose_date");
            slotsSummaryNode.textContent = frontT("choose_date_summary", { hours: displayHours });
            boatsListNode.innerHTML = '<div class="reservation-slot-empty">' + escapeHtml(frontT("boats_after_date")) + "</div>";
            selectionLabelNode.textContent = frontT("no_day_selected");
            selectionDetailNode.textContent = frontT("submit_enabled");
            syncSubmitState();
            return;
        }

        const dayData = getDayData(state.selectedDate);
        const status = getDayStatus(state.selectedDate);
        slotsTitleNode.textContent = formatDayLabel(state.selectedDate);

        if (status !== "available") {
            if (status === "unavailable") {
                slotsSummaryNode.textContent = frontT("no_boat_that_day");
            } else {
                slotsSummaryNode.textContent = frontT("day_not_bookable");
            }

            boatsListNode.innerHTML = '<div class="reservation-slot-empty">' + escapeHtml(frontT("choose_other_date")) + "</div>";
            selectionLabelNode.textContent = frontT("no_day_selected");
            selectionDetailNode.textContent = frontT("select_other_day");
            clearSelection();
            syncSubmitState();
            return;
        }

        if (state.isLoadingBoats) {
            slotsSummaryNode.textContent = state.prefillMessage || frontT("loading_boats_date");
            boatsListNode.innerHTML = '<div class="reservation-slot-empty">' + escapeHtml(state.prefillMessage || frontT("loading_boats")) + "</div>";
            selectionLabelNode.textContent = formatDayLabel(state.selectedDate);
            selectionDetailNode.textContent = frontT("full_day_fixed", { hours: displayHours });
            syncSubmitState();
            return;
        }

        if (state.boatsErrorMessage) {
            slotsSummaryNode.textContent = frontT("display_boats_error");
            boatsListNode.innerHTML = '<div class="reservation-slot-empty">' + escapeHtml(state.boatsErrorMessage) + "</div>";
            syncSubmitState();
            return;
        }

        slotsSummaryNode.textContent = state.prefillStatus === "success"
            ? frontT("prefill_success")
            : frontT("boats_available_for_hours", { hours: displayHours });
        boatsListNode.innerHTML = "";

        if (state.availableBoats.length === 0) {
            boatsListNode.innerHTML = '<div class="reservation-slot-empty">' + escapeHtml(frontT("no_boat_for_date")) + "</div>";
            selectionLabelNode.textContent = formatDayLabel(state.selectedDate);
            selectionDetailNode.textContent = frontT("choose_other_date");
            syncSubmitState();
            return;
        }

        state.availableBoats.forEach(function (boat) {
            const isSelected = String(boat.id) === String(state.selectedBoatId);
            const button = document.createElement("button");
            button.type = "button";
            button.className = [
                "reservation-slot",
                "reservation-boat-option",
                "is-available",
                isSelected ? "is-selected" : "",
            ].join(" ").trim();
            button.dataset.boatId = String(boat.id);
            button.dataset.availabilityId = String(boat.availability_id);
            button.dataset.capacity = String(boat.capacity);
            button.dataset.slotStart = boat.display_start_time || displayStartTime;
            button.dataset.slotEnd = boat.display_end_time || displayEndTime;
            button.setAttribute("role", "option");
            button.setAttribute("aria-selected", isSelected ? "true" : "false");

            button.innerHTML =
                '<span class="reservation-boat-option__media">' +
                    '<img src="' + escapeHtml(boat.image && boat.image.src ? boat.image.src : "") + '" alt="' + escapeHtml(boat.image && boat.image.alt ? boat.image.alt : boat.name) + '">' +
                "</span>" +
                '<span class="reservation-boat-option__body">' +
                    '<span class="reservation-slot__time">' + escapeHtml(boat.name) + "</span>" +
                    '<span class="reservation-slot__meta">' +
                        '<span class="reservation-slot__status">' + escapeHtml(frontT("available")) + "</span>" +
                        '<span class="reservation-slot__capacity">' + Number(boat.capacity) + " " + escapeHtml(frontT("people_short")) + " · " + escapeHtml(boat.display_hours || displayHours) + "</span>" +
                    "</span>" +
                    (boat.short_description ? '<span class="reservation-boat-option__description">' + escapeHtml(boat.short_description) + "</span>" : "") +
                "</span>";

            boatsListNode.appendChild(button);

            if (isSelected) {
                applyBoatSelection(boat);
            }
        });

        if (!availabilityInput.value) {
            selectionLabelNode.textContent = formatDayLabel(state.selectedDate);
            selectionDetailNode.textContent = state.prefillStatus === "unavailable"
                ? state.prefillMessage
                : frontT("select_boat_for_date");
        }

        syncSubmitState();
    }

    function selectDate(isoDate) {
        if (getDayStatus(isoDate) !== "available") {
            return;
        }

        state.selectedDate = isoDate;
        clearRequestedPrefill();
        clearSelection();
        slotDateInput.value = isoDate;
        renderCalendar();
        renderBoats();
        loadBoatsForDate();
    }

    function selectBoat(button) {
        const boat = state.availableBoats.find(function (candidate) {
            return String(candidate.id) === String(button.dataset.boatId)
                && String(candidate.availability_id) === String(button.dataset.availabilityId);
        });

        if (!boat) {
            return;
        }

        applyBoatSelection(boat);
        renderBoats();
    }

    function applyBoatSelection(boat) {
        state.selectedBoatId = String(boat.id);
        state.selectedAvailabilityId = String(boat.availability_id);
        state.selectedBoatCapacity = Number(boat.capacity || 0);
        boatInput.value = state.selectedBoatId;
        availabilityInput.value = state.selectedAvailabilityId;
        slotDateInput.value = state.selectedDate;
        startTimeInput.value = boat.display_start_time || displayStartTime;
        endTimeInput.value = boat.display_end_time || displayEndTime;
        syncParticipantsCapacity();
        selectionLabelNode.textContent = formatDayLabel(state.selectedDate) + " · " + boat.name;
        selectionDetailNode.textContent = frontT("capacity_detail", {
            hours: boat.display_hours || displayHours,
            capacity: boat.capacity,
            people: frontPeople(boat.capacity),
        });
        syncSubmitState();
    }

    async function loadAvailabilityDates() {
        state.errorMessage = "";
        state.calendarDays = {};
        state.isLoadingDates = true;
        renderCalendar();
        renderBoats();

        try {
            const search = new URLSearchParams({
                month: getMonthKey(state.monthDate),
            });
            const response = await fetch(datesEndpoint + "?" + search.toString(), {
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json",
                },
            });
            const payload = await response.json();

            if (!response.ok) {
                throw new Error(payload.message || frontT("load_impossible"));
            }

            state.today = payload.today || state.today;
            state.calendarDays = payload.days || {};

            if (state.selectedDate && !state.selectedDate.startsWith(payload.month + "-")) {
                state.selectedDate = "";
                clearRequestedPrefill();
                clearSelection();
            }

            if (state.selectedDate && getDayStatus(state.selectedDate) !== "available") {
                state.selectedDate = "";
                clearRequestedPrefill();
                clearSelection();
            }
        } catch (error) {
            state.selectedDate = "";
            clearRequestedPrefill();
            clearSelection();
            state.errorMessage = error instanceof Error ? error.message : frontT("load_impossible");
        } finally {
            state.isLoadingDates = false;
            renderCalendar();
            renderBoats();
            revealPrefilledDate();

            if (state.selectedDate) {
                loadBoatsForDate();
            }
        }
    }

    async function loadBoatsForDate() {
        if (!state.selectedDate) {
            return;
        }

        state.boatsErrorMessage = "";
        state.availableBoats = [];
        state.isLoadingBoats = true;
        renderBoats();

        try {
            const search = new URLSearchParams({
                date: state.selectedDate,
            });
            const response = await fetch(boatsEndpoint + "?" + search.toString(), {
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json",
                },
            });
            const payload = await response.json();

            if (!response.ok) {
                throw new Error(payload.message || frontT("load_impossible"));
            }

            state.availableBoats = payload.boats || [];

            const targetBoatId = state.requestedBoatId || state.selectedBoatId;
            const selectedBoat = state.availableBoats.find(function (boat) {
                return String(boat.id) === String(targetBoatId);
            });

            if (selectedBoat) {
                applyBoatSelection(selectedBoat);
                if (state.requestedBoatId) {
                    state.prefillStatus = "success";
                    state.prefillMessage = frontT("prefill_success");
                    state.requestedBoatId = "";
                }
            } else if (state.availableBoats.length === 1) {
                applyBoatSelection(state.availableBoats[0]);
                state.prefillStatus = "success";
                state.prefillMessage = frontT("auto_selected");
            } else {
                state.selectedBoatId = "";
                state.selectedAvailabilityId = "";
                state.selectedBoatCapacity = 0;
                boatInput.value = "";
                availabilityInput.value = "";
                syncParticipantsCapacity();

                if (state.requestedBoatId) {
                    state.prefillStatus = "unavailable";
                    state.prefillMessage = frontT("boat_unavailable_prefill");
                    state.requestedBoatId = "";
                }
            }
        } catch (error) {
            state.selectedBoatId = "";
            state.selectedAvailabilityId = "";
            state.selectedBoatCapacity = 0;
            boatInput.value = "";
            availabilityInput.value = "";
            state.requestedBoatId = "";
            state.prefillStatus = "";
            state.prefillMessage = "";
            state.boatsErrorMessage = error instanceof Error ? error.message : frontT("load_impossible");
            syncParticipantsCapacity();
        } finally {
            state.isLoadingBoats = false;
            renderBoats();
        }
    }

    function escapeHtml(value) {
        return String(value || "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    gridNode.addEventListener("click", function (event) {
        const target = event.target.closest(".reservation-calendar__day");

        if (!target || target.disabled) {
            return;
        }

        selectDate(target.dataset.date);
    });

    boatsListNode.addEventListener("click", function (event) {
        const target = event.target.closest(".reservation-boat-option");

        if (!target || target.disabled) {
            return;
        }

        selectBoat(target);
    });

    prevButton.addEventListener("click", function () {
        state.monthDate = new Date(state.monthDate.getFullYear(), state.monthDate.getMonth() - 1, 1);
        loadAvailabilityDates();
    });

    nextButton.addEventListener("click", function () {
        state.monthDate = new Date(state.monthDate.getFullYear(), state.monthDate.getMonth() + 1, 1);
        loadAvailabilityDates();
    });

    if (participantsInput) {
        participantsInput.addEventListener("input", syncSubmitState);
    }

    if (state.selectedDate) {
        slotDateInput.value = state.selectedDate;
    }

    renderCalendar();
    renderBoats();
    loadAvailabilityDates();
});

runWhenReady(initBoatAvailabilityCalendars);
runWhenReady(initHomeAvailabilityCalendars);
runWhenReady(initAdminAvailabilityCalendars);
runWhenReady(initAdminReservationsPage);
runWhenReady(initAdminClientsPage);

function runWhenReady(callback) {
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", callback);
        return;
    }

    callback();
}

function initBoatAvailabilityCalendars() {
    const calendars = document.querySelectorAll("[data-boat-availability-calendar]");

    calendars.forEach(function (calendar) {
        const boatId = calendar.dataset.boatId || "";
        const endpoint = calendar.dataset.endpoint || "/reservation/availabilities";
        const reservationUrl = calendar.dataset.reservationUrl || "/reservation";
        const locale = calendar.dataset.locale || "fr-FR";
        const gridNode = calendar.querySelector("[data-boat-calendar-grid]");
        const monthNode = calendar.querySelector("[data-boat-calendar-month]");
        const messageNode = calendar.querySelector("[data-boat-calendar-message]");
        const prevButton = calendar.querySelector("[data-boat-calendar-prev]");
        const nextButton = calendar.querySelector("[data-boat-calendar-next]");
        const monthFormatter = new Intl.DateTimeFormat(locale, { month: "long", year: "numeric" });
        const dayFormatter = new Intl.DateTimeFormat(locale, { weekday: "long", day: "numeric", month: "long" });
        const state = {
            monthDate: toMonthDate(calendar.dataset.monthStart || toIsoDate(new Date())),
            today: toIsoDate(new Date()),
            days: {},
            isLoading: false,
            errorMessage: "",
        };

        if (!boatId || !gridNode || !monthNode || !messageNode || !prevButton || !nextButton) {
            return;
        }

        function toMonthDate(isoDate) {
            const [year, month] = isoDate.split("-").map(Number);
            return new Date(year, month - 1, 1);
        }

        function toIsoDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, "0");
            const day = String(date.getDate()).padStart(2, "0");

            return year + "-" + month + "-" + day;
        }

        function getMonthKey(date) {
            return date.getFullYear() + "-" + String(date.getMonth() + 1).padStart(2, "0");
        }

        function formatMonth(date) {
            const label = monthFormatter.format(date);
            return label.charAt(0).toUpperCase() + label.slice(1);
        }

        function formatDayLabel(isoDate) {
            const [year, month, day] = isoDate.split("-").map(Number);
            const label = dayFormatter.format(new Date(year, month - 1, day));
            return label.charAt(0).toUpperCase() + label.slice(1);
        }

        function getDayStatus(isoDate) {
            if (isoDate < state.today) {
                return "past";
            }

            const day = state.days[isoDate] || null;
            return day ? day.status || "unavailable" : "unavailable";
        }

        function getDayMeta(status) {
            if (status === "available") {
                return { state: frontT("available"), note: frontT("choose_this_date"), pill: "OK" };
            }

            if (status === "full") {
                return { state: frontT("reserved"), note: frontT("unavailable"), pill: "•" };
            }

            if (status === "past") {
                return { state: frontT("past"), note: frontT("not_bookable_date"), pill: "•" };
            }

            return { state: frontT("unavailable"), note: frontT("not_clickable"), pill: "•" };
        }

        function render() {
            monthNode.textContent = formatMonth(state.monthDate);
            gridNode.innerHTML = "";
            messageNode.style.display = "none";
            messageNode.textContent = "";

            const monthYear = state.monthDate.getFullYear();
            const monthIndex = state.monthDate.getMonth();
            const firstDay = new Date(monthYear, monthIndex, 1);
            const daysInMonth = new Date(monthYear, monthIndex + 1, 0).getDate();
            const startOffset = (firstDay.getDay() + 6) % 7;
            const totalCells = Math.ceil((startOffset + daysInMonth) / 7) * 7;
            let availableDaysCount = 0;
            let publishedDaysCount = 0;

            for (let cellIndex = 0; cellIndex < totalCells; cellIndex += 1) {
                const dayNumber = cellIndex - startOffset + 1;
                const cellDate = new Date(monthYear, monthIndex, dayNumber);
                const isoDate = toIsoDate(cellDate);
                const inCurrentMonth = cellDate.getMonth() === monthIndex;
                const status = getDayStatus(isoDate);
                const meta = getDayMeta(status);
                const canSelect = !state.isLoading && inCurrentMonth && status === "available";

                if (inCurrentMonth && status === "available") {
                    availableDaysCount += 1;
                }

                if (inCurrentMonth && state.days[isoDate]) {
                    publishedDaysCount += 1;
                }

                const button = document.createElement("button");
                button.type = "button";
                button.className = [
                    "reservation-calendar__day",
                    "is-" + status,
                    inCurrentMonth ? "" : "is-outside-month",
                ].join(" ").trim();
                button.disabled = !canSelect;
                button.dataset.date = isoDate;
                button.setAttribute("aria-label", formatDayLabel(isoDate) + " - " + meta.state);

                button.innerHTML =
                    '<span class="reservation-calendar__day-top">' +
                        '<span class="reservation-calendar__day-number">' + String(cellDate.getDate()) + "</span>" +
                        '<span class="reservation-calendar__day-pill">' + meta.pill + "</span>" +
                    "</span>" +
                    '<span class="reservation-calendar__day-meta">' +
                        '<span class="reservation-calendar__day-state">' + meta.state + "</span>" +
                        '<span class="reservation-calendar__day-note">' + meta.note + "</span>" +
                    "</span>";

                gridNode.appendChild(button);
            }

            if (state.isLoading) {
                messageNode.textContent = frontT("loading_boat_availability");
                messageNode.style.display = "block";
                return;
            }

            if (state.errorMessage) {
                messageNode.textContent = state.errorMessage;
                messageNode.style.display = "block";
                return;
            }

            if (publishedDaysCount === 0) {
                messageNode.textContent = frontT("no_boat_availability_month");
                messageNode.style.display = "block";
                return;
            }

            if (availableDaysCount === 0) {
                messageNode.textContent = frontT("no_boat_available_month");
                messageNode.style.display = "block";
            }
        }

        async function loadMonth() {
            state.isLoading = true;
            state.errorMessage = "";
            state.days = {};
            render();

            try {
                const search = new URLSearchParams({
                    boat_id: boatId,
                    month: getMonthKey(state.monthDate),
                });
                const response = await fetch(endpoint + "?" + search.toString(), {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        Accept: "application/json",
                    },
                });
                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(payload.message || frontT("display_days_error"));
                }

                state.today = payload.today || state.today;
                state.days = payload.days || {};
            } catch (error) {
                state.errorMessage = error instanceof Error ? error.message : frontT("display_days_error");
            } finally {
                state.isLoading = false;
                render();
            }
        }

        function goToReservation(isoDate) {
            const target = new URL(reservationUrl, window.location.origin);
            target.searchParams.set("boat_id", boatId);
            target.searchParams.set("date", isoDate);
            window.location.href = target.pathname + target.search;
        }

        gridNode.addEventListener("click", function (event) {
            const target = event.target.closest(".reservation-calendar__day");

            if (!target || target.disabled || !target.dataset.date) {
                return;
            }

            goToReservation(target.dataset.date);
        });

        prevButton.addEventListener("click", function () {
            state.monthDate = new Date(state.monthDate.getFullYear(), state.monthDate.getMonth() - 1, 1);
            loadMonth();
        });

        nextButton.addEventListener("click", function () {
            state.monthDate = new Date(state.monthDate.getFullYear(), state.monthDate.getMonth() + 1, 1);
            loadMonth();
        });

        render();
        loadMonth();
    });
}

function initHomeAvailabilityCalendars() {
    const calendars = document.querySelectorAll("[data-home-availability-calendar]");

    calendars.forEach(function (calendar) {
        const endpoint = calendar.dataset.endpoint || "/reservation/availability-dates";
        const reservationUrl = calendar.dataset.reservationUrl || "/reservation";
        const locale = calendar.dataset.locale || "fr-FR";
        const gridNode = calendar.querySelector("[data-home-calendar-grid]");
        const monthNode = calendar.querySelector("[data-home-calendar-month]");
        const messageNode = calendar.querySelector("[data-home-calendar-message]");
        const prevButton = calendar.querySelector("[data-home-calendar-prev]");
        const nextButton = calendar.querySelector("[data-home-calendar-next]");
        const monthFormatter = new Intl.DateTimeFormat(locale, { month: "long", year: "numeric" });
        const dayFormatter = new Intl.DateTimeFormat(locale, { weekday: "long", day: "numeric", month: "long" });
        const state = {
            monthDate: toMonthDate(calendar.dataset.monthStart || toIsoDate(new Date())),
            today: toIsoDate(new Date()),
            days: {},
            isLoading: false,
            errorMessage: "",
        };

        if (!gridNode || !monthNode || !messageNode || !prevButton || !nextButton) {
            return;
        }

        function toMonthDate(isoDate) {
            const [year, month] = isoDate.split("-").map(Number);
            return new Date(year, month - 1, 1);
        }

        function toIsoDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, "0");
            const day = String(date.getDate()).padStart(2, "0");

            return year + "-" + month + "-" + day;
        }

        function getMonthKey(date) {
            return date.getFullYear() + "-" + String(date.getMonth() + 1).padStart(2, "0");
        }

        function formatMonth(date) {
            const label = monthFormatter.format(date);
            return label.charAt(0).toUpperCase() + label.slice(1);
        }

        function formatDayLabel(isoDate) {
            const [year, month, day] = isoDate.split("-").map(Number);
            const label = dayFormatter.format(new Date(year, month - 1, day));
            return label.charAt(0).toUpperCase() + label.slice(1);
        }

        function getDayStatus(isoDate) {
            if (isoDate < state.today) {
                return "past";
            }

            const day = state.days[isoDate] || null;
            return day ? day.status || "unavailable" : "unavailable";
        }

        function getDayMeta(isoDate) {
            const status = getDayStatus(isoDate);
            const day = state.days[isoDate] || null;
            const availableCount = day ? Number(day.available_boats_count || 0) : 0;

            if (status === "available") {
                return {
                    state: frontT("available"),
                    note: availableCount + " " + frontT(availableCount > 1 ? "boat_free_many" : "boat_free_one"),
                    pill: String(availableCount || "OK"),
                };
            }

            if (status === "past") {
                return { state: frontT("past"), note: frontT("not_bookable_date"), pill: "•" };
            }

            return { state: frontT("unavailable"), note: frontT("no_boat_free"), pill: "•" };
        }

        function render() {
            monthNode.textContent = formatMonth(state.monthDate);
            gridNode.innerHTML = "";
            messageNode.style.display = "none";
            messageNode.textContent = "";

            const monthYear = state.monthDate.getFullYear();
            const monthIndex = state.monthDate.getMonth();
            const firstDay = new Date(monthYear, monthIndex, 1);
            const daysInMonth = new Date(monthYear, monthIndex + 1, 0).getDate();
            const startOffset = (firstDay.getDay() + 6) % 7;
            const totalCells = Math.ceil((startOffset + daysInMonth) / 7) * 7;
            let availableDaysCount = 0;
            let publishedDaysCount = 0;

            for (let cellIndex = 0; cellIndex < totalCells; cellIndex += 1) {
                const dayNumber = cellIndex - startOffset + 1;
                const cellDate = new Date(monthYear, monthIndex, dayNumber);
                const isoDate = toIsoDate(cellDate);
                const inCurrentMonth = cellDate.getMonth() === monthIndex;
                const status = getDayStatus(isoDate);
                const meta = getDayMeta(isoDate);
                const canSelect = !state.isLoading && inCurrentMonth && status === "available";

                if (inCurrentMonth && status === "available") {
                    availableDaysCount += 1;
                }

                if (inCurrentMonth && state.days[isoDate]) {
                    publishedDaysCount += 1;
                }

                const button = document.createElement("button");
                button.type = "button";
                button.className = [
                    "reservation-calendar__day",
                    "is-" + status,
                    inCurrentMonth ? "" : "is-outside-month",
                ].join(" ").trim();
                button.disabled = !canSelect;
                button.dataset.date = isoDate;
                button.setAttribute("aria-label", formatDayLabel(isoDate) + " - " + meta.state);

                button.innerHTML =
                    '<span class="reservation-calendar__day-top">' +
                        '<span class="reservation-calendar__day-number">' + String(cellDate.getDate()) + "</span>" +
                        '<span class="reservation-calendar__day-pill">' + meta.pill + "</span>" +
                    "</span>" +
                    '<span class="reservation-calendar__day-meta">' +
                        '<span class="reservation-calendar__day-state">' + meta.state + "</span>" +
                        '<span class="reservation-calendar__day-note">' + meta.note + "</span>" +
                    "</span>";

                gridNode.appendChild(button);
            }

            if (state.isLoading) {
                messageNode.textContent = frontT("loading_availability");
                messageNode.style.display = "block";
                return;
            }

            if (state.errorMessage) {
                messageNode.textContent = state.errorMessage;
                messageNode.style.display = "block";
                return;
            }

            if (publishedDaysCount === 0) {
                messageNode.textContent = frontT("no_availability_month");
                messageNode.style.display = "block";
                return;
            }

            if (availableDaysCount === 0) {
                messageNode.textContent = frontT("no_available_day_month");
                messageNode.style.display = "block";
            }
        }

        async function loadMonth() {
            state.isLoading = true;
            state.errorMessage = "";
            state.days = {};
            render();

            try {
                const search = new URLSearchParams({
                    month: getMonthKey(state.monthDate),
                });
                const response = await fetch(endpoint + "?" + search.toString(), {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        Accept: "application/json",
                    },
                });
                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(payload.message || frontT("display_days_error"));
                }

                state.today = payload.today || state.today;
                state.days = payload.days || {};
            } catch (error) {
                state.errorMessage = error instanceof Error ? error.message : frontT("display_days_error");
            } finally {
                state.isLoading = false;
                render();
            }
        }

        function goToReservation(isoDate) {
            const target = new URL(reservationUrl, window.location.origin);
            target.searchParams.set("date", isoDate);
            window.location.href = target.pathname + target.search;
        }

        gridNode.addEventListener("click", function (event) {
            const target = event.target.closest(".reservation-calendar__day");

            if (!target || target.disabled || !target.dataset.date) {
                return;
            }

            goToReservation(target.dataset.date);
        });

        prevButton.addEventListener("click", function () {
            state.monthDate = new Date(state.monthDate.getFullYear(), state.monthDate.getMonth() - 1, 1);
            loadMonth();
        });

        nextButton.addEventListener("click", function () {
            state.monthDate = new Date(state.monthDate.getFullYear(), state.monthDate.getMonth() + 1, 1);
            loadMonth();
        });

        render();
        loadMonth();
    });
}

function initAdminAvailabilityCalendars() {
    const createCalendar = document.querySelector("[data-admin-create-calendar]");
    const selectedDatesNode = document.querySelector("[data-admin-selected-dates]");
    const selectedCountNode = document.querySelector("[data-admin-selected-count]");
    const selectMonthButton = document.querySelector("[data-admin-select-month]");
    const clearDatesButton = document.querySelector("[data-admin-clear-dates]");
    const readCalendar = document.querySelector("[data-admin-read-calendar]");
    const detailsTitleNode = document.querySelector("[data-admin-day-details-title]");
    const detailsBodyNode = document.querySelector("[data-admin-day-details-body]");
    const detailsDataNode = document.getElementById("admin-availability-details-data");
    const statusSelect = document.querySelector("[data-admin-status-select]");
    const blockReasonField = document.querySelector("[data-admin-block-reason-field]");
    const bulkForm = document.querySelector("[data-admin-bulk-form]");
    const filterForm = document.querySelector("[data-admin-filter-form]");
    const bulkSummaryNode = document.querySelector("[data-admin-bulk-summary]");
    const priorityBlockForm = document.querySelector("[data-admin-priority-block-form]");
    const priorityDatesNode = document.querySelector("[data-admin-priority-selected-dates]");
    const priorityBoatIdsNode = document.querySelector("[data-admin-priority-boat-ids]");
    const prioritySummaryNode = document.querySelector("[data-admin-priority-summary]");
    const priorityListNode = document.querySelector("[data-admin-priority-list]");
    const priorityReasonInput = document.querySelector("[data-admin-priority-block-reason]");
    const returnSelectedDateInput = document.querySelector("[data-admin-return-selected-date]");
    const selectedDates = new Set();
    let dayDetails = {};
    let rangeAnchor = "";
    let currentReadDate = detailsDataNode ? detailsDataNode.dataset.initialReadDate || "" : "";
    const csrfName = detailsDataNode ? detailsDataNode.dataset.csrfName || "_csrf_token" : "_csrf_token";
    const csrfToken = detailsDataNode ? detailsDataNode.dataset.csrfToken || "" : "";
    const returnMonth = detailsDataNode ? detailsDataNode.dataset.returnMonth || "" : "";
    const returnBoatId = detailsDataNode ? detailsDataNode.dataset.returnBoatId || "" : "";

    if (detailsDataNode) {
        try {
            dayDetails = JSON.parse(detailsDataNode.textContent || "{}");
        } catch (error) {
            dayDetails = {};
        }

        try {
            const initialDates = JSON.parse(detailsDataNode.dataset.initialSelectedDates || "[]");
            if (Array.isArray(initialDates)) {
                initialDates.forEach(function (date) {
                    if (/^\d{4}-\d{2}-\d{2}$/.test(String(date))) {
                        selectedDates.add(String(date));
                    }
                });
            }
        } catch (error) {
            // Ignore stale state from the query string.
        }
    }

    function escapeHtml(value) {
        return String(value || "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function formatDate(date) {
        const parts = String(date || "").split("-");
        if (parts.length !== 3) {
            return String(date || "");
        }

        return parts[2] + "/" + parts[1] + "/" + parts[0];
    }

    function formatShortDate(date) {
        const parts = String(date || "").split("-");
        if (parts.length !== 3) {
            return String(date || "");
        }

        return parts[2] + "/" + parts[1];
    }

    function visibleCreateDates() {
        return Array.from(document.querySelectorAll("[data-admin-create-date]"))
            .filter(function (button) {
                return !button.disabled && button.dataset.adminCreateDate;
            })
            .map(function (button) {
                return button.dataset.adminCreateDate;
            })
            .sort();
    }

    function selectedDatesArray() {
        return Array.from(selectedDates).sort();
    }

    function checkedBoatCount() {
        return document.querySelectorAll("[data-admin-boat-checkbox]:checked").length;
    }

    function actionLabel() {
        return statusSelect && statusSelect.value === "blocked" ? "bloquer" : "publier";
    }

    function paymentMethodLabel(method) {
        const labels = {
            bank_transfer: "Lien de paiement",
            transfer: "Lien de paiement",
            sumup_link: "Lien de paiement",
            payment_link: "Lien de paiement",
        };

        return labels[String(method || "")] || "Non renseigné";
    }

    function checkedBoatIds() {
        return Array.from(document.querySelectorAll("[data-admin-boat-checkbox]:checked")).map(function (checkbox) {
            return String(checkbox.value || "");
        }).filter(Boolean);
    }

    function syncBlockReasonVisibility() {
        if (!statusSelect || !blockReasonField) {
            return;
        }

        blockReasonField.style.display = statusSelect.value === "blocked" ? "" : "none";
    }

    function syncBulkSummary() {
        if (!bulkSummaryNode) {
            return;
        }

        const dates = selectedDatesArray();
        const boatCount = checkedBoatCount();

        if (dates.length === 0 || boatCount === 0) {
            bulkSummaryNode.textContent = "Sélectionnez des jours et des bateaux pour préparer une action en masse.";
            return;
        }

        bulkSummaryNode.textContent = "Vous allez " + actionLabel() + " " + dates.length + " journée" + (dates.length > 1 ? "s" : "") +
            " pour " + boatCount + " bateau" + (boatCount > 1 ? "x" : "") +
            " entre le " + formatShortDate(dates[0]) + " et le " + formatShortDate(dates[dates.length - 1]) + ".";
    }

    function findPriorityBlockReservations() {
        const dates = selectedDatesArray();
        const boatIds = checkedBoatIds();
        const impactable = [];
        const completed = [];
        const seen = new Set();

        if (!statusSelect || statusSelect.value !== "blocked") {
            return { impactable: impactable, completed: completed };
        }

        dates.forEach(function (date) {
            const details = Array.isArray(dayDetails[date]) ? dayDetails[date] : [];

            details.forEach(function (detail) {
                if (!detail.reservation_id || !boatIds.includes(String(detail.boat_id || ""))) {
                    return;
                }

                const key = String(detail.reservation_id);
                if (seen.has(key)) {
                    return;
                }
                seen.add(key);

                if (detail.reservation_status === "pending" || detail.reservation_status === "confirmed") {
                    impactable.push(detail);
                } else if (detail.reservation_status === "completed") {
                    completed.push(detail);
                }
            });
        });

        return { impactable: impactable, completed: completed };
    }

    function syncPriorityBlockPanel() {
        if (!priorityBlockForm) {
            return;
        }

        const dates = selectedDatesArray();
        const boatIds = checkedBoatIds();
        const reservations = findPriorityBlockReservations();
        const hasReservations = reservations.impactable.length > 0 || reservations.completed.length > 0;

        priorityBlockForm.classList.toggle("is-visible", hasReservations);

        if (priorityDatesNode) {
            priorityDatesNode.innerHTML = "";
            dates.forEach(function (date) {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = "selected_dates[]";
                input.value = date;
                priorityDatesNode.appendChild(input);
            });
        }

        if (priorityBoatIdsNode) {
            priorityBoatIdsNode.innerHTML = "";
            boatIds.forEach(function (boatId) {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = "boat_ids[]";
                input.value = boatId;
                priorityBoatIdsNode.appendChild(input);
            });
        }

        if (prioritySummaryNode) {
            const participants = reservations.impactable.reduce(function (total, detail) {
                return total + Number(detail.reservation_participants_count || 0);
            }, 0);
            prioritySummaryNode.textContent = reservations.impactable.length > 0
                ? "Cette action concerne " + reservations.impactable.length + " réservation(s), " + participants + " participant(s), sur " + dates.length + " journée(s)."
                : "Aucune réservation annulable automatiquement. Les réservations clôturées ci-dessous restent protégées.";
        }

        if (priorityListNode) {
            const renderItem = function (detail, locked) {
                return '<div class="admin-priority-block-item">' +
                    '<div class="admin-cell-title">' + escapeHtml(formatDate(detail.date)) + " · " + escapeHtml(detail.boat_name) + " · " + escapeHtml(detail.client_name || "Client") + "</div>" +
                    '<div class="admin-cell-meta">Référence : ' + escapeHtml(detail.reservation_reference || "") +
                    ' · Participants : ' + escapeHtml(detail.reservation_participants_count || "0") +
                    ' · Statut : ' + escapeHtml(detail.reservation_status || "") +
                    ' · Paiement : ' + escapeHtml(paymentMethodLabel(detail.reservation_requested_payment_method)) + "</div>" +
                    '<div class="admin-cell-meta">Email : ' + escapeHtml(detail.client_email || "Non renseigné") +
                    ' · Téléphone : ' + escapeHtml(detail.client_phone || "Non renseigné") + "</div>" +
                    (locked ? '<div class="admin-readonly-note" style="margin-top: 0.45rem;">Clôturée · non annulable automatiquement</div>' : "") +
                "</div>";
            };

            priorityListNode.innerHTML = reservations.impactable.map(function (detail) {
                return renderItem(detail, false);
            }).join("") + reservations.completed.map(function (detail) {
                return renderItem(detail, true);
            }).join("");
        }

        const submitButton = priorityBlockForm.querySelector("button[type='submit']");
        if (submitButton) {
            submitButton.disabled = reservations.impactable.length === 0;
        }
    }

    function syncSelectedDates() {
        if (selectedDatesNode) {
            selectedDatesNode.innerHTML = "";
            selectedDatesArray().forEach(function (date) {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = "selected_dates[]";
                input.value = date;
                selectedDatesNode.appendChild(input);
            });
        }

        if (selectedCountNode) {
            const count = selectedDates.size;
            selectedCountNode.textContent = count + " jour" + (count > 1 ? "s" : "") + " sélectionné" + (count > 1 ? "s" : "");
        }

        document.querySelectorAll("[data-admin-create-date]").forEach(function (button) {
            button.classList.toggle("is-selected", selectedDates.has(button.dataset.adminCreateDate || ""));
        });

        syncBulkSummary();
        syncPriorityBlockPanel();
    }

    function addDateRange(startDate, endDate) {
        const start = startDate <= endDate ? startDate : endDate;
        const end = startDate <= endDate ? endDate : startDate;

        visibleCreateDates().forEach(function (date) {
            if (date >= start && date <= end) {
                selectedDates.add(date);
            }
        });
    }

    if (createCalendar) {
        createCalendar.addEventListener("click", function (event) {
            const button = event.target.closest("[data-admin-create-date]");

            if (!button || button.disabled) {
                return;
            }

            const date = button.dataset.adminCreateDate || "";
            if (!date) {
                return;
            }

            if (rangeAnchor && rangeAnchor !== date) {
                addDateRange(rangeAnchor, date);
                rangeAnchor = "";
            } else if (selectedDates.has(date)) {
                selectedDates.delete(date);
                rangeAnchor = "";
            } else {
                selectedDates.add(date);
                rangeAnchor = date;
            }

            syncSelectedDates();
        });
    }

    if (selectMonthButton) {
        selectMonthButton.addEventListener("click", function () {
            document.querySelectorAll("[data-admin-create-date]").forEach(function (button) {
                if (!button.disabled && button.dataset.adminCreateDate) {
                    selectedDates.add(button.dataset.adminCreateDate);
                }
            });

            rangeAnchor = "";
            syncSelectedDates();
        });
    }

    if (clearDatesButton) {
        clearDatesButton.addEventListener("click", function () {
            selectedDates.clear();
            rangeAnchor = "";
            syncSelectedDates();
        });
    }

    document.querySelectorAll("[data-admin-boat-checkbox]").forEach(function (checkbox) {
        checkbox.addEventListener("change", function () {
            syncBulkSummary();
            syncPriorityBlockPanel();
        });
    });

    function renderDayDetails(date) {
        if (!detailsTitleNode || !detailsBodyNode) {
            return;
        }

        const details = Array.isArray(dayDetails[date]) ? dayDetails[date] : [];
        detailsTitleNode.textContent = "Détails du " + formatDate(date);
        currentReadDate = date;

        if (returnSelectedDateInput) {
            returnSelectedDateInput.value = date;
        }

        if (details.length === 0) {
            detailsBodyNode.innerHTML = "Aucune journée publiée pour cette date.";
            return;
        }

        detailsBodyNode.innerHTML = details.map(function (detail) {
            const reservation = detail.reservation_reference
                ? '<span class="admin-cell-meta">Réservation : ' + escapeHtml(detail.reservation_reference) + (detail.client_name ? " · " + escapeHtml(detail.client_name) : "") + "</span>"
                : "";
            const blockReason = detail.block_reason
                ? '<span class="admin-cell-meta">Raison : ' + escapeHtml(detail.block_reason) + "</span>"
                : "";
            const boatStatus = detail.boat_status && detail.boat_status !== "active"
                ? '<span class="admin-cell-meta">Bateau : ' + escapeHtml(detail.boat_status) + "</span>"
                : "";
            const image = detail.boat_cover_url
                ? '<span class="admin-boat-thumb"><img src="' + escapeHtml(detail.boat_cover_url) + '" alt="' + escapeHtml(detail.boat_cover_alt || detail.boat_name || "Bateau") + '"></span>'
                : '<span class="admin-boat-thumb" aria-hidden="true"></span>';
            const updateAction = detail.availability_id && detail.status !== "reserved"
                ? '<form method="post" action="/admin/availabilities/' + encodeURIComponent(detail.availability_id) + '/update" class="admin-day-detail-actions">' +
                    '<input type="hidden" name="' + escapeHtml(csrfName) + '" value="' + escapeHtml(csrfToken) + '">' +
                    '<input type="hidden" name="return_month" value="' + escapeHtml(returnMonth) + '">' +
                    '<input type="hidden" name="return_boat_id" value="' + escapeHtml(returnBoatId) + '">' +
                    '<input type="hidden" name="return_selected_date" value="' + escapeHtml(currentReadDate) + '">' +
                    '<select name="status">' +
                        '<option value="available"' + (detail.status === "available" ? " selected" : "") + ">Disponible</option>" +
                        '<option value="blocked"' + (detail.status === "blocked" ? " selected" : "") + ">Bloqué</option>" +
                    "</select>" +
                    '<input type="text" name="block_reason" value="' + escapeHtml(detail.block_reason || "") + '" placeholder="Raison du blocage">' +
                    '<button type="submit" class="admin-btn-secondary">Modifier</button>' +
                "</form>"
                : "";
            const deleteAction = detail.availability_id && detail.status !== "reserved"
                ? '<form method="post" action="/admin/availabilities/' + encodeURIComponent(detail.availability_id) + '/delete" onsubmit="return confirm(\'Retirer cette journée du calendrier ? Les journées réservées restent verrouillées par le système.\');">' +
                    '<input type="hidden" name="' + escapeHtml(csrfName) + '" value="' + escapeHtml(csrfToken) + '">' +
                    '<input type="hidden" name="return_month" value="' + escapeHtml(returnMonth) + '">' +
                    '<input type="hidden" name="return_boat_id" value="' + escapeHtml(returnBoatId) + '">' +
                    '<input type="hidden" name="return_selected_date" value="' + escapeHtml(currentReadDate) + '">' +
                    '<button type="submit" class="admin-btn-danger">Retirer la journée</button>' +
                "</form>"
                : "";
            const reservationAction = detail.reservation_id
                ? '<a class="admin-btn-secondary" href="/admin/reservations/' + encodeURIComponent(detail.reservation_id) + '">Voir la réservation</a>'
                : "";
            const actions = updateAction || deleteAction || reservationAction
                ? '<div class="admin-day-detail-actions">' + updateAction + deleteAction + reservationAction + "</div>"
                : "";

            return '<div class="admin-day-detail-row">' +
                image +
                '<div class="admin-day-detail-content">' +
                    '<strong>' + escapeHtml(detail.boat_name) + " · " + escapeHtml(detail.status_label) + "</strong>" +
                    reservation +
                    blockReason +
                    boatStatus +
                    actions +
                "</div>" +
            "</div>";
        }).join("");
    }

    if (readCalendar) {
        readCalendar.addEventListener("click", function (event) {
            const button = event.target.closest("[data-admin-read-date]");

            if (!button || button.disabled) {
                return;
            }

            document.querySelectorAll("[data-admin-read-date]").forEach(function (candidate) {
                candidate.classList.toggle("is-selected", candidate === button);
            });

            renderDayDetails(button.dataset.adminReadDate || "");
        });
    }

    document.querySelectorAll("[data-admin-month-nav]").forEach(function (link) {
        link.addEventListener("click", function () {
            const url = new URL(link.href, window.location.origin);
            const dates = selectedDatesArray();

            if (dates.length > 0) {
                url.searchParams.set("selected_dates", dates.join(","));
            } else {
                url.searchParams.delete("selected_dates");
            }

            if (currentReadDate) {
                url.searchParams.set("selected_date", currentReadDate);
            }

            link.href = url.pathname + url.search;
        });
    });

    if (filterForm) {
        filterForm.addEventListener("submit", function () {
            filterForm.querySelectorAll("[data-admin-state-input]").forEach(function (input) {
                input.remove();
            });

            const dates = selectedDatesArray();
            if (dates.length > 0) {
                const selectedDatesInput = document.createElement("input");
                selectedDatesInput.type = "hidden";
                selectedDatesInput.name = "selected_dates";
                selectedDatesInput.value = dates.join(",");
                selectedDatesInput.dataset.adminStateInput = "true";
                filterForm.appendChild(selectedDatesInput);
            }

            if (currentReadDate) {
                const selectedDateInput = document.createElement("input");
                selectedDateInput.type = "hidden";
                selectedDateInput.name = "selected_date";
                selectedDateInput.value = currentReadDate;
                selectedDateInput.dataset.adminStateInput = "true";
                filterForm.appendChild(selectedDateInput);
            }
        });
    }

    if (bulkForm) {
        bulkForm.addEventListener("submit", function (event) {
            const dates = selectedDatesArray();
            const boatCount = checkedBoatCount();

            if (dates.length === 0) {
                event.preventDefault();
                window.alert("Sélectionnez au moins une journée.");
                return;
            }

            if (boatCount === 0) {
                event.preventDefault();
                window.alert("Sélectionnez au moins un bateau.");
                return;
            }

            if (statusSelect && statusSelect.value === "blocked") {
                const reasonInput = blockReasonField ? blockReasonField.querySelector("input[name='block_reason']") : null;
                if (reasonInput && !reasonInput.value.trim()) {
                    event.preventDefault();
                    window.alert("Indiquez une raison de blocage.");
                    return;
                }
            }

            const message = "Confirmer cette action ?\n\n" + (bulkSummaryNode ? bulkSummaryNode.textContent : "");
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    }

    if (priorityBlockForm) {
        priorityBlockForm.addEventListener("submit", function (event) {
            const reservations = findPriorityBlockReservations();
            const acknowledgement = priorityBlockForm.querySelector("input[name='priority_acknowledgement']");
            const clientMessage = priorityBlockForm.querySelector("textarea[name='client_message']");

            if (reservations.impactable.length === 0) {
                event.preventDefault();
                window.alert("Aucune réservation annulable automatiquement n’est sélectionnée.");
                return;
            }

            if (priorityReasonInput && !priorityReasonInput.value.trim()) {
                event.preventDefault();
                window.alert("Indiquez le motif du blocage prioritaire.");
                return;
            }

            if (clientMessage && !clientMessage.value.trim()) {
                event.preventDefault();
                window.alert("Le message client est obligatoire.");
                return;
            }

            if (acknowledgement && !acknowledgement.checked) {
                event.preventDefault();
                window.alert("Confirmez explicitement que vous comprenez l’impact client.");
                return;
            }

            const message = "Action dangereuse : confirmer le blocage prioritaire ?\n\n" +
                "Cette action annule " + reservations.impactable.length + " réservation(s) client et bloque les journées correspondantes.";
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    }

    syncSelectedDates();
    syncBlockReasonVisibility();
    syncBulkSummary();
    syncPriorityBlockPanel();

    if (statusSelect) {
        statusSelect.addEventListener("change", function () {
            syncBlockReasonVisibility();
            syncBulkSummary();
            syncPriorityBlockPanel();
        });
    }

    if (currentReadDate && readCalendar) {
        const selectedButton = readCalendar.querySelector("[data-admin-read-date='" + currentReadDate + "']");
        if (selectedButton) {
            selectedButton.classList.add("is-selected");
            renderDayDetails(currentReadDate);
        } else if (detailsTitleNode && detailsBodyNode) {
            detailsTitleNode.textContent = "Détails du jour";
            detailsBodyNode.innerHTML = "La date précédemment sélectionnée n’est pas dans le mois affiché. Choisissez un jour du calendrier.";
        }
    }
}

function initAdminReservationsPage() {
    const dataNode = document.getElementById("admin-reservations-calendar-data");
    const calendar = document.querySelector("[data-admin-reservation-calendar]");
    const titleNode = document.querySelector("[data-admin-reservation-details-title]");
    const bodyNode = document.querySelector("[data-admin-reservation-details-body]");
    const filterStatus = document.querySelector("[data-admin-reservation-filter-status]");
    const filterDate = document.querySelector("[data-admin-reservation-filter-date]");
    const filterSearch = document.querySelector("[data-admin-reservation-filter-search]");
    const rows = Array.from(document.querySelectorAll("[data-admin-reservation-row]"));

    if (!dataNode && !rows.length) {
        return;
    }

    let reservationsByDate = {};
    const csrfName = dataNode ? dataNode.dataset.csrfName || "_csrf_token" : "_csrf_token";
    const csrfToken = dataNode ? dataNode.dataset.csrfToken || "" : "";
    const currentMonth = dataNode ? dataNode.dataset.currentMonth || "" : "";
    const initialSelectedDate = dataNode ? dataNode.dataset.selectedDate || "" : "";

    if (dataNode) {
        try {
            reservationsByDate = JSON.parse(dataNode.textContent || "{}");
        } catch (error) {
            reservationsByDate = {};
        }
    }

    function escapeHtml(value) {
        return String(value || "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function formatDate(date) {
        const parts = String(date || "").split("-");
        if (parts.length !== 3) {
            return String(date || "");
        }

        return parts[2] + "/" + parts[1] + "/" + parts[0];
    }

    function returnTo(date) {
        const params = new URLSearchParams();
        if (currentMonth) {
            params.set("month", currentMonth);
        }
        if (date) {
            params.set("selected_date", date);
        }

        return "/admin/reservations" + (params.toString() ? "?" + params.toString() : "");
    }

    function reservationActions(reservation, date) {
        const id = encodeURIComponent(reservation.id || "");
        const returnValue = escapeHtml(returnTo(date));
        const csrfInput = '<input type="hidden" name="' + escapeHtml(csrfName) + '" value="' + escapeHtml(csrfToken) + '">' +
            '<input type="hidden" name="return_to" value="' + returnValue + '">';
        const openAction = '<a class="admin-btn-link" href="/admin/reservations/' + id + '">Ouvrir</a>';
        let actions = openAction;

        if (reservation.status === "pending") {
            actions += '<form method="post" action="/admin/reservations/' + id + '/confirm" onsubmit="return confirm(\'Confirmer cette réservation ? Paiement demandé : ' + escapeHtml(reservation.payment) + '. Le système revérifiera la disponibilité et enverra un email client.\');">' + csrfInput + '<button class="admin-btn-primary" type="submit">Confirmer</button></form>';
            actions += '<form method="post" action="/admin/reservations/' + id + '/reject" onsubmit="return confirm(\'Refuser cette demande ? La journée sera libérée et un email client sera envoyé.\');">' + csrfInput + '<input type="text" name="note" required placeholder="Message envoyé au client"><button class="admin-btn-danger" type="submit">Refuser</button></form>';
            actions += '<form method="post" action="/admin/reservations/' + id + '/cancel" onsubmit="return confirm(\'Annuler cette réservation ? La journée sera libérée et un email client sera envoyé.\');">' + csrfInput + '<input type="text" name="note" required placeholder="Message envoyé au client"><button class="admin-btn-secondary" type="submit">Annuler</button></form>';
        } else if (reservation.status === "confirmed") {
            actions += '<form method="post" action="/admin/reservations/' + id + '/complete" onsubmit="return confirm(\'Clôturer cette journée ? Aucun email client automatique n’est prévu.\');">' + csrfInput + '<button class="admin-btn-secondary" type="submit">Clôturer</button></form>';
            actions += '<form method="post" action="/admin/reservations/' + id + '/cancel" onsubmit="return confirm(\'Annuler cette réservation ? La journée sera libérée et un email client sera envoyé.\');">' + csrfInput + '<input type="text" name="note" required placeholder="Message envoyé au client"><button class="admin-btn-danger" type="submit">Annuler</button></form>';
        }

        return '<div class="admin-action-row">' + actions + '</div>';
    }

    function renderDay(date) {
        if (!titleNode || !bodyNode) {
            return;
        }

        const reservations = Array.isArray(reservationsByDate[date]) ? reservationsByDate[date] : [];
        titleNode.textContent = "Réservations du " + formatDate(date);

        if (reservations.length === 0) {
            bodyNode.innerHTML = "Aucune réservation client pour cette journée.";
            return;
        }

        bodyNode.innerHTML = '<div class="admin-reservation-detail-list">' + reservations.map(function (reservation) {
            return '<div class="admin-reservation-detail-row">' +
                '<div>' +
                    '<div class="admin-cell-title">' + escapeHtml(reservation.client) + ' · ' + escapeHtml(reservation.boat) + '</div>' +
                    '<div class="admin-cell-meta">' + escapeHtml(reservation.participants) + ' participant' + (Number(reservation.participants) > 1 ? "s" : "") +
                    ' · ' + escapeHtml(reservation.status_label) +
                    ' · Paiement demandé : ' + escapeHtml(reservation.payment) + '</div>' +
                    '<div class="admin-cell-meta">Référence : ' + escapeHtml(reservation.reference) + '</div>' +
                '</div>' +
                reservationActions(reservation, date) +
            "</div>";
        }).join("") + "</div>";
    }

    if (calendar) {
        calendar.addEventListener("click", function (event) {
            const button = event.target.closest("[data-admin-reservation-date]");

            if (!button || button.disabled) {
                return;
            }

            const date = button.dataset.adminReservationDate || "";
            document.querySelectorAll("[data-admin-reservation-date]").forEach(function (candidate) {
                candidate.classList.toggle("is-selected", candidate === button);
            });
            renderDay(date);

            const url = new URL(window.location.href);
            url.searchParams.set("selected_date", date);
            if (currentMonth) {
                url.searchParams.set("month", currentMonth);
            }
            window.history.replaceState({}, "", url.pathname + url.search);
        });
    }

    if (initialSelectedDate && calendar) {
        const selectedButton = calendar.querySelector("[data-admin-reservation-date='" + initialSelectedDate + "']");
        if (selectedButton) {
            selectedButton.classList.add("is-selected");
            renderDay(initialSelectedDate);
        } else if (titleNode && bodyNode) {
            titleNode.textContent = "Réservations du jour";
            bodyNode.innerHTML = "La date sélectionnée n’est pas dans le mois affiché. Choisissez une journée du calendrier.";
        }
    }

    function applyFilters() {
        const status = filterStatus ? filterStatus.value : "";
        const date = filterDate ? filterDate.value : "";
        const search = filterSearch ? filterSearch.value.trim().toLowerCase() : "";

        rows.forEach(function (row) {
            const matchesStatus = !status || row.dataset.status === status;
            const matchesDate = !date || row.dataset.date === date;
            const matchesSearch = !search || (row.dataset.search || "").includes(search);
            row.style.display = matchesStatus && matchesDate && matchesSearch ? "" : "none";
        });
    }

    [filterStatus, filterDate, filterSearch].forEach(function (input) {
        if (input) {
            input.addEventListener("input", applyFilters);
            input.addEventListener("change", applyFilters);
        }
    });
}

function initAdminClientsPage() {
    const searchInput = document.querySelector("[data-admin-client-search]");
    const rows = Array.from(document.querySelectorAll("[data-admin-client-row]"));
    const countNode = document.querySelector("[data-admin-client-search-count]");
    const emptyNode = document.querySelector("[data-admin-client-empty]");

    if (!searchInput || rows.length === 0) {
        return;
    }

    function normalize(value) {
        return String(value || "")
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "");
    }

    function updateCount(count) {
        if (!countNode) {
            return;
        }

        countNode.textContent = count + " client" + (count > 1 ? "s" : "") + " affiché" + (count > 1 ? "s" : "");
    }

    function applySearch() {
        const query = normalize(searchInput.value.trim());
        let visibleCount = 0;

        rows.forEach(function (row) {
            const haystack = normalize(row.dataset.search || row.textContent || "");
            const visible = query === "" || haystack.includes(query);
            row.style.display = visible ? "" : "none";
            if (visible) {
                visibleCount++;
            }
        });

        updateCount(visibleCount);

        if (emptyNode) {
            emptyNode.style.display = visibleCount === 0 ? "" : "none";
        }
    }

    searchInput.addEventListener("input", applySearch);
    applySearch();
}
