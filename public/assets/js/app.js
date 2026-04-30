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
    const locale = config.locale || "fr-FR";
    const endpoint = config.endpoint || "/reservation/availabilities";
    const monthFormatter = new Intl.DateTimeFormat(locale, { month: "long", year: "numeric" });
    const dayFormatter = new Intl.DateTimeFormat(locale, { weekday: "long", day: "numeric", month: "long" });

    const boatInput = document.getElementById("boat_id");
    const gridNode = reservationPicker.querySelector("[data-calendar-grid]");
    const monthNode = reservationPicker.querySelector("[data-calendar-month]");
    const slotsTitleNode = reservationPicker.querySelector("[data-slots-title]");
    const slotsSummaryNode = reservationPicker.querySelector("[data-slots-summary]");
    const slotsListNode = reservationPicker.querySelector("[data-slots-list]");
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
    const selectedSlotIdFromMarkup = reservationPicker.dataset.selectedSlotId || "";

    const state = {
        monthDate: toMonthDate(config.monthStart || config.today),
        today: config.today || toIsoDate(new Date()),
        selectedDate: selectedDateFromMarkup,
        selectedSlotId: selectedSlotIdFromMarkup,
        calendarDays: {},
        isLoading: false,
        errorMessage: "",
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

    function getSelectedBoatId() {
        return boatInput ? boatInput.value : "";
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

    function getUnavailableReason(slots) {
        const blockedSlot = slots.find(function (slot) {
            return (slot.status === "blocked" || slot.status === "unavailable") && slot.block_reason;
        });

        return blockedSlot ? blockedSlot.block_reason : "Journée bloquée";
    }

    function getDayMeta(isoDate) {
        const dayData = getDayData(isoDate);
        const status = getDayStatus(isoDate);
        const slots = dayData ? dayData.slots || [] : [];

        if (status === "past") {
            return { state: "Passée", note: "Date non réservable", count: "" };
        }

        if (status === "full") {
            return { state: "Réservée", note: "Journée déjà réservée", count: "" };
        }

        if (status === "unavailable") {
            return {
                state: "Bloquée",
                note: getUnavailableReason(slots),
                count: "",
            };
        }

        return {
            state: "Disponible",
            note: "Sortie journée 09:00 à 16:00",
            count: "J",
        };
    }

    function canSelectDay(isoDate) {
        return getDayStatus(isoDate) === "available";
    }

    function clearSelection() {
        state.selectedSlotId = "";
        slotDateInput.value = "";
        availabilityInput.value = "";
        startTimeInput.value = "";
        endTimeInput.value = "";
    }

    function syncSubmitState() {
        const isReady = Boolean(slotDateInput.value && availabilityInput.value && startTimeInput.value && endTimeInput.value);
        submitButton.disabled = !isReady;
    }

    function syncSelectionWithLoadedMonth() {
        if (!state.selectedDate) {
            clearSelection();
            return;
        }

        const dayData = getDayData(state.selectedDate);

        if (!dayData || getDayStatus(state.selectedDate) !== "available") {
            state.selectedDate = "";
            clearSelection();
            return;
        }

        const selectedSlot = (dayData.slots || []).find(function (slot) {
            return String(slot.id) === String(state.selectedSlotId) && slot.status === "available";
        });

        if (!selectedSlot) {
            state.selectedSlotId = "";
            availabilityInput.value = "";
            startTimeInput.value = "";
            endTimeInput.value = "";
            slotDateInput.value = state.selectedDate;
            return;
        }

        slotDateInput.value = state.selectedDate;
        availabilityInput.value = String(selectedSlot.id);
        startTimeInput.value = selectedSlot.start;
        endTimeInput.value = selectedSlot.end;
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
            ].join(" ").trim();
            button.disabled = state.isLoading || !inCurrentMonth || !canSelectDay(isoDate);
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
                "</span>";

            gridNode.appendChild(button);
        }
    }

    function renderSlots() {
        if (state.isLoading) {
            slotsTitleNode.textContent = "Chargement en cours";
            slotsSummaryNode.textContent = "Les journées disponibles du mois sont en cours de chargement.";
            slotsListNode.innerHTML = '<div class="reservation-slot-empty">Chargement des journées...</div>';
            selectionLabelNode.textContent = "Chargement";
            selectionDetailNode.textContent = "Le calendrier se synchronise avec les journées réellement ouvertes.";
            syncSubmitState();
            return;
        }

        if (state.errorMessage) {
            slotsTitleNode.textContent = "Journées indisponibles";
            slotsSummaryNode.textContent = "Impossible d’afficher les journées disponibles pour le moment.";
            slotsListNode.innerHTML = '<div class="reservation-slot-empty">' + state.errorMessage + "</div>";
            selectionLabelNode.textContent = "Aucune journée choisie";
            selectionDetailNode.textContent = "Réessayez ou choisissez un autre bateau.";
            clearSelection();
            syncSubmitState();
            return;
        }

        if (!getSelectedBoatId()) {
            slotsTitleNode.textContent = "Choisissez un bateau";
            slotsSummaryNode.textContent = "Sélectionnez d’abord un bateau pour afficher ses journées disponibles.";
            slotsListNode.innerHTML = '<div class="reservation-slot-empty">Les journées disponibles seront chargées automatiquement après le choix du bateau.</div>';
            selectionLabelNode.textContent = "Aucune journée choisie";
            selectionDetailNode.textContent = "La journée choisie sera rattachée automatiquement à votre demande.";
            clearSelection();
            syncSubmitState();
            return;
        }

        if (!state.selectedDate) {
            slotsTitleNode.textContent = "Choisissez une date";
            slotsSummaryNode.textContent = "Choisissez une journée disponible pour afficher le détail 09:00 à 16:00.";
            slotsListNode.innerHTML = '<div class="reservation-slot-empty">La journée sélectionnable apparaîtra ici dès qu’une date disponible est choisie.</div>';
            selectionLabelNode.textContent = "Aucune journée choisie";
            selectionDetailNode.textContent = "Le bouton d’envoi s’active dès qu’une date disponible est sélectionnée.";
            syncSubmitState();
            return;
        }

        const dayData = getDayData(state.selectedDate);
        const status = getDayStatus(state.selectedDate);
        const slots = dayData ? dayData.slots || [] : [];

        slotsTitleNode.textContent = formatDayLabel(state.selectedDate);

        if (status !== "available") {
            if (status === "full") {
                slotsSummaryNode.textContent = "Cette journée est déjà réservée.";
            } else if (status === "unavailable") {
                slotsSummaryNode.textContent = "Cette journée est bloquée.";
            } else {
                slotsSummaryNode.textContent = "Cette journée ne peut pas être réservée.";
            }

            slotsListNode.innerHTML = '<div class="reservation-slot-empty">Aucune journée réservable pour cette date.</div>';
            selectionLabelNode.textContent = "Aucune journée choisie";
            selectionDetailNode.textContent = "Sélectionnez une autre journée disponible pour continuer.";
            clearSelection();
            syncSubmitState();
            return;
        }

        slotsSummaryNode.textContent = "Sortie journée disponible de 09:00 à 16:00.";
        slotsListNode.innerHTML = "";

        slots.forEach(function (slot) {
            const slotUiStatus = mapSlotStatus(slot.status);
            const isSelected = String(slot.id) === String(state.selectedSlotId);
            const button = document.createElement("button");
            button.type = "button";
            button.className = [
                "reservation-slot",
                "is-" + slotUiStatus,
                isSelected ? "is-selected" : "",
            ].join(" ").trim();
            button.disabled = slot.status !== "available";
            button.dataset.slotId = String(slot.id);
            button.dataset.slotStart = slot.start;
            button.dataset.slotEnd = slot.end;
            button.dataset.slotDate = state.selectedDate;
            button.setAttribute("role", "option");
            button.setAttribute("aria-selected", isSelected ? "true" : "false");

            button.innerHTML =
                '<span class="reservation-slot__time">Journée complète · ' + slot.start + " -> " + slot.end + "</span>" +
                '<span class="reservation-slot__meta">' +
                    '<span class="reservation-slot__status">' + slotStateLabel(slot.status) + "</span>" +
                    '<span class="reservation-slot__capacity">' + slotCapacityLabel(slot) + "</span>" +
                "</span>";

            slotsListNode.appendChild(button);

            if (isSelected) {
                availabilityInput.value = String(slot.id);
                startTimeInput.value = slot.start;
                endTimeInput.value = slot.end;
                selectionLabelNode.textContent = formatDayLabel(state.selectedDate);
                selectionDetailNode.textContent = "Journée complète de 09:00 à 16:00. La référence technique reste gérée automatiquement.";
            }
        });

        if (!availabilityInput.value) {
            selectionLabelNode.textContent = "Journée à confirmer";
            selectionDetailNode.textContent = "Sélectionnez la journée disponible ci-dessus pour l’ajouter à votre demande.";
        }

        syncSubmitState();
    }

    function slotCapacityLabel(slot) {
        if (slot.status === "reserved") {
            return "Journée réservée";
        }

        if ((slot.status === "blocked" || slot.status === "unavailable") && slot.block_reason) {
            return slot.block_reason;
        }

        if (slot.status === "available") {
            return "09:00 à 16:00";
        }

        return "";
    }

    function mapSlotStatus(status) {
        if (status === "reserved") {
            return "full";
        }

        if (status === "blocked" || status === "unavailable") {
            return "unavailable";
        }

        return "available";
    }

    function slotStateLabel(status) {
        if (status === "reserved") {
            return "Journée réservée";
        }

        if (status === "blocked" || status === "unavailable") {
            return "Journée bloquée";
        }

        return "Journée disponible";
    }

    function selectDate(isoDate) {
        if (getDayStatus(isoDate) !== "available") {
            return;
        }

        state.selectedDate = isoDate;
        clearSelection();
        slotDateInput.value = isoDate;
        renderCalendar();
        renderSlots();
    }

    function selectSlot(button) {
        state.selectedSlotId = button.dataset.slotId;
        slotDateInput.value = button.dataset.slotDate;
        availabilityInput.value = button.dataset.slotId;
        startTimeInput.value = button.dataset.slotStart;
        endTimeInput.value = button.dataset.slotEnd;
        renderSlots();
    }

    async function loadAvailabilities() {
        const boatId = getSelectedBoatId();

        state.errorMessage = "";
        state.calendarDays = {};

        if (!boatId) {
            state.selectedDate = "";
            clearSelection();
            renderCalendar();
            renderSlots();
            return;
        }

        state.isLoading = true;
        renderCalendar();
        renderSlots();

        try {
            // The client only fetches a normalized monthly payload produced by the backend.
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
                throw new Error(payload.message || "Chargement impossible.");
            }

            state.today = payload.today || state.today;
            state.calendarDays = payload.days || {};

            if (state.selectedDate && !state.selectedDate.startsWith(payload.month + "-")) {
                state.selectedDate = "";
                clearSelection();
            }

            syncSelectionWithLoadedMonth();
        } catch (error) {
            state.selectedDate = "";
            clearSelection();
            state.errorMessage = error instanceof Error ? error.message : "Chargement impossible.";
        } finally {
            state.isLoading = false;
            renderCalendar();
            renderSlots();
        }
    }

    gridNode.addEventListener("click", function (event) {
        const target = event.target.closest(".reservation-calendar__day");

        if (!target || target.disabled) {
            return;
        }

        selectDate(target.dataset.date);
    });

    slotsListNode.addEventListener("click", function (event) {
        const target = event.target.closest(".reservation-slot");

        if (!target || target.disabled) {
            return;
        }

        selectSlot(target);
    });

    prevButton.addEventListener("click", function () {
        state.monthDate = new Date(state.monthDate.getFullYear(), state.monthDate.getMonth() - 1, 1);
        loadAvailabilities();
    });

    nextButton.addEventListener("click", function () {
        state.monthDate = new Date(state.monthDate.getFullYear(), state.monthDate.getMonth() + 1, 1);
        loadAvailabilities();
    });

    if (boatInput) {
        boatInput.addEventListener("change", function () {
            state.selectedDate = "";
            clearSelection();
            loadAvailabilities();
        });
    }

    if (state.selectedDate) {
        slotDateInput.value = state.selectedDate;
    }

    renderCalendar();
    renderSlots();
    loadAvailabilities();
});
