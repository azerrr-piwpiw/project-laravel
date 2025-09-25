@auth
<div class="main-sidebar sidebar-style-2 shadow-lg">
    <aside id="sidebar-wrapper" class="bg-gradient-to-b from-indigo-600 to-purple-700 text-white min-h-screen">
        <!-- Brand -->
        <div class="sidebar-brand py-6 text-center border-b border-white/20">
            <a href="{{ url('home') }}" class="text-2xl font-bold tracking-wide hover:text-yellow-300 transition">
                🚀 Azer Company
            </a>
        </div>

        <!-- Menu -->
        <ul class="sidebar-menu mt-6 px-2 space-y-2 text-sm">
            <li class="menu-header uppercase text-xs text-gray-300 tracking-wider">Dashboard</li>
            <li class="{{ Request::is('home') ? 'active' : '' }}">
                <a class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition {{ Request::is('home') ? 'bg-white/20' : '' }}" 
                   href="{{ url('home') }}">
                   <i class="fas fa-fire text-yellow-400"></i>
                   <span>Dashboard</span>
                </a>
            </li>

            <li class="menu-header uppercase text-xs text-gray-300 tracking-wider mt-4">Data</li>
            <li class="{{ Request::is('barang') ? 'active' : '' }}">
                <a class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition {{ Request::is('barang') ? 'bg-white/20' : '' }}" 
                   href="{{ url('barang') }}">
                   <i class="fas fa-box text-green-400"></i>
                   <span>Barang</span>
                </a>
            </li>
            <li class="{{ Request::is('kategori') ? 'active' : '' }}">
                <a class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition {{ Request::is('kategori') ? 'bg-white/20' : '' }}" 
                   href="{{ url('kategori') }}">
                   <i class="fas fa-th-large text-blue-400"></i>
                   <span>Kategori</span>
                </a>
            </li>
            <li class="{{ Request::is('pelanggan') ? 'active' : '' }}">
                <a class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition {{ Request::is('pelanggan') ? 'bg-white/20' : '' }}" 
                   href="{{ url('pelanggan') }}">
                   <i class="fas fa-user text-pink-400"></i>
                   <span>Pelanggan</span>
                </a>
            </li>
            <li class="{{ Request::is('supplier') ? 'active' : '' }}">
                <a class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition {{ Request::is('supplier') ? 'bg-white/20' : '' }}" 
                   href="{{ url('supplier') }}">
                   <i class="fas fa-store text-orange-400"></i>
                   <span>Supplier</span>
                </a>
            </li>
            <li class="{{ Request::is('pegawai') ? 'active' : '' }}">
                <a class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition {{ Request::is('pegawai') ? 'bg-white/20' : '' }}" 
                   href="{{ url('pegawai') }}">
                   <i class="fas fa-users text-teal-400"></i>
                   <span>Pegawai</span>
                </a>
            </li>
            <!-- @if(auth()->check()&& Auth::user()->role ==='admin') -->
            <li class="{{ Request::is('transaksi') ? 'active' : '' }}">
                <a class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition {{ Request::is('transaksi') ? 'bg-white/20' : '' }}" 
                   href="{{ url('transaksi') }}">
                   <i class="fas fa-exchange-alt text-red-400"></i>
                   <span>Transaksi</span>
                </a>
            </li>
            <!-- @endif -->
            <li class="{{ Request::is('activitylog') ? 'active' : '' }}">
                <a class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white/10 transition {{ Request::is('activitylog') ? 'bg-white/20' : '' }}" 
                   href="{{ url('activitylog') }}">
                   <i class="fas fa-clipboard-list text-red-400"></i>
                   <span>Activity Log</span>
                </a>
            </li>
        </ul>
    </aside>
</div>
@endauth
