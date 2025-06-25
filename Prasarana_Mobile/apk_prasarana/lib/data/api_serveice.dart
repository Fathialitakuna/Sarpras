import 'dart:convert';
import 'package:apk_prasarana/models/peminjaman_model.dart';
import 'package:http/http.dart' as http;
import '../models/pengembalian_model.dart';

import '../models/barang_model.dart';

class ApiServeice {
  static const String baseUrl = 'http://127.0.0.1:8000/api';
  static String? token;
  static String? userName;

  static Future<Map<String, dynamic>> login(
    String email,
    String password,
  ) async {
    final response = await http.post(
      Uri.parse('$baseUrl/login'),
      headers: {'Content-Type': 'application/json'},
      body: jsonEncode({"email": email, "password": password}),
    );
    if (response.statusCode == 200) {
      final data = jsonDecode(response.body);
      token = data['token'];
      userName = data['user']['name'];
      return data;
    } else {
      throw Exception("Failed to Login");
    }
  }

  static Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String password,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/register'),
      headers: {'Content-Type': 'application/json'},
      body: jsonEncode({'name': name, 'email': email, 'password': password}),
    );
    if (response.statusCode == 200 || response.statusCode == 201) {
      return jsonDecode(response.body);
    } else {
      throw Exception('Gagal registrasi: ${response.body}');
    }
  }

  static Future<List<BarangModel>> getBarang() async {
    final response = await http.get(
      Uri.parse('$baseUrl/barang'),
      headers: {
        'Content-Type': 'application/json',
        'Authorization': 'Bearer $token',
      },
    );

    if (response.statusCode == 200) {
      final jsonData = jsonDecode(response.body);
      List<dynamic> data = jsonData['data'];
      return data.map((e) => BarangModel.fromJson(e)).toList();
    } else {
      throw Exception('Failed to Load Data Barang');
    }
  }

  static Future<List<PeminjamanModel>> getPeminjaman() async {
    final response = await http.get(
      Uri.parse('$baseUrl/peminjaman'),
      headers: {
        'Content-Type': 'application/json',
        'Authorization': 'Bearer $token',
      },
    );

    if (response.statusCode == 200) {
      final jsonData = jsonDecode(response.body);
      List<dynamic> data = jsonData['data'];
      return data.map((e) => PeminjamanModel.fromJson(e)).toList();
    } else {
      throw Exception('Failed to Load Data Peminjaman');
    }
  }

  static Future<bool> createPeminjaman(
    String code,
    String borrower_name,
    int barang_id,
    int jumlah,
    String borrow_date,
    String lokasi,
    String return_date,
  ) async {
    final response = await http.post(
      Uri.parse('$baseUrl/peminjaman'),
      headers: {
        'Content-Type': 'application/json',
        'Authorization': 'Bearer $token',
      },
      body: jsonEncode({
        'code': code,
        'borrower_name': borrower_name,
        'barang_id': barang_id,
        'jumlah': jumlah,
        'borrow_date': borrow_date,
        'lokasi': lokasi,
        'return_date': return_date,
      }),
    );

    // Debug print
    print('Status code: ${response.statusCode}');
    print('Response body: ${response.body}');

    // Anggap status 200 dan 201 sebagai sukses
    if (response.statusCode == 200 || response.statusCode == 201) {
      // Bisa tambahkan validasi isi response JSON jika perlu
      final Map<String, dynamic> jsonResponse = jsonDecode(response.body);
      if (jsonResponse['data'] != null) {
        // Contoh validasi field code tidak null
        if (jsonResponse['data']['code'] != null) {
          return true;
        }
      }
    }
    return false;
  }

  static Future<List<PengembalianModel>> getPengembalian() async {
    final response = await http.get(
      Uri.parse('$baseUrl/pengembalian'),
      headers: {
        'Content-Type': 'application/json',
        'Authorization': 'Bearer $token',
      },
    );

    if (response.statusCode == 200) {
      final jsonData = jsonDecode(response.body);
      List<dynamic> data = jsonData['data'];
      return data.map((e) => PengembalianModel.fromJson(e)).toList();
    } else {
      throw Exception('Failed to Load Data Peminjaman');
    }
  }

  static Future<bool> createPengembalian(
    String code,
    int peminjaman_id,
    String tanggal_pengembalian,
    String kondisi,
  ) async {
    final response = await http.post(
      Uri.parse('$baseUrl/pengembalian'),
      headers: {
        'Content-Type': 'application/json',
        'Authorization': 'Bearer $token',
      },
      body: jsonEncode({
        'code': code,
        'peminjaman_id': peminjaman_id,
        'tanggal_pengembalian': tanggal_pengembalian,
        'kondisi': kondisi,
      }),
    );

    // Debug print
    print('Status code: ${response.statusCode}');
    print('Response body: ${response.body}');

    // Anggap status 200 dan 201 sebagai sukses
    if (response.statusCode == 200 || response.statusCode == 201) {
      // Bisa tambahkan validasi isi response JSON jika perlu
      final Map<String, dynamic> jsonResponse = jsonDecode(response.body);
      if (jsonResponse['data'] != null) {
        // Contoh validasi field code tidak null
        if (jsonResponse['data']['code'] != null) {
          return true;
        }
      }
    }
    return false;
  }
}
