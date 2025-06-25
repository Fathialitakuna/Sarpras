import 'package:apk_prasarana/pages/pengembalian.dart';
import 'package:flutter/material.dart';
import './pages/login.dart';
import './pages/barang.dart';
import './pages/form_peminjaman.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import './pages/form_pengembalian.dart';
import './pages/peminjaman.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  // This widget is the root of your application.
  @override
  Widget build(BuildContext context) {
    return ProviderScope(
      child: MaterialApp(
      title: 'Flutter Demo',
      theme: ThemeData(
     
        colorScheme: ColorScheme.fromSeed(seedColor: Colors.deepPurple),
      ),
      initialRoute: '/',
      routes: {
        '/' : (context) => LoginPage(),
        '/barang' : (context) => ProductListScreen(),
        '/form_peminjaman' : (context) => FormPeminjaman(),
        '/form_pengembalian' : (context) => FormPengembalian(),
        '/peminjaman': (context) => PeminjamanScreen(),
        '/pengembalian': (context) => PengembalianScreen(),
      },
      // home: ProductListScreen()
      ),
    );
  }
}
