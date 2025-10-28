function handleDayNightCalcChange(selectedDates, dateStr, instance) {
    const startDateStr = document.getElementById("trip_start_date_and_time").value;
    const startTimeStr = document.getElementById("trip_start_time").value;
    const endDateStr = document.getElementById("trip_end_date_and_time").value;
    const endTimeStr = document.getElementById("trip_end_time").value;

    // Parse the dates and times
    const startDateTrip = flatpickr.parseDate(startDateStr + " " + startTimeStr, "d/m/Y h:i K");
    const endDateTrip = flatpickr.parseDate(endDateStr + " " + endTimeStr, "d/m/Y h:i K");
    // Update the minimum date for the end date input field
    const endDatePicker = document.getElementById("trip_end_date_and_time")._flatpickr;
    endDatePicker.set("minDate", startDateTrip); // Set minimum date to the selected start date
    const pickupDatePicker = document.getElementById("pick_up_date_and_time")._flatpickr;
    pickupDatePicker.set("minDate", startDateTrip); // Set minimum date to the selected start date

    // Check if startDateTrip and endDateTrip are not null
    if (startDateTrip && endDateTrip) {
        // Set both dates' time to 00:00:00 to disregard time components
        startDateTrip.setHours(0, 0, 0, 0);
        endDateTrip.setHours(0, 0, 0, 0);

        const timeDifference = endDateTrip.getTime() - startDateTrip.getTime() + (24 * 60 * 60 * 1000); // Add one day in milliseconds
        const days = timeDifference / (1000 * 60 * 60 * 24); // Milliseconds to days
        let daysRounded = Math.max(1, Math.ceil(days)); // Ensure at least 1 day

                    <? php if ($itinerary_plan_ID == "") : ?>
                        if (instance.element.id === "trip_start_date_and_time") {
            daysRounded = daysRounded + 1;
        }
                    <? php endif; ?>

                    const nights = daysRounded - 1; // Nights are one less than days
        $("#no_of_days").val(daysRounded);
        $("#no_of_nights").val(nights);

        // Initial setup for existing rows
        $('#route_details_tbody').html('');

        // Initialize startDate outside the loop
        var startDate = new Date(startDateTrip);

        flatpickr("#pick_up_date_and_time", {
            enableTime: true,
            dateFormat: "d/m/Y h:i K",
            minDate: startDate, // Restrict to tomorrow's date
            minTime: startTimeStr,
            time_12hr: true
        });

        for (let i = 0; i < daysRounded; i++) {
            // Increment the startDate by 1 day on each iteration
            if (i > 0) {
                startDate.setDate(startDate.getDate() + 1);
            }

            // Format the date to DD/MM/YYYY format
            var formattedDate = ("0" + startDate.getDate()).slice(-2) + '/' + ("0" + (startDate.getMonth() + 1)).slice(-2) + '/' + startDate.getFullYear();

            addDayRow(i + 1, daysRounded, formattedDate); // Adjusted index for day count

            if (i === 0) {
                $('#source_location_' + (i + 1)).attr('readonly', true);
                $('#source_location_' + (i + 1)).css('cursor', 'not-allowed');
                $('#source_location_' + (i + 1)).addClass('bg-body');
                $('#source_location_' + (i + 1)).val($('#arrival_location').val());
            }
            if (i === daysRounded - 1) {
                $('#next_visiting_location_' + (i + 1)).attr('readonly', true);
                $('#next_visiting_location_' + (i + 1)).css('cursor', 'not-allowed');
                $('#next_visiting_location_' + (i + 1)).addClass('bg-body');
                $('#next_visiting_location_' + (i + 1)).val($('#departure_location').val());
            }
            initializeEasyAutocomplete(i + 1, $('#source_location_' + (i + 1)).val(), $('#next_visiting_location_' + (i + 1)));
        }
        $('#route_add_days_btn').removeAttr('disabled');
    }
}



$(document).ready(function () {

    // Call init function on page load
    init();

    // Add Day button event listener
    $(document).on('click', '.addNextDayPlan', function () {
        let lastRow = $("#route_details_LIST tbody tr:last-child");
        let dayText = lastRow.find(".day").text().trim();
        // Use a regular expression to extract the day number
        let dayMatch = dayText.match(/DAY\s*(\d+)/);
        let lastDayNum = dayMatch ? parseInt(dayMatch[1]) : NaN;

        // Check if lastDayNum is a valid number
        if (isNaN(lastDayNum)) {
            console.error("Error: Unable to parse day number. Text:", dayText);
            return;
        }

        let nextDayNum = lastDayNum + 1;

        const startDateStr = document.getElementById("trip_start_date_and_time").value;

        // Parse the start date with the desired format
        const startDateTrip = flatpickr.parseDate(startDateStr, "d/m/Y");

        // Initialize startDate outside the loop
        var startDate = new Date(startDateTrip);

        // Add the number of days to the start date
        startDate.setDate(startDate.getDate() + lastDayNum);

        // Format the date to DD/MM/YYYY format
        var formattedDate = ("0" + startDate.getDate()).slice(-2) + '/' + ("0" + (startDate.getMonth() +
            1)).slice(-2) + '/' + startDate.getFullYear();

        // Update UI
        $('#source_location_1').attr('readonly', true);
        $('#next_visiting_location_' + lastDayNum).removeAttr('readonly');
        $('#next_visiting_location_' + nextDayNum).attr('readonly', true);
        addNewDayRow(nextDayNum, lastDayNum, formattedDate); // Pass formattedDate instead of nextDayNum
        initializeAutocomplete(nextDayNum);
    });

    // Delete button event listener
    $(document).on('click', '.deleteRow', function () {
        $(this).closest('tr').remove();
        // Re-calculate day numbers and dates for remaining rows
        $("#route_details_LIST tbody tr").each(function (index, element) {
            $(this).find(".day").text(`DAY ${index + 1}`);
        });

        // Calculate total .day count
        let totalDays = $("#route_details_LIST tbody tr").length;

        // Parse the start date with the desired format
        const startDateStr = document.getElementById("trip_start_date_and_time").value;
        const startDateTrip = flatpickr.parseDate(startDateStr, "d/m/Y");

        // Initialize startDate outside the loop
        let startDate = new Date(startDateTrip);

        // Add the number of days to the start date
        startDate.setDate(startDate.getDate());

        // Iterate over each row to update the date
        $("#route_details_LIST tbody tr").each(function (index, element) {
            // Format the date to DD/MM/YYYY format
            let newDate = new Date(startDate);
            newDate.setDate(newDate.getDate() + index); // Increment date for the next row
            let formattedDate = ("0" + newDate.getDate()).slice(-2) + '/' + ("0" + (newDate
                .getMonth() + 1)).slice(-2) + '/' + newDate.getFullYear();
            $(this).find(".date").text(formattedDate);
        });

        // Update IDs for source_location, next_visiting_location, and direct_destination_visit
        let inputFields = $("#route_details_LIST tbody tr").find(
            "input[name='source_location[]'], input[name='next_visiting_location[]'], input[name^='direct_destination_visit']"
        );

        inputFields.each(function (index, element) {
            let inputName = $(this).attr("name").replace(/\[\]/g, "");
            let rowNumber = $(this).closest("tr").index() +
                1; // Index of the row, starting from 1

            // Construct the new ID based on the input name and row number
            $(this).attr("id", inputName + "_" + rowNumber);

            // If input name starts with "direct_destination_visit", update its name format
            if (inputName.startsWith("direct_destination_visit")) {
                let dayNum = inputName.match(/\d+/)[
                    0]; // Extract the day number from the input name
                $(this).attr("name", `direct_destination_visit[${rowNumber - 1}][]`);
                $(this).attr("id", `direct_destination_visit_${rowNumber}`);
            }
        });

        let rows = $("#route_details_LIST tbody tr");

        rows.each(function (index, row) {
            let dateCell = $(row).find(".date");
            // Update IDs for date cell
            let rowNumber = index + 1; // Index of the row, starting from 1
            $(dateCell).attr("id", "route_date_" + rowNumber);
        });

        VIA_ROUTE_COUNT = 0;
        $('.add_via_route').each(function () {
            VIA_ROUTE_COUNT++;
            $(this).attr('onclick', `addVIAROUTE(${VIA_ROUTE_COUNT},'','')`);
        });

        // Update total days and nights
        $("#no_of_days").val(totalDays);
        $("#no_of_nights").val(totalDays - 1); // Assuming each day has one night
        // Update trip end date
        let tripEndDate = new Date(startDate);
        tripEndDate.setDate(tripEndDate.getDate() + totalDays - 1); // Subtract 1 for the starting day
        let formattedEndDate = ("0" + tripEndDate.getDate()).slice(-2) + '/' + ("0" + (tripEndDate
            .getMonth() + 1)).slice(-2) + '/' + tripEndDate.getFullYear();

        // Extract the existing time and AM/PM designation
        //let existingTime = $("#trip_end_date_and_time").val().split(" ")[1];
        //let amPmDesignation = existingTime.split(" ")[1];

        // Combine the new formatted date with the existing time and AM/PM designation
        //let updatedDateTime = formattedEndDate + " " + existingTime;
        let updatedDateTime = formattedEndDate;

        // Get the Flatpickr instance of the input field
        let flatpickrInstance = $("#trip_end_date_and_time")[0]._flatpickr;

        // Manually update the Flatpickr instance's selected date
        flatpickrInstance.setDate(updatedDateTime);

        // initializeAutocomplete(totalDays);
        initializeAutocompleteForAllDays();
    });

    initializeAutocompleteForAllDays();

    const startDateStr = document.getElementById("trip_start_date_and_time").value;
    const startTimeStr = document.getElementById("trip_start_time").value;
    //const startDate = flatpickr.parseDate(startDateStr, "d/m/Y h:i K");
    const startDate = flatpickr.parseDate(startDateStr + " " + startTimeStr, "d/m/Y h:i K");

    const endDateStr = document.getElementById("trip_end_date_and_time").value;
    const endTimeStr = document.getElementById("trip_end_time").value;
    //const endDate = flatpickr.parseDate(endDateStr, "d/m/Y h:i K");
    const endDate = flatpickr.parseDate(endDateStr + " " + endTimeStr, "d/m/Y h:i K");

    const endDatePicker = document.getElementById("trip_end_date_and_time")._flatpickr;
    //const pickupDatePicker = document.getElementById("pick_up_date_and_time")._flatpickr;
    const pickupDatePicker = flatpickr("#pick_up_date_and_time", {
        enableTime: true,
        dateFormat: "d/m/Y h:i K",
        //minDate: new Date().fp_incr(1), // Restrict to tomorrow's date
        time_12hr: true
    });
    if (startDate && endDate) {

                    <? php if ($itinerary_plan_ID != "") : ?>

                        const startDateStr = document.getElementById("trip_start_date_and_time").value;
        const endDateStr = document.getElementById("trip_end_date_and_time").value;

        // Parse the dates with the desired format
        const startDateTrip = flatpickr.parseDate(startDateStr, "d/m/Y");
        const endDateTrip = flatpickr.parseDate(endDateStr, "d/m/Y");

        // Check if startDateTrip and endDateTrip are not null
        if (startDateTrip && endDateTrip) {
            // Set both dates' time to 00:00:00 to disregard time components
            startDateTrip.setHours(0, 0, 0, 0);
            endDateTrip.setHours(0, 0, 0, 0);

            const timeDifference = endDateTrip.getTime() - startDateTrip.getTime() + (24 * 60 * 60 *
                1000); // Add one day in milliseconds
            const days = timeDifference / (1000 * 60 * 60 * 24); // Milliseconds to days
            daysRounded = Math.max(1, Math.ceil(days)); // Ensure at least 1 day

            for (let i = 0; i < daysRounded; i++) {
                if (i === 0) {
                    $('#source_location_' + (i + 1)).attr('readonly', true);
                    $('#source_location_' + (i + 1)).css('cursor', 'not-allowed');
                    $('#source_location_' + (i + 1)).addClass('bg-body');
                    $('#source_location_' + (i + 1)).val($('#arrival_location').val());
                }
                if (i === daysRounded - 1) {
                    $('#next_visiting_location_' + (i + 1)).attr('readonly', true);
                    $('#next_visiting_location_' + (i + 1)).css('cursor', 'not-allowed');
                    $('#next_visiting_location_' + (i + 1)).addClass('bg-body');
                    $('#next_visiting_location_' + (i + 1)).val($('#departure_location').val());
                }
                initializeEasyAutocomplete(i + 1, $('#source_location_' + (i + 1)).val(), $(
                    '#next_visiting_location_' + (i + 1)));
            }
            $('#route_add_days_btn').removeAttr('disabled');
        }
                    <? php endif; ?>

                    // If both start date and end date are selected
                    const sameDate = startDate.getDate() === endDate.getDate();
        console.log("sameDate: ", sameDate);
        const minTimeHHMM = sameDate ? startDate.getHours() + ':' + ('0' + startDate.getMinutes()).slice(-2) :
            null;
        const maxTimeHHMM = sameDate ? endDate.getHours() + ':' + ('0' + endDate.getMinutes()).slice(-2) : null;
        endDatePicker.set("minTime", minTimeHHMM); // Set minimum time based on start time or to 11:59 PM
        pickupDatePicker.set("minTime", minTimeHHMM);
        pickupDatePicker.set("minDate", startDateStr);
        pickupDatePicker.set("maxDate", endDateStr);
        pickupDatePicker.set("maxTime", maxTimeHHMM);

    } else {
        // If end date is not selected, set the minimum time to 11:59 PM
        endDatePicker.set("minTime", null);
        endDatePicker.set("maxTime", null);
        pickupDatePicker.set("minTime", null);
        pickupDatePicker.set("minDate", null);
        pickupDatePicker.set("maxTime", null);
        pickupDatePicker.set("maxDate", null);
    }

                <? php if ($_GET['id']) : ?>
        validateVehicleCount();
                <? php endif; ?>

            });

// Function to initialize autocomplete for each day
function initializeAutocompleteForAllDays() {
    let numDays = parseInt($("#route_details_LIST tbody tr").length); // Get the total number of days
    for (let dayNum = 2; dayNum <= numDays; dayNum++) {
        alert(dayNum)
        initializeAutocomplete(dayNum);
    }
}

// Function to initialize autocomplete for a specific day
function initializeAutocomplete(dayNum) {
    // alert(dayNum)
    let prevDayNum = dayNum - 1;
    // alert(prevDayNum)
    let prevVisitingLocation = $('#next_visiting_location_' + prevDayNum).val();
    let sourceLocation = $('#source_location_' + dayNum);
    let nextLocation = $('#next_visiting_location_' + dayNum);
    sourceLocation.val(prevVisitingLocation);
    // alert(prevVisitingLocation)

    initializeEasyAutocomplete(dayNum, prevVisitingLocation, nextLocation);
}

function addDayRow(dayNum, tripDay, getDay) {

    let newRow = `
        <tr>
            <td class="day text-start" width="8%">DAY ${dayNum}</td>
            <td class="date" id="route_date_${dayNum}">${getDay}</td>
            <td>
                <input type="hidden" id="itinerary_route_date_${dayNum}" name="hidden_itinerary_route_date[]" value="${getDay}" hidden>
                <input type="text" readonly required class="bg-body form-control" id="source_location_${dayNum}" name="source_location[]" style="cursor:not-allowed;" placeholder="Source Location" aria-describedby="defaultFormControlHelp">
            </td>
            <td>
                <select name="next_visiting_location[]" id="next_visiting_location_${dayNum}" class="next_visiting_location text-start bg-body text-start form-select form-control location" tabindex="${dayNum}" required></select>
            </td>
            <td>
                <button type="button" class="btn btn-outline-primary btn-sm add_via_route" onclick="addVIAROUTE(${dayNum},'','')"><i class="ti ti-route ti-tada-hover"></i></button>
            </td>
            <td>
                <label class="switch switch-sm"><input type="checkbox" id="direct_destination_visit_${dayNum}" name="direct_destination_visit[${dayNum}][]" class="switch-input"><span class="switch-toggle-slider"><span class="switch-on"><i class="ti ti-check"></i></span><span class="switch-off"><i class="ti ti-x"></i></span></span></label>
            </td>
            <td>${dayNum > tripDay ? '<i class="ti ti-x ti-danger ti-tada-hover ti-md deleteRow" style="color: #F32013; cursor: pointer;"></i>' : ''}</td>
        </tr>
    `;
    $("#route_details_LIST tbody").append(newRow);
}

function addNewDayRow(dayNum, tripDay, getDay) {
    let newRow = `
        <tr>
            <td class="day text-start" width="8%">DAY ${dayNum}</td>
            <td class="date" id="route_date_${dayNum}">${getDay}</td>
            <td>
                <input type="text" readonly required class="bg-body form-control" id="source_location_${dayNum}" name="source_location[]" style="cursor:not-allowed;" placeholder="Source Location" aria-describedby="defaultFormControlHelp">
            </td>
            <td>
                <select name="next_visiting_location[]" id="next_visiting_location_${dayNum}" class="next_visiting_location text-start bg-body form-select form-control location" tabindex="${dayNum}" required>
                </select>
            </td>
            <td>
                <button type="button" class="btn btn-outline-primary btn-sm add_via_route" onclick="addVIAROUTE(${dayNum},'','')"><i class="ti ti-route ti-tada-hover"></i></button>
            </td>
            <td>
                <label class="switch switch-sm"><input type="checkbox" id="direct_destination_visit_${dayNum}" name="direct_destination_visit[${dayNum}][]" class="switch-input"><span class="switch-toggle-slider"><span class="switch-on"><i class="ti ti-check"></i></span><span class="switch-off"><i class="ti ti-x"></i></span></span></label>
            </td>
            <td>${dayNum > tripDay ? '<i class="ti ti-x ti-danger ti-tada-hover ti-md deleteRow" style="color: #F32013; cursor: pointer;"></i>' : ''}</td>
        </tr>
    `;

    // Select the last row or the row before tripDay
    let lastRow = $("#route_details_LIST tbody tr:last-child");
    if (dayNum <= tripDay) {
        lastRow = $("#route_details_LIST tbody tr").eq(tripDay - 1);
    }

    // Insert the new row before the selected row
    $(newRow).insertBefore(lastRow);

    // Reorder the day count and IDs
    $("#route_details_LIST tbody tr").each(function (index, element) {
        let currentDayNum = index + 1; // Index starts from 0, so +1 for day number

        $(this).find(".day").text(`DAY ${currentDayNum}`);
        $(this).find(".date").attr("id", `route_date_${currentDayNum}`);
        $(this).find("input[name='source_location[]']").attr("id", `source_location_${currentDayNum}`);
        $(this).find("select[name='next_visiting_location[]']").attr("id", `next_visiting_location_${currentDayNum}`);
        $(this).find("input[name^='direct_destination_visit']").attr("id", `direct_destination_visit_${currentDayNum}`).attr("name", `direct_destination_visit[${currentDayNum}][]`);
    });

    // Update total .day count
    let totalDays = $("#route_details_LIST tbody tr").length;

    // Parse the start date with the desired format
    const startDateStr = document.getElementById("trip_start_date_and_time").value;
    const startDateTrip = flatpickr.parseDate(startDateStr, "d/m/Y");

    // Initialize startDate outside the loop
    let startDate = new Date(startDateTrip);

    // Iterate over each row to update the date
    $("#route_details_LIST tbody tr").each(function (index, element) {
        // Format the date to DD/MM/YYYY format
        let newDate = new Date(startDate);
        newDate.setDate(newDate.getDate() + index); // Increment date for the next row
        let formattedDate = ("0" + newDate.getDate()).slice(-2) + '/' + ("0" + (newDate.getMonth() + 1)).slice(-2) + '/' + newDate.getFullYear();
        $(this).find(".date").text(formattedDate);
    });

    VIA_ROUTE_COUNT = 0;
    $('.add_via_route').each(function () {
        VIA_ROUTE_COUNT++;
        $(this).attr('onclick', `addVIAROUTE(${VIA_ROUTE_COUNT},'','')`);
    });

    initializeAutocomplete(tripDay);

    // Update total days and nights
    $("#no_of_days").val(totalDays);
    $("#no_of_nights").val(totalDays - 1); // Assuming each day has one night
    // Update trip end date
    let tripEndDate = new Date(startDate);
    tripEndDate.setDate(tripEndDate.getDate() + totalDays - 1); // Subtract 1 for the starting day
    let formattedEndDate = ("0" + tripEndDate.getDate()).slice(-2) + '/' + ("0" + (tripEndDate.getMonth() + 1)).slice(-2) + '/' + tripEndDate.getFullYear();

    let flatpickrInstance = $("#trip_end_date_and_time")[0]._flatpickr;
    flatpickrInstance.setDate(formattedEndDate);

    const startDateString = document.getElementById("trip_start_date_and_time").value;
    const startTimeStr = document.getElementById("trip_start_time").value;
    const startDateValue = flatpickr.parseDate(startDateString + " " + startTimeStr, "d/m/Y h:i K");

    const endDateStr = document.getElementById("trip_end_date_and_time").value;
    const endTimeStr = document.getElementById("trip_end_time").value;
    const endDate = flatpickr.parseDate(endDateStr + " " + endTimeStr, "d/m/Y h:i K");

    const endDatePicker = document.getElementById("trip_end_date_and_time")._flatpickr;
    const pickupDatePicker = document.getElementById("pick_up_date_and_time")._flatpickr;

    if (startDateValue && endDate) {
        const sameDate = startDateValue.getDate() === endDate.getDate();
        const minTimeHHMM = sameDate ? startDateValue.getHours() + ':' + ('0' + startDateValue.getMinutes()).slice(-2) : null;
        const maxTimeHHMM = sameDate ? endDate.getHours() + ':' + ('0' + endDate.getMinutes()).slice(-2) : null;
        endDatePicker.set("minTime", minTimeHHMM);
        pickupDatePicker.set("minTime", minTimeHHMM);
        pickupDatePicker.set("minDate", startDateString);
        pickupDatePicker.set("maxDate", endDateStr);
        pickupDatePicker.set("maxTime", maxTimeHHMM);
    } else {
        endDatePicker.set("minTime", null);
        endDatePicker.set("maxTime", null);
        pickupDatePicker.set("minTime", null);
        pickupDatePicker.set("minDate", null);
        pickupDatePicker.set("maxTime", null);
        pickupDatePicker.set("maxDate", null);
    }

    $('#source_location_1').val($('#arrival_location').val());
    initializeEasyAutocomplete(dayNum, $('#source_location_' + (dayNum)).val(), $('#next_visiting_location_' + (dayNum)));
}


// Function to fetch destination locations based on the previous visiting place
let locationCache = {};

function fetchDestinationLocations(day_no, callback) {
    var prev_visiting_place_name = $('#source_location_' + day_no).val();
    var total_no_of_days = $('#no_of_days').val();
    var departure_location = $('#departure_location').val();

    var cacheKey = prev_visiting_place_name + '_' + day_no + '_' + total_no_of_days;

    if (locationCache[cacheKey]) {
        callback(locationCache[cacheKey]);
        return;
    }

    // Proceed with AJAX request only if data is not in the cache
    if (total_no_of_days == day_no) {
        prev_visiting_place_name = $('#next_visiting_location_' + (day_no - 1)).val();
    }

    $.ajax({
        type: 'POST',
        url: 'engine/json/__JSONsearchsourcelocation.php?type=route_destination&mode=selectize&source_location=' + prev_visiting_place_name,
        data: {
            format: 'json',
            total_no_of_days: total_no_of_days,
            day_no: day_no,
            departure_location: departure_location
        },
        dataType: 'json',
        success: function (response) {
            locationCache[cacheKey] = response;
            if (callback) {
                callback(response);
            }
        }
    });
}

// Function to initialize Selectize.js
function initializeSelectize(selectizeInput, optionsData) {
    // Destroy the existing Selectize instance if it exists
    if (selectizeInput[0].selectize) {
        selectizeInput[0].selectize.destroy();
    }

    // Initialize Selectize with the new data
    selectizeInput.selectize({
        options: optionsData,
        valueField: 'value', // Assuming 'value' is the field used as the value
        labelField: 'text', // Assuming 'text' is the display field
        searchField: 'text',
        create: false,
        onChange: function (value) {
            if (value) {
                var day_no = selectizeInput.attr('id').split('_').pop();
                var next_day_no = parseInt(day_no) + 1;
                updateNextDaySourceLocation(day_no, value);
                updateSubsequentDays(next_day_no);
            }
        }
    });
}

// Function to initialize autocomplete for the current day
function initializeEasyAutocomplete(day_no) {
    var nextVisitingInput = $('#next_visiting_location_' + day_no);
    fetchDestinationLocations(day_no, function (response) {
        // Initialize Selectize.js with the fetched data
        initializeSelectize(nextVisitingInput, response);
    });

    // Debounced function call after Selectize is initialized
    debouncedCheckELIGIBLEVEHICLETYPE('<?= $itinerary_plan_ID; ?>');
}

// Function to update the source location of the next day
function updateNextDaySourceLocation(current_day_no, value) {
    var next_day_no = parseInt(current_day_no) + 1;
    var next_source_input = $('#source_location_' + next_day_no);

    if (next_source_input.length > 0) {
        next_source_input.val(value).trigger('change'); // Update the source location and trigger change event
    }
}

// Function to update subsequent days based on a change in a particular row
function updateSubsequentDays(start_day_no) {
    for (var day_no = start_day_no; day_no <= $('#no_of_days').val(); day_no++) {
        var nextVisitingInput = $('#next_visiting_location_' + day_no);
        if (nextVisitingInput.length > 0) {
            initializeEasyAutocomplete(day_no);
        }
    }
}

// Function to check the distance limit between two locations
function checkDistanceLimit(source_location, destination_location, callback) {
    $.ajax({
        type: 'POST',
        url: 'engine/ajax/__ajax_check_location_distancelimit.php',
        data: {
            source_location: source_location,
            destination_location: destination_location
        },
        success: function (response) {
            if (callback) {
                callback(response);
            }
        }
    });
}

// Function to show the distance limit restriction modal
function showDistanceLimitRestrictionModal() {
    const container = document.getElementById("DISTANCELIMITRESTRICTIONMODAL");
    const modal = new bootstrap.Modal(container);
    modal.show();
}

// Initialize the Selectize inputs when the document is ready
$(document).ready(function () {
    // Initialize Selectize for each day on page load
    for (var day_no = 1; day_no <= $('#no_of_days').val(); day_no++) {
        initializeEasyAutocomplete(day_no);
    }

    // Add change event listeners to dynamically update subsequent days
    $('#route_details_LIST').on('change', '[id^=next_visiting_location_]', function () {
        var day_no = $(this).attr('id').split('_').pop();
        updateSubsequentDays(parseInt(day_no) + 1);
    });
});

$(document).ready(function () {
    // Handler for the keydown event on next_visiting_location dropdowns
    $('.next_visiting_location').on('keydown', function (e) {
        // Check if the pressed key is Tab
        if (e.key === 'Tab') {
            // Prevent default tab behavior
            e.preventDefault();

            // Find the next dropdown
            var $current = $(this);
            var $next = $current.nextAll('.next_visiting_location').first();

            // If there is a next dropdown, focus it
            if ($next.length) {
                $next.focus();
            } else {
                // Optionally, if there's no next dropdown, you can handle it here
                console.log('No more dropdowns to focus.');
            }
        }
    });
});