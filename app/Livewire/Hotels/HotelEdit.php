<?php

namespace App\Livewire\Hotels;

use App\Models\Hotel;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;

#[Title('Edit Hotel')]
class HotelEdit extends Component
{
    public $hotel; // ⬅️ penting: tambahkan ini agar $this->hotel bisa dipakai

    #[Validate('required', message: 'Nama hotel harus diisi')]
    #[Validate('min:3', message: 'Nama minimal 3 karakter')]
    public $name;

    #[Validate('required', message: 'Nomor telepon harus diisi')]
    public $phone;

    #[Validate('required|email', message: 'Email tidak valid')]
    public $email;

    #[Validate('required', message: 'Alamat harus diisi')]
    public $address;

    #[Validate('required|numeric', message: 'Bintang harus angka')]
    public $stars;

    #[Validate('required', message: 'Waktu check-in harus diisi')]
    public $check_in_time;

    #[Validate('required', message: 'Waktu check-out harus diisi')]
    public $check_out_time;

    // ambil data hotel berdasarkan id
    public function mount($id)
    {
        // ⬅️ perbaiki: simpan model ke properti $this->hotel
        $this->hotel = Hotel::findOrFail($id);

        // isi semua properti dari model
        $this->name = $this->hotel->name;
        $this->phone = $this->hotel->phone;
        $this->email = $this->hotel->email;
        $this->address = $this->hotel->address;
        $this->stars = $this->hotel->stars;
        $this->check_in_time = $this->hotel->check_in_time;
        $this->check_out_time = $this->hotel->check_out_time;
    }

    // update data hotel
    public function update()
    {
        $this->validate();

        // ⬅️ perbaiki: update model yang sudah disimpan di $this->hotel
        $this->hotel->update([
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'stars' => $this->stars,
            'check_in_time' => $this->check_in_time,
            'check_out_time' => $this->check_out_time,
        ]);

        session()->flash('success', 'Data hotel berhasil diperbarui!');
        return $this->redirect('/hotels', navigate: true);
    }

    public function render()
    {
        return view('livewire.hotels.hotel-edit');
    }
}
