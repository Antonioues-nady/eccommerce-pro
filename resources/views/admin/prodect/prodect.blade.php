@extends('admin.measter')
@section('title')
    {{ __('admin_sidebar.Products') }}
@stop
@section('head')
    {{ __('admin_sidebar.Products') }}
@stop
@section('css')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}"> <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <!-- Theme style -->
<link rel="stylesheet" href="{{ asset('assets/dist/css/adminlte.min.css') }}">@stop
@section('content')



    <div class="card">
        <div class="card-header">
            <a href="{{ route('proudects.create') }}" class="btn btn-primary"> {{ __('admin_sidebar.create') }}
            </a>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            <table id="example1" class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('admin_sidebar.name') }}</th>
                        <th>{{ __('admin_sidebar.image') }}</th>
                        <th>{{ __('admin_sidebar.price') }}</th>
                        <th>{{ __('admin_sidebar.status') }}</th>
                        <th>{{ __('admin_sidebar.trend') }}</th>
                        <th>{{ __('admin_sidebar.category') }}</th>
                        <th>{{ __('admin_sidebar.Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0; ?>
                    @foreach ($proudects as $proudect)
                        <?php $i++; ?>
                        <tr>
                            <td>{{ $i }}</td>
                            <td>{{ $proudect->name }}</td>
                            <td><img src="{{ Storage::url($proudect->image) }}" alt="" class="rounded"
                                    width="100" height="100"></td>
                            <td>{{ $proudect->price }}</td>
                            <td>{{ $proudect->status == 1 ? 'Active' : 'Inactive' }}</td>
                            <td>{{ $proudect->trend == 1 ? 'Active' : 'Inactive' }}</td>
                            <td>{{ $proudect->category->name }}</td>
                            <td>
                                <a href="{{ route('proudects.edit', $proudect->id) }}" class="btn btn-primary">Edit</a>
                                <a href="{{ route('proudects.show', $proudect->id) }}" class="btn btn-info">Show</a>
                                @include('admin.includes.delete', [
                                    'type' => 'proudect',
                                    'data' => $proudect,
                                    'routes' => 'proudects.destroy',
                                ])
                            </td>
                        </tr>
                    @endforeach


                    </td>
                    </tr>

                </tbody>

            </table>
        </div>
        <!-- /.card-body -->
    </div>



@endsection
@section('js')
    <script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    <script>
        $(function() {
            $("#example1").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
            });
        });
    </script>
@stop
