import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../pages/barang.dart';
import '../layout/main_layout.dart';
import '../models/peminjaman_model.dart';
import '../data/api_serveice.dart';

class FormPengembalian extends StatefulWidget {
  const FormPengembalian({super.key});

  @override
  State<FormPengembalian> createState() => _FormPengembalianState();
}

class _FormPengembalianState extends State<FormPengembalian> {
  final _formKey = GlobalKey<FormState>();

  final TextEditingController codeController = TextEditingController();
  final TextEditingController tanggalPengembalianController = TextEditingController();
  final TextEditingController kondisiController = TextEditingController();

  int? selectedPeminjamanId;
  List<PeminjamanModel> peminjamanList = [];

  @override
  void initState() {
    super.initState();
    loadDropdownData();
  }

  Future<void> loadDropdownData() async {
    peminjamanList = await ApiServeice.getPeminjaman();
    setState(() {});
  }

  Future<void> _selectDate(BuildContext context) async {
    DateTime initialDate = DateTime.now();
    if (tanggalPengembalianController.text.isNotEmpty) {
      try {
        initialDate = DateFormat('yyyy-MM-dd').parse(tanggalPengembalianController.text);
      } catch (_) {}
    }

    final date = await showDatePicker(
      context: context,
      initialDate: initialDate,
      firstDate: DateTime(2020),
      lastDate: DateTime(2100),
    );

    if (date != null) {
      tanggalPengembalianController.text = DateFormat('yyyy-MM-dd').format(date);
    }
  }

void _submit() async {
  if (_formKey.currentState!.validate()) {
    final success = await ApiServeice.createPengembalian(
      codeController.text,
      selectedPeminjamanId!,
      tanggalPengembalianController.text,
      kondisiController.text,
    );

    if (success) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Pengembalian berhasil disimpan')),
      );
      Navigator.pushReplacement(
        context,
        MaterialPageRoute(builder: (context) => const ProductListScreen()),
      );
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Gagal menyimpan pengembalian')),
      );
    }
  }
}


  @override
  Widget build(BuildContext context) {
    return MainLayout(
      title: 'Form Pengembalian',
      child: Container(
        color: Colors.teal[200],
        width: double.infinity,
        child: Center(
          child: SingleChildScrollView(
            child: Padding(
              padding: const EdgeInsets.all(24.0),
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  const Text(
                    "Pengembalian",
                    style: TextStyle(
                      fontSize: 30,
                      fontWeight: FontWeight.bold,
                      letterSpacing: 4,
                      color: Colors.white,
                    ),
                  ),
                  const SizedBox(height: 4),
                  const Text(
                    "Silakan Mengisi Form Pengembalian",
                    style: TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.bold,
                      letterSpacing: 4,
                      color: Colors.white,
                    ),
                  ),
                  const SizedBox(height: 20),
                  Container(
                    padding: const EdgeInsets.all(15),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(16),
                    ),
                    child: Form(
                      key: _formKey,
                      child: Column(
                        children: [
                          TextFormField(
                            controller: codeController,
                            decoration: InputDecoration(
                              labelText: 'Kode Pengembalian',
                              hintText: 'Contoh: KMB001',
                              border: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(12),
                              ),
                            ),
                            validator: (value) =>
                                value!.isEmpty ? 'Kode wajib diisi' : null,
                          ),
                          const SizedBox(height: 10),

                          DropdownButtonFormField<int>(
                            value: selectedPeminjamanId,
                            decoration: InputDecoration(
                              labelText: 'Pilih Peminjaman',
                              border: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(12),
                              ),
                            ),
                            items: peminjamanList.map((peminjaman) {
                              return DropdownMenuItem<int>(
                                value: peminjaman.id,
                                child: Text("${peminjaman.code} - ${peminjaman.borrower_name}"),
                              );
                            }).toList(),
                            onChanged: (value) {
                              setState(() {
                                selectedPeminjamanId = value;
                              });
                            },
                            validator: (value) =>
                                value == null ? 'Harus memilih peminjaman' : null,
                          ),

                          const SizedBox(height: 10),
                          TextFormField(
                            controller: tanggalPengembalianController,
                            readOnly: true,
                            onTap: () => _selectDate(context),
                            decoration: InputDecoration(
                              labelText: 'Tanggal Pengembalian',
                              border: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(12),
                              ),
                            ),
                            validator: (value) =>
                                value!.isEmpty ? 'Tanggal wajib diisi' : null,
                          ),

                          const SizedBox(height: 10),
                          TextFormField(
                            controller: kondisiController,
                            maxLines: 2,
                            decoration: InputDecoration(
                              labelText: 'Kondisi Barang',
                              border: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(12),
                              ),
                            ),
                            validator: (value) =>
                                value!.isEmpty ? 'Kondisi harus diisi' : null,
                          ),

                          const SizedBox(height: 20),
                          ElevatedButton(
                            style: ElevatedButton.styleFrom(
                              backgroundColor: Colors.teal[400],
                              foregroundColor: Colors.white,
                              padding: const EdgeInsets.symmetric(
                                  horizontal: 30, vertical: 16),
                            ),
                            onPressed: _submit,
                            child: const Text("Submit"),
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }
}
