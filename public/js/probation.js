/* ================= VIEW MODAL ================= */
document.addEventListener("click", function (e) {
    if (e.target.closest(".viewEmployeeBtn")) {
        let id = e.target.closest(".viewEmployeeBtn").dataset.id;

        fetch(`/employee/${id}/view`)
            .then((res) => res.json())
            .then((emp) => {
                /* HEADER */
                document.getElementById("m_name").textContent =
                    emp.firstname + " " + emp.lastname;

                document.getElementById("m_designation").textContent =
                    emp.designation ?? "-";

                /* ================= PROFILE IMAGE ================= */

                let profileImg = document.getElementById(
                    "probationProfileImage",
                );

                if (profileImg) {
                    if (emp.profile_photo) {
                        profileImg.src = "/storage/" + emp.profile_photo;
                    } else {
                        profileImg.src = "/assets/img/default-avatar.png";
                    }
                }

                /* ================= RENDER TABLE ================= */
                function renderTable(data) {
                    const table = document.getElementById("employeeTable");
                    table.innerHTML = "";

                    if (!data.length) {
                        table.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    No employees found
                </td>
            </tr>
        `;
                        return;
                    }

                    data.forEach((emp) => {
                        const avatarName =
                            `${emp.firstname} ${emp.lastname}`.trim();

                        const onProbation =
                            emp.probation_end_date &&
                            new Date(emp.probation_end_date) > new Date();

                        const status = onProbation
                            ? `<span class="badge bg-warning">On Probation</span>`
                            : `<span class="badge bg-success">Completed</span>`;

                        table.innerHTML += `
            <tr>
                <td>EMP-${String(emp.id).padStart(3, "0")}</td>

                <td class="d-flex align-items-center gap-2">
                    <img src="https://ui-avatars.com/api/?name=${encodeURIComponent(avatarName)}"
                         class="rounded-circle"
                         width="36">
                    <strong>${avatarName}</strong>
                </td>

                <td>${emp.department ?? "-"}</td>
                <td>${formatDate(emp.joining_date)}</td>
                <td>${emp.probation_end_date ? formatDate(emp.probation_end_date) : "-"}</td>
                <td>${status}</td>

                <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary viewEmployeeBtn"
                        data-id="${emp.id}">
                        👁
                    </button>
                </td>
            </tr>
        `;
                    });
                }

                /* ================= DATE FORMAT ================= */
                function formatDate(date) {
                    if (!date) return "-";

                    return new Date(date).toLocaleDateString("en-GB", {
                        day: "2-digit",
                        month: "short",
                        year: "numeric",
                    });
                }

                /* ================= SEARCH ================= */
                $(document).ready(function () {
                    if (!$.fn.DataTable.isDataTable("#probationTable")) {
                        $("#probationTable").DataTable({
                            pageLength: 10,
                        });
                    }
                });

                /* BASIC INFO */
                let empIdEl = document.getElementById("m_emp_id");
                if (empIdEl) {
                    empIdEl.textContent =
                        "EMP-" + String(emp.id).padStart(3, "0");
                }

                let deptEl = document.getElementById("m_department");
                if (deptEl) deptEl.textContent = emp.department ?? "-";

                let joinEl = document.getElementById("m_joining");
                if (joinEl) joinEl.textContent = formatDate(emp.joining_date);

                /* PROBATION INFO */
                let probStartEl = document.getElementById("m_prob_start");
                if (probStartEl)
                    probStartEl.textContent = formatDate(emp.joining_date);

                let probEndEl = document.getElementById("m_prob_end");
                if (probEndEl)
                    probEndEl.textContent = formatDate(emp.probation_end_date);

                let durationEl = document.getElementById("m_duration");
                if (durationEl) {
                    const duration = calculateMonths(
                        emp.joining_date,
                        emp.probation_end_date,
                    );
                    durationEl.textContent = duration + " Month(s)";
                }

                let statusBadge = document.getElementById("m_status_badge");
                if (statusBadge) {
                    let now = new Date();
                    let end = new Date(emp.probation_end_date);

                    statusBadge.innerHTML =
                        end > now
                            ? '<span class="badge bg-warning">On Probation</span>'
                            : '<span class="badge bg-success">Completed</span>';
                }

                document.getElementById("m_status_badge").innerHTML =
                    end > now
                        ? '<span class="badge bg-warning">On Probation</span>'
                        : '<span class="badge bg-success">Completed</span>';

                /* Store ID for extend */
                document.getElementById("extendBtn").dataset.id = emp.id;

                /* Open Modal */
                const modalEl = document.getElementById("view_employee");

                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

                modal.show();
            });
    }
});

/* ================= CALCULATE MONTHS ================= */
function calculateMonths(start, end) {
    if (!start || !end) return 0;

    const s = new Date(start);
    const e = new Date(end);

    return (
        (e.getFullYear() - s.getFullYear()) * 12 + (e.getMonth() - s.getMonth())
    );
}
/* ================= EXTEND PROBATION ================= */
document.addEventListener("click", function (e) {
    if (e.target && e.target.id === "extendBtn") {
        e.preventDefault();

        let id = e.target.dataset.id;
        let months = document.getElementById("extend_months").value;

        console.log("Extend clicked once");

        fetch("/probation/extend/" + id, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                ).content,
            },
            body: JSON.stringify({
                months: parseInt(months),
            }),
        })
            .then((res) => res.json())
            .then((data) => {
                alert("Probation extended successfully");
                location.reload();
            })
            .catch((err) => {
                console.error("Extend error:", err);
            });
    }
});

document.addEventListener("click", function (e) {
    if (e.target.closest(".clearProbationBtn")) {
        let id = e.target.closest(".clearProbationBtn").dataset.id;

        if (!confirm("Are you sure you want to clear probation?")) return;

        fetch("/probation/clear/" + id, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                ).content,
                "Content-Type": "application/json",
            },
        })
            .then((res) => res.json())
            .then((data) => {
                alert("Probation cleared successfully");
                location.reload();
            })
            .catch((err) => console.error(err));
    }
});

document.addEventListener("DOMContentLoaded", function () {
    if (!$.fn.DataTable.isDataTable("#probationTable")) {
        $("#probationTable").DataTable({
            pageLength: 10,
            lengthChange: false,
            ordering: true,
            searching: true,
            info: true,
            autoWidth: false,
        });
    }
});
