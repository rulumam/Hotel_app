    <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
  
                <div class="card shadow mb-4">
                        <div class="card-body">
                        <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-primary">Create Hotel</h6>
                            </div>
                        </div>

        
            <div class="card">
          <div class="card-body">
            <h5 class="card-title">Create Hotel</h5>    
        
            <form wire:submit.prevent="create">
              <div class="mb-3">
                <label class="form-label">Nama Hotel</label>
                <input type="text" class="form-control" wire:model="name" placeholder="Masukkan nama hotel"> 
              </div>
        
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" wire:model="email">
              </div>
        
              <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" wire:model="phone">    
              </div>
        
              <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea class="form-control" wire:model="address" rows="3"></textarea>
              </div>
        
              <div class="mb-3">
                <label class="form-label">Stars</label>
                <input type="number" class="form-control" wire:model="stars" min="1" max="5">
              </div>
        
              <div class="mb-3">
                <label class="form-label">Check In Time</label>
                <input class="form-control" wire:model="check_in_time" type="datetime-local">
              </div>
        
              <div class="mb-3">
                <label class="form-label">Check Out Time</label>
                <input class="form-control" wire:model="check_out_time" type="datetime-local">
              </div>
        
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-2"></i> Simpan
              </button>
            </form>
          </div>
        </div>
        
        
                    <!-- End of Main Content -->