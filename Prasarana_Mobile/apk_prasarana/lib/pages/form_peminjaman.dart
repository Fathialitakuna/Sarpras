import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../layout/main_layout.dart';
import '../data/api_serveice.dart';
import '../models/barang_model.dart';
import '../pages/peminjaman.dart';


class FormPeminjaman extends StatefulWidget {
  const FormPeminjaman({super.key});

  @override
  State<FormPeminjaman> createState() => _FormPeminjaman();
}

class _FormPeminjaman extends State<FormPeminjaman> {
  final _formKey = GlobalKey<FormState>();
  final TextEditingController codeController = TextEditingController();
  final TextEditingController borrowerNameController = TextEditingController();
  int? selectedBarangId;
  List<BarangModel> barangList = [];
  final TextEditingController jumlahController = TextEditingController();
  final TextEditingController borrowDateController = TextEditingController();
  final TextEditingController lokasiController = TextEditingController();
  final TextEditingController returnDateController = TextEditingController();

  @override
  void initState() {
    super.initState();
    loadDropdownData();
  }

  Future<void> loadDropdownData() async {
    barangList = await ApiServeice.getBarang();
    setState(() {});
  }

  Future<void> _selectDate(BuildContext context, TextEditingController controller) async {
    DateTime initialDate = DateTime.now();
    if (controller.text.isNotEmpty) {
      try {
        initialDate = DateFormat('yyyy-MM-dd').parse(controller.text);
      } catch (_) {}
    }

    DateTime? date = await showDatePicker(
      context: context,
      initialDate: initialDate,
      firstDate: DateTime(2020),
      lastDate: DateTime(2100),
    );
    if (date != null) {
      controller.text = DateFormat('yyyy-MM-dd').format(date);
    }
  }

  bool _validateDates() {
    if (borrowDateController.text.isEmpty || returnDateController.text.isEmpty) {
      return true; // Validator sudah cek kosong
    }
    try {
      DateTime borrowDate = DateFormat('yyyy-MM-dd').parse(borrowDateController.text);
      DateTime returnDate = DateFormat('yyyy-MM-dd').parse(returnDateController.text);
      if (returnDate.isBefore(borrowDate)) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Tanggal pengembalian harus sama atau setelah tanggal peminjaman')),
        );
        return false;
      }
    } catch (e) {
      // Format tanggal tidak valid
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Format tanggal tidak valid')),
      );
      return false;
    }
    return true;
  }

  Future<void> submitForm() async {
    if (_formKey.currentState!.validate() && selectedBarangId != null) {
      if (!_validateDates()) return;

      final response = await ApiServeice.createPeminjaman(
        codeController.text.trim(),
        borrowerNameController.text.trim(),
        selectedBarangId!,
        int.parse(jumlahController.text.trim()),
        borrowDateController.text.trim(),
        lokasiController.text.trim(),
        returnDateController.text.trim(),
      );

      if (response) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text("Data berhasil diinput")),
        );
        Navigator.pushReplacement(
          context,
          MaterialPageRoute(builder: (context) => const PeminjamanScreen())
        );
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text("Gagal input")),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return MainLayout(
      title: 'Form Peminjaman',
      child: Container(
        color: Colors.teal[200],
        width: double.infinity,
        child: Center(
          child: SingleChildScrollView(
            padding: const EdgeInsets.all(20),
            child: Form(
              key: _formKey,
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  const Text(
                    "Peminjaman",
                    style: TextStyle(
                      fontSize: 30,
                      fontWeight: FontWeight.bold,
                      letterSpacing: 4,
                      color: Colors.white,
                    ),
                  ),
                  const SizedBox(height: 4),
                  const Text(
                    "Silakan Ajukan Barang",
                    style: TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.bold,
                      letterSpacing: 2,
                      color: Colors.white,
                    ),
                  ),
                  const SizedBox(height: 12),
                  Container(
                    padding: const EdgeInsets.all(15),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(16),
                    ),
                    child: Column(
                      children: [
                        TextFormField(
                          controller: codeController,
                          validator: (value) =>
                              value == null || value.isEmpty ? 'Kode tidak boleh kosong' : null,
                          decoration: InputDecoration(
                            labelText: 'Kode Peminjaman',
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(12),
                            ),
                          ),
                        ),
                        const SizedBox(height: 15),
                        TextFormField(
                          controller: borrowerNameController,
                          validator: (value) =>
                              value == null || value.isEmpty ? 'Nama peminjam tidak boleh kosong' : null,
                          decoration: InputDecoration(
                            labelText: 'Nama Peminjam',
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(12),
                            ),
                          ),
                        ),
                        const SizedBox(height: 15),
                        DropdownButtonFormField<int>(
                          value: selectedBarangId,
                          decoration: const InputDecoration(labelText: 'Barang'),
                          items: barangList.map((e) {
                            return DropdownMenuItem(
                              value: e.id,
                              child: Text(e.name),
                            );
                          }).toList(),
                          onChanged: (value) {
                            setState(() {
                              selectedBarangId = value;
                            });
                          },
                          validator: (value) => value == null ? 'Pilih Barang' : null,
                        ),
                        const SizedBox(height: 15),
                        TextFormField(
                          controller: jumlahController,
                          keyboardType: TextInputType.number,
                          validator: (value) =>
                              value == null || value.isEmpty ? 'Jumlah tidak boleh kosong' : null,
                          decoration: InputDecoration(
                            labelText: 'Jumlah Barang',
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(12),
                            ),
                          ),
                        ),
                        const SizedBox(height: 15),
                        TextFormField(
                          controller: lokasiController,
                          validator: (value) =>
                              value == null || value.isEmpty ? 'Lokasi tidak boleh kosong' : null,
                          decoration: InputDecoration(
                            labelText: 'Lokasi',
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(12),
                            ),
                          ),
                        ),
                        const SizedBox(height: 15),
                        TextFormField(
                          controller: borrowDateController,
                          readOnly: true,
                          onTap: () => _selectDate(context, borrowDateController),
                          validator: (value) =>
                              value == null || value.isEmpty ? 'Tanggal peminjaman wajib diisi' : null,
                          decoration: InputDecoration(
                            labelText: 'Tanggal Peminjaman',
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(12),
                            ),
                          ),
                        ),
                        const SizedBox(height: 15),
                        TextFormField(
                          controller: returnDateController,
                          readOnly: true,
                          onTap: () => _selectDate(context, returnDateController),
                          validator: (value) =>
                              value == null || value.isEmpty ? 'Tanggal pengembalian wajib diisi' : null,
                          decoration: InputDecoration(
                            labelText: 'Tanggal Pengembalian',
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(12),
                            ),
                          ),
                        ),
                        const SizedBox(height: 20),
                        ElevatedButton(
                          style: ElevatedButton.styleFrom(
                            backgroundColor: Colors.teal[400],
                            foregroundColor: Colors.white,
                          ),
                          onPressed: submitForm,
                          child: const Text("Submit"),
                        ),
                      ],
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
