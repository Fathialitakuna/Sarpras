import 'package:flutter/material.dart';
import '../data/api_serveice.dart';
import '../models/peminjaman_model.dart';
import '../layout/main_layout.dart'; // pastikan path ini benar

class PeminjamanScreen extends StatefulWidget {
  const PeminjamanScreen({super.key});

  @override
  State<PeminjamanScreen> createState() => _PeminjamanScreenState();
}

class _PeminjamanScreenState extends State<PeminjamanScreen> {
  late Future<List<PeminjamanModel>> futurePeminjaman;

  @override
  void initState() {
    super.initState();
    futurePeminjaman = ApiServeice.getPeminjaman();
  }

  @override
  Widget build(BuildContext context) {
    return MainLayout(
      title: 'Daftar Pinjaman',
      child: FutureBuilder<List<PeminjamanModel>>(
        future: futurePeminjaman,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          } else if (snapshot.hasError) {
            return Center(
              child: Text(
                'Error: ${snapshot.error}',
                style: const TextStyle(color: Colors.red),
              ),
            );
          } else if (!snapshot.hasData || snapshot.data!.isEmpty) {
            return const Center(child: Text('Tidak ada data'));
          } else {
            List<PeminjamanModel> products = snapshot.data!;

            return ListView.separated(
              padding: const EdgeInsets.all(12),
              itemCount: products.length,
              separatorBuilder: (context, index) => const SizedBox(height: 12),
              itemBuilder: (context, index) {
                PeminjamanModel p = products[index];
                return Card(
                  elevation: 3,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: ListTile(
                    contentPadding: const EdgeInsets.symmetric(
                      horizontal: 16,
                      vertical: 8,
                    ),
                    leading: CircleAvatar(
                      backgroundColor: Colors.teal.shade100,
                      child: Text(
                        p.code[0].toUpperCase(),
                        style: const TextStyle(
                          fontWeight: FontWeight.bold,
                          color: Colors.teal,
                        ),
                      ),
                    ),
                    title: Text(
                      p.code,
                      style: const TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                    subtitle: Text(
                      'Kategori: ${p.barang} | Stok: ${p.jumlah}',
                      style: const TextStyle(fontSize: 14),
                    ),
                    trailing: const Icon(
                      Icons.arrow_forward_ios,
                      size: 16,
                      color: Colors.grey,
                    ),
                    
                  ),
                );
              },
            );
          }
        },
      ),
    );
  }
}
