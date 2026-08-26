@extends('backend')

@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid">
    <a href="javascript:void(0)" class="btn btn-success mb-2" data-bs-toggle="modal" data-bs-target="#modal-create">TAMBAH</a>

    <!-- Modal Create -->
    <div class="modal fade" id="modal-create" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="form-create">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Kategori</label>
                            <input type="text" name="name" class="form-control">
                            <span class="text-danger error-text name_error"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">SIMPAN</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="modal-edit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="form-edit">
                @csrf
                <input type="hidden" name="kategori_id" id="kategori_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Kategori</label>
                            <input type="text" name="name" id="name" class="form-control">
                            <span class="text-danger error-text name_error"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">UPDATE</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <table id="tbl_kategori" class="table table-striped table-bordered" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Action</th>
            </tr>
        </thead>
    </table>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

var tbl_kategori = "{{ route('table_kategori') }}";

$(document).ready(function(){
    // DataTable
    $('#tbl_kategori').DataTable({
        processing: true,
        serverSide: true,
        ajax: tbl_kategori,
        columns: [
            { data: 'DT_RowIndex', orderable:false, searchable:false, className:'text-center' },
            { data: 'name', name:'name' },
            { data: 'action', orderable:false, searchable:false, className:'text-center' }
        ]
    });
});

// Reset error
$('input').on('input change', function(){
    let field = $(this).attr('name');
    $(this).removeClass('is-invalid');
    $('.'+field+'_error').text('');
});

// Create
$('#form-create').submit(function(e){
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{ route('kategori.store') }}",
        data: formData,
        contentType: false,
        processData: false,
        success: function(res){
            $('#modal-create').modal('hide');
            $('#form-create')[0].reset();
            $('#tbl_kategori').DataTable().ajax.reload();
            Swal.fire('Berhasil','Kategori tersimpan','success');
        },
        error: function(err){
            if(err.status === 422){
                $.each(err.responseJSON.errors, function(key,value){
                    $('[name="'+key+'"]').addClass('is-invalid');
                    $('.'+key+'_error').text(value[0]);
                });
            }
        }
    });
});

// Edit modal
$('body').on('click','.btn-edit',function(){
    let id = $(this).data('id');
    $('#form-edit')[0].reset();
    $('.error-text').text('');
    $('#form-edit input').removeClass('is-invalid');

    $.ajax({
        url: `/kategori/${id}/edit`,
        type: 'GET',
        success: function(res){
            $('#kategori_id').val(res.data.id);
            $('#name').val(res.data.name);
            $('#modal-edit').modal('show');
        }
    });
});

// Update
$('#form-edit').submit(function(e){
    e.preventDefault();
    let id = $('#kategori_id').val();
    let formData = new FormData(this);
    formData.append('_method','PUT');

    $.ajax({
        type: "POST",
        url: `/kategori/${id}`,
        data: formData,
        contentType: false,
        processData: false,
        success: function(res){
            $('#modal-edit').modal('hide');
            $('#tbl_kategori').DataTable().ajax.reload();
            Swal.fire('Berhasil','Kategori diperbarui','success');
        },
        error: function(err){
            if(err.status === 422){
                $.each(err.responseJSON.errors, function(key,value){
                    $('[name="'+key+'"]').addClass('is-invalid');
                    $('.'+key+'_error').text(value[0]);
                });
            }
        }
    });
});

// Delete
$('body').on('click','.btn-delete',function(){
    let id = $(this).data('id');

    Swal.fire({
        title: 'Apakah Kamu Yakin?',
        text: "Kategori akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result)=>{
        if(result.isConfirmed){
            $.ajax({
                url: `/kategori/${id}`,
                type: "DELETE",
                success: function(res){
                    $('#tbl_kategori').DataTable().ajax.reload();
                    Swal.fire('Berhasil',res.message,'success');
                }
            });
        }
    });
});
</script>
@endpush
