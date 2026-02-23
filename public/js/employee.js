$(document).ready(function () {
      let addModal = document.getElementById('add_employee');

    if (addModal) {

        addModal.addEventListener('hidden.bs.modal', function () {

            let form = addModal.querySelector("form");
            if (form) form.reset();

            $("#previewImage").attr("src", "/assets/img/default-avatar.png");
            $("#profilePictureInput").val("");

        });

    }


    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    let selectedDepartment = "";
    let selectedStatus = "";
    let selectedSort = "desc";

    /* ================= PROFILE PICTURE PREVIEW ================= */

    $(document).on("change", "#profilePictureInput", function () {
        let file = this.files[0];

        if (!file) return;

        if (!file.type.startsWith("image/")) {
            alert("Please select a valid image file.");
            $(this).val("");
            return;
        }

        let reader = new FileReader();

        reader.onload = function (e) {
            $("#previewImage").attr("src", e.target.result);
        };

        reader.readAsDataURL(file);
    });

    /* ================= DATATABLE ================= */

    let table = $("#EmployeeDatatable").DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "/employees/datatable",
            data: function (d) {
                d.department = selectedDepartment;
                d.status = selectedStatus;
                d.sort_by = selectedSort;
            },
        },
        columns: [
            {
                data: null,
                name: "serial",
                orderable: false,
                searchable: false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
            },
            { data: "name", orderable: false },
            { data: "email", name: "email" },
            { data: "mobile_number", name: "mobile_number" },
            { data: "department", name: "department" },
            { data: "joining_date", name: "joining_date" },
            { data: "status", name: "status", orderable: false },
            { data: "action", orderable: false, searchable: false },
        ],
    });

    /* ================= FILTERS ================= */

    $(document).on("click", ".department-option", function (e) {
        e.preventDefault();

        selectedDepartment = $(this).data("value");

        $("#departmentButton").text($(this).text());

        table.ajax.reload();
    });

    $(document).on("click", ".status-option", function (e) {
        e.preventDefault();

        selectedStatus = $(this).data("value");

        $("#statusButton").text($(this).text());

        table.ajax.reload();
    });

    $(".sort-option").click(function (e) {
        e.preventDefault();
        selectedSort = $(this).data("value");
        $("#sortButton").text($(this).text());
        table.ajax.reload();
    });

    /* =============PDF AND EXCEL ============= */
    function getExportUrl(type) {
        let ids = [];

        $(".empCheckbox:checked").each(function () {
            ids.push($(this).val());
        });

        let url =
            "/employees/export/" +
            type +
            "?department=" +
            selectedDepartment +
            "&status=" +
            selectedStatus +
            "&ids=" +
            ids.join(",");

        return url;
    }

    $("#exportPdf").click(function (e) {
        e.preventDefault();
        window.location.href = getExportUrl("pdf");
    });

    $("#exportExcel").click(function (e) {
        e.preventDefault();
        window.location.href = getExportUrl("excel");
    });

    /* ================= EDIT ================= */

    $(document).on("click", ".editEmployeeBtn", function () {
        let btn = $(this);

        // Basic fields
        $("#edit_id").val(btn.attr("data-id") || "");
        $("#edit_first_name").val(btn.attr("data-firstname") || "");
        $("#edit_last_name").val(btn.attr("data-lastname") || "");
        $("#edit_email").val(btn.attr("data-email") || "");
        $("#edit_mobile_number").val(btn.attr("data-phone") || "");
        $("#edit_department").val(btn.attr("data-department") || "");
        $("#edit_designation").val(btn.attr("data-designation") || "");
        $("#edit_status").val(btn.attr("data-status") || "");

        // Joining date (must be Y-m-d format from backend)
        let joining = btn.attr("data-joining_raw");

        if (joining && joining !== "null") {
            $("#edit_joining_date").val(joining);
        } else {
            $("#edit_joining_date").val("");
        }

        $("#edit_employee").modal("show");
    });

    /* ================= UPDATE ================= */

    $("#editEmployeeForm").submit(function (e) {
        e.preventDefault();

        let id = $("#edit_id").val();

        $.ajax({
            url: "/employee/" + id,
            type: "POST",
            data: $(this).serialize() + "&_method=PUT",
            success: function () {
                $("#edit_employee").modal("hide");
                $("#EmployeeDatatable").DataTable().ajax.reload(null, false);
            },
            error: function (xhr) {
                console.log(xhr.responseText); // 🔥 see real error

                if (xhr.status === 422) {
                    alert("Validation failed.");
                } else {
                    alert("Server error: " + xhr.status);
                }
            },
        });
    });

    /* ================= DELETE ================= */

    $(document).on("click", ".deletebtn", function () {
        let data = table.row($(this).closest("tr")).data();

        if (!confirm("Are you sure you want to delete this employee?")) {
            return;
        }

        $.ajax({
            url: "/employee/" + data.id,
            type: "DELETE",
            success: function () {
                table.ajax.reload(null, false);
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                alert("Delete failed");
            },
        });
    });
});

document.addEventListener("DOMContentLoaded", function () {
    if (!$.fn.DataTable.isDataTable("#probationTable")) {
        $("#probationTable").DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            ordering: true,
            searching: true,
            info: true,
            autoWidth: false,
            responsive: true,
            dom:
                "<'row mb-3'<'col-md-6'l><'col-md-6 text-end'f>>" +
                "<'row'<'col-12'tr>>" +
                "<'row mt-3'<'col-md-6'i><'col-md-6 text-end'p>>",
        });
    }

});
