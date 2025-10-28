
const debouncedCheckELIGIBLEVEHICLETYPE = debounce(checkELIGIBLEVEHICLETYPE, 300);

const debouncedFetchDestinationLocations = debounce(fetchDestinationLocations, 300);

const debouncedCollectAndSendRouteDetails = debounce(function () {
    collectAndSendRouteDetails();
}, 300); // Adjust the delay as needed

// Function to fetch destination locations based on the previous visiting place
let locationCache = {};

function fetchDestinationLocations(day_no, callback) {
    var prev_visiting_place_name = $('#source_location_' + day_no).val();
    var total_no_of_days = parseInt($('#no_of_days').val()); // Make sure to parse the value to an integer
    var departure_location = $('#departure_location').val();
    // alert("total_no_of_days:" + total_no_of_days + " | day_no :" + day_no)
    var cacheKey = prev_visiting_place_name + '_' + day_no + '_' + total_no_of_days;

    if (locationCache[cacheKey]) {
        callback(locationCache[cacheKey]);
        return;
    }

    // Adjust the logic here to handle the last day's destination fetch
    if (day_no == total_no_of_days) {
        prev_visiting_place_name = $('#next_visiting_location_' + (day_no - 1)).val() || prev_visiting_place_name;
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
    if (selectizeInput[0].selectize) {
        selectizeInput[0].selectize.clearOptions();
        selectizeInput[0].selectize.addOption(optionsData);
        selectizeInput[0].selectize.refreshOptions(false); // false prevents open dropdown
    } else {
        // Initialize for the first time
        selectizeInput.selectize({
            options: optionsData,
            valueField: 'value',
            labelField: 'text',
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
}

// Function to initialize autocomplete for the current day
function initializeEasyAutocomplete(add_row, day_no) {
    if (add_row == 1) {
        var day_no = parseInt(day_no) - 1;
    } else {
        var day_no = day_no;
    }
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
    var total_no_of_days = parseInt($('#no_of_days').val()); // Parse as integer

    var next_day_no = parseInt(current_day_no) + 1;
    if (next_day_no <= total_no_of_days) {
        var next_source_input = $('#source_location_' + next_day_no);

        if (next_source_input.length > 0) {
            next_source_input.val(value).trigger('change'); // Update and trigger change event
        }

        var next_visiting_input = $('#next_visiting_location_' + next_day_no);

        if (next_visiting_input.length > 0) {
            var departureLocation = $('#departure_location').val();

            // Check if using Selectize or other plugins
            if (next_visiting_input[0].selectize) {
                // Ensure that Selectize is initialized and options are loaded
                setTimeout(function () {
                    if (next_visiting_input[0].selectize) {
                        next_visiting_input[0].selectize.setValue(departureLocation);
                    } else {
                        console.error('Selectize instance not found for #next_visiting_location_' + next_day_no);
                    }
                }, 100); // Adjust timeout as needed to ensure plugin is ready
            } else {
                // Standard select handling
                next_visiting_input.val(departureLocation).trigger('change');
            }

            // Optional: Force reinitialization if needed
            initializeAutocomplete(next_day_no);
        } else {
            console.error('Element #next_visiting_location_' + next_day_no + ' not found.');
        }
    }
}

// Function to update subsequent days based on a change in a particular row
function updateSubsequentDays(start_day_no) {
    for (var day_no = start_day_no; day_no <= $('#no_of_days').val(); day_no++) {
        var nextVisitingInput = $('#next_visiting_location_' + day_no);
        if (nextVisitingInput.length > 0) {
            initializeEasyAutocomplete(0, day_no);
        }
    }
    // Call the debounced function after initializing all days
    debouncedCollectAndSendRouteDetails();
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
        initializeEasyAutocomplete(0, day_no);
    }

    // Call the debounced function after initializing all days
    debouncedCollectAndSendRouteDetails();

    // Add change event listeners to dynamically update subsequent days
    $(document).on('change', '[id^=next_visiting_location_]', function () {
        var day_no = $(this).attr('id').split('_').pop();
        updateSubsequentDays(parseInt(day_no) + 1);

        // Call the debounced function after initializing all days
        debouncedCollectAndSendRouteDetails();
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

// Function to collect route details and send AJAX request
function collectAndSendRouteDetails() {
    let routeDetails = [];
    let itineraryPlanId = '<?= $itinerary_plan_ID; ?>'; // Assuming this element contains the itinerary plan ID

    // Collect route details from each row
    $('#route_details_tbody .route_details').each(function () {
        let $row = $(this);
        let itineraryRouteID = $row.data('itinerary_route_id'); // Collect itinerary_route_ID
        let dayNo = $row.data('day-no'); // Assuming you store the day number in a data attribute
        let nextVisitingLocation = $row.find('.next_visiting_location').val(); // Collect next visiting location

        routeDetails.push({
            itinerary_route_ID: itineraryRouteID, // Add itinerary_route_ID
            day_no: dayNo,
            next_visiting_location: nextVisitingLocation
        });
    });

    // Send AJAX request
    $.ajax({
        type: 'POST',
        url: 'engine/ajax/ajax_fetch_route_information.php?type=show_form', // Replace with your endpoint URL
        data: {
            itinerary_plan_id: itineraryPlanId,
            route_details: routeDetails
        },
        dataType: 'json',
        success: function (response) {
            /* // Handle the response here
            console.log('Response:', response); */

            // Set the selected values based on the response
            setSelectedValues(response);
        },
        error: function (xhr, status, error) {
            console.error('AJAX Error:', status, error);
        }
    });
}

// Function to set selected values in Selectize dropdowns
function setSelectedValues(response) {
    response.route_details.forEach(detail => {
        let selectizeInput = $('#next_visiting_location_' + detail.day_no);

        if (selectizeInput.length > 0) {
            let selectize = selectizeInput[0].selectize;
            if (selectize) {
                selectize.setValue(detail.next_visiting_location);
            } else {
                selectizeInput.val(detail.next_visiting_location).trigger('change'); // Fallback if not using Selectize
            }
        }
    });
}