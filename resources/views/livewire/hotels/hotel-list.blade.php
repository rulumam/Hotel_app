    <div>
                <!-- Main Content -->
                <div id="content">

                
                    <!-- End of Topbar -->

                    <!-- Begin Page Content -->
                    <div class="container-fluid">

                        <!-- Page Heading -->
                        <h1 class="h3 mb-4 mt-4 text-gray-800">Hotels</h1>

                    </div>
                    <!-- /.container-fluid -->
                    <div class="card shadow mb-4">
                            <div class="card-body">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                    <div class="col-6">
                                        <input type="text" class="form-control" placeholder="Search..." wire:model.live.debounce.300ms='search'>  
                                    </div>
                                    <a wire:navigate href="/hotels/create" class="btn btn-primary">Add Hotel</a>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Name</th>
                                                <th class="text-center">Address</th>
                                                <th class="text-center">Phone</th>
                                                <th class="text-center">Email</th>
                                                <th class="text-center">Check In Time</th>
                                                <th class="text-center">Check Out Time</th>
                                                <th class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($hotels as $hotel)
                                                
                                            <tr>
                                                <td class="text-center">{{ $hotel->name }}</td>
                                                <td class="text-center">{{ $hotel->address }}</td>
                                                <td class="text-center">{{ $hotel->phone }}</td>
                                                <td class="text-center">{{ $hotel->email }}</td>
                                                <td class="text-center">{{ $hotel->check_in_time }}</td>
                                                <td class="text-center">{{ $hotel->check_out_time }}</td>
                                                <td class="text-center"> 
                                                    <a href="/hotels/{{ $hotel->id }}/edit" class="btn btn-warning btn-sm mb-2">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button 
                                                    wire:click='delete({{ $hotel->id }})'
                                                    wire:confirm='Are you sure want to delete this hotel'
                                                    href="" class="btn btn-danger btn-sm mb-2">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{ $hotels->links() }}
                                </div>
                            </div>
                        </div>
                </div>
                <!-- End of Main Content -->
    </div>
