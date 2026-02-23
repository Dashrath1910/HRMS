@extends('layouts.main')
@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Holidays</h2>
        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#addHoliday">
            + Add Holiday
        </button>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($holidays as $holiday)
                        <tr>
                            <td><strong>{{ $holiday->title }}</strong></td>
                            <td>{{ $holiday->holiday_date->format('d M Y') }}</td>
                            <td>{{ $holiday->description }}</td>
                            <td>
                                @if ($holiday->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="javascript:void(0)" class="editHoliday me-2" data-id="{{ $holiday->id }}">
                                    <i class="fa fa-edit"></i>
                                </a>

                                <form action="{{ route('holidays.delete', $holiday->id) }}" method="POST"
                                    style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete holiday?')"
                                        style="border:none;background:none;color:red">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>


                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>

    @include('holidays.add')
    <!-- resources/views/holidays/add.blade.php -->
    <div class="modal fade" id="addHoliday">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('holidays.store') }}">
                    @csrf

                    <div class="modal-header">
                        <h5>Add Holiday</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input name="title" class="form-control mb-2" placeholder="Title">
                        <input type="date" name="holiday_date" class="form-control mb-2">
                        <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('holidays.edit')
    <!-- resources/views/holidays/edit.blade.php -->
    <div class="modal fade" id="editHoliday">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="editHolidayForm">
                    @csrf
                    <input type="hidden" id="edit_id">

                    <div class="modal-header">
                        <h5>Edit Holiday</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input id="edit_title" class="form-control mb-2">
                        <input type="date" id="edit_date" class="form-control mb-2">
                        <textarea id="edit_description" class="form-control mb-2"></textarea>

                        <select id="edit_status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        $('.editHoliday').click(function() {
            let id = $(this).data('id');

            $.get('/holidays/' + id + '/edit', function(data) {
                $('#edit_id').val(data.id);
                $('#edit_title').val(data.title);
                $('#edit_date').val(data.holiday_date);
                $('#edit_description').val(data.description);
                $('#edit_status').val(data.status);
                $('#editHoliday').modal('show');
            });
        });

        $('#editHolidayForm').submit(function(e) {
            e.preventDefault();

            let id = $('#edit_id').val();

            $.ajax({
                url: '/holidays/' + id, // ✅ correct route
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    _method: 'PUT', // ✅ method spoofing
                    title: $('#edit_title').val(),
                    holiday_date: $('#edit_date').val(),
                    description: $('#edit_description').val(),
                    status: $('#edit_status').val(),
                },
                success: function() {
                    location.reload();
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert('Update failed');
                }
            });
        });
    </script>
@endsection
