<?php

namespace App\Livewire\Hotels;

use App\Models\Hotel;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

class HotelList extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    #[Title('Hotels')] 

    public $search;
    public function render()     
    {

        return view('livewire.hotels.hotel-list', [
            'hotels' => Hotel::where('address','LIKE','%'.$this->search.'%')->paginate(10)

        ]);
    }

    public function delete($id){
        $hotel = Hotel::find($id);
        $hotel->delete();
        return $this->redirect('/hotels',navigate:true);
    }

    public function updatingSearch() {
        $this->gotoPage(1);
    }
}

