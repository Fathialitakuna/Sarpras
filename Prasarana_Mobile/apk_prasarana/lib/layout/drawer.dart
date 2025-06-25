import 'package:flutter/material.dart';
//ini adalah tampilan drawer untuk navbar

class DrawerMenu extends StatelessWidget {
  const DrawerMenu({super.key});

  @override
  Widget build(BuildContext context) {
    // TODO: implement build
    return Drawer(
      child: ListView(
        children: [
          const DrawerHeader(
            decoration: BoxDecoration(color: Colors.teal),
            child: Text(
              'Menu Utama',
              style: TextStyle(color: Colors.white, fontSize: 20),
            ),
          ),
          ListTile(
            leading: const Icon(Icons.home),
            title: const Text('Barang'),
            onTap: () => Navigator.pushNamed(context, '/barang'),
          ),

            // ExpansionTile(
            //   leading: const Icon(Icons.folder),
            //   title: const Text('Master Data'),
            //   children: [
                ListTile(
                  leading: const Icon(Icons.pages),
                  title: const Text('Peminjaman Form'),
                  onTap: () => Navigator.pushNamed(context, '/form_peminjaman'),
                ),
                ListTile(
                  leading: const Icon(Icons.pages),
                  title: const Text('Peminjaman'),
                  onTap: () => Navigator.pushNamed(context, '/peminjaman'),
                ),
                 ListTile(
                  leading: const Icon(Icons.pages),
                  title: const Text('Form Pengembalian'),
                  onTap: () => Navigator.pushNamed(context, '/form_pengembalian'),
                ),
                 ListTile(
                  leading: const Icon(Icons.pages),
                  title: const Text('Pengembalian'),
                  onTap: () => Navigator.pushNamed(context, '/pengembalian'),
                ),
                //jika ingin menambahkan halaman baru copy dari LisTile sampai tutup, dan jangan lupa
                //tambahkan di main.dart
              ],
            ),
          // ],
 
 
      // ),
    );
  }
}