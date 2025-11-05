<?php

namespace App\Http\Livewire\Components;

use App\Models\Category;
use App\Models\Collection;
use App\Models\LaporanHoaks;
use App\Models\Product;
use App\Models\SubCategory;
use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Livewire\Attributes\On; // <-- JANGAN LUPA IMPORT

class Sidebar extends Component
{
    public $userCount;
    public $RoleCount;
    public $PermissionCount;
    public $CategoryCount;
    public $SubCategoryCount;
    public $CollectionCount;
    public $ProductCount;
    public $LaporanHoaksCount;
    public $JawabanKlarifikasiCount;
    public $InputKesimpulanCount;
    public $InputMateriKontenCount;
    public $VerifikasiEditorCount;
    public $VerifikasiStaffCount;
    public $VerifikasiKasieCount;
    public $InputDesignHoaksCount;
    public $InputDesignFaktaCount;
    public $InputDesignKlarifikasiCount;
    public $VerifikasiDesignCount;
    public $VerifikasiAkhirKasieCount;

    protected $listeners = ['refreshSidebar' => 'refreshData'];

    public function mount()
    {
        $this->refreshData();
    }

    #[On('ajax-sukses')]
    public function refreshData()
    {
        $this->userCount = User::count();
        $this->RoleCount = Role::count();
        $this->PermissionCount = Permission::count();
        $this->CategoryCount = Category::count();
        $this->SubCategoryCount = SubCategory::count();
        $this->CollectionCount = Collection::count();
        $this->ProductCount = Product::count();

        $this->LaporanHoaksCount = LaporanHoaks::inputLaporan()->count();
        $this->JawabanKlarifikasiCount = LaporanHoaks::InputPenjelasan()->count();
        $this->InputKesimpulanCount = LaporanHoaks::InputKesimpulan()->count();
        $this->InputMateriKontenCount = LaporanHoaks::InputMateriKonten()->count();
        $this->VerifikasiEditorCount = LaporanHoaks::SubmitEditor()->count();
        $this->VerifikasiStaffCount = LaporanHoaks::SubmitStaff()->count();
        $this->VerifikasiKasieCount = LaporanHoaks::SubmitKasie()->count();

        $this->VerifikasiAkhirKasieCount = LaporanHoaks::VerifikasiAkhirKasie()->count();

        $this->InputDesignHoaksCount = LaporanHoaks::InputDesignHoaks()->count();
        $this->InputDesignFaktaCount = LaporanHoaks::InputDesignFakta()->count();
        $this->InputDesignKlarifikasiCount = LaporanHoaks::InputDesignKlarifikasi()->count();

        $this->VerifikasiDesignCount = LaporanHoaks::VerifikasiDesign()->count();
    }

    public function render()
    {
        return view('livewire.components.sidebar');
    }
}
