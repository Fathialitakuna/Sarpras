import 'package:flutter/material.dart';
import '../data/api_serveice.dart';
import '../models/peminjaman_model.dart';
import '../models/pengembalian_model.dart';
import '../layout/main_layout.dart'; // pastikan path ini benar

class PengembalianScreen extends StatefulWidget {
  const PengembalianScreen({super.key});

  @override
  State<PengembalianScreen> createState() => _PengembalianScreenState();
}

class _PengembalianScreenState extends State<PengembalianScreen> {
  late Future<List<PengembalianModel>> futurePengembalian;

  @override
  void initState() {
    super.initState();
    futurePengembalian = ApiServeice.getPengembalian();
  }

  @override
  Widget build(BuildContext context) {
    return MainLayout(
      title: 'Daftar Pengembalian',
      child: FutureBuilder<List<PengembalianModel>>(
        future: futurePengembalian,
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
            List<PengembalianModel> products = snapshot.data!;

            return ListView.separated(
              padding: const EdgeInsets.all(12),
              itemCount: products.length,
              separatorBuilder: (context, index) => const SizedBox(height: 12),
              itemBuilder: (context, index) {
                PengembalianModel p = products[index];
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
                      'Peminjam: ${p.peminjam} ${p.code_peminjam} | Tanggal Pengembalian: ${p.tanggal_pengembalian}',//
                      style: const TextStyle(fontSize: 14),
                    ),
                    trailing: const Icon(
                      Icons.arrow_forward_ios,
                      size: 16,
                      color: Colors.grey,
                    ),
                    // onTap: () {
                    //   print('detail barang');
                    //   Navigator.pushNamed(context, '/form_peminjaman');
                    // },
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
