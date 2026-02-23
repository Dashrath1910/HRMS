document.addEventListener("DOMContentLoaded", function () {
    console.log("Attendance JS Loaded");

    let table = $("#attendanceTable").DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: "/attendance/datatable",
            data: function (d) {
                d.start_date = $("#start").val();
                d.end_date = $("#end").val();
                d.department = $("#department").val();
                d.status = $("#status").val();
            },
            dataSrc: "data",
        },
        columns: [
            { data: "date" },
            { data: "employee" },
            { data: "status" },
            { data: "clock_in" },
            { data: "clock_out" },
            { data: "production_hours" },
            { data: "action", orderable: false },
        ],
    });

    // ================= FILTER RELOAD =================
    $("#start, #end, #department, #status").on("change", function () {
        table.ajax.reload();
    });

    // ================= EDIT BUTTON =================
    $(document).on("click", ".editBtn", function () {
        let id = $(this).data("id");
        let clockIn = $(this).data("clock_in");
        let clockOut = $(this).data("clock_out");

        $("#edit_id").val(id);
        $("#edit_clock_in").val(clockIn.substring(0, 5));
        $("#edit_clock_out").val(clockOut.substring(0, 5));

        const modalElement = document.getElementById("editModal");

        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

        modal.show();
    });

    // ================= UPDATE FORM =================
    $("#editForm").on("submit", function (e) {
        e.preventDefault();

        let id = $("#edit_id").val();

        $.ajax({
            url: "/attendance/update/" + id,
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
                _method: "PUT",
                clock_in: $("#edit_clock_in").val(),
                clock_out: $("#edit_clock_out").val(),
            },
            success: function () {
                let modalEl = document.getElementById("editModal");
                let modal = bootstrap.Modal.getInstance(modalEl);
                modal.hide();
                table.ajax.reload(null, false);
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                Swal.fire("Error", "Server error occurred", "error");
            },
        });
    });

$(document).on("click", ".deleteBtn", function () {

    let id = $(this).data("id");

    Swal.fire({
        title: "Are you sure?",
        text: "This attendance will be permanently deleted!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {

        if (result.isConfirmed) {

            let url = window.attendanceDeleteUrl.replace(':id', id);

            $.ajax({
                url: url,
                type: "POST",
                data: {
                    _token: $('meta[name="csrf-token"]').attr("content")
                },
                success: function () {

                    Swal.fire(
                        "Deleted!",
                        "Attendance has been removed.",
                        "success"
                    );

                    table.ajax.reload(null, false);
                },
                error: function () {
                    Swal.fire(
                        "Error!",
                        "Something went wrong.",
                        "error"
                    );
                }
            }); 
        }
    });
});
    // ================= MONTHLY SUMMARY =================

    function loadMonthlySummary() {

        let month = $("#monthSelect").val();

        $.ajax({
            url: "/attendance/monthly-summary",
            type: "GET",
            data: { month: month },
            success: function (data) {

                let totalPresent = 0;
                let totalAbsent = 0;
                let totalFirstHalf = 0;
                let totalSecondHalf = 0;

                data.forEach(function (row) {
                    totalPresent += parseInt(row.present || 0);
                    totalAbsent += parseInt(row.absent || 0);
                    totalFirstHalf += parseInt(row.first_half || 0);
                    totalSecondHalf += parseInt(row.second_half || 0);
                });

                $("#presentCount").text(totalPresent);
                $("#absentCount").text(totalAbsent);
                $("#firstHalfCount").text(totalFirstHalf);
                $("#earlyLeaveCount").text(totalSecondHalf);
            },
            error: function () {
                console.log("Summary load failed");
            }
        });
    }

    // Month change trigger
    $("#monthSelect").on("change", function () {
        loadMonthlySummary();
    });

    // Load on page start
    loadMonthlySummary();
});

