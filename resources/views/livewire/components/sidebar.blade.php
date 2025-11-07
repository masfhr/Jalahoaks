<!-- Main Sidebar Container -->
<aside class="main-sidebar main-sidebar-custom sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="" class="brand-link">
        <img src="https://jalahoaks.jakarta.go.id/apps/dashboard/ASSETS/v2/dist/img/AdminLTELogo.png"
            alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Jakarta Lawan Hoaks</span>
    </a>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                @if (Auth::user()->avatar != null)
                <img src="{{ Auth::user()->avatar }}" class="img-circle elevation-2" alt="User Image">
                @else
                <img src="{{ asset('admin/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2"
                    alt="User Image">
                @endif
            </div>
            <div class="info">
                <a href="{{ route('admin.dashboard') }}" class="d-block">{{ Auth::user()->name }}</a>
            </div>
        </div>
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item menu-is-opening menu-open">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-vote-yea"></i>
                        <p>
                            Master Laporan
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview" style="font-size: 12px;">
                        <li class="nav-item">
                            <a href="{{ route('admin.laporan-hoaks.index') }}"
                                class="nav-link {{ request()->is('admin/laporan-hoaks*') ? 'active' : ''}}">
                                <i class="nav-icon fas fa-th"></i>
                                <p>Laporan Hoaks <span class="badge badge-danger right">{{ $LaporanHoaksCount }}</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('admin.jawaban-klarifikasi-penjelasan.index')}}"
                                class="nav-link {{ Request::segment(2) == 'jawaban-klarifikasi-penjelasan' ? 'active' : ''}}">
                                <i class="nav-icon fas fa-edit"></i>
                                <p>Input Hasil Klarifikasi Hoaks <span class="badge badge-danger right">{{ $JawabanKlarifikasiCount }}</span></p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.jawaban-klarifikasi-kesimpulan.index') }}"
                                class="nav-link {{ Request::segment(2) == 'jawaban-klarifikasi-kesimpulan' ? 'active' : ''}}">
                                <i class="nav-icon fas fa-folder"></i>
                                <p>Draft Jawban Klarifikasi (Kesimpulan & Link Jawaban) <span
                                        class="badge badge-danger right">{{ $InputKesimpulanCount }}</span></p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.materi-konten.index') }}"
                                class="nav-link {{ Request::segment(2) == 'materi-konten' ? 'active' : ''}}">
                                <i class="nav-icon fas fa-file-word"></i>
                                <p>Draft Materi Konten <span class="badge badge-danger right">{{ $InputMateriKontenCount }}</span></p>
                            </a>
                        </li>
                        <li @class(['nav-item', 'd-none'=> !(\Auth::user()->can('verifikasi-editor'))])>
                            <a href="{{ route('admin.verification-editor.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-spell-check"></i>
                                <p>Verifikasi Editor <span class="badge badge-danger right">{{ $VerifikasiEditorCount }}</span></p>
                            </a>
                        </li>
                        <li @class(['nav-item', 'd-none'=> !(\Auth::user()->can('verifikasi-staff'))])>
                            <a href="{{ route('admin.verification-staff.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-user-check"></i>
                                <p>Verifikasi Staff <span class="badge badge-danger right">{{ $VerifikasiStaffCount }}</span></p>
                            </a>
                        </li>
                        <li @class(['nav-item', 'd-none'=> !(\Auth::user()->can('verifikasi-kasie'))])>
                            <a href="{{ route('admin.verification-kasie.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-user-check"></i>
                                <p>Verifikasi Kepala Seksi <span class="badge badge-danger right">{{ $VerifikasiKasieCount }}</span></p>
                            </a>
                        </li>
                        </li>
                        <li @class([
                            'nav-item',
                            'd-none'=> !(\Auth::user()->hasRole('design') || !(Auth::user()->hasRole('admin') || Auth::user()->hasRole('kasie'))),
                            'menu-is-opening menu-open' => request()->is('admin/design-template-laporan*')])>
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-image"></i>
                                <p>
                                    Template Laporan Publish
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('admin.design-template-laporan.index', ['type' => 'hoaks']) }}"
                                        class="nav-link {{ request()->is('admin/design-template-laporan/hoaks*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Hoaks <span class="badge badge-danger right">{{ $InputDesignHoaksCount }}</span></p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.design-template-laporan.index', ['type' => 'fakta']) }}"
                                        class="nav-link {{ request()->is('admin/design-template-laporan/fakta*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Fakta <span class="badge badge-danger right">{{ $InputDesignFaktaCount }}</span></p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.design-template-laporan.index', ['type' => 'klarifikasi'])}}"
                                        class="nav-link {{ request()->is('admin/design-template-laporan/klarifikasi*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Klarifikasi <span class="badge badge-danger right">{{ $InputDesignKlarifikasiCount }}</span></p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li @class(['nav-item', 'd-none'=> !(\Auth::user()->can('verifikasi-kasie'))])>
                            <a href="{{ route('admin.verification-design.index') }}"
                                class="nav-link {{ request()->is('admin/verification-design*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-check-double"></i>
                                <p>Verifikasi Akhir Kepala Seksi <span class="badge badge-danger right">{{$VerifikasiDesignCount}}</span></p>
                            </a>
                        </li>
                        {{-- <li @class([ 'nav-item' ,
                        'menu-is-opening menu-open'=> request()->is('admin/verification-design*')
                            ])>
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-newspaper"></i>
                                <p>
                                    Laporan Hoaks Terverifikasi
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('admin.verification-design.index', ['type' => 'hoaks']) }}"
                                        class="nav-link {{ request()->is('admin/verification-design*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Publish <span class="badge badge-danger right">{{$VerifikasiDesignCount}}</span></p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Private <span class="badge badge-danger right">0</span></p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-newspaper"></i>
                                <p>
                                    Laporan Fakta Terverifikasi
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Publish <span class="badge badge-danger right">0</span></p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Private <span class="badge badge-danger right">0</span></p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-newspaper"></i>
                                <p>
                                    Laporan Klarifikasi Terverifikasi
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Publish <span class="badge badge-danger right">0</span></p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Private <span class="badge badge-danger right">0</span></p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-newspaper"></i>
                                <p>
                                    Laporan Opini Terverifikasi
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Publish <span class="badge badge-danger right">0</span></p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Private <span class="badge badge-danger right">0</span></p>
                                    </a>
                                </li>
                            </ul>
                        </li> --}}
                    </ul>
                </li>
                <li class="nav-item menu-is-opening menu-open">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-th"></i>
                        <p>
                            Master Literasi
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview" style="font-size: 12px;">
                        <li class="nav-item">
                            <a href="{{ route('admin.literasi.index') }}"
                                class="nav-link {{ request()->is('admin/literasi*') ? 'active' : ''}}">
                                <i class="nav-icon fas fa-newspaper"></i>
                                <p>Literasi <span class="badge badge-danger right">0</span>
                                </p>
                            </a>
                        </li>
                    </ul>
                </li>

                @role('admin')
                <li class="nav-item">
                    <a href="{{ route('admin.user.index') }}"
                        class="nav-link {{ Route::is('admin.user.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user"></i>
                        <p>Users
                            <span class="badge badge-info right">{{ $userCount }}</span>
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.role.index') }}"
                        class="nav-link {{ Route::is('admin.role.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-tag"></i>
                        <p>Role
                            <span class="badge badge-success right">{{ $RoleCount }}</span>
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.permission.index') }}"
                        class="nav-link {{ Route::is('admin.permission.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-hat-cowboy"></i>
                        <p>Permission
                            <span class="badge badge-danger right">{{ $PermissionCount }}</span>
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.category.index') }}"
                        class="nav-link {{ Route::is('admin.category.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-list-alt"></i>
                        <p>Category
                            <span class="badge badge-warning right">{{ $CategoryCount }}</span>
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.subcategory.index') }}"
                        class="nav-link {{ Route::is('admin.subcategory.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-list"></i>
                        <p>Sub Category
                            <span class="badge badge-secondary right">{{ $SubCategoryCount }}</span>
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.collection.index') }}"
                        class="nav-link {{ Route::is('admin.collection.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-pdf"></i>
                        <p>Collection
                            <span class="badge badge-primary right">{{ $CollectionCount }}</span>
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.product.index') }}"
                        class="nav-link {{ Route::is('admin.product.index') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-th"></i>
                        <p>Products
                            <span class="badge badge-warning right">{{ $ProductCount }}</span>
                        </p>
                    </a>
                </li>
                @endrole
                <li class="nav-item">
                    <a href="{{ route('admin.profile.edit') }}"
                        class="nav-link {{ Route::is('admin.profile.edit') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-id-card"></i>
                        <p>Profile</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    <!-- /.sidebar -->
    <div class="sidebar-custom">
        <button wire:click="refreshData" class="btn btn-block btn-success" id="refresh-sidebar">Refresh</button>
    </div>
</aside>
