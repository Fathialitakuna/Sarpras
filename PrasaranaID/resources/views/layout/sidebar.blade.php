<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="{{ asset('style/sidebar.css') }}">
  <title>Document</title>
  @yield('css.form')
  @yield('css.table')
  @yield('css.register')
</head>
<body>
  <div style="display: flex;">
    <!-- Side Bar -->
    <div class="sidebar" style="border: 1px;">
      <div class="text-2xl font-bold text-blue-600 mb-10">
      </div>
      <nav class="space-y-4">
        <a href="#" class="block text-gray-700 hover:text-blue-600">🏠 Dashboard</a>
        <a  href="{{ route('table_user') }}" class="block text-gray-700 hover:text-blue-600">📁 Data User</a>
        <a  href="{{ route('barang') }}" class="block text-gray-700 hover:text-blue-600">📁 Data Barang</a>
        <a  href="{{ route('table_category') }}" class="block text-gray-700 hover:text-blue-600">📁 Data Category</a>
        <a  href="{{ route('peminjaman.table_peminjaman') }}" class="block text-gray-700 hover:text-blue-600">📁 Data Peminjaman</a>
        <a  href="{{ route('pengembalian.index') }}" class="block text-gray-700 hover:text-blue-600">📁 Data Pengembalian</a>
        <a href="#" class="block text-gray-700 hover:text-blue-600">🧾 Reports</a>
        <a href="#" class="block text-gray-700 hover:text-blue-600">⚙️ Settings</a>
        <button form="logout-form" type="submit" class="block text-red-500 hover:text-red-700">🚪 Logout</a>
        <form id="logout-form" action="{{ route('logout') }}" method="post">
          @csrf
          @method('DELETE')
        </form>
      </nav>
    </div>
  
    <!-- Main Content -->
    <div style="width: 100%;">
      @yield('register')
      @yield('tableuser')
      @yield('edituser')
      @yield('upbarang')
      @yield('tablebarang')
      @yield('editbarang')
      @yield('upcategory')
      @yield('tablecategory')
      @yield('editcategory')
      @yield('peminjaman')
      @yield('tablepeminjaman')
      @yield('editpeminjaman')
      @yield('pengembalian')
      @yield('tablepengembalian')
    </div>
  </div>
</body>
  @yield('javacript')
</html>


