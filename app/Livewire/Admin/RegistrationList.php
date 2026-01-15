<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Pendaftaran;
use Livewire\Attributes\On;

class RegistrationList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $filterJenjang = '';
    public $filterStatus = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public function mount()
    {
        $this->search = request('search', '');
        $this->filterJenjang = request('filterJenjang', '');
        $this->filterStatus = request('filterStatus', '');
        $this->sortField = request('sortField', 'created_at');
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function render()
    {
        \Log::info('Render called', [
            'search' => $this->search,
            'filterJenjang' => $this->filterJenjang,
            'filterStatus' => $this->filterStatus,
        ]);

        $query = Pendaftaran::with(['pesertaDidik', 'konfirmasiPemberkasan.relasiId', 'user']);

        // Search
        if (!empty($this->search)) {
            $searchTerm = trim($this->search);
            \Log::info('Applying search filter', ['searchTerm' => $searchTerm]);
            $query->where(function($q) use ($searchTerm) {
                $q->where('no_peserta', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('pesertaDidik', function($q2) use ($searchTerm) {
                      $q2->where('nama_lengkap', 'like', '%' . $searchTerm . '%')
                         ->orWhere('nomer_nik', 'like', '%' . $searchTerm . '%');
                  })
                  ->orWhereHas('user', function($q3) use ($searchTerm) {
                      $q3->where('nama', 'like', '%' . $searchTerm . '%');
                  });
            });
        }

        // Filter by jenjang
        if (!empty($this->filterJenjang)) {
            \Log::info('Applying jenjang filter', ['jenjang' => $this->filterJenjang]);
            $query->where('jenjang_pendidikan', $this->filterJenjang);
        }

        // Filter by status
        if (!empty($this->filterStatus)) {
            \Log::info('Applying status filter', ['status' => $this->filterStatus]);
            $query->whereHas('konfirmasiPemberkasan', function($q) {
                $q->where('status', $this->filterStatus);
            });
        }

        // Sorting
        if ($this->sortField === 'nama') {
            $query->leftJoin('peserta_didik', 'pendaftaran.id', '=', 'peserta_didik.pendaftaran_id')
                  ->select('pendaftaran.*')
                  ->orderBy('peserta_didik.nama_lengkap', $this->sortDirection);
        } else {
            $query->orderBy($this->sortField, $this->sortDirection);
        }

        $pendaftaran = $query->paginate(10);
        
        \Log::info('Query result', ['count' => $pendaftaran->count(), 'total' => $pendaftaran->total()]);

        return view('livewire.admin.registration-list', [
            'pendaftaran' => $pendaftaran,
        ]);
    }
}
