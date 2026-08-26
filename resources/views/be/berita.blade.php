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
            <form id="form-create" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Berita</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Kategori</label>
                            <select name="id_kat" class="form-control">
                                <option value="">Pilih Kategori</option>
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->name }}</option>
                                @endforeach
                            </select>
                            <span class="text-danger error-text id_kat_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>Judul</label>
                            <input type="text" name="judul" class="form-control">
                            <span class="text-danger error-text judul_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control"></textarea>
                            <span class="text-danger error-text deskripsi_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>Gambar</label>
                            <input type="file" name="gambar" class="form-control">
                            <span class="text-danger error-text gambar_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>Published At</label>
                            <input type="date" name="published_at" class="form-control">
                            <span class="text-danger error-text published_at_error"></span>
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
            <form id="form-edit" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="berita_id" id="berita_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Berita</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Kategori</label>
                            <select name="id_kat" id="id_kat" class="form-control">
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->name }}</option>
                                @endforeach
                            </select>
                            <span class="text-danger error-text id_kat_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>Judul</label>
                            <input type="text" name="judul" id="judul" class="form-control">
                            <span class="text-danger error-text judul_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control"></textarea>
                            <span class="text-danger error-text deskripsi_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>Gambar</label>
                            <img id="preview_edit_gambar" src="" width="100" class="mb-2">
                            <input type="file" name="gambar" class="form-control">
                            <span class="text-danger error-text gambar_error"></span>
                        </div>
                        <div class="mb-3">
                            <label>Published At</label>
                            <input type="date" name="published_at" id="published_at" class="form-control">
                            <span class="text-danger error-text published_at_error"></span>
                        </div>
                        <div>
                            <p>Gambar Sebelumnya :</p>
                            <img id="preview_gambar" src="" width="200" style="display: none;">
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
    <table id="tbl_berita" class="table table-striped table-bordered" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Gambar</th>
                <th>Deskripsi</th>
                <th>Kategori</th>
                <th>Published At</th>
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
var tbl_berita = "{{ route('table_berita') }}";

$(document).ready(function () {
    var table = $('#tbl_berita').DataTable({
        processing: true,
        serverSide: true,
        ajax: tbl_berita,
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false, className: "text-center" },
            { data: 'judul', name: 'judul' },
            { data: 'gambar', name: 'gambar', orderable: false, searchable: false, className: "text-center" },
            { data: 'deskripsi', name: 'deskripsi' },
            { data: 'kategori', name: 'kategori' },
            { data: 'published_at', name: 'published_at' },
            { data: 'action', orderable: false, searchable: false, className: "text-center" },
        ]
    });
});

// Reset error
$('input, textarea, select').on('input change', function () {
    let fieldName = $(this).attr('name');
    $(this).removeClass('is-invalid');
    $('.' + fieldName + '_error').text('');
});

// AJAX Create
$('#form-create').submit(function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    $('.error-text').text('');

    $.ajax({
        type: "POST",
        url: "{{ route('berita.store') }}",
        data: formData,
        contentType: false,
        processData: false,
        success: function(res) {
            $('#modal-create').modal('hide');
            $('#form-create')[0].reset();
            $('#tbl_berita').DataTable().ajax.reload();

            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: res.message,
                timer: 2000,
                showConfirmButton: false
            });
        },
        error: function(err) {
            if(err.status === 422){
                $('.error-text').text('');
                $('input, textarea, select').removeClass('is-invalid');
                $.each(err.responseJSON.errors, function(key,value){
                    $('[name="'+key+'"]').addClass('is-invalid');
                    $('.'+key+'_error').text(value[0]);
                });
            }
        }
    });
});

// AJAX Edit modal
$('body').on('click', '.btn-edit', function () {
    let id = $(this).data('id');

    $('#form-edit')[0].reset();
    $('.error-text').text('');
    $('#form-edit input, #form-edit textarea, #form-edit select').removeClass('is-invalid');
    $('#preview_gambar').attr('src', '').hide();

    $.ajax({
        url: `/berita/${id}/edit`,
        type: 'GET',
        success: function(response) {
            $('#berita_id').val(response.data.id);
            $('#judul').val(response.data.judul);
            $('#deskripsi').val(response.data.deskripsi);
            $('#id_kat').val(response.data.id_kat);
            $('#published_at').val(response.data.published_at);

            if(response.data.gambar){
                $('#preview_gambar').attr('src', response.data.gambar).show();
            }

            $('#modal-edit').modal('show');
        }
    });
});

// AJAX Update
$('#form-edit').submit(function(e){
    e.preventDefault();
    let id = $('#berita_id').val();
    let formData = new FormData(this);
    formData.append('_method', 'PUT');

    $('.error-text').text('');

    $.ajax({
        type: "POST",
        url: `/berita/${id}`,
        data: formData,
        contentType: false,
        processData: false,
        success: function(res){
            $('#modal-edit').modal('hide');
            $('#form-edit')[0].reset();
            $('#tbl_berita').DataTable().ajax.reload();

            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: res.message,
                timer: 2000,
                showConfirmButton: false
            });
        },
        error: function(err){
            if(err.status === 422){
                $('.error-text').text('');
                $('input, textarea, select').removeClass('is-invalid');
                $.each(err.responseJSON.errors, function(key,value){
                    $('[name="'+key+'"]').addClass('is-invalid');
                    $('.'+key+'_error').text(value[0]);
                });
            }
        }
    });
});

// AJAX Delete
$('body').on('click', '.btn-delete', function(){
    let berita_id = $(this).data('id');
    let token = $("meta[name='csrf-token']").attr("content");

    Swal.fire({
        title: 'Apakah Kamu Yakin?',
        text: "Berita akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result)=>{
        if(result.isConfirmed){
            $.ajax({
                url: `/berita/${berita_id}`,
                type: "DELETE",
                data: { "_token": token },
                success: function(response){
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses!',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 2000
                    });
                    $('#tbl_berita').DataTable().ajax.reload();
                }
            });
        }
    });
});
</script>
@endpush
