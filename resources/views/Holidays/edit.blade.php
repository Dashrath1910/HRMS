<div class="modal fade" id="editHoliday" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="editHolidayForm">
                @csrf
                @method('PUT')

                <input type="hidden" id="edit_id">


                <div class="modal-header">
                    <h5 class="modal-title">Edit Holiday</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" id="edit_title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Holiday Date</label>
                        <input type="date" id="edit_date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea id="edit_description" class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select id="edit_status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    // EDIT BUTTON CLICK
    document.querySelectorAll(".editHoliday").forEach(button => {
        button.addEventListener("click", function () {
            let id = this.dataset.id;

            fetch("/holidays/" + id + "/edit")
                .then(res => res.json())
                .then(data => {
                    document.getElementById("edit_id").value = data.id;
                    document.getElementById("edit_title").value = data.title;
                    document.getElementById("edit_date").value = data.holiday_date;
                    document.getElementById("edit_description").value = data.description;
                    document.getElementById("edit_status").value = data.status;

                    let modal = new bootstrap.Modal(document.getElementById('editHoliday'));
                    modal.show();
                });
        });
    });

    // UPDATE FORM SUBMIT
    document.getElementById("editHolidayForm").addEventListener("submit", function (e) {
        e.preventDefault();

        let id = document.getElementById("edit_id").value;

        fetch("/holidays/" + id, {
            method: "PUT",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                title: document.getElementById("edit_title").value,
                holiday_date: document.getElementById("edit_date").value,
                description: document.getElementById("edit_description").value,
                status: document.getElementById("edit_status").value
            })
        })
        .then(res => res.json())
        .then(() => {
            location.reload();
        });
    });

});
</script>
